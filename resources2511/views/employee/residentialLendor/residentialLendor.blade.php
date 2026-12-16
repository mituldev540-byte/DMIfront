@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>
  .form-horizontal .control-label {
    padding-top: 0px!important;
}
  .tab-pane {
    margin-top: 10px;
  }
  .dataTables_length {
    width: 25%;
    float: left;
    text-align: left;
  }
  .dataTables_info {
    width: 25%;
    text-align: right;
  }
  .dataTables_length, .dataTables_info {
    width: 25% !important;
    display: inline-block;
  }
  .dataTables_length, .dataTables_info {
    width: 25%;
    display: inline-block;
    vertical-align: bottom;
    text-align: start;
  }

    label {
      float: left;
    }

    .box-tools {
      position: absolute !important;
      margin-top: 7px !important;
      margin-right: 150px !important;
    }
    .pagination {
      width: auto;
    }
    .page-title {
      display: -ms-flexbox;
      -ms-flex-align: center;
      align-items: center;
      -ms-flex-pack: justify;
      justify-content: space-between;
      -ms-flex-direction: row;
      flex-direction: row;
      padding: 8px 18px !important;
      box-shadow: 0 1px 2px rgba(0, 0, 0, .1);
      background-color: #D6EBFA !important;
      text-align: center;
    }

    /* .buttons-excel:hover {
      background: #008d4c !important;
    }

    .buttons-pdf:hover {
      background: #f6f6f6 !important;
    }

    .buttons-print:hover {
      background: #367fa9 !important;
    } */

    .fa {
      font-size: 16px !important;
    }

    .content-header.page-title h2 {
      margin: 0;
      font-size: 22px !important;
      font-weight: 600 !important;
      color: #222 !important;
    }
    @media (max-width:1100px) {
    .dataTables_length, .dataTables_info {
      width: 50% !important;
      display: inline-block;
    }
  }
    @media (max-width:520px) {
      .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
      }
    }
    @media only screen and (max-width: 991px) {
      .table-title a {
        margin-top: 0px !important;
        margin-right: -10px !important;
      }
    }

    @media only screen and (max-width: 860px) {
      .box-header>.box-tools {
        position: relative !important;
        margin-right: 5px !important;
        margin-top: 0px !important;
      }
    }

    @media only screen and (max-width: 490px) {
      div.dataTables_wrapper div.dataTables_filter {
        width: 100%;
        display: flex;
      }
      .box-header>.box-tools {
        position: absolute !important;
        margin-top: 51px !important;
        margin-right: 120px !important;
      }

      .box-header {
        padding: 10px !important;
      }
    }

    #addtitle a {
      display: inline-block;
      /* margin-left: 3% !important; */
    }

    #example_filter {
      display: block;
    }

    .search-btn {
      position: absolute;
      top: 5px;
      right: -9px;
      background: transparent;
      border: transparent;
    }

    /* ==== */

    .table>thead>tr>th {
      white-space: nowrap;
      padding-right: 25px !important;
    }

    .table>thead>tr>th::after {
      bottom: 5px !important;
    }

    .ac-btn {
      display: flex;
      align-items: center;
    }

    .content .box.box-success .box-header {
      margin-bottom: 50px;
      padding: 0;
      margin-top: 12px;
    }

    .content .box.box-success .box-header .col-md-7 #addtitle>a {
      width: 115px;
      /* margin-left: 5px !important; */
    }

    .dt-buttons {
      width: auto;
      left: auto;
      margin-left: 0;
      right: 0;
      padding-right: 15px;
      margin-bottom: 10px;
    }

    .search-btn {
      top: 50% !important;
      right: 5px !important;
      transform: translateY(-50%);
    }



    a.add-b {
      margin-right: 10%;
      margin-top: 1px;
      z-index: 11;
      position: relative;
      top: -6px;
  }

  .fade{ display: none;}
  .fade.in {display: block;}
  a.add-v {margin-right: 12%;position: relative;top: -5px;}
  /* div.dataTables_wrapper div.dataTables_filter{ margin-top: -38px;position: absolute;z-index: 9;} */
  .panel-primary{width: 100%;}
  a.add-oth {margin-right: 12%;position: relative;top: -5px;}
  a.add-emp{margin-right: 12%;position: relative;top: -5px;}
  .btn-action, .btn-stutus {margin-right: 4px;}
  /* #tab4primary div.dataTables_wrapper div.dataTables_paginate {margin-top: -25px;}
  #tab6primary div.dataTables_wrapper div.dataTables_paginate {margin-top: -25px;}
  #tab3primary div.dataTables_wrapper div.dataTables_paginate {margin-top: -25px;} */
  .panel-heading{border:0;}

  #customPagination {	float: right;	margin-top: -35px;	margin-right: 0;}
  .dataTables_paginate {  width:50% !important;display: inline-block; }
  .dataTables_length,.dataTables_info {  width: 25%;  display: inline-block;  vertical-align: middle;}
  .dataTables_length label {  float: none;}

  .add-btns a {display: inline-block;font-size: 14px;color: #444;background: #f5c34d ;padding: 2px 15px 2px;border: 1px solid #333;}
  div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
  .nav-tabs > li {width: calc(25% - 8px) !important; margin: 2px 4px 0 4px;}
  div.dataTables_wrapper div.dataTables_info {
    text-align: right !important;
  }
  .panel-body {
    padding: 10px;
  }
    @media (max-width:1300px) {
        a.add-b{margin-right: 14%;}
    }

    @media (max-width: 1380px) {
      #customPagination {margin-top: 10px;}
      /* .dataTables_paginate {width: calc(50% - 0px) !important;} */
    }

    @media (max-width: 1080px) {
      .content .box.box-success .box-header .col-md-7 #addtitle {
        display: flex;
        flex-wrap: wrap;
        row-gap: 5px;
        justify-content: end;
      }

      .content .box.box-success .box-header .col-md-5 .row {
        display: flex;
        flex-wrap: wrap;
        row-gap: 5px;
      }
    }

    @media (max-width: 991px) {
      .table-responsive {width: 100%;}
      .nav-tabs > li {
      border: 1px solid #ccc;
      background: #fff;
      border-radius: 8px;
      margin-bottom: 4px !important;}
      .panel-heading > ul#myTab {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        row-gap: 5px;
      }
      .nav-tabs > li {
        width: calc(50% - 4px) !important;
        margin: 0 2px !important;
      }
      .dt-buttons {
      position: relative;
      margin-top: 10px;margin-bottom: 10px;}
      .table-title a {
          margin-top: 0px !important;
          margin-right: 10px !important;
      }

      div.dataTables_wrapper div.dataTables_info {text-align: right !important;}

      .content .box.box-success .box-header {
        /* display: flex;
        flex-wrap: wrap; */
      }

      .content .box.box-success .box-header .col-md-7 {
        width: 58.33333333%;
      }

      .content .box.box-success .box-header .col-md-5 {
        width: 41.66666667%;
      }

      .content .box.box-success .box-header .col-md-5 .row .col-md-3 {
        width: 100%;
      }

      .content .box.box-success .box-header .col-md-7 #addtitle>a {
        margin-right: 0 !important;
      }
      .add-btns {margin-bottom: -52px;}
      .nav-tabs > li {width: calc(50% - 8px) !important; margin: 2px 4px 0 4px;}
    }



    @media (max-width: 600px) {
      .nav-tabs > li { width: 48% !important;margin-bottom: 4px !important;}
      .dt-buttons {position: relative;margin-top: 10px;margin-bottom: 10px;}

      .table-title a { margin-top: 0px !important;margin-right: 10px !important;}
      div.dataTables_wrapper div.dataTables_filter {margin-top: 0;position: relative !important;z-index: 99999;}
      /* #tab4primary div.dataTables_wrapper div.dataTables_paginate {margin-top: 18px;}
      #tab6primary div.dataTables_wrapper div.dataTables_paginate {margin-top: 18px;}
      #tab3primary div.dataTables_wrapper div.dataTables_paginate {margin-top: 18px;} */
      .add-btns {margin-bottom: 0;margin-right: 7;}

    }

    @media (max-width: 490px) {
      .table-title a {
        margin-top: 0 !important;
      }

      .content .box.box-success .box-header .col-md-5 {
        width: 100%;
        margin-bottom: 10px;
      }

      .content .box.box-success .box-header .col-md-7 {
        width: 100%;
      }

      .content .box.box-success .box-header .col-md-7 #addtitle {
        justify-content: center;
      }

      .nav-tabs > li {
          width: 96% !important;
          margin-bottom: 4px !important;
      }

      .dataTables_length label {
          width: 100%;
          float: right;
          text-align: center !important;
          margin-bottom: 10px;
      }
      div#example_info, div#sampleTable2_info, div#sampleTable1_info {
      text-align: center !important;
      margin-bottom: 10px;
      }
      div#sampleTable3_paginate, div#example_paginate, div#sampleTable2_paginate, div#sampleTable1_paginate {
              width: 100%;
              text-align: right;
              margin-bottom: 10px;
              display: flex;
              align-items: center;
              justify-content: space-between;
              flex-direction: column;
          }
          span.first.paginate_button, span.previous.paginate_button, span.next.paginate_button, span.last.paginate_button {
              padding: 6px;
              font-size: 12px;
              margin-bottom: 10px;
          }

          div.dataTables_wrapper div.dataTables_info {
          text-align: center !important;
          margin-top: 40px;
          white-space: normal;
      }

      /* div.dataTables_wrapper div.dataTables_paginate {
          margin: 0;
          white-space: nowrap;
          text-align: right;
          display: flex;
          align-items: center;
          flex-direction: column;
      } */
      div.dataTables_wrapper div.dataTables_info {
    text-align: center !important;
    margin-top: 10px;
    white-space: normal;
  }
      div.dataTables_wrapper div.dataTables_info {
        margin-top: 10px !important;
      }

    }

    @media (max-width: 420px) {
      div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    }


    @media (min-width:768px) and (max-width:850px) {
      .add-btns {margin-bottom: 0;margin-right: 7;}
    }

