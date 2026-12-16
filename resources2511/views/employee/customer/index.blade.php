@extends('employee.employeelayouts.app') 

@section('main-content')

@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>
  input[type="search"]:focus {
    background-color: rgb(255, 250, 205) !important;
    outline: none;
}
  .panel .panel-body {
    padding: 10px !important;
}
  .paginate_button.current:hover {
	background: #3287B2;
	color: white;
}
  .btn_edit {
	background: #00ff2a;
	color: black !important;
}
.btn_edit:hover {
	background: #00ff2a;
	color: black !important;
}
a i.fa.fa-trash, button i.fa.fa-trash {
	color: #d00b0b !important;
	border: 1px solid #d00b0b !important;
	height: 27px;
	width: 27px;
	line-height: 1.4;
	transition: all 0.2s;
	border-radius: 3px;
	display: flex;
	justify-content: center;
	align-items: center;
	cursor: pointer;
}
a i.fa.fa-trash:hover, button i.fa.fa-trash:hover {
	background: #d00b0b !important;
	color: #fff !important;
}
  #example_length > label > select {
	border: 2px solid #29abe2;
	height: 34px !important;
	background: white;
}
.paginate_button.current {
	background: #3287B2;
	color: white;
}
.dataTables_paginate a:hover {
	background: #f2f2f2;
	color: #3287B2;
}
#example_first {
	border-top-left-radius: 4px;
	border-bottom-left-radius: 4px;
}
#example_last {
	border-top-right-radius: 4px;
	border-bottom-right-radius: 4px;
}
.dataTables_paginate a {
	font-size: 16px;
	color: #3287B2;
	padding: 7px 10px;
	background: #FFF;
	border-top: 1px solid #ddd;
	border-bottom: 1px solid #ddd;
	border-left: 1px solid #ddd;
	cursor: pointer;
}
  body {
	font-size: 16px !important;
}
  .dataTables_length, .dataTables_info {
    width: 25% !important;
    display: inline-block;
  }
  div.dataTables_wrapper div.dataTables_paginate {
    margin-top: 10px;
    margin-bottom: 20px;
  }
  .dataTables_length {
    text-align: left;
  }
  div.dataTables_wrapper div.dataTables_info {
	padding-top: 0px;
	white-space: nowrap;
}
.dataTables_info {
	float: unset;
	margin-bottom: 0px;
	text-align: right;
}
  a i.fa.fa-edit, button i.fa.fa-edit {
    color: #3db0e1 !important;
    border: 1px solid #3db0e1 !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    transition: all 0.2s;
    border-radius: 3px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
  }
  a i.fa.fa-edit:hover, button i.fa.fa-edit:hover {
    background: #3db0e1 !important;
    color: #fff !important;
  }
  a:hover, a:focus {
    color: #3b98c8;
    text-decoration: none;
  }
  .action_btn {
    display: inline-block;
    width: 80px;
    padding: 0;
    text-align: center;
    font-size: 16px;
    border-radius: 4px;
    margin-right: 6px;
    color: #FFF;
  }
  .skin-blue .content-header, section.content-header {
	display: inline-block;
	/* background: #dae8f9 !important; */
	border: 2px solid #075387 !important;
	border-left: none !important;
	border-right: none !important;
	text-align: center;
	/* margin-top: -10px !important; */
	/* color: #222 !important; */
	width: 100%;
}
.btn-primary {
	background-color: #ff9933;
	border-color: #ff9933;
	color: #444 !important;
	font-weight: 600 !important;
	background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%) !important;
	border: 1px solid #e2a616 !important;
	padding: 5px 10px !important;
	font-size: 16px !important;
}
.main-content {
	padding: 6px 0 !important;
}
.container-fluid {
	padding-right: 15px !important;
	padding-left: 15px !important;
	margin-right: auto !important;
	margin-left: auto !important;
}
  /*.content-wrapper{

    margin-top: 30px !important;

}*/

  .dt-buttons {

    text-align: right;

  }

  .pull-right-add {

    left: 67% !important;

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

  .fa-edit {

    color: #0f4cc5 !important;

  }

  .fa-trash {

    color: #ef1010 !important;

  }


  .business_contactname {
    width: 134px !important;
  }
  .btn-block {

    width: 62% !important;

  }

  .btn-block {

    width: 72% !important;

  }



  .dt-button {

    width: 11% !important;

  }

  .dt-button img {

    width: 100% !important;

  }

  .pull-right-add {

    left: 81%;

  }

  /* ==== */

  section.content-header h1 {
    margin: 0;
    font-size: 24px;
    /* padding-right: 15px; */
  }

  .table>thead>tr>th {
    padding-right: 30px !important;
    white-space: nowrap;
    /* width: auto !important; */
  }

  table.dataTable thead .sorting::after,
  table.dataTable thead .sorting_asc::after,
  table.dataTable thead .sorting_desc::after,
  table.dataTable thead .sorting_asc_disabled::after,
  table.dataTable thead .sorting_desc_disabled::after {
    bottom: 4px;
  }

  .table>tbody>tr>td {
    white-space: nowrap;
  }

  .table-responsive {
    width: 100%;
    border: none;
    overflow-y: hidden;
  }

  .add-btns {
    position: absolute;
    right: 0px;
    top: 0px;
    padding-right: 5px;
  }

  .dataTables_filter {
    width: 200px !important;
    float: none;
    display: inline-block;
    position: absolute;
    top: 0px;
    left: 0;
    padding-left: 15px;
  }

  div.dataTables_wrapper div.dataTables_filter input {
    width: 200px !important;
    border: 2px solid #29abe2;
  }
  input[type="checkbox"], input[type="radio"] {
	width: 20px;
	height: 20px;
}
  .filter-box {
    display: flex;
    align-items: center;
    justify-content: end;
    position: absolute;
    top: 0;
    right: 115px;
  }

  .filter-box .right-box {
    margin-right: 15px;
  }

  .filter-box .right-box .dropdown {
    display: flex;
    align-items: center;
  }

  .first-drop {
    width: 120px;
    margin-left: 210px;
  }

  .first-drop .dropdown {
    display: flex;
    align-items: center;
  }

  .filter-box .left-box {
    display: flex;
    align-items: center;
    margin-right: 15px;
    flex-wrap: wrap;
    row-gap: 5px;
  }

  .filter-box label {
    margin: 0;
  }

  .bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 35px 0;
    flex-wrap: wrap;
    row-gap: 5px;
  }

  #customPagination {
    position: absolute;
    bottom: 15px;
    right: 463px;
  }

  .filter-box select {
    margin: 0;
  }
