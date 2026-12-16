@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
  .form-control:not(select):active, .form-control:not(select):focus, .form-control:not(select):focus:active {
      background-color: rgb(255,250,205) !important;
  }
  input[type="search"]:focus-visible {
    outline: none;
    background-color: rgb(255,250,205) !important;
    border: 1px solid #29abe2;
}
div#example_paginate {
    margin-top: 10px;
}
  section.content-header {
    background: #fafbfc !important;
    color: #6c757d !important;
    position: relative;
    padding: 8px 15px 8px 15px;
}
section.content-header {
    display: inline-block;
    /* background: #dae8f9 !important; */
    border: 2px solid #075387 !important;
    border-left: none !important;
    border-right: none !important;
    text-align: center;
    /* margin-top: -10px !important; */
    color: #222!important;
    width: 100%;
}
section.content-header {
    margin-top: 0 !important;
}
.content-header>h1 {
    margin: 0;
    font-size: 24px;
}
  .panel {
	padding-bottom: 5px !important;
	padding-top: 10px;
}
  input[type="checkbox"], input[type="radio"] {
	width: 20px;
	height: 20px;
}
  td {
	white-space: nowrap;
}
  .add-btns {
        margin-right: 15px;
    }
  .row1 {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
  }
  .left-filter {
    display: flex;
    width: 50%;
    margin-left: 0px;
    z-index: 999;
    position: relative;
    bottom: -40px;
  }
  .dropdown {
    display: flex;
    gap: 10px;
    margin-right: 20px;
  }
  .right-filter {
    width: 50%;
    display: flex;
    position: absolute;
    bottom: -45px;
    z-index: 999;
    margin-left: 670px;
    margin-bottom: 15px;
  }
  .add-btns {
    float: right;
    text-align: right;
    /* margin-right: 0px; */
    margin-bottom: 0px;
    position: relative;
    z-index: 999;
    margin-top: -40px;
  }
  .dataTables_filter {
    width: 40%;
    float: left;
    margin-top: 0px;
    z-index: 11;
    position: absolute;
    margin-left: 370px;
    z-index: 999;
  }
  .dt-buttons {
    float: right;
    margin-bottom: 10px;
    text-align: right;
  }
