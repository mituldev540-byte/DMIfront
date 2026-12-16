@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
    <style>

.dataTables_length, .dataTables_info {
    /* width: 43% !important; */
    display: inline-block;
    margin-right: 910px;
}

div.dataTables_wrapper div.dataTables_info {
    padding-top: 0px;
    margin-right: 446px;
    white-space: nowrap;
}

div.dataTables_wrapper div.dataTables_filter label {
    margin-bottom: 6px;
}

.modal-body {
    display: block !important;
}

    .panel-primary > .panel-heading {
        color: #fff;
        background-color: white;
        border-color: white;
    }
    .tab-content > .tab-pane {
        padding: 20px 0;
        padding-bottom: 0 !important;
    }
    .card-footer {
        padding-top: 15px;
    }
    .panel {
        box-shadow: none;
        border: none;
        margin-bottom:0 !important;
        padding-bottom:0 !important;
    }
        .table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
            border-left: 1px solid #000;
        }
        .table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
            border-top: 1px solid #000;
        }
        .table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {
            border-bottom: 1px solid #000;
        }
        .table-responsive > .table-bordered > tbody > tr > td:last-child, .table-responsive > .table-bordered > tbody > tr > th:last-child, .table-responsive > .table-bordered > tfoot > tr > td:last-child, .table-responsive > .table-bordered > tfoot > tr > th:last-child, .table-responsive > .table-bordered > thead > tr > td:last-child, .table-responsive > .table-bordered > thead > tr > th:last-child {
            border-right: 1px solid #000;
        }
        .nav-tabs > li {
            width: calc(25% - 10px) !important;
            margin: 2px 5px 0 5px;
        }
      input[type="file"] {
            opacity: 1 !important;
            position: unset;
            text-align: left !important;
        }
        .form-control,
        .form-control-insu {

            border: 1px solid #2fa6f2 !important;

        }
        .Branch1 {
		/*width: 70%;*/
		/*! float: left; */
		/*! margin: 0 0 12px 0; */
		text-align: center;
		background: #fff2b3 !important;
		border: 2px solid #103b68;
		padding: 4px 0;
		margin: auto;
		/*! margin-top: 0px; */
		/*! margin: 0 0 10; */
	}
	.Branch1 h1 {
		padding: 0px;
		margin: 0px 0 0 0;
		color: #103b68 !important;
		font-size: 22px;
	}

        .greenText {
            padding: 7px;
            background-color: green !important;
            height: 40px;
            border-radius: 3px;
            border: 2px solid #2fa6f2;
            font-size: 16px;
            outline: 0;
            color: white !important;
        }



        .blueText {
            background-color: blue;
        }



        .redText {
            padding: 7px;
            background-color: red !important;
            height: 40px;
            border-radius: 3px;
            border: 2px solid #2fa6f2;
            font-size: 16px !important;
            outline: 0;
            color: white !important;
        }



        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 16px !important;
            padding-left: 0px;
            margin-top: -1px;
        }



        .select2-container--default.select2-container--focus .select2-selection--multiple,
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border-color: #3c8dbc !important;
            border: 1px solid #2fa6f2;
            border-radius: 4px;
        }



        .select2-container--default .select2-selection--single {



            background-color: #fff;
            border-radius: 4px;
            mborder: 2px solid #2fa6f2;
        }



        .select2-container--default .select2-selection--multiple {
            border: 1px solid #2fa6f2;
        }



        .nex1:hover,
        .nex1:focus {
            background-color: transparent;
        }



        .ag {
            position: relative;
            top: -25px;
            font-size: 13px;
            left: -100px;
        }



        /* .ac {
            margin-left: 0.7%;
        } */



        .ps_mr {
            width: 13% !important;
        }



        .ps_firstname {
            width: 28% !important;
        }



        .ps_middlename {
            WIDTH: 8% !IMPORTANT;
        }



        .ps_lastname {
            width: 31% !important;
        }



        .green-border {
            background-color: #003b6d !important;
        }



        .breadcrumb>li.ddd.active1 a {
            background: green !important;
        }



        .title-form-group p {
            font-size: 16px;
            line-height: 30px;
        }



        .tess {
            text-align: left;
            float: right;
            font-size: 11px;
            margin-right: 20px;
        }



        .star-required1 {
            color: transparent;
        }



        .fsc-reg-sub-header {
            padding-left: 0;
        }



        .pager li>a,
        .pager li>span {
            width: 93px;
        }



        .nav-pills>li.active>a,
        .nav-pills>li.active>a:focus,
        .nav-pills>li.active>a:hover {
            color: #fff;
            background-color: green;
        }



        .bread.title-form-group p {
            font-size: 12px
        }



        li.next {
            width: 93px;
            font-size: 16px;
            padding: 0 0 10px 0;
        }



        .nav-pills>li>a {
            border-radius: 0 !important;
        }



        li.previous {



            width: 93px;



            font-size: 16px;



            padding: 0 0 10px 0;



        }



        .fsc-reg-sub-header-div {
            border-radius: 0;
            padding: 6px 4%;
            border-top: 2px solid #fff;
            border-bottom: 2px solid #fff;
        }



        .breadcrumb {



            padding: 0px;



            background: #D4D4D4;



            list-style: none;



            overflow: hidden;



            margin-top: -20px;



        }



        .breadcrumb>li+li:before {
            padding: 0;
        }



        .breadcrumb li {



            float: left;



            width: 24%;



            text-align: center;



            font-size: 15px;



        }



        }



        .breadcrumb li.active a {



            background: brown;



            background: green;



        }



        .breadcrumb li.completed a {



            background: brown;



            background: hsla(153, 57%, 51%, 1);



        }



        .breadcrumb li.active a:after {



            border-left: 30px solid green;



        }



        .breadcrumb li.completed a:after {



            border-left: 30px solid hsla(153, 57%, 51%, 1);



        }



        .breadcrumb li a {
            width: 95%;



            color: white;



            text-decoration: none;



            padding: 10px 0 10px 45px;



            position: relative;



            display: block;



            float: left;



        }



        .breadcrumb li a:after {



            content: " ";



            display: block;



            width: 0;



            height: 0;



            border-top: 50px solid transparent;



            border-bottom: 50px solid transparent;



            border-left: 30px solid hsla(0, 0%, 83%, 1);



            position: absolute;



            top: 50%;



            margin-top: -50px;



            left: 100%;



            z-index: 2;



        }



        .multiselectbox .select2-container {
            width: 100% !important;
        }



        .breadcrumb li a:before {



            content: " ";



            display: block;



            width: 0;



            height: 0;



            border-top: 50px solid transparent;



            /* Go big on the size, and let overflow hide */



            border-bottom: 50px solid transparent;



            border-left: 30px solid white;



            position: absolute;



            top: 50%;



            margin-top: -50px;



            margin-left: 1px;



            left: 100%;



            z-index: 1;



        }



        .breadcrumb li:first-child a {



            padding-left: 15px;



            width: 100%;



            border-radius: 0;
            background: green;



        }



        .content-wrapper {







            height: 100%;



        }



        .breadcrumb li:nth-o a {



            padding-left: 15px;



            width: 100%;



            border-radius: 0;



            background: green;



        }



        .pager .disabled>a,
        .pager .disabled>a:focus,
        .pager .disabled>a:hover,
        .pager .disabled>span {



            color: #fff;



            cursor: not-allowed;



            background-color: #428bca;



            font-size: 14px;



        }

        .pager li>a,
        .pager li>span {



            display: inline-block;



            padding: 5px 14px;



            background-color: #0472d0;



            border: 1px solid #ddd;



            border-radius: 15px;



            font-size: 14px;



            color: #fff;



        }

        .error {
            font-size: 16px;



            color: #ff0000;



            font-weight: normal;
        }



        ul.nav.nav-tabs.tabs1 {



            padding: 12px;


/* 
            background: #fffaf4 !important;



            border: 1px solid #df820f !important; */



        }



        ul.nav.nav-tabs.tabs1>li>a {



            /* background: #ffe2bf !important; */



            color: black !important;



            /* border: 1px solid #ff9a1e !important; */



        }



        ul.nav.nav-tabs.tabs1>li.active>a,
        ul.nav.nav-tabs.tabs1>li.active>a:focus,
        ul.nav.nav-tabs.tabs1>li.active>a:hover {



            border: 1px solid #945201;



            background: #075387 !important;



            color: #ffffff !important;



        }



        .breadcrumb li a:hover {
            background: green !important;
        }



        .breadcrumb li a:hover:after {
            border-left-color: green !important;
        }



        .nav-tabs>li {
            width: 25%;
        }



        .nav-tabs>li>a {
            height: 35px;
        }



        .tess {
            text-align: right;
            position: absolute;
            font-size: 11px;
            margin: 22px 16px 0 0;
            right: 0;
            width: 100%;
        }



        .star-required {
            color: red;
            position: absolute;
        }



        .fieldGroup {
            width: 100%;
            display: inline-block;
            border-bottom: 2px solid #512e90;
            padding-bottom: 20px;
        }



        .fieldGroup:last-child {
            border-bottom: transparent;
        }



        .Red {
            background-color: red !important;
            color: #fff !important
        }



        .Blue {
            background-color: rgb(124, 124, 255) !important;
            color: #fff !important
        }



        .Green {
            background-color: #00ef00 !important;
            color: #fff !important
        }



        .Yellow {
            background-color: Yellow !important;
            color: #555 !important
        }



        .Orange {
            background-color: Orange !important;
            color: #fff !important
        }



        .btn3d.btn-info {
            background: linear-gradient(#e7f3ff, #74b7fd);
            font-size: 11px;
            padding: 9px 10px;
            color: #000000;
            font-weight: 600;
            border: 1px solid #000;
            width: 100%;
            transition: 0.2s;
            text-align: center;
            box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
            -webkit-box-shadow: 0 4px 5px 0 rgba(0, 0, 0, 0.14), 0 1px 10px 0 rgba(0, 0, 0, 0.12), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
        }



        .btn3d.btn-info:hover,
        .btn3d.btn-info.active {
            background: linear-gradient(#74b7fd, #e7f3ff);
            transition: 0.2s;
        }



        .fsc-form-label {
            display: block;
            text-align: right;
        }



        .tab-content>.tab-pane {
            padding: 2px 0;
        }



        .btnNext {
            float: right;
        }



        .btnPrevious {
            float: left;
        }



        .ps_main {
            float: left;
        }



        .ps_mr {
            float: left;
            width: 18%;
            margin-right: 1%;
        }



        .ps_firstname {
            float: left;
            width: 33%;
            margin: 0 1%;
        }



        .ps_middlename {
            float: left;
            width: 10%;
            margin: 0 1%;
        }



        .ps_lastname {
            float: left;
            width: 33%;
            margin-left: 1%;
        }



        .form-control1 {



            width: 100%;



            line-height: 1.44;



            color: #555;



            border: 2px solid #286db5;



            border-radius: 3px;



            transition: border-color ease-in-out .15s;



            padding: 8px 3px 8px 8px !important;



        }



        .center_main {
            width: 100%;
            text-align: center;
        }



        .center_tab {
            display: inline-block;
            width: 170px;
            margin: 0 10px;
        }



        .ser:nth-of-type(odd) {
            padding: 15px 0;
            width: 100%;
            background-color: #e8f7fd;
            margin: auto;
        }



        .ser:nth-of-type(even) {
            background-color: #fff5dd;
            padding: 15px 0;
            width: 100%;
            margin: auto;
        }



        .bg-color {
            background: #bdbdbd;
            width: 100%;
            margin: 0 auto 16px auto !important;
            padding: 5px 0;
            color: #fff;
        }



        .select2-container--default .select2-selection--single {
            height: 40px;
            line-height: 40px;
        }



        .select2.select2-container {



            width: 100% !important;



        }



        @media only screen and (max-width: 1170px) {



            .nav-tabs>li {



                margin: 2px 0 0 3px;



            }



        }



        @media only screen and (max-width: 530px) {



            .nav-tabs>li {



                width: 48% !important;



            }



        }
        .form-tab-title, .Branch {
            padding: 4px 0px !important;
            width: 68% !important;
            margin-left: 16% !important;
            margin-right: 20% !important;
        }
        .btn_new_cancel{
            padding: 0px !important;
            width: 78px !important;
            height: 26px !important;
            border-radius: 7px !important;
            margin-left: 0 !important;
        }
        .btn_new_save.btn-primary1 {
            padding: 0px !important;
            width: 78px !important;
            height: 26px !important;
            border-radius: 7px !important;
        }
    /* ======= */
    .add-btn {text-align: right;margin-bottom: -27px;}
    .Branch h4 {margin: 0;}
    #myModalcontactinfopopup .btn-box > ul {margin: 0;}
    #myModalcontactinfopopup .btn-box > ul > li > button{margin-bottom: 0 !important;}
    .modal-header {position: relative;padding-right: 30px !important;}
    .close-btn {position: absolute;right: 10px;top: 50%;transform: translateY(-50%);}
    .p-0{padding:0}
    @media (max-width: 1199px) {
        .td-box .col-lg-6.col-xs-12:nth-child(2){margin-top: 15px;}
        .td-box .col-lg-6.col-xs-12:nth-child(2) > div {padding-left: 15px !important;padding-right: 15px !important;}
        .td-box .col-lg-6.col-xs-12 > label {text-align: left;}
    }

    @media (max-width: 991px) {
        section.content-header.page-title h1 {text-align: center;width: 100%;margin-top: 0;}
        .error {padding-left: 15px !important;margin-top: 5px;}
        .nav-tabs > li {
            width: 48% !important;
        }
    }
    @media (max-width: 768px) {
        .col-xs-3 {
            width: 100%;
            margin-bottom: 5px;
        }
        .col-xs-4 {
            width: 100%;
            margin-bottom: 5px;
        }
        .col-md-1 {
            margin-bottom: 5px;
        }
        .p-0{
            padding:0 15px;
        }
    }
    @media (min-width: 768px) {
        #myModalcontactinfopopup .modal-dialog {width: 800px; }
    }

    @media (max-width:550px) {
        .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {width: 100%;}
        .name-box > .fsc-element-margin .mf-box{padding-left: 15px !important;padding-right: 15px !important;}
        .td-box .col-lg-6.col-xs-12:nth-child(2) .row > div {padding-left: 15px !important;padding-right: 15px !important;}
    }

    #myModalcustomershseetAdd .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}

#basicExampleModal3 .modal-dialog {
    max-width: 800px !important;
}

#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}

#myModalcustomershseet .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px !important;
    padding-left: 4px !important;
    margin-top: -1px !important;
}

#myModalnotes .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModaladdbank .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 33px !important;
    padding-left: 3px !important;
}

    </style>



    <div class="content-wrapper" style="margin:0;">



        <!-- Content Header (Page header) -->


        <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/residentialLendor?tab=tab3primary')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Employer / View / Edit</h3>
      </div>
   </div>
</section>



        <?php //echo "<pre>";print_r($emp);
        ?>


<div class="panel-body">
            <section class="content">

            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
            @endif

            <div class="row">



                <div class="col-md-12">



                    <div class="box box-success">
                        <div class="box-header">






                        <div class="col-md-12" style="padding: 0;">

                            <div class="panel with-nav-tabs panel-primary">

                            <?php
                              $activeTab = (int) request('tab', 1);

if ($activeTab < 1 || $activeTab > 11) {
    $activeTab = 1;
}

