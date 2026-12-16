@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>

  .help-block strong {

            color: #bd2626;

        }



        .help-block {

            color: #bd2626;

        }



        .nav-tabs.nav-justified>li {

            display: inline-block;

            width: 20%;

        }

        .nav-justified{

            display: flex;

            justify-content: space-between;

            flex-wrap: wrap;

        }

        .form-tab label{

            padding: 0px 0px !important;

        }

        .input-symbol-percent {

            position: relative;

        }

        .input-symbol-percent input {

            padding-left:15px !important;

        }

        .input-symbol-percent:after {

            position: absolute;

            top: 3px;

            content:"$";

            left: 5px;

            font-size: 19px;

        }

        .pull-right-add {

          left: 60% !important;

    width: 20%;

    position:absolute;

        }

        .dt-button img {

    width: 20px !important;

}

.dt-buttons {

    float: right;

    margin-bottom: 20px;

    text-align: right;

    z-index:1111;

}

.panel .panel-body-form {

    padding: 10px!important;

}

.buttons-copy {

    display: none;

}

div.dataTables_wrapper div.dataTables_filter

{

  text-align:left;

}

.btn1 {

    display: inline-block;

    padding: 6px 12px;

    margin-bottom: 0;

    font-size: 14px;

    font-weight: 400;

    line-height: 1.42857143;

    text-align: center;

    white-space: nowrap;

    vertical-align: middle;

    -ms-touch-action: manipulation;

    touch-action: manipulation;

    cursor: pointer;

    -webkit-user-select: none;

    -moz-user-select: none;

    -ms-user-select: none;

    user-select: none;

    background-image: none;

    border: 1px solid transparent;

    border-radius: 4px;

}

.btn-danger {

    color: #fff;

    background-color: #dd4b39 !important;

    border-color: #d73925 !important;

    border-radius: 4px !important;

}

.btnDone {

  width: 100%;

  font-weight: bold;

  text-align: center;

  color: black;

  background-color: #3ffc00 !important;

  border:1px solid #3ffc00 !important;

}

.btn-primary {

    padding: 5px 12px!important;

    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);

    border: 1px solid #e2a616 ;

    color: #000!important;

    font-weight: bold;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}


