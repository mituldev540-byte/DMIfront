@extends('employee.employeelayouts.app')
@section('main-content')
<!-- MAIN -->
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
.dataTables_length, .dataTables_info {
    width: 26% !important;
    display: inline-block;
}
.dt-buttons{
    display:none !important;
}
.pull-right-add {
    position: absolute;
    left: 83%!important;
    z-index: 9;
}
label{float:left;}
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
    padding: 0px 10px!important;
}

/* ===== */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.add-btns {float: right; right: 15px;}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
.dataTables_info {
	float: unset;
	margin-bottom: 0px;
	text-align: right;
	vertical-align: top;
}
@media (max-width:1300px) {
  .table-responsive{overflow: hidden;}
  .table-responsive .table {display: block; overflow-x: auto;}
}

@media (max-width:550px) {
  .dataTables_filter{width: 100%;}
  .add-btns{margin-bottom: 10px;}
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

.panel-title {
    font-size: 22px;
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
  <!-- MAIN CONTENT -->
  <section class="content-header">
    <h1 class="panel-title"> Terms & Condition / Agreement<span style="float:right;">View / Edit</span></h1>
  </section>
  <div class="main-content">
  <div class="container-fluid">
          
          <div class="panel">

              <div class="panel-body">

                  <div class="panel-body-form">

                <div class="col-md-12">
              <div class="row">
               @if ( session()->has('success') )
               <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
               @endif
             </div>
           </div>
           <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered" id="sampleTable3who" style="margin-top: 40px !important;">
                <div class="add-btns">
                  <a href="{{url('/employee/emptermsagreement/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0; min-width:100px;">Add</a>
                </div>
                <thead>
                  <tr>
                    <th style="text-align:center;width:5% !important;" ># </th>  
                    <th style="text-align:center;">Title</th>
                    <th style="text-align:center; min-width:600px;">Description</th>
                    <th style="text-align:center;">Panel Name</th>
                    <th style="text-align:center;">Location</th>
                    <th style="text-align:center;width:7% !important;" class="noExport">Action</th>
                  </tr>
                </thead>
                <tbody>
                 @foreach($termsagreement as $terms)
                 <tr>
                  <td style="text-align:center;padding: 10px 0px;">{{$loop->index+1}}</td>    
                  <td>{{$terms->title}}</td>
                  <td>{{$terms->description}}</td>
                  <td>{{$terms->panel_title}}</td>
                  <td>{{$terms->location}}</td>
                  <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                    <a class="btn-action btn-view-edit" href="{{route('emptermsagreement.edit',$terms->id)}}" style=""><i class="fa fa-edit"></i></a>
                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                    {event.preventDefault();document.getElementById('delete-id-{{$terms->id}}').submit();} else{event.preventDefault();}" href="{{route('emptermsagreement.destroy',$terms->id)}}" style="margin: 0;"><i class="fa fa-trash"></i></a>
                    <form action="{{ route('emptermsagreement.destroy',$terms->id) }}" method="post" style="display:none" id="delete-id-{{$terms->id}}">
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
    <script type="text/javascript">
  
  $(document).ready(function() {
    $('#sampleTable3who').DataTable( {
        dom: 'Bfrtlip',
        "oLanguage": { "sSearch": "Search" },
        "autoWidth": false,
     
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
})
</script>
    @endsection()

