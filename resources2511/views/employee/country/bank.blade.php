@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<!-- MAIN -->

<style>


    .box.box-success {
   border-color: #58aae0;
    }
    .box {
    position: relative;
    border-radius: 3px;
    background: #ffffff;
    border: 2px solid #d2d6de;
    margin-bottom: 20px;
    width: 100%;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    }

    .panel .panel-body-form {
    width: 100%;
    float: left;
    background: #fafafa;
    padding-top: 10px;
    border: 1px dotted #DDD;
    }

    #sampleTableState0_wrapper > .dt-buttons {
        margin-right: 120px;
    }
    #sampleTableCounty_wrapper > .dt-buttons {
        margin-right: 130px;
    }
    #sampleTableCity_wrapper > .dt-buttons {
        margin-right: 110px;
    }
    #sampleTableCountry_wrapper > .top > .dt-buttons {
        margin-bottom: 10px;
        margin-right: 140px;
    }
    #sampleTableCity_info {
        width: 50% !important;
    }
    #sampleTableState0_info {
        width: 50% !important;
    }
    .dataTables_length, .dataTables_info {
        width: 25% !important;
        display: inline-block;
    }
    .Div_No {

        padding: 5px !important;

        width: 30px !important;

    }



    .Div_Code {

        padding: 5px !important;

        width: 12% !important;

    }

    .nav-justified>li>a {

        font-size: 20px;

        padding: 5px 0;

        padding-top: 3px;

        line-height: 25px;

    }

    .form-tab-title h4 {

        font-size: 18px;

    }

    /*.content-wrapper{

        margin-top: 30px !important;

    }*/

    .add-state-btn {

        position: static !important;

        margin-top: 0px !important;

        float: right !important;

    }

    .nav-tabs {

        padding: 4px 4px 4px 4px !important;

    }

    .nav-tabs>li>a:first-child {

        margin: 0px 2px 0 2px !important;

        border-radius: 10px !important;

    }

    .nav-tabs.nav-justified {

        border-radius: 15px !important;

        border: 1px solid #3fb1ff !important;

    }

    .form-tab-title {

        width: 60%;

        margin-left: auto !important;

        margin-right: auto !important;

        float: initial !important;

        margin-top: 0px !important;

        margin-bottom: 5px !important;

    }

    .buttons-copy {

        display: none;

    }

    .panel .panel-body-form {

        padding-top: 0px !important;

    }

    .dt-buttons {

        margin-bottom: 0px !important;

    }

    .btn {

        padding: 5px 15px !important;

    }

    .btn-action {

        margin: 0 0px 0 0 !important;

    }

    .add-state-btn {

        margin-right: 10% !important;

    }

    .box-header>.fa,
    .box-header>.glyphicon,
    .box-header>.ion,
    .box-header .box-title {

        margin: 8px;

    }

    .box-header>.box-tools {

        position: absolute;

        right: 10px;

        top: 15px;

    }

    .panel-title {
    font-size: 20px;
}

    .btn-primary {

        background-color: #52b6ef !important;

        border-color: #52b6ef !important;

    }

    .fa-edit {

        color: #0f4cc5 !important;

    }

    .fa-trash {

        color: #ef1010 !important;

        padding: 0px;

    }

    .buttons-copy {

        display: none;

    }

    .btn-action {

        background: transparent !important;

    }

    .pull-right-add {
    left: 75% !important;
    padding-left: 228px;
    top: 105px;
}


    .top {

        display: flex;

        justify-content: space-between;

    }

    .bottom {

        display: flex;

        justify-content: space-between;

    }



    .table>tbody>tr>th,
    .table>tfoot>tr>th,
    .table>thead>tr>th {

        line-height: 1 !important;

        padding: 5px !important;

    }

    .table>tbody>tr>td,
    .table>tfoot>tr>td,
    .table>thead>tr>td {

        line-height: 0.7 !important;

        padding: 3px 5px !important;

        height: 15px !important;

    }

    .noExport {

        width: 100px !important;

    }
    .dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
        margin-bottom: 10px;
    }
    #sampleTableCountry_filter {
        margin-bottom: 3px !important;
    }
    /* === */

        div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
        div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
        .dt-buttons img {width: 25px;}
        .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
        table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
        /* .dt-buttons {margin-bottom: 10px;margin-right: 150px;} */
        .add-btns {
            float: right;
            padding-right: -20px;
            margin-bottom: 27px;
            position: relative;
            z-index: 1;
            right: 8px;
            top: 8px;
        }

        /* #country .add-btns {
            position: absolute;
            right: 25px;
            top: 110px;
        } */

        //.add-btns > a{margin-right: 0 !important;}
        .nav-tabs {display: flex; align-items: center;flex-wrap: wrap;row-gap: 5px;}
        #myTab.nav-tabs > li{width: 25% !important; }

        @media (max-width: 991px) {
            #addCity .form-group .col-md-3,#editCity  .form-group .col-md-3{text-align: left !important;}
        }

        @media (max-width: 600px) {
            .dt-buttons{margin-right: 0;}
            .add-btns{margin-bottom: 10px;}
            .top{ flex-wrap: wrap; row-gap: 5px;flex-direction: column-reverse;}
        }

        @media (max-width:550px) {
            .dataTables_filter{width: 100%;}
            .dt-buttons{width: 100%;text-align: right;}
            #myTab.nav-tabs > li { width: 100% !important;margin-bottom: 0;}
        }

        @media (max-width:380px) {
            .dt-buttons {margin-right: 0px;}
            .add-btns {margin-bottom: 10px;}
        }

.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
</style>

<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>