</style>
<style>
  .add-btns > .btn.btn-primary.exampleModal_industry.add-industry {
    margin-right: -152;
  }
  #examplev_wrapper > .dt-buttons {
    margin-right: 100px;
  }
  #examplee_wrapper > .dt-buttons {
    margin-right: 115px;
  }
  #exampleo_wrapper > .dt-buttons {
    margin-right: 150px;
  }
  #example_wrapper > .dt-buttons {
    margin-right: 75px;
  }
  /* a i.fa.fa-edit, button i.fa.fa-edit {
    color: #337ab7 !important;
    border: 1px solid #337ab7 !important;
  } */
  .box {
    display: inline-block;
  }
  .panel {
    box-shadow: none;
    background-color: #fff;
    margin-bottom: 0px;
    /* border: none; */
  }
  .panel-primary > .panel-heading {
    color: #fff;
    background-color: white;
  }
  .dataTables_filter {
    margin-top: 0px;
  }
  .add-btns {
    display: flex;
    justify-content: end;
    /* margin-right: 283px; */
    margin-bottom: -33px;
  }
  .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
    padding: 5px 8px 5px 8px !important;
  }
  .table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th{

  padding: 5px 8px !important;
  line-height: 1.42857143 !important;

  }

  div.dataTables_wrapper div.dataTables_info {
    text-align: right !important;
  }
  @media (max-width:1024px) {
    div.dataTables_wrapper div.dataTables_paginate {
      margin: 0;
      white-space: nowrap;
      text-align: right;
    }
    .dataTables_paginate {
      display: inline-block;
    }
    .dataTables_length, .dataTables_info {
      width: 100%;
      display: inline-block;
      vertical-align: bottom;
      text-align: center;
    }
    div.dataTables_wrapper div.dataTables_info {
      text-align: center !important;
    }
  }
  @media (max-width:1082px) {
    .table-responsive:has(#exampleo) {
      overflow-x: hidden !important;
    }

    .table-responsive:has(#exampleo) table {
      display: block !important;
      overflow-x: auto !important;
    }
  }
  @media (max-width:1001px) {

    .table-responsive:has(#example) table {
      display: block !important;
      overflow-x: auto !important;
    }
  }
  @media (max-width:996px) {

    .table-responsive:has(#examplev) table {
      display: block !important;
      overflow-x: auto !important;
    }
  }
  @media (max-width:991px) {
    .add-btns {
      display: flex;
      justify-content: end;
      margin-right: 7;
      margin-bottom: 0;
    }
    .dt-buttons {
      margin-bottom: 20px;
      text-align: right;
    }
    .dataTables_paginate {
        width: 100% !important;
                margin-bottom: 11px !important;
        display: inline-block;
    }
  }
  @media (max-width:985px) {


    .table-responsive:has(#examplee) table {
      display: block !important;
      overflow-x: auto !important;
    }
  }
  @media (max-width:822px) {
    .dt-buttons {
      width: 100%;
    }
  }
  @media (max-width:480px) {
    .panel {
          padding-bottom: 0px !important;
      }
      .panel-body {
      /* margin-top: 220px !important; */
      margin-top: 0px !important;
    }
  }

  div#example_paginate, #examplev_paginate, div#examplee_paginate, div#exampleo_paginate {
    margin-top: 7px;
}




