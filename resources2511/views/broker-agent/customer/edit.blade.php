@extends('broker-agent.brokerlayouts.app')

@section('main-content')


<style>
    .btn {
        margin-right: 0px;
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
    .nav-tabs.nav-justified > li {
        width: 16.6666% !important;
    }
</style>
<style>

    .form-control:active,.form-control:focus,.form-control:focus:active {background-color:rgb(255,250,205) !important;}

 .Req_S {

    color: red;

    display:none;

}

#myModalcustomershseetAdd .row,
#myModalcustomershseetedit .row {
    margin: 0;
}

.tess {

        text-align: right;

        position: absolute;

        font-size: 11px;

        margin: 22px 8px 0 0;

        right: 0;

        width: 100%;

    }

    .toggle-password {

            position: absolute;

            right: 23px;

            top: 10px;

        }

    .new_company_name{

        background:#fff;

    }

    .Red {

            background-color: red;

        }



        .Green {

            background-color: green !important;

        }



    .error{color:red !important;}

    .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.btn-view-edit,.btn-delete {

    background: transparent;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}
/* .nav-tabs.nav-justified>li {
    width: 20% !important;
} */

</style>

<!-- MAIN -->
 <?php 

$getprodumember=Db::table('producttypeInsurance')->where('memberid',$customer->id)->get()->toArray();
$notdisplaydata=array();
foreach ($getprodumember as $key => $value) {
    $notdisplaydata[]=$value->name;
}

?>