<div class="main">

    <!-- MAIN CONTENT -->

    <section class="content-header">

        <h1 class="panel-title"> Country / State / County<span style="float:right;">Add / View / Edit</span></h1>

    </section>

    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

    <?php

    $state = '';

    $url = explode('#', $_SERVER['REQUEST_URI']);

    $state = isset($url[1]) ?? '';

    ?>

<section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

                    <div id="exTab2 " class="tab-form box-header">

                       @php
                            $city_active = '';
                            $state_active = '';
                            $county_active = '';
                            $country_active = 'active';

                            if (request('tab') == 'city') {
                                $city_active = 'active';
                                $country_active = '';
                            }

                            if (request('tab') == 'state') {
                                $state_active = 'active';
                                $country_active = '';
                            }

                            if (request('tab') == 'county') {
                                $county_active = 'active';
                                $country_active = '';
                            }
                        @endphp

                        <ul class="nav nav-tabs nav-tabs1 nav-justified " id="myTab">

                            <li class="{{$country_active}}"> <a href="#country" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> Country </a> </li>

                            <li class="{{$state_active}}"> <a href="#state" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> State </a> </li>

                            <li class="{{$county_active}}"> <a href="#county" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> County </a> </li>

                            <li class="{{$city_active}}"> <a href="#City" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> City </a> </li>

                        </ul>

                        <div class="tab-content">

                            <div class="tab-pane {{$country_active}}" id="country">

                                <div class="form-tab-title">

                                    <h4>List of Country</h4>

                                </div>

                                <div class="">



                                    <div class="col-md-12">



                                        <div class="row">

                                            @if ( session()->has('success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                                            @endif

                                        </div>



                                    </div>


                                    <!-- <div class="add-btns">
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp">Add Country</a>
                                        @else
                                     @if($userrights->emp_add_county_rights=='1')
                                        <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp">Add Country</a>
                                     @endif
                                    @endif
                                    </div> -->
                                    
                                    <div class="add-btns" style="position: relative;margin: 0px;">
                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                    <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp" style="position: absolute;right: -9px;">Add Country</a>
                                    @else
                                    @if($userrights->emp_add_county_rights=='1')
                                    <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp" style="position: absolute;right: -9px;">Add Country</a>
                                    @endif
                                    @endif
                                    </div>

                                    <div class="col-md-12" style="padding: 5px;">

                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCountry">


                                                <thead>

                                                    <tr>

                                                        <th style="text-align:center;    width: 5%;padding:5px;"># </th>

                                                        <th style="text-align:center;">Country Name</th>

                                                        <th style="text-align:center;width: 11%;padding:5px;">Country Code</th>

                                                        <!--<th style="text-align:center;">Country ID</th>-->

                                                        <th style="text-align:center;width:10%" class="noExport">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach($bankmaster as $bank)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index+1}}</td>

                                                        <td>{{$bank->name}}</td>

                                                        <td style="text-align:center;">{{$bank->code}}</td>

                                                        <!--<td>{{$bank->countryid}}</td>-->

                                                        <td>
                                                         <div style="display: flex;justify-content: center;gap: 5px;">

                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                <a class="btn-action" href="{{route('empcountry.edit',$bank->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                @else
                                                                @if($userrights->emp_edit_county_rights=='1')
                                                                <a class="btn-action" href="{{route('empcountry.edit',$bank->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                @endif
                                                                @endif

                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                <?php
                                                                  $country_used_count = \App\Models\Product::where('country', $bank->code)->count();
                                                                ?>
                                                                @if($country_used_count == 0)
                                                                
                                                                  <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                   {event.preventDefault(); document.getElementById('delete-id-{{$bank->id}}').submit(); } else{event.preventDefault(); }" href="{{route('bank.destroy',$bank->id)}}">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                    @else
                                                                      <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                @endif

                                                                <form action="{{ route('empcountry.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">

                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                </form>
                                                                @else
                                                                @if($userrights->emp_delete_county_rights=='1')

                                                                <?php
                                                                  $country_used_count = \App\Models\Product::where('country', $bank->code)->count();
                                                                ?>
                                                                @if($country_used_count == 0)
                                                                
                                                                  <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                   {event.preventDefault(); document.getElementById('delete-id-{{$bank->id}}').submit(); } else{event.preventDefault(); }" href="{{route('bank.destroy',$bank->id)}}">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                    @else
                                                                      <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                @endif

                                                                <form action="{{ route('empcountry.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">

                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                </form>

                                                                    @endif
                                                                    @endif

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



                            <div class="tab-pane fade {{$state_active}}" id="state">

                                <div class="form-tab-title">

                                    <h4>List of State</h4>

                                </div>



                                <div class="panel-body-form">



                                    <div class="col-md-12">



                                        <div class="row">

                                            @if ( session()->has('state-success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('state-success') }}</div>

                                            @endif



                                        </div>



                                    </div>



                                    @foreach($countryaster as $key=>$bank)



                                    <!-- code for late listing -->

                                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                        <div class="box box-success collapsed-box">

                                            <div class="box-header with-border">

                                                <?php $statecount = DB::table('statemaster')->where('countrycode', '=', $bank->code)->count(); ?>

                                                <h3 class="box-title col-sm-6"> {{$bank->name}} ({{$statecount}})



                                                </h3>

                                                <div id="flip" class="flip-box row" style="position: relative;">

                                                    <button type="button" onclick="getStateId({{$key}});" class="btn btn-box-tool" style="position: absolute;right: 11px;top: 6px;" data-widget="collapse"><i class="fa fa-plus"></i> </button>

                                                </div>

                                            </div>



                                            <div id="panel" class="box-body no-padding" style="display: none;">

                                                <div>

                                                    <div class="col-md-12" style="padding: 5px;">

                                                        <div class="table-responsive">

                                                            <table class="table table-bordered getTableState" data-id="{{$key}}" id="sampleTableState{{$key}}">

                                                                <div class="add-btns">

                                                                   @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a href='{{url("employee/empstate/create")}}' class="btn btn-primary add_new_emp">Add State</a>
                                                                    @else
                                                                    @if($userrights->emp_add_county_rights=='1')
                                                                    <a href='{{url("employee/empstate/create")}}' class="btn btn-primary add_new_emp">Add State</a>
                                                                    @endif
                                                                    @endif
                                                                </div>

                                                                <thead>

                                                                    <tr>

                                                                        <th style="width: 25px; !important;padding:5px;">No.</th>

                                                                        <th style="width:40% !important;">Code</th>

                                                                        <th style="text-align:center !important;width:700px !important;">State Name </th>

                                                                        <th style="width: 12% !important;" class="noExport"><label style="visibility: hidden;">Act</label>Action<label style="visibility: hidden;">Act</label></th>



                                                                    </tr>



                                                                </thead>



                                                                <tbody>

                                                                    <tr>

                                                                        <?php

                                                                        $i = 1;



                                                                        $tr_count = round($statecount / 3);

                                                                        $statemaster = DB::table('statemaster')->where('countrycode', '=', $bank->code)->get();

                                                                        ?>

                                                                        @foreach($statemaster as $bank1)

                                                                        <td style="text-align:center;">{{$loop->index+1}}</td>

                                                                        <td style="text-align:center;">{{$bank1->code}}</td>

                                                                        <td style="text-align:left !important;">{{$bank1->name}}</td>

                                                                        <td class="action" >

                                                                        <div style="display: flex; justify-content: center; ">

                                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                                <a class="btn-action" style="margin:0;" href="{{route('empstate.edit',$bank1->id)}}">
                                                                                    <i class="fa fa-edit" style="color: #0f4cc5;"></i>
                                                                                </a>
                                                                                @else
                                                                                 @if($userrights->emp_edit_county_rights=='1')
                                                                                 <a class="btn-action" style="margin:0;" href="{{route('empstate.edit',$bank1->id)}}">
                                                                                    <i class="fa fa-edit" style="color: #0f4cc5;"></i>
                                                                                </a>
                                                                                @endif
                                                                                @endif
                                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                                <?php

                                                                                $state_used_count = \App\Models\ProductStateMaster::where('state_code', $bank1->code)->count();

                                                                                ?>

                                                                                @if($state_used_count == 0)

                                                                                <a class="btn-action" style="width:20px !important; height:20px; padding-top:0px; padding-left: 0px;" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                      {event.preventDefault(); document.getElementById('delete-id-{{$bank1->id}}').submit(); } else{event.preventDefault(); }" href="{{route('empstate.destroy',$bank1->id)}}">
 
                                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                                </a>
                                                                                @else
                                                                                  <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                                @endif

                                                                                <form action="{{ route('empstate.destroy',$bank1->id) }}" method="post" style="display:none" id="delete-id-{{$bank1->id}}">

                                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                                </form>
                                                                                @else
                                                                                @if($userrights->emp_delete_county_rights=='1')
                                                                                <?php

                                                                                $state_used_count = \App\Models\ProductStateMaster::where('state_code', $bank1->code)->count();

                                                                                ?>

                                                                                @if($state_used_count == 0)

                                                                                <a class="btn-action" style="width:20px !important; height:20px; padding-top:0px; padding-left: 0px;" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                      {event.preventDefault(); document.getElementById('delete-id-{{$bank1->id}}').submit(); } else{event.preventDefault(); }" href="{{route('empstate.destroy',$bank1->id)}}">
 
                                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                                </a>
                                                                                @else
                                                                                      <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                                @endif

                                                                                <form action="{{ route('empstate.destroy',$bank1->id) }}" method="post" style="display:none" id="delete-id-{{$bank1->id}}">

                                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                                </form>
                                                                                @endif
                                                                                @endif

                                                                                </div>

                                                                        </td>

                                                                    </tr>

                                                                    <?php

                                                                    if ($i % 3 == 0) {

                                                                    ?><tr>

                                                                        <?php

                                                                    }

                                                                    $i++;

                                                                    //  }} 

                                                                        ?>

                                                                        @endforeach

                                                                        </tr>

                                                                </tbody>



                                                            </table>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    @endforeach

                                </div>

                            </div>

                            <div class="tab-pane {{$county_active}}" id="county">

                                <div class="form-tab-title">

                                    <h4>List of County</h4>

                                </div>

                                <div class="">

                                    <div class="col-md-12" style="padding: 5px;">

                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCounty">

                                                <div class="add-btns">

                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                    <a href='{{ url("employee/emptaxstate/create") }}' class="btn btn-primary add_new_emp">Add County</a>
                                                    @else
                                                    @if($userrights->emp_add_county_rights=='1')
                                                    <a href='{{ url("employee/emptaxstate/create") }}' class="btn btn-primary add_new_emp">Add County</a>
                                                @endif
                                                @endif 
                                                </div>

                                                <thead>

                                                    <tr role="row">

                                                        <th style="text-align: center;width: 6%;">No</th>

                                                        <th style="width: 10%;text-align: center !important;">State</th>

                                                        <th style="text-align: center; width: 290.922px;">County</th>

                                                        <th style="text-align: center;width: 15%;">County Code</th>

                                                        <th style="text-align: center; width: 47.2969px;padding:5px;" class="noExport">Action</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach($price as $bus)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index + 1}}</td>

                                                        <td style="text-align:center;">{{$bus->state}}</td>

                                                        <td>{{$bus->county}}</td>

                                                        <td style="text-align:center;">{{$bus->countycode}}</td>

                                                        <td style="text-align:center;">
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{route('emptaxstate.edit', $bus->id)}}" style="padding: 5px;"><i class="fa fa-edit"></i></a>
                                                            @else
                                                            @if($userrights->emp_edit_county_rights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{route('emptaxstate.edit', $bus->id)}}" style="padding: 5px;"><i class="fa fa-edit"></i></a>   
                                                            @endif
                                                        @endif
  
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <form action="{{ route('emptaxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">

                                                                {{csrf_field()}} {{method_field('DELETE')}}

                                                            </form>

                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                           @else
                                                           @if($userrights->emp_delete_county_rights=='1')     
                                                           <form action="{{ route('emptaxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('DELETE')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                            @endif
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

                            <div class="tab-pane {{$city_active}}" id="City">

                                <div class="form-tab-title">

                                    <h4>List of City</h4>

                                </div>

                                <div class="panel-body-form">

                                    <div class="col-md-12">

                                        <div class="row">

                                            @if ( session()->has('city-success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('state-success') }}</div>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="col-md-12" style="padding: 5px;">



                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCity">

                                                <div class="add-btns">

                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                    <a href='javascript:void(0)' data-toggle="modal" data-target="#addCity" class="btn btn-primary add_new_emp">Add City</a>
                                                    @else
                                                @if($userrights->emp_add_county_rights=='1')
                                                <a href='javascript:void(0)' data-toggle="modal" data-target="#addCity" class="btn btn-primary add_new_emp">Add City</a>
                                                @endif
                                                @endif

                                                </div>

                                                <thead>

                                                    <tr role="row">

                                                        <th style="text-align: center; width: 10px;">No</th>

                                                        <th style="width: 300px; text-align: center !important;">City</th>

                                                        <th style="text-align: center; width: 300px;">County</th>

                                                        <th style="text-align: center;">Zip Code</th>

                                                        <th style="text-align: center; padding:5px;" class="noExport">Action</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach($citymaster as $city)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index + 1}}</td>

                                                        <td>{{$city->city}}</td>

                                                        <td>{{$city->county}}</td>

                                                        <td style="text-align:center;">{{$city->zipcode}}</td>

                                                        <td style="text-align:center;">

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" style="background:transparent padding: 5px;" href="javascript:void(0)" onclick="getCity({{ $city->id }})" data-id="{{ $city->id }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                        @if($userrights->emp_edit_county_rights=='1')
                                                        <a class="btn-action btn-view-edit" style="background:transparent padding: 5px;" href="javascript:void(0)" onclick="getCity({{ $city->id }})" data-id="{{ $city->id }}"><i class="fa fa-edit"></i></a>
                                                        @endif
                                                        @endif

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <form action="{{ route('empcountry.deleteCity', $city->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('POST')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                                @else
                                                                @if($userrights->emp_delete_county_rights=='1')
                                                                <form action="{{ route('empcountry.deleteCity', $city->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('POST')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                                @endif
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

            </div>

        </div>

    </div>

    @else

    @if($userrights->emp_view_county_rights=='1')

    <div class="main-content">

        <div class="container-fluid">

            <div class="">

                <div class=" box box-success">

                    <div id="exTab2 " class="tab-form box-header">

                        @php
                            $city_active = '';
                            $state_active = '';
                            $county_active = '';
                            $country_active = 'active';

                            if (request('tab') == 'city') {
                                $city_active = 'active';
                                $country_active = '';
                            }

                            if (request('tab') == 'state') {
                                $state_active = 'active';
                                $country_active = '';
                            }

                            if (request('tab') == 'county') {
                                $county_active = 'active';
                                $country_active = '';
                            }
                        @endphp
                        <ul class="nav nav-tabs nav-tabs1 nav-justified " id="myTab">

                            <li class="{{$country_active}}"> <a href="#country" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> Country </a> </li>

                            <li class="{{$state_active}}"> <a href="#state" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> State </a> </li>

                            <li class="{{$county_active}}"> <a href="#county" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> County </a> </li>

                            <li class="{{$city_active}}"> <a href="#City" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true"> City </a> </li>

                        </ul>

                        <div class="tab-content">

                            <div class="tab-pane {{$country_active}}" id="country">

                                <div class="form-tab-title">

                                    <h4>List of Country</h4>

                                </div>

                                <div class="">



                                    <div class="col-md-12">



                                        <div class="row">

                                            @if ( session()->has('success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                                            @endif

                                        </div>



                                    </div>


                                    <div class="add-btns">
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp">Add Country</a>
                                        @else
                                     @if($userrights->emp_add_county_rights=='1')
                                        <a href="{{url('/employee/empcountry/create')}}" class="btn btn-primary add_new_emp">Add Country</a>
                                        @else
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary add_new_emp">Add Country</a>
                                     @endif
                                    @endif
                                    </div>

                                    <div class="col-md-12" style="padding: 5px;">

                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCountry">


                                                <thead>

                                                    <tr>

                                                        <th style="text-align:center;    width: 5%;padding:5px;"># </th>

                                                        <th style="text-align:center;">Country Name</th>

                                                        <th style="text-align:center;width: 11%;padding:5px;">Country Code</th>

                                                        <!--<th style="text-align:center;">Country ID</th>-->

                                                        <th style="text-align:center;width:10% " class="noExport">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>



                                                    @foreach($bankmaster as $bank)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index+1}}</td>

                                                        <td>{{$bank->name}}</td>

                                                        <td style="text-align:center;">{{$bank->code}}</td>

                                                        <!--<td>{{$bank->countryid}}</td>-->

                                                        <td>
                                                            <center>

                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                <a class="btn-action" href="{{route('empcountry.edit',$bank->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                @else
                                                                @if($userrights->emp_edit_county_rights=='1')
                                                                <a class="btn-action" href="{{route('empcountry.edit',$bank->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                @else
                                                                <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                                @endif
                                                                @endif

                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                <?php
                                                                  $country_used_count = \App\Models\Product::where('country', $bank->code)->count();
                                                                ?>
                                                                @if($country_used_count == 0)
                                                                
                                                                  <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                   {event.preventDefault(); document.getElementById('delete-id-{{$bank->id}}').submit(); } else{event.preventDefault(); }" href="{{route('bank.destroy',$bank->id)}}">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                    @else
                                                                      <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                @endif

                                                                <form action="{{ route('empcountry.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">

                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                </form>
                                                                @else
                                                                @if($userrights->emp_delete_county_rights=='1')

                                                                <?php
                                                                  $country_used_count = \App\Models\Product::where('country', $bank->code)->count();
                                                                ?>
                                                                @if($country_used_count == 0)
                                                                
                                                                  <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                   {event.preventDefault(); document.getElementById('delete-id-{{$bank->id}}').submit(); } else{event.preventDefault(); }" href="{{route('bank.destroy',$bank->id)}}">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                @else
                                                                  <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                
                                                                @endif

                                                                <form action="{{ route('empcountry.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">

                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                </form>
                                                                @else
                                                                 <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>
                                                                    @endif
                                                                    @endif
                                                                    
                                                            </center>

                                                        </td>

                                                    </tr>

                                                    @endforeach





                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>



                            </div>



                            <div class="tab-pane {{$state_active}}" id="state">

                                <div class="form-tab-title">

                                    <h4>List of State</h4>

                                </div>



                                <div class="panel-body-form">



                                    <div class="col-md-12">



                                        <div class="row">

                                            @if ( session()->has('state-success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('state-success') }}</div>

                                            @endif



                                        </div>



                                    </div>



                                    @foreach($countryaster as $key=>$bank)



                                    <!-- code for late listing -->

                                    <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                        <div class="box box-success collapsed-box">

                                            <div class="box-header with-border">

                                                <?php $statecount = DB::table('statemaster')->where('countrycode', '=', $bank->code)->count(); ?>

                                                <h3 class="box-title col-sm-6"> {{$bank->name}} ({{$statecount}})



                                                </h3>

                                                <div id="flip" class="flip-box row" >

                                                    <button type="button" onclick="getStateId({{$key}});" class="btn btn-box-tool" style="margin-left: 680px;" data-widget="collapse"><i class="fa fa-plus"></i> </button>

                                                </div>

                                            </div>



                                            <div id="panel" class="box-body no-padding" style="display: none;">

                                                <div>

                                                    <div class="col-md-12" style="padding: 5px;">

                                                        <div class="table-responsive">

                                                            <table class="table table-bordered getTableState" data-id="{{$key}}" id="sampleTableState{{$key}}">

                                                                <div class="add-btns">

                                                                   @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a href='{{url("employee/empstate/create")}}' class="btn btn-primary add_new_emp">Add State</a>
                                                                    @else
                                                                    @if($userrights->emp_add_county_rights=='1')
                                                                    <a href='{{url("employee/empstate/create")}}' class="btn btn-primary add_new_emp">Add State</a>
                                                                    @endif
                                                                    @endif
                                                                </div>

                                                                <thead>

                                                                    <tr>

                                                                        <th style="width: 25px; !important;padding:5px;">No.</th>

                                                                        <th style="width:40% !important;">Code</th>

                                                                        <th style="text-align:center !important;width:700px !important;">State Name </th>

                                                                        <th style="width: 8% !important;" class="noExport">Action</th>



                                                                    </tr>



                                                                </thead>



                                                                <tbody>

                                                                    <tr>

                                                                        <?php

                                                                        $i = 1;



                                                                        $tr_count = round($statecount / 3);

                                                                        $statemaster = DB::table('statemaster')->where('countrycode', '=', $bank->code)->get();

                                                                        ?>

                                                                        @foreach($statemaster as $bank1)

                                                                        <td style="text-align:center;">{{$loop->index+1}}</td>

                                                                        <td style="text-align:center;">{{$bank1->code}}</td>

                                                                        <td style="text-align:left !important;">{{$bank1->name}}</td>

                                                                        <td class="action" style="padding-left: 0px;text-align: center !important;">

                                                                            <span>
                                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                                <a class="btn-action" style="" href="{{route('empstate.edit',$bank1->id)}}">
                                                                                    <i class="fa fa-edit" style="color: #0f4cc5;"></i>
                                                                                </a>
                                                                                @else
                                                                                 @if($userrights->emp_edit_county_rights=='1')
                                                                                 <a class="btn-action" style="" href="{{route('empstate.edit',$bank1->id)}}">
                                                                                    <i class="fa fa-edit" style="color: #0f4cc5;"></i>
                                                                                </a>
                                                                                @endif
                                                                                @endif
                                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                                <?php

                                                                                $state_used_count = \App\Models\ProductStateMaster::where('state_code', $bank1->code)->count();

                                                                                ?>

                                                                                @if($state_used_count == 0)

                                                                                <a class="btn-action" style="height:20px; padding-top:0px; padding-left: 0px;" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                      {event.preventDefault(); document.getElementById('delete-id-{{$bank1->id}}').submit(); } else{event.preventDefault(); }" href="{{route('empstate.destroy',$bank1->id)}}">
 
                                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                                </a>
                                                                                @else
                                                                                  <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>

                                                                                @endif

                                                                                <form action="{{ route('empstate.destroy',$bank1->id) }}" method="post" style="display:none" id="delete-id-{{$bank1->id}}">

                                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                                </form>
                                                                                @else
                                                                                @if($userrights->emp_delete_county_rights=='1')
                                                                                <?php

                                                                                $state_used_count = \App\Models\ProductStateMaster::where('state_code', $bank1->code)->count();

                                                                                ?>

                                                                                @if($state_used_count == 0)

                                                                                <a class="btn-action" style="width:20px !important; height:20px; padding-top:0px; padding-left: 0px;" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                      {event.preventDefault(); document.getElementById('delete-id-{{$bank1->id}}').submit(); } else{event.preventDefault(); }" href="{{route('empstate.destroy',$bank1->id)}}">
 
                                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                                </a>
                                                                                @else
                                                                                  <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  style="margin:0;">

                                                                    <i class="fa fa-trash" style="color: #ef1010;"></i>

                                                                </a>

                                                                                @endif

                                                                                <form action="{{ route('empstate.destroy',$bank1->id) }}" method="post" style="display:none" id="delete-id-{{$bank1->id}}">

                                                                                    {{csrf_field()}} {{method_field('DELETE')}}

                                                                                </form>
                                                                                @endif
                                                                                @endif

                                                                            </span>

                                                                        </td>

                                                                    </tr>

                                                                    <?php

                                                                    if ($i % 3 == 0) {

                                                                    ?><tr>

                                                                        <?php

                                                                    }

                                                                    $i++;

                                                                    //  }} 

                                                                        ?>

                                                                        @endforeach

                                                                        </tr>

                                                                </tbody>



                                                            </table>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    @endforeach

                                </div>

                            </div>

                            <div class="tab-pane {{$county_active}}" id="county">

                                <div class="form-tab-title">

                                    <h4>List of County</h4>

                                </div>

                                <div class="">

                                    <div class="col-md-12" style="padding: 5px;">

                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCounty">

                                                <div class="add-btns">

                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                    <a href='{{ url("employee/emptaxstate/create") }}' class="btn btn-primary add_new_emp">Add County</a>
                                                    @else
                                                    @if($userrights->emp_add_county_rights=='1')
                                                    <a href='{{ url("employee/emptaxstate/create") }}' class="btn btn-primary add_new_emp">Add County</a>
                                                @endif
                                                @endif 
                                                </div>

                                                <thead>

                                                    <tr role="row">

                                                        <th style="text-align: center;width: 6%;">No</th>

                                                        <th style="width: 10%;text-align: center !important;">State</th>

                                                        <th style="text-align: center; width: 290.922px;">County</th>

                                                        <th style="text-align: center;width: 15%;">County Code</th>

                                                        <th style="text-align: center; width: 47.2969px;padding:5px;" class="noExport">Action</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach($price as $bus)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index + 1}}</td>

                                                        <td style="text-align:center;">{{$bus->state}}</td>

                                                        <td>{{$bus->county}}</td>

                                                        <td style="text-align:center;">{{$bus->countycode}}</td>

                                                        <td style="text-align:center;">
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{route('emptaxstate.edit', $bus->id)}}" style="padding: 5px;"><i class="fa fa-edit"></i></a>
                                                            @else
                                                            @if($userrights->emp_edit_county_rights=='1')
                                                            <a class="btn-action btn-view-edit" href="{{route('emptaxstate.edit', $bus->id)}}" style="padding: 5px;"><i class="fa fa-edit"></i></a>   
                                                            @endif
                                                        @endif
  
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <form action="{{ route('emptaxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">

                                                                {{csrf_field()}} {{method_field('DELETE')}}

                                                            </form>

                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                           @else
                                                           @if($userrights->emp_delete_county_rights=='1')     
                                                           <form action="{{ route('emptaxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('DELETE')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                            @endif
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

                            <div class="tab-pane {{$city_active}}" id="City">

                                <div class="form-tab-title">

                                    <h4>List of City</h4>

                                </div>

                                <div class="panel-body-form">

                                    <div class="col-md-12">

                                        <div class="row">

                                            @if ( session()->has('city-success') )

                                            <div class="alert alert-success alert-dismissable">{{session()->get('state-success') }}</div>

                                            @endif

                                        </div>

                                    </div>

                                    <div class="col-md-12" style="padding: 5px;">

                                        <div class="table-responsive">

                                            <table class="table table-bordered" id="sampleTableCity">

                                                <div class="add-btns">

                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                    <a href='javascript:void(0)' data-toggle="modal" data-target="#addCity" class="btn btn-primary add_new_emp">Add City</a>
                                                    @else
                                                @if($userrights->emp_add_county_rights=='1')
                                                <a href='javascript:void(0)' data-toggle="modal" data-target="#addCity" class="btn btn-primary add_new_emp">Add City</a>
                                                @endif
                                                @endif

                                                </div>

                                                <thead>

                                                    <tr role="row">

                                                        <th style="text-align: center; width: 10px;">No</th>

                                                        <th style="width: 300px; text-align: center !important;">City</th>

                                                        <th style="text-align: center; width: 300px;">County</th>

                                                        <th style="text-align: center;">Zip Code</th>

                                                        <th style="text-align: center; padding:5px;" class="noExport">Action</th>
                                                    </tr>

                                                </thead>

                                                <tbody>

                                                    @foreach($citymaster as $city)

                                                    <tr>

                                                        <td style="text-align:center;">{{$loop->index + 1}}</td>

                                                        <td>{{$city->city}}</td>

                                                        <td>{{$city->county}}</td>

                                                        <td style="text-align:center;">{{$city->zipcode}}</td>

                                                        <td style="text-align:center;">

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <a class="btn-action btn-view-edit" style="background:transparent padding: 5px;" href="javascript:void(0)" onclick="getCity({{ $city->id }})" data-id="{{ $city->id }}"><i class="fa fa-edit"></i></a>
                                                            @else
                                                        @if($userrights->emp_edit_county_rights=='1')
                                                        <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getCity({{ $city->id }})" data-id="{{ $city->id }}"><i class="fa fa-edit"></i></a>
                                                        @endif
                                                        @endif

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <form action="{{ route('empcountry.deleteCity', $city->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('POST')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                                @else
                                                                @if($userrights->emp_delete_county_rights=='1')
                                                                <form action="{{ route('empcountry.deleteCity', $city->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                                {{csrf_field()}} {{method_field('POST')}}
                                                            </form>
                                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                                @endif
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

            </div>

        </div>

    </div>

    @else
      <h3>You have no access. Please ask administrator.</h3>
      @endif  
      @endif

