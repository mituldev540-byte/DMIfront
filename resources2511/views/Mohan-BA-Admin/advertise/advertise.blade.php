@extends('Mohan-BA-Admin.layouts.app')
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


	/*.content-wrapper{
    margin-top: 30px !important;
}*/
	.btn-block {
		width: 62% !important;
	}

	.btn-block {
		width: 100% !important;
	}

	.dt-button img {
		width: 25px !important;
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

	/* === */


	div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
	div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
	.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
	table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
	.add-btns {float: right;margin-bottom: -32px;padding-right: 15px;position: relative; z-index: 1;}
	.dt-buttons {margin-right: 200px; margin-bottom: 10px;}

	@media (max-width:991px) {
		.table-responsive{overflow: hidden;}
		.table-responsive .table{display: block; overflow-x: auto;}
	}

	@media (max-width:550px) {
		.dataTables_filter{width: 100%;}	
	}

	@media (max-width:400px) {
		.add-btns {margin-bottom: 10px;}
		.dt-buttons {margin-right: 0;}
	}

</style>



<section class="content-header">
	<h1>List of Advertisement</h1>
</section>
<div class="content">
	<div class="">

		<div class="panel">

			<div class="panel-body">
				<div class="panel-body-form">
					<div class="col-md-12">
						<div class="row">
							@if ( session()->has('success') )
							<div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
							@endif
							@if ( session()->has('error') )
							<div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
							@endif

						</div>
						<div class="row">
							<div class="add-btns">
								<a href="{{route('advertise.create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">Add New Advertisement</a>
							</div>
						</div>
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
										<td>
											

											@php
												$imageUrl = 'https://dmiproject.s3.amazonaws.com/public_main/advertiser/' . $bus->image_name;
											@endphp

										
											<img
												src="{{ $imageUrl }}"
												alt=""
												class="main-image"
												width="100px"
											>
										</td>
										<td style="text-align:center; display: flex; justify-content: center;">
											<a class="btn-action btn-view-edit" href="{{route('advertise.edit', $bus->id)}}"style="margin: 0;"><i class="fa fa-edit"style="margin: 0;"></i></a>
											<form action="{{ route('advertise.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
												{{csrf_field()}} {{method_field('DELETE')}}
											</form>
											<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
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
<script>
$(document).ready(function() {
	var table2 = $('#').DataTable({
           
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