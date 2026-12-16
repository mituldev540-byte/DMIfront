@extends('employee.employeelayouts.app')
@section('main-content')
<style type="text/css">
.btn-action{    width: auto; !important}
        .form-tab {
            margin-top: 5px !important;
        }
        div.dataTables_wrapper div.dataTables_paginate
        {
          margin:15px 0 !important;
        }
        .btn-warning {
            background-color: #52b6ef !important;
            border-color: #52b6ef !important;
        }
        .table thead tr th {
            text-align:center;
        }
        .industry_modal {
            font-size: 20px !important;
            color: #103b68 !important;
            padding: 5px 0;
            margin: 0;
            text-align: center;
            border: 2px solid #103b68 !important;
            background: #fff2b3 !important;
        }

        .product_industry_modal {
            font-size: 20px !important;
            color: #103b68 !important;
            padding: 5px 0;
            margin: 0;
            /*text-align: center;*/
            border: 2px solid #103b68 !important;
            background: #fff2b3 !important;
            padding-left: 10px;
        }
        .btn-warning:hover {
            background-color: #52b6ef !important;
            border-color: #52b6ef !important;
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
        .list_div {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            align-items: center;
        }
        .holiday_check {
            top:-12px;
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
    height: 20px;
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
.select2-container {
    width:100% !important;
}
.btn_new_save {
    display: block;
    border-radius: 0px !important;
    width: 100%;
    font-size: 16px;
    font-weight: bold;
    color: #111;
    padding: 6px 0;
    background: #14b3ff !important;
    margin-bottom: 20px;
    text-align: center;
    border-top: 1px solid #03876b !important;
    border-left: 1px solid #03876b !important;
    border-right: 1px solid #03876b !important;
    border-bottom: 2px solid #03876b !important;
}
.btn-action i {
            color: #3287B2 !important;
        }

        .btn-delete i {
            color: #d9534f !important;
        }
.div_flex {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
    align-items: center;
}
input::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
      color: gray;
      opacity: 0.5; /* Firefox */
      }
      textarea::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
      color: gray;
      opacity: 0.5; /* Firefox */
      }
.industry_title {
            width: 70%;
        }
