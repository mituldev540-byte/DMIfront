@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

        .dataTables_length, .dataTables_info {
            width: 26% !important;
            display: inline-block;
        }

    .howtodopopup .form-group{margin-bottom:10px!important; display:block!important;}
    .howtodopopup .form-group .form-control{width:100%;}
    label{float:left;}
    .box-tools{
        position:absolute !important;
        margin-top: 7px !important;
        /*margin-right: 150px !important;*/
    }
    .page-title {
        display: -ms-flexbox;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: justify;
        justify-content: space-between;
        -ms-flex-direction: row;
        flex-direction: row;
        padding: 8px 18px !important;
        box-shadow: 0 1px 2px rgba(0,0,0,.1);
        background-color: #D6EBFA !important;
        text-align: center;
    }
    /* .buttons-pdf {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #fff !important;
        border-color: #c6c6c6  !important;
        color:red !important;
    }
    .buttons-print {
        font-size: 0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #3c8dbc !important;
        border-color: #367fa9 !important;
    }
    .buttons-excel{
        font-size:0px !important;
        border-radius: 3px;
        padding: 8px 10px !important;
        background: #00a65a !important;
        border-color: #008d4c !important;
    } */
    .buttons-excel:hover{
     background: #008d4c !important;
 }

 .table-title a{margin-right: 7px !important;}
 .buttons-pdf:hover{
     background: #f6f6f6  !important;
 }
 .buttons-print:hover{
     background: #367fa9 !important;
 }
 .fa{
    font-size: 16px !important;
}
.content-header.page-title h2 {
    margin: 0;
    font-size: 22px!important;
    font-weight: 600!important;
    color: #222!important;
}
@media only screen and (max-width: 991px){
    .table-title a {
        margin-top: 0px !important; 
        margin-right: -10px !important;
    }
}
@media only screen and (max-width: 860px){
    .box-header>.box-tools{
        position: relative !important;
        /*margin-right: 5px !important;*/
        margin-top: 0px !important;
    }
}
@media only screen and (max-width: 490px){
    div.dataTables_wrapper div.dataTables_filter{
        width: 98%;
        display: flex;
    }
    div.dataTables_wrapper div.dataTables_filter label{
        width: 84%;
    }
    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }
    .box-header>.box-tools {
        position: relative !important;
        margin-top: 30px !important;
        /*margin-right: 120px !important;*/
    }
    .box-header {
        padding: 10px !important;
    }

    .table-title{ width: 100%;text-align: center;}
    .table-title a {
    margin-top: 4px !important;
    margin-right: 10px !important;
    float: none;
    text-align: center;
    display: inline-block;
}
}
div#work_to_do_table_paginate {
    display: block !important;
}
.pull-right-add {

    left: 51% !important;

    padding-left:134px;

}

/* ===== */

#exampleletter_info {
	padding-top: 2px;
	margin-left: 20px;
	margin-bottom: 0 !important;
}
.text-center.ac-td {
	white-space: nowrap;
}
.text-center.ac-td a {
	display: inline-block;
	width: 30px;
	margin-right: 5px !important;
}
.dt-buttons img {width: 25px;}
.table-responsive {width: 100%;}
.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}
.dt-buttons {margin-right: 0px;margin-bottom: 10px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}


@media(max-width: 767px) {
    .table-responsive {
        overflow: auto !important;
        border: none !important;
    }
}

@media (max-width:550px) {
    .dataTables_filter {width: 100% !important;}
}

@media (max-width:400px) {
    .add-btns {margin-bottom: 10px;}
    .dt-buttons {margin-right: 0px;}
    
}



</style>
<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">List of Temp Data Complaint<span style="float:right;">Add / View / Edit</span></h1>

      </section>
   
   <!-- Main content -->
   <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

      <div class="col-md-12">
        
     @if ( session()->has('success') )
     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
     @endif
     @if ( session()->has('error') )
     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
     @endif  
     <div class="add-btns">

               <!-- <a href="{{route('complaint.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important; min-width:120px">Add Complaint</a> -->

       </div>
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="exampleletter">
       <thead>
        <tr>
         <th>ID</th>
         <th>Name</th>
         <th>Email</th>
         <th>Address</th>
         <th class="noExport">Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($tempcomplaint as $Referance)
   <tr>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{{ $Referance->fullname }}</td>
     <td>{{ $Referance->email }}</td>
     <td>{{ $Referance->address }}</td>

     <td style="width:128px;" class="text-center ac-td">

        <i class="fa fa-refresh refresh-icon" style="color:#313194; cursor: pointer;" aria-hidden="true" onclick="sendData({{ $Referance->id }})"></i>
        <a class="btn-action" onclick="if(confirm('Are you sure, You want to delete this record'))
            {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href="{{route('tempcomplaintdelete',$Referance->id)}}"><i class="fa fa-trash" style="color: #ef1010;"></i></a>
                <form action="{{ route('tempcomplaintdelete', $Referance->id) }}" method="post" style="display:none" id="delete-id-{{$Referance->id}}">
            @csrf
            @method('DELETE')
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
</section>      
<!--</div>-->


<!-- Modal -->

<script>

    var table = $('#exampleletter').DataTable({

                dom: 'Bfrtlip',

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1,2]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0,3]

                },

                ],

                "order": [

                    [1, 'asc']

                ],

                buttons: [

            {

                extend:    'excelHtml5',

                title: 'List of Ratings',

                text:      '<img src="{{s3_public_url('admincss/img/icon_xlsx.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Ratings',

                text:      '<img src="{{s3_public_url('admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Ratings',

                text:      '<img src="{{s3_public_url('admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{s3_public_url('admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ]

            });

            $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

$('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

  table.on( 'order.dt search.dt', function () {

       table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

          cell.innerHTML = i + 1;

          table.cell(cell).invalidate('dom'); 

       } );

    } ).draw();

       table.columns(8)

        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)

        .draw();

    $("#choice").on("change",function(){

 var _val = $(this).val();//alert(_val);

 

 if(_val == 'Inactive'){   

        table.columns(8).search(_val).draw();

  }

 else if(_val == 'New'){   

        table.columns(8).search(_val).draw();

  }

  else if(_val == 'Active'){  //alert();

         table.columns(8).search(_val).draw();

          table.columns(8)

        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)

        .draw();

  }

  else{

        table

        .columns()

        .search('')

        .draw(); 

  }

  })

  function sendData(complaintId) {
    if (confirm("Are you sure you want to move this data?")) {
        if (confirm("Are you sure you want to move this data?")) {
            $.ajax({
            url: "{{ route('contact-movedatacomplaint') }}",
            method: 'POST',
            data: {
                complaint_id: complaintId,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                alert(response.message);
                location.reload(); 
            },
            error: function(xhr, status, error) {
                alert('Error moving data: ' + xhr.responseJSON.message);
                console.error('Error:', error);
            }
        });
        }
    }
}
</script>

<style>

    .dataTables_filter{display:block;}

</style>
@endsection()