@media (max-width:1355px) {
  .table-responsive:has(#example) {
        overflow-x: auto !important;
    }

    .table-responsive:has(#example) table {
        display:inline-table !important;
        overflow-x:  !important;
    }
}
  /* @media (max-width: 900px) {
    #example_wrapper .bottom #example_paginate {
      width: 100%;
      text-align: right !important;
    }
    

  #example_length {
    position: absolute;
    left: 0;
    padding-left: 15px;
  }

  #example_paginate {
    position: absolute;
    right: 0;
    padding-right: 15px;
  }
  } */

  @media (max-width:1300px) {
    .filter-box {
      position: unset;
      margin: 10px 0;
    }

    .filter-box .right-box {
      margin-right: 0;
    }
  }

  @media (max-width: 850px) {
    #customPagination {
      position: unset;
      text-align: right;
      margin: 10px 0;
    }
  }

  @media (max-width: 576px) {

    section.content-header h1 {
      font-size: 1.6em;
    }

    .bottom {
      margin: 50px 0;
      position: relative;
    }

    /* #example_length {
      top: -30px;
    } */

    #example_wrapper .bottom #example_paginate {
      margin-top: 32px;
    }
  }

  @media (max-width:480px) {
    .dataTables_filter {
      position: unset;
    }

    .first-drop {
      margin-left: 0;
    }

    .filter-box {
      flex-wrap: wrap;
      row-gap: 5px;
    }

    section.content-header h1 {
      font-size: 1.4em;
    }
  }
  @media (max-width:1600px) {
    .main-row {
      margin-bottom: 0px;
    }
    .main-row {
      margin-bottom: 0px;
    }
    .right-box {
      justify-content: end;
    }
  }

@media (max-width:1265px) {
  #customPagination {
    margin-bottom: 10px;
    position: relative;
    left: auto;
    /* right: 0px; */
    /* bottom: 0px; */
    text-align: right;
    width: 100%;
    margin-top: 10px;
    left: auto;
    right: 0px;
    bottom: 0px;
  }
}
  @media (max-width:1200px) {
    .main-row {
      align-items: start;
    }

    .right-box {
      flex-wrap: wrap;
      row-gap: 15px;
    }



    .checkbox_list2 {
      margin-right: 0 !important;
    }

    .tab-filter .dropdown {
      width: 150px;
      margin-left: auto;
    }

  
    select#ddlPassport {
      width: auto !important;
    }
    .table-responsive{
      overflow-x: hidden;
    }
    .table-responsive .table{ display: block; overflow-x: auto;}
    /* #customPagination {
      right: 230px;
    } */
  }

  @media (max-width: 992px) {
    .main-row {
      flex-wrap: wrap;
      row-gap: 10px;
    }

    div.dataTables_wrapper div.dataTables_filter input {
      width: 40% !important;
    }

    #example_filter label {
      margin: 0;
    }

    #customPagination {
      margin-top: 5px;
    }

    .pagination>li>a {
      padding: 5px 8px;
    }

    #customPagination {
      right: 280px;
      bottom: 2px;
    }
  }