<div class="main">
<section class="content-header">

    <div class="col-md-12">

        <div class="row">

            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <a href='{{url('/Ganesh-Admin/customer')}}' ><p style="color: black;"> <lable> Member ID :</lable> {{$customer->filename}} </p></a>
                   
                </div>

            </div>

            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p style="color: black;"> <lable> Name :</lable> {{$customer->fname}} {{$customer->lname}}</p> 

                </div>

            </div>

            <div class="col-md-4">

                <div class="new_company_name" style="background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;border-radius: 10px!important;">

                    <p style="color: black;">  <lable> Type :</lable> {{$customer->type}}</p>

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

                    <div class="">

                        <div class="">

                            <div class="wizard">

                                <div class="wizard-inner">

                                    <div class="connecting-line"></div>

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

                                    <ul class="nav nav-tabs nav-justified" role="tablist" style="display: flex;justify-content: space-between;flex-wrap: wrap;">

                                        <li role="presentation" class="{{ $activeClasses[1] }}" >

                                            <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Basic Info</a>

                                        </li>
                                          <li role="presentation" class="{{$active3}}">

                                            <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab" title="Step 3">Contact</a>

                                        </li>
                                        <li role="presentation" class="{{ $activeClasses[4] }}">

                                            <a href="#step4" data-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Security</a>

                                        </li>
                                        <li role="presentation" class="{{ $activeClasses[2] }}">

                                            <a href="#step2" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">Dues</a>

                                        </li>
                                      
                                        <li role="presentation" class="{{$active9}}">

                                            <a href="#step9" data-toggle="tab" aria-controls="complete" role="tab" title="Complete">Other</a>

                                        </li>
                                        <li role="presentation" class="{{$active5}}">

                                     <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Product</a>

                                        </li>
                                        <?php 
                                        $menuarray=array();
                                        foreach ($getprodumember as $key => $value) {
                                            $menuarray[]=$value->name;
                                        }
                                        ?>
                                        <?php 
                                        if($customer->businesstype=="Business")
                                        {
                                            ?>
                                            <li role="presentation"  class="{{$active6}}">
                                           <?php if(in_array('Business Line',$menuarray))
                                            {
                                            ?>
                                          <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab" title="Step 6">Business Line</a>
                                      <?php } ?>
                                            </li>
                                        <?php 
                                    }elseif ($customer->businesstype=="Personal")
                                    {
                                      
                                        ?>
                                            <li role="presentation" class="{{$active6}}" >
                                              <?php  
                                            if(in_array('Personal Line',$menuarray))
                                            {
                                            ?>       
                                          <a href="#step6" data-toggle="tab" aria-controls="step6" role="tab" title="Step 6">Personal Line</a>
                                           <?php   }
                                           ?>
                                       
                                            </li>
                                        <?php } ?>
                                      
                                       <li role="presentation" class="{{$active7}}" >
                                           <?php if(in_array('Life / Health',$menuarray))
                                            {
                                            ?>
                                        <a href="#step7" data-toggle="tab" aria-controls="step7" role="tab" title="Step 7">Life / Health</a>
                                          <?php } ?>
                                        </li>
                                  
                                     
                                        <li role="presentation" class="{{$active8}}" >
                                            <?php if(in_array('Annuity',$menuarray))
                                            {
                                            ?>
                                        <a href="#step8" data-toggle="tab" aria-controls="step8" role="tab" title="Step 8">Annuity</a>
                                       <?php } ?>
                                        </li>
                                     
                                    
                                         <li role="presentation" class="{{$active10}}" >
                                         <?php if(in_array('Bond',$menuarray))
                                            {
                                            ?>
                                        <a href="#step10" data-toggle="tab" aria-controls="step10" role="tab" title="Step 9">Bond</a>
                                        <?php } ?>
                                        </li>
                                    
                                   
                                    </ul>

                                </div>



                                <form role="form" action="{{route('agentcustomerupdate',$customer->id)}}" method="post" id="editCustomerForm">

                                    {{csrf_field()}} {{method_field('POST')}}

                                    <div class="tab-content">

                                        <input type="hidden" id="adminformId" value="{{$customer->id}}">
                                        <input type="hidden" name="tab" id="currentTab" value="{{ request('tab', 1) }}">
                                        <input type="hidden" name="customerid" value="{{$customer->id}}"/>

                                        <div class="tab-pane {{$active1}}" role="tabpanel" id="step1">

                                            <div class="form-tab">

                                                <label class="col-md-3"></label>

                                                <div class="col-md-7">
                                                    <?php 
                                                    $businesstupedara=$customer->businesstype;
                                                    ?>
                                                    <div class="row" style="pointer-events:none;">

                                                        <div class="col-md-4">

                                                            <label class="fancy-radio">

                                                                <input name="businesstype" @if($customer->businesstype=='Personal') checked @endif value="Personal" type="radio" readonly>

                                                                <span><i></i>Personal</span>

                                                            </label>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <label class="fancy-radio">

                                                                <input name="businesstype" value="Business" type="radio" @if($customer->businesstype=='Business') checked @endif readonly>

                                                                <span><i></i>Commercial</span>

                                                            </label>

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

                                                                <option value="Manager" @if($customer->position=='Manager') Selected @endif>Manager</option>

                                                                <option value="CEO" @if($customer->position=='CEO') Selected @endif>CEO</option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div> -->

                                            <div class="form-tab per">

                                                <label class="col-md-3">Member ID :</label>

                                                <div class="col-md-7">
                                                    <div class="row">   
                                                        <div class="col-md-4">

                                                            <input class="form-control" name="filename" value="{{$customer->filename}}" disabled>

                                                            <input class="form-control" name="filename" id="filename" type="hidden" placeholder="Company Name">

                                                        </div>
                                                        <div class="col-md-5">
                                                            <label class="col-md-3">Status :</label>
                                                           <div class="col-md-9">

                                                        @if ($customer->frontend_login == '1')

                                                                <select name="status"  id="country" class="form-control fsc-input @if ($customer->status == '1') Green @else Red @endif">          

                                                                    <option value="2" class="Red" @if($customer->status=='2') selected @endif>Reject</option>       

                                                                    <option value="1" class="Green" @if($customer->status=='1') selected @endif>Active</option>

                                                                    <option value="3" class="Green" @if($customer->status=='3') selected @endif>New Register</option>

                                                                    

                                                                </select>

                                                                @else

                                                                <select name="status" id="country" class="form-control fsc-input @if ($customer->status == '1') Green @else Red @endif">          

                                                                    <option value="0" class="Red" @if($customer->status=='0') selected @endif>Inactive</option>       

                                                                    <option value="1" class="Green" @if($customer->status=='1') selected @endif>Active</option>

                                                                    

                                                                </select>

                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                

                                            </div>
                                           

                                            @if($customer->businesstype == 'Business')

                                            <div class="form-tab per">

                                                <label class="col-md-3">Company Name :<span class="tess">(Legal Name)</span></label>

                                                <div class="col-md-7">

                                                    <input class="form-control" name="company_name" id="company_name" placeholder="Company Name" value="{{$customer->company_name}}" required>

                                                    <input class="form-control" name="text1" id="text1" type="hidden" placeholder="Company Name">

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab per">

                                                <label class="col-md-3">Business Name :<span class="tess">(DBA Name)</span></label>

                                                <div class="col-md-7">

                                                    <input class="form-control" name="business_name" id="business_name" placeholder="Business Name" value="{{$customer->business_name}}">

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            @endif

                                            <div class="form-tab">

                                                <label class="col-md-3">Name :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" name="fname" id="fname" class="form-control" placeholder="First Name" value="{{$customer->fname}}">

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name" value="{{$customer->mname}}">

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="lname" id="lname" placeholder="Last Name" value="{{$customer->lname}}">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <?php 
                                                if ($customer->businesstype == 'Personal') {
                                                    $personalData = DB::table('products')
                                                        ->where('producttype', 'Personal')
                                                        ->get();
                                                    $healthData2 = DB::table('helthcategory')
                                                        ->where('product_type', 'Personal')
                                                        ->get();
                                                    $personalData = $personalData->merge($healthData2);
                                                } else {
                                                    $personalData = DB::table('industries_master')->get();
                                                    $healthData = DB::table('helthcategory')
                                                        ->where('product_type', 'Commercial')
                                                        ->get();
                                                    $personalData = $personalData->merge($healthData);
                                                }
                                                ?>

                                            <div class="form-tab">
                                                <label class="col-md-3">Type of Industry :</label>
                                                <div class=" col-lg-7 col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <select name="industry" id="industry" class="form-control">
                                                                <option value="">Select</option>
                                                                @if(isset($personalData))
                                                                    @foreach($personalData as $data)
                                                                        <option value="{{ isset($data->productname) ? $data->productname : $data->name }}" 
                                                                            @if(isset($customer->productname) && $customer->productname == (isset($data->productname) ? $data->productname : $data->name)) 
                                                                                selected 
                                                                            @endif>
                                                                            {{ isset($data->productname) ? $data->productname : $data->name }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per">Business</span> Address :<span class="tess"></span></label>

                                                <div class="col-md-7">

                                                    <input class="form-control" name="address" id="address" rows="1" placeholder="Address" value="{{$customer->address}}">

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3"><span class="per">Business</span> Address 1 :<span class="tess"></span></label>

                                                <div class="col-md-7">


                                                    <input class="form-control" name="address1" id="address1" rows="1" placeholder="Address" value="{{$customer->address1}}">

                                                </div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">Country :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <select name="country" id="countries_states1" data-country="{{$customer->country}}" class="form-control bfh-countries">



                                                            </select>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            <div class="form-tab">

                                                <label class="col-md-3">City / State / Zip :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" name="city" id="city" class="form-control" placeholder="City" value="{{$customer->city}}">

                                                        </div>

                                                        <div class="col-md-4">

                                                             <?php 
                                                                    $allstate=DB::table('statemaster')->where('countrycode',$customer->country)->get();

                                                                ?>
                                                             <select id="stateold" name="state"
                                                                class="form-control  bfh-states1" data-country="countries_states1"
                                                                data-state="{{ $customer->state }}" >
                                                                @foreach($allstate as $allstlist)
                                                                    <option value="{{$allstlist->code}}" <?php if($allstlist->code == $customer->state): ?> selected="selected"<?php endif; ?>>{{$allstlist->code}}</option>
                                                                @endforeach
                                                            </select>

                                                            <select id="state" name="state"
                                                                class="form-control  bfh-states1" data-country="countries_states1"
                                                                data-state="{{ $customer->state }}" style="display: none;">

                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control" name="zip" id="zip" placeholder="Zip" value="{{$customer->zip}}">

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

                                                            <input type="text" class="form-control "   id="telephone1" placeholder="Telephone No" name="telephone1" value="{{$customer->telephone1}}" >

                                                        </div>

                                                        <div class="col-md-4">

                                                            <select name="telephone1type" id="telephone1type" class="form-control" placeholder="Ext">
                                                                <option value="">Select</option>
                                                                <option value="Office" @if($customer->telephone1type=='Office') selected="" @endif>Office</option>

                                                                <option value="Mobile"  @if($customer->telephone1type=='Mobile') selected="" @endif>Mobile</option>

                                                                <option value="Store" @if($customer->telephone1type=='Store') selected="" @endif>Store</option>
                                                                <option value="Resid" @if($customer->telephone1type=='Resid') selected="" @endif>Resid</option>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" class="form-control"  id="telephone1ext" @if($customer->telephone1type=='Office') selected="" @else readonly @endif placeholder="Extension" name="telephone1ext" value="{{$customer->telephone1ext}}">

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

                                                            <input type="text" class="form-control " id="telephone2"   placeholder="Telephone No" name="telephone2" value="{{$customer->telephone2}}" >

                                                        </div>

                                                        <div class="col-md-4">

                                                            <select name="telephone2type" id="telephone2type" class="form-control" placeholder="">
                                                                <option value="">Select</option>
                                                                <option value="Office" @if($customer->telephone2type=='Office') selected="" @endif>Office</option>

                                                                <option value="Mobile"  @if($customer->telephone2type=='Mobile') selected="" @endif>Mobile</option>

                                                                <option value="Store" @if($customer->telephone2type=='Store') selected="" @endif>Store</option>
                                                                <option value="Resid" @if($customer->telephone2type=='Resid') selected="" @endif>Resid</option>
                                                            </select>

                                                            </select>

                                                        </div>

                                                        <div class="col-md-4">

                                                            <input type="text" onkeypress="return isNumberKey(event)" name="telephone2ext" id="telephone2ext" class="form-control" @if($customer->telephone2type=='Office') selected="" @else readonly @endif placeholder="Extension" value="{{$customer->telephone2ext}}">

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>



                                            <div class="form-tab">

                                                <label class="col-md-3">Fax :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <input type="text" class="form-control bfh-phone" placeholder="Fax" id="fax" name="fax" value="{{$customer->fax}}" data-country="countries_states1" onkeypress="return isNumberKey(event)">

                                                        </div>



                                                    </div>

                                                </div>

                                            </div>



                                            <div class="form-tab">

                                                <label class="col-md-3">Email :</label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-8">

                                                            <input type="text" class="form-control" placeholder="Email" name="email" id="email"  value="{{$customer->email}}">

                                                        </div>

                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

                                            </div>

                                            

                                            

                                            <div class="form-tab" id="states">

                                               <label class="col-md-3"></label>

                                                <div class="col-md-7">

                                                    <div class="row">

                                                        <div class="col-md-8">

                                                            <input type="text" class="form-control" placeholder="" name="rejectreason" id="rejectreason"  value="" >

                                                        </div>

                                                        <div class="emailError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;margin-left: 261px;"></div>

                                                    </div>

                                                </div>

                                                <div class="col-md-1" style="padding:0px;"><span class="Req_S"><i class="fa fa-asterisk"></i></span></div>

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

                                                </div>

                                                </div> -->

                                            <!-- <ul class="list-inline pull-right">

                                                <li><button type="submit" class="btn btn-primary next-step">Save and continue</button></li>

                                            </ul> -->
                                            <div class="" style="margin-top:20px;">

                                                <div class="btn-box">
                                                    <ul>
                                                        <li style="margin-top: 10px;"><input class="btn_new_save "  type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                                        <li style="margin-top: 10px;"><a  href='{{url('/broker-agent/customeragent')}}' class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                                    </ul>
                                                </div>
                                                </div>

                                        </div>
                                        

                                        <div class="tab-pane {{$active2}}" role="tabpanel" id="step2">

                                           
                                                        Dues

                                        </div>



                                        <div class="tab-pane {{$active3}}" role="tabpanel" id="step3">

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                                                               

                                                    <div class="add-btn" style="">

                                            

                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"

                                                            data-target="#admincontactdetailpopup">Add Contact</a>

                                                        <span class="recordcontactUpdate"

                                                            style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                                    </div>

                                                    <div id="addcontactdetailTable">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTable">

                                                            <thead class="table-thead">

                                                                <tr>

                                                                    <th>No</th>

                                                                    <th>Contact Name</th>

                                                                    <th>State</th>

                                                                    <th>Phone No</th>

                                                                    <th>Fax</th>

                                                                    <th>Email</th>

                                                                    <th>Action</th>

                                                                </tr>

                                                            </thead>

                                                            <tbody>

                                                                @foreach($customers_detail as $cdetail)

                                                                <tr>

                                                                    <td style="text-align:center">{{$loop->index+1}}</td>

                                                                    <td>{{ucfirst($cdetail->nametype)}} {{ucfirst($cdetail->first_name)}} @if($cdetail->middle_name) {{ucfirst($cdetail->middle_name)}} @endif {{ucfirst($cdetail->last_name)}}</td>

                                                                    <td style="text-align:center">{{$cdetail->state_1}}</td>

                                                                    <td style="text-align:center">{{$cdetail->telephone_1}}

                                                                        <form action="{{ route('deleteagentmemContactInfo', $cdetail->id) }}"></form>

                                                                    <form role="form"  action="{{ route('deleteagentmemContactInfo', $cdetail->id) }}" method="post" id="delete_id_{{ $cdetail->id }}"> {{ csrf_field() }} {{ method_field('POST') }} </form>

                                                                    </td>

                                                                    <td style="text-align:center">{{$cdetail->contact_fax_1}}</td>

                                                                    <td>{{$cdetail->email_1}}</td>

                                                                    <td style="text-align:center;">

                                                                <a class="btn-action btn-view-edit" style="background:transparent"

                                                                    href="javascript:void(0)"  data-toggle="modal" data-target="#editContact"

                                                                    onclick="getContact({{ $cdetail->id }})"

                                                                    data-id="{{ $cdetail->id }}"><i

                                                                        class="fa fa-edit" style="color:#3287B2 !important"></i></a>

                                                                <a class="btn-action btn-delete" style="background:transparent"

                                                                    onclick="if(confirm('Are you sure, You want to delete this record'))

                                                            {event.preventDefault(); document.getElementById('delete_id_{{$cdetail->id}}').submit(); } else{event.preventDefault(); }"

                                                                    href="#"><i class="fa fa-trash"></i></a>

                                                            </td>

                                                                </tr>

                                                                @endforeach

                                                            </tbody>

                                                        </table>

                                                    </div>

                                               

                                                



                                            </div>



                                        </div>



                                        <div class="tab-pane {{$active4}}" role="tabpanel" id="step4">

                                            <div class="row"><br>

                                                <div class="col-md-7 col-sm-7 col-xs-12">

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Username :</label>

                                                        <div class="col-md-8">

                                                            <input type="text" readonly="" class="form-control" id="" value="{{$customer->email}}" name="">

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="col-md-3">Password :</label>



                                                        <div class="col-md-8">

                                                            <input type="password" class="form-control" id="newpasspassword" placeholder="Password" readonly value="{{$customer->newpassword}}">

                                                            <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password" onclick="myFunction()"></span>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="col-md-3">Lock/Unlock :</label>



                                                        <div class="col-md-8">

                                                            <select name="locked" id="locked" class="form-control">

                                           						<option value="">Select</option>

                                           						<option value="1" @if($customer->locked == 1) selected @endif>

                                           							Lock

                                           						</option>

                                           						<option value="0" @if($customer->locked == 0) selected @endif>

                                           							Unlock

                                           						</option>

                                           					</select>



                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 1 :</label>

                                                        <div class="col-md-8">

                                                            <input type="text" name="question1" id="question1" class="form-control" value="{{$customer->question1}}" readonly>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 2 :</label>

                                                        <div class="col-md-8">

                                                            <input type="text" name="question2" id="question2" class="form-control" value="{{$customer->question2}}" readonly>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Question 3 :</label>

                                                        <div class="col-md-8">

                                                            <input type="text" name="question3" id="question3" class="form-control" value="{{$customer->question3}}" readonly>

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="col-md-5 col-sm-5 col-xs-12" >

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Reset Days:</label>

                                                        <div class="col-md-4">

                                                            <input type="text" name="resetdays" id="resetdays" class="form-control" value="{{$customer->resetdays}}" readonly>

                                                        </div>

                                                        <div class="col-md-4">  <input name="resetdate" value="{{date('m/d/Y',strtotime($customer->resetdate))}}" readonly type="text" id="resetdate" class="form-control"></div>

                                                    </div>



                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 1:</label>

                                                        <div class="col-md-8">

                                                            <input readonly="" name="answer1" type="password" id="answer1" class="form-control" value="{{$customer->answer1}}">  <span toggle="#answer1"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 2:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer2" readonly="" value="{{$customer->answer2}}" type="password" id="answer2" class="form-control">  <span toggle="#answer2"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <label class="control-label col-md-3">Answer 3:</label>

                                                        <div class="col-md-8">

                                                            <input name="answer3" readonly="" value="{{$customer->answer3}}" type="password" id="answer3" class="form-control"><span toggle="#answer3"
                                                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>

                                                        </div>

                                                    </div>

                                                    <div class="form-tab">

                                                        <div class="col-md-12">

                                                            <div class="col-md-7 col-md-offset-4" style="margin-left: 40%;display:flex;">

                                                                        <button type="submit" class="btn primary1 btn-primary1 btn_new_save" style="width:37%;">Save</button>

                                                                        <a href="{{url('/broker-agent/customeragent')}}" class="btn btn_new_cancel" style="width:46%;"> Cancel </a>

                                                                        <!-- <button type="button" class="btn btn-primary1 btn_new_update_email" style="width:30%;" id="update_email">Update Email</button> -->

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step5">

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                                                               

                                                    <div class="col-md-3 pull-right-add fixed-element" style="margin-left: -304px;">

                                            

                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"

                                                            data-target="#admincontactdetailproduct">Add Product</a>

                                                        <span class="recordcontactUpdate"

                                                            style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>

                                                    </div>

                                                    <div id="addcontactdetailTableproduct">

                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablebondproduct">

                                                            <thead class="table-thead">

                                                                <tr>

                                                                    <th>No</th>

                                                                    <th>Type of Insurance</th>
                                                                    <th>Action</th>

                                                                </tr>

                                                            </thead>

                                                            <tbody>
                                                             
                                                                @foreach($producttypeInsurance as $cdetailpro)

                                                                <tr>

                                                                    <td style="text-align:center">{{$loop->index+1}}</td>

                                                                    <td>{{ucfirst($cdetailpro->name)}}</td>
                                                                    <td style="text-align:center;">

                                                                <a class="btn-action btn-delete deleteproduct" data-id="{{$cdetailpro->id}}" style="background:transparent" onclick="return confirm('Are you sure you want to delete this item?');"

                                                                    href="#"><i class="fa fa-trash"></i></a>

                                                            </td>   
                                                               
                                                                </tr>

                                                                @endforeach

                                                            </tbody>

                                                        </table>

                                                    </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" role="tabpanel" id="step6">

                                            <div class="col-md-12 col-sm-12 col-xs-12">    

                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        @if($businesstupedara=='Personal')
                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"
                                                            data-target="#">Add Personal Line Product</a>
                                                        @else
                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"
                                                            data-target="#">Add Business Line Product</a>
                                                        @endif
                                                        <span class="recordcontactUpdate"
                                                            style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addcontactdetailTableproduct">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablepersonal">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                 <tr>
                                                                     <td></td>
                                                                     <td></td>
                                                                     <td></td>
                                                                 </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                            </div>

                                        </div>



                                        <div class="tab-pane" role="tabpanel" id="step7">

                                           <div class="col-md-12 col-sm-12 col-xs-12">    

                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"
                                                            data-target="#">Add Life / Health Product</a>
                                                        <span class="recordcontactUpdate"
                                                            style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addcontactdetailTableproduct">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTablelife">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                 <tr>
                                                                     <td></td>
                                                                     <td></td>
                                                                     <td></td>
                                                                 </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                            </div>

                                         </div>


                                         <div class="tab-pane" role="tabpanel" id="step8">

                                           <div class="col-md-12 col-sm-12 col-xs-12">    

                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <a class="btn btn-primary note contact-table pull-right" data-toggle="modal"
                                                            data-target="#">Add Annuity Product</a>
                                                        <span class="recordcontactUpdate"
                                                            style="display: none; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; font-size: 18px; color: #00a65a !important; border-radius: 3px; font-weight: 600;"></span>
                                                    </div>
                                                    <div id="addcontactdetailTableproduct">
                                                        <table class="table table-hover table-bordered dataTable no-footer text-left" id="ContactDataTableannuity">
                                                            <thead class="table-thead">
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                 <tr>
                                                                     <td></td>
                                                                     <td></td>
                                                                     <td></td>
                                                                 </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                            </div>

                                         </div>




                                    <div class="tab-pane {{$active8}}" role="tabpanel" id="step8">

                                        <div class="form-tab-title">

                                            <h4>History</h4>

                                        </div>

                                        <div class="responsibility-8">                    

                                            <div id="responsibility">

                                                <h1>History</h1>

                                            </div>

                                        </div>



                                    </div>



                                    <div class="tab-pane {{$active9}}" role="tabpanel" id="step9">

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

                                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                                <div class="Branch" style="text-align:left; padding-left:15px;">

                                                                    <h1 class="text-center">Conversations <!--<a class="btn btn-primary" href="javascript:void(0)" style="min-width:30px !important;float: right;padding:0px 10px;" data-toggle="modal" data-target="#myModalcustomershseetAdd"></a>--></h1>

                                                                </div>

                                                                 

                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                                <div class="clear"></div>

                                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="coversationtable">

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

                                                                    <?php $i = 1 ?>

                                                                        @foreach($conversations->where('customerid',$customer->id) as $key=>$conv)

                                                                        <tr>

                                                                            <td style="text-align:center">

                                                                                {{$i}}    

                                                                            </td>

                                                                            <td>

                                                                                {{date('m/d/Y',strtotime($conv->creattiondate))}} - {{$conv->day}} - {{$conv->time}}

                                                                            <td>

                                                                                {{$conv->condescription}}

                                                                            </td>

                                                                            <td>

                                                                                {{$conv->connotes}}

                                                                            </td>

                                                                            <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                <span>

                                                                                    <a class="btn-action btn-view-edit"  class="getempuserConv" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetedit" onclick="getConvrsationsheet({{$conv->id}})" data-id="{{$conv->id}}"><i class="fa fa-edit"></i></a>

                                                                                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                        {event.preventDefault(); document.getElementById('delete-id-{{$conv->id}}').submit(); } else{event.preventDefault(); }" href="{{route('agent.deletecoversationsheetss',$conv->id)}}"><i class="fa fa-trash"></i></a>

                                                                                    <form action="{{ route('agent.deletecoversationsheetss',$conv->id) }}" method="post" style="display:none" id="delete-id-{{$conv->id}}">

                                                                                        {{csrf_field()}} {{method_field('POST')}}

                                                                                        <input type="hidden" name="customerid" value="{{$customer->id}}"/>

                                                                                    </form>

                                                                                </span>

                                                                            </td>

                                                                        </tr>

                                                                        <?php $i++ ?>

                                                                        @endforeach 

                                                                </table>

                                                            </div>

                                                        </div>



                                                        <div class="tab-pane {{$notes_tab}}" id="note">

                                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                                <div class="Branch" style="text-align:left; padding-left:15px;">

                                                                    <h1 class="text-center">Notes<a class="btn btn-primary" href="#" style="min-width:30px !important;float: right;padding: 0px 10px !important;" id="permenant_note_add" data-toggle="modal" data-target="#myModalnote"></a></h1>

                                                                </div>

                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                                <div class="clear"></div>

                                                                <table class="table table-hover table-bordered dataTable no-footer text-left" id="notetable">

                                                                    <thead class="table-thead">

                                                                        <tr>

                                                                            <th width="4%">No.</th>

                                                                            <th width="20%">Date - Day - Time</th>

                                                                            <th width="20%">Types of Notes</th>

                                                                            <th width="17%">Notes</th>

                                                                            <th width="8%" class="noExport">Action</th>

                                                                        </tr>

                                                                    </thead>

                                                                    <tbody>

                                                                        <?php $i = 1 ?>

                                                                        @foreach($notes->where('notecustomerid',$customer->id) as $key=>$note)

                                                                        <tr>

                                                                            <td style="text-align:center">

                                                                                {{$i}}    

                                                                            </td>

                                                                            <td>

                                                                                {{date('m/d/Y',strtotime($note->creattiondate))}} - {{$note->noteday}} - {{$note->notetime}}

                                                                            <td>

                                                                                {{$note->notesrelatedcat}}

                                                                            </td>

                                                                            <td>

                                                                                {{$note->notes}}

                                                                            </td>

                                                                            <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                <span>

                                                                                    <a class="btn-action btn-view-edit" style="background:transparent" class="getempuserConv" href="javascript:void(0)" data-toggle="modal" data-target="#myModalnotesedit" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit" style="color:#0f4cc5"></i></a>

                                                                                    <a class="btn-action btn-delete" style="background:transparent" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                        {event.preventDefault(); document.getElementById('delete-id-{{$note->id}}').submit(); } else{event.preventDefault(); }" href="{{route('agentdeletenotesheets',$note->id)}}"><i class="fa fa-trash"></i></a>

                                                                                    <form action="{{ route('agentdeletenotesheets',$note->id) }}" method="post" style="display:none" id="delete-id-{{$note->id}}">

                                                                                        {{csrf_field()}} {{method_field('POST')}}

                                                                                        <input type="hidden" name="notecustomerid" value="{{$customer->id}}"/>

                                                                                    </form> 

                                                                                </span>

                                                                            </td>

                                                                        </tr>

                                                                        <?php $i++ ?>

                                                                        @endforeach 

                                                                    </tbody>

                                                                </table>

                                                            </div>





                                                            <!-- <div class="tabbable-custom nav-justified">

                                                                <ul class="nav nav-tabs " role="tablist">

                                                                    <li class="active"> <a href="#temp_note" data-toggle="tab" class="tab_click" aria-expanded="true"> Temporary Note </a> </li>

                                                                    <li> <a href="#per_note" data-toggle="tab" class="tab_click" aria-expanded="true"> Permenant Note </a> </li>

                                                                </ul>

                                                                

                                                                <div class="tab-content">

                                                                    <div class="tab-pane active" id="temp_note">

                                                                        <div class="col-md-12 col-sm-12 col-xs-12">

                                                                            <div class="Branch" style="text-align:left; padding-left:15px;">

                                                                                <h1 class="text-center">Temporary Note</h1>

                                                                            </div>

                                                                        </div>

                                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                                            <div class="clear"></div>

                                                                            <table class="table table-hover table-bordered dataTable no-footer text-left">

                                                                                <thead class="table-thead">

                                                                                    <tr>

                                                                                        <th width="4%">No.</th>

                                                                                        <th width="13%">Date - Day - Time</th>

                                                                                        <th width="36%">Types of Notes</th>

                                                                                        <th width="17%">Notes</th>

                                                                                        <th width="15%" class="noExport">Action</th>

                                                                                    </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                    @foreach($notes->where('notesrelatedcat','Temporary Note') as $key=>$note)

                                                                                    <tr>

                                                                                        <td>

                                                                                            {{++$key}}    

                                                                                        </td>

                                                                                        <td>

                                                                                            {{$note->creattiondate}} - {{$note->noteday}} - {{$note->notetime}}

                                                                                        <td>

                                                                                            {{$note->notesrelatedcat}}

                                                                                        </td>

                                                                                        <td>

                                                                                            {{$note->notes}}

                                                                                        </td>

                                                                                        <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                            <span>

                                                                                                <a class="btn-action btn-view-edit"  class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit"></i></a>

                                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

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

                                                                    <div class="tab-pane" id="per_note">

                                                                        <div class="col-md-12 col-sm-12 col-xs-12">

                                                                            <div class="Branch" style="text-align:left; padding-left:15px;">

                                                                                <h1 class="text-center">Permenant Note</h1>

                                                                            </div>

                                                                        </div>

                                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                                            <div class="clear"></div>

                                                                            <table class="table table-hover table-bordered dataTable no-footer text-left">

                                                                                <thead class="table-thead">

                                                                                    <tr>

                                                                                        <th width="4%">No.</th>

                                                                                        <th width="13%">Date - Day - Time</th>

                                                                                        <th width="36%">Types of Notes</th>

                                                                                        <th width="17%">Notes</th>

                                                                                        <th width="15%" class="noExport">Action</th>

                                                                                    </tr>

                                                                                </thead>

                                                                                <tbody>

                                                                                    @foreach($notes->where('notesrelatedcat','Permenant Note') as $keyNote=>$note)

                                                                                    <tr>

                                                                                        <td>

                                                                                            {{++$keyNote}}    

                                                                                        </td>

                                                                                        <td>

                                                                                            {{$note->creattiondate}} - {{$note->noteday}} - {{$note->notetime}}

                                                                                        <td>

                                                                                            {{$note->notesrelatedcat}}

                                                                                        </td>

                                                                                        <td>

                                                                                            {{$note->notes}}

                                                                                        </td>

                                                                                        <td class="action" style="text-align:center;vertical-align:middle;">

                                                                                            <span>

                                                                                                <a class="btn-action btn-view-edit"  class="getempuserConv" href="javascript:void(0)" onclick="getNotesheet({{$note->id}})" data-id="{{$note->id}}"><i class="fa fa-edit"></i></a>

                                                                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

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

                                                            </div> -->

                                                        </div>



                                                    </div>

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

<!-- Modal Convesation Start-->

<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:680px;">

            <form method="post" id="saveConversation" action="{{ route('addagentcoversationsheet') }}"

                class="form-horizontal" enctype="multipart/form-data">

                {{ csrf_field() }}



                <!-- Modal content-->

                <div class="modal-content" style="width:770px; padding: 0 !important;">

                    <div class="modal-header icon-header">

                        <span class="pull-left col-md-3" style="font-weight:700;">{{$customer->filename}}</span>

                        <h4 class="modal-title col-md-6" style="font-weight:700;">Add Conversation Sheet</h4>

                        <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</span>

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

                                                    id="type_user_add" required readonly style="pointer-events:none;">

                                                    <option>Select</option>

                                                    <option>EE-User</option>

                                                    <option >Insurance Company</option>

                                                    <option selected>Customer</option>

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

                                            style=" text-align:right; width:140px;"><strong>Related to:</strong></label>

                                        <div class="col-md-2">

                                            <div class="">

                                                <select class="form-control" name="conrelatedname" id="conrelatednames"

                                                    required>

                                                    <option value="">Select</option>

                                                    @foreach($relatedNames1 as $related)

                                                    <option value="{{$related->relatednames}}">{{$related->relatednames}}</option>

                                                    @endforeach

                                                </select>

                                            </div>

                                            @if ($errors->has('conrelatedname'))

                                                <span class="help-block">

                                                    <strong>{{ $errors->first('conrelatedname') }}</strong>

                                                </span>

                                            @endif

                                        </div>

                                            <div class="col-lg-1 purchase_estimate_date-asteriskconrelatednames error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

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

                                        <select class="form-control" name="insurancecompanyid" readonly style="pointer-events:none;">

                                            <option value="">Select</option>

                                            @foreach ($insuranceCompany as $Company)

                                                <option value="{{ $Company->id }}">{{ $Company->company_name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>



                            <div class="form-group" id="customerid_add" >

                                <div class="row">

                                    <label class="control-label col-md-3 text-right"

                                        style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="customerid">

                                            <option value="">Select</option>

                                            @foreach ($customers as $cus)

                                                <option value="{{ $cus->id }}" @if($cus->id == $customer->id) selected @endif>{{ $cus->fname }}

                                                    {{ $cus->mname }} {{ $cus->lname }}</option>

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

                                            @foreach ($agentBroker as $agt)

                                                <option value="{{ $agt->id }}">{{ $agt->fname }}

                                                    {{ $agt->mname }} {{ $agt->lname }}</option>

                                            @endforeach

                                        </select>

                                    </div>



                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>

                                    <div class="col-md-10">

                                        <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>

                                    </div>

                                </div>

                            </div>



                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3"

                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                                    <div class="col-md-2">

                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit"

                                            name="submit" value="Save">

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
    <div id="myModalnote" class="modal fade" role="dialog">

  <div class="modal-dialog" style="width:850px;">

    <form method="post" action="{{route('addagentnotesheet')}}" class="form-horizontal" enctype="multipart/form-data">
    {{csrf_field()}}
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"> Note</h4>
      </div>
      <div class="">
          <div style="max-width:750px; margin:0px auto;">
       <div class="row mt-3" style="margin-top:20px;">
           <div class="col-md-4">
               <div class="form-group">
               <div class="row">
                   <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>
                   <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">
                    <!--<input type="text" class="form-control effective_date2"/>-->
                    <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                   </div>
               </div>
               </div>
           </div>
            <div class="col-md-4">

                <div class="form-group">

                <div class="row">

               <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>

               <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">

               <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>

               </div>

               </div>

               </div>

           </div>

            <div class="col-md-4">

                <div class="form-group">

                <div class="row">

                   <label class="control-label col-md-3"><strong>Time:</strong></label>

                   <div class="col-md-5" style="padding-right:0px!important;">

                        <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>

                   </div>

               </div>

               </div>

           </div>

       </div>
    <div class="row">  
     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>
        <div class="col-md-4" style="width: 27%;">
            <div class="">
            <select class="form-control fsc-input" name="notetype_user" id="notetype_user" required>
                <option>Select</option>
                <option value="EE-User">Employee / User</option>

                <option value="Insurance Company">Insurance Company</option>

                <option value="Customer" selected> Customer</option>

                <option value="Agent/Broker">Agent / Broker</option>
            </select>
            </div>
            @if($errors->has('type_user'))
                <span class="help-block">
                <strong>{{ $errors->first('type_user') }}</strong>
                </span>
            @endif
        </div>
      <div class="form-group{{ $errors->has('notesRelated') ? ' has-error' : '' }}  col-md-7">
           <div class="row">
                <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>
                    <div class="col-md-4">
                       <div class="">
                        <?php 
                         $notesRelateddata = DB::table('notesrelateds')->get();
                        ?>
                        <select class="form-control" name="noterelated" id="notesrelatedname" required>
                              <option>Select</option>
                              @foreach($notesRelateddata as $notesRedara)
                             
                              <option value="{{$notesRedara->notesrelated}}">{{$notesRedara->notesrelated}}</option>
                              @endforeach
                        </select>
                        </div>
                   </div>
                    <div class="col-lg-1 purchase_estimate_date-asterisknotesrelatedname error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                   <div class="col-md-4" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right;">
                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a> 
                       <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                   </div>
           </div>
       </div>
       </div>
       <div class="form-group" id="notecustomerid" >
            <div class="col-md-3  text-right" style="margin-top:5px;">
                <label><strong>Customer:</strong> <span class="star-required"></span></label>
            </div>
            
            <div class="col-md-8" style="margin-top:5px;">
                <select class="form-control" name="notecustomerid" id="notecustomername">
                    @foreach ($customers as $cus)
                    <option value="{{ $cus->id }}" @if($cus->id == $customer->id) selected @endif>{{ $cus->fname }}
                    {{ $cus->mname }} {{ $cus->lname }}</option>
                    @endforeach
                </select>
            </div>
        </div>
       <div class="form-group" id="noteemployeeuserid" style="display:none;">

            <div class="row">

            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Employee/User:</strong></label>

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
       <div class="form-group" id="noteinsurancecompanyid" style="display:none;">
                            <div class="row">
                                <label class="control-label col-md-2 text-right"><strong>Insurance Company :</strong></label>
                                <div class="col-md-9">
                                    <select class="form-control" name="noteinsurancecompanyid">
                                        <option value="">Select</option>
                                        @foreach($insuranceCompany as $Company)
                                        <option value="{{$Company->id}}">{{$Company->company_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </div>
        <div class="form-group">

            <div class="row">

                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important; white-space:nowrap"><strong>Types of Note:</strong></label>

                <div class="col-md-5">

                    <select class="form-control" name="notesrelatedcat" id="notesrelatedcat" required>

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

                  <textarea rows="3" cols="12" class="form-control" name="notes"> </textarea>

                   </div>

           </div>

       </div>

       

       <div class="form-group">
            <div class="row">
            <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                <div class="col-md-2" style="margin-left: 22% !important;">
                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
			    </div>
				<div class="col-md-2" style="margin-left: -5% !important;">
					<a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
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

    <div id="myModalcustomershseetedit" class="modal fade in" role="dialog" style="z-index: 1050;">

        <div class="modal-dialog" style="width:900px;">

            <form method="post" id="saveConversation" action="{{route('updateagentcoversationsheet')}}" class="form-horizontal" enctype="multipart/form-data">

                {{csrf_field()}}

                <input type="hidden" name="cs_id" id="connotes_id" value="">

                <!-- Modal content-->

                <div class="modal-content" style="width:900px;">

                    <div class="modal-header">

                    <span class="pull-left col-md-3" style="font-weight:700;">{{$customer->filename}}</span>

                        <h4 class="modal-title col-md-6" style="font-weight:700;">Edit Conversation Sheet</h4>

                        <span class="pull-right col-md-3" style="font-weight:700;text-align:right;">@if($customer->businesstype == 'Personal') {{$customer->fname}} {{$customer->lname}} @else {{$customer->company_name}} @endif</span>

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

                                                <input type="text" name="date" id="con_date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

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

                            <div class="row" >

                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5" style="pointer-events:none;">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>

                                        <div class="col-md-8">

                                            <div class="">

                                                <select class="form-control fsc-input type_users" name="type_user" id="type_user_edit_conversation" required="" >

                                                    <option>Select</option>

                                                    <option value="EE-User">Employee / User</option>

                                                    <option value="Insurance Company">Insurance Company</option>

                                                    <option value="Member" selected>Member</option>

                                                    <option value="Agent/Broker">Agent / Broker</option>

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

                            <div class="form-group" id="customerid" style="">

                                <div class="row" style="pointer-events:none;">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5" style="pointer-events:none;">

                                        <select class="form-control" name="editcustomerid" id="editcustomerid">

                                            <option value="">Select</option>

                                            @foreach($customers as $cus)

                                            <option value="{{$cus->id}}" @if($customer->id == $cus->id) selected @endif>{{$cus->fname}} {{$cus->mname}} {{$cus->lname}}</option>

                                            @endforeach                      

                                        </select>

                                    </div>

                                </div>

                            </div>

                            <input type="hidden" id="editagentbrokerid" name="editagentbrokerid" value>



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

            <form method="post" id="saveNotes" action="{{route('updateagentnotesheet')}}" class="form-horizontal" enctype="multipart/form-data">

                {{csrf_field()}}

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

                                            <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>

                                            <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">

                                             <!--<input type="text" class="form-control effective_date2"/>-->

                                                <input type="text" name="notedate" id="note_date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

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

                                        <div class="col-md-8" style="width: 193px; padding-right: 0px;">

                                            <div class="">

                                                <select class="form-control fsc-input" name="notetype_user" id="note_type_user_edit" require readonly style="pointer-events:none;">

                                                    <option>Select</option>

                                                    <option value="EE-User">Employee / User</option>

                                                    <option value="Insurance Company">Insurance Company</option>

                                                    <option value="Customer" selected> Customer</option>

                                                    <option value="Agent/Broker">Agent / Broker</option>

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

                            <div class="form-group" id="notecustomerid">

                                <div class="row" style="pointer-events:none;">

                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Customer:</strong></label>

                                    <div class="col-md-5">

                                        <select class="form-control" name="editnotecustomerid" id="editnotecustomerid" >

                                            <option value="">Select</option>

                                            @foreach($customers as $customer)

                                            <option value="{{$customer->id}}">{{$customer->fname}} {{$customer->mname}} {{$customer->lname}}</option>

                                            @endforeach                      

                                        </select>

                                    </div>



                                </div>

                            </div>

                            <input type="hidden" id="editnoteagentbrokerid" name="editnoteagentbrokerid" value>

                            <div class="form-group">

                                <div class="row">

                                    <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Types of Note:</strong></label>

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

                                    
                                    <div class="col-md-3" style="margin-left:17% !important">

                                         <button type="submit" id="recInsert2" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>

                                                        </div>


                                    <div class="col-md-5">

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



        </div>

    </div> 

    <!--Modal Notes End-->



    <script type="text/javascript">





        $(document).ready(function() {





        $(".add-more").click(function(){



        var html = $(".copy").html();

        $(".after-add-more").after(html);

        });

        $("body").on("click", ".remove", function(){



        $(this).parents(".control-group").remove();

        });

        });

    </script>  



    <script>

        var dat2 = $('#telephone1ext').val();

        $('#telephone1type').on('change', function() {

        if (this.value == 'Office')

        {

        document.getElementById('telephone1ext').removeAttribute('readonly');

        $('#telephone1ext').val();

        }

        else

        {

        document.getElementById('telephone1ext').readOnly = true;

        $('#telephone1ext').val('');

        }

        })

    </script>

    <script>

                var dat2 = $('#telephone2ext').val();

        $('#telephone2type').on('change', function() {

        if (this.value == 'Office')

        {

        document.getElementById('telephone2ext').removeAttribute('readonly');

        $('#telephone2ext').val();

        }

        else

        {

        document.getElementById('telephone2ext').readOnly = true;

        $('#telephone2ext').val('');

        }

        })



        $("#zip").mask("99999");

    </script>







    <script>

        

        $(document).ready(function() {

            var dat2 = $('#ext2_1').val();

            $('#mobiletype_1').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#ext2_1').removeAttr('readonly');

                    $('#ext2_1').val();

                }

                else

                {

                    $('#ext2_1').attr('readonly','readonly');

                    $('#ext2_1').val('');

                }

            });

            $('#edit_mobiletype_1').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#edit_ext2_1').removeAttr('readonly');

                    $('#edit_ext2_1').val();

                }

                else

                {

                    $('#edit_ext2_1').attr('readonly','readonly');

                    $('#edit_ext2_1').val('');

                }

            });

            $('#edit_mobiletype_2').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#edit_ext2_2').removeAttr('readonly');

                    $('#edit_ext2_2').val();

                }

                else

                {

                    $('#edit_ext2_2').attr('readonly','readonly');

                    $('#edit_ext2_2').val('');

                }

            });

            var dat2 = $('#ext2_2').val();

            $('#mobiletype_2').on('change', function() {

                if (this.value == 'Office')

                {

                    $('#ext2_2').removeAttr('readonly');

                    $('#ext2_2').val();

                }

                else

                {

                    $('#ext2_2').attr('readonly','readonly');

                    $('#ext2_2').val('');

                }

            });

        });

        

    </script>

    <script>

                



        $("#zip").mask("99999");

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

    
    <!-------start add contact detail module------------->

    <div id="admincontactdetailproduct" class="modal" role="dialog">

        <div class="modal-dialog" style="width:850px;">



            <!-- Modal content-->

            <div class="modal-content note" style="width:850px;">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"> Add Product Detail</h4>

                </div>

                <form action="" method="post">

                    {{csrf_field()}}

                    <div class="modal-body" style="width:1000px;">

                      <div class="form-tab">

                            <label class="control-label col-md-3">Type of Insurance <span class="star-required"></span>:</label>

                            <div class="col-md-6">

                                <div class="row">

                                    <div class="col-md-6">
                                       
                                        <select type="text" class="form-control txtOnly" id="typeofinsurance" name="typeofinsurance">
                                            <option value="" >Select</option>

                                            @if($businesstupedara=='Personal')
                                            <?php 
                                            if (in_array("Personal Line", $notdisplaydata))
                                              { }
                                            else
                                              { ?>
                                                 <option value="Personal Line" >Personal Line</option>
                                                <?php
                                              }
                                              ?>
                                            @else
                                            <?php if (in_array("Business Line", $notdisplaydata))
                                              { }
                                            else
                                              { ?>
                                                 <option value="Business Line" >Business Line</option>
                                                <?php
                                              }
                                              ?>
                                            
                                            @endif
                                            <?php if (in_array("Life / Health", $notdisplaydata))
                                              { }
                                            else
                                              { ?>
                                            <option value="Life / Health">Life / Health</option>
                                        <?php } ?>
                                         <?php if (in_array("Annuity", $notdisplaydata))
                                              { }
                                            else
                                              { ?>
                                            <option value="Annuity">Annuity</option>
                                            <?php } ?>
                                             <?php if (in_array("Bond", $notdisplaydata))
                                              { }
                                            else
                                              { ?>
                                            <option value="Bond">Bond</option>
                                            <?php } ?>
                                        </select>           

                                    </div>

                                        <div class="col-lg-1 purchase_estimate_date-asterisktypeofinsurance error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                </div>

                            </div> 

                        </div>
                        <div class="form-tab">

                            <div class="col-md-7 col-md-offset-3">

                                <div class="row" >

                                    <div class="col-md-3">

                                        <input type="button" class="btn_new_save" id="primaryAddcontactproduct" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                        <input type="hidden" name="businesstypeproduct" id="businesstypeproduct" value="{{$businesstupedara}}">

                                    </div>

                                    <div class="col-md-3" style="margin-left: -9% !important;">

                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"   style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>      

    </div>


     <!-------start add Bond product detail module------------->

    <div id="adminbondproductdetails" class="modal" role="dialog">

        <div class="modal-dialog" style="width:850px;">



            <!-- Modal content-->

            <div class="modal-content note" style="width:850px;">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"> Add Bond Product Detail</h4>

                </div>

                <form action="" method="post">

                    {{csrf_field()}}

                    <div class="modal-body" style="width:1000px;">

                      <div class="form-tab">

                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>1 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>2 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>3 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>4 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>5 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>6# :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-md-12">
                                    <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>7 # :</label></div>
                                    <div class="col-md-6" style="margin-top:5px;">
                                        <div class="row">
                                             <div class="col-md-2" style="padding-right:0px;width:90%;">
                                                  <input type="text" id="profession_license" class="form-control-insu" name="profession_license[]" placeholder="License" required="" aria-required="true">
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="form-tab">

                            <div class="col-md-7 col-md-offset-4">

                                <div class="row" >

                                    <div class="col-md-3">

                                        <input type="button" class="btn_new_save" id="primaryAddcontactproduct" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">
                                        <input type="hidden" name="businesstypeproduct" id="businesstypeproduct" value="{{$businesstupedara}}">

                                    </div>

                                    <div class="col-md-3" style="margin-left: -9% !important;">

                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"   style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>      

    </div>

    <!-------start add contact detail module------------->

    <div id="admincontactdetailpopup" class="modal fade" role="dialog">

        <div class="modal-dialog" style="width:850px;">



            <!-- Modal content-->

            <div class="modal-content note" style="">

                <div class="modal-header">

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"> Add Contact Detail</h4>

                </div>

                <form action="" method="post">

                    {{csrf_field()}}

                    <div class="modal-body" style="">

                      <div class="form-tab">

                                                    <label class="control-label col-md-2">Name <span class="star-required"></span>:</label>

                                                    <div class="col-md-9">

                                                        <div class="row">

                                                            <div class="col-md-3">

                                                                <select type="text" class="form-control txtOnly" id="nametype" name="nametype" onchange="checkasterisk('nametype');">

                                                                    <option value="mr" >Mr.</option>

                                                                    <option value="mrs">Mrs.</option>

                                                                    <option value="miss">Miss.</option>

                                                                </select>			

                                                            </div>



                                                            <div class="col-md-4">

                                                                <input type="text" class="form-control textonly" id="firstname" name="firstname" onkeyup="checkasterisk('firstname');" placeholder="First">				

                                                            </div>



                                                            <div class="col-md-1"><div class="row">

                                                                    <input type="text" class="form-control textonly" id="middlename" name="middlename" maxlength="1" placeholder="M">				

                                                                </div>

                                                            </div>

                                                            <div class="">

                                                                <div class="col-md-4">

                                                                    <input type="text" class="form-control textonly" id="lastname" name="lastname" onkeyup="checkasterisk('lastname');" placeholder="Last">				

                                                                </div>

                                                            </div>  

                                                        </div>

                                                    </div> 
                                                        <div class="col-lg-1 businesasterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Address 1 :</label>

                                                    <div class="col-md-9">

                                                        <input type="text" class="form-control" id="contact_address1" name="contact_address1"  placeholder="Address 1">				

                                                    </div>

                                                        

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Address 2 :</label>

                                                    <div class="col-md-9">

                                                        <input type="text" class="form-control" id="contact_address2" name="contact_address2" placeholder="Address 2">				

                                                    </div>
                                                        
                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">City / State / Zip :</label>

                                                    <div class="col-md-3">

                                                        <input name="city_1" value="" type="text" id="city_1" onkeyup="checkasterisk('city_1');" class="textonly form-control">

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-3">

                                                            <select name="state" id="stateId1" onchange="checkasterisk('stateId1');" class="form-control">
                                                                
                                                                <option value="">Select</option>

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

                                                        <div class="col-md-3">

                                                            <input name="zip_1" value="" type="text" id="zip_1" onkeyup="checkasterisk('zip_1');" class="form-control zip">

                                                        </div>

                                                    </div>

                                                       

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Telephone 1 :</label>

                                                    <div class="col-md-3">

                                                        <input name="mobile_1" placeholder="(999) 999-9999" type="tel" id="mobile_1" onkeyup="checkasterisk('mobile_1');" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="mobiletype_1" id="mobiletype_1" onchange="checkasterisk('mobiletype_1');" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" onkeypress="return isNumberKey(event)" id="ext2_1" name="ext2_1" readonly placeholder="Ext" type="text">

                                                    </div>
                                                       

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Telephone 2 :</label>

                                                    <div class="col-md-3">

                                                        <input name="mobile_2" placeholder="(999) 999-9999" value="" type="tel" id="mobile_2" onkeyup="checkasterisk('mobile_2');" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="mobiletype_2" id="mobiletype_2" onchange="checkasterisk('mobiletype_2');" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>

                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" readonly  id="ext2_2" onkeypress="return isNumberKey(event)"  name="ext2_2"   placeholder="Ext" type="text">

                                                    </div>
                                                        <!-- <div class="col-lg-1 busineasterisk" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

                                                </div>

                                                <!-- <div class="form-tab" style="margin-bottom:0px;">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="faxbli1" id="faxbli1" onclick="faxbli(this.form)"> Same As Above Business Fax</label>

                                                    </div>



                                                </div> -->

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Fax No. :</label>

                                                    <div class="col-md-6">



                                                        <input name="contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                      

                                                </div>

                                                <!-- <div class="form-tab">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="emailbli1"  id="emailbli1" onclick="emailbli(this.form)"> Same As Above Email</label>

                                                    </div>



                                                </div> -->

                                                <div class="form-tab">

                                                    <label class="control-label col-md-2">Email <span class="star-required"></span>:</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="email_1" name="email_1" value="">	

                                                    </div> 

                                                       

                                                </div>

                        <div class="form-tab">

                            <div class="col-md-7 col-md-offset-3">

                                <div class="row" >

                                    <div class="col-md-3" style="margin-left: 17% !important;">

                                        <input type="button" class="btn_new_save" id="primaryAddcontact" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

                                    </div>

                                    <div class="col-md-3" style="margin-left: -9% !important;">

                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"   style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a>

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

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                    <h4 class="modal-title"> Edit Contact Detail</h4>

                </div>

                <form action="" method="post">

                    {{csrf_field()}}

                    <input type="hidden" name="customerid" value="{{$customer->id}}">

                    <input type="hidden" name="editcontactid" id="editcontactid">

                    <div class="modal-body" style="width:1000px;">

                      <div class="form-tab">

                                                    <label class="control-label col-md-3">Name <span class="star-required">*</span>:</label>

                                                    <div class="col-md-6">

                                                        <div class="row">

                                                            <div class="col-md-3">

                                                                <select type="text" class="form-control txtOnly" id="edit_nametype" name="edit_nametype">

                                                                    <option value="mr" >Mr.</option>

                                                                    <option value="mrs">Mrs.</option>

                                                                    <option value="miss">Miss.</option>

                                                                </select>			

                                                            </div>



                                                            <div class="col-md-4">

                                                                <input type="text" class="form-control textonly" id="edit_firstname" name="edit_firstname" placeholder="First">				

                                                            </div>



                                                            <div class="col-md-1"><div class="row">

                                                                    <input type="text" class="form-control textonly" id="edit_middlename" name="edit_middlename" maxlength="1" placeholder="M">				

                                                                </div>

                                                            </div>

                                                            <div class="">

                                                                <div class="col-md-4">

                                                                    <input type="text" class="form-control textonly" id="edit_lastname" name="edit_lastname" placeholder="Last">				

                                                                </div>

                                                            </div>  

                                                        </div>

                                                    </div> 

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 1 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="edit_contact_address1" name="edit_contact_address1"  placeholder="Address 1">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Address 2 :</label>

                                                    <div class="col-md-6">

                                                        <input type="text" class="form-control" id="edit_contact_address2" name="edit_contact_address2" placeholder="Address 2">				

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">City / State / Zip :</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_city_1" value="" type="text" id="edit_city_1" class="textonly form-control">

                                                    </div>

                                                    <div class="">

                                                        <div class="col-md-2">

                                                            <select name="edit_state" id="edit_stateId1" class="form-control">

                                                              <option value="">Select</option>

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

                                                            <input name="edit_zip_1" value="" type="text" id="edit_zip_1" class="form-control zip">

                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone 1 :</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_mobile_1" placeholder="(999) 999-9999" type="tel" id="edit_mobile_1" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="edit_mobiletype_1" id="edit_mobiletype_1" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>



                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" id="edit_ext2_1" name="edit_ext2_1" readonly placeholder="Ext" type="text">

                                                    </div>

                                                </div>





                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Telephone 2:</label>

                                                    <div class="col-md-2">

                                                        <input name="edit_mobile_2" placeholder="(999) 999-9999" value="" type="tel" id="edit_mobile_2" class="form-control phone" onkeypress="return isNumberKey(event)">

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-form-col fsc-element-margin ">

                                                        <select name="edit_mobiletype_2" id="edit_mobiletype_2" class="form-control">
                                                            <option value="">Select</option>
                                                            <option value="Mobile">Mobile</option>

                                                            <option value="Office">Office</option>

                                                            <option value="Other">Other</option>

                                                        </select>

                                                    </div>

                                                    <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">

                                                        <input class="form-control fsc-input" readonly  id="edit_ext2_2"  name="edit_ext2_2"   placeholder="Ext" type="text">

                                                    </div>

                                                </div>

                                                <!-- <div class="form-tab" style="margin-bottom:0px;">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="faxbli1" id="faxbli1" onclick="faxbli(this.form)"> Same As Above Business Fax</label>

                                                    </div>



                                                </div> -->

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Fax No. :</label>

                                                    <div class="col-md-4">



                                                        <input name="edit_contact_fax_1" placeholder="(999) 999-9999" value="" type="tel" id="edit_contact_fax_1" class="phone form-control" onkeypress="return isNumberKey(event)">



                                                    </div>



                                                </div>

                                                <!-- <div class="form-tab">

                                                    <label class="control-label col-md-3"></label>

                                                    <div class="col-md-5">

                                                        <label><input type="checkbox" class="" name="emailbli1"  id="emailbli1" onclick="emailbli(this.form)"> Same As Above Email</label>

                                                    </div>



                                                </div> -->

                                                <div class="form-tab">

                                                    <label class="control-label col-md-3">Email <span class="star-required">*</span>:</label>

                                                    <div class="col-md-4">

                                                        <input type="text" class="form-control" id="edit_email_1" name="edit_email_1" value="">	

                                                    </div>            

                                                </div>

                        <div class="form-tab-button">

                            <div class="col-md-7 col-md-offset-3">

                                <div class="row" style="margin-left:-4px;">

                                    <div class="col-md-3" style="margin-left: 17% !important;">

                                        <input type="button" class="btn_new_save" id="editContactInfo" name="submit" value="Save">

                                    </div>

                                    <div class="col-md-3">

                                        <a data-dismiss="modal" class="btn btn-danger btn_new_cancel"> Cancel </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>		

    </div>


    <!-------end add contact detail module------------->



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

  
        function getContact(id) {

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                type: "post",

                url: "{{ route('agent.editMemberContactInfos') }}",

                data: {

                    id: id

                },

                success: function(data) {

                    $('#edit_nametype').val(data['nametype']);

                    $('#edit_firstname').val(data['first_name']);

                    $('#edit_middlename').val(data['middle_name']);

                    $('#edit_lastname').val(data['last_name']);                    

                    $('#edit_contact_address1').val(data['con_address1']);

                    $('#edit_contact_address2').val(data['con_address2']);

                    $('#edit_city_1').val(data['city_1']);

                    $('#edit_stateId1').val(data['state_1']);

                    $('#edit_zip_1').val(data['zip_1']);

                    $('#edit_mobile_1').val(data['telephone_1']);

                    $('#edit_mobiletype_1').val(data['telephonetype_1']);

                    $('#edit_ext2_1').val(data['telephoneext_1']);

                    if(data['telephonetype_1'] == 'Office')

                    {

                        $('#edit_ext2_1').removeAttr('readonly');

                    }

                    else

                    {

                        $('#edit_ext2_1').attr('readonly','readonly');

                        $('#edit_ext2_1').val('');

                    }

                    if(data['telephonetype_2'] == 'Office')

                    {

                        $('#edit_ext2_2').removeAttr('readonly');

                    }

                    else

                    {

                        $('#edit_ext2_2').attr('readonly','readonly');

                        $('#edit_ext2_2').val('');

                    }

                    $('#edit_mobile_2').val(data['telephone_2']);

                    $('#edit_mobiletype_2').val(data['telephonetype_2']);

                    $('#edit_ext2_2').val(data['telephoneext_2']);

                    $('#edit_contact_fax_1').val(data['contact_fax_1']);

                    $('#edit_email_1').val(data['email_1']);

                    $('#editcontactid').val(data['id']);

                    $('#editContact').modal('show');

                }

            });

        }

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

