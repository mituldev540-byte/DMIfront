@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp

<style>

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 50px;
    white-space: nowrap;
}

.box.box-success {
   border-color: #58aae0;
}
.box {
   position: relative;
   border-radius: 3px;
   background: #ffffff;
   border: 2px solid #d2d6de;
   margin-bottom: 20px;
   width: 100%;
   box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
}

.panel .panel-body-form {
width: 100%;
float: left;
background: #fafafa;
padding-top: 10px;
border: 1px dotted #DDD;
}
      .dataTables_length, .dataTables_info {
    width: 27% !important;
    display: inline-block;
}
.pagination>li:first-child>a, .pagination>li:first-child>span {
    margin-left: 421px;
    border-top-left-radius: 4px;
    border-bottom-left-radius: 4px;
}
    .main-header{max-height: unset;}

.table-responsive {width: 100%;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}

#example_filter {width: 100%;max-width: 280px;}
.add-btns {
    float: right;
    margin-bottom: -32px;
    margin-top: 10px;
    position: relative;
    z-index: 1;
    right: 0px;
}.add-btns a {display: inline-block;float: right;font-size: 14px;color: #0f0f0c;background: #ffe4a3;padding: 2px 15px 2px;border: 1px solid #444;}
div#example_paginate {width: calc(50% - 160px);}
#customPagination {float: right;margin-top: -37px;}
.table-responsive table.table{display: table !important;}
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 5px;
}
.dt-buttons {
	float: right;
	margin-bottom: 0px;
	margin-right: 110px;
}
.pagination > li:first-child > a, .pagination > li:first-child > span {
	margin-left: 0px;
	border-top-left-radius: 4px;
	border-bottom-left-radius: 4px;
}
.dt-buttons img {
    width: 25px;
  }
  .pagination > li:first-child > a, .pagination > li:first-child > span {
	margin-left: 355px;
	border-top-left-radius: 4px;
	border-bottom-left-radius: 4px;
}
@media (max-width:1620px) {
    .pagination > li:first-child > a, .pagination > li:first-child > span {
        margin-left: 0px;
    }
}
@media  (max-width:1100px) {
    div#example_length,div#example_info {width: 50%;}
    /* div#example_paginate {width: calc(100% - 160px);} */
}

@media (max-width:945px) {
    .table-responsive table.table{display: block !important; overflow-x: auto;}
    .dataTables_length, .dataTables_info {
        width: 50% !important;
        display: inline-block;
    }
    div#example_paginate {
        width: 100%;
    }
}

@media (max-width:600px) {
    .dt-buttons{float: none; text-align: right;}
}
@media (max-width:450px) {
    .dataTables_length, .dataTables_info {
        width: 100% !important;
        display: inline-block;
    }
}

.panel-title {
    font-size: 22px;
}


.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
</style>

<div class="main">
<section class="content-header">

<h1 class="panel-title"> Taxation Filing Due Date<span style="float:right;">Add / View / Edit</span></h1>

</section>
  <section class="main-content">

<div class="container-fluid">

    <div class="panel">

        <div class="panel-body">

            <div class="panel-body-form">

          <div class="col-md-12">
                        <div class="card-body">
                            <div class="add-btns">
                                <a class="btn btn-primary " href="{{route('taxation.create')}}" style="margin: 0px;">Add New</a>
                            </div>
                            
                            <div class="table-responsive">
                                @php
                                $price = DB::table('serviceduedate')->get();
                                @endphp
                            
                                <table class="table table-hover table-bordered" id="example">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center">#</th>
                                            <th style="text-align:center">Type of Taxation</th>
                                            <th>State</th>
                                            <th>Period</th>
                                            <th>Due Date</th>
                                            <th style="text-align:center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($price as $bus)
                                    
                                        <tr>
                                        <td style="text-align:center">{{$loop->index + 1}}</td>
                                        
                                        @php
                                                $taxtitles = DB::table('taxtitles')->where('id', $bus->typeoftaxation)->first();
                                            @endphp
                                        <td style="text-align:left">{{$taxtitles->title}}</td>
                                        <td style="text-align:center">{{$bus->state}}</td>
                                        @php
                                                $period = DB::table('period')->where('id', $bus->period)->first();
                                            @endphp
                                        <td style="text-align:center">{{$period->period}}</td>
                                        <td style="text-align:center">{{$bus->duedate}}</td>	
                                        <td style="text-align:center">
                                            <a class="btn-action btn-view-edit" href="{{route('taxation.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                        <?php
                                           $checkdelete = DB::table('client_to_taxation')->where('taxation_service','=',$bus->typeoftaxation)->count(); 
                                        ?>
                                        <?php  if($checkdelete==0 )
                                        { ?>
                                            <form action="{{ route('taxation.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                            {{csrf_field()}} {{method_field('DELETE')}}
                                            </form>
                                                
                                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                        <?php } else { ?>
                                        <?php } ?>    
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!-- <div id="customPagination" >
                                    <label style="float: left;" for="pageInput">Page : &nbsp;</label>
                                    <input type="number" id="pageInput" min="1" value="1" style="width:50px;">
                                    <button id="goToPage">Go</button>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</section>
    
<script>
    $(document).ready(function() {
        var table = $('#example').DataTable( {
            dom: 'Bfrtlip',
            "columnDefs": [ {
                "searchable": true,
                "orderable": true,
                "targets": 0
            } ],
            "order": [[ 0, 'asc' ]],
            buttons: [

{

    extend:    'excelHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',

    titleAttr: 'Excel',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'csvHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',

    titleAttr: 'CSV',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'pdfHtml5',

    title: 'List of Ratings',

    text:      '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',

    titleAttr: 'PDF',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

},

{

    extend:    'print',

    text:      '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',

    titleAttr: 'Print',

    exportOptions: {

        columns: "thead th:not(.noExport)"

    }

}

]
})
    } );
</script>
@endsection()