@media (max-width:1024px) {
  .dataTables_length, .dataTables_info {
    width: 50% !important;
    display: inline-block;
  }
  #customPagination {
    margin-bottom: 0px;
    position: relative;
    left: 0;
    right: 0;
    bottom: 0;
  }
}
  @media (max-width: 900px) {
    #example_wrapper .bottom #example_paginate {
      width: 100%;
      text-align: right !important;
    }

    #example_wrapper {
      padding-bottom: 0px;
    }
  }

  @media (max-width:767px) {
    .dataTables_length {
      text-align: left !important;
    }
    .dataTables_info {
      text-align: right !important;
    }
    /* div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
      width: 50%;
    } */
    div.dataTables_wrapper div.dataTables_paginate {
    margin-top: 10px;
    margin-bottom: 10px;
  }
    /* #customPagination {
      margin-bottom: 0px;
      position: relative;
      left: 0;
      bottom: 0;
      margin-right: 10px;
      text-align: left;
    } */
  }

  @media (max-width: 575px) {

    /* .checkbox_list1,
    .checkbox_list2 {
      margin-right: 0 !important;
      width: max-content;
    } */

    .tab-filter {
      width: 66%;
    }

    .tab-filter .dropdown {
      width: auto;
      margin-left: 0;
    }

    .add-btns {
      width: 30%;
    }

    .main-row label {
      font-size: 14px;
    }


    .right-box {
      row-gap: 10px;
      margin-bottom: 18px;
    }

    .bottom {
      flex-wrap: wrap;
    }
  }
  td {
	white-space: nowrap;
}
  @media (max-width: 480px) {

    .col-md-2.main-filter,
    .checkbox_list1,
    .checkbox_list2,
    .tab-filter {
      width: 100% !important;
      text-align: center;
    }
    .add-btns {
      width: 100%;
      text-align: center;
    }

    .main-row .dropdown {
      justify-content: center;
    }

    #ddlPassportactive {
      width: auto;
    }

    .pagination {
      display: flex;
      justify-content: center;
    }
    div.dataTables_wrapper div.dataTables_paginate {
      width: 100%;
    }

    div.dataTables_wrapper div.dataTables_filter input {
      width: 70% !important;
    }

    #example_wrapper {
      padding-bottom: 0px;
    }

    #customPagination {
      right: auto;
      bottom: 0px;
      margin: 0 !important;
      left: 0;
      padding-left: 15px;
    }

    #example_wrapper .bottom #example_paginate {
      margin-top: 32px;
    }

    .table-responsive {
      margin-bottom: 0;
    }

    .right-filter {
      width: 100%;
      display: inline-block !important;
      justify-content: end;
      margin-bottom: 5px;
    }
    #checkbox_list {
      margin-left: 0px;
      text-align: left;
    }
    .add-btns {
      text-align: left !important;
      padding-bottom: 15px;
    }

  }

  @media (max-width:430px) {
    .dataTables_length {
      text-align: center !important;
      width:100% !important;
    }
    .dataTables_info {
      text-align: center !important;
      width:100% !important;
    }
    #customPagination {
      text-align: center;
      /* margin-top: 50px !important; */
      position: inherit;
    }
  }

  @media (max-width:575px) {
    .right-filter {
      width: 100%;
      display: flex ;
      justify-content: end;
      margin-bottom: 5px;
    }
    .checkbox_list1, .checkbox_list2 {
      margin-right: 0 !important;
      /* width: 100%; */
    }
    .left-filter {
      display: flex;
      width: 100% !important;
    }
  }
</style>
<style>

