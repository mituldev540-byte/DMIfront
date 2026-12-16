@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
    #example_length {
        width: 50%;
    }
    .dt-buttons {
        text-align: right;
    }

    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }

    .main-content {
        padding: 0 !important;
    }

    .btn-block {
        display: block;
        width: 100% !important;
    }

    .pull-right-add {
        left: 65% !important;
        width: 20%;
    }

    .dt-button img {
        width: 100% !important;
    }

    .dt-button {
        width: 10% !important;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }

    .fa-trash {
        color: #ef1010 !important;
        padding: 5px;
    }

    .buttons-copy {
        display: none;
    }

    .T_Number {
        width: 110px !important;
    }

    .btn-delete {
        background: red;
    }


    /* ==== */

    .table>thead>tr>th {padding-right: 25px !important;white-space: nowrap;}

    table.dataTable thead .sorting::after,    table.dataTable thead .sorting_asc::after,    table.dataTable thead .sorting_desc::after,    table.dataTable thead .sorting_asc_disabled::after,    table.dataTable thead .sorting_desc_disabled::after {        bottom: 5px;        right: 5px;    }
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    /* #example_paginate {position: absolute;right: 150px;top: 0;} */
    #customPagination {	margin-top: -30px !important; float: right;}
    .bottom {display: flex;align-items: center;	flex-wrap: wrap;row-gap: 5px; position: relative;}
    /* #example_length {width: 50%;} */
    .table-responsive{width: 100%; overflow-y: hidden;}
    .dataTables_filter {width: auto;}
    .top-box {display: flex;align-items: center;justify-content: space-between;margin-bottom: 10px;position: relative;}
    .top-box .drop-box .dropdown {	display: flex;	align-items: center;}
    .add-employee {position: absolute;right: 0px; margin-top: 90px;}

    @media (max-width:1100px) {
        .top-box {	margin-left: 0;	margin-bottom: 10px;}
        .table-responsive{overflow: hidden;}
        .table-responsive .table{display: block; overflow-x: auto;}
    }
    @media (max-width:991px) {
        section.content-header.page-title h1 {text-align: center; width: 100%;}
        #example_paginate {position: unset;}
        #customPagination {margin-top: 0px !important;}
        .bottom {justify-content: space-between;}
    }


    @media (max-width:767px) {
        #example_length {text-align: left;}
    }

    @media (max-width:720px) {
        .content-header.page-title h2 > span{
            position: unset !important;
            display: block;
        }
    }

    @media (max-width: 666px) {
        .content-header.page-title h2 {	text-align: center !important;}
    }

    @media (max-width: 580px) {
        .top-box {flex-wrap: wrap;row-gap: 8px;}
        .add-employee {position: unset;}
        .check-box {margin-left: auto;}
    }

    @media (max-width: 480px) {
        #example_paginate {	width: 100% !important;}
        #customPagination {	margin-top: 0px !important;}
    }



    @media (min-width:767px) and (max-width:810px) {
        .top-box {flex-wrap: wrap;row-gap: 8px;}
        .add-employee {position: unset;}
        .check-box {margin-left: auto;}
    }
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
        top: 50%;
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
        margin-top: 0 !important;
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
    .dataTables_length, .dataTables_info {width: 25%; margin-bottom: 20px;}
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

