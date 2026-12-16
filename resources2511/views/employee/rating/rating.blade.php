@extends('employee.employeelayouts.app')
@section('main-content')
<style>
    .panel-title {
    font-size: 19px;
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

    .text-center {
        text-align: center !important;
    }
    .dt-buttons {
        text-align: right;
    }

    .pull-right-add {
        left: 67% !important;
        width: 30%;
    }

    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }

    /*.content-wrapper{
    margin-top: 30px !important;
}*/

    .btn-block {
        width: 61% !important;
    }

    .buttons-copy {
        display: none;
    }



    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .fa-trash {
        padding: 0px 5px !important;
    }

    .btn-action {
    margin: 0 6px 0 0;
}

    /* ===== */
    .dataTables_length, .dataTables_info {
        width: 25% !important;
        display: inline-block;
    }
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .dt-buttons img {width: 25px !important;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

    .dt-buttons {
    margin-right: 70px;
    margin-bottom: 11px;
}

    div.dataTables_wrapper div.dataTables_info {
        padding-top: 8px;
        margin-left: 50px;
        white-space: nowrap;
    }

    .add-btns {
    float: right;
    margin-bottom: -34px;
    position: relative;
    z-index: 1;
    right: 10px;
}
    @media (max-width:550px) {
        .dataTables_filter{width: 100%;}
    }
    @media (max-width:1020px) {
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

    .table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}

</style>

<div class="main">
    <section class="content-header">
        <h1 class="panel-title">List of Rating Companies<span style="float:right;">Add / View / Edit</span></h1>
    </section>
    <section class="main-content">

                  <div class="container-fluid">
          
                      <div class="panel">
          
                          <div class="panel-body">
          
                              <div class="panel-body-form">
          
                            <div class="col-md-12">
                            @if ( session()->has('success') )
                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                            @endif
                            @if ( session()->has('error') )
                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                            @endif
                            <div class="add-btns">
                                <a href="{{route('emprating.create')}}" class="btn btn-primary add_new_emp" style="">Add</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="exampleletter">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Company Name</th>
                                            <th>Website</th>
                                            <th>Telephone</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($rating as $rat)
                                        <tr>
                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
                                            <td style="width: 300.667px;">{{$rat->company_name}}</td>
                                            <td style="width: 420.25px;">{{$rat->website}}</td>
                                            <td class="text-center" style="text-align:center !important; width: 74.117px;">{{$rat->telephone}}</td>
                                            
                                            <td style="display: flex; justify-content: center; gap: 10px; height: 100%; margin-bottom: 12px;"
                                            class="text-center">
                                                <a class="btn-action" href="{{route('emprating.edit',$rat->id)}}"><i class="fa fa-edit" style="color: #0f4cc5;"></i></a>
                                                <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
                                            {event.preventDefault();document.getElementById('delete-id-{{$rat->id}}').submit();} else{event.preventDefault();}" href="{{route('emprating.destroy',$rat->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                                                <form action="{{ route('emprating.destroy',$rat->id) }}" method="post" style="display:none" id="delete-id-{{$rat->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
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

<script>
    $(document).ready(function() {
        var table = $('#exampleletter').DataTable({
            dom: 'Bfrtlip',
            "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": [1, 2, 3]
                },
                {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 4]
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