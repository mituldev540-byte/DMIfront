@extends('broker-agent.brokerlayouts.app')

@section('main-content')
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
<style>

    .tess {

        text-align: right;

        position: absolute;

        font-size: 11px;

        margin: 22px 8px 0 0;

        right: 0;

        width: 100%;

    }

    .error{

        color: #fb3b37 !important;

        font-weight: 700 !important;

        text-align: left !important;

    }

    .error.form-control {

        border-color: #fb3b37;

    }

     .Req_S {

    color: red;

    }

    .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}

</style>

<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-validator/0.4.5/js/bootstrapvalidator.min.js"></script>

<!-- MAIN -->



<div class="main">


<section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('broker-agent/customeragent')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Add Member</h3>
            </div>
        </div>
    </section>
    <!-- MAIN CONTENT -->

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="">

                        <div class="">

                            <div class="wizard">

                                <div class="wizard-inner">

                                    <div class="connecting-line"></div>

                                    <!-- <ul class="nav nav-tabs nav-justified" role="tablist">

                                        <li role="basic" class="a_basic active" >

                                            <a href="#step1" class="activeli" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Basic</a>

                                        </li>

                                        <li role="security" class="a_security" >

                                            <a href="#step4" class="activeli" data-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Security</a>

                                        </li>

                                        <li role="product" class="a_product" >

                                            <a href="#step5" class="activeli" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Product</a>

                                        </li>

                                        <li role="contact" class="a_contact" >

                                            <a href="#step3" class="activeli" data-toggle="tab" aria-controls="step3" role="tab" title="Step 3">Contact</a>

                                        </li>

                                        

                                        <li role="notes" class="a_notes" >

                                            <a href="#step2" class="activeli" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">Notes</a>

                                        </li>

                                    </ul> -->

                                </div>



                                <form role="form" action="{{route('agentcustomer.store')}}" id="saveCustomerForm" method="post">

                                    {{csrf_field()}}

                                    <div class="tab-content">

                                        <input class="form-control" name="text1" id="text1" type="hidden" placeholder="Company Name">

                                        <div class="tab-pane active" role="tabpanel" id="step1">

                                            <div class="form-tab">

                                                <label class="col-md-3">Role :</label>

                                                <div class="col-md-7">

                                                    <div class="row pc-radio">
                                                        <div class="col-md-4">
                                                            <select id="businesstype" name="businesstype" class="form-control">
                                                                <option value="Personal">Personal</option>
                                                                <option value="Business" selected>Commercial</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                            <!-- <div class="form-tab">

                                                <label class="col-md-3">Position :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <select name="position" id="position" class="form-control" placeholder="State">

                                                                <option value="">Position</option>

                                                                <option value="Manager">Manager</option>

                                                                <option value="CEO">CEO</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div> -->



                                            <div class="form-tab per">

                                                <label class="col-md-3">Company Name :<span class="tess">(Legal Name)</span></label>

                                                <div class="col-md-7">

                                                    <input class="form-control" name="company_name" id="company_name" placeholder="Company Name" required>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab per">

                                                <label class="col-md-3">Business Name :<span class="tess">(DBA Name)</span></label>

                                                <div class="col-md-7">

                                                    <input class="form-control" name="business_name" id="business_name" placeholder="Business Name">

                                                </div>

                                              

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Name :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name">

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name">

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="lname" id="lname" placeholder="Last Name">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <?php $personalData = DB::table('industries_master')->get(); ?>

                                            <div class="form-tab">

                                                <label class="col-md-3">Type Of Industry :</label>

                                                <div class=" col-lg-7 col-md-8">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <select name="productname" id="productname" class="form-control" placeholder="">

                                                            
                                                            <option value="">Select</option>
                                                            @foreach($personalData as $data)
                                                            <option value="{{$data->name}}">{{$data->name}}</option>
                                                            @endforeach

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per">Business</span> Address :</label>

                                                <div class="col-md-7">

                                                    
                                                    <input class="form-control" name="address" id="address" placeholder="Address">
                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per">Business</span> Address 1 :</label>

                                                <div class="col-md-7">                    
                                                    <input class="form-control" name="address1" id="address1" placeholder="Address">
                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Country :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <select name="country" id="countries_states1" data-country="USA" class="form-control bfh-countries" placeholder="State" required>

                                                                <option value="">Country</option>

                                                                <option value="USA">USA</option>

                                                                <option value="India">India</option>

                                                            </select>

                                                        </div>

                                                        <!-- <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div> -->

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">City / State / Zip :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" name="city" id="city" class="form-control" placeholder="City" required>

                                                        </div>

                                                        <div class="col-md-4">
                                                          <?php 
                                                        $allstate=DB::table('statemaster')->where('countrycode','USA')->get();

                                                            ?>
                                                             <select id="stateold" name="state"
                                                                class="form-control  bfh-states1" data-country="countries_states1"
                                                                data-state="" >
                                                                <option value="">Select</option>
                                                                @foreach($allstate as $allstlist)
                                                                    <option value="{{$allstlist->code}}">{{$allstlist->code}}</option>
                                                                @endforeach
                                                            </select>  
                                                         <select id="state" name="state" class="form-control bfh-stateshello" data-country="countries_states1" placeholder="State" style="display:none;">
                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="zip" placeholder="Zip" id="zip" required>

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

                                                            <input type="text" class="form-control " placeholder="Telephone No" name="telephone1"  id="telephone1"  required>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <select name="telephone1type" id="telephone1type" class="form-control" placeholder=""> 
                                                            <option value="">Select</option>
                                                                <option value="Mobile" >Mobile</option>
                                                                <option value="Office">Office</option>
                                                                <option value="Store">Store</option>
                                                                <option value="Resid">Resid</option>
                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" class="form-control" placeholder="Extension" readonly name="telephone1ext" id="telephone1ext">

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

                                                            <input type="text" class="form-control " placeholder="Telephone No" name="telephone2" id="telephone2" >

                                                        </div>

                                                        <div class="col-md-4">

                                                            <select name="telephone2type" id="telephone2type" class="form-control" placeholder="">
                                                            <option value="">Select</option>
                                                                <option value="Mobile" >Mobile</option>
                                                                 <option value="Office" >Office</option>
                                                                 <option value="Store">Store</option>
                                                                <option value="Resid">Resid</option>



                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" name="telephone2ext" id="telephone2ext" class="form-control" readonly placeholder="Extension">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Fax :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control " placeholder="Fax" name="fax" id="fax"  >

                                                        </div>



                                                    </div>

                                                </div>

                                            </div>



                                            <div class="form-tab">

                                                <label class="col-md-3">Email :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-8">

                                                            <input type="text" class="form-control" placeholder="Email" name="email" id="email" required>

                                                        </div>

                                                        <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                    </div>

                                                </div>

                                            </div>



                                            



                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="step2">

                                            <div class="input-group control-group after-add-more" style="width: 100%;">

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Note :</label>

                                                    <div class="col-md-5">

                                                        <input type="text" name="addmore[]" class="form-control" placeholder="Note">

                                                    </div>

                                                    <div class="col-md-3">

                                                        <div class="input-group-btn"> 

                                                            <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i></button>

                                                        </div>

                                                    </div>



                                                </div>





                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a class="btn btn-default prev-step activeli" href="#step3" data-toggle="tab" aria-controls="a_contact" role="tab" title="Step 3">Previous</a>

                                                <li><button type="submit" class="btn btn-primary next-step">Save and continue</button></li>

                                            </ul>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step3"><br>

                                            <div class="col-md-12 col-sm-12 col-xs-12">



                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Name :</label>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-3">

                                                                <select type="text" class="form-control txtOnly" id="nametype" name="nametype">

                                                                    <option value="Mr" >Mr.</option>

                                                                    <option value="Mrs">Mrs.</option>

                                                                    <option value="Miss">Miss.</option>

                                                                </select>			

                                                            </div>



                                                            <div class="col-md-4">

                                                                <input type="text" class="form-control textonly" id="firstname" name="firstname" placeholder="First">				

                                                            </div>



                                                            <div class="col-md-1"><div class="row">

                                                                    <input type="text" class="form-control textonly" id="middlename" name="middlename" maxlength="1" placeholder="M">				

                                                                </div>

                                                            </div>

                                                            <div class="">

                                                                <div class="col-md-4">

                                                                    <input type="text" class="form-control textonly" id="lastname" name="lastname" placeholder="Last">				

                                                                </div>

                                                            </div>  

                                                        </div>

                                                    </div> 

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 1 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="con_address1" name="con_address1"  placeholder="Address 1">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 2 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="con_address2" name="con_address2" placeholder="Address 2">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">City / State / Zip :</label>

                                                    <div class="col-md-2">

                                                        <input name="city_1" value="" type="text" id="city_1" class="textonly form-control">

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-2">

                                                            <select name="state_1" id="stateId1" class="form-control">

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

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-2">

                                                            <input name="zip_1" value="" type="text" id="zip_1" class="form-control zip">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone No. 1:</label>

                                                    <div class="col-md-2">

                                                        <input name="mobile_1" placeholder="(999) 999-9999" value="" type="tel" id="mobile_1" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="mobiletype_1" id="mobiletype_1" class="form-control">

                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control" id="ext2_1" name="ext2_1" readonly  placeholder="Ext" type="text">

                                                    </div>

                                                </div>





                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone No. 2:</label>

                                                    <div class="col-md-2">

                                                        <input name="mobile_2" placeholder="(999) 999-9999" value="" type="tel" id="mobile_2" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="mobiletype_2" id="mobiletype_2" class="form-control">

                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" readonly id="ext2_2"  name="ext2_2" value="" placeholder="Ext" type="text">

                                                    </div>

                                                </div>

                                                <div class="form-tab" style="margin-bottom:0px;">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="faxbli1" onclick="faxbli(this.form)"> Same As Above Business Fax</label>

                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Fax No. :</label>

                                                    <div class="col-md-4">



                                                        <input name="contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">



                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="emailbli1" onclick="emailbli(this.form)"> Same As Above Email</label>

                                                    </div>



                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Email :</label>

                                                    <div class="col-md-4">

                                                        <input type="text" class="form-control" id="email_1" name="email_1" value="">	

                                                    </div>            

                                                </div>



                                            </div>







                                            <ul class="list-inline pull-right">

                                                <a href="#step5" data-toggle="tab" aria-controls="a_product" role="tab" title="Step 5" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step2" data-toggle="tab" aria-controls="a_notes" role="tab" title="Step 2" class="btn btn-info prev-step activeli">Next</a>

                                            </ul>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step4">

                                            <div class="row"><br>

                                                <div class="col-md-7 col-sm-7 col-xs-12">

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Username :</label>

                                                        <div class="col-md-8">



                                                            <input type="text" readonly="" class="form-control" id="" value="" name="">



                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 1 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question1" id="question1" class="form-control" name="question1">

                                                                <option value="What is the name of your favorite pet?">What is the name of your favorite pet?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 2 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question2" id="question2" class="form-control" name="question2">

                                                                <option value="What is your favorite movie?">What is your favorite movie?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 3 :</label>

                                                        <div class="col-md-8">

                                                            <select name="question3" id="question3" class="form-control" name="question3">

                                                                <option value="In what year was your father born?">In what year was your father born?</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-5 col-sm-5 col-xs-12">

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Reset Days:</label>

                                                        <div class="col-md-4">



                                                            <select name="resetdays" id="resetdays" class="form-control" style="pointer-events:none;">

                                                                <option value="">---Select---</option>

                                                                <option value="30">30</option>

                                                                <option value="45">45</option>

                                                                <option value="90">90</option>

                                                                <option value="120">120</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">  <input name="resetdate" value="" type="text" id="reset_date" class="form-control" readonly=""></div>

                                                    </div>



                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 1:</label>

                                                        <div class="col-md-8">

                                                            <input readonly="" name="answer1" type="text" id="answer1" class="form-control">

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 2:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer2" readonly="" type="text" id="answer2" class="form-control">

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 3:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer3" readonly="" value="" type="text" id="answer3" class="form-control">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a href="#step1" data-toggle="tab" aria-controls="a_basic" role="tab" title="Step 1" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step5" data-toggle="tab" aria-controls="a_product" role="tab" title="Step 5" class="btn btn-info prev-step activeli">Next</a>

                                                

                                            </ul>

                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="step5">

                                            <div class="row"><br>

                                                <ul class="nav nav-tabs nav-justified" role="tablist">

                                                    <li role="personal" class=" active" >

                                                        <a href="#step111"  data-toggle="tab" aria-controls="step111" role="tab" title="Step 111">Personal</a>

                                                    </li>

                                                    <li role="commercial" class="" >

                                                        <a href="#step211"  data-toggle="tab" aria-controls="step211" role="tab" title="Step 211">Commercial</a>

                                                    </li>

                                                    <li role="life" class="" >

                                                        <a href="#step311" data-toggle="tab" aria-controls="step311" role="tab" title="Step 311">Life</a>

                                                    </li>

                                                    <li role="health" class="" >

                                                        <a href="#step411" data-toggle="tab" aria-controls="step411" role="tab" title="Step 411">Health</a>

                                                    </li>

                                                    

                                                    <li role="bond" class="" >

                                                        <a href="#step511" data-toggle="tab" aria-controls="step511" role="tab" title="Step 511">Bond</a>

                                                    </li>

                                                    <li role="other" class="" >

                                                        <a href="#step611" data-toggle="tab" aria-controls="step611" role="tab" title="Step 611">Other</a>

                                                    </li>

                                                </ul>

                                                

                                            </div>

                                            <ul class="list-inline pull-right">

                                                <a href="#step4" data-toggle="tab" aria-controls="a_security" role="tab" title="Step 4" class="btn btn-default prev-step activeli">Previous</a>

                                                <a href="#step3" data-toggle="tab" aria-controls="a_contact" role="tab" title="Step 3" class="btn btn-info prev-step activeli">Next</a>

                                                

                                            </ul>

                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="complete">

                                            <h3>Complete</h3>

                                            <p>You have successfully completed all steps.</p>

                                        </div>



                                        <div class="clearfix"></div>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-box">
                        <ul>
                            <li><input class="btn_new_save"  type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                            <li><a href='{{url('/broker-agent/customeragent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- <div class="form-tab">

                <div class="col-md-7 col-md-offset-3">

                    <div class="row">

                        <div class="col-md-3" style="margin-left:17% !important">

                            <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>

                        </div>

                        <div class="col-md-5" style="margin-left: -9% !important;">

                            <a href='{{url('/broker-agent/customeragent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>

                        </div>

                    </div>

                </div> -->

                </div>
                
        <!-- </div> -->

    </div>

