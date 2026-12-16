@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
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

    .dt-buttons {margin-right: 120px;margin-bottom: 10px;}
    .add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1;}
    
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
    }

    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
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
              <h3 style="margin:0;">Edit -- Agreement / Form / Letter</h3>
           </div>
        </div>
     </section>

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

                            <div class="add-btns">

                                <a data-toggle="modal" data-target="#addForm" class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Form</a>

                            </div>
                            <div class="col-md-12"> 
                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="exampleletter">


                                    <thead>

                                        <tr>

                                            <th width="5%">No</th>

                                            <th>Type</th>

                                            <th>Form Name</th>

                                            <th width="5%">File</th>

                                            <th width="8%">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($forms as $form)

                                        <tr>

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td>{{$form->usertype}}</td>

                                            <td>{{$form->name}}</td>

                                            <td class="text-center" style="text-align:center"><a target="_blank" href="{{url('forms/'.$form->file_name)}}"><img height="20px" src="{{URL::asset('public/admincss/img/icon_pdf.png')}}"></a></td>

                                            <td style="width:120px;" class="text-center">

                                                <a class="btn-action btn-view-edit" id="EditFormLink" style="background:transparent" href="javascript:void(0)" data-action="{{ route('forms.update', $form->id)}}" onclick="getForm({{ $form->id }})" data-id="{{ $form->id }}"><i class="fa fa-edit" style="color:#0f4cc5 !important"></i></a>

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

        </div>

    </div>

</div>

    @php
        $Aggrements = \App\admin\Aggrement::all();
      @endphp

<div class="modal fade" id="addForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Add Agreement / Form / Ltr</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>



            </div>

            <div class="modal-body" style="width: 100%;">

                <form action="{{ route('forms.store') }}" method="post" name="formAdd" id="formAdd" enctype="multipart/form-data">

                    {{ csrf_field() }}

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4 text-right">

                            <label for="producttype">Type <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-6" style="margin-top:5px;">
                            <select class="form-control" id="aggtypes" name="aggtypes">
                             <option value="">Select</option>
                                @foreach($Aggrements as $Aggrement)  
                                <option value="{{ $Aggrement->type }}">{{$Aggrement->type}}</option>
                                @endforeach
                            </select>

                        </div>
                        
                        <div class="col-lg-1 purchase_estimate_date-asteriskaggtypes error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                   
                    <div class="col-md-2 pm-btn" >
                    <a href="#" data-toggle="modal" data-target="#addContact" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;
                    <a href="#" data-toggle="modal" data-target="#basicTeamListModal" class="redius">
                        <i class="fa fa-minus"></i>
                    </a>      
                    </div>
                    </div>
                    @php
                    $Fromto = DB::table('aggreement_subtype')->get();
                    @endphp
                    <div class="form-group" style="margin-top:5px;">
                        <div class="col-md-4 text-right">
                            <label for="producttype">Sub Type : <span class="star-required"></span></label>
                        </div>
                        <div class="col-md-6" style="margin-top:5px;">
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
                            <a href="#" data-toggle="modal" data-target="#basicTeamListModalsub" class="redius">
                                <i class="fa fa-minus"></i>
                            </a>      
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4 text-right">

                            <label for="producttype">User Type <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-6" style="margin-top:5px;">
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

                    @php
                        $state = DB::table('taxstates')->get();
                        @endphp
                        <div class="form-group" style="margin-top:5px;">
                        <div class="col-md-4 text-right">
                            <label for="producttype"> State :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-6" style="margin-top:5px;">
                            <select class="form-control" id="state" name="state">
                                <option value="">Select</option>
                                @foreach($state->unique('state') as $bus)
                                <option value="{{$bus->state}}">{{$bus->state}}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="uState" value="1" name="uState" >
                            <label class="fsc-form-label" for="uState">&nbsp;Universal</label>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:5px;">
                        <div class="col-md-4 text-right">
                            <label for="producttype">County :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-6" style="margin-top:5px;">
                            <select class="form-control" name="county" id="county">
                                
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="uCounty" value="1" name="uCounty" >
                            <label class="fsc-form-label" for="uCounty">&nbsp;Universal</label>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:5px;">
                        <div class="col-md-4 text-right">
                            <label for="producttype">City :<span class="star-required"></span></label>
                        </div>
                        <div class="col-md-6" style="margin-top:5px;">
                            <input type="text" class="form-control" name="cityname" id="cityname">
                        </div>
                        <div class="col-md-2">
                            <input type="checkbox" id="uCity" value="1" name="uCity" >
                            <label class="fsc-form-label" for="uCity">&nbsp;Universal</label>
                        </div>
                    </div>
                       
                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4 text-right">

                            <label for="producttype"><span class="changename">Agreement</span> Name : <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-7" style="margin-top:5px;">
                            <input type="text" class="form-control" name="name" id="name" required>

                        </div>

                        <div class="col-lg-1 purchase_estimate_date-asteriskname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    </div>
                    <div class="form-group">

                        <div class="col-md-4 text-right">

                            <label for="productname">Upload Form <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-7" style="margin-top:5px;">

                            <label for="form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                Browse For File...

                            </label>

                            <span id="photo_file2"></span>

                            <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="form_file" name="form_file" onchange="pressedfed_file1()">

                        </div>
                         <div class="col-lg-1 purchase_estimate_date-asteriskform_file error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                    </div>
                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4 text-right">

                            <label for="producttype">Description:</label>

                        </div>

                        <div class="col-md-7" style="margin-top:5px;">
                            <textarea name="description" id="editor1" class=" form-control"></textarea>

                        </div>

                    </div>
                    
                    <div class="form-group">

                        <div class="col-md-8 col-md-offset-4" >
                            <div class="btn-box">
                                <ul>
                                    <li><button type="submit" id="addFormInfo" class="btn primary1 btn_new_save" style="width: 78px !important; padding:0px !important; height:26px !important">Save</button></li>
                                    <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important"> Cancel </a></li>
                                </ul>
                            </div>                          
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>