</div>

<div id="addCity" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width:650px;">



        <!-- Modal content-->

        <div class="modal-content note" style="max-width:650px;">

            <div class="modal-header icon-header">

                <h4 class="modal-title col-md-4" style="">Add City</h4>

                <button type="button" class="close close-btn" data-dismiss="modal">×</button>

            </div>

            <form action="" method="post" id="addCityForm">

                {{ csrf_field() }}

                <div class="modal-body" style="width:100%">

                    <div class="form-group" style="">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>State : <span class="star-required"></span></label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <select class="form-control bfh-states" placeholder="Select State" data-country="USA" id="city_state" name="city_state" placeholder="State"></select>

                        </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskcity_state error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>City Name : <span class="star-required"></span></label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <input name="city_name" value="" type="text" id="city_name" class="form-control">

                        </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskcity_name
                         error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>County : <span class="star-required"></span></label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <select class="form-control select2" id="city_county" name="city_county">

                                <option value="">Select County</option>

                                @foreach($price as $bus)

                                <option val="{{$bus->county}}">{{$bus->county}}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskcity_county error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Zip Code : <span class="star-required"></span></label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="city_zip" name="city_zip" value="">

                        </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskcity_zip error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Type : <span class="star-required">&nbsp;&nbsp;</span></label></div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <input type="text" value="City" class="form-control" readonly>

                        </div>

                    </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="addCityInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-tab-button">

                        <div class="col-md-9 col-md-offset-3">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="addCityInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel</a></li>
                                </ul>
                            </div>


                            

                        </div>

                    </div> -->

                

            </form>

        </div>

    </div>

