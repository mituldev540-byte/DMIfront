@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->

<style>
    .btn_edit {
    background: #00ff2a;
    color: black;
}

.sendbtn {
    background:rgb(206, 236, 33);
    color: black;
}

td {
    white-space: nowrap;
}
    .panel {
	padding-bottom: 0px !important;
	padding-top: 5px;
}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
.btn-action > i {
	border: 1px solid;
	padding: 3px 5px;
	border-radius: 5px;
	height: 27px;
	width: 27px;
	display: flex;
	align-items: center;
	justify-content: center;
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

/*.content-wrapper{

    margin-top: 30px !important;

}*/

.btn-block {

    width: 62% !important;

}

.btn-block {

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

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}

/* ====================== */

.table > thead > tr > th{  white-space: nowrap;  padding-right: 25px !important;}

.add-btn {float: right;}
div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-button img {width: 25px !important;}
.dt-buttons {margin-right: 110px;}
.add-btn {float: right;padding-right: 15px;margin-bottom: -32px;   position: relative; z-index: 1;}


@media (max-width:1366px) {
    .table-responsive {	overflow-x: hidden;}
    .table-responsive .table{overflow-x: auto;display: block;}

}

@media (max-width: 767px) {
    .table-responsive{border: none;}
}

@media (max-width:600px) {
    .dataTables_filter {width: 100%;}
}

@media (max-width:360px) {
    .add-btn {	margin-bottom: 0;}
    .dt-buttons {margin-right: 0;margin-top: 10px;	margin-bottom: 10px;}
}
@media (max-width:1199px) {
    .dataTables_length,.dataTables_info {width: 50% !important;}
    .dataTables_paginate {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
    .dataTables_paginate > .pagination {width: auto;}
}

@media (max-width: 767px) {
    .dataTables_length {text-align: left !important;}
    .dataTables_info {text-align: right !important;}

}

@media (max-width: 450px) {
    .dataTables_length, .dataTables_info {width: 100% !important;}
}
@media (max-width: 400px) {
    .dataTables_paginate{white-space: wrap !important;}
    .dataTables_paginate > span {margin-bottom: 10px;display: inline-block;}
}

</style>

<div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1> List of Quote<span style="float:right;">Add / View / Edit</span></h1>

      </section>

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

                    </div>

                    <div class="row">

                        <div class="add-btn">

                            <a href="{{url('/Ganesh-Admin/quote/create')}}" class="btn btn-primary add_new_emp" style="margin-right: 0;">New Quote </a>

                        </div>

                    </div>

                </div>

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">

                      <thead>

                        <tr>

                            <th style="text-align: center;width: 24.4844px;">No</th>

                            <th style="text-align: center;width: 85.594px;">Creation Date</th>

                            <th style="text-align: center;width: 172.031px;">Quote No</th>

                            <th style="text-align: center;width: 642.938px;">Company Name</th>

                            <th style="text-align: center;width: 141.734px;">Type of Quote</th>
                            
                            <th style="text-align: center;width: 100.062px;">Telephone</th>

                            <th style="text-align: center;width: 80.062px;">Status</th>

                            <th style="text-align: center;width: 73.0938px;min-width: 80px;padding-right: 0px !important;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                       @foreach($bond as $bo)

                        <tr>

                              <td style="text-align:center;"></td>

                              <td style="text-align:center">{{date('m/d/Y',strtotime($bo->created_at))}}</td>

                              <td style="white-space: nowrap;text-align:center;"> <a class="" href="{{route('quote.edit',$bo->id)}}">{{$bo->quot_id}}</a></td>

                              <td><a class="" href="{{route('quote.edit',$bo->id)}}" class="btn-action">{{$bo->company_name}}</a></td>

                              <td>{{$bo->type}}</td>

                              <td style="text-align:center;white-space: nowrap;">{{$bo->cont_telephone_number1}}</td>

                              <td style="text-align:center;">@if($bo->status==1)<a class="action_btn btn_edit" style="" href="">Active</a> @elseif($bo->status==2)<a class="action_btn sendbtn" style="" href="">Send</a>  @else <a class="action_btn btn-delete" style="background: red;" href="">Draft</a> @endif</td>

                              <td style="text-align:center;padding:5px;">

                              <a class="btn-action btn-view-edit" href="{{route('quote.edit',$bo->id)}}">

                                <i class="fa fa-edit" style="margin: 0;"></i></a>

                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$bo->id}}').submit();} else{event.preventDefault();}" href="{{route('quote.destroy',$bo->id)}}"><i class="fa fa-trash" style="margin: 0;"></i></a>

                                <form action="{{ route('quote.destroy',$bo->id) }}" method="post" style="display:none" id="delete-id-{{$bo->id}}">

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

            "targets": [1,2,3,4,5]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,6,7]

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

    $("#choice").on("change",function(){

 var _val = $(this).val();//alert(_val);

 

 if(_val == 'In-Active'){   

        table.columns(7).search(_val).draw();

  }

  else if(_val == 'Active'){  //alert();

         table.columns(7).search(_val).draw();

          table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table.columns(7).search(_val).draw();

          table

        .columns(7)

  }

  else if(_val == 'Approval'){  //alert();

         table.columns(7).search(_val).draw();

          table

        .columns(7)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table

        .columns(7)

        .search('^(?:(?!Active).)*$\r?\n?', true, false)

        .draw();

  }

  else{

        table

        .columns()

        .search('')

        .draw(); 

  }

  })

} );





function filterGlobal () {

    $('#example').DataTable().search(

        $('#global_filter').val(),

        $('#global_regex').prop('checked'),

        $('#global_smart').prop('checked')

    ).draw();

}

 

function filterColumn ( i ) {

    $('#example').DataTable().column( i ).search(

        $('#col'+i+'_filter').val(),

        $('#col'+i+'_regex').prop('checked'),

        $('#col'+i+'_smart').prop('checked')

    ).draw();

}





$( "#types" ).on('change',function() {

  // For unique choice

  var selVal = $( "#types option:selected" ).val(); 

   if(selVal=='Type')  

  {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').show();

  }

  else if(selVal=='EE / User ID')  

  {

        $('#filter_col7').hide();

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

  }

    else if(selVal=='Employee Name')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col4').show();  

      $('#filter_col7').hide();

  }

   else if(selVal=='Email ID')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();  

      $('#filter_col7').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').hide();

      $('#filter_col5').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col7').hide();

      $('#filter_col6').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col6').hide();

      $('#filter_col7').show();

  }

  else{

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

@endsection()



