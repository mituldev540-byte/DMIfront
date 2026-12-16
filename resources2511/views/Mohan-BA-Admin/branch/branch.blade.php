@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
@endphp
<style>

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

.dt-buttons {	margin-right: 150px;margin-bottom: 10px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px; position: relative; z-index: 1;}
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

div.dataTables_wrapper div.dataTables_info {
    padding-top: 0px;
    margin-left: 50px;
    white-space: nowrap;
}

</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
    <h1 class="panel-title">Branch<span style="float:right;">Add / View / Edit</span></h1>
    </section>
    <div class="main-content">
        <div class="container-fluid">
            <div class="panel">
                <div class="panel-heading">
                    <div class="">
                        <div class="box-header">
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
                        <a class="btn btn-primary add_new_emp" href="{{route('branch.create')}}" style="margin-right: 0;">Add New Branch</a>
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

                                                <a class="btn-action btn-view-edit" href="{{route('branch.edit', $bra->id)}}"><i class="fa fa-edit"></i></a>
                                                <?php 
                                                if (in_array($bra->branchname, $branchname))
                                                { ?>
                                                   <a class="btn-action btn-delete"href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>  
                                                <?php }else{
                                                ?>
                                                <form action="{{ route('branch.destroy',$bra->id) }}" method="post" style="display:none" id="delete-id-{{$bra->id}}">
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
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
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