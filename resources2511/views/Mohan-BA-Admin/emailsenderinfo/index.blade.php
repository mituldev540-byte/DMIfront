@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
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

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 67% !important;

}

/* ==== */

div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

.dt-buttons {	margin-right: 100px;margin-bottom: 10px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px; position: relative; z-index: 1;}

@media (max-width: 991px) {
	.table-responsive{ overflow: hidden;}
	.table-responsive .table { display: block; overflow-x: auto;}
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
}
.main-content {
	padding: 10px 0;
}

div.dataTables_wrapper div.dataTables_info {
    padding-top: 0px;
    margin-left: 50px;
    white-space: nowrap;
}

</style>

<div class="main">

    <!-- MAIN CONTENT -->

    <section class="content-header">

              <h1>Email Sender Info<span style="float:right;">View / Edit</span></h1>

      </section>

    <div class="main-content">

        <div class="container-fluid">

        	<div class="panel">

				<div class="panel-heading">

                    <div class="box-header">

						<div class="col-md-12">

							<div class="row">

								<div class="add-btns">

									<a href="{{url('Ganesh-Admin/emailsenderinfo/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New</a>

								</div>

							</div>

					<div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable" style="width: 100%!important;">
							<thead>
							    <tr>
							        <th width="5%">No</th>
                                    <th width="11%">Subject</th>
                                    <th width="5%">Sender Email</th>
							        <th width="11%">Receiver Email</th>
							        <th width="7%" style="max-width:80px; min-width:80px;" class="noExport">Action</th>
						        </tr>
						    </thead>
							<tbody>
                            
							    @foreach($getProposal as $key => $proposal)
					
							    
							    <tr>
							        <td style="text-align:center">{{$key+1}}</td>
                                    <td style="text-align:left">{{$proposal->subject }}</td>
                                    
                                  <td style="text-align:left">{{$proposal->sendermail }}</td>
                                  
							        <td style="text-align:left">{{$proposal->receiveremail}}</td>
                                  
							        
							        <td style="text-align:center">
                                    <a class="btn-action btn-view-edit" href="{{route('Emailsenderinfo.edit', $proposal->id)}}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('Emailsenderinfo.destroy',$proposal->id) }}" method="post" style="display:none" id="delete-id-{{$proposal->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                    </form>
                                
                                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                    {event.preventDefault();document.getElementById('delete-id-{{$proposal->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
					                   <!--  <a class="btn-action btn-delete" href=""><i class="fa fa-trash"></i></a> -->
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
        var table = $('#sampleTable').DataTable( {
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
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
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