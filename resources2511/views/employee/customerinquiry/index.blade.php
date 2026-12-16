@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<!-- MAIN -->

<style>
  .dt-buttons {

    text-align: right;

  }

  .dt-buttons {
    float: right;
    margin-bottom: 10px;
}
  .content-header>h1 {
    margin: 0;
    font-size: 24px;
}
  .pull-right-add {

    left: 67% !important;

    width: 30%;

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

    width: 61% !important;

  }



  .dt-button img {

    width: 100% !important;

  }

  .buttons-copy {

    display: none;

  }

  .dt-button {

    width: 11% !important;

  }

  .btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

  }

  .fa-trash {

    padding: 0px 5px !important;

  }

  /* section.content-header h1 {
    margin: 10px 0;
    font-size: 2em;
  } */

  .table>thead>tr>th {
    padding-right: 30px !important;
    white-space: nowrap;
    width: auto !important;
  }

  table.dataTable thead .sorting::after,
  table.dataTable thead .sorting_asc::after,
  table.dataTable thead .sorting_desc::after,
  table.dataTable thead .sorting_asc_disabled::after,
  table.dataTable thead .sorting_desc_disabled::after {
    bottom: 4px;
  }

  .table>tbody>tr>td {
    white-space: nowrap;
  }

  .table-responsive {
    width: 100%;
    border: none;
    overflow-y: hidden;
    margin-top: 10px;
  }

  .dataTables_filter {
    width: 250px !important;
    float: none;
    display: inline-block;
    position: absolute;
    top: 4px;
    left: 0;
    padding-left: 15px;
}
  .dataTables_filter label {
    display: flex;
    align-items: center;
  }

  div.dataTables_wrapper div.dataTables_filter input {
    width: 100% !important;
  }

  .bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 15px 0;
    flex-wrap: wrap;
    row-gap: 5px;
  }

  #customPagination {
    position: absolute;
    bottom: 20px;
    right: 300px;
  }

  .filter-box select {
    margin: 0;
  }

  #example_paginate>a {
    display: inline-block;
  }

  @media (max-width: 992px) {

    .dataTables_filter {
      top: -40px;
    }
  }

  @media (max-width: 576px) {

    section.content-header h1 {
      font-size: 1.6em;
    }
  }

  @media (max-width:480px) {

    section.content-header h1 {
      font-size: 1.4em;
    }

    #example_paginate {
      margin-left: auto !important;
    }
  }
</style>

<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>


<div class="main">

  <section class="content-header">

    <h1>List of Member Inquiry</h1>

  </section>

  <!-- MAIN CONTENT -->

  @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

  <div class="main-content">

    <div class="container-fluid">

      <div class="panel">

        <div class="panel-body">

          <div class="">



            <div class="col-md-12">



              <div class="row">

                @if ( session()->has('success') )

                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                @if ( session()->has('error') )

                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif

              </div>

            </div>



            <div class="col-md-12">

              <div class="table-responsive">

                <table class="table table-bordered" id="example">

                  <thead>

                    <tr>

                      <th style="text-align:center;">No </th>

                      <th style="text-align:center;">Member Name </th>

                      <th style="text-align:center;">Email</th>

                      <th style="text-align:center;">Telephone</th>

                      <th style="text-align:center;width:20%;">Website</th>

                      <th style="text-align:center;">Inquiry About</th>

                      <th style="text-align:center;width:5%;" class="noExport">Action</th>

                    </tr>

                  </thead>

                  <tbody>



                    @foreach($inquiries as $inq)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$inq->member_name }}</td>

                      <td>{{$inq->email}}</td>

                      <td style="width:15%;text-align:center;">{{$inq->telephone}}</td>

                      <td style="text-align:center;">{{$inq->website}}</td>

                      <td style="text-align:center;">{{$inq->inquiry}}</td>

                      <td style="text-align:center;">
                      @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$inq->id}}').submit();} else{event.preventDefault();}" href="{{route('customerinquiry.destroy',$inq->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                        <form action="{{ route('customerinquiry.destroy',$inq->id) }}" method="post" style="display:none" id="delete-id-{{$inq->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                       @if($emp->meminquiry_emp_rights_delete == '1')
                       <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$inq->id}}').submit();} else{event.preventDefault();}" href="{{route('customerinquiry.destroy',$inq->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                        <form action="{{ route('customerinquiry.destroy',$inq->id) }}" method="post" style="display:none" id="delete-id-{{$inq->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @endif
                        @endif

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
  @else
  @if($emp->meminquiry_emp_rights_view == '1')
  <div class="main-content">

    <div class="container-fluid">

      <div class="panel">

        <div class="panel-body">

          <div class="panel-body-form">



            <div class="col-md-12">



              <div class="row">

                @if ( session()->has('success') )

                <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                @endif

                @if ( session()->has('error') )

                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif

              </div>

            </div>



            <div class="col-md-12">

              <div class="table-responsive">

                <table class="table table-bordered" id="example">

                  <thead>

                    <tr>

                      <th style="text-align:center;">No </th>

                      <th style="text-align:center;">Member Name </th>

                      <th style="text-align:center;">Email</th>

                      <th style="text-align:center;">Telephone</th>

                      <th style="text-align:center;width:20%;">Website</th>

                      <th style="text-align:center;">Inquiry About</th>

                      <th style="text-align:center;width:5%;" class="noExport">Action</th>

                    </tr>

                  </thead>

                  <tbody>



                    @foreach($inquiries as $inq)

                    <tr>

                      <td style="text-align:center;">{{$loop->index+1}}</td>

                      <td>{{$inq->member_name }}</td>

                      <td>{{$inq->email}}</td>

                      <td style="width:15%;text-align:center;">{{$inq->telephone}}</td>

                      <td style="text-align:center;">{{$inq->website}}</td>

                      <td style="text-align:center;">{{$inq->inquiry}}</td>

                      <td style="text-align:center;">
                      @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')

                        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$inq->id}}').submit();} else{event.preventDefault();}" href="{{route('customerinquiry.destroy',$inq->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                        <form action="{{ route('customerinquiry.destroy',$inq->id) }}" method="post" style="display:none" id="delete-id-{{$inq->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                       @if($emp->meminquiry_emp_rights_delete == '1')
                       <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$inq->id}}').submit();} else{event.preventDefault();}" href="{{route('customerinquiry.destroy',$inq->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                        <form action="{{ route('customerinquiry.destroy',$inq->id) }}" method="post" style="display:none" id="delete-id-{{$inq->id}}">

                          {{csrf_field()}} {{method_field('DELETE')}}

                        </form>
                        @else
                        <a class="btn-action" href="#" data-toggle="modal" data-target="#UserrightsModal" ><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                        @endif
                        @endif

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
  @else
  <h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
