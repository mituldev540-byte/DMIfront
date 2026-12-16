@extends('Mohan-BA-Admin.layouts.app')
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

   /*  .buttons-pdf {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 4px 10px !important;
        background: #fff !important;
        border-color: #c6c6c6 !important;
        color: red !important;
    } */

    /* .buttons-print {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 4px 10px !important;
        background: #3c8dbc !important;
        border-color: #367fa9 !important;
    } */

   /*  .buttons-excel {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 4px 10px !important;
        background: #00a65a !important;
        border-color: #008d4c !important;
    } */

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
    @media (max-width:1020px) {
        .dataTables_length, .dataTables_info {
            width: 50% !important;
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

    .dt-buttons {margin-right: 160px;margin-bottom: 10px;}
    .add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1;}
    .dataTables_length, .dataTables_info {
        width: 25% !important;
        display: inline-block;
    }
    .dataTables_info {
        vertical-align: top;
    }
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }
    
    @media (max-width:480px) {
        .dt-buttons {margin-right: 0px;}
        .add-btns {margin-bottom: 10px;}
        .dataTables_length, .dataTables_info {
            width: 100% !important;
            display: inline-block;
        }
    }



</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1 class="panel-title"> Schedule<span style="float:right;">View / Edit</span></h1>
    </section>
    <div class="main-content">
        <div class="container-fluid">
            <div class="">
                <div class="box box-success">
                    <div class="box-header">

                        <div class="col-md-12">

                            <div class="row">
                                @if ( session()->has('success') )
                                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                                @endif
                            </div>

                        </div>

                        <div class="add-btns">
                            <a href="{{route('schedulesetup.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add New Schedule</a>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="sampleTable3bank">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;"># </th>
                                            <th style="text-align:center;">Duration</th>
                                            <th style="text-align:center;">Start Date</th>
                                            <th style="text-align:center;">End Date</th>
                                            <th style="text-align:center;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($schedule as $employ)
                                        <tr>
                                            <td style="text-align:center;">{{$loop->index+1}}</td>
                                            <td>{{$employ->duration}}</td>
                                            <td>{{$employ->sch_start_date}}</td>
                                            <td style="text-align:center;">{{$employ->sch_end_date}}</td>


                                            <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                                                <a class="btn-action btn-view-edit" href="{{route('schedulesetup.edit', $employ->id)}}"><i class="fa fa-edit"></i></a>
                                                <form action="{{ route('schedulesetup.destroy',$employ->id) }}" method="post" style="display:none" id="delete-id-{{$employ->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>

                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                   {event.preventDefault();document.getElementById('delete-id-{{$employ->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
<style>
    th {
        text-align: center
    }
</style>

<script>
    var table10category = $('#NotesDataTableline1').DataTable({
        dom: 'Bfrtip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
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

                ],





    });
    $(document).ready(function() {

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
<style>
    .table-title a {
        display: inline-block;
        float: right;
        font-size: 14px;
        color: #FFF;
        background: #e67300;
        padding: 2px 15px 2px;
        border: 1px solid #333;
    }
</style>

<script type="text/javascript">
    $(document).ready(function() {
        var table = $('#sampleTable3bank').DataTable({

        dom: 'Bfrtlip',

        "columnDefs": [{

                "searchable": true,

                "orderable": true,

                "targets": [1, 2]

            },

            {

                "searchable": false,

                "orderable": false,

                "targets": [0, 3, 4]

            },

        ],

        "order": [

            [1, 'asc']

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

});
   
</script>

@endsection()