</style>
<style>
  /*.content-wrapper{

    margin-top: 30px !important;

  }*/

  .dataTables_length, .dataTables_info {
      width: 25% !important;
      display: inline-block;
  }


  .dt-buttons {

    text-align: right;

  }

  .pull-right-add {
    left: 66% !important;
  }

  .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

  }

  .buttons-copy {

    display: none;

  }

  .btn-view-edit,
  .btn-delete {

    background: transparent;

  }

  /* .fa-edit {

    color: #0f4cc5 !important;

  } */

  .fa-trash {

    color: #ef1010 !important;

  }

  .btn-block {

    width: 62% !important;

  }

  .btn-block {

    width: 72% !important;

  }



  .dt-button {

    width: 12% !important;

  }

  .dt-button img {

    width: 100% !important;

  }

  .pull-right-add {

    left: 81%;

  }

  /* ==== */
  .table>thead>tr>th {
    padding-right: 25px !important;
    white-space: nowrap;
  }
  .dataTables_filter {
    margin-bottom: 5px;
  }
  table.dataTable thead .sorting::after,
  table.dataTable thead .sorting_asc::after,
  table.dataTable thead .sorting_desc::after,
  table.dataTable thead .sorting_asc_disabled::after,
  table.dataTable thead .sorting_desc_disabled::after {bottom: 5px;right: 5px;}
  div.dataTables_wrapper div.dataTables_filter label {   display: flex;    align-items: center;  }
  div.dataTables_wrapper div.dataTables_filter input {    width: 100% !important;  }
  .filter-box .dropdown {    display: flex;    align-items: center;  }
  .filter-box {   width: auto;    margin-left: 0 !important;  }
  .table-responsive {    width: 100% !important;  }
  .top-box {display: flex;align-items: center;margin-bottom: -33px;}
  .top-box > div:not(:last-child){margin-right: 15px;}
  .add-btns {margin-left: auto;}
  .filter-box.filter1 {	margin-left: 0px !important;}

  #example_paginate {	margin-right: 7;}
  #customPagination {	margin-top: -40px !important; text-align: right;}
  .bottom {display: flex;justify-content: space-between;align-items: center; flex-wrap: wrap; row-gap: 5px;}

  @media (max-width:1500px) {
    .dt-buttons {
      position: absolute;
      justify-content: end;
      display: flex;
      top: -40px;
      left: 705px;
    }
  }
  .dt-buttons {
      display: none !important;
  }
  #customPagination {
    margin-top: -32px !important;
    text-align: right;
  }
  .form-control.input-sm {
	border: 2px solid #29abe2;
  }

  @media (min-width:1300px) {
    #customPagination {
    margin-top: -42px !important;
    text-align: right;
    position: absolute;
    right: 200px;
}
    .dt-buttons {
      position: absolute;
      justify-content: end;
      display: flex;
      top: -40px;
      z-index: 999;
      left: 835px !i;
    }
    .dataTables_filter {
      width: 40%;
      float: left;
      margin-top: -45px;
      z-index: 11;
      position: absolute;
      margin-left: 330px;
      z-index: 999;
  }
    .m-40 {
      margin-top: -40px;
    }
    
    .right-filter {
      width: 50%;
      display: flex;
      position: absolute;
      bottom: -5px;
      z-index: 999;
      margin-left: 620px;
      margin-bottom: 15px;
  }
    .left-filter {
      display: flex;
      width: 50%;
      margin-left: 0px;
      z-index: 999;
      position: relative;
      bottom: 0px;
    }
    .add-btns {
    float: right;
    text-align: right;
    margin-right: -165px;
    margin-bottom: 0px;
    position: relative;
    z-index: 999;
    margin-top: -40px;
}
  }

  @media (max-width:1335px) {
    .top-box {margin-bottom: 10px;}
    .filter-box.filter1 {margin-left: 0px !important;}
    .top-box > div{width: auto;}
  }
  @media (max-width:1300px) {
  .dataTables_filter {
    width: 40%;
    float: left;
    margin-top: -40px !important;
    z-index: 11;
    position: absolute;
    margin-left: 370px;
    z-index: 999;
  }
  .left-filter {
    display: flex;
    width: 50%;
    margin-left: 0px;
    z-index: 999;
    position: relative;
    bottom: 0px !important;
  }
  .right-filter {
    width: 50%;
    display: flex;
    position: absolute;
    bottom: -45px ;
    z-index: 999;
    margin-left: 0px !important;
    margin-bottom: 15px;
  }
  .add-btns{
        margin-top: 0 !important;
        right: 0px !important;
  }
  }
  @media (max-width:1200px) {
  div.dataTables_wrapper div.dataTables_filter input {
    width: 275px !important;
  }
  .right-filter {
    width: 50%;
    display: flex;
    position: relative !important;
    bottom: 0 !important;
    z-index: 999;
    margin-left: 0;
    margin-bottom: 15px;
    justify-content: end;
  }
  .dataTables_filter {
    width: 40%;
    float: left;
    margin-top: 0px !important;
    z-index: 11;
    position: absolute;
    margin-left: 0 !important;
    z-index: 999;
  }
  .add-btns {
    float: right;
    text-align: right;
    /* margin-right: 0px; */
    margin-bottom: -30px !important;
    position: relative;
    z-index: 1;
    margin-top: 0px !important;
  }
  .dt-buttons {
    float: right;
    margin-bottom: 10px;
    text-align: right;
    margin-right: 220px;
  }

  div#example_filter {
    position: unset;
}
  }
  @media (max-width:1130px) {

    .table-responsive:has(#example) table {
        display: block !important;
        overflow-x: auto !important;
    }
  }
  @media (max-width:1100px) {
    .top-box{flex-wrap: wrap;row-gap: 5px;}
  }
  @media (max-width:1020px) {
    #customPagination {
      margin-top: 0 !important;
      text-align: unset;
      float: unset !important;
      margin-right: 0;
    }
    .dataTables_length, .dataTables_info {
      width: 50% !important;
      display: inline-block;
    }
  }
  @media (max-width:1058px) {
    .left-filter {
    display: flex;
    width: 90% !important;
    margin-left: 0px;
    z-index: 999;
    position: relative;
    bottom: -40px;
  }
  }
  @media (max-width:991px) {
    .dataTables_filter {
      width: 100%;
      float: left;
      margin-top: 15px;
    }
  }
  @media (max-width:955px) {
    .row1 {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
      flex-wrap: wrap;
    }
    .left-filter {
      display: flex;
      width: 100% !important;
      margin-left: 0px;
      z-index: 999;
      position: relative;
      bottom: -40px;
    }
    .right-filter {
      width: 50%;
      display: flex;
      position: relative !important;
      bottom: 0 !important;
      z-index: 999;
      margin-left: 0;
      margin: 10px 0 !important;
      justify-content: start;
    }
    .add-btns {
      float: left !important;
      margin-right: 0px;
      margin-bottom: 10px !important;
      position: relative;
      z-index: 1;
      margin-top: 0 !important;
      margin-left: 15px !important;
    }
    .dt-buttons {
      margin-right: 0 !important;
    }
  }
  
  @media (max-width:767px) {
    .dt-buttons {
      float: right;
      margin-bottom: 0px;
      text-align: right;
    }
    .dataTables_length {
      width: 50%;
      text-align: left !important;
    }
    .dataTables_info {
      text-align: right !important;
    }
    #customPagination {
      margin-top: -40px !important;
      text-align: right;
      float: right !important;
    }
    .dataTables_filter {
      float: left;
      margin-top: 0px !important;
      z-index: 11;
      position: relative;
      margin-left: 0 !important;
      z-index: 999;
      width: 50% !important;
    }
  }
  @media (max-width:560px) {
    .right-filter {
      width: 100%;
      display: block !important;
      justify-content: end;
      margin-top: 5px;
    }
    .row1 {
      display: inline-block !important;
      justify-content: space-between;
      margin-bottom: 5px;
    }
    .left-filter {
      display: flex;
      width: 100%;
    }
  }

  @media (max-width:513px) {
    .dt-buttons {
      float: left;
      margin-bottom: 10px;
      text-align: left;
      width: 100% !important;
      margin-top: 0px;
      white-space: nowrap;
    }
    .dt-button img {
      width: 70% !important;
    }
    .dataTables_filter {
      width: 40%;
      float: left;
      margin-top: 0px !important;
      z-index: 11;
      position: relative !important;
      margin-left: 0 !important;
      z-index: 999;
    }
  }

  @media (max-width:425px) {
  .dataTables_length, .dataTables_info {
    width: 100% !important;
    display: inline-block;
  }
  .dataTables_info {
    text-align: center !important;
  }
  .dataTables_paginate {
    width: 100% !important;
  }
  #customPagination {
    margin-top: 0 !important;
    text-align: center;
    float: unset !important;
    margin-right: 0;
  }
  .dataTables_length {
    text-align: center !important;
  }
  }
  @media (max-width:420px) {
  .dt-buttons {
    float: left;
    margin-bottom: 0px;
    text-align: left;
  }
  .add-btns {
    float: left;
    text-align: left;
    margin-right: 10px;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
  }
}
  /* @media (max-width: 585px) {
    .agent-box {margin-left: auto;}
    #example_paginate {margin-right: 0;}
    #customPagination {margin-top: 0px !important;}
  } */

