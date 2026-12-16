@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp

<style>
    #exampleletter_info {
	padding-top: 2px;
	margin-left: 50px;
	margin-bottom: 0 !important;
    }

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
        margin-right: 100px;
        margin-bottom: 10px;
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

    /*.content-wrapper{

    margin-top: 30px !important;

}*/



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

    /* ===== */

    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .dt-buttons img {width: 25px;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

    /* .dt-buttons {margin-right: 120px;margin-bottom: 10px;} */
    /* .add-btns {float: right;padding-right: 15px;margin-bottom: 10px;position: relative;z-index: 1;} */
    .add-btns {
        float: right;
        padding-right: 15px;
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
    .dataTables_length, .dataTables_info {
        width: 27% !important;
        display: inline-block;
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }
    
    @media (max-width:480px) {
        .dt-buttons {margin-right: 0px;}
        .add-btns {margin-bottom: 10px;}
        
    }
    .text-right {text-align: right;}

    @media (max-width:991px) {
        .text-right {text-align: left;}
        .add-btns {
            float: unset;
            padding-right: 15px;
            position: relative;
            z-index: 1;
            text-align: right;
        }
        .dataTables_length, .dataTables_info {
            width: 50% !important;
            display: inline-block;
        }
    }

    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
        .dataTables_length, .dataTables_info {
            width: 100% !important;
            display: inline-block;
        }
    }

    

table.dataTable {
    clear: both;
    margin-top: 6px !important;
    margin-bottom: 6px !important;
    max-width: none !important;
    border-collapse: separate !important;
}
.text-center {
	text-align: center !important;
}
</style>



<div class="main">

    <section class="content-header">

        <h1 class="panel-title">List of Agreement / Form / Letter<span style="float:right;">Add / View / Edit</span></h1>

    </section>
    
        <div class="">
        <section class="content">
            <div class="">

                <div class="row">

                    <div class="col-md-12">

                        <div class="box box-success">

                                <div class="box-header">

                                    @if ( session()->has('success') )

                                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                                    @endif

                                    @if ( session()->has('error') )

                                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                                    @endif

                                    <div class="add-btns">

                                        <a href="{{url('/Ganesh-Admin/form/Addforms')}}" class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Form</a>

                                    </div>

                                <div class="col-md-12"> 
                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered" id="exampleletter">


                                            <thead>

                                                <tr>

                                                    <th width="5%">No</th>
                                                    <th>Type</th>
                                                    <th>Form #</th>
                                                    <th>Form Name</th>
                                                    <th width="8%" class="noExport">Action</th>

                                                </tr>

                                            </thead>

                                            <tbody>
                                            
                                                @foreach($forms as $form)

                                                <tr>

                                                    <td class="" style="">{{$loop->index + 1}}</td>

                                                    <td style="">{{$form->aggtypes}}</td>
                                                    <td style=""><a class="btn-action btn-view-edit" style="background:transparent" href="{{ route('Editform', $form->id)}}" >{{$form->formno}}</a></td>
                                                    <td style="">{{$form->name}}</td>

                                                    <td style="display: flex; justify-content: center; margin-bottom: 10px;" class="text-center">

                                                        <a class="btn-action btn-view-edit" style="background:transparent" href="{{ route('Editform', $form->id)}}" ><i class="fa fa-edit" style="color:#0f4cc5 !important"></i></a>

                                                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                         {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('forms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                                                        <form action="{{ route('forms.destroy',$form->id) }}" method="post" style="display:none" id="delete-id-{{$form->id}}">

                                                            {{csrf_field()}} {{method_field('DELETE')}}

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

    </section>
    
    </div>
</div>

    @php
        $Aggrements = \App\Models\Aggrement::all();
      @endphp

<div class="modal fade" id="addForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title" id="exampleModalLabel">Add Agreement / Form / Ltr</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body" style="width: 100%;">
                <form action="{{ route('forms.store') }}" method="post" name="formAdd" id="formAdd" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top: 5px;">
                            <label for="producttype">Type: <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="aggtypes" name="aggtypes">
                                        <option value="">Select</option>
                                        @foreach($Aggrements as $Aggrement)  
                                        <option value="{{ $Aggrement->type }}">{{$Aggrement->type}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskaggtypes error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i></div>
                                <div class="col-md-2 pm-btn" >
                                    <a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                    <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius"><i class="fa fa-minus"></i></a>      
                                </div>
                            </div>
                        </div>
                    </div>
                    @php
                    $Fromto = DB::table('aggreement_subtype')->get();
                    @endphp
                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top: 5px;">
                            <label for="producttype">Sub Type : <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="subtype" name="subtype">
                                        <option value="">Select</option>
                                        @foreach($Fromto as $FromtoTrans)
                                        <option value="{{$FromtoTrans->subtype}}" id="perto_{{$FromtoTrans->id}}" >{{$FromtoTrans->subtype}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskaggtypes error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                <div class="col-md-2 pm-btn" >
                                    <a href="#" data-toggle="modal" data-target="#addContactsub" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                    <a href="#" data-toggle="modal" data-target="#basicTeamListModalsub" class="redius"><i class="fa fa-minus"></i></a>      
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype">User Type: <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="usertype" name="usertype">
                                        <option value="">Select</option>
                                        <option value="All">All</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Client">Client</option>
                                        <option value="Client Employee">Client Employee</option>
                                    </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskusertype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                        </div>
                    </div>
                    @php
                    $state = DB::table('taxstates')->get();
                    @endphp
                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype"> State :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="state" name="state">
                                        <option value="">Select</option>
                                        @foreach($state->unique('state') as $bus)
                                        <option value="{{$bus->state}}">{{$bus->state}}</option>
                                    @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="checkbox" id="uState" value="1" name="uState" >
                                    <label class="fsc-form-label" for="uState">&nbsp;Universal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 text-right" style="margin-top:5px;">
                            <label for="producttype">County :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" name="county" id="county">  
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="checkbox" id="uCounty" value="1" name="uCounty" >
                                    <label class="fsc-form-label" for="uCounty">&nbsp;Universal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 text-right" style="margin-top:5px;">
                            <label for="producttype">City :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <input type="text" class="form-control" name="cityname" id="cityname">
                                </div>
                                <div class="col-md-4">
                                    <input type="checkbox" id="uCity" value="1" name="uCity" >
                                    <label class="fsc-form-label" for="uCity">&nbsp;Universal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype"><span class="changename">Agreement</span> Name : <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <input type="text" class="form-control" name="name" id="name" required>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="productname">Upload Form: <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <label for="form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff !important; border-radius: 4px; cursor:pointer;">
                                        Browse For File...
                                    </label>
                                    <span id="photo_file2"></span>
                                    <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="form_file" name="form_file" onchange="pressedfed_file1()">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-4 text-right" style="margin-top:5px;">
                            <label for="producttype">Description:</label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-12" style="margin-top:5px;">
                                    <textarea name="description" id="descriptionadd" class=" form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer" style="border:none; padding-top:0;">                  
                        <div class="btn-box">
                            <ul>
                                <li><button type="submit" class="btn primary1 btn_new_save" style="width: 78px !important; padding:0px !important; height:26px !important; margin-right: 0px;">Save</button></li>
                                <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important; margin-left: 0px !important;"> Cancel </a></li>
                            </ul>                      
                        </div>
                    </div>

                </form>
            

        </div>

    </div>

</div>



<div class="modal fade" id="editForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Edit Form </h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            @php
                $Aggrements = \App\Models\Aggrement::all();
            @endphp

            <div class="modal-body" style="width: 100%;">
                <form action="{{ route('formUpdate') }}" name="formEdit" method="post" id="formEdit" enctype="multipart/form-data">

                    {{ csrf_field() }}

                    {{method_field('PATCH')}}

                    <input type="hidden" name="form_id" id="form_id" value="">

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype">Type: <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <!-- <select class="form-control" id="aggtypesedit" name="editaggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                    </select> -->
                                    <select class="form-control" id="aggtypesedit" name="editaggtypes">
                                    <option value="">Select</option>
                                        @foreach($Aggrements as $Aggrement)  
                                        <option value="{{ $Aggrement->type }}">{{$Aggrement->type}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 pm-btn" >
                                    <a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                    <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius"><i class="fa fa-minus"></i></a>      
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                    $Fromto = DB::table('aggreement_subtype')->get();
                    @endphp
                    <div class="form-group">
                        <div class="col-md-4 text-right" style="margin-top:5px;">
                            <label for="producttype">Sub Type : <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="edit_subtype" name="subtype">
                                    <option value="">Select</option>
                                @foreach($Fromto as $FromtoTrans)
                                    <option value="{{$FromtoTrans->subtype}}" id="perto_{{$FromtoTrans->id}}" >{{$FromtoTrans->subtype}}</option>
                                    @endforeach
                                    </select>

                                </div>
                                <div class="col-md-2 pm-btn" >
                                    <a href="#" data-toggle="modal" data-target="#addContactsub" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                                    <a href="#" data-toggle="modal" data-target="#basicTeamListModalsub" class="redius">
                                        <i class="fa fa-minus"></i>
                                    </a>      
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-4 text-right" style="margin-top:5px;">
                            <label for="producttype">User Type: <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" id="usertypeedit" name="editusertype">
                                        <option value="">Select</option>
                                        <option value="All">All</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Client">Client</option>
                                        <option value="Client Employee">Client Employee</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                         @php
                            $state = DB::table('taxstates')->get();
                        @endphp
                        <div class="form-group">
                            <div class="col-md-4 text-right" style="margin-top:5px;">
                                <label for="producttype"> State :<span class="star-required"></span></label>
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-9" style="margin-top:5px;">
                                        <select class="form-control" id="edit_state" name="state">
                                            <option value="">Select</option>
                                            @foreach($state->unique('state') as $bus)
                                                <option value="{{ $bus->state }}">{{ $bus->state }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="checkbox" id="edit_uState" value="1" name="uState" >
                                        <label class="fsc-form-label" for="uState">&nbsp;Universal</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @php
                            $County = DB::table('taxstates')->where('state','GA')->get();
                            @endphp

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype">County :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <select class="form-control" name="county" id="edit_county">
                                    @foreach($County as $bus)
                                            <option value="{{$bus->county}}">{{$bus->county}}</option>
                                        @endforeach  
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="checkbox" id="edit_uCounty" value="1" name="uCounty" >
                                    <label class="fsc-form-label" for="uCounty">&nbsp;Universal</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype">City :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <input type="text" class="form-control" name="cityname" id="edit_cityname">
                                </div>
                                <div class="col-md-3">
                                    <input type="checkbox" id="edit_uCity" value="1" name="uCity" >
                                    <label class="fsc-form-label" for="uCity">&nbsp;Universal</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype"><span class="changename"></span> Name : <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <input type="text" class="form-control" name="edit_form_name" id="edit_form_name" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="productname">Upload Form:</label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <label for="edit_form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff !important; border-radius: 4px; cursor:pointer;">
                                        Browse For File...
                                    </label>
                                    <span id="photo_file1"></span>
                                    <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="edit_form_file" name="edit_form_file" onchange="pressedfed_file()">
                                    <a href="" target="_blank" id="FormFile" style="display:none;"><img style="margin-left:20px;height:40px;" src="{{ s3_public_url('admincss/img/icon_pdf.png') }}"></a> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" >
                        <div class="col-md-4 text-right"style="margin-top:5px;">
                            <label for="producttype">Description:</label>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-9" style="margin-top:5px;">
                                    <textarea name="description" id="descriptionedit" class=" form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer" style="border:none; padding-top:0;">                  
                        <div class="btn-box">
                            <ul>
                                <li><button type="submit" id="updateForm" class="btn primary1 btn_new_save updateForm" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important; margin-right: 0px;">Save</button></li>
                                <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;margin-left: 0px !important;"> Cancel </a></li>
                            </ul>                      
                        </div>
                    </div>
                    
                </form>
            </div>
            
        </div>

    </div>

</div>

<div class="modal fade" id="addContact" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document" style="max-width:600px" >

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel"> Agreement type </h4>

                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="" method="post" id="addopt" onsubmit="submitForm(event)">

                        {{ csrf_field() }}
                        <div class="modal-body" style="width:100%">
                        <div class="col-md-12">
                            <input type="text" id="type" name="type" class="form-control"placeholder="Type"  style="">
                        </div>
                        <div class="modal-footer" style="text-align: center;display:flex;justify-content: center;">

                            <button type="submit"  class="btn_new_save"  style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-right:15px;margin-bottom: 0;">Save</button>

                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button>
                        </div>
                     </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog"

                    aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" style="max-width:600px">
            <div class="modal-content">
            <div class="modal-header">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Aggrement<button
                    type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </h4>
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
                            <th>Aggrement List1</th>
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
                                            <form action="{{ route('aggrement.delete',$Aggrements->id) }}" method="post" style="display:none" id="delete-id-{{$Aggrements->id}}">
                                                {{csrf_field()}} {{method_field('DELETE')}}
                                            </form>
                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                {event.preventDefault();document.getElementById('delete-id-{{$Aggrements->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
                                          
                                            </div>
                                        </div>
                                    </div>
                                  <form action="{{ route('aggrement-type') }}" method="post" class="edit-form" id="editForm_{{ $Aggrements->id }}" style="display: none;">
                                    {{ csrf_field() }}
                                    <input type="hidden" name="fromToId" value="{{ $Aggrements->id }}">
                                    <div class="input-container">
                                      <ul>
                                        <li style="margin-top: 50px;list-style: none;"><input type="text" class="form-control" name="firstlastName" id="editForm_value_{{ $Aggrements->id }}" value="{{ $Aggrements->type }}" placeholder="Edit something..." ></li>
                                        <li style="list-style: none;"><input class="btn primary1 btn_new_save" type="submit" name="submit"  value="Save" style="margin-bottom:0; margin-top:5px;"></li>
                                      </ul>
                                      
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
            <button type="button" style="width: 78px !important; height:26px !important; padding:0px !important; margin-left: 0px !important;" class="btn_new_cancel btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
    </div>
</div>
</div>
</div>
</div>
<div class="modal fade" id="basicExampleModal2_fromtoupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document" style="max-width: 500px !important;width: 100%;">
      <div class="modal-content">
         <div class="modal-header">
            <h3 class="modal-title" id="exampleModalLabel" style="display: inline">Update Agreement Sub Type</h3>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_fromtoname">
            {{csrf_field()}}
            <div class="modal-body">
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

        <div class="modal fade" id="addContactsub" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document"  style="max-width:600px">

                <div class="modal-content">

                    <div class="modal-header">

                        <h4 class="modal-title" id="exampleModalLabel">Agreement Sub Type </h4>

                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="" method="post" id="fromto_ajax" >

                        {{ csrf_field() }}
                          <div class="modal-body" style="width:100%;">                           
                            <div class="col-lg-12 col-md-12 col-xs-12 fsc-form-col fsc-element-margin">
                                <input class="form-control fsc-input" id="subtypes" name="subtypes" Placeholder="Sub Type" style="text-align: center;">
                            </div>                               
                            <div class="row mb-m">
                                <div class="col-md-12 col-sm-4 col-xs-12" style="display: flex; justify-content: center;"> 
                                  <div class="button-box">
                                    <ul>
                                      <li>
                                        <input type="submit" value="Save" class="btn_new_save btn-primary1 " style="margin: 0px; padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin-bottom: 0;">
                                      </li>
                                      <li>
                                        <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Cancel</button> 
                                      </li>
                                    </ul>
                                  </div>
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
            <div class="modal-header" style="background:#038ee0;">
               <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Agreement Sub Type <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button></h4>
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

    <style>

  .select2-container--default .select2-selection--single .select2-selection__rendered{

    font-size:16px !important;

    color:#000;

  }

  .select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000 transparent transparent transparent; }

  .select2-container--default .select2-selection--single .select2-selection__arrow{ top:6px; right:4px; }

  .select2-container {

    box-sizing: border-box;

    display: inline-block;

    margin: 0;

    position: relative;

    vertical-align: middle;

    width: 100% !important;

  }

  .select2-container .select2-selection--single .select2-selection__rendered

  {

    padding-left:0px !important;

    padding-top:2px !important;

  }

  .select2-container--default .select2-selection--single {

    background-color: #fff;

    /* border: 1px solid #aaa; */

    border-radius: 4px;

    border: 2px solid #2fa6f2;

    height:40px;

  }
  
@media (max-width:991px) {
  .error {	padding-left: 15px !important;	margin-top: 5px;}
  #businessname .control-label.col-md-3 {	width: 100%;	text-align: left;}
}

  </style>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.2/dist/additional-methods.js"></script>

<script>
function getForm(id) {
        var action = $('#EditFormLink').attr('data-action');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "POST",
            url: "{{ route('editFormInfo') }}", // Laravel route for handling the form
            data: { id: id },
            success: function(data) {
                var url = "{{url('forms')}}" + '/' + data.file_name;
                console.log(data['description']);

                // Set values for form fields
                $('#edit_form_no').val(data['form_no']);
                $('#edit_form_name').val(data['name']);
                $('#aggtypesedit').val(data['aggtypes']); 
                $('#usertypeedit').val(data['usertype']);
                $('#edit_subtype').val(data['subtype']);
                $('#edit_cityname').val(data['cityname']); 
                $('#edit_state').val(data['state']); 
                $('#edit_county').val(data['county']);
                /* $('#edit_uState').val(data['uState']); */
                if (data['uCounty'] == 1) {
            $('#edit_uCounty').prop('checked', true); // Check the checkbox
        } else {
            $('#edit_uCounty').prop('checked', false); // Uncheck the checkbox
        }
        if (data['uCity'] == 1) {
            $('#edit_uCity').prop('checked', true); // Check the checkbox
        } else {
            $('#edit_uCity').prop('checked', false); // Uncheck the checkbox
        }
        if (data['uState'] == 1) {
            $('#edit_uState').prop('checked', true); // Check the checkbox
        } else {
            $('#edit_uState').prop('checked', false); // Uncheck the checkbox
        }
               /*  $('#edit_uCity').val(data['uCity']) */;

                // Set CKEditor content
                if (CKEDITOR.instances['descriptionedit']) {
                    CKEDITOR.instances['descriptionedit'].setData(data['description']);
                }

                // Set values for other elements
                $('.changename').html(data['aggtypes']);
                $('#form_id').val(data['id']);
                $('#FormFile').attr('href', url).show();
                $('#formEdit').attr('action', action);

                // Show the edit form modal
                $('#editForm').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error retrieving form data:', error);
            }
        });
    }

    // Initialize CKEditor (outside the AJAX call)
    $(function () {
        CKEDITOR.replace('descriptionedit');
    });
 $(function () {
        CKEDITOR.replace('descriptionadd');
    });
    

    window.pressedfed_file = function() {

        var b = document.getElementById('edit_form_file');

        if (b.value == "")

        {

            tax_fed_file12.innerHTML = "Choose file";

            $("#photo_file1").html('Choose file');

        } else

        {

            var theSplit = b.value.split('\\');

            $("#photo_file1").html(theSplit[theSplit.length - 1]);

        }

    };

    window.pressedfed_file1 = function() {

        var b = document.getElementById('form_file');

        if (b.value == "")

        {

            tax_fed_file12.innerHTML = "Choose file";

            $("#photo_file2").html('Choose file');

        } else

        {

            var theSplit = b.value.split('\\');

            $("#photo_file2").html(theSplit[theSplit.length - 1]);

        }

    };

    $(document).ready(function() {

        $('#formAdd').validate({

            rules: {

                aggtypes: {

                    required: true

                },
                usertype: {

                    required: true

                },
                form_name: {

                    required: true

                },

                /* form_file: {

                    required: true

                } */

            },

            messages: {

                aggtypes: {

                    required: "This field is required."

                },
                usertype: {

                    required: "This field is required."

                },
                form_name: {

                    required: "This field is required."

                },

                /* form_file: {

                    required: "This field is required."

                } */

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

        $('#formEdit').validate({

            rules: {

                editaggtypes: {

                    required: true

                },

                editusertype: {

                    required: true

                },
                edit_form_name: {

                    required: true

                }

            },

            messages: {

                editaggtypes: {

                    required: "This field is required."

                },
                editusertype: {

                    required: "This field is required."

                },
                edit_form_name: {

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

         var table = $('#sampleTable3bank').DataTable({

        dom: 'Bfrtlip',

        "columnDefs": [{

                "searchable": true,

                "orderable": true,

                "targets": [1, 2]

            },

            {

                "searchable": false,

                "orderable": false,

                "targets": [0, 3, 4]

            },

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

    });
</script>
<script>
    
    $(document).ready(function () {
    $('#addContact').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#addopt').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var types = $('#type').val();
      
        $.ajax({
            type: 'POST',
            url: '{{ route('aggrement.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#type').append('<option value="' + type + '">'+ types + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#type').val('');
                    
                    $('#addContact').modal('hide');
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
    $('#state').on('change', function() {
        var statecounty = $("#state").val();
        var fullcounty = statecounty;
        console.log(fullcounty);

        // Ensure URL is properly formatted
        var url = '{!! URL::to('getAggreCounty') !!}?filecounty=' + encodeURIComponent(fullcounty);

        $.get(url, function(data) {
            console.log(data);

            // Clear previous options
            $('#county').empty();

            // Append new options
            // $('#county').append('<option value="">---Select---</option>');
            if (data.length > 0) {
                $.each(data, function(index, item) {
                    $('#county').append('<option value="' + item.value + '">' + item.text + '</option>');
                });
            }
        }).fail(function() {
            console.error("Request failed.");
        });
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
</script>
<script>
    $('.js-example-tags').select2({
        tags: true,
        tokenSeparators: [",", " "]
    });
    $('.aggrementtype').hide();
    $('.aggrementname').hide();
    $('#aggtypes').change(function() {
        var aggtypes = $('#aggtypes').val();
        $('.changename').html(aggtypes);
        if (aggtypes == 'Agreement') {
            $('.aggrementtype').show();
            $('.aggrementname').show();
        } else {
            $('.aggrementtype').hide();
            $('.aggrementname').hide();
        }
    });
    $('#aggtypes').change(function(e) {
        $('.purchase_estimate_date-asteriskaggtypes').hide();
    });
    $('#usertype').change(function(e) {
        $('.purchase_estimate_date-asteriskusertype').hide();
    });
    $('#name').change(function(e) {
        $('.purchase_estimate_date-asteriskname').hide();
    });
    $('#form_file').change(function(e) {
        $('.purchase_estimate_date-asteriskform_file').hide();
    });
</script>
<script>

$(document).ready(function() {
  
    $('#edit_state').on('change', function() {
        var statecounty = $("#edit_state").val();
        console.log('Selected state:', statecounty);
        if (statecounty) {
            var url = '{!! URL::to('getAggreCounty') !!}?filecounty=' + encodeURIComponent(statecounty);

            $.get(url, function(data) {
                console.log('County data:', data);

                // Clear previous options in the county dropdown
                $('#edit_county').empty();

                // Append new options based on response
                if (data.length > 0) {
                    $.each(data, function(index, item) {
                        $('#edit_county').append('<option value="' + item.value + '">' + item.text + '</option>');
                    });
                } else {
                    $('#edit_county').append('<option value="">No counties available</option>');
                }
            }).fail(function() {
                console.error("Request to fetch county data failed.");
            });
        } else {
            console.warn('No state selected');
        }
    });
});
</script>

    <script>
    var table = $('#exampleletter').DataTable({
    dom: 'Bfrtlip',
    "columnDefs": [{
        "searchable": true,
        "orderable": true,
        "targets": [1,2]
    },
    {
        "searchable": false,
        "orderable": false,
        "targets": [0,3]
    },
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

    </script>   

@endsection()