$("#contact_fax_1").mask("(999) 999-9999");

    $("#zip_1").mask("99999");

$("#edit_mobile_1").mask("(999) 999-9999");

$("#edit_mobile_2").mask("(999) 999-9999");

$("#edit_contact_fax_1").mask("(999) 999-9999");

    $("#edit_zip_1").mask("99999");

    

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

    

       $('#primaryAddcontact').click(function(){

        var customerid = $('#adminformId').val();

        var nametype = $('#nametype').val();

        var firstname = $('#firstname').val();

        var middlename = $('#middlename').val();

        var lastname = $('#lastname').val();

        var con_address1 = $('#contact_address1').val();

        var con_address2 = $('#contact_address2').val();

        var city_1 = $('#city_1').val();

        var state_1 = $('#stateId1').val();

        var zip_1 = $('#zip_1').val();

        var mobile_1 = $('#mobile_1').val();

        var mobiletype_1 = $('#mobiletype_1').val();

        var ext2_1 = $('#ext2_1').val();

        var mobile_2 = $('#mobile_2').val();

        var mobiletype_2 = $('#mobiletype_2').val();

        var ext2_2 = $('#ext2_2').val();

        var faxbli1 = $('#faxbli1').val();

        var contact_fax_1 = $('#contact_fax_1').val();

        var emailbli1 = $('#emailbli1').val();

        var email_1 = $('#email_1').val();

        if (nametype == "" || firstname == "" || lastname == "") {

            alert("Please Fill All Required Field");

            return false;

        }

        else {

            $.ajaxSetup({

                headers: {

                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

            });

            $.ajax({

                url:  "{{ route('agent.addCustomer') }}",

                type: "post",

                data: {

                        customerid: customerid,

                        nametype: nametype,

                        firstname: firstname,

                        middlename: middlename,

                        lastname: lastname,

                        con_address1: con_address1,

                        con_address2: con_address2,

                        city_1: city_1,

                        state_1: state_1,

                        zip_1: zip_1,

                        mobile_1: mobile_1,

                        mobiletype_1: mobiletype_1,

                        ext2_1: ext2_1,

                        mobile_2: mobile_2,

                        mobiletype_2: mobiletype_2,

                        ext2_2: ext2_2,

                        faxbli1: faxbli1,

                        contact_fax_1: contact_fax_1,

                        emailbli1: emailbli1,

                        email_1: email_1,

                },

                dataType: "json",

                success: function(response){

                    if (response.success) {
                    window.location.href = response.redirect_url;
                    }
                    if (response['data'] == true){
                       location.reload();
                    }
                }
            });
        }
        });

         $("#primaryAddcontactproduct").click(function(){
            
          $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

          var name = $('#typeofinsurance option:selected').text();

        var type = $('#businesstypeproduct').val();
        var memberid = $('#adminformId').val();
 
        $.ajax({
            type: "post",
            url: "{{ route('addCustomerproduct') }}",
            data: {
                name: name,type:type,memberid:memberid
            },
            success: function(response) {
                 
                if (response.success) {
            window.location.href = response.redirect_url;
        }
        if (response.data) {
            $('#admincontactdetailproduct').hide();
            $('.modal-backdrop').hide();
            location.reload();
        }
            }
        });
        });
         $('.deleteproduct').on('click',function() {
            var id=$(this).data("id");
               $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
             $.ajax({
            type: "post",
            url: "{{ route('deleteproductype') }}",
            data: {
                id: id
            },
            success: function(response) {
                 
                    if (response['data'] === true){
                     location.reload();
                    //$('.recordcontactUpdate').text(response['message']).show().fadeOut(5000);

                    //$("#addcontactdetailTableproduct").load(" #addcontactdetailTableproduct");

                    }
            }
             });
         })
        $('#permenant_note_add').on('click',function() {

                    $('.NoteTitleLeft').html('{{$customer->filename}}');

                    $('.NoteTitleRight').html('{{$customer->fname}} {{$customer->lname}}');

                    $('#notetype_user').val('Customer');

                    $('#notetype_user').attr('style','pointer-events:none');

                    $('#notetype_user').attr('readonly','readonly');

                    $('#notecustomerid').show();

                    $('#notecustomername').val("{{$customer->id}}");

                    $('#notecustomername').attr('style','pointer-events:none');

                    $('#notecustomername').attr('readonly','readonly');

                });


</script>
<script>
        $('#editContactInfo').click(function() {

            var editcontactid = $('#editcontactid').val();

            var customerid = $('#adminformId').val();

            var nametype = $('#edit_nametype').val();

            var firstname = $('#edit_firstname').val();

            var middlename = $('#edit_middlename').val();

            var lastname = $('#edit_lastname').val();

            var con_address1 = $('#edit_contact_address1').val();

            var con_address2 = $('#edit_contact_address2').val();

            var city_1 = $('#edit_city_1').val();

            var state_1 = $('#edit_stateId1').val();

            var zip_1 = $('#edit_zip_1').val();

            var mobile_1 = $('#edit_mobile_1').val();

            var mobiletype_1 = $('#edit_mobiletype_1').val();

            var ext2_1 = $('#edit_ext2_1').val();

            var mobile_2 = $('#edit_mobile_2').val();

            var mobiletype_2 = $('#edit_mobiletype_2').val();

            var ext2_2 = $('#edit_ext2_2').val();

            var faxbli1 = $('#edit_faxbli1').val();

            var contact_fax_1 = $('#edit_contact_fax_1').val();

            var emailbli1 = $('#edit_emailbli1').val();

            var email_1 = $('#edit_email_1').val();

            if (nametype == "" || firstname == "" || lastname == "") {

                alert("Please Fill All Required Field");

                return false;

            } else {

                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    url: "{{ route('agent.updateagentcontactinfos') }}",

                    type: "post",

                    data: {

                        customerid: customerid,

                        nametype: nametype,

                        firstname: firstname,

                        middlename: middlename,

                        lastname: lastname,

                        con_address1: con_address1,

                        con_address2: con_address2,

                        city_1: city_1,

                        state_1: state_1,

                        zip_1: zip_1,

                        mobile_1: mobile_1,

                        mobiletype_1: mobiletype_1,

                        ext2_1: ext2_1,

                        mobile_2: mobile_2,

                        mobiletype_2: mobiletype_2,

                        ext2_2: ext2_2,

                        faxbli1: faxbli1,

                        contact_fax_1: contact_fax_1,

                        emailbli1: emailbli1,

                        email_1: email_1,

                        id: editcontactid,

                    },

                    // dataType: "json",

                    success: function(response) {
                        console.log(response);
                        if (response.success) {
                            window.location.href = response.redirect_url;
                        }
                    }

                });
            }
        });
        

        </script>
