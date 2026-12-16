@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->
@php
  use Illuminate\Support\Facades\DB;
@endphp

<style>
  .dataTables_filter label input {
    margin-left: 10px;
    border: 2px solid #29abe2;
    padding: 6px 20px;
  }
  input[type="checkbox"], input[type="radio"] {
    height: 20px;
    width: 20px;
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



  .dt-button img {

    width: 100% !important;

  }

  .buttons-copy {

    display: none;

  }

  .dt-button {

    width: 10% !important;

  }

  .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

  }

  .fa-trash {

    padding: 0px 5px !important;

  }

  /* ====== */

  .table>thead>tr>th {
    padding-right: 30px !important;
    white-space: nowrap;
    /* width: auto !important; */
  }

  .top #example_filter,
  .top #example_filter label {
    float: none;
    width: auto;
    text-align: left;
    margin-left: 0;
  }

  #example_filter {
    position: absolute;
    top: -33px;
    left: 0;
    padding-left: 15px;
  }
  .top #example_filter, .top #example_filter label {
    float: none;
    width: auto;
    text-align: left;
    margin-left: 180px;
    margin-top: 0px;
  }

  .button_responsive .fil-btn .dropdown,
  .top-filter .dropdown {
    display: flex;
    align-items: center;
  }

  .button_responsive .fil-btn .dropdown lable,
  .top-filter .dropdown lable {
    margin-right: 10px;
  }

  .button_responsive {
    margin-top: 0px;
    display: flex;
    justify-content: start;
    width: calc(100% - 190px);
    margin-left: 0px;
  }
  .right-box {
    margin-top: 0px;
  }
  .button_responsive .check-boxes {
    width: 170px;
    text-align: center;
    display: flex;
    align-items: center;
  }

  .button_responsive .fil-btn {
    width: 170px;
    margin-right: 15px;
  }

  .button_responsive .add-btn a {
    margin-right: 0;
  }

  .top-filter .dropdown select {
    padding: 0 2px;
    width: auto;
  }

  .col-md-12.top-filter {
    display: flex;
    justify-content: space-between;
  }

  div.dataTables_wrapper div.dataTables_filter input {
    width: 80% !important;
  }

  .table-responsive .bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-top: 15px;
  }

  .table-responsive {
    margin-top: 10px;
    width: 100%;
  }

  .button_responsive .fil-btn {margin-right: 10px !important;}
  #example_paginate {margin-right: 0px;}
  /* #customPagination {float: right;margin-top: -42px;position: relative;	z-index: 1;} */
  #customPagination {
    float: right;
    margin-top: -42px;
    position: relative;
    z-index: 1;
    margin-right: 350px;
  }
  .right-box {
	display: flex;
	position: absolute;
	width: 99%;
	margin-left: 660px;
  }
    .button_responsive .filter-box, .button_responsive{display: flex;align-items: center;}
    .add-btns {	float: right;margin-top: -30px;}
    
    td {
    white-space: nowrap;
  }

  @media (max-width:1339px) {
    .button_responsive .add-btn a {
      margin-left: 0 !important;
    }
  }
  @media (max-width:1339px){
    .table-responsive{overflow-x: hidden;}
    .table-responsive .table{display: block; overflow-x: auto;}
  }

  @media (max-width: 1350px) {
    .button_responsive {justify-content: space-between;margin-top: 0;}
    /* #example_filter {position: unset;width: 300px !important; padding-left: 0;} */
    /* .add-btns {margin-top: 7px;margin-bottom: -32px;} */
  }

  @media (max-width:1200px) {
    .button_responsive .check-boxes {
      width: 100%;
      max-width: 200px;
      justify-content: center;
    }

    div.dataTables_wrapper div.dataTables_filter input {
      width: 60% !important;
    }
  }
  @media (max-width:1350px) {
    .button_responsive {
      margin-top: 0px;
      display: flex;
      justify-content: start;
      width: 100%;
      margin-left: 0px;
      margin-bottom: 10px;
    }
    .right-box {
      margin-top: 0px;
      margin-left: 0;
      margin-bottom: 10px;
      width: 98%;
      justify-content: right;
    }
    .add-btns {
      float: right;
      margin-top: 0px;
    }
    .top #example_filter, .top #example_filter label {
      float: none;
      width: auto;
      text-align: left;
      margin-left: 0;
      margin-top: 0;
    }
    #example_filter {
      position: absolute;
      top: 0px;
      left: 0;
      padding-left: 15px;
    }
    
  }
  @media (max-width:991px) {
    .button_responsive {flex-wrap: wrap;row-gap: 8px;}
    #customPagination {
      float: right;
      margin-top: 0px;
      position: relative;
      z-index: 1;
      margin-right: 0px;
    }
  }
  @media (max-width:860px) {
    .button_responsive {
      flex-wrap: wrap;
      row-gap: 8px;
      width: 100%;
    }
  }
  @media (max-width:845px) {
    .filter-box {
      width: 100%;
      flex-wrap: wrap;
      display: flex;
    }
    .right-box {
      margin-top: 0px;
      margin-left: -15px !important;
      margin-bottom: 10px;
      width: 100%;
    }
    .right-box {
      /* margin-left: 630px !important; */
      display: flex;
      position: relative;
      text-align: left;
      justify-content: left;
      width: 100%;
      margin-left: 0px;
    }
  }
  @media (max-width: 767px) {
    .table-responsive {
      border: none;
    }

    .button_responsive {
      margin-bottom: 0;
      flex-wrap: wrap;
    }

    .button_responsive .add-btn {
      width: 100%;
      text-align: right;
    }

    .button_responsive .fil-btn {
      margin-right: 0;
    }
  }

  @media (max-width:600px) {
    #example_paginate {margin-right: 0; text-align: right;}
    #customPagination {	margin-top: 0;}
    div.dataTables_wrapper div.dataTables_paginate ul.pagination {width: auto;}
  }

  @media (max-width: 575px) {

    div.dataTables_wrapper div.dataTables_filter input {
      width: 175px !important;
    }
  }

  @media (max-width:520px) {
    .add-btns {
      margin-bottom: 0px;
      width: 100%;
      margin-bottom: 50px;
    }
    #example_filter {
      position: absolute;
      top: 50px;
      left: 0;
      padding-left: 15px;
    }
    .right-box {
      margin-left: 15px;
      margin-bottom: 10px;
    }
  }

  @media (max-width: 480px) {
    .col-md-12.top-filter {
      flex-wrap: wrap;
      justify-content: center;
    }

    .button_responsive .check-boxes,
    .button_responsive .fil-btn,
    .button_responsive .add-btn {
      justify-content: center;
      width: 100%;
      text-align: center;
    }
 
    #example_filter {
      padding-right: 15px;
      width: 100% !important;
    }

    div.dataTables_wrapper div.dataTables_filter label {
      width: 100% !important;
    }


    .content-header>h1 {
      font-size: 18px;
    }
    .button_responsive .filter-box, .button_responsive .right-box {flex-wrap: wrap;	row-gap: 5px;}
  }

  @media (max-width: 375px) {
    .pagination>li>a {
      font-size: 14px;
      padding: 3px 8px;
    }

    div.dataTables_wrapper div.dataTables_length select {
      margin: 5px;
    }

    div.dataTables_wrapper div.dataTables_length label {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 0;
      font-size: 14px;
    }


  }