#sampleTable4_filter {

  display:none;

}

 /* ====== */

 .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
  table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

  .panel-heading > h3 {margin: 0;color: #fff;font-weight: 500;font-size: 27px;text-align: center;}
  
  
  .add-btns {position: absolute;right: 170px;top: 0;}
  .table-box {margin-top: -30px;}
  div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;}
  .dt-buttons {position: relative;z-index: 1;margin-bottom: 10px;}
  #sampleTable4 .btn-delete{background: transparent !important;}
  #sampleTable4 .btn-delete i {text-align: center;height: 27px;width: 27px;line-height: 1.4;border-radius: 3px;text-align: center;margin: 0;border: 1px solid #da0206;font-size: 16px;color: #ef1010 !important; display: inline-flex;justify-content: center;align-items: center;}
  #sampleTable4 .btn-view-edit i {text-align: center;height: 27px;width: 27px;line-height: 1.4;border-radius: 3px;text-align: center;margin: 0;border: 1px solid #1a54c7;font-size: 16px;color: #1a54c7 !important; display: inline-flex;justify-content: center;align-items: center;}

  @media (max-width: 1130px) {
    .table-responsive{overflow-x: hidden;}
    .table-responsive .table{display: block;overflow-x: auto;}
  }

  @media (max-width:1024px) {
    .add-btns {position: unset;float: right;margin-right: 15px;}
    .table-box {margin-top: 10px;}
  }

  @media (max-width: 600px) {
    .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}
    .add-btns > a{display: inline-block; max-width: 150px ;}
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: calc(50% - 30px);}
  }

  @media (max-width: 450px) {
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: 100%;padding-left: 15px !important;padding-right: 15px !important;}
    .add-btns > a {margin-right: 15px !important;}
    .col-lg-2.col-md-3.col-xs-3.cs3 > table{margin: 0 !important;}
  }
  
  
  .table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}

  </style>

      <?php
          $segments = request()->segments();
          $employeeID = Auth::user()->id;
          $emp=DB::table('employees')->where('id',$employeeID)->first();
      ?>

    <div class="main">

    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

    <section class="content-header">
        <h1> Message Out Logsheet</h1>
      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

          <!-- <div class="panel-heading">

              <h3 class="panel-title">Message Out Logsheet</h3>

            </div> -->

            <div class="panel-body">

              <div class="panel-body-form">

              

                <div class="col-md-12" style="padding: 0px;">

                  

                  <div class="row">

                     @if ( session()->has('success') )

                    <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                    @endif

                    @if ( session()->has('error') )

                    <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif  

                  </div>

                  <div class="row">

                    <div class="col-md-12 top-box" style="position: relative; z-index:1;">

                        <label class="control-label col-sm-1 col-xs-2"  style="width:60px;margin:0;user-select: none; white-space:nowrap;padding-right: 0;">Filter :</label>
                        <div class="col-lg-2 col-md-3 col-xs-4 cs1" style="padding-right: 0;">

                          <select name="choice" id="choice" class="form-control">

                            <option value="">All</option>

                            <option value="New" selected="">New</option>

                            <option value="On Hold">On Hold</option>

                            <option value="Under Progress">Under Progress</option>

                            <option value="Done">Done</option>

                          </select>

                        </div>
                        <div class="col-lg-2 col-md-3  col-xs-3 cs3" >
                          <table style="width: 100%; margin: 0 auto 0 10px;" cellspacing="0" cellpadding="3" >
                            <tbody>
                              <tr id="filter_global">
                                <td align="center"><input type="text" class="global_filter form-control" id="global_filter" placeholder="All Search"></td>
                              </tr>
                              <tr id="filter_col2" data-column="1" style="display:none">
                                <td align="center"><input type="text" class="column_filter form-control" id="col1_filter" placeholder="Type"><button class="search-btn"><i class="fa fa-search"></i></button></td>
                              </tr>
                              <tr id="filter_col3" data-column="2" style="display:none">
                                <td align="center"><input type="text" class="column_filter form-control" id="col2_filter" placeholder="EE / User Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>
                              </tr>
                              <tr id="filter_col4" data-column="3" style="display:none">
                                <td align="center"><input type="text" class="column_filter form-control" id="col3_filter" placeholder="Employee Name"><button class="search-btn"><i class="fa fa-search"></i></button></td>
                              </tr>
                              <tr id="filter_col5" data-column="4" style="display:none">
                                <td align="center"><input type="text" class="column_filter form-control" id="col4_filter" placeholder="Email Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>
                              </tr>
                              <tr id="filter_col6" data-column="5" style="display:none">
                                <td align="center"><input type="text" class="column_filter form-control" id="col5_filter" placeholder="Tel. Number"><button class="search-btn"><i class="fa fa-search"></i></button></td>
                              </tr>
                            </tbody>



                          </table>

                        </div>
                        <div class="add-btns">
                              @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                            <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                          @else
                          @if($emp->emp_add_message_rights == '1' || $emp->add_Message_small == '1')
                            <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                          @else
                            <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                          @endif
                          @endif
                        </div>
                  </div>

                  <div class="clearfix"></div>

                </div>
                
                <div class="col-md-12 table-box" style="padding: 0px;">

                  <div class="table-responsive">

                  	<table class="table table-hover table-bordered" id="sampleTable4">

                    <!-- <div class="col-md-3 pull-right-add" style="z-index:11111;">

                    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                      <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                    @else
                    @if($emp->emp_add_message_rights == '1')
                      <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                    @endif
                    @endif

                    </div> -->

							<thead>

								<tr>

									<th style="text-align:center;">No</th>

									<th style="text-align:center;">Priority</th>

                  <th style="text-align:center;">Date - Day - Time</th>

									<th style="text-align:center;">Message From</th>

									<th style="text-align:center;">Message To</th>

									<th style="text-align:center;">Subject</th>

									<th style="text-align:center;">Status</th>

									<th style="text-align:center; min-width:70px;" class="noExport">Action</th>

								</tr>

							</thead>							

							<tbody>

                <?php 

                $i = 1;

                ?>

                  @foreach($messages as $msg)       

                  <tr>

                    <td style="text-align:center;">{{$i}}</td>  

                    <td style="text-align:center;">{{ucfirst($msg->priority)}}</td>

                    <td style="text-align:center;">{{date('m/d/Y',strtotime($msg->date))}} - {{$msg->day}} - {{$msg->time}}</td>    

                    <td><strong>Employee</strong>: {{Auth::user()->fname}} {{Auth::user()->lname}} </td> 

                    <td><strong>Employee</strong>: {{$msg->fname}} {{$msg->lname}}</td> 

                    

                    <td>{{ucfirst($msg->subject)}}</td>   

                    <td style="text-align:center;">@if($msg->status == 'New')<span style="padding:0 10px;margin:0;" class="btn btn-info"> @elseif($msg->status == 'Under Process') <span style="padding:0 10px;margin:0;" class="btn btn-warning"> @elseif($msg->status == 'On Hold') <span style="padding:0 10px;margin:0;" class="btn1 btn-danger"> @else <span style="padding:0 10px;margin:0;" class="btn btn-success"> @endif {{$msg->status}}</span></td>  
                    <td style="text-align:center;">
                    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                      <a class="btn-action btn-view-edit" href="{{route('messages.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>
                      @else
                      @if($emp->emp_edit_message_rights == '1' || $emp->edit__Message_small == '1')
                      <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                      @else
                       <a class="btn-action btn-view-edit" href="{{route('messages.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>
                      @endif
                      @endif
                            @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                            <form action="{{ route('messages.destroy',$msg->id) }}" method="post" style="display:none" id="delete-id-{{$msg->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
						               <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$msg->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                            @else
                            @if($emp->emp_delete_message_rights == '1' || $emp->delete_Message_small == '1')
                            <form action="{{ route('messages.destroy',$msg->id) }}" method="post" style="display:none" id="delete-id-{{$msg->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$msg->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                            @else
                             <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                            @endif
                            @endif
                          </td>  
                  </tr>

                  <?php

                    $i++;

                  ?>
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

      @else
      
      @if($emp->emp_view_message_rights == '1')
      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

          <div class="panel-heading">

              <h3 class="panel-title">Message Out Logsheet</h3>

            </div>

            <div class="panel-body">

              <div class="panel-body-form">

              

                <div class="col-md-12">

                  

                  <div class="row">

                     @if ( session()->has('success') )

                    <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                    @endif

                    @if ( session()->has('error') )

                    <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif  

                  </div>

                  <div class="row">

                    <div class="col-md-9" style="position:absolute;z-index:11111;">

                      <div class="table-responsive">

                        <label class="control-label col-md-1"  style="width:50px;margin:0;padding:0">Filter :</label>

                        <div class="col-md-3 cs1">

                          <select name="choice" id="choice" class="form-control">

                            <option value="">All</option>

                            <option value="New" selected="">New</option>

                            <option value="On Hold">On Hold</option>

                            <option value="Under Progress">Under Progress</option>

                            <option value="Done">Done</option>

                          </select>

                        </div>

                        <div class="col-md-4 cs3" style="">



                        <table style="width: 100%; margin: 0 auto 0 10px;" cellspacing="0" cellpadding="3" border="0">



                          <tbody>



                            <tr id="filter_global">



                              <td align="center"><input type="text" class="global_filter form-control" id="global_filter" placeholder="All Search"></td>



                            </tr>







                            <tr id="filter_col2" data-column="1" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col1_filter" placeholder="Type"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col3" data-column="2" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col2_filter" placeholder="EE / User Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col4" data-column="3" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col3_filter" placeholder="Employee Name"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col5" data-column="4" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col4_filter" placeholder="Email Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col6" data-column="5" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col5_filter" placeholder="Tel. Number"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                          </tbody>



                        </table>

                      </div>

                    </div>  

                  </div>

                  <div class="clearfix"></div>

                </div>
                
                <div class="col-md-12">

                  <div class="table-responsive">

                  	<table class="table table-hover table-bordered" id="sampleTable4">

                    <div class="col-md-3 pull-right-add" style="z-index:11111;">

                    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                      <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                      @else
                      @if($emp->emp_add_message_rights == '1')
                      <a href="{{url('/employee/messages/create')}}" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary btn-block add_new_emp">Add New Message</a>
                      @endif
                      @endif

                    </div>

							<thead>

								<tr>

									<th style="text-align:center;">No</th>

									<th style="text-align:center;">Priority</th>

                  <th style="text-align:center;">Date - Day - Time</th>

									<th style="text-align:center;">Message From</th>

									<th style="text-align:center;">Message To</th>

									<th style="text-align:center;">Subject</th>

									<th style="text-align:center;">Status</th>

									<th style="text-align:center;" class="noExport">Action</th>

								</tr>

							</thead>							

							<tbody>

                <?php 

                $i = 1;

                ?>

                  @foreach($messages as $msg)       

                  <tr>

                    <td style="text-align:center;">{{$i}}</td>  

                    <td style="text-align:center;">{{ucfirst($msg->priority)}}</td>

                    <td style="text-align:center;">{{date('m/d/Y',strtotime($msg->date))}} - {{$msg->day}} - {{$msg->time}}</td>    

                    <td><strong>Employee</strong>: {{Auth::user()->fname}} {{Auth::user()->lname}} </td> 

                    <td><strong>Employee</strong>: {{$msg->fname}} {{$msg->lname}}</td> 

                    

                    <td>{{ucfirst($msg->subject)}}</td>   

                    <td style="text-align:center;">@if($msg->status == 'New')<span style="padding:0 10px;margin:0;" class="btn btn-info"> @elseif($msg->status == 'Under Process') <span style="padding:0 10px;margin:0;" class="btn btn-warning"> @elseif($msg->status == 'On Hold') <span style="padding:0 10px;margin:0;" class="btn1 btn-danger"> @else <span style="padding:0 10px;margin:0;" class="btn btn-success"> @endif {{$msg->status}}</span></td>  
                    <td style="text-align:center;">
                    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                      <a class="btn-action btn-view-edit" href="{{route('messages.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>
                      @else
                      @if($emp->emp_edit_message_rights == '1')
                      <a class="btn-action btn-view-edit" href="{{route('messages.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>
                      @else
                      <a class="btn-action btn-view-edit"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                      @endif
                      @endif
      
                            <form action="{{ route('messages.destroy',$msg->id) }}" method="post" style="display:none" id="delete-id-{{$msg->id}}">

                            {{csrf_field()}} {{method_field('DELETE')}}

                            </form>
                            @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
						               <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$msg->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                            @else
                            @if($emp->emp_delete_message_rights == '1')
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$msg->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                            @else
                            <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                            @endif
                            @endif
                          </td>  
                  </tr>

                  <?php

                    $i++;

                  ?>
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

      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4,5,6]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,7]

        }

     ],

        "order": [[ 1, 'desc' ]],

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

    var _val = 'New';

    table.columns(6).search(_val).draw();

    $("#choice").on("change",function(){

         var _val = $(this).val();

         table.columns().search('').draw(); 



         if(_val == 'New'){ 

           table.columns(6).search(_val).draw();

         }



         else{

           table.columns(6).search(_val).draw();  

         }

       }) ;



       table.on( 'order.dt search.dt', function () {



        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {







        cell.innerHTML = i + 1;



        table.cell(cell).invalidate('dom'); 



        } );



        } ).draw();



       $('input.global_filter').on( 'keyup click', function () {



        filterGlobal();



        } );

      });

      function filterGlobal () {



$('#sampleTable4').DataTable().search(



  $('#global_filter').val(),

  ).draw();



}

    </script> 

@endsection()