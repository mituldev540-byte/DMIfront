@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

.dataTables_length, .dataTables_info {
    width: 26% !important;
    display: inline-block;
}

.dt-buttons{

    text-align:right;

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



.dt-button img {

    width: 100% !important;

}

.buttons-copy{

    display:none;

}


.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}


/* === */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px !important;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.dt-buttons {margin-bottom: 10px;margin-right: 110px;}
.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}
.dataTables_filter {width: 40%;float: left;margin-top: 0px;margin-bottom: 10px;}
.dataTables_info {float: unset;margin-bottom: 0px;text-align: right;vertical-align: top;}
.text-center {text-align: center !important;}


@media (max-width: 1100px) {
    .table-responsive{overflow: hidden;}
    .table-responsive .table {display: block; overflow-x: auto;}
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

div.dataTables_wrapper div.dataTables_info {
    padding-top: 0px;
    margin-left: 50px;
    white-space: nowrap;
}
</style>



<div class="main">

    <section class="content-header">

              <h1 class="panel-title">List of Banned Email Extention<span style="float:right;">Add / View / Edit</span></h1>

      </section>

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="">

                    <div class="box-header">

                        <div class="col-md-12">

                            @if ( session()->has('success') )

                            <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                            @endif

                            @if ( session()->has('error') )

                            <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                            @endif

                            <div class="add-btns">

                                <a href="{{route('bannedemail.create')}}" class="btn btn-primary add_new_emp" style="min-width: 100px; margin-right:0;">Add</a>

                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="exampleletter">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Banned Email Extention</th>
                                            <th class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($banned_email as $email)

                                        <tr>

                                            <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

                                            <td>{!!$email->extention!!}</td>

                                            <td style="width:120px;" class="text-center">

                                            <a class="btn-action" href="{{route('bannedemail.edit',$email->id)}}" style="margin: 0;"><i class="fa fa-edit" style="margin: 0;"></i></a>

                                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                                            {event.preventDefault();document.getElementById('delete-id-{{$email->id}}').submit();} else{event.preventDefault();}" href="{{route('bannedemail.destroy',$email->id)}}" style="margin: 0;"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                                                <form action="{{ route('bannedemail.destroy',$email->id) }}" method="post" style="display:none" id="delete-id-{{$email->id}}">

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

                    "targets": [1]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0,2]

                },

                ],

                "order": [

                    [1, 'asc']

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

            $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

        });

    </script>

    @endsection()