@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<!-- MAIN -->

<style>
    .btn_edit:hover {
    background: #00ff2a;
    color: #FFF;
}
div#sampleTable4_filter {
    margin-bottom: 3px;
}
        .help-block strong {

            color: #bd2626;

        }

        .action_btn {
            display: inline-block;
            width: 80px;
            padding: 0px 0;
            text-align: center;
            font-size: 14px;
            border-radius: 4px;
            margin-right: 6px;
            color: #FFF;
        }
        .btn_edit {
            background: #00ff2a;
            color: black !important;
        }
        .btn_editt {
            background:rgb(185, 13, 7);
            color: white;
        }
        .help-block {

            color: #bd2626;

        }

        div.dataTables_wrapper div.dataTables_paginate

        {

          margin:15px 0 !important;

        }

        .nav-tabs.nav-justified>li {

            display: inline-block;

            width: 20%;

        }

        .nav-justified{

            display: flex;

            justify-content: space-between;

            flex-wrap: wrap;

        }

        .form-tab label{

            padding: 0px 0px !important;

        }

        .input-symbol-percent {

            position: relative;

        }

        .input-symbol-percent input {

            padding-left:15px !important;

        }

        .input-symbol-percent:after {

            position: absolute;

            top: 3px;

            content:"$";

            left: 5px;

            font-size: 19px;

        }

        .pull-right-add {

          left: 60% !important;

    width: 20%;

    position:absolute;

        }


.dt-buttons {

    float: right;

    margin-bottom: 20px;

    text-align: right;

}

.panel .panel-body-form {

    padding: 10px!important;

}

.buttons-copy {

    display: none;

}

div.dataTables_wrapper div.dataTables_filter

{

  text-align:left;

}
/* 
table>thead>tr>th{ border:1px solid #24a2f2 !important;border-bottom: none !important;    vertical-align:middle;border-right: none !important;padding:5px !important;line-height:1 !important}

table>thead>tr>th:last-child{border-right:1px solid #24a2f2 !important }

table>tbody>tr>td{border:1px solid #24a2f2 !important;border-right:none !important; min-height:10px; height:10px; padding:5px !important; vertical-align:middle !important; font-size:14px !important; line-height:18px !important}

table>tbody>tr>td:last-child{border-right:1px solid #24a2f2 !important; }

table>tbody>tr>td .btn-action{padding:0px !important;height:17px !important} */

/* .afternone:after{display:none !important} */


/* === */


.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

.add-btns {position: absolute;right: 15px;top: 10px;}
div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;}
.dt-buttons {position: relative;z-index: 1;margin-bottom: 0px;margin-right: 110px;}
.table-responsive{width: 100%;}
div.dataTables_wrapper div.dataTables_filter input{width: 100% !important;}
div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}

@media (max-width: 1130px) {
    .table-responsive{overflow-x: hidden;}
    .table-responsive .table{display: block;overflow-x: auto;}
}

@media (max-width:1024px) {
    /* .add-btns {position: unset;float: right;margin-right: 15px;margin-bottom: 10px;} */
    .table-box {margin-top: 10px;}
}

@media (max-width: 991px) {
    .modal .row.form-group > .col-md-2.col-xs-12.text-right {text-align: left;}
}

@media (max-width: 600px) {
    .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}
    .add-btns > a{display: inline-block; max-width: 150px ;}
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: calc(50% - 30px);}
    div.dataTables_wrapper div.dataTables_filter{width: auto;}
}

@media (max-width: 450px) {
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: 100%;padding-left: 15px !important;padding-right: 15px !important;}
    .add-btns > a {margin-right: 15px !important;}
    .col-lg-2.col-md-3.col-xs-3.cs3 > table{margin: 0 !important;}
}


.container-fluid {
    /* padding: 0px !important; */
    padding-right: 15px !important;
    padding-left: 15px !important;
}

div#sampleTable4_info {
    width: 30% !important;
}

div#sampleTable4_paginate {
    width: 30% !important;
}

div#sampleTable4_info {
    text-align: right !important;
}

    </style>
     <?php
  $segments = request()->segments();
   $employeeID = Auth::user()->id;
  $emp=DB::table('employees')->where('id',$employeeID)->first();
?>

