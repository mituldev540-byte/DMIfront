@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
    .btn-primary {
        background-color: #3c8dbc !important;
        border-color: #367fa9 !important;
    }
    ul.curency li {
        border: 1px solid;
        padding: 5px 10px;
        margin-bottom: 7px;
        list-style: none;
    }
    .curency {
    padding: 0;
    }
    .curency li {
    display: flex;
    justify-content: space-between;
    }
    .input-container > ul {	display: flex;	list-style: none;	align-items: center;	flex-wrap: wrap;	row-gap: 5px;	padding: 1px;	margin-top: 47px !important;}
    .input-container > ul > li:nth-child(1) {	margin-right: 10px;width: 80% !important;}
    .table-responsive{    overflow-x: auto !important;}

    @media (max-width:1280px) {
        #basicTeamListModal table {        display: table !important;    }
    }

    @media (max-width:991px) {
        section.content-header.page-title h1 {	text-align: center;	width: 100%;}
        #basicTeamListModal table td > div > div {	display: flex;	justify-content: space-between;	align-items: center;}
        .pm-btn{margin-top: 10px;}
    }
</style>
<style>
    .btn-primary11 {
        background-color: #367fa9;
        border-color: #075387;
        color: #075387;
    }
    input[type="file"] {
        position: absolute;
        top: 0;
        right: 0;
        min-width: 100%;
        min-height: 100%;
        font-size: 100px;
        text-align: right;
        filter: alpha(opacity=0);
        opacity: 0;
        outline: none;
        background: white;
        cursor: inherit;
        display: block;
    }
    .modal-open .modal {
        overflow-x: hidden;
        overflow-y: auto;
    }
    .form-group > .control-label {
        text-align: right;
    }
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        /* border: 1px solid #aaa; */
        border-radius: 4px;
        border: 2px solid #2fa6f2;
        height: 40px;
    }
    .select2-container .select2-selection--single .select2-selection__rendered {
        padding-left: 0px !important;
        padding-top: 2px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        font-size: 16px !important;
        color: #000;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 22px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 6px;
        right: 4px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #000 transparent transparent transparent;
    }
    .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
    }
    .btn-action {
        margin: 0;
    }
    .modal-dialog {
        width: 900px;
        margin: 30px auto;
    }
    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 900px;
        margin: auto;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td {
        padding: 8px 5px !important;
    }
    .table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
		border-left: 1px solid #000;
	}
	.table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
		border-top: 1px solid #000;
	}
	.table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {
		/* border: 1px solid #000 !important; */
	}
    .dt-buttons {
        text-align: right;
    }
    .pull-right-add {
        left: 67% !important;
        width: 30%;
    }
    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }
    .btn-block {
        width: 61% !important;
    }
    .buttons-copy {
        display: none;
    }
    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }
    .fa-trash {
        padding: 0px 5px !important;
    }
    .btn-primary1 {
        background-color: #e0f3ff;
        border-color: #075387;
        color: #075387;
    }
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .dt-buttons img {width: 25px;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    .add-btns {
        float: right;
        padding-right: 165px;
        margin-bottom: -31px;
        position: relative;
        z-index: 1;
    }
    .dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
        margin-bottom: 5px;
    }
    .main-content {
        padding: 15px 0;
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }
    @media (max-width:480px) {
        .dt-buttons {margin-right: 0px;}
        .add-btns {margin-bottom: 10px;}
    }
    .text-right {text-align: right;}
    @media (min-width:992px) {
		#businessname .form-group {display: flex;}
	}
    @media (max-width:991px) {
        .text-right {text-align: left;}
        .add-btns {
            float: unset;
            padding-right: 15px;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
            text-align: right;
        }
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }
    .dataTables_length, .dataTables_info {
        width: 27% !important;
        display: inline-block;
    }
    table.dataTable {
        clear: both;
        margin-top: 6px !important;
        margin-bottom: 6px !important;
        max-width: none !important;
        border-collapse: separate !important;
    }
</style>
<?php 
    $companies = DB::table('insurancecompany')->select('id', 'company_name')->orderby('company_name','ASC')->get();
   