for ($i = 1; $i <= 11; $i++) {
    ${'active' . $i} = ($activeTab == $i) ? 'active' : '';
}
                            ?>

            <div class="panel-heading">

                <ul class="nav nav-tabs" id="myTab">

                    <li class="{{$active1}}"><a href="#tab1primary" data-toggle="tab" aria-expanded="true">Basic Info</a></li>

                    <li class="{{$active2}}"><a href="#tab2primary" data-toggle="tab" aria-expanded="true">Contact Info </a></li>

                    <li class="{{$active3}}"><a href="#tab3primary" data-toggle="tab" aria-expanded="false">Product</a></li>

                    <li class="{{$active4}}"><a href="#tab4primary" data-toggle="tab" aria-expanded="false">Misc</a></li>

                </ul>

            </div>

            <div id="smartwizard">

                <div class="panel-body">

                    <div class="tab-content">

                        <div class="tab-pane {{$active1}}" id="tab1primary">

                                                <div class="Branch">

                                                    <h4>Basic Information</h4>

                                                </div>

                                                <form method="post" id="registrationForm"
                                                    action="{{ route('employer.update', $emp->id) }}"
                                                    class="form-horizontal" enctype="multipart/form-data">
                                                    {{ csrf_field() }}{{ method_field('PATCH') }}
                                                    @if (isset($_REQUEST['prevPage']))
                                                        <input type="hidden" name="prevURL"
                                                            value="residentialLendor">
                                                    @endif
                                                    <div
                                                        class="form-group {{ $errors->has('business_name') ? ' has-error' : '' }}">
                                                        <label class="control-label col-md-4">Employer Name : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="">

                                                                <div class="business_name">

                                                                    <input type="text" class="form-control"
                                                                        placeholder="Vendor Name"
                                                                        value="{{ $emp->firstName_1 }}" id="business_name"
                                                                        name="business_name">

                                                                </div>

                                                            </div>

                                                        </div>

                                                        @if ($errors->has('business_name'))
                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('business_name') }}</strong>

                                                            </span>
                                                        @endif

                                                    </div>

                                                    <div class="form-group {{ $errors->has('federal_id') ? ' has-error' : '' }}">

                                                      <label class="control-label col-md-4">Federal ID : </label>
                                                    
                                                      <div class="col-lg-6 col-md-7 ac">
                                                    
                                                        <div class="">
                                                    
                                                          <div class="business_name">
                                                    
                                                            <input type="text" class="form-control" placeholder="Federal ID" id="federalid" name="federal_id" required="" value="{{ $emp->federal_id }}" onblur="getValidFederalID(this)">
                                                          </div>  
                                                        </div>
                                                    
                                                      </div>
                                                    
                                                      
                                                      <span id="federal_id_error_div" class="help-block">
                                                          
                                                          @if ($errors->has('federal_id'))
                                                        <strong>{{ $errors->first('federal_id') }}</strong>
                                                            @endif
                                                    
                                                      </span>
                                                    
                                                    
                                                    </div>

                                                        
                                                        <div class="form-group {{ $errors->has('typeofindustry') ? 'has-error' : ''}}">

                                                        <label class="control-label col-md-4">Type of Industry : </label>

                                                        <div class="col-lg-6 col-md-7 ac">
                                                        
                                                        <?php $typeofBusiness =  DB::table('industry_type')->get(); ?>
                                                       
                                                        <select type="text" class="form-control fsc-input" placeholder="Type of Industry" name="typeofindustry" id="typeofindustry">
                                                        <option value="">-Select-</option>
                                                        @foreach($typeofBusiness as $type)
                                                        <option value="{{$type->typeofindustry}}" @if($emp->typeofindustry == $type->typeofindustry) selected @endif id="per_{{$type->id}}">{{$type->typeofindustry}}</option>
                                                        @endforeach
                                                        </select>

                                                        @if ($errors->has('typeofindustry'))

                                                        <span class="help-block">

                                                            <strong>{{ $errors->first('typeofindustry') }}</strong>

                                                        </span>

                                                        @endif

                                                        </div>

                                                        </div>
                                                    <div
                                                        class="form-group {{ $errors->has('countryId') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Country : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="row">

                                                                <div class="col-md-4">

                                                                    <div class="dropdown">

                                                                        <select class="form-control" name="countryId"
                                                                            id="bank_countryId" required="">

                                                                            <option value="">Select</option>

                                                                            @foreach ($countriesmaster as $country)
                                                                                <option value="{{ $country->id }}"
                                                                                    <?php if($emp->countryId==$country->id){ ?> selected="" <?}?>
                                                                                    >{{ $country->iso3 }}</option>
                                                                            @endforeach

                                                                        </select>

                                                                    </div>

                                                                    @if ($errors->has('countryId'))
                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('countryId') }}</strong>

                                                                        </span>
                                                                    @endif

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>



                                                    <div
                                                        class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Address 1 :</label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <input type="text" class="form-control fsc-input"
                                                                value="{{ $emp->address1 }}" placeholder="Address 1"
                                                                name="address" id="address">

                                                            @if ($errors->has('address'))
                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('address') }}</strong>

                                                                </span>
                                                            @endif

                                                        </div>

                                                    </div>



                                                    <div
                                                        class="form-group {{ $errors->has('address1') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Address 2 : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <input type="text" class="form-control fsc-input"
                                                                value="{{ $emp->address2 }}" placeholder="Address 2"
                                                                name="address1" id="address1">

                                                        </div>

                                                    </div>
                                                    @php
                                                    $state = DB::table('state')->where('countrycode','=','USA')->get();
                                                    @endphp

                                                    <div
                                                        class="form-group {{ $errors->has('zip') ? 'has-error' : '' }} {{ $errors->has('stateId') ? 'has-error' : '' }} {{ $errors->has('city') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">City / State / Zip : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="row">

                                                                <div class="col-md-4 col-xs-4">

                                                                    <input type="text" class="form-control fsc-input" id="city" name="city" placeholder="City" value="{{ $emp->city }}">

                                                                    @if ($errors->has('city'))
                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('city') }}</strong>

                                                                        </span>
                                                                    @endif

                                                                </div>

                                                                <div class="col-md-4 col-xs-4">

                                                                    <div class="dropdown">

                                                                        <select class="form-control fsc-input"
                                                                            name="stateId" id="bankstate">

                                                                            <option value="">Select</option>
                                                                              <?php foreach($state as $row){ ?>
                                                                                <option value="<?= $row->code ?>"<?= ($emp->stateId == $row->code) ? 'selected' : ''; ?>><?= $row->code ?></option>
                                                                              <?}?>

                                                                        </select>

                                                                        @if ($errors->has('stateId'))
                                                                            <span class="help-block">

                                                                                <strong>{{ $errors->first('stateId') }}</strong>

                                                                            </span>
                                                                        @endif

                                                                    </div>

                                                                </div>

                                                                <div class="col-md-4 col-xs-4">

                                                                    <input type="text"
                                                                        class="form-control fsc-input zip" id="zip"
                                                                        name="zip" value="{{ $emp->zip }}"
                                                                        maxlength="6" placeholder="Zip">

                                                                    @if ($errors->has('zip'))
                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('zip') }}</strong>

                                                                        </span>
                                                                    @endif

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <div class="form-group">

                                                        <label class="control-label col-md-4">Telephone 1 # : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="row">

                                                                <div class="col-md-4 col-xs-4">

                                                                    <input name="telephone"
                                                                        value="{{ $emp->telephone1 }}" type="tel"
                                                                        id="motelephoneile" class="form-control"
                                                                        placeholder="(999) 999-9999">

                                                                    @if ($errors->has('telephone'))
                                                                        <span class="help-block">

                                                                            <strong>{{ $errors->first('telephone') }}</strong>

                                                                        </span>
                                                                    @endif

                                                                </div>



                                                                <div class="col-md-4 col-xs-4">

                                                                    <select name="telephoneNo1Type" id="telephoneNo1Type"
                                                                        class="form-control fsc-input">

                                                                        <option value="">Select</option>

                                                                        <option value="Business" <?php if ($emp->telephoneNo1Type == 'Business') {
                                                                            echo 'Selected';
                                                                        } ?>>
                                                                            Business</option>

                                                                        <option value="Office" <?php if ($emp->telephoneNo1Type == 'Office') {
                                                                            echo 'Selected';
                                                                        } ?>>Office
                                                                        </option>

                                                                        <option value="Technical Support"
                                                                            <?php if ($emp->telephoneNo1Type == 'Technical Support') {
                                                                                echo 'Selected';
                                                                            } ?>>Tech. Sup.</option>

                                                                        <option value="Customer Service"
                                                                            <?php if ($emp->telephoneNo1Type == 'Customer Service') {
                                                                                echo 'Selected';
                                                                            } ?>>CSR</option>

                                                                        <option value="Work" <?php if ($emp->telephoneNo1Type == 'Work') {
                                                                                echo 'Selected';
                                                                            } ?>>Work</option>

                                                                        <option value="Mobile" <?php if ($emp->telephoneNo1Type == 'Mobile') {
                                                                                echo 'Selected';
                                                                            } ?>>Mobile</option>

                                                                    </select>

                                                                </div>



                                                                <div class="col-md-4 col-xs-4">

                                                                    <input class="form-control fsc-input" id="ext1"
                                                                        maxlength="5" readonly name="ext1"
                                                                        value="{{ $emp->ext1 }}" placeholder="Ext"
                                                                        type="text">

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>







                                                    <div class="form-group">

                                                        <label class="control-label col-md-4">Telephone 2# :</label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="row">

                                                                <div class="col-md-4 col-xs-4">

                                                                    <input name="motelephoneile1"
                                                                        value="{{ $emp->telephoneNo2 }}" type="tel"
                                                                        id="motelephoneile1" class="form-control"
                                                                        placeholder="(999) 999-9999">

                                                                </div>



                                                                <div class="col-md-4 col-xs-4">

                                                                    <select name="telephoneNo2Type" id="telephoneNo2Type"
                                                                        class="form-control fsc-input">

                                                                        <option value="">Select</option>

                                                                        <option value="Business" <?php if ($emp->telephoneNo2Type == 'Business') {
                                                                            echo 'Selected';
                                                                        } ?>>
                                                                            Business</option>

                                                                        <option value="Office" <?php if ($emp->telephoneNo2Type == 'Office') {
                                                                            echo 'Selected';
                                                                        } ?>>Office
                                                                        </option>

                                                                        <option value="Technical Support"
                                                                            <?php if ($emp->telephoneNo2Type == 'Technical Support') {
                                                                                echo 'Selected';
                                                                            } ?>>Tech. Sup.</option>

                                                                        <option value="Customer Service"
                                                                            <?php if ($emp->telephoneNo2Type == 'Customer Service') {
                                                                                echo 'Selected';
                                                                            } ?>>CSR</option>

                                                                        <option value="Work" <?php if ($emp->telephoneNo2Type == 'Work') {
                                                                                echo 'Selected';
                                                                            } ?>>Work</option>

                                                                        <option value="Mobile"<?php if ($emp->telephoneNo2Type == 'Mobile') {
                                                                                echo 'Selected';
                                                                            } ?>>Mobile</option>

                                                                    </select>

                                                                </div>

                                                                <div class="col-md-4 col-xs-4">

                                                                    <input class="form-control fsc-input" id="ext2"
                                                                        maxlength="5" value="{{ $emp->ext2 }}"
                                                                        readonly name="ext2" placeholder="Ext"
                                                                        type="text">

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>



                                                    <div
                                                        class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Email :</label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <input type="email" class="form-control fsc-input"
                                                                id="email" name='email' placeholder="Email ID"
                                                                value="{{ $emp->email }}">

                                                            @if ($errors->has('email'))
                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('email') }}</strong>

                                                                </span>
                                                            @endif

                                                        </div>

                                                    </div>



                                                    <div
                                                        class="form-group {{ $errors->has('business_fax') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Fax # : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <div class="row">

                                                                <div class="col-md-4">

                                                                    <input type="text" class="form-control fsc-input"
                                                                        value="{{ $emp->fax }}" id="business_fax"
                                                                        name="business_fax" placeholder="(999) 999-9999">

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>



                                                    <div
                                                        class="form-group {{ $errors->has('website') ? 'has-error' : '' }}">

                                                        <label class="control-label col-md-4">Website : </label>

                                                        <div class="col-lg-6 col-md-7 ac">

                                                            <input type="text" class="form-control fsc-input"
                                                                id="website" value="{{ $emp->website }}"
                                                                name="website" placeholder="Website address">

                                                        </div>

                                                    </div>
                                                    <div class="form-group {{ $errors->has('bcard') ? 'has-error' : ''}}">
                                                        <label class="control-label col-lg-4 col-md-4">Business Card : </label>
                                                        <div class="col-lg-5 col-md-7 ac">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <input type="file" class="form-control fsc-input" id="bcard" name='bcard' >
                                                                    @if ($errors->has('bcard'))
                                                                    <span class="help-block">
                                                                        <strong>{{ $errors->first('bcard') }}</strong>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                @if(!empty($emp->bcard))
                                                                <div class="col-md-6">
                                                                    <div style="display: block; max-width: 180px; height: auto;width: 100%;margin: 0 auto;" id="image">
                                                                    <img width="100%" height="100%" id="preview_image_5" src="{{ asset('public/employeeimage/') }}/{{ $emp->bcard }}" />
                                                                    </div>
                                                                </div>
                                                                @else
                                                                <div class="col-md-6">
                                                                    <img id="bcard-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; height: auto;">
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        </div>
                                                        <script>
                                                        document.addEventListener('DOMContentLoaded', function () {
                                                            const fileInput = document.getElementById('bcard');
                                                            const previewImage = document.getElementById('preview_image_5');

                                                            fileInput.addEventListener('change', function(event) {
                                                                const file = event.target.files[0]; // Get the selected file

                                                                if (file) {
                                                                    const reader = new FileReader(); // Create a FileReader object

                                                                    reader.onload = function(e) {
                                                                        // When the file is loaded, set the preview image source
                                                                        previewImage.src = e.target.result;
                                                                        previewImage.style.display = 'block'; // Show the image
                                                                    };

                                                                    reader.readAsDataURL(file); // Read the file as a data URL
                                                                } else {
                                                                    previewImage.src = '#';
                                                                    previewImage.style.display = 'none'; // Hide the image if no file is selected
                                                                }
                                                            });
                                                        });

                                                        document.addEventListener('DOMContentLoaded', function () {
                                                            const fileInput = document.getElementById('bcard');
                                                            const previewImage = document.getElementById('bcard-preview');

                                                            fileInput.addEventListener('change', function(event) {
                                                                const file = event.target.files[0]; // Get the selected file

                                                                if (file) {
                                                                    const reader = new FileReader(); // Create a FileReader object

                                                                    reader.onload = function(e) {
                                                                        // When the file is loaded, set the preview image source
                                                                        previewImage.src = e.target.result;
                                                                        previewImage.style.display = 'block'; // Show the image
                                                                    };

                                                                    reader.readAsDataURL(file); // Read the file as a data URL
                                                                } else {
                                                                    previewImage.src = '#';
                                                                    previewImage.style.display = 'none'; // Hide the image if no file is selected
                                                                }
                                                            });
                                                        });
                                                        </script>

                                                    <div class="card-footer">
                                                        <div class="btn-box">
                                                            <ul>
                                                                <li><button type="submit" class="btn_new_save btn-primary1">Save</button></li>
                                                                <li><a href="{{ url('/Ganesh-Admin/residentialLendor?tab=tab3primary') }}" class="btn_new_cancel">Cancel</a></li>
                                                            </ul>
                                                        </div>

                                                    </div>

                                                </form>

                                            </div>



                                            <!-- <div class="tab-pane fade" data-step="0" id="tab2primary"> -->

                                            <div class="tab-pane {{$active2}}" id="tab2primary">

                                                <div class="input_fields_wrap_text">

                                                    <div class="Branch" style="position: relative;">

                                                        <h4>Contact Information</h4>

                                                    </div>

                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="add-btn">
                                                            <button type="button" class="btn btn-primary myModalcontactinfopopup" style="width: 50px;" 
                                                                <?php if(count($contact_info)==0){?>data-contacttype="Primary"
                                                                <?}else{?>data-contacttype="Secondary" <?}?>>Add
                                                            </button>
                                                        </div>

                                                        <div class="table-responsive">

                                                            <table class="table table-bordered" id="contact_info_table">

                                                                <thead>

                                                                    <tr>

                                                                        <th scope="col"
                                                                            style="width: 112px; text-align: center;">No
                                                                        </th>

                                                                        <th scope="col"
                                                                            style="width: 112px; text-align: center;">Name
                                                                        </th>

                                                                        <th scope="col" style="text-align: center;">
                                                                            Address</th>

                                                                        <th scope="col" style="text-align: center;">
                                                                            Telephone</th>

                                                                        <th scope="col" style="text-align: center;">
                                                                            Email</th>

                                                                        <th scope="col" style="text-align: center;">
                                                                            Action</th>

                                                                    </tr>

                                                                </thead>

                                                                <tbody>

                                                                    <?php 

                                                                        $i=1;

                                                                        if(count($contact_info)>0){?>

                                                                    <?php  foreach($contact_info as $row){?>

                                                                    <tr>

                                                                        <td style="text-align: center; width: 5%;">
                                                                            <?= $i ?></td>

                                                                        <td style="width: 15% !important;">

                                                                            <?= ucfirst($row->contact_nametype) ?>

                                                                            <?= ucfirst($row->contact_first_name) ?>

                                                                            <?= ucfirst($row->contact_middle_name) ?>

                                                                            <?= ucfirst($row->contact_last_name) ?>

                                                                        </td>

                                                                        <td style="width: 30% !important;">
                                                                            <?= $row->contact_address ?></td>

                                                                        <td
                                                                            style="width: 11% !important; text-align: center;">
                                                                            <?= $row->contact_telno1 ?></td>

                                                                        <td style="width: 17% !important;">
                                                                            <?= $row->contact_email ?></td>

                                                                        <td
                                                                            style="width: 8% !important; text-align: center;">

                                                                            <a data-id="<?= $row->id ?>" data-stid="2"
                                                                                <?php if($row->is_primary!='1'){?>
                                                                                data-contacttype="Secondary"
                                                                                <?}else{?>data-contacttype="Primary" <?}?>

                                                                                id="edit_button_contactdetail"
                                                                                role="button"
                                                                                class="edit_button_contactdetail"><i
                                                                                    class="fa fa-edit"></i>

                                                                            </a>

                                                                        </td>

                                                                    </tr>

                                                                    <? $i++; }?>

                                                                    <?}?>

                                                                </tbody>

                                                            </table>

                                                        </div>

                                                    </div>

                                                    <table id="myTable" style="border: 1px solid black;"
                                                        class="table"></table>

                                                </div>





                                                <div id="myModalcontactinfopopup" class="modal fade" role="dialog" >

                                                    <div class="modal-dialog width970" style="max-width: 700px !important;">

                                                        <div class="modal-content" style="background-color: #f3f3f3;">

                                                            <div class="modal-header">

                                                                <h4 class="modal-title" style="width: 100%;">

                                                                    <span class="pull-left"></span><i class="text-center"
                                                                        style="font-style: normal;"><span
                                                                            id="contacttype">Secondary</span> Contact
                                                                        Information</i>

                                                                    <span style="float: right;margin-left: 10px;"
                                                                        class="contactaddedittitle">Add </span>

                                                                </h4>

                                                                <button type="button" class="close close-btn addorupdateresetmodal"
                                                                    data-dismiss="modal">&times;</button>

                                                            </div>

                                                            <form method="post"
                                                                action="{{ route('empaddorupdatecontacts') }}"
                                                                class="form-horizontal" id="addorupdatecontactform"
                                                                enctype="multipart/form-data">

                                                                {{ csrf_field() }}

                                                                <div class="modal-body" style="padding-bottom: 0;">

                                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                                        <input type="hidden" name="cid"
                                                                            value="<?= $emp->id ?>" />

                                                                        <input type="hidden" name="ccid"
                                                                            id="ccid" value="0" />

                                                                        <input type="hidden" name="stid"
                                                                            id="stid" value="" />



                                                                        <div
                                                                            class="form-group contact_borrower_billingtoo_div">

                                                                            <label class="control-label col-md-3"></label>

                                                                            <div class="col-md-6"></div>

                                                                        </div>



                                                                        <div class="form-group personal name-box" >

                                                                            <label class="control-label col-md-3"> Name : </label>

                                                                            <div class="col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
                                                                                        <select class="form-control fsc-input" id="contact_nametype" name="contact_nametype" required="">
                                                                                            <option value="">Select </option>
                                                                                            <option value="Mr.">Mr. </option>
                                                                                            <option value="Mrs.">Mrs.</option>
                                                                                            <option value="Miss.">Miss.</option>
                                                                                        </select>
                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4 fsc-element-margin">
                                                                                        <input type="text" class="form-control fsc-input textonly" id="contact_first_name" name="contact_first_name" placeholder="First Name" required="" />
                                                                                    </div>

                                                                                    <div class="col-md-1 col-xs-1 fsc-element-margin mf-box p-0">
                                                                                        <input type="text" class="form-control fsc-input textonly" id="contact_middle_name" maxlength="1" name="contact_middle_name" placeholder="M" />
                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4 fsc-element-margin">
                                                                                        <input type="text" class="form-control fsc-input textonly" id="contact_last_name" name="contact_last_name"  placeholder="Last name"required="" />
                                                                                    </div>

                                                                                </div>

                                                                            </div>

                                                                            <div class="col-xs-1 error1" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                                        </div>

                                                                             <?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
                                                                        <div class="form-group row">
                                                                            <label class="control-label col-lg-3 col-md-3">Title
                                                                            :</label>
                                                                            <div class="col-lg-6 col-md-6">
                                                                            <select type="text" class="form-control"id="contact_title" name="contact_title"
                                                                            value="">
                                                                                <option value="" >Select</option>
                                                                                @foreach ($titles as $title)
                                                                                <option value="{{ ucwords(strtoupper($title->title)) }}" id="per_{{$title->id}}">{{ ucwords(strtoupper($title->title)) }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            </div>
                                                                            <div class="col-md-2">
                                                                                <a href="#" data-toggle="modal" data-target="#addtitle" class="redius" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
                                                                                <a href="#" data-toggle="modal" data-target="#listtitle" class="redius"><i class="fa fa-minus"></i></a>      
                                                                            </div>
                                                                        </div>

                                                                        <div class="form-group same_as_b_address" style="margin-bottom:0px;display: none;">
                                                                            <label class="control-label col-md-3"></label>
                                                                            <div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
                                                                                <input type="checkbox" value="1" id="faxbli3" name="faxbli3" onclick="faxbli233(this.form)">
                                                                                <label for="faxbli3"> Same As Basic Address</label>
                                                                            </div>
                                                                        </div>

                                                                        <div
                                                                            class="form-group {{ $errors->has('second_contact_borrower_address') ? 'has-error' : '' }}">

                                                                            <label class="control-label col-md-3"> Address 1 :</label>

                                                                            <div
                                                                                class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-12">

                                                                                        <input type="text"
                                                                                            class="form-control fsc-input"
                                                                                            id="contact_address"
                                                                                            name="contact_address"
                                                                                            placeholder=" Address 1"
                                                                                            required="" />

                                                                                    </div>

                                                                                </div>

                                                                            </div>
                                                                            <div class="col-xs-1 error2" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                                        </div>

                                                                        <div
                                                                            class="form-group {{ $errors->has('second_contact_borrower_address1') ? 'has-error' : '' }}">

                                                                            <label class="control-label col-md-3"> Address
                                                                                2 : </label>

                                                                            <div
                                                                                class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-12">

                                                                                        <input type="text"
                                                                                            class="form-control fsc-input"
                                                                                            id="contact_address1"
                                                                                            name="contact_address1"
                                                                                            placeholder=" Address 2" />

                                                                                    </div>

                                                                                </div>

                                                                            </div>

                                                                        </div>



                                                                        <div
                                                                            class="form-group {{ $errors->has('contact_city') ? 'has-error' : '' }} {{ $errors->has('contact_city') ? 'has-error' : '' }}{{ $errors->has('contact_city') ? 'has-error' : '' }}">

                                                                            <label class="control-label col-md-3">City / State / Zip : </label>
                                                                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input type="text"
                                                                                            class="form-control fsc-input"
                                                                                            id="contact_city"
                                                                                            name="contact_city"
                                                                                            placeholder="City"
                                                                                            required="" />

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <div class="dropdown"
                                                                                            >

                                                                                            <select class="form-control"
                                                                                                name="contact_state"
                                                                                                id="contact_state">

                                                                                                <option value="">
                                                                                                    Select</option>

                                                                                                <?php foreach($statedata as $row){ ?>

                                                                                                <option
                                                                                                    value="<?= $row->state ?>">
                                                                                                    <?= $row->state ?>
                                                                                                </option>

                                                                                                <?}?>
                                                                                                <option value="AN" >AN</option>
                                                                                                <option value="AP" >AP</option>
                                                                                                <option value="AR" >AR</option>
                                                                                                <option value="AS" >AS</option>
                                                                                                <option value="BR" >BR</option>
                                                                                                <option value="CH" >CH</option>
                                                                                                <option value="CT" >CT</option>
                                                                                                <option value="DH" >DH</option>
                                                                                                <option value="DL" >DL</option>
                                                                                                <option value="GA" >GA</option>
                                                                                                <option value="GJ" >GJ</option>
                                                                                                <option value="HP" >HP</option>
                                                                                                <option value="JH" >JH</option>
                                                                                                <option value="JK" >JK</option>
                                                                                                <option value="KA" >KA</option>
                                                                                                <option value="KL" >KL</option>
                                                                                                <option value="LA" >LA</option>
                                                                                                <option value="LD" >LD</option>
                                                                                                <option value="MH" >MH</option>
                                                                                                <option value="ML" >ML</option>
                                                                                                <option value="MN" >MN</option>
                                                                                                <option value="MP" >MP</option>
                                                                                                <option value="MZ" >MZ</option>
                                                                                                <option value="NL" >NL</option>
                                                                                                <option value="OR" >OR</option>
                                                                                                <option value="PB" >PB</option>
                                                                                                <option value="PY" >PY</option>
                                                                                                <option value="RJ" >RJ</option>
                                                                                                <option value="SK" >SK</option>
                                                                                                <option value="TG" >TG</option>
                                                                                                <option value="TN" >TN</option>
                                                                                                <option value="TR" >TR</option>
                                                                                                <option value="UP" >UP</option>
                                                                                                <option value="UT" >UT</option>
                                                                                                <option value="WB" >WB</option>

                                                                                            </select>

                                                                                        </div>

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input type="text"
                                                                                            class="form-control fsc-input zip"
                                                                                            id="contact_zip"
                                                                                            name="contact_zip"
                                                                                            maxlength="6"
                                                                                            placeholder="Zip"
                                                                                            required="" />

                                                                                    </div>

                                                                                </div>

                                                                            </div>
                                                                            <div class="col-xs-1 error3" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                                        </div>



                                                                        <div class="form-group same_as_b_address"
                                                                            style="margin-bottom:0px; display: none;">

                                                                            <label class="control-label col-md-3"></label>

                                                                            <div class="col-md-8">

                                                                                <input type="checkbox" class=""
                                                                                    id="bill1" name="billingtoo123"
                                                                                    value="1"
                                                                                    onclick="FillBilling123(this.form)">
                                                                                <label for="bill1">Same as Business
                                                                                    Telephone</label>

                                                                            </div>

                                                                        </div>



                                                                        <div class="form-group">

                                                                            <label class="control-label col-md-3">Telephone
                                                                                No 1 # :</label>

                                                                            <div
                                                                                class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input name="contact_telno1"
                                                                                            value=""type="tel"
                                                                                            id="contact_telno1"
                                                                                            class="form-control bfh-phone"
                                                                                            data-country="countries_states1"
                                                                                            data-format="  (999) 999-9999"placeholder="(999) 999-9999"
                                                                                            required="" />

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <select
                                                                                            name="contact_telephoneNo1Type"
                                                                                            id="contact_telephoneNo1Type"
                                                                                            class="form-control fsc-input">

                                                                                            <option value="">Select
                                                                                            </option>

                                                                                            <option value="Business">
                                                                                                Business</option>

                                                                                            <option value="Office">Office
                                                                                            </option>

                                                                                            <option
                                                                                                value="Technical Support">
                                                                                                Tech. Supp.</option>

                                                                                            <option value="Manager">Manager
                                                                                            </option>

                                                                                            <option
                                                                                                value="Customer Service">
                                                                                                CSR</option>

                                                                                            <option value="Work">Work</option>

                                                                                            <option value="Mobile">Mobile
                                                                                            </option>

                                                                                        </select>

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input
                                                                                            class="form-control fsc-input"
                                                                                            id="contact_ext1"
                                                                                            maxlength="5" readonly
                                                                                            name="contact_ext1"
                                                                                            placeholder="Ext"
                                                                                            type="text">

                                                                                    </div>

                                                                                </div>

                                                                            </div>
                                                                            <div class="col-xs-1 error44" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>


                                                                        </div>

                                                                        <div class="form-group">

                                                                            <label class="control-label col-md-3">Telephone
                                                                                No 2 # :</label>

                                                                            <div
                                                                                class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input name="contact_telno2"
                                                                                            type="tel"
                                                                                            id="contact_telno2"
                                                                                            class="form-control bfh-phone"
                                                                                            data-country="countries_states1"
                                                                                            data-format="  (999) 999-9999"
                                                                                            placeholder="(999) 999-9999" />

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <select
                                                                                            name="contact_telephoneNo2Type"
                                                                                            id="contact_telephoneNo2Type"
                                                                                            class="form-control fsc-input">

                                                                                            <option value="">Select
                                                                                            </option>

                                                                                            <option value="Business">
                                                                                                Business</option>

                                                                                            <option value="Office">Office
                                                                                            </option>

                                                                                            <option
                                                                                                value="Technical Support">
                                                                                                Tech. Supp.</option>

                                                                                            <option value="Manager">Manager
                                                                                            </option>

                                                                                            <option
                                                                                                value="Customer Service">
                                                                                                CSR</option>

                                                                                            <option value="Work">Work</option>

                                                                                            <option value="Mobile">Mobile
                                                                                            </option>

                                                                                        </select>

                                                                                    </div>

                                                                                    <div class="col-md-4 col-xs-4">

                                                                                        <input
                                                                                            class="form-control fsc-input"
                                                                                            id="contact_ext2"
                                                                                            maxlength="5" readonly
                                                                                            name="contact_ext2"
                                                                                            placeholder="Ext"
                                                                                            type="text">

                                                                                    </div>

                                                                                </div>

                                                                            </div>

                                                                        </div>



                                                                        <div class="form-group same_as_b_address"
                                                                            style="margin-bottom:0px;display: none;">

                                                                            <label class="control-label col-md-3"></label>

                                                                            <div class="col-md-8">

                                                                                <input id="bill3" type="checkbox"
                                                                                    class="" name="emailbli2"
                                                                                    value="1"
                                                                                    onclick="emailbl12(this.form)"> <label
                                                                                    for="bill3">Same As Above
                                                                                    Email</label>

                                                                            </div>

                                                                        </div>



                                                                        <div class="form-group">

                                                                            <label class="control-label col-md-3"><span class="bus"></span> Email : </label>

                                                                            <div
                                                                                class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">

                                                                                <div class="row">

                                                                                    <div class="col-md-12">

                                                                                        <input type="email"
                                                                                            class="form-control fsc-input valid"
                                                                                            id="contact_email"
                                                                                            name="contact_email"
                                                                                            placeholder="Email ID"
                                                                                            value=""
                                                                                            aria-invalid="false"
                                                                                            required="" />

                                                                                    </div>

                                                                                </div>

                                                                            </div>
                                                                            <div class="col-xs-1 error5" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                                        </div>

                                                                    </div>

                                                                </div>

                                                                <div class="modal-footer" style="display: flex;justify-content: center;">
                                                                    <div class="btn-box">
                                                                        <ul>
                                                                            <li><button type="submit" class="btn_new_save btn-primary1" >Save</button></li>
                                                                            <li><button type="button" class="btn_new_cancel addorupdateresetmodal" data-dismiss="modal">Close</button></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>

                                                            </form>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="tab-pane {{$active3}}"
                                                id="tab3primary">

                                                <div class="Branch">
                                                    <h4>Product Information</h4>
                                                </div>

                                        <form method="post"  action="{{route('update.product')}}" class="form-horizontal" id="updateproduct" enctype="multipart/form-data">
                                            {{csrf_field()}} 

                                                <ul class="curency leproduct lenderproductdata" id="">
                                                <?php $pi=0; ?>
                                                <?php $typeofbusiness = DB::table('employees')->where('id', $emp->id)->get(); ?>
                                                <?php $product = explode(',', $emp->business_types); ?>
                            
                                                @foreach($typeofbusiness as $ledproduct)
                                                    <?php
                                                    // Split the business_type string by comma
                                                    $products = explode(',', $ledproduct->business_types);

                                                    // Trim whitespace from each product (optional)
                                                    $products = array_map('trim', $products);

                                                    // Retrieve product information from database based on $ledproduct->id
                                                    $product_info = DB::table('product_info')
                                                                        ->where('lender_id', $ledproduct->id)
                                                                        ->get()
                                                                        ->keyBy('lenderproducts');
                                                    ?>

                                                    @foreach($products as $index => $product_name)
                                                    <?php
                                                    $product = $product_info->get($product_name);
                                                    $isChecked = $product && $product->productid === '1';
                                                    ?>
                                                    @if(!empty($product_name))
                                                    <div class="col-md-12">
                                                        <input type="checkbox" value="1" id="lepro{{$ledproduct->id}}_{{$index}}" name="lepro{{$ledproduct->id}}_{{$index}}"
                                                        {{ $isChecked ? 'checked' : '' }}>
                                                        <label for="lepro{{$ledproduct->id}}_{{$index}}">{{$product_name}}</label>
                                                        <input type="hidden" name="productid[{{$ledproduct->id}}][]" value="{{$product_name}}">
                                                    </div>
                                                    @endif
                                                    @endforeach
                                                @endforeach
                                                </ul>

                                                <div class="form-group td-box" style="display:none;">
                                                    <div class="col-lg-6 col-xs-12">
                                                        <label class="control-label col-md-3 col-xs-12">Enter By :</label>
                                                        <div class="col-md-4 col-xs-4">
                                                            <input type="text" class="form-control" id="vendortype" name="vendortype" value="{{ ucwords($emp->vendortype) }}">
                                                        </div>
                                                        <div class="col-md-5 col-xs-4">
                                                            <input type="text" class="form-control" id="" name="" value="{{ $emp->vendorid }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6 col-xs-12">

                                                        <?php $unixtime = $emp->vendordate;
                                                        $date = date('m-d-Y', strtotime($unixtime));
                                                        $time = date('l', strtotime($unixtime));
                                                        $time1 = date('g:i a', strtotime($unixtime)); ?>

                                                        <label class="control-label col-lg-4 col-md-3 col-xs-12" style="white-space: nowrap;">Date / Day / Time :</label>
                                                        <div class="col-lg-8 col-md-9" style=" padding:0; ">
                                                            <div class="row">
                                                                <div class="col-md-4 col-xs-4" style="padding-right: 0;">
                                                                    <input type="text" class="form-control" id="" readonly name="" value="{{ $date }}">
                                                                </div>
                                                                <div class="col-md-4 col-xs-4">
                                                                    <input type="text" class="form-control"id="" name="" readonly value="{{ $time }}">
                                                                </div>
                                                                <div class="col-md-4 col-xs-4" style="padding-left:0;">
                                                                    <input type="text" class="form-control" id="" name="" readonly value="{{ $time1 }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer" style="display: unset;">                  
                                                    <div class="btn-box">
                                                    <ul>
                                                        <li><button type="submit" class="btn_new_save btn-primary1" style="width:78px !important;padding: 0px 0px !important;color: #fff !important; border-radius: 7px !important; margin-right:15px; margin-bottom:0;">Save</button></li>
                                                        <li><a class="btn_new_cancel" style=" margin-bottom:0;" href="{{url('Ganesh-Admin/residentialLendor?tab=tab3primary')}}">Cancel</a> </li>
                                                    </ul>                      
                                                    </div>
                                                </div>
                                            </form>

                                            </div>

                                            <div id="adminnotes_modal" class="modal fade" role="dialog">
                                                <div class="modal-dialog width970" style="max-width: 700px !important;">
                                                    <div class="modal-content " style="background-color: #f3f3f3;">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">
                                                                <span class="pull-center"><i class="text-center" style="font-style: normal;"> Industry Detail</i> </span>
                                                                <span style="float:right; margin-left:10px;" class="adminnote_distitle">Add </span>
                                                            </h4>
                                                            <button type="button" class="close close-btn adminnotes_modal" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <div class="modal-body" style="padding: 20px 15px 10px; width:100%;" >
                                                            <form method="post"  action="{{route('other.add_update_adminnotes')}}" class="form-horizontal" id="add_update_adminnotes_form" enctype="multipart/form-data">
                                                                {{ csrf_field() }} 
                                                                <div class="col-md-12 col-sm-12 col-xs-12 " >
                                                                    <input type="hidden" name="client_id" value="<?=$emp->id?>">
                                                                    <input type="hidden" name="ccid" id='notes_cid' value="0">

                                                                    <div class="form-group row {{ $errors->has('notes') ? ' has-error' : '' }}">
                                                                        <label class="control-label col-md-3">Industry Detail :</label>
                                                                        <div class="col-md-8 col-xs-12 fsc-element-margin">
                                                                            <input type="text" class="form-control required" id="notesadmin" name="notes" value="" placeholder="Industry Detail" required="">
                                                                        </div>
                                                                        <div class="col-xs-1 error22" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                                        <div class="btn-box">
                                                                            <ul style="margin-top: 15px;">
                                                                                <li><button type="submit" class="btn_new_save btn-primary1" >Save</button></li>
                                                                                <li><button type="button" class="btn_new_cancel " data-dismiss="modal" style="width:78px;padding: 0px 0px !important; color: #fff !important; border-radius: 7px !important; margin-bottom:0px;">Cancel</button></li>
                                                                            </ul>                      
                                                                        </div>
                                                                    </div>                
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane {{$active4}}"
                                                id="tab4primary">

                                                <?php
                                                   $conversation_tab = 'active';
                                                    $notes_tab = '';

                                                    if (request('active') == 2) {
                                                        $conversation_tab = '';
                                                        $notes_tab = 'active';
                                                    }
                                                ?>
                                                <ul class="nav nav-tabs tabs1" role="tablist">
                                                    <li class="{{$conversation_tab}}"><a href="#conv_sheet_tab"
                                                            aria-controls="profile" role="tab" data-toggle="tab"
                                                            aria-expanded="true"> <span>Conversation Sheet</span></a></li>

                                                    <li class="{{$notes_tab}}"><a href="#notes" aria-controls="settings"
                                                            role="tab" data-toggle="tab"
                                                            aria-expanded="true"><span>Notes</span></a></li>

                                                </ul>

                                                <div class="tab-content">

                                                    <div role="tabpanel" class="tab-pane {{$conversation_tab}}" id="conv_sheet_tab">

                                                        <div class="col-md-12 col-sm-12 col-xs-12">

                                                            <div class="Branch"
                                                                style="text-align:left; padding-left:15px;">

                                                                <h1 class="text-center">Conversation Sheet</h1>
                                                            </div>
                                                        </div>

                                                        <div class="add-btns" style="text-align:right; margin-bottom: -44px; z-index: 1; position: relative;" >
                                                          <a class="btn btn-primary" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Converasation</a>
                                                        </div>

                                                        <br>

                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                                                            <div class="clear"></div>

                                                            <div class="table-responsive">

                                                                <table class="table table-hover table-bordered dataTable no-footer" id="emp_contact_table">
                                                                    
                                                                    <thead>

                                                                        <tr>

                                                                            <th>No.</th>

                                                                            <th style="width:20%">Date - Day - Time</th>

                                                                            <th>Related To</th>

                                                                            <th>Description</th>

                                                                            <th>Notes</th>

                                                                            <th>Action</th>

                                                                        </tr>

                                                                    </thead>



                                                                    <?php 



                                                    $cnt=count($conversation);



                                                    if($cnt>0)



                                                    {



                                                        $cnt=0;



                                                    ?>



                                                                    @foreach ($conversation as $conversation)
                                                                        <tr>



                                                                            <td style="text-align:center;">
                                                                                {{ $loop->index + 1 }} </td>



                                                                            <td style="text-align:center;">
                                                                                {{ date('m/d/Y',strtotime($conversation->creattiondate ))}} -
                                                                                {{ $conversation->day }} -
                                                                                {{ $conversation->time }}</td>



                                                                            <td style="text-align:center;">
                                                                                {{ $conversation->conrelatedname }} </td>



                                                                            <td>{{ $conversation->condescription }} </td>



                                                                            <td>{{ $conversation->connotes }} </td>



                                                                            <td style="text-align:center;">







                                                                                <a class="btn-action btn-view-edit conversationID" style="cursor:pointer;"
                                                                                    data-id="{{ $conversation->id }}"><i
                                                                                        class="fa fa-edit"></i></a>

                                                                                        <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.conversationdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>



                                                                            </td>
                                                                    @endforeach



                                                                    </tr>



                                                                    <?php



                                                    }



                                                    else



                                                    {



                                                   ?>



                                                                    <tr>
                                                                        <td style="text-align:center;" colspan="7">No
                                                                            records found</td>
                                                                    </tr>



                                                                    <?php



                                                    }



                                                    ?>



                                                                    </tbody>







                                                                </table>



                                                            </div>



                                                        </div>



                                                    </div>



                                                    <div role="tabpanel" class="tab-pane {{$notes_tab}}" id="notes">



                                                        <ul class="nav nav-tabs" role="tablist">



                                                            <li role="presentation" class="active" ><a href="#temp_note"
                                                                    aria-controls="profile" role="tab"
                                                                    data-toggle="tab" aria-expanded="true"> <span>
                                                                        Temporary Note </span></a></li>

                                                            <li role="presentation"><a href="#per_note"
                                                                    aria-controls="messages" role="tab"
                                                                    data-toggle="tab" aria-expanded="true"><span>
                                                                        Permenant Note </span></a></li>

                                                                <button class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 5px;">Add</button>

                                                        </ul>



                                                        <div class="tab-content">

                    <div role="tabpanel" class="tab-pane active" id="temp_note">

                        <div class="col-md-12 col-sm-12 col-xs-12">

                            <div class="Branch" style="text-align:left; padding-left:15px;">

                               <h1 class="text-center">Temporary Note</h1>

                           </div>

                       </div>
                       
            
                       <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                          <div class="clear"></div>

                       

                               <div class="table-responsive">

                           <table class="table table-hover table-bordered dataTable no-footer" id="temporarynote_banktable">

                             <thead>

                                 <tr>

                                  <th style="width: 2%;">No.</th>

                                  <th style="width: 22%;">Date - Day - Time</th>

                                  <th>Related To</th>

                                  <th>With Whom</th>

                                  <th>Notes</th>

                                  <th>Created By</th>

                                  <th style="width:8%">Action</th>

                              </tr>

                          </thead>

                          <tbody>

                                 @if(isset($temporary_note))

                                 @if(count($temporary_note) > 0)

                                 @foreach($temporary_note as $conversation)

                                 <tr>

                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                    <td style="text-align:center;">{{ date('m/d/Y',strtotime($conversation->creattiondate ))}} {{$conversation->noteday}}  {{$conversation->notetime}}</td>

                                    <td style="text-align:center;">{{$conversation->notesrelated}} </td>

                                    <td style="text-align:center;">{{$conversation->withwhomnote}} </td>

                                    <td><span class="truncate">{{$conversation->notes}} </span></td>

                                    <td style="text-align:center;">{{$conversation->created_by}} </td>

                                    <td style="text-align:center;">

                                       <a class="btn-action btn-view-edit notesID" style="cursor:pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

                                       <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>

                                    </td>

                                 </td>

                              </tr>                     

                              @endforeach

                              @endif
                              @endif

                           </tbody>

                      </table>

                  </div>

                  </div>

              </div>

              <div role="tabpanel" class="tab-pane" id="per_note">

                <div class="col-md-12 col-sm-12 col-xs-12">

                    <div class="Branch" style="text-align:left; padding-left:15px;">

                       <h1 class="text-center">Permenant Note</h1>

                   </div>

               </div>

               <div class="col-md-12 col-sm-12 col-xs-12 text-right">

                  <div class="clear"></div>

                 

                     <div class="table-responsive">

                    <table class="table table-hover table-bordered dataTable no-footer" id="permenantnotes">

                   <thead>

                       <tr>

                          <th style="width: 2%;">No.</th>

                          <th style="width: 22%;">Date - Day - Time</th>

                          <th>Related To</th>

                          <th>With Whom</th>

                          <th>Notes</th>

                          <th>Created By</th>

                          <th style="width:8%">Action</th>

                      </tr>

                  </thead>

                  <tbody>

                      @if(isset($permenant_note))

                      @if(count($permenant_note) > 0)

                      @foreach($permenant_note as $conversation)

                      <tr>

                       <td style="text-align:center;">{{$loop->index+1}} </td>

                       <td style="text-align:center;">{{ date('m/d/Y', strtotime($conversation->creattiondate ))}} {{$conversation->noteday}}  {{$conversation->notetime}}</td>

                       <td style="text-align:center;">{{$conversation->notesrelated}} </td>

                       <td style="text-align:center;">{{$conversation->withwhomnote}} </td>

                       <td><span class="truncate">{{$conversation->notes}} </span></td>

                       <td style="text-align:center;">{{$conversation->created_by}} </td>

                       <td style="text-align:center;">

                        <a class="btn-action btn-view-edit notesID" style="cursor:pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

                        <a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>

                    </td>

                </td>

            </tr>                     

            @endforeach

            @else

            <tr>

              <td style="text-align:center;" colspan="7">No records found</td>

          </tr>

          @endif

          @endif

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

				</div>

			</div>

		</div>

	</div>



                                            <div class="tab-pane fade" data-step="0" id="tab11primary">



                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                                    <br />















                                                </div>



                                            </div>







                                        </div>





                                    </div>



                                </div>



                            </div>



                        </div>

                        </div>

                    </div>



        </section>

        </div>


        <!--</div>-->











        <!--Modal Conversation Update Start-->
        <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('common.updatecoversation')}}" id="conversation_sheet">
            {{ csrf_field() }}

            <div id="conversationModal" class="modal fade" role="dialog">

                <div class="modal-dialog" style="width: 70%">



                    <div class="modal-content">



                        <div class="modal-header" style="justify-content: center;">



                            <h4 class="modal-title">Conversation Sheet</h4>

                            <button type="button" class="close" data-dismiss="modal" style="position: absolute;right: 10px;top: 8px;">&times;</button>

                        </div>

                        <div class="modal-body">

                            <div style="max-width: 870px;margin-left: auto;">

                                <!-- <div class="row">

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-5 text-right"
                                                    style="width:130px;"><strong>Date:</strong></label>

                                                <div class="col-md-7">

                                                    <input type="hidden" name="CovID" id="CovID"
                                                        class="form-control">

                                                    <input type="text" name="date" id="creattiondate1"
                                                        class="form-control" placeholder="Date" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label
                                                    class="control-label col-md-5 text-right"><strong>Day:</strong></label>

                                                <div class="col-md-7">

                                                    <input type="text" name="day" id="day1"
                                                        class="form-control" placeholder="Day" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-3"><strong>Time:</strong></label>

                                                <div class="col-md-8">

                                                    <input type="text" name="time" id="time1"
                                                        class="form-control" placeholder="Time" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div> -->


                                <div class="row mt-3">
                                <div class="col-md-4 col-sm-4 date-box" style="padding-right: 22px;">
                                    <label class="control-label col-md-6 text-right" style="padding-right: 15px !important;"><strong>Date:</strong></label>
                                    <div class="col-md-6 p-0">
                                    <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 day-box">
                                    <div class="">
                                    <label class="control-label col-md-5 text-right" style="padding-right: 14px !important;"><strong>Day:</strong></label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="form-group">
                                    <label class="control-label col-md-4"><strong>Time:</strong></label>
                                    <div class="col-md-8 pl-0">
                                        <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            

                                <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Select:</strong></label>

                                        <div class="col-md-3">
                                            <div class="">
                                                <select class="form-control fsc-input" name="type_user" readonly id=""
                                                    style="pointer-events: none; appearance:none;">
                                                    <option>Employer</option>
                                                </select>
                                            </div>

                                            @if ($errors->has('type_user'))
                                                <span class="help-block">

                                                    <strong>{{ $errors->first('type_user') }}</strong>

                                                </span>
                                            @endif

                                        </div>

                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>Subject
                                                :</strong></label>



                                        <div class="col-md-3" style="">



                                            <div class="">

                                            @php
                                                $relatedNames = DB::table('relatednames')->get();
                                            @endphp


                                                <select class="form-control" name="conrelatedname" id="conrelatedname1"
                                                    required>

                                                    <option>Select</option>

                                                @foreach($relatedNames as $relatedName)
                                                    <option value="{{ $relatedName->relatednames }}">{{ $relatedName->relatednames }}</option>
                                                @endforeach
                                          
                                                </select>



                                            </div>
                                            <div class="col-md-3" style="display: flex;margin-left: 170px;margin-top: -32px;">
                                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                            <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>

                                            @if ($errors->has('conrelatedname'))
                                                <span class="help-block">



                                                    <strong>{{ $errors->first('conrelatedname') }}</strong>



                                                </span>
                                            @endif

                                        </div>

                                        
                                    </div>

                                    </div>

                                </div>





                                <div class="form-group" id="con_vendorid">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Employer:</strong></label>

                                        <div class="col-md-5" style="width:74.5%;">
                                            <?php /* $employer = DB::table('bank_lender_contact_userinfos')->where('contact_type','Employer')->get(); */
                                            $employer = DB::table('bank_lender_contact_userinfos')
                                            ->where('contact_type', 'Employer')
                                            ->whereNotNull('contact_first_name')
                                            ->get();
                                         ?>

                                            <select class="form-control vendorid" name="employerid" id="employerid1"
                                                style="width: 100%">

                                                <option>Select</option>

                                                @foreach ($employer as $employee)
                                                <option value="{{ $employee->b_v_o_id }}" @if($emp->id == $employee->b_v_o_id) selected @endif>
                                                        {{ $employee->contact_nametype }}
                                                        @if (!empty($employee->contact_first_name)) {{ $employee->contact_first_name }} @endif
                                                        {{ $employee->contact_last_name }}
                                                    </option>

                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                </div>


                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>Conversation:</strong></label>

                                        <div class="col-md-9">

                                            <textarea rows="3" cols="12" class="form-control" name="condescription" id="condescription1"> </textarea>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group">

                                    <div class="row">

                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>Note</strong></label>

                                        <div class="col-md-9">

                                            <textarea rows="3" cols="12" class="form-control" name="connotes" id="connotes1"> </textarea>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group">
                                    <div class="row" style="margin-left: 249px;">
                                        <label class="control-label col-md-3"
                                            style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                                        <div class="col-md-2">
                                            <input class="btn_new_save btn-primary1" id="recInsert" type="submit"
                                                name="submit" value="Save">
                                        </div>
                                        <div class="col-md-2">
                                            <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="form-group">
                                    <div class="row justify-content-center">
                                        <div class="col-md-2 text-center">
                                            <input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save">
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
                                        </div>
                                    </div>
                                </div> -->


                            </div>



                        </div>


                    </div>



                </div>



            </div>







        </form>



        <!--Modal Conversation Update End-->

        <!-- Modal Convesation Start-->
