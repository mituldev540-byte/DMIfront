@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
       .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}
       .addbtn {
        width: 70px;
    }
    .has-error .form-control {
        border-color:#fb3b37;
    }
    .has-error .help-block {
        color:#fb3b37;
    }
    .form-control::placeholder {
        color: #777;
    }
    .share_tabs_main{
        margin-bottom: 0;
    }
    .toggle-password {
            position: absolute;
            right: 23px;
            top: 10px;
        }
        .input-symbol-percent input {
        padding-right:19px;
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
        display:none;
    }
    .input_fields_wrap_1 .remove {
        display:none;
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
                background-color: green !important;
            }
        .new_company_name{background:#fff;}
        .Req_S { 
            color:red;
            display:none;
        }
        #myTab li {
            padding:2px;
        }
</style>
<style>
    .btn-success {
        margin-bottom: 0px;      
    }
    .form-control, .form-control-insu {
        height: 34px;
    }
    .nav-tabs > li {
        width: 25%;
    }
    .nav-tabs > li > a:hover {
        border-color: #075387;
        color: #075387;
        background-color: #0cd1f1;
    }
    .btn {
        padding: 4px 10px;
    }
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
        margin-right:100px;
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
        /* max-width: 800px; */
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

</style>

<div class="main">
<section class="content-header">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                    <p>
                    <a href='{{url('/Ganesh-Admin/agent')}}' style="color: black;">  <lable>{{ $agent->usertype ?? '' }} ID :</lable> {{$agent->agent_id ?? ''}}</a>
                    
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                    <p style="color: black;" > <lable> Name :</lable> @if($agent->usertype == 'Agent') {{$agent->fname}} {{$agent->lname}} @else {{ $agent->company_name }} @endif</p> 
                </div> 
            </div>
                        
            <div class="col-md-4">
                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                    <p style="color: black;">  <lable> Type :</lable> {{$agent->usertype}}</p>
                </div>
            </div>
        </div>
    </div>
    
