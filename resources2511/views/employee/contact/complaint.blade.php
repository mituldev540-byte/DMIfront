@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<?php  $employeeID = Auth::user()->id;
       $userrights = DB::table('employees')->where('id', $employeeID)->first();
    ?>
<style>

        .dataTables_length, .dataTables_info {
            width: 26% !important;
            display: inline-block;
        }

    .howtodopopup .form-group{margin-bottom:10px!important; display:block!important;}
    .howtodopopup .form-group .form-control{width:100%;}
    label{float:left;}
    .box-tools{
        position:absolute !important;
        margin-top: 7px !important;
        /*margin-right: 150px !important;*/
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
        box-shadow: 0 1px 2px rgba(0,0,0,.1);
        background-color: #D6EBFA !important;
        text-align: center;
    }
    /* .buttons-pdf {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #fff !important;
        border-color: #c6c6c6  !important;
        color:red !important;
    }
    .buttons-print {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #3c8dbc !important;
        border-color: #367fa9 !important;
    }
    .buttons-excel{
        font-size:0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #00a65a !important;
        border-color: #008d4c !important;
    } */
    .buttons-excel:hover{
     background: #008d4c !important;
 }

 .table-title a{margin-right: 7px !important;}
 .buttons-pdf:hover{
     background: #f6f6f6  !important;
 }
 .buttons-print:hover{
     background: #367fa9 !important;
 }
 .fa{
    font-size: 16px !important;
}
.content-header.page-title h2 {
    margin: 0;
    font-size: 22px!important;
    font-weight: 600!important;
    color: #222!important;
}
@media only screen and (max-width: 991px){
    .table-title a {
        margin-top: 0px !important; 
        margin-right: -10px !important;
    }
}
@media only screen and (max-width: 860px){
    .box-header>.box-tools{
        position: relative !important;
        /*margin-right: 5px !important;*/
        margin-top: 0px !important;
    }
}
@media only screen and (max-width: 490px){
    div.dataTables_wrapper div.dataTables_filter{
        width: 98%;
        display: flex;
    }
    div.dataTables_wrapper div.dataTables_filter label{
        width: 84%;
    }
    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }
    .box-header>.box-tools {
        position: relative !important;
        margin-top: 30px !important;
        /*margin-right: 120px !important;*/
    }
    .box-header {
        padding: 10px !important;
    }

    .table-title{ width: 100%;text-align: center;}
    .table-title a {
    margin-top: 4px !important;
    margin-right: 10px !important;
    float: none;
    text-align: center;
    display: inline-block;
}
}
div#work_to_do_table_paginate {
    display: block !important;
}
.pull-right-add {

    left: 51% !important;

    padding-left:134px;

}

/* ===== */

#exampleletter_info {
	padding-top: 2px;
	margin-left: 20px;
	margin-bottom: 0 !important;
}
.text-center.ac-td {
	white-space: nowrap;
}
.text-center.ac-td a {
	display: inline-block;
	width: 30px;
	margin-right: 5px !important;
}
.dt-buttons img {width: 25px;}
.table-responsive {width: 100%;}
.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}
.dt-buttons {margin-right: 130px;margin-bottom: 10px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}


@media(max-width: 767px) {
    .table-responsive {
        overflow: auto !important;
        border: none !important;
    }
}

@media (max-width:550px) {
    .dataTables_filter {width: 100% !important;}
}

@media (max-width:400px) {
    .add-btns {margin-bottom: 10px;}
    .dt-buttons {margin-right: 0px;}
    
}


.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate {
    width: 25%;
    margin-top: 5px !important;
}
.dataTables_info {
    position: absolute;
    left: 31%;
}
.dataTables_length, .dataTables_info {
    width: 23% !important;
}

div#UserrightsModal .modal-body {
    width: 100%;
}

div#UserrightsModal .modal-body p {
        margin-left: 0 !important;
}

</style>
<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">List of Contact Us Inquiry<span style="float:right;">Add / View / Edit</span></h1>

      </section>
   
   <!-- Main content -->
