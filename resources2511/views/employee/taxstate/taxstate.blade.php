@extends('employee.employeelayouts.app')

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
</style>
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
        <h1>County<span style="float:right;">View / Edit</span></h1>
      </section>
    <div class="main-content">
        <div class="container-fluid">
        	<div class="panel">

				<div class="panel-body">
                    <div class="panel-body-form">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-2 pull-right-add">
									<a href="{{route('emptaxstate.create')}}" class="btn btn-primary btn-block add_new_emp">Add New</a>
								</div>
							</div>

					<div class="table-responsive">
						<table class="table table-hover table-bordered" id="sampleTable3">
							<thead>
								<tr>
									<th style="text-align:center;width:5%;">#</th>
									<th style="text-align:center;" style="text-align:center;" style="text-align:center;" style="text-align:center;">State</th>
									<th style="text-align:center;" style="text-align:center;" style="text-align:center;">County</th>
                 					<th style="text-align:center;" style="text-align:center;">County Code</th>		
									<th style="text-align:center;width:10%;" class="noExport">Action</th>
								</tr>
							</thead>
							<tbody>
                                @foreach($price as $bus)
                          
								<tr>
									<td style="text-align:center;">{{$loop->index + 1}}</td>
									<td>{{$bus->state}}</td>
									<td>{{$bus->county}}</td>	                                     
									<td>{{$bus->countycode}}</td>
									<td  style="text-align:center;padding:5px !important;">
										<a class="btn-action btn-view-edit" href="{{route('emptaxstate.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                        <form action="{{ route('emptaxstate.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>
                                        
										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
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

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#sampleTable3').DataTable({
                dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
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

	text:      '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',

	titleAttr: 'Excel',

	exportOptions: {

		columns: "thead th:not(.noExport)"

	}

},

{

	extend:    'csvHtml5',

	title: 'List of Ratings',

	text:      '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',

	titleAttr: 'CSV',

	exportOptions: {

		columns: "thead th:not(.noExport)"

	}

},

{

	extend:    'pdfHtml5',

	title: 'List of Ratings',

	text:      '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',

	titleAttr: 'PDF',

	exportOptions: {

		columns: "thead th:not(.noExport)"

	}

},

{

	extend:    'print',

	text:      '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',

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