@media (max-width:400px) {
  .left-filter {
    display: flex;
    width: 100%;
    flex-wrap: wrap;
  }
  .filter-box {
      width: 100%;
      margin-left: 0 !important;
    }
    .dt-button img {
      width: 100% !important;
    }
}

.table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}
</style>

<!-- MAIN -->
<?php
if (isset(Auth::user()->id) != '') {
  $emp = DB::table('employees')->where('id', Auth::user()->id)->first();
}
?>
<div class="main">

  <section class="content-header">

    <h1>List of Lead / Prospect<span style="float:right;">View / Edit</span></h1>

  </section>

  <!-- MAIN CONTENT -->
  @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="">

            <div class="col-xs-12">
              <div class="row1">
                <div class="left-filter">
                  <div class=" filter-box filter1">
                    <div class="dropdown">
                      <lable style="white-space: nowrap;">Filter : &nbsp;</lable>
                      <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                        <option value="all">All</option>
                        <option value="Y">Agent</option>
                        <option value="N">Agency</option>
                      </select>
                    </div>
                  </div>
                  <div class=" filter-box  filter2">
                    <div class="dropdown">
                    <lable style="white-space: nowrap;">Filter : &nbsp;</lable>
                    <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                      <option value="All">All</option>
                      <option value="A">Active</option>
                      <option value="IN">Inactive</option>
                    </select>
                    </div>
                  </div>
                </div>
                <div class="right-filter">
                  <div class="agent-box" style="white-space: nowrap;">
                    <input type="checkbox" name="" readonly class="color1" style="background-color:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Agency
                  </div>
                </div>
              </div>
            </div>
                
            <div class="row2">
              <div class="add-btns">
                @if($emp->sameasadminallrights == '1')
                <a href="{{route('empaddagentLeadprospact')}}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                @else
                @if($emp->taskadd == '1')
                <a href="{{route('empaddagentLeadprospact')}}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                @endif
                @endif
              </div>
            </div>


            <div class="col-md-12">
              <!-- <div class="first-drop">
                <div class="dropdown">
                  <lable style="white-space: nowrap;">Filter :&nbsp;</lable>
                  <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                    <option value="all">All</option>
                    <option value="Y">Agent</option>
                    <option value="N">Agency</option>
                  </select>
                </div>
              </div>
              <div class="add-btns">
                @if($emp->sameasadminallrights == '1')
                <a href="{{route('empaddagentLeadprospact')}}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                @else
                @if($emp->taskadd == '1')
                <a href="{{route('empaddagentLeadprospact')}}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                @endif
                @endif
              </div>
              <div class="filter-box">
                <div class="left-box">
                  <input type="checkbox" name="" readonly class="color1" style="background-color:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;
                  <input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Agency
                </div>
                <div class="right-box">
                  <div class="dropdown">
                    <lable style="white-space: nowrap;">Filter :&nbsp;</lable>
                    <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                      <option value="All">All</option>
                      <option value="A">Active</option>
                      <option value="IN">Inactive</option>
                    </select>
                  </div>
                </div>
              </div> -->
              <div class="table-responsive">
                <table class="table table-bordered" id="example">

                  <thead>
                    <tr class="content">
                      <th style="text-align: center;width: 25px;">No </th>
                      <th style="text-align: center;width: 110px;">Lead #</th>
                      <th style="text-align: center;width: 350px;">Name</th>
                      <th style="text-align: center; width: 215px;">Type of Ins</th>
                      <th style="text-align: center;width: 123px;">Category</th>
                      <th style="text-align: center;width: 126px;">Created By</th>
                      <th style="text-align: center;width: 150px;">Created Date Time</th>
                      <th style="text-align: center;width: 85px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody class="dvPassport2">
                    @foreach($agentleadprospactall as $customer)
                    <tr style="background-color:#b9f0b2">
                      <td style="text-align:center;">{{$loop->index+1}}</td>
                      <td style="text-align:center;">{{$customer->lead_no}}</td>
                      <td> @if($emp->sameasadminallrights == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>
                      <td style="">{{$customer->category}}</td>
                      <td style="">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                        				{event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach

                  </tbody>

                  <tbody class="dvPassport" style="display:none">

                    @foreach($agentleadprospact as $customer)

                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td> @if($emp->sameasadminallrights == '1')<a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="">{{$customer->category}}</td>

                      <td style="">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                        				{event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassport1" style="display:none">

                    @foreach($agentleadprospactactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td>@if($emp->sameasadminallrights == '1')<a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="">{{$customer->category}}</td>

                      <td style="">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportactive" style="display:none;">

                    @foreach($agentleadprospactactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('Leadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="">{{$customer->category}}</td>

                      <td style="">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">

                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif


                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassport1inactive" style="display:none;">

                    @foreach($agentleadprospactinactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('Leadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="">{{$customer->category}}</td>

                      <td style="">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">

                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif


                      </td>

                    </tr>

                    @endforeach





                  </tbody>

                </table>
              </div>
              <!-- <div id="customPagination">
                <label for="pageInput">Page: </label>
                <input type="number" id="pageInput" min="1" value="1" style="width: 50px;">
                <button id="goToPage">Go</button>
              </div> -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @else
  @if($emp->taskviews == '1')
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="panel-body-form">
            <div class="col-md-12">
              <div class="first-drop">
                <div class="dropdown">
                  <lable style="white-space: nowrap;">Filter :&nbsp;</lable>
                  <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                    <option value="all">All</option>
                    <option value="Y">Agent</option>
                    <option value="N">Agency</option>
                  </select>
                </div>
              </div>
              <div class="add-btns">
                
                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                <a href="{{ route('empaddagentLeadprospact') }}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                @else
                <?php if($emp->taskadd == '1'){?>
               <a href="{{ route('empaddagentLeadprospact') }}" class="btn btn-primary">Add Agent Lead / Prospect</a>
                <?php } else { ?>
                  <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary">Add Agent Lead / Prospect</a>
                <?php } ?>
                @endif
              </div>
              <div class="filter-box">
                <div class="left-box">
                  <input type="checkbox" name="" readonly class="color1" style="background-color:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;
                  <input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Agency
                </div>
                <div class="right-box">
                  <div class="dropdown">
                    <lable style="white-space: nowrap;">Filter :&nbsp;</lable>
                    <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                      <option value="All">All</option>
                      <option value="A">Active</option>
                      <option value="IN">Inactive</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered" id="example">

                  <thead>
                    <tr class="content">
                      <th style="text-align:center;">No </th>
                      <th style="text-align:center;">Lead #</th>
                      <th style="text-align:center;">Name</th>
                      <th style="text-align:center;">Type of Ins</th>
                      <th style="text-align:center;">Category</th>
                      <th style="text-align:center;">Created By</th>
                      <th style="text-align:center;">Created Date Time</th>
                      <th style="text-align:center;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody class="dvPassport2">
                    @foreach($agentleadprospactall as $customer)
                    <tr style="background-color:#b9f0b2">
                      <td style="text-align:center;">{{$loop->index+1}}</td>
                      <td style="text-align:center;">{{$customer->lead_no}}</td>
                      <td> @if($emp->sameasadminallrights == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>
                      <td style="text-align:center;">{{$customer->category}}</td>
                      <td style="text-align:center;">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                      
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                        				{event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>

                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach





                  </tbody>

                  <tbody class="dvPassport" style="display:none">

                    @foreach($agentleadprospact as $customer)

                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td> @if($emp->sameasadminallrights == '1')<a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="text-align:center;">{{$customer->category}}</td>

                      <td style="text-align:center;">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                        				{event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassport1" style="display:none">

                    @foreach($agentleadprospactactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td>@if($emp->sameasadminallrights == '1')<a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action" style="color:#3287B2" href="{{route('empagentLeadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @endif
                        @endif
                      </td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="text-align:center;">{{$customer->category}}</td>

                      <td style="text-align:center;">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">
                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportactive" style="display:none;">

                    @foreach($agentleadprospactactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('Leadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="text-align:center;">{{$customer->category}}</td>

                      <td style="text-align:center;">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">

                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif


                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassport1inactive" style="display:none;">

                    @foreach($agentleadprospactinactive as $customer)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;">{{$customer->lead_no}}</td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('Leadprospactedit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                      <td>{{$customer->insurance_for}}</td>

                      <td style="text-align:center;">{{$customer->category}}</td>

                      <td style="text-align:center;">{{$customer->user_type}}
                      </td>
                      <td style="text-align:center;">
                        <?php
                        $originalDate = $customer->created_at;
                        $newDate = date("m/d/Y H:m:s", strtotime($originalDate));
                        ?>
                        {{$newDate}}
                      </td>

                      <td style="text-align:center;">

                        @if($emp->sameasadminallrights == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>

                        @else
                        @if($emp->taskedit == '1')
                        <a class="btn-action btn-view-edit" href="{{route('empagentLeadprospactedit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                        @endif

                        @if($emp->taksdelete == '1') <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('empLeadprospactdestroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('empLeadprospactdestroy',$customer->id) }}" method="get" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}}

                        </form>
                        @endif
                        @endif


                      </td>

                    </tr>

                    @endforeach





                  </tbody>

                </table>
              </div>
              <div id="customPagination">
                <label for="pageInput">Page: </label>
                <input type="number" id="pageInput" min="1" value="1" style="width: 50px;">
                <button id="goToPage">Go</button>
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
  $(document).ready(function() {

    var table = $('#sampleTable4').DataTable({

      dom: 'Bfrtip',

      "oLanguage": {
        "sSearch": "Search"
      },

      "columnDefs": [{

          "searchable": true,

          "orderable": true,

          "targets": [1, 2, 3, 4, 5]

        },

        {

          "searchable": false,

          "orderable": false,

          "targets": [0, 6]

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

      "order": [
        [1, 'desc']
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
    $('#goToPage').on('click', function() {
      var page = $('#pageInput').val();
      if (page > 0) {
        table.page(page - 1).draw('page');
      }
    });
    $('input.global_filter').on('keyup click', function() {

      filterGlobal();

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



    table

      .columns(7)

      .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

      .draw();

    table

      .columns(7)

      .search('^(?:(?!Approval).)*$\r?\n?', true, false)

      .draw();

    $("#choice").on("change", function() {

      var _val = $(this).val(); //alert(_val);



      if (_val == 'In-Active') {

        table.columns(7).search(_val).draw();

      } else if (_val == 'Active') { //alert();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

          .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

          .draw();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

      } else if (_val == 'Approval') { //alert();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

          .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

          .draw();

        table

          .columns(7)

          .search('^(?:(?!Active).)*$\r?\n?', true, false)

          .draw();

      } else {

        table

          .columns()

          .search('')

          .draw();

      }

    })

  });





  function filterGlobal() {

    $('#example').DataTable().search(

      $('#global_filter').val(),

      $('#global_regex').prop('checked'),

      $('#global_smart').prop('checked')

    ).draw();

  }



  function filterColumn(i) {

    $('#example').DataTable().column(i).search(

      $('#col' + i + '_filter').val(),

      $('#col' + i + '_regex').prop('checked'),

      $('#col' + i + '_smart').prop('checked')

    ).draw();

  }





  $("#types").on('change', function() {

    // For unique choice

    var selVal = $("#types option:selected").val();

    if (selVal == 'Type')

    {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').show();

    } else if (selVal == 'EE / User ID')

    {

      $('#filter_col7').hide();

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

    } else if (selVal == 'Employee Name')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col4').show();

      $('#filter_col7').hide();

    } else if (selVal == 'Email ID')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col7').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').hide();

      $('#filter_col5').show();

    } else if (selVal == 'Tel. Number')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col7').hide();

      $('#filter_col6').show();

    } else if (selVal == 'Tel. Number')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').show();

    } else {

      $('#filter_global').show();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').hide();

    }

  });
</script>

<script type="text/javascript">
  $("#ddlPassport").change(function() {
    if ($('#ddlPassport option:selected').val() == 'Y') {
      $('.dvPassport').show();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else if ($('#ddlPassport option:selected').val() == 'N') {
      $('.dvPassport').hide();
      $('.dvPassport1').show();
      $('.dvPassport2').hide();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    }
  });
  $("#ddlPassportactive").change(function() {
    if ($('#ddlPassportactive option:selected').val() == 'A') {

      $('.dvPassportactive').show();
      $('.dvPassport1inactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
    } else if ($('#ddlPassportactive option:selected').val() == 'IN') {
      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').show();
      $('.dvPassport2').hide();
    } else if ($('#ddlPassportactive option:selected').val() == 'All') {

      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').hide();
      $('.dvPassport2').show();
    }
  });
</script>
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
    background-color: #b9f0b2;
  }

  .color2 {
    appearance: none;
    width: 15px;
    height: 15px;
    border: 3.5px solid #000;
    /: ;
    Add a border to create the checkbox box /: ;
    outline: none;
    cursor: pointer;
    border-radius: 3px;
  }

  .color2:checked {
    background-color: #fff;
  }
</style>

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
<script>
  $(document).ready(function() {
    var table2 = $('#example').DataTable({
           dom: 'Bfrtlip', 
           "columnDefs": [{
               "searchable": true,
               "orderable": true,
               "targets": 0
           }],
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
  });
</script>

@endsection()