?>
<div class="main">


    <section class="content-header">
        <div class="row">
           <div class="col-md-6 text-left">
                 <a href="{{url('employee/empforms')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
             </div>
           <div class="col-md-6 text-right">
              <h3 style="margin:0;">Add New -- Agreement / Form / Letter</h3>
           </div>
        </div>
     </section>
    <div class="">
    <section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

                        @php
                            $Aggrements = \App\Models\Aggrement::all();
                        @endphp
                            <div class="col-md-12"> 
                                <form method="post" action="{{route('empforms.store')}}" class="form-horizontal" id="businessname" name="businessname" enctype="multipart/form-data">
                                    <!-- <input type="hidden" name="_token" value="UBj5uuOMAmkCPHgp0tNLxR09goJFz6mgWo1IBewB"> -->
                                    {{csrf_field()}}
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Type : </label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="aggtypes" name="aggtypes" aria-hidden="true">
                                                <option value="">Select</option>
                                                @foreach($Aggrements as $Aggrement)  
                                                <option value="{{ $Aggrement->type }}">{{$Aggrement->type}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-1  status-asterisk error teamselect1type" style="padding: 0px;color:red; width:auto;"> <i class="fa fa-asterisk "></i></div>
                                        <div class="col-md-2 pm-btn">
                                            <a href="#" data-toggle="modal" data-target="#addContact" class="redius btn btn-primary"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                            <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>      
                                        </div>
                                    </div>
                                     @php
                                        $Fromto = DB::table('aggreement_subtype')->get();
                                        @endphp
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Sub Type :</label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="subtype" name="subtype" aria-hidden="true">
                                                <option value="">Select</option>
                                                @foreach($Fromto as $FromtoTrans)
                                                    <option value="{{$FromtoTrans->subtype}}" id="perto_{{$FromtoTrans->id}}" >{{$FromtoTrans->subtype}}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 pm-btn">
                                            <a href="#" data-toggle="modal" data-target="#addContactsub" class="btn btn-primary redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                            <a href="#" data-toggle="modal" data-target="#basicTeamListModalsub" class="btn btn-primary redius"><i class="fa fa-minus"></i></a>      
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">User Type :</label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="usertype" name="usertype" aria-hidden="true">
                                                <option value="">Select</option>
                                                <option value="All">All</option>
                                                <option value="Employee">Employee</option>
                                                <option value="Client">Client</option>
                                                <option value="Client Employee">Client Employee</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1  status-asterisk error teamselect1usertype" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="control-label col-md-3">For :</label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="foruser" name="foruser[]" aria-hidden="true" multiple>
                                                <option value="">Select</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Employee_user">Employee/user</option>
                                                <option value="Insurance Company">Insurance Company</option>
                                                <option value="Agent_Agency">Agent / Agency</option>
                                                <option value="Member">Member</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Insurance company:</label>
                                        <div class="col-md-4">
                                            <select class="form-control" id="company" name="company" aria-hidden="true" >
                                                <option value="">Select</option>
                                                
                                                @foreach($companies as $companiesdetil)
                                                    <option value="{{ $companiesdetil->id }}" data-id="{{$companiesdetil->id}}" <?php if(isset($_POST['Company']) && $_POST['Company'] == $companiesdetil->company_name) { echo 'selected'; } ?>>{{ $companiesdetil->company_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                    </div>
                                    @php
                                        $state = DB::table('states')->get();
                                        @endphp
                                    <div class="form-group ">
                                        <label class="control-label col-md-3"> State : </label>
                                        <div class="col-md-2">
                                            <select type="text" class="form-control" name="statename" id="statename">
                                                <option value="">Select</option>
                                                <option value="All">All</option>
                                                @foreach($state->unique('state_name') as $bus)
                                                    <option value="{{$bus->state_name}}">{{$bus->state_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uState" value="1" name="uState">
                                            <label class="fsc-form-label" for="uState">&nbsp;Universal</label>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3"> County : </label>
                                        <div class="col-md-2">
                                            <select type="text" class="form-control" name="countyname" id="countyname">
                                            <option value="">Select</option>
                                            <option value="All">All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uCounty" value="1" name="uCounty">
                                            <label class="fsc-form-label" for="uCounty">&nbsp;Universal</label>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3"> City : </label>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="cityname" id="cityname">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uCity" value="1" name="uCity">
                                            <label class="fsc-form-label" for="uCity">&nbsp;Universal</label>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3"><span class="changename">Agreement</span> Name : </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="name" id="name" required="">
                                        </div>
                                        <div class="col-lg-1  status-asterisk error teamselect1" style="padding: 0px;color:red;"> <i class="fa fa-asterisk "></i> </div>
                                    </div>
                                    <div class="form-group showformno" style="display:none;">

                                        <label class="control-label col-md-3">Form No : </label>

                                        <div class="col-md-4">

                                            <input type="text" class="form-control" name="formno" id="formno">

                                        </div>

                                        </div>

                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Upload Document : <span class="star-required"></span></label>
                                        <div class="col-lg-5 col-md-8">
                                        <label class="file-upload btn btn-primary11">
                                            Browse for file ... 
                                            <input name="agreementdoc" id="agreementdoc" style="opecity:0" placeholder="Upload Agreement Document" type="file" value="">
                                        </label>                  
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Description : <span class="star-required"></span></label>
                                        <div class="col-md-9 col-lg-7">
                                            <textarea id="editor" name="description" rows="10" cols="80"></textarea> 
                                        </div>
                                    </div>
                                    <script>
                                    CKEDITOR.replace('editor');
                                    </script>
                                    <div class="modal-footer">
                                        <div class="col-xs-12">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><input class="btn_new_save" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                                    <li><a class="btn_new_cancel" href="{{ url('employee/empforms') }}"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="card-footer">
                                        <div class="form-group">
                                            <label class="control-label col-md-3"></label>
                                            <div class="col-md-4" style="display:flex;">
                                                
                                                
                                            </div>
                                            <div class="col-md-2 row">
                                        </div>
                                    </div> -->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="modal fade" id="addContact" tabindex="-1" role="dialog"

    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="max-width:600px;">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title" id="exampleModalLabel"> Agreement type </h3>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>
            </div>
                <form action="" method="post" id="addopt">
                {{ csrf_field() }}
                 <div class="modal-body" style="width:100%;">                           
                    <div class="col-lg-12 col-md-12 col-xs-12 fsc-form-col fsc-element-margin">
                        <input class="form-control fsc-input" id="type" name="type" placeholder="Type" style="">
                    </div>                                        
                </div>
                
                <div class="modal-footer" style="text-align: center;display:flex;justify-content: center;">

                    <button type="submit" id="addopt" class="btn_new_save"  style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-right:15px;margin-bottom: 0;">Save</button>

                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button>
                </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog"

                    aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" >
            <div class="modal-content">
            <div class="modal-header" style="">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Aggrement<button
                    type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </h3>
        </div>
      @php
        $Aggrement = \App\Models\Aggrement::all();
      @endphp

  <div class="modal-body" style="width:100%">
    <div class="curency curency_ref" id="div">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable3categroy">
                    <thead>
                        <tr>
                            <th>Aggrement List</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Aggrement as $Aggrements)
                            <tr>
                                <td>
                                    <div id="cur_{{ $Aggrements->id }}" class="col-md-12" style="border:1px solid;background:#e1fffc;">
                                        <div class="col-md-12" style="margin-top: 7px; margin-bottom:5px;">
                                            <a class="" id="cur_{{ $Aggrements->id }}" style="color:#000;">{{ $Aggrements->type }}</a>
                                            <div class="editdelete pull-right">
                                            <a class="edit btn-action btn-edit  removeButton" style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <!-- <a class="delete22 btn-action btn-delete " style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-trash"></i>
                                            </a> -->
                                            <a class="delete22" data-id="{{$Aggrements->id}}"> 
                                              <span><i class="fa fa-trash button_white_color" style="border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                  <form action="{{ route('empaggrement-type') }}" method="post" class="edit-form" id="editForm_{{ $Aggrements->id }}" style="display: none;">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="fromToId" value="{{ $Aggrements->id }}">
                                    <div class="input-container">
                                      <ul>
                                        <li><input type="text" class="form-control" name="firstlastName" id="editForm_value_{{ $Aggrements->id }}" value="{{ $Aggrements->type }}" placeholder="Edit something..." ></li>
                                        <li><input class="btn_new_save"type="submit" name="submit"  value="Save" style="margin-bottom:0; margin-top:5px;"></li>
                                      </ul>
                                        <!-- <input type="text" class="form-control" name="firstlastName" id="editForm_value_{{ $Aggrements->id }}" value="{{ $Aggrements->type }}" placeholder="Edit something..." style="margin-top: 47px;">
                                        <input type="submit" name="submit" class="updatedepartment  btn_new_save" value="Save" style="margin-bottom:0; margin-top:5px;"> -->
                                    </div>
                                </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div style="text-align:center;">
            <button type="button" style="margin-top:10px;border:1px solid; background-color:#cb191d; color:white;" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
    </div>
</div>
</div>
</div>
</div>

<div class="modal fade in" id="addContactsub" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-right: 17px;">
    <div class="modal-dialog" role="document" style="max-width:600px">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Agreement Sub Type </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <!-- <form action="/add-fromto-trans" method="post" id="ajax" onsubmit="submitForm(event)"> -->
            <form action="" method="post" id="fromto_ajax">
            {{ csrf_field() }}
                <div class="modal-body" style="width:100%;">                           
                    <div class="col-lg-12 col-md-12 col-xs-12 fsc-form-col fsc-element-margin">
                        <input class="form-control fsc-input" id="subtypes" name="subtypes" placeholder="Sub Type" style="">
                    </div>                                        
                </div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><button type="submit" id="addopt" class="btn_new_save" style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-right:0;margin-bottom: 0;">Save</button></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;  margin-left:0px !important;">Cancel</button></li>
                            </ul>
                        </div>
                    </div>
                </div> 
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="basicTeamListModalsub" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-width:600px">
         <div class="modal-content">
            <div class="modal-header" style="">
               <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Agreement Sub Type </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
            </div>
               @php
               $Fromto = DB::table('aggreement_subtype')->get();
               @endphp

            <div class="modal-body" style="width:100%">            
               <ul class="curency"  id="servfrom1111">
                  @foreach($Fromto as $FromtoTrans)
                  
                  <li id="per_{{$FromtoTrans->id}}">
                     <span> {{$FromtoTrans->subtype}}</span>
                     <div>
                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_fromtoupdate" class="basicExampleModal2_fromtoupdate" data-id='{{$FromtoTrans->id}}' data-period='{{$FromtoTrans->subtype}}'>
                           <span><i class="fa fa-edit button_white_color" style="border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;margin-left: 0;margin-right: 10px;"></i></span>
                        </a>
                        <a class="delete2fromto" data-id="{{$FromtoTrans->id}}"> 
                           <span><i class="fa fa-trash button_white_color" style="border: 0px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                        </a>
                     </div>
                  </li>

                  @endforeach
               </ul>
            </div>
            <div class="modal-footer">
               <div class="button-box">
                  <ul>
                     <li>
                        <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0;">Cancel</button>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
</div>
<div class="modal fade" id="basicExampleModal2_fromtoupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="max-width: 600px;width: 100%;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Agreement Sub Type</h3>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_fromtoname">
            {{csrf_field()}}
            <div class="modal-body"style="width:100%;">
               <input type="hidden" id="update_subid" name="update_subid"  class="form-control" value="" />
               <div class="row">
                    <div class="col-lg-12 col-md-12 col-xs-12 fsc-form-col fsc-element-margin">
                        <input class="form-control fsc-input" id="updatesubtypes" name="subtypes">
                    </div>
               </div>
            </div>
            <div class="modal-footer">
               <div class="col-md-12">
                  <div class="button-box">
                     <ul>
                        <li>
                           <button type="button" id="" class="btn_new_save addopt2_fromtoupdate" style="margin-bottom:0;">Save</button>
                        </li>
                        <li>
                           <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0;">Cancel</button>
                        </li>
                     </ul>
                  </div>
               </div>
            </div>
            
         </form>
      </div>
   </div>
</div>


<script>
    $(document).ready(function () {
    // Add CSRF token to AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#addContact').on('hidden.bs.modal', function () {
        console.log('Modal hidden event triggered');
    });

    $('#addopt').submit(function (e) {
        e.preventDefault(); 
        
        var type = $('#type').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('empaggrement.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                console.log(data);
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#type').append('<option value="' + type + '">' + type + '</option>');
                    
                    // Clear the input field
                    $('#type').val('');
                    
                    $('#addContact').modal('hide');
                } else {
                    console.error('Error adding type');
                }
                location.reload();
            },
            error: function (xhr) {
                console.error('AJAX request failed', xhr.responseText);
            }
        });
    });
});
</script>
<script>
     $(document).ready(function() {
    // Event listener for the "Edit" button click
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();

        var target = $(this);
        var dataId = target.data('aggrement-id');
        var editForm = $('#editForm_' + dataId);

        // Hide other edit forms
        $('.edit-form').hide();

        // Show the current edit form
        editForm.show();
    });
});

    $(document).ready(function() {
    $('#statename').on('change', function() {
        var statecounty = $("#statename").val();
        if(statecounty!="All")
        {
          var fullcounty = statecounty;
          console.log(fullcounty);

        // Ensure URL is properly formatted
        var url = '{!! URL::to('getAggreCounty') !!}?filecounty=' + encodeURIComponent(fullcounty);

        $.get(url, function(data) {
            console.log(data);

            // Clear previous options
            $('#countyname').empty();

            // Append new options
            // $('#county').append('<option value="">---Select---</option>');
            if (data.length > 0) {
                $.each(data, function(index, item) {
                    $('#countyname').append('<option value="' + item.value + '">' + item.text + '</option>');
                });
            }
        }).fail(function() {
            console.error("Request failed.");
        });
        }
    });
});


