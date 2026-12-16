@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<!-- MAIN -->

<style>



.dt-buttons{

    text-align:right;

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

.buttons-copy{

    display:none;

}

.dt-button {

    width: 11% !important;

}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.fa-trash{

    padding: 0px 5px!important;

}

/* ========= */
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dataTables_filter {width: 50%; margin-bottom: 10px;}
.dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
}
@media (max-width:1113px) {
    .table-responsive:has(#example) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#example) table {
        display: block !important;
        overflow-x: auto !important;
    }    
}
@media (max-width:1020px) {
    .dataTables_length {
        margin-top: 10px;
        margin-left: 0px !important;
    }
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
}
@media (max-width:902px) {
    .dt-buttons {
        float: right;
        margin-bottom: -30px;
    }
}
@media (max-width:767px) {
    .dataTables_info {
        text-align: right !important;
    }
    .dataTables_length {
        text-align: left !important;
    }
}
@media (max-width:488px) {
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
    }
}
@media (max-width:430px) {
    .dataTables_length {
        text-align: center !important;
    }
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
    .dataTables_info {
        text-align: center !important;
    }
}

</style>



    <div class="main">

        <section class="content-header">

              <h1 class="panel-title">List of Agent / Agency Inquiry</h1>

      </section>

      <!-- MAIN CONTENT -->

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body" style="padding:0;">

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

                          <th style="text-align:center;" >No </th>  

                          <th style="text-align:center;">Company Name </th>

                          <th style="text-align:center;">Agency Name </th>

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

                          
                          <td><a class="btn-action" style="color:#3287B2" href="#"> {{$inq->company_name}} </a></td>

                          <td >{{$inq->agency_name }}</td>

                          <td>{{$inq->email}}</td>

                          <td style="width:15%;text-align:center;">{{$inq->telephone}}</td>

                          <td style="text-align:center;">{{$inq->website}}</td>

                          <td style="text-align:center;">{{$inq->inquiry}}</td>

                          <td style="text-align:center;">

                            <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))

                              {event.preventDefault();document.getElementById('delete-id-{{$inq->id}}').submit();} else{event.preventDefault();}" href="{{route('agentinquiry.destroy',$inq->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>

                                <form action="{{ route('agentinquiry.destroy',$inq->id) }}" method="post" style="display:none" id="delete-id-{{$inq->id}}">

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

            "targets": [1,2,3,4,5,6]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,7]

        }

     ],

        "order": [[ 1, 'desc' ]],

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
<style type="text/css">
  
div.dataTables_wrapper div.dataTables_paginate {
    margin: 0;
    white-space: nowrap;
    text-align: right;
}
</style>

@endsection()



