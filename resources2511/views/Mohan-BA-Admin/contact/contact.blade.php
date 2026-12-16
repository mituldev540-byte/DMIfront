@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
@endphp
<!-- MAIN -->
<style>

  .btn-group-sm>.btn,
  .btn-sm {
    padding: 0px 18px;
  }

  .btn-block {
    width: 72% !important;
  }

  .pull-right-add {
    left: 64% !important;
  }
</style>
<style>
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

  .btn-success,
  .btn-primary {
    padding: 5px 11px !important;
  }

  .btn-success,
  .btn-primary {
    line-height: 1;
  }

  div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
  div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
  .dt-buttons img {width: 25px;}
  .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
  table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

  @media (max-width:550px) {
    .dataTables_filter {width: 100%;}
  }

  div#sampleTable_filter{
        margin-bottom: 7px;
  }

</style>
<div class="main">
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1 class="panel-title">List of Contact Us Inquiry<span style="float:right;">Add / View / Edit</span></h1>
  </section>
  <div class="main-content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-body">
          <div class="panel-body-form">

            <div class="col-md-12">

              <div class="row">
                @if ( session()->has('success') )
                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
                @endif
                @if ( session()->has('error') )
                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                @endif
              </div>

            </div>

            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable">
                  <div class="col-md-3 pull-right-add">

                  </div>
                  <thead>
                    <tr>
                      <th style="text-align:center;width: 149.422px;">Date / Time</th>
                      <th style="text-align: center;width: 361.469px;">Name</th>
                      <th style="text-align:center;">Email</th>
                       <th style="text-align:center;">Telephone</th>
                      
                      <th style="text-align:center;" class="noExport">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @foreach($contact_inquiry as $inquiry)
                    <?php
                    $bannedemail = DB::table('banned_emails')->where('email', '=', $inquiry->email)->count();
                    ?>
                    @if($bannedemail == 0)
                    <tr>
                      <td>{{date('m/d/Y H:i:s',strtotime($inquiry->created_at))}}</td>
                      <td>{{$inquiry->fullname}}</td>
                      <td>{{$inquiry->email}}</td>
                      <td>{{$inquiry->phone_no}}</td>
                      
                      <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                        <?php
                        if ($bannedemail > 0) {

                        ?>
                          <a onclick="return confirm('Are you sure to Un bann this Email?')" class="on-default view-row btn btn-sm btn-danger" style="min-width:0px !important;height: 26px;" href="{{route('contactus.bannedcontact',[$inquiry->id,'unban',$inquiry->email])}}">
                            <i class="fa fa-lock" title="Banned"></i>
                          </a>
                        <?php
                        } else {
                        ?>
                          <a onclick="return confirm('Are you sure to bann this Email?')" class="on-default view-row btn btn-sm btn-success" style="min-width:0px !important;height: 26px;" href="{{route('contactus.bannedcontact',[$inquiry->id,'ban',$inquiry->email])}}">
                            <i class="fa fa-unlock" title="Un Banned"></i>
                          </a>
                        <?php
                        }
                        ?>
                        <a class="btn-action btn-view-edit" href="{{route('contact.edit',$inquiry->id)}}"><i class="fa fa-edit"></i></a>
                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                  {event.preventDefault();document.getElementById('delete-id-{{$inquiry->id}}').submit();} else{event.preventDefault();}" href="{{route('inquiry.destroy',$inquiry->id)}}"><i class="fa fa-trash"></i></a>
                        <form action="{{ route('inquiry.destroy',$inquiry->id) }}" method="post" style="display:none" id="delete-id-{{$inquiry->id}}">
                          {{csrf_field()}} {{method_field('POST')}}
                        </form>



                      </td>
                    </tr>
                    @endif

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
                "order": [[0, 'asc']],
                buttons: [

                {

                    extend:    'excelHtml5',

                    title: 'List of Ratings',

                    text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',

                    titleAttr: 'Excel',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend:    'csvHtml5',

                    title: 'List of Ratings',

                    text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                    titleAttr: 'CSV',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend:    'pdfHtml5',

                    title: 'List of Ratings',

                    text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                    titleAttr: 'PDF',

                    exportOptions: {

                        columns: "thead th:not(.noExport)"

                    }

                },

                {

                    extend:    'print',

                    text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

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