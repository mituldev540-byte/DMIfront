@extends('employee.employeelayouts.app')
@section('main-content')
<style>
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
    label {
        float: left;
    }

    .box-tools {
        position: absolute !important;
        margin-top: 7px !important;
        margin-right: 150px !important;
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

    .dt-buttons img {
        width: 25px;
    }
    
    .fa {
        font-size: 16px !important;
    }

    .content-header.page-title h2 {
        margin: 0;
        font-size: 22px !important;
        font-weight: 600 !important;
        color: #222 !important;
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

        div.dataTables_wrapper div.dataTables_filter label {
            width: 84%;
        }

        .table-title a {
            margin-top: -34px !important;
            margin-right: 10px !important;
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

   /* ===== */

    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .dt-buttons img {width: 25px;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

    .dt-buttons {margin-right: 100px;margin-bottom: 10px;}
    .add-btns {float: right;padding-right: 15px;margin-top: 10px;position: relative;z-index: 1; right: -12px;}
    .dataTables_length, .dataTables_info {
        width: 25% !important;
        display: inline-block;
    }
    .panel-title {
    font-size: 20px;
}

    .dataTables_info {
        vertical-align: top;
    }
    @media (max-width:991px) {
        .dataTables_length, .dataTables_info {
            width: 50% !important;
            display: inline-block;
        }
    }
    @media (max-width:450px) {
        .dataTables_length, .dataTables_info {
            width: 100% !important;
            display: inline-block;
        }
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }

.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate {
    width: 25%;
    margin-top: 5px !important;
}
.dataTables_length, .dataTables_info {
    width: 23% !important;
}
.dataTables_info{
    position: absolute;
    left: 31%;
}



</style>
<div class="main">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 class="panel-title"> List of Service Type (Home Page) <span style="float:right;">Add / View / Edit</span></h1>
    </section>
    <!-- <section class="content-header">
                <h2>List of Service Type (Home Page)<span class="right_title" style="text-align:right;padding-right: 20px !important;position: absolute;right: 0;">Add / View / Edit</span></h2>
            </div>
        </div>
    </section> -->
    <!-- Main content -->
    <section class="main-content">
    <div class="container-fluid">
          
          <div class="panel">

              <div class="panel-body">

                  <div class="panel-body-form">

                <div class="col-md-12">


                        <div class="add-btns">
                            <a href="{{route('empservicetype.create')}}" class="btn btn-primary add_new_emp">Add New</a>
                        </div>
                    </div>

                    <div class="col-md-12" style="margin-top: -32px; width:100%;">

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="example">
                                <thead>
                                    <tr>
                                        <th style="width: 66.2667px;">No</th>
                                        <th style="width: 601.383px;">Service Type</th>
                                        <th style="width: 579.7px;">Service Name</th>
                                        <th style="width: 160.65px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($servicetype as $bus)

                                    <tr>
                                        <td style="text-align:center;">{{$loop->index + 1}}</td>
                                        <td>@foreach($service as $bus1) @if($bus1->id==$bus->servicetype) {{$bus1->service_name}} @else @endif @endforeach</td>
                                        <td>{{$bus->servicename}}</td>
                                        <td style="text-align:center;">
                                            <a class="btn-action btn-view-edit" href="{{route('empservicetype.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('empservicetype.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                {{csrf_field()}} {{method_field('DELETE')}}
                                            </form>

                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
    </section>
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
                "order": [
                    [0, 'asc']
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
                    table.cell(cell).invalidate('dom');
                });
            }).draw();
            table.columns(6)
                .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
                .draw();
            $("#choice").on("change", function() {
                var _val = $(this).val(); //alert(_val);

                if (_val == 'Inactive') {
                    table.columns(6).search(_val).draw();
                } else if (_val == 'New') {
                    table.columns(6).search(_val).draw();
                } else if (_val == 'Active') { //alert();
                    table.columns(6).search(_val).draw();
                    table.columns(6)
                        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)
                        .draw();
                } else {
                    table
                        .columns()
                        .search('')
                        .draw();
                }
            })
        });
    </script>
    @endsection()