.left-filter {
	display: flex;
	/* width: max-content;
	margin-left: 0;
	margin-bottom: -75px;
	position: relative;
	bottom: -7px;
  z-index: 1; */
}
  .dropdown {
    display: flex;
    gap: 10px;
    margin-right: 20px;
  }
  .right-filter {
    width: max-content;
    display: flex;
    align-items: center;
    position: relative;
    /* bottom: 47px; */
    z-index: 1;
    /* margin-left: 674px; */
}
.add-btns {
	text-align: right;
	padding-bottom: 10px;
	position: relative;
	z-index: 1;
	float: right;
	margin-left: auto;
}
#example_filter {
	position: absolute;
	top: -3px;
	left: 360px;
	z-index: 11;
}
.dt-buttons {
	text-align: right;
	margin-bottom: 10px !important;
}
#checkbox_list {
	margin-left: 8px;
}
  .table-responsive {
        margin-top: -32px;
      margin-bottom: 0px;
    }
/* @media (max-width:1460px) {
  .left-filter {margin-bottom: -85px;bottom: 30px;}
  .right-filter {margin-left: 0;}
  #example_filter {position: absolute;top: -37px; }
  .dt-buttons {margin-bottom: 5px !important;}
} */

@media (max-width:1050px) {
  #example_filter {position: unset;margin: 0;max-width: 250px;}
  .left-filter {position: unset;margin: 0;}
  .right-filter {position: unset;margin-bottom: 40px;}
  
}
@media (max-width: 991px) {
  #example_filter {position: unset;margin: 0;max-width: 250px;}
  .left-filter {position: unset;margin: 0;}
  .right-filter {position: unset;margin-bottom: 10px;}
  div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
  .table-responsive {margin-top: 0;}
}
@media (max-width:820px) {
  .dt-buttons {max-width: 150px;}
  .dt-button {width: 30px !important;}
}
@media (max-width: 776px) {
  .add-btns {float: right;margin-top: 5px;}
}
@media (max-width: 500px) {
  .left-filter {flex-wrap: wrap;}
  .checkbox_list1{text-align: left !important;}
  #checkbox_list {margin-left: 8px;text-align: left;
}
  .tab-filter {margin-top: 10px;}
}

.checkbox_list1 input, .checkbox_list2 input {
    position: relative;
    top: 4px;
}

@media (max-width: 1480px) {
    #customPagination {
        margin-bottom: 6px;
        position: relative;
        left: auto;
        right: 0px;
        bottom: 0px;
        text-align: right;
        width: 100%;
        margin-top: 0px;
        left: auto;
        right: 0px;
        bottom: 0px;
    }
}
</style>
<!-- MAIN -->
<?php

