@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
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

.dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
        margin-bottom: 5px;
    }
    .dataTables_length, .dataTables_info {
        width: 27% !important;
        display: inline-block;
    }

    .pagination>li:first-child>a, .pagination>li:first-child>span {
        margin-left: 421px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }

    .main-header {max-height: unset;}

    .table-responsive {width: 100%;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    #example_filter{ max-width: 280px;}

    .add-btns {float: right;padding-right: 15px;margin-bottom: -32px; position: relative; z-index: 1; right: -14px;}
    
    div#example_paginate {width: calc(50% - 160px);}
    #customPagination {float: right;margin-top: -32px;}
    .dt-buttons {
        float: right;
        margin-bottom: 0px;
        margin-right: 99px;
    }
    .dt-buttons img {
        width: 25px;
    }
    .mr-10{margin-right:10px;}
    .pagination > li:first-child > a, .pagination > li:first-child > span {
	    margin-left: 345px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }
   

    @media (max-width:480px) {
        div#example_paginate {width: 100%;}
        #customPagination {margin-top: 0px;}
        .dt-buttons {float: none; text-align: right;}
    }
    @media (max-width:1620px) {
    .pagination > li:first-child > a, .pagination > li:first-child > span {
        margin-left: 0px;
    }
}


@media (max-width:945px) {
    .table-responsive table.table{display: block !important; overflow-x: auto;}
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
    div#example_paginate {
        width: 100%;
    }
}

@media (max-width:600px) {
    .dt-buttons{float: none; text-align: right;}
}
@media (max-width:450px) {
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
}
.pull-right-add {
    position: absolute;
    left: 75%;
    z-index: 9;
    margin-bottom: 2px;
}.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}

</style>
<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>
<div class="main">
@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <!-- Content Header (Page header) -->
    <section class="content-header">
              <h1> Federals<span style="float:right;">View / Edit</span></h1>
      </section>
    <!-- Main content -->
     
    <section class="main-content">

                  <div class="container-fluid">
          
                      <div class="panel">
          
                          <div class="panel-body">
          
                              <div class="panel-body-form">

                             
                         
                        <div class="col-md-12">
                        <div class="row">
                            <div class="add-btns">
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a href="{{route('taxfederal.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 23px;">Add New</a>
                                @else
                            @if($userrights->emp_add_federal_rights=='1')
                            <a href="{{route('taxfederal.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 23px;">Add New</a>
                            @endif
                            @endif
                            </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="example">
                                <!-- @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{route('taxfederal.create')}}">Add New</a>
                            @else
                            @if($userrights->emp_add_federal_rights=='1')
                            <a class="btn btn-primary" href="{{route('taxfederal.create')}}">Add New</a>
                            @endif
                            @endif -->
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Type of Entity</th>
                                            <th>Type Of Tax</th>
                                            <th>Form No</th>
                                            <th>Due Date</th>
                                            <th>Extension Due Date</th>
                                            <th>Manage State Tax</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($price as $bus)

                                        <tr>
                                            <td style="text-align:center;">{{$loop->index + 1}}</td>

                                            <td><a class=" " href="{{route('taxfederal.edit', $bus->id)}}">{{$bus->authority_name}}</a></td>
                                            <td>{{$bus->typeofform}}</td>
                                            <td>{{$bus->formname}}</td>
                                            <td style="text-align:center;">{{$bus->due_date}}</td>
                                            <td style="text-align:center;">{{$bus->extension_due_date}}</td>
                                            <td style="text-align:center;"><a class="" href="{{route('taxfederal.managestatetax', $bus->id)}}">State Tax</a></td>
                                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                <a class="btn-action btn-view-edit" href="{{route('taxfederal.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                                @else
                                                @if($userrights->emp_edit_federal_rights=='1')
                                                <a class="btn-action btn-view-edit" href="{{route('taxfederal.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                                @endif
                                                @endif
                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                <form action="{{ route('taxfederal.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                @else
                                                @if($userrights->emp_delete_federal_rights=='1')
                                                <form action="{{ route('taxfederal.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                @endif
                                                @endif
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
    @else
    @if($userrights->emp_view_federal_rights=='1')
    <section class="content-header">
              <h1> Federals<span style="float:right;">View / Edit</span></h1>
      </section>
    <!-- Main content -->
     
    <section class="content">
        <div class="row">
            <!--<div class="branch">Federal</div>-->
            <div class="col-md-12">
                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif

                <div class="box box-success">
                    <div class="box-header">
                        <!-- <div class="add-btns">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{route('taxfederal.create')}}">Add New</a>
                            @else
                            @if($userrights->emp_add_federal_rights=='1')
                            <a class="btn btn-primary" href="{{route('taxfederal.create')}}">Add New</a>
                            @endif
                            @endif
                        </div> -->
                        <div class="col-md-12">
                            <div class="row">

								<div class="add-btns">
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
									<a href="{{route('empholidays.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 23px;">Add New</a>
                                      @else
                                        @if($userrights->emp_add_federal_rights=='1')
                                        	<a href="{{route('empholidays.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 23px;">Add New</a>
                                        @else
                                        <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary add_new_emp" style="margin-right: 23px;">Add New</a>
                                        @endif
                                    @endif
                                </div>

							</div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="example">
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <div class="col-md-3 pull-right-add add-ref">
                                <a href="{{route('taxfederal.create')}}" class="btn btn-primary btn-block add_new_emp">Add New</a>
                            </div>
                            @else
                            @if($userrights->emp_add_rnd_rights=='1')
                            <div class="col-md-3 pull-right-add add-ref">
                                <a href="{{route('taxfederal.create')}}" class="btn btn-primary btn-block add_new_emp">Add New</a>
                            </div>
                                @endif
                                @endif
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Type of Entity</th>
                                            <th>Type Of Tax</th>
                                            <th>Form No</th>
                                            <th>Due Date</th>
                                            <th>Extension Due Date</th>
                                            <th>Manage State Tax</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($price as $bus)

                                        <tr>
                                            <td style="text-align:center;">{{$loop->index + 1}}</td>

                                            <td><a class=" " href="{{route('taxfederal.edit', $bus->id)}}">{{$bus->authority_name}}</a></td>
                                            <td>{{$bus->typeofform}}</td>
                                            <td>{{$bus->formname}}</td>
                                            <td style="text-align:center;">{{$bus->due_date}}</td>
                                            <td style="text-align:center;">{{$bus->extension_due_date}}</td>
                                            <td style="text-align:center;"><a class="" href="{{route('taxfederal.managestatetax', $bus->id)}}">State Tax</a></td>
                                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                <a class="btn-action btn-view-edit" href="{{route('taxfederal.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                                @else
                                                @if($userrights->emp_edit_federal_rights=='1')
                                                <a class="btn-action btn-view-edit" href="{{route('taxfederal.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                                @else
                                                 <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                                @endif
                                                @endif
                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                <form action="{{ route('taxfederal.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                @else
                                                @if($userrights->emp_delete_federal_rights=='1')
                                                <form action="{{ route('taxfederal.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                @else
                                                 <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a>
                                                
                                                @endif
                                                @endif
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
    @else
      <h3>You have no access. Please ask administrator.</h3>
      @endif  
      @endif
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
    <!--</div>-->


    <script>
           $(document).ready(function() {
            var table = $('#example').DataTable({
                dom: 'Bfrtlip', 
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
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