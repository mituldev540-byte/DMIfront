@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

/*.content-wrapper{

    margin-top: 30px !important;

}*/
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
.dataTables_length, .dataTables_info {
    width: 27% !important;
    display: inline-block;
}

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 67% !important;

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









.btn-block {

    width: 62% !important;

}

.btn-block {

    width: 72% !important;

}



    .dt-button {

    width: 11% !important;

}

.dt-button img {

    width: 100% !important;

}

.pull-right-add{

    left: 81%;

}

/* ===== */

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dataTables_length{text-align: left !important;}
.dataTables_filter {width: 50%;}
.dataTables_length, .dataTables_info {
	width: 25% !important;
	display: inline-block;
}
@media (max-width:1113px) {
    .table-responsive:has(#example) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#example) table {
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
@media (max-width:991px) {
    .table-responsive{overflow: hidden;}
    .table-responsive .table{display: block; overflow-x: auto;}
    .bottom {	display: flex;	flex-wrap: wrap;	row-gap: 5px;}

}
@media (max-width:767px) {
    .dataTables_info {
        text-align: right !important;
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

<!-- MAIN -->

    <div class="main">

        <section class="content-header">

              <h1 class="panel-title">List of Member<span style="float:right;">View / Edit</span></h1>

      </section>

      <!-- MAIN CONTENT -->

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body" style="padding:0">

              <div class="">

              

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="example">

                        <!-- <div class="col-md-3 pull-right-add">

                            <a href="{{route('customer.create')}}" class="btn btn-primary btn-block">Add Member</a>

                        </div> -->

                      <thead>

                        <tr>

                          <th style="text-align:center;">No </th>

                          <th style="text-align:center;">Member ID</th>

                          <th style="text-align:center;">Member Name</th>

                          <th style="text-align:center;">Email ID</th>

                          <th style="text-align:center;">Tel. Number</th>

                          <th style="text-align:center;">Status</th>

                          <th style="text-align:center;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                     @foreach($inquiries as $customer)

             

                        <tr>

                          <td style="text-align:center;">{{$loop->index+1}}</td>

                          <td style="text-align:center;">{{$customer->filename}}</td>

                          <td><a class="btn-action" style="color:#3287B2" href="{{route('customer.edit',$customer->id)}}">{{$customer->fname.' '.$customer->mname.' '.$customer->lname}}</a></td>

                          <td>{{$customer->email}}</td>

                          <td style="text-align:center;">{{$customer->telephone1}}</td>

                          <td style="text-align:center;">

                          @if($customer->status == 1)

                          <a href="#" class="action_btn btn_edit">Active</a>

                          @else

                          <a class="action_btn btn-delete" style="background:#d9534f" href="">Inactive</a>

                          @endif

                        </td>

                          <td style="text-align:center;"><a class="btn-action btn-view-edit" href="{{route('customer.edit',$customer->id)}}"><i class="fa fa-edit"></i></a>

                          

                          	<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

				{event.preventDefault();document.getElementById('delete-id-{{$customer->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$customer->id)}}"><i class="fa fa-trash"></i></a>

				<form action="{{ route('customer.destroy',$customer->id) }}" method="post" style="display:none" id="delete-id-{{$customer->id}}">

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

            "targets": [1,2,3,4,5]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,6]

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


@endsection()