$employeeID = Auth::user()->id;
$userrights = DB::table('employees')->where('id', $employeeID)->first();
?>
<div class="main">

  <section class="content-header">

    <h1 class="panel-title">List of Member<span style="float:right;">View / Edit</span></h1>

  </section>

  @if (session()->has('success'))

                    <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                    @endif

                    @if (session()->has('error'))

                    <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif

  <!-- MAIN CONTENT -->
  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="">
            <div class="col-md-12">
              <div class="row1">
                <div class="left-filter">
                  <div class="dropdown" >
                    <lable style="white-space: nowrap;margin-top: 5px;">Filter : &nbsp;</lable>
                    <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                      <option value="all">All</option>
                      <option value="Y">Personal</option>
                      <option value="N">Commercial</option>
                      <option value="O">Both</option>
                    </select>
                  </div>
                  <div class="tab-filter" style="white-space: nowrap;">
                    <div class="dropdown">
                      <lable style="white-space: nowrap;margin-top: 5px;">Filter : &nbsp;</lable>
                      <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                        <option value="All">All</option>
                        <option value="A">Active</option>
                        <option value="IN">Inactive</option>
                        <option value="H">Hold</option>
                      </select>
                    </div>
                  </div>
                  <div class="add-btns">
                    @if($userrights->sameasadminallrights=='1')
                    <a href="{{route('empcustomercreate')}}" class="btn btn-primary" style="margin: 0;">Add Member</a>
                    @else
                    @if($userrights->client_emp_rights_add=='1')
                    <a href="{{route('empcustomercreate')}}" class="btn btn-primary "style="margin: 0;">Add Member</a>
                    @endif
                    @endif
                  </div>
                </div>
                <div class="right-filter">
                  <div class="checkbox_list1" style="margin-top: -7px;">
                    <input type="checkbox" name="" readonly="" class="color1" style="background: #CAE9D1;">
                    <span for="" style="">Personal</span>
                    <input type="checkbox" class="color2" name="" readonly="" style="background: #fff;">
                    <span for="">Commercial</span>
                  </div>
                  <div class="checkbox_list2" id="checkbox_list">
                    {{-- <input type="checkbox" name="bname" id="bname" checked>
                    <label for="bname">Legal Name &nbsp;</label> --}}
                    <input type="checkbox" id="cname" name="cname">
                    <label for="cname">DBA name &nbsp;</label>
                    <input type="checkbox" id="emailid" name="emailid">
                    <label for="emailid">Email &nbsp;</label>
                    <input type="checkbox" id="telphone" name="telphone">
                    <label for="telphone">Tel. Number &nbsp;</label>
                  </div>
                </div>
              </div>


              <div class="table-responsive">
                <table class="table table-bordered " id="example" style="width: 100% !important;">
                  <thead>
                    <tr class="content">

                      <th style="text-align: center; width: 30px;">No </th>

                      <th style="text-align: center; width: 160px;">Member ID</th>

                      <th style="text-align: center; width: 274px;" class="busi_name">Legal Name</th>
                      <th style="text-align:center;display: none;" class="business_contactname">DBA name</th>

                      <th style="text-align: center; width: 318px;display: none" class="emailid_contactname">Email </th>

                      <th style="text-align:center;min-width: 70px;display: none" class="telphoneno_contactname">Tel. Number</th>
                       <!-- <th style="text-align: center; width: 76px;"> Policy Status</th> -->
                      <th style="text-align: center; width: 76px;"> Member Status</th>
                     

                      <th style="text-align:center;min-width:70px;" class="noExport">Action</th>

                      </tr>
                    <!-- <tr class="content">

                      <th style="text-align:center;">No </th>

                      <th style="text-align:center;">Member ID1</th>

                      <th style="text-align:center;" class="busi_name">Legal Name</th>
                      <th style="text-align:center;display: none;" class="business_contactname">DBA name</th>

                      <th style="text-align:center;">Email ID</th>

                      <th style="text-align:center;">Tel. Number</th>

                      <th style="text-align:center;">Status</th>

                      <th style="text-align:center;" class="noExport">Action</th>

                    </tr> -->

                  </thead>
                  <tbody class="dvPassport2">

                    @foreach($customersinactiveall as $customer)
                       <?php
                      $comericialline = DB::table('cust_commricial_bond')->where('customer_id',$customer->id)->first();
                      $status = 'Active';
                      if(isset($comericialline)){
                      $commer = DB::table('commercial_bond')->where('comm_id',$comericialline->id)->where('member_id',$customer->id)->orderby('id','desc')->first();
                      $today = new \DateTime(date('m/d/Y'));
                      $expiryDateTime = null;
                      $diffDays = null;
                      
                      if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                          $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                      }
                      
                      // Ensure $expiryDateTime is valid before calculations
                      if ($expiryDateTime instanceof \DateTime) {
                          $diffDays = $today->diff($expiryDateTime)->days;
                          $isPast = $expiryDateTime < $today;
                      } else {
                          $isPast = false; // Default value to prevent errors
                      }

                       $color = DB::table('general_settings')->first();
                     
                      if ($expiryDateTime instanceof \DateTime) {
                      if ($isPast) {
                      $status = 'Expire';
                      }else if ($diffDays <= 2) { 
                      $status = 'Warning';
                      } else if ($diffDays > 2 && $diffDays <= 10) { 
                      $status = 'Notification';
                      } else if ($diffDays > 10 && $diffDays <= 30) { 
                      $status = 'Reminder';
                      } else { 
                      $status = '';
                        } } }?>
                    @if($customer->businesstype=="Personal")
                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff !important;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;" >Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>

                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>
                      

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>
                    @endif
                    @if($customer->businesstype=="Business")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" style="display:none;">{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff ;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                      @if($customer->adminstatus == 1)
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>

                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    @endif
                    @if($customer->businesstype=="Both (Com & Per)")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" style="display:none;">{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff ;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                      @if($customer->adminstatus == 1)
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>

                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    @endif

                    @endforeach

                  </tbody>

                  <tbody class="dvPassport" style="display:none">

                    @foreach($customers as $customer)


                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>

                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname"  style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" >{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                       @elseif($customer->adminstatus == 0)
                       <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                          <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>

                    @endforeach

                  </tbody>
                  <tbody class="dvPassport1" style="display:none">

                    @foreach($customersactive as $customer)

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname"  style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                         <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportboth" style="display:none">

                    @foreach($customersboth as $customer)

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname"  style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                         <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportactive" style="display:none">

                    @foreach($customersactiveactive as $customer)


                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;"  >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                         <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>
                    @endforeach

                  </tbody>
                  <tbody class="dvPassport1inactive" style="display:none">

                    @foreach($customersactiveinactive as $customer)


                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" >{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">
                        @if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->status == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                       <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                        @endif
                        @endif

                      </td>
                    </tr>
                    @endforeach
                  </tbody>

                  <tbody class="dvPassporthold" style="display:none">

                    @foreach($customershold as $customer)


                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname" >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired  ?? ''?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                      <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"></i></a>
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
  @if($userrights->client_emp_rights_view == '1')
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="panel-body-form">
            <div class="col-md-12">
            <div class="row1">
                <div class="left-filter">
                  <div class="dropdown">
                    <lable style="white-space: nowrap;margin-top: 5px;">Filter : &nbsp;</lable>
                    <select class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                      <option value="all">All</option>
                      <option value="Y">Personal</option>
                      <option value="N">Commercial</option>
                      <option value="O">Both</option>
                    </select>
                  </div>
                  <div class="tab-filter" style="white-space: nowrap;">
                    <div class="dropdown">
                      <lable style="white-space: nowrap;margin-top: 5px;">Filter : &nbsp;</lable>
                      <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                        <option value="All">All</option>
                        <option value="A">Active</option>
                        <option value="IN">Inactive</option>
                        <option value="H">Hold</option>
                      </select>
                    </div>
                  </div>
                  <div class="add-btns">
                    @if($userrights->sameasadminallrights=='1')
                    <a href="{{route('empcustomercreate')}}" class="btn btn-primary" style="margin: 0;">Add Member</a>
                    @else
                    @if($userrights->client_emp_rights_add=='1')
                    <a href="{{route('empcustomercreate')}}" class="btn btn-primary" style="margin: 0;">Add Member</a>
                    @else
                    <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary" style="margin: 0;">Add Member</a>
                    @endif
                    @endif
                  </div>
                </div>
                <div class="right-filter">
                  <div class="checkbox_list1" style="margin-top: -7px;">
                    <input type="checkbox" name="" readonly="" class="color1" style="background: #CAE9D1;">
                    <span for="" style="">Personal</span>
                    <input type="checkbox" class="color2" name="" readonly="" style="background: #fff;">
                    <span for="">Commercial</span>
                  </div>
                  <div class="checkbox_list2" id="checkbox_list">
                    {{-- <input type="checkbox" name="bname" id="bname" checked>
                    <label for="bname">Legal Name &nbsp;</label> --}}
                    <input type="checkbox" id="cname" name="cname">
                    <label for="cname">DBA name &nbsp;</label>
                    <input type="checkbox" id="emailid" name="emailid">
                    <label for="emailid">Email &nbsp;</label>
                    <input type="checkbox" id="telphone" name="telphone">
                    <label for="telphone">Tel. Number &nbsp;</label>
                  </div>
                </div>
              </div>
              
              <div class="table-responsive">
                <table class="table table-bordered " id="example" style="width: 100% !important;">
                  <thead>

                  <tr class="content">

                      <th style="text-align: center; width: 30px;">No </th>

                      <th style="text-align: center; width: 160px;">Member ID</th>

                      <th style="text-align: center; width: 274px;" class="busi_name">Legal Name</th>
                      <th style="text-align:center;display: none;" class="business_contactname">DBA name</th>

                      <th style="text-align: center; width: 318px;display: none;" class="emailid_contactname" >Email </th>

                      <th style="text-align:center;min-width: 70px;display: none;" class="telphoneno_contactname">Tel. Number</th>
                        <!-- <th style="text-align: center; width: 76px;"> Policy Status</th> -->
                      <th style="text-align: center; width: 76px;"> Member Status</th>
                    
                      <th style="text-align:center;min-width:70px;" class="noExport">Action</th>

                      </tr>

                  </thead>
                  <tbody class="dvPassport2">

                    @foreach($customersinactiveall as $customer)
                     <?php
                      $comericialline = DB::table('cust_commricial_bond')->where('customer_id',$customer->id)->first();
                      $status = 'Active';
                      if(isset($comericialline)){
                      $commer = DB::table('commercial_bond')->where('comm_id',$comericialline->id)->where('member_id',$customer->id)->orderby('id','desc')->first();
                      $today = new \DateTime(date('m/d/Y'));
                      $expiryDateTime = null;
                      $diffDays = null;
                      
                      if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                          $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                      }
                      
                      // Ensure $expiryDateTime is valid before calculations
                      if ($expiryDateTime instanceof \DateTime) {
                          $diffDays = $today->diff($expiryDateTime)->days;
                          $isPast = $expiryDateTime < $today;
                      } else {
                          $isPast = false; // Default value to prevent errors
                      }

                     $color = DB::table('general_settings')->first();
                    
                      if ($expiryDateTime instanceof \DateTime) {
                      if ($isPast) {
                      $status = 'Expire';
                      }else if ($diffDays <= 2) { 
                      $status = 'Warning';
                      } else if ($diffDays > 2 && $diffDays <= 10) { 
                      $status = 'Notification';
                      } else if ($diffDays > 10 && $diffDays <= 30) { 
                      $status = 'Reminder';
                      } else { 
                      $status = '';
                        } } }?>
                      @if($customer->businesstype=="Personal")
                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;"  >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;" class="telphone_contactname" >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired  ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>

                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        @endif

                      </td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                         <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>
                    @endif
                    @if($customer->businesstype=="Business")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                     @if($userrights->sameasadminallrights=='1')

                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                       <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')

                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>
                    @endif
                    @if($customer->businesstype=="Both (Com & Per)")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                     @if($userrights->sameasadminallrights=='1')

                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                       <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')

                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>
                    @endif

                    @endforeach

                  </tbody>

                  <tbody class="dvPassport" style="display:none">

                    @foreach($customers as $customer)


                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>
                      
                      <td class="email_contactname" style="display:none;" >{{$customer->email}}</td>

                      <td style="text-align:center;display:none;" class="telphone_contactname" >{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">
 
                        @if($customer->policystatus == 1)
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->policystatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        @elseif($customer->policystatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color:#000 !important;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        @else
                        <a class="action_btn btn-delete" style="background:red !important; " href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        @endif
 
                      </td>

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                         <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>

                    @endforeach

                  </tbody>
                  <tbody class="dvPassport1" style="display:none">

                    @foreach($customersactive as $customer)

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton  ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportboth" style="display:none">

                    @foreach($customersboth as $customer)

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>
                        <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton  ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->
                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)

                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;">
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif
                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>

                    </tr>

                    @endforeach





                  </tbody>
                  <tbody class="dvPassportactive" style="display:none">

                    @foreach($customersactiveactive as $customer)


                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;"  class="telphone_contactname"  >{{$customer->telephone1}}</td>

                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif
                      </td>
                    </tr>
                    @endforeach

                  </tbody>
                  <tbody class="dvPassport1inactive" style="display:none">

                    @foreach($customersactiveinactive as $customer)


                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;">{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        
                         <a class="btn-action btn-view-edit"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        @endif

                      </td>

                    </tr>

                    @endforeach

                  </tbody>

                  <tbody class="dvPassporthold" style="display:none">

                    @foreach($customershold as $customer)


                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td style="text-align:center;"><a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($userrights->sameasadminallrights=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        @if($customer->businesstype=="Personal")
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('empcustomeredit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                        @else
                        @if($customer->businesstype=="Personal")
                        {{$customer->fname.' '.$customer->mname.' '.$customer->lname}}
                        @else
                        {{$customer->company_name}}
                        @endif
                        @endif
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="email_contactname" style="display:none;">{{$customer->email}}</td>

                      <td style="text-align:center;display:none;" class="telphone_contactname" >{{$customer->telephone1}}</td>
                       <!-- <td style="text-align:center;">

                       <?php 
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? '' ?> !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255) !important;color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? '' ?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0) !important;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit" style="background:<?php echo $color->activecolorbutton ?? '' ?>;color:#fff !important;">Active</a>
                        <?php } ?>

                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03 !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff !important;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff !important ;color: black; !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff !important; color: black !important;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @elseif($customer->adminstatus == 0)
                        <a class="action_btn btn-delete" style="background:#d9534f !important;" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;">

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        @if($userrights->client_emp_rights_edit=='1')
                        <a class="btn-action btn-view-edit" href="{{route('empcustomeredit',$customer->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                        @endif
                        @endif

                        @if($userrights->sameasadminallrights=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        @if($userrights->client_emp_rights_delete=='1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                            {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('employeecustomer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('employeecustomer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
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

<script>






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
      $('.dvPassportboth').hide();
      $('.dvPassport2').hide();
      $('.dvPassporthold').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else if ($('#ddlPassport option:selected').val() == 'N') {
      $('.dvPassport').hide();
      $('.dvPassport1').show();
      $('.dvPassport2').hide();
      $('.dvPassportboth').hide();
      $('.dvPassporthold').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else if ($('#ddlPassport option:selected').val() == 'O') {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
      $('.dvPassportboth').show();
      $('.dvPassporthold').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    } else {
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').show();
      $('.dvPassportboth').show();
      $('.dvPassporthold').show();
      $('.dvPassportactive').hide();
      $('.dvPassport1inactive').hide();
    }
  });

  $("#ddlPassportactive").change(function() {
    if ($('#ddlPassportactive option:selected').val() == 'A') {
      $('.dvPassportactive').show();
      $('.dvPassport1inactive').hide();
      $('.dvPassporthold').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport2').hide();
    } else if ($('#ddlPassportactive option:selected').val() == 'IN') {
      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').show();
      $('.dvPassporthold').hide();
      $('.dvPassport2').hide();
    }else if ($('#ddlPassportactive option:selected').val() == 'H') {
      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassport1inactive').hide();
      $('.dvPassporthold').show();
      $('.dvPassport2').hide();
    }
     else if ($('#ddlPassportactive option:selected').val() == 'All') {

      $('.dvPassportactive').hide();
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassportboth').show();
      $('.dvPassport1inactive').hide();
      $('.dvPassporthold').hide();
      $('.dvPassport2').show();
    }
  });
</script>

<style type="text/css">
  .color1 {
    appearance: none;
    width: 15px;
    height: 15px;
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

  $("#cname").click(function() {
    if ($(this).is(":checked")) {
      $(".business_contactname").show();
      $(".busi_contactname").show();
    } else {
      $(".business_contactname").hide();
      $(".busi_contactname").hide();
    }
  });
  $("#emailid").click(function() {
    if ($(this).is(":checked")) {
      $(".emailid_contactname").show();
      $(".email_contactname").show();
    } else {
      $(".emailid_contactname").hide();
      $(".email_contactname").hide();
    }
  });
  $("#telphone").click(function() {
    if ($(this).is(":checked")) {
      $(".telphoneno_contactname").show();
      $(".telphone_contactname").show();
    } else {
      $(".telphoneno_contactname").hide();
      $(".telphone_contactname").hide();
    }
  });
  $("#bname").click(function() {
    if ($(this).is(":checked")) {
      $(".busi_name").show();
      $(".business_name").show();
    } else {
      $(".busi_name").hide();
      $(".business_name").hide();
    }
  });
</script>
<script>
  $(document).ready(function() {
    var table = $('#example').DataTable({
      dom: 'Bfrtlip', 
      "columnDefs": [{
        "searchable": true,
        "orderable": true,
        "targets": 0
      }],
      "order": [
        [0, 'asc']
      ],
      pagingType: 'full_numbers',
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10, // Default number of records per page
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

                ],
      "rowCallback": function(row, data, index) {
    // Calculate the global index by adding the offset
    var pageInfo = $('#example').DataTable().page.info();
    var globalIndex = pageInfo.start + index + 1; // pageInfo.start gives the starting index of the current page
    $('td:first', row).html(globalIndex);
}

    });

    $('#goToPage').on('click', function() {
      
      var page = parseInt($('#pageInput').val());
      if (isNaN(page) || page < 1) {
        alert("Please enter a valid page number.");
      } else {
        table2.page(page - 1).draw('page'); // Use table2 here instead of table
      }
      
    });
    $('.paginate_input').on('change blur keyup keydown',function(){
          if ($("#cname").is(":checked")) {
            $(".business_contactname").show();
            $(".busi_contactname").show();
          } else {
            $(".business_contactname").hide();
            $(".busi_contactname").hide();
          }
     
          if ($("#emailid").is(":checked")) {
            $(".emailid_contactname").show();
            $(".email_contactname").show();
          } else {
            $(".emailid_contactname").hide();
            $(".email_contactname").hide();
          }
 
          if ($("#telphone").is(":checked")) {
            $(".telphoneno_contactname").show();
            $(".telphone_contactname").show();
          } else {
            $(".telphoneno_contactname").hide();
            $(".telphone_contactname").hide();
          }
 
    });
 
       $(document).on('click', '.paginate_button', function (){
       
          if ($("#cname").is(":checked")) {
            
            $(".business_contactname").show();
            $(".busi_contactname").show();
          } else {
            $(".business_contactname").hide();
            $(".busi_contactname").hide();
          }
     
          if ($("#emailid").is(":checked")) {
         
            $(".emailid_contactname").show();
            $(".email_contactname").show();
          } else {
            $(".emailid_contactname").hide();
            $(".email_contactname").hide();
          }
 
          if ($("#telphone").is(":checked")) {
            $(".telphoneno_contactname").show();
            $(".telphone_contactname").show();
          } else {
            $(".telphoneno_contactname").hide();
            $(".telphone_contactname").hide();
          }
    });
  });
</script>

@endsection()