$(document).ready(function () {
    $('#addContactsub').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#fromto_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var subtypes = $('#subtypes').val();
      
        $.ajax({
            type: 'POST',
            url: '{{ route('empsubtype.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#subtype').append('<option value="' + subtypes + '">'+ subtypes + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#subtypes').val('');
                    
                    $('#addContactsub').modal('hide');
                    $("#servfrom1111").load(" #servfrom1111 > *");
                } else {
                    console.error('Error adding sub type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
    });
});

$(document).ready(function () {
  $('.addopt2_fromtoupdate').click(function () {
  
      var update_subid = $('#update_subid').val();
      var updatesubtypes = $('#updatesubtypes').val();


      $.ajax({
          type: 'POST',
          url: '{{ route('empsubtype-trans') }}',
          data: {
              '_token': $('input[name=_token]').val(),
              'updatesubtypes' : updatesubtypes,
              'update_subid': update_subid,
          },
          success: function (data) {
              if (data.status === 'success') {
                  alert('Agreement subtype updated successfully!');
                    $("#servfrom1111").load(" #servfrom1111 > *");
                    $('#perto_' + update_subid).text(updatesubtypes);
                    $('#basicExampleModal2_fromtoupdate').modal('hide');

              } else {
                  console.error('Error updating sub type');
              }
          },
          error: function () {
              console.error('AJAX request failed');
          }
      });
  });
    
});

    
$(document).on('click','.basicExampleModal2_fromtoupdate' , function() {
  var id = $(this).attr('data-id');
  var period = $(this).attr('data-period');
  
  $('#update_subid').val(id);
  $('#updatesubtypes').val(period);
    
});

$(document).ready(function () {
    $(document).on('click', '.delete2fromto', function (e) {
        e.preventDefault();
        var updateId = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empsubtype.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'updateId': updateId
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#perto_' + updateId).remove(); // Remove the list item from the DOM
                        $("#servfrom1111").load(" #servfrom1111 > *");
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

$('#name').keyup(function(e) {
         $('.teamselect1').hide();
     });
 $('#aggtypes').change(function(e) {
         $('.teamselect1type').hide();
     });
 $('#usertype').change(function(e) {
         $('.teamselect1usertype').hide();
     });
$('#subtype').change(function(e) {
    $('.teamselect1subtype').hide();
});
     
</script>

<script>

    $('.js-example-tags').select2({

      tags: true,

      tokenSeparators: [",", " "]

    });

    $('.aggrementtype').hide();

    $('.aggrementname').hide();

    $('#aggtypes').change(function(){

     var aggtypes = $('#aggtypes').val();

    if(aggtypes=='Form')
    {
      $('.showformno').show();
    }else{
      $('.showformno').hide();
    }
    
     $('.changename').html(aggtypes);
     

     if(aggtypes=='Agreement'){

      $('.aggrementtype').show();

      $('.aggrementname').show();

    }

    else{

      $('.aggrementtype').hide();

      $('.aggrementname').hide();

    }

  });

</script>

<script>
    $(document).ready(function () {
    $(document).on('click', '.delete22', function (e) {
        e.preventDefault();
        var aggrementId = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empaggrements.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'aggrement_id': aggrementId
                },
                
                success: function (data) {
                    if (data.status === 'success') {

                        alert('Record deleted successfully!');
                        $('#cur_' + aggrementId).remove(); // Remove the list item from the DOM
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

$(document).ready(function() {
    $('#foruser').select2({
        placeholder: "Select a For", // Change this text
        allowClear: true // Optional: Adds a clear (X) button
    });
    $('#usertype').select2({
        placeholder: "Select a User type", // Change this text
        allowClear: true // Optional: Adds a clear (X) button
    });
    $('#subtype').select2({
        placeholder: "Select a Sub Type", // Change this text
        allowClear: true // Optional: Adds a clear (X) button
    });
     $('#aggtypes').select2({
        placeholder: "Select a Type", // Change this text
        allowClear: true // Optional: Adds a clear (X) button
    });
});
</script>
    @endsection()