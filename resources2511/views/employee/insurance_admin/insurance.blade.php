@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
.panel .panel-body-form{
        padding: 10px!important;
}
/*.content-wrapper{
    margin-top: 30px !important;
}*/
.clTelephone{
    width:110px;
}
.buttons-copy{
    display:none;
}
.table>tbody>tr>td, .table>tfoot>tr>td, .table>thead>tr>td {
    font-size: 14px;
    padding: 3px;
}
table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting {
    padding-right: 5px;
    background: #ffffdd !important;
}
.panel .table > thead > tr > td:first-child, .panel .table > thead > tr > th:first-child, .panel .table > tbody > tr > td:first-child, .panel .table > tbody > tr > th:first-child, .panel .table > tfoot > tr > td:first-child, .panel .table > tfoot > tr > th:first-child {
    padding-left: 10px;
}
.panel .table > thead > tr > td:last-child, .panel .table > thead > tr > th:last-child, .panel .table > tbody > tr > td:last-child, .panel .table > tbody > tr > th:last-child, .panel .table > tfoot > tr > td:last-child, .panel .table > tfoot > tr > th:last-child {
    padding-left: 10px;
}
.dt-buttons {
    float: right;
    margin-bottom: 20px;
    text-align: right;
}
.btn-block {
    width: 100% !important;
}
.pull-right-add {
    left: 66% !important;
    width: 20%;
}
.dt-button {
  width:10% !important;
}
.dt-button img{
   width:100% !important;
}
.pull-right-add {
    left: 55% !important;
    width: 22%;
}
.btn-action{
        margin: 0 0px 0 0 !important;
}
.panel .table > thead > tr > td:last-child, .panel .table > thead > tr > th:last-child, .panel .table > tbody > tr > td:last-child, .panel .table > tbody > tr > th:last-child, .panel .table > tfoot > tr > td:last-child, .panel .table > tfoot > tr > th:last-child {
    padding-left: 2px;
}
.btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
</style>
     <style type="text/css">
     .color1 {
      appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /: ;
    Add a border to create the checkbox box /: ;
    outline: none;
    cursor: pointer;
    border-radius: 3px;
}

.color1:checked {
  background-color: #CAE9D1;
}

.color2 {
      appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /: ;
    Add a border to create the checkbox box /: ;
    outline: none;
    cursor: pointer;
    border-radius: 3px;
}

.color2:checked {
  background-color: #C4DEFC;
}

.color3all {
      appearance: none;
    width: 15px;
    height: 15px;
    /* border: 2px solid #000; */
    /: ;
    Add a border to create the checkbox box /: ;
    outline: none;
    cursor: pointer;
    border-radius: 3px;
}

.color3all:checked {
 background: #F6CCD1 !important;
}

.color4 {
      appearance: none;
    width: 15px;
    height: 15px;
    border: 2px solid #000;
    /: ;
    Add a border to create the checkbox box /: ;
    outline: none;
    cursor: pointer;
    border-radius: 3px;
}