@endif  
@endif

</div>
<div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
<script>
  $(document).ready(function() {

    var table = $('#sampleTable4').DataTable({

      dom: 'Bfrtip',

      "oLanguage": {
        "sSearch": "Search"
      },

      "columnDefs": [{

          "searchable": true,

          "orderable": true,

          "targets": [1, 2, 3, 4, 5]

        },

        {

          "searchable": false,

          "orderable": false,

          "targets": [0, 6]

        }

      ],

      "order": [
        [1, 'desc']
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

    $('input.global_filter').on('keyup click', function() {

      filterGlobal();

    });



    $('input.column_filter').on('keyup click', function() {

      filterColumn($(this).parents('tr').attr('data-column'));

    });

    table.on('order.dt search.dt', function() {

      table.column(0, {
        search: 'applied',
        order: 'applied'
      }).nodes().each(function(cell, i) {

        cell.innerHTML = i + 1;

      });

    }).draw();



    table

      .columns(7)

      .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

      .draw();

    table

      .columns(7)

      .search('^(?:(?!Approval).)*$\r?\n?', true, false)

      .draw();

    $("#choice").on("change", function() {

      var _val = $(this).val(); //alert(_val);



      if (_val == 'In-Active') {

        table.columns(7).search(_val).draw();

      } else if (_val == 'Active') { //alert();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

          .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

          .draw();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

      } else if (_val == 'Approval') { //alert();

        table.columns(7).search(_val).draw();

        table

          .columns(7)

          .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

          .draw();

        table

          .columns(7)

          .search('^(?:(?!Active).)*$\r?\n?', true, false)

          .draw();

      } else {

        table

          .columns()

          .search('')

          .draw();

      }

    })

  });





  function filterGlobal() {

    $('#example').DataTable().search(

      $('#global_filter').val(),

      $('#global_regex').prop('checked'),

      $('#global_smart').prop('checked')

    ).draw();

  }



  function filterColumn(i) {

    $('#example').DataTable().column(i).search(

      $('#col' + i + '_filter').val(),

      $('#col' + i + '_regex').prop('checked'),

      $('#col' + i + '_smart').prop('checked')

    ).draw();

  }





  $("#types").on('change', function() {

    // For unique choice

    var selVal = $("#types option:selected").val();

    if (selVal == 'Type')

    {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').show();

    } else if (selVal == 'EE / User ID')

    {

      $('#filter_col7').hide();

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

    } else if (selVal == 'Employee Name')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col4').show();

      $('#filter_col7').hide();

    } else if (selVal == 'Email ID')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col7').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').hide();

      $('#filter_col5').show();

    } else if (selVal == 'Tel. Number')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col7').hide();

      $('#filter_col6').show();

    } else if (selVal == 'Tel. Number')

    {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').show();

    } else {

      $('#filter_global').show();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').hide();

    }

  });
</script>
<script>
  $(document).ready(function() {
    var table2 = $('#example').DataTable({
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