</div>



<div id="editCity" class="modal fade" role="dialog">

    <div class="modal-dialog" style="max-width:650px;">



        <!-- Modal content-->

        <div class="modal-content note" style="max-width:650px;">

            <div class="modal-header icon-header">

                <h4 class="modal-title col-md-4" style="">Edit City</h4>

                <button type="button" class="close close-btn" data-dismiss="modal">×</button>

            </div>

            <form action="" method="post" id="editCityForm">

                {{ csrf_field() }}

                <div class="modal-body" style="width:100%;">

                    <input name="editcontactid" value="" type="hidden" placeholder="" id="editcityid" class="form-control">

                    <div class="form-group" style="">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>State : <span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <select class="form-control bfh-states" placeholder="Select State" data-country="USA" id="edit_city_state" name="edit_city_state" placeholder="State"></select>

                        </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>City Name : <span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <input name="edit_city_name" value="" type="text" id="edit_city_name" class="form-control">

                        </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>County : <span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <select class="form-control select2" id="edit_city_county" name="edit_city_county">

                                <option value="">Select County</option>

                                @foreach($price as $bus)

                                <option val="{{$bus->county}}">{{$bus->county}}</option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Zip Code : <span class="star-required"></span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <input type="text" class="form-control" onkeypress="return isNumberKey(event)" id="edit_city_zip" name="edit_city_zip" value="">

                        </div>

                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-3" style="text-align:right;margin-top:5px;"><label>Type : <span class="star-required">&nbsp;&nbsp;</span></label></div>

                        <div class="col-md-9" style="margin-top:5px;">

                            <input type="text" value="City" class="form-control" readonly>

                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col-xs-12">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="editCityInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-tab-button">

                        <div class="col-md-9 col-md-offset-3">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="editCityInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                    <li><a data-dismiss="modal" class="btn btn-danger btn_new_cancel" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel</a></li>
                                </ul>
                            </div>

                        </div>

                    </div> -->

               

            </form>

        </div>

    </div>

