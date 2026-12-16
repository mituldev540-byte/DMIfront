@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

@php
  use Illuminate\Support\Facades\DB;
@endphp

<style>
.btn_edit {
	background: #00ff2a;
	color: black;
}
input[type="checkbox"], input[type="radio"] {
	width: 20px;
	height: 20px;
}
.form-control.input-sm {
	border: 2px solid #29abe2;
}
  .dt-buttons {
    text-align: right;
    margin-bottom: 0px;
  }

  .pull-right-add {
    left: 80% !important;
  }
.panel {
	padding-bottom: 10px !important;
	padding-top: 5px;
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

  .table>thead>tr>th {
    padding-right: 30px !important;
    white-space: nowrap;
    /* width: auto !important; */
  }

  .table-responsive {
    width: 100%;
    border: none;
  }

  .main-row {
    display: flex;
    align-items: center;
    margin-bottom: -30px;
  }

  .main-check {
    display: flex;
    align-items: center;
  }

  .main-row .dropdown {
    display: flex;
    align-items: center;
  }

  .main-row .dropdown lable {
    margin-right: 10px;
  }

  .main-check .checkbox_list1 {
    margin-right: 15px;
  }

  .main-row label {
    margin-bottom: 0;
  }
/* 
  .add-btns {
    float: none !important;
    text-align: right;
  } */


  div.dataTables_wrapper div.dataTables_filter input {
    width: 162px !important;
  }

  #example_filter label {
    margin: 0px 0 0 0;
  }

  .right-box {
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999;
  }

  .right-box>div:not(:last-child) {
    margin-right: 15px;
  }

  .add-btns>a {
    margin-right: 0;
  }
  .bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  #example_wrapper {
    padding-bottom: 0px;
  }

  #example_wrapper .bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    position: absolute;
    width: 100%;
    padding-right: 30px;
  }

  #customPagination {
    margin-bottom: 10px;
    position: absolute;
    left: auto;
    right: 483px;
    bottom: 0px;
  }
  .dataTables_length, .dataTables_info {
    width:18% !important;
    display: inline-block;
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

@media (max-width:1480px) {
  #customPagination {
        margin-bottom: 10px;
        position: relative;
        text-align: right;
        width: 100%;
        margin-top: 6px;
        left: auto;
        right: 3px;
        bottom: 24px;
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
    div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
      width: 50%;

    }
    #customPagination {
      margin-bottom: 0px;
      position: relative;
      left: 0;
      bottom: 0;
      margin-right: 10px;
      text-align: left;
    }
  }

  @media (max-width: 575px) {

    .checkbox_list1,
    .checkbox_list2 {
      margin-right: 0 !important;
      width: 50%;
    }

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
      width: 100%;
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
      margin-top: 50px !important;
      position: inherit;
    }
  }

  @media (max-width:575px) {
    .right-filter {
      width: 100%;
      display: inline-block !important;
      justify-content: end;
      margin-bottom: 5px;
    }
    .right-filter {
      width: 100% !important;
      display: flex;
      justify-content: start !important;
      margin-bottom: 5px;
    }
    .checkbox_list1, .checkbox_list2 {
      margin-right: 0 !important;
      width: 100%;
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
	/* margin-bottom: 5px; */
	/* margin-left: 580px; */
	position: relative;
	/* bottom: -44px; */
	z-index: 1;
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
	top: -73px;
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
}
/* @media (max-width:1460px) {
  .left-filter {margin-bottom: -85px;bottom: 30px;}
  .right-filter {margin-left: 0;}
  #example_filter {position: absolute;top: -37px; }
  .dt-buttons {margin-bottom: 5px !important;}
} */
@media (max-width: 991px) {
  #example_filter {position: unset;margin: 0;max-width: 250px;}
  .left-filter {position: unset;margin: 0;}
  .right-filter {position: unset;}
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

@media (max-width: 1310px) {
#customPagination {
        bottom: -8px;
    }
                 div#example_length, div#example_info {
    width: 48% !important;
}
}

