@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
@endphp
<style>
td {
    white-space: nowrap;
}
    .dataTables_length, .dataTables_info {
        width: 26% !important;
        display: inline-block;
    }

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 70% !important;

}

.btn-block {

    width: 62% !important;

}

.btn-block {

    width: 72% !important;

}

.dt-button img {

    width: 100% !important;

}

.pull-right-add{

    left: 81%;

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

/* ===== */
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 8px;
}

div.dataTables_wrapper div.dataTables_filter input {
	width: 205px !important;
}

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

div.dataTables_wrapper div.dataTables_filter label {display: flex;	align-items: center;}
.dt-buttons {
	margin-right: 130px;
	/* margin-top: -5px; */
}
.dt-button img {width: 25px !important;}
.add-btn {	float: right;	margin-bottom: -32px;	position: relative;	z-index: 1;}
.add-btn > a {min-width: 120px;}

@media (max-width:1150px) {
    .table-responsive { overflow: hidden;}
    .table-responsive .table {display: block; overflow-x: auto;}
}
@media (max-width:650px) {
    .dt-buttons {margin-right: 0px;}
    .add-btn {margin-bottom: 10px;}
}
@media (max-width:500px) {
    .dt-buttons {width: 100%;}

}

</style>

<style>

   .bregular {

      background-color:#fef99b;

   }

   .burgent {

      background-color:#fd9800;

   }

   .bvurgent {

      background-color:#f55d1e;

   }

   .error {

      color:red;

   }

   </style>

