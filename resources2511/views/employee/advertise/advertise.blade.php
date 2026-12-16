@extends('employee.employeelayouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
	.dt-buttons {
		text-align: right;
	}

	.pull-right-add {
		left: 65% !important;
	}

	.alert-success {
		color: #0f0f0f;
		background-color: #79c879;
		border-color: #3c763d;
	}

	<style>

	/*.content-wrapper{
    margin-top: 30px !important;
}*/
	.btn-block {
		width: 62% !important;
	}

	.btn-block {
		width: 100% !important;
	}

	.dt-button {
		width: 10% !important;
	}

	.dt-button img {
		width: 100% !important;
	}

	.pull-right-add {
		left: 78%;
	}

	.btn-primary {
		background-color: #52b6ef !important;
		border-color: #52b6ef !important;
	}

	.buttons-copy {
		display: none;
	}

	.dt-buttons {
    float: right;
    margin-bottom: 17px;
    margin-right: 206px;
    margin-top: 6px;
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
	}

	/* ===== */

	.new-addBtn {
		width: 200px;
		right: 15px;
		position: absolute;
			z-index: 9;
	}

	.dt-buttons {
		float: right;
		margin-bottom: 20px;
		margin-right: 208px;
		position: absolute;
		right: 0;
	}

	div#sampleTable3_paginate{
		    margin-top: 5px;
	}
</style>

<div class="main">
	<section class="content-header">
		<h1>List of Advertisement</h1>
	</section>
	<section class="main-content">
		<div class="ontainer-fluid">
			<div class="">

				<div class="panel">

					<div class="panel-body">
						<div class="panel-body-form">
							<div class="col-md-12">

								@if ( session()->has('success') )
								<div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
								@endif
								@if ( session()->has('error') )
								<div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
								@endif

								<div class="col-md-3 new-addBtn">
									<a href="{{route('empadvertise.create')}}" class="btn btn-primary btn-block add_new_emp">Add New Advertisement</a>
								</div>

							<div class="col-md-12">
								<div class="table-responsive">
									<table class="table table-hover table-bordered" id="sampleTable3">
										<thead>
											<tr>
												<th style="text-align:center;width:5%;">#</th>
												<th style="text-align:center;">Advertise Name</th>
												<th style="text-align:center;">Advertise Type</th>
												<th style="text-align:center;">Advertise Image</th>
												<th style="text-align:center;width:10%;" class="noExport">Action</th>
											</tr>
										</thead>
										<tbody>
											@foreach($advertises as $bus)
											<tr>
												<td style="text-align:center;">{{$loop->index + 1}}</td>
												<td>{{$bus->advertise_name}}</td>
												<td>{{$bus->type}}</td>
												<td><img src="{{ s3_public_url('advertiser/' . $bus->image_name) }}" alt="" class="main-image" width="100px" /></td>
												<td style="text-align:center;padding-left:0px;">
													<a class="btn-action btn-view-edit" href="{{route('empadvertise.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
													<form action="{{ route('empadvertise.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
														{{csrf_field()}} {{method_field('DELETE')}}
													</form>
													<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
</section>
</div>
<script>
$(document).ready(function() {
	var table = $('#sampleTable3').DataTable({
           
		   dom: 'Bfrtlip', 
		   "columnDefs": [{
			   "searchable": true,
			   "orderable": true,
			   "targets": 0
		   }],
	   "order": [
		   [1, 'asc']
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
	});
	   </script>
@endsection()