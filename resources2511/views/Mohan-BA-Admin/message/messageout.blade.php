@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>

    .dataTables_length, .dataTables_info {
        width: 26% !important;
        display: inline-block;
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

#sampleTable4_filter {

  display:none;

}

/* ========= */

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
/* .add-btns {text-align: right;width: auto !important;display: flex;align-items: center;justify-content: end;float: right;padding-right: 0;} */
#sampleTable4_wrapper {margin-top: 10px;}
.dt-buttons {margin-bottom: 10px;}
.dt-buttons img {	width: 25px; }
/* 
.add-btns {
	position: absolute;
	right: -153px;
	top: 0;
} */
.dt-buttons {
	margin-bottom: 0;
	margin-top: -45px;
	z-index: 999;
	position: absolute;
	text-align: right;
	right: 15px;
}
@media (max-width:1630px) {
  /* .add-btns {
    position: relative;
    right: -130px;
    top: 0;
  } */
}
@media (max-width:1500px) {
  /* .add-btns {
    position: relative;
    right: -230px;
    top: 0;
  } */
}
@media (max-width:1300px) {
  /* .add-btns {
    position: relative;
    right: 0px;
    top: 0;
  } */
}
@media (max-width:1150px) {
  .table-responsive { overflow: hidden;}
  .table-responsive .table { display: block; overflow-x: auto;}
}

@media (max-width:550px) {
  .panel .panel-body-form .col-xs-3 {width: 100%;padding: 0; margin-bottom: 5px;}
}


div#sampleTable4_wrapper .dt-buttons {
    margin-right: 175px;
}


@media (max-width:1309px) {

div#sampleTable4_wrapper .dt-buttons {
    margin-right: 154px;
}

}
</style>

    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1> Message (Out) Logsheet<span style="float:right;">Admin</span></h1>

      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body">

              <div class="panel-body-form">

              

                <div class="col-md-12" >

                  

                  <div class="row">

                     @if ( session()->has('success') )

                    <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                    @endif

                    @if ( session()->has('error') )

                    <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                    @endif  

                  </div>

                  <div class="row">
                    <div class="col-md-12" >
                    
                      <label class="control-label col-md-1 col-xs-2"  style="width:50px;margin:0;padding:0">Filter :</label>
                      <div class="col-md-3 col-xs-3 cs1">
                        <select name="choice" id="choice" class="form-control">
                          <option value="">All</option>
                          <option value="New" selected="">New</option>
                          <option value="On Hold">On Hold</option>
                          <option value="Under Progress">Under Progress</option>
                          <option value="Done">Done</option>
                        </select>
                      </div>
                      <div class="col-md-3 col-xs-3 cs3" style="">                          
                        <table style="width: 100%;" cellspacing="0" cellpadding="3" border="0">



                          <tbody>



                            <tr id="filter_global">



                              <td align="center"><input type="text" class="global_filter form-control" id="global_filter" placeholder="All Search"></td>



                            </tr>







                            <tr id="filter_col2" data-column="1" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col1_filter" placeholder="Type"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col3" data-column="2" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col2_filter" placeholder="EE / User Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col4" data-column="3" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col3_filter" placeholder="Employee Name"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col5" data-column="4" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col4_filter" placeholder="Email Id"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                            <tr id="filter_col6" data-column="5" style="display:none">



                              <td align="center"><input type="text" class="column_filter form-control" id="col5_filter" placeholder="Tel. Number"><button class="search-btn"><i class="fa fa-search"></i></button></td>



                            </tr>



                          </tbody>



                        </table>                          
                      </div>
                      <div class="add-btns" style="position: absolute;right: 16px;z-index: 9;">
                        <a href="{{url('/Ganesh-Admin/message/create')}}" class="btn btn-primary add_new_emp" style="margin: 0;">Add New Message</a>
                      </div>                    
                    </div>

                    <!-- <div class="clearfix"></div> -->
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered" id="sampleTable4">					
                      <thead>

                        <tr>

                          <th style="text-align:center;">No</th>

                          <th style="text-align:center;">Priority</th>

                          <th style="text-align:center;">Date - Day - Time</th>

                          <th style="text-align:center;">Message From</th>

                          <th style="text-align:center;">Message To</th>

                          <th style="text-align:center;">Subject</th>

                          <th style="text-align:center;">Status</th>

                          <th style="text-align:center;" class="noExport">Action</th>

                        </tr>

                      </thead>							

                      <tbody>

                        <?php 

                        $i = 1;

                        ?>

                          @foreach($messages as $msg)       

                          <tr>

                            <td style="text-align:center;">{{$i}}</td>  

                            <td style="text-align:center;">{{ucfirst($msg->priority)}}</td>

                            <td style="text-align:center;">{{date('m/d/Y',strtotime($msg->date))}} - {{$msg->day}} - {{$msg->time}}</td>    

                            <td><strong>Admin</strong>: {{Auth::user()->first_name}} {{Auth::user()->last_name}} </td> 

                            <td><strong>Employee</strong>: {{$msg->fname}} {{$msg->lname}}</td> 

                            

                            <td>{{ucfirst($msg->subject)}}</td>   

                            <td style="text-align:center;">@if($msg->status == 'New')<span style="padding:0 10px;margin:0;" class="btn btn-info"> @elseif($msg->status == 'Under Process') <span style="padding:0 10px;margin:0;" class="btn btn-warning"> @elseif($msg->status == 'On Hold') <span style="padding:0 10px;margin:0;" class="btn btn-danger"> @else <span style="padding:0 10px;margin:0;" class="btn btn-success"> @endif {{$msg->status}}</span></td>  

                            <td style="text-align:center; display: flex; justify-content: center;">
                              <a class="btn-action btn-view-edit" href="{{route('message.edit', $msg->id)}}"><i class="fa fa-edit"></i></a>

                                <form action="{{ route('message.destroy',$msg->id) }}" method="post" style="display:none" id="delete-id-{{$msg->id}}">

                                {{csrf_field()}} {{method_field('DELETE')}}

                                </form>

                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                      {event.preventDefault();document.getElementById('delete-id-{{$msg->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>  

                          </tr>

                          <?php

                            $i++;

                          ?>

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

    </div>

    <script>

      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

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

    table.on( 'order.dt search.dt', function () {



      table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {







      cell.innerHTML = i + 1;



      table.cell(cell).invalidate('dom'); 



      } );



      } ).draw();

    var _val = 'New';

    table.columns(6).search(_val).draw();

    $("#choice").on("change",function(){

         var _val = $(this).val();

         table.columns().search('').draw(); 



         if(_val == 'New'){ 

           table.columns(6).search(_val).draw();

         }



         else{

           table.columns(6).search(_val).draw();  

         }

       }) ;

       $('input.global_filter').on( 'keyup click', function () {



        filterGlobal();



        } );



      });



      function filterGlobal () {



        $('#sampleTable4').DataTable().search(



          $('#global_filter').val(),

          ).draw();



        }

      

    </script> 

@endsection()