<div class="modal fade" id="editForm" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Edit Form </h5>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>



            </div>

            <div class="modal-body" style="width: 100%;">

                <form action="{{ route('formUpdate') }}" name="formEdit" method="post" id="formEdit" enctype="multipart/form-data">

                    {{ csrf_field() }}

                    {{method_field('PATCH')}}

                    <input type="hidden" name="form_id" id="form_id" value="">

                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4">

                            <label for="producttype">Type <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-8" style="margin-top:5px;">
                            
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

                        <div class="col-md-4">

                            <label for="producttype">User Type <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-8" style="margin-top:5px;">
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

                        <div class="col-md-4">

                            <label for="producttype"><span class="changename"></span> Name : <span class="star-required"></span></label>

                        </div>

                        <div class="col-md-8" style="margin-top:5px;">
                            <input type="text" class="form-control" name="edit_form_name" id="edit_form_name" required>

                        </div>

                    </div>


                    <div class="form-group">

                        <div class="col-md-4">

                            <label for="productname">Upload Form</label>

                        </div>

                        <div class="col-md-8" style="margin-top:5px;">

                            <label for="edit_form_file" style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                Browse For File...

                            </label>

                            <span id="photo_file1"></span>

                            <input type="file" accept="application/pdf" style="visibility:hidden;position: absolute; top:0px;" class="form-control" id="edit_form_file" name="edit_form_file" onchange="pressedfed_file()">

                            <a href="" target="_blank" id="FormFile" style="display:none;"><img style="margin-left:20px;height:40px;" src="{{URL::asset('public/admincss/img/icon_pdf.png')}}"></a>

                        </div>

                    </div>
                    <div class="form-group" style="margin-top:5px;">

                        <div class="col-md-4">

                            <label for="producttype">Description:</label>

                        </div>

                        <div class="col-md-8" style="margin-top:5px;">
                            <textarea name="description" id="descriptionedit" class=" form-control"></textarea>

                        </div>

                    </div>
                    <div class="form-group">
                        <div class="col-md-8 col-md-offset-4">
                            <div class="btn-box">
                                <ul>
                                    <li><button type="submit" id="updateForm" class="btn primary1 btn_new_save updateForm" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                    <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;"> Cancel </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="addContact" tabindex="-1" role="dialog"

            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog" role="document" >

                <div class="modal-content">

                    <div class="modal-header">

                        <h3 class="modal-title" id="exampleModalLabel"> Agreement type </h3>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="/live/Ganesh-Admin/forms" method="post" id="ajax" onsubmit="submitForm(event)">

                        {{ csrf_field() }}
                        <div class="modal-body">
                        </br>
                        <div class="col-md-12">
                            <input type="text" id="type" name="type" class="form-control"placeholder="Type"  style="text-align: center;">
                        </div>

                        
                        </br></br>
                        <div class="modal-footer" style="text-align: center;display:flex;justify-content: center;">

                            <button type="submit" id="addopt" class="btn_new_save"  style="border-radius: 7px !important;width:78px !important; padding:0px !important; height:26px !important; margin-right:15px;margin-bottom: 0;">Save</button>

                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important;width:78px !important; height:26px !important; padding:0px !important;margin-bottom: 0;">Close</button>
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
            <div class="modal-header" style="background:#038ee0;">

            <h3 class="modal-title" id="exampleModalLabel" style="text-align:center;">Aggrement<button
                    type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </h3>
        </div>
      @php
        $Aggrement = \App\admin\Aggrement::all();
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
                                            <div class="editdelete pull-right" >
                                            <a class="edit btn-action btn-edit  removeButton" style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a class="delete22 btn-action btn-delete " style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-trash"></i>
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
                                        <li><input type="submit" name="submit"  value="Save" style="margin-bottom:0; margin-top:5px;"></li>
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
            <button type="button" style="margin-top:10px;border:1px solid; background-color:#cb191d; color:white;" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

            <div class="modal-dialog" role="document" style="">

                <div class="modal-content">

                    <div class="modal-header">

                        <h3 class="modal-title" id="exampleModalLabel">Agreement Sub Type </h3>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button>
                    </div>

                    <form action="" method="post" id="fromto_ajax" >

                        {{ csrf_field() }}
                          <div class="modal-body">                           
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
        <div class="modal-dialog" role="document" style="">
         <div class="modal-content">
            <div class="modal-header" style="background:#038ee0;">
               <h3 class="modal-title" id="exampleModalLabel" style="text-align:center;">Agreement Sub Type <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button></h3>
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
  $(function () {
    CKEDITOR.replace('descriptionedit')
    $('#descriptionedit').wysihtml5()
  })

