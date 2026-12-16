@extends('employee.employeelayouts.app')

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
    position: absolute;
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
.dt-buttons {margin-right: 130px;margin-bottom: 10px;}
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

.table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}
.dataTables_paginate {
    width: 34%;
    margin-top: 6px !important;
}

</style>
<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">List Of General Ledger<span style="float:right;">Add / View / Edit</span></h1>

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

    <!-- <a href="{{route('generalledger.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important; min-width:120px">Add Insurance History</a> -->

       </div>
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="exampleletter">
       <thead>
        <tr>
         <th style="width:5%; min-width:60px;">ID</th>
         <th style="width:30%; min-width:150px;">Name</th>
         <th style="width:12%;" class="noExport">Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($accountcode as $Referance)
   <tr>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{{$Referance->name}}</td>
     <td style="width:128px;" class="text-center ac-td">

      <a class="btn-action btn-view-edit" href="{{route('empgeneralledger.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
      <form action="{{ route('empgeneralledger.destroy',$Referance->id) }}" method="post" style="display:none" id="delete-id-{{$Referance->id}}">
        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
   
     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 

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

                    "targets": [0,2]

                },

                ],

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
</script>
<style>

    .dataTables_filter{display:block;}

</style>
@endsection()