<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width:680px;">
        <form method="post" id="saveConversation" action="{{ route('addcoversationsheetemp') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:770px; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <button type="button" class="close close-btn"  data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Conversation Sheet</h4>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div class="row mt-3">
                        <div class="col-md-4 col-sm-4 date-box" style="padding: 0;">
                            <label class="control-label col-md-6 text-right" ><strong>Date:</strong></label>
                            <div class="col-md-6 pr-0" >
                            <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}"  placeholder="Date" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 day-box">
                            <div class="">
                            <label class="control-label col-md-5 text-right" style="padding-right: 14px !important;"><strong>Day:</strong></label>
                            <div class="col-md-7 p-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <div class="form-group">
                            <label class="control-label col-md-4"><strong>Time:</strong></label>
                            <div class="col-md-8 pl-0">
                                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="">
                        <label class="control-label col-md-2 text-right"><strong>Select :</strong></label>
                        <div class="col-md-3 pr-0">
                            <div class="d-flex">
                                <input type="text" class="form-control fsc-input" name="type_user_add" value="Employer" readonly>
                                
                            </div>
                            @if ($errors->has('type_user'))
                            <span class="help-block">
                                <strong>{{ $errors->first('type_user') }}</strong>
                            </span>
                            @endif
                        </div>

                        <label class="control-label col-md-2 text-right ws-n px-0"><strong>Subject:</strong></label>
                        <div class="col-md-3 pl-0">
                            <div class="d-flex">
                                <select class="form-control relatedtab" name="conrelatedname" id="conrelatedname" required>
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
                        <div class="col-md-2 pm-btn" style="display: flex;">
                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                        </div>
                    </div>        
                    
                    <div class="form-group" id="bankid_add">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Employer:</strong></label>
                            <div class="col-md-10 pl-0">
                               <?php $employer = DB::table('bank_lender_contact_userinfos')->where('contact_type','Employer')->whereNotNull('contact_first_name')->get();
                               ?>
                               
                               <select class="form-control " name="employerid" id="employerid2" style="width: 100%">

                            <option>Select</option>

                                    @foreach ($employer as $employee)
                                        <option value="{{ $employee->b_v_o_id }}" @if($emp->id == $employee->b_v_o_id) selected @endif>{{ $employee->contact_nametype }} 
                                            {{ $employee->contact_first_name }} {{ $employee->contact_last_name }}</option>
                                    @endforeach

                        </select> 
                                
                            </div>

                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Subject:</strong></label>
                            <div class="col-md-10 pl-0">
                                <textarea rows="3" cols="12" class="form-control" name="condescription"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" ><strong>Detail:</strong></label>
                            <div class="col-md-10 pl-0">
                                <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="padding-bottom:0;">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
                
            </div>

        </form>
    </div>