<div class="main">

      <!-- MAIN CONTENT -->

        <section class="content-header">
            <h3>List of Quote<span style="float:right;">Add / View / Edit</span></h3>
        </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <!-- <div class="panel-heading">

              <h3 class="panel-title text-center">List of Quote<span style="float:right;">Add / View / Edit</span></h3>

            </div> -->

            <div class="panel-body" style="padding:0px;">

              <div class="">

                <div class="col-md-12">

                    <div class="row">

                        @if ( session()->has('success') )

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                        @endif

                    </div>

                </div>

                <div class="col-md-12 top-box" style="position: relative; z-index:1;">   
                  <div class="add-btns">
                   @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                    <a href="{{url('/employee/employeequote/create')}}" class="btn btn-primary btn-block add_new_emp">New Quote </a>
                  @else
                   @if($emp->add_Quote == '1')
                    <a href="{{url('/employee/employeequote/create')}}" class="btn btn-primary btn-block add_new_emp">New Quote </a>
                  @else
                     <a href="" data-toggle="modal" data-target="#UserrightsModaldelete" class="btn btn-primary btn-block add_new_emp">New Quote </a>
                  @endif
                  @endif
                  </div>
                </div>

                <div class="col-md-12 table-box" style="margin-top: 7px;">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">
                    
                      <thead>

                        <tr>

                            <th style="text-align: center;width: 23px;">No</th>

                            <th style="text-align: center;width: 30px;">Creation Date</th>

                            <th style="text-align: center;width: 110px;">Quote No</th>

                            <th style="text-align: center;width: 310px;">Company Name</th>

                            <th style="text-align: center;width: 109px;">Type of Quote</th>

                            <th style="text-align: center;width: 107px;">Telephone</th>

                            <th style="text-align: center;width: 71px;">Status</th>

                            <th style="text-align: center;width: 70px;min-width: 70px;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                       @foreach($bond as $bo)

                        <tr>

                            <td style="text-align:center;"></td>

                            <td style="text-align:center">{{date('m/d/Y',strtotime($bo->created_at))}}</td>

                            <td class="btn-action" style="white-space: nowrap;text-align:center;"> <a class="" href="{{route('employeequote.edit',$bo->id)}}">{{$bo->quot_id}}</a></td>

                            <td><a class="" href="{{route('employeequote.edit',$bo->id)}}" class="btn-action">{{$bo->company_name}}</a></td>

                            <td>{{$bo->type}}</td>

                            <td style="white-space: nowrap;text-align:center;">{{$bo->cont_telephone_number1}}</td>

                            <td style="text-align:center;">@if($bo->status==1)<a class="action_btn btn_edit" style="" href="">Active</a> @else <a class="action_btn btn_editt" style="" href="">Draft</a> @endif</td>

                            <td style="text-align:center;">
                                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                <a class="btn-action btn-view-edit" href="{{route('employeequote.edit',$bo->id)}}"><i class="fa fa-edit"></i></a>
                                @else
                                 @if($emp->edit_Quote == '1')
                                  <a class="btn-action btn-view-edit" href="{{route('employeequote.edit',$bo->id)}}"><i class="fa fa-edit"></i></a>
                                @else
                                 <a class="btn-action btn-view-edit" href=""  data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-edit"></i></a>
                                @endif
                                @endif
                                @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$bo->id}}').submit();} else{event.preventDefault();}" href="{{route('employeequote.destroy',$bo->id)}}"><i class="fa fa-trash"></i></a>

                                <form action="{{ route('employeequote.destroy',$bo->id) }}" method="post" style="display:none" id="delete-id-{{$bo->id}}">

                                    {{csrf_field()}} {{method_field('DELETE')}}

                                </form>
                                @else
                                @if($emp->delete_Quote == '1')
                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record')) {event.preventDefault();document.getElementById('delete-id-{{$bo->id}}').submit();} else{event.preventDefault();}" href="{{route('employeequote.destroy',$bo->id)}}"><i class="fa fa-trash"></i></a>

                                <form action="{{ route('employeequote.destroy',$bo->id) }}" method="post" style="display:none" id="delete-id-{{$bo->id}}">

                                    {{csrf_field()}} {{method_field('DELETE')}}

                                </form>
                                @else
                                 <a class="btn-action btn-delete"  data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>

                               
                                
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

@endsection()



