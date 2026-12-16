@extends('employee.employeelayouts.app')
@section('main-content')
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
    padding-top: 0px;
    border: 1px dotted #DDD;
    }
    .dataTables_length, .dataTables_info {
    width: 26% !important;
    display: inline-block;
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
}
div#sampleTable3who_info {
    vertical-align: top;
}
/* ==== */

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}

.dt-buttons {margin-bottom: 10px;margin-right: 90px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1; right: 25px;}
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
.main-content {
	padding: 10px 0;
}

div#sampleTable3who_paginate {
    margin-top: 9px !important;
    width: 40% !important;
}
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
              <h1> Who We Are<span style="float:right;">View / Edit / Add</span></h1>
      </section>
    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

                        <div class="col-md-12">
							<div class="row">
								<div class="add-btns" style="right: 0px !important;">
									<a href="{{route('empwhoweare.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New</a>
								</div>
							</div>
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="sampleTable3who">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;">#</th>
                                            <th style="text-align:center;width:80%;">Description</th>
                                            <th style="text-align:center;width:10%;" class="noExport">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($who as $bus)
                                    
                                        <tr>
                                            <td style="text-align:center;width:5%;">{{$loop->index + 1}}</td>
                                            <td>{{ str_replace(['<p>', '</p>', '&nbsp;'], '', $bus->description) }}</td>
                                            <td style="text-align:center;padding:5px!important;">
                                                <a class="btn-action btn-view-edit" href="{{route('empwhoweare.edit', $bus->id)}}" style="margin: 11px;"><i class="fa fa-edit" style="margin: 0;"></i></a>
                                                <form action="{{ route('empwhoweare.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                                {{csrf_field()}} {{method_field('DELETE')}}
                                                </form>
                                                
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                    {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""style="margin: 0;"><i class="fa fa-trash"></i></a>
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
       "columns": [
                      { "width": '1%' },
                     { "width": '45%' },
                     { "width": '5%' },
                     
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
})
</script>
	
@endsection()