</div>

<!-- Copy Fields -->



<div class="copy hide">



    <div class="control-group input-group" style="margin-top:10px;width:100%">



        <div class="form-tab">

            <label class="control-label col-md-3">Note :</label>

            <div class="col-md-5">

                <input type="text" name="addmore[]" class="form-control" placeholder="Note">

            </div>

            <div class="col-md-3">

                <div class="input-group-btn"> 



                    <button class="btn btn-danger remove" type="button"><i class="glyphicon glyphicon-remove"></i></button>



                </div>

            </div>



        </div>





    </div>



</div>



<script type="text/javascript">

   function faxbli(f) { //alert(f.faxbli1.checked);

                if (f.faxbli1.checked == true) { //alert(f.fax.value);

                    $('#contact_fax_1').val(f.fax.value);

                    $('#contact_fax_1').attr('readonly', 'readonly');

                } else {

                    $('#contact_fax_1').val('');

                    $('#contact_fax_1').removeAttr('readonly');

                }

            }

            function emailbli(f) { //alert();

                if (f.emailbli1.checked == true) {//alert();

                    $('#email_1').val(f.email.value);

                    $('#email_1').attr('readonly', 'readonly');

                } else {

                    $('#email_1').val('');

                    $('#email_1').removeAttr('readonly');

                }

            }

            