.panel-group .panel {
            justify-content: end;
        }
        .panel-title>a:before {
            float: right !important;
            font-family: FontAwesome;
            content: "\f068";
            padding-right: 5px;
        }
        .panel-title>a.collapsed:before {
            float: right !important;
            content: "\f067";
        }
        .panel-title>a {
            display: block;
            font-size: 15px;
            color: #FFF;
            padding: 15px;
            text-decoration: none;
        }
        .panel .panel-heading .panel-title {
            padding: 0px;
        }
        .form-control {
            height: 30px !important;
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

        .Div_User_Right .usergihtsbox .nav-tabs>li a {
            border: 1px solid #a9a9a9;
            border-radius: 5px 5px 0 0;
            border-bottom: 0px;
            cursor: default;
        }

        .table>thead:first-child>tr:first-child>th {
            padding: 3px;
        }
        .buttons-copy {
            display:none;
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



        .White {
   background-color: white;
        }
        .Green {
        background-color: #00ff2a !important;
        }
        .Red {
        background-color: #ff0000 !important;
        }
        .Cream {
        background-color: #fef99b !important;
        }
        .LYellow {
        background-color: #ffff00 !important;
        }
        .LOrange {
        background-color: #ffc600 !important;
        }
        .Yellow {
        background-color: #c6ff00 !important;
        }
        .Orange {
        background-color: #fd9800 !important;
        }
        .Aqua {
        background-color: #00ffff !important;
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
        .star-rating {
        line-height:32px;
        font-size:1.25em;
        }

        .star-rating .fa-star{color: green;cursor:pointer;}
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
        }

        .employee-tab>li {
            width: 20%;
        }

        ul.nav.nav-tabs.nav-tabs1.nav-justified {
            background: transparent !important;
            border: none !important;
            padding-bottom: 0px !important;
        }

        .nav-tabs1>li.active>a,
        .nav-tabs1>li.active>a:focus,
        .nav-tabs1>li.active>a:hover {
            background: #075387 !important;
            color: #ffffff !important;
            border: 1px solid #29abe2 !important;
        }

        .star-rating {
        line-height:32px;
        font-size:1.25em;
        }

        .star-rating .fa-star{color: green;cursor:pointer;}
        .star-rating1 {
        line-height:32px;
        font-size:1.25em;
        }
        .starsListing .fa-star{color: green;cursor:pointer;}
        .starsListing {
        line-height:32px;
        font-size:1.25em;
        }

        .star-rating1 .fa-star{color: green;cursor:pointer;}
        .star-rating2 {
        line-height:32px;
        font-size:1.25em;
        }

        .star-rating2 .fa-star{color: green;cursor:pointer;}

        .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:focus,
        .nav-tabs>li.active>a:hover {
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

        .employee-tab{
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
.btn-danger {
    border: 0.6px solid #734848;
    background: #c10b29 !important;
    display: block;
    border-radius: 11px !important;
    width: 100%;
    font-size: 16px;
    font-weight: bold;
    color: #fff !important;
    padding: 6px 0;
    margin-bottom: 20px;
    text-align: center;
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
        .nav-justified{
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .form-tab label{
            padding: 0px 0px !important;
        }
        .input-symbol-percent {
            position: relative;
        }
        .input-symbol-percent input {
            padding-left:15px !important;
        }
        .input-symbol-percent:after {
            position: absolute;
            top: 3px;
            content:"$";
            left: 5px;
            font-size: 19px;
        }
        .new_company_name p {
    display: block;
    font-size: 15px !important;
    color: #075387;
    font-weight: normal;
    margin: 0;
    font-style: normal !important;
}
.new_company_name {
    float: left;
    width: 100%;
    background: #fff;
    padding: 2px 0 !important;
    border: 1px solid #286db5;
    text-align: center;
}
#editInsurance label.col-md-3 {
   width:27%;
}
.Req_S {
    display:none;
    color: red;
}
    </style>
    <!-- MAIN -->
    <div class="main">
        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="container-fluid">
                <div class="panel">
                <div class="panel-heading">
                <div class="col-md-12">
                    
                    
            <div class="row">
                <div class="col-md-4">
                    <div class="new_company_name">
                        <p>
                            <lable> Insurance Company ID :</lable> {{ $insurance->insuranceid }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="new_company_name">
                        <p>
                            <lable> Name :</lable> {{ $insurance->company_name }}
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="new_company_name">
                        <p>
                            <lable> Type :</lable> {{ $insurance->type }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
                    </div>
                    <div class="panel-body" style="margin-top:25px">
                        @if($emp->insurance_cmp_edit_access == '1')
                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                        @endif
                        @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                        @endif
                        <div id="exTab2" class="tab-form">
                          @php
                                $active1 = 'active';

                                for ($i = 1; $i <= 13; $i++) {
                                    $var = 'active' . $i;
                                    $$var = '';

                                    if (request()->has('tab')) {
                                        if (request('tab') == $i) {
                                            $$var = 'active';
                                        }
                                    } else {
                                        $active1 = 'active';
                                    }
                                }
                            @endphp
                            <ul class="nav nav-tabs nav-justified" id="ChangeTab">
                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">Basic Info</a></li>
                                <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contacts</a></li>
                                <li class="{{$active9}}"><a href="#9" data-toggle="tab">Application Status</a></li>
                                <li class="{{$active5}}"><a href="#5" data-toggle="tab">Agreement / License</a></li>
                                <li class="{{$active10}}"><a href="#10" data-toggle="tab">Rating</a></li>
                                <li class="{{$active3}}" style="clear: both;"><a href="#3" data-toggle="tab">Product</a></li>
                                <li class="{{$active11}}"><a href="#11" data-toggle="tab">1 </a></li>
                                <li class="{{$active12}}"><a href="#12" data-toggle="tab">@if($insurance->type == 'Insurance Company') Commission @endif @if($insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker') Represent & Commission @endif </a></li>
                                <li class="{{$active13}}"><a href="#13" data-toggle="tab">Question</a></li>
                                <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other Info</a></li>
                            </ul>

                            <form role="form" method="post" class="" id="editInsurance"
                                action="{{ route('insurancecompany.updateinsurance', $insurance->id) }}" enctype="multipart/form-data">
                                {{ csrf_field() }} {{ method_field('POST') }}
                                <input type="hidden"
                                            name="redirect_tab"
                                            id="redirect_tab"
                                            value="{{ request('tab', 1) }}">
                                <input type="hidden" id="adminformId" value="{{ $insurance->id }}">
                                <div class="tab-content">
                                    
                                    <div class="tab-pane {{$active1}}" id="1">

                                    <div class="form-tab">
                                            <label class="col-md-3">Role : <span
                                                    class="star-required">&nbsp;&nbsp;</span></label>
                                            <div class="col-md-9" style="pointer-events:none;margin-left:-2%">
                                                <div class="row" style="margin-left:2px;">
                                                    <div class="col-md-3">
                                                        <label class="fancy-radio">
                                                            <input name="type" value="Insurance Company" checked
                                                                name="type" type="radio"
                                                                @if ($insurance->type == 'Insurance Company') checked @endif>
                                                            <span><i></i>Insurance Company</span>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-4" style="margin-left:-2%;width:35.333333%">
                                                        <label class="fancy-radio">
                                                            <input name="type" value="Insurance Company Wholesaler"
                                                                name="type" type="radio"
                                                                @if ($insurance->type == 'Insurance Company Wholesaler') checked @endif>
                                                            <span><i></i>Insurance Company Wholesaler</span>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-5" style="margin-left:-2%;">
                                                        <label class="fancy-radio">
                                                            <input name="type" value="Insurance Company Broker"
                                                                name="type" type="radio"
                                                                @if ($insurance->type == 'Insurance Company Broker') checked @endif>
                                                            <span><i></i>Insurance Company Broker</span>
                                                        </label>
                                                    </div>
                                                    <input class="form-control" name="type_hidden" type="hidden"
                                                        value="{{ $insurance->type }}">
                                                </div>
                                            </div>
                                        </div>
                                        <?php 
                                        $incompany=explode(',',$insurance->type_of_insurance_company);
                         

                                        if (in_array("Health-Life", $incompany))
                                          {
                                          //echo "Match found";
                                          }
                                        else
                                          {
                                         // echo "Match not found";
                                          }
                                        ?>
                                        <script type="">
                                            $(function () {
                                                $('#type_of_insurance_company').on('change',function() {
                                                    var type = $(this).val();
                                                    var data = $("input[name='type']:checked").val();
                                                    if(data == 'Insurance Company')
                                                    {
                                                        if(type == 'Health-Life')
                                                        {
                                                        $('#sub_type_of_insurance_company_healthlife').show();
                                                        $('#sub_type_of_insurance_company_property').hide();
                                                        }
                                                        else
                                                        {
                                                        $('#sub_type_of_insurance_company_healthlife').hide();
                                                        $('#sub_type_of_insurance_company_property').show();
                                                        }
                                                    }
                                                });
                                                $('input[name="type"]:radio').change(function () {
                                                    var data = $("input[name='type']:checked").val();
                                                    $('.changecompanyname').html(data);
                                                    if(data == "Insurance Company"){
                                                    //set dropdown for type of insurance company
                                                    var opt_html = '<option value="Life-Health" <?php  if (in_array("Life-Health", $incompany))
                                          { echo 'selected';}?>>Health & Life</option>';
                                                   opt_html += '<option value="Property-Casualty" <?php  if (in_array("Property-Casualty", $incompany))
                                          { echo 'selected';}?>>Property & Casualty</option>';
                                                     opt_html += '<option value="Annuity" <?php  if (in_array("Annuity", $incompany))
                                          { echo 'selected';}?>>Annuity</option>';
                                                     opt_html += '<option value="Bond" <?php  if (in_array("Bond", $incompany))
                                          { echo 'selected';}?>>Bond</option>';
                                                    $("#type_of_insurance_company")
                                                    .empty()
                                                    .append(opt_html);
                                                    // $('.sub_type_of_insurance_company').show();
                                                    }
                                                    if(data == "Insurance Company Wholesaler"  || data == 'Insurance Company Broker'){
                                                    //set dropdown for type of insurance company Wholesaler
                                                    // var opt_html = '<option @if($insurance->type_of_insurance_company=="General-Only") selected @endif value="General-Only">General Only</option>';
                                                    // opt_html += '<option @if($insurance->type_of_insurance_company=="Exclusive-Only") selected @endif  value="Exclusive-Only">Exclusive Only</option>';
                                                    // opt_html += '<option @if($insurance->type_of_insurance_company=="General-Exclusive") selected @endif  value="General-Exclusive">General & Exclusive</option>';
                                                    var opt_html = '<option value="Life-Health" <?php  if (in_array("Life-Health", $incompany))
                                          { echo 'selected';}?>>Health & Life</option>';
                                                   opt_html += '<option value="Property-Casualty" <?php  if (in_array("Property-Casualty", $incompany))
                                          { echo 'selected';}?>>Property & Casualty</option>';
                                                    opt_html += '<option value="Annuity" <?php  if (in_array("Annuity", $incompany))
                                          { echo 'selected';}?>>Annuity</option>';
                                                     opt_html += '<option value="Bond" <?php  if (in_array("Bond", $incompany))
                                          { echo 'selected';}?>>Bond</option>';
                                                    $("#type_of_insurance_company")
                                                    .empty()
                                                    .append(opt_html);
                                                    // $('.sub_type_of_insurance_company').hide();
                                                    }
                                                });
                                                $('input[name="type"]:radio').change();
                                            });
                                        </script>
                                        <div class="row">
                                            <div class="col-md-12" style="margin-left:14.6%;">
                                                <div class="col-md-4">
                                                    <div class="form-tab {{ $errors->has('iid') ? ' has-error' : '' }}">
                                                        <label class="col-md-4">Insurance ID : </label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $insurance->insuranceid }}" name="iid"
                                                                        id="iid" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-tab">
                                                        <label class="col-md-4">Status : </label>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                <input type="text" class="form-control @if($insurance->itype == 'database') White @elseif($insurance->itype == 'To Apply') Aqua @elseif($insurance->itype == 'Application under process') Orange @elseif($insurance->itype == 'Submitted') LYellow @elseif($insurance->itype == 'Waiting for Reply') LOrange @elseif($insurance->itype == 'Hold By DMI') Cream @elseif($insurance->itype == 'Hold by Ins Co') Yellow @elseif($insurance->itype == 'Accepted') Green @else Red @endif" style="color:black !important;" value="{{ucfirst($insurance->itype)}}" readonly>
                                                                    <select name="itype" id="itype" class="form-control fsc-input @if($insurance->itype == 'database') White @elseif($insurance->itype == 'To Apply') Aqua @elseif($insurance->itype == 'Application under process') Orange @elseif($insurance->itype == 'Submitted') LYellow @elseif($insurance->itype == 'Waiting for Reply') LOrange @elseif($insurance->itype == 'Hold By DMI') Cream @elseif($insurance->itype == 'Hold by Ins Co') Yellow @elseif($insurance->itype == 'Accepted') Green @else Red @endif" style="pointer-events:none;display:none;">
                                                                        <option value="Database" class="White"
                                                                            @if ($insurance->itype == 'database') selected @endif>Database
                                                                        </option>
                                                                        <option value="To Apply" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                                        <option value="Application under process" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                                        <option value="Submitted" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                                        <option value="Waiting for Reply" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                                        <option value="Hold By DMI" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                                        <option value="Hold by Ins Co" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                                        <option value="Accepted" @if ($insurance->itype == 'Accepted') selected @endif>Accepted</option>
                                                                        <option value="Denied" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                                    </select>
                                                                    <!--<input class="form-control" name="status" id="status" type="hidden" value="{{ $insurance->status }}">-->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       <div
                                            class="form-tab {{ $errors->has('type_of_insurance_company') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Type of {{$insurance->type}} : </label>
                                            <div class="col-md-7">
                                                <div class="row" >
                                                    @if ($insurance->type == 'Insurance Company' || $insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker')

                                                        <div class="col-md-8">
                                                            
                                                            <select name="type_of_insurance_company[]" multiple id="type_of_insurance_company" class="form-control fsc-input select2" >
                                                                <option value='Annuity'>Annuity</option>
                                                                  <option value='Bond'>Bond</option>
                                                                  <option value='Life-Health'>Life & Health</option>
                                                                  <option value='Property-Casualty'>Property & Casualty</option>
                                                            </select>
                                                           
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab sub_type_of_insurance_company {{ $errors->has('sub_type_of_insurance_company') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Sub Type of {{$insurance->type}}:</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-8">
                                                <?php 
                                               
                                                 $sub_type_ads=explode(',',$insurance->sub_type_of_insurance_company);
                                        
                                                ?>
                                                   <select name="sub_type_of_insurance_company_healthlife[]" multiple id="sub_type_of_insurance_company_healthlife" class="form-control fsc-input select2" >


                                                     <option value='Commercial Line' <?php if (in_array("Commercial Line", $sub_type_ads)) { echo "selected"; }?>>Commercial Line (CL)</option>
                                                      <option value='Personal Line' <?php if (in_array("Personal Line", $sub_type_ads)) { echo "selected"; }?> >Personal Line (PL)</option>
                                                      <option value='Commercial & Personal' <?php if (in_array("Commercial & Personal", $sub_type_ads)) { echo "selected"; }?> >Commercial & Personal (CL / PL)</option>
                                                      <option value='Health Only' <?php if (in_array("Health Only", $sub_type_ads)) { echo "selected"; }?> >Health Only (H)</option>
                                                      <option value='Life Only' <?php if (in_array("Life Only", $sub_type_ads)) { echo "selected"; }?> >Life Only (L)</option>
                                                      <option value='Life & Health' <?php if (in_array("Life & Health", $sub_type_ads)) { echo "selected"; }?> >Life & Health (L / H)</option>
                                                      <option value='Bond Commercial Line' <?php if (in_array("Bond Commercial Line", $sub_type_ads)) { echo "selected"; }?> >Bond Commercial Line (BCL)</option>
                                                      <option value='Bond Personal Line' <?php if (in_array("Bond Personal Line", $sub_type_ads)) { echo "selected"; }?> >Bond Personal Line (BPL)</option>
                                                      <option value='Bond Commercial & Personal' <?php if (in_array("Bond Commercial & Personal", $sub_type_ads)) { echo "selected"; }?> >Bond Commercial & Personal (BCL / BPL)</option>
                                                      <option value='An' <?php if (in_array("An", $sub_type_ads)) { echo "selected"; }?> >An</option>

                                                      
                                                   </select>
                                                   @if ($errors->has('sub_type_of_insurance_company'))
                                                   <span class="help-block">
                                                   <strong>{{ $errors->first('sub_type_of_insurance_company') }}</strong>
                                                   </span>
                                                   @endif
                                                </div>
                                                <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                                             </div>
                                          </div>
                                       </div>

                                       <div class="form-tab {{ $errors->has('company_name') ? ' has-error' : '' }}">
                                            <label class="col-md-3"><span
                                                    class="changecompanyname">{{ $insurance->type }}</span> Name :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control"
                                                                value="{{ $insurance->company_name }}" name="company_name"
                                                                placeholder="Insurance Company Name">
                                                            @if ($errors->has('company_name'))
                                                                <span class="help-block">
                                                                    <strong>{{ $errors->first('company_name') }}</strong>
                                                                </span>
                                                            @endif
                                                </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('address') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Address 1 :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7">
                                                <textarea class="form-control" rows="1" name="address" placeholder="Address"> {{ $insurance->address }}</textarea>
                                                @if ($errors->has('address'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('address') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S" ><i class="fa fa-asterisk"></i></span></div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('address2') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Address 2 :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7">
                                                <textarea class="form-control" rows="1" name="address2" placeholder="Address"> {{ $insurance->address2 }}</textarea>
                                                @if ($errors->has('address2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('address2') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                          <label class="col-md-3">Country :</label>
                                          <div class="col-md-7">
                                             <div class="row">
                                                <div class="col-md-4">
                                                     <select name="country" id="countries_states1"
                                                                        data-country="{{ $insurance->country }}"
                                                                        class="form-control bfh-countries countryId"
                                                                        placeholder="State">

                                                                    </select>
                                                                    @if ($errors->has('country'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('country') }}</strong>
                                                                        </span>
                                                                    @endif
                                                </div>
                                                <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->
                                             </div>
                                          </div>
                                       </div>   
                                        <div
                                            class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                            <label class="col-md-3">City / State / Zip :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                        <input type="text" name="city" id="city"
                                                            value="{{ $insurance->city }}" class="form-control"
                                                            placeholder="City">
                                                        @if ($errors->has('city'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('city') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select id="state" name="state"
                                                            class="form-control bfh-states"
                                                            data-country="countries_states1"
                                                            data-state="{{ $insurance->state }}" placeholder="State">

                                                        </select>
                                                        @if ($errors->has('state'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('state') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                        <input type="text" id="zip" name='zip'
                                                            value="{{ $insurance->zip }}" class="form-control"
                                                            placeholder="Zip">
                                                        @if ($errors->has('zip'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('zip') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S" ><i class="fa fa-asterisk"></i></span></div>
                                        </div>


                                        <div
                                            class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Telephone 1 :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">

                                                        <input type="tel" class="form-control fsc-input"
                                                            id="telephone1" name="telephone1"
                                                            value="{{ $insurance->telephone1 }}">
                                                        @if ($errors->has('telephone1'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('telephone1') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select name="telephone_type1" id="telephone_type1"
                                                            class="form-control" placeholder="">
                                                            <option value=''>Select</option>
                                                            <option value="Mobile"
                                                                @if ($insurance->telephone_type1 == 'Mobile') selected @endif>Mobile
                                                            </option>
                                                            <option value="Home"
                                                                @if ($insurance->telephone_type1 == 'Home') selected @endif>Home
                                                            </option>
                                                            <option value="Work"
                                                                @if ($insurance->telephone_type1 == 'Work') selected @endif>Work
                                                            </option>
                                                            <option value="Office"
                                                                @if ($insurance->telephone_type1 == 'Office') selected @endif>Office
                                                            </option>
                                                            <option value="Other"
                                                                @if ($insurance->telephone_type1 == 'Other') selected @endif>Other
                                                            </option>
                                                        </select>
                                                        @if ($errors->has('telephone_type1'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="ext1_1"
                                                            readOnly value="{{ $insurance->ext1 }}" name="ext1"
                                                            placeholder="Extension">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S" ><i class="fa fa-asterisk"></i></span></div>
                                        </div>

                                        <div
                                            class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Telephone 2 :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input type="tel" class="form-control fsc-input"
                                                            id="telephone2" name="telephone2"
                                                            value="{{ $insurance->telephone2 }}">


                                                        @if ($errors->has('telephone2'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('telephone2') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select name="telephone_type2" id="telephone_type2"
                                                            class="form-control" placeholder="">
                                                            <option value=''>Select</option>
                                                            <option value='Mobile'
                                                                @if ($insurance->telephone_type2 == 'Mobile') selected @endif>Mobile
                                                            </option>
                                                            <option value='Home'
                                                                @if ($insurance->telephone_type2 == 'Home') selected @endif>Home
                                                            </option>
                                                            <option value='Work'
                                                                @if ($insurance->telephone_type2 == 'Work') selected @endif>Work
                                                            </option>
                                                            <option value='Office'
                                                                @if ($insurance->telephone_type2 == 'Office') selected @endif>Office
                                                            </option>
                                                            <option value='Other'
                                                                @if ($insurance->telephone_type2 == 'Other') selected @endif>Other
                                                            </option>
                                                        </select>
                                                        @if ($errors->has('telephone_type2'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="ext2_2"
                                                            readOnly value="{{ $insurance->ext2 }}" name='ext2'
                                                            placeholder="Extension">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Fax :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control"
                                                            data-country="countries_states1" name="fax"
                                                            value="{{$insurance->fax}}" id="fax" placeholder="Fax">


                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Email : </label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control"
                                                            value="{{ $insurance->email }}" id="email"
                                                            name="email" placeholder="Email">
                                                        @if ($errors->has('email'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('email') }}</strong>
                                                            </span>
                                                        @endif
                                                        <div class="emailError" role="alert"
                                                            style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('website') ? ' has-error' : '' }}">
                                            <label class="col-md-3">Website :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control"
                                                            value="{{ $insurance->website }}" data-prefix="http://" id="website"
                                                            name="website" placeholder="Website">
                                                        @if ($errors->has('website'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('website') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="padding:0px;"><span class="Req_S" ><i class="fa fa-asterisk"></i></span></div>
                                        </div>

                                        <div class="form-tab {{ $errors->has('business_through') ? ' has-error' : '' }} business_through">
                                            <label class="col-md-3">Business Through :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select name="business_through" id="business_through" class="form-control" placeholder="Select Business Through">
                                                            <option value="Wholesaler Only" @if($insurance->business_through == "Wholesaler Only") selected @endif>Wholesaler Only</option>
                                                            <option value="Broker" @if($insurance->business_through == "Broker") selected @endif>Broker</option>
                                                            <option value="Wholesaler & Broker" @if($insurance->business_through == "Wholesaler & Broker") selected @endif>Wholesaler & Broker</option>
                                                            </select>
                                                    @if ($errors->has('business_through'))
                                                    <span class="help-block">
                                                    <strong>{{ $errors->first('business_through') }}</strong>
                                                    </span>
                                                    @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab" style="margin:10px 0; padding:0 15px;">
                                            <div class="col-md-7 col-md-offset-3">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <button type="submit" class="btn btn-success btn-primary1" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Save</button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href='{{ url('/employee/insurancecompany') }}' data-dismiss="modal"
                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">
                                                            Cancel </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane {{$active2}}" id="2">
                                        <div class="continfo_tabs_main">

                                            <!-- <div class="col-md-12 col-sm-12 col-xs-12" style=" text-align: end;margin-bottom: 10px;"> -->
                                            <div class="col-md-3 pull-right-add">
                                                   
                                                <!-- <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                    data-target="#securityinfo">Security </a> -->
                                                    <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                    data-target="#addContact" style="margin-right:0px;">Add Contact</a>
                                                <span class="recordContact"
                                                    style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <div id="addContactTable">
                                                @if(count($insContactData))
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width: 4% !important;">No</th>
                                                            <th style="text-align: center;width: 18% !important;">Name</th>
                                                            <th style="text-align: center">Department</th>
                                                            <th style="text-align: center;width: 17% !important;">Position</th>
                                                            <th style="text-align: center;width: 20% !important;">Email</th>
                                                            <th style="text-align: center;width: 12% !important;">Telephone</th>
                                                            <th style="text-align: center;width: 8% !important;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($insContactData as $ins)
                                                            <tr>
                                                                <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                <td style="width: 18% !important;"><a class="btn-action btn-view-edit" style="background:transparent"
                                                                        href="javascript:void(0)"
                                                                        onclick="getContact({{ $ins->id }})"
                                                                        data-id="{{ $ins->id }}">{{ ucfirst($ins->ins_name) }}</a></td>
                                                                <td>{{ $ins->ins_department }}
                                                                </td>
                                                                <td style="width: 17% !important;">{{ $ins->ins_position }}
                                                                </td>
                                                                <td style="width: 20% !important;">{{ $ins->ins_email }}</td>
                                                                <td style="text-align: center;width: 12% !important;">{{ $ins->ins_direct_call }}
                                                                </td>
                                                                <td style="text-align:center;width: 8% !important;">
                                                                    <a class="btn-action btn-view-edit" style="background:transparent"
                                                                        href="javascript:void(0)"
                                                                        onclick="getContact({{ $ins->id }})"
                                                                        data-id="{{ $ins->id }}"><i
                                                                            class="fa fa-edit" style="color:#0f4cc5;"></i></a>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_id_{{$ins->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash" style="color:#ef1010;"></i></a>
                                                                        <form action="{{ route('employee.deleteInsContactInfo', $ins->id) }}" method="post" style="display:none" id="delete_id_{{ $ins->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                                        <form action="{{ route('employee.deleteInsContactInfo', $ins->id) }}" method="post" style="display:none" id="delete_id_{{ $ins->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                                        </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- credit-card Information -->
                                    <div id="addContact" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Contact</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form action="" method="post">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body">
                                                    <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Name : </label>
                                                                <div class="row">
                                                                <div class="col-md-2" style="padding-right:0px;width:87px;">
                                                                    <select name="ins_typename" id="ins_typename" class="form-control">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>

                                                                    </div>
                                                                    <div class="col-md-4" style="padding-right:0px;width:135px">
                                                                        <input type="text" name="ins_fname" class="form-control" id="ins_fname" placeholder="First Name">
                                                                    </div>
                                                                    <div class="col-md-1" style="padding-right:0px;width:50px;">
                                                                        <input type="text" name="ins_mname" id="ins_mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control"
                                                                            placeholder="M" >

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" name="ins_lname" id="ins_lname" class="form-control"
                                                                            placeholder="Last Name" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Department : </label>
                                                                <div>
                                                                    <input type="text" class="form-control department"
                                                                        id="ins_department" name="ins_department"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Position : </label>
                                                                <div>
                                                                    <input name="ins_position" value=""
                                                                        type="text" id="ins_position"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6" id="cardOpenNote">
                                                            <div class="form-group">
                                                                <label>Telephone : <span class="star-required">*</span></label>
                                                                <div style="display:flex">
                                                                    <div class="col-md-5" style="padding-left:0px;">
                                                                        <input name="ins_direct_call" value=""
                                                                            type="text" id="ins_direct_call"
                                                                            maxlength="14" class="form-control"
                                                                            onkeypress="return isNumberKey(event)">
                                                                    </div>
                                                                    <div class="col-md-4" style="padding-left:0px;">
                                                                        <select name="ins_direct_call_type" id="ins_direct_call_type"
                                                                            class="form-control" placeholder="">
                                                                            <option value="Mobile">Mobile
                                                                            </option>
                                                                            <option value="Home">Home
                                                                            </option>
                                                                            <option value="Work">Work
                                                                            </option>
                                                                            <option value="Office">Office
                                                                            </option>
                                                                            <option value="Other">Other
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3" style="padding-left:0px;padding-right:0px;">
                                                                        <input name="ins_ext" value="" placeholder="Ext" type="text" id="ins_ext" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Email : </label>
                                                                <div>
                                                                    <input type="text" class="form-control ins_email"
                                                                        id="ins_email" name="ins_email" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Notes : </label>
                                                                <div>
                                                                    <input type="text" class="form-control ins_notes"
                                                                        id="ins_notes" name="ins_notes" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="col-md-7 col-md-offset-4">
                                                                <div class="row" style="margin-left:-4px;">
                                                                    <div class="col-md-3">
                                                                        <input type="button" class="btn btn-success btn-primary1"
                                                                            id="addContactInfo" name="submit"
                                                                            value="Save" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">
                                                                    </div>

                                                                    <div class="col-md-3">
                                                                        <a data-dismiss="modal"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Security Information -->
                                    <div id="securityinfo" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                    <h3 class="modal-title"><b> Security Information</b> </h3>
                                                </div>
                                                <form action="" method="post">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">User Name :</label>
                                                            <div class="col-md-4">
                                                                <input id="uname" class="form-control"
                                                                    placeholder="User Name"
                                                                    value="{{ $insurance->email }}" readonly=""
                                                                    name="uname" type="text">
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Password :</label>
                                                            <div class="col-md-4">
                                                                <input placeholder="Password" class="form-control"
                                                                    id="password" name="password"
                                                                    value="{{ $insurance->npassword }}" readonly=""
                                                                    type="password">
                                                                <span toggle="#password-field"
                                                                    class="fa fa-fw fa-eye field_icon toggle-password"
                                                                    style="float: right; cursor: pointer; font-size: 15px; margin-top: -27px; margin-right: 10px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Reset Days : </label>
                                                            <div class="col-md-1">
                                                                <select name="reset" id="resetdays"
                                                                    class="form-control" readonly="" disabled
                                                                    onchange="addday(this)">
                                                                    <!--<option value="120">120</option>-->
                                                                    <option value="">Sel</option>
                                                                    <option value="30"
                                                                        @if ($insurance->reset == '30') selected @endif>
                                                                        30</option>
                                                                    <option value="45"
                                                                        @if ($insurance->reset == '45') selected @endif>
                                                                        45</option>
                                                                    <option value="60"
                                                                        @if ($insurance->reset == '60') selected @endif>
                                                                        60</option>
                                                                    <option value="120"
                                                                        @if ($insurance->reset == '120') selected @endif>
                                                                        120</option>
                                                                </select>
                                                            </div>
                                                            <label class="col-md-1">Reset Date : </label>
                                                            <div class="col-md-2">
                                                                <input type="text" name="reset_date" id="reset_date"
                                                                    value="{{ $insurance->resetdate }}"
                                                                    class="form-control reset_date" readonly="">
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Question 1 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <select name="question1" id="question1"
                                                                    class="form-control fsc-input disabledd"
                                                                    readonly="">
                                                                    <option value="">Select</option>
                                                                    <option
                                                                        value="What was your favorite place to visit as a child?">
                                                                        What was your favorite place to visit as a child?
                                                                    </option>
                                                                    <option
                                                                        value="Who is your favorite actor, musician, or artist?">
                                                                        Who is your favorite actor, musician, or artist?
                                                                    </option>
                                                                    <option value="What is the name of your favorite pet?">
                                                                        What is the name of your favorite pet?</option>
                                                                    <option value="In what city were you born?"
                                                                        selected="selected">In what city were you born?
                                                                    </option>
                                                                    <option value="What is the name of your first school?">
                                                                        What is the name of your first school?</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Answer 1 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <input placeholder="answer1"
                                                                    class="form-control fsc-input" id="answer1"
                                                                    name="answer1" value="" readonly=""
                                                                    type="password"> <span toggle="#answer1"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Question 2 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <select name="question2" id="question2"
                                                                    class="form-control fsc-input disabledd"
                                                                    readonly="">
                                                                    <option value="">Select</option>
                                                                    <option value="What is your favorite movie?">What is
                                                                        your favorite movie?</option>
                                                                    <option value="What was the make of your first car?">
                                                                        What was the make of your first car?</option>
                                                                    <option value="What is your favorite color?"
                                                                        selected="selected">What is your favorite color?
                                                                    </option>
                                                                    <option value="What is your father's middle name?">What
                                                                        is your fathers middle name?</option>
                                                                    <option
                                                                        value="What is the name of your first grade teacher?">
                                                                        What is the name of your first grade teacher?
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Answer 2 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <input placeholder="answer2"
                                                                    class="form-control fsc-input" id="answer2"
                                                                    name="answer2" value="" readonly=""
                                                                    type="password"> <span toggle="#answer2"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Question 3 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <select name="question3" id="question3"
                                                                    class="form-control fsc-input disabledd"
                                                                    readonly="">
                                                                    <option value="">Select</option>
                                                                    <option value="What was your high school mascot?">What
                                                                        was your high school mascot?</option>
                                                                    <option value="Which is your favorite web browser?">
                                                                        Which is your favorite web browser?</option>
                                                                    <option value="In what year was your father born?">In
                                                                        what year was your father born?</option>
                                                                    <option
                                                                        value="What is the name of your favorite childhood friend?"
                                                                        selected="selected">What is the name of your
                                                                        favorite childhood friend?</option>
                                                                    <option
                                                                        value="What was your favorite food as a child?">
                                                                        What was your favorite food as a child?</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="control-label col-md-3">Answer 3 :</label>
                                                            <div class="col-lg-6 col-md-8">
                                                                <input placeholder="answer3"
                                                                    class="form-control fsc-input" id="answer3"
                                                                    name="answer3" value="" readonly=""
                                                                    type="password"> <span toggle="#answer3"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="editContact" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                    <h4 class="modal-title"> Edit Contact Information</h4>
                                                </div>
                                                <form method="post">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body" style="width:800px;">
                                                        <input name="editcontactid" value="" type="hidden"
                                                            placeholder="" id="editcontactid" class="form-control">
                                                        <input name="edit_ins_id" value="" type="hidden"
                                                            placeholder="" id="edit_ins_id" class="form-control">
                                                            <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Name : </label>
                                                                <div class="row">
                                                                    <div class="col-md-3" style="padding-right:0px;">
                                                                        <select name="edit_ins_typename" id="edit_ins_typename" class="form-control">
                                                                            <option value="mr">Mr.</option>
                                                                            <option value="mrs">Mrs.</option>
                                                                            <option value="miss">Miss.</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3" style="padding-right:0px;">
                                                                        <input type="text" name="edit_fname" class="form-control" id="edit_fname" placeholder="First Name">
                                                                    </div>
                                                                    <div class="col-md-2 " style="padding-right:0px;">
                                                                        <input type="text" name="edit_mname" id="edit_mname" data-inputmask-regex="[A-Za-z]{2}-[\w]{2}-\d{2}" maxlength="1" class="form-control"
                                                                            placeholder="M" >

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" name="edit_lname" id="edit_lname" class="form-control"
                                                                            placeholder="Last Name" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Department : </label>
                                                                <div>
                                                                    <input type="text" class="form-control department"
                                                                        id="edit_department"
                                                                        name="edit_department" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Position : </label>
                                                                <div>
                                                                    <input name="edit_position" value=""
                                                                        type="text" id="edit_position"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Telephone : </label>
                                                                <div style="display:flex">
                                                                    <div class="col-md-5" style="padding-left:0px;">
                                                                        <input name="edit_direct_call" value=""
                                                                            type="text" id="edit_direct_call"
                                                                            maxlength="14" class="form-control"
                                                                            onkeypress="return isNumberKey(event)">
                                                                    </div>
                                                                    <div class="col-md-4" style="padding-left:0px;">
                                                                        <select name="edit_direct_call_type" id="edit_direct_call_type"
                                                                            class="form-control" placeholder="">
                                                                            <option value="Mobile">Mobile
                                                                            </option>
                                                                            <option value="Home">Home
                                                                            </option>
                                                                            <option value="Work">Work
                                                                            </option>
                                                                            <option value="Office">Office
                                                                            </option>
                                                                            <option value="Other">Other
                                                                            </option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3" style="padding-left:0px;padding-right:0px;">
                                                                        <input name="edit_ext" value="" placeholder="Ext" type="text" id="edit_ext" class="form-control" onkeypress="return isNumberKey(event)" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Email : </label>
                                                                <div>
                                                                    <input type="text" class="form-control ins_email"
                                                                        id="edit_email" name="edit_email" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Notes : </label>
                                                                <div>
                                                                    <input type="text" class="form-control"
                                                                        id="edit_ins_notes" name="edit_ins_notes"
                                                                        value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="col-md-7 col-md-offset-3">
                                                                <div class="row" style="margin-left:-4px;">
                                                                    <div class="col-md-3">
                                                                        <input type="button" class="btn btn-success btn-primary1"
                                                                            id="editContactInfo" name="submit"
                                                                            value="Save" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <a data-dismiss="modal"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end credit-card information -->

                                    <div class="tab-pane {{$active8}}" id="8">
                                    <div class="responsibility-8">
                                            <div id="responsibility">
                                                <div class="tabbable-custom nav-justified">
                                                    <!-- Start Tab -->
                                                    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                       @php
                                                            $sub_active1 = 'active';
                                                            $sub_active2 = '';

                                                            if (request()->has('active')) {
                                                                if (request('active') == 1) {
                                                                    $sub_active1 = 'active in';
                                                                    $sub_active2 = '';
                                                                } else {
                                                                    $sub_active1 = '';
                                                                    $sub_active2 = 'active in';
                                                                }
                                                            }
                                                        @endphp
                                                        <li class="{{$sub_active1}}"> <a href="#conversation" data-toggle="tab"
                                                                class="tab_click" aria-expanded="true"> Conversation
                                                            </a> </li>
                                                        <li class="{{$sub_active2}}"> <a href="#note" data-toggle="tab" class="tab_click"
                                                                aria-expanded="true"> Note </a> </li>
                                                        <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                                        <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->
                                                    </ul>
                                                    <!-- End Tab -->
                                                    <div class="tab-content">
                                                        <!-- Start Company Info Tab -->
                                                        <div class="tab-pane {{$sub_active1}}" id="conversation">

                                                            <!-- <div class="col-md-12 col-sm-12 col-xs-12 text-right"> -->
                                                            <div class="col-md-3 pull-right-add">
                                                                <a class="btn btn-primary" href="javascript:void(0)"
                                                                    style="min-width:30px !important;float: right;"
                                                                    data-toggle="modal"
                                                                    data-target="#myModalcustomershseetAdd">Add
                                                                    Conversation</a>
                                                            </div>
                                                                <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">
                                                                        <thead class="table-thead">
                                                                            <tr>
                                                                                <th width="4%">No.</th>
                                                                                <th width="17%">Date - Day - Time</th>
                                                                                <th style="width: 10%;">Subject</th>
                                                                                <th width="17%">Details</th>
                                                                                <th width="5%" class="noExport">Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if(count($conversations))
                                                                            @foreach ($conversations as $key => $conv)
                                                                                <tr>
                                                                                    <td style="text-align:center">
                                                                                        {{ ++$key }}
                                                                                    </td>
                                                                                    <td style="text-align:center">
                                                                                    {{ date('m/d/Y',strtotime($conv->creattiondate)) }}
                                                                                        {{ $conv->day }} -
                                                                                        {{ $conv->time }}
                                                                                    <td>
                                                                                        {{ $conv->condescription }}
                                                                                    </td>
                                                                                    <td>
                                                                                        {{ $conv->connotes }}
                                                                                    </td>
                                                                                    <td class="action"
                                                                                        style="text-align:center;vertical-align:middle;">
                                                                                        <span>
                                                                                            <a class="btn-action btn-view-edit"
                                                                                                class="getempuserConv"
                                                                                                href="javascript:void(0)"
                                                                                                onclick="getConvrsationsheet({{ $conv->id }});"
                                                                                                data-id="{{ $conv->id }}" style="background:transparent"><i
                                                                                                    class="fa fa-edit"></i></a>
                                                                                            <a class="btn-action btn-delete"
                                                                                                href="javascript:void(0)"
                                                                                                onclick="getConvrsationsheetData({{ $conv->id }});"
                                                                                                data-id="{{ $conv->id }}" style="background:transparent"><i
                                                                                                    class="fa fa-trash"></i></a>
                                                                                        </span>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                            @endif
                                                                    </table>
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane {{$sub_active2}}" id="note">
                                                            <div class="tabbable-custom nav-justified">
                                                                <div class="tab-content">
                                                                    <!-- Start Company Info Tab -->
                                                                    <div class="tab-pane active" id="temp_note">

                                                                        <!-- <div class="col-md-12 col-sm-12 col-xs-12 text-right"> -->
                                                                        <div class="col-md-3 pull-right-add">
                                                                            <a class="btn btn-primary" id="insuranceCompanyNote" href="javascript:void(0)"
                                                                                        style="min-width:30px !important;float: right;"
                                                                                        data-toggle="modal"
                                                                                        data-target="#myModalnotes">Add Note</a>
                                                                                
                                                        </div>
                                                                            <div class="clear"></div>
                                                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTable">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th width="4%">No.</th>
                                                                                        <th width="17%">Date - Day
                                                                                            - Time</th>
                                                                                        <th style="width: 14%;">Types
                                                                                            of Notes</th>
                                                                                        <th width="17%">Notes</th>
                                                                                        <th width="5%"
                                                                                            class="noExport">Action
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @if(count($notes))
                                                                                    @foreach ($notes as $key => $note)
                                                                                        <tr>
                                                                                            <td style="text-align:center">
                                                                                                {{ ++$key }}
                                                                                            </td>
                                                                                            <td>
                                                                                                {{ date('m/d/Y',strtotime($note->creattiondate)) }}
                                                                                                - {{ $note->noteday }}
                                                                                                -
                                                                                                {{ $note->notetime }}
                                                                                            <td>
                                                                                                {{ $note->notesrelatedcat }}
                                                                                            </td>
                                                                                            <td>
                                                                                                {{ $note->notes }}
                                                                                            </td>
                                                                                            <td class="action"
                                                                                                style="text-align:center;vertical-align:middle;">
                                                                                                <span>
                                                                                                    <a class="btn-action btn-view-edit"
                                                                                                        class="getempuserConv"
                                                                                                        href="javascript:void(0)"
                                                                                                        onclick="getNotesheet({{ $note->id }})"
                                                                                                        data-id="{{ $note->id }}" style="background:transparent"><i
                                                                                                            class="fa fa-edit"></i></a>
                                                                                                    <a class="btn-action btn-delete"
                                                                                                        onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                {event.preventDefault(); document.getElementById('delete-noteid-{{ $note->id }}').submit(); } else{event.preventDefault(); }"
                                                                                                        href="{{ route('employee.deletenotesheet', $note->id) }}" style="background:transparent"><i
                                                                                                            class="fa fa-trash"></i></a>
                                                                                                    <form
                                                                                                        action="{{ route('employee.deletenotesheet', $note->id) }}"
                                                                                                        method="post"
                                                                                                        style="display:none"
                                                                                                        id="delete-noteid-{{ $note->id }}">
                                                                                                        {{ csrf_field() }}
                                                                                                        {{ method_field('POST') }}
                                                                                                    </form>
                                                                                                </span>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    @endif
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tab-pane" id="per_note">

                                                                        <div
                                                                            class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                            <div class="Branch"
                                                                                style="text-align:left; padding-left:15px;">
                                                                                <h1 class="text-center">Permenant Note
                                                                                    <a class="btn btn-primary"
                                                                                        href="javascript:void(0)"
                                                                                        style="min-width:30px !important;float: right;padding: 0px 5px;"
                                                                                        data-toggle="modal"
                                                                                        data-target="#myModalnotes">Add
                                                                                        Note</a>
                                                                                </h1>
                                                                            </div>
                                                                            <div class="clear"></div>
                                                                            <table class="table table-hover table-bordered dataTable no-footer text-left">
                                                                                <thead class="table-thead">
                                                                                    <tr>
                                                                                        <th width="4%">No.</th>
                                                                                        <th width="13%">Date - Day
                                                                                            - Time</th>
                                                                                        <th style="width: 14%;">Types
                                                                                            of Notes</th>
                                                                                        <th width="17%">Notes</th>
                                                                                        <th width="15%"
                                                                                            class="noExport">Action
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach ($notes->where('notesrelatedcat', 'Permenant Note') as $keyNote => $note)
                                                                                        <tr>
                                                                                            <td style="text-align:center">
                                                                                                {{ ++$keyNote }}
                                                                                            </td>
                                                                                            <td>
                                                                                                {{ date('m/d/Y',strtotime($note->creattiondate)) }}
                                                                                                - {{ $note->noteday }}
                                                                                                -
                                                                                                {{ $note->notetime }}
                                                                                            <td>
                                                                                                {{ $note->notesrelatedcat }}
                                                                                            </td>
                                                                                            <td>
                                                                                                {{ $note->notes }}
                                                                                            </td>
                                                                                            <td class="action"
                                                                                                style="text-align:center;vertical-align:middle;">
                                                                                                <span>
                                                                                                    <a class="btn-action btn-view-edit"
                                                                                                        class="getempuserConv"
                                                                                                        href="javascript:void(0)"
                                                                                                        onclick="getNotesheet({{ $note->id }})"
                                                                                                        data-id="{{ $note->id }}"><i
                                                                                                            class="fa fa-edit"></i></a>
                                                                                                    <a class="btn-action btn-delete"
                                                                                                        onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                {event.preventDefault(); document.getElementById('delete-id-{{ $note->id }}').submit(); } else{event.preventDefault(); }"
                                                                                                        href="{{ route('deletenotesheet', $note->id) }}"><i
                                                                                                            class="fa fa-trash"></i></a>
                                                                                                    <form
                                                                                                        action="{{ route('deletenotesheet', $note->id) }}"
                                                                                                        method="post"
                                                                                                        style="display:none"
                                                                                                        id="delete-id-{{ $note->id }}">
                                                                                                        {{ csrf_field() }}
                                                                                                        {{ method_field('POST') }}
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
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane {{$active3}}" id="3">
                                    <div class="panel-group" id="accordion" role="tablist"
                                            aria-multiselectable="true">
                                            <!--<form role="form" method="post" class="" action="{{ route('insurance.update', $insurance->id) }}" enctype="multipart/form-data">-->
                                            <!--{{ csrf_field() }}-->
                                            <input type="hidden" id="adminformId" value="{{ $insurance->id }}">
                                            <div class="bs-example" id="bs-example" style="padding: 5px;border: 1px solid #b7b7b7;background: #f7f7f7;margin-bottom: 5px;">
                                                <!--                                                <input type="checkbox" id="personal" name="personal" value="Personal" class="product_type">
                                                        <label for="personal"> Personal</label><br>
                                                        <input type="checkbox" id="Commercial" name="Commercial" value="Commercial" class="product_type">
                                                        <label for="Commercial"> Commercial (Business)</label><br>
                                                        <input type="checkbox" id="Life" name="Life" value="Life" class="product_type">
                                                        <label for="Life"> Life</label><br>
                                                        <input type="checkbox" id="Health" name="Health" value="Health" class="product_type">
                                                        <label for="Health"> Health</label><br>-->
                                                <?php
                                                $productType = explode(',', $insurance->product_type);
                                                // dd($productType);
                                                ?>
                                                <div class="product_check_box" style="text-align:center;">
                                                    <b style="    margin-right: 20px!important;">Select :&nbsp;&nbsp;&nbsp;</b>

                                                    <label for="Commercial" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Commercial" name="product_type[]"
                                                            value="Commercial"
                                                            @if (is_array($productType) && in_array('Commercial', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Commercial (Business)
                                                    </label>
                                                    <label for="personal" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="personal" name="product_type[]"
                                                            value="Personal"
                                                            @if (is_array($productType) && in_array('Personal', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Personal
                                                    </label>
                                                    <label for="Life" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Life" name="product_type[]"
                                                            value="Life"
                                                            @if (is_array($productType) && in_array('Life', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Life
                                                    </label>
                                                    <label for="Health" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Health" name="product_type[]"
                                                            value="Health"
                                                            @if (is_array($productType) && in_array('Health', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Health
                                                    </label>
                                                    <label for="Annuity" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Annuity" name="product_type[]"
                                                            value="Annuity"
                                                            @if (is_array($productType) && in_array('Annuity', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Annuity
                                                    </label>
                                                    <label for="Bond" class="checkbox-inline"
                                                        style="font-weight: 700;">
                                                        <input type="checkbox" id="Bond" name="product_type[]"
                                                            value="Bond"
                                                            @if (is_array($productType) && in_array('Bond', $productType)) {{ "checked='checked'" }} @endif
                                                            class="product_type tab-check">&nbsp;&nbsp;&nbsp;Bond
                                                    </label>
                                                </div>
                                            </div>

                                           
                                           @php
                                                $active31 = 'active';
                                                $active36 = '';
                                            @endphp

                                            @if(request('active') == 'bond')
                                                @php
                                                    $active36 = 'active';
                                                    $active31 = '';
                                                @endphp

                                                <script>
                                                    $(document).ready(function() {
                                                        $('#Bond1_tab').trigger('click');
                                                    });
                                                </script>
                                            @else
                                                <script>
                                                    $(document).ready(function() {
                                                        $('#Commercial1_tab').trigger('click');
                                                    });
                                                </script>
                                            @endif
                                            <div class="bs-example" id="tabbed">
                                                <ul class="nav nav-tabs tabs" id="navClick">
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Commercial', $productType) && $active31 == 'active'){ ?>navActive active<?php } ?>" data-id="Commercial"
                                                        style="display: <?php if(is_array($productType) && in_array('Commercial', $productType)){ ?>block <?php } else { ?>none<?php } ?>;">
                                                        <a href="#Commercial1" id="Commercial1_tab" data-id="2" class="nav-link"
                                                            data-toggle="tab">Commercial</a>
                                                    </li>
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Personal', $productType) && count($productType) == 1){ ?>navActive <?php } ?>" data-id="Personal"
                                                        style="display: none <?php if(is_array($productType) && in_array('Personal', $productType) ){ ?>block <?php } ?>;">
                                                        <a href="#Personal1" data-id="1" class="nav-link"
                                                            data-toggle="tab">Personal</a>
                                                    </li>
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Life', $productType) && count($productType) == 1){ ?>navActive <?php } ?>" data-id="Life"
                                                        style="display: none <?php if(is_array($productType) && in_array('Life', $productType) ){ ?>block <?php } ?>;">
                                                        <a href="#Life1" data-id="3" class="nav-link"
                                                            data-toggle="tab">Life</a>
                                                    </li>
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Health', $productType) && count($productType) == 1){ ?>navActive <?php } ?>" data-id="Health"
                                                        style="display: none <?php if(is_array($productType) && in_array('Health', $productType) ){ ?>block <?php } ?>;">
                                                        <a href="#Health1" data-id="4" class="nav-link"
                                                            data-toggle="tab">Health</a>
                                                    </li>
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Annuity', $productType) && count($productType) == 1){ ?>navActive <?php } ?>" data-id="Annuity"
                                                        style="display: none <?php if(is_array($productType) && in_array('Annuity', $productType)){ ?>block <?php } ?>;">
                                                        <a href="#Annuity1" data-id="5" class="nav-link"
                                                            data-toggle="tab">Annuity</a>
                                                    </li>
                                                    <li class="nav-item <?php if(is_array($productType) && in_array('Bond', $productType) && count($productType) == 1 && $active36 == 'active'){ ?>navActive active <?php } ?>" data-id="Bond"
                                                        style="display: none <?php if(is_array($productType) && in_array('Bond', $productType)){ ?>block <?php } ?>;">
                                                        <a href="#Bond1" id="Bond1_tab" data-id="6" class="nav-link" <?php if(is_array($productType) && in_array('Bond', $productType) && count($productType) == 1 && $active36 == 'active'){ ?> area-selected='true' area-expanded='true' <?php } ?> data-toggle="tab">Bond</a>
                                                    </li>
                                                </ul>
                                                </ul>
                                                <div class="tab-content">
                                                    <div class="tab-pane fade <?php if(is_array($productType) && in_array('Commercial', $productType) && $active31 == 'active'){ ?>active in <?php } ?>" id="Commercial1">
                                                        <div style="float: right;">
                                                            <a href="#"
                                                                class="btn btn-primary btn-block exampleModalProduct"
                                                                data-toggle="modal"
                                                                data-target="#exampleModalProductUpdate">Add Product</a>
                                                        </div><br><br>
                                                        <div class="panel-group" id="accordion" role="tablist"
                                                            aria-multiselectable="true">
                                                            @if(count($product_insurance))
                                                            <div class="panel panel-default industry_modal"> Industry List
                                                            </div>
                                                            @endif
                                                            @foreach ($product_insurance as $pro)
                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading" role="tab"
                                                                        id="heading-{{ $pro->id }}">
                                                                        <h4 class="panel-title">
                                                                            <a class="collapsed" role="button"
                                                                                data-toggle="collapse"
                                                                                data-parent="#accordion"
                                                                                href="#collapse-{{ $pro->id }}"
                                                                                aria-expanded="true"
                                                                                aria-controls="collapse-{{ $pro->id }}">
                                                                                {{ ucwords($pro->name) }}</a>
                                                                        </h4>
                                                                    </div>
                                                                    <div id="collapse-{{ $pro->id }}"
                                                                        class="panel-collapse collapse" role="tabpanel"
                                                                        aria-labelledby="heading-{{ $pro->id }}">
                                                                        <div class="panel-body">

                                                                            <!--<ul id="ul" style="list-style-type: none;">-->
                                                                            <div class="col-md-12" style="padding:0px;">

                                                                                <table class="table table-bordered dataTable no-footer" id="ProductCommercialDataTable">
                                                                                    <thead>
                                                                                        <tr role="row" style="text-align:center">
                                                                                            <th style="text-align:center">No</th>
                                                                                            <th style="text-align:center">Product Name</th>
                                                                                            <th style="text-align:center">Capacity</th>
                                                                                            <th style="width:25%;text-align:center">Country
                                                                                            </th>
                                                                                            <th style="width:8%;text-align:center">State
                                                                                            </th>
                                                                                            <th style="width:13%;text-align:center;">Action
                                                                                            </th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                        @foreach ($insuranceProduct as $key => $cate)
                                                                                            @if ($cate->industry_id == $pro->id)
                                                                                                <?php $state_list = DB::table('insurance_state_product')
                                                                                                    ->where('insurance_id', $insurance->id)
                                                                                                    ->where('product_id', $cate->id)
                                                                                                    ->get(); ?>
                                                                                                <tr class="odd">
                                                                                                    <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                    <td>{{ ucwords($cate->productname) }}
                                                                                                    </td>
                                                                                                    <td>{{ ucwords($cate->product_capacity) }}
                                                                                                    </td>
                                                                                                    <td
                                                                                                        style="text-align:center;">
                                                                                                        {{ ucwords($cate->country) }}
                                                                                                    </td>
                                                                                                    <td
                                                                                                        style="text-align:center;">
                                                                                                        <a class="btn-action"
                                                                                                            data-toggle="popover"
                                                                                                            title="State"
                                                                                                            data-placement="top"
                                                                                                            data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i
                                                                                                                class="fa fa-eye"></i></a>



                                                                                                    </td>
                                                                                                    <td
                                                                                                        style="width:13%;padding: 5px;text-align: center;">
                                                                                                        <a class="btn-action exampleModalProduct1"
                                                                                                            data-toggle="modal"
                                                                                                            data-productName="{{ $cate->productname }}"
                                                                                                            data-productCapacity="{{ $cate->product_capacity }}"
                                                                                                            data-countryName="{{ $cate->country }}"
                                                                                                            data-id="{{ $cate->id }}"
                                                                                                            data-insuranceStateProductId="{{ $cate->id }}"
                                                                                                            data-industryId="{{ $pro->id }}"
                                                                                                            data-industryName="{{ $pro->name }}"
                                                                                                            data-productType="Commercial"
                                                                                                            data-target="#exampleModalProductUpdate1"
                                                                                                            id="stateEdit{{ $key }}"
                                                                                                            data-product_image="{{ $cate->product_image }}"
                                                                                                            data-id="{{ $key }}" style="cursor:pointer"><i
                                                                                                                class="fa fa-edit"></i>
                                                                                                        </a>
                                                                                                        <a class="btn-action btn-delete"
                                                                                                            onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault(); document.getElementById('delete-id-{{ $cate->id }}').submit(); } else{event.preventDefault(); }"
                                                                                                            href="{{ route('employee.deleteInsuranceProduct', $cate->id) }}"
                                                                                                            style="margin: 0 !important;background:transparent;cursor:pointer;">
                                                                                                            <i class="fa fa-trash"
                                                                                                                style="color: #d9534f !important;"></i>
                                                                                                        </a>
                                                                                                        <form
                                                                                                            action="{{ route('employee.deleteInsuranceProduct', $cate->id) }}"
                                                                                                            method="post"
                                                                                                            style="display:none"
                                                                                                            id="delete-id-{{ $cate->id }}">
                                                                                                            {{ csrf_field() }}
                                                                                                            {{ method_field('POST') }}
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="insurance_id"
                                                                                                                id="insurance_id"
                                                                                                                value="{{ $insurance->id }}">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="product_id"
                                                                                                                id="product_id"
                                                                                                                value="{{ $cate->id }}">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="product_type"
                                                                                                                id="product_type"
                                                                                                                value="Commercial">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="delete_product_type"
                                                                                                                id="delete_product_type"
                                                                                                                value="Commercial1">
                                                                                                        </form>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div><!-- panel-group -->
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="Personal1">
                                                        <h3>tabs2</h3>
                                                    </div>
                                                    <div class="tab-pane fade" id="Life1">
                                                        <h3>tabs3</h3>
                                                    </div>
                                                    <div class="tab-pane fade" id="Health1">
                                                        <h3>tabs4</h3>
                                                    </div>
                                                    <div class="tab-pane fade" id="Annuity1">
                                                        <h3>tabs5</h3>
                                                    </div>
                                                    <div class="tab-pane fade <?php if(is_array($productType) && in_array('Bond', $productType) && (count($productType) == 1 || $active36 = 'active')){ ?> active in <?php } ?>" id="Bond1" <?php if(is_array($productType) && in_array('Bond', $productType) && (count($productType) == 1 || $active36 = 'active')){ ?>  area-hidden='false' <?php } ?>>
                                                    <div style="float: right;">
                                                            <a href="#"
                                                                class="btn btn-primary btn-block exampleModalProduct"
                                                                data-toggle="modal"
                                                                data-target="#exampleModalBondProductUpdate">Add Bond</a>
                                                        </div><br><br>
                                                    <div class="col-md-12" style="padding:0px;">
                                                        <table class="table table-bordered dataTable no-footer" id="BondDataTable">
                                                            <thead>
                                                                <tr role="row">
                                                                    <th style="text-align:center;">No</th>
                                                                    <th style="text-align:center;">State</th>
                                                                    <th style="text-align:center;">Type of Bond</th>
                                                                    <th style="text-align:center;">Bond Name
                                                                    </th>
                                                                    <th style="text-align:center;">Action
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($insuranceBond as $key => $bond) 
                                                                    <tr class="odd">
                                                                        <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                        <td style="text-align:center;">{{ ucwords($bond->bond_state) }}</td>
                                                                        <td>{{ ucwords($bond->type_of_bond) }}</td>
                                                                        <td>{{ ucwords($bond->obilgee_name) }}</td>
                                                                        <td style="text-align:center;">
                                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $bond->id }})" data-id="{{ $bond->id }}"><i class="fa fa-edit"></i></a>
                                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault(); document.getElementById('delete-bond-id-{{ $cate->id }}').submit(); } else{event.preventDefault(); }" href="{{ route('employee.deleteInsuranceBond', $cate->id) }}" style="margin: 0 !important;background:transparent;"><i class="fa fa-trash" style="color: #d9534f !important;"></i></a>
                                                                            <form action="{{ route('employee.deleteInsuranceBond', $bond->id) }}" method="post" style="display:none" id="delete-bond-id-{{ $cate->id }}"> 
                                                                                {{ csrf_field() }}
                                                                                {{ method_field('POST') }}
                                                                                <input type="hidden" name="insurance_id" id="insurance_id" value="{{ $insurance->id }}"> 
                                                                                <input type="hidden" name="product_id" id="product_id" value="{{ $bond->id }}"> 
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
                                                                                       <div class="form-tab-button">
                                                                <div class="col-md-7 col-md-offset-3">
                                                                    <div class="row" style="margin-left:-4px;">
                                                                        <div class="col-md-3">
                                                                            <input type="submit" class="btn_new_save" name="submit" value="Save">
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <a href='{{ url('/employee/insurancecompany') }}' class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                        </div><!-- panel-group -->
                                    </div>

                                    <div class="tab-pane {{$active5}}" id="5">
                                        <div class="responsibility-8">
                                            <div id="responsibility">
                                                <div class="tabbable-custom nav-justified">
                                                    <!-- Start Tab -->
                                                    @php
                                                        $active_licence = '';
                                                        $active_agreement = '';

                                                        if (request('active') == 'licence') {
                                                            $active_licence = 'active';
                                                        } else {
                                                            $active_agreement = 'active';
                                                        }
                                                    @endphp
                                                    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                        <li class="{{$active_agreement}}"> <a href="#agreement" data-toggle="tab"
                                                                class="tab_click" aria-expanded="true"> Agreement
                                                            </a> </li>
                                                        <li class="{{$active_licence}}"> <a href="#licence" data-toggle="tab" class="tab_click"
                                                                aria-expanded="true"> License </a> </li>
                                                    </ul>
                                                    <!-- End Tab -->
                                                    <div class="tab-content">
                                                        <!-- Start Company Info Tab -->
                                                        <div class="tab-pane {{$active_agreement}}" id="agreement">
                                                            <h1>Agreement</h1>
                                                     <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                                                                <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                                    data-target="#addAgreement">Add Agreement</a>
                                                                <span class="recordContact"
                                                                    style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                            </div>
                                                            <div id="addAgreementTable">
                                                                <table
                                                                    class="table table-hover table-bordered dataTable no-footer text-left">
                                                                    <thead class="table-thead">
                                                                        <tr>
                                                                            <th style="text-align: center;width: 4%;">No</th>
                                                                            <th style="text-align: center;width: 14%;">Name</th>
                                                                            <th style="text-align: center">Department</th>
                                                                            <th style="text-align: center;width: 20%;">Email</th>
                                                                            <th style="text-align: center;width: 17%;">Position</th>
                                                                            <th style="text-align: center;width: 12%;">Telephone</th>
                                                                            <th style="text-align: center;width: 8%;" class="noExport">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($insContactData as $ins)
                                                                            <tr>
                                                                                <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                <td><a class="btn-action btn-view-edit" style="background:transparent"
                                                                                        href="javascript:void(0)"
                                                                                        onclick="getContact({{ $ins->id }})"
                                                                                        data-id="{{ $ins->id }}">{{ ucfirst($ins->ins_name) }}</a></td>
                                                                                <td>{{ $ins->ins_department }}
                                                                                </td>
                                                                                <td>{{ $ins->ins_email }}</td>
                                                                                <td>{{ $ins->ins_position }}
                                                                                </td>
                                                                                <td style="text-align: center">{{ $ins->ins_direct_call }}
                                                                                </td>
                                                                                <td style="text-align:center;">
                                                                                    <a class="btn-action btn-view-edit" style="background:transparent"
                                                                                        href="javascript:void(0)"
                                                                                        onclick="getContact({{ $ins->id }})"
                                                                                        data-id="{{ $ins->id }}"><i
                                                                                            class="fa fa-edit"></i></a>
                                                                                    <a class="btn-action btn-delete" style="background:transparent"
                                                                                        onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                {event.preventDefault(); document.getElementById('delete_id_{{$ins->id}}').submit(); } else{event.preventDefault(); }"
                                                                                        href="#"><i
                                                                                            class="fa fa-trash"></i></a>
                                                                                    <form action="{{ route('deleteInsContactInfo', $ins->id) }}" method="post" style="display:none" id="delete_id_{{ $ins->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div> -->
                                                        </div>

                                                        <div class="tab-pane {{$active_licence}}" id="licence">
                                                            <form method="post" id="AddLicenseForm">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="col-md-3" style="padding:0px;">
                                                                            <div class="form-tab col-md-6 {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                                <label class="col-md-5">Country : <span class="star-required">*</span></label>
                                                                                <div class="col-md-7">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <select name="license_country" id="license_country" data-country="{{ $insurance->country }}" class="form-control bfh-countries countryId">

                                                                                            </select>
                                                                                            @if ($errors->has('license_country'))
                                                                                                <span class="help-block">
                                                                                                    <strong>{{ $errors->first('license_country') }}</strong>
                                                                                                </span>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2" style="padding:0px;">
                                                                            <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                                                <label class="col-md-4">State : <span class="star-required">*</span></label>
                                                                                <div class="col-md-8">
                                                                                    <div class="row">
                                                                                        <div class="col-md-12">
                                                                                            <select id="license_state" name="license_state" class="form-control bfh-states" data-state="{{ $insurance->state }}" data-country="license_country"  placeholder="State">

                                                                                            </select>
                                                                                            @if ($errors->has('license_state'))
                                                                                                <span class="help-block">
                                                                                                    <strong>{{ $errors->first('license_state') }}</strong>
                                                                                                </span>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-5" style="padding:0px;">
                                                                            <div class="form-tab {{ $errors->has('license_no') ? ' has-error' : '' }}">
                                                                                <label class="col-md-3"> License No : <span class="star-required">*</span></label>
                                                                                <div class="col-md-8">
                                                                                    <div class="row">
                                                                                        <div class="col-md-8">
                                                                                            <input type="text" class="form-control" id="license_no" name="license_no" placeholder="License No" required>
                                                                                            @if ($errors->has('license_no'))
                                                                                                <span class="help-block">
                                                                                                    <strong>{{ $errors->first('license_no') }}</strong>
                                                                                                </span>
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-2" style="padding:0px;margin-left:-115px;width:55px; ">
                                                                        <input type="submit" class="btn_new_save"
                                                                                id="addLicenseInfo" name="submit"
                                                                                value="Add">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            <div class="row">
                                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                                    <span class="recordLicense" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                                                    <?php $usa_license = 0;
                                                                                $ind_license = 0;
                                                                            ?>
                                                                        @foreach ($insLicenseData as $lic)
                                                                        @if($lic->country == 'USA')
                                                                        <?php $usa_license++; ?>
                                                                        @endif
                                                                        @if($lic->country == 'IND')
                                                                        <?php $ind_license++; ?>
                                                                        @endif
                                                                        @endforeach
                                                                        <div class="panel panel-default" @if($usa_license == 0) style="display:none;" @endif>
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

                                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="DataTable_USA">
                                                                                            <thead class="table-thead">
                                                                                                <tr>
                                                                                                    <th style="text-align: center;">No</th>
                                                                                                    <th style="text-align: center">State</th>
                                                                                                    <th style="text-align: center">License</th>
                                                                                                    <th style="text-align: center;" class="noExport">Action</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach ($insLicenseData as $lic)
                                                                                                @if($lic->country == 'USA')
                                                                                                <tr>
                                                                                                    <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                    <td style="text-align: center;">{{ $lic->state }}</td>
                                                                                                    <td>{{ $lic->license_no }}
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action btn-view-edit" style="background:transparent"
                                                                                                            href="javascript:void(0)"
                                                                                                            onclick="getLicense({{ $lic->id }})"
                                                                                                            data-id="{{ $lic->id }}"><i
                                                                                                                class="fa fa-edit"></i></a>
                                                                                                        <a class="btn-action btn-delete" style="background:transparent"
                                                                                                            onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                    {event.preventDefault(); document.getElementById('deletelic_id_{{$lic->id}}').submit(); } else{event.preventDefault(); }"
                                                                                                            href="#"><i
                                                                                                                class="fa fa-trash"></i></a>
                                                                                                        <form action="{{ route('employee.deleteInsLicenseInfo', $lic->id) }}" method="post" style="display:none" id="deletelic_id_{{ $lic->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                @endif
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div><!-- panel-group -->                                                                        
                                                                        <div class="panel panel-default" @if($ind_license == 0) style="display:none;" @endif>
                                                                            <div class="panel-heading" role="tab" id="heading-indlicence">
                                                                                <h4 class="panel-title">
                                                                                    <a class="collapsed" role="button" data-toggle="collapse"
                                                                                        data-parent="#accordion" href="#collapse-licence-indlicence"
                                                                                        aria-expanded="true" aria-controls="collapse-indlicence">
                                                                                        India</a>
                                                                                </h4>
                                                                            </div>
                                                                            <div id="collapse-licence-indlicence" class="panel-collapse collapse"
                                                                                role="tabpanel" aria-labelledby="heading-indlicence">
                                                                                <div class="panel-body">

                                                                                    <!--<ul id="ul" style="list-style-type: none;">-->
                                                                                    <div class="col-md-12" style="padding:0px;"  id="addLicenseTable_IND">

                                                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="DataTable_IND">
                                                                                            <thead class="table-thead">
                                                                                                <tr>
                                                                                                    <th style="text-align: center;">No</th>
                                                                                                    <th style="text-align: center">State</th>
                                                                                                    <th style="text-align: center">License</th>
                                                                                                    <th style="text-align: center;" class="noExport">Action</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach ($insLicenseData as $lic)
                                                                                                @if($lic->country == 'IND')
                                                                                                <tr>
                                                                                                    <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                                                    <td style="text-align: center;">{{ $lic->state }}</td>
                                                                                                    <td>{{ $lic->license_no }}
                                                                                                    </td>
                                                                                                    <td style="text-align:center;">
                                                                                                        <a class="btn-action btn-view-edit" style="background:transparent"
                                                                                                            href="javascript:void(0)"
                                                                                                            onclick="getLicense({{ $lic->id }})"
                                                                                                            data-id="{{ $lic->id }}"><i
                                                                                                                class="fa fa-edit"></i></a>
                                                                                                        <a class="btn-action btn-delete" style="background:transparent"
                                                                                                            onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                                    {event.preventDefault(); document.getElementById('deletelic_id_{{$lic->id}}').submit(); } else{event.preventDefault(); }"
                                                                                                            href="#"><i
                                                                                                                class="fa fa-trash"></i></a>
                                                                                                        <form action="{{ route('employee.deleteInsLicenseInfo', $lic->id) }}" method="post" style="display:none" id="deletelic_id_{{ $lic->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                @endif
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div><!-- panel-group -->                                                                        
                                                                    </div>
                                                                </div>
                                                                
                                                                
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane {{$active9}}" id="9">
                                        <input type="hidden" name="tabtoredirect" value="9">
                                        <div class="tab-content">
                                            <div class="tab-pane active in">
                                                <div class="form-tab ">
                                            <label class="col-md-3">Application through :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select class="form-control valid" aria-required="true" name="application_through" id="application_through" aria-invalid="false" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                            <option value="">--Select--</option>
                                                            <option value="Email Submission" @if($insurance->application_through == 'Email Submission') selected @endif>Email Submission</option>
                                                            <option value="Online Submission" @if($insurance->application_through == 'Online Submission') selected @endif>Online Submission</option>
                                                            <option value="Paper Submission" @if($insurance->application_through == 'Paper Submission') selected @endif>Paper Submission</option>
                                                            <option value="Other" @if($insurance->application_through == 'Other') selected @endif>Other</option>
                                                        </select>
                                                    </div>
                                                     <div class="col-md-4">
                                                        <input type="text" class="form-control" value="{{$insurance->application_link}}" name="application_through_link" id="application_through_link" style="display:@if($insurance->application_through == 'Paper Submission') none @else block @endif ;@if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-tab other_submission {{ $errors->has('other_submission') ? ' has-error' : '' }}" style="display:@if($insurance->application_through == 'Other') block @else none @endif;  @if($insurance->itype == 'Accepted') pointer-events:none @endif" >
                                            <label class="col-md-3">Other Details :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <textarea class="form-control" rows="1" name="other_submission" placeholder="Other Submission Details">{{ $insurance->other_submission }}</textarea>
                                                @if ($errors->has('other_submission'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('other_submission') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-tab paper_submission {{ $errors->has('paper_submission_address') ? ' has-error' : '' }}" style="display:@if($insurance->application_through == 'Paper Submission' || $insurance->application_through == 'Other Submission') block @else none @endif;  @if($insurance->itype == 'Accepted') pointer-events:none @endif" >
                                            <label class="col-md-3">Address :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7" @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                                <textarea class="form-control" rows="1" name="paper_submission_address" placeholder="Address">{{ $insurance->paper_submission_address }}</textarea>
                                                @if ($errors->has('paper_submission_address'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('paper_submission_address') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>


                                        <div class="form-tab paper_submission {{ $errors->has('paper_submission_city') ? ' has-error' : '' }}{{ $errors->has('paper_submission_state') ? ' has-error' : '' }}{{ $errors->has('paper_submission_zip') ? ' has-error' : '' }}"  style="display:@if($insurance->application_through == 'Paper Submission' || $insurance->application_through == 'Other Submission') block @else none @endif; @if($insurance->itype == 'Accepted') pointer-events:none @endif">
                                            <label class="col-md-3">City / State / Zip :
                                                <!--<span class="star-required">*</span>-->
                                            </label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4 {{ $errors->has('paper_submission_city') ? ' has-error' : '' }}">
                                                        <input type="text" name="paper_submission_city" id="paper_submission_city"
                                                            value="{{ $insurance->paper_submission_city }}" class="form-control"
                                                            placeholder="City">
                                                        @if ($errors->has('paper_submission_city'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_city') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select id="paper_submission_state" name="paper_submission_state"
                                                            class="form-control bfh-states"
                                                            data-country="countries_states1"
                                                            data-state="{{ $insurance->paper_submission_state }}" placeholder="State">

                                                        </select>
                                                        @if ($errors->has('paper_submission_state'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_state') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4 {{ $errors->has('paper_submission_zip') ? ' has-error' : '' }}">
                                                        <input type="text" id="paper_submission_zip" name='paper_submission_zip'
                                                            value="{{ $insurance->paper_submission_zip }}" onkeypress="return isNumberKey(event)" maxlength="6" class="form-control"
                                                            placeholder="Zip">
                                                        @if ($errors->has('paper_submission_zip'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('paper_submission_zip') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-tab "  @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                            <label class="col-md-3">Application Upload:</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="application_document"  style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                            Browse for File <input type="file" onchange="pressedfed_file()" class="form-control" id="application_document" name="application_document" placeholder="" style="visibility:hidden;position: absolute; top:0px;">
                                                        </label>                                                
                                                        <span id="photo_file1"></span>
                                                        @if($insurance->application_document)
                                                        <?php
                                                        $doc = explode(".",$insurance->application_document);
                                                        $ext = $doc[1];
                                                        ?>
                                                        <a target="_blank" href="{{URL::asset('application_document/').'/'.$insurance->application_document}}">{{$insurance->application_document}}</a>
                                                        @endif                                         
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                                 <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                            <label class="col-md-3">Requirement :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <select class="form-control valid" name="application_requirement" id="application_requirement" aria-required="true" aria-invalid="false">
                                                            <option value="">--Select--</option>
                                                            @foreach($insApplicationRequirements as $req)
                                                            @if(!in_array($req->requirement,$used_requirements))
                                                            <option value="{{$req->requirement}}">{{$req->requirement}}</option>
                                                            @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button class="btn btn-success addbtn" type="button" onclick="AddRequirement();" style="width: 100%;font-size: 12px !important;padding: 7px !IMPORTANT; @if($insurance->itype == 'Accepted') pointer-events:none @endif"> Add Requirement </button>
                                                    </div>
                                                    <div class="col-md-1" style="width: 10%;">
                                                        <button class="btn btn-success addbtn" type="button" data-toggle="modal" data-target="#AddRequirement" style="width: 100%;font-size: 22px !important;padding: 0px !IMPORTANT;background: #69fe60 !important;border: 1px solid #000 !important; @if($insurance->itype == 'Accepted') pointer-events:none @endif"> + </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix">
                                        @if(count($ins_app_requirements))
                                        <div id="addRequirementsTable" style="margin:20px 85px">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="RequirementDatatable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width: 4%;">No</th>
                                                        <th style="text-align: center;">Requirement</th>
                                                        <th style="text-align: center;width: 18%;">Is Done</th>
                                                        <th style="text-align: center;width: 8%;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i = 1; ?>
                                                    @foreach ($ins_app_requirements as $app_req)
                                                        <tr>
                                                            <td style="text-align: center">{{ $i }}</td>
                                                            <td>{{$app_req->requirement}}</td>
                                                            <td style="text-align:center;"><input type="checkbox" value="1" name="application_req[{{$app_req->id}}]" @if($app_req->is_done) checked @endif></td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_req_id_{{$app_req->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash" style="color:#ef1010;"></i></a>
                                                                    <form action="{{ route('employee.deleteInsAppRequirementInfo', $app_req->id) }}" method="post" style="display:none" id="delete_req_id_{{ $app_req->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"></form>
                                                                    </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="clearfix">
                                        @endif
                                        
                                        <div id="AddRequirement" class="modal fade" role="dialog" >
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Requirement</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>
                                                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                <form action="" method="post" id="ajax4">
                                                {{ csrf_field() }}
                                                    <div class="modal-body" style="width: 100%;">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Requirement :</label>
                                                            <div class="col-md-7">
                                                                <input id="requirement" class="form-control" placeholder="Requirement" name="requirement" type="text">
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="col-md-10 col-md-offset-4">
                                                                <div class="row">
                                                                    <div class="col-md-2" style="width:22%">
                                                                        <input type="button" class="btn_new_save"
                                                                            id="addRequirementInfo" name="submit"
                                                                            value="Save">
                                                                    </div>

                                                                    <div class="col-md-2" style="width:22%">
                                                                        <a data-dismiss="modal"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                                 <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                            <label class="col-md-3">Application Completed Date / By :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control datepicker" @if($insurance->application_completed_date) value="{{date('m/d/Y',strtotime($insurance->application_completed_date))}}" @endif name="application_completed_date" id="application_completed_date" >
                                                                                                            </div>
                                                                                                            <div class="col-md-4">
                                                        <input type="text" class="form-control" value="Admin" name="application_completed_by" id="application_completed_by" readonly >
                                                                                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                                 <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                            <label class="col-md-3">Application Submitted Date / By :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control datepicker" @if($insurance->application_submitted_date) value="{{date('m/d/Y',strtotime($insurance->application_submitted_date))}}" @endif name="application_submitted_date" id="application_submitted_date" >
                                                                                                            </div>
                                                                                                            <div class="col-md-4">
                                                        <input type="text" class="form-control" value="Admin" name="application_submitted_by" id="application_submitted_by" readonly>
                                                                                                            </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab ">
                                            <label class="col-md-3">Note :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" name="application_status_note" id="application_status_note" value="{{$insurance->application_note}}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab " @if($insurance->itype == 'Accepted') style="pointer-events:none" @endif>
                                            <label class="col-md-3">Application Status :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        
                                                    <select name="itype" id="application_status"
                                                                        class="form-control fsc-input @if($insurance->itype == 'database') White @elseif($insurance->itype == 'To Apply') Aqua @elseif($insurance->itype == 'Application under process') Orange @elseif($insurance->itype == 'Submitted') LYellow @elseif($insurance->itype == 'Waiting for Reply') LOrange @elseif($insurance->itype == 'Hold By DMI') Cream @elseif($insurance->itype == 'Hold by Ins Co') Yellow @elseif($insurance->itype == 'Accepted') Green @else Red @endif">
                                                                        <option value="database" class="White"
                                                                            @if ($insurance->itype == 'database') selected @endif>Database
                                                                        </option>
                                                                        <option value="To Apply" class="Aqua" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                                        <option value="Application under process" class="Orange" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                                        <option value="Submitted" class="LYellow" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                                        <option value="Waiting for Reply" class="LOrange" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                                        <option value="Hold By DMI" class="Cream" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                                        <option value="Hold by Ins Co" class="Yellow" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                                        <option value="Accepted" class="Green" @if ($insurance->itype == 'Accepted') selected @endif>Accepted</option>
                                                                        <option value="Denied" class="Red" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                                    </select>
                                                    <!-- <select name="application_status" id="application_status"
                                                                        class="form-control fsc-input White">
                                                                        <option value="Database" class="White"
                                                                            @if ($insurance->itype == 'database') selected @endif>Database
                                                                        </option>
                                                                        <option value="To Apply" @if ($insurance->itype == 'To Apply') selected @endif>To Apply</option>
                                                                        <option value="Application under process" @if ($insurance->itype == 'Application under process') selected @endif>Application under process</option>
                                                                        <option value="Submitted" @if ($insurance->itype == 'Submitted') selected @endif>Submitted</option>
                                                                        <option value="Waiting for Reply" @if ($insurance->itype == 'Waiting for Reply') selected @endif>Waiting for Reply</option>
                                                                        <option value="Hold By DMI" @if ($insurance->itype == 'Hold By DMI') selected @endif>Hold By DMI</option>
                                                                        <option value="Hold by Ins Co" @if ($insurance->itype == 'Hold by Ins Co') selected @endif>Hold by Ins Co</option>
                                                                        <option value="Accepted" @if ($insurance->itype == 'Accepted') selected @endif>Accepted</option>
                                                                        <option value="Denied" @if ($insurance->itype == 'Denied') selected @endif>Denied</option>
                                                                    </select> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-tab reason_hold_reject" style="display:none;">
                                            <label class="col-md-3">Reason :</label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" value="{{$insurance->hold_reject_reason}}" name="reason_hold_reject" id="reason_hold_reject" >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-tab ">
                                            <label class="col-md-3"></label>
                                            <div class="col-md-7">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <button type="submit" class="btn_new_save">Save</button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <a href='{{ url('/employee/insurancecompany') }}' class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">
                                                            Cancel </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    @if($insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker')
                                                </div>
                                                @endif
                                    <div class="tab-pane {{$active10}}" id="10">
                                        <div class="continfo_tabs_main">
                                            <!-- <div class="col-md-12 col-sm-12 col-xs-12"  style="text-align: end"> -->
                                            <div class="col-md-3 pull-right-add">
                                                <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                    data-target="#addRating" style="margin-right:0px;">Add Rating</a>
                                            </div>
                                            <div id="addRatingTable">
                                                @if(count($insRatingData))
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="RatingDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width: 4%;">No</th>
                                                            <th style="text-align: center;">Company</th>
                                                            <th style="text-align: center;width: 18%;">Rating</th>
                                                            <th style="text-align: center;width: 30%;">As Of Rating</th>
                                                            <th style="text-align: center;width: 8%;" class="noExport">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($insRatingData as $rating)
                                                            <tr>
                                                                <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                                <td><a class="btn-action btn-view-edit" style="background:transparent"
                                                                        href="javascript:void(0)"
                                                                        onclick="getRating({{ $rating->id }})"
                                                                        data-id="{{ $rating->id }}">{{ ucfirst($rating->rating_company) }}</a></td>
                                                                <td><div class="star-rating{{$loop->index}} starsListing">
                                                                        <span class="fa fa-star-o" data-rating="1"></span>
                                                                        <span class="fa fa-star-o" data-rating="2"></span>
                                                                        <span class="fa fa-star-o" data-rating="3"></span>
                                                                        <span class="fa fa-star-o" data-rating="4"></span>
                                                                        <span class="fa fa-star-o" data-rating="5"></span>
                                                                        <input type="hidden" name="rating" value="{{ $rating->rating }}" class="rating-value{{ $loop->index }}">
                                                                    </div>
                                                                    <script>
                                                                        $(document).ready(function() {
                                                                            var $star_rating1 = $('.star-rating{{$loop->index}} .fa');
                                                                            var SetRatingStar1 = function() {
                                                                                return $star_rating1.each(function() {
                                                                                    if (parseInt($star_rating1.siblings('input.rating-value{{$loop->index}}').val()) >= parseInt($(this).data('rating'))) {
                                                                                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                                                                                    } else {
                                                                                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                                                                                    }
                                                                                });
                                                                            }
                                                                            SetRatingStar1();
                                                                        });
                                                                    </script>
                                                                </td>
                                                                <td>{{ $rating->as_of_rating }}</td>
                                                                <td style="text-align:center;">
                                                                    <a class="btn-action btn-view-edit" style="background:transparent"
                                                                        href="javascript:void(0)"
                                                                        onclick="getRating({{ $rating->id }})"
                                                                        data-id="{{ $rating->id }}"><i
                                                                            class="fa fa-edit"></i></a>
                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault(); document.getElementById('delete_rating_id_{{$rating->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                                                        <form action="{{ route('employee.deleteInsRatingInfo', $rating->id) }}" method="post" style="display:none" id="delete_rating_id_{{ $rating->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                                        </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                        </div>
                                        <!-- rating Information -->
                                    <div id="addRating" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Rating</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                                <form action="" method="post" id="addRatingForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body" style="width:850px;">
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('ins_rating_company') ? ' has-error' : '' }}">
                                                                <label>Rating Company : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="ins_rating_company" id="ins_rating_company" required>
                                                                        <option value="">--Select--</option>
                                                                        @foreach($ratings as $rating)
                                                                        @if(!in_array($rating->company_name,$ratings_used))
                                                                        <option value="{{$rating->company_name}}">{{$rating->company_name}}</option>
                                                                        @endif
                                                                        @endforeach
                                                                    </select>
                                                                    @if ($errors->has('ins_rating_company'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('ins_rating_company') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label> &nbsp;</label>
                                                                <div>
                                                                    <a class="btn btn-primary" data-toggle="modal"
                                                                        data-target="#addRatingCompanyModal" class="redius"><i
                                                                            class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                                                    <a class="btn btn-primary modalRatingCompany" data-toggle="modal"
                                                                        data-target="#deleteRatingCompanyModal" class="redius"><i
                                                                            class="fa fa-minus"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating') ? ' has-error' : '' }}">
                                                                <label>Rating : </label>
                                                                <div>
                                                                    <div class="star-rating2">
                                                                        <span class="fa fa-star-o" data-rating="1"></span>
                                                                        <span class="fa fa-star-o" data-rating="2"></span>
                                                                        <span class="fa fa-star-o" data-rating="3"></span>
                                                                        <span class="fa fa-star-o" data-rating="4"></span>
                                                                        <span class="fa fa-star-o" data-rating="5"></span>
                                                                        <input type="hidden" name="rating" id="ins_rating" class="rating-value2">
                                                                    </div>
                                                                        @if ($errors->has('rating'))
                                                                            <span class="help-block">
                                                                                <strong>{{ $errors->first('rating') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('as_of_rating') ? ' has-error' : '' }}">
                                                                <label> As Of Rating : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <input type="text" class="form-control"  name="ins_as_of_rating" id="ins_as_of_rating" required>
                                                                    @if ($errors->has('as_of_rating'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('as_of_rating') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div> 
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        <div class="form-tab-button">
                                                            <div class="col-md-12 col-md-offset-4" style="margin-left:31.333333%">
                                                                <div class="row">
                                                                    <div class="col-md-2" style="padding-left:0px;width:18%">
                                                                        <input type="button" class="btn_new_save"
                                                                            id="addRatingInfo" name="submit"
                                                                            value="Save">
                                                                    </div>

                                                                    <div class="col-md-2" style="padding-left:0px;width:18%">
                                                                        <a data-dismiss="modal"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="editRating" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Rating</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                                <form method="post" id="editRatingForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body" style="width:850px;">
                                                        <input name="editratingid" value="" type="hidden"
                                                            placeholder="" id="editratingid" class="form-control">
                                                        <input name="edit_rating_ins_id" value="" type="hidden"
                                                            placeholder="" id="edit_rating_ins_id" class="form-control">
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating_company') ? ' has-error' : '' }}">
                                                                <label>Rating Company : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_rating_company" id="edit_rating_company" readonly style="pointer-events:none;appearance:none;">
                                                                        <option value="">--Select--</option>
                                                                        @foreach($ratings as $rating)
                                                                        <option value="{{$rating->company_name}}">{{$rating->company_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if ($errors->has('rating_company'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('rating_company') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label> &nbsp;</label>
                                                                <div>
                                                                    <a class="btn btn-primary" data-toggle="modal"
                                                                        data-target="#addRatingCompanyModal" class="redius"><i
                                                                            class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                                                    <a class="btn btn-primary modalRatingCompany" data-toggle="modal"
                                                                        data-target="#deleteRatingCompanyModal" class="redius"><i
                                                                            class="fa fa-minus"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="clearfix"></div>
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating') ? ' has-error' : '' }}">
                                                                <label>Rating : </label>
                                                                <div>
                                                                    <div class="star-rating">
                                                                        <span class="fa fa-star-o" data-rating="1"></span>
                                                                        <span class="fa fa-star-o" data-rating="2"></span>
                                                                        <span class="fa fa-star-o" data-rating="3"></span>
                                                                        <span class="fa fa-star-o" data-rating="4"></span>
                                                                        <span class="fa fa-star-o" data-rating="5"></span>
                                                                        <input type="hidden" name="edit_rating" id="edit_rating" class="rating-value">
                                                                    </div>
                                                                        @if ($errors->has('rating'))
                                                                            <span class="help-block">
                                                                                <strong>{{ $errors->first('rating') }}</strong>
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('as_of_rating') ? ' has-error' : '' }}">
                                                                <label> As Of Rating : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <input type="text" class="form-control" name="edit_as_of_rating" id="edit_as_of_rating" required>
                                                                    @if ($errors->has('as_of_rating'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('as_of_rating') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div> 
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="col-md-12 col-md-offset-4" style="margin-left:31.333333%">
                                                                <div class="row" >
                                                                    <div class="col-md-2" style="padding-left:0px;width:19%">
                                                                        <input type="button" class="btn_new_save"
                                                                            id="editRatingInfo" name="submit"
                                                                            value="Save">
                                                                    </div>
                                                                    <div class="col-md-2" style="padding-left:0px;width:19%">
                                                                        <a data-dismiss="modal"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="addRatingCompanyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
                                        <div class="modal-dialog" role="document" style="width:800px;">
                                            <div class="modal-content" style="width:800px; padding: 0 !important;">
                                                <div class="modal-header icon-header" style="background:#038ee0 !important;">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    <h4 class="modal-title" id="exampleModalLabel" style="color:#fff">Add Rating Company</h4>
                                                
                                                </div>
                                                <form action="" method="post" id="ajax3">
                                                    {{csrf_field()}}
                                                    <div class="modal-body" style="width:800px;">
                                                    <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating_company_name') ? ' has-error' : '' }}">
                                                                <label>Company Name : <span class="star-required">*</span></label>
                                                                <div>
                                                                <input type="text" class="form-control" name="rating_company_name" id="rating_company_name" required>
                                                                    @if ($errors->has('rating_company_name'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('rating_company_name') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating_company_website') ? ' has-error' : '' }}">
                                                                <label> Website : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <input type="text" class="form-control" value="http://" name="rating_company_website" id="rating_company_website" required>
                                                                    @if ($errors->has('rating_company_website'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('rating_company_website') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div> 
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group {{ $errors->has('rating_company_note') ? ' has-error' : '' }}">
                                                                <label> Note :</label>
                                                                <div>
                                                                    <textarea class="form-control" name="rating_company_note" id="rating_company_note"></textarea>
                                                                    @if ($errors->has('rating_company_note'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('rating_company_note') }}</strong>
                                                                        </span>
                                                                    @endif
                                                                </div> 
                                                            </div>
                                                        </div>
                                                    <div class="form-tab-button" style="padding:0;margin:15px 0 0 0;">
                                                            <div class="col-md-12 col-md-offset-4">
                                                                <div class="row">
                                                                    <div class="col-md-2" style="width:19%;">
                                                                        <button type="button" id="addRatingCompany" class="btn btn_new_save">Save</button>
                                                                    </div>
                                                                    <div class="col-md-2" style="padding-left:0px;width:19%;">
                                                                        <button type="button" class="btn btn-danger btn_new_cancel" data-dismiss="modal" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Cancel</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                    
                                                    
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        </div>

                                        <!--Minus Rating company Model Start-->
                                        <div class="modal fade" id="deleteRatingCompanyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1051;">
                                        <div class="modal-dialog" role="document" style="width:800px;">
                                            <div class="modal-content" style="width:800px; padding: 0 !important;">
                                            <div class="modal-header icon-header" style="background:#038ee0 !important;">
                                                <h4 class="modal-title" id="deleteRatingCompanyModalLabel" style="text-align:center;color:#fff;">Rating Company<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                                </button></h4>
                                                
                                            </div>
                                            <div class="modal-body" id="minus-ratingcompany-model-body" style="background:#ffff99;padding:0px !important; width:750px;margin:20px !important;">
                                                
                                            </div>
                                            <div class="modal-footer" style="text-align:center;">
                                                <button type="button" style="margin-top:10px;border:1px solid;width:17%;float:right;" class="btn btn_new_cancel" data-dismiss="modal">Close</button>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                        
                                        <!--Minus Rating company Model End-->
                                    
                                    </div>
                                    <!-- End Rating Tab -->
                                    <div class="tab-pane {{$active11}}" id="11">
                                        <h1>1</h1>
                                    </div>
                                    <div class="tab-pane {{$active12}}" id="12">
                                    @if($insurance->type == 'Insurance Company Wholesaler' || $insurance->type == 'Insurance Company Broker')
                                        <!-- <div class="col-md-12 col-sm-12 col-xs-12" style="text-align:end"> -->
                                        <div class="col-md-3 pull-right-add">
                                                <a class="btn btn-primary note contact-table" data-toggle="modal"
                                                data-target="#addCommission"> + Add</a>
                                                <span class="recordContact"
                                                    style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                        </div>
                                        <input type="hidden" name="tabtoredirect" value="11">
                                        <div id="addCommissionTable">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width:5%">No</th>
                                                        <th style="text-align: center;">Insurance Company</th>
                                                        <th style="text-align: center;">Type of Billing</th>
                                                        <th style="text-align: center">Commission Rate</th>
                                                        <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($insCommissionData as $commission)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td>{{$commission->commission_insurance_company}}</td>
                                                            <td>{{$commission->commission_type_of_billing}}</td>
                                                            <td>{{$commission->ins_commission_rate}}</td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-view-edit" style="background:transparent"
                                                                    href="javascript:void(0)"
                                                                    onclick="getCommission({{ $commission->id }})"
                                                                    data-id="{{ $commission->id }}"><i
                                                                        class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent"
                                                                    onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_commission_id_{{$commission->id}}').submit(); } else{event.preventDefault(); }"
                                                                    href="#"><i
                                                                        class="fa fa-trash"></i></a>
                                                                <form action="{{ route('employee.deleteInsCommissionInfo', $commission->id) }}" method="post" style="display:none" id="delete_commission_id_{{ $commission->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div id="addCommission" class="modal fade" role="dialog">
                                            <div class="modal-dialog" style="width:850px;">

                                                <!-- Modal content-->
                                                <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Commission</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                    <form action="" method="post" id="addCommissionForm">
                                                        {{ csrf_field() }}
                                                        <div class="modal-body " style="width: 100%;">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Insurance Company : <span class="star-required">*</span></label>
                                                                    <div>
                                                                        <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">
                                                                            <option value="">--Select--</option>
                                                                            @foreach($InsuranceCompanies as $ins_cmp)
                                                                            @if(!in_array($ins_cmp->company_name,$usedInsuranceCompaniesForCommission))
                                                                            <option value="{{$ins_cmp->company_name}}">{{$ins_cmp->company_name}}</option>
                                                                            @endif
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Type of Billing : <span class="star-required">*</span></label>
                                                                    <div>
                                                                        <select class="form-control valid" aria-required="true" aria-invalid="false" name="commission_type_of_billing" id="commission_type_of_billing">
                                                                            <option value="">--Select--</option>
                                                                            <option value="Agency Billing">Agency Billing</option>
                                                                            <option value="Direct Billing">Direct Billing</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Commission Rate : <span class="star-required">*</span></label>
                                                                    <div>
                                                                        <input type="text" name="ins_commission_rate" id="ins_commission_rate" class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Note :</label>
                                                                    <div>
                                                                        <textarea name="commission_note" id="commission_note" class="form-control"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                            <div class="form-tab-button">
                                                                <div class="col-md-12 col-md-offset-4" style="margin-left:28.333333%">
                                                                    <div class="row">
                                                                        <div class="col-md-2" style="width:22%">
                                                                            <input type="button" class="btn_new_save"
                                                                                id="addCommissionInfo" name="submit"
                                                                                value="Save">
                                                                        </div>

                                                                        <div class="col-md-2" style="width:22%">
                                                                            <a data-dismiss="modal" style="width:100%"
                                                                                class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="editCommission" class="modal fade" role="dialog">
                                            <div class="modal-dialog" style="width:850px;">

                                                <!-- Modal content-->
                                                <div class="modal-content note" style="width:850px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Commission</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                                </div>
                                                    <form method="post" id="editCommissionForm">
                                                        {{ csrf_field() }}
                                                        <div class="modal-body" style="width:800px;">
                                                            <input name="editcommissionid" value="" type="hidden"
                                                                placeholder="" id="editcommissionid" class="form-control">
                                                            <input name="edit_ins_id" value="" type="hidden"
                                                                placeholder="" id="edit_ins_id" class="form-control">
                                                        
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Insurance Company : </label>
                                                                    <div>
                                                                        <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_commission_insurance_company" id="edit_commission_insurance_company" readonly style="pointer-events:none;appearance:none;">
                                                                            <option value="">--Select--</option>
                                                                            @foreach($InsuranceCompanies as $ins_cmp)
                                                                            <option value="{{$ins_cmp->company_name}}">{{$ins_cmp->company_name}}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Type of Billing : <span class="star-required">*</span></label>
                                                                    <div>
                                                                        <select class="form-control valid" aria-required="true" aria-invalid="false" name="edit_commission_type_of_billing" id="edit_commission_type_of_billing">
                                                                            <option value="">--Select--</option>
                                                                            <option value="Agency Billing">Agency Billing</option>
                                                                            <option value="Direct Billing">Direct Billing</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Commission Rate : <span class="star-required">*</span></label>
                                                                    <div>
                                                                        <input type="text" name="edit_ins_commission_rate" id="edit_ins_commission_rate" class="form-control">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Note : </label>
                                                                    <div>
                                                                        <textarea name="edit_commission_note" id="edit_commission_note" class="form-control"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                            <div class="form-tab-button">
                                                                <div class="col-md-12 col-md-offset-4">
                                                                    <div class="row" style="margin-left: -29px;">
                                                                        <div class="col-md-2" style="width:22%">
                                                                            <input type="button" class="btn_new_save"
                                                                                id="editCommissionInfo" name="submit"
                                                                                value="Save">
                                                                        </div>
                                                                        <div class="col-md-2" style="width:22%">
                                                                            <a data-dismiss="modal" style="width:100%"
                                                                                class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="tab-pane {{$active13}}" id="13">
                                        <!-- <div class="col-md-12 col-sm-12 col-xs-12" style="text-align:end"> -->
                                        <div class="col-md-3 pull-right-add">
                                            <a class="btn btn-primary note contact-table" data-toggle="modal"
                                            data-target="#addQuestion">Add Question</a>
                                            <span class="recordContact"
                                                style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                        </div>
                                        <input type="hidden" name="tabtoredirect" value="12">
                                        <div id="addQuestionTable">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="QuestionDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center;width:5%">No</th>
                                                        <th>Question</th>
                                                        <th style="text-align: center">Answer</th>
                                                        <th style="text-align: center;width:8%" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($insQuestionData as $que)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td>{{ ucfirst($que->question) }}</td>
                                                            <td><input type="text" style="width:95%" value="{{$que->answer}}" name="answer[{{$que->id}}]" class="form-control"></td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-view-edit" style="background:transparent"
                                                                    href="javascript:void(0)"
                                                                    onclick="getQuestion({{ $que->id }})"
                                                                    data-id="{{ $que->id }}"><i
                                                                        class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent"
                                                                    onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$que->id}}').submit(); } else{event.preventDefault(); }"
                                                                    href="#"><i
                                                                        class="fa fa-trash"></i></a>
                                                                <form action="{{ route('employee.deleteInsQuestionInfo', $que->id) }}" method="post" style="display:none" id="delete_id_{{ $que->id }}"> {{ csrf_field() }} {{ method_field('POST') }} <input type="hidden" value="{{$insurance->id}}" name="ins_id"> </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="form-group QuestionsubmitButton" style="margin-top:20px;display:@if(count($insQuestionData)) block @else none @endif" >
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <input class="btn_new_save" id="recInserts" type="submit"
                                                        name="submit" value="Save">
                                                </div>
                                                <div class="col-md-2">
                                                    <a class="btn btn_new_cancel btn-danger" style="width:100%" href='{{ url('/Ganesh-Admin/insurance') }}' style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Cancel</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="addQuestion" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="width:850px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header icon-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Question</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                                <form action="" method="post" id="addQuestionForm">
                                                    {{ csrf_field() }}
                                                    <div class="modal-body " style="width: 100%;">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Question : <span class="star-required">*</span></label>
                                                                <div>
                                                                    <input type="text" class="form-control"
                                                                        id="ins_question" name="ins_question"
                                                                        value="" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-tab-button">
                                                            <div class="col-md-12 col-md-offset-4" style="margin-left:28.333333%">
                                                                <div class="row">
                                                                    <div class="col-md-2" style="width:22%">
                                                                        <input type="button" class="btn btn-success btn-primary1"
                                                                            id="addQuestionInfo" name="submit"
                                                                            value="Save">
                                                                    </div>

                                                                    <div class="col-md-2" style="width:22%">
                                                                        <a data-dismiss="modal" style="width:100%"
                                                                            class="btn btn-danger btn_new_cancel" style="width:13%;width:78px !important; padding:0px !important; height:26px !important "> Cancel
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="tab-pane {{$active4}}" id="4">


                                        <div class="responsibility-4">
                                            <div id="responsibility">
                                                <div class="tabbable-custom nav-justified">
                                                    <!-- Start Tab -->
                                                    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                        <li class="active"> <a href="#license" data-toggle="tab"
                                                                class="tab_click" aria-expanded="true"> License </a>
                                                        </li>
                                                        <li> <a href="#rating" data-toggle="tab" class="tab_click"
                                                                aria-expanded="true"> Rating </a> </li>

                                                    </ul>
                                                    <!-- End Tab -->
                                                    <div class="tab-content">
                                                        <!-- Start Company Info Tab -->
                                                        <div class="tab-pane active" id="license">

                                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                                <div class="clear"></div>
                                                                <table
                                                                    class="table table-hover table-bordered dataTable no-footer text-left">
                                                                    <thead class="table-thead">
                                                                        <tr>
                                                                            <th width="4%">No</th>
                                                                            <th width="13%">License Name</th>
                                                                            <th width="36%">State Name</th>
                                                                            <th width="17%">Expire Date</th>
                                                                            <th width="15%" class="noExport">Action
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>


                                                                </table>
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane" id="rating">
                                                            <div class="tabbable-custom nav-justified">
                                                                <!-- Start Tab -->

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                    
                                    <div class="tab-pane {{$active6}}" id="6">


                                        <div class="form-tab">
                                            <label class="col-md-3">User Name :</label>
                                            <div class="col-md-4">
                                                <input id="uname" class="form-control" placeholder="User Name"
                                                    value="{{ $insurance->email }}" readonly="" name="uname"
                                                    type="text">
                                            </div>
                                        </div>
                                        <div class="form-tab">
                                            <label class="col-md-3">Password :</label>
                                            <div class="col-md-4">
                                                <input placeholder="Password" class="form-control" id="password"
                                                    name="password" value="{{ $insurance->npassword }}"
                                                    readonly="" type="password">
                                                <span toggle="#password-field"
                                                    class="fa fa-fw fa-eye field_icon toggle-password"
                                                    style="float: right; cursor: pointer; font-size: 15px; margin-top: -27px; margin-right: 10px;"></span>
                                            </div>
                                        </div>
                                        <div class="form-tab">
                                            <label class="col-md-3">Reset Days : </label>
                                            <div class="col-md-1">
                                                <select name="reset" id="resetdays" class="form-control"
                                                    readonly="" disabled onchange="addday(this)">
                                                    <!--<option value="120">120</option>-->
                                                    <option value="">Sel</option>
                                                    <option value="30"
                                                        @if ($insurance->reset == '30') selected @endif>30</option>
                                                    <option value="45"
                                                        @if ($insurance->reset == '45') selected @endif>45</option>
                                                    <option value="60"
                                                        @if ($insurance->reset == '60') selected @endif>60</option>
                                                    <option value="120"
                                                        @if ($insurance->reset == '120') selected @endif>120</option>
                                                </select>
                                            </div>
                                            <label class="col-md-1">Reset Date : </label>
                                            <div class="col-md-2">
                                                <input type="text" name="reset_date" id="reset_date"
                                                    value="{{ $insurance->resetdate }}"
                                                    class="form-control reset_date" readonly="">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane {{$active7}}" id="7">
                                        <div class="responsibility-8">
                                            <div id="responsibility">
                                                <h1>History</h1>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="clearfix"></div>                             
                                

                            </form>

                        </div>
                        </form>
                    </div>
                    @else
                    <div class="col-md-12" style="padding:0px;">
                        <div class="row">
                        <div class="alert alert-primary">You do not have access to edit Insurance Company data. Please ask administrator.</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
    <!-- Modal Convesation Start-->
    <div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">
            <form method="post" id="AddConversation" action="{{ route('employee.addcoversationsheet_ico') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="width:850px; padding: 0 !important;">
                    <div class="modal-header icon-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Conversation Sheet</h4>
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                    <div class="modal-body" style="width:850px;">
                        <div style="max-width:700px; margin:0px auto;">
                            <div class="row mt-3" style="margin-top:20px;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Date:</strong></label>
                                            <div class="col-md-5"
                                                style="padding-left:2px!important; padding-right:0px!important">
                                                <!--<input type="text" class="form-control effective_date2"/>-->
                                                <input type="text" name="date" id="date"
                                                    class="form-control" value="{{ date('m/d/Y') }}"
                                                    placeholder="Date" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3 text-right"
                                                style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>
                                            <div class="col-md-7"
                                                style="padding-right: 0px!important; padding-left: 0px;">
                                                <input type="text" name="day" id="day"
                                                    class="form-control" placeholder="Day"
                                                    value="{{ date('l') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3"><strong>Time:</strong></label>
                                            <div class="col-md-8" style="width: 174px;">
                                                <input type="text" name="time" id="time"
                                                    class="form-control" value="{{ date('g:i a') }}"
                                                    placeholder="Time" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right"
                                            style="width:100px;"><strong>Select:</strong></label>
                                        <div class="col-md-4">
                                            <div class="">
                                                <select class="form-control fsc-input" name="type_user_add"
                                                    id="type_user_add" required readonly style="pointer-events:none;appearance:none">
                                                    <option value="">Select</option>
                                                    <option>EE-User</option>
                                                    <option selected>Insurance Company</option>
                                                    <option>Customer</option>
                                                    <option>Agent/Broker</option>
                                                </select>
                                            </div>
                                            @if ($errors->has('type_user'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('type_user') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <label class="control-label col-md-4"
                                            style=" text-align:right; width:140px;"><strong>Related to:</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-2">
                                            <div class="">
                                                <select class="form-control" name="conrelatedname" id="conrelatednames"
                                                    required>
                                                    <option value="">Select</option>
                                                    @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                        <option value="{{ $relatedNames->relatednames }}">
                                                            {{ $relatedNames->relatednames }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->has('conrelatedname'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('conrelatedname') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-2" style="padding-left:6px;display: flex;">
                                            <a class="btn btn-primary" data-toggle="modal"
                                                data-target="#basicExampleModal" class="redius"><i
                                                    class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-primary modalConveration" data-toggle="modal"
                                                data-target="#basicExampleModal3" class="redius"><i
                                                    class="fa fa-minus"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">
                                    <div class="">

                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="employeeuserid_add" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>EE-User:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="employeeuserid">
                                            <option value="">Select</option>
                                            @foreach ($listemployeeuser as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->fname }}
                                                    {{ $employee->mname }} {{ $employee->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="form-group" id="insurancecompanyid_add">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Insurance Company :</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="insurancecompanyid" readonly style="pointer-events:none;appearance:none">
                                            <option value="">Select</option>
                                            @foreach ($insuranceCompany as $Company)
                                                <option value="{{ $Company->id }}" @if($Company->id == $insurance->id) selected @endif>{{ $Company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group" id="customerid_add" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Customer:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="customerid">
                                            <option value="">Select</option>
                                            @foreach ($customers as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                    {{ $customer->mname }} {{ $customer->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group" id="agentbrokerid_add" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent
                                            / Broker:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="agentbrokerid">
                                            <option value="">Select</option>
                                            @foreach ($agentBroker as $agent)
                                                <option value="{{ $agent->id }}">{{ $agent->fname }}
                                                    {{ $agent->mname }} {{ $agent->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-10">
                                        <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>
                                    <div class="col-md-10">
                                        <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-tab-button" style="margin-left:13%">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                    <div class="col-md-2" style="width:22%">
                                        <input class="btn btn-success btn-primary1" id="recInserts" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
                                        <a class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal" style="width:13%;width:78px !important; padding:0px !important; height:26px !important ">Cancel</a>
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
    <div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
        <div class="modal-dialog" style="width:850px;">
            <form method="post" id="saveConversation" action="{{ route('employee.updatecoversationsheet_ico') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="cs_id" id="connotes_id" value="">
                <!-- Modal content-->
                <div class="modal-content" style="width:850px;">
                    <div class="modal-header">
                    <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                    <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>
                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                    <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                    <div class="modal-body" style="width:850px;">
                        <div style="max-width:700px; margin:0px auto;">
                            <div class="row mt-3" style="margin-top:20px;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Date:</strong></label>
                                            <div class="col-md-5"
                                                style="padding-left:2px!important; padding-right:0px!important">
                                                <!--<input type="text" class="form-control effective_date2"/>-->
                                                <input type="text" name="date" id="con_date"
                                                    class="form-control" value="{{ date('m/d/Y') }}"
                                                    placeholder="Date" readonly>
                                                <input type="hidden" name="ico_id" id="ico_id"
                                                    class="form-control" value="{{ $insurance->insuranceid }}"
                                                    readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3 text-right"
                                                style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>
                                            <div class="col-md-7"
                                                style="padding-right: 0px!important; padding-left: 0px;">
                                                <input type="text" name="day" id="con_day"
                                                    class="form-control" placeholder="Day"
                                                    value="{{ date('l') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3"><strong>Time:</strong></label>
                                            <div class="col-md-8" style="width: 174px;">
                                                <input type="text" name="time" id="con_time"
                                                    class="form-control" value="{{ date('g:i a') }}"
                                                    placeholder="Time" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5" style="pointer-events:none;">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right"
                                            style="width:100px;"><strong>Select:</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-8">
                                            <div class="">
                                                <select class="form-control fsc-input type_users" name="type_user"
                                                    id="type_user_edit_conversation" style="appearance:none;">
                                                    <option value="">Select</option>
                                                    <option value="EE-User">Employee / User</option>
                                                    <option value="Insurance Company">Insurance Company</option>
                                                    <option value="Customer">Customer</option>
                                                    <option value="Agent/Broker">Agent / Broker</option>
                                                </select>
                                                <input type="hidden" id="edittype_user_edit_conversation"
                                                    name="edittype_user_edit_conversation" value>
                                            </div>
                                            @if ($errors->has('type_user'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('type_user') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                                <div
                                    class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">
                                    <div class="row">
                                        <label class="control-label col-md-4"
                                            style=" text-align:right; width:122px;"><strong>Related to:</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-6">
                                            <div class="">
                                                <select class="form-control" name="conrelatedname"
                                                    id="conrelatedname_edit_conversation" required>
                                                    <option value="">Select</option>
                                                    @foreach (DB::table('relatednames')->get() as $relatedNames)
                                                        <option value="{{ $relatedNames->relatednames }}">
                                                            {{ $relatedNames->relatednames }}</option>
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
                                            <a class="btn btn-primary" data-toggle="modal"
                                                data-target="#basicExampleModal" class="redius"><i
                                                    class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-primary modalConveration" data-toggle="modal"
                                                data-target="#basicExampleModal3" class="redius"><i
                                                    class="fa fa-minus"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" id="employeeuserid_ins" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>EE-User:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="employeeuserid">
                                            <option value="">Select</option>
                                            @foreach ($listemployeeuser as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->fname }}
                                                    {{ $employee->mname }} {{ $employee->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                            <div class="form-group" id="insurancecompanyid_ins" style="pointer-events:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Insurance Company:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="insurancecompanyid" id="insurancecompanyid" style="appearance:none"
                                            >
                                            <option value="">Select</option>
                                            <option value="{{ $insurance->id }}">{{ $insurance->company_name }}
                                            </option>
                                        </select>
                                        <input type="hidden" id="insurancecompanyid" name="insurancecompanyid" value>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                            <div class="form-group" id="customerid_ins" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Customer:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="customerid">
                                            <option value="">Select</option>
                                            @foreach ($customers as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                    {{ $customer->mname }} {{ $customer->lname }}</option>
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
                                                    {{ $agent->mname }} {{ $agent->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                    </div>
                                </div>
                            </div>

                            <div class="form-tab-button" style="margin-left:28%">
                                <div class="row">
                                    <div class="col-md-2" style="width:22%">
                                        <input class="btn btn-success btn-primary1" id="recInserts" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
                                        <a class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal" >Cancel</a>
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
        <div class="modal-dialog" style="width:850px;">
            <form method="post" id="saveNotes" action="{{ route('employee.updatenotesheet') }}" class="form-horizontal"
                enctype="multipart/form-data">
                {{ csrf_field() }}

                <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
                <!-- Modal content-->
                <div class="modal-content" style="width:850px;">
                    <div class="modal-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                    <div class="modal-body" style="width:850px;">
                        <div style="max-width:700px; margin:0px auto;">
                            <div class="row mt-3" style="margin-top:20px;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Date:</strong></label>
                                            <div class="col-md-6"
                                                style="padding-left:12px!important; padding-right:0px!important;">
                                                <!--<input type="text" class="form-control effective_date2"/>-->
                                                <input type="text" name="notedate" id="note_date"
                                                    class="form-control" value="{{ date('m/d/Y') }}"
                                                    placeholder="Date" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:15px;"><strong>Day:</strong></label>
                                            <div class="col-md-6"
                                                style=" padding-right:0px!important; padding-left:0px!important;">
                                                <input type="text" name="noteday" id="note_day"
                                                    class="form-control" placeholder="Day"
                                                    value="{{ date('l') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-6"><strong>Time:</strong></label>
                                            <div class="col-md-5" style="padding-right:0px!important;">
                                                <input type="text" name="notetime" id="note_time"
                                                    class="form-control" value="{{ date('g:i a') }}"
                                                    placeholder="Time" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-5" style="pointer-events:none;">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right"
                                            style="width:110px;"><strong>Select:</strong><span class="star-required">*</span></label>
                                        <div class="col-md-8" style="width: 193px; padding-right: 0px;">
                                            <div class="">
                                                <select class="form-control fsc-input" name="notetype_user"
                                                    id="note_type_user_edit" readonly style="pointer-events:none;appearance:none">
                                                    <option>Select</option>
                                                    <option value="EE-User">Employee / User</option>
                                                    <option value="Insurance Company" selected>Insurance Company</option>
                                                    <option value="Customer">Customer</option>
                                                    <option value="Agent/Broker">Agent / Broker</option>
                                                </select>
                                                <input type="hidden" id="editnote_type_user_edit"
                                                    name="editnote_type_user_edit" value>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">
                                    <div class="row">
                                        <label class="control-label col-md-4 text-right"><strong>Related to
                                                :</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-6">
                                            <div class="">
                                                <select class="form-control" name="noterelated"
                                                    id="note_relatedname_edit" required>
                                                    <option>Select</option>
                                                    @foreach ($notesRelated as $notes)
                                                        <option value="{{ $notes->notesrelated }}">
                                                            {{ $notes->notesrelated }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if ($errors->has('notesrelated'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('notesrelated') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1"
                                            style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                                            <a href="#" class="btn btn-primary" data-toggle="modal"
                                                data-target="#basicExampleModalNotes" class="redius"><i
                                                    class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                            <a href="#" class="btn btn-primary modalsubjects"
                                                data-toggle="modal" data-target="#basicExampleModal4"
                                                class="redius"><i class="fa fa-minus"></i></a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                            <div class="form-group" id="noteinsurancecompanyid" style="pointer-events:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                    style="width:110px; text-align:right; padding-left:0px!important;"><strong>Insurance Company:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="editnoteinsurancecompanyid"
                                            id="editnoteinsurancecompanyid" style="appearance:none;">
                                            <option value="">Select</option>
                                            @foreach ($insuranceCompany as $Company)
                                                <option value="{{ $Company->id }}" @if($Company->id == $insurance->id) selected @endif>{{ $Company->company_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                            <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types
                                            of Note:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat"
                                            required>
                                            <option value="">Select</option>
                                            <option>Permenant Note</option>
                                            <option>Temporary Note</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:110px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>
                                    <div class="col-md-9" style="padding-right:10px;">
                                        <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"> </textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-tab-button" style="margin-left:28%;">
                                <div class="row">
                                    <div class="col-md-2" style="width:22%">
                                        <input class="btn btn-success btn-primary1" id="recInsert2" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
                                        <a class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal">Cancel</a>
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

    <div class="modal fade" id="exampleModalProductUpdate" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width:655px;">
            <div class="modal-content" style="width:655px;">
            <div class="modal-header icon-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Product</h4>
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                <div class="modal-body" style="width:600px;margin-left:4%;">
                    <form action="{{ route('employee.insurance.product.save') }}" method="post" role="form"
                        id="productInsuranceAdd" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            <div class="panel panel-default btn-set-panel product_industry_modal">
                                <div class="industry_title" style="width:100%;"> Industry List </div>
                            </div>
                            <input type="hidden" name="insurance_id" id="insurance_id"
                                value="{{ $insurance->id }}">
                            <input type="hidden" name="product_type" id="product_type" value="Commercial">
                            @foreach ($industries_list as $pro)
                                <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">
                                        <h4 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-parent="#accordion" href="#collapse-product-{{ $pro->id }}"
                                                aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">
                                                {{ ucwords($pro->name) }}</a>
                                        </h4>
                                    </div>
                                    <div id="collapse-product-{{ $pro->id }}" class="panel-collapse collapse"
                                        role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">
                                        <div class="panel-body">

                                            <!--<ul id="ul" style="list-style-type: none;">-->
                                            <div class="col-md-12" style="padding:0px;">

                                                <table class="table table-bordered dataTable no-footer">
                                                    <thead>
                                                        <tr role="row">
                                                            <th>No</th>
                                                            <th>Product Name</th>
                                                            <th style="width:15%;">Capacity</th>
                                                            <th style="width:15%;">Country</th>
                                                            <th style="width:15%;">Add State</th>
                                                            <th style="width:8%;">State</th>
                                                            <th style="width:13%;">Select</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $i = 1; ?>
                                                        @foreach ($product1 as $key => $cate)
                                                            @if ($cate->industry_id == $pro->id)
                                                                <?php
                                                                $product_state_list = DB::table('insurance_state_product')
                                                                    ->where('product_id', $cate->id)
                                                                    ->get();
                                                                    $i = 1;
                                                                $state_list = DB::table('product_state_master')
                                                                    ->where('product_id', $cate->id)
                                                                    ->get();
                                                                $insurance_product = DB::table('insurance_product')
                                                                    ->where('insurance_id', $insurance->id)
                                                                    ->where('industry_id', $cate->industry_id)
                                                                    ->where('product_id', $cate->id)
                                                                    ->get(); ?>
                                                                @if ($insurance_product->count() == 0)
                                                                
                                                                    <tr class="odd">
                                                                        <td style="text-align: center">{{ $i }}</td>
                                                                        <td>{{ ucwords($cate->productname) }}</td>
                                                                        <td>{{ ucwords($cate->product_capacity) }}</td>
                                                                        <td style="text-align:center;">
                                                                            {{ ucwords($cate->country) }}</td>
                                                                        <td style="text-align:center;">
                                                                            <a href="#" class="btn-action"
                                                                                data-toggle="modal"
                                                                                data-target="#saveProductSave{{ $cate->id }}"><i
                                                                                    class="fa fa-plus"></i></a>
                                                                        </td>
                                                                        <td style="text-align:center;">
                                                                            <a class="btn-action" data-toggle="popover"
                                                                                title="State"
                                                                                id="show_state{{ $cate->id }}"
                                                                                data-placement="top" data-content="-"><i
                                                                                    class="fa fa-eye"></i></a>
                                                                        </td>
                                                                        <td
                                                                            style="width:13%;padding: 5px;text-align: center;">
                                                                            <!-- {{ $cate->id }} -->
                                                                            <input type="checkbox" 
                                                                                name="insu[insurance_product_id][]"
                                                                                id="insurance_product_id{{ $cate->id }}"
                                                                                value="{{$cate->id}}" onchange="checkState({{$cate->id}});">
                                                                            <input type="hidden"
                                                                                name="insu[product_states][]"
                                                                                id="product_states{{ $cate->id }}"
                                                                                value="">
                                                                        </td>
                                                                    </tr>
                                                                    <?php $i++; ?>
                                                                @endif
                                                                <div class="modal fade save_product_modal"
                                                                    id="saveProductSave{{ $cate->id }}"
                                                                    tabindex="-1" role="dialog"
                                                                    aria-labelledby="exampleModalLabel"
                                                                    aria-hidden="true">
                                                                    <div class="modal-dialog" role="document">
                                                                        <div class="modal-content">
                                                                            <!-- Modal Header -->
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="exampleModalLabel"><strong>Add State Product</strong>
                                                                                </h5>
                                                                            </div>
                                                                            <!-- Modal body -->
                                                                            <div class="modal-body"
                                                                                style="width: 100%;">
                                                                                <input type="hidden" name="product_id"
                                                                                    id="product_id" value="">
                                                                                <input type="hidden" name="industryid"
                                                                                    id="industryid" value="">
                                                                                <input type="hidden"
                                                                                    name="productIndustryName"
                                                                                    id="productIndustryName"
                                                                                    value="">
                                                                                <div class="form-group">
                                                                                    <div class="col-sm-4">
                                                                                        <label for="productname">Select
                                                                                            State :</label>
                                                                                    </div>
                                                                                    <!--                                                                <div class="col-sm-8 checkallboxEdit" style="margin-top:5px; display:none;" id="checkallboxEdit">
                                                                            <label for="productname"></label>
                                                                            <input type="checkbox" value="" name="checkAll" id="checkAll" class="checkAll">  <lable>check all</lable>
                                                                        </div>-->
                                                                                </div>
                                                                                <form action="" method="post" id="SaveProductForm{{ $cate->id }}">
                                                                                {{csrf_field()}}
                                                                                    <div class="form-group">
                                                                                        <div class="col-sm-12 country_namelist_edit_state">
                                                                                            @foreach ($state_list as $key => $slist)
                                                                                                <label for="State{{ $key }}" class="checkbox-inline"style="font-weight: 700;">
                                                                                                    <input type="checkbox" id="State{{ $key }}" name="states[{{ $cate->id }}][]" value="{{ $slist->state_code }}" class="product_type tab-check">{{ $slist->state_code }}
                                                                                                </label>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group" style="margin:72px 0 0 0;">
                                                                                        <div class="row">
                                                                                            <div class="col-sm-2" style="width:26%;">
                                                                                                <input type="button" class="btn btn_new_save AddStates" id="AddStates" value="Add" onclick="saveProductState({{ $cate->id }},'{{ $cate->country }}',{{ $insurance->id }},'Commercial',{{ $cate->industry_id }})">
                                                                                            </div>
                                                                                            <div class="col-md-2" style="padding-left:0px;width:24%">
                                                                                                <a class="btn btn-danger btn_new_cancel closeModal">Cancel</a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                                
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <script>
                                                                    $(document).ready(function() {
                                                                        $('.closeModal').click(function () {
                                                                            $('#saveProductSave{{ $cate->id }}').modal('hide');
                                                                        });
                                                                        
                                                                        $('#SaveProductForm{{ $cate->id }}').validate({
                                                                                rules: {
                                                                                    'states[]': {
                                                                                        required: true
                                                                                    }
                                                                                },
                                                                                messages: {
                                                                                    'states[]': {
                                                                                        required: "Please select atleast 1 state."
                                                                                    }
                                                                                },
                                                                                errorPlacement: function (error, element) {
                                                                                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                                                                                    error.insertAfter(element.next('.select2-container'));
                                                                                    } else if (element.parent('.input-group').length) {
                                                                                    error.insertAfter(element.parent());
                                                                                    }
                                                                                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                                                                                    error.insertAfter(element.parent().parent());
                                                                                    }
                                                                                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                                                                                    error.appendTo(element.parent().parent());
                                                                                    }
                                                                                    else {
                                                                                    error.insertAfter(element);
                                                                                    }
                                                                                }
                                                                            })

                                                                    });
                                                                    </script>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- panel-group -->
                            @endforeach
                            <div class="form-group" style="margin:13px 0;">
                                <div class="col-md-12 col-md-offset-3" style="margin-left:26%">
                                    <div class="row">
                                        <div class="col-md-2" style="padding-left:0px;width:24%">
                                        <input type="submit" class="btn btn-success btn-primary1" id="addProductInfo"
                                            name="submit" value="Save">
                                        </div>

                                        <div class="col-md-2" style="padding-left:0px;width:24%">
                                            <a data-dismiss="modal" style="width:100%" class="btn btn-danger btn_new_cancel">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!--Modal Notes Start-->
<div id="myModalnotes" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width:800px;">
    <form method="post" id="addNotes" action="{{route('employee.addnotesrelated')}}" class="form-horizontal" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <input type="hidden" id="moduletoredirect_note" name="moduletoredirect_note">
    
    <!-- Modal content-->
    <div class="modal-content" style="width:800px; padding: 0 !important;">
      <div class="modal-header icon-header">
        <span class="pull-left col-md-4 NoteTitleLeft" style="font-weight:700;">{{$insurance->insuranceid}}</span>
        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Note</h4>
        <span class="pull-right col-md-4 NoteTitleRight" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
        <button type="button" class="close" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
      </div>
      <div class="modal-body" style="width:800px;">
          <div style="max-width:700px; margin:0px auto;">
       <div class="row mt-3" style="margin-top:20px;">
           <div class="col-md-4">
               <div class="form-group">
               <div class="row">
                   <label class="control-label col-md-5 text-right"  style="width:120px;padding-right:28px!important;" ><strong>Date:</strong></label>
                   <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">
                    <!--<input type="text" class="form-control effective_date2"/>-->
                    <input type="text" name="notedate" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                   </div>
               </div>
               </div>
           </div>
            <div class="col-md-4">
                <div class="form-group">
                <div class="row">
               <label class="control-label col-md-5 text-right" style="padding-right:15px;"><strong>Day:</strong></label>
               <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">
               <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
               </div>
               </div>
               </div>
           </div>
            <div class="col-md-4">
                <div class="form-group">
                <div class="row">
                   <label class="control-label col-md-6"><strong>Time:</strong></label>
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
            <label class="control-label col-md-3 text-right" style="width:120px;"><strong>Select:</strong> <span class="star-required">*</span></label>
                <div class="col-md-8" style="width: 180px; padding-right: 0px;">
                    <div class="">
                    <select class="form-control fsc-input" name="notetype_user" id="notetype_user" required>
                        <option value="">Select</option>
                        <option>EE-User</option>
                        <option selected>Insurance Company</option>
                        <option>Customer</option>
                        <option>Agent/Agency</option>
                    </select>
                    </div>
                </div>
              
            </div>
       </div>
       <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">
           <div class="row">
                <label class="control-label col-md-4 text-right"><strong>Related to :</strong> <span class="star-required">*</span></label>
                   <div class="col-md-6">
                       <div class="">
                        <select class="form-control" name="noterelated" id="notesrelatedname" required>
                              <option value="">Select</option>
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
                   <div class="col-md-1" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; 
                       <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                   </div>
           </div>
       </div>
       
       </div>
       
       <div class="form-group" id="noteemployeeuserid" style="display:none;">
            <div class="row">
            <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>EE-User:</strong> <span class="star-required">*</span></label>
                <div class="col-md-5">
                    <select class="form-control" name="noteemployeeuserid" >
                        <option value="">Select</option>
                        @foreach($listemployeeuser as $employee)
                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                        @endforeach      
                    </select>
                </div>
               
            </div>
       </div>
       
       <div class="form-group" id="noteinsurancecompanyid">
            <div class="row">
            <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Insurance Company :</strong> <span class="star-required">*</span></label>
                <div class="col-md-5">
                    <select class="form-control" name="noteinsurancecompanyid" id="noteinsurancecompany">
                        <option value="">Select</option>
                        @foreach($insuranceCompany as $Company)
                            <option value="{{$Company->id}}" @if($Company->id == $insurance->id) selected @endif>{{$Company->company_name}}</option>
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
       
        <div class="form-group">
            <div class="row">
                <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Types of Note: <span class="star-required">*</span></strong></label>
                <div class="col-md-5">
                    <select class="form-control" name="notesrelatedcat" id="notesrelatedcat" required>
                        <option value="">Select</option>
                        <option>Permenant Note</option>
                        <option>Temporary  Note</option>
                    </select>
               </div>
            </div>
       </div>
       
        <div class="form-group">
           <div class="row">
                <label class="control-label col-md-3" style="width:120px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>
                   <div class="col-md-10" style="padding-right:10px;">
                  <textarea rows="3" cols="12" class="form-control" name="notes"> </textarea>
                   </div>
           </div>
       </div>
       
        <div class="form-tab-button" style="margin-left:26%">
            <div class="row">
                <div class="col-md-2" style="width:22%">
                    <input class="btn btn-success btn-primary1" id="recInsert2" type="submit" name="submit" value="Save">
			    </div>
				<div class="col-md-2" style="width:22%">
					<a class="btn btn-danger btn_new_cancel" style="width:100%" data-dismiss="modal">Cancel</a>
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


<div class="modal fade" id="exampleModalProductUpdate1" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width:655px;">
            <div class="modal-content" style="width:655px;">
            <div class="modal-header icon-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Product</h4>
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                <div class="modal-body" style="width: 600px;margin-left:4%;">
                    <form action="{{ route('updateStateInsuranceProduct') }}" name="productEdit" method="post"
                        id="productEdit" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <input type="hidden" name="insurance_state_product_id" id="insurance_state_product_id"
                            value="">
                        <input type="hidden" name="product_id" id="product_id" value="">
                        <input type="hidden" name="industryid" id="industryid" value="">
                        <input type="hidden" name="insuranceId" id="insuranceId" value="{{ $insurance->id }}">
                        <input type="hidden" name="country" id="countryEditInsurance" value="">
                        <input type="hidden" name="productIndustryName" id="productIndustryName" value="">
                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-sm-4">
                                <label for="producttype">Product Type</label>
                            </div>
                            <div class="col-sm-8" style="margin-top:5px;">
                                <select class="form-control" id="producttype_edit" name="producttype_edit" disabled>
                                    <option value="">Select Type</option>
                                    <option value="Personal">Personal</option>
                                    <option value="Commercial">Commercial (Business)</option>
                                    <option value="Life">Life</option>
                                    <option value="Health">Health</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_div">
                            <div class="col-sm-4">
                                <label for="industry_name">Industry Name</label>
                            </div>
                            <div class="col-sm-8" style="margin-top:5px;">
                                <select class="form-control" id="industryname_edit" name="industryname_edit" disabled>
                                    <option value="">Select Industry</option>
                                    @foreach ($industries_list as $prod1)
                                        <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-4">
                                <label for="productname_edit">Product Name</label>
                            </div>
                            <div class="col-sm-8" style="margin-top:5px;">
                                <input type="text" class="form-control" id="productname_edit"
                                    name="productname_edit" placeholder="Enter Product Name" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                                <label for="product_capacity_edit">Product Capacity</label>
                            </div>
                            <div class="col-sm-8" style="margin-top:5px;">
                                <input type="text" class="form-control" id="product_capacity_edit"
                                    name="product_capacity_edit" placeholder="Enter Product Capacity" disabled>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                                <label for="country_edit">Country</label>
                            </div>
                            <div class="col-sm-8" style="margin-top:5px;">
                                <select name="country_edit" id="country_edit" data-country="" class="form-control"
                                    placeholder="Country" disabled>
                                    <option value="">Country</option>
                                    @foreach (App\admin\Country::get() as $con)
                                        <option value="{{ $con->code }}">{{ ucwords($con->code) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-4">
                                <label for="state">Select State :</label>
                            </div>
                            <div class="col-sm-8 checkallboxEdit" style="margin-top:5px; display:none;"
                                id="checkallboxEdit">
                                <label for="checkAll"></label>
                                <input type="checkbox" value="" name="checkAll" id="checkAll"
                                    class="checkAll">
                                <lable>check all</lable>
                            </div>
                        </div>
                        <div class="form-group">
                            <!--<div class="col-sm-12">-->
                            <div class="country_namelist_edit"></div>
                            <!--</div>-->
                        </div>
                        <div class="form-group" style="margin:13px 0;">
                            <div class="col-md-12 col-md-offset-3" style="margin-left:27%;">
                                <div class="row">
                                    <div class="col-md-2" style="padding-left:0px;width:24%">
                                    <input type="submit" class="btn btn-success btn-primary1 updateProduct" id="updateProduct" value="Update">
                                    </div>

                                    <div class="col-md-2" style="padding-left:0px;width:24%">
                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--Modal Notes End-->
    <!-- Start License edit -->
    <div id="editLicense" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
            <div class="modal-header icon-header">
                <span class="pull-left col-md-3" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                <h4 class="modal-title col-md-6" style="font-weight:700;">Edit License</h4>
                <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
            </div>
                <form method="post">
                    {{ csrf_field() }}
                    <div class="modal-body" style="width:800px;">
                        <input name="editlicenseid" value="" type="hidden"
                            placeholder="" id="editlicenseid" class="form-control">
                        <input name="edit_ins_id" value="" type="hidden"
                            placeholder="" id="edit_ins_id" class="form-control">
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Country : </label>
                                <div>
                                <select name="edit_country" id="edit_country"
                                        data-country="USA"
                                        class="form-control bfh-countries countryId"
                                        placeholder="State" style="pointer-events:none;appearance:none" readonly>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>State : </label>
                                <div>
                                <select id="edit_state" name="edit_state"
                            class="form-control bfh-states"
                            data-country="edit_country"
                            data-state="GA" placeholder="State">

                        </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>License No : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        id="edit_license_no" name="edit_license_no" value="">
                                </div>
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-12 col-md-offset-4">
                                <div class="row">
                                    <div class="col-md-2" style="padding-left:0px;width:19%;">
                                        <input type="button" class="btn btn-success btn-primary1"
                                            id="editLicenseInfo" name="submit"
                                            value="Save">
                                    </div>
                                    <div class="col-md-2" style="padding-left:0px;width:19%;">
                                        <a data-dismiss="modal"
                                            class="btn btn-danger btn_new_cancel"> Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End License edit -->
    <!-- start question information -->
    <div id="editQuestion" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
            <div class="modal-header icon-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Question</h4>
                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
            </div>
                <form method="post" id="editQuestionForm">
                    {{ csrf_field() }}
                    <div class="modal-body" style="width:800px;">
                        <input name="editquestionid" value="" type="hidden"
                            placeholder="" id="editquestionid" class="form-control">
                        <input name="edit_ins_id" value="" type="hidden"
                            placeholder="" id="edit_ins_id" class="form-control">
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Question : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        id="edit_question"
                                        name="edit_question" value="">
                                </div>
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-12 col-md-offset-4">
                                <div class="row" style="margin-left: -29px;">
                                    <div class="col-md-2" style="width:22%">
                                        <input type="button" class="btn btn-success btn-primary1"
                                            id="editQuestionInfo" name="submit"
                                            value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
                                        <a data-dismiss="modal" style="width:100%"
                                            class="btn btn-danger btn_new_cancel"> Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end question information -->

    <!-- start edit bond information -->
    <div id="editBond" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:850px;">

            <!-- Modal content-->
            <div class="modal-content note" style="width:850px;">
            <div class="modal-header icon-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{$insurance->insuranceid}}</span>
                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Bond</h4>
                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$insurance->company_name}}</span>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
            </div>
                <form method="post" id="editBondForm">
                    {{ csrf_field() }}
                    <div class="modal-body" style="width:800px;">
                        <input name="editbondid" value="" type="hidden" placeholder="" id="editbondid" class="form-control">
                        <input name="edit_bond_ins_id" value="" type="hidden"
                            placeholder="" id="edit_bond_ins_id" class="form-control">
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>State : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        id="edit_bond_state"
                                        name="edit_bond_state" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Bond Type : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        id="bond_category"
                                        name="bond_category" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Type of Category : </label>
                                <div>
                                <input type="text" class="form-control"
                                        id="type_of_bond"
                                        name="type_of_bond" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Type of Bond : </label>
                                <div>
                                <input type="text" class="form-control"
                                        id="obilgee_name"
                                        name="obilgee_name" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Commission Rate : </label>
                                <div>
                                    <input type="text" class="form-control"
                                        id="commission_rate"
                                        name="commission_rate">
                                </div>
                            </div>
                        </div>
                        <div class="form-tab-button">
                            <div class="col-md-12 col-md-offset-4">
                                <div class="row" style="margin-left: -29px;">
                                    <div class="col-md-2" style="width:22%">
                                        <input type="button" class="btn btn-success btn-primary1"
                                            id="editBondInfo" name="submit"
                                            value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
                                        <a data-dismiss="modal"
                                            class="btn btn-danger btn_new_cancel"> Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="{{URL::asset('public/admincss/js/')}}/jquery.prefix-input.js"></script>
    <script>

            $(document).ready(function() {
                $('#ChangeTab li a').on('click',function() {
                    var redirect_tab = $(this).attr('href');
                    var avoid = '#';
                    redirect_tab = redirect_tab.replace(avoid,'');
                    $('#redirect_tab').val(redirect_tab);
                });
                $('#insuranceCompanyNote').on('click',function() {
                    $('.NoteTitleLeft').html('{{$insurance->insuranceid}}');
                    $('.NoteTitleRight').html('{{$insurance->company_name}}');
                    $('#notetype_user').val('Insurance Company');
                    $('#notetype_user').attr('style','pointer-events:none');
                    $('#notetype_user').attr('readonly','readonly');
                    $('#noteinsurancecompanyid').show();
                    $('#noteinsurancecompany').val("{{$insurance->id}}");
                    $('#noteinsurancecompany').attr('style','pointer-events:none');
                    $('#noteinsurancecompany').attr('readonly','readonly');
                    $('#moduletoredirect_note').val('insurance');
                });
                $("select#itype").change(function() {

                    var selectedCountry = $(this).children("option:selected").val();

                    var color = $("option:selected", this).attr("class");
                    // alert(color);
                    $("#itype").attr("class","form-control "+color);
                    // $("#itype").blur(); 
                    var val = $(this).val();
                if(val == 'Denied')
                {
                    $('.reason_denied').show();
                }
                else
                {
                    $('.reason_denied').hide();
                }
                });
                $("select#application_status").change(function() {

                    var selectedCountry = $(this).children("option:selected").val();

                    var color = $("option:selected", this).attr("class");
                    // alert(color);
                    $("#application_status").attr("class","form-control "+color);
                    // $("#application_status").blur(); 
                    $('#itype').val(this.val());
                });

            });
        </script>
        <script>
$(function() {
   $('#addNotes').validate({ // initialize the plugin
       rules: {
            noterelated:{
                required:true,
            },
           notetype_user: {
               required: true,
           },
           noteinsurancecompanyid:{
            required: function() {
                if($('#notetype_user').val() == 'Insurance Company')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           noteemployeeuserid:{
            required: function() {
                if($('#notetype_user').val() == 'EE-User')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           notecustomerid:{
            required: function() {
                if($('#notetype_user').val() == 'Customer')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           noteagentagency:{
            required: function() {
                if($('#notetype_user').val() == 'Agent/Agency')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           notesrelatedcat:{
            required:true,
           }
       },
       messages: {
        noterelated: {
            required: "This field is required.",
        },
           notetype_user:{
               required : "This field is required.",
           },
           noteinsurancecompanyid:{
               required : "This field is required.",
           },
           noteemployeeuserid:{
               required : "This field is required.",
           },
           notecustomerid:{
               required : "This field is required.",
           },
           noteagentagency:{
               required : "This field is required.",
           },
           notesrelatedcat:{
               required : "This field is required.",
           },
       },
   });
   $('#saveNotes').validate({ // initialize the plugin
       rules: {
            noterelated:{
                required:true,
            },
           notetype_user: {
               required: true,
           },
           noteinsurancecompanyid:{
            required: function() {
                if($('#notetype_user').val() == 'Insurance Company')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           noteemployeeuserid:{
            required: function() {
                if($('#notetype_user').val() == 'EE-User')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           notecustomerid:{
            required: function() {
                if($('#notetype_user').val() == 'Customer')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           noteagentagency:{
            required: function() {
                if($('#notetype_user').val() == 'Agent/Agency')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           notesrelatedcat:{
            required:true,
           }
       },
       messages: {
        noterelated: {
            required: "This field is required.",
        },
           notetype_user:{
               required : "This field is required.",
           },
           noteinsurancecompanyid:{
               required : "This field is required.",
           },
           noteemployeeuserid:{
               required : "This field is required.",
           },
           notecustomerid:{
               required : "This field is required.",
           },
           noteagentagency:{
               required : "This field is required.",
           },
           notesrelatedcat:{
               required : "This field is required.",
           },
       },
   });
   $('#AddConversation').validate({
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
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
            error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
            error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
            error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
            error.appendTo(element.parent().parent());
            }
            else {
            error.insertAfter(element);
            }
        }
    });
   $('#saveConversation').validate({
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
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
            error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
            error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
            error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
            error.appendTo(element.parent().parent());
            }
            else {
            error.insertAfter(element);
            }
        }
    });
});
</script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#addRatingForm').validate({
                rules: {
                    ins_rating_company: {
                        required: true
                    },
                    ins_as_of_rating: {
                        required: true
                    }
                },
                messages: {
                    ins_rating_company: {
                        required: "This field is required."
                    },
                    ins_as_of_rating: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#editRatingForm').validate({
                rules: {
                    edit_rating_company: {
                        required: true
                    },
                    edit_as_of_rating: {
                        required: true
                    }
                },
                messages: {
                    edit_rating_company: {
                        required: "This field is required."
                    },
                    edit_as_of_rating: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#addQuestionForm').validate({
                rules: {
                    ins_question: {
                        required: true
                    }
                },
                messages: {
                    ins_question: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#editQuestionForm').validate({
                rules: {
                    edit_question: {
                        required: true
                    }
                },
                messages: {
                    edit_question: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#addCommissionForm').validate({
                rules: {
                    commission_insurance_company: {
                        required: true
                    },
                    commission_type_of_billing: {
                        required: true
                    },
                    ins_commission_rate: {
                        required: true
                    }
                },
                messages: {
                    commission_insurance_company: {
                        required: "This field is required."
                    },
                    commission_type_of_billing: {
                        required: "This field is required."
                    },
                    ins_commission_rate: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#editCommissionForm').validate({
                rules: {
                    edit_commission_insurance_company: {
                        required: true
                    },
                    edit_commission_type_of_billing: {
                        required: true
                    },
                    edit_ins_commission_rate: {
                        required: true
                    }
                },
                messages: {
                    edit_commission_insurance_company: {
                        required: "This field is required."
                    },
                    edit_commission_type_of_billing: {
                        required: "This field is required."
                    },
                    edit_ins_commission_rate: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#editBondForm').validate({
                rules: {
                    commission_rate: {
                        required: true
                    }
                },
                messages: {
                    commission_rate: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $("#rating_company_website").keyup(function(e) {
                var oldvalue = $(this).val();
                var field = this;
                if (field.value.indexOf('http://') === -1 &&
                    field.value.indexOf('https://') === -1) {
                    $(field).val('http://');
                }
                });
            $("#website").keyup(function(e) {
                var oldvalue = $(this).val();
                var field = this;
                if (field.value.indexOf('http://') === -1 &&
                    field.value.indexOf('https://') === -1) {
                    $(field).val('http://');
                }
                });
            $('#ajax3').validate({
                rules: {
                    rating_company_name: {
                        required: true
                    },
                    rating_company_website: {
                        required: true,
                        url: true
                    }
                },
                messages: {
                    rating_company_name: {
                        required: "This field is required."
                    },
                    rating_company_website: {
                        required: "This field is required.",
                        url: "Please enter valid url"
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#ajax4').validate({
                rules: {
                    requirement: {
                        required: true
                    }
                },
                messages: {
                    requirement: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#AddLicenseForm').validate({
                rules: {
                    license_country: {
                        required: true
                    },
                    license_state: {
                        required: true
                    },
                    license_no: {
                        required: true
                    }
                },
                messages: {
                    license_country: {
                        required: "This field is required."
                    },
                    license_state: {
                        required: "This field is required."
                    },
                    license_no: {
                        required: "This field is required."
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                }
            });
            $('#editInsurance').validate({ // initialize the plugin
                rules: {
                    itype: {
                        required: true
                    },
                    company_name: {
                        required: true,
                    },
                    type_of_insurance_company: {
                        required: true,
                    },
                    address:{
                        required : true,
                    },
                    city:{
                        required : true,
                    },
                    state:{
                        required : true,
                    },
                    zip:{
                        required : true,
                    },
                    telephone1: {
                        required: true,
                    },
                    country: {
                        required: true,
                    },
                    telephone_type1: {
                        required: true,
                    },
                    email: {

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
                                    url: "{{ route('insurance.emailValidation') }}",
                                    data: {
                                        email: email,
                                        id: id,
                                    },
                                    dataType: "json",
                                    success: function(result, status, xhr) {
                                        if (result['email'] === email) {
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
                    website: {
                        required: true,
                        url: true
                    },
                    application_through_link: {
                        url: true,
                    }
                },
                messages: {
                    itype: {
                        required: "This field is required"
                    },
                    company_name: {
                        required: "This field is required.",
                    },
                    type_of_insurance_company: {
                        required: "This field is required.",
                    },
                    address:{
                        required : "This field is required.",
                    },
                    city:{
                        required : "This field is required.",
                    },
                    state:{
                        required : "This field is required.",
                    },
                    zip:{
                        required : "This field is required.",
                    },
                    telephone1: {
                        required: "This field is required.",
                        pattern: "Please enter numbers only",
                    },
                    country: {
                        required: "This field is required.",
                    },
                    telephone_type1: {
                        required: "This field is required.",
                    },
                    email: {
                        required: "This field is required.",
                    },
                    website: {
                        required: "This field is required.",
                        url: "Please enter valid url"
                    },
                    application_through_link: {
                        url: "Please enter valid url"
                    }
                },
                errorPlacement: function (error, element) {
                    if(element.hasClass('select2') && element.next('.select2-container').length) {
                    error.insertAfter(element.next('.select2-container'));
                    } else if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                    }
                    else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
                    error.insertAfter(element.parent().parent());
                    }
                    else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
                    error.appendTo(element.parent().parent());
                    }
                    else {
                    error.insertAfter(element);
                    }
                    $(element).parent().parent().find('.Req_S').show();
                }
            });
            $('input').on('change',function() {
      var input = $(this).val();
      var name = $(this).attr('name');
      if(input)
      {
         if(name == 'city' || name == 'zip')
         {
            var city = $('#city').val();
            var state = $('#state').val();
            var zip = $('#zip').val();
            if(city !== '' && state !== '' && zip !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'telephone1' || name == 'ext1')
         {
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            var ext1 = $('#ext1_1').val();
            if(telephone_type1 == 'Office')
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
            else
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
         }
         else
         {
            $(this).parent().parent().find('.Req_S').hide();
         }
      }
      else
      {
         if(name == 'city' || name == 'zip' || name == 'telephone1')
         {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
         }
         else
         {
            $(this).parent().parent().find('.Req_S').show();
         }
      }
   });
   $('textarea').on('change',function() {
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
         if(name == 'state')
         {
            var city = $('#city').val();
            var state = $('#state').val();
            var zip = $('#zip').val();
            if(city !== '' && state !== '' && zip !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
         }
         else if(name == 'telephone_type1')
         {
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            // alert(telephone_type1);
            if(telephone_type1 == 'Office')
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
            else
            {
               if(telephone1 !== '' && telephone_type1 !== '')
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').hide();
               }
               else
               {
                  $(this).parent().parent().parent().parent().find('.Req_S').show();
               }
            }
         }
         else
         {
            $(this).parent().parent().find('.Req_S').hide();
         }
      }
      else
      {
         if(name == 'state' || name == 'telephone_type1')
         {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
         }
         else
         {
            $(this).parent().parent().find('.Req_S').show();
         }
      }
   });
        });
    </script>
    <script>
        window.pressedfed_file = function(){
                var b = document.getElementById('application_document');
                if(b.value == "")
                {
                    tax_fed_file12.innerHTML = "Choose file";
                    $("#photo_file1").html('Choose file');
                }
                else
                {
                    var theSplit = b.value.split('\\');
                    $("#photo_file1").html(theSplit[theSplit.length-1]);
                }
            };
        $(document).ready(function() {
            $('.select2').select2();
            $('.datepicker').datepicker();
            
            $('#application_status').on('change',function() {
                var val = $(this).val();
                if(val == 'Hold By DMI' || val == 'Denied' || val == 'Hold by Ins Co')
                {
                    $('.reason_hold_reject').show();
                }
                else
                {
                    $('.reason_hold_reject').hide();
                }
            });
            $('#application_through').on('change',function() {
                var val = $(this).val();
                if(val)
                {
                    if(val == 'Email Submission')
                    {
                        $('.paper_submission').hide();
                        $('#application_through_link').show();
                        $('#application_through_link').attr('placeholder','Enter Email');
                        $('.other_submission').hide();
                    }
                    else if(val == 'Online Submission')
                    {
                        $('.paper_submission').hide();
                        $('#application_through_link').show();
                        $('#application_through_link').attr('placeholder','Enter URL');
                        $('.other_submission').hide();
                    }
                    else if(val == 'Other')
                    {
                        $('.other_submission').show();
                        $('.paper_submission').show();
                        $('#application_through_link').hide();
                    }
                    else
                    {
                        $('#application_through_link').hide();
                        $('.paper_submission').show();
                        $('.other_submission').hide();
                    }
                }
            });
        });
        $(document).on("click", ".exampleModalProduct1", function() {
            var productId = $(this).data('id');
            var productName = $(this).data('productname');
            var productCapacity = $(this).data('productcapacity');
            var productCountry = $(this).data('countryname');
            var productIndustryId = $(this).data('industryid');
            var insuranceId = $("#iid").val();
            var productIndustryName = $(this).data('industryname');
            var productType = $(this).data('producttype');

            $(".modal-body #producttype_edit").val(productType);
            $(".modal-body #productname_edit").val(productName);
            $(".modal-body #product_capacity_edit").val(productCapacity);
            $(".modal-body #country_edit").val(productCountry);
            $(".modal-body #product_id").val(productId);
            $(".modal-body #industryid").val(productIndustryId);
            $(".modal-body #countryEditInsurance").val(productCountry);
            $(".modal-body #productIndustryName").val(productIndustryName);

        });

        $(document).on('click', '.exampleModalProduct1', function() {
            var country_name = $(this).data('countryname');
            var productId = $(this).data('id');
            // var insuranceId = $("#iid").val();
            var insuranceId = '{{ $insurance->id }}';
            $.ajax({
                url: "{{ route('employee.stateNameEditInsurance') }}",
                mehtod: "get",
                data: {
                    country_name: country_name,
                    productId: productId,
                    insuranceId: insuranceId,
                },
                success: function(data) {
                    $('.country_namelist_edit').empty();
                    $('#checkallboxEdit').show();
                    $('.country_namelist_edit').append(data.statecount);

                }
            })
        });
        $("#addProductInfo").click(function(e) {
            //    alert('Please check atleast one product.');
            var group = $('input[name="insu[product_states][]"]');
            var form_submit = false;
            group.each(function(element, index) {
                console.log(index);
                console.log(index.value);
                if (index.value != "") {
                    form_submit = true;
                }
            });
            if (form_submit == false) {
                alert('Please check atleast one product.');
                e.preventDefault(e);
            }
        });
        $("#addBondInfo").click(function(e) {
            //    alert('Please check atleast one product.');
            var group = $('input[name="bond_commission[]"]');
            var form_submit = false;
            group.each(function(element, index) {
                console.log(index);
                console.log(index.value);
                if (index.value != "") {
                    form_submit = true;
                }
            });
            if (form_submit == false) {
                alert('Please check atleast one product.');
                e.preventDefault(e);
            }
        });

        function checkState(productId) {
            var states = $('#show_state' + productId).attr('data-content');
            if(states == '-')
            {
                alert('Please select state first');
                $(this).attr('checked', false); 
                event.target.checked = false
            }
        }

        function saveProductState(productId, countryName, insuranceId, productType, industryId) {
            
            var checked = [];
            $("input[name='states[" + productId + "][]']:checked").each(function() {
                checked.push($(this).val());
            });

            if (checked.length === 0) {
                alert("Please check atleast one state");
                return false;
            } else {
                var states = checked.join(', ').toString();
                $('#product_states' + productId).val(states);
                $('#show_state' + productId).attr('data-content', states);
                $('#insurance_product_id' + productId).removeAttr('disabled');
                $('#insurance_product_id' + productId).prop("checked", true);
                if(states != null)
                {
                    $('#insurance_product_id' + productId).removeAttr('disabled');
                }                
                $("#saveProductSave" + productId).modal('hide');
            }
            
        
            
        }
        $('.checkAll').change(function() {
            console.log('fdg');
            if (this.checked) {
                $(".country_namelist_edit input[type=checkbox]").prop('checked', $(this).prop('checked'));
            }
            if (!this.checked) {
                $(".country_namelist_edit input[type=checkbox]").prop("checked", false);
            }
            $('.checkAll').val(this.checked);
        });
        $(document).ready(function() {
            // Obtain hash value from the url
            var hash = window.location.hash;
            //  console.log(hash);
            // Try to find a nav-tabs with the hash
            var hashNavLink = $('.nav-tabs[href="' + hash + '"]');
            if (hash.split('#')[1] == '3') {
                $('#1').removeClass('active');
                $('#3').addClass('active');
            }
            if (hash.split('#')[1] == '10') {
                $('#1').removeClass('active');
                $('#10').addClass('active');
            }
            // If there is no link with the hash, take default link
            if (hashNavLink.length === 0) {
                hashNavLink = $('.nav-tabs[href="#1"]');
            }

            hashNavLink.addClass('active');
        });
    </script>
    <script>
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });
    </script>
    <script>
        $("#navClick li").click(function() {
            $('.navActive').removeClass('active in');
            var activeClass = $(this).attr('data-id');
            //    console.log(activeClass);
            $('#' + activeClass + '1').addClass('active in');
        });
        $("#tabbed").tabs();
        $("input.tab-check").change(function() {
            $("a[href='#" + this.value + "1']").parent().toggle();
            $("a[href='#" + this.value + "1']").parent().removeClass('active');
            $('#' + this.value + '1').removeClass('active in');
            //    $("a[href='#" + this.value + "1']").removeClass('active');
            //    $("#" + this.value).toggle();
        });

        $("#cont_telephone_number1").mask("(999) 999-9999");
        $("#cont_telephone_number2").mask("(999) 999-9999");
        
    </script>

    <script>
        $(document).ready(function() {
            var id = $(".countryId").val();
            if (id == 'USA') {
                $(".phone").mask("(999)-999-9999");
                $("#telephone1").mask("(999)-999-9999");
                $("#telephone2").mask("(999)-999-9999");
                $("#fax").mask("(999)-999-9999");
                $("#zip").mask("99999");
                $("#paper_submission_zip").mask("99999");
            } else if (id == 'IND') {
                $("#telephone1").mask("99999 99999");
                $("#telephone2").mask("99999 99999");
                $("#fax").mask("99999 99999");
                $("#zip").mask("999999");
                $("#paper_submission_zip").mask("999999");
            }


            var id3 = $('#telephone_type2').val();
            if (id3 == 'Office') {
                document.getElementById('ext2_2').removeAttribute('readonly');
            } else {
                document.getElementById('ext2_2').readOnly = true;
                $('#ext2_2').val('');
            }



            var id2 = $('#telephone_type1').val();
            if (id2 == 'Office') {
                document.getElementById('ext1_1').removeAttribute('readonly');
            } else {
                document.getElementById('ext1_1').readOnly = true;
                $('#ext1_1').val('');
            }

            $('#edit_direct_call_type').change(function() {
                var val = $(this).val();
                if(val == 'Office')
                {
                    $('#edit_ext').removeAttr('readonly');
                }
                else
                {
                    $('#edit_ext').val('');
                    $('#edit_ext').attr('readonly','readonly');
                }
            });
            
            $('#ins_direct_call_type').change(function() {
                var val = $(this).val();
                if(val == 'Office')
                {
                    $('#ins_ext').removeAttr('readonly');
                }
                else
                {
                    $('#ins_ext').val('');
                    $('#ins_ext').attr('readonly','readonly');
                }
            });



            $(document).on('change', '.countryId', function() {
                var id = $(this).val();
                if (id == 'USA') {
                    $(".phone").mask("(999)-999-9999");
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
        });
        var dat2 = $('#ext1_1').val();
        $('#telephone_type1').on('change', function() {
            if (this.value == 'Office') {
                document.getElementById('ext1_1').removeAttribute('readonly');
            } else {
                document.getElementById('ext1_1').readOnly = true;
                $('#ext1_1').val('');
            }
        })
    </script>
    <script>
        var dat2 = $('#ext2_2').val();
        $('#telephone_type2').on('change', function() {
            if ($(this).val() == 'Office') {
                document.getElementById('ext2_2').removeAttribute('readonly');
            } else {
                document.getElementById('ext2_2').readOnly = true;
                $('#ext2_2').val('');
            }
        })
    </script>

    <script>
        var dat2 = $('#cont_telephone_ext1').val();
        $('#cont_telephone_type1').on('change', function() {
            if (this.value == 'Office') {
                document.getElementById('cont_telephone_ext1').removeAttribute('readonly');
                $('#cont_telephone_ext1').val();
            } else {
                document.getElementById('cont_telephone_ext1').readOnly = true;
                $('#cont_telephone_ext1').val('');
            }
        })
    </script>
    <script>
        var dat2 = $('#cont_telephone_ext2').val();
        $('#cont_telephone_type2').on('change', function() {
            if (this.value == 'Office') {
                document.getElementById('cont_telephone_ext2').removeAttribute('readonly');
                $('#cont_telephone_ext2').val();
            } else {
                document.getElementById('cont_telephone_ext2').readOnly = true;
                $('#cont_telephone_ext2').val('');
            }
        })
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            var maxField = 5;
            //Input fields increment limitation
            var addButton = $('#add_row1');
            //Add button selector
            var wrapper = $('.comm_tabs_main');
            //Input field wrapper
            var fieldHTML =
                "<div class='comm_tabs'><div class='comm_tab comm_state_main'><select name='' id='' class='form-control' placeholder='State'><option value='GA'>GA</option><option value='AK'>AK</option><option value='AS'>AS</option><option value='AZ'>AZ</option><option value='AR'>AR</option><option value='CA'>CA</option><option value='CO'>CO</option><option value='CT'>CT</option><option value='DE'>DE</option><option value='DC'>DC</option><option value='FM'>FM</option><option value='FL'>FL</option><option value='GA'>GA</option><option value='GU'>GU</option><option value='HI'>HI</option><option value='ID'>ID</option><option value='IL'>IL</option><option value='IN'>IN</option><option value='IA'>IA</option><option value='KS'>KS</option><option value='KY'>KY</option><option value='LA'>LA</option><option value='ME'>ME</option><option value='MH'>MH</option><option value='MD'>MD</option><option value='MA'>MA</option><option value='MI'>MI</option><option value='MN'>MN</option><option value='MS'>MS</option><option value='MO'>MO</option><option value='MT'>MT</option><option value='NE'>NE</option><option value='NV'>NV</option><option value='NH'>NH</option><option value='NJ'>NJ</option><option value='NM'>NM</option><option value='NY'>NY</option><option value='NC'>NC</option><option value='ND'>ND</option><option value='MP'>MP</option><option value='OH'>OH</option><option value='OK'>OK</option><option value='OR'>OR</option><option value='PW'>PW</option><option value='PA'>PA</option><option value='PR'>PR</option><option value='RI'>RI</option><option value='SC'>SC</option><option value='SD'>SD</option><option value='TN'>TN</option><option value='TX'>TX</option><option value='UT'>UT</option><option value='VT'>VT</option><option value='VI'>VI</option><option value='VA'>VA</option><option value='WA'>WA</option><option value='WV'>WV</option><option value='WI'>WI</option><option value='WY'>WY</option></select></div><div class='comm_tab comm_type'><input type='text' class='form-control-insu' placeholder='Type of Bond'></div><div class='comm_tab comm_obilgee_name'><input type='text' class='form-control-insu' placeholder='Obilgee Name'></div><div class='comm_tab comm_commission'><input type='text' class='form-control-insu' placeholder='Commission Rate'></div><div class='comm_remove'><button type='button' id='delete_row1' class='comm_removebtn btn-danger'>Remove</button></div>";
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
            $(wrapper).on('click', '#delete_row1', function(e) {
                //Once remove button is clicked
                e.preventDefault();
                $(this).parent().parent('div').remove();
                //Remove field html
                // $(this).parent().parent('div').remove();
                x--;
                //Decrement field counter
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            var $star_rating = $('.star-rating .fa');

            var SetRatingStar = function() {
                return $star_rating.each(function() {
                    if (parseInt($star_rating.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {
                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                    } else {
                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                    }
                });
            }
            var $star_rating2 = $('.star-rating2 .fa');

            var SetRatingStar2 = function() {
                return $star_rating2.each(function() {
                    if (parseInt($star_rating2.siblings('input.rating-value2').val()) >= parseInt($(this).data('rating'))) {
                    return $(this).removeClass('fa-star-o').addClass('fa-star');
                    } else {
                    return $(this).removeClass('fa-star').addClass('fa-star-o');
                    }
                });
            }

            $star_rating.on('click', function() {
            $star_rating.siblings('input.rating-value').val($(this).data('rating'));
            return SetRatingStar();
            });

            $star_rating2.on('click', function() {
            $star_rating2.siblings('input.rating-value2').val($(this).data('rating'));
            return SetRatingStar2();
            });

            SetRatingStar();
            SetRatingStar2();
            $(document).ready(function() {

            });
            var maxField = 15;
            //Input fields increment limitation
            var addButton = $('#add_row2');
            //Add button selector
            var wrapper = $('.continfo_tabs_main');
            //Input field wrapper
            var fieldHTML =
                "<div class='continfo_tabs'><div class='continfo_tab continfo_name'><label>Name</label><input type='text' class='form-control-insu' placeholder='Name'></div><div class='continfo_tab continfo_department'><label>Department</label><input type='text' class='form-control-insu' placeholder='Department'></div><div class='continfo_tab continfo_position'><label>Position</label><input type='text' class='form-control-insu' placeholder='Position'></div><div class='continfo_tab continfo_telephone'><label>Telephone</label><input type='text' class='form-control-insu' placeholder='Telephone'></div><div class='continfo_tab continfo_direct_call'><label>Direct Call</label><input type='text' class='form-control-insu' placeholder='Direct Call'></div><div class='continfo_tab continfo_cellphone'><label>Cell Phone</label><input type='text' class='form-control-insu' placeholder='Cell Phone'></div><div class='continfo_view'><a class='btn_continfo_view btn-view-edit' href='#'><i class='fa fa-edit'></i></a></div><div class='continfo_edit'><a class='btn_continfo_edit btn-delete' href='#'><i class='fa fa-trash' style='color:#ef1010;'></i></a></div><div class='continfo_remove'><button type='button' id='delete_row2' class='continfo_removebtn btn-danger'><i class='fa fa-minus' aria-hidden='true'></i></button></div><div class='continfo_tab continfo_email'><label>Email</label><input type='text' class='form-control-insu' placeholder='Email'></div><div class='continfo_tab continfo_notes'><label>Notes</label><input type='text' class='form-control-insu' placeholder='Notes'></div></div>";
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
            $(wrapper).on('click', '#delete_row2', function(e) {
                //Once remove button is clicked
                e.preventDefault();
                $(this).parent().parent('div').remove();
                //Remove field html
                // $(this).parent().parent('div').remove();
                x--;
                //Decrement field counter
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
                    var date = data['creattiondate'].split('-');
                    var con_date = date[1]+'/'+date[2]+'/'+date[0];
                    $('#con_date').val(con_date);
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
                    $('#insurancecompanyid').val(data['insurancecompanyid']);
                    $('#editcustomerid').val(data['customerid']);
                    $('#editagentbrokerid').val(data['agentbrokerid']);
                    $('#edittype_user_edit_conversation').val(data['type_user']);
                    $("#type_user_edit_conversation").trigger('change');
                    setTimeout(function() {

                        $("#insurancecompanyid option[value='" + data['insurancecompanyid'] + "']")
                            .prop("selected", true);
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
                let url = "{{ route('employee.deletecoversationsheet_ico', ['id' => ':id']) }}";
                url = url.replace(":id", id);
                $.ajax({
                    type: "post",
                    url: url,
                    data: {
                        id: id
                    },
                    success: function(data) {
                        window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=8&active=1';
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
                    //                console.log(data);return;
                    var date = data['creattiondate'].split('-');
                    var note_date = date[1]+'/'+date[2]+'/'+date[0];
                    $('#note_date').val(note_date);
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
    </script>

    <script>

        $(document).on('click', '.deleteratingcompany', function()
        {
            var id = $(this).attr('id');
            var name = $(this).attr('data-name');
            if(confirm("Are you sure you want to Delete this data?"))
            {
                $.ajax({
                    url:"{{route('employee.removeratingcompany')}}",
                    mehtod:"get",
                    data:{id:id},
                    success:function(data)
                    {
                        alert(data);
                        if(data == 'Data Deleted')
                        {
                            $('#deleteRatingCompanyModal').modal('hide');
                            $("#ins_rating_company option[value='"+name+"']").detach();
                        }
                    }
                })
            }
            else
            {
                return false;
            }
        }); 

        $("#AddLicenseForm").submit(function() {
            var ins_id = $('#adminformId').val();
            var country = $('#license_country').val();
            var state = $('#license_state').val();
            var license_no = $('#license_no').val();
            if (country == null || state == null || license_no == '') {
                return false;
            } else {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('employee.insurance.addInsLicenseInfo') }}",
                    type: "post",
                    data: {
                        country: country,
                        state: state,
                        license_no: license_no,
                        id: ins_id,
                    },
                    success: function(response) {
                        window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=5&active=licence';
                    }
                });
            }
        });
        $('#ins_direct_call').mask('(999) 999-9999');
        $('#addContactInfo').click(function() {
            var ins_id = $('#adminformId').val();
            var typename = $('#ins_typename').val();
            var fname = $('#ins_fname').val();
            var mname = $('#ins_mname').val();
            var lname = $('#ins_lname').val();
            var name = typename+' '+$('#ins_fname').val()+' '+$('#ins_mname').val()+' '+$('#ins_lname').val();
            var department = $('#ins_department').val();
            var email = $('#ins_email').val();
            var position = $('#ins_position').val();
            var notes = $('#ins_notes').val();
            var direct_call = $('#ins_direct_call').val();
            var direct_call_type = $('#ins_direct_call_type').val();
            var ext = $('#ins_ext').val();
            if (typename == null || fname == null || mname == null || lname == null || name == null || name == "", department == null || department == "",
                email == null || email == "", position == null || position == "") {
                alert("Please Fill All Required Field");
                return false;
            } else {
                if(direct_call_type == 'Office')
                {
                    if(ext == null)
                    {
                        alert("Please Fill All Required Field");
                        return false;
                    }
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('employee.insurance.addInsContactInfo') }}",
                    type: "post",
                    data: {
                        typename: typename,
                        fname: fname,
                        mname: mname,
                        lname: lname,
                        name: name,
                        department: department,
                        email: email,
                        position: position,
                        notes: notes,
                        direct_call: direct_call,
                        direct_call_type: direct_call_type,
                        ext: ext,
                        id: ins_id,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $('#addContact').modal('hide');
                        // location.reload();
                        //                    console.log(response);return;
                        if (response['data'] === true) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Contact added successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=2';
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
        
        $('#addQuestionInfo').click(function() {
            var valid = $('#addQuestionForm').valid();
            if(valid)
            {
                var ins_id = $('#adminformId').val();
                var question = $('#ins_question').val();
                if (question == null || question == '') {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: "{{ route('employee.insurance.addInsQuestionInfo') }}",
                        type: "post",
                        data: {
                            question: question,
                            id: ins_id,
                        },
                        // dataType: "json",
                        success: function(response) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Question added successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=13';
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
        $('#addCommissionInfo').click(function() {
            var valid = $('#addCommissionForm').valid();
            if(valid)
            {
                var ins_id = $('#adminformId').val();
                var commission_insurance_company = $('#commission_insurance_company').val();
                var commission_type_of_billing = $('#commission_type_of_billing').val();
                var ins_commission_rate = $('#ins_commission_rate').val();
                var commission_note = $('#commission_note').val();
                if (commission_insurance_company == null || commission_insurance_company == '' || commission_type_of_billing == null || commission_type_of_billing == '' || ins_commission_rate == null || ins_commission_rate == '') {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: "{{ route('employee.insurance.addInsCommissionInfo') }}",
                        type: "post",
                        data: {
                            commission_insurance_company: commission_insurance_company,
                            commission_type_of_billing: commission_type_of_billing,
                            ins_commission_rate: ins_commission_rate,
                            commission_note: commission_note,
                            id: ins_id,
                        },
                        // dataType: "json",
                        success: function(response) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Commission added successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=12';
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
        $('.modalRatingCompany').click(function(){
            
            $.ajax({
                url:  "{{ route('employee.minus-ratingcompany') }}",
                type: 'get',
                dataType: "html",
                success: function(response){ 
                    
            //                    console.log(response);
                    // Add response in Modal body
                    $('#minus-ratingcompany-model-body').html(response);

                    // Display Modal
                    $('#deleteRatingCompanyModal').modal('show'); 
                }
            });
            });
        $('#addRatingInfo').click(function() {
            var valid_check = $('#addRatingForm').valid();
            if(valid_check)
            {
                var ins_id = $('#adminformId').val();
                var rating_company = $('#ins_rating_company').val();
                var rating = $('#ins_rating').val();
                var as_of_rating = $('#ins_as_of_rating').val();
                if (rating_company == null || rating_company == '' || as_of_rating == null || as_of_rating == '') {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        url: "{{ route('employee.insurance.addInsRatingInfo') }}",
                        type: "post",
                        data: {
                            rating_company: rating_company,
                            rating: rating,
                            as_of_rating: as_of_rating,
                            id: ins_id,
                        },
                        // dataType: "json",
                        success: function(response) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Rating added successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=10';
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
        $('#addRatingCompany').click(function () { //alert();
            var valid_check = $('#ajax3').valid();
            // alert('yes'+valid_check);return false;
            if(valid_check)
            {
                var rating_company_name = $('#rating_company_name').val();
                var rating_company_website = $('#rating_company_website').val();
                var rating_company_note = $('#rating_company_note').val();
                
                if (rating_company_website == '' || rating_company_name == '') {
                    alert('Please enter required fields!');
                    return;
                }
    
                //check if the option value is already in the select box
                $('#ins_rating_company option').each(function (index) {
                    if ($(this).val() == rating_company_name) {
                        alert('Duplicate company, Please enter new!');
                    }
                })
                $.ajax({
                type: "post",
                url: "{{route('employee.addRatingCompany')}}",
                dataType: "json",
                data: $('#ajax3').serialize(),
                success: function(data){
                    alert('Successfully Added');
                    $('#ins_rating_company').append(`<option value="${rating_company_name}">
                                        ${rating_company_name}
                                    </option>`);
                    $("#div").load(" #div > *");
                    $("#rating_company_name").val('');
                    $("#rating_company_website").val('');
                    $("#rating_company_note").val('');
                    $('#addRatingCompanyModal').modal('hide');
                },
                error: function(data){
                    alert("Already Exists!");
                }
                });
    
                
                
            }
         });

         function AddRequirement() {
            var requirement = $('#application_requirement').val();
            
            if(requirement.trim() != '')
            {
                var ins_id = "{{$insurance->id}}";
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    }
                });
                $.ajax({
                    type: "post",
                    url: "{{route('employee.addInsApplicationRequirement')}}",
                    dataType: "json",
                    data: {
                        requirement: requirement,
                        ins_id: ins_id,
                    },
                    success: function(data){
                        $.ajax({
                            url: "{{ route('employee.ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Requirement added successfully!"
                            },
                            success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=9';
                            },
                            error: function(xhr, status, error) {
                            // Handle error if needed
                            console.error(xhr.responseText);
                            }
                        });
                        
                    },
                    error: function(data){
                        alert("Already Exists!");
                    }
                    });
            }
            else
            {
                alert('Please select requirement first!')
            }
            
         }
        $('#addRequirementInfo').click(function () { //alert();
            var valid_check = $('#ajax4').valid();
            // alert('yes'+valid_check);return false;
            if(valid_check)
            {
                var requirement = $('#requirement').val();
                if (requirement == null || requirement == '') {
                    alert('Please enter required fields!');
                    return;
                }
    
                
                $.ajax({
                type: "post",
                url: "{{route('employee.addRequirements')}}",
                dataType: "json",
                data: $('#ajax4').serialize(),
                success: function(data){
                    alert('Successfully Added');
                    $('#application_requirement').append(`<option value="${requirement}">
                                        ${requirement}
                                    </option>`);
                    $("#requirement").val('');
                    $('#AddRequirement').modal('hide');
                },
                error: function(data){
                    alert("Already Exists!");
                }
                });
    
                
                
            }
         });
        $('#editContactInfo').click(function() {
            var editcontactid = $('#editcontactid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var typename = $('#edit_ins_typename').val();
            var fname = $('#edit_fname').val();
            var mname = $('#edit_mname').val();
            var lname = $('#edit_lname').val();
            var edit_name = typename + ' ' + fname + ' ' + mname + ' ' + lname;
            var edit_department = $('#edit_department').val();
            var edit_email = $('#edit_email').val();
            var edit_position = $('#edit_position').val();
            var edit_notes = $('#edit_ins_notes').val();
            var edit_direct_call = $('#edit_direct_call').val();
            var edit_direct_call_type = $('#edit_direct_call_type').val();
            var edit_ext = $('#edit_ext').val();
            if (typename == null || fname== null || mname == null || lname == null || edit_name == null || edit_name == "", edit_department == null || edit_department == "",
                edit_email == null || edit_email == "", edit_position == null || edit_position == "") {
                alert("Please Fill All Required Field");
                return false;
            } else {
                if(edit_direct_call_type == 'Office')
                {
                    if(edit_ext == null)
                    {
                        alert("Please Fill All Required Field");
                        return false;
                    }
                }
                $.ajax({
                    url: "{{ route('employee.updateInsContactInfo') }}",
                    type: "post",
                    data: {
                        edit_name: edit_name,
                        edit_department: edit_department,
                        edit_email: edit_email,
                        edit_position: edit_position,
                        edit_notes: edit_notes,
                        edit_direct_call: edit_direct_call,
                        edit_direct_call_type: edit_direct_call_type,
                        edit_ext: edit_ext,
                        edit_ins_id: edit_ins_id,
                        editcontactid: editcontactid,
                    },
                    dataType: "json",
                    success: function(response) {
                        $('#editContact').modal('hide');
                        // location.reload();
                        //                            console.log(response);return;
                        if (response['data'] == '1') {
                            $.ajax({
                            url: "{{ route('employee.ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Contact updated successfully!"
                            },
                            success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=2';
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
        $('#editLicenseInfo').click(function() {
            var editlicenseid = $('#editlicenseid').val();
            var edit_ins_id = $('#edit_ins_id').val();
            var edit_country = $('#edit_country').val();
            var edit_state = $('#edit_state').val();
            var edit_license_no = $('#edit_license_no').val();
            if (edit_country == null || edit_state== null || edit_license_no == null) {
                alert("Please Fill All Required Field");
                return false;
            } else {
                $.ajax({
                    url: "{{ route('employee.updateInsLicenseInfo') }}",
                    type: "post",
                    data: {
                        edit_country: edit_country,
                        edit_state: edit_state,
                        edit_license_no: edit_license_no,
                        edit_ins_id: edit_ins_id,
                        editlicenseid: editlicenseid,
                    },
                    dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('employee.ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "License updated successfully!"
                            },
                            success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=5&active=licence';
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
        $('#editQuestionInfo').click(function() {
            var valid = $('#editQuestionForm').valid();
            if(valid)
            {
                var editquestionid = $('#editquestionid').val();
                var edit_ins_id = $('#edit_ins_id').val();
                var question = $('#edit_question').val();
                if (question == null) {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajax({
                        url: "{{ route('employee.updateInsQuestionInfo') }}",
                        type: "post",
                        data: {
                            question: question,
                            edit_ins_id: edit_ins_id,
                            editquestionid: editquestionid,
                        },
                        dataType: "json",
                        success: function(response) {
                            $.ajax({
                            url: "{{ route('employee.ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Question updated successfully!"
                            },
                            success: function(response) {
                            // Reload the page after the Ajax request is successful
                            window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=13';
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
        $('#editCommissionInfo').click(function() {
            var valid = $('#editCommissionForm').valid();
            if(valid)
            {
                var editcommissionid = $('#editcommissionid').val();
                var edit_ins_id = $('#edit_ins_id').val();
                var commission_insurance_company = $('#edit_commission_insurance_company').val();
                var commission_type_of_billing = $('#edit_commission_type_of_billing').val();
                var ins_commission_rate = $('#edit_ins_commission_rate').val();
                var commission_note = $('#edit_commission_note').val();
                if (commission_insurance_company == '' || commission_type_of_billing == '' || ins_commission_rate == '') {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajax({
                        url: "{{ route('employee.updateInsCommissionInfo') }}",
                        type: "post",
                        data: {
                            commission_insurance_company: commission_insurance_company,
                            commission_type_of_billing: commission_type_of_billing,
                            ins_commission_rate: ins_commission_rate,
                            commission_note: commission_note,
                            edit_ins_id: edit_ins_id,
                            editcommissionid: editcommissionid,
                        },
                        dataType: "json",
                        success: function(response) {
                            $.ajax({
                            url: "{{ route('employee.ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Commission updated successfully!"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=12';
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
        $('#editBondInfo').click(function() {
            var valid = $('#editBondForm').valid();
            if(valid)
            {
                var editbondid = $('#editbondid').val();
                var edit_ins_id = $('#edit_bond_ins_id').val();
                var commission_rate = $('#commission_rate').val();
                if (commission_rate == null) {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajax({
                        url: "{{ route('employee.updateInsBondInfo') }}",
                        type: "post",
                        data: {
                            commission_rate: commission_rate,
                            edit_ins_id: edit_ins_id,
                            editbondid: editbondid,
                        },
                        dataType: "json",
                        success: function(response) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Bond updated successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=3&active=bond';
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
        $('#editRatingInfo').click(function() {
            var valid = $('#editRatingForm').valid();
            if(valid)
            {
                var editratingid = $('#editratingid').val();
                var edit_ins_id = $('#edit_rating_ins_id').val();
                var rating_company = $('#edit_rating_company').val();
                var rating = $('#edit_rating').val();
                var as_of_rating = $('#edit_as_of_rating').val();
                if (rating_company == null || rating_company == '' || as_of_rating == '' || as_of_rating == null) {
                    alert("Please Fill All Required Field");
                    return false;
                } else {
                    $.ajax({
                        url: "{{ route('employee.updateInsRatingInfo') }}",
                        type: "post",
                        data: {
                            rating_company: rating_company,
                            rating: rating,
                            as_of_rating: as_of_rating,
                            edit_ins_id: edit_ins_id,
                            editratingid: editratingid,
                        },
                        dataType: "json",
                        success: function(response) {
                            $.ajax({
                                url: "{{ route('employee.ajax-action') }}",
                                method: "POST",
                                data: {
                                    message: "Rating updated successfully!"
                                },
                                success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{url("employee/insurancecompany/")."/".$insurance->id}}/edit?tab=10';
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

        function getContact(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsContactInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    var name = data['ins_name'].split(' ');
                    $('#edit_ins_typename').val(name[0]);
                    $('#edit_fname').val(name[1]);
                    if(name.length > 3)
                    {
                        $('#edit_mname').val(name[2]);
                        $('#edit_lname').val(name[3]);
                    }
                    else
                    {
                        $('#edit_lname').val(name[2]);
                    }
                    
                    $('#edit_department').val(data['ins_department']);
                    $('#edit_position').val(data['ins_position']);
                    $('#edit_direct_call').val(data['ins_direct_call']);
                    $('#edit_direct_call_type').val(data['ins_direct_call_type']);
                    if(data['ins_direct_call_type'] == 'Office')
                    {
                        $('#edit_ext').removeAttr('readonly');
                        $('#edit_ext').val(data['ins_ext']);
                    }
                    $('#edit_email').val(data['ins_email']);
                    $('#edit_ins_notes').val(data['ins_notes']);
                    $('#edit_ins_id').val(data['ins_id']);
                    $('#editcontactid').val(data['id']);
                    $('#editContact').modal('show');
                }
            });
        }
        function getRating(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsRatingInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $("#edit_rating_company").val(data['rating_company']).trigger('change');
                    $('#edit_rating').val(data['rating']);
                    var $star_rating3 = $('.star-rating .fa');
                    var SetRatingStar3 = function() {
                        return $star_rating3.each(function() {
                            if (parseInt($star_rating3.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {
                            return $(this).removeClass('fa-star-o').addClass('fa-star');
                            } else {
                            return $(this).removeClass('fa-star').addClass('fa-star-o');
                            }
                        });
                    }
                    SetRatingStar3();
                    $('#edit_as_of_rating').val(data['as_of_rating']);
                    $('#edit_rating_ins_id').val(data['ins_id']);
                    $('#editratingid').val(data['id']);
                    $('#editRating').modal('show');
                }
            });
        }
        function getLicense(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsLicenseInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {                    
                    $('#edit_country').val(data['country']);
                    $('#edit_country').attr('data-country',data['country']);
                    $('#edit_state').val(data['state']);
                    $('#edit_license_no').val(data['license_no']);
                    $('#edit_ins_id').val(data['ins_id']);
                    $('#editlicenseid').val(data['id']);
                    $('#editLicense').modal('show');
                }
            });
        }

        function getQuestion(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsQuestionInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#edit_question').val(data['question']);
                    $('#edit_ins_id').val(data['ins_id']);
                    $('#editquestionid').val(data['id']);
                    $('#editQuestion').modal('show');
                }
            });
        }
        function getCommission(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsCommissionInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#edit_commission_insurance_company').val(data['commission_insurance_company']);
                    $('#edit_commission_type_of_billing').val(data['commission_type_of_billing']);
                    $('#edit_ins_commission_rate').val(data['ins_commission_rate']);
                    $('#edit_commission_note').val(data['commission_note']);
                    $('#edit_ins_id').val(data['ins_id']);
                    $('#editcommissionid').val(data['id']);
                    $('#editCommission').modal('show');
                }
            });
        }
        function getBond(id) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: "{{ route('employee.editInsBondInfo') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $('#edit_bond_state').val(data['bond_state']);
                    $('#type_of_bond').val(data['type_of_bond']);
                    $('#bond_category').val(data['bond_category']);
                    $('#obilgee_name').val(data['obilgee_name']);
                    $('#commission_rate').val(data['commission_rate']);
                    $('#edit_bond_ins_id').val(data['insurance_id']);
                    $('#editbondid').val(data['id']);
                    $('#editBond').modal('show');
                }
            });
        }

        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }

        $('.ins_email').keyup(function() {
            $('span.error-keyup-7').remove();
            var inputVal = $(this).val();
            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
            if (!emailReg.test(inputVal)) {
                $(this).after('<span class="error error-keyup-7">Invalid Email Format.</span>');
            }
        });
        $("input[name='ins_direct_call']").keyup(function() {
            $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
        });
        $("input[name='edit_direct_call']").keyup(function() {
            $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
        });
        $(document).on('click', '.toggle-password', function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $("#password ");
            input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type', 'password')
        });
        $("input[name='fax']").keyup(function() {
            $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
        });
        $("input[name='telephone1']").keyup(function() {
            $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
        });
        $("input[name='telephone2']").keyup(function() {
            $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
        });
    </script>

    
    <script>
        // function ShowHideDiv3(Test) {
        $('#personal').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();

                $.ajax({
                    url: "{{ route('employee.insurance.product_list') }}",
                    mehtod: "get",
                    data: {
                        product_type: product_type
                    },
                    success: function(data) {
                        //   $('.country_namelist').empty();
                        //  $('.country_namelist').append(data.statecount);

                    }
                });
            }

        });
        $('#Commercial').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();
            }
            $('#tabbed').load();
        });
        $('#Life').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();
            }
            $('#tabbed').load();
        });
        $('#Health').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();
            }
            $('#tabbed').load();
        });
        $('#Annuity').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();
            }
            $('#tabbed').load();
        });
        $('#Bond').click(function() {
            if ($(this).prop("checked") == true) {
                var product_type = $(this).val();
            }
            $('#tabbed').load();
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

        $(document).ready(function() {
            $("#exampleModalProductUpdate").modal({
                show: false,
                backdrop: 'static'
            });
        });
    </script>
    <script>
            $(document).ready(function() {
                $('#itype').on('change',function() {
                    var type = $(this).val();
                    if(type == 'register')
                    {
                        $(this).addClass('Green');
                        $(this).removeClass('White');
                    }
                    else
                    {
                        $(this).addClass('White');
                        $(this).removeClass('Green');
                    }
                });
                $("select#status").change(function() {

                    var selectedCountry = $(this).children("option:selected").val();
                    if($(this).val() == '1')
                    {
                        $('#itype').val('register');
                    }
                    var color = $("option:selected", this).attr("class");
                    // alert(color);
                    $("#status").attr("class","form-control "+color);

                });

            });
        </script>
        <script>
          $(document).ready(function() {
            var table = $('#DataTable_USA').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,3]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );

                var table1 = $('#DataTable_IND').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,3]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );

                var table2 = $('#ContactDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2,3,4,5]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,6]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table3 = $('#ProductCommercialDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2,3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,4,5]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table4 = $('#BondDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2,3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,4]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table5 = $('#RequirementDatatable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,2,3]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table6 = $('#RatingDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,2,4]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table9 = $('#QuestionDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,2,3]
                    }
                    ],
                    "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );

                var CommissionDataTable = $('#CommissionDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2,3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,4]
                    }
                    ],
                    "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );


                var table7 = $('#ConversationDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1,2,3]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0,4]
                    }
                ],
                "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                var table8 = $('#NotesDataTable').DataTable( {
                    dom: 'Bfrtip',
                    "oLanguage": { "sSearch": "Search" },
                    "columnDefs": [ {
                            "searchable": true,
                            "orderable": true,
                            "targets": [1,2,3]
                        },
                        {
                            "searchable": false,
                            "orderable": false,
                            "targets": [0,4]
                        }
                    ],
                    "order": [[ 1, 'asc' ]],
                    buttons: [
                        {
                            extend:    'copyHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'excelHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'csvHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'pdfHtml5',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend:    'print',
                            text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

                } );
                
                

                $('input.global_filter').on( 'keyup click', function () {
                    filterGlobal();
                } );
            
                $('input.column_filter').on( 'keyup click', function () {
                    filterColumn( $(this).parents('tr').attr('data-column') );
                } );
                
            table.on( 'order.dt search.dt', function () {
                    table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table1.on( 'order.dt search.dt', function () {
                    table1.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table2.on( 'order.dt search.dt', function () {
                    table2.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table3.on( 'order.dt search.dt', function () {
                    table3.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table4.on( 'order.dt search.dt', function () {
                    table4.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table5.on( 'order.dt search.dt', function () {
                    table5.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table6.on( 'order.dt search.dt', function () {
                    table6.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table7.on( 'order.dt search.dt', function () {
                    table7.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table8.on( 'order.dt search.dt', function () {
                    table8.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

            table9.on( 'order.dt search.dt', function () {
                    table9.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();

                CommissionDataTable.on( 'order.dt search.dt', function () {
                    CommissionDataTable.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                    } );
                } ).draw();
          });
          function filterGlobal () {
    $('#example').DataTable().search(
        $('#global_filter').val(),
        $('#global_regex').prop('checked'),
        $('#global_smart').prop('checked')
    ).draw();
}
 
function filterColumn ( i ) {
    $('#example').DataTable().column( i ).search(
        $('#col'+i+'_filter').val(),
        $('#col'+i+'_regex').prop('checked'),
        $('#col'+i+'_smart').prop('checked')
    ).draw();
}
var s2 = $("#type_of_insurance_company").select2({
    placeholder: "Type of Insurance Company",
    tags: true
});
var s3 = $("#sub_type_of_insurance_company_healthlife").select2({
    placeholder: "Type of Insurance Company",
    tags: true
});
          </script>
            <style type="text/css">
   li.select2-selection__choice{
    color: black !important;
    font-size: 14px !important;
   }
   li.select2-selection__choice {
    background-color: #4cabe2 !important;
   }
   span.select2-selection__choice__remove {
    color: white !important;
   }
   .select2 select2-container select2-container--default select2-container--focus{
      display: none !important;
   }
   
</style>
<script type="text/javascript">
      var loadFile = function(event) {
    var output = document.getElementById('output');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
      URL.revokeObjectURL(output.src) // free memory
    }
  };
 $(document).on('click','.removeButton',function(e) {
        var inputContainer = document.querySelector(".input-container");
        var target = e.target;
        var data=$(target).attr('data-id');

        var editInput = document.getElementById("editInput_"+data);

        $('#editInput_'+data).show();

      
    });
</script>
    
@endsection()
