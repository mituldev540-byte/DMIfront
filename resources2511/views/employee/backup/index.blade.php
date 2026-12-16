@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>

    .panel-title {
        font-size: 25px;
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
    padding-top: 0px;
    border: 1px dotted #DDD;
    }


    .btn-action {
        margin: 0;
        text-align: center;
    }
    .text-center {
        text-align: center !important;
    }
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
   
 .table-title a{margin-right: 7px !important;}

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

.text-center.ac-td {
    white-space: nowrap;
}
.text-center.ac-td a {
	display: inline-block;
	
}
#exampleletter td {
	height: 30px !important;
}

.modal .modal-body img {
	width: 100%;
	max-width: 100%;
}

.modal-content {
	width: 100%;
	height: auto;
}
.modal .modal-body .row.form-group .col-md-2.text-right label {
	float: none;
}
#exampleletter_info {
	padding-top: 2px;
	margin-left: 20px;
	margin-bottom: 0 !important;
}

.dt-buttons img {width: 25px;}
.table-responsive {width: 100%;}
.add-btns {float: right;position: relative;z-index: 1; top: 33px; right: 0px;}
.dt-buttons {margin-right: 115px;margin-bottom: 10px;}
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
@media (max-width:797px) {
    .dataTables_filter {
        width: 40%;
        float: left;
        margin-top: 0px;
        margin-bottom: 10px !important;
    }
    #sampleTable4_length {
        text-align: left;
    }
    #sampleTable4_info {
        text-align: right;
    }
}
@media (max-width:767px) {
    .table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
        border-top: 1px solid #000000;
    }
    .table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
        border-left: 1px solid #000000;
    }
    .table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {
        border-bottom: 1px solid #000000;
    }
    .table-responsive > .table-bordered > tbody > tr > td:last-child, .table-responsive > .table-bordered > tbody > tr > th:last-child, .table-responsive > .table-bordered > tfoot > tr > td:last-child, .table-responsive > .table-bordered > tfoot > tr > th:last-child, .table-responsive > .table-bordered > thead > tr > td:last-child, .table-responsive > .table-bordered > thead > tr > th:last-child {
        border-right: 1px solid #000000;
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

.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate{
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

              <h1 class="panel-title">Backup<span style="float:right;">Add / View / Edit</span></h1>

      </section>

<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>
   @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
   <!-- Main content -->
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
     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <div class="add-btns">
        <a href="{{route('empbackup.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Backup</a>
       </div>
       @else
        @if($userrights->emp_add_backup_rights=='1')
        <div class="add-btns">
                <a href="{{route('empbackup.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Backup</a>
            </div>
        @endif
        @endif
     <div class="table-responsive">
     <table class="table table-bordered" id="sampleTable4">
       <thead>
        <tr>
         <th>ID</th>
         <th>How to do #</th>
         <th>Subject</th>
         <th>Period</th>
         <th>Created Date</th>
         <th>Next Backup Date</th>
         <th>Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($backups as $backup)
   <tr>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td> <a class="btn-action btn-view-edit" href="{{route('empbackup.edit', $backup->id)}}" >{!!$backup->how_to_do!!}</td>
     <td>{!!$backup->subject!!}</td>
     <td>{!!$backup->period!!}</td>
     <td>{{ date('m/d/Y', strtotime($backup->created_at)) }}</td>
     <td>{{ date('m/d/Y', strtotime($backup->nextbackupdate)) }}</td>
     <td style="width:128px;" class="text-center ac-td">

     <?php $howtodofile = DB::table('howtodos')->where('howtodoid',$backup->how_to_do)->first(); 
     if(isset($howtodofile->howtodo)){?>
     <a class="btn-action btn-view-edit btn btn-primary" href="{{ asset('storage/app/adminupload/' . $howtodofile->howtodo) }}"><i class="fa fa-eye"></i></a>
     <?php } ?>

        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
        <a class="btn-action btn-view-edit" href="{{route('empbackup.edit', $backup->id)}}"><i class="fa fa-edit"></i></a>
        @else
        @if($userrights->emp_edit_backup_rights=='1')
        <a class="btn-action btn-view-edit" href="{{route('empbackup.edit', $backup->id)}}"><i class="fa fa-edit"></i></a>
        @endif
        @endif
      

      <form action="{{ route('empbackup.destroy',$backup->id) }}" method="post" style="display:none" id="delete-id-{{$backup->id}}">

        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$backup->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
    @if($userrights->emp_delete_backup_rights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$backup->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @endif
    @endif
     

</div>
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
</section>
@else
@if($userrights->emp_view_backup_rights=='1')		

<section class="main-content">

        <div class="container-fluid">

            <div class="">

                <div class="box box-success">

                    <div class="box-header">

      <div class="col-md-12">
        
     @if ( session()->has('success') )
     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
     @endif
     @if ( session()->has('error') )
     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
     @endif  
     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <div class="add-btns">
        <a href="{{route('empbackup.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Backup</a>
       </div>
       @else
        @if($userrights->emp_add_backup_rights=='1')
        <div class="add-btns">
                <a href="{{route('empbackup.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Backup</a>
            </div>
        @else
         <div class="add-btns">
                <a href="#" data-toggle="modal" data-target="#UserrightsModal"   class="btn btn-primary add_new_emp" style="margin-right: 0 !important;">Add Backup</a>
            </div>
        @endif
        @endif
     <div class="table-responsive">
     <table class="table table-bordered" id="sampleTable4">
       <thead>
        <tr>
         <th>ID</th>
         <th>How to do #</th>
         <th>Subject</th>
         <th>Period</th>
         <th>Created Date</th>
         <th>Next Backup Date</th>
         <th>Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($backups as $backup)
   <tr>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{!!$backup->how_to_do!!}</td>
     <td>{!!$backup->subject!!}</td>
     <td>{!!$backup->period!!}</td>
     <td>{{ date('m/d/Y', strtotime($backup->created_at)) }}</td>
     <td>{{ date('m/d/Y', strtotime($backup->nextbackupdate)) }}</td>
     <td style="width:128px;" class="text-center ac-td">

     <?php $howtodofile = DB::table('howtodos')->where('howtodoid',$backup->how_to_do)->first(); 
     if(isset($howtodofile->howtodo)){?>
     <a class="btn-action btn-view-edit btn btn-primary" href="{{ asset('storage/app/adminupload/' . $howtodofile->howtodo) }}"><i class="fa fa-eye"></i></a>
     <?php } ?>

        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
        <a class="btn-action btn-view-edit" href="{{route('empbackup.edit', $backup->id)}}"><i class="fa fa-edit"></i></a>
        @else
        @if($userrights->emp_edit_backup_rights=='1')
        <a class="btn-action btn-view-edit" href="{{route('empbackup.edit', $backup->id)}}"><i class="fa fa-edit"></i></a>
        @else
         <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
        @endif
        @endif
      

      <form action="{{ route('empbackup.destroy',$backup->id) }}" method="post" style="display:none" id="delete-id-{{$backup->id}}">

        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$backup->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
    @if($userrights->emp_delete_backup_rights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$backup->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
     <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash"></i></a> 
    @endif
    @endif
     

</div>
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
</section>
@else
<h3 style="text-align: center;" >You have no access. Please ask administrator.</h3>
@endif  
@endif	
<div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
<!--</div>-->


<!-- Modal -->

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
<style>

    .dataTables_filter{display:block;}

</style>
@endsection()