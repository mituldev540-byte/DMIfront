@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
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
    padding-left: 12px !important;
    padding-top: 4px !important;
}

.select2-container--default .select2-selection--single, .select2-selection .select2-selection--single {
    padding: 3px 8px;
}

    .select2-container .select2-selection--single .select2-selection__rendered {
        padding-left: 0px !important;
        padding-top: 5px !important;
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
.select2-container--default .select2-selection--multiple {
    border: 2px solid #3db0e1 !important;
}


</style>
<div class="main">


    <section class="content-header">
        <div class="row">
           <div class="col-md-6 text-left">
                 <a href="{{url('Ganesh-Admin/forms')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
             </div>
           <div class="col-md-6 text-right">
              <h3 style="margin:0;">Edit Agreement / Form / Ltr</h3>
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
                                <form method="post" action="{{route('forms.update',$aggreement->id)}}" class="form-horizontal" enctype="multipart/form-data">
                                    <!-- <input type="hidden" name="_token" value="nc8YW73hm48tnz3d2hStdMXykY7OX1nrLrbiF8St"> <input type="hidden" name="_method" value="PATCH"> -->
                                    {{csrf_field()}} {{method_field('PATCH')}}
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Type :</label>
                                        <div class="col-lg-4 col-md-4">
                                            <select class="form-control select2" id="aggtypes" name="aggtypes">
                                                <option value="">Select</option>
                                                @foreach($Aggrements as $Aggrement)  
                                                <option value="{{$Aggrement->type}}" <?php if($aggreement->aggtypes==$Aggrement->type){echo "selected";}?>>{{$Aggrement->type}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2 pm-btn">
                                            <a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                            <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius">
                                                <i class="fa fa-minus"></i>
                                            </a>      
                                        </div>
                                    </div>

                                    @php
                                        $Fromto = DB::table('aggreement_subtype')->get();
                                    @endphp

                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Sub Type : </label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="subtype" name="subtype">
                                                <option value="">Select</option>
                                                @foreach($Fromto as $FromtoTrans)
                                                <option value="{{$FromtoTrans->subtype}}" <?php if($aggreement->subtype==$FromtoTrans->subtype){echo "selected";}?> id="perto_{{$FromtoTrans->id}}" >{{$FromtoTrans->subtype}}</option>
                                                @endforeach
									        </select>
                                        </div>
                                        <div class="col-md-2 pm-btn">
                                            <a href="#" data-toggle="modal" data-target="#addContactsub" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                            <a href="#" data-toggle="modal" data-target="#basicTeamListModalsub" class="redius">
                                                <i class="fa fa-minus"></i>
                                            </a>      
                                        </div>
                                    </div>

                                    <div class="form-group ">
                                        <label class="control-label col-md-3">User Type :</label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="usertype" name="usertype">

                                                <option value="">Select</option>

                                                <option <?php if($aggreement->usertype=='All'){echo "selected";}?> value="All">All</option>

                                                <option <?php if($aggreement->usertype=='Employee'){echo "selected";}?> value="Employee">Employee</option>

                                                <option <?php if($aggreement->usertype=='Client'){echo "selected";}?> value="Client">Client</option>

                                                <option <?php if($aggreement->usertype=='Client Employee'){echo "selected";}?> value="Client Employee">Client Employee</option>

                                            </select>
                                        </div>
                                    </div>
                                       <div class="form-group ">
                                        <label class="control-label col-md-3">For :</label>
                                        <div class="col-md-4">
                                        <?php 
                                            $valuesArray = explode(',', $aggreement->foruser);
                                        ?>
                                            <select class="form-control select2" id="foruser" name="foruser[]" aria-hidden="true" multiple>
                                                <option value="" >Select</option>
                                                <option value="Admin" <?php  if (!empty($valuesArray) && in_array('admin', $valuesArray)) { echo "selected"; } ?>>Admin</option>
                                                <option value="Employee_user" <?php  if (!empty($valuesArray) && in_array('Employee_user', $valuesArray)) { echo "selected"; } ?>>Employee/user</option>
                                                <option value="Insurance Company" <?php  if (!empty($valuesArray) && in_array('Insurance Company', $valuesArray)) { echo "selected"; } ?>>Insurance Company</option>
                                                <option value="Agent_Agency" <?php  if (!empty($valuesArray) && in_array('Agent_Agency', $valuesArray)) { echo "selected"; } ?>>Agent / Agency</option>
                                                <option value="Member" <?php  if (!empty($valuesArray) && in_array('Member', $valuesArray)) { echo "selected"; } ?>>Member</option>
                                            </select>
                                        </div>
                                        
                                    </div> 
                                    <?php $companies = DB::table('insurancecompany')->get(); ?>
                                    <div class="form-group ">
                                        <label class="control-label col-md-3">Insurance Company :</label>
                                        <div class="col-md-4">
                                            <select class="form-control select2" id="company" name="company" >
                                                <option value="">Select</option>
                                                @foreach($companies as $company)
                                                <option value="{{$company->id}}" <?php if($company->id==$aggreement->company){echo "selected";}?>>{{$company->company_name}}</option>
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
                                            <select type="text" class="form-control" name="statename" id="statenames">
                                                <option value="">Select</option>
                                                <option value="All" <?php if($aggreement->state=="All"){echo "selected";}?>>All</option>
                                                @foreach($state->unique('state_name') as $bus)
                                                    <option value="{{$bus->state_name}}" <?php if($aggreement->state==$bus->state_name){echo "selected";}?>>{{$bus->state_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uState" value="1" name="uState" {{ $aggreement->uState == 1 ? 'checked' : '' }}>
                                            <label class="fsc-form-label" for="uState">&nbsp;Universal</label>
                                        </div>
                                    </div>

                                    @php
                                     $County = DB::table('taxstates')->where('state',$aggreement->state)->get();
                                    @endphp

                                    <div class="form-group ">
                                        <label class="control-label col-md-3"> County : </label>
                                            <div class="col-md-2">
                                                <select type="text" class="form-control" name="countyname" id="countyname">
                                                    <option value="">Select</option>
                                                    <option value="All" <?php if($aggreement->county=="All"){echo "selected";}?>>All</option>
                                                    @foreach($County as $bus)
                                                        <option value="{{$bus->county}}" <?php if($aggreement->county==$bus->county){echo "selected";}?>>{{$bus->county}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uCounty" value="1" name="uCounty" {{ $aggreement->uCounty == 1 ? 'checked' : '' }}>
                                            <label class="fsc-form-label" for="uCounty">&nbsp;Universal</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group ">
                                        <label class="control-label col-md-3"> City : </label>
                                        <div class="col-md-2">
                                            <input type="text" class="form-control" name="cityname" id="cityname" value="<?php echo $aggreement->cityname;?>">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="checkbox" id="uCity" value="1" name="uCity" {{ $aggreement->uCity == 1 ? 'checked' : '' }}>
                                            <label class="fsc-form-label" for="uCity">&nbsp;Universal</label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-3"><span class="changename">{{$aggreement->aggtypes}}</span> Name : </label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" name="name" id="name" value="<?php echo $aggreement->name;?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group showformno"  @if($aggreement->aggtypes=='Form' || $aggreement->aggtypes=='Quote Form') @else style="display:none;"@endif>
                                  
                                    <label class="control-label col-md-3">Form No: </label>

                                    <div class="col-md-4">

                                        <input type="text" class="form-control" name="formno" id="formno" value="<?php echo $aggreement->formno;?>">

                                    </div>
                                     
							    </div>

                                    <div class="form-group row" style="display: flex;align-items: center; flex-wrap: wrap;  row-gap: 5px;">
                                        <label class="col-md-3 control-label text-right">Upload Document :  </label>                    
                                        <div class="col-md-4">
                                            <label class="file-upload btn btn-primary11">
                                                Browse for file ... 
                                                <input name="agreementdoc" id="agreementdoc" style="opecity:0" onchange="pressedfed_file755()" placeholder="Upload Agreement Document" type="file">
                                            </label>
                                            <span id="agreementdoc122"></span>
                                            <input type="hidden" name="agreementdoc_2" value="">
                                            <script type="text/javascript">

                                                window.pressedfed_file755 = function(){

                                                var b = document.getElementById('agreementdoc');

                                                if(b.value == "")

                                                {

                                                    tax_fed_file12.innerHTML = "Choose file";

                                                    $("#agreementdoc122").html('Choose file');

                                                }

                                                else

                                                {

                                                    var theSplit = b.value.split('\\');

                                                // tax_fed_file12.innerHTML = theSplit[theSplit.length-1];

                                                $("#agreementdoc122").html(theSplit[theSplit.length-1]);

                                                    }

                                                };

                                            </script>
                                        </div>
                                    </div>

                                    <!-- <div class="form-group row" style="display: flex;align-items: center; flex-wrap: wrap;  row-gap: 5px;">
                                        <label class="col-md-3 control-label text-right">Upload Document :  </label>                    
                                        <div class="col-md-4">
                                        <?php if($aggreement->agreementdoc!=''){ ?>
                                            <div class="col-md-2 ">
                                            <a  class="btn btn-info btn3d Certificate-btn btn3d btn-info
                                            Certificate-btn  Pro-btn"  href="{{url('public/clientdymanicdoc')}}/<?php echo $aggreement->agreementdoc;?>">Document</a>
                                            </div>
                                            <?php } ?>
                                            <div class="col-md-4">
                                            <label class="file-upload btn btn-primary">
                                                Browse for file ... 
                                                <input name="agreementdoc" id="agreementdoc" style="opecity:0" onchange="pressedfed_file755()" placeholder="Upload Agreement Document" type="file"  accept=".docx"  />
                                            </label>
                                            <span id="agreementdoc122"></span>
                                            <input type="hidden"  name="agreementdoc_2" value="<?php echo $aggreement->agreementdoc;?>"/>
                                            <script type="text/javascript">
                                                window.pressedfed_file755 = function(){
                                                    var b = document.getElementById('agreementdoc');
                                                    if(b.value == "")
                                                    {
                                                    tax_fed_file12.innerHTML = "Choose file";
                                                    $("#agreementdoc122").html('Choose file');
                                                    }
                                                    else
                                                    {
                                                    var theSplit = b.value.split('\\');
                                                $("#agreementdoc122").html(theSplit[theSplit.length-1]);
                                            }
                                            };
                                            </script>
                                        </div>
                                    </div> -->

                                    <div class="form-group">
                                        <label class="control-label col-md-3">Description : <span class="star-required"></span></label>
                                        <div class="col-md-9 col-lg-7">
                                         
                                        <textarea id="editor1" name="description">{{$aggreement->description}}</textarea>
                                        </div>
                                        <?php if($aggreement->agreementdoc!=''){ ?>
                                        <a href="{{ URL::asset('public/forms/') }}/{{ $aggreement->agreementdoc }}" class="btn-action btn-view-eye" Target="_Blank" style="cursor: pointer;" id="modal-Bank-records" data-id="" title="Acord37-No_Loss_Statement-converted"><i class="fa fa-eye"></i></a>
                                        <?php } else{

                                            } ?>
                                    </div>
                                    
                                    
                                    <script src="https://pagecdn.io/lib/ckeditor/4.13.0/ckeditor.js" integrity="sha256-yoULaG5POtLMfQWKvJ1pCbUSX4eM29SBpDbjkZAK6qs=" crossorigin="anonymous"></script>
                                        <script>
                                    CKEDITOR.replace('editor1', {
                                        extraAllowedContent: 'style(*){*};',
                                        allowedContent: true
                                    });

                                 
                                    </script>
                                    <!-- <script>
                                    

										CKEDITOR.replace('editor1',{

											"extraPlugins" : 'imgbrowse',

											'filebrowserImageBrowseUrl': '/assets/ckeditor/plugins/imgbrowse/imgbrowse.html?imgroot=userfiles',

											"filebrowserImageUploadUrl": "/assets/ckeditor/plugins/imgbrowse/imgupload.php"

										});

									</script> -->

                                    <div class="modal-footer">
                                        <div class="col-xs-12">
                                            <div class="btn-box">
                                                <ul>
                                                    <li><input class="btn_new_save" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                                    <li><a class="btn_new_cancel" href="" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
	    </section>
    </div>
</div>
<!-- <div class="modal fade in" id="addContact" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-right: 17px;">
    <div class="modal-dialog" role="document" style="max-width:600px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel"> Agreement type </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="/add-aggrement" method="post" id="ajax" onsubmit="submitForm(event)">
                <input type="hidden" name="_token" value="nc8YW73hm48tnz3d2hStdMXykY7OX1nrLrbiF8St">
                <div class="modal-body" style="width:100%;">
                    <div>
                        <input type="text" id="type" name="type" class="form-control" placeholder="Type">
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                            <ul>
                                <li><button type="submit" id="addopt" class="btn_new_save" style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-bottom: 0;">Save</button></li>
                                <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0; margin-left:0px !important;">Cancel</button></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div> -->
<div class="modal fade" id="addContact" tabindex="-1" role="dialog"

    aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="max-width:600px;">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title" id="exampleModalLabel"> Agreement type </h4>

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>
            </div>
                <form action="" method="post" id="addopt">
                {{ csrf_field() }}
                 <div class="modal-body" style="width:100%;">                           
                    <div class="col-lg-12 col-md-12 col-xs-12 fsc-form-col fsc-element-margin">
                        <input class="form-control fsc-input" id="type" name="type" placeholder="Type" style="text-align: center;">
                    </div>                                        
                </div>
                <div class="modal-footer" style="text-align: center;display:flex;justify-content: center;">

                    <button type="submit" id="addopt" class="btn_new_save"  style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-right:15px;margin-bottom: 0;">Save</button>

                    <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog"

                    aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" >
            <div class="modal-content">
            <div class="modal-header">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Aggrement</h4>
                <button
                    type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            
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
                                    <div id="cur_{{ $Aggrements->id }}" class="col-md-12" style="border:1px solid;">
                                        <div class="col-md-12" style="margin-top: 7px; margin-bottom:5px;">
                                            <a class="" id="cur_{{ $Aggrements->id }}" style="color:#000;">{{ $Aggrements->type }}</a>
                                            <div class="editdelete pull-right" style="display:flex; gap:8px; align-items:center;">
                                            <a class="edit btn-action btn-edit  removeButton" style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <!-- <a class="delete22 btn-action btn-delete " style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-trash"></i>
                                            </a> -->
                                            <a class="delete22" data-id="{{$Aggrements->id}}"> 
                                              <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                  <form action="{{ route('aggrement-type') }}" method="post" class="edit-form" id="editForm_{{ $Aggrements->id }}" style="display: none;">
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
                        <input class="form-control fsc-input" id="subtypes" name="subtypes" placeholder="Sub Type" style="text-align: center;">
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
        <div class="modal-dialog" role="document" style="max-width:600px;">
         <div class="modal-content">
            <div class="modal-header" >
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
                     <div style="display:flex; gap:8px; align-items:center;">
                        <a href="#" data-toggle="modal" data-target="#basicExampleModal2_fromtoupdate" class="basicExampleModal2_fromtoupdate" data-id='{{$FromtoTrans->id}}' data-period='{{$FromtoTrans->subtype}}'>
                           <span><i class="fa fa-edit button_white_color" style="border: 1px solid #3db0e1 !important;font-size: 15px !important;text-align: center;padding-top: 2px;margin-left: 0;margin-right: 10px;"></i></span>
                        </a>
                        <a class="delete2fromto" data-id="{{$FromtoTrans->id}}"> 
                           <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                        </a>
                     </div>
                  </li>

                  @endforeach
               </ul>
            </div>
            <div class="modal-footer">
              
            </div>
         </div>
      </div>
</div>
<div class="modal fade" id="basicExampleModal2_fromtoupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="max-width: 600px !important;width: 100%;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Update Agreement Sub Type</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_fromtoname">
            {{csrf_field()}}
            <div class="modal-body"style="width:100%">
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
<script>$(document).ready(function() {
    $('#statenames').on('change', function() {
        var statecounty = $("#statenames").val();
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
    });
});
</script>
<script>
    $(document).ready(function() {
    $(".updatedepartment").click(function(e) {
        e.preventDefault();

        var formData = $(this).closest('form').serialize();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var currentForm = $(this).closest('form');

        $.ajax({
            type: "POST",
            url: "{{ route('aggrement-type') }}",
            data: formData,
            success: function(response) {
            var updateaggrement = response.updateaggrement;
                $('#fromToId').text(updateaggrement);

                var fromToId = response.fromToId;

                // Update the displayed business name
                $('#cur_' + fromToId + ' a').text(updateaggrement);
                // Optionally, you can hide the form after successful update

                location.reload();
                currentForm.hide();
            },
            error: function(error) {
                console.error('Error updating record:', error);
            }
        });
    });
});
</script>
    <script>
    $(document).ready(function () {
    $('#addContact').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });

    $('#addopt').submit(function (e) {
        e.preventDefault(); 
        
        var type = $('#type').val();
      
        $.ajax({
            type: 'POST',
            url: '{{ route('aggrement.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#type').append('<option value="' + type + '">'+ type + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#type').val('');
                    
                    $('#addContact').modal('hide');
                } else {
                    console.error('Error adding type');
                }
                location.reload();
            },
           
            error: function (data) {
                console.error('AJAX request failed');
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

$(document).ready(function () {
    $('#addContactsub').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#fromto_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var subtypes = $('#subtypes').val();
      
        $.ajax({
            type: 'POST',
            url: '{{ route('subtype.add') }}',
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
          url: '{{ route('subtype-trans') }}',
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
                url: '{{ route('subtype.delete') }}',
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
    $(document).ready(function () {
    $(document).on('click', '.delete22', function (e) {
        e.preventDefault();
        var aggrementId = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('aggrement.delete') }}',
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
</script>    
<script>

			$('.js-example-tags').select2({

				tags: true,

				tokenSeparators: [",", " "]

			});

			$('.aggrementtype').hide();

			$('.aggrementname').hide();

			$(document).ready(function(){

				var aggtypes = $('#aggtypes').val();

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

			$('#aggtypes').change(function(){

				var aggtypes = $('#aggtypes').val();

				$('.changename').html(aggtypes);


                if(aggtypes=='Form')
                {
                $('.showformno').show();
                }else{
                $('.showformno').hide();
                }
                  if(aggtypes=='Quote Form')
                {
                $('.showformno').show();
                }else{
                $('.showformno').hide();
                }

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
@endsection()