</div>
 <div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
<script>
    $('#city_zip').mask('99999');

    $('#edit_city_zip').mask('99999');

    function getCity(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('empcountry.editCityInfo') }}",

            data: {

                id: id

            },

            success: function(data) {

                $('#edit_city_state').val(data['state']);

                $('#edit_city_name').val(data['city']);

                $('#edit_city_zip').val(data['zipcode']);

                $('#edit_city_county').val(data['county']);



                $('#editcityid').val(data['id']);

                $('#editCity').modal('show');

            }

        });

    }



    $(document).ready(function() {

        $(".bfh-states").prepend("<option value=''>Select State</option>");

        $('#editCityInfo').click(function() {

            var valid = $('#editCityForm').valid();

            if (valid)

            {

                var editcityid = $('#editcityid').val();

                var city_state = $('#edit_city_state').val();

                var city_name = $('#edit_city_name').val();

                var city_zip = $('#edit_city_zip').val();

                var city_county = $('#edit_city_county').val();

                if (city_state == null || city_name == null || city_zip == null || city_county == null || city_state == '' || city_name == '' || city_zip == '' || city_county == '') {

                    alert("Please Fill All Required Field");

                    return false;

                } else {

                    $.ajax({

                        url: "{{ route('empcountry.updateCityInfo') }}",

                        type: "post",

                        data: {

                            editcityid: editcityid,

                            city_state: city_state,

                            city_name: city_name,

                            city_zip: city_zip,

                            city_county: city_county

                        },

                        dataType: "json",

                        success: function(response) {

                            $('#editCity').modal('hide');

                            // location.reload();

                            //                            console.log(response);return;

                            if (response['data'] == '1') {

                                $.ajax({

                                    url: "{{ route('ajax-action') }}",

                                    method: "POST",

                                    data: {

                                        message: "Contact updated successfully!"

                                    },

                                    success: function(response) {

                                        // Reload the page after the Ajax request is successful

                                        window.location.href = '{{url("employee/empcountry?tab=city")}}';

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

            }

        });

        $('#addCityInfo').click(function() {

            var valid_check = $('#addCityForm').valid();

            if (valid_check)

            {

                var city_state = $('#city_state').val();

                var city_name = $('#city_name').val();

                var city_county = $('#city_county').val();

                var city_zip = $('#city_zip').val();

                if (city_county == null || city_county == '' || city_zip == null || city_zip == '' || city_name == null || city_name == '' || city_state == null || city_state == '') {

                    alert("Please Fill All Required Field");

                    return false;

                } else {

                    $.ajaxSetup({

                        headers: {

                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                        }

                    });

                    $.ajax({

                        url: "{{ route('empcountry.addCity') }}",

                        type: "post",

                        data: {

                            city_state: city_state,

                            city_name: city_name,

                            city_county: city_county,

                            city_zip: city_zip,

                        },

                        // dataType: "json",

                        success: function(response) {

                            $.ajax({

                                url: "{{ route('ajax-action') }}",

                                method: "POST",

                                data: {

                                    message: "City added successfully!"

                                },

                                success: function(response) {

                                    // Reload the page after the Ajax request is successful

                                    window.location = '{{url("employee/empcountry?tab=city")}}';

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

        $('#addCityForm').validate({

            rules: {

                city_state: {

                    required: true

                },

                city_name: {

                    required: true

                },

                city_county: {

                    required: true

                },

                city_zip: {

                    required: true

                }

            },

            messages: {

                city_state: {

                    required: "This field is required."

                },

                city_name: {

                    required: "This field is required."

                },

                city_county: {

                    required: "This field is required."

                },

                city_zip: {

                    required: "This field is required."

                }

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

        $('#editCityForm').validate({

            rules: {

                edit_city_state: {

                    required: true

                },

                edit_city_name: {

                    required: true

                },

                edit_city_county: {

                    required: true

                },

                edit_city_zip: {

                    required: true

                }

            },

            messages: {

                edit_city_state: {

                    required: "This field is required."

                },

                edit_city_name: {

                    required: "This field is required."

                },

                edit_city_county: {

                    required: "This field is required."

                },

                edit_city_zip: {

                    required: "This field is required."

                }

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

        var hash = window.location.hash;

        var hashNavLink = $('.nav-tabs[href="' + hash + '"]');

        if (hash.split('#')[1] == 'state') {

            $('#country').removeClass('active');

            $('#county').removeClass('active');

            $('#state').addClass('active');

        } else if (hash.split('#')[1] == 'county') {

            $('#country').removeClass('active');

            $('#state').removeClass('active');

            $('#county').addClass('active');

        }


        if (hashNavLink.length === 0) {

            hashNavLink = $('.nav-tabs[href="#country"]');

        }

        hashNavLink.addClass('active');

    });


    function getStateId(id) {

var table2 = $('#sampleTableState1').DataTable({

    dom: 'Bfrtip',
    destroy: true,

    "oLanguage": {
        "sSearch": "Search"
    },

    "columnDefs": [{

            "searchable": true,

            "orderable": true,

            "targets": [1]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0, 2]

        }

    ],

    "order": [
        [1, 'asc']
    ],

    buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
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



table2.on('order.dt search.dt', function() {

    table2.column(0, {
        search: 'applied',
        order: 'applied'
    }).nodes().each(function(cell, i) {

        cell.innerHTML = i + 1;

    });

}).draw();

var table3 = $('#sampleTableState0').DataTable({

    dom: 'Bfrtip',
    destroy: true,

    "oLanguage": {
        "sSearch": "Search"
    },

    "columnDefs": [{

            "searchable": true,

            "orderable": true,

            "targets": [1]

        },
        {

            "searchable": false,

            "orderable": false,

            "targets": [0, 2]

        }

    ],

    "order": [
        [1, 'asc']
    ],

     buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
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



table3.on('order.dt search.dt', function() {

    table3.column(0, {
        search: 'applied',
        order: 'applied'
    }).nodes().each(function(cell, i) {

        cell.innerHTML = i + 1;

    });

}).draw();

}

$('#city_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcity_name').hide();
    });
$('#city_state').change(function(e) {
        $('.purchase_estimate_date-asteriskcity_state').hide();
    });
$('#city_county').change(function(e) {
        $('.purchase_estimate_date-asteriskcity_county').hide();
    });
$('#city_zip').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcity_zip').hide();
    });
</script>

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#sampleTableState123').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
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
            var table = $('#sampleTableCounty').DataTable({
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
            var table = $('#sampleTableCountry').DataTable({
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
            var table = $('#sampleTableCity').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
            });
        });

$(document).ready(function(){
  $("#flip").click(function(){
    $("#panel").slideToggle("slow");
    $("#flip > a").toggleClass("active");
  });
});
</script>
@endsection()