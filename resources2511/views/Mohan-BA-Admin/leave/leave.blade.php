@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

.fa-edit {

    color: #0f4cc5 !important;

    padding: 5px;

}
.panel .panel-body {
	padding-top: 5px;
	padding-bottom: 7px;
}
.panel {
	/* padding-bottom: 10px !important; */
	/* padding-top: 0px; */
}
.fa-trash {

    color: #ef1010 !important;

    padding: 5px;

}

.btn-view-edit,.btn-delete{

    background:transparent !important;

}



    .add_new_emp {

    margin: -5px 0 !important;

}

#sampleTable3_wrapper .dt-buttons{display:flex; flex-direction:row; justify-content:flex-end; align-items:center;}

#sampleTable3_wrapper .dt-buttons img{

    width:30px!important;

}

#sampleTable3_wrapper .dt-buttons{

    display:block !important;

    text-align:right;

}

.buttons-copy,.buttons-csv{

    display:none;

}

#sampleTable3_wrapper .dt-buttons{

    margin-top:0px;

}

.dt-buttons button{

     margin:0px!important; padding:0px 5px!important;

}

.panel-body-form{padding-top:5px!important;}
.dataTables_filter {
	margin-bottom: 10px;
}
.dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
}

td {
	white-space: nowrap;
}
@media (max-width:1038px) {
	.table-responsive:has(#sampleTable3leave) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#sampleTable3leave) table {
        display: block !important;
        overflow-x: auto !important;
    }
}
/* #customPagination {
  position: absolute;
  bottom: 812px;
  z-index: 10;
} */

#customPagination {
    /* margin-top: -32px !important; */
    float: right;
    margin-left: 0;
    margin-bottom: 10px;
    margin-right: 10px;
}

/* Screens ≤ 1599px */
@media (max-width: 1599px) {
  #customPagination {
    bottom: 770px;
  }
}

/* Screens ≤ 1325px */
@media (max-width: 1325px) {
  #customPagination {
    bottom: 770px;
  }
}

/* Screens ≤ 1284px */
@media (max-width: 1284px) {
  #customPagination {
    bottom: 735px;
  }
}

/* Screens ≤ 1265px */
@media (max-width: 1265px) {
  #customPagination {
    position: relative;
    width: 100%;
    text-align: right;
    margin-top: 10px;
    bottom: 0;
    right: 0;
  }
}

/* Screens ≤ 1024px */
@media (max-width: 1024px) {
  #customPagination {
    position: relative;
    left: 0;
    right: 0;
    bottom: 0;
    margin-bottom: 0;
    text-align: right;
  }
}

/* Screens ≤ 992px */
@media (max-width: 992px) {
  #customPagination {
    position: relative;
    right: 0;
    bottom: 2px;
    text-align: right;
  }

  #sampleTable3leave_length,
  #sampleTable3leave_info {
    width: 50% !important;
  }
}

/* Screens ≤ 480px */
@media (max-width: 480px) {
  #customPagination {
    position: relative;
    left: 0;
    right: auto;
    bottom: 0;
    margin: 0 !important;
    padding-left: 15px;
    text-align: left;
  }
}

/* Screens ≤ 430px */
@media (max-width: 430px) {
  #customPagination {
    position: relative;
    text-align: center;
    margin-top: 50px !important;
  }
}

</style>

<section class="content-header">

              <h1 class="panel-title">List of Leave Application</h1>

      </section>

    <div class="main">

      <!-- MAIN CONTENT -->

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

         

            <div class="panel-body">

              <div class="">

                <div class="">

                    <div class="row">

                     @if ( session()->has('success') )

                    <div class="col-md-12 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                    @endif

                    @if ( session()->has('error') )

                    <div class="col-md-12 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif  

                  </div>

                    <div class="row">

                        <div class="col-md-12">

                                <!-- <a class="btn btn-warning pull-right" style="color:#FFF;background:#e67300  !important;position: absolute;right: 0px;margin-right: 150px;margin-top: 4px;" href="{{url('/Ganesh-Admin/leave/create')}}">Add New</a> -->

                        </div>

                    </div>

                  <div class="table-responsive">

                      

                    <table class="table table-bordered" id="sampleTable3leave">

                      <thead>

                        <tr>

						                <th style="text-align:center;" width="5%">No.</th>

                            <th style="text-align:center;" width="11%">Employee</th>

                            <th style="text-align:center;" width="11%">Start Date</th>

                            <th style="text-align:center;" width="11%">End Date</th>

                            <th style="text-align:center;" width="10%">Total Days</th>

                            <th style="text-align:center;" width="30%">Reason</th>

                            <th style="text-align:center;" width="8%">Status</th>

                            <th style="text-align:center;" width="12%">Creation Date</th>

                            <th style="text-align:center;" width="10%" class="noExport">Action</th>

						</tr>

                      </thead>

                      <tbody>

                        <tr>

                            @foreach($leavedata as $leave)

                            <td style="text-align:center;">{{$loop->index+1}}</td>

                            <td>{{$leave->fname}} {{$leave->lname}}</td>

                            <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($leave->leavedate));?></td>

                            <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($leave->enddate));?> </td>

                            <td>{{$leave->leavedays}}</td>

                            <td>{!!$leave->reason!!}</td>

                            <td style="text-align:center;">@if($leave->status==0) <a href="#" class="btn btn-warning" style="padding: 6px 12px;">Pending</a> @elseif($leave->status==1) <a href="#" style="padding: 6px 12px;" class="btn btn-danger">Not Approved</a>  @else <a href="#" style="padding: 6px 12px;" class="btn btn-success">Approved</a> @endif</td>

                            <td style="text-align:center;"><?php echo date("m/d/Y", strtotime($leave->created_at));?></td>

                            <td style="text-align:center;width:10% !important;">

                                <a class="btn-action btn-view-edit" href="{{route('leave.edit', $leave->id)}}"><i class="fa fa-edit"></i></a>

                                <form action="{{ route('leave.destroy',$leave->id) }}" method="post" style="display:none" id="delete-id-{{$leave->id}}">

                                              {{csrf_field()}} {{method_field('DELETE')}}

                                              </form>                                        

                               <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$leave->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

                            </td>

                        </tr>

                        @endforeach

                      </tbody>

                    </table>
                    <!--  <div id="customPagination" style="">
                      <label for="pageInput">Page : &nbsp;</label>
                      <input type="number" id="pageInput" min="1" value="1" style="width:50px;">
                      <button id="goToPage">Go</button>
                    </div> -->
                    <div id="customPagination">
                      <label for="pageInput">Page : &nbsp;</label>
                      <input type="number" id="pageInput" min="1" value="1" style="width:50px;">
                      <button id="goToPage">Go</button>
                    </div>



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
     var table =$('#sampleTable3leave').DataTable({
      "dom": 'Bfrtlip',
      "pagingType": "input",
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4, 5, 6, 7]
        },
        {
          "searchable": true,
          "orderable": true,
          "targets": [0, 8]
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



