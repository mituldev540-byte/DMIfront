@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')

<style>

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
/* 
    .pagination>li:first-child>a, .pagination>li:first-child>span {
        margin-left: 421px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    } */

    .main-header {max-height: unset;}

    .table-responsive {width: 100%;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    #example_filter{ max-width: 280px;}

    .add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;margin-right: 15px;}
    .add-btns a {display: inline-block;float: right;font-size: 14px;color: #0f0f0c;background: #ffe4a3;padding: 2px 15px 2px;border: 1px solid #444;}
    
    /* div#example_paginate {width: calc(50% - 160px);}
    #customPagination {float: right;margin-top: -32px;} */
    .dt-buttons {
        float: right;
        margin-bottom: 0px;
        margin-right: 90px;
    }
    .dt-buttons img {
        width: 25px;
    }
    .mr-10{margin-right:10px;}
    /* .pagination > li:first-child > a, .pagination > li:first-child > span {
	    margin-left: 345px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    } */
   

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
</style>
<div class="main">
    <!-- Content Header (Page header) -->
    <section class="content-header">
              <h1> Federals<span style="float:right;">View / Edit</span></h1>
      </section>
    <!-- Main content -->
    <div class="main-content">
        <div class="container-fluid">
            <!--<div class="branch">Federal</div>-->
            <div class="panel">
                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                @endif

                <div class="panel-heading">
                    <div class="box-header">
                        <div class="add-btns">
                            <a class="btn btn-primary" href="{{route('taxfederals.create')}}">Add New</a>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="example">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Type of Entity</th>
                                            <th>Type Of Tax</th>
                                            <th>Form No</th>
                                            <th>Due Date</th>
                                            <th>Extension Due Date</th>
                                            <th>Manage State Tax</th>
                                            <th class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($price as $bus)

                                        <tr>
                                            <td style="text-align:center;">{{$loop->index + 1}}</td>

                                            <td><a class=" " href="{{route('taxfederals.edit', $bus->id)}}">{{$bus->authority_name}}</a></td>
                                            <td>{{$bus->typeofform}}</td>
                                            <td>{{$bus->formname}}</td>
                                            <td style="text-align:center;">{{$bus->due_date}}</td>
                                            <td style="text-align:center;">{{$bus->extension_due_date}}</td>
                                            <td style=""><a class="" href="{{route('taxfederal.managestatetaxx', $bus->id)}}">State Tax</a></td>
                                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                                                <a class="btn-action btn-view-edit" href="{{route('taxfederals.edit', $bus->id)}}" style="margin: 0;"><i class="fa fa-edit" style="margin: 0;"></i></a>
                                                <form action="{{ route('taxfederals.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>

                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href="" style="margin: 0;"><i class="fa fa-trash"></i></a>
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