</script>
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

            url: "{{ route('editFormInfo') }}",

            data: {

                id: id

            },

            success: function(data) {

                var url = "{{url('forms')}}" + '/' + data.file_name;

                $('#edit_form_no').val(data['form_no']);

                $('#edit_form_name').val(data['name']);

                $('#aggtypesedit').val(data['aggtypes']); 

                $('#usertypeedit').val(data['usertype']);  

                $('#descriptionedit').val(data['description']);
         

                $('.changename').html(data['aggtypes']);

                $('#form_id').val(data['id']);

                $('#FormFile').attr('href', url);

                $('#FormFile').show();

                $('#formEdit').attr('action', action);

                $('#editForm').modal('show');

            }

        });

    }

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

        var table = $('#exampleletter').DataTable({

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

                    extend: 'copyHtml5',

                    text: '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                    titleAttr: 'Copy',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'excelHtml5',

                    title: 'List of Ratings',

                    text: '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'csvHtml5',

                    title: 'List of Ratings',

                    text: '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'pdfHtml5',

                    title: 'List of Ratings',

                    text: '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend: 'print',

                    text: '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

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
        
        $('#addopt').on('click', function () {
            var type = $('#type').val();

            $.ajax({
                type: 'POST',
                url: '{{ route('aggrement.add') }}',
                data: {
                    '_token': $('input[name=_token]').val(),
                    'Type': type
                },
                success: function (data) {
                        location.reload();
                    if (data) {
                        // Optionally, you can perform actions on success
                        $('#addContact').modal('hide');
                    } else {
                        console.error('Error adding business type');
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
    $(document).ready(function () {
        $('.delete22').on('click', function () {
            var aggrementId = $(this).data('aggrement-id');

            if (confirm('Are you sure you want to delete this Aggrement?')) {
                $.ajax({
                    type: 'POST',
                    url: '/delete-aggrement',
                    data: {
                        '_token': $('input[name=_token]').val(),
                        'aggrement_id': aggrementId
                    },
                    success: function (data) {
                          location.reload();
                        if (data.success) {
                            console.log('Aggrement deleted successfully');
                            $('#cur_' + aggrementId).remove();
                        } else {
                            console.error('Error deleting Fromto Name');
                        }
                    },
                    error: function (data) {
                        console.error('AJAX request failed');
                    }
                });
            }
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

@endsection()