</div>
<!-- Modal Convesation End-->

<!--Modal Notes Add Start-->


<div id="notesModaladdbank" class="modal fade" role="dialog">

 <div class="modal-dialog" style="width:100%;max-width: 800px;">

  <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('addnotesrelated')}}">

     {{csrf_field()}}

     <!-- Modal content-->

     <div class="modal-content">

        <div class="modal-header">



           <h4 class="modal-title"> Note</h4>

           <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

       </div>

       <div class="modal-body">

            <div>

              <div class="row mt-3" style="margin-top:20px;">
                <div class="col-md-5 col-sm-4 date-box">
                    <label class="control-label col-md-5 text-right" style=" padding-right: 8px !important;"><strong>Date:</strong></label>
                    <div class="col-md-7" style="padding-left: 7px;">
                        <input type="hidden" name="NoteID" id="NoteIDs"> 
                        <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>
                    </div>
                </div>

                <div class="col-md-3 col-sm-4 day-box">      
                  <div class="form-group">
                    <label class="control-label col-md-5 text-right" ><strong>Day:</strong></label>
                    <div class="col-md-7 p-0" style=" padding-left: 11px;">
                      <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                    </div>               
                  </div>       
                </div>

                <div class="col-md-4 col-sm-4 time-box">
                  <div class="form-group">
                    <label class="control-label col-md-4 text-right" ><strong>Time:</strong></label>
                    <div class="col-md-6 p-0 pr-15" style=" padding-left: 11px;">
                      <input type="text" name="notetime" id="time2" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-group" >
                    <div class="col-md-6 col-xs-4 type-user-select">
                        <div class="row" style="display: flex !important; align-items:center;flex-wrap: wrap;">
                            <label class="control-label col-md-4 col-xs-12 text-right sele-label" ><strong>Select:</strong></label>
                            <div class="col-md-8 col-xs-12 select-type-user">
                              <select class="form-control fsc-input notetype_user" readonly name="notetype_user" id="notetype_user1" style="pointer-events: none; appearance:none;" >
                                  <option value="Employer">Employer</option>
                              </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xs-7 relatedto">
                        <div class="row" style="display: flex !important;align-items: center;flex-wrap: wrap;">
                          <label class="control-label col-md-3 col-xs-12" ><strong>Subject :</strong></label>
                          <div class="col-md-5 one_line pl-0 col-xs-12">
                           <?php 
                                $notesRelatednew = DB::table('notesrelateds')->select('notesrelated','id')->get();
                            ?>

                            <select class="form-control" name="noterelated"

                                id="noterelated2" required>

                                <option value="">Select</option>

                                @foreach($notesRelatednew as $noterastenae)

                                <option

                                value="{{$noterastenae->id}}">{{$noterastenae->notesrelated}}</option>

                                @endforeach

                            </select>
                          </div>

                          <div class="col-md-3" style="display: flex;">
                                    <a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                </div>

                        </div>
                    </div>
              </div>
              <div class="form-group " id="" >
                  <label class="control-label col-md-2 text-right"><strong>Employer :</strong></label>
                  <div class="col-md-10">

                      <select class="form-control bankdetails_id" name="noteemployerid" id="noteemployerid2" style="width: 100%" id="note_bankids">

                          <?php $employer = DB::table('bank_lender_contact_userinfos')->where('contact_type','Employer')->get(); ?>

                          <option>Select</option>

                          @foreach ($employer as $employee)
                            <option value="{{ $employee->b_v_o_id }}" @if($emp->id == $employee->b_v_o_id) selected @endif>{{ $employee->contact_nametype }} 
                                {{ $employee->contact_first_name }} {{ $employee->contact_last_name }}</option>
                        @endforeach

                      </select>

                  </div>
              </div>
            <div class="form-group noteclientid2" id="noteclientid" style="display:none;">
                <label class="control-label col-md-2 text-right"><strong>Client :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="" class="form-control" value="" readonly="">
                    <input type="hidden"  name="noteclientid" id="noteclientid1">
                </div>
            </div>
            
            <div class="form-group noteotherid2" id="noteotherid" style="display:none;">
              <label class="control-label col-md-2 text-right"><strong>Other :</strong></label>
              <div class="col-md-10">
                <input type="text" class="form-control" name="noteotherid" id="noteotherid1">
              </div>
            </div>
            <div class="form-group" >
                <label class="control-label col-md-2 text-right"><strong>With Whom :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="withwhomnote" class="form-control" id="withwhomnotes">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Types of Note:</strong></label>
                <div class="col-md-10">
                  <select class="form-control" name="notesrelatedcat" id="notesrelatedcat2" required>
                      <option value="Permenant Note">Permenant Note</option>
                      <option value="Temporary Note">Temporary  Note</option>
                  </select>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Note:</strong></label>
                <div class="col-md-10">
                  <textarea rows="3" cols="12" class="form-control" name="notes" id="notes2"> </textarea>
                </div>
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <div class="button-box">
                  <ul>
                    <li>
                      <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save" style="margin-bottom: 0;">
                    </li>
                    <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a></li>
                  </ul>
                </div>
              </div>
            </div>