</style>
<!-- MAIN -->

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

  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="">
            <div class="col-xs-12">
              <div class="row1">
              <div class="left-filter">
                  <div class="dropdown">
                    <lable style="margin-top: 5px;">Filter:</lable>
                    <select style="" class="form-control" id="ddlPassport" onchange="ShowHidetable()">
                      <option value="all">All</option>
                      <option value="Y">Personal</option>
                      <option value="N">Commercial</option>
                      <option value="O">Both</option>
                    </select>
                  </div>
                  <div class="tab-filter" style="white-space: nowrap;">
                    <div class="dropdown">
                      <lable style="margin-top: 5px;">Filter:</lable>
                      <select class="form-control" id="ddlPassportactive" onchange="ShowHidetable()">
                        <option value="All">All</option>
                        <option value="A">Active</option>
                        <option value="IN">Inactive</option>
                        <option value="H">Hold</option>
                      </select>
                    </div>
                  </div>
                  <div class="add-btns">
                    <a href="{{route('customer.create')}}" class="btn btn-primary">Add Member</a>
                  </div>
                </div>
                <div class="right-filter">
                  <div class="checkbox_list1" style="margin-top: -7px;">
                    <input type="checkbox" name="" readonly class="color1" style="background: #CAE9D1;">
                    <span for="" style="">Personal</span>
                    <input type="checkbox" class="color2" name="" readonly style="background: #fff;">
                    <span for="">Commercial</span>
                  </div>
                  <div class="checkbox_list2" id="checkbox_list">
                    <!--<input type="checkbox" name="bname" id="bname" checked>
                    <label for="bname">Legal Name &nbsp;</label>-->
                    <input type="checkbox" id="cname" name="cname">
                    <label for="cname">DBA name &nbsp;</label>
                    <input type="checkbox" id="email" name="email">
                    <label for="email">Email &nbsp;</label>
                    <input type="checkbox" id="tel" name="tel">
                    <label for="tel">Tel. Number &nbsp;</label>
                  </div>
                </div>
                
                
              </div>
            </div>
            <div class="col-xs-12 top-table">
              <div class="table-responsive" style="overflow-x: auto !important;">
                <table class="table table-bordered " id="example" style="width: 100%; display: table;">

                  <thead>

                    <tr class="content">

                      <th style="text-align: center; width: 30px;">No </th>

                      <th style="text-align: center; width: 160px;">Member ID</th>

                      <th style="text-align: center; width: 274px;" class="busi_name">Legal Name</th>
                      <th style="text-align:center;display: none;" class="business_contactname">DBA name</th>

                      <th style="text-align: center; width: 250px;display: none;" class="business_email">Email</th>

                      <th style="text-align:center;min-width: 138px;display: none;" class="business_tel">Tel. Number</th>

                      <!-- <th style="text-align: center; width: 76px;">Policy Status</th> -->

                      <th style="text-align: center; width: 76px;">Member Status</th>

                      <th style="text-align:center;min-width:70px;" class="noExport">Action</th>

                    </tr>

                  </thead>
                  <tbody class="dvPassport2">
                  <?php
                    $i = '1';
                    ?>
                    
                    
                    @foreach($customersactiveall as $customer)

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

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                        <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>

                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>

                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit"style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i  style="margin: 0;" class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete"style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    @endif
                    @if($customer->businesstype=="Business")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                        <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit"style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    @endif
                    @if($customer->businesstype=="Both (Com & Per)")
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>


                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                        <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit"style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    @endif
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>
                  <tbody class="dvPassport" style="display:none">
                    <?php
                    $i = '1';
                    ?>
                    @foreach($customers as $customer)

                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;white-space: nowrap;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                          <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;" style="pointer-events:none">@if($customer->adminstatus == 1)<a class="action_btn btn_edit" style="pointer-events:none"  href="{{route('customer.edit',$customer->id)}}">Active</a>
                      @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                      @else <a class="action_btn btn-delete" style="pointer-events:none" href="{{route('customer.edit',$customer->id)}}">Inactive</a> @endif</td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i class="fa fa-edit" style="margin: 0;"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash" ></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>
                  <tbody class="dvPassport1" style="display:none">
                  <?php
                    $i = '1';
                    ?>
                    @foreach($customersactive as $customer)
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                          <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit"style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;"onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>   
                  <tbody class="dvPassportboth" style="display:none">
                  <?php
                    $i = '1';
                    ?>
                    @foreach($customersboth as $customer)
                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                          <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit"style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;"onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>                     
                  <tbody class="dvPassportactive" style="display:none">
                  <?php
                    $i = '1';
                    ?>
                    @foreach($customersactiveactive as $customer)


                    <tr style="background-color:#b9f0b2">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                        <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:red" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}
                        </form>
                      </td>
                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach

                  </tbody>
                  <tbody class="dvPassport1inactive" style="display:none">

                    @foreach($customersactiveinactive as $customer)
                    <?php
                    $i = '1';
                    ?>

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                          <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:#d9534f" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>

                  <tbody class="dvPassporthold" style="display:none">

                    @foreach($customershold as $customer)
                    <?php
                    $i = '1';
                    ?>

                    <tr style="background-color:#fff">

                      <td style="text-align:center;">{{$i}}</td>

                      <td style="text-align:center;"> <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->filename}}</a></td>

                      <td class="business_name">
                        @if($customer->businesstype=="Personal")<a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a>
                        @else
                        <a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->company_name}}</a>
                        @endif
                      </td>
                      <td class="busi_contactname" style="display:none;">
                        @if($customer->businesstype=="Personal")
                        @else
                        {{$customer->business_name}}
                        @endif
                      </td>

                      <td class="busi_email" style="display:none;">{{$customer->email}}</td>

                      <td class="busi_tel" style="display:none;text-align:center;">{{$customer->telephone1}}</td>

                      <!-- <td style="text-align:center;">
 
                        <?php
                     
                        if($status == 'Expire')
                        { ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->workexpired ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Expire</a>
                        <?php }elseif($status == 'Warning'){ ?>
                        <a class="action_btn btn-delete" style="background:red;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Warning</a>
                        <?php } elseif($status == 'Notification') { ?>
                        <a class="action_btn btn-delete" style="background: rgb(249, 178, 65) !important;" href="{{route('customer.edit',$customer->id)}}">Notification</a>
                       <?php }elseif($status == 'Reminder'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(0, 179, 255);color:#000;" href="{{route('customer.edit',$customer->id)}}">Reminder</a>
                        <?php }elseif($customer->policystatus == '0'){ ?>
                        <a class="action_btn btn-delete" style="background:<?php echo $color->inactivecolorbutton ?? ''?>;color:#fff;" href="{{route('customer.edit',$customer->id)}}">Inactive</a>
                        <?php }elseif($customer->policystatus == '3'){ ?>
                        <a class="action_btn btn-delete" style="background:rgb(251, 235, 0);color:#fff;" href="{{route('customer.edit',$customer->id)}}">Quote</a>
                        <?php } elseif($customer->policystatus == '1') { ?>
                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn-delete" style="background:<?php echo $color->activecolorbutton ?? ''?>;color:#fff;" >Active</a>
                        <?php } ?>
                      </td> -->

                      <td style="text-align:center;">

                        @if($customer->adminstatus == 1)

                        <a href="{{route('customer.edit',$customer->id)}}" class="action_btn btn_edit">Active</a>
                        @elseif($customer->adminstatus == 2)
                        <a class="action_btn btn-delete" style="background: rgb(124, 124, 255) !important;" href="{{route('customer.edit',$customer->id)}}">On Hold</a>
                        @elseif($customer->adminstatus == 3)
                        <a class="action_btn btn-delete" style="background:#ffeb03;color: black;" href="{{route('customer.edit',$customer->id)}}">In Process</a>
                        @elseif($customer->adminstatus == 4)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Agent</a>
                        @elseif($customer->adminstatus == 5)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Member</a>
                        @elseif($customer->adminstatus == 6)
                        <a class="action_btn btn-delete" style="background: #fff;color: black;" href="{{route('customer.edit',$customer->id)}}">Waiting from the Ins Co</a>
                        @else

                        <a class="action_btn btn-delete" style="background:#d9534f" href="{{route('customer.edit',$customer->id)}}">Inactive</a>

                        @endif

                      </td>

                      <td style="text-align:center;"><a class="btn-action btn-view-edit" style="margin: 0;" href="{{route('customer.edit',$customer->id)}}"><i style="margin: 0;" class="fa fa-edit"></i></a>



                        <a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record'))

                          {event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

                        <form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>

                      </td>

                    </tr>
                    <?php
                    $i++;
                    ?>
                    @endforeach
                  </tbody>

                </table>
                <div id="customPagination" style="">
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
  </div>
</div>

<script>
  $(document).ready(function() {



    var table = $('#sampleTable4').DataTable({

      "dom": 'Bfrtip',
      "pagingType": "input",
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
      "pagingType": 'full_numbers',
      "lengthMenu": [10, 25, 50], // Set the available page lengths
      "pageLength": 10,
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
      $('.dvPassport').hide();
      $('.dvPassport1').hide();
      $('.dvPassporthold').show();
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
      $('.dvPassporthold').show();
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
window.addEventListener('scroll', function () {
  var fixedElement = document.querySelector('.fixed-element');
  var content = document.querySelector('.content');

  // Prevent error if elements are not found
  if (!fixedElement || !content) return;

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
  $("#email").click(function() {
    if ($(this).is(":checked")) {
      $(".business_email").show();
      $(".busi_email").show();
    } else {
      $(".business_email").hide();
      $(".busi_email").hide();
    }
  });
  $("#tel").click(function() {
    if ($(this).is(":checked")) {
      $(".business_tel").show();
      $(".busi_tel").show();
    } else {
      $(".business_tel").hide();
      $(".busi_tel").hide();
    }
  });
</script>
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
      
          if ($("#email").is(":checked")) {
            $(".business_email").show();
            $(".busi_email").show();
          } else {
            $(".business_email").hide();
            $(".busi_email").hide();
          }
  
          if ($("#tel").is(":checked")) {
            $(".business_tel").show();
            $(".busi_tel").show();
          } else {
            $(".business_tel").hide();
            $(".busi_tel").hide();
          }

    });

    $(document).on('click', '.paginate_button', function () {
      
          if ($("#cname").is(":checked")) {
            $(".business_contactname").show();
            $(".busi_contactname").show();
          } else {
            $(".business_contactname").hide();
            $(".busi_contactname").hide();
          }
      
          if ($("#email").is(":checked")) {
            $(".business_email").show();
            $(".busi_email").show();
          } else {
            $(".business_email").hide();
            $(".busi_email").hide();
          }
  
          if ($("#tel").is(":checked")) {
            $(".business_tel").show();
            $(".busi_tel").show();
          } else {
            $(".business_tel").hide();
            $(".busi_tel").hide();
          }
    });
  });
</script>


<style>
  .scrolling {
    position: relative !important;
    top: auto;

  }
</style>
@endsection()