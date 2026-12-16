@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
      .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}

    .has-error .form-control {
        border-color: #fb3b37;
    }
    .has-error .help-block {
       color: #fb3b37;
    }
    .error{
        color: #fb3b37 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }
    .error.form-control {
        border-color: #fb3b37;
    }
    .Req_S{
        color:red;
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
        padding-right: 15px;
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
      <div class="main">
         <!-- MAIN CONTENT -->

         <section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('/broker-agent/Agencyagent')}}"><h3 style="color: #6c757d !important; margin:0;margin-left: 18px;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;margin-right: 18px;">Add New Agent / Agency</h3>
            </div>
        </div>
    </section>
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                  <div class="panel-body">
                     <div class="">
                        <form method="post" class="" id="saveAgent" action="{{route('agencyagentstore')}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                              
                              
                                 <div class="form-tab {{ $errors->has('agent_id') ? ' has-error' : '' }}">
                                 <label class="col-md-3" style="padding-top: 11px !important;">User Type : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <label class="fancy-radio">
                                             <input  value="Agent" checked id="type" name="type" type="radio" >
                                             <span><i></i>Agent</span>
                                          </label>
                                       </div>
                                       <div class="col-md-4">
                                          <label class="fancy-radio">
                                             <input value="Employee" id="type" name="type" type="radio">
                                             <span><i></i>Employee</span>
                                          </label>
                                       </div>
                                       <div class="col-md-4">
                                          <label class="fancy-radio">
                                             <input value="User" id="type" name="type" type="radio">
                                             <span><i></i>User</span>
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>                              
                              <div class="form-tab agent_fields">
                                 <label class="col-md-3">Name :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-2">
													   
														<select name="typename" id="typename" class="form-control">
																<option value="mr">Mr.</option>
																<option value="mrs">Mrs.</option>
																<option value="miss">Miss.</option>
															</select>
											
													</div>
                                       <div class="col-md-4 {{ $errors->has('fname') ? ' has-error' : '' }}">
                                          <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name">
                                          @if ($errors->has('fname'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fname') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-2 ">
                                          <input type="text" name="mname" id="mname" class="form-control" placeholder="M" maxlength="1">
                                         
                                       </div>
                                       <div class="col-md-4 {{ $errors->has('lname') ? ' has-error' : '' }}">
                                          <input type="text" name="lname" id="lname" class="form-control" placeholder="Last Name">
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

                              <div class="form-tab agency_fields {{ $errors->has('company_name') ? ' has-error' : '' }}" style="display:none">
                                 <label class="col-md-3">Company Name : <small>(Legal Name)</small></label>
                                 <div class="col-md-7">
                                    <input type="text" class="form-control" name="company_name" placeholder="Company Name">
                                    @if ($errors->has('company_name'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('company_name') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>

                              <div class="form-tab agency_fields {{ $errors->has('agency_name') ? ' has-error' : '' }}" style="display:none">
                                 <label class="col-md-3">Business Name :<small>(DBA)</small></label>
                                 <div class="col-md-7">
                                    <input type="text"  class="form-control" name="agency_name" placeholder="Business Name" >
                                    @if ($errors->has('agency_name'))
                                    <span class="help-block">
                                       <strong>{{ $errors->first('agency_name') }}</strong>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('address1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Address 1 :</label>
                                 <div class="col-md-7">
                                    <input type="text" id="address1" name="address1" placeholder="Address 1" class="form-control">
                                     @if ($errors->has('address1'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address1') }}</strong>
                                       </span>
                                       @endif
                                    <!--<textarea class="form-control" rows="1" id="address1" name="address1" placeholder="Address 1"></textarea>-->
                                      
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Address 2 : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <input type="text" class="form-control" id="address2" name="address2" placeholder="Address 2">
                                    @if ($errors->has('address2'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('address2') }}</strong>
                                       </span>
                                       @endif
                                   <!-- <textarea class="form-control" rows="1" id="address2" name="address2" placeholder="Address 2"></textarea>-->
                                       
                                 </div>
                              </div>
                              <div class="form-tab">
                                 <label class="col-md-3">Country :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                    <div class="col-md-4">

                                       <select name="country" id="countries_states1" data-country="USA" class="form-control bfh-countries123" placeholder="State" required>

                                          <option value="">Select</option>

                                          <option value="USA">USA</option>

                                          <!--<option value="India">India</option>-->

                                       </select>

                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="form-tab">
                                 <label class="col-md-3">City / State / Zip :</label>
                                 <div class="col-md-7">
                                    <div class="row"> 
                                       <div class="col-md-4">
                                          <input type="text" name="city" id="city" class="form-control" placeholder="City" >
                                          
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
                              
                              
                              
                              <div class="form-tab {{ $errors->has('telephone1') ? ' has-error' : '' }} {{ $errors->has('telephone_type1') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone  1 :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" data-country="countries_states1" name="telephone1" id="telephone1" placeholder="Telephone No" onkeypress="return isNumberKey(event)">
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
                                                <option value='Home'>Home</option>
                                                <option value='Work'>Work</option>
                                                <option value='Office'>Office</option>
                                                <option value='Other'>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type1'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type1') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" onkeypress="return isNumberKey(event)" class="form-control" id="ext1" readOnly  name='ext1' placeholder="Extension" maxlength="5" >
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('telephone2') ? ' has-error' : '' }} {{ $errors->has('telephone_type2') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Telephone 2 : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" onkeypress="return isNumberKey(event)" data-country="countries_states1" name="telephone2" id="telephone2" placeholder="Telephone No" >
                                          @if ($errors->has('telephone2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <select name="telephone_type2" id="telephone_type2" class="form-control" placeholder="">
                                                <option value="">Select</option>
                                                 <option value='Mobile'>Mobile</option>
                                                <option value='Home'>Home</option>
                                                <option value='Work'>Work</option>
                                                <option value='Office'>Office</option>
                                                <option value='Other'>Other</option>
                                          </select>
                                          @if ($errors->has('telephone_type2'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('telephone_type2') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                       <div class="col-md-4">
                                          <input type="text" onkeypress="return isNumberKey(event)" class="form-control" id="ext2" readOnly  name='ext2' placeholder="Extension" maxlength="5">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                                  <div class="form-tab {{ $errors->has('fax') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Fax : <span class="star-required">&nbsp;&nbsp;</span></label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <input type="text" class="form-control" data-country="countries_states1" name="fax" id="fax" placeholder="fax" onkeypress="return isNumberKey(event)">
                                          @if ($errors->has('fax'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('fax') }}</strong>
                                          </span>
                                          @endif
                                       </div>
                                      
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('email') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Email :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="text" class="form-control" id="" name="email" placeholder="Email" >
                                          @if ($errors->has('email'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('email') }}</strong>
                                          </span>
                                          @endif
                                          <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>
                                       </div>
                                       <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>
                                    </div>
                                 </div>
                              </div>
                              
                             <div class="form-tab">
                                	<div class="col-md-7 col-md-offset-3">
                                		<div class="row">
                                			<div class="col-md-3" style="margin-left: 17% !important;">
                                				<button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                                			</div>
                                			<div class="col-md-5" style="margin-left: -10% !important;">
                                				<a href='{{url('/Ganesh-Admin/agent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>
                                			</div>
                                		</div>
                                	</div>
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
      </div>


<script type="text/javascript">
function checkemail1()
{
 var email=document.getElementById("email").value;
   //alert(client_id);
 if(email)
 {
  $.ajax({
  type: 'get',
  url: '{!!URL::to('/getemail')!!}',
  data: {
   email:email,
  },
  success: function (response) {
   $( '#email_status1').html(response);
   if(response=="OK")   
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
  $( '#email_status1' ).html("");
  return false;
 }
}

function checkall1()
{
 var emailhtml=document.getElementById("email_status1").innerHTML;

 if((emailhtml)=="OK")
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
   $('#agent_id').mask('DMI-AG-9999');
   $("#telephone1").mask("(999) 999-9999");
   $("#telephone2").mask("(999) 999-9999");
   $("#fax").mask("(999) 999-9999");
   $(".ext").mask("99999");
   $("#zip").mask("99999");
   $("#mobile_no").mask("(999) 999-9999");
</script>


<script>
var dat2 = $('#ext1').val();
$('#telephone_type1').on('change', function() {
if(this.value=='Mobile')
{
   document.getElementById('ext1').readOnly =true;
  $('#ext1').val('');

}
else
{
document.getElementById('ext1').removeAttribute('readonly');
$('#ext1').val();
}
})
</script>
<script>
var dat2 = $('#ext2').val();
$('#telephone_type2').on('change', function() {
if(this.value=='Mobile')
{
document.getElementById('ext2').readOnly =true;
  $('#ext2').val('');

}
else
{
document.getElementById('ext2').removeAttribute('readonly');
$('#ext2').val();
}
})
</script>
      

<script>
function show1(){ 
   //document.getElementById('div1').style.display ='none';
   //document.getElementById('div2').style.display ='block';
   $('#agent_id').mask('DMI-AGC-9999');
   $('#agent_id').val('DMI-AGC-');
   $('#agent_id').attr('placeholder','DMI-AGC-0000');
   $('.agency_fields').show();
   $('.agent_fields').hide();
   $('.showagencyname').hide();
   $('.showandhidetypeofagent').hide();
}

function show2(){
 // document.getElementById('div1').style.display = 'block';
 // document.getElementById('div2').style.display ='none';
  $('#agent_id').mask('DMI-AG-9999');
  $('#agent_id').val('DMI-AGC-');
  $('.agency_fields').hide();
  $('.agent_fields').show();
  $('#agent_id').attr('placeholder','DMI-AG-0000');
  //$('.showagencyname').show();
   $('.showandhidetypeofagent').show();
}
function showagent2(){
   $('.showagencyname').show();
}
function showagent1(){
   $('.showagencyname').hide();
}
</script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>
<script type="text/javascript">

$(document).ready(function()
{
    //$('#countries_states1').val('USA');
    //$('#countries_states1').trigger('change');
     $('#saveAgent').validate({ // initialize the plugin
        rules: {
           
            fname: {
                required: true,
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
//                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,
            },
         
           
        },
        messages: {
            
            fname:{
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
         if(name == 'city' || name == 'state' || name == 'zip' || name == 'telephone1' || name == 'telephone_type1' || name == 'fname' || name == 'lname')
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
   $('#telephone1').on('change',function() {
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
    
//    $(".telephone1").keyup(function(){
//        var text = $("#telephone1").val();
//        if(!$.isNumeric(text)){
//            $('.telError').text('Please enter numbers only.').show();  
//            $(':button[type="submit"]').prop('disabled', true);
//         }else{
//            $('.telError').text('').hide();  
//            $(':button[type="submit"]').prop('disabled', false);
//        }
//    });
   	$(document).on('change','.countryId', function()
   	{
       var id = $(this).val();
       if(id=='USA')
       {
            $(".phone").mask("(999)-999-9999");
       
            $("#telephone1").mask("(999)-999-9999");
            $("#telephone2").mask("(999)-999-9999");
       
            $("#fax").mask("(999)-999-9999");
            $("#zip").mask("99999");
         
       }
       else if(id=='IND')
       {
            $("#telephone1").mask("99999 99999");
            $("#telephone2").mask("99999 99999");
       
            $("#fax").mask("99999 99999");
            $("#zip").mask("999999");
       }

       
       
   });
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
@endsection()