$("#mobile_1").mask("(999) 999-9999");

$("#mobile_2").mask("(999) 999-9999");

    $("#ext2_1").mask("99999");

    $("#ext2_2").mask("99999");

    $("#zip_1").mask("99999");

    

$('#zip').mask("99999");

            

            

              $('#telephone1').mask("(999) 999-9999");

              $('#telephone1').attr("placeholder", "(000) 000-0000");

            

              $('#telephone2').mask("(999) 999-9999");

              $('#telephone2').attr("placeholder", "(000) 000-0000");

            

              $('#fax').mask("(999) 999 -9999");

              $('#fax').attr("placeholder", "(000) 000-0000");

      $("#countries_states1").change(function()

                               {

            var id=$(this).val();

              if(id=='USA')

            {

                  $('#zip').mask("99999");

            

              //$('#zipcodes').mask("99999");

              $('#telephone1').mask("(999) 999-9999");

              $('#telephone1').attr("placeholder", "(000) 000-0000");

            

              $('#telephone2').mask("(999) 999-9999");

              $('#telephone2').attr("placeholder", "(000) 000-0000");

            

              $('#fax').mask("(999) 999 -9999");

              $('#fax').attr("placeholder", "(000) 000-0000");

            

             }

            else

            {

                      $('#zip').mask("999999");

            

              $('#zipcodes').mask("999999");

              $('#telephone1').mask("99999 99999");

              $('#telephone1').attr("placeholder", "00000 00000");

              $('#telephone2').mask("99999 99999");

              $('#telephone2').attr("placeholder", "00000 00000");

                

              $('#fax').mask("99999 99999");

              $('#fax').attr("placeholder", "00000 00000");

                

            }

                               });

