@extends('Agencyagent.layouts.app')
@section('main-content')

<style>

/*.content-wrapper{

    margin-top: 30px !important;

}*/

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



    .dt-button {

    width: 10% !important;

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

            <div class="panel-body">

              <div class="panel-body-form">

                 @if( session()->has('success') )

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                <div class="col-md-12">

                  <div class="row">

                    <div class="col-md-2 pull-right-add" style="z-index: 9; left: 87%;">

                      <a href="{{route('agentadmintask.create')}}" class="btn btn-primary btn-block">Add New</a>

                      <br>

                    </div>

                  </div>

                 

                </div>

                

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">

                      <thead>

                        <tr>

                            <th>No</th>

							<th>Priority</th>

							<th>Assign By</th>

							<th>Employee Name</th>

							<th>Subject</th>

							<th>Due Date</th>

							<th>Description</th>

							<th>Status</th>

							<th style="width:10%;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      

                      <tbody>

                            @foreach($task as $com)

                            <?php

                           $class= 'bregular';

                           ?>

                           @if($com->priority == 'Urgent')

                           <?php

                           $class= 'burgent';

                           ?>

                           @endif

                           @if($com->priority == 'Very Urgent')

                           <?php

                           $class= 'bvurgent';

                           ?>

                           @endif

								<tr>

									<td style="text-align:center;">{{$loop->index+1}}</td>

									<td class="{{$class}}">{{$com->priority}}</td>

									<td style="text-align:center;">@if($com->admin_id!=0) Admin @endif</td>

									

					                <td> 

									@foreach($emp as $com1) @if($com->employeeid==$com1->id) {{ucwords($com1->fname.' '.$com1->mname.' '.$com1->lname)}} @endif @endforeach</td>				

									

									<td>{{$com->title}}</td>

                                    <td style="text-align:center;">{{$com->duedate}}</td>

									<td>{!! $com->content !!}</td>

									

									<td> {{$com->work_status}}</td>

									<td style="padding:5px;text-align:center;">



										<a class="btn-action btn-view-edit" href="{{route('agentadmintask.edit',$com->id)}}"><i class="fa fa-edit"></i></a>

										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$com->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

                                        <form action="{{ route('agentadmintask.destroy',$com->id) }}" method="post" style="display:none" id="delete-id-{{$com->id}}">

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

        dom: 'Bfrtip',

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

        "order": [[ 1, 'desc' ]],

        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_copy.png">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                title: 'List of Admin Task',

                text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Admin Task',

                text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_csv.png">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Admin Task',

                text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_pdf.png">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_print.png">',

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