</section>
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

                $activeTabs = array_fill(1, 10, '');

                $tab = request('tab');

                // tab ko integer me convert karo
                $tab = is_numeric($tab) ? (int) $tab : null;

                // Sirf 1 se 8 tak tabs allowed hain
                if ($tab !== null && $tab >= 1 && $tab <= 8) {
                    $activeTabs[$tab] = 'active';
                } else {
                    // Default Tab 1
                    $activeTabs[1] = 'active';
                }


                // Corporation tab
                if (request('selectedtab') === 'Corporation_tab') {
                    $class = 'active';
                } else {
                    $class = '';
                }

                ?>
                    <div id="exTab2" class="tab-form"> 
                        <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">
                        <li class="<?php echo  $class; ?>"><a href="#1" data-toggle="tab">Basic Info</a></li>
                            <li class="<?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "Security_tab") {
                                                        echo "active";
                                                    } ?>"><a href="#3" data-toggle="tab">Security</a></li>
                          
                            <li class="<?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "Agent_tab") {
                                                    echo "active";
                                                } ?>">
                                        <a href="#9" data-toggle="tab">Agent</a>
                                    </li>
                            <li class="<?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "User_tab") {
                                                    echo "active";
                                                } ?>"><a href="#10" data-toggle="tab">User Rights</a></li>
                           
                        </ul>
                        <div class="tab-content">
                            
                        <?php if (isset($_REQUEST['selectedtab'])) {
                                        if ($_REQUEST['selectedtab'] === "Corporation_tab") {
                                            $class = "in active";
                                        } else {
                                            $class = "";
                                        }
                                    } else {
                                        $class = "in active";
                                    } ?>

                        <input type="hidden" id="adminformId" value="{{$agent->id}}">
                        <div class="tab-pane fade <?php echo $class; ?> disablebox newcheckbox" id="1">
                               
                                <input type="hidden" name="tabtoredirect" value="1">
                                    <div class="form-tab-title">
                                        <h4>Basic Information</h4>
                                    </div>
                                    <div class="form-tab">
                                        <label class="col-md-3">User Type : <span class="star-required">&nbsp;&nbsp;</span></label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Agent" id="employee" type="radio" @if($agent->usertype == 'Agent') checked @endif disabled>
                                                        <span><i></i>Agent</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Employee" id="user" type="radio" @if($agent->usertype == 'Employee') checked @endif disabled>
                                                        <span><i></i>Employee</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="User" id="user" type="radio" @if($agent->usertype == 'User') checked @endif disabled>
                                                        <span><i></i>User</span>
                                                    </label>
                                                </div>
                                                <input class="form-control" name="type" id="type" type="hidden" value="{{$agent->usertype}}">
                                            </div>
                                        </div>
                                    </div>
                                    <!--<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">-->

                                    <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Agent ID : </label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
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

                                    @if($agent->usertype == 'Agent')
                                    <div class="form-tab">
                                        <label class="col-md-3">Name :</label>
                                        <div class="col-md-6">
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
                                        <div class="col-md-6">
                                            <input type="text" value="{{$agent->company_name}}" class="form-control" name="company_name" placeholder="Company Name" >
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
                                        <div class="col-md-6">
                                            <input type="text"  value="{{$agent->agency_name}}" class="form-control" name="agency_name" placeholder="Business Name" >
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
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="address1" value="{{$agent->address1}}"  id="basic_address1">
                                            <!--<textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address1" rows="1" placeholder="Address 1">{{$agent->basic_address1}}</textarea>-->
                                            @if ($errors->has('address1'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('address1') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3"> Address 2 :</label>
                                        <div class="col-md-6">
                                        <input type="text" class="form-control" name="basic_address2" value="{{$agent->basic_address2}}"  id="basic_address2">
                                            <!-- <textarea class="form-control" onchange="FillPhical1(this.form)" name="basic_address2" id="basic_address2" rows="1" placeholder="Address 2">{{$agent->basic_address2}}</textarea> -->
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Country :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                            <div class="col-md-4">
                                                <!--<select name="basic_country" id="basic_country" data-country="{{$agent->basic_country}}"  class="form-control bfh-countries countryId" placeholder="State">
                                                </select>-->
                                                 <select name="basic_country" id="basic_country" data-country="USA" class="form-control bfh-countries123" placeholder="Country">

                                                  <option value="">Select</option>

                                                  <option value="USA" @if($agent->country=='USA') selected @endif>USA</option>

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
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" onchange="FillPhical1(this.form)" value="{{$agent->city}}" name="city" id="basic_city" class="form-control" placeholder="City" >
                                                    @if ($errors->has('basic_city'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('city') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                <?php
                                                        $allstate=DB::table('statemaster')->where('countrycode',$agent->country)->get();

                                                    ?>
                                                     <select id="stateold" name="basic_state"
                                                        class="form-control  bfh-states1ff" data-country="countries_states1"
                                                        data-state="{{ $agent->basic_state }}" >
                                                        @foreach($allstate as $allstlist)
                                                            <option value="{{$allstlist->code}}" <?php if($allstlist->code == $agent->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                        @endforeach
                                                    </select>

                                                    <select id="state" name="basic_state"
                                                        class="form-control  bfh-states1" data-country="countries_states1"
                                                        data-state="{{ $agent->basic_state }}" style="display: none;">

                                                    </select>
                                                    @if ($errors->has('basic_state'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('basic_state') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                   
                                                    <input type="text" value="{{$agent->zip}}" onchange="FillPhical1(this.form)" name="zip" id="basic_zip" class="form-control" placeholder="Zip" >
                                                    @if ($errors->has('zip'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('zip') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Telephone 1 :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->telephone1}}" id="basic_telephone1" name="telephone1" class="form-control" data-country="countries_states1" placeholder="(000)000-0000" >
                                                    @if ($errors->has('telephone1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="telephone_type1" onchange="FillPhical1(this.form)" id="basic_telephone_type1" class="form-control" placeholder="">
                                                        <option value="">Select</option>
                                                        <option value="Mobile" @if($agent->telephone_type1=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Office" @if($agent->telephone_type1=='Office') selected @endif>Office</option>
                                                        <option value="Res" @if($agent->telephone_type1=='Res') selected @endif>Res</option>
                                                    </select>
                                                    @if ($errors->has('basic_telephone_type1'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->telephone_type1=='Office') @else readonly="" @endif id="basic_ext1" onkeypress="return isNumberKey(event)" name="ext1" value="{{ $agent->ext1}}" placeholder="Ext" type="text"    maxlength="5">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Telephone 2 :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="tel" onchange="FillPhical1(this.form)" value="{{$agent->telephone2}}" id="basic_telephone2" name="telephone2" class="form-control" data-country="countries_states1" placeholder="(000)000-0000" >
                                                    @if ($errors->has('telephone2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="telephone_type2" onchange="FillPhical1(this.form)" id="basic_telephone_type2" class="form-control" placeholder="">
                                                        <option value="">Select</option>
                                                        <option value="Mobile" @if($agent->telephone_type2=='Mobile') selected @endif>Mobile</option>
                                                        <option value="Office" @if($agent->telephone_type2=='Office') selected @endif>Office</option>
                                                        <option value="Res" @if($agent->telephone_type2=='Res') selected @endif>Res</option>
                                                    </select>
                                                    @if ($errors->has('telephone_type2'))
                                                    <span class="help-block">
                                                        <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    <input class="form-control fsc-input" onchange="FillPhical1(this.form)" @if($agent->telephone_type2=='Office') @else readonly="" @endif id="basic_ext2"  onkeypress="return isNumberKey(event)" name="ext2" value="{{$agent->ext2}}" placeholder="Ext" type="text"   maxlength="5">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-tab">
                                        <label class="col-md-3">Email :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="text" value="{{$agent->email}}" id="basic_email" name="email" class="form-control" placeholder="Email" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-tab">
                                        <label class="col-md-3">Fax :</label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="tel" value="{{$agent->fax}}" id="basic_fax" name="fax" class="form-control" data-country="countries_states1" placeholder="(000) 000-0000" >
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
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="status" id="status" class="form-control fsc-input @if ($agent->status == '1') Green @else Red @endif">          
                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>       
                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>
                                                    </select>
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="form-tab">
                                    <!--<div class="col-md-12">
                                        <div class="col-md-3 col-md-offset-3" style="margin-left: 36%;display:flex;">
                                                    <button type="submit" class="btn_new_save"  style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;"> Cancel </a>
                                                   
                                        </div>
                                    </div>-->
                                </div>
                                </div>

                                <div class="tab-pane" id="2">
                                    <div class="continfo_tabs_main">

                                        <div class="col-md-12 col-sm-12 col-xs-12" style="position:absolute;width:43%;margin-left:22%">
                                            
                                                <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"
                                                data-target="#addContact">Add Contact</a>
                                            <span class="recordContact"
                                                style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                        </div>
                                        <div id="addContactTable">
                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">
                                                <thead class="table-thead">
                                                    <tr>
                                                        <th style="text-align: center">No</th>
                                                        <th style="text-align: center;width:17%;" width="17%">Name</th>
                                                        <th style="text-align: center;width:5%;" width="5%">Country</th>
                                                        <th style="text-align: center;width:13%;" width="13%">Telephone</th>
                                                        <th style="text-align: center;width:13%;" width="13%">Fax</th>
                                                        <th style="text-align: center;width:20%;" width="20%">Email</th>
                                                        <th style="text-align: center" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($agentContactData as $agt)
                                                        <tr>
                                                            <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                            <td >{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>
                                                            <td style="text-align: center">{{ $agt->country }}
                                                            </td>
                                                            <td style="text-align: center">{{ $agt->telephone1 }}</td>
                                                            <td style="text-align: center">{{ $agt->fax }}
                                                            </td>
                                                            <td>{{ $agt->email }}
                                                            </td>
                                                            <td style="text-align:center;">
                                                                <a class="btn-action btn-view-edit" style="background:transparent"
                                                                    href="javascript:void(0)"
                                                                    onclick="getContact({{ $agt->id }})"
                                                                    data-id="{{ $agt->id }}"><i
                                                                        class="fa fa-edit" style="color:#3287B2 !important"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent"
                                                                    onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agt->id}}').submit(); } else{event.preventDefault(); }"
                                                                    href="#"><i
                                                                        class="fa fa-trash"></i></a>
                                                                <form action="{{ route('deleteAgentContactInfo', $agt->id) }}" method="post" style="display:none" id="delete_id_{{ $agt->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div id="addContact" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="width:850px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Add Contact</h4>
                                                @if($agent->usertype=='Agency')
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                                                @else
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                                @endif
                                                
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post">
                                                {{ csrf_field() }}
                                                <div class="modal-body">
                                                    <div class="col-md-12">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Name : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-2">

                                                                        <select name="typename" id="typename1" class="form-control">
                                                                            <option value="mr">Mr.</option>
                                                                            <option value="mrs">Mrs.</option>
                                                                            <option value="miss">Miss.</option>
                                                                        </select>

                                                                    </div>
                                                                    <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                                        <input type="text" name="fname" id="fname1" class="form-control" placeholder="First Name">
                                                                        @if ($errors->has('fname'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('fname') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-2 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                                                        <input type="text" name="mname" id="mname1" class="form-control"  placeholder="Middle">
                                                                        @if ($errors->has('mname'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('mname') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                                                        <input type="text" name="lname" id="lname1" class="form-control" placeholder="Last Name">
                                                                        @if ($errors->has('lname'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('lname') }}</strong>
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
                                                                <div class="col-md-8">
                                                                    <input type="checkbox" class="" id="billingcontact" name="billingcontact" onclick="Fillcontactadd(this.form)" >  <label>Same As Company Address1</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Address 1 : <span class="star-required">*</span></label>
                                                            <div class="col-md-9 {{ $errors->has('address1') ? ' has-error' : '' }}">
                                                                        <input type="text" name="address1" id="address1" class="form-control" value="" placeholder="Address 1">
                                                                        @if ($errors->has('address1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('address1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Address 2 :</label>
                                                            <div class="col-md-9 {{ $errors->has('address2') ? ' has-error' : '' }}">
                                                                        <input type="text" name="address2" id="address2" class="form-control" placeholder="Address 2">
                                                                        @if ($errors->has('address2'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('address2') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('country') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Country : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <select name="country" id="countries_states1" data-country="USA"  class="form-control countryId1 bfh-countries" placeholder="State">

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
                                                    </div>
                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                <input type="checkbox" class="" id="billingcity" name="billingcity" onclick="Fillcity(this.form)" >  <label>Same As Company City </label>
                                                                   
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('city') ? ' has-error' : '' }}{{ $errors->has('state') ? ' has-error' : '' }}{{ $errors->has('zip') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">City / State / Zip : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row"> 
                                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                        <input type="text" name="city" id="city" class="form-control" placeholder="City" >
                                                                        @if ($errors->has('city'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('city') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <?php 
                                                                        $statenamelist=DB::table('statemaster')->where('countrycode',$agent->basic_country)->get()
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

                                                                    <div class="col-md-4 {{ $errors->has('zip') ? ' has-error' : '' }}">
                                                                        <input type="text" id="zip" name='zip' class="form-control" placeholder="Zip" >
                                                                        @if ($errors->has('zip'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('zip') }}</strong>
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
                                                                <div class="col-md-8">
                                                                <input type="checkbox" class="" id="billingtelephone" name="billingtelephone" onclick="Filltelephone(this.form)" >  <label>Same As Company Telephone</label>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Telephone 1 : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1" placeholder="Telephone No">
                                                                        @if ($errors->has('telephone1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('telephone1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="telephone_type1" id="telephone_type1" class="form-control" placeholder="">
                                                                            <option value="">Select</option>
                                                                            <option value='Mobile'>Mobile</option>
                                                                            <option value='Home' >Home</option>
                                                                            <option value='Work' >Work</option>
                                                                            <option value='Office' >Office</option>
                                                                            <option value='Other' >Other </option>
                                                                        </select>
                                                                        @if ($errors->has('telephone_type1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('telephone_type1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" id="ext1" onkeypress="return isNumberKey(event)" readOnly  name='ext1' placeholder="Extension" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Telephone 2 :</label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" data-country="countries_states1" name="telephone2" id="telephone2" placeholder="Telephone No" >
                                                                        @if ($errors->has('telephone2'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('telephone2') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                                            <option value="">Select</option>
                                                                            <option value='Mobile'>Mobile </option>
                                                                            <option value='Home' >Home </option>
                                                                            <option value='Work'>Work </option>
                                                                            <option value='Office'>Office </option>
                                                                            <option value='Other' >Other    </option>
                                                                        </select>
                                                                        @if ($errors->has('telephone_type2'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('telephone_type2') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" id="ext2" onkeypress="return isNumberKey(event)" readOnly  name='ext2' placeholder="Extension" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Fax :</label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <input type="text" class="form-control " data-country="countries_states1" id="fax" name="fax" placeholder="Fax" >
                                                                        @if ($errors->has('fax'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('fax') }}</strong>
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
                                                                <div class="col-md-8">
                                                                <input type="checkbox" class="" id="billingemail" name="billingemail" onclick="Fillemail(this.form)" >  <label>Same As Company Email</label>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Email : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" >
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
                                                    <div class="form-tab-button" >
                                                        <div class="col-md-7 col-md-offset-3">
                                                            <div class="row" >
                                                                <div class="col-md-3" style="margin-left: 19% !important;">
                                                                    <input type="button" class="btn_new_save"
                                                                        id="addContactInfo" name="submit"
                                                                        value="Save">
                                                                </div>

                                                                <div class="col-md-3">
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

                                <div id="editContact" class="modal fade" role="dialog">
                                    <div class="modal-dialog" style="width:850px;">

                                        <!-- Modal content-->
                                        <div class="modal-content note" style="width:850px;">
                                            <div class="modal-header">
                                                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Contact</h4>
                                                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                            </div>
                                            <form action="" method="post">
                                                {{ csrf_field() }}
                                                <div class="modal-body">
                                                <input name="editcontactid" value="" type="hidden"
                                                            placeholder="" id="editcontactid" class="form-control">
                                                    <div class="col-md-12">
                                                        <div class="form-tab">
                                                            <label class="col-md-3">Name : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-2">

                                                                        <select name="edit_typename" id="edit_typename" class="form-control">
                                                                            <option value="mr">Mr.</option>
                                                                            <option value="mrs">Mrs.</option>
                                                                            <option value="miss">Miss.</option>
                                                                        </select>

                                                                    </div>
                                                                    <div class="col-md-4 {{ $errors->has('edit_fname') ? ' has-error' : '' }}">
                                                                        <input type="text" name="edit_fname" id="edit_fname" class="form-control" placeholder="First Name">
                                                                        @if ($errors->has('edit_fname'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_fname') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-2 {{ $errors->has('edit_mname') ? ' has-error' : '' }}">
                                                                        <input type="text" name="edit_mname" id="edit_mname" class="form-control"  placeholder="Middle">
                                                                        @if ($errors->has('edit_mname'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_mname') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4 {{ $errors->has('edit_lname') ? ' has-error' : '' }}">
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
                                                        <div class="form-tab {{ $errors->has('edit_address1') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Address 1 : <span class="star-required">*</span></label>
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
                                                                <input type="text" class="form-control"  id="edit_address2" name="edit_address2" placeholder="Address 2" value="">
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
                                                            <label class="col-md-3">Country : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <select name="edit_country" id="edit_countries_states1" data-country="USA"  class="form-control bfh-countries" placeholder="State">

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
                                                        <div class="form-tab {{ $errors->has('edit_city') ? ' has-error' : '' }}{{ $errors->has('edit_state') ? ' has-error' : '' }}{{ $errors->has('edit_zip') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">City / State / Zip : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row"> 
                                                                    <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                        <input type="text" name="edit_city" id="edit_city" class="form-control" placeholder="City" >
                                                                        @if ($errors->has('edit_city'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_city') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <?php 
                                                                        $statenamelist=DB::table('statemaster')->where('countrycode',$agent->basic_country)->get()
                                                                        ?>
                                                                        <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_countries_states1"  >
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

                                                                    <div class="col-md-4 {{ $errors->has('edit_zip') ? ' has-error' : '' }}">
                                                                        <input type="text" id="edit_zip" name='edit_zip' class="form-control" placeholder="Zip" >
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
                                                        <div class="form-tab {{ $errors->has('edit_telephone1') ? ' has-error' : '' }} {{ $errors->has('edit_telephone_type1') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Telephone 1 : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control " data-country="edit_countries_states1" name="edit_telephone1" id="edit_telephone1" placeholder="Telephone No">
                                                                        @if ($errors->has('edit_telephone1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_telephone1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="edit_telephone_type1" id="edit_telephone_type1" class="form-control" placeholder="">
                                                                            <option value='Mobile'>Mobile</option>
                                                                            <option value='Home' >Home</option>
                                                                            <option value='Work' >Work</option>
                                                                            <option value='Office' >Office</option>
                                                                            <option value='Other' >Other </option>
                                                                        </select>
                                                                        @if ($errors->has('edit_telephone_type1'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_telephone_type1') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" id="edit_ext1" onkeypress="return isNumberKey(event)" readOnly  name='edit_ext1' placeholder="Extension" >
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
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" data-country="edit_countries_states1" name="edit_telephone2" id="edit_telephone2" placeholder="Telephone No" >
                                                                        @if ($errors->has('edit_telephone2'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_telephone2') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select name="edit_telephone_type2" id="edit_telephone_type2" class="form-control" placeholder="">
                                                                            <option value='Mobile'>Mobile </option>
                                                                            <option value='Home' >Home </option>
                                                                            <option value='Work'>Work </option>
                                                                            <option value='Office'>Office </option>
                                                                            <option value='Other' >Other    </option>
                                                                        </select>
                                                                        @if ($errors->has('edit_telephone_type2'))
                                                                        <span class="help-block">
                                                                            <strong>{{ $errors->first('edit_telephone_type2') }}</strong>
                                                                        </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="edit_ext2" readOnly  name='edit_ext2' placeholder="Extension" >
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
                                                                        <input type="text" class="form-control" data-country="countries_states1" id="edit_fax" name="edit_fax" placeholder="Fax" >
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
                                                        <div class="form-tab {{ $errors->has('edit_email') ? ' has-error' : '' }}">
                                                            <label class="col-md-3">Email : <span class="star-required">*</span></label>
                                                            <div class="col-md-9">
                                                                <div class="row">
                                                                    <div class="col-md-8">
                                                                        <input type="text" class="form-control" id="edit_email" name="edit_email" placeholder="Email" >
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
                                                    <div class="form-tab-button" >
                                                        <div class="col-md-7 col-md-offset-3">
                                                            <div class="row">
                                                                <div class="col-md-3" style="margin-left: 19% !important;">
                                                                    <input type="button" class="btn_new_save"
                                                                        id="editContactInfo" name="submit"
                                                                        value="Save">
                                                                </div>

                                                                <div class="col-md-3">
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

                                <div class="tab-pane fade <?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "Agent_tab") {
                                        echo " in active";
                                    } ?>" id="9">
                                        <?php 
                                        $affiliatename=DB::table('AgencyInsurancelicense')->where('agent_id',$agent->id)->get();

                                        ?>
                                     <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagent" style="margin-bottom: 18px !important;">
                                             <div class="add-btn" >
                                          <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;margin-right: 0;" data-toggle="modal" data-target="#myModalagentadd">Add License</a>
                                    </div>
                                            <thead class="table-thead">
                                                <tr>
                                                    <th width="4%">No.</th>
                                                    <th width="20%">State</th>
                                                    <th width="17%">Type of Lice</th>
                                                    <th width="17%">License Exp Dt</th>
                                                    <th width="7%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($affiliatename as $key=>$affiliate)
                                                
                                                <tr>
                                                    <td style="text-align:center">{{++$key}}</td>
                                                    <td>{{$affiliate->state}}</td>
                                                    <td>{{$affiliate->profession}}</td>
                                                    <td>{{$affiliate->duedate}}</td>

                                                    <td class="action" style="text-align:center;vertical-align:middle;">
                                                            @if(isset($affiliate->id))
                                                            
                                                            <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinliagent({{$affiliate->id}})" data-id="{{$affiliate->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                {event.preventDefault();document.getElementById('delete-id-{{$affiliate->id}}').submit();} else{event.preventDefault();}" href="{{route('agentremovelice',$affiliate->id)}}"><i class="fa fa-trash" style="color: red;"></i></a>
                <form action="{{ route('agentremovelice',$affiliate->id) }}" method="post" style="display:none" id="delete-id-{{$affiliate->id}}">
                                                                                    {{csrf_field()}} {{method_field('POST')}}
                                                                                </form> 

                                                            @endif
                                                    </td>
                                                </tr>
                                                @endforeach 
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade <?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "User_tab") {
                                        echo " in active";
                                    } ?>" id="10">
                                   <div class="tab-content displayallcheckbox" style="border-top:none !important; ">
                                     <form method="post" class="" id="editAgentForm" action="{{route('agentupdateagency',$agent->id)}}" enctype="multipart/form-data">
                                            {{csrf_field()}} {{method_field('post')}}
                                            <div id="utab1" class="tab-pane fade active in">
                                                <div class="userpermissionbox">
                                                   <div class="row">
                                                        <div class="col-md-5"><label
                                                                class="perttl pull-right left_991">Agent / Employee / User</label></div>
                                                        <div class="col-md-7">
                                                            <ul class="chkboxtab">
                                                                <li>
                                                                   <input type="checkbox" id="insurance_Agentwork_all_access5"
                                                                    name="agentemployeuserall"
                                                                    value="1" class="check" @if(isset($agent->agentemployeuserall)) checked @endif>All
                                                                    
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="addaccess6"
                                                                        name="addaccess" value="1"
                                                                        class="check" @if(isset($agent->addaccess)) checked @endif>Add 
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="editaccess6"
                                                                        name="editaccess" value="1"
                                                                        class="check" @if(isset($agent->editaccess)) checked @endif>Edit 
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="updateaccess6"
                                                                        name="updateaccess" value="1"
                                                                        class="check" @if(isset($agent->updateaccess)) checked @endif>View 
                                                                </li>
                                                                <li>
                                                                    <input type="checkbox" id="deleteaccess6"
                                                                        name="deleteaccess" value="1"
                                                                        class="check" onclick="return false" @if(isset($agent->deleteaccess)) checked @endif>Delete 
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clear"></div>
                                            </div>
                                             <!-- <div class="col-md-12">
                                                <div class="col-md-3 col-md-offset-3" style="margin-left: 36%;display:flex;">
                                                            <button type="submit" class="btn_new_save"  style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                                            <a href='#' class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;"> Cancel </a>
                                                           
                                                </div>
                                            </div> -->
                                        </form>
                                        </div>
                                        <div class="modal-footer">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><input class="btn_new_save" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                                    <li><a  href='#' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                </div>
                                <div class="tab-pane fade <?php if (isset($_REQUEST['selectedtab']) && $_REQUEST['selectedtab'] === "Security_tab") {
                                                            echo " in active";
                                                        } ?>" id="3">
                                <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">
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
                                            <input type="text" name="username" readonly value="{{$agent->email}}" class="form-control" placeholder="User Name" >
                                        </div>
                                    </div>

                                    <div class="form-tab {{ $errors->has('password') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Password :</label>
                                        <div class="col-md-6">
                                            <input type="password" id="newpasspassword" name="password" data-bv-field="password" value="{{$agent->newpassword}}" class="form-control" readonly="">
                                            <span toggle="#password"
                                                                class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>
                                            @if ($errors->has('password'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('password') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <label class="col-md-3">Reset Days : </label>
                                        <div class="col-md-2">
                                            <select name="reset" id="resetdays" class="form-control" readonly="" disabled  onchange="addday(this)" >
                                                <!--<option value="120">120</option>-->
                                                <option value=""></option>
                                                <option value="30" @if($agent->resetdays=='30') selected @endif>30</option>
                                                <option value="45" @if($agent->resetdays=='45') selected @endif>45</option>
                                                <option value="60" @if($agent->resetdays=='60') selected @endif>60</option>
                                                <option value="120" @if($agent->resetdays=='120') selected @endif>120</option>
                                            </select>
                                        </div>
                                        <label class="col-md-2">Reset Date : </label>
                                        <div class="col-md-2">
                                            <input type="text" name="reset_date" id="reset_date" value="@if($agent->resetdate) {{date('m/d/Y',strtotime($agent->resetdate))}} @endif" class="form-control reset_date" readonly="">
                                            </select>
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
                                            <input type="password" id="ans1" name="ans1" readonly value="{{$agent->ans1}}" class="form-control" placeholder="" >
                                            <span toggle="#ans1"
                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>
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
                                            <input type="password" name="ans2" id="ans2" readonly value="{{$agent->ans2}}" class="form-control" placeholder="" >
                                            <span toggle="#ans2"
                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>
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
                                            <input type="password" id="ans3" name="ans3" readonly value="{{$agent->ans3}}" class="form-control" placeholder="" >
                                            <span toggle="#ans3"
                                                                class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                    <div class="col-md-12">
                                      
                                        <!--<div class="col-md-3 col-md-offset-3" style="margin-left: 36%;display:flex;">
                                                    <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" >Save</button>
                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>
                                                    
                                        </div>-->
                                    </div>
                                </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="4">
                                Dues
                                </div>
                                
                                <div class="tab-pane" id="5">
                                Product Info
                                </div>
                                <div class="tab-pane" id="7">
                                    <div class="responsibility-8">                    
                                        <div id="responsibility">
                                            <h1>History</h1>
                                        </div>
                                    </div>

                                </div>

                                <div class="tab-pane" id="8">
                                    <div class="responsibility-8">                    
                                        <div id="responsibility">
                                            <div class="tabbable-custom nav-justified">
                                                <!-- Start Tab -->
                                                <?php
                                                    $conversation_tab = 'active';
                                                        $notes_tab = '';

                                                        if (request('active') == 2) {
                                                            $conversation_tab = '';
                                                            $notes_tab = 'active';
                                                        }
                                                ?>
                                                <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                                    <li class="{{$conversation_tab}}"> <a href="#conversation" data-toggle="tab" class="tab_click" aria-expanded="true"> Conversation </a> </li>
                                                    <li class="{{$notes_tab}}"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Note </a> </li>
                                                    <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                                    <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>--> 
                                                </ul>
                                                <!-- End Tab -->
                                                <div class="tab-content">
                                                    <!-- Start Company Info Tab -->
                                                    <div class="tab-pane {{$conversation_tab}}" id="conversation">
                                                       
                                                        
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">
                                                                 <div class="col-md-3 pull-right-add fixed-element" >
                                                                <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>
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
                                                                    @foreach($conversations->where('agentbrokerid',$agent->id) as $key=>$conv)
                                                                    <tr>
                                                                        <td style="text-align:center">{{++$key}}</td>
                                                                        <td style="text-align:center">{{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}</td>
                                                                        <td>{{$conv->condescription}}</td>
                                                                        <td>{{$conv->connotes}}</td>
                                                                        <td class="action" style="text-align:center;vertical-align:middle;">
                                                                                <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletecoversationsheet',$conv->id)}}"><i class="fa fa-trash"></i></a>
                                                                                <form action="{{ route('deletecoversationsheet',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">
                                                                                    {{csrf_field()}} {{method_field('POST')}}
                                                                                </form>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach 
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane {{$notes_tab}}" id="note">
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                            <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>               
                                                        </div>
                                                                            <div class="clearfix"></div>
                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                            <div class="clear"></div>
                                                            <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTable">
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
                                                                    @foreach($notes->where('noteagentbrokerid',$agent->id) as $key=>$note)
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
                                                                                <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                                <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('deletenotesheet',$note->id)}}"><i class="fa fa-trash"></i></a>
                                                                                <form action="{{ route('deletenotesheet',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">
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

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </form>
                                </div>


                                <div class="tab-pane" id="6">
                                    <div class="tabbable-custom nav-justified">
    <!-- Start Tab -->
    <?php
                $conversation_tablice = 'active';
                $notes_tablice = '';

                if (request('active') == 2) {
                    $conversation_tablice = '';
                    $notes_tablice = 'active';
                }
    ?>
    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
        <li class="{{$conversation_tablice}}"> <a href="#conversationlice" data-toggle="tab" class="tab_click" aria-expanded="true"> Business License </a> </li>
        <li class="{{$notes_tablice}}"> <a href="#notelice" data-toggle="tab" class="tab_click" aria-expanded="true"> Insurance License Information </a> </li>
        <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
        <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>--> 
    </ul>
    <!-- End Tab -->
    <div class="tab-content">
        <!-- Start Company Info Tab -->
        <div class="tab-pane {{$conversation_tablice}}" id="conversationlice">
        
            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
               <form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">
                                {{csrf_field()}} {{method_field('PATCH')}}
                                <input type="hidden" name="tabtoredirect" value="6">
                                    <div class="form-tab-title">
                                        <h4>Business License</h4>
                                    </div>
                                    <?php 
                                    
                                    if(!empty($agent->physical_city) || !empty($agent->physical_state))
                                    {
                                    ?>
                                    <div class="federal_tabs_main">
                                        <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">
                                            <div class="federal_tab federal_bl_juris" style="width:16% !important">
                                                <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>
                                                <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">
                                                    <option value="">Select</option>
                                                    <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option>
                                                    <option value="County" @if($agent->business_license_jurisdiction=='County') selected @endif>County</option>
                                                </select>
                                                @if ($errors->has('business_license_jurisdiction'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_city" style="width:14% !important">
                                                <label id="city-change" class="control-label" style="display:none;float:left;">City :</label> 
                                                <label id="county-change" class="control-label" style="float:left;">County :</label>
                                                <input name="business_license" placeholder="" value="{{ $agent->business_license}}" type="text" id="business_license" class="form-control" readonly />
                                                <input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" />
                                                @if ($errors->has('business_license'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_city">
                                                <label id="city-change1" class="control-label" style="display:none;float:left;">City # :</label> 
                                                <label id="county-change1" class="control-label" style="float:left;">County # :</label>
                                                <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" />
                                                @if ($errors->has('business_license1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license1') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_lic" style="width:14% !important">
                                                <label id="county-change1" class="control-label" style="float:left;">License # :</label>
                                                <input name="business_license3" placeholder="" value="{{ $agent->business_license3}}" type="text" id="business_license1" class="form-control" />
                                                @if ($errors->has('business_license3'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license3') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_expire">
                                                <label class="control-label" style="float:left;">Expire Date :</label>
                                                <input type="text" class="form-control" id="due_date7" name="due_date2" value="{{$agent->due_date2}}">
                                            </div>
                                             <div class="federal_tab federal_bl_expire">
                                                <label class="control-label" style="float:left;">Upload license :</label>
                                                <input type="file" name="uploadlicense" value="upload license">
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

                                       

                                    </div>

                                    <div class="form-tab">
                                        <div class="col-md-12">
                                            <div class="col-md-3 col-md-offset-3" style="margin-left: 36%;display:flex;">
                                                        <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" >Save</button>
                                                        <a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: 15px;"> Cancel </a>
                                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                            </div>
                                        </div>
                                    </div>
                                <?php }else{ ?>
                                    <h2 style="margin-right: 195px;float: right;">Please Filled out first physical location address </h2>
                                <?php } ?>
                                </form>
            </div>
        </div>

        <div class="tab-pane {{$notes_tablice}}" id="notelice">
          
                                <div class="clearfix"></div>
            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                <div class="clear"></div>
                <table class="table table-hover table-bordered dataTable no-footer text-left" id="NotesDataTableline">
                      <div class="col-md-3 pull-right-add fixed-element" style="margin-left: -304px;">
                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNotelic" data-toggle="modal" data-target="#myModalnoteslic">Add Insurance License</a>               
                    </div>
                    <thead class="table-thead">
                        <tr>
                            <th width="4%">No.</th>
                            <th>State</th>
                            <th>Profession</th>
                            <th>Type of License</th>
                            <th>License #</th>
                            <th>Due Date</th>
                             <th>Effective Date</th>
                             <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $Insurancelicense=DB::table('Insurancelicense')->where('agent_id',$agent->id)->get();
                            $i=1;
                            foreach ($Insurancelicense as $key => $value) {
                             
                        ?>
                        <tr>
                            <td style="text-align:center">{{$i}}
                            </td>
                            <td style="text-align:center">{{$value->state}}
                            </td>
                            <td style="text-align:center">{{$value->profession}}
                            </td>
                            <td style="text-align:center">{{$value->typeoflicense}}
                            </td>
                            <td style="text-align:center">{{$value->license}}
                            </td>
                            <td style="text-align:center">{{$value->duedate}}
                            </td>
                            <td style="text-align:center">{{$value->effectivedate}}
                            </td>
                             <td style="text-align:center">
                                <?php 
                                if(!empty($value->licensename))
                                {

                                ?>
                               <a  href="{{ s3_public_url('storage/Licensepdf/' . $value->licensename) }}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a>
                           <?php } ?>
                                 <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>

                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancelidestroy',$value->id)}}"><i class="fa fa-trash"></i></a>
                <form action="{{ route('insurancelidestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">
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
                                <!--<form method="post" class="" id="editAgentForm" action="{{route('agent.update',$agent->id)}}" enctype="multipart/form-data">
                                {{csrf_field()}} {{method_field('PATCH')}}
                                <input type="hidden" name="tabtoredirect" value="6">
                                    <div class="form-tab-title">
                                        <h4>Business License</h4>
                                    </div>

                                    <div class="federal_tabs_main">
                                        <div class="federal_tabs {{ $errors->has('business_license_jurisdiction') ? ' has-error' : '' }}">
                                            <div class="federal_tab federal_bl_juris">
                                                <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>
                                                <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">
                                                    <option value="">Select</option>
                                                    <option value="City" @if($agent->business_license_jurisdiction=='City') selected @endif>City</option>
                                                    <option value="County" @if($agent->business_license_jurisdiction=='County') selected @endif>County</option>
                                                </select>
                                                @if ($errors->has('business_license_jurisdiction'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license_jurisdiction') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_city">
                                                <label id="city-change" class="control-label" style="display:none;">City :</label> 
                                                <label id="county-change" class="control-label">County :</label>
                                                <input name="business_license" placeholder="" value="{{ $agent->business_license}}" type="text" id="business_license" class="form-control" readonly />
                                                <input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" />
                                                @if ($errors->has('business_license'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_city">
                                                <label id="city-change1" class="control-label" style="display:none;">City # :</label> 
                                                <label id="county-change1" class="control-label">County # :</label>
                                                <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" />
                                                @if ($errors->has('business_license1'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license1') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_lic">
                                                <label id="county-change1" class="control-label">License # :</label>
                                                <input name="business_license3" placeholder="" value="{{ $agent->business_license3}}" type="text" id="business_license1" class="form-control" />
                                                @if ($errors->has('business_license3'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('business_license3') }}</strong>
                                                </span>
                                                @endif
                                            </div>

                                            <div class="federal_tab federal_bl_expire">
                                                <label class="control-label">Expire Date :</label>
                                                <input type="text" class="form-control" id="due_date2" name="due_date2" value="{{$agent->due_date2}}">
                                            </div>
                                        </div>

                                        <div class="federal_tabs">
                                            <div class="federal_tab federal_bl_juris"></div>
                                            <div class="federal_tab federal_bl_city"></div>
                                            <div class="federal_tab federal_bl_city"></div>

                                            <div class="federal_tab federal_bl_lic">
                                                <a style="display:block;" data-toggle="modal" num="{{$agent->id}}" class="btn btn-view-license openBtn Pro-btn btn-yellow">View License</a>
                                               
                                            </div>
                                            <div class="federal_tab federal_bl_expire">
                                                <a style="display:block;" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew</a>
                                              
                                            </div>
                                        </div>

                                        <div class="form-tab-title">
                                            <h4>Insurance License Information</h4>
                                        </div>

                                        <div class="profess_tabs_main">
                                            <div class="profess_tabs">
                                                <div class="profess_tab profess_state">
                                                    <label>State :</label>
                                                    <select name="profession_state[]" id="profession_state" class="form-control-insu" placeholder="State">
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
                                                <div class="profess_tab profess_profession">
                                                    <label> Profession :</label>
                                                    <select type="text" class="form-control-insu" id="" name="profession[]">
                                                        <option value="">Select</option>
                                                        <option value="Life">Life</option>
                                                        <option value="Health">Health</option>
                                                        <option value="Life & Health">Life & Health</option>
                                                        <option value="Property & Casualty">Property & Casualty</option>
                                                    </select>
                                                </div>

                                                <div class="profess_tab profess_type_license">
                                                    <label>Type of License ?? :</label>
                                                    <select type="text" name="profession_license_type[]" id="" class="form-control-insu">
                                                        <option value="">Select</option>
                                                        <option value="Agent">Agent</option>
                                                        <option value="Agency">Agency</option>
                                                        <option value="Company Name">Company Name</option>
                                                    </select>
                                                </div>

                                                <div class="profess_tab profess_license">
                                                    <label>License # :</label>
                                                    <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" >
                                                </div>

                                                <div class="profess_tab profess_due_date">
                                                    <label>Due Date :</label>
                                                    <input name="profession_epr_date[]" placeholder="Effective Date" value="" type="text" id="profession_epr_date" class="form-control-insu effective_date1">
                                                </div>

                                                <div class="profess_add">
                                                    <a href="javascript:void(0);" id="add_button_pro" class="btn_new btn-add btn_professional btn_professional_add"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                                   
                                                </div>

                                                <div class="profess_tab profess_notes">
                                                    <label>Notes :</label>
                                                    <input name="profession_note[]" placeholder="Note" value="" type="text" id="profession_note" class="form-control-insu">
                                                    <input name="profession_id[]" placeholder="Expire Date" value="" type="hidden" id="" class="form-control-insu">
                                                </div>

                                                <div class="profess_tab profess_type_license">
                                                </div>

                                                <div class="profess_view_license">
                                                    <a style="" num="{{$agent->pro_id}}" class="btn btn-view-license openBtn Pro-btn">View License</a>
                                                </div>

                                                <div class="profess_renew">
                                                    <a style="" href="javascript:void(0);" class="btn btn-renew Pro-btn">Renew Now</a>
                                                </div>

                                            </div>

                                        </div>	

                                    </div>
                                    <div class="form-tab">
                                    <div class="col-md-12">
                                        <div class="col-md-7 col-md-offset-4" style="margin-left: 25%;display:flex;">
                                                    <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:30%;">Save</button>
                                                    <a href='{{url('/Ganesh-Admin/agent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>
                                                   
                                        </div>
                                    </div>
                                </div>
                                </form>-->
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
        <div class="modal-dialog" style="width:100%;">
            <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addagentliceaddagency') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="max-width: 1396px !important;">
                    <div class="modal-header icon-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add License</h4>
                         @if($agent->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                    <input type="hidden" name="agencyisredirect" value="{{$agent->id}}">
                    <input type="hidden" name="agencycompayname" value="{{$agent->company_name}}">
                    <div class="modal-body" style="width:102% !important;">
                        <div style="">
                            <!--<div class="row mt-3" style="margin-top:20px;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Agent Name:</strong></label>
                                            <div class="col-md-5"
                                                style="padding-left:2px!important; padding-right:0px!important">
                                               
                                                <input type="text" name="fname" id="" class="form-control" value="" placeholder="fname">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-9"
                                                style="padding-right: 0px!important; padding-left: 0px;">
                                                <input type="text" name="mname" id="mname"
                                                    class="form-control" placeholder="mname"
                                                    value="" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-8" style="width: 174px;">
                                                <input type="text" name="lname" id="lname"
                                                    class="form-control" value=""
                                                    placeholder="lname" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>-->
                            <div class="row">
                                <div class="{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-12">
                                    <div class="">
                                        <label class="control-label col-md-3 text-right"
                                            style="width: 22.5%!important;"><strong>Type of License:</strong></label>
                                        <div class="col-md-1" style="width: 226px;">
                                            <div class="">
                                               <select type="text" class="form-control-insu" id="" name="agent[1][position]">
                                                    <option value="">Select</option>
                                                    <option value="Life">Life</option>
                                                    <option value="Health">Health</option>
                                                    <!-- <option value="Life &amp; Health">Life &amp; Health</option> -->
                                                    <option value="Property &amp; Casualty">Property &amp; Casualty</option>
                                                    <option value="All Three">All Three</option>
                                                </select>
                                            </div>
                                           
                                        </div>
                                        <div class="col-md-1 pr-0" style="width: 111px;">
                                            <div class="">
                                                <select class="form-control" name="agent[1][agentstate]" id="conrelatednames">
                                                    <option value="">Select</option>
                                                    @foreach (DB::table('statemaster')->get() as $related)
                                                       <option value="{{ $related->code }}">
                                                            {{ $related->code }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1 pr-0" style="margin-left: 15px;width: 109px;">
                                            <div class="">
                                                <input type="text" class="form-control" name="agent[1][licensenumber]" placeholder="License #">
                                            </div>
                                        </div>
                                         <div class="col-md-1" style="margin-left: 14px;width: 167px;">
                                            <div class="">
                                                <input type="text" class="form-control showexplinceid opendate" name="agent[1][efflicensedate]" id="effective_date" placeholder="Eff license date" >
                                            </div>
                                        </div>
                                         <div class="col-md-1" style="margin-left: -2px;width: 167px;">
                                            <div class="">
                                                <input type="text" class="form-control showexplinceid opendate" name="agent[1][explicensedate]" id="expire_date" placeholder="Exp license date" >
                                            </div>
                                        </div>
                                        <div class="col-md-1" style="width: 143px;">
                                            <div class="">
                                                <input type="file" class="form-control" name="agent[1][agentfile]" id="agentfile" >
                                                <a id="agentfileLink" href="#" target="_blank" style="display:none;">View Existing File</a>
                                            </div>
                                        </div>


                                        <div class="col-md-1"  style="margin-left: 11.5px;">
                                           
                                               {{-- <button class="btn btn-success addbtn" type="button" onclick="education_fields();"style="color: white;"> Add </button> --}}
                                               <button class="btn btn-success addbtn" type="button" onclick="education_fields();"style="color: white;width: 34px;background: linear-gradient(180deg, #ffe4a3 19%, #f5c34d 55%) !important;"> <i class="fa fa-plus"></i> </button>
                                            
                                        </div>  
                                         <div id="education_fields"> </div>   
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-tab-button" style="margin-left:35%">
                                <div class="row">
                                    <div class="col-md-1"> 
                                        <input class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important" id="recInserts" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2">
                                        <a class="btn_new_cancel" style="padding:0px !important;width:78px !important;height:26px !important;margin-left: 30px;" data-dismiss="modal">Cancel</a>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-footer">

                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                            </ul>
                        </div>

                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

                    </div>
                </div>

            </form>
        </div>
    </div>

<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:680px;">
            <form method="post" id="saveConversation1" onsubmit="checkValidation();" action="{{ route('addcoversationsheet_ico') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="width:770px; padding: 0 !important;">
                    <div class="modal-header icon-header">
                        <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Conversation Sheet</h4>
                         @if($agent->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                    </div>
                    <div class="modal-body" style="width:800px;">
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
                                                    id="type_user_add" readonly style="pointer-events:none;appearance:none;">
                                                    <option>Select</option>
                                                    <option>EE-User</option>
                                                    <option >Insurance Company</option>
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
                                        <label class="control-label col-md-4"
                                            style=" text-align:right; width:140px;"><strong>Related to:</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-2">
                                            <div class="">
                                                <select class="form-control" name="conrelatedname" id="conrelatednames">
                                                    <option value="">Select</option>
                                                    @foreach (DB::table('relatednames')->get() as $related)
                                                        <option value="{{ $related->relatednames }}">
                                                            {{ $related->relatednames }}</option>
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
                            <div class="form-group" id="insurancecompanyid_add" style="display:none">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Insurance Company :</strong></label>
                                    <div class="col-md-5">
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

                            <div class="form-group" id="agentbrokerid_add">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent
                                            / Agency:</strong></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="agentbrokerid" style="pointer-events:none;appearance:none;" readonly>
                                            <option value="">Select</option>
                                            @foreach ($agentBroker as $agt)
                                                <option value="{{ $agt->id }}" @if($agt->id == $agent->id) selected @endif>{{ $agt->fname }}
                                                    {{ $agt->mname }} {{ $agt->lname }}</option>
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

                            <div class="form-tab-button" style="margin-left:25%">
                                <div class="row">
                                    <div class="col-md-2" style="width:22%"> 
                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:22%">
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
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="UpdateConversation" action="{{route('updatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" name="cs_id" id="connotes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Conversation Sheet</h4>
                         @if($agent->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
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
                                            <input type="text" name="date" id="con_date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;" ><strong>Day:</strong></label>
                                        <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">
                                            <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-8" style="width: 174px;">
                                            <input type="text" name="time" id="con_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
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
                                        <div class="" style="pointer-events:none">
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

                                </div>
                            </div>

                            <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4" style=" text-align:right; width:122px;"><strong>Related to:</strong></label>
                                    <div class="col-md-6">
                                        <div class="">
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
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; display: flex;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp; 
                                        <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                        <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                        <input type="hidden" id="editcustomerid" name="editcustomerid" value>
                        <div class="form-group" id="agentbrokerid">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Agency:</strong></label>
                                <div class="col-md-5" style="pointer-events:none">
                                    <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" readonly style="pointer-events:none;appearance:none;">
                                        <option value="">Select</option>
                                        @foreach($agentBroker as $agt)
                                        <option value="{{$agt->id}}" @if($agt->id == $agent->id) selected @endif>{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>
                                        @endforeach                      
                                    </select>
                                </div>

                            </div>
                        </div>
                        
                        <div class="form-group" id="employeeuserid_ins" style="display:none;">
                            <div class="row">
                            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>EE-User:</strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="employeeuserid" >
                                        <option value="">Select</option>
                                        @foreach($listemployeeuser as $employee)
                                            <option value="{{$employee->id}}">{{$employee->fname}} {{$employee->mname}} {{$employee->lname}}</option>
                                        @endforeach                      
                                    </select>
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
                                    <select class="form-control" name="customerid" >
                                        <option value="">Select</option>
                                        @foreach($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>
                                        @endforeach                      
                                    </select>
                                </div>
                               
                            </div>
                       </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>
                                <div class="col-md-9">
                                    <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

                                </div>
                            </div>
                        </div>

                        <div class="form-tab-button" style="margin-left:25%">
                            <div class="row">
                                <div class="col-md-2" style="width:22%">
                                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2" style="width:22%">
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

<!--Modal Notes Start-->
<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog" style="width:900px;">
        <form method="post" id="saveNotes" action="{{route('updatenotesheet')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <input type="hidden" name="edit_notes_id" id="edit_notes_id" value="">
            <!-- Modal content-->
            <div class="modal-content" style="width:900px;">
                <div class="modal-header">
                <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Note</h4>
                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:900px;">
                    <div style="max-width:700px; margin:0px auto;">
                        <div class="row mt-3" style="margin-top:20px;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>
                                        <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">
                                         <!--<input type="text" class="form-control effective_date2"/>-->
                                            <input type="text" name="notedate" id="note_date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>
                                        <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">
                                            <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="row">
                                        <label class="control-label col-md-3"><strong>Time:</strong></label>
                                        <div class="col-md-5" style="padding-right:0px!important;">
                                            <input type="text" name="notetime" id="note_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">   
                            <div class="form-group col-md-5">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Select:</strong></label>
                                    <div class="col-md-8" style="width: 193px; padding-right: 0px;pointer-events:none">
                                        <div class="">
                                            <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit">
                                                <option>Select</option>
                                                <option value="EE-User">Employee / User</option>
                                                <option value="Insurance Company">Insurance Company</option>
                                                <option value="Customer">Customer</option>
                                                <option value="Agent/Agency" selected>Agent / Agency</option>
                                            </select>
                                            <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">
                                <div class="row">
                                    <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>
                                    <div class="col-md-6">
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
                                    <div class="col-md-1" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                                        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp; 
                                        <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                        <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                        <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                        <div class="form-group" id="noteagentbrokerid">
                            <div class="row">
                                <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent / Agency:</strong></label>
                                <div class="col-md-5" style="pointer-events:none">
                                    <select class="form-control" name="editnoteagentbrokerid" id="editnoteagentbrokerid" readonly style="pointer-events:none;appearance:none;">
                                        <option value="">Select</option>
                                        @foreach($agentBroker as $agt)
                                        <option value="{{$agt->id}}" @if($agent->id == $agt->id) selected @endif>{{$agt->fname}} {{$agt->mname}} {{$agt->lname}}</option>
                                        @endforeach                      
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types of Note: <span class="star-required">*</span></strong></label>
                                <div class="col-md-5">
                                    <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                        <option value="">Select</option>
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
                                    <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                <div class="col-md-2">
                                    <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save">
                                </div>
                                <div class="col-md-2">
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
<!--Modal Notes End-->
<div id="alertss11" class="modal fade" role="dialog" >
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
    <div id="alertss12" class="modal fade" role="dialog" >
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
    function deletesosCerti(certiname,type) {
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
                agent_id:agent_id,
                type: type
            },
            success: function(data) {
                alert('File Deleted Successfully!');
                window.location.href = '{{url("Ganesh-Admin/agent/")."/".$agent->id}}/edit?tab=4';
            }
        });
    }
    window.pressedfed_file = function(){
        var b = document.getElementById('sos_certi_one');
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
    window.pressedfed_file1 = function(){
        var b = document.getElementById('sos_certi_two');
        if(b.value == "")
        {
            tax_fed_file12.innerHTML = "Choose file";
            $("#photo_file2").html('Choose file');
        }
        else
        {
            var theSplit = b.value.split('\\');
            $("#photo_file2").html(theSplit[theSplit.length-1]);
        }
    };
    $(document).ready(function(){
        $('#insuranceCompanyNote').on('click',function() {
            $('.NoteTitleLeft').html('{{$agent->agent_id}}');
            $('.NoteTitleRight').html('{{$agent->company_name}}');
            $('#notetype_user').val('Agent / Agency');
            $('#notetype_user').attr('style','pointer-events:none');
            $('#notetype_user').attr('readonly','readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style','pointer-events:none');
            $('#noteagentagency').attr('readonly','readonly');
            $('#moduletoredirect_note').val('agent');
        });
        var table = $('#ContactDataTable').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4,5],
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
    } );
     var table7 = $('#ConversationDataTableagent').DataTable( {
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

    
    
        $('#permenant_note_add').on('click',function() {
                $('#notesrelatedcat').find('option[text="Permenant Note"]').val();
                $('#myModalnotes').modal('show');
            });
        $(document).on('click','#update_email',function() {
            var email = $('#email').val();
            var old_email = "{{$agent->email}}";
            if(old_email == email)
            {
                $('#alertss11').modal('show');
            }
            else
            {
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
        if ($('#telephone_type1').val() == 'Office')
        {
        document.getElementById('ext1').removeAttribute('readonly');
        }
        else
        {
        document.getElementById('ext1').readOnly = true;
        $('#ext1').val('');
        }
        if ($('#telephone_type2').val() == 'Office')
        {
        document.getElementById('ext2').removeAttribute('readonly');
        }
        else
        {
        document.getElementById('ext2').readOnly = true;
        $('#ext2').val('');
        }
            $("#myTab").on("click", function (e) {
        //debugger
        //var ref_this = $("ul.tabs li a.active");
                $('#edit_telephone_type1').on('change',function() {
                    if ($('#edit_telephone_type1').val() == 'Office')
                    {
                    document.getElementById('edit_ext1').removeAttribute('readonly');
                    }
                    else
                    {
                    document.getElementById('edit_ext1').readOnly = true;
                    $('#edit_ext1').val('');
                    }
                });
                $('#edit_telephone_type2').on('change',function() {
                    if ($('#edit_telephone_type2').val() == 'Office')
                    {
                    document.getElementById('edit_ext2').removeAttribute('readonly');
                    }
                    else
                    {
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
    $(document).on('change', '#typeofservice', function()
    {
    //console.log('htm');
    var id = $(this).val();
    $.get('{!!URL::to(' / faderal')!!}?id=' + id, function(data)
    {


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
    $.each(data, function(index, subcatobj)
    {
    var date = <?php echo - date('Y'); ?>;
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
    });</script>
<script type="text/javascript">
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
                    $('#edit_typename').val(data['nametype']);
                    $('#edit_fname').val(data['fname']);
                    $('#edit_mname').val(data['mname']);
                    $('#edit_lname').val(data['lname']);                    
                    $('#edit_address1').val(data['address1']);
                    $('#edit_address2').val(data['address2']);
                    $('#edit_countries_states1').val(data['country']);
                    if(data['country'] == 'USA')
                    {
                        $("#edit_telephone1").mask("(999) 999-9999");
                        $("#edit_telephone2").mask("(999) 999-9999");
                        $("#edit_fax").mask("(999) 999-9999");
                        $("#edit_zip").mask("99999");
                    }
                    else
                    {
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
                    if(data['telephone1_type'] == 'Office')
                    {
                        $('#edit_ext1').removeAttr('readonly');
                    }
                    else
                    {
                        $('#edit_ext1').attr('readonly','readonly');
                        $('#edit_ext1').val('');
                    }
                    if(data['telephone2_type'] == 'Office')
                    {
                        $('#edit_ext2').removeAttr('readonly');
                    }
                    else
                    {
                        $('#edit_ext2').attr('readonly','readonly');
                        $('#edit_ext2').val('');
                    }
                    $('#edit_telephone2').val(data['telephone2']);
                    $('#edit_telephone_type2').val(data['telephone2_type']);
                    $('#edit_ext2').val(data['ext2']);
                    $('#edit_fax').val(data['fax']);
                    $('#edit_email').val(data['email']);
                    $('#editcontactid').val(data['id']);
                    $('#editContact').modal('show');
                }
            });
        }
    function checkemail1()
            {
            var email = document.getElementById("email").value;
            //alert(client_id);
            if (email)
            {
            $.ajax({
            type: 'get',
                    url: '{!!URL::to(' / getemail')!!}',
                    data: {
                    email:email,
                    },
                    success: function (response) {
                    $('#email_status1').html(response);
                    if (response == "OK")
                    {
                    return true;
                    }
                    else
                    {
                    return false;
                    }
                    }
            });
            }
            else
            {
            $('#email_status1').html("");
            return false;
            }
            }

    function checkall1()
            {
            var emailhtml = document.getElementById("email_status1").innerHTML;
            if ((emailhtml) == "OK")
            {
            return true;
            }
            else
            {
            return false;
            }
            }

</script>


<script>
 $(document).ready(function () {

    function applyMasks(country) {
        if (country === 'USA') {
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
    }

    // Initial mask based on server-side country
    var initialCountry = "{{ $agent->basic_country ?? $agent->country ?? '' }}";
    applyMasks(initialCountry);

    // Mask other inputs regardless of country
    $("#fax").mask("(999) 999-9999");
    $("#telephone1").mask("(999) 999-9999");
    $("#telephone2").mask("(999) 999-9999");
    $(".ext").mask("99999");
    $("#zip").mask("99999");
    $("#mobile_no").mask("(999) 999-9999");
    $("#federal_id").mask("99-9999999");

    // Re-apply mask when country changes
    $('#basic_country').on('change', function () {
        var selectedCountry = $(this).val();
        applyMasks(selectedCountry);
    });
});
    </script>

<script>
    var dat2 = $('#basic_ext1').val();
    $('#basic_telephone_type1').on('change', function() {
    if (this.value == 'Mobile')
            {
            document.getElementById('basic_ext1').readOnly = true;
            $('#basic_ext1').val('');
            
            }
    else
            {
            document.getElementById('basic_ext1').removeAttribute('readonly');
            $('#basic_ext1').val();
            }
    })
</script>
<script>
            var dat2 = $('#basic_ext2').val();
    $('#basic_telephone_type2').on('change', function() {
    if (this.value == 'Mobile')
            {
            document.getElementById('basic_ext2').readOnly = true;
            $('#basic_ext2').val('');
            }
    else
            {
            document.getElementById('basic_ext2').removeAttribute('readonly');
            $('#basic_ext2').val();
            }
    })
</script>

<script>
    var dat2 = $('#ext1').val();
    $('#telephone_type1').on('change', function() {
        if (this.value == 'Office')
        {
            document.getElementById('ext1').removeAttribute('readonly');
            // $('#ext1').val();
        }
        else
        {
            document.getElementById('ext1').readOnly = true;
            $('#ext1').val('');
        }
    });
    $('#edit_telephone_type1').on('change', function() {
        if (this.value == 'Office')
        {
            document.getElementById('edit_ext1').removeAttribute('readonly');
        }
        else
        {
            document.getElementById('edit_ext1').readOnly = true;
            $('#edit_ext1').val('');
        }
    });
</script>
<script>
            var dat2 = $('#ext2').val();
    $('#telephone_type2').on('change', function() {
    if (this.value == 'Office')
            {
            document.getElementById('ext2').removeAttribute('readonly');
            $('#ext2').val();
            }
    else
            {
            document.getElementById('ext2').readOnly = true;
            $('#ext2').val('');
            }
    });
    $('#edit_telephone_type2').on('change', function() {
    if (this.value == 'Office')
    {
        document.getElementById('edit_ext2').removeAttribute('readonly');
    }
    else
    {
        document.getElementById('edit_ext2').readOnly = true;
        $('#edit_ext2').val('');
    }
    });
</script>


<script>
            function show1(){
            document.getElementById('div1').style.display = 'none';
            document.getElementById('div2').style.display = 'block';
            }
    function show2(){
    document.getElementById('div1').style.display = 'block'; document.getElementById('div2').style.display = 'none';
    }
</script>

<script>
    $(document).on("change", "#basic_state", function() {
    $var = $(this).val();
    $('#state_of_formation').val($var);
    $('#fedral_state').val($var);
    });</script>


<script>
    $(function() {
    $(".effective_date").datepicker();
    });</script>

<script>
    $(document).ready(function(){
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
        $(document).on('click','#addContactInfo',function() {
            var agent_id = $('#adminformId').val();
            var typename = $('#typename1').val();
            var fname = $('#fname1').val();
            var mname = $('#mname1').val();
            var lname = $('#lname1').val();
            var name = typename+' '+fname+' '+mname+' '+lname;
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
            if (typename == "" || fname == "" || lname == "" || address1 == "" || country == "" || city == "" || state == "" || zip == "" || telephone1 == "" || telephone_type1 == "" || email == "") {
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
        $(document).on('click','#editContactInfo',function() {
            var editcontactid = $('#editcontactid').val();
            var agent_id = $('#adminformId').val();
            var typename = $('#edit_typename').val();
            var fname = $('#edit_fname').val();
            var mname = $('#edit_mname').val();
            var lname = $('#edit_lname').val();
            var name = typename+' '+fname+' '+mname+' '+lname;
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
            if (typename == "" || fname == "" || lname == "" || address1 == "" || country == "" || city == "" || state == "" || zip == "" || telephone1 == "" || telephone_type1 == "" || email == "") {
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
    $('.openBtn').on('click', function()
    {

    //console.log('htm');
    var num = $(this).attr("num"); //alert(num);
//alert(num);
    $.get('{!!URL::to(' / getimage')!!}?id=' + num, function(data){// alert();
    if (data == "")
    {


    if (num === 'SOS Certificate')
            {
            $('.col2').html('Certificate of Corporation');
            }
    else if (num === 'SOS-AOI')
            {
            $('.col2').html('Articles of Incorporation');
            }
    else
            {
            $('.col2').html('License');
            }
    $('#myModal2').modal({show:true}); // alert('File Not Uploaded');  
    }
    else
    {

    $.each(data, function(index, subcatobj)
    { //alert();
    if (num === subcatobj.upload_name)
            {
            if (subcatobj.upload_name === 'SOS Certificate')
                    {
                    $('.col1').html('Certificate of Corporation');
                    }
            else if (subcatobj.upload_name === 'SOS-AOI')
                    {
                    $('.col1').html('Articles of Incorporation');
                    }
            else
                    {
                    $('.col1').html('License');
                    }
            $('#myModal').modal({show:true});
            $('#viewmodel').html(`<embed src="${subcatobj.upload_url || `{{ s3_private_url('adminupload/') }}${subcatobj.upload}`}" width="100%" height="300px">`);
            }
    else
            {
//alert();
            }
    });
    }
    });
    });
    });</script>

<script>
    $('#basic_address1').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_1').val($(this).val());

        }

    });

    $('#basic_address2').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_2').val($(this).val());

        }

    });

    $('#basic_city').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_city').val($(this).val());

        }

    });

    $('#stateold').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_state').val($(this).val());

        }

    });

     $('#state').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_state').val($(this).val());

        }

    });


     $('#basic_zip').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_zip').val($(this).val());

        }

    });

    

$('#basic_ext1').on('change', function() {

        if($('#billingphical').prop('checked') == true)

        {

            $('#physical_state').val($(this).val());

        }

    });
     


    function FillPhical(f)
    {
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

        
        $('#physical_1').attr('readonly',true);
        $('#physical_2').attr('readonly',true);
        $('#physical_city').attr('readonly',true);
        $('#physical_zip').attr('readonly',true);
        $('#physical_state').attr('readonly',true);
        $('#physical_county').attr('readonly',true);
        $('#physical_state').attr('style','pointer-events:none;appearance:none;');
        }
        else
        {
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
    function FillPhical1(f)
    {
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
    function Fillcontactadd(f)
    {
   

        if (f.billingcontact.checked == true) {
           var address1=$('#basic_address1').val();
           var address2=$('#basic_address2').val();
         // alert(address1);
        //f.address1.value = p.basic_address1.value;
       // f.address2.value = p.basic_address2.value;
        $('#address1').val(address1);
        $('#address2').val(address2);
        $('#address1').attr('readonly',true);
        $('#address2').attr('readonly',true);
       
        }
        else
        {
        f.address1.value = '';
        f.address2.value = '';
       
        $('#address1').removeAttr('readonly');
        $('#address2').removeAttr('readonly');
      
        }

    }
    function FillPhical1(f)
    {
        if (f.billingcontact.checked == true) {
        f.address1.value = f.basic_address1.value;
        f.address2.value = f.basic_address2.value;
        
        
        }
    }
</script>
<script>
    function Filltelephone(f)
    {
        
        if (f.billingtelephone.checked == true) {

            var telephone1=$('#basic_telephone1').val();
           var telephone2=$('#basic_telephone2').val();
           var telephone_type1=$('#basic_telephone_type1').val();
           var telephone_type2=$('#basic_telephone_type2').val();
           var ext1=$('#basic_ext1').val();
           var ext2=$('#basic_ext2').val();
           // $('#selectphicaladdress').hide();
            //$('#selectphicaladdressshow').show();
            $('#telephone1').val(telephone1);
        $('#telephone2').val(telephone2);
        $('#telephone_type1').val(telephone_type1);
        $('#telephone_type2').val(telephone_type2);
        $('#ext1').val(ext1);
        $('#ext2').val(ext2);
       
      

        
        $('#telephone1').attr('readonly',true);
        $('#telephone2').attr('readonly',true);
        $('#telephone_type1').attr('readonly',true);
        $('#telephone_type2').attr('readonly',true);
        $('#ext1').attr('readonly',true);
        $('#ext2').attr('readonly',true);
       
        }
        else
        {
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
    function FillPhical1(f)
    {
        if (f.billingphical.checked == true) {
        f.physical_1.value = f.basic_address1.value;
        f.physical_2.value = f.basic_address2.value;
        
        
        }
    }
</script>
<script>
    function Fillcity(f)
    {
        
        if (f.billingcity.checked == true) {

            var city=$('#basic_city').val();
            
           var state=$('#basic_state').val();
           if(state == undefined)
           {
            var state=$('#stateold').val();
            
           }
           var zip=$('#basic_zip').val();

           // $('#selectphicaladdress').hide();
            //$('#selectphicaladdressshow').show();
            $('#city').val(city);
        $('#statenew').val(state);
        $('#zip').val(zip);
       
        $('#city').attr('readonly',true);
        $('#statenew').attr('readonly',true);
        $('#zip').attr('readonly',true);
        
       
        }
        else
        {
        f.city.value = '';
        f.state.value = '';
        f.zip.value = '';
       
       
        $('#city').removeAttr('readonly');
        $('#state').removeAttr('readonly');
        $('#zip').removeAttr('readonly');
        
      
        }

    }
    function FillPhical1(f)
    {
        if (f.billingphical.checked == true) {
        f.physical_1.value = f.basic_address1.value;
        f.physical_2.value = f.basic_address2.value;
        
        
        }
    }
</script>
<script>
    function Fillemail(f)
    {
        
        if (f.billingemail.checked == true) {

            var email=$('#basic_email').val();
            $('#email').val(email);
        
        $('#email').attr('readonly',true);
        
        
       
        }
        else
        {
        f.email.value = '';
        $('#email').removeAttr('readonly');
       
        
      
        }

    }
    function FillPhical1(f)
    {
        if (f.billingphical.checked == true) {
        f.physical_1.value = f.basic_address1.value;
        f.physical_2.value = f.basic_address2.value;
        
        
        }
    }
</script>

<script>
    function FillFax(f)
    {
    if (f.billingfax.checked == true) {
    f.fax.value = f.basic_fax.value;
    }
    else
    {
    f.fax.value = '';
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
                       input.attr('type','password')
                      }
            });
    $(document).ready(function(){
        var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);
        var id = $('#physical_county').val(); // alert(id);
        $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)
        {
        $('#physical_county_no').empty();
        $.each(data, function(index, subcatobj)
        {
        $('#physical_county_no').val(subcatobj.countycode);
        })

        });

    $(document).on('change', '#physical_county', function()
    {
    var selectedCountry = $("#fedral_state option:selected").val(); //alert(selectedCountry);
    var id = $(this).val(); // alert(id);
    $.get('{!!URL::to('getcountycod')!!}?id=' + id, function(data)
    {
    $('#physical_county_no').empty();
    $.each(data, function(index, subcatobj)
    {
    $('#physical_county_no').val(subcatobj.countycode);
    })

    });
    });
    });</script>
    <script>
            $(document).ready(function() {

                $("select#status").change(function() {

                    var selectedCountry = $(this).children("option:selected").val();

                    var color = $("option:selected", this).attr("class");
                    // alert(color);
                    $("#status").attr("class","form-control "+color);

                });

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
    }
    else {
    $("#agent_position").empty();
    $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
    $('.input_fields_wrap_1').css('background', '#438bd6').css('padding', '10px 0 1px 0').css('height', '75px');
    }
    }

    else
    { //alert(f.agent_fname1.value);
    f.agent_fname2.value = '';
    f.agent_mname2.value = '';
    f.agent_lname2.value = '';
    if (vv3 == 'Agent' || k3 == 'Agent')
    {
    $("#agent1").val(vv);
    $("#agent2").val(vv1);
    $("#agent3").val(vv2);
    $("#agent4").val(vv3);
    $("#agent5").val(vv4);
    $("#agent6").val(vv5);
    $("#agent_position11").empty();
    $("#agent_fname1").val(''); $("#agent_per11").val('');
    $("#agent_mname1").val(''); $("#agent_lname1").val(''); $("#effective_date").val('');
    $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');
    }
    $("#agent_position").empty();
    $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
    $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');
    }
    }
</script>

<script type="text/javascript">
    $(function () {
    $("#type_form3").change(function () {
    
    });
    });</script>

<script>
    $(document).ready(function(){
        $('#AgentNote').on('click',function() {
            $('.NoteTitleLeft').html('{{$agent->agent_id}}'); <?php 
            if($agent->usertype=="Agency")
            { ?>
                $('.NoteTitleRight').html('{{$agent->company_name}}');
            <?php }else{ ?>
                $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');
            <?php } ?>
            $('#notetype_user').val('Agent/Agency');
            $('#notetype_user').attr('style','pointer-events:none;appearance:none;');
            $('#notetype_user').attr('readonly','readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style','pointer-events:none;appearance:none;');
            $('#noteagentagency').attr('readonly','readonly');
            $('#moduletoredirect_note').val('agent');
        });

          $('#AgentNotelic').on('click',function() {

            <?php 
            if($agent->usertype=="Agency")
            { ?>
                $('.NoteTitleRight').html('{{$agent->company_name}}');
            <?php }else{ ?>
                $('.NoteTitleRight').html('{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}');
            <?php } ?>
            $('.NoteTitleLeft').html('{{$agent->agent_id}}');
            
            $('#notetype_user').val('Agent/Agency');
            $('#notetype_user').attr('style','pointer-events:none;appearance:none;');
            $('#notetype_user').attr('readonly','readonly');
            $('#noteagentbrokerid').show();
            $('#noteagentagency').val("{{$agent->id}}");
            $('#noteagentagency').attr('style','pointer-events:none;appearance:none;');
            $('#noteagentagency').attr('readonly','readonly');
            $('#moduletoredirect_note').val('agent');
        });


    $(document).on('change', '#type_form3', function()
    {
    var selectedCountry = $('#company_state').val();
    var physical_county = $('#physical_county').val();
    var physical_city = $('#physical_city').val(); //alert(physical_city);
// alert(selectedCountry);
    var id = $(this).val();
    var selectedText = $('#fedral_state_1').val() //$(this).find("#fedral_state_1").text();
    if (id == 'County')
    {
        var val = $('#physical_county_no').val();
        var val1 = $('#physical_county').val();
        $('#business_license1').val(val);
        $('#business_license').val(val1);
        $("#county-change").show();
        $("#county-change1").show();
        $("#city-change").hide();
        $("#city-change1").hide();
    }
    else if (id == 'City')
    {
        var val2 = $('#physical_city').val();
        $('#business_license1').val('');
        $('#business_license').val(val2);
        $("#county-change").hide();
        $("#county-change1").hide();
        $("#city-change").show();
        $("#city-change1").show();
    }
    else
    {
        $("#county-change").show();
    }
    $.get('{!!URL::to('getcount')!!}?id=' + id + '&state=' + selectedCountry, function(data)
    {
    $('#business_license2').empty();
    $('#business_license2').append('<option value="">Select</option>');
    if (physical_city)
    {
    $('#business_license3').val(physical_city);
    $('#business_license2').hide();
    $('#business_license3').show();
    }

    $.each(data, function(index, subcatobj)
    {

    if (subcatobj.county == physical_county)
    {

    $('#business_license3').hide();
    $('#business_license2').show();
    $('#business_license2').append('<option value="' + physical_county + '" selected>' + physical_county + '</option>');
    }
    else
    {
    $('#business_license2').append('<option value="' + subcatobj.county + '">' + subcatobj.county + '</option>');
    }


    })

    });
    });
    });</script>
<script>
    $(document).on("change", ".numeric1", function() {

    var sum = 0;
    $(".numeric1").each(function(){
    sum += + $(this).val().replace("%", "");
    var num = parseFloat($(this).val());
    $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    if ($(this).val() == 'NaN%')
    {
    $(this).val('0.00');
    }
    });
    if (sum > 100)
            {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').addClass("disabled");
            }
    else if (sum < 100)
            {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').addClass("disabled");
            }
    else if (sum = 100)
            {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').removeClass("disabled");
            }
    else
            {
            $(".total").val(sum.toFixed(2));
            $('.btn-primary1').removeClass("disabled");
            }
    });</script>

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
    if (vv3 == 'Agent' || k3 == 'Agent')
    {
    $("#agent_fname1").val(k);
    $("#agent_mname1").val(k1);
    $("#agent_lname1").val(k2);
    $("#agent_position11").val(k3);
    $("#agent_per11").val(k4);
    $("#effective_date").val(k5);
    $("#agent_position11").append("<option selected value='Agent'>Agent</option>");
    $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '10px 0 1px 0').css('height', '75px');
    }
    else {
    $("#agent_position").empty();
    $("#agent_position").append("<option value=''>Position</option><option  @if(empty($agent->agent_position)) Selected @else disabled  @endif value='Agent'>Agent</option><option value='CEO' @if(empty($ceo->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CEO</option><option value='CFO' @if(empty($cfo->agent_position)) @else   disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>CFO</option><option value='Secretary' @if(empty($sece->agent_position)) @else  disabled @endif  @if(empty($sec->agent_position)) @else  disabled @endif>Secretary</option><option value='Sec' @if(empty($sec->agent_position)) @else  disabled @endif @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
    $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '10px 0 1px 0').css('height', '75px');
    }
    }

    else
    { //alert(f.agent_fname1.value);
    f.agent_fname2.value = '';
    f.agent_mname2.value = '';
    f.agent_lname2.value = '';
    if (vv3 == 'Agent' || k3 == 'Agent')
    {
    $("#agent1").val(vv);
    $("#agent2").val(vv1);
    $("#agent3").val(vv2);
    $("#agent4").val(vv3);
    $("#agent5").val(vv4);
    $("#agent6").val(vv5);
    $("#agent_position11").empty();
    $("#agent_fname1").val(''); $("#agent_per11").val('');
    $("#agent_mname1").val(''); $("#agent_lname1").val(''); $("#effective_date").val('');
    $('#input_fields_wrap_2').css('background', 'transparent').css('padding', '0');
    }
    $("#agent_position").empty();
    $("#agent_position").append("<option value=''>Position</option><option value='Agent'  @if(empty($agent->agent_position))  @else disabled   @endif>Agent</option><option value='CEO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($ceo->agent_position))  @else disabled   @endif >CEO</option><option value='CFO' @if(empty($sec->agent_position))  @else disabled @endif @if(empty($cfo->agent_position))  @else disabled   @endif>CFO</option><option value='Secretary' @if(empty($secetary->agent_position))  @else disabled   @endif @if(empty($sec->agent_position))  @else disabled @endif>Secretary</option><option @if(empty($sec->agent_position))  @else disabled @endif value='Sec'   @if((empty($sece->agent_position) && empty($cfo->agent_position) && empty($ceo->agent_position))) @else disabled @endif>CEO / CFO / Sec.</option>");
    $('.input_fields_wrap_1').css('background', 'transparent').css('padding', '0');
    }
    }
</script>
<script>
    $(document).ready(function(){

    //group add limit
    var maxGroup = 120;
    count = 1;
    $(".addbtn").click(function(){
    count += 1; // alert( count);
    var aa = $('body').find('.input_fields_wrap').length;
    if (count > aa)
    { //alert();
    //$('.input_fields_wrap').css('display', 'block');
    if ($('body').find('.input_fields_wrap').length < maxGroup){
    var fieldHTML = '<div class="input_fields_wrap" style="display:block">' + $(".input_fields_wrap_1").html() + '</div>';
    $('body').find('.input_fields_wrap:last').after(fieldHTML);
    } else{
    alert('Maximum ' + maxGroup + ' Persons are allowed.');
    }
    }
    else
    {
    $('.input_fields_wrap').css('display', 'block');
    }
    });
    //remove fields group
    $("body").on("click", ".remove", function(){
    $(this).parents(".input_fields_wrap").remove();
    });
    });</script>
<div id="alertss" class="modal fade" role="dialog" >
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


<div id="myModalnoteslic" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width:800px;">
    <form method="post" id="addNotes" action="{{route('addnotesrelatedinlice')}}" class="form-horizontal" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">
    
    <!-- Modal content-->
    <div class="modal-content" style="width:800px; padding: 0 !important;">
      <div class="modal-header icon-header">
        <span class="pull-left col-md-4 NoteTitleLeft" style="font-weight:700;"></span>
        <h4 class="modal-title col-md-4" style="font-weight:700;">Add Insurance License</h4>
        <span class="pull-right col-md-4 NoteTitleRight" style="font-weight:700;text-align:right;"></span>
        <button type="button" class="close" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
      </div>
      <div class="modal-body" style="width:800px;">
          <div style="max-width:700px; margin:0px auto;">
    
       <div class="form-tab">
               
               <div class="col-md-12">
                 
                  <div class="row">
                        
                    <div class="col-md-12">
                   <label class="col-md-3 col-sm-3 col-xs-12 control-label">Country:</label>
                   <div class="col-md-8"> 
                         <select name="agentlince_country" id="agentlince_country" data-country=""  class="form-control" placeholder="State">
                            <option value="">Select</option>
                            <option value="USA">USA</option>
                            <!--<option value="IND">IND</option>-->
                        </select>
                     </div>
               
                    </div>
                    
                    
                  </div>
               </div>    
            </div>
            <div class="form-tab">

            <div class="col-md-12">
             
              <div class="row">
                         <?php
                        $allstate=DB::table('statemaster')->where('countrycode','USA')->get();
                        ?>
                 <div class="col-md-12">
                   <label class="col-md-3 col-sm-3 col-xs-12 control-label">State:</label>
                   <div class="col-md-8"> 
                    <select name="state" id="profession_state" class="form-control-insu" placeholder="State">
                        <option value="">Select</option>
                        @foreach($allstate as $allstlist)
                         <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                        @endforeach
                     </select>

                      <select id="profession_state1" name="state"
                        class="form-control  bfh-states1 profession_state1" data-country="countries_states1"
                        data-state="" style="display: none;">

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
                            <div  class="col-md-8">  <select type="text" class="form-control-insu" id="" name="profession">
                                <option value="">Select</option>
                                <option value="Life">Life</option>
                                <option value="Health">Health</option>
                                <!-- <option value="Life & Health">Life & Health</option> -->
                                <option value="Property & Casualty">Property & Casualty</option>
                                <option value="All Three">All Three</option>
                            </select></div>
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
                            <div  class="col-md-8">
                             <input type="text" id="profession_license" class="form-control-insu" name="license" placeholder="License" >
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
                        <div  class="col-md-8">
                                <input name="duedate" placeholder="Due Date" value="" type="text" id="profession_due_date" class="form-control-insu effective_date1">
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
                        <div  class="col-md-8">
                            <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="profession_eff_date" class="form-control-insu effective_date1">
                        </div>
                    </div> 
            </div>
            </div>
            </div>
            <div class="form-tab">               
               <div class="col-md-12">                    
                  <div class="row">
                         <div class="col-md-12">
                             <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload License :</label>
                              <div  class="col-md-8">
                                    <input name="Licensename" placeholder="Due Date" value="" type="file" id="profession_due_date" class="form-control-insu effective_date1">
                             </div>
                        </div>
                  </div>
               </div>    
            </div>
        <div class="form-tab-button" style="margin-left:13%">
            <div class="row">
                <div class="col-md-3" style="margin-left: 28% !important;">
                    <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                </div>
                <div class="col-md-5" style="margin-left: -9% !important;">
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



<div id="myModalnoteslicedit" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width:800px;">
    <form method="post" id="addNotes" action="{{route('updatecoversationsheetedit')}}" class="form-horizontal" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <input type="hidden" id="liceince_id" name="liceince_id" value="">
        <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">
    <!-- Modal content-->
    <div class="modal-content" style="width:800px; padding: 0 !important;">
      <div class="modal-header icon-header">

        <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Insurance License</h4>
                         @if($agent->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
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
                            <label class="col-md-3 col-sm-3 col-xs-12 control-label"> Profession :</label>
                            <div  class="col-md-8">  <select type="text" class="form-control-insu" id="lice_profess" name="profession">
                                <option value="">Select</option>
                                <option value="Life">Life</option>
                                <option value="Health">Health</option>
                                <!-- <option value="Life & Health">Life & Health</option> -->
                                <option value="Property & Casualty">Property & Casualty</option>
                                <option value="All Three">All Three</option>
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
                       <div  class="col-md-8">
                             <input type="text" id="Insurance_lic" class="form-control-insu" name="license" placeholder="License" >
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
                      <div  class="col-md-8">
                            <input name="licen_eff_date" placeholder="Effective Date" value="" type="text" id="licen_eff_date" class="form-control-insu effective_date1">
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
                      <div  class="col-md-8">
                            <input name="duedate" placeholder="Due Date" value="" type="text" id="licen_due_date" class="form-control-insu effective_date1">
                     </div>
                    </div>
                    </div>
                </div>
            </div>  
            <div class="form-tab">
                <div class="col-md-12">
                    <div class="row">
                    <div class="col-md-12">
                     <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload File :</label>
                      <div  class="col-md-8">
                            <input name="agentfile"  type="file" id="agentfile" class="form-control-insu">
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
                      <div  class="col-md-8">
                        <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="lices_eff_date" class="form-control-insu effective_date1">
                     </div>
                </div> 
                        
                  </div>
               </div>    
            </div>  
        
            <div class="form-tab">
               
               <div class="col-md-12">
                 
                  <div class="row">
                    <div class="col-md-12">
                         <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload License :</label>
                          <div  class="col-md-8">
                                <input name="Licensename" placeholder="Due Date" value="" type="file" id="profession_due_date" class="form-control-insu effective_date1">
                         </div>
                    </div>
                 </div>
               </div>
             </div>             
       
        <!-- <div class="form-tab-button" style="margin-left:13%">
            <div class="row">
                <div class="col-md-3" style="margin-left: 18% !important;">
                    <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                </div>
                <div class="col-md-5" style=" margin-left: -9% !important;">
                    <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a>
               </div>
            </div>
       </div> -->
       
       
       </div>
      </div>
      <div class="modal-footer">

        <div class="btn-box">
            <ul>
                <li><input class="btn_new_save " id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
            </ul>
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

        <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                        <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Insurance License</h4>
                         @if($agent->usertype=='Agency')
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->company_name}}</span>
                        @else
                        <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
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
                            <div  class="col-md-8">  <select type="text" class="form-control-insu" id="lice_profess1" name="profession">
                                <option value="">Select</option>
                                <option value="Life">Life</option>
                                <option value="Health">Health</option>
                                <!-- <option value="Life & Health">Life & Health</option> -->
                                <option value="Property & Casualty">Property & Casualty</option>
                                <option value="All Three">All Three</option>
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
                       <div  class="col-md-8">
                             <input type="text" id="Insurance_lic1" class="form-control-insu" name="license" placeholder="License" >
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
                      <div  class="col-md-8">
                            <input name="licen_eff_date" placeholder="Effective Date" value="" type="text" id="licen_eff_date1" class="form-control-insu effective_date1 opendate">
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
                      <div  class="col-md-8">
                            <input name="duedate" placeholder="Due Date" value="" type="text" id="licen_due_date1" class="form-control-insu effective_date1 opendate">
                     </div>
                    </div>
                    </div>
                </div>
            </div>    
            <div class="form-tab">
                <div class="col-md-12">
                    <div class="row">
                    <div class="col-md-12">
                     <label class="col-md-3 col-sm-3 col-xs-12 control-label">Upload File :</label>
                      <div  class="col-md-8">
                            <input name="agentfile" type="file" id="agentfile1" class="form-control-insu">
                            <a id="agentfileLink1" href="#" target="_blank" style="display:none;">View Existing File</a>
                     </div>
                    </div>
                    </div>
                </div>
            </div>  
                     
       
        <!-- <div class="form-tab-button" style="margin-left:13%">
            <div class="row">
                <div class="col-md-3" style="margin-left: 18% !important;">
                    <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                </div>
                <div class="col-md-5" style=" margin-left: -9% !important;">
                    <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a>
               </div>
            </div>
       </div> -->
       
       
       </div>
      </div>

    <div class="modal-footer">
        <div class="btn-box">
            <ul>
                <li><input class="btn_new_save " id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
            </ul>
        </div>
    </div>

    </div>

    </form>
  </div>
</div> 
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
    if (key == 8 || key == 46){
    $('#text1').val(key);
    }
    else{
    $('#text1').val(key);
    }
    });
    });
    $(document).ready(function(){
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
    var currentTab = $(e.target).text(); // get current tab
    var vf = $('#text1').val(); //alert(vf);
    var current_tab = e.target;
    var previousTab = $(e.relatedTarget).text();
    var target = $(e.relatedTarget).attr("href");
    $('.no-button').eq(0).attr('href', target);
    var href = $('.no-button').attr('href');
    if (target == href){
    if (vf)
    {// alert('2');
    $("#alerts").modal({
    show: true,
    });
   }
    else
    {

    }
    }
    else
    {
    }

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
    $(document).on('click', '.no-button', function () {
    var href = $(this).attr('href');
    var $link = $('li.active a[data-toggle="tab"]');
    $link.parent().removeClass('active');
    var tabLink = $link.attr('href'); //alert(tabLink);
    $('#alerts').modal('hide');
    $('#myTab a[href="' + href + '"]').tab('show');
    });</script>

<script>
    $(function () {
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
    });</script>
<script type="text/javascript">
    $(document).ready(function(){
    $("#button").click(function(){
    location.reload(true);
    });
    });</script>
<script type="text/javascript">
    $(document).ready(function(){
    $("#button").click(function(){
    location.reload(true);
    });
    });
    $(document).ready(function () {
    $('#corporation').click(function () {
    if ($(this).is(':checked')) {
    // alert("Allot Thai Gayo Bhai");
    $('#hide1').attr('style','display:block;text-align:center;margin-bottom:9px;');
    $('#show1').attr('style','display:none');
    $('#hide2').attr('style','display:block;text-align:center;margin-bottom:9px;');
    $('#show2').attr('style','display:none');
    }
    });
    $('#corporation1').click(function () {
    if ($(this).is(':checked')) {
    //alert("Transfer Thai Gayo");
    $('#hide2').attr('style','display:none');
    $('#show2').attr('style','display:block;text-align:center;margin-bottom:9px;');
    $('#hide1').attr('style','display:none');
    $('#show1').attr('style','display:block;text-align:center;margin-bottom:9px;');
    }
    });
    });</script>


<script>
    function getConvrsationsheet(id){
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editcoversationsheet') }}",
            data: {id:id},
            success: function(data)
            {
                var date_arr = data['creattiondate'].split("-");
                var creationdate = date_arr[1]+'/'+date_arr[2]+'/'+date_arr[0];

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
                $("#type_user_edit_conversation").trigger('change');
                setTimeout(function(){

                $("#employeeuserid option[value='" + data['employeeuserid'] + "']").prop("selected", true);
                }, 1000);
                $('#myModalcustomershseetedit').modal('show');
            }
    });
    }

    function getConvrsationsheetinli(id){
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editcoversationsheetinli') }}",
            data: {id:id},
            success: function(data)
            {
 
                $('#lice_state').html(data['dropdown']);
                $('#liceince_id').val(data['returnValue']['id']);          
                $('#Insurance_lic').val(data['returnValue']['license']);
                $('#licen_due_date').val(data['returnValue']['duedate']);
                $('#licen_eff_date').val(data['returnValue']['effectivedate']);
                if (data['returnValue']['agentfile']) {
                    const filePath = '{{ s3_public_url('agentfile') }}/' + data['returnValue']['agentfile'];
                    $('#agentfileLink').attr('href', filePath).text('View Existing File').show();
                }
                $('#lices_eff_date').val(data['returnValue']['effectivedate']);
                $("#lice_state option[value='" + data['returnValue']['state'] + "']").prop("selected", true);
                $("#lice_profess option[value='" + data['returnValue']['profession'] + "']").prop("selected", true);   
                $('#myModalnoteslicedit').modal('show');
            }
    });
    }

function getConvrsationsheetinliagent(id){
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
    });
    $.ajax({
    type: "post",
            url: "{{ route('editcoversationsheetinliagent') }}",
            data: {id:id},
            success: function(data)
            {
 
                $('#lice_state1').html(data['dropdown']);
                $('#liceince_id1').val(data['returnValue']['id']);          
                $('#Insurance_lic1').val(data['returnValue']['license']);
                $('#licen_due_date1').val(data['returnValue']['duedate']);
                $('#licen_eff_date1').val(data['returnValue']['effectivedate']);
                if (data['returnValue']['agentfile']) {
                    const filePath = '{{ s3_public_url('agentfile') }}/' + data['returnValue']['agentfile'];
                    $('#agentfileLink1').attr('href', filePath).text('View Existing File').show();
                }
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
    });</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script type="text/javascript">

    function checkValidation(e) {
        e.preventDefault();
        var valid = $('#saveConversation1').valid();
        if(valid)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    $(document).ready(function()
            {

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

            $('#saveAgent').validate({ // initialize the plugin
            rules: {
            agent_id: {
            required: true,
            
            },
                    fname: {
                    required: true,
                    },
                    mname:{
                    required : true,
                    },
                    lname:{
                    required : true,
                    },
                    address1:{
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
                    telephone1:{
                    required : true,
//                            pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                    },
                    telephone2:{
//                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                    },
                    fax:{
//                    pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
                    },
                    email:{
                    required : true,
                            email: true,
                            remote: function(){
                            var email = $('#email').val();
                            var id = $('#adminformId').val();
                            if (email != ''){
                            $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                            });
                            $.ajax({
                            type: "POST",
                                    url: "{{route('agent.emailValidation')}}",
                                    data: {
                                    email:email,
                                            id:id,
                                    },
                                    dataType: "json",
                                    success: function (result, status, xhr) {
                                    if (result['email'] == email){
                                    $('.emailError').text('The email has already been taken.').show();
                                    $(':button[type="submit"]').prop('disabled', true);
                                    }
                                    else{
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
                    agent_id:{
                    required : "This field is required.",
                    },
                            fname:{
                            required : "This field is required.",
                            },
                            mname:{
                            required : "This field is required.",
                            },
                            lname:{
                            required : "This field is required.",
                            },
                            address1:{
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
                            telephone1:{
                            required : "This field is required.",
                                    pattern: "Please enter numbers only",
                            },
                            telephone2:{
                            pattern: "Please enter numbers only",
                            },
                            fax:{
                            pattern: "Please enter numbers only",
                            },
                            email:{
                            required : "This field is required.",
                            },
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
            });
            $('input').on('keyup',function() {
      var input = $(this).val();
      var name = $(this).attr('name');
      // alert(name);
      if(input)
      {
         if(name == 'basic_city' || name == 'basic_state' || name == 'basic_zip')
         {
            var city = $('#basic_city').val();
            var state = $('#basic_state').val();
            var zip = $('#basic_zip').val();
            // alert(zip);
            if(city !== '' && state !== '' && zip !== '_____')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'fname' || name == 'lname')
         {
            var fname = $('#fname').val();
            var lname = $('#lname').val();
            if(fname !== '' && lname !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'basic_telephone1')
         {
            var telephone1 = $('#basic_telephone1').val();
            var telephone_type1 = $('#basic_telephone_type1').val();
            //alert(telephone1);
            if(telephone1 !== '' && telephone_type1 !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'email')
         {
           var email = $('#email').val();
           if(email !== '')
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
            $(this).parent().parent().find('.Req_S').hide();
         }
      }
      else
      {
         if(name == 'basic_city' || name == 'basic_state' || name == 'basic_zip' || name == 'basic_telephone1' || name == 'basic_telephone_type1' || name == 'fname' || name == 'lname')
         {
            $(this).parent().parent().parent().parent().find('.Req_S').show();
         }
         else
         {
            $(this).parent().parent().find('.Req_S').show();
         }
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
   $('#basic_telephone1').on('change',function() {
      var telephone1 = $('#basic_telephone1').val();
      var telephone_type1 = $('#basic_telephone_type1').val();
      if(telephone1 !== '' && telephone_type1 !== '')
      {
         $(this).parent().parent().parent().parent().find('.Req_S').hide();
      }
      else
      {
         $(this).parent().parent().parent().parent().find('.Req_S').show();
      }
   });
   $('select').on('change',function() {
      var input = $(this).val();
      var name = $(this).attr('name');
      if(input)
      {
         if(name == 'basic_state')
         {
            var city = $('#basic_city').val();
            var state = $('#basic_state').val();
            var zip = $('#basic_zip').val();
            if(city !== '' && state !== '' && zip !== '')
            {
               $(this).parent().parent().parent().parent().find('.Req_S').hide();
            }
            else
            {
               $(this).parent().parent().parent().parent().find('.Req_S').show();
            }
         }
         else if(name == 'telephone_type1')
         {
            var telephone1 = $('#telephone1').val();
            var telephone_type1 = $('#telephone_type1').val();
            var ext1 = $('#ext1').val();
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
            $("input[name='telephone1']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='telephone2']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    $("input[name='fax']").keyup(function() {
    $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));
    });
    
     $(document).ready(function()
    {
        $('#type_user_edit_conversation').on('change', function()
        {   
             //otherid,insurancecompanyid,employeeuserid,vendorid
             //Client,EE-User,Vendor,Other
             var thisss=$('#type_user_edit_conversation').val();
            //  alert(thisss);
             if(thisss =='Insurance Company')
             {
                 $('#insurancecompanyid_ins').show();
                 $('#employeeuserid_ins').hide();
                 $('#agentbrokerid_ins').hide();
                 $('#customerid_ins').hide();
             }
             else if(thisss =='EE-User')
             {
                //  alert(thisss);
                 $('#insurancecompanyid_ins').hide();
                 $('#employeeuserid_ins').show();
                 $('#agentbrokerid_ins').hide();
                 $('#customerid_ins').hide();
             }
             else if(thisss =='Agent/Agency')
             {
                 $('#insurancecompanyid_ins').hide();
                 $('#employeeuserid_ins').hide();
                 $('#agentbrokerid_ins').show();
                 $('#customerid_ins').hide();
             }
             else if(thisss =='Customer')
             {
                 $('#insurancecompanyid_ins').hide();
                 $('#employeeuserid_ins').hide();
                 $('#agentbrokerid_ins').hide();
                 $('#customerid_ins').show();
             }
        });
    });
var table10category = $('#NotesDataTableline').DataTable( {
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
                    ],
                    
               
                   

                } );
$(document).ready(function() {
        $('#basic_country').on('change',function() {
        var countcode=$('#basic_country').find(":selected").text();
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
    });

$(document).ready(function() {
        $('#agentlince_country').on('change',function() {
        var countcode=$('#agentlince_country').find(":selected").text();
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
                <label class='control-label col-md-3 text-right' style='width: 23%!important;padding-top: 16px !important;'><strong>Type of License:</strong></label>
                <div class='col-md-1' style='margin-top: 16px;width: 226px;'>
                    <select name='agent[${room}][position]' class='form-control-insu agent_position_select' required>
                        <option value=''>Select</option>
                        <option value='Life'>Life</option>
                        <option value='Health'>Health</option>
                        <option value='Property & Casualty'>Property & Casualty</option>
                        <option value='All Three'>All Three</option>
                    </select>
                </div>
                <div class='col-md-1 pr-0' style='margin-top: 16px;width:111px;'>
                    <select name='agent[${room}][agentstate]' class='form-control-insu agent_position_select' required>
                        <option value=''>Select</option>
                        ${phpStatesOptions()}
                    </select>
                </div>
                <div class='col-md-1' style='margin-top: 16px;margin-left: 17px;width:124px;'>
                    <input type='text' class='form-control' name='agent[${room}][licensenumber]' placeholder='License #'>
                </div>
                <div class='col-md-1' style='margin-top: 16px;width:164px;'>
                    <input type='text' class='form-control showexplinceid1' name='agent[${room}][efflicensedate]' id="add[${room}]eff" placeholder='EFF license date'>
                </div>
                <div class='col-md-1' style='margin-top: 16px;width: 167px;'>
                    <input type='text' class='form-control showexplinceid1' name='agent[${room}][explicensedate]' id="add[${room}]exp" placeholder='Exp license date'>
                </div>
                <div class='col-md-2' style='margin-top: 16px;width: 143px;'>
                    <input type='file' class='form-control' name='agent[${room}][agentfile]'>
                </div>
                <div class='col-md-1' style='margin-top:16px;margin-left: 16px;'>
                    <button class='btn btn-danger' type='button' onclick="remove_education_fields('${rdiv}')" style='color: white;width: 34px;'>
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
                autoclose: true,
                //startDate: new Date() // <-- THIS WORKS
            });

  $(".showexplinceid1").datepicker({
                format: 'mm/dd/yyyy',
                todayHighlight: true,
                autoclose: true,
                //startDate: new Date() // <-- THIS WORKS
            });

  $('#insurance_Agentwork_all_access5').click(function() 
        {
         $('#addaccess6').filter(':checkbox').prop('checked', this.checked);
         $('#editaccess6').filter(':checkbox').prop('checked', this.checked);
         $('#updateaccess6').filter(':checkbox').prop('checked', this.checked);
         $('#deleteaccess6').filter(':checkbox').prop('checked', this.checked);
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

        document.getElementById('licen_due_date1').addEventListener('input', function (e) {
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
         document.getElementById('licen_eff_date1').addEventListener('input', function (e) {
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
         document.getElementById('licen_due_date1').addEventListener('input', function (e) {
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
.chkboxtab {
    margin: 0px;
    padding: 0px;
    list-style-type: none;
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
}
input[type=checkbox], input[type=radio] {
    margin: 5px 5px 0;
}
</style>

@endsection()
