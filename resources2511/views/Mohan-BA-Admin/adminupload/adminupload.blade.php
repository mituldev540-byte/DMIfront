@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')

<style type="text/css">
    .buttons-copy {
        display: none;
    }

    .alert-success {
        color: #0f0f0f;
        background-color: #79c879;
        border-color: #3c763d;
    }

    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }

    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }

    .fa-trash {
        color: #ef1010 !important;
        padding: 5px;
    }

    .btn-action {
        background: transparent !important;
    }

    /* ========= */

    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .dt-buttons {margin-right: 100px;margin-bottom: 10px;}
    .add-btns {float: right;margin-bottom: -32px;padding-right: 15px;position: relative; z-index: 1;}
    .dt-buttons img {width: 25px;}

    @media (max-width: 991px) {
        .table-responsive{overflow: hidden;}
        .table-responsive .table {display: block; overflow-x: auto;}
    }

    @media (max-width:600px) {
        .dataTables_filter {width: 100%;}
    }


</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1>View / Edit Upload</h1>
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
                                    <a href='{{route('adminupload.create')}}' class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="sampleTable3">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User Type</th>
                                            <th>Documant Name</th>
                                            <th>Upload</th>
                                            <th style="width:11%;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($upload as $bus)
                                        <tr>
                                            <td>{{$loop->index + 1}}</td>
                                            <td>{{$bus->user_type}}</td>
                                            <td>{{$bus->upload_name}}</td>
                                            <td style="padding:5px !important;">{{$bus->upload}}</td>
                                            <td>
                                                <div style="display: flex;justify-content: center;align-items: center;">
                                                    <a class="btn-action btn-view-edit" href="{{route('adminupload.edit',$bus->id)}}"><i class="fa fa-edit"></i></a>
                                                    <form action="{{ route('adminupload.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                        {{csrf_field()}} {{method_field('DELETE')}}
                                                    </form>

                                                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                    {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                                </div>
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


@endsection()