.color4:checked {
  background-color: #FFF1C8;
}
          </style>
  <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1 class="panel-title">List of Insurance Company / Wholesaler<span style="float:right;">View / Edit</span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body" style="padding:0px;">
              <div class="panel-body-form">
              
                <div class="col-md-12">
                  
                  <div class="row">
                     @if ( session()->has('success') )
                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                     @endif
                  </div>
          
                </div>
               
                <div class="col-md-12" style="padding:0px;">
                  <div class="table-responsive">
                    <div class="col-md-3 pull-left-add">
                      <div class="dropdown">
                        <label>Filter: </label>
                          <label><select style="width: 95px;" class="form-control" id="ddlPassport" onchange = "ShowHidetable()">
                              <option value="" data-select2-id="19">Select</option>
                              <option value="L" data-select2-id="20">Life &amp; Health</option>
                              <option value="P" data-select2-id="21">Property &amp; Casualty</option>
                              <option value="A" data-select2-id="22">Annuity</option>
                              <option value="B" data-select2-id="23">Bond</option>
                            </select></label>
                      </div>
                    </div>
                    <table class="table table-bordered" id="example">
                        <div class="col-md-3 pull-right-add fixed-element" style="position: fixed;margin-left: -37px;margin-top: 10px;width: 15%;margin-top: 12px;">
                            <a href='{{url('/Ganesh-Admin/insurance/create')}}' class="btn btn-primary btn-block add_new_emp" style="margin-top: -9px;">Add Insurance Company</a>
                            
                        </div>
                         <div class="col-md-12 pull-right-add" style="white-space: nowrap;margin-top: 6px;margin-left: 162px;">
                             <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;">&nbsp;&nbsp;Life & Health&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #C4DEFC;">&nbsp;&nbsp;&nbsp;&nbsp;Annuity&nbsp;&nbsp;<input type="checkbox" class="color3all" name="" readonly style="background: #F6CCD1;">&nbsp;&nbsp;Property & Casualty&nbsp;&nbsp;<input type="checkbox" name="" readonly class="color4" style="background: #FFF1C8;">&nbsp;&nbsp;Bond
                         </div>
                      <thead>
                         
                        <tr class="content">
                          <th style="text-align:center;" >No </th>
                          <th style="text-align:center;width:80px;">DMI Ins Co. ID</th>
                          <th style="text-align:center;">Insurance Co. Name</th>
                           <th style="text-align:center;">Type of Ins. Co.</th>
                          <th style="text-align:center;">Ins. Co. Role</th>
                          <th style="text-align:center;">Business In</th>
                          <th style="text-align:center;" class="clTelephone">Telephone</th>
                          <th style="text-align:center;">Status</th>
                          <th style="text-align:center;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody class="dvPassport">
                        
                       @foreach($insurance as $insure)
                      
                             <?php 
                        $typeoflice=explode(',',$insure->type_of_insurance_company);
                        $counttype=count($typeoflice);
                        if($counttype=='1')
                        { 
                            if($insure->type_of_insurance_company=='Life-Health')
                            { ?>
                                  <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                         
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                 <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                           <?php }elseif ($insure->type_of_insurance_company=='Annuity') {
                                ?>
                                <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Property-Casualty') {
                                ?>
                                <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                            <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                               <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                               
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Bond') {
                               ?>
                                <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                
                           <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                               <?php
                            }
                            ?>

                           
                        <? }else{ ?>
                                   <tr>
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <?php 
                       $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                       ?>
                                 <td >{{$result}}</td>
                        
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                      
                             <td> 
                             @if($insure->sub_type_of_insurance_company)  <?php 
                       $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                        $result1 = implode(', ', $parts1);
                       ?>{{$result1}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                       <?php }
                        ?>
                       
                        @endforeach
                     
                        
                      </tbody>

                      <tbody class="dvPassport1" style="display: none;">
                        
                       @foreach($insurancelife as $insure)
                      
                             <?php 
                        $typeoflice=explode(',',$insure->type_of_insurance_company);
                        $counttype=count($typeoflice);
                        if($counttype=='1')
                        { 
                            if($insure->type_of_insurance_company=='Life-Health')
                            { ?>
                                  <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                         
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                 <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                           <?php }elseif ($insure->type_of_insurance_company=='Annuity') {
                                ?>
                                <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Property-Casualty') {
                                ?>
                                <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                            <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                               <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                               
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Bond') {
                               ?>
                                <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                
                           <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                               <?php
                            }
                            ?>

                           
                        <? }else{ ?>
                                   <tr>
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <?php 
                       $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                       ?>
                                 <td >{{$result}}</td>
                        
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                      
                             <td> 
                             @if($insure->sub_type_of_insurance_company)  <?php 
                       $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                        $result1 = implode(', ', $parts1);
                       ?>{{$result1}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                       <?php }
                        ?>
                       
                        @endforeach
                     
                        
                      </tbody>
                       <tbody class="dvPassport2" style="display: none;">
                        
                       @foreach($insuranceProperty as $insure)
                      
                             <?php 
                        $typeoflice=explode(',',$insure->type_of_insurance_company);
                        $counttype=count($typeoflice);
                        if($counttype=='1')
                        { 
                            if($insure->type_of_insurance_company=='Life-Health')
                            { ?>
                                  <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                         
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                 <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                           <?php }elseif ($insure->type_of_insurance_company=='Annuity') {
                                ?>
                                <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Property-Casualty') {
                                ?>
                                <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                            <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                               <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                               
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Bond') {
                               ?>
                                <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                
                           <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                               <?php
                            }
                            ?>

                           
                        <? }else{ ?>
                                   <tr>
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <?php 
                       $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                       ?>
                                 <td >{{$result}}</td>
                        
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                      
                             <td> 
                             @if($insure->sub_type_of_insurance_company)  <?php 
                       $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                        $result1 = implode(', ', $parts1);
                       ?>{{$result1}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                       <?php }
                        ?>
                       
                        @endforeach
                     
                        
                      </tbody>
                       <tbody class="dvPassport3" style="display: none;">
                        
                       @foreach($insuranceAnnuity as $insure)
                      
                             <?php 
                        $typeoflice=explode(',',$insure->type_of_insurance_company);
                        $counttype=count($typeoflice);
                        if($counttype=='1')
                        { 
                            if($insure->type_of_insurance_company=='Life-Health')
                            { ?>
                                  <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                         
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                 <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                           <?php }elseif ($insure->type_of_insurance_company=='Annuity') {
                                ?>
                                <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Property-Casualty') {
                                ?>
                                <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                            <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                               <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                               
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Bond') {
                               ?>
                                <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                
                           <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                               <?php
                            }
                            ?>

                           
                        <? }else{ ?>
                                   <tr>
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <?php 
                       $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                       ?>
                                 <td >{{$result}}</td>
                        
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                      
                             <td> 
                             @if($insure->sub_type_of_insurance_company)  <?php 
                       $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                        $result1 = implode(', ', $parts1);
                       ?>{{$result1}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                       <?php }
                        ?>
                       
                        @endforeach
                     
                        
                      </tbody>
                      <tbody class="dvPassport4" style="display: none;">
                        
                       @foreach($insuranceBond as $insure)
                      
                             <?php 
                        $typeoflice=explode(',',$insure->type_of_insurance_company);
                        $counttype=count($typeoflice);
                        if($counttype=='1')
                        { 
                            if($insure->type_of_insurance_company=='Life-Health')
                            { ?>
                                  <tr style="background-color:#CAE9D1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                         
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                 <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                           <?php }elseif ($insure->type_of_insurance_company=='Annuity') {
                                ?>
                                <tr style="background-color:#C4DEFC">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Property-Casualty') {
                                ?>
                                <tr style="background-color:#F6CCD1">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                            <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                               <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                           
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                               
                                <?php
                            }elseif ($insure->type_of_insurance_company=='Bond') {
                               ?>
                                <tr style="background-color:#FFF1C8">
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <td >{{$insure->type_of_insurance_company}}</td>
                          
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                       
                                
                           <td>@if($insure->sub_type_of_insurance_company) {{$insure->sub_type_of_insurance_company}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                              
                               <?php
                            }
                            ?>

                           
                        <? }else{ ?>
                                   <tr>
                          <td style="text-align:center">{{$loop->index+1}}</td> 
                          <td style="white-space: nowrap;">{{$insure->insuranceid}}</td>
                          <td><a class="btn-action" href="{{route('insurance.edit',$insure->id)}}">{{$insure->company_name}}</a></td>
                           <?php 
                       $parts = explode(",", $insure->type_of_insurance_company);
                        $result = implode(', ', $parts);
                       ?>
                                 <td >{{$result}}</td>
                        
                          <td>{{str_replace('Insurance','Ins',str_replace('Company','Co',str_replace('Wholesaler','Wh',$insure->type)))}}</td>
                      
                             <td> 
                             @if($insure->sub_type_of_insurance_company)  <?php 
                       $parts1 = explode(",", $insure->sub_type_of_insurance_company);
                        $result1 = implode(', ', $parts1);
                       ?>{{$result1}} @else - @endif</td>
                          
                          <td style="text-align:center">{{$insure->telephone1}}</td>
                          <td style="text-align:center">@if($insure->itype == 'Accepted') <a class="action_btn btn_edit" style="pointer-events:none;background-color:#00ff2a;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'database') <a class="action_btn btn_delete" style="pointer-events:none;background-color:white;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'To Apply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#00ffff;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Application under process') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#FFFF00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Submitted') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffff00;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Waiting for reply') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#ffc600;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold By DMI') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#fef99b;color:black" href="">{{ucfirst($insure->itype)}}</a> @elseif($insure->itype == 'Hold by Ins Co') <a class="action_btn btn_delete" style="pointer-events:none;background-color:#c6ff00;color:black" href="">{{ucfirst($insure->itype)}}</a>  @else <a class="action_btn btn_delete" style="pointer-events:none" href="">{{ucfirst($insure->itype)}}</a> @endif </td>
                          <td style="text-align:center;">
                            <a class="btn-action" href="{{route('insurance.edit',$insure->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
<form action="{{ route('insurance.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                          </td>
                           </tr>
                       <?php }
                        ?>
                       
                        @endforeach
                     
                        
                      </tbody>
                    </table>
                    <div id="customPagination" style="float: right;margin-top: -29px;margin-right: 11px;">
                        <label for="pageInput">Go to page: </label>
                        <input type="number" id="pageInput" min="1" value="1">
                        <button id="goToPage">Go</button>
                    </div>
                  </div>
                </div>
                
                <!--<div class="col-md-12">
                  <div class="row">
                    <div class="col-md-4">
                      <div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
                    </div>
                    <div class="col-md-8">
                      <nav aria-label="Page navigation example " class="pull-right">
                        <ul class="pagination">
                          <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                          <li class="page-item"><a class="page-link" href="#">1</a></li>
                          <li class="page-item"><a class="page-link" href="#">2</a></li>
                          <li class="page-item"><a class="page-link" href="#">3</a></li>
                          <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                      </nav>
                    </div>
                  </div>
                </div>-->
                
              </div>
            </div>
          </div>
            
        </div>
      </div>
    </div>
         <script>
          $(document).ready(function() {
            var table = $('#sampleTable4').DataTable( {
        "dom": 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4,5,6,7]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,8]
        }
     ],
         "pageLength": 10,

        "pagingType": 'full_numbers',
          "language": {
            "oPaginate": {
               "sNext": '<i class="fa fa-forward"></i>',
               "sPrevious": '<i class="fa fa-backward"></i>',
               "sFirst": '<i class="fa fa-step-backward"></i>',
               "sLast": '<i class="fa fa-step-forward"></i>'
            }
        },
     "order": [[ 1, 'asc' ]],
        buttons: [
            {
                extend:    'copyHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                titleAttr: 'Copy',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'excelHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'csvHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                titleAttr: 'CSV',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'pdfHtml5',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                titleAttr: 'PDF',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            },
            {
                extend:    'print',
                text:      '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                titleAttr: 'Print',
                exportOptions: {
                    columns: "thead th:not(.noExport)"
                }
            }
        ]

    } );
   $('#goToPage').on('click', function() {
        var page = $('#pageInput').val();
        if (page > 0) {
            table.page(page - 1).draw('page');
        }
    });
    $('input.global_filter').on( 'keyup click', function () {
        filterGlobal();
    } );
 
    $('input.column_filter').on( 'keyup click', function () {
        filterColumn( $(this).parents('tr').attr('data-column') );
    } );
table.on( 'order.dt search.dt', function () {
        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
    } ).draw();

          });
          function filterGlobal () {
    $('#example').DataTable().search(
        $('#global_filter').val(),
        $('#global_regex').prop('checked'),
        $('#global_smart').prop('checked')
    ).draw();
}
 
function filterColumn ( i ) {
    $('#example').DataTable().column( i ).search(
        $('#col'+i+'_filter').val(),
        $('#col'+i+'_regex').prop('checked'),
        $('#col'+i+'_smart').prop('checked')
    ).draw();
}
    </script>
     <script>
    window.addEventListener('scroll', function() {
      var fixedElement = document.querySelector('.fixed-element');
      var content = document.querySelector('.content');

      if (window.scrollY > content.offsetTop - fixedElement.clientHeight) {
        fixedElement.classList.add('scrolling');
      } else {
        fixedElement.classList.remove('scrolling');
      }
    });
  </script>

<style>
    .scrolling {
    position: relative !important;
    top: auto;
    
  }
</style>
<script type="text/javascript">
$("#ddlPassport").change(function () {
   if($('#ddlPassport option:selected').val()=='L')
   {
    $('.dvPassport').hide();
    $('.dvPassport1').show();
    $('.dvPassport2').hide();
    $('.dvPassport3').hide();
    $('.dvPassport4').hide();
   }else if ($('#ddlPassport option:selected').val()=='P') {

        $('.dvPassport').hide();
        $('.dvPassport1').hide();
        $('.dvPassport2').show();
        $('.dvPassport3').hide();
        $('.dvPassport4').hide();
    }
   else if ($('#ddlPassport option:selected').val()=='A'){
          $('.dvPassport').hide();
          $('.dvPassport1').hide();
          $('.dvPassport2').hide();
          $('.dvPassport3').show();
         $('.dvPassport4').hide();
    }
    else if ($('#ddlPassport option:selected').val()=='B'){
          $('.dvPassport').hide();
          $('.dvPassport1').hide();
          $('.dvPassport2').hide();
          $('.dvPassport3').hide();
         $('.dvPassport4').show();
    }else{
          $('.dvPassport').show();
          $('.dvPassport1').hide();
          $('.dvPassport2').hide();
          $('.dvPassport3').hide();
         $('.dvPassport4').hide();   
    }
    });
</script>
<script>
        $(document).ready(function() {
            $('#example').DataTable({
                "dom": '<"top"f>rt<"bottom"lp>',
                pagingType: 'full_numbers',
                lengthMenu: [10, 25, 50, 100],
                pageLength: 10, // Default number of records per page
            });
        });
    </script>
<style type="text/css">
  .dataTables_length {
    margin-top: 10px;
    margin-left: 20px;
}
div.dataTables_wrapper div.dataTables_paginate {
    margin: 0;
    white-space: nowrap;
    text-align: right;
    margin-top: -38px;
}
div.dataTables_wrapper div.dataTables_filter {
    text-align: right;
    margin-left: -160px;
}
</style>
@endsection()