.table-responsive {
    min-height: auto !important;
    overflow:unset !important;
}
.dataTables_paginate {
    width: 25%;
    margin-top: 5px !important;
}
.dataTables_info {
    position: absolute;
    left: 31%;
}
.dataTables_length, .dataTables_info {
    width: 23% !important;
}

</style>
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>
<div class="main">
  <!-- Content Header (Page header) -->
  <section class="content-header">
        <h1>List of Bank / Vendor / Employer / Other  -- Contacts Information</h1>
  </section>
  <!-- Main content -->
   <div class="panel-body">
  <section class="content">
    <div class="panel">
      <div class="panel-body">


        <?php if (count($in_active_bank) > 0) { ?>
          <div class="alert alert-danger " role="=">
            <ul>
              <?php foreach ($in_active_bank as $a) {
                $client_data = DB::table('commonregisters')->select('filename', 'company_name')->where('id', $a->client_id)->first();
              ?>
                <li><b>{{$a->bankname}}</b> add by <b><?php if (isset($client_data)) { ?>{{$client_data->company_name}} <? } ?> Company </b> Please approved. </li>
              <? } ?>
            </ul>
          </div>
        <? } ?>
        <div class="" >

          <div class="">
                  
         <script>
              var data = '{{ request('tab', 'tab1primary') }}';
              
              $(document).ready(function(){
                  activaTab(data);
              });

              function activaTab(tab){
                  $('.nav-tabs a[href="#' + tab + '"]').tab('show');
              }
          </script>
             @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
            <div class="with-nav-tabs panel-primary">
              <div class="panel-heading">
                <ul class="nav nav-tabs m-nav" id="myTab">
                    <li <?php if(!isset($_REQUEST['action'])){ ?>class="active"<?php } ?>><a href="#tab1primary" data-toggle="tab" onclick="get_tab_value('basic_info_tab');"  >Bank </a></li>

                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Vendor_tab' ) { ?> class="active"
                        <?php }else{?>class="" <?}?> ><a href="#tab4primary" data-toggle="tab">Vendor </a></li>
                                        
                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Employer_tab' ) { ?>class="active"
                        <?php }else{?>class="" <?}?>><a href="#tab3primary" data-toggle="tab" onclick="get_tab_value('service_tab');"> Employer </a></li>
                                                        

                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Other_tab' ) { ?>class="active"
                                      <?php }else{?>class=""
                                                        <?}?>><a href="#tab6primary" data-toggle="tab" onclick="get_tab_value('security_tab');">Other Contacts</a></li>
                </ul>
              </div>
            </div>

            <div class="tab-pane fade <?php if(!isset($_REQUEST['action'])){ ?>in active<?php } ?>" id="tab1primary">             
             
              
              <div class="col-xs-12">
                <div class="add-btns" style="right: 7px;">
                  <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empbank.create')}}">Add Bank</a>
                </div>
                <div class="table-responsive" >
                  <table class="table table-hover table-bordered" id="example">
                    <thead>
                      <tr>
                        <th style="width: 39.9219px;">No</th>
                       <!-- <th style="width:10%">Type</th>-->
                        <th style="width: 176.797px;"> Name</th>
                        <th style="width: 392.953px;">Contact Person Name</th>
                        <!-- <th style="width:200px;">Email</th> -->
                        <th style="width: 373.344px;"> Type of Business </th>
                        <th style="width: 112.188px;">Telephone</th>
                        <th style="text-align: center;width: 85.203px;" class="noExport">Action</th>
                      </tr>
                    </thead>
                    <tbody>


                      <?php if (count($bankdata) > 0) {
                        $i = 1;
                        foreach ($bankdata as $bank) {
                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $bank->id)->where('contact_type', '=', 'Bank')->where('is_primary', '=', 1)->first();
                      ?>
                          <tr>
                            <td class="text-center" style="text-align:center;"><?php echo $i; ?></td>
                            <!--<td> <a class="text-center" href="{{route('bank.edit',$bank->id)}}">Bank</a></td>-->
                            <td><a class="btn-action" style="color:#3287B2" href="{{route('empbank.edit',$bank->id)}}">{{ucfirst($bank->bankname)}}
                               </a></td>
                               <td><?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></a></td>
                            <!-- <td> <?php if (isset($bank)) {
                                    echo $bank->business_type;
                                  } ?></td> -->
                            <td class="text-center"> <?php if (isset($bank)) {
                                    echo $bank->business_type;
                                  } ?>
                            </td>
                            <td  class="text-center" style="text-align:center;">{{$bank->contactnumber}}</td>
                            <td class="" style="display: flex; justify-content: center; margin-bottom: 10px;">
                              <a class="btn-action btn-view-edit" href="{{route('empbank.edit', $bank->id)}}"><i class="fa fa-edit"></i></a>
                              <form action="{{ route('empbank.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                              </form>
                              <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bank->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i>
                              </a>
                            </td>
                          </tr>
                      <? $i++;
                        }
                      } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Vendor_tab') { ?>in active<?php } ?> newcheckbox" id="tab4primary">
              <div class="col-md-12">
              <div class="add-btns" style="right: 7px;">
                    <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empvendor.create')}}" >Add Vendor</a>
                  </div>
                  <div class="table-responsive" style="">
                    <table class="table table-hover table-bordered" id="examplev">
                      <thead>
                        <tr>
                          <th style="width: 20px;">No</th>
                          <!--<th style="width:60px;">Type</th>-->
                          <th style="width: 122px;"> Name</th>
                          <th style="width: 140px;">Contact Person Name</th>
                          <th style="width: 150px;"> Type of Business</th>
                          <th style="width: 70px;">Telephone</th>
                          <th style="text-align: center;min-width: 60px;width: 80px;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php
                        $j = 1;
                        if (count($employee) > 0) {
                          foreach ($employee as $employ) {

                            $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $employ->id)->where('contact_type', 'Vendor')->where('is_primary', '=', 1)->first();

                        ?>
                            <?php $str1 = $employ->business_catagory_name;
                            $splittedstring1 = explode(",", $str1);
                            ?>

                            <tr>
                              <td style="text-align:center;" style="width: 6%"><?php echo $j; ?></td>
                              <td><a href="{{route('empvendor.edit',$employ->id)}}">{{
                                    ($employ->business_name) ?? ($employ->firstName_1.' ' . $employ->middleName_1 .' ' . $employ->lastName_1)
                                  }}</a></td>
                              <td> <?php if (isset($contact_info)) {
                                          $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                          echo $fullname;
                                        } ?></td>
                              <td  >
                                <?php
                                $entity = DB::table('employees')->where('id', $employ->id)->where('type', 'Vendor')->value('entity');
                                echo $entity;
                                ?>
                              </td>
                              <td  style="text-align:center;">{{ $employ->telephone1}}</td>
                              <td style="text-align:center;">

                                @php
                                $vendorEditURL = route('empvendor.edit', $employ->id);
                                $employerEditURL = route('employeremp.edit', $employ->id) . '?prevPage=empresidentialLendor'; // URL('employee/employeremp/edit?id='.$employ->id.'&prevPage=empresidentialLendor');

                                $vendorDeleteURL = route('empvendor.destroy',$employ->id);
                                $employerDeleteURL = route('employeremp.destroy',$employ->id); //URL('employee/employeremp/destroy?id='.$employ->id.'&prevPage=empresidentialLendor');

                                $editURL = $employ->type == 'Employer' ? $employerEditURL : $vendorEditURL;
                                $deleteURL = $employ->type == 'Employer' ? $employerDeleteURL : $vendorDeleteURL;
                                @endphp

                                @if($employ->newemp==1)<a class="" href="{{$editURL}}"><img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" width="50px"></a>@endif

                                <a class="btn-action btn-view-edit" style="" href="{{$editURL}}"><i class="fa fa-edit"></i></a>

                                <form action="{{$deleteURL}}" method="post" style="display:none" id="delete-id-{{$employ->id}}">

                                  {{csrf_field()}} {{method_field('DELETE')}}

                                </form>

                                <?php

                                $coam_lic_count = DB::table('client_to_license')->where('vendor_id', '=', $employ->id)->count();

                                ?>

                                <?php if ($coam_lic_count != 1) { ?>

                                  <a class="btn-action btn-delete" href="#" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}"><i class="fa fa-trash"></i></a>

                                <? } ?>

                              </td>
                            </tr>
                        <? $j++;
                          }
                        } ?>

                      </tbody>
                    </table>
                </div>
              </div>
            </div>          
            <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Employer_tab') { ?>in active<?php } ?> newcheckbox" id="tab3primary">
              <div class="col-md-12">
                  <div class="add-btns" style="right: 7px;">
                    <a class="btn btn-primary exampleModal_industry add-industry" href="{{URL('employee/employeremp/create?prevPage=empresidentialLendor')}}" >Add Employer</a>
                  </div>
                <div class="table-responsive">
                  <table class="table table-hover table-bordered" id="examplee">
                    <thead>
                      <tr>
                        <th style="width:6%;">No</th>
                        <!--<th style="width:10%">Type</th>-->
                        <th style="width:102px;"> Name</th>
                        <th>Contact Person Name</th>
                        <!-- <th width="11%">Email</th> -->
                        <th width="8%"> Type of Business</th>
                        <th width="10%">Telephone</th>
                        <th style="text-align:center; width: 55px !important;" class="noExport">Action</th>
                      </tr>
                    </thead>
                    <tbody>

                    <?php
                      $k = 1;
                      if (count($employeee) > 0) {
                        foreach ($employeee as $employ) {

                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $employ->id)->where('contact_type', 'Employer')->where('is_primary', '=', 1)->first();

                      ?>
                          <?php $str1 = $employ->business_catagory_name;
                          $splittedstring1 = explode(",", $str1);
                          ?>

                          <tr>
                            <td class="text-center" style="width: 6%"><?php echo $k; ?></td>
                           <!-- <td> <a class="text-center" href="{{route('employer.edit',$employ->id)}}">{{ $employ->type }}</a></td>-->
                            <td> <a class="text-center" href="{{route('employeremp.edit',$employ->id)}}">{{
                                  ($employ->business_name) ?? ($employ->firstName_1.' ' . $employ->middleName_1 .' ' . $employ->lastName_1)
                                }}</td>
                            <td> <?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></td>
                            <!-- <td>{{ $employ->email}}</td> -->
                            
                            <td>
                              <?php
                              $entity = DB::table('employees')->where('id', $employ->id)->where('type', 'Vendor')->value('entity');
                              echo $entity;
                              ?>
                              <!-- {{ $employ->entity}} -->
                            </td>
                            <td  class="text-center">{{ $employ->telephone1}}</td>
                            <td style="text-align:center; width:90px;">

                              @php
                              $vendorEditURL = route('empvendor.edit', $employ->id);
                              $employerEditURL = route('employeremp.edit', $employ->id) . '?prevPage=empresidentialLendor'; // URL('emplployee/employeremp/edit?id='.$employ->id.'&prevPage=empresidentialLendor');

                              $vendorDeleteURL = route('empvendor.destroy',$employ->id);
                              $employerDeleteURL = route('employeremp.destroy',$employ->id); //URL('emplployee/employeremp/destroy?id='.$employ->id.'&prevPage=empresidentialLendor');

                              $editURL = $employ->type == 'Employer' ? $employerEditURL : $vendorEditURL;
                              $deleteURL = $employ->type == 'Employer' ? $employerDeleteURL : $vendorDeleteURL;
                              @endphp

                              @if($employ->newemp==1)<a class="" href="{{$editURL}}"><img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" width="50px"></a>@endif
                             
                                <a class="btn-action btn-view-edit" style="" href="{{$editURL}}"><i class="fa fa-edit"></i></a>
                             
                              <form action="{{$deleteURL}}" method="post" style="display:none" id="delete-id-{{$employ->id}}">

                                {{csrf_field()}} {{method_field('DELETE')}}

                              </form>

                              <?php

                              $coam_lic_count = DB::table('client_to_license')->where('vendor_id', '=', $employ->id)->count();



                              ?>

                              <?php if ($coam_lic_count != 1) { ?>
                             
                                <a class="btn-action btn-delete" href="#" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                              {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}"><i class="fa fa-trash"></i></a>
                            
                              <? } ?>

                            </td>
                          </tr>
                      <? $k++;
                        }
                      } ?>

                    </tbody>
                  </table>
                </div>
              </div>
            
            </div>


            <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Other_tab') { ?>in active<?php } ?> newcheckbox" id="tab6primary">
              <div class="col-md-12">
              <div class="add-btns" style="right: 7px;">
                  <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empresidentialLendor.create')}}" >Add Other Contact</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="exampleo">
                      <thead>
                        <tr>
                          <th >No</th>
                          <!-- <th style="width: 150px;">Type</th> -->
                          <!-- <th style="width:102px;"> Company Name</th> -->
                          <th > Business Name (Legal Name)</th>
                          <th>Contact Person Name</th>
                          <!-- <th width="11%">Email</th> -->
                          <th >Type of Business </th>
                          <th >Telephone</th>
                          <th class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php if (count($admin_lender) > 0) {
                          $h = count($bankdata) + count($employee);
                          $m = 1;
                          foreach ($admin_lender as $key) {

                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $key->id)->where('contact_type', '=', 'Other')->where('is_primary', '=', 1)->first();
                        ?>
                            <tr>
                            <td class="text-center"  style="text-align:center;"><?php echo $m; ?></td>
                              <td> <a class="text-center" href="{{route('empresidentialLendor.edit',$key->id)}}"><?php echo $key->name; ?>&nbsp;<?php echo $key->lname; ?></td>
                              <td><?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></a></td>
                              <!-- <td class="text-left"><?php echo $key->email; ?></td> -->
                              <td class="text-left"><?php echo $key->lendertype; ?></td>
                              <td  class="text-center"  style="text-align:center;"><?php echo $key->business_no; ?></td>
                              <td style="display: flex; justify-content: center; margin-bottom: 10px;"> 
                                <a class="btn-action btn-view-edit" style="" href="{{route('empresidentialLendor.edit',$key->id)}}"><i class="fa fa-edit"></i></a>
                              <?php 
                                $checkdelete=0;
                                if($key->lendor_type =='20'){
                                 $checkdelete = 1; 
                                }
                                if($key->lendor_type =='19'){
                                 $checkdelete = 1; 
                                }
                                ?>
                              
                              <a class="btn-action btn-delete" style="" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                            
                              {event.preventDefault();document.getElementById('delete-id-{{$key->id}}').submit();} else{event.preventDefault();}" href="{{route('empresidentialLendor.destroy',$key->id)}}"><i class="fa fa-trash"></i></a>

                                <form action="{{ route('empresidentialLendor.destroy',$key->id) }}" method="post" style="display:none ; " id="delete-id-{{$key->id}}">

                                  {{csrf_field()}} {{method_field('DELETE')}}

                                </form>
                                
                              </td>
                            </tr>
                            <?
                            $m++;
                              }
                            } ?>
                      </tbody>
                    </table>
                    <!-- <div id="customPagination" >
                      <label style="float: left;" for="exampl">Page: </label>
                      <input type="number" id="exampl" min="1" value="1" style="width:50px;">
                      <button id="other">Go</button>
                    </div> -->
                </div>
              </div>
            </div>
          </div>
          @else
         
           <div class="with-nav-tabs panel-primary">
              <div class="panel-heading">
                <ul class="nav nav-tabs m-nav" id="myTab">
                    <li <?php if(!isset($_REQUEST['action'])){ ?>class="active"<?php } ?>><a href="#tab1primary" data-toggle="tab" onclick="get_tab_value('basic_info_tab');"  >Bank </a></li>

                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Vendor_tab' ) { ?> class="active"
                        <?php }else{?>class="" <?}?> ><a href="#tab4primary" data-toggle="tab">Vendor </a></li>
                                        
                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Employer_tab' ) { ?>class="active"
                        <?php }else{?>class="" <?}?>><a href="#tab3primary" data-toggle="tab" onclick="get_tab_value('service_tab');"> Employer </a></li>
                                                        

                    <li <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2']=='Other_tab' ) { ?>class="active"
                                      <?php }else{?>class=""
                                                        <?}?>><a href="#tab6primary" data-toggle="tab" onclick="get_tab_value('security_tab');">Other Contacts</a></li>
                </ul>
              </div>
            </div>

            <div class="tab-pane fade <?php if(!isset($_REQUEST['action'])){ ?>in active<?php } ?>" id="tab1primary">             
             
              
              <div class="col-xs-12">
                <div class="add-btns" style="right: 7px;">
                @if($emp->emp_add_bank_rights == '1')
                  <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empbank.create')}}">Add Bank</a>
                @else 
                 <a class="btn btn-primary exampleModal_industry add-industry" href="#" data-toggle="modal" data-target="#UserrightsModal" >Add Bank</a>
                @endif
                </div>
                <div class="table-responsive" >
                  <table class="table table-hover table-bordered" id="example">
                    <thead>
                      <tr>
                        <th style="width: 39.9219px;">No</th>
                       <!-- <th style="width:10%">Type</th>-->
                        <th style="width: 176.797px;"> Name</th>
                        <th style="width: 392.953px;">Contact Person Name</th>
                        <!-- <th style="width:200px;">Email</th> -->
                        <th style="width: 373.344px;"> Type of Business </th>
                        <th style="width: 112.188px;">Telephone</th>
                        <th style="text-align: center;width: 85.203px;" class="noExport">Action</th>
                      </tr>
                    </thead>
                    <tbody>


                      <?php if (count($bankdata) > 0) {
                        $i = 1;
                        foreach ($bankdata as $bank) {
                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $bank->id)->where('contact_type', '=', 'Bank')->where('is_primary', '=', 1)->first();
                      ?>
                          <tr>
                            <td class="text-center" style="text-align:center;"><?php echo $i; ?></td>
                            <!--<td> <a class="text-center" href="{{route('bank.edit',$bank->id)}}">Bank</a></td>-->
                            <td><a class="btn-action" style="color:#3287B2" href="{{route('empbank.edit',$bank->id)}}">{{ucfirst($bank->bankname)}}
                               </a></td>
                               <td><?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></a></td>
                            <!-- <td> <?php if (isset($bank)) {
                                    echo $bank->business_type;
                                  } ?></td> -->
                            <td class="text-center"> <?php if (isset($bank)) {
                                    echo $bank->business_type;
                                  } ?>
                            </td>
                            <td  class="text-center" style="text-align:center;">{{$bank->contactnumber}}</td>
                            <td class="" style="display: flex; justify-content: center; margin-bottom: 10px;">
                            @if($emp->emp_edit_vendor_rights == '1')
                              <a class="btn-action btn-view-edit" href="{{route('empbank.edit', $bank->id)}}"><i class="fa fa-edit"></i></a>
                            @else 
                            <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                            @endif
                             @if($emp->emp_delete_bank_rights == '1')
                              <form action="{{ route('empbank.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                              </form>
                              <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bank->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i>
                              </a>
                              @else
                              <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i>
                              </a>
                              @endif 
                            </td>
                          </tr>
                      <? $i++;
                        }
                      } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="tab-pane fade <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Vendor_tab') { ?>in active<?php } ?> newcheckbox" id="tab4primary">
              <div class="col-md-12">
              <div class="add-btns" style="right: 7px;">
                   @if($emp->emp_add_vendor_rights == '1')
                    <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empvendor.create')}}" >Add Vendor</a>
                  @else
                     <a class="btn btn-primary exampleModal_industry add-industry" href="#" data-toggle="modal" data-target="#UserrightsModal" >Add Vendor</a>
                  @endif
                  </div>
                  <div class="table-responsive" style="">
                    <table class="table table-hover table-bordered" id="examplev">
                      <thead>
                        <tr>
                          <th style="width: 20px;">No</th>
                          <!--<th style="width:60px;">Type</th>-->
                          <th style="width: 122px;"> Name</th>
                          <th style="width: 140px;">Contact Person Name</th>
                          <th style="width: 150px;"> Type of Business</th>
                          <th style="width: 70px;">Telephone</th>
                          <th style="text-align: center;min-width: 60px;width: 80px;" class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php
                        $j = 1;
                        if (count($employee) > 0) {
                          foreach ($employee as $employ) {

                            $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $employ->id)->where('contact_type', 'Vendor')->where('is_primary', '=', 1)->first();

                        ?>
                            <?php $str1 = $employ->business_catagory_name;
                            $splittedstring1 = explode(",", $str1);
                            ?>

                            <tr>
                              <td style="text-align:center;" style="width: 6%"><?php echo $j; ?></td>
                              <td><a href="{{route('empvendor.edit',$employ->id)}}">{{
                                    ($employ->business_name) ?? ($employ->firstName_1.' ' . $employ->middleName_1 .' ' . $employ->lastName_1)
                                  }}</a></td>
                              <td> <?php if (isset($contact_info)) {
                                          $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                          echo $fullname;
                                        } ?></td>
                              <td  >
                                <?php
                                $entity = DB::table('employees')->where('id', $employ->id)->where('type', 'Vendor')->value('entity');
                                echo $entity;
                                ?>
                              </td>
                              <td  style="text-align:center;">{{ $employ->telephone1}}</td>
                              <td style="text-align:center;">

                                @php
                                $vendorEditURL = route('empvendor.edit', $employ->id);
                                $employerEditURL = route('employeremp.edit', $employ->id) . '?prevPage=empresidentialLendor'; // URL('employee/employeremp/edit?id='.$employ->id.'&prevPage=empresidentialLendor');

                                $vendorDeleteURL = route('empvendor.destroy',$employ->id);
                                $employerDeleteURL = route('employeremp.destroy',$employ->id); //URL('employee/employeremp/destroy?id='.$employ->id.'&prevPage=empresidentialLendor');

                                $editURL = $employ->type == 'Employer' ? $employerEditURL : $vendorEditURL;
                                $deleteURL = $employ->type == 'Employer' ? $employerDeleteURL : $vendorDeleteURL;
                                @endphp

                                @if($employ->newemp==1)<a class="" href="{{$editURL}}"><img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" width="50px"></a>@endif
                                @if($emp->emp_edit_vendor_rights == '1')
                                <a class="btn-action btn-view-edit" style="" href="{{$editURL}}"><i class="fa fa-edit"></i></a>
                                @else
                                 <a class="btn-action btn-view-edit" style="" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                @endif
                                <form action="{{$deleteURL}}" method="post" style="display:none" id="delete-id-{{$employ->id}}">

                                  {{csrf_field()}} {{method_field('DELETE')}}

                                </form>

                                <?php

                                $coam_lic_count = DB::table('client_to_license')->where('vendor_id', '=', $employ->id)->count();

                                ?>

                                <?php if ($coam_lic_count != 1) { ?>
                                  @if($emp->emp_delete_vendor_rights == '1')
                                  <a class="btn-action btn-delete" href="#" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}"><i class="fa fa-trash"></i></a>
                                  @else
                                   <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                                  @endif
                                <? } ?>

                              </td>
                            </tr>
                        <? $j++;
                          }
                        } ?>

                      </tbody>
                    </table>
                </div>
              </div>
            </div>          
            <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Employer_tab') { ?>in active<?php } ?> newcheckbox" id="tab3primary">
              <div class="col-md-12">
                  <div class="add-btns" style="right: 7px;">
                  @if($emp->emp_add_employer_rights == '1')
                    <a class="btn btn-primary exampleModal_industry add-industry" href="{{URL('employee/employeremp/create?prevPage=empresidentialLendor')}}" >Add Employer</a>
                  @else 
                  <a class="btn btn-primary exampleModal_industry add-industry" href="#" data-toggle="modal" data-target="#UserrightsModal" >Add Employer</a>
                  @endif
                  </div>
                <div class="table-responsive">
                  <table class="table table-hover table-bordered" id="examplee">
                    <thead>
                      <tr>
                        <th style="width:6%;">No</th>
                        <!--<th style="width:10%">Type</th>-->
                        <th style="width:102px;"> Name</th>
                        <th>Contact Person Name</th>
                        <!-- <th width="11%">Email</th> -->
                        <th width="8%"> Type of Business</th>
                        <th width="10%">Telephone</th>
                        <th style="text-align:center; width: 55px !important;" class="noExport">Action</th>
                      </tr>
                    </thead>
                    <tbody>

                    <?php
                      $k = 1;
                      if (count($employeee) > 0) {
                        foreach ($employeee as $employ) {

                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $employ->id)->where('contact_type', 'Employer')->where('is_primary', '=', 1)->first();

                      ?>
                          <?php $str1 = $employ->business_catagory_name;
                          $splittedstring1 = explode(",", $str1);
                          ?>

                          <tr>
                            <td class="text-center" style="width: 6%"><?php echo $k; ?></td>
                           <!-- <td> <a class="text-center" href="{{route('employer.edit',$employ->id)}}">{{ $employ->type }}</a></td>-->
                            <td> <a class="text-center" href="{{route('employeremp.edit',$employ->id)}}">{{
                                  ($employ->business_name) ?? ($employ->firstName_1.' ' . $employ->middleName_1 .' ' . $employ->lastName_1)
                                }}</td>
                            <td> <?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></td>
                            <!-- <td>{{ $employ->email}}</td> -->
                            
                            <td>
                              <?php
                              $entity = DB::table('employees')->where('id', $employ->id)->where('type', 'Vendor')->value('entity');
                              echo $entity;
                              ?>
                              <!-- {{ $employ->entity}} -->
                            </td>
                            <td  class="text-center">{{ $employ->telephone1}}</td>
                            <td style="text-align:center; width:90px;">

                              @php
                              $vendorEditURL = route('empvendor.edit', $employ->id);
                              $employerEditURL = route('employeremp.edit', $employ->id) . '?prevPage=empresidentialLendor'; // URL('emplployee/employeremp/edit?id='.$employ->id.'&prevPage=empresidentialLendor');

                              $vendorDeleteURL = route('empvendor.destroy',$employ->id);
                              $employerDeleteURL = route('employeremp.destroy',$employ->id); //URL('emplployee/employeremp/destroy?id='.$employ->id.'&prevPage=empresidentialLendor');

                              $editURL = $employ->type == 'Employer' ? $employerEditURL : $vendorEditURL;
                              $deleteURL = $employ->type == 'Employer' ? $employerDeleteURL : $vendorDeleteURL;
                              @endphp

                              @if($employ->newemp==1)<a class="" href="{{$editURL}}"><img src="{{s3_public_url('dashboard/images/newimage.gif')}}" alt="" width="50px"></a>@endif
                             @if($emp->emp_edit_employer_rights == '1')
                              <a class="btn-action btn-view-edit" style="" href="{{$editURL}}"><i class="fa fa-edit"></i></a>
                            @else
                             <a class="btn-action btn-view-edit" style="" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                            @endif
                              <form action="{{$deleteURL}}" method="post" style="display:none" id="delete-id-{{$employ->id}}">

                                {{csrf_field()}} {{method_field('DELETE')}}

                              </form>

                              <?php

                              $coam_lic_count = DB::table('client_to_license')->where('vendor_id', '=', $employ->id)->count();



                              ?>

                              <?php if ($coam_lic_count != 1) { ?>
                               @if($emp->emp_delete_employer_rights == '1')
                                <a class="btn-action btn-delete" href="#" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                              {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}"><i class="fa fa-trash"></i></a>
                                @else
                                 <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                                @endif
                              <? } ?>

                            </td>
                          </tr>
                      <? $k++;
                        }
                      } ?>

                    </tbody>
                  </table>
                </div>
              </div>
            
            </div>


            <div class="tab-pane <?php if(isset($_REQUEST['action2']) && $_REQUEST['action2'] == 'Other_tab') { ?>in active<?php } ?> newcheckbox" id="tab6primary">
              <div class="col-md-12">
              <div class="add-btns" style="right: 7px;">
              @if($emp->emp_add_other_rights == '1')
                  <a class="btn btn-primary exampleModal_industry add-industry" href="{{route('empresidentialLendor.create')}}" >Add Other Contact</a>
                  @else
                  <a class="btn btn-primary exampleModal_industry add-industry" href="#" data-toggle="modal" data-target="#UserrightsModal" >Add Other Contact</a>
                  @endif
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="exampleo">
                      <thead>
                        <tr>
                          <th >No</th>
                          <!-- <th style="width: 150px;">Type</th> -->
                          <!-- <th style="width:102px;"> Company Name</th> -->
                          <th > Business Name (Legal Name)</th>
                          <th>Contact Person Name</th>
                          <!-- <th width="11%">Email</th> -->
                          <th >Type of Business </th>
                          <th >Telephone</th>
                          <th class="noExport">Action</th>
                        </tr>
                      </thead>
                      <tbody>

                      <?php if (count($admin_lender) > 0) {
                          $h = count($bankdata) + count($employee);
                          $m = 1;
                          foreach ($admin_lender as $key) {

                          $contact_info = DB::table('bank_lender_contact_userinfos')->where('b_v_o_id', '=', $key->id)->where('contact_type', '=', 'Other')->where('is_primary', '=', 1)->first();
                        ?>
                            <tr>
                            <td class="text-center"  style="text-align:center;"><?php echo $m; ?></td>
                              <td> <a class="text-center" href="{{route('empresidentialLendor.edit',$key->id)}}"><?php echo $key->name; ?>&nbsp;<?php echo $key->lname; ?></td>
                              <td><?php if (isset($contact_info)) {
                                    $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                                    echo $fullname;
                                  } ?></a></td>
                              <!-- <td class="text-left"><?php echo $key->email; ?></td> -->
                              <td class="text-left"><?php echo $key->lendertype; ?></td>
                              <td  class="text-center"  style="text-align:center;"><?php echo $key->business_no; ?></td>
                              <td style="display: flex; justify-content: center; margin-bottom: 10px;"> 
                               @if($emp->emp_edit_other_rights == '1')
                                <a class="btn-action btn-view-edit" style="" href="{{route('empresidentialLendor.edit',$key->id)}}"><i class="fa fa-edit"></i></a>
                                @else
                                <a class="btn-action btn-view-edit" style="" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                                @endif
                              <?php 
                                $checkdelete=0;
                                if($key->lendor_type =='20'){
                                 $checkdelete = 1; 
                                }
                                if($key->lendor_type =='19'){
                                 $checkdelete = 1; 
                                }
                                ?>
                              @if($emp->emp_delete_other_rights == '1')
                              <a class="btn-action btn-delete" style="" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                            
                              {event.preventDefault();document.getElementById('delete-id-{{$key->id}}').submit();} else{event.preventDefault();}" href="{{route('empresidentialLendor.destroy',$key->id)}}"><i class="fa fa-trash"></i></a>
                                @else
                                <a class="btn-action btn-delete" style="" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                                @endif

                                <form action="{{ route('empresidentialLendor.destroy',$key->id) }}" method="post" style="display:none ; " id="delete-id-{{$key->id}}">

                                  {{csrf_field()}} {{method_field('DELETE')}}

                                </form>
                                
                              </td>
                            </tr>
                            <?
                            $m++;
                              }
                            } ?>
                      </tbody>
                    </table>
                    <!-- <div id="customPagination" >
                      <label style="float: left;" for="exampl">Page: </label>
                      <input type="number" id="exampl" min="1" value="1" style="width:50px;">
                      <button id="other">Go</button>
                    </div> -->
                </div>
              </div>
            </div>
          </div>
        
          @endif
            
        </div>
      </div>
    </div>
  </section>
  </div>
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
  <style>
    .content-wrapper {
      height: 100%;
    }
  </style>

  <script>
   $(document).ready(function() {
    var table = $('#example').DataTable( {
        dom: 'Bfrtlip',
    "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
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

    } );

} );
  </script>
    
  <script>
    $(document).ready(function() {
    var table = $('#exampleo').DataTable( {
        dom: 'Bfrtlip',
    "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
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

    } );

} );
  </script>
  <script>
       $(document).ready(function() {
    var table = $('#examplee').DataTable( {
        dom: 'Bfrtlip',
    "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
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

    } );

} );
  </script>
<script>
    $(document).ready(function() {
    var table = $('#examplev').DataTable( {
        dom: 'Bfrtlip',
    "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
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

    } );

} );
  </script>

  @endsection()