<div class="main">

    <section class="content-header">
        <h1 class="panel-title">List of Employee / User<span style="float:right;">View / Edit</span></h1>
    </section>
    <div class="main-content">
        <div class="container-fluid">

            <div class="panel" style="margin-top: 7px;">
                <div class="panel-body">
                    <div class="">
                        <div class="col-md-12">
                            <div class="row">
                                @if ( session()->has('success') )
                                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                                @endif
                                @if ( session()->has('error') )
                                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                                @endif

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="top-box">
                                <div class="drop-box">
                                    <div class="dropdown">
                                        <label style="white-space: nowrap;">Filter : &nbsp;</label>
                                        <select style="width: 95px;margin-left: 8px;" class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                                            <option value="A">All</option>
                                            <option value="Y">Active</option>
                                            <option value="N">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="add-employee">
                                    <a href='{{url('/broker-agent/agentemployee/create')}}' class="btn btn-primary btn-block add_new_emp">Add Employee / User</a>
                                </div>

                                <div class="check-box">  
                                    <input type="checkbox" name="" readonly="" class="color1" style="background:#b9f0b2">&nbsp;&nbsp;User&nbsp;&nbsp;
                                    <input type="checkbox" class="color2" name="" readonly="" style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Employee
                                </div>
                            </div>
                          <!-- <div class="top-box">

                            <div class="drop-box">
                                <div class="dropdown">
                                    <label style="white-space: nowrap;">Filter : &nbsp;</label>
                                    <select style="width: 95px;" class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                                        <option value="A">All</option>
                                        <option value="Y">Active</option>
                                        <option value="N">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="add-employee">
                                <a href='{{url('/broker-agent/agentemployee/create')}}' class="btn btn-primary btn-block add_new_emp">Add Employee / User</a>
                            </div>
                              
                            <div class="check-box">  
                                <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;User&nbsp;&nbsp;
                                <input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Employee
                            </div>
                          </div> -->
                            <div class="table-responsive">
                                <table class="table table-bordered" id="example">
                                    <thead>
                                        <tr class="content">
                                            <th style="text-align:center;">No </th>
                                            <th style="text-align:center;">Type </th>
                                            <th style="text-align:center;">EE / User ID </th>
                                            <th style="text-align:center;">EE / User Name</th>

                                            <th style="text-align:center;" class="T_Number">Tel. Number</th>
                                            <th style="text-align:center;">Email</th>
                                            <th style="text-align:center;">Status</th>
                                            <th style="text-align:center;width:10%;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="dvPassport" style="display:none;">
                                        @foreach($emp as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('agentemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action" href="{{route('agentemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('agentemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('agentemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tbody class="dvPassport1" style="display:none;">
                                        @foreach($empin as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('agentemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action" href="{{route('agentemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('agentemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('agentemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tbody class="dvPassport2">
                                        @foreach($empinall as $com)
                                        @if($com->type=="User")
                                        <tr style="background-color: #b2f8b0;">
                                            @else
                                        <tr>
                                            @endif
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td style="text-align:center;">@if($com->type=="User") U @elseif($com->type=="Employee") EE @endif</td>
                                            <td style="text-align:center;">{{$com->employee_id }}</td>
                                            <td><a class="btn-action" href="{{route('agentemployee.edit',$com->id)}}">{{$com->fname.' '.$com->mname.' '.$com->lname}}</a></td>

                                            <td style="text-align:center;">{{$com->telephone1}}</td>
                                            <td>{{$com->email}}</td>
                                            <td style="text-align:center;" style="pointer-events:none">@if($com->status==1)<a class="action_btn btn_edit" style="pointer-events:none" href="">Active</a> @else <a class="action_btn btn-delete" style="pointer-events:none" href="">Inactive</a> @endif</td>
                                            <td style="text-align:center; display: block;">
                                                <a class="btn-action btn-view-edit" href="{{route('agentemployee.edit',$com->id)}}"><i class="fa fa-edit"></i></a>
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('agentemployee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
                                                <form action="{{ route('agentemployee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- <div id="customPagination" >
                                <label for="pageInput">Page : &nbsp;</label>
                                <input type="number" id="pageInput" min="1" value="1" style="width: 50px;">
                                <button id="goToPage">Go</button>
                            </div> -->
                            
                        </div>
                        <!--<div class="col-md-12">
				<div class="row">
				<div class="col-md-4">
				<div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
				</div>
				<div class="col-md-8">
				<nav aria-label="Page navigation example " class="pull-right">
				<ul class="pagination">
				<li class="page-item"><a class="page-link" href="#">Previous</a></li>
				<li class="page-item"><a class="page-link" href="#">1</a></li>
				<li class="page-item"><a class="page-link" href="#">2</a></li>
				<li class="page-item"><a class="page-link" href="#">3</a></li>
				<li class="page-item"><a class="page-link" href="#">Next</a></li>
				</ul>
				</nav>
				</div>
				</div>
				</div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#sampleTable4').DataTable({
            dom: 'Bfrtip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3, 4, 5]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 6, 7]
                }
            ],
            "pageLength": 10,
            "pagingType": 'full_numbers',
            "language": {
                "oPaginate": {
                    "sNext": '<i class="fa fa-forward"></i>',
                    "sPrevious": '<i class="fa fa-backward"></i>',
                    "sFirst": '<i class="fa fa-step-backward"></i>',
                    "sLast": '<i class="fa fa-step-forward"></i>'
                }
            },
            "order": [
                [1, 'asc']
            ],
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
        $('#goToPage').on('click', function() {
            var page = $('#pageInput').val();
            if (page > 0) {
                table.page(page - 1).draw('page');
            }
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

        table
            .columns(7)
            .search('^(?:(?!In-Active).)*$\r?\n?', true, false)
            .draw();
        table
            .columns(7)
            .search('^(?:(?!Approval).)*$\r?\n?', true, false)
            .draw();
        $("#choice").on("change", function() {
            var _val = $(this).val(); //alert(_val);

            if (_val == 'In-Active') {
                table.columns(7).search(_val).draw();
            } else if (_val == 'Active') { //alert();
                table.columns(7).search(_val).draw();
                table
                    .columns(7)
                    .search('^(?:(?!In-Active).)*$\r?\n?', true, false)
                    .draw();
                table.columns(7).search(_val).draw();
                table
                    .columns(7)
            } else if (_val == 'Approval') { //alert();
                table.columns(7).search(_val).draw();
                table
                    .columns(7)
                    .search('^(?:(?!In-Active).)*$\r?\n?', true, false)
                    .draw();
                table
                    .columns(7)
                    .search('^(?:(?!Active).)*$\r?\n?', true, false)
                    .draw();
            } else {
                table
                    .columns()
                    .search('')
                    .draw();
            }
        })
    });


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


    $("#types").on('change', function() {
        // For unique choice
        var selVal = $("#types option:selected").val();
        if (selVal == 'Type') {
            $('#filter_global').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col7').hide();
            $('#filter_col2').show();
        } else if (selVal == 'EE / User ID') {
            $('#filter_col7').hide();
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col3').show();
        } else if (selVal == 'Employee Name') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col3').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col4').show();
            $('#filter_col7').hide();
        } else if (selVal == 'Email ID') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col7').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col6').hide();
            $('#filter_col5').show();
        } else if (selVal == 'Tel. Number') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col7').hide();
            $('#filter_col6').show();
        } else if (selVal == 'Tel. Number') {
            $('#filter_global').hide();
            $('#filter_col2').hide();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col7').show();
        } else {
            $('#filter_global').show();
            $('#filter_col3').hide();
            $('#filter_col4').hide();
            $('#filter_col5').hide();
            $('#filter_col6').hide();
            $('#filter_col7').hide();
            $('#filter_col2').hide();
        }
    });
