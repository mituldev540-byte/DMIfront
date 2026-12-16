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
    width: 29% !important;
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
.dt-buttons {margin-bottom: 10px;margin-right: 150px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1; right: 27px;}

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
</style>
<div class="main">
  <!-- MAIN CONTENT -->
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
                  <a href="{{url('/Ganesh-Admin/rules/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Rules </a>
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
                      <th style="text-align:center;">Title</th>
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
                                    <img src="{{ URL::s3_public_url('img/green.jpg') }}" alt="" width="25">
                                @else
                                    <img src="{{ URL::s3_public_url('img/red.jpg') }}" alt="" width="25">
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
                            <a class="btn-action btn-view-edit" href="{{ route('rules.edit', $sli->id) }}"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('rules.destroy', $sli->id) }}" method="post" style="display:none" id="delete-id-{{ $sli->id }}">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                            </form>
                            @if($sli->status != '2' && $rules_empdetails == 0)
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record?')) { event.preventDefault(); document.getElementById('delete-id-{{ $sli->id }}').submit(); } else { event.preventDefault(); }" href="#"><i class="fa fa-trash"></i></a>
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