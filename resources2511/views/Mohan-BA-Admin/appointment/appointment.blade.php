@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
    .content-header {
	position: relative;
	padding: 10px 15px 9px 15px;
}
#sampleTable4_wrapper > .dt-buttons {
	margin-right: 195px;
}
#sampleTable4_filter {
	margin-bottom: 10px;
}
#sampleTable4_wrapper > .dt-buttons {
	margin-right: 195px;
    /* margin-top: -5px; */
}
.btn.btn-primary.btn-block {
	margin-bottom: -30px;
}
.btn-action i{

    padding: 0px 4px;

}
.panel {
	padding-bottom: 5px !important;
	padding-top: 5px;
}
.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 70% !important;

}

    .dt-button {

    width: 10% !important;

}

.dt-button img {

    width: 100% !important;

}

.pull-right-add{

    left: 83%;

}

.btnDone {

  width: 100%;

  font-weight: bold;

  text-align: center;

  color: black;

  background-color: #3ffc00 !important;

  border:1px solid #3ffc00 !important;

}

.btn-primary {

    padding: 5px 12px!important;

    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);

    border: 1px solid #e2a616 ;

    color: #000!important;

    font-weight: bold;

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

.modal-header {

    display: flex;

    background: #ffff99 !important;

    text-align: center;

    border-bottom: 2px solid #369d03 !important;

}

.howtodopopup .form-group {

    margin-bottom: 10px!important;

    display: block!important;

}

.howtodopopup .form-group .form-control {

    width: 100%;

}

.modal-header button {

    float: right !important;

}

.modal-title {

    line-height: normal !important;

    font-weight: bold !important;

    width: 100%;

}

</style>

<div class="content-wramainpper">

          

     <!-- Content Header (Page header) -->

    

    <section class="content-header" style=" ">

     		        <h1>List of Appointment <span style="float:right;">Add / View / Edit</span></h1>

    </section>

    <!-- Main content -->

    <section class="content">

	

	<div class="panel">

	

		<div class="panel-body" style="padding: 0;">

			<div class="">

			     <div class="box-header" style="padding: 0;">

            

                <div class="box-tools pull-right" style="position: relative;margin-right: 0px;z-index:9999;">

                	<div class="table-title" style="">

						<a href="{{route('adminappointment.create')}}" class="btn btn-primary btn-block">Add New Appointment</a>

					</div>

              </div>

              

            

				<div class="col-md-12">

					

					@if ( session()->has('success') )

    <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                               @endif

					<div class="table-responsive">

						<table class="table table-hover table-bordered" id="sampleTable4">

							<thead>

								<tr>

							<th style="width: 46.7667px;">No</th>

							<th style="width: 186.233px;">Name</th>							

                            <th style="width: 358.283px;">Appointment Date</th>							

                            <th style="width: 290.25px;">Appointment Time</th>							

                            <th style="width: 265.133px;">With Whom</th>							

						    <th style="width: 97.333px;">Action</th>

								</tr>

							</thead>

							<tbody>

                                @foreach($appoinment as $appo)

                                    <tr>

                                        <td style="text-align:center;">{{$loop->index+1}}</td>

                                        <td>@foreach($employee as $emp) @if($appo->employee==$emp->id) {{$emp->fname}} {{$emp->lname}} @endif @endforeach</td>

                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($appo->startdate))}} <b>-</b> {{date('m/d/Y',strtotime($appo->enddate))}}</td>

                                        <td style="text-align:center;">{{$appo->starttime.'-'.$appo->endtime}}</td>

                                        <td style=""> @if($appo->client_type=='insurance_company') Insurance company @endif @if($appo->client_type=='agent_broker') Agent / Broker @endif @if($appo->client_type=='member') Member @endif</td>

                                        <td style="text-align:center;"><a class="btn-action btn-view-edit" href="{{route('adminappointment.edit' ,$appo->id)}}"><i class="fa fa-edit"></i></a>

										<form action="{{ route('adminappointment.destroy',$appo->id) }}" method="post" style="display:none" id="delete-id-{{$appo->id}}">

                                        {{csrf_field()}} {{method_field('DELETE')}}

                                        </form>

										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                        {event.preventDefault();document.getElementById('delete-id-{{$appo->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>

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

	  </section>	

<!--</div>-->

<script>

      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,5]

        }

     ],

        "order": [[ 1, 'asc' ]],

        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                title: 'List of Appointment',

                text:      '<img src="{{asset('/public/admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Appointment',

                text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Appointment',

                text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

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