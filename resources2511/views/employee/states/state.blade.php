@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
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

    .pagination>li:first-child>a, .pagination>li:first-child>span {
        margin-left: 421px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }

    .main-header {max-height: unset;}

    .table-responsive {width: 100%;}
    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
    #example_filter{ max-width: 280px;}

    .add-btns {
    float: right;
    margin-bottom: -32px;
    margin-top: 10px;
    position: relative;
    z-index: 1;
    right: 12px;
}    .add-btns a {display: inline-block;float: right;font-size: 14px;color: #0f0f0c;background: #ffe4a3;padding: 2px 15px 2px;border: 1px solid #444;}
    
    div#example_paginate {width: calc(50% - 160px);}
    #customPagination {float: right;margin-top: -32px;}
    .dt-buttons {
        float: right;
        margin-bottom: 0px;
        margin-right: 270px;
    }
    .dt-buttons img {
        width: 25px;
    }
    .mr-10{margin-right:10px;}
    .pagination > li:first-child > a, .pagination > li:first-child > span {
	    margin-left: 355px;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
    }
   
    @media (max-width:980px) {
        .add-btns {margin-right: 0px;margin-bottom: 5px;}

    }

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

.panel-title {
    font-size: 22px;
}

.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}


</style>
<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>

<div class="main">
@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
<section class="content-header">

<h1 class="panel-title"> State <span style="float:right;">Add / View / Edit</span></h1>

</section>
  <section class="main-content">

                  <div class="container-fluid">
          
                      <div class="panel">
          
                          <div class="panel-body">
          
                              <div class="panel-body-form">
          
                            <div class="col-md-12">

                        <div class="add-btns">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{route('empstates.create')}}" style="float: inherit; margin-right:0;">Add New</a>
                            @else
                            @if($userrights->emp_add_state_rights=='1')
                            <a class="btn btn-primary" href="{{route('empstates.create')}}" style="float: inherit; margin-right:0;">Add New</a>
                            @endif
                            @endif

                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{ route('taxation.index') }}" style="float: inherit;">Add filing due date</a>
                            @else
                            @if($userrights->emp_add_state_rights=='1')
                            <a class="btn btn-primary" href="{{ route('taxation.index') }}" style="float: inherit;">Add filing due date</a>
                            @endif
                            @endif
                            
                        </div>

                      <div class="table-responsive">
                          <table class="table table-hover table-bordered" id="example">
                             <thead>
                                <tr>
                                   <th style="text-align:center">#</th>
                                   <th style="text-align:center">State</th>
                                   <th>Short Name</th>
                                   <th>Name Of the Tax Authority</th>
                                   <th>Telephone</th>
                                   <th>Website</th>
                                   <th style="text-align:center">Action</th>
                               </tr>
                           </thead>
                           <tbody>
                            @foreach($price as $bus)
                            
                            <tr>
                               <td style="text-align:center">{{$loop->index + 1}}</td>
                               <td style="text-align:center">{{$bus->state_name}}</td>
                               <td>{{$bus->short_name}}</td>
                               <td>{{$bus->authority_name}}</td>	
                               <td>{{$bus->telephone}}</td>	
                               <td>{{$bus->website}}</td>	
                               <td style="text-align:center">
                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                  <a class="btn-action btn-view-edit" href="{{route('empstates.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                  @else
                                  @if($userrights->emp_edit_state_rights=='1')
                                  <a class="btn-action btn-view-edit" href="{{route('empstates.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                  @endif
                                  @endif

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div></div>
</div>
</div>

</div>
</section>

@else
@if($userrights->emp_view_state_rights=='1')
<div class="content-header">
      <h1>State</h1>
  </div>
  <section class="content">
   
   <div class="row">
       <!--<div class="branch">Federal</div>-->
       <div class="col-md-12">
          <div class="box box-success">
             <div class="card">
                 <div class="col-md-12">
                    <div class="card-body">

                        <div class="add-btns">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{route('empstates.create')}}" style="float: inherit; margin-right:0;">Add New</a>
                            @else
                            @if($userrights->emp_add_state_rights=='1')
                            <a class="btn btn-primary" href="{{route('empstates.create')}}" style="float: inherit; margin-right:0;">Add New</a>
                            @else
                             <a class="btn btn-primary" href="#" data-toggle="modal" data-target="#UserrightsModal" style="float: inherit; margin-right:0;">Add New</a>
                            @endif
                            @endif

                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn btn-primary" href="{{ route('taxation.index') }}" style="float: inherit;">Add filing due date</a>
                            @else
                            @if($userrights->emp_add_state_rights=='1')
                            <a class="btn btn-primary" href="{{ route('taxation.index') }}" style="float: inherit;">Add filing due date</a>
                            @else
                             <a class="btn btn-primary" href="#" data-toggle="modal" data-target="#UserrightsModal" style="float: inherit;">Add filing due date</a>
                            @endif
                            @endif
                        </div>

                      <div class="table-responsive">
                          <table class="table table-hover table-bordered" id="example">
                             <thead>
                                <tr>
                                   <th style="text-align:center">#</th>
                                   <th style="text-align:center">State</th>
                                   <th>Short Name</th>
                                   <th>Name Of the Tax Authority</th>
                                   <th>Telephone</th>
                                   <th>Website</th>
                                   <th style="text-align:center">Action</th>
                               </tr>
                           </thead>
                           <tbody>
                            @foreach($price as $bus)
                            
                            <tr>
                               <td style="text-align:center">{{$loop->index + 1}}</td>
                               <td style="text-align:center">{{$bus->state_name}}</td>
                               <td>{{$bus->short_name}}</td>
                               <td>{{$bus->authority_name}}</td>	
                               <td>{{$bus->telephone}}</td>	
                               <td>{{$bus->website}}</td>	
                               <td style="text-align:center">
                               @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                  <a class="btn-action btn-view-edit" href="{{route('empstates.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                  @else
                                  @if($userrights->emp_edit_state_rights=='1')
                                  <a class="btn-action btn-view-edit" href="{{route('empstates.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                  @else
                                  <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-edit"></i></a>
                                  @endif
                                  @endif

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div></div>
</div>
</div>

</div>
</section>
@else
<h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
@endif  
@endif
</div>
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

<script>
$(document).ready(function() {
    var table = $('#example').DataTable( {
        dom: 'Bfrtlip',
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": 0
        } ],
        "order": [[ 0, 'asc' ]],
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

})
    } );
</script>

@endsection()