<!-- MAIN -->

    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1>List of Task<span style="float:right;">View / Edit</span></h1>

            </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body" style="padding:0;">

              <div class="">

                 @if( session()->has('success') )

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                <div class="col-md-12">
                  <div class="add-btn">
                      <a href="{{route('admintask.create')}}" class="btn btn-primary" style="margin-right: 0;">Add New</a>
                  </div>
                </div>

                

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">

                      <thead>

                        <tr>

                            <th style="width: 26.0625px;">No</th>

                            <th style="width: 66.8438px;">Creation Date</th>

							<th style="width: 66.8438px;">Priority</th>

							<th style="width: 71.9375px;">Employee / User</th>

                            <th style="width: 71.9375px;">For Whom</th>

							<th style="width: 114.438px;">Subject</th>

							<th style="width: 95.375px;">Send By</th>

							<th style="width: 107.609px;">Status</th>

                            <th style="width: 179.906px;">Due Date</th>

							<th style="width: 77.0781px;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      

                      <tbody>

                            @foreach($task as $com)

                            <?php 
                                $color = DB::table('general_settings')->first();
                                $class = '';
                                if($com->priority == "Regular") {
                                    $class = $color->Regular;
                                } else if($com->priority == "Very Urgent") {
                                    $class = $color->veryurgent;
                                } else if($com->priority == "Urgent") {
                                    $class = $color->Urgent;
                                }?>

								<tr>

									<td style="text-align:center;">{{$loop->index+1}}</td>

                                    <td style="text-align: center;">@if($com->created_at!='') {!! date('m-d-Y',strtotime($com->created_at)) !!} <br> {{$com->time}}@endif</td>

									<td style="background-color:{{$class}};">{!! $com->priority !!}</td>

                                        <td>

                                            @foreach($emp as $com1) @if($com->employeeid==$com1->id) {{ucwords($com1->fname.' '.$com1->mname.' '.$com1->lname)}} @endif @endforeach</td>
                                            <?php $insurancecompany = DB::table('insurancecompany')->where('id', $com->insurance_company)->first();
                                            $agent = DB::table('agents')->where('id', $com->insurance_company)->first();
                                            $member = DB::table('customers')->where('id', $com->insurance_company)->first(); ?>
                                        <td>
                                            @if ($com->whone == 'Insurance Company') 

                                                @if (!is_null($insurancecompany))
                                                <a href="{{ url('Ganesh-Admin/insurance/' . $insurancecompany->id . '/edit') }}">
                                                    {{ $insurancecompany->insuranceid ?? '' }} <br> Insurance Company  
                                                    ({{ $insurancecompany->company_name ?? '' }})
                                                </a>
                                            @endif

                                            @elseif ($com->whone == 'Agent / Agency')
                                                @if (!is_null($agent))
                                                <a href="{{ url('Ganesh-Admin/agent/' . $agent->id . '/edit') }}">
                                                {{$agent->agent_id ?? ''}} <br> Agent
                                                ({{$agent->fname ?? ''}} {{$agent->lname ?? ''}})
                                                </a>
                                                @endif

                                                @elseif ($com->whone == 'Member')
                                                @if (!is_null($member))
                                                <a href="{{ url('Ganesh-Admin/customer/' . $member->id . '/edit') }}">
                                                {{$member->filename ?? ''}} <br> Member
                                                ({{$member->fname ?? ''}} {{$member->lname ?? ''}})
                                                </a>
                                                @endif

                                                @else
                                                Other
                                                ({{$com->insurance_company ?? ''}})

                                                @endif
                                      
                                               
                                            </td>
                                           
                                        <td>{{$com->title}}</td>
                                        <?php $employee = DB::table('employees')->where('id', $com->employeeid)->first(); ?>
                                          

                                        <td>
                                        @if($com->admin_id)
                                            @if($com->admin_id==Auth::user()->id) {{Auth::user()->first_name.' '.Auth::user()->last_name}} @endif
                                            @else
                                            {{ $employee->nametype ?? '' }} {{ $employee->fname ?? '' }} {{ $employee->lname ?? ''}}
                                            @endif

                                            @foreach($emp as $com1)
                                                  @if(isset($com1->name)){{ ucwords($com1->name) }}@endif
                                                
                                            @endforeach
                                            </td>

                                        @php
                                            $color = DB::table('general_settings')->first();

                                                $todaywork = DB::table('todays_work')->where('emp_id',$com->employeeid)->where('clientid',$com->insurance_company)->where('type',$com->title)->orderby('id','desc')->first();

                                                $status = "";

                                                if(isset($todaywork)) {
                                                if($todaywork->work_status == null) {
                                                $status = "Work Started";
                                                    $colorcode = ' #FFFF00 !important;';
                                                }else if($todaywork->work_status == 'Work Under Process') {
                                                    $status = "Work Under Process";
                                                    $colorcode = '#5b67a4 !important;';
                                                }elseif($todaywork->work_status == 'Work Hold') {
                                                    $status = "Work Hold";
                                                    $colorcode = '#5b67a4 !important;';
                                                }  elseif($todaywork->work_status == 'Discussion') {
                                                    $status = "Discussion";
                                                    $colorcode = '#5b67a4 !important;';
                                                }elseif($todaywork->work_status == 'Ready for Cheked') {
                                                    $status = "Done";
                                                    $colorcode = $color->Work_Status_done;
                                                }else{
                                                    $status = '';
                                                    $colorcode='';
                                                }
                                                        
                                                } else {
                                                    if($com->status == 1) {
                                                        $status = "Send";
                                                        $colorcode = $color->Work_Status_ColorPlaningsend;
                                                    } elseif($com->status == 2) {
                                                        $status = "Received";
                                                        $colorcode = $color->Work_Status_ColorPlaningsend;
                                                    } elseif($com->status == 3) {
                                                        $status = "On Hold";
                                                        $colorcode = $color->Work_Status_ColorWork_Hold;
                                                    } elseif($com->status == 4) {
                                                        $status = "Under Process";
                                                        $colorcode = $color->Work_Status_ColorWork_U_P;
                                                    } elseif($com->status == 5) {
                                                        $status = "Waiting";
                                                        $colorcode = $color->Work_Status_ColorPlaningwaiting;
                                                    } elseif($com->status == 6) {
                                                        $status = "Done";
                                                        $colorcode = $color->Work_Status_done;
                                                    }else{
                                                        $colorcode='';
                                                    }
                                                }
                                            @endphp


                                        <td style='background:{{$colorcode}} !important;border:1px solid !important;'>{{$status}}</td>

                                        <td style="text-align: center; width: 10%">@if($com->duedate!='') {!! date('m/d/Y',strtotime($com->duedate)) !!}@endif</td>

									<td style="padding:5px;text-align:center;">



										<a class="btn-action btn-view-edit" href="{{route('admintask.edit',$com->id)}}"style="margin: 0;"><i class="fa fa-edit"style="margin: 0;"></i></a>

										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href="" style="margin: 0;"><i class="fa fa-trash"></i></a>

                                        <form action="{{ route('admintask.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">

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

<script>

  $(document).ready(function() {

    var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4,5,6,7]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,8]

        }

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

$('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

    

     table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

      table

        .columns(7)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();

  });

  </script>

@endsection()