<script>

        $(document).on('click', '.toggle-password', function() {

                $(this).toggleClass("fa-eye fa-eye-slash");

                var input = $($(this).attr('toggle'));

                input.attr('type') === 'password' ? input.attr('type', 'text') : input.attr('type',

                    'password')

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

        });

    </script>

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

        $(function () {

        $('.primary1').click(function () {  //alert(newopt);

        if ($('#editCustomerForm').valid()) {

        $.ajax({

        type: "post",

                url: "{{route('agentcustomerupdate',$customer->id)}}",

                dataType: "json",

                data: $('#adminform').serialize(),

                success: function(data){

                $('#alerts').modal('hide');

                $('#alertss').modal('show');

                var vf = $('#text1').val('');

                // $("#adminform").load(" #adminform > *");

                },

                error: function(data){

                $('#alerts').modal('hide');

                $('#alertss1').modal('show');

                }

        });

        }

        //$('#myModal2').modal('hide');

        });

        });


    </script>

    <script type="text/javascript">

        $(document).ready(function(){

        $("#button").click(function(){

        location.reload(true);

        });

        });

    </script>

    <script>

        $('input[type=radio][name=businesstype]').change(function() {

        if (this.value == 'Personal') {

        $('.per').hide();

        $('.per1').show();

        }

        else if (this.value == 'Business') {

        $('.per1').hide();

        $('.per').show();

        }

        });

    </script>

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

        $('#hide1').show();

        $('#show1').hide();

        $('#hide2').show();

        $('#show2').hide();

        }

        });

        $('#corporation1').click(function () {

        if ($(this).is(':checked')) {

        //alert("Transfer Thai Gayo");

        $('#hide2').hide();

        $('#show2').show();

        $('#hide1').hide();

        $('#show1').show();

        }

        });

        });

        $("input[name='telephone1']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

        $("input[name='telephone2']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

        $("input[name='mobile_1']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

        $("input[name='mobile_2']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

        $("input[name='contact_fax_1']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

    </script>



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

                $('#con_date').val(data[0]['creattiondate']);

                $('#con_day').val(data[0]['day']);

                $('#con_time').val(data[0]['time']);

                $("#type_user_edit_conversation option[value='" + data[0]['type_user'] + "']").prop("selected", true);

                $("#conrelatedname_edit_conversation option[value='" + data[0]['conrelatedname'] + "']").prop("selected", true);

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

                setTimeout(function(){



                $("#employeeuserid option[value='" + data[0]['employeeuserid'] + "']").prop("selected", true);

                }, 1000);

                $('#myModalcustomershseetedit').modal('show');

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

        });

    </script>

    <script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>     

    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

    <script type="text/javascript">



        $(document).ready(function()

        {

        $('#editCustomerForm').validate({ // initialize the plugin

        rules: {

        company_name:{

        required : true,

        },

                business_name:{

                required : true,

                },

                fname: {

                required: true,

                },

                

                lname:{

                required : true,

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

                telephone1:{

                required : true,

                        // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                },

                telephone2:{

                // pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

                },

                fax:{

                //                pattern: /^[+]*[(]{0,9}[0-9]{0,9}[)]{0,9}[-\s\./0-9]*$/,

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

                                url: "{{route('customer.emailValidation')}}",

                                data: {

                                email:email,

                                        id: id,

                                },

                                dataType: "json",

                                success: function (result, status, xhr) {

                                if (result['email'] === email){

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

                company_name:{

                required : "The Company Name field is required.",

                },

                        business_name:{

                        required : "The Business Name field is required.",

                        },

                        fname:{

                        required : "The fname field is required.",

                        },

                        lname:{

                        required : "The lname field is required.",

                        },

                        address:{

                        required : "The address field is required.",

                        },

                        city:{

                        required : "The city field is required.",

                        },

                        state:{

                        required : "The state field is required.",

                        },

                        zip:{

                        required : "The zip field is required.",

                        },

                        telephone1:{

                        required : "The telephone1 field is required.",

                                pattern: "Please enter numbers only",

                        },

                        telephone2:{

                        pattern: "Please enter numbers only",

                        },

                        fax:{

                        pattern: "Please enter numbers only",

                        },

                        email:{

                        required : "The email field is required.",

                        },

                        photo : {

                        extension : "Only jpeg,png,jpg,gif,svg file is allowed!",

                                //                livefilesize : "file size must be less than 2MB",

                        },

                },

        });

        });

        $("input[name='fax']").keyup(function() {

        $(this).val($(this).val().replace(/^(\d{3})(\d{3})(\d+)$/, "($1) $2-$3"));

        });

    </script>

    <script type="text/javascript">

        function isNumberKey(evt){

        var charCode = (evt.which) ? evt.which : event.keyCode

                if (charCode > 31 && (charCode < 48 || charCode > 57))

                return false;

        return true;

        }

    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

    <script>

$(document).ready(function() {

  $('#country').on('change.states', function() {

    $("#states").toggle($(this).val() == '2');

  }).trigger('change.states');

});
$('document').ready(function() {
      
});
$(document).ready(function() {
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
    });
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
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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

<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
      $(document).ready(function(){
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

          var table1 = $('#ContactDataTablebondproduct').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1],
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,2]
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

             var table1 = $('#ContactDataTablebond').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1],
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,2]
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
<script>
function checkasterisk(value) {
            if (value == "nametype" || value == "firstname" || value == "lastname") {
                var nametype = $('#nametype').val();
                var firstname = $('#firstname').val();
                var lastname = $('#lastname').val();
                if (nametype.length > 0 && firstname.length > 0 && lastname.length > 0) {
                    $('.businesasterisk').hide();
                } else {
                    $('.businesasterisk').show();
                }
            }
            else if (value == "city_1" || value == "stateId1" || value == "zip_1") {
                var city_1 = $('#city_1').val();
                var stateId1 = $('#stateId1').val();
                var zip_1 = $('#zip_1').val();
                if (city_1.length > 0 && stateId1.length > 0 && zip_1.length > 0) {
                    $('.businessasterisk').hide();
                } else {
                    $('.businessasterisk').show();
                }
            }else if (value == "mobile_1" || value == "mobiletype_1") {
                var mobile_1 = $('#mobile_1').val();
                var mobiletype_1 = $('#mobiletype_1').val();
                var zip_1 = $('#zip_1').val();
                if (mobile_1.length > 0 && mobiletype_1.length > 0 ) {
                    $('.business_asterisk').hide();
                } else {
                    $('.business_asterisk').show();
                }
            }
            else if (value == "mobile_2" || value == "mobiletype_2") {
                var mobile_2 = $('#mobile_2').val();
                var mobiletype_2 = $('#mobiletype_2').val();
                var zip_1 = $('#zip_1').val();
                if (mobile_2.length > 0 && mobiletype_2.length > 0 ) {
                    $('.busineasterisk').hide();
                } else {
                    $('.busineasterisk').show();
                }
            }
        }

        $(document).ready(function() {
            $('#nametype').on('change', function() {
                checkasterisk('nametype');
            });

            $('#firstname').on('input', function() {
                checkasterisk('firstname');
            });
             $('#lastname').on('input', function() {
                checkasterisk('lastname');
            });

            $('#city_1').on('input', function() {
                checkasterisk('city_1');
            });
            $('#stateId1').on('change', function() {
                checkasterisk('stateId1');
            });
             $('#zip_1').on('input', function() {
                checkasterisk('zip_1');
            });

            $('#mobile_1').on('input', function() {
                checkasterisk('mobile_1');
            });
            $('#mobiletype_1').on('change', function() {
                checkasterisk('mobiletype_1');
            });
            $('#mobile_2').on('input', function() {
                checkasterisk('mobile_2');
            });
            $('#mobiletype_2').on('change', function() {
                checkasterisk('mobiletype_2');
            });
        });


$('#typeofinsurance').change(function(e) {
        $('.purchase_estimate_date-asterisktypeofinsurance').hide();
    });
$('#conrelatednames').change(function(e) {
        $('.purchase_estimate_date-asteriskconrelatednames').hide();
    });
$('#notesrelatedname').change(function(e) {
        $('.purchase_estimate_date-asterisknotesrelatedname').hide();
    });
$('#contact_address1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcontact_address1').hide();
    });
$('#contact_address2').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcontact_address2').hide();
    });
$('#email_1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskemail_1').hide();
    });
$('#contact_fax_1').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcontact_fax_1').hide();
    });

</script>
<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#coversationtable').DataTable({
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
<style type="text/css">
    
div.dataTables_wrapper div.dataTables_paginate {
    margin: 12px;
    white-space: nowrap;
    text-align: right;
}
</style>

<script>
        $(document).ready(function () {
        // When a tab is clicked, update the hidden input value
        $('.nav-tabs a').on('click', function () {
            let tabIndex = $(this).attr('href').replace('#step', ''); // Extract tab index
            $('#currentTab').val(tabIndex); // Update hidden input
        });
    });
</script>
             
</script>
    @endsection()



