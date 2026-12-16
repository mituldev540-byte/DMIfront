@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>

.add-btns {
    float: right;
    margin-bottom: -34px;
    position: relative;
    z-index: 1;
    right: 10px;
}

.dt-buttons{

    text-align:right;

}

.dt-buttons {
    float: right;
    margin-bottom: 21px;
    padding-right: 100px;
}

.pull-right-add {
    width: 27%;
    padding-right: 200px;
    right: 0px;
}

.alert-success {

    color: #0f0f0f;

    background-color: #79c879;

    border-color: #3c763d;

}

/*.content-wrapper{

    margin-top: 30px !important;

}*/


.dt-button img {

    width: 100% !important;

}

.buttons-copy{

    display:none;

}

.dt-button {

    width: 10% !important;

}
.panel-title {
    font-size: 20px;
}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.fa-trash{

    padding: 0px 5px!important;

}

.btn-primary1 {

    background-color: #e0f3ff;

    border-color: #075387;

    color: #075387;

}


.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
</style>
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>


<div class="main">

    <section class="content-header">

              <h1 class="panel-title">List of Forms<span style="float:right;">Add / View / Edit</span></h1>

      </section>

@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

                        <div class="col-md-12">

                            @if ( session()->has('success') )

                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                            @endif

                            @if ( session()->has('error') )

                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                            @endif

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="exampleletter">
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <div class="add-btns">
                                     <a href="{{route('empforms.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp" style="margin-right: 0 !important;">Add Form</a>
                                </div>
                                    @else
                                @if($userrights->insurance_Agreement_addtab=='1')
                                    <div class="add-btns">
                                        <a href="{{route('empforms.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp" style="margin-right: 0 !important;">Add Form</a>

                                    </div>
                                @endif
                                @endif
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

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td>{{$form->aggtypes}}</td>

                                            <td>{{$form->formno}}</td>

                                            <td style="">{{$form->name}}</td>

                                            <td  class="text-center">
                                                <div style="display: flex; justify-content: center; align-items: center;"> 
                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                            <a class="btn-action btn-view-edit" href="{{route('empforms.edit', $form->id)}}"><i class="fa fa-edit"></i></a>

                                            @else
                                            @if($userrights->insurance_Agreement_edittab=='1')
                                            <a class="btn-action btn-view-edit" href="{{route('empforms.edit', $form->id)}}"><i class="fa fa-edit"></i></a>

                                            @endif
                                            @endif
                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                            {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('empforms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                            @else
                                            @if($userrights->emp_delete_form_rights=='1')
                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                            {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('empforms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                            @endif
                                            @endif

                                                <form action="{{ route('empforms.destroy',$form->id) }}" method="post" style="display:none" id="delete-id-{{$form->id}}">

                                                {{csrf_field()}} {{method_field('DELETE')}}

                                                </form>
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

            </div>

        </div>

    </div>

</div>



<div class="modal fade" id="addForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"

            aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Add Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('empforms.store') }}" method="post" name="formAdd" id="formAdd" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            <!--<div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Form No <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_no" name="form_no" required placeholder="Enter Form No">

                                </div>

                            </div>-->
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-sm-4">
                                    <label for="producttype">Type <span class="star-required"></span></label>
                                </div>
                                <div class="col-sm-7" style="margin-top:5px;">
                                        <select class="form-control" id="aggtypes" name="aggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                      </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskaggtypes error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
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
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename">Agreement</span> Name : <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="name" id="name" required>

                                </div>

                              <div class="col-lg-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div> 
                             <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">

                                <label for="form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>    

                                <span id="photo_file2"></span>           

                                    <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="form_file" name="form_file" onchange="pressedfed_file1()">

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskform_file error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

                            </div>
                             <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
                                          <textarea name="description" id="description" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                             <!--<div class="form-group" style="margin-top:5px;" required>

                                <div class="col-sm-4">

                                    <label for="industry_name">Form Name <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_name" name="form_name" required placeholder="Enter Form Name">

                                </div>

                            </div>-->



                           

                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:42.333333%">

                                    <button type="submit" id="addFormInfo" class="btn primary1 btn_new_save" style="width: 78px !important; padding:0px !important; height:26px !important">Save</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <div class="modal fade" id="editForm" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Edit Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('empformUpdate') }}" name="formEdit" method="post"

                            id="formEdit" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            {{method_field('PATCH')}}

                            <input type="hidden" name="form_id" id="form_id" value="">

                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Type <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                    <select class="form-control" id="aggtypesedit" name="editaggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                    </select>

                                </div>
                                
                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="usertypeedit" name="editusertype">
                                      <option value="">Select</option>
                                      <option value="All">All</option>
                                      <option value="Employee">Employee</option>
                                      <option value="Client">Client</option>
                                      <option value="Client Employee">Client Employee</option>
                                    </select>

                                </div>

                            </div>
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename"></span> Name : <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="edit_form_name" id="edit_form_name" required>

                                </div>

                            </div> 


                            <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <label for="edit_form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>  

                                <span id="photo_file1"></span>             

                                <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="edit_form_file" name="edit_form_file" onchange="pressedfed_file()">

                                <a href="" target="_blank" id="FormFile" style="display:none;"><img style="margin-left:20px;height:40px;" src="{{s3_public_url('admincss/img/icon_pdf.png')}}"></a>

                                </div>

                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <textarea name="description" id="descriptionedit" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:43.333333%">

                                    <button type="submit" id="updateForm" class="btn primary1 btn_new_save updateForm" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Update</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
            @else
            @if($userrights->emp_view_form_rights == '1')
            <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

                        <div class="col-md-12">

                            @if ( session()->has('success') )

                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                            @endif

                            @if ( session()->has('error') )

                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                            @endif

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="exampleletter">
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <div class="add-btns">
                                    <a href="{{route('empforms.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp" style="margin-right: 0 !important;">Add Form</a>
                                </div>
                                    @else
                                @if($userrights->insurance_Agreement_addtab=='1')
                                    <div class="add-btns">
                                        <a href="{{route('empforms.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp" style="margin-right: 0 !important;">Add Form</a>
                                    </div>
                                @else
                                 <div class="add-btns">
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary btn-block add_new_emp" style="margin-right: 0 !important;">Add Form</a>
                                    </div>
                                @endif
                                @endif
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

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td>{{$form->aggtypes}}</td>

                                            <td>{{$form->formno}}</td>

                                            <td style="">{{$form->name}}</td>

                                            <td style="width:120px;" class="text-center">
                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                            <a class="btn-action btn-view-edit" href="{{route('empforms.edit', $form->id)}}"><i class="fa fa-edit"></i></a>                                            
                                            @else
                                            @if($userrights->insurance_Agreement_edittab=='1')
                                            <a class="btn-action btn-view-edit" href="{{route('empforms.edit', $form->id)}}"><i class="fa fa-edit"></i></a>                                            
                                            @else
                                            <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                            @endif
                                            @endif
                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                            {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('empforms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                            @else
                                            @if($userrights->emp_delete_form_rights=='1')
                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                            {event.preventDefault();document.getElementById('delete-id-{{$form->id}}').submit();} else{event.preventDefault();}" href="{{route('empforms.destroy',$form->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                            @else
                                              <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                            @endif
                                            @endif

                                                <form action="{{ route('empforms.destroy',$form->id) }}" method="post" style="display:none" id="delete-id-{{$form->id}}">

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

    </div>

</div>



<div class="modal fade" id="addForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"

            aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Add Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('empforms.store') }}" method="post" name="formAdd" id="formAdd" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            <!--<div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Form No <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_no" name="form_no" required placeholder="Enter Form No">

                                </div>

                            </div>-->
                            <div class="form-group" style="margin-top:5px;">
                                <div class="col-sm-4">
                                    <label for="producttype">Type <span class="star-required"></span></label>
                                </div>
                                <div class="col-sm-7" style="margin-top:5px;">
                                        <select class="form-control" id="aggtypes" name="aggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                      </select>
                                </div>
                                <div class="col-lg-1 purchase_estimate_date-asteriskaggtypes error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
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
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename">Agreement</span> Name : <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="name" id="name" required>

                                </div>

                              <div class="col-lg-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                            </div> 
                             <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">

                                <label for="form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>    

                                <span id="photo_file2"></span>           

                                    <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="form_file" name="form_file" onchange="pressedfed_file1()">

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskform_file error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

                            </div>
                             <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-7" style="margin-top:5px;">
                                          <textarea name="description" id="description" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                             <!--<div class="form-group" style="margin-top:5px;" required>

                                <div class="col-sm-4">

                                    <label for="industry_name">Form Name <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <input type="text" class="form-control" id="form_name" name="form_name" required placeholder="Enter Form Name">

                                </div>

                            </div>-->



                           

                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:42.333333%">

                                    <button type="submit" id="addFormInfo" class="btn primary1 btn_new_save" style="width: 78px !important; padding:0px !important; height:26px !important">Save</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>



        <div class="modal fade" id="editForm" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="exampleModalLabel">Edit Form<button type="button"

                                class="close" data-dismiss="modal" aria-label="Close">

                                <span aria-hidden="true">&times;</span>

                            </button></h5>



                    </div>

                    <div class="modal-body" style="width: 100%;">

                        <form action="{{ route('empformUpdate') }}" name="formEdit" method="post"

                            id="formEdit" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            {{method_field('PATCH')}}

                            <input type="hidden" name="form_id" id="form_id" value="">

                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Type <span class="star-required"></span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                    <select class="form-control" id="aggtypesedit" name="editaggtypes">
                                        <option value="">Select</option>
                                        <option value="Agreement">Agreement</option>
                                        <option value="Form">Form</option>
                                        <option value="Client Letter">Client Letter</option>
                                        <option value="FSC Letter">FSC Letter</option>
                                    </select>

                                </div>
                                
                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">User Type <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                        <select class="form-control" id="usertypeedit" name="editusertype">
                                      <option value="">Select</option>
                                      <option value="All">All</option>
                                      <option value="Employee">Employee</option>
                                      <option value="Client">Client</option>
                                      <option value="Client Employee">Client Employee</option>
                                    </select>

                                </div>

                            </div>
                                 <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype"><span class="changename"></span> Name : <span class="star-required">*</span></label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <input type="text" class="form-control" name="edit_form_name" id="edit_form_name" required>

                                </div>

                            </div> 


                            <div class="form-group">

                                <div class="col-sm-4">

                                    <label for="productname">Upload Form</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">

                                <label for="edit_form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                    Browse For File...

                                </label>  

                                <span id="photo_file1"></span>             

                                <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="edit_form_file" name="edit_form_file" onchange="pressedfed_file()">

                                <a href="" target="_blank" id="FormFile" style="display:none;"><img style="margin-left:20px;height:40px;" src="{{s3_public_url('admincss/img/icon_pdf.png')}}"></a>

                                </div>

                            </div>
                            <div class="form-group" style="margin-top:5px;">

                                <div class="col-sm-4">

                                    <label for="producttype">Description:</label>

                                </div>

                                <div class="col-sm-8" style="margin-top:5px;">
                                          <textarea name="description" id="descriptionedit" class=" form-control" ></textarea>
                                             
                                                                        </div>

                            </div> 
                            <div class="form-group">

                                <div class="col-sm-12 col-sm-offset-4" style="margin-top:5px;display:flex;margin-left:43.333333%">

                                    <button type="submit" id="updateForm" class="btn primary1 btn_new_save updateForm" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Update</button>

                                    <a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
            @else
            <h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
            @endif  
            @endif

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

                type: "post",

                url: "{{ route('empeditFormInfo') }}",

                data: {

                    id: id

                },

                success: function(data) {
                   
                    var url = "{{url('empforms')}}"+'/'+data.file_name;

                    $('#edit_form_no').val(data['form_no']);

                    $('#edit_form_name').val(data['name']);

                     $('#aggtypesedit').val(data['aggtypes']);

                     $('#usertypeedit').val(data['usertype']);

                     $('#descriptionedit').val(data['description']);

                     $('.changename').html(data['aggtypes']);

                    $('#form_id').val(data['id']);

                    $('#FormFile').attr('href',url);

                    $('#FormFile').show();

                    $('#formEdit').attr('action',action);

                    $('#editForm').modal('show');

                }

            });

        }

        window.pressedfed_file = function(){

        var b = document.getElementById('edit_form_file');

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

        var b = document.getElementById('form_file');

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

                form_file: { 

                    required: true

                }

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

                form_file: { 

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

                    "targets": [0,3,4]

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

            $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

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

    $('#name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskname').hide();
    });
    $('#usertype').change(function(e) {
        $('.purchase_estimate_date-asteriskusertype').hide();
    });
    $('#aggtypes').change(function(e) {
        $('.purchase_estimate_date-asteriskaggtypes').hide();
    });
    $('#form_file').change(function(e) {
        $('.purchase_estimate_date-asteriskform_file').hide();
    });
</script>
 
    @endsection()