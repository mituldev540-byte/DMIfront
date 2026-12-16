@extends('employee.employeelayouts.app')
@section('main-content')


<style>
	
div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
}

div.dataTables_wrapper div.dataTables_paginate {
    margin: 1px;
    white-space: nowrap;
    text-align: right;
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
#sampleTable3 tbody > tr > td:nth-child(2) {
	white-space: nowrap;
}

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
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px; position: relative; z-index: 1; right: -4px;}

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
    #sampleTable3who_length > label {
        float: unset;
    }
}
.main-content {
	padding: 10px 0;
}
.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate {
    width: 30%;
    margin-top: 5px !important;
}
</style>

<div class="main">

    <!-- MAIN CONTENT -->

    <section class="content-header">

              <h1>List of Holidays<span style="float:right;">View / Edit</span></h1>

      </section>

	  <div class="main-content">

<div class="container-fluid">

	<div class="panel">

		<div class="panel-body">

			<div class="panel-body-form">

		  <div class="col-md-12">

							<div class="row">

								<div class="add-btns">

									<a href="{{route('empholidays.create')}}" class="btn btn-primary add_new_emp" style="">Add New</a>

								</div>

							</div>



					<div class="table-responsive">

						<table class="table table-hover table-bordered" id="sampleTable3">

							<thead>

								<tr>

									<th style="text-align: center;width: 30px; min-width: 30px;">#</th>

									<th style="text-align: center;width: 800px;min-width: 800px;">Holiday Name</th>

									<th style="text-align: center;width: 19%;min-width: 60px;">Holiday Date</th>

                 					<th style="text-align: center;width: 70px;min-width: 70px;">Holiday Type</th>		

									<th style="text-align: center;width: 70px;min-width: 70px;" class="noExport">Action</th>

								</tr>

							</thead>

							<tbody> 


                                @foreach($price as $bus)

                          

								<tr>

									<td style="text-align:center;">{{$loop->index + 1}}</td>

									<td>{{$bus->holiday_name}}</td>

									<td  style="text-align:center;">{{ date('m/d/Y',strtotime($bus->holiday_date))}}</td>	                                     

									<td><?php if($bus->holiday_type==1){ echo "USA"; }else if($bus->holiday_type == 2){ echo "India"; }else if($bus->holiday_type == 3){ echo "World"; } ?></td>

									<td  style="text-align:center;padding:5px;text-align:center;">

										<a class="btn-action btn-view-edit" href="{{route('empholidays.edit', $bus->id)}}"style="margin: 5px;"><i class="fa fa-edit"style="margin: 0;"></i></a>

                                        <form action="{{ route('empholidays.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">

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