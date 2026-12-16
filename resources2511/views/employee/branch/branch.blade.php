@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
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

.dataTables_length, .dataTables_info {
    width: 26% !important;
    display: inline-block;
}

.dt-buttons{
    text-align:right;
}
.pull-right-add {
    left: 58% !important;
}
    .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.buttons-copy{
    display:none;
}
.btn-view-edit,.btn-delete {
    background: transparent;
}
.fa-edit{
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}

/* ===== */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

.dt-buttons {	margin-right: 141px;margin-bottom: 10px;}
.add-btns {float: right;margin-bottom: -32px; position: relative; z-index: 1; right: 20px;}
.text-center {text-align: center !important;}

@media (max-width: 991px) {
	.table-responsive{ overflow: hidden;}
	.table-responsive .table { display: block; overflow-x: auto;}
}

@media (max-width:550px) {
    .dataTables_filter{width: 100%;}
}

@media (max-width: 380px) {
    .dt-buttons {margin-right: 0;}
    .add-btns {margin-bottom: 10px;}
}
@media (max-width:991px) {
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
    .dataTables_info {
        float: unset;
        margin-bottom: 20px;
        text-align: right;
        vertical-align: top;
    }
}
@media (max-width:550px) {
    .dataTables_filter{width: 100%;}
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
    #sampleTable3who_length > label {
        float: unset;
    }
}
.main-content {
	padding: 10px 0;
}

.btn-action {
    margin: 0px 22px 0px -10px;
}

.table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}
.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1>View / Edit Branch</h1>
    </section>
    <div class="main-content">

                
        <div class="container-fluid">

            <div class="panel">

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
                        <div class="add-btns">
                        <a class="btn btn-primary add_new_emp" href="{{route('empbranch.create')}}" style="margin-right: 0px;">Add New Branch</a>
                        </div>
                    </div>
                    </div>
                    
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered" id="sampleTable4">
                                        <thead>
                                            <tr>
                                                <th style="width: 22.625px;">No</th>
                                                <th style="width: 276.25px;">Branch Name</th>							
                                                <th style="width: 56.078px;">Country</th>							
                                                <th style="width: 88.406px;">City</th>							
                                                <th style="width: 259.703px;">Branch Type</th>							
                                                <th style="width: 40.188px;" class="noExport">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $getbranchname=DB::table('employees')->get();
                                            $branchname=[];
                                            foreach ($getbranchname as $key => $getbra) {
                                            $branchname[]=$getbra->branch_name;
                                            }   

                                            ?>
                                        @foreach($branch as $bra)
                            
                                        <tr>
                                            <td class="text-center">{{$loop->index + 1}}</td>
                                            <td>{{$bra->branchname}}</td>
                                            <td>{{$bra->country}}</td>
                                            <td>{{$bra->city}}</td>
                                            <td>{{$bra->positionid}}</td>
                                            <td style="display: flex; margin-bottom: 10px;">

                                                <a class="btn-action btn-view-edit" href="{{route('empbranch.edit', $bra->id)}}" style="margin-left: 45px;"><i class="fa fa-edit"></i></a>
                                                <?php 
                                                if (in_array($bra->branchname, $branchname))
                                                { ?>
                                                     <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>  
                                               <?php }else{
                                                ?>
                                                <form action="{{ route('empbranch.destroy',$bra->id) }}" method="post" style="display:none" id="delete-id-{{$bra->id}}">
                                                {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                    {event.preventDefault();document.getElementById('delete-id-{{$bra->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                <?php } ?>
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
<script>
      $(document).ready(function() {
        var table = $('#sampleTable4').DataTable( {
        dom: 'Bfrtlip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,5]
        }
     ],
        "order": [[ 1, 'asc' ]],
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
      });
    </script>  
@endsection()