@if($userrights->sameasadminallrights == '1')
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

            </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="exampleletter">
                    <thead>
                        <tr>
                        
                        <th style="width:20%; min-width:150px;">Date / Time</th>
                        <th style="width:10%; min-width:150px;">Name</th>
                        <th style="width:30%; min-width:150px;">Email</th>
                        <th style="width:20%; min-width:150px;">Telephone</th>
                        <th style="width:12%;" class="noExport">Action </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 1; ?>
                @foreach($contact_inquiry as $inquiry)
                <?php
                    $bannedemail = DB::table('banned_emails')->where('email', '=', $inquiry->email)->count();
                    ?>
                    @if($bannedemail == 0)
                <tr style="height:50px;">
                    
                    <td>{{date('m/d/Y H:i:s',strtotime($inquiry->created_at))}}</td>
                    <td>{{$inquiry->fullname}}</td>
                    <td>{{$inquiry->email}}</td>
                    <td>{{$inquiry->phone_no}}</td>
                    <td style="text-align:center; ">
                         <div style="display: flex;align-items: center;gap: 5px;justify-content: center;">
                            <?php
                            if ($bannedemail > 0) {

                            ?>
                            <a onclick="return confirm('Are you sure to Un bann this Email?')" class="on-default view-row btn btn-sm btn-danger" style="min-width:0px !important;    margin: 0px;" href="{{route('contactus.bannedcontact',[$inquiry->id,'unban',$inquiry->email])}}">
                                <i class="fa fa-lock" title="Banned"></i>
                            </a>
                            <?php
                            } else {
                            ?>
                            <a onclick="return confirm('Are you sure to bann this Email?')" class="on-default view-row btn btn-sm btn-success" style="min-width:0px !important;    margin: 0px;" href="{{route('contactus.bannedcontact',[$inquiry->id,'ban',$inquiry->email])}}">
                                <i class="fa fa-unlock" title="Un Banned"></i>
                            </a>
                            
                            <?php
                            }
                            ?>
                            @if($userrights->insurance_Contact_edittab == '1')
                            <a class="btn-action btn-view-edit" href="{{route('contacts.edit',$inquiry->id)}}"><i class="fa fa-edit"></i></a>
                            @else
                            <a class="btn-action btn-view-edit"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                            @endif
                            @if($userrights->insurance_Contact_edittab == '1')
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                {event.preventDefault();document.getElementById('delete-id-{{$inquiry->id}}').submit();} else{event.preventDefault();}" href="{{route('contacts.destroy',$inquiry->id)}}"><i class="fa fa-trash"></i></a>
                            @else
                            <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                            @endif
                            <form action="{{ route('contacts.destroy',$inquiry->id) }}" method="post" style="display:none" id="delete-id-{{$inquiry->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                        </div>
                    </td>
                    </tr>
                    @endif
                    <?php $index++; ?>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
</div>
</div>
</section>
@else
@if($userrights->insurance_Contact_tab == '1')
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

            </div>
    <div class="table-responsive">
        <table class="table table-bordered" id="exampleletter">
                    <thead>
                        <tr>
                        
                        <th style="width:20%; min-width:150px;">Date / Time</th>
                        <th style="width:10%; min-width:150px;">Name</th>
                        <th style="width:30%; min-width:150px;">Email</th>
                        <th style="width:20%; min-width:150px;">Telephone</th>
                        <th style="width:12%;" class="noExport">Action </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $index = 1; ?>
                @foreach($contact_inquiry as $inquiry)
                <?php
                    $bannedemail = DB::table('banned_emails')->where('email', '=', $inquiry->email)->count();
                    ?>
                    @if($bannedemail == 0)
                <tr style="height:50px;">
                    
                    <td>{{date('m/d/Y H:i:s',strtotime($inquiry->created_at))}}</td>
                    <td>{{$inquiry->fullname}}</td>
                    <td>{{$inquiry->email}}</td>
                    <td>{{$inquiry->phone_no}}</td>
                    <td style="text-align:center; display: block;">
                        <?php
                        if ($bannedemail > 0) {

                        ?>
                        <a onclick="return confirm('Are you sure to Un bann this Email?')" class="on-default view-row btn btn-sm btn-danger" style="min-width:0px !important" href="{{route('contactus.bannedcontact',[$inquiry->id,'unban',$inquiry->email])}}">
                            <i class="fa fa-lock" title="Banned"></i>
                        </a>
                        <?php
                        } else {
                        ?>
                        <a onclick="return confirm('Are you sure to bann this Email?')" class="on-default view-row btn btn-sm btn-success" style="min-width:0px !important" href="{{route('contactus.bannedcontact',[$inquiry->id,'ban',$inquiry->email])}}">
                            <i class="fa fa-unlock" title="Un Banned"></i>
                        </a>
                        
                        <?php
                        }
                        ?>
                        @if($userrights->insurance_Contact_edittab == '1')
                        <a class="btn-action btn-view-edit" href="{{route('contacts.edit',$inquiry->id)}}"><i class="fa fa-edit"></i></a>
                        @else
                        <a class="btn-action btn-view-edit"  href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                        @endif
                        @if($userrights->insurance_Contact_edittab == '1')
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                            {event.preventDefault();document.getElementById('delete-id-{{$inquiry->id}}').submit();} else{event.preventDefault();}" href="{{route('contacts.destroy',$inquiry->id)}}"><i class="fa fa-trash"></i></a>
                        @else
                        <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                        @endif
                        <form action="{{ route('contacts.destroy',$inquiry->id) }}" method="post" style="display:none" id="delete-id-{{$inquiry->id}}">
                        {{csrf_field()}} {{method_field('DELETE')}}
                        </form>
                    </td>
                    </tr>
                    @endif
                    <?php $index++; ?>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>
</div>
</div>
</section>
@else
<h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
@endif
@endif      
</div>


<script>

    var table = $('#exampleletter').DataTable({

                dom: 'Bfrtlip',

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1,2]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0,3]

                },

                ],

                "order": [

                    [1, 'desc']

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


</script>

<script>


$(document).ready(function() {
    $('#myTable').DataTable();
});

</script>


<style>

    .dataTables_filter{display:block;}

</style>

@endsection()