</style>



<div class="main">

  <section class="content-header">

    <h1 class="panel-title">List of Agent / Agency<span style="float:right;">View / Edit</span></h1>

  </section>

  <!-- MAIN CONTENT -->

  <div class="main-content">

    <div class="container-fluid">

      <div class="panel" >

        <div class="panel-body" style="padding: 0;">

          <div class="">
            <div class="col-md-12">
              <div class="row">
                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif
                @if ( session()->has('error') )
                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                @endif
              </div>
            </div>
            <div class="col-md-12 top-filter">
              <!-- <div class="table-responsive"> -->


              <!-- <div class="col-md-3 pull-left-add " style="padding-left: 0;">
                <div class="dropdown">
                  <lable>Filter : </lable>
                  <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                    <option value="all">All</option>
                    <option value="Y">Active</option>
                    <option value="N">Inactive</option>
                  </select>
                </div>
              </div> -->


              <!-- <table class="table table-bordered" id="example">

                    <div class="col-md-3 pull-right-add button_responsive">

                      <a href='{{url('/Ganesh-Admin/agent/create')}}' class="btn btn-primary btn-block add_new_emp" style="margin-left: -300px;">Add Agent / Agency</a>

                    </div>
                    <div class="col-md-12 pull-right-add responsive_checkbox" style="white-space: nowrap;margin-top: 7px;">

                      <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Agency
                    </div>
                    <div class="col-md-12 pull-right-add dropdown_responsive" style="white-space: nowrap;margin-top: 0px;margin-left: 228px;">
                      <div class="dropdown">
                        <lable>Filter:</lable>
                        <select style="width: 96px;margin-left: 52px;margin-top: -21px;" class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                          <option value="All">All</option>
                          <option value="A">Agent</option>
                          <option value="IN">Agency</option>

                        </select>
                      </div>
                    </div>

                    <thead>

                      <tr>

                        <th style="text-align:center;">No </th>

                        <th style="text-align:center;width:9%;">Type </th>

                        <th style="text-align:center;">Agent / Agency ID </th>

                        <th style="text-align:center;">Agent / Agency Name</th>

                        <th style="text-align:center;">Email ID</th>

                        <th style="text-align:center;">Tel. Number</th>

                        <th style="text-align:center;">Status</th>

                        <th style="text-align:center;" class="noExport">Action</th>

                      </tr>

                    </thead>

                    <tbody class="dvPassport" style="display:none">



                      @foreach($agent as $brok)

                      <tr style="background-color:#b9f0b2">

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>

                      @endforeach





                    </tbody>
                    <tbody class="dvPassport1" style="display:none">



                      @foreach($agentinactive as $brok)

                      <tr>

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="width:15%;text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>

                      @endforeach





                    </tbody>

                    <tbody class="dvPassport2">



                      @foreach($agentinactiveall as $brok)
                      @if($brok->usertype=='Agent')
                      <tr style="background-color:#b9f0b2">

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="width:15%;text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>
                      @endif
                      @if($brok->usertype=='Agency')
                      <tr style="background-color:#fff">

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="width:15%;text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>
                      @endif
                      @endforeach
                    </tbody>

                    <tbody class="dvPassportactive" style="display:none;">



                      @foreach($agentinactiveAgent as $brok)

                      <tr style="background-color:#b9f0b2">

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="width:15%;text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>

                      @endforeach
                    </tbody>
                    <tbody class="dvPassport1inactive" style="display: none;">



                      @foreach($agentinactiveAgency as $brok)

                      <tr>

                        <td style="text-align:center;">{{$loop->index+1}}</td>

                        <td>{{$brok->usertype }}</td>

                        <td>{{$brok->agent_id }}</td>

                        <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                        <td>{{$brok->basic_email}}</td>

                        <td style="width:15%;text-align:center;">{{$brok->basic_telephone1}}</td>

                        <td style="text-align:center;">@if($brok->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a> @endif</td>

                        <td style="text-align:center;">

                          <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                          <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                          <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                          </form>

                        </td>

                      </tr>

                      @endforeach
                    </tbody>

                  </table>                 -->
              
              <!-- </div> -->
            </div>
            <div class="col-xs-12 button_responsive">

              <div class="filter-box">
                <div class="fil-btn" style="white-space: nowrap;">
                  <div class="dropdown">
                    <lable>Filter : </lable>
                    <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                      <option value="all">All</option>
                      <option value="Y">Active</option>
                      <option value="N">Inactive</option>
                      <option value="H">Hold</option>
                    </select>
                  </div>
                </div>
                <div class="fil-btn" style="white-space: nowrap;z-index: 999;">
                  <div class="dropdown">
                    <lable>Filter : </lable>
                    <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                      <option value="All">All</option>
                      <option value="A">Agent</option>
                      <option value="IN">Agency</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="right-box">
                <div class=" check-boxes">
                  <input type="checkbox" name="" readonly class="color1" style="background:#b9f0b2">&nbsp;&nbsp;Agent&nbsp;&nbsp;<input type="checkbox" class="color2" name="" readonly style="background: #fff;">&nbsp;&nbsp;&nbsp;&nbsp;Agency
                </div>
              </div>

            </div>
            
            <div class="col-xs-12">
              <div class="add-btns">
                <a href="{{url('/Ganesh-Admin/agent/create')}}" class="btn btn-primary  add_new_emp add-button" style="margin: 0;">Add Agent / Agency</a>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered" id="example">
                  <thead>
                    <tr>

                      <th style="text-align: center;width: 21.9375px;">No </th>

                      <th style="text-align: center;width: 21.9375px;">Type </th>

                      <th style="text-align: center;width: 120.734px;">Agent / Agency ID </th>

                      <th style="text-align: center;width: 338.656px;">Agent / Agency Name</th>

                      <th style="text-align: center;width: 359.031px;">Email ID</th>

                      <th style="text-align: center;min-width: 60px;width: 76.797px;">Telephone</th>

                      <th style="text-align: center; width: 82.6094px;">Status</th>

                      <th style="text-align: center;min-width: 65px;width: 59.5625px;" class="noExport">Action</th>

                    </tr>

                  </thead>

                  <tbody class="dvPassport" style="display:none">



                    @foreach($agent as $brok)

 
                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:left;">{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                    <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit"href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>
                      <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">
                      
                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                        
                        <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) { ?>
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                        <?php  } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      <?php } ?>
                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassport1" style="display:none">

                    @foreach($agentinactive as $brok)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>
                        <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                        
                        <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) { ?>
                           <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                          <?php } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        <?php } ?>
                      </td>

                    </tr>

                    @endforeach
                  </tbody>

                  <tbody class="dvPassport3" style="display:none">

                    @foreach($agenthold as $brok)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>

                      <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                      
                      <?php 
                      
                      if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) { ?>
                           <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                          <?php
                          } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                        <?php } ?>

                      </td>

                    </tr>

                    @endforeach
                  </tbody>

                  <tbody class="dvPassport2">
                    @foreach($agentinactiveall as $brok)
                    @if($brok->usertype=='Agent')
                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>

                        <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                        <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) { ?>
                          <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                         <?php } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                        <?php } ?>

                      </td>

                    </tr>
                    @endif
                    @if($brok->usertype=='Agency')
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>

                      <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                      <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) {
                          ?>
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                          <?php
                          } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                        <?php } ?>

                      </td>

                    </tr>
                    @endif
                    @endforeach
                  </tbody>

                  <tbody class="dvPassportactive" style="display:none;">



                    @foreach($agentinactiveAgent as $brok)

                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>

                        <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                        <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) {
                          ?>
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                          <?php
                          } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}"><i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i></a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                        <?php } ?>

                      </td>

                    </tr>

                    @endforeach
                  </tbody>
                  <tbody class="dvPassport1inactive" style="display: none;">



                    @foreach($agentinactiveAgency as $brok)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$brok->usertype }}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">{{$brok->agent_id }}</a></td>

                      <td><a class="btn-action" style="color:#3287B2" href="{{route('agent.edit',$brok->id)}}">@if($brok->usertype == 'Agent') {{ucfirst($brok->fname)}} {{ucfirst($brok->mname)}} {{ucfirst($brok->lname)}} @else {{ucfirst($brok->company_name)}} @endif</a></td>

                      <td>{{$brok->basic_email}}</td>

                      <td style="text-align:center;">{{$brok->basic_telephone1}}</td>

                      <td style="text-align:center;">
                      <?php
                   
                    if ($brok->status == 1) { ?>
                      <a class="action_btn btn_edit" href="{{route('agent.edit',$brok->id)}}">Active</a>
                    <?php } elseif ($brok->status == 2) { ?>
                      <a class="action_btn btn_edit" style="background: rgb(124, 124, 255) !important;" href="{{route('agent.edit',$brok->id)}}">Hold</a>
                    <?php } elseif ($brok->status == 0) { ?>
                      <a class="action_btn btn-delete" style="background: red;" href="{{route('agent.edit',$brok->id)}}">Inactive</a>
                    <?php } else { ?>
                      <a class="action_btn btn-default" href="{{route('agent.edit',$brok->id)}}">Unknown Status</a>
                    <?php } ?>
                      </td>

                        <?php $record1 = DB::table('commercial_industry')->where('agent',$brok->id)->get();
                            $record2 = DB::table('commercial_bond')->where('agent',$brok->id)->get();
                            $record3 = DB::table('commercial_health')->where('agent',$brok->id)->get();
                            $record4 = DB::table('commercial_anuity')->where('agent',$brok->id)->get();
                            $record5 = DB::table('commercial_life')->where('agent',$brok->id)->get(); 
                            $record6 = DB::table('Agencyagent')->where('agency_id', $brok->id)->get(); ?>

                      <td style="text-align:center;">

                        <a class="btn-action" href="{{route('agent.edit',$brok->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>

                        <?php if($record1->count() > 0 || $record2->count() > 0 || $record3->count() > 0 || $record4->count() > 0 || $record5->count() > 0 || $record6->count() > 0) {
                          ?>
                            <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash" style="color: #ef1010;margin: 0;"></i></a>
                          <?php
                          } else {?>

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault();document.getElementById('delete-id-{{$brok->id}}').submit();} else{event.preventDefault();}" href="{{route('agent.destroy',$brok->id)}}">
                          <i class="fa fa-trash" style="color: #ef1010; margin: 0;"></i>
                        </a>

                        <form action="{{ route('agent.destroy',$brok->id) }}" method="post" style="display:none" id="delete-id-{{$brok->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                        <?php } ?>

                      </td>

                    </tr>

                    @endforeach
                  </tbody>

                </table>
                <!-- <div id="customPagination" class="top-page">
                  <label for="pageInput">Page : &nbsp;</label>
                  <input type="number" id="pageInput" min="1" value="1" style="width: 50px;">
                  <button id="goToPage">Go</button>
                </div> -->
              </div>
            </div>
          </div>
        </div>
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
          "targets": [1, 2, 3, 4, 5, 6]
        },
        {
          "searchable": false,
          "orderable": false,
          "targets": [0, 7]
        }
      ],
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
      "lengthMenu": [10, 25, 50, 100], // Dropdown options for number of records per page
      "pageLength": 10, // Default number of records per page
      buttons: [{
          extend: 'copyHtml5',
          text: '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',
          titleAttr: 'Copy',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'excelHtml5',
          title: 'List of Messages(In)',
          text: '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',
          titleAttr: 'Excel',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'csvHtml5',
          title: 'List of Messages(In)',
          text: '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',
          titleAttr: 'CSV',
          exportOptions: {
            columns: "thead th:not(.noExport)"
          }
        },
        {
          extend: 'pdfHtml5',
          title: 'List of Messages(In)',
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
    $('#goToPage').on('click', function() {
      var page = $('#pageInput').val();
      if (page > 0) {
        table.page(page - 1).draw('page');
      }
    });
    // Add an event listener to the dropdown for controlling the number of records per page
    $('#lengthDropdown').on('change', function() {
      table.page.len($(this).val()).draw();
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
      var _val = $(this).val();
      if (_val == 'In-Active') {
        table.columns(7).search(_val).draw();
      } else if (_val == 'Active') {
        table.columns(7).search(_val).draw();
        table.columns(7).search('^(?:(?!In-Active).)*$\r?\n?', true, false).draw();
        table.columns(7).search(_val).draw();
        table.columns(7)
      } else if (_val == 'Approval') {
        table.columns(7).search(_val).draw();
        table.columns(7).search('^(?:(?!In-Active).)*$\r?\n?', true, false).draw();
        table.columns(7).search('^(?:(?!Active).)*$\r?\n?', true, false).draw();
      } else {
        table
          .columns()
          .search('')
          .draw();
      }
    });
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
<script type="text/javascript">
  $("#ddlPassport").change(function() {
    if ($('#ddlPassport option:selected').val() == 'Y') {
      $('.dvPassport').show();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else if ($('#ddlPassport option:selected').val() == 'N') {
      $('.dvPassport').hide();
      $('.dvPassport1').show();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    }else if ($('#ddlPassport option:selected').val() == 'H') {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassport3').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    }
     else {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').show();
      $('.dvPassport3').hide();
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
      $('.dvPassport3').hide();
    } else if ($('#ddlPassportactive option:selected').val() == 'IN') {
      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').show();
      $('.dvPassport2').hide();
      $('.dvPassport3').hide();
    } else if ($('#ddlPassportactive option:selected').val() == 'All') {

      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').hide();
      $('.dvPassport2').show();
      $('.dvPassport3').hide();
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
<!-- <style type="text/css">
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

  div.dataTables_wrapper div.dataTables_filter label {
    float: left;
    margin-left: 143px;
  }

  div.dataTables_filter {
    margin-left: -300px;
  }

  @media (max-width:1500px) {
    .dropdown_responsive {
      margin-left: 170px !important;
    }

    .button_responsive a {
      margin-left: -232px !important;
    }


  }

  @media (max-width:1300px) {
    .responsive_checkbox {
      margin-left: -30px !important;
    }

    .dropdown_responsive {
      margin-left: 122px !important;
    }

    .button_responsive a {
      font-size: 13px !important;
    }
  }



  @media (max-width:1614px) {
 

    div.dataTables_filter {
      margin-left: -202px;
    }
  }

  @media (max-width:1350px) {

    .button_responsive a {
      margin-left: -200px !important;
    }
  }

  @media (max-width:1246px) {

    select#ddlPassport {
      width: 55px !important;
    }

    div.dataTables_wrapper div.dataTables_filter input {
      width: 164px !important;
    }

    div.dataTables_filter {
      margin-left: -219px;
    }
  }
</style> -->

@endsection()