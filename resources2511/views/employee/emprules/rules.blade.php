@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<meta name="viewport" content="width=device-width, initial-scale=1">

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

  .main-content {
    padding: 10px 0;
  }
  .dataTables_filter {
    width: 40%;
    float: left;
    margin-top: 0px;
    margin-bottom: 10px;
  }

  .dataTables_length, .dataTables_info {
    width: 22% !important;
    display: inline-block;
    margin-bottom: 0px;
    text-align: right;
    vertical-align: top;
  }

  .dataTables_length, .dataTables_info {
    width: 22% !important;
    display: inline-block;
    margin-bottom: 0px;
    text-align: right;
    vertical-align: top;
}

  .alert-success {
    color: #0f0f0f;
    background-color: #79c879;
    border-color: #3c763d;
  }

  label {
    float: left;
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
    padding: 0px 10px !important;
  }

  /* === */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.dt-buttons {margin-bottom: 10px;margin-right: 140px;}
.add-btns {float: right;padding-right: 0px;margin-bottom: -32px;position: relative;z-index: 1; right: 28px;}

@media (max-width:1250px) {
  .table-responsive{overflow: hidden;}
  .table-responsive .table{display: block; overflow-x: auto;}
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

.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}


</style>
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>

<div class="main">
  <!-- MAIN CONTENT -->
  @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
  <section class="content-header">
    <h1>Rules / Resposibilty<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
  <div class="container-fluid">

