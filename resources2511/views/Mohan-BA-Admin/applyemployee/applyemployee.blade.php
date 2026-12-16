@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style type="text/css">
	.alert-success {
		color: #0f0f0f;
		background-color: #79c879;
		border-color: #3c763d;
	}

	.buttons-copy {
		display: none;
	}

/* ===== */
table.dataTable {
	border-collapse: collapse !important;
}
	.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
	table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
	div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
	div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
	.dt-buttons img {	width: 25px;}
	#sampleTable3_filter {
	margin-bottom: 10px;
}
.dataTables_filter {
	margin-bottom: 10px;
}
.dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
}
#customPagination {
	margin-bottom: 10px;
	position: absolute;
	left: auto;
	right: 320px;
	bottom: 0px;
}
@media (max-width:1265px) {
  #customPagination {
position: relative;
        text-align: right;
        margin-top: 11px;
        left: auto;
        right: 10px;
        bottom: 29px;
  }
}
@media (max-width:992px) {
  #customPagination {
      right: 280px;
      bottom: 2px;
    }
    #sampleTable4new_length {
      width: 50% !important;
    }
    #sampleTable4new_info {
      width: 50% !important;
    }
}
@media (max-width:1024px) {
  
  #customPagination {
    margin-bottom: 0px;
    position: relative;
    left: 0;
    right: 0;
    bottom: 0;
  }
}
@media (max-width:767px) {
    #customPagination {
      margin-bottom: 0px;
      position: relative;
      left: 0;
      bottom: 0;
      margin-right: 10px;
      text-align: left;
    }
  }
  @media (max-width:480px) {
    #customPagination {
      right: auto;
      bottom: 0px;
      margin: 0 !important;
      left: 0;
      padding-left: 15px;
    }
  }
  @media (max-width:430px) {
    #customPagination {
      text-align: center;
      margin-top: 50px !important;
      position: inherit;
    }
  }

</style>


<section class="content-header">
	<h1>List of Candidate</h1>
</section>
<div class="content">
	<div class="container-fluid">

		<div class="panel">

			<div class="panel-body"style="padding: 0;">
				<div class="">
					<div class="col-md-12">
						<div class="row">
							@if ( session()->has('success') )
							<div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
							@endif
							@if ( session()->has('error') )
							<div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
							@endif
							<!--<div class="table-search"> 
				<div class="col-md-4">
				<div class="input-group search_box">
				<input type="text" value="" class="form-control" placeholder="Search...">
				<span class="input-group-btn"><button type="button" class="btn btn-primary">Go</button></span>
				</div>
				</div>
				<div class="col-md-5 pull-right">
				<div class="table-search-icon">
				<div class="row">
				<div class="col-md-3">
				<a href="#"><img src="{{ asset('admincss/img/icon_copy.png') }}" alt="" /></a>
				</div>
				<div class="col-md-3">
				<a href="#"><img src="{{ asset('admincss/img/icon_csv.png') }}" alt="" /></a>
				</div>
				<div class="col-md-3">
				<a href="#"><img src="{{ asset('admincss/img/icon_pdf.png') }}" alt="" /></a>
				</div>
				<div class="col-md-3">
				<a href="#"><img src="{{ asset('admincss/img/icon_print.png') }}" alt="" /></a>
				</div>
				</div>
				</div>
				</div>
				</div>-->
						</div>
						<div class="row">
							<div class="col-md-3 pull-right">

							</div>
						</div>
					</div>
					<div class="col-md-12">
						<div class="table-responsive">
							<table class="table table-bordered" id="sampleTable3new">
								<thead>
									<tr>
										<th style=" width: 5%;min-width: 5%;"># </th>
										<th style=" width: 35%;min-width: 35%;">Candidate Name</th>
										<th style="text-align: center; width: 25%;min-width: 25%;">Email ID</th>
										<th style="text-align: center; width: 10%;min-width: 10%;">Telephone</th>
										<th style="text-align: center; width: 15%;min-width: 15%;">Status</th>
										<th style="text-align: center; width: 10%;min-width: 10%;" class="noExport">Action</th>
									</tr>
								</thead>
								<tbody>
									@foreach($emp as $com)
									<tr>
										<td>{{$loop->index+1 }}</td>
										<td>{{$com->fname}}</td>
										<td>{{$com->email}}</td>
										<td style="text-align: center;">{{$com->telephone1}}</td>
										<!--<td> Active </td>-->
										<td>@if($com->status==1)<a class="action_btn btn_edit" href="">Active</a> @else <a class="action_btn btn-delete" href="">Inactive</a> @endif</td>
										<td style="display: flex; justify-content: center; margin-bottom: 10px;">
											<a class="btn-action btn-view-edit" href="{{route('employee.edit',$com->id)}}" style="margin: 0;"><i class="fa fa-edit"></i></a>
											<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
				                                {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="{{route('employee.destroy',$com->id)}}"><i class="fa fa-trash"></i></a>
											<form action="{{ route('employee.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">
												{{csrf_field()}} {{method_field('DELETE')}}
											</form>
										</td>
									</tr>
									@endforeach
								</tbody>
							</table>
							<div id="customPagination" style="">
							<label for="pageInput">Page : &nbsp;</label>
							<input type="number" id="pageInput" min="1" value="1" style="width:50px;">
							<button id="goToPage">Go</button>
							</div>
						</div>
					</div>
					<!--<div class="col-md-12">
				<div class="row">
				<div class="col-md-4">
				<div class="dataTables_info" id="sampleTable3_info" role="status" aria-live="polite">Showing 1 to 4 of 4 entries</div>
				</div>
				<div class="col-md-8">
				<nav aria-label="Page navigation example " class="pull-right">
				<ul class="pagination">
				<li class="page-item"><a class="page-link" href="#">Previous</a></li>
				<li class="page-item"><a class="page-link" href="#">1</a></li>
				<li class="page-item"><a class="page-link" href="#">2</a></li>
				<li class="page-item"><a class="page-link" href="#">3</a></li>
				<li class="page-item"><a class="page-link" href="#">Next</a></li>
				</ul>
				</nav>
				</div>
				</div>
				</div>-->
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<script>
$(document).ready(function() {
     var table =$('#sampleTable3new').DataTable({
      "dom": 'frtlip',
      "pagingType": "input",
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4]
        },
        {
          "searchable": true,
          "orderable": true,
          "targets": [0, 5]
        }
      ],
	  buttons: [{
                    extend: 'copyHtml5',
                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_copy.png">',
                    titleAttr: 'Copy',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_csv.png">',
                    titleAttr: 'CSV',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_pdf.png">',
                    titleAttr: 'PDF',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                },
                {
                    extend: 'print',
                    text: '<img src="https://domyinsurance.com/live/public/admincss/img/icon_print.png">',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: "thead th:not(.noExport)"
                    }
                }
            ],
      pagingType: 'full_numbers',
      lengthMenu: [10, 25, 50, 100],
      pageLength: 10, // Default number of records per page
    });
    $('#goToPage').on('click', function() {
      var page = $('#pageInput').val();
      if (page > 0) {
        table.page(page - 1).draw('page');
      }
    });
  });
</script>

@endsection()