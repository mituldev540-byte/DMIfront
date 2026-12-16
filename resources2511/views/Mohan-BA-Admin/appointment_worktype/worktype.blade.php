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

.dt-buttons {margin-right: 175px;margin-bottom: 10px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1;}

@media (max-width:550px) {
    .dataTables_filter{width: 100%;}
}

@media (max-width:400px) {
      .dt-buttons {margin-right: 0px;}
      .add-btns {margin-bottom: 10px;}
    
  }

</style>

<div class="main">

    <!-- MAIN CONTENT -->

    <section class="content-header">
        <h1 class="panel-title">List of Work Type<span style="float:right;">Add / View / Edit</span></h1>
    </section>

    <div class="main-content">

        <div class="container-fluid">

            <div class="">



                <div class="box box-success">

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

                      <a class="btn btn-primary add_new_emp" href="{{route('appointment_worktype.create')}}" style="margin-right: 0 !important;">Add New Work Type</a>

                    </div>

                  </div>

                </div>
                
                        <div class="col-md-12">

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="sampleTable4">

                                    <thead>

                                        <tr>

                                            <th>No</th>

                                            <th>Work Type</th>							

                                            <th>Short Name</th>							

                                            <th class="noExport">Color</th>							

                                            <th style="width: 10%;" class="noExport">Action</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($worktype as $work)

                          

                                    <tr>

                                        <td class="text-center">{{$loop->index + 1}}</td>

                                        <td>{{$work->worktype}}</td>

                                        <td class="text-center">{{$work->short_name}}</td>

                                        <td class="text-center">

                                        <label style="background-color:{{$work->color}}; width:50px; height:20px;"></label>

                                        </td>

                                        <td class="text-center" style="display: flex; justify-content: center; margin-bottom: 10px;">

                                            <a class="btn-action btn-view-edit" href="{{route('appointment_worktype.edit', $work->id)}}"><i class="fa fa-edit"></i></a>

                                            <form action="{{ route('appointment_worktype.destroy',$work->id) }}" method="post" style="display:none" id="delete-id-{{$work->id}}">

                                            {{csrf_field()}} {{method_field('DELETE')}}

                                            </form>
                                            
                                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                                {event.preventDefault();document.getElementById('delete-id-{{$work->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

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
        var table = $('#sampleTable4').DataTable( {
        dom: 'Bfrtlip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4]
        },
       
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