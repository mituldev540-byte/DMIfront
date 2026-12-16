@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
  #customPagination {
	margin-bottom: 10px;
	position: absolute;
	left: auto;
	right: 320px;
	bottom: 0px;
}
.dataTables_length, .dataTables_info {
	width: 22% !important;
	display: inline-block;
}
.dt-buttons {
	margin-right: 110px;
}
.panel .panel-heading, .panel .panel-body, .panel .panel-footer {
	padding-left: 7px;
	padding-right: 7px;
}
.panel .panel-body {
	padding-top: 0px;
	padding-bottom: 0px;
}
    .pull-right-add {

    position: absolute;

    left: 62%;

    z-index: 9;

}

.buttons-copy{

    display:none;

}

.fa-edit{

    color: #0f4cc5 !important;

    padding:10px;

}

.fa-trash{

    color: #ef1010 !important;

    padding:10px;

}

/* ============== */
#sampleTable4_wrapper > .dt-buttons {
	margin-right: 110px;
}

.panel {
	padding-bottom: 0px !important;
	padding-top: 0px;
}


div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.hiring-btn {position: absolute;right: 15px;	top: 0px;z-index: 1;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
td {
	white-space: nowrap;
}
@media (max-width:1260px) {
  .table-responsive:has(#sampleTable4new) {
      overflow-x: hidden !important;
  }

  .table-responsive:has(#sampleTable4new) table {
      display: block !important;
      overflow-x: auto !important;
  }
}
@media (max-width:1265px) {
    div#sampleTable4new_paginate {
        WIDTH: 58% !important;
    }
    .dataTables_length, .dataTables_info{
      width:36% !important;
    }
    #customPagination {
      margin-bottom: 0px;
      position: relative;
      left: 0;
      right: 0;
      bottom: 0;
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

@media (max-width:707px) {
  .table-responsive:has(#sampleTable4) {
      overflow-x: hidden !important;
    }

    .table-responsive:has(#sampleTable4) table {
      display: block !important;
      overflow-x: auto !important;
    }
}

@media (max-width:420px) {
   .panel-body {
      /* margin-top: 220px !important; */
      margin-top: 0px !important;
      padding:0;
   }
}
@media only screen and (min-width: 421px) and (max-width: 768px) {
  .panel-body {
    /* margin-top: 140px !important; */
    margin-top: 0px !important;
  }
}
@media (max-width:550px) {
  .hiring-btn {	position: unset;width: 150px;margin-left: auto;margin-bottom: 15px;margin-right: 15px;}
}
#sampleTable4_filter {
	margin-bottom: 10px;
}
#sampleTable4new_filter {
	margin-bottom: 10px;
}
</style>

<section class="content-header">

      <h1>Hiring</h1>

    </section>
<div class="main-content">
    <div class="">

      <!-- MAIN CONTENT -->

      <div class="">

        <div class="container-fluid">

          <div class="">

            <div class="panel">

              <div class="panel-body">

                <div class="box-header">

                  <div class="row">

                     @if ( session()->has('success') )

                     <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                     @endif

                  </div>

                 

                

                

                <div class="col-md-12">
                <div class="row">

<div class="hiring-btn">

  <a href='{{route('hiring.create')}}' class="btn btn-primary btn-block add_new_emp">New Hiring</a>

</div>

</div>

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4new">

                      <thead>

                        <tr>

                          <th style="text-align:center;" >No</th>

                          <th style="text-align:center;" >Post Date</th>

                          <th style="text-align:center;">Position Name</th>

                          <th style="text-align:center;">Country</th>

                          <th style="text-align:center;">State</th>

                          <th style="text-align:center;">City</th>

                          <th style="text-align:center;width:10%;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                      @foreach($insurance as $insure)

                        <tr>

                          <td class="text-center" style="width:5%; text-align:center;">{{$loop->index+1}}</td>

                          <td class="text-center" style="width:12%; text-align:center;">{{$insure->postdate}}</td>

                          <td>{{$insure->position_name}}</td>

                          <td class="text-center" style="width:10%; text-align:center;">{{$insure->country}}</td>

                          <td class="text-center" style="width:10%; text-align:center;">{{$insure->state}}</td>

                          <td class="text-center" style="width:10%; text-align:center;">{{$insure->city}}</td>

                          <td style="text-align:center;padding:5px;width:10%"><a class="btn-action" href="{{route('hiring.edit',$insure->id)}}" style="margin: 0;"><i class="fa fa-edit"></i></a>

<a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record')){event.preventDefault();document.getElementById('delete-id-{{$insure->id}}').submit();} else{event.preventDefault();}" href="{{route('insurance.destroy',$insure->id)}}"><i class="fa fa-trash"></i></a>

<form action="{{ route('hiring.destroy',$insure->id) }}" method="post" style="display:none" id="delete-id-{{$insure->id}}">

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
     var table =$('#sampleTable4new').DataTable({
      "dom": 'Bfrtlip',
      "pagingType": "input",
      "oLanguage": {
        "sSearch": "Search"
      },
      "columnDefs": [{
          "searchable": true,
          "orderable": true,
          "targets": [1, 2, 3, 4, 5]
        },
        {
          "searchable": true,
          "orderable": true,
          "targets": [0, 6]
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
   
      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3,4,5]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,6]

        }

     ],

        "order": [[ 1, 'asc' ]],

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