</script>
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
        border: 3.5px solid #000;
        /: ;
        Add a border to create the checkbox box /: ;
        outline: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .color2:checked {
        background-color: #fff;
    }
</style>
<script>
    window.addEventListener('scroll', function() {
        var fixedElement = document.querySelector('.fixed-element');
        var content = document.querySelector('.content');

        if (window.scrollY > content.offsetTop - fixedElement.clientHeight) {
            fixedElement.classList.add('scrolling');
        } else {
            fixedElement.classList.remove('scrolling');
        }
    });
</script>

<style>
    .scrolling {
        position: relative !important;
        top: auto;

    }
</style>
<script type="text/javascript">
    $("#ddlPassport").change(function() {
        if ($('#ddlPassport option:selected').val() == 'Y') {
            $('.dvPassport').show();
            $('.dvPassport1').hide();
            $('.dvPassport2').hide();
        } else if ($('#ddlPassport option:selected').val() == 'N') {

            $('.dvPassport').hide();
            $('.dvPassport1').show();
            $('.dvPassport2').hide();
        } else {
            $('.dvPassport').hide();
            $('.dvPassport1').hide();
            $('.dvPassport2').show();
        }
    });
</script>
<script>
    $(document).ready(function() {
        $('#example').DataTable({
            "dom": '<"top"f>rt<"bottom"lp>',
            pagingType: 'full_numbers',
            lengthMenu: [10, 25, 50, 100],
            pageLength: 10, // Default number of records per page
        });
    });
</script>

@endsection()