<div class="panel">

    <div class="panel-body">

        <div class="panel-body-form">

            <div class="col-md-12">

              <div class="row">
                <div class="card-body col-md-4">
                  @if ( session()->has('success') )
                  <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                  @endif
                  @if ( session()->has('error') )
                  <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                  @endif
                </div>
              </div>

              <div class="row">
                <div class="add-btns">
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <a href="{{url('/employee/employeerules/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
                  @else
                      @if($userrights->emp_add_rules_rights=='1')
                      <a href="{{url('/employee/employeerules/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
                     
                      @endif
                      @endif
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable">
                  <thead>
                    <tr>
                      <th style="text-align:center;">#</th>
                      <th style="text-align:center;">Type</th>
                      <th style="text-align:center;">Whom</th>
                      <th style="text-align:center;">Subject / Title</th>
                      <th style="text-align:center;">Responsibility <br> Employee / User</th>
                      <th style="text-align:center;">Period</th>
                      <th style="text-align:center;">Date</th>
                      <th style="text-align:center;">Check / Uncheck</th>
                      <th style="text-align:center;">Is Confirm</th>
                      <th style="text-align:center;">Creation Date</th>
                      <th style="text-align:center;">Check Date</th>
                      <th style="text-align:center; min-width:90px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                 
              <tbody>
                   @foreach($homecontent as $sli)
                    @php
                        $rules_empdetails = DB::table('rules_employee_details')->where('rules_id', $sli->id)->count();
                        $username = $sli->employee_id ? DB::table('employees')->where('id', $sli->employee_id)->first() : null;
                    @endphp
                    <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td>{!! $sli->type !!}</td>
                        <td>{!! $sli->usertype !!}</td>
                        <td> <a href="{{ route('employeerules.edit', $sli->id) }}">{!! $sli->title !!}</a></td>
                        <td>
                            @if($username)
                                {{ ucfirst($username->fname) }} {{ ucfirst($username->mname) }} {{ ucfirst($username->lname) }}
                            @else
                                Employee / User
                            @endif
                        </td>
                        <td>{{ $sli->respon_type }}</td>
                        <td style="text-align:center;">{!! $sli->choose_date !!}</td>
                        <td style="text-align:center;">
                            @if($sli->usertype != 'All')
                                @if($sli->status == '2')
                                    <img src="{{s3_public_url('img/green.jpg') }}" alt="" width="25">
                                @else
                                    <img src="{{s3_public_url('img/red.jpg') }}" alt="" width="25">
                                @endif
                            @else
                                <a href="#myModalrulespopup{{ $sli->id }}" class="inlinebutton pull-right" data-toggle="modal" data-target="#myModalrulespopup{{ $sli->id }}" style="margin-right: 10px; width: 120px; font-weight: bold; padding: 5px 0 !important; border-radius:0px;">
                                    <i class="fa fa-eye"></i>
                                </a>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if($sli->usertype != 'All' && $sli->status == '2')
                                <input type="checkbox" id="updateaccess9" class="updateaccess{{ $sli->id }} Checked" name="updateaccess" value="Edit" onchange="isconfirm({{ $sli->id }})" {{ $sli->isconfirm ? 'checked style=pointer-events:none;position:inherit;' : 'style=position:inherit;' }}>
                            @endif
                        </td>
                        <td style="text-align:center;">{!! $sli->date !!}</td>
                        <td style="text-align:center;">{{ $sli->rulesdate }}</td>
                        <td style="">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn-action btn-view-edit" href="{{ route('employeerules.edit', $sli->id) }}" style="margin-left: 20px;"><i class="fa fa-edit"></i></a>
                            @else
                            @if($userrights->emp_edit_rules_rights == '1')
                            <a class="btn-action btn-view-edit" href="{{ route('employeerules.edit', $sli->id) }}" style="margin-left: 20px;"><i class="fa fa-edit"></i></a>
                            @endif
                            @endif
                            <form action="{{ route('employeerules.destroy', $sli->id) }}" method="post" style="display:none" id="delete-id-{{ $sli->id }}">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                            </form>
                            @if($sli->status != '2' && $rules_empdetails == 0)
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record?')) { event.preventDefault(); document.getElementById('delete-id-{{ $sli->id }}').submit(); } else { event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                @else
                                      @if($userrights->emp_delete_rules_rights == '1')
                                      <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record?')) { event.preventDefault(); document.getElementById('delete-id-{{ $sli->id }}').submit(); } else { event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                      @endif
                                      @endif
                            @else
                             <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="margin: 0;"><i class="fa fa-trash"></i></a>
                            @endif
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
  @else
  @if($userrights->emp_view_rules_rights == '1')

  <section class="content-header">
    <h1>Rules / Resposibilty<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="">
        <div class="box box-success">
          <div class="box-header">

            <div class="col-md-12">

              <div class="row">
                <div class="card-body col-md-4">
                  @if ( session()->has('success') )
                  <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                  @endif
                  @if ( session()->has('error') )
                  <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                  @endif
                </div>
              </div>

              <div class="row">
                <div class="add-btns">
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                <a href="{{url('/employee/employeerules/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
                  @else
                      @if($userrights->emp_add_rules_rights=='1')
                      <a href="{{url('/employee/employeerules/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
                      @endif
                      @endif
                  
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable">
                  <thead>
                    <tr>
                      <th style="text-align:center;">#</th>
                      <th style="text-align:center;">Type</th>
                      <th style="text-align:center;">Whom</th>
                      <th style="text-align:center;">Subject / Title</th>
                      <th style="text-align:center;">Responsibility <br> Employee / User</th>
                      <th style="text-align:center;">Period</th>
                      <th style="text-align:center;">Date</th>
                      <th style="text-align:center;">Check / Uncheck</th>
                      <th style="text-align:center;">Is Confirm</th>
                      <th style="text-align:center;">Creation Date</th>
                      <th style="text-align:center;">Check Date</th>
                      <th style="text-align:center; min-width:90px;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  
              <tbody>
                   @foreach($homecontent as $sli)
                    @php
                        $rules_empdetails = DB::table('rules_employee_details')->where('rules_id', $sli->id)->count();
                        $username = $sli->employee_id ? DB::table('employees')->where('id', $sli->employee_id)->first() : null;
                    @endphp
                    <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td>{!! $sli->type !!}</td>
                        <td>{!! $sli->usertype !!}</td>
                        <td>{!! $sli->title !!}</td>
                        <td>
                            @if($username)
                                {{ ucfirst($username->fname) }} {{ ucfirst($username->mname) }} {{ ucfirst($username->lname) }}
                            @else
                                FSC Employee / User
                            @endif
                        </td>
                        <td>{{ $sli->respon_type }}</td>
                        <td style="text-align:center;">{!! $sli->choose_date !!}</td>
                        <td style="text-align:center;">
                            @if($sli->usertype != 'All')
                                @if($sli->status == '2')
                                    <img src="{{s3_public_url('img/green.jpg') }}" alt="" width="25">
                                @else
                                    <img src="{{s3_public_url('img/red.jpg') }}" alt="" width="25">
                                @endif
                            @else
                                <a href="#myModalrulespopup{{ $sli->id }}" class="inlinebutton pull-right" data-toggle="modal" data-target="#myModalrulespopup{{ $sli->id }}" style="margin-right: 10px; width: 120px; font-weight: bold; padding: 5px 0 !important; border-radius:0px;">
                                    <i class="fa fa-eye"></i>
                                </a>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if($sli->usertype != 'All' && $sli->status == '2')
                                <input type="checkbox" id="updateaccess9" class="updateaccess{{ $sli->id }} Checked" name="updateaccess" value="Edit" onchange="isconfirm({{ $sli->id }})" {{ $sli->isconfirm ? 'checked style=pointer-events:none;position:inherit;' : 'style=position:inherit;' }}>
                            @endif
                        </td>
                        <td style="text-align:center;">{!! $sli->date !!}</td>
                        <td style="text-align:center;">{{ $sli->rulesdate }}</td>
                        <td style="">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                            <a class="btn-action btn-view-edit" href="{{ route('employeerules.edit', $sli->id) }}" style="margin-left: 20px;"><i class="fa fa-edit"></i></a>
                            @else
                            @if($userrights->emp_edit_rules_rights == '1')
                            <a class="btn-action btn-view-edit" href="{{ route('employeerules.edit', $sli->id) }}" style="margin-left: 20px;"><i class="fa fa-edit"></i></a>
                            @else
                               <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal" style="margin-left: 20px;"><i class="fa fa-edit"></i></a>
                            @endif
                            @endif
                            <form action="{{ route('employeerules.destroy', $sli->id) }}" method="post" style="display:none" id="delete-id-{{ $sli->id }}">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                            </form>
                            @if($sli->status != '2' && $rules_empdetails == 0)
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record?')) { event.preventDefault(); document.getElementById('delete-id-{{ $sli->id }}').submit(); } else { event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                @else
                                      @if($userrights->emp_delete_rules_rights == '1')
                                      <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record?')) { event.preventDefault(); document.getElementById('delete-id-{{ $sli->id }}').submit(); } else { event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
                                      @else
                                      <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
                                      @endif
                                      @endif
                            @endif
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
  @else

<h3>You have no access. Please ask administrator.</h3>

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
        var table = $('#sampleTable').DataTable({
            dom: 'Bfrtlip', 
            "columnDefs": [{
                "searchable": true,
                "orderable": true,
                "targets": 0
            }],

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
    });
            </script>
@endsection()