</div>

</div>


</div>

</form>

</div>

</div>

<!--Modal Notes Add End-->

<div class="modal fade" id="addtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="addmonthdpayment">Title </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="title_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;">
                
                  <div class="col-xs-12">
                      <input type="text"  name="title" id="titleadd" class="form-control"
                          placeholder="Title"  style="text-align: left;margin-left: 2px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul style="margin-top: 5px;">
                        <li><input type="submit" value="Save" class="btn_new_save btn-primary1 " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>
@php
$Titles =  DB::table('fin_title')->orderby('title','asc')->get();
@endphp
<div class="modal fade" id="listtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($Titles as $Title)
            
            <li id="per_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{ ucwords(strtoupper($Title->title))}}
                <div class="per_right">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$Title->id}}' data-periodname='{{$Title->title}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                  <a  class="delete2" data-id="{{$Title->id}} =" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>
                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->
        <div class="modal-body">
            <div id="servs1111">
            <table id="titlesTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($Titles as $Title)
                        <tr id="per_{{$Title->id}}">
                            <td>{{ ucwords(strtoupper($Title->title)) }}</td>
                            <td style="text-align: center; vertical-align: middle;">
                             <div style="display: inline-flex; align-items: center;">
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
                                class="basicExampleModal2_update123"
                                data-id="{{ $Title->id }}"
                                data-periodname="{{ $Title->title }}">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="#" class="delete22"
                                data-id="{{ $Title->id }}" style="margin-left: 10px;">
                                    <i class="fa fa-trash"></i>
                                </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>

        <div class="modal-footer">
          <div class="col-xs-12">
            

          </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_title">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="hidden" id="update_titleid" name="update_titleid"  class="form-control" value="" />
               <input type="text" id="update_titles" name="updatetitle"  class="form-control" />
            </div>
            <div class="modal-footer">
              <div class="col-xs-12">
                <div class="button-box">
                   <ul style="margin-top: 0;">
                      <li>
                         <button type="button" id="" class="addopt2_update btn_new_save" style="margin: 0;">Save</button>
                      </li>
                      <li>
                         <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                      </li>
                   </ul>
                </div>
              </div>
            </div>
         </form>
      </div>
   </div>
</div>

        <!--Modal Notes Update Start-->



        <div id="notesModal" class="modal fade" role="dialog">



            <div class="modal-dialog" style="width:850px;">



                <form method="post" class="form-horizontal" enctype="multipart/form-data"
                    action="{{ route('common.updatenote') }}">


                    {{ csrf_field() }}


                    <!-- Modal content-->



                    <div class="modal-content">



                        <div class="modal-header" >



                            <button type="button" style="position: absolute;right: 10px;top: 6px;" class="close" data-dismiss="modal">&times;</button>



                            <h4 class="modal-title"> Note</h4>



                        </div>



                        <div class="modal-body">



                            <div style="max-width:700px; margin:0px auto;">



                                <div class="row mt-3" style="margin-top:20px;">

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-5 text-right"
                                                    style="width:132px;"><strong>Date:</strong></label>

                                                <div class="col-md-6" style="padding-left:12px!important;">

                                                    <!--<input type="text" class="form-control effective_date2"/>-->

                                                    <input type="hidden" name="NoteID" id="NoteID">

                                                    <input type="text" name="notedate" id="date2"
                                                        class="form-control" value="{{ date('m/d/Y') }}"
                                                        placeholder="Date" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-4 text-right"
                                                    style="width:130px;"><strong>Day:</strong></label>

                                                <div class="col-md-6">

                                                    <input type="text" name="noteday" id="day2"
                                                        class="form-control" placeholder="Day"
                                                        value="{{ date('l') }}" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-3"
                                                    style="width:130px;"><strong>Time:</strong></label>

                                                <div class="col-md-5">

                                                    <input type="text" name="notetime" id="time2"
                                                        class="form-control" value="{{ date('g:i a') }}"
                                                        placeholder="Time" readonly>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                <div class="row mt-3">

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-5 text-right"
                                                    style="width:130px;"><strong>Select:</strong></label>

                                                <div class="col-md-6" style="padding-left:15px!important;">

                                                    <select class="form-control fsc-input notetype_user" readonly
                                                        name="notetype_user" id="notetype_user1"
                                                        style="pointer-events: none; appearance:none;">

                                                        <option value="Employer">Employer</option>

                                                    </select>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-7">

                                        <div class="form-group">

                                            <div class="row">

                                                <label class="control-label col-md-3 text-right"><strong>Related to
                                                        :</strong></label>

                                                <div class="col-md-6">

                                                    <select class="form-control" name="notenotesrelatedname"
                                                        id="noterelated1" required>

                                                        <option>Select</option>

                                                        @foreach ($NotesNames as $notesRelated)
                                                            <option value="{{ $notesRelated->id }}">
                                                                {{ $notesRelated->notesrelated }}</option>
                                                        @endforeach

                                                    </select>

                                                </div>

                                                <div class="col-md-3" style="display: flex;">
                                                    <a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
                                                    <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                <div class="form-group noteclientid2" id="noteclientid" style="display:none;">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Client :</strong></label>

                                        <div class="col-md-9">

                                            <select class="form-control" name="noteclientid" id="noteclientid1">

                                                <option>Select</option>

                                                @foreach ($listclient as $client)
                                                    <option value="{{ $client->id }}">{{ $client->first_name }}
                                                        {{ $client->middle_name }} {{ $client->last_name }}</option>
                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                </div>



                                <div class="form-group noteemployeeuserid2" id="noteemployeeuserid"
                                    style="display:none;">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Employee/User:</strong></label>

                                        <div class="col-md-9">

                                            <select class="form-control" name="noteemployeeuserid"
                                                id="noteemployeeuserid1">

                                                <option>Select</option>

                                                @foreach ($listemployeeuser as $employee)
                                                    <option value="{{ $employee->id }}">{{ $employee->firstName_1 }}
                                                        {{ $employee->middleName_1 }} {{ $employee->lastName_1 }}</option>
                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group notevendorid2" id="noteemployerid3">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Employer :</strong></label>

                                        <div class="col-md-9">
                                        <?php $employer = DB::table('bank_lender_contact_userinfos')->where('contact_type','Employer')->get(); ?>

                                            <select class="form-control " name="noteemployerid" id="noteemployerid1"
                                                style="width: 100%">

                                                <option>Select</option>

                                                @foreach ($employer as $employee)
                                                    <option value="{{ $employee->b_v_o_id }}" @if($emp->id == $employee->b_v_o_id) selected @endif>{{ $employee->contact_nametype }} 
                                                        {{ $employee->contact_first_name }} {{ $employee->contact_last_name }}</option>
                                                @endforeach

                                            </select>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-group" >
                                    <label class="control-label col-md-2 text-right" style="padding-right: 7px !important;"><strong>With Whom :</strong></label>
                                    <div class="col-md-9 pr-0" style=" padding-left: 8px;">
                                        <input type="text" name="withwhomnote" class="form-control" id="withwhomnote1">
                                    </div>
                                </div>

                                <div class="form-group noteotherid2" id="noteotherid" style="display:none;">

                                    <div class="row">

                                        <label class="control-label col-md-3 text-right"
                                            style="width:130px;"><strong>Other :</strong></label>

                                        <div class="col-md-9">

                                            <input type="text" class="form-control" name="noteotherid"
                                                id="noteotherid1">

                                        </div>

                                    </div>

                                </div>







                                <div class="form-group">



                                    <div class="row">



                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>Types
                                                of Note:</strong></label>



                                        <div class="col-md-9">



                                            <select class="form-control" name="notesrelatedcat" id="notesrelatedcat1"
                                                required>



                                                <option>Permenant Note</option>



                                                <option>Temporary Note</option>



                                            </select>



                                        </div>



                                    </div>



                                </div>







                                <div class="form-group">



                                    <div class="row">



                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>



                                        <div class="col-md-9" style="">



                                            <textarea rows="3" cols="12" class="form-control" name="notes" id="notes1"> </textarea>



                                        </div>



                                    </div>



                                </div>







                                <div class="form-group">



                                    <div class="row">



                                        <label class="control-label col-md-3"
                                            style="width:130px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>



                                        <div class="col-md-2">



                                            <input class="btn_new_save btn-primary1" id="recInsert2" type="submit"
                                                name="submit" value="Save">



                                        </div>



                                        <div class="col-md-2">

                                        <a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-left: 0 !important;">Cancel</a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="modal-footer">


                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!--Modal Notes Update End-->

        <div class="modal fade" id="basicExampleModal3insurance" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header">



                        <h5 class="modal-title" id="exampleModalLabel">Insurance</h5>



                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                            <span aria-hidden="true">&times;</span>



                        </button>



                    </div>



                    <form action="" method="post" id="ajaxi">



                        {{ csrf_field() }}



                        <div class="modal-body">



                            <input type="text" id="newopti" name="newopti" class="form-control"
                                placeholder="Insurance Company  Name" />



                        </div>



                        <div class="modal-footer">



                            <button type="button" id="addopti" class="btn btn-primary">Save</button>



                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



                        </div>



                    </form>



                </div>



            </div>



        </div>







        <div class="modal fade" id="basicExampleModalinsurance" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header" style="background:#038ee0;">



                        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Insurance
                            Company<button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                <span aria-hidden="true">&times;</span>



                            </button>



                        </h4>



                    </div>



                    <div class="modal-body" style="background:#ffff99;padding:0px !important;">



                        <div class="curency curency_ref" id="div">



                            @foreach ($insurance as $cur)
                                <div id="cur_{{ $cur->id }}" class="col-md-12"
                                    style="border:1px solid;background:#ffff99;">



                                    <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">



                                        <a class="delete3" style="color:#000;"
                                            id="{{ $cur->id }}">{{ $cur->insurance_company }}



                                            <span class="pull-right"><i class="fa fa-trash btn btn-danger"
                                                    style="padding:6px!important;"></i></span></a>



                                    </div>



                                </div>
                            @endforeach



                        </div>



                    </div>



                    <div class="modal-footer" style="text-align:center;">



                        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>



                    </div>



                </div>



            </div>



        </div>



        <div class="modal fade" id="basicExampleModalUtilities" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header">



                        <h5 class="modal-title" id="exampleModalLabel">Utilities</h5>



                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                            <span aria-hidden="true">&times;</span>



                        </button>



                    </div>



                    <form action="" method="post" id="ajax3">



                        {{ csrf_field() }}



                        <div class="modal-body">



                            <input type="text" id="newopt" name="newopt" class="form-control"
                                placeholder="Utilities Name" />



                        </div>



                        <div class="modal-footer">



                            <button type="button" id="addopt3" class="btn btn-primary">Save</button>



                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



                        </div>



                    </form>



                </div>



            </div>



        </div>



        <div class="modal fade" id="basicExampleModal_utilities" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header" style="background:#038ee0;">



                        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">
                            Utilities<button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                <span aria-hidden="true">&times;</span>



                            </button>



                        </h4>



                    </div>



                    <div class="modal-body" style="background:#ffff99;padding:0px !important;">



                        <div class="curency curency_ref" id="div">



                            @foreach ($utilities as $cur)
                                <div id="cur_{{ $cur->id }}" class="col-md-12"
                                    style="border:1px solid;background:#ffff99;">



                                    <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">



                                        <a class="delete2" style="color:#000;"
                                            id="{{ $cur->id }}">{{ $cur->utilitiesname }}



                                            <span class="pull-right"><i class="fa fa-trash btn btn-danger"
                                                    style="padding:6px!important;"></i></span></a>



                                    </div>



                                </div>
                            @endforeach



                        </div>



                    </div>



                    <div class="modal-footer" style="text-align:center;">



                        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>



                    </div>



                </div>



            </div>



        </div>











        <script>
            $(document).ready(function()



                {



                    $(document).on('click', '.delete2', function()



                        {



                            var id = $(this).attr('id');



                            if (confirm("Are you sure you want to Delete this data?"))



                            {



                                $.ajax({



                                    url: "{{ route('removeutilities.removeutilitiess') }}",



                                    mehtod: "get",



                                    data: {
                                        id: id
                                    },



                                    success: function(data)



                                    {



                                        // alert(data);



                                        $('#cur_' + id).remove();



                                        $("#vendor_product").load(" #vendor_product > *");



                                        window.location.reload();



                                    }



                                })



                            } else



                            {



                                return false;



                            }



                        });



                    $(document).ready(function() {



                        //serviceprovide,otherbusiness



                        var other_business = "<?= $emp->categorys ?>";





                        if (other_business == "COAM Master License") {



                            $('.how_bank').hide();



                            $('.COAM_Master_no').show();



                        } else {



                            $('.how_bank').show();



                            $('.COAM_Master_no').hide();



                        }



                        var thiss = $('.entitys').val();







                        if (thiss == 'Business')



                        {



                            $('.categoryshow').hide();



                            $('.businessshow').show();







                            $('.showinsurance').hide();



                            $('.showutility').hide();



                            $('.categorys2').attr('required', false);



                            $('#business_catagory_name').attr('required', true);



                        } else if (thiss == 'Other Business')



                        {



                            $('.categoryshow').show();



                            $('.businessshow').hide();







                            $('.showutility').hide();



                            $('.showinsurance').hide();



                            $('.categorys2').attr('required', true);



                            $('#business_catagory_name').attr('required', false);



                        } else



                        {



                            $('.categorys2').attr('required', false);



                            $('#business_catagory_name').attr('required', false);



                            $('.categoryshow').hide();



                            $('.businessshow').hide();



                            $('.showinsurance').hide();



                            $('.showutility').hide();











                        }











                        var categorys2 = $('.categorys2').val();



                        if (categorys2 == 'Utility')



                        {



                            $('.showutility').show();



                            $('.showinsurance').hide();







                        } else if (categorys2 == 'Insurance')



                        {



                            $('.showutility').hide();



                            $('.showinsurance').show();



                        } else if (categorys2 == 'COAM Master License')



                        {



                            $('.COAM_Master_no').show();



                            $('.how_bank').hide();



                            $('.categorys2').attr('required', true);



                        } else



                        {



                            $('.showutility').hide();



                            $('.showinsurance').hide();



                            $('.COAM_Master_no').hide();



                            $('.how_bank').show();



                            $('.categorys2').attr('required', false);



                        }











                    });



                    $(document).on('change', '.entitys', function()



                        {



                            //serviceprovide,otherbusiness



                            var thiss = $(this).val();



                            if (thiss == 'Business')



                            {



                                $('.categoryshow').hide();



                                $('.businessshow').show();







                                $('.showinsurance').hide();



                                $('.showutility').hide();



                                $('.categorys2').attr('required', false);



                                $('#business_catagory_name').attr('required', true);



                            } else if (thiss == 'Other Business')



                            {



                                $('.categoryshow').show();



                                $('.businessshow').hide();







                                $('.showutility').hide();



                                $('.showinsurance').hide();



                                $('.categorys2').attr('required', true);



                                $('#business_catagory_name').attr('required', false);



                            } else



                            {



                                $('.categorys2').attr('required', false);



                                $('#business_catagory_name').attr('required', false);



                                $('.categoryshow').hide();



                                $('.businessshow').hide();



                                $('.showinsurance').hide();



                                $('.showutility').hide();







                            }



                        });











                    $(document).on('click', '.delete3', function()



                        {



                            var id = $(this).attr('id');



                            if (confirm("Are you sure you want to Delete this data?"))



                            {



                                $.ajax({



                                    url: "{{ route('removeinsurance.removeinsurances') }}",



                                    mehtod: "get",



                                    data: {
                                        id: id
                                    },



                                    success: function(data)



                                    {



                                        // alert(data);



                                        $('#cur_' + id).remove();



                                        $("#vendor_product").load(" #vendor_product > *");



                                        window.location.reload();



                                    }



                                })



                            } else



                            {



                                return false;



                            }



                        });







                    $(function() {



                        $('#addopt3').click(function() { //alert();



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



                                url: "{!! route('utilities.utilitiess') !!}",



                                dataType: "json",



                                data: $('#ajax3').serialize(),



                                success: function(data) {



                                    alert('Successfully Added');



                                    $('#vendor_product').append('<option value=' + newopt +
                                        '>' + newopt + '</option>');



                                    $("#div").load(" #div > *");



                                    $("#newopt").val('');



                                    window.location.reload();



                                },



                                error: function(data) {



                                    alert("Error")



                                }



                            });







                            $('#basicExampleModalUtilities').modal('hide');



                        });



                    });







                    $(function() {



                        $('#addopti').click(function() { //alert();



                            var newopt = $('#newopti').val();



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



                                url: "{!! route('insurance.insurances') !!}",



                                dataType: "json",



                                data: $('#ajaxi').serialize(),



                                success: function(data) {



                                    alert('Successfully Added');



                                    $('#vendor_product').append('<option value=' + newopt +
                                        '>' + newopt + '</option>');



                                    $("#div").load(" #div > *");



                                    $("#newopti").val('');



                                    window.location.reload();



                                },



                                error: function(data) {



                                    alert("Error")



                                }



                            });







                            $('#basicExampleModal3insurance').modal('hide');



                        });



                    });



                    $(document).on('change', '.categorys2', function()



                        {



                            var thiss = $(this).val();



                            if (thiss == 'Utility')



                            {



                                $('.showutility').show();



                                $('.showinsurance').hide();







                            } else if (thiss == 'Insurance')



                            {



                                $('.showutility').hide();



                                $('.showinsurance').show();



                            } else if (thiss == 'COAM Master License') {



                                $('.COAM_Master_no').show();



                                $('.how_bank').hide();



                                $('.categorys2').attr('required', true);



                            } else



                            {



                                $('.showutility').hide();



                                $('.showinsurance').hide();



                                $('.COAM_Master_no').hide();



                                $('.how_bank').show();



                                $('.categorys2').attr('required', false);



                            }







                        });



                    $('.type_user').on('change', function()



                        {



                            //otherid,clientid,employeeuserid,vendorid



                            //Client,EE-User,Vendor,Other



                            var thisss = $('.type_user').val();



                            if (thisss == 'Client')



                            {



                                $('#clientid').show();



                                $('#employeeuserid').hide();



                                $('#vendorid').hide();



                                $('#otherid').hide();



                            } else if (thisss == 'EE-User')



                            {



                                $('#clientid').hide();



                                $('#employeeuserid').show();



                                $('#vendorid').hide();



                                $('#otherid').hide();



                            } else if (thisss == 'Vendor')



                            {



                                $('#clientid').hide();



                                $('#employeeuserid').hide();



                                $('#vendorid').show();



                                $('#otherid').hide();



                            } else if (thisss == 'Other')



                            {



                                $('#clientid').hide();



                                $('#employeeuserid').hide();



                                $('#vendorid').hide();



                                $('#otherid').show();



                            }



                        });



                });







            $('.notetype_user').on('change', function()



                {



                    //otherid,clientid,employeeuserid,vendorid



                    //Client,EE-User,Vendor,Other



                    var thisss = $('.notetype_user').val();



                    if (thisss == 'Client')



                    {



                        $('#noteclientid').show();



                        $('#noteemployeeuserid').hide();



                        $('#notevendorid').hide();



                        $('#noteotherid').hide();



                    } else if (thisss == 'EE-User')



                    {



                        $('#noteclientid').hide();



                        $('#noteemployeeuserid').show();



                        $('#notevendorid').hide();



                        $('#noteotherid').hide();



                    } else if (thisss == 'Vendor')



                    {



                        $('#noteclientid').hide();



                        $('#noteemployeeuserid').hide();



                        $('#notevendorid').show();



                        $('#noteotherid').hide();



                    } else if (thisss == 'Other')



                    {



                        $('#noteclientid').hide();



                        $('#noteemployeeuserid').hide();



                        $('#notevendorid').hide();



                        $('#noteotherid').show();



                    }



                });
        </script>



        <script type="text/javascript">
            $(".notesID").click(function()



                {



                    var ids = $(this).attr('data-id');



                    //alert(ids);



                    $("#notesid").val(ids);



                    $('#notesModal').modal('show');



                    //console.log(ids);           



                    $.get('{!! URL::to('getNotesemp') !!}?documentid=' + ids, function(data)



                        {



                            //console.log(data);exit;



                            if (data == "")



                            {







                            } else



                            {



                                //console.log(data.id);exit;



                                $('#NoteID').val(data.id);



                                $('#creattiondate1').val(data.creattiondate);



                                $('#noteday1').val(data.noteday);



                                $('#notetime1').val(data.notetime);



                                $('#notetype_user1').val(data.notetype_user);



                                $('#noteclientid1').val(data.noteclientid);



                                $('#noteemployeeuserid1').val(data.noteemployeeuserid);



                                $('#notevendorid1').val(data.notevendorid);



                                $('#noteotherid1').val(data.noteotherid);



                                $('#noterelated1').val(data.noterelated);

                                $('#withwhomnote1').val(data.withwhomnote);


                                $('#notesrelatedcat1').val(data.notesrelatedcat);



                                $('#notes1').val(data.notes);


                                












                                var thisss = $('#notetype_user1').val();



                                if (thisss == 'Client')



                                {



                                    $('.noteclientid2').show();



                                    $('.noteemployeeuserid2').hide();



                                    $('.notevendorid2').hide();



                                    $('.noteotherid2').hide();



                                } else if (thisss == 'EE-User')



                                {



                                    $('.noteclientid2').hide();



                                    $('.noteemployeeuserid2').show();



                                    $('.notevendorid2').hide();



                                    $('.noteotherid2').hide();



                                } else if (thisss == 'Vendor')



                                {



                                    $('.noteclientid2').hide();



                                    $('.noteemployeeuserid2').hide();



                                    $('.notevendorid2').show();



                                    $('.noteotherid2').hide();



                                } else if (thisss == 'Other')



                                {



                                    $('.noteclientid2').hide();



                                    $('.noteemployeeuserid2').hide();



                                    $('.notevendorid2').hide();



                                    $('.noteotherid2').show();



                                }







                            }















                        });



                });











            $(".conversationID").click(function()



                {



                    var ids = $(this).attr('data-id');



                    //alert(ids);



                    $("#conversationid").val(ids);



                    $('#conversationModal').modal('show');



                    //console.log(ids);           



                    $.get('{!! URL::to('getConversationdataemp') !!}?documentid=' + ids, function(data)



                        {



                            //console.log(data);exit;



                            if (data == "")



                            {







                            } else



                            {



                                //console.log(data.id);exit;



                                $('#CovID').val(data.id);



                                $('#creattiondate1').val(data.creattiondate);



                                $('#day1').val(data.day);



                                $('#time1').val(data.time);



                                $('#type_user1').val(data.type_user);



                                $('#clientid1').val(data.clientid);



                                $('#employeeuserid1').val(data.employeeuserid);



                                $('#vendorid1').val(data.vendorid);



                                $('#otherid1').val(data.otherid);



                                $('#conrelatedname1').val(data.conrelatedname);



                                $('#condescription1').val(data.condescription);



                                $('#connotes1').val(data.connotes);





                                var thisss = $('#type_user1').val();



                                if (thisss == 'Client')



                                {



                                    $('.clientid2').show();



                                    $('.employeeuserid2').hide();



                                    $('.vendorid2').hide();



                                    $('.otherid2').hide();



                                } else if (thisss == 'EE-User')



                                {



                                    $('.clientid2').hide();



                                    $('.employeeuserid2').show();



                                    $('.vendorid2').hide();



                                    $('.otherid2').hide();



                                } else if (thisss == 'Vendor')



                                {



                                    $('.clientid2').hide();



                                    $('.employeeuserid2').hide();



                                    $('.vendorid2').show();



                                    $('.otherid2').hide();



                                } else if (thisss == 'Other')



                                {



                                    $('.clientid2').hide();



                                    $('.employeeuserid2').hide();



                                    $('.vendorid2').hide();



                                    $('.otherid2').show();



                                }

                            }



                        });



                });
        </script>







        <script>
            $('.js-example-tags').select2({

                tags: true,

                tokenSeparators: [",", " "]

            });



            $(".ext").mask("99999");

            $("#federal_id").mask("99-9999999");

            $("#contact_number11").mask("a999999");

            $(".ext").mask("99339");

            $("#zip").mask("99999");

            $("#company_zip").mask("99999");

            $("#second_zip").mask("99999");

            $('#motelephoneile1').mask("(999) 999-9999");

            $('#motelephoneile').mask("(999) 999-9999");

            $('#mobile_1').mask("(999) 999-9999");

            $('#contact_fax').mask("(999) 999-9999");

            $('#business_fax').mask("(999) 999-9999");
        </script>





        <script>
            $(document).ready(function() {



                $(document).on('change', '#business_catagory_name', function()



                    {



                        //console.log('htm');



                        var id = $(this).val();



                        $.get('{!! URL::to('getRequest_1') !!}?id=' + id, function(data)



                            {



                                if (data == "")



                                {



                                    //  $('#business_catagory_name_4').hide();



                                } else



                                {



                                    //  $('#business_catagory_name_4').show();



                                }



                                $('#image1').empty();







                                $.each(data, function(index, subcatobj)



                                    {



                                        $('#image1').append('<img src="/public/category/' + subcatobj
                                            .business_cat_image + '" alt="" class="img-responsive">');



                                    })



                            });



                    });



            });











            $(document).ready(function() {



                $(document).on('change', '#accountcode', function()



                    {



                        //console.log('htm');



                        var id = $(this).val();



                        $.get('{!! URL::to('getAccountcode') !!}?id=' + id, function(data)



                            {



                                $('#account_name').val('');



                                $('#account_belongs_to').val('');



                                $.each(data, function(index, subcatobj)



                                    {



                                        $('#account_name').val(subcatobj.account_name);



                                        $('#account_belongs_to').val(subcatobj.account_belongs_to);



                                    })



                            });



                    });



            });







            $(document).ready(function() {







                $(".phone").keypress(function(e) {



                    if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {



                        return false;



                    }



                    var curchr = this.value.length;



                    var curval = $(this).val();



                    if (curchr == 3 && curval.indexOf("(") <= -1) {



                        $(this).val("(" + curval + ")" + " ");



                    } else if (curchr == 4 && curval.indexOf("(") > -1) {



                        $(this).val(curval + ")-");



                    } else if (curchr == 5 && curval.indexOf(")") > -1) {



                        $(this).val(curval + "-");



                    } else if (curchr == 9) {



                        $(this).val(curval + "-");



                        $(this).attr('maxlength', '14');



                    }



                });



            });
        </script>







        <script type="text/javascript"></script>







        <script>
            $(document).ready(function() {



                $("select#status").change(function() {



                    var selectedCountry = $(this).children("option:selected").val();



                    var color = $("option:selected", this).attr("class");



                    $("#status").attr("class", color).addClass("form-control1 fsc-input");



                });



            });
        </script>



        <script>
            $(document).on("change", ".numeric1", function() {



                var sum = 0;



                $(".numeric1").each(function() {



                    sum += +$(this).val().replace("%", "");



                    var num = parseFloat($(this).val());



                    $(this).val(num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "%");



                    //$(".numeric2").val(num.toFixed(2)); 



                });



                if (sum > 100)



                {



                    $(".total").val(sum.toFixed(2) + "%");



                    $('.btn-primary1').addClass("disabled");



                    $('#t1').show();



                } else if (sum < 100)



                {



                    $(".total").val(sum.toFixed(2) + "%");



                    $('.btn-primary1').addClass("disabled");



                    $('#t1').show();



                } else if (sum = 100)



                {



                    $(".total").val(sum.toFixed(2) + "%");



                    $('.btn-primary1').removeClass("disabled");



                    $('#t1').hide();











                } else



                {



                    $(".total").val(sum.toFixed(2) + "%");



                    $('.btn-primary1').removeClass("disabled");



                }



            });
        </script>







        <?php ?>







        <script>
            var date = $('#ext2_1').val();



            $('#mobiletype_1').on('change', function() {







                if (this.value == 'Home')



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
            var date = $('#ext1').val();



            $('#telephoneNo1Type').on('change', function() {







                if (this.value == 'Office')



                {



                    document.getElementById('ext1').removeAttribute('readonly');



                    $('#ext1').val();



                } else if (this.value == 'Business')



                {



                    document.getElementById('ext1').removeAttribute('readonly');



                    $('#ext1').val();



                } else



                {



                    document.getElementById('ext1').readOnly = true;



                    $('#ext1').val('');



                }



            });



            $('#contact_telephoneNo1Type').on('change', function() {

               if (this.value != ""){
               $('.error44').hide();
               }

                if (this.value == 'Office')

                {

                    document.getElementById('contact_ext1').removeAttribute('readonly');

                    $('#contact_ext1').val();
                    



                } else if (this.value == 'Manager')

                {

                    document.getElementById('contact_ext1').removeAttribute('readonly');

                    $('#contact_ext1').val();
                    



                } else if (this.value == 'Business')

                {

                    document.getElementById('contact_ext1').removeAttribute('readonly');

                    $('#contact_ext1').val();
                    





                } else

                {

                    document.getElementById('contact_ext1').readOnly = true;

                    $('#contact_ext1').val('');
                    



                }

            });



            $('#contact_telephoneNo2Type').on('change', function() {



                if (this.value == 'Home')

                {

                    document.getElementById('contact_ext2').removeAttribute('readonly');

                    $('#contact_ext2').val();

                } else

                {

                    document.getElementById('contact_ext2').readOnly = true;

                    $('#contact_ext2').val('');

                }

            });
        </script>



        <script>
            var date = $('#ext2').val();



            $('#telephoneNo2Type').on('change', function() {







                if (this.value == 'Office')



                {



                    document.getElementById('ext2').removeAttribute('readonly');



                    $('#ext2').val();



                } else if (this.value == 'Business')



                {



                    document.getElementById('ext2').removeAttribute('readonly');



                    $('#ext2').val();



                } else



                {



                    document.getElementById('ext2').readOnly = true;



                    $('#ext2').val('');



                }



            })
        </script>











        <script>
            var date = $('#ext2_2').val();



            $('#mobiletype_2').on('change', function() {







                if (this.value == 'Home')



                {



                    document.getElementById('ext2_2').removeAttribute('readonly');



                    $('#ext2_2').val();



                } else



                {



                    document.getElementById('ext2_2').readOnly = true;



                    $('#ext2_2').val('');



                }



            })
        </script>







        <script>
            $.ajaxSetup({



                headers: {



                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')



                }



            });







            $(function() {



                $('#addopt').click(function() { //alert();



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



                        url: "{!! route('product.productss') !!}",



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



            });











            $(document).ready(function() {



                $(document).on('click', '.delete', function() {



                    var id = $(this).attr('id');



                    if (confirm("Are you sure you want to Delete this data?"))



                    {



                        $.ajax({



                            url: "{{ route('removeproduct.removeproducts') }}",



                            mehtod: "get",



                            data: {
                                id: id
                            },



                            success: function(data)



                            {



                                // alert(data);



                                location.reload();



                                $('#cur_' + id).remove();



                                $("#vendor_product").load(" #vendor_product > *");



                                reload();



                            }



                        })



                    } else



                    {



                        return false;



                    }



                });



            });
        </script>



        <div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header">



                        <h5 class="modal-title" id="exampleModalLabel">Product</h5>



                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                            <span aria-hidden="true">&times;</span>



                        </button>



                    </div>



                    <form action="" method="post" id="ajax">



                        {{ csrf_field() }}



                        <div class="modal-body">



                            <input type="text" id="newopt" name="newopt" class="form-control"
                                placeholder="Product Name" />



                        </div>



                        <div class="modal-footer">



                            <button type="button" id="addopt" class="btn btn-primary">Save</button>



                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



                        </div>



                    </form>



                </div>



            </div>



        </div>



        <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">



            <div class="modal-dialog" role="document">



                <div class="modal-content">



                    <div class="modal-header" style="background:#038ee0;">



                        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">
                            Product<button type="button" class="close" data-dismiss="modal" aria-label="Close">



                                <span aria-hidden="true">&times;</span>



                            </button></h4>







                    </div>



                    <div class="modal-body" style="background:#ffff99;padding:0px !important;">



                        <div class="curency curency_ref" id="div">



                            @foreach ($products1 as $cur)
                                <div id="cur_{{ $cur->id }}" class="col-md-12"
                                    style="border:1px solid;background:#ffff99;">



                                    <div class="col-md-12" style="margin-top: 7px;margin-bottom:5px;">







                                        <a class="delete" style="color:#000;"
                                            id="{{ $cur->id }}">{{ $cur->productname }}







                                            <span class="pull-right"><i class="fa fa-trash btn btn-danger"
                                                    style="padding:6px!important;"></i></span></a>



                                    </div>



                                </div>
                            @endforeach



                        </div>



                    </div>



                    <div class="modal-footer" style="text-align:center;">



                        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary"
                            data-dismiss="modal">Close</button>



                    </div>



                </div>



            </div>



        </div>

        <script type="text/javascript">
            $('.myModalcontactinfopopup').click(function(argument) {

                $('.contactaddedittitle').html('Add');

                $('#myModalcontactinfopopup').modal('show');



                $('form#addorupdatecontactform').trigger("reset");

                $('form#addorupdatecontactform select, form input[type=checkbox]').trigger("change");

            });

            $('.addorupdateresetmodal').click(function(argument) {

                $('form#addorupdatecontactform').trigger("reset");

                $('form#addorupdatecontactform select, form input[type=checkbox]').trigger("change");

            });
        </script>

        <script type="text/javascript">
            $(".addcontactinfo").click(function() {

                $('.displaycontactinfo').show();

                $('.addcontact').val('1');

            });

            $(".closecontactinfo").click(function() {

                $('.displaycontactinfo').hide();

                $('.addcontact').val('');

            });





            $('.myModalcontactinfopopup').on('click', function() {

                // $('#full_page_loader').show();



                var stid = $(this).attr('data-stid');

                var contacttype = $(this).attr('data-contacttype');

                $('#contacttype').html(contacttype);

                $('.contactaddedittitle').html('Add');



                if (contacttype == "Primary") {

                    $('.same_as_b_address').show();

                } else {

                    $('.same_as_b_address').hide();

                }



            });







            $('.edit_button_contactdetail').on('click', function() {

                // $('#full_page_loader').show();

                var id = $(this).attr('data-id');

                var stid = $(this).attr('data-stid');

                var contacttype = $(this).attr('data-contacttype');

                $('#contacttype').html(contacttype);

                $('.contactaddedittitle').html('Edit');



                if (contacttype == "Primary") {

                    $('.same_as_b_address').show();

                } else {

                    $('.same_as_b_address').hide();

                }



                $.ajax({

                    url: "{{ route('employer.empgetcontactdata') }}",

                    mehtod: "get",

                    data: {
                        id: id,
                        stid: stid
                    },

                    success: function(data) {

                        console.log(data);

                        var json = JSON.stringify(data);

                        var parsed = JSON.parse(json);

                        //alert(parsed.mobiletype); 

                        $('#myModalcontactinfopopup').modal('show');

                        $('#stid').val(stid);

                        $('#contacttype').html(contacttype);

                        $('#ccid').val(data.id);

                        $('#contact_nametype').val(data.contact_nametype);

                        $('#contact_title').val(data.title);

                        $('#contact_first_name').val(data.contact_first_name);

                        $('#contact_middle_name').val(data.contact_middle_name);

                        $('#contact_last_name').val(data.contact_last_name);

                        $('#contact_address').val(data.contact_address);

                        $('#contact_address1').val(data.contact_address1);

                        $('#contact_city').val(data.contact_city);

                        $('#contact_state').val(data.contact_state);

                        $('#contact_zip').val(data.contact_zip);

                        $('#contact_telno1').val(data.contact_telno1);

                        $('#contact_telno2').val(data.contact_telno2);

                        contact_telephoneNo1Type = $('#telephoneNo1Type').val();

                        $('#contact_telephoneNo1Type').val(contact_telephoneNo1Type);

                        contact_telephoneNo2Type = $('#telephoneNo2Type').val();

                        $('#contact_telephoneNo2Type').val(contact_telephoneNo2Type);

                        contact_ext1 = $('#ext1').val();

                        $('#contact_ext1').val(contact_ext1);

                        contact_ext2 = $('#ext2').val();

                        $('#contact_ext2').val(contact_ext2);

                        $('#contact_email').val(data.contact_email);


                        if (data.same_as_b_address == 1) {

                            $('#faxbli3').prop('checked', true);



                        } else {

                            $('#faxbli3').prop('checked', false);

                        }



                        if (data.same_as_b_telephone == 1) {

                            $('#bill1').prop('checked', true);



                        } else {

                            $('#bill1').prop('checked', false);

                        }



                        if (data.same_as_b_email == 1) {

                            $('#bill3').prop('checked', true);



                        } else {

                            $('#bill3').prop('checked', false);

                        }

                        $('#full_page_loader').hide();
                        $('.error1').hide('');
                        $('.error2').hide('');
                        $('.error3').hide('');
                        $('.error44').hide('');
                        $('.error5').hide('');

                    }

                });

            });

            $(document).ready(function() {

                $("#contactnumber").mask("(999) 999-9999");

                $('#addorupdatecontactform').validate({});

                $('#conversation_sheet').validate({});







                //console.log('htm');

                var id = $('#bank_countryId').val();





                if (id == 233) {

                    $("#contactnumber").mask("(999) 999-9999");

                    $("#support_contactnumber").mask("(999) 999-9999");

                    $("#csr_contactnumber").mask("(999) 999-9999");

                    $("#zip").mask("99999");

                } else if (id == 101) {

                    $("#contactnumber").mask("9999999999");

                    $("#support_contactnumber").mask("9999999999");

                    $("#csr_contactnumber").mask("9999999999");

                    $("#zip").mask("999999");

                }

                $.get('{!! URL::to('/getcountywise_state') !!}?id=' + id, function(data)

                    {

                        $('#bankstate').empty();



                        $('#bankstate').append('<option value="">Select</option>');

                        $.each(data, function(index, subcatobj)

                            {

                                var bankstate = "<?= $emp->stateId ?>";



                                if (bankstate == subcatobj.state) {

                                    var Selected = "Selected";

                                }

                                $('#bankstate').append('<option value="' + subcatobj.state + '" ' + Selected +
                                    '>' + subcatobj.state + '</option>');



                            })



                    });





                $(document).on('change', '#bank_countryId', function()

                    {

                        //console.log('htm');

                        var id = $(this).val();





                        if (id == 233) {

                            $("#contactnumber").mask("(999) 999-9999");

                            $("#support_contactnumber").mask("(999) 999-9999");

                            $("#csr_contactnumber").mask("(999) 999-9999");

                            $("#zip").mask("99999");

                        } else if (id == 101) {

                            $("#contactnumber").mask("9999999999");

                            $("#support_contactnumber").mask("9999999999");

                            $("#csr_contactnumber").mask("9999999999");

                            $("#zip").mask("999999");

                        }

                        $.get('{!! URL::to('/getcountywise_state') !!}?id=' + id, function(data)

                            {

                                $('#bankstate').empty();

                                $('#contact_state').empty();

                                $('#bankstate').append('<option value="">Select</option>');

                                $('#contact_state').append('<option value="">Select</option>');

                                $.each(data, function(index, subcatobj)

                                    {

                                        $('#bankstate').append('<option value="' + subcatobj.state + '">' +
                                            subcatobj.state + '</option>');



                                    })



                            });



                    });

            });

            // $('.employeeuserid').select2();

            // $('.clientid').select2();

            // $('.vendorid').select2();
        </script>



        <script>
            function FillBilling(f) {

                if (f.billingtoo.checked == true) {



                    var business_fax = $('#business_fax').val();

                    $('#contact_fax').val(business_fax);

                } else

                {

                    $('#contact_fax').val('');

                }

            }

            function emailbl12(f) {

                if (f.emailbli2.checked == true)
                {
                    var email_1 = $('#email').val();
                    $('#contact_email').val(email_1);
                    $('#contact_email').attr('readonly', 'readonly');
                } else
                {
                    $('#contact_email').val('');
                    $('#contact_email').removeAttr('readonly');
                }

            }



            function FillBilling123(f) {

                if (f.billingtoo123.checked == true) {

                    contact_telephoneNo1Type = $('#telephoneNo1Type').val();



                    contact_telno1 = $('#motelephoneile').val();

                    $('#contact_telno1').val(contact_telno1);
                    $('#contact_telno1').attr('readonly', 'readonly');

                    contact_telephoneNo1Type = $('#telephoneNo1Type').val();

                    $('#contact_telephoneNo1Type').val(contact_telephoneNo1Type);
                    $('#contact_telephoneNo1Type').attr('readonly', 'readonly');
                    $('#contact_telephoneNo1Type').css('appearance', 'none');
                    $('#contact_telephoneNo1Type').prop('disabled', true);

                    contact_ext1 = $('#ext1').val();

                    $('#contact_ext1').val(contact_ext1);

                    contact_telno2 = $('#motelephoneile1').val();

                    $('#contact_telno2').val(contact_telno2);
                    $('#contact_telno2').attr('readonly', 'readonly');

                    contact_telephoneNo2Type = $('#telephoneNo2Type').val();

                    $('#contact_telephoneNo2Type').val(contact_telephoneNo2Type);
                    $('#contact_telephoneNo2Type').attr('readonly', 'readonly');
                    $('#contact_telephoneNo2Type').css('appearance', 'none');
                    $('#contact_telephoneNo2Type').prop('disabled', true);

                    contact_ext2 = $('#ext2').val();

                    $('#contact_ext2').val(contact_ext2);
                
                } else

                {

                    $('.showcontactmanager1').hide();

                    $('.showcontactmanager2').hide();



                    $('#showcontactmanager1').hide();

                    $('#showcontactmanager2').hide();



                    $('#contact_telno1').val('');
                    $('#contact_telno1').removeAttr('readonly');

                    $('#contact_telephoneNo1Type').val('');
                    $('#contact_telephoneNo1Type').removeAttr('readonly');
                    $('#contact_telephoneNo1Type').css('appearance', '');
                    $('#contact_telephoneNo1Type').prop('disabled', false);

                    $('#contact_ext1').val('');

                    $('#contact_telno2').val('');
                    $('#contact_telno2').removeAttr('readonly');

                    $('#contact_telephoneNo2Type').val('');
                    $('#contact_telephoneNo2Type').removeAttr('readonly');
                    $('#contact_telephoneNo2Type').css('appearance', '');
                    $('#contact_telephoneNo2Type').prop('disabled', false);

                    $('#contact_ext2').val('');



                }

            }



            function faxbli233(f) {

                if (f.faxbli3.checked == true) {

                    contact_address1 = $('#address').val();



                    $('#contact_address').val(contact_address1);

                    $('#contact_address').attr('readonly', 'readonly');



                    contact_address2 = $('#address1').val();

                    $('#contact_address1').val(contact_address2);

                    $('#contact_address1').attr('readonly', 'readonly');





                    city_1 = $('#city').val();

                    $('#contact_city').val(city_1);

                    $('#contact_city').attr('readonly', 'readonly');





                    state_1 = $('#bankstate').val();

                    $('#contact_state').val(state_1);

                    $('#contact_state').css("pointer-events", "none");

                    $('#contact_state').css('appearance', 'none');

                    $('#contact_state').attr('readonly', 'readonly');







                    zip_1 = $('#zip').val();

                    $('#contact_zip').val(zip_1);

                    $('#contact_zip').attr('readonly', 'readonly');



                } else {



                    $('#contact_address').val('');

                    $('#contact_address').removeAttr('readonly');



                    $('#contact_address1').val('');

                    $('#contact_address1').removeAttr('readonly');



                    $('#contact_city').val('');

                    $('#contact_city').removeAttr('readonly');



                    $('#contact_state').val('');

                    $('#contact_state').css("pointer-events", "");

                    $('#contact_state').css('appearance', '');

                    $('#contact_state').removeAttr("readonly");



                    $('#contact_zip').val('');

                    $('#contact_zip').removeAttr('readonly');

                }

            }

            function getValidFederalID(e) {
                //check-by-federalId
                const _token = $('#registrationForm input[name="_token"]').val();
                $.ajax({
                    url: "{{ route('check-by-federalId') }}",
                    method: "POST",
                    data: {
                        federal_id: e.value,
                        _token
                    },
                    success: function(data) {
                        if (data == '1') {
                            $('#federal_id_error_div').append(
                                '<b class="text-danger">Federal ID already available.</b>')
                            $('#registrationForm input[type="submit"]').prop('disabled', true);
                        } else {
                            $('#federal_id_error_div').html('')
                            $('#registrationForm input[type="submit"]').prop('disabled', false);
                        }
                    },
                    error: (error) => {
                        $('#federal_id_error_div').html('')
                        $('#registrationForm input[type="submit"]').prop('disabled', false);
                        console.log('>ee>', error);
                    }
                });
            }


            $(document).ready(function () {

    $('#add_update_adminnotes_form').validate();
    $('#addorupdatecontactform').validate();

});

$('.adminnotes_modal').click(function (argument) {
 $('.adminnote_distitle').html('Add');
 $('#adminnotes_modal').modal('show');
 $('#client_notes_ids').val('{{$emp->id}}');
  $('#client_panel_by').val('customer');
});

$('.edit_adminnotes').on('click',function() {
 
    $("#add_update_adminnotes_form")[0].reset();
    $('#full_page_loader').show();
    $('.error22').hide();
    var id = $(this).attr('data-id');
    var stid = $(this).attr('data-stid');
    $('.adminnote_distitle').html('Edit');
    $.ajax({
       url: "{{route('res.getadmin_note')}}", 
       mehtod: "get",
       data: {id: id,stid:stid},
       success: function (data) {
         
          var json = JSON.stringify(data);
          var parsed = JSON.parse(json);
         
          $('#adminnotes_modal').modal('show');
          $('#subject').val(parsed.subject);
          $('#notesadmin').val(data.notes);
          $('#notes_cid').val(parsed.id);
          $('#note_type').val(parsed.type);
          // $('#notes_cid').val('1');
         

$('#full_page_loader').hide();
}
});
});
$('#contact_last_name').keyup(function(e) {
	$('.error1').hide();
});
$('#contact_address').keyup(function(e) {
	$('.error2').hide();
});
$('#contact_zip').keyup(function(e) {
	$('.error3').hide();
});
$('#contact_email').keyup(function(e) {
	$('.error5').hide();
});
$('#notesadmin').keyup(function(e) {
	$('.error22').hide();
});
</script>
<script>
$(".addnoteaddbank").click(function (){
        $('#notesModaladdbank').modal('show');
      });

      $(document).ready(function () {
    $('#addtitle').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#title_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var titleadd = $('#titleadd').val();
        
        if(titleadd != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#contact_title').append('<option value="' + titleadd + '" id="per_' + data.id + '">' + titleadd + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#titleadd').val('');

                    $('#addtitle').modal('hide');
                    $("#servs1111").load(" #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });
});
$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_titleid = $('#update_titleid').val();
        var updatetitle = $('#update_titles').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_titleid': update_titleid,
                'updatetitle': updatetitle
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Title updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#per_' + update_titleid).text(updatetitle);

                        $('#basicExampleModal2_update123').modal('hide');
                } else {
                    console.error('Error updating method of payment');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.basicExampleModal2_update123' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#update_titleid').val(id);
    $('#update_titles').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.delete22', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('ftitle.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + Id).remove(); // Remove the list item from the DOM
                        $("#servs1111").load(" #servs1111 > *");
                    } else {
                        console.error('Error deleting record');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        }
    });
});
</script>

<script>
    $(document).ready(function() {
        $('#titlesTable').DataTable({
            pageLength: 10,
            lengthChange: false,
            ordering: false,
            info: true
        });
    });
</script> 

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#emp_contact_table').DataTable({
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
            var table = $('#temporarynote_banktable').DataTable({
                dom: 'frtlip', 
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
            });

            var table = $('#permenantnotes').DataTable({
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
            var table = $('#contact_info_table').DataTable({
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


@endsection()   
