@extends('customers.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
    .form-control:active,
    .form-control:focus,
    .form-control:focus:active {
        background-color: rgb(255, 250, 205) !important;
    }

    .has-error .form-control {
        border-color: #fb3b37;
    }

    span.select2.select2-container {
    width: 100% !important;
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

    .form-tab.role-box .col-md-7 .row .col-md-6 {
        width: auto;
        margin-left: 10px;
    }

    .pm-btn {
        display: flex;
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
        right: 160px;
        top: 13px;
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
        top: 13px;
        right: 0;
        padding-right: 10px;
    }

    .table-responsive {
        margin-top: 50px;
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

    .row.name-box>div:not(:first-child) {
        padding-left: 0;
    }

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
            width: 100%;
            margin-bottom: 5px;
        }
    }

    @media (max-width:992px) {
        .form-tab .col-md-7 {
            padding: 0;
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

        .row.name-box>div:not(:first-child) {
            padding-left: 15px;
        }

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
</style>

<div class="main">
    <div class="main-content">
        <section class="content-header" style="margin-top: 10px;border: none !important;">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">

                        <div class="new_company_name" style="background:linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">
                            <p>
                                <lable> {{ $agent['usertype'] }} ID :</lable> {{$agent->agent_id}}
                            </p>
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
                   <?php
                            $activeTab = (int) request('tab', 1);

                            // Allow only tabs 1 to 12
                            if ($activeTab < 1 || $activeTab > 12) {
                                $activeTab = 1;
                            }

                            for ($i = 1; $i <= 12; $i++) {
                                ${'active' . $i} = ($activeTab == $i) ? 'active' : '';
                            }
                        ?>
                    <div id="exTab2" class="tab-form">
                        <ul class="nav nav-tabs" id="myTab" style="display:flex;flex-wrap:wrap">
                            <li class="{{$active1}}"><a href="#1" data-toggle="tab">Basic Info</a></li>
                            <li class="{{$active2}}"><a href="#2" data-toggle="tab">Contact</a></li>
                            <li class="{{$active3}}"><a href="#3" data-toggle="tab">Security</a></li>
                            <li class="{{$active6}}"><a href="#6" data-toggle="tab">Agreement / License</a></li>
                            <li class="{{$active4}}"><a href="#4" data-toggle="tab">Dues</a></li>
                            <li class="{{$active11}}"><a href="#11" data-toggle="tab">Formation</a></li>
                            
                            @if($agent->usertype == 'Agency')
                            <li class="{{$active9}}"><a href="#9" data-toggle="tab">Agent</a></li>

                            <li class="{{$active10}}"><a href="#10" data-toggle="tab">User Rights</a></li>
                            
                            @endif
                            <li class="{{$active5}}"><a href="#5" data-toggle="tab">Product</a></li>
                            <li class="{{$active12}}"><a href="#12" data-toggle="tab">Represent</a></li>
                            <li class="{{$active7}}"><a href="#7" data-toggle="tab">History</a></li>
                            <li class="{{$active8}}"><a href="#8" data-toggle="tab">Other</a></li>
                        </ul>
                        <div class="tab-content">

                            <input type="hidden" id="adminformId" value="{{$agent->id}}">
                            <div class="tab-pane {{$active1}}" id="1">
                                <form method="post" class="" id="editAgentForm" action="{{route('memberagent.update',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <input type="hidden" name="tabtoredirect" value="1">
                                    <div class="form-tab-title">
                                        <h4>Basic Information</h4>
                                    </div>
                                    <div class="form-tab role-box">
                                        <label class="col-md-3">Role : <span class="star-required">&nbsp;&nbsp;</span></label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Agent" id="employee" type="radio" @if($agent->usertype == 'Agent') checked @endif disabled>
                                                        <span><i></i>Agent</span>
                                                    </label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="fancy-radio">
                                                        <input name="type" value="Agency" id="user" type="radio" @if($agent->usertype == 'Agency') checked @endif disabled>
                                                        <span><i></i>Agency</span>
                                                    </label>
                                                </div>
                                                <input class="form-control" name="type" id="type" type="hidden" value="{{$agent->usertype}}">
                                            </div>
                                        </div>
                                    </div>
                                    <!--<input type="hidden" name="admin_id" class="form-control" value="{{Auth::user()->id}}">-->

                                    <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3">Agent ID : </label>
                                        <div class="col-md-7">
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

                                    <!--<div class="form-tab">
                                        <label class="col-md-3">Status : </label>
                                        <div class="col-md-6">
                                            <div class="row">
                                                @if(!empty($agent->business_license_jurisdiction))
                                                <div class="col-md-4">
                                                    
                                                    <select name="status" id="status" class="form-control fsc-input @if ($agent->status == '1') Green @else Red @endif">          
                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>       
                                                        <option value="1" class="Green" @if($agent->status=='1') selected @endif>Active</option>
                                                    </select>
                                                </div>    
                                                    @else
                                                     <div class="col-md-12" style="margin-top: 9px;color: red;">
                                                    
                                                        <?php
                                                        //echo "Please add the license details before you active Agent / Agency";
                                                        ?>
                                                          </div>   
                                                    @endif
                                                
                                                
                                            </div>
                                        </div>
                                    </div>-->

                                    <div class="form-tab">
                                        <label class="col-md-3">Status : </label>
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="statuss" id="status" class="form-control fsc-input @if ($agent->status == '1') Green @else Red @endif">
                                                        <option value="0" class="Red" @if($agent->status=='0') selected @endif>Inactive</option>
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
                                        <div class="col-md-7">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="checkbox" @if($agent->same_physical) checked @endif class="" id="billingphical" name="billingphical" onclick="FillPhical(this.form)" value="1"> <label>Same As Company Address</label>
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
                                                    <input name="physical_county_no" value="{{ $agent->physical_county_no}}" type="text" id="physical_county_no" class="form-control" readonly="">
                                                </div>
                                            </div>
                                            <div class="row" id="selectphicaladdressshow" style="display:none;">
                                                <div class="col-md-4">
                                                    <!-- <input name="physical_county_no" value="" type="text" id="physical_county" class="form-control" readonly=""> -->
                                                </div>
                                            </div>

                                        </div>

                                    </div>


                                    <div class="form-tab">
                                        <label class="control-label col-md-3"></label>
                                        <div class="col-md-7">
                                            <div class="btn-box" style="display:flex;">
                                                <button type="submit" class="btn primary1 btn-primary1 btn_new_save">Save</button>
                                                <a href="{{url('/customers/memberagent')}}" class="btn btn_new_cancel"> Cancel </a>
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
                                                        <th style="text-align: center">No</th>
                                                        <th style="text-align: center;" width="17%">Name</th>
                                                        <th style="text-align: center;" width="5%">Country</th>
                                                        <th style="text-align: center;" width="13%">Telephone</th>
                                                        <th style="text-align: center;" width="13%">Fax</th>
                                                        <th style="text-align: center;" width="20%">Email</th>
                                                        <th style="text-align: center" class="noExport">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($agentContactData as $agt)
                                                    <tr>
                                                        <td style="text-align: center">{{ $loop->index + 1 }}</td>
                                                        <td>{{ ucfirst($agt->nametype) }} {{ ucfirst($agt->fname) }} @if($agt->mname !== '') {{ ucfirst($agt->mname) }} @endif {{ ucfirst($agt->lname) }}</td>
                                                        <td style="text-align: center">{{ $agt->country }}
                                                        </td>
                                                        <td style="text-align: center">{{ $agt->telephone1 }}</td>
                                                        <td style="text-align: center">{{ $agt->fax }}
                                                        </td>
                                                        <td>{{ $agt->email }}
                                                        </td>
                                                        <td style="text-align:center;">
                                                            <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" data-toggle="modal" data-target="#editContact" onclick="getContact({{ $agt->id }})" data-id="{{ $agt->id }}"><i class="fa fa-edit" style="color:#3287B2 !important"></i></a>

                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault(); document.getElementById('delete_id_{{$agt->id}}').submit(); } else{event.preventDefault(); }" href="#"><i class="fa fa-trash" style="color: #ef1010"></i></a>


                                                            <form action="{{ route('deleteAgentContactInfo1', $agt->id) }}" method="post" style="display:none" id="delete_id_{{ $agt->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>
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
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Add Contact</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <form action="" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-body" style="width: 100%;">
                                                <div class="row">
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Name : <span class="star-required"></span></label>
                                                        <div class="col-md-8">
                                                            <div class="row name-box">
                                                                <div class="col-md-3">
                                                                    <select name="typename" id="typename1" onchange="checkasterisk('typename1');" class="form-control">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="fname" id="fname1" onkeyup="checkasterisk('fname1');" class="form-control" placeholder="First Name">
                                                                    @if ($errors->has('fname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('fname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('mname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="mname" id="mname1" class="form-control" placeholder="Middle">
                                                                    @if ($errors->has('mname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('mname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('lname') ? ' has-error' : '' }}">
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
                                                            <input type="checkbox" class="" id="billingcontact" name="billingcontact" onclick="Fillcontactadd(this.form)"> <label>Same As Company Address1</label>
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
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskaddress2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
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
                                                            <input type="checkbox" class="" id="billingcity" name="billingcity" onclick="Fillcity(this.form)"> <label>Same As Company City </label>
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
                                                                    <select id="state" name="state" class="form-control bfh-states states1" data-country="countries_states1" data-state="{{$agent->state}}">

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
                                                            <input type="checkbox" class="" id="billingtelephone" name="billingtelephone" onclick="Filltelephone(this.form)"> <label>Same As Company Telephone</label>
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
                                                        <div class="col-lg-1 insuranceasterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>


                                                    <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Fax :</label>
                                                        <div class="col-md-8">

                                                            <input type="text" class="form-control " data-country="countries_states1" id="fax" name="fax" placeholder="Fax">
                                                            @if ($errors->has('fax'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('fax') }}</strong>
                                                            </span>
                                                            @endif

                                                        </div>
                                                        <div class="col-lg-1 purchase_estimate_date-asteriskfax error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                    </div>

                                                    <div class="form-tab">
                                                        <div class="col-md-3"></div>
                                                        <div class="col-md-8">
                                                            <input type="checkbox" class="" id="billingemail" name="billingemail" onclick="Fillemail(this.form)"> <label>Same As Company Email</label>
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
                                <div class="modal-dialog">

                                    <!-- Modal content-->
                                    <div class="modal-content note">
                                        <div class="modal-header">
                                            <span class="pull-left col-md-4" style="font-weight:700;">{{$agent->agent_id}}</span>
                                            <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Contact</h4>
                                            <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">{{$agent->fname}} @if($agent->mname) {{$agent->mname}} @endif {{$agent->lname}}</span>
                                            <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>
                                        </div>
                                        <form action="" method="post">
                                            {{ csrf_field() }}
                                            <div class="modal-body" style="width: 100%;">
                                                <input name="editcontactid" value="" type="hidden" placeholder="" id="editcontactid" class="form-control">
                                                <div class="col-md-12">
                                                    <div class="form-tab">
                                                        <label class="col-md-3">Name : <span class="star-required">*</span></label>
                                                        <div class="col-md-9">
                                                            <div class="row name-box">
                                                                <div class="col-md-3">

                                                                    <select name="edit_typename" id="edit_typename" class="form-control">
                                                                        <option value="mr">Mr.</option>
                                                                        <option value="mrs">Mrs.</option>
                                                                        <option value="miss">Miss.</option>
                                                                    </select>

                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('edit_fname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_fname" id="edit_fname" class="form-control" placeholder="First Name">
                                                                    @if ($errors->has('edit_fname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_fname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('edit_mname') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_mname" id="edit_mname" class="form-control" placeholder="Middle">
                                                                    @if ($errors->has('edit_mname'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_mname') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-3 {{ $errors->has('edit_lname') ? ' has-error' : '' }}">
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
                                                        <label class="col-md-3">Country : <span class="star-required">*</span></label>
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
                                                    <div class="form-tab {{ $errors->has('edit_city') ? ' has-error' : '' }}{{ $errors->has('edit_state') ? ' has-error' : '' }}{{ $errors->has('edit_zip') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">City / State / Zip : <span class="star-required">*</span></label>
                                                        <div class="col-md-9">
                                                            <div class="row">
                                                                <div class="col-md-4 {{ $errors->has('city') ? ' has-error' : '' }}">
                                                                    <input type="text" name="edit_city" id="edit_city" class="form-control" placeholder="City">
                                                                    @if ($errors->has('edit_city'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_city') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <select id="edit_state" name="edit_state" class="form-control bfh-states" data-country="edit_countries_states1" data-state="{{$agent->state}}">

                                                                    </select>
                                                                    @if ($errors->has('edit_state'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_state') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>

                                                                <div class="col-md-4 {{ $errors->has('edit_zip') ? ' has-error' : '' }}">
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
                                                                <div class="col-md-4">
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
                                                                <div class="col-md-4">
                                                                    <input type="text" class="form-control" data-country="edit_countries_states1" name="edit_telephone2" id="edit_telephone2" placeholder="Telephone No">
                                                                    @if ($errors->has('edit_telephone2'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('edit_telephone2') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-md-4">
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
                                                                <div class="col-md-4">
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
                                                <div class="col-md-12">
                                                    <div class="form-tab {{ $errors->has('edit_email') ? ' has-error' : '' }}">
                                                        <label class="col-md-3">Email : <span class="star-required">*</span></label>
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
                                                <div class="form-tab-button">
                                                    <div class="btn-boxs">
                                                        <input type="button" class="btn_new_save" id="editContactInfo1" name="submit" value="Save">
                                                        <a data-dismiss="modal" class="btn btn_new_cancel"> Cancel </a>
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
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTableagent">
                                        <div class="col-md-3 pull-right-add fixed-element">
                                            <!-- <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;" data-toggle="modal" data-target="#myModalagentadd">Add Agent</a>-->
                                        </div>
                                        <div class="col-md-12 pull-left-add responsive_checkbox" style="white-space: nowrap;margin-top: 7px;margin-left: -300px;position: absolute;">

                                            <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">&nbsp;&nbsp;&nbsp;&nbsp;Employee &nbsp;&nbsp; <input type="checkbox" class="color2" name="" readonly style="background: #F6CCD1;">&nbsp;&nbsp;&nbsp;&nbsp;User
                                        </div>
                                        <thead class="table-thead">
                                            <tr>
                                                <th width="4%">No.</th>
                                                <th width="20%">Agent / Employee / User ID</th>
                                                <th width="20%">Name</th>
                                                <th width="17%">Email</th>
                                                <th width="17%">Tel. Number</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($affiliatename as $key=>$affiliate)
                                            @if($affiliate->usertype=='Agent')
                                            <tr style="background-color:#b9f0b2">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>

                                                <!--<td class="action" style="text-align:center;vertical-align:middle;">
                                                        @if(isset($affiliate->id))
                                                        
                                                        <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinliagent({{$affiliate->id}})" data-id="{{$affiliate->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault();document.getElementById('delete-id-{{$affiliate->id}}').submit();} else{event.preventDefault();}" href="{{route('agentremovelice',$affiliate->id)}}"><i class="fa fa-trash"></i></a>
                                                            <form action="{{ route('agentremovelice',$affiliate->id) }}" method="post" style="display:none" id="delete-id-{{$affiliate->id}}">
                                                                                {{csrf_field()}} {{method_field('POST')}}
                                                                            </form> 

                                                        @endif
                                                </td>-->
                                            </tr>
                                            @endif
                                            @if($affiliate->usertype=='Employee')
                                            <tr style="background-color:#C4DEFC">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>

                                                <!--<td class="action" style="text-align:center;vertical-align:middle;">
                                                        @if(isset($affiliate->id))
                                                        
                                                        <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinliagent({{$affiliate->id}})" data-id="{{$affiliate->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                            {event.preventDefault();document.getElementById('delete-id-{{$affiliate->id}}').submit();} else{event.preventDefault();}" href="{{route('agentremovelice',$affiliate->id)}}"><i class="fa fa-trash"></i></a>
                                                            <form action="{{ route('agentremovelice',$affiliate->id) }}" method="post" style="display:none" id="delete-id-{{$affiliate->id}}">
                                                                                {{csrf_field()}} {{method_field('POST')}}
                                                                            </form> 

                                                        @endif
                                                </td>-->
                                            </tr>
                                            @endif
                                            @if($affiliate->usertype=='User')
                                            <tr style="background-color:#F6CCD1">
                                                <td style="text-align:center">{{++$key}}</td>
                                                <td>{{$affiliate->agent_id}}</td>
                                                <td style="text-align:center">{{$affiliate->fname}} {{$affiliate->mname}} {{$affiliate->lname}}</td>

                                                <td>{{$affiliate->email}}</td>
                                                <td>{{$affiliate->telephone1}}</td>

                                                <!--<td class="action" style="text-align:center;vertical-align:middle;">
                                                        @if(isset($affiliate->id))
                                                        
                                                        <a class="btn-action btn-view-edit" style="background:transparent"  class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinliagent({{$affiliate->id}})" data-id="{{$affiliate->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                            {event.preventDefault();document.getElementById('delete-id-{{$affiliate->id}}').submit();} else{event.preventDefault();}" href="{{route('agentremovelice',$affiliate->id)}}"><i class="fa fa-trash"></i></a>
                                                                            <form action="{{ route('agentremovelice',$affiliate->id) }}" method="post" style="display:none" id="delete-id-{{$affiliate->id}}">
                                                                                {{csrf_field()}} {{method_field('POST')}}
                                                                            </form> 

                                                        @endif
                                                </td>-->
                                            </tr>
                                            @endif
                                            @endforeach
                                    </table>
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

                                                <td> <input type="checkbox" id="myCheckbox" name="addaccess" value="1" class="check disabled-checkbox" @if(isset($affiliate->addaccess)) checked @endif style="pointer-events:none" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check custom-checkbox" @if(isset($affiliate->editaccess)) checked @endif style="pointer-events:none" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->updateaccess)) checked @endif style="pointer-events:none" ></td>
                                                <td> <input type="checkbox" id="addaccess6" name="addaccess" value="1" class="check" @if(isset($affiliate->deleteaccess)) checked @endif style="pointer-events:none" ></td>


                                            </tr>
                                            @endforeach
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane {{$active3}}" id="3">
                                <form method="post" class="" id="editAgentForm" action="{{route('memberagent.update',$agent->id)}}" enctype="multipart/form-data">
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
                                    <div class="form-tab reset-box">
                                        <label class="col-md-3">Reset Days : </label>
                                        <div class="col-md-6">
                                            <div class="col-md-4" style="padding: 0;">
                                                <select name="reset" id="resetdays" class="form-control" readonly="" disabled style="appearance:none;" onchange="addday(this)">
                                                    <!--<option value="120">120</option>-->
                                                    <option value=""></option>
                                                    <option value="30" @if($agent->reset=='30') selected @endif>30</option>
                                                    <option value="45" @if($agent->reset=='45') selected @endif>45</option>
                                                    <option value="60" @if($agent->reset=='60') selected @endif>60</option>
                                                    <option value="120" @if($agent->reset=='120') selected @endif>120</option>
                                                </select>
                                            </div>
                                            <label class="col-md-4" style="padding-right: 10px !important;">Reset Date : </label>
                                            <div class="col-md-4" style="padding: 0;">
                                                <input type="text" name="reset_date" id="reset_date" value="@if($agent->resetdate) {{date('m/d/Y',strtotime($agent->resetdate))}} @endif" class="form-control reset_date" readonly="">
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
                                            <span toggle="#ans1" class="fa fa-fw fa-eye field-icon toggle-password"></span>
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
                                            <span toggle="#ans2" class="fa fa-fw fa-eye field-icon toggle-password"></span>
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
                                            <span toggle="#ans3" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <div class="btn-boxs">

                                            <button type="submit" class="btn primary1 btn-primary1 btn_new_save">Save</button>

                                            <a href="{{url('/customers/memberagent')}}" class="btn btn_new_cancel"> Cancel </a>
                                            <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active4}}" id="4">
                                <form method="post" class="" id="editAgentForm" action="{{route('memberagent.update',$agent->id)}}" enctype="multipart/form-data">
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <input type="hidden" name="tabtoredirect" value="4">
                                    <div class="form-tab subscription">
                                        <label class="col-md-6">Subscription Access : &nbsp;&nbsp;</label>
                                        <div class="col-md-4">

                                            <?php
                                            $getcountdetails = DB::table('Insurancelicense')->where('agent_id', $agent->id)->get()->count();
                                            ?>
                                            <select name="adminstatus" id="adminstatus" class="form-control fsc-input @if ($agent->adminstatus == '1') Green @else Red @endif">
                                                <option value="" class="Orange">Select</option>
                                                <option value="0" class="Red" @if($agent->adminstatus=='0') selected @endif>Inactive</option>
                                                <option value="1" class="Green" @if($agent->adminstatus=='1') selected @endif>Active</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-tab">
                                        <div class="btn-boxs">
                                            <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                            <a href="{{url('/customers/memberagent')}}" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>
                                            <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane {{$active11}} formation-box" id="11">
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
                                 
                                    <form method="post" class="form-horizontal" id="formation_info_form" enctype="multipart/form-data" action="{{ route('admin.updatememberformationsinfo',$agent->id) }}">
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
        
                                                       $usa_states = \App\admin\State::where('countrycode','USA')->get();
        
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

                                    <label class="col-lg-4 col-md-4 corporation-certi">Certificate Of Corporation :</label>

                                    <label class="col-lg-4 col-md-4 llc-certi">Certificate Of Organization :</label>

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

                                                    <input type="file" class="form-control" id="sos_certi_one" name="sos_certi_one" placeholder="" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;left:0;" <?php if($agent->sos_certi_one == null) { ?> required <?php } ?>>
                                                </label>                                                


                                                <?php if($agent->sos_certi_one != null) { ?>

                                                    
                                                  
                                                    <input type="hidden" name="certificate" value="sos_certi_one">
                                            
                                                  
                                                    <a class="btn-action btn-delete" href="javascript:void(0);" 
                                                onclick="deleteCertificate({{ $agent->id }})" 
                                                style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                    <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                </a>



                                                <?php } ?>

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

                                                    <input type="file" class="form-control" accept="application/pdf" id="sos_certi_two" name="sos_certi_two" placeholder="" style="visibility:hidden;position: absolute; top:0px;left:0;" <?php if($agent->sos_certi_two == null) { ?> required <?php } ?>>
                                                </label>


                                                <?php if($agent->sos_certi_two != null) { ?>

                                                    <input type="hidden" name="certificate" value="sos_certi_one">
                                                    
                                                <a class="btn-action btn-delete" href="javascript:void(0);" 
                                                onclick="deleteCertificate({{ $agent->id }})" 
                                                style="border: 1px solid #e70000; border-radius: 3px; display: inline-flex; align-items: center; justify-content: center; margin-left: 10px;">
                                                    <i class="fa fa-trash" aria-hidden="true" style="margin: 0; padding: 5px !important;"></i>
                                                </a>



                                                <?php } ?>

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

                                            <div class="col-md-4">
      
                                               <input type="text" name="agent_fname" id="agent_fname" value="Apr 01 2024" class="form-control" placeholder="" readonly>
      
                                            </div>   
                                         
                                            <div class="col-lg-4 col-md-4 col-xs-6">
                                                <a style="display:block;" href="{{url('/Ganesh-Admin/workstatus')}}" target="_blank" class="btn_new btn-renew">Renew Record</a>
                                            </div>
      
                                            <div class="col-lg-4 col-md-4 col-xs-6">
      
                                                <a style="display:block;" href="#" target="_blank" class="btn_new btn-renew">Renew</a>
      
                                            </div>
                                        </div>
                                      </div>


                                            

                                    </div>

                                <div class="form-tab-title">

                                    <h4>Shareholder Information</h4>

                                </div>

                                <div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right" style="margin-bottom: 10px; float:right;">

                                    <a href="javascript:void(0);" class="btn btn-success cloneRow add-button" data-toggle="modal" id="addShareholder" data-target="#addShareholdermodel">

                                        <span class="btn-label"><i class="mdi mdi-plus"></i></span>ADD

                                    </a>

                                </div>

                                <div class="col-md-12 col-xl-12 col-sm-12 ">
                                                
                                    <div class="table-responsive">  
                                    <?php
                                    $admin_shareholder= App\admin\admin_shareholder::where('agent_id', $agent->id)->get();    
                                    // $total =  App\admin\agent_shareholder::where('agent_id', $agent->id)->sum('agent_per');    
                                    ?> 
                                    <table class="table table-hover table-bordered" >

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

                                                <td>{{ $loop->index + 1 }}</td>

                                                <td >{{$ak->agent_fname1}}</td>

                                                <td>{{$ak->agent_mname1}}</td>    

                                                <td >{{$ak->agent_lname1}}</td>

                                                <td>{{$ak->agent_position}}</td>  

                                                <td>{{ sprintf("%.2f", $ak->agent_per) }}</td>

                                                <td style="text-align:center;" >@if($ak->agent_orignalissue === 'Yes')
                                                    <span style="text-align:center;color:green;font-size: 24px;" class="right-symbol">&#10003;</span> 
                                                    @endif</td>  

                                                <td >{{ date('m/d/Y', strtotime($ak->effective_date)) }}</td> 

                                                <td >{{$ak->agentstatus}}</td>

                                                <td style="text-align:center;">

                                                
                                                <a href="" style="background:transparent" class="edit_button_agentdetail btn-action btn-view-edit" data-toggle="modal" id="editShareholder"  data-id="{{$ak->id}}" data-target="#editShareholdermodel" style="margin:0;"><i class="fa fa-edit" style="color:#3287B2 !important; margin:0;"></i></a>
                                                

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
                                                        <input name="total" style="" value="{{ number_format($total,2)}}%" data-totalvalue="{{ number_format($total,2)}}%" type="text" placeholder="" id="total" style="text-align:right;" class="txtOnly form-control total" readonly/>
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
                                        <a href='{{url('/customers/memberagent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; margin-left: 15px;"> Cancel </a>
                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                    </div>
                                </div>
                                </div>
                            
                                </form>  

                            </div>


                            <div class="tab-pane {{$active5}}" id="5">
                                Product Info
                            </div>
                            <script>
                                $(document).ready(function () {
    // Get the 'tab' parameter from the URL
    var urlParams = new URLSearchParams(window.location.search);
    var activeTab = urlParams.get('tab');

    if (activeTab) {
        // Select the tab based on the 'tab' parameter
        $('.nav-tabs a[href="#tab' + activeTab + '"]').tab('show');
    }
});

                            </script>

                            <div class="tab-pane {{$active12}}" id="12">
                                
                                       
                                        <div id="addCommissionTable" style="margin-top:7px;">
                                            <div class="add-btns">
                                                <a class="btn btn-primary note contact-table  add-button" data-toggle="modal" data-target="#addCommission">Add Represent</a>
                                                <span class="recordContact" style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="CommissionDataTable">
                                                    <thead class="table-thead">
                                                        <tr>
                                                            <th style="text-align: center;width:5%">No</th>
                                                            <th style="text-align: center;width:15%">DMI No</th>
                                                            <th>Insurance Company</th>
                                                            <th>State</th>
                                                        
                                                            <th style="text-align: center;width:8%" class="noExport">Action</th>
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
                                                            
                                                            <td style="text-align: center">@if(isset($companyinforee->insuranceid)){{$companyinforee->insuranceid}}@endif</td>
                                                            
                                                            <td style="text-align: center">@if(isset($companyinforee->company_name)){{$companyinforee->company_name}}@endif</td>
                                                        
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
                                                            <!-- <td style="text-align: center"><a class="btn-action btn-view-eye" style="background:transparent" href="javascript:void(0)" onclick="getCommissions({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-eye"></i></a> </td> -->
                                                            <td style="text-align:center;">
                                                                <!-- <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit"></i></a> -->
                                                                <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="editCommission({{ $commiss->id }})" data-id="{{ $commiss->id }}"><i class="fa fa-edit"></i></a>
                                                                <a class="btn-action btn-delete" style="background:transparent" 
                                                                    onclick="confirmDelete({{ $commiss->id }})" href="#">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>

                                                                    <form action="{{ route('memberupdateInsCommission', $commiss->id) }}" method="POST" 
                                                                        style="display:none" id="update_commission123_id_{{ $commiss->id }}">
                                                                        @csrf
                                                                        <input type="hidden" name="insuranceid" value="{{ $commiss->id }}">
                                                                        <input type="hidden" name="agentid" value="{{$agent->id}}">
                                                                    </form>
                                                                    <script>
                                                                        function confirmDelete(id) {
                                                                            if (confirm('Are you sure you want to delete this record?')) {
                                                                                document.getElementById('update_commission123_id_' + id).submit();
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
                                        </div>

                                        <div class="clearfix"></div>
                                        <div id="addCommission" class="modal fade" role="dialog">
                                        <div class="modal-dialog" style="max-width: 700px;">

                                            <!-- Modal content-->
                                            <div class="modal-content note" style="max-width:700px;">
                                                <div class="modal-header icon-header">
                                                    <span class="pull-left col-md-4" style="font-weight:700;"></span>
                                                    <h4 class="modal-title col-md-4" style="font-weight:700;">Add Represent</h4>
                                                    <span class="pull-right col-md-4" style="font-weight:700;text-align:right;"></span>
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
                                                                <select class="form-control valid select2" aria-required="true" aria-invalid="false" name="commission_insurance_company" id="commission_insurance_company">
                                                                    <option value="">--Select--</option>
                                                                    
                                                                    @foreach($InsuranceCompanies as $ins_cmp)
                                                                        @if(!in_array($ins_cmp->id, $agentCommissionInfo))
                                                                            <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                   
                                                                </select>
                                                            </div>

                                                            <div class="col-md-1 col-xs-2 ">
                                                                <a class="" href="https://domyinsurance.com/live/customers/membercompany/create" title="Work Status - Share Ledger">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a>
                                                            </div>
                                                            <div class="col-xs-1 purchase_estimate_date-asteriskcommission_insurance_company error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                        </div>
                                                        
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                                <label for="commission_note">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                                                            </div>
                                                            <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                                <textarea name="commission_note" id="commission_note" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="margin-top:5px;">
                                                            <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">state :</label></div>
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
                            
                            <div id="editCommission1231" class="modal fade" role="dialog">
                                <div class="modal-dialog" style="max-width: 700px;">

                                    <!-- Modal content-->
                                    <div class="modal-content note" style="max-width:700px;">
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
                                        <form method="post" id="addCommissionForm1234" action="{{ route('edit.editmemberCommissionInfoagen') }}">
                                        <input type="hidden" id="bisineidget" name="businessidupdate">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="agentid" value="{{$agent->id}}">
                                            <input type="hidden" id="compnydata">
                                            <div class="modal-body " style="width: 100%;">
                                                <div class="form-group" style="margin-top:5px;">
                                                    <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                        <label for="commission_insurance_company">Insurance Company : </label>
                                                    </div>                                                           
                                                    
                                                    <div class="col-md-6 col-xs-9" style="margin-top:5px;">
                                                    <select class="form-control valid select2" name="commission_insurance_company123" id="edit_commission_insurance_company123">
                                                        <option value="">--Select--</option>
                                                        @foreach($InsuranceCompanies as $ins_cmp)
                                                            <option value="{{ $ins_cmp->id }}">{{ $ins_cmp->company_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    </div>

                                                    <div class="col-md-1 col-xs-2 ">
                                                        <a class="" href="https://domyinsurance.com/live/Ganesh-Admin/insurance/create" title="Work Status - Share Ledger">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a>
                                                    </div>

                                                </div>
                                                
                                                <div class="form-group" style="margin-top:5px;">
                                                    <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;">
                                                        <label for="commission_note">Note : <span class="star-required">&nbsp;&nbsp;</span></label>
                                                    </div>
                                                    <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                        <textarea name="commission_note" id="editcommission_note" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group" style="margin-top:5px;">
                                                    <div class="col-md-4 col-xs-12" style="text-align:right;margin-top: 5px;"><label for="commission_note">state :</label></div>
                                                    <div class="col-md-6 col-xs-12" style="margin-top:5px;">
                                                        <?php
                                                        $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();

                                                        ?>

                                                    
                                                        <select name="stateoldRepresent[]" multiple id="stateoldRepresentedit" class="form-control fsc-input select2">
                                                        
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


                            <div class="tab-pane {{$active7}}" id="7">
                                <div class="responsibility-8">
                                    <div id="responsibility">
                                        <h1>History</h1>
                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane {{$active8}}" id="8">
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


                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ConversationDataTable">
                                                            <!-- <div class="add-btns">
                                                                <a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;margin-bottom: -45px;" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Conversation</a>
                                                            </div> -->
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
                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                        <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('memberagentdeletecoversationsheets',$conv->id)}}"><i class="fa fa-trash" style="color: #d9534f;"></i></a>
                                                                        <form action="{{ route('memberagentdeletecoversationsheets',$conv->id) }}" method="post" id="delete-id-{{$conv->id}}">
                                                                            {{csrf_field()}} {{method_field('POST')}}
                                                                            <input type="hidden" name="agentbrokerid" value="{{$agent->id}}"/>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane {{$notes_tab}}" id="note">
                                                    <!-- <div class="add-btns">
                                                        <a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding:5px 10px!important;" id="AgentNote" data-toggle="modal" data-target="#myModalnotes">Add Note</a>
                                                    </div> -->
                                                    <div class="clearfix"></div>
                                                    <div class="table-responsive">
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
                                                                            <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>
                                                                            <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                    {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('member.agentdeletenotesheets',$note->id)}}"><i class="fa fa-trash" style="color: #d9534f;"></i></a>
                                                                            <form action="{{ route('member.agentdeletenotesheets',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">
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
                                        </div>

                                    </div>
                                </div>
                                </form>
                            </div>


                            <div class="tab-pane {{$active6}}" id="6">
                                <div class="tabbable-custom nav-justified">
                                    <!-- Start Tab -->
                                   <?php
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
                                    ?>
                                           
                                    <ul class="nav nav-tabs nav-tabs1 nav-justified ">
                                        <li class="{{$conversation_tablice}}"> <a href="#conversationlice" data-toggle="tab" class="tab_click" aria-expanded="true"> Business License </a> </li>
                                        <li class="{{$notes_tablice}}"> <a href="#notelice" data-toggle="tab" class="tab_click" aria-expanded="true"> Insurance License  </a> </li>
                                        <!--<li> <a href="#per_note" data-toggle="tab" class="tab_click"> Permenant Note </a> </li>-->
                                        <li class="{{$Agreement_tablice}}"> <a href="#Agreement" data-toggle="tab" class="tab_click"> Agreement </a> </li>
                                        <!--<li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Benefits</a> </li>-->
                                    </ul>
                                    <!-- End Tab -->
                                    <div class="tab-content">
                                        <!-- Start Company Info Tab -->
                                        <div class="tab-pane {{$conversation_tablice}}" id="conversationlice">

                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">
                                                <form method="post" class="" id="editAgentForm" action="{{route('memberagent.update',$agent->id)}}" enctype="multipart/form-data">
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
                                                                        <div class="col-md-6">
                                                                            <label class="control-label" style="font-size:15px;">Business License Jurisdiction :</label>
                                                                        </div>
                                                                        <div class="col-md-4">

                                                                            <select type="text" class="form-control" id="type_form3" name="business_license_jurisdiction">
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
                                                                        <div class="col-md-6">
                                                                            <!-- <label id="city-change" class="control-label" style="display:none;">City :</label> -->
                                                                            <label id="county-change" class="control-label">County :</label>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <select name="business_license" id="business_license" class="form-control">
                                                                            <option value="">Select</option>
                                                                            @foreach($taxstate as $v)
                                                                                <option value="{{ $v->county }}" @if($v->county == $agent->business_license) selected @endif>
                                                                                    {{ $v->county }}
                                                                                </option>
                                                                            @endforeach
                                                                            </select>
                                                                            <!-- <input name="business_license" placeholder="" value="{{ $agent->business_license}}" type="text" id="business_license" class="form-control" readonly />
                                                                            <input name="business_license2" placeholder="" style="display:none" value="" type="text" id="business_license2" class="form-control" /> -->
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
                                                                        <div class="col-md-6">
                                                                            <!-- <label id="city-change1" class="control-label" style="display:none;">City # :</label> -->
                                                                            <label id="county-change1" class="control-label">Countycode # :</label>
                                                                        </div>
                                                                        <div class="col-md-4">

                                                                        <input name="business_license1" placeholder="" value="{{ $agent->business_license1}}" type="text" id="business_license1" class="form-control" readonly/>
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
                                                                        <div class="col-md-6">
                                                                            <label id="county-change1" class="control-label">License # :</label>
                                                                        </div>
                                                                        <div class="col-md-4">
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
                                                                        <div class="col-md-6">
                                                                            <label class="control-label">Expire Date :</label>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <input type="text" class="form-control opendate" id="due_date7" name="due_date2" value="{{$agent->due_date2}}">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="federal_tab federal_bl_expire">
                                                                    <div class="row  up-btn">
                                                                        <div class="col-md-6">
                                                                            <label class="control-label">Upload license :</label>
                                                                        </div>
                                                                        <div class="col-md-4" style="text-align: left;">
                                                                            <label class="upload-box" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                                                                Browse for File... 
                                                                                <!-- <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" value="" aria-required="true"> -->
                                                                                <div class="form-group">
                                                                                        <input type="file" class="form-control image" id="type_of_agreement" name="type_of_agreement" aria-required="true" accept="image/*">
                                                                                    </div>
                                                                                    </div>
                                                                                    <div class="preview">
                                                                                        <img src="{{ s3_public_url('uploadlicense/' .$agent->type_of_agreement) }}"  id="preview-image" alt="Preview"style="max-width: 150px; margin-top: 10px;">
                                                                                    </div>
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
                                                                    <div class="btn-boxs">
                                                                        <button type="submit" class="btn primary1 btn-primary1 btn_new_save">Save</button>
                                                                        <a href="{{url('/customers/memberagent')}}" class="btn btn_new_cancel"> Cancel </a>
                                                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } else { ?>
                                                        <h2 style="text-align: center;">Please Filled out first physical location address
                                                        <a href="{{ url('customers/memberagent/' . $agent->id . '?tab=1') }}" title="" class="new-box">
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
                                                            <th width="4%">No.</th>
                                                            <th>State</th>
                                                            <th>Profession</th>
                                                            <th>Type of License</th>
                                                            <th>License #</th>
                                                            
                                                            <th>Effective Date</th>
                                                            <th>Expiry Date</th>
                                                            <th>Action</th>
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
                                                                <td style="text-align:center">{{$value->state}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->profession}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->typeoflicense}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->license}}
                                                                </td>
                                                                
                                                                <td style="text-align:center">{{$value->effectivedate}}
                                                                </td>
                                                                <td style="text-align:center">{{$value->duedate}}
                                                                </td>
                                                                <td style="text-align:center">
                                                                    <?php
                                                                    if (!empty($value->licensename)) {

                                                                    ?>
                                                                        <a href="{{url('/storage/Licensepdf/')}}/{{$value->licensename}}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a>
                                                                    <?php } ?>
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getConvrsationsheetinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>

                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('insurancelidestroy',$value->id)}}"><i class="fa fa-trash" style="color: #ef1010"></i></a>
                                                                    <form action="{{ route('insurancelidestroy2',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">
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

                                        <div class="tab-pane {{$Agreement_tablice}}" id="Agreement">

                                            <div class="clearfix"></div>
                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                                                <div class="clear"></div>
                                                <div class="add-btns">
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
                                                                    <td style="text-align:center">{{$value->agreement_name}}
                                                                    </td>
                                                                    <td style="text-align:center"> <a href="{{url('/storage/agreement_documents/')}}/{{$value->agreement_documents}}" target="_blank"><i class="fa fa-eye" style="font-size:24px;"></i></a></td>
                                                                    <td style="text-align:center">

                                                                        <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" onclick="getAgent_agreementtinli({{$value->id}})" data-id="{{$value->id}}"><i class="fa fa-edit" style="color:#0f4cc5;margin: 0;"></i></a>

                                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$value->id}}').submit();} else{event.preventDefault();}" href="{{route('Agreementdestroy',$value->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>
                                                                        <form action="{{ route('Agreementmemberdestroy',$value->id) }}" method="post" style="display:none" id="delete-id-{{$value->id}}">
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
                                                    <a href='{{url('/employee/empagent')}}' class="btn btn_new_cancel" style="width:30%;"> Cancel </a>
                                                   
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

<div id="myModalnoteslicagree" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width: 600px;">
        <form method="post" id="addNotes" action="{{route('addAgreement3')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}
            <input type="hidden" id="moduletoredirect_note" name="agent_id" value="{{$agent->id}}">

            <!-- Modal content-->
            <div class="modal-content" style=" padding: 0 !important;">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-4 NoteTitleLeft modal-heading" style="font-weight:700;"></span>
                    <h4 class="modal-title col-md-4 modal-heading" style="font-weight:700;">Add Agreement</h4>
                    <span class="pull-right col-md-4 NoteTitleRight modal-heading" style="font-weight:700;text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">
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
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Related to:</strong> <span class="star-required"></span></label>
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

                        <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }}">

                        </div>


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
                                <div class="col-md-6">
                                    <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>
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

<div id="myModalnotesliceditagrement" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width: 750px;">
        <form method="post" id="addNotes" action="{{route('updateagreement3')}}" class="form-horizontal" enctype="multipart/form-data">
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
<div id="myModalcustomershseetedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog">
        <form method="post" id="UpdateConversation" action="{{route('memberupdatecoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">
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
                <div class="modal-body" style="width:100%;">
                    <div class="row mt-3" style="margin-top:20px;">
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Date:</strong></label>
                                <div class="col-md-6">
                                    <!--<input type="text" class="form-control effective_date2"/>-->
                                    <input type="text" name="date" id="con_date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Day:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="day" id="con_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Time:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="time" id="con_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }} ">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Select:</strong></label>
                                <div class="col-md-6">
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

                        <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} ">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Related to:</strong></label>
                                <div class="col-md-4">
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
                                <div class="col-md-2 pm-btn" style="padding-left:6px;display: flex;">
                                    <a class="btn btn-primary" style="margin: 0;" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                    <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                                </div>
                            </div>
                        </div>


                        <input type="hidden" id="editemployeeuserid" name="editemployeeuserid" value>
                        <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                        <input type="hidden" id="editcustomerid" name="editcustomerid" value>
                        <div class="form-group" id="agentbrokerid">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Agent / Agency:</strong></label>
                                <div class="col-md-6" style="pointer-events:none">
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
                                <label class="control-label col-md-4 text-right"><strong>EE-User:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="employeeuserid">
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
                                <label class="control-label col-md-4 text-right"><strong>Insurance Co. &nbsp;:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="insurancecompanyid" id="editinsurancecompanyid">
                                        <option value="">Select</option>

                                    </select>
                                    <input type="hidden" id="editinsurancecompanyid" name="editinsurancecompanyid" value>
                                </div>

                            </div>
                        </div>
                        <div class="form-group" id="customerid_ins" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Customer:</strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="customerid">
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
                                <label class="control-label col-md-4"><strong>Subject:</strong></label>
                                <div class="col-md-6">
                                    <textarea rows="3" cols="12" class="form-control" id="condescription_edit" name="condescription"> </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Details:</strong></label>
                                <div class="col-md-6">
                                    <textarea rows="3" cols="12" class="form-control" id="connotes_edit" name="connotes"> </textarea>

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

<!--Modal Notes Start-->
<div id="myModalnotesedit" class="modal fade" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog">
        <form method="post" id="saveNotes" action="{{route('memberupdatenotesheets')}}" class="form-horizontal" enctype="multipart/form-data">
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
                    <div class="row mt-3" style="margin-top:20px;">
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Date:</strong></label>
                                <div class="col-md-6">
                                    <!--<input type="text" class="form-control effective_date2"/>-->
                                    <input type="text" name="notedate" id="note_date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Day:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="noteday" id="note_day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Time:</strong></label>
                                <div class="col-md-6">
                                    <input type="text" name="notetime" id="note_time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group ">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Select:</strong></label>
                                <div class="col-md-6">
                                    <div class="">
                                        <select class="form-control fsc-input" name="notetype_user" readonly id="note_type_user_edit" style="pointer-events:none;appearance:none;">
                                            <option selected>Agent/Agency</option>
                                            <!--<option value="EE-User">Employee / User</option>
                                            <option value="Insurance Company">Insurance Company</option>
                                            <option value="Customer">Customer</option>-->
                                            
                                        </select>
                                        <input type="hidden" id="editnote_type_user_edit" name="editnote_type_user_edit" value>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }} ">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>
                                <div class="col-md-4">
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
                                <div class="col-md-2 pm-btn" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right; display: flex;">
                                    <a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="editnoteemployeeuserid" name="editnoteemployeeuserid" value>
                        <input type="hidden" id="editnoteinsurancecompanyid" name="editnoteinsurancecompanyid" value>
                        <input type="hidden" id="editnotecustomerid" name="editnotecustomerid" value>
                        <div class="form-group" id="noteagentbrokerid">
                            <div class="row">
                                <label class="control-label col-md-4 text-right"><strong>Agent / Agency:</strong></label>
                                <div class="col-md-6" style="pointer-events:none">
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
                                <label class="control-label col-md-4"><strong>Types of Note: <span class="star-required">*</span></strong></label>
                                <div class="col-md-6">
                                    <select class="form-control" name="notesrelatedcat" id="editnotesrelatedcat" required>
                                        <option value="">Select</option>
                                        <option>Permenant Note</option>
                                        <option>Temporary Note</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="row">
                                <label class="control-label col-md-4"><strong>Note:</strong></label>
                                <div class="col-md-6">
                                    <textarea rows="3" cols="12" class="form-control" id="types_of_notes_edit" name="notes"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="btn-boxs">
                                <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save">
                                <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<div class="modal fade" id="editShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="editShareholdermodel" aria-hidden="true">
    
    

    <div class="modal-dialog" role="document" style="max-width: 600px;">

    <div class="modal-content">

        <div class="modal-header">

            <h3 class="modal-title modal-heading" id="exampleModalLabel"><b>Edit Shareholder / Officer Information</b></h3>
            <button type="button" class="close close-btn" data-dismiss="modal">×</button>

        </div>

        <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('member.updatemembershareinformations', $agent->id) }}">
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


<!--add Share holder model Start-->
                <div class="modal fade" id="addShareholdermodel" tabindex="-1" role="dialog" aria-labelledby="addShareholdermodel" aria-hidden="true">
                    <div class="modal-dialog" role="document" style="max-width: 600px;">  
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title modal-heading" id="exampleModalLabel"><b>Add Shareholder / Officer Information</b></h3>
                                <button type="button" class="close close-btn" data-dismiss="modal" id="addShareholdermodel" style="position: absolute;float: right;right: 0;">×</button>
                            </div>

                            <form method="post" class="form-horizontal" id="agen_info_form" enctype="multipart/form-data" action="{{ route('member.membershareinformations',$agent->id) }}">

                                {{csrf_field()}}
                                <div class="modal-body" style="width: 100%;">

                                    <div class="row">

                                        <input type="hidden" name="agent_id" id="agent_id" value="{{$agent->id}}">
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
                                                <!-- <div class="col-md-8">
                                                <select class="form-control agent4 select_position" name="agent_position" required>
                                                    <option value="">Select Position</option>
                                                    <option value="CEO">CEO/(President)</option>
                                                    <option value="CFO">CFO</option>
                                                    <option value="Secretary">Secretary</option>
                                                </select>
                                                </div> -->
                                                <div class="col-xs-1 purchase_estimate_date-asteriskagent4 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-xs-12">
                                            <div class="form-group" >
                                                <label class="col-md-3 control-label ">Original Issue  :<span class="star-required"></span></label>
                                                <div class="col-md-8">
                                                <input type="checkbox" class="check add-c" style="opacity:60;width:15px;height:15px;" name="agent_orignalissue" value="Yes" onchange="updateCheckboxValue(this)" >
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
    $('#addCommissionInfo').click(function() {
        var valid = $('#addCommissionForm').valid();
        if (valid) {
            var ins_id = $('#adminformId').val();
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
                    url: "{{ route('member.addmemberagentInsCommissionInfo') }}",
                    type: "post",
                    data: {
                        commission_insurance_company: commission_insurance_company,
                        commission_type_of_billing: commission_type_of_billing,
                        ins_commission_rate: ins_commission_rate,
                        commission_note: commission_note,
                        commission_state: commission_state,
                        id: ins_id,
                    },
                    // dataType: "json",
                    success: function(response) {
                        $.ajax({
                            url: "{{ route('ajax-action') }}",
                            method: "POST",
                            data: {
                                message: "Represent added successfully"
                            },
                            success: function(response) {
                                // Reload the page after the Ajax request is successful
                                window.location.href = '{{ url("customers/memberagent/") . "/" . $agent->id }}/edit?tab=12';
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


    $('#commission_insurance_company').change(function(e) {
        var company_id = $('#commission_insurance_company').val();
        $.ajax({
            type: "post",
            url: "{{ route('member.membergetcompanyselectsate') }}",
            dataType: "json",
            data: {
                company_id: company_id,
                 _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                $('#stateoldRepresent').html(data);
            }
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
        url: '{{ route("membereditAgeCommissionInfo") }}',
        data: { id: id },
        success: function (data) {
            // Populate fields
            $('#editcommission_note').val(data[0]['commission_note']);
            $('#edit_commission_insurance_company123').val(data[0]['commission_insurance_company']);
            $('#bisineidget').val(data[0]['id']);
            $('#compnydata').val(data[0]['commission_insurance_company']);
           

             $.ajax({
            type: "POST",
            url: "{{ route('member.membergetcompanyselectsate') }}",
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
    $("#stateoldRepresentedit").select2();
}


</script>
<script>
    function deleteCertificate(agentId) {
        if (confirm('Are you sure you want to delete this certificate?')) {
            fetch(`{{ route('admin.deletememberCertificate', ['agent' => '']) }}/${agentId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ certificate: 'sos_certi_two' })
            })
            .then(response => {
                if (response.ok) {
                    alert('Certificate m,rmber deleted successfully');
                    location.reload();
                } else {
                    alert('Failed to delete certificate');
                }
            });
        }
    }
</script>
<script>
                    $(document).ready(function(){

                    $('.edit_button_agentdetail').click(function(e){
                        e.preventDefault();
                        var shareholdereditId = $(this).data('id');
                        $('#agentid').val(shareholdereditId);

                        // Fetch shareholder details using AJAX
                        $.ajax({
                            url: "{{ route('member.getmembershareinformation', ['id' => '']) }}" + "/" + shareholdereditId,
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
<script>
    function myFunction() {

        var x = document.getElementById("password");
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


    function getAgent_agreementtinli(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ route('editmembercoversationsheetinliagreement') }}",
            data: {
                id: id
            },
            success: function(data) {
                $('#agrement_id').val(data['returnValue']['id']);
                $('#editagreement_name').val(data['returnValue']['agreement_name']);
                /* $('#editagreement_documents').html(data['returnValue']['agreement_documents']); */
                if (data['returnValue']['agreement_documents']) {
                const licensePath = 'https://domyinsurance.com/live/storage/agreement_documents/' + data['returnValue']['agreement_documents'];
                $('#preview-imags').attr('src', licensePath).show();
            } else {
                $('#preview-imags').hide();
            }
           $('#myModalnotesliceditagrement').modal('show');
            }
        });
    }

    </script>

<script>
    $(document).ready(function(){
        $('.remove_button_bankdetail').click(function(e){
            e.preventDefault();
            var shareholderId = $(this).data('id');
            var token = "{{ csrf_token() }}";

            if(confirm("Are you sure you want to delete this record?")){
                $.ajax({
                    url: "{{ route('member.deletemembershareinformations', ['agent' => $agent->id]) }}",  // Ensure correct route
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

    $(document).ready(function() {
        var s5 = $("#stateoldRepresent").select2({
            placeholder: "Slect state",
            tags: true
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
                window.location.href = '{{url("customers/memberagent/")."/".$agent->id}}/edit?tab=4';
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
        var table8 = $('#NotesDataTable').DataTable({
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
        var table9 = $('#ConversationDataTableagent').DataTable({
            dom: 'Bfrtip',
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


        var table10category = $('#NotesDataTableline1').DataTable({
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




    });

    var table10category = $('#NotesDataTableline2').DataTable({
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

    


        var table10 = $('#ConversationDataTableagentright').DataTable({
            dom: 'Bfrtip',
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
            url: "{{ route('editAgentContactInfo1') }}",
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

    $(document).ready(function () {
    $('[data-toggle="popover"]').popover({
        html: true // Allows for HTML content in the popover
    });
});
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
            var state = $('#state').val();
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
                    url: "{{ route('member.addagentContactInfo1') }}",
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
                                    window.location.href = '{{url("customers/memberagent/")."/".$agent->id}}/edit?tab=2';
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
        $(document).on('click', '#editContactInfo1', function() {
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
                    url: "{{ route('agent.updateagentContactInfo1') }}",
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
                                window.location.href = '{{url("customers/memberagent/")."/".$agent->id}}/edit?tab=2';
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
                            $('#viewmodel').html('<embed src="http://localhost/domyinsurance/public/adminupload/' + subcatobj.upload + '" width="100%" height="300px">');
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
    $('#physical_county').on('change', function () {
        var selectedCounty = $(this).val();

        if (selectedCounty) {
            $.ajax({
                url: "{{ route('memberget.county.code') }}",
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
                url: "{{ route('memberget.county.codes') }}",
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
    <div class="modal-dialog">
        <form method="post" id="addNotes" action="{{route('addnotesrelatedinlice2')}}" class="form-horizontal" enctype="multipart/form-data">
            {{csrf_field()}}

            <input type="hidden" id="moduletoredirect_notehello" name="agent_id" value="{{$agent['id']}}">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header icon-header">
                    <span class="pull-left col-md-2 NoteTitleLeft" style="font-weight:700;"></span>
                    <h4 class="modal-title col-md-6" style="font-weight:700;">Add Insurance License</h4>
                    <span class="pull-right col-md-2 NoteTitleRight" style="font-weight:700;text-align:right;"></span>
                    <button type="button" class="close close-btn" data-dismiss="modal" id="CloseNoteModal" style="position: absolute;float: right;right: 0;">×</button>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">Country:</label>
                            <div class="col-md-4">
                                <select name="agentlince_country" id="agentlince_country" data-country="" class="form-control" placeholder="State">
                                    <option value="USA">USA</option>
                                    <option value="IND">IND</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <?php
                            $allstate = DB::table('statemaster')->where('countrycode', 'USA')->get();
                            ?>

                            <label class="col-md-6 control-label">State:</label>
                            <div class="col-md-4"> <select name="state" id="profession_state" class="form-control-insu profession_state1" placeholder="State">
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
                            <label class="col-md-6 control-label"> Profession :</label>
                            <div class="col-md-4">
                                <select type="text" class="form-control-insu"  multiple="multiple"  id="profession" name="profession[]" required>
                                    <option value="">Select</option>
                                    <option value="Life">Life</option>
                                    <option value="Health">Health</option>
                                    <option value="Property & Casualty">Property & Casualty</option>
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
                            <label class="col-md-6 control-label">License # :</label>
                            <div class="col-md-4">
                                <input type="text" id="profession_license" class="form-control-insu" name="license" placeholder="License" required>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession_license error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">Expiry Date :</label>
                            <div class="col-md-4">
                                <input name="duedate" placeholder="Due Date" value="" type="text" id="profession_due_dates" class="form-control-insu effective_date1 opendate" required>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession_due_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">Effective Date :</label>
                            <div class="col-md-4">
                                <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="profession_eff_date" class="form-control-insu effective_date1 opendate" required>
                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskprofession_eff_date error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                        </div>
                        
                    </div>

                    <div class="form-tab">
                        <div class="row up-btn">
                            <label class="col-md-6 control-label">Upload License :</label>
                            <div class="col-md-4">
                                <label class="file-upload btn btn-primary upload-btn">
                                    Browse for file ...
                                    <input name="Licensename" placeholder="Due Date" value=""  accept="image/*" 
                                    onchange="showPreview(event)" type="file" id="profession_due_date" class="form-control-insu effective_date1">
                                </label>
                                <div class="preview" style="margin-top: 10px;">
                                    <img id="preview-images" style="max-width: 150px; display: none;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-tab-button">
                        <div class="row">
                            <div class="btn-boxs">
                                <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">

                                <a class="btn_new_cancel" data-dismiss="modal" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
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
    <div class="modal-dialog">
        <form method="post" id="addNotes" action="{{route('updatecoversationsheetedit2')}}" class="form-horizontal" enctype="multipart/form-data">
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
                <div class="modal-body" style="width:100%;">

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 ">State:</label>
                            <div class="col-md-4">
                                <select name="state" id="lice_state" class="form-control-insu" placeholder="State">
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label"> Profession :</label>
                            <div class="col-md-4">
                                <select type="text" class="form-control-insu select2" id="lice_profess" multiple name="profession[]">
                                    <option value="">Select</option>
                                    <option value="Life">Life</option>
                                    <option value="Health">Health</option>
                                    <option value="Property & Casualty">Property & Casualty</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">License # :</label>
                            <div class="col-md-4">
                                <input type="text" id="Insurance_lic" class="form-control-insu" name="license" placeholder="License">
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">Due Date :</label>
                            <div class="col-md-4">
                                <input name="duedate" placeholder="Due Date" value="" type="text" id="licen_due_date" class="form-control-insu effective_date1">
                            </div>
                        </div>
                    </div>

                    <div class="form-tab">
                        <div class="row">
                            <label class="col-md-6 control-label">Effective Date :</label>
                            <div class="col-md-4">
                                <input name="effectivedate" placeholder="effectivedate" value="" type="text" id="lices_eff_date" class="form-control-insu effective_date1">
                            </div>
                        </div>
                    </div>
                    <div class="form-tab">
                        <div class="row up-btn">
                            <label class="col-md-6 control-label">Upload License :</label>
                            <div class="col-md-4">
                                <label class="file-upload btn btn-primary upload-btn">Browse for file ...
                                    <input name="Licensename" placeholder="Due Date" value="" accept="image/*" type="file" id="Licensenames" class="form-control-insu effective_date1">
                                </label>
                                 <img src="" id="preview-imag" style="height:130px; width:120px;">
                            </div>

                        </div>
                    </div>


                    <div class="form-tab-button">
                        <div class="btn-boxs">
                            <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                            <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important;">Cancel</a>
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


$(document).ready(function() {
    $('#profession').select2({
        placeholder: "Select "
                        // Allows clearing selections
    });
});


    $(document).ready(function () {
        // Initialize Select2
        $('#lice_profess').select2({
            placeholder: "Select",
        });
    });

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
                const licensePath = 'https://domyinsurance.com/live/storage/Licensepdf/' + data['returnValue']['licensename'];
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
    $("#profession_due_dates").datepicker({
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
                    url: "{{ route('editcoversationsheet') }}",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        let rawDate = data[0]['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar
let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format
$('#con_date').val(formattedDate);


                        //$('#con_date').val(data[0]['creattiondate']);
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
                let rawDate = data['creattiondate']; // Assuming rawDate is in a format like 'Y-m-d' or similar
let formattedDate = new Date(rawDate).toLocaleDateString('en-US'); // Converts to m/d/Y format
$('#note_date').val(formattedDate);
                //$('#note_date').val(data['creattiondate']);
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
<script>
    function showPreview(event) {
        const input = event.target;
        const preview = document.getElementById('preview-images');
        
        // Check if a file is selected and ensure it's an image
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Set the preview image source and display it
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]); // Convert file to base64 string
        } else {
            // Hide the preview image if no file is selected
            preview.style.display = 'none';
        }
    }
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
</style>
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

    $('#lname1').keyup(function(e) {
        $('.purchase_estimate_date-asterisklname1').hide();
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
    $('#profession_due_date').change(function(e) {
        $('.purchase_estimate_date-asteriskprofession_due_date').hide();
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
@endsection()