$('.activeli').on('click', function() {

    //alert($(this).attr('aria-controls'));

    if ($('#saveCustomerForm').valid()) {

        var step = $(this).attr('aria-controls');

    $('.nav-tabs li.active').removeClass('active');

    $('.'+step).addClass('active');

    }

    else

    {

        return false;

    }

    

});



        $(document).ready(function () {

            



            $('#saveCustomerForm').validate({// initialize the plugin

                rules: {

                    company_name: {

                        required: true,

                    },

                   

                    fname: {

                        required: true,

                    },

                    

                    lname: {

                        required: true,

                    },

                    address: {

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

                        // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                    },

                    telephone2: {

                        // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                    },

                    fax: {

                        // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                    },

                    email: {

                        required: true,

                        email: true,

                        remote: function () {

                            var email = $('#email').val();

                            if (email != '') {

                                $.ajaxSetup({

                                    headers: {

                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                    }

                                });

                                $.ajax({

                                    type: "POST",

                                    url: "{{route('customer.emailValidation')}}",

                                    data: {

                                        email: email,

                                    },

                                    dataType: "json",

                                    success: function (result, status, xhr) {

                                        if (result['email'] === email) {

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

                    company_name: {

                        required: "The Company Name field is required.",

                    },

                   

                    fname: {

                        required: "The fname field is required.",

                    },

                    lname: {

                        required: "The lname field is required.",

                    },

                    address: {

                        required: "The address field is required.",

                    },

                    city: {

                        required: "The city field is required.",

                    },

                    state: {

                        required: "The state field is required.",

                    },

                    zip: {

                        required: "The zip field is required.",

                    },

                    telephone1: {

                        required: "The telephone1 field is required.",

                        // pattern: "Please enter numbers only",

                    },

                    telephone2: {

                        pattern: "Please enter numbers only",

                    },

                    fax: {

                        pattern: "Please enter numbers only",

                    },

                    email: {

                        required: "The email field is required.",

                    },

                    mobile_1: {

                        pattern: "Please enter numbers only",

                    },

                },

                errorElement: "em",

                   errorPlacement: function (error, element) {

                        // Add the `help-block` class to the error element

                        error.addClass("help-block");

                        // Add `has-feedback` class to the parent div.form-group

                        // in order to add icons to inputs

                        element.parents(".form-group").addClass("has-feedback");

                        if (element.prop("type") === "checkbox") {

                            error.insertAfter(element.parent("label"));

                        } else {

                            error.insertAfter(element);

                        }

                        // Add the span element, if doesn't exists, and apply the icon classes to it.

                        if (!element.next("span")[0]) {

                            $("<span class='glyphicon glyphicon-remove form-control-feedback'></span>").insertAfter(element);

                        }

                        $(element).parent().parent().find('.Req_S').show();

                    },

                    // success: function (label, element) {

                    //     // Add the span element, if doesn't exists, and apply the icon classes to it.

                    //     if (!$(element).next("span")[0]) {

                    //         $("<span class='glyphicon glyphicon-ok form-control-feedback'></span>").insertAfter($(element));

                    //     }

                    // },

                    highlight: function (element, errorClass, validClass) {

                        $(element).closest('.form-group, .has-feedback').removeClass('has-success').addClass('has-error')

                        $(element).next("span").addClass("glyphicon-remove").removeClass("glyphicon-ok");

                        $('.previous2').css({"display": "none"});

                    },

                                                                    unhighlight: function (element, errorClass, validClass) {

                        $(element).closest('.form-group, .has-feedback').removeClass('has-error').addClass('has-success');

                        $(element).next("span").addClass("glyphicon-ok").removeClass("glyphicon-remove");

                      

                        var company_name = $('#company_name').val();

                        var business_name = $('#business_name').val();



                        var fname = $('#fname').val();

                        var lname = $('#lname').val();

                        var address = $('#address').val();

                        var city = $('#city').val();



                        var state = $('#stateId').val();

                        var zip = $('#zip').val();

                        var telephone1 = $('#telephone1').val();

                        var email = $('#email').val();



                        

                            if (company_name != '' && business_name != '' && fname != '' && lname != ''

                                && address != '' && city != '' && state != '' && zip != '' && telephone1 != '' && email != '') 

                                {

                                $('.activeli').css({"display": "block"});

                        

                    



                }



            }

    });



    $('input').on('keyup',function() {

      var input = $(this).val();

      var name = $(this).attr('name');

      // alert(name);

      if(input)

      {

         if(name == 'city' || name == 'state' || name == 'zip')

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

         else if(name == 'telephone1')

         {

            var telephone1 = $('#telephone1').val();

            var telephone_type1 = $('#telephone_type1').val();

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

               $(this).parent().parent().find('.Req_S').hide();

           }

           else

            {

               $(this).parent().parent().find('.Req_S').show();

            }

         }

         else

         {

            $(this).parent().parent().find('.Req_S').hide();

         }

      }

      else

      {

         if(name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1' || name == 'fname' || name == 'lname')

         {

            $(this).parent().parent().find('.Req_S').show();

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

   $('#telephone1').on('change',function() {

      var telephone1 = $('#telephone1').val();

      var telephone_type1 = $('#telephone_type1').val();

      if(telephone1 !== '' && telephone_type1 !== '')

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

               $(this).parent().parent().find('.Req_S').hide();

            }

            else

            {

               $(this).parent().parent().find('.Req_S').show();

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

                  $(this).parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().find('.Req_S').show();

               }

            }

            else

            {

               if(telephone1 !== '' && telephone_type1 !== '')

               {

                  $(this).parent().parent().find('.Req_S').hide();

               }

               else

               {

                  $(this).parent().parent().find('.Req_S').show();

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

            $(this).parent().parent().find('.Req_S').show();

         }

         else

         {

            $(this).parent().parent().find('.Req_S').show();

         }

      }

   });

    $(".add-more").click(function () {



        var html = $(".copy").html();



        $(".after-add-more").after(html);



    });





    $("body").on("click", ".remove", function () {



        $(this).parents(".control-group").remove();



    });





});





</script>    





<script>

    var dat2 = $('#telephone1ext').val();

    $('#telephone1type').on('change', function () {

        if (this.value == 'Office')

        {

            document.getElementById('telephone1ext').removeAttribute('readonly');

            $('#telephone1ext').val();

        } else

        {

            document.getElementById('telephone1ext').readOnly = true;

            $('#telephone1ext').val('');

        }

    })

</script>

<script>

    var dat2 = $('#telephone2ext').val();

    $('#telephone2type').on('change', function () {

        if (this.value == 'Office')

        {

            document.getElementById('telephone2ext').removeAttribute('readonly');

            $('#telephone2ext').val();

        } else

        {

            document.getElementById('telephone2ext').readOnly = true;

            $('#telephone2ext').val('');

        }

    })



    $("#zip").mask("99999");



</script>







<script>

    var dat2 = $('#ext2_1').val();

    $('#mobiletype_1').on('change', function () {

        if (this.value == 'Office')

        {

            document.getElementById('ext2_1').removeAttribute('readonly');

            $('#ext2_1').val();

        } else

        {

            document.getElementById('ext2_1').readOnly = true;

            $('#ext2_1').val('');

        }

    })

</script>

<script>

    var dat2 = $('#ext2_2').val();

    $('#mobiletype_2').on('change', function () {

        if (this.value == 'Office')

        {

            document.getElementById('ext2_2').removeAttribute('readonly');

            $('#ext2_2').val();

        } else

        {

            document.getElementById('ext2_2').readOnly = true;

            $('#ext2_2').val('');

        }

    });



    $("#ext2_2").mask("99999");

    $("#ext2_1").mask("99999");

    $("#zip").mask("99999");



    // $("input[name='telephone1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='telephone2']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='fax']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='mobile_1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='mobile_2']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });

    // $("input[name='contact_fax_1']").keyup(function () {

    //     $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

    // });





</script>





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

     Modal content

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



<script>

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

            var vf = $('#text1').val();//alert(vf);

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

        var tabLink = $link.attr('href');//alert(tabLink);

        $('#alerts').modal('hide');

        $('#myTab a[href="' + href + '"]').tab('show');



    });

</script>



<script>

    $(function () {

        $('.primary1').click(function () {  //alert(newopt);

            $.ajax({

                type: "post",

                url: "{{route('customer.store')}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function (data) {

                    $('#alerts').modal('hide');

                    $('#alertss').modal('show');

                    var vf = $('#text1').val('');

                    // $("#adminform").load(" #adminform > *");

                },

                error: function (data) {

                    $('#alerts').modal('hide');

                    $('#alertss1').modal('show');

                }

            });



//$('#myModal2').modal('hide');

        });

    });

</script>

<script type="text/javascript">

    $(document).ready(function () {

        $("#button").click(function () {

            location.reload(true);

        });

    });

</script>



<script>

    /*$('input[type=radio][name=businesstype]').change(function () {

        if (this.value == 'Personal') {

            $('.per').hide();

            $('.per1').show();

            $('#company_name').removeAttr('required');

            $('#business_name').removeAttr('required');

        } else if (this.value == 'Business') {

            $('.per1').hide();

            $('.per').show();

             $('#company_name').addAttr('required');

             $('#business_name').addAttr('required');

        }

    });*/

   
    $('#businesstype').change(function() {
        if (this.value == 'Personal') {
            $('.per').hide();
            $('.per1').show();
            $('#company_name').removeAttr('required');
            $('#business_name').removeAttr('required');
        } else if (this.value == 'Business') {
            $('.per1').hide();
            $('.per').show();
            $('#company_name').attr('required', 'required');
            $('#business_name').attr('required', 'required');
        }
    });

</script>

<script type="text/javascript">

    function isNumberKey(evt) {

        var charCode = (evt.which) ? evt.which : event.keyCode

        if (charCode > 31 && (charCode < 48 || charCode > 57))

            return false;

        return true;

    }
$('#countries_states1').on('change',function() {
        var countcode=$('#countries_states1').find(":selected").text();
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
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
/*$(document).ready(function() {
    // Your code goes here
    const businessTypeRadios = $("input[name='businesstype']");

    businessTypeRadios.on('change', function() {
        if ($(this).is(':checked')) {
            const selectedValue = $(this).val();
            
            var url = '{!! URL::to('get-agepersonal-data') !!}?selectedValue=' + encodeURIComponent(selectedValue);

                $.get(url, function(data) {

                    console.log(data);
                    $('#productname').empty(); 
                    $('#productname').append('<option value="">Select</option>');

                    // Check if the response contains data and display product names
                    if (data.data.length > 0) {
                        $.each(data.data, function(index, item) {
                            // Use the correct field name based on the available property in the response
                            var displayName = item.productname || item.name; // Check for 'productname' first, fallback to 'name'
                            $('#productname').append('<option value="' + displayName + '">' + displayName + '</option>');
                        });
                    }
                }).fail(function(xhr, status, error) {
                console.error('Error fetching data:', error);
                                    
                });
        }
    });

    
});*/

$(document).ready(function() {
    // Reference the dropdown
    const businessTypeSelect = $("#businesstype");

    // Listen to the change event
    businessTypeSelect.on('change', function() {
        const selectedValue = $(this).val();

        // Build the URL with the selected value
        const url = '{!! URL::to('get-agepersonal-data') !!}?selectedValue=' + encodeURIComponent(selectedValue);

        // Send AJAX GET request
        $.get(url, function(data) {
            console.log(data); // Log response for debugging

            // Clear the product dropdown and add a default option
            $('#productname').empty();
            $('#productname').append('<option value="">Select</option>');

            // Populate the dropdown if data is returned
            if (data.data && data.data.length > 0) {
                $.each(data.data, function(index, item) {
                    // Use 'productname' if available, fallback to 'name'
                    const displayName = item.productname || item.name;
                    $('#productname').append('<option value="' + displayName + '">' + displayName + '</option>');
                });
            } else {
                console.warn('No data returned from the server');
            }
        }).fail(function(xhr, status, error) {
            console.error('Error fetching data:', error);
            alert('Failed to fetch product names. Please try again.');
        });
    });

    // Trigger the change event on page load to initialize data for the default selected value
    businessTypeSelect.trigger('change');
});

</script>
@endsection()



