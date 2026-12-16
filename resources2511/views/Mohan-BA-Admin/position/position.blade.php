@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
   div.dataTables_wrapper div.dataTables_info {
    padding-top: 0px;
    margin-left: 50px;
    white-space: nowrap;
}

    .dataTables_length, .dataTables_info {
        width: 26% !important;
        display: inline-block;
    }

    .dt-buttons {
        text-align: right;
    }

    .pull-right-add {
        left: 58% !important;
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

/* === */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.dt-buttons {margin-bottom: 10px;margin-right: 155px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1;}
div.dataTables_wrapper div.dataTables_filter label {
	margin-bottom: 10px;
}
@media (max-width:550px) {
    .dataTables_filter{width: 100%;}
}

@media (max-width:380px) {
    .dt-buttons {margin-right: 0px;}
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
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1>View / Edit Position</h1>
    </section>
    <div class="main-content">
        <div class="container-fluid">
            <div class="panel">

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
                                    <a class="btn btn-primary add_new_emp" href="{{route('position.create')}}" style="margin-right: 0;">Add New Position</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="sampleTable3posi">
                                    <thead>
                                        <tr>
                                            <th style="width: 30px;min-width: 30px;">#</th>
                                            <th style="width: 1110px;min-width: 1110px;">Position Name</th>
                                            <th style="width: 70px;min-width: 70px;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($position as $pos)

                                        <tr>
                                            <td style="text-align:center;">{{$loop->index + 1}}</td>
                                            <td>{{$pos->position}}</td>
                                            <td style="padding:5px;text-align:center;">
                                                <a class="btn-action btn-view-edit" href="{{route('position.edit', $pos->id)}}" style="margin:0;"><i class="fa fa-edit" style="margin:0;"></i></a>
                                                <form action="{{ route('position.destroy',$pos->id) }}" method="post" style="display:none" id="delete-id-{{$pos->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>

                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                       {event.preventDefault(); document.getElementById('delete-id-{{$pos->id}}').submit(); } else{event.preventDefault(); }" href="" style="margin:0;"><i class="fa fa-trash"></i></a>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#sampleTable3posi').DataTable({
            dom: 'Bfrtlip',
            "oLanguage": {
                "sSearch": "Search"
            },
            "autoWidth": false,
            "columns": [{
                    "width": '3%'
                },
                {
                    "width": '35%'
                },
                {
                    "width": '5%'
                },

            ],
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

        });
    })
</script>

@endsection()