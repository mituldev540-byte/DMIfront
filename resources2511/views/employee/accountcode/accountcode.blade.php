@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>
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
.dt-buttons {margin-right: 145px;}
.add-btn {float: right;padding-right: 15px;margin-bottom: -32px;   position: relative; z-index: 1;}


@media (max-width:1290px) {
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
.table-responsive {
      min-height: auto !important;
    overflow: unset !important;
}
.dataTables_paginate {
    width: 34%;
    margin-top: 6px !important;
    
    margin-bottom: 10px !important;

}


<?php 

$employeeID = Auth::user()->id;
$userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>

</style>
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">
      
              <h1> List of Account Code<span style="float:right;">Add / View / Edit</span></h1>

      </section>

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

                    </div>

                    <div class="row">

                        <div class="add-btn">
                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                        <a href='{{url('/employee/empaccountcode/create')}}' class="btn btn-primary add_new_emp" style="margin-right: 0;">Add Accountcode </a>
                        @else
                      @if($userrights->accountcode_add_access=='1')
                      <a href='{{url('/employee/empaccountcode/create')}}' class="btn btn-primary add_new_emp" style="margin-right: 0;">Add Accountcode </a>
                      @endif
                      @endif
                            

                        </div>

                    </div>

                </div>

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4" style="display: table;">

                            <thead>
								<tr>
									<th style="width:7%;">No</th>
									<th style="width:15%">Account #</th>
									<th>Account Code Name</th>
                 					<th>Type Of Account</th>
                 					<th style="width:10%;text-align:center;">Action</th>
								</tr>
							</thead>
							<tbody>
                                @foreach($accountcode as $bus)
								<tr>
									<td>{{$loop->index + 1}}</td>
									<td>{{$bus->accountcode}}</td>
									<td>{{$bus->account_name}}</td>	
                                    <td>{{$bus->account_belongs_to}}</td>	
	                                <td style="text-align:center;">
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a class="btn-action btn-view-edit" href="{{route('empaccountcode.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                        @else
                                   @if($userrights->accountcode_edit_access=='1')
                                   <a class="btn-action btn-view-edit" href="{{route('empaccountcode.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                    @endif
                                    @endif
                                        <form action="{{ route('empaccountcode.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>	
                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                         @else
                                 @if($userrights->accountcode_delete_access=='1')
                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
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
    @else
      @if($userrights->accountcode_view_access == '1')
      <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1> List of Account Code<span style="float:right;">Add / View / Edit</span></h1>

      </section>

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

                    </div>

                    <div class="row">

                        <div class="add-btn">

                            
                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                        <a href='{{url('/employee/empaccountcode/create')}}' class="btn btn-primary add_new_emp" style="margin-right: 0;">Add Accountcode </a>
                        @else
                      @if($userrights->accountcode_add_access=='1')
                      <a href='{{url('/employee/empaccountcode/create')}}' class="btn btn-primary add_new_emp" style="margin-right: 0;">Add Accountcode </a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary add_new_emp" style="margin-right: 0;">Add Accountcode </a>
                      @endif
                      @endif

                        </div>

                    </div>

                </div>

                <div class="col-md-12">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4"  style="display: table;">

                            <thead>
								<tr>
									<th style="width:7%;">No</th>
									<th style="width:15%">Account #</th>
									<th>Account Code Name</th>
                 					<th>Type Of Account</th>
                 					<th style="width:10%;text-align:center;">Action</th>
								</tr>
							</thead>
							<tbody>
                                @foreach($accountcode as $bus)
								<tr>
									<td>{{$loop->index + 1}}</td>
									<td>{{$bus->accountcode}}</td>
									<td>{{$bus->account_name}}</td>	
                                    <td>{{$bus->account_belongs_to}}</td>	
	                                <td style="text-align:center;white-space:nowrap;">@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a class="btn-action btn-view-edit" href="{{route('empaccountcode.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                        @else
                                   @if($userrights->accountcode_edit_access=='1')
                                   <a class="btn-action btn-view-edit" href="{{route('empaccountcode.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>
                                    @else
                                    <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
                                    @endif
                                    @endif
                                        <form action="{{ route('empaccountcode.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">
                                        {{csrf_field()}} {{method_field('DELETE')}}
                                        </form>	
                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                         @else
                                 @if($userrights->accountcode_delete_access=='1')
                                 <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
                                                                                  {event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>
                                 
                                 @else
                                  <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a>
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
      @else
      <h3>You have no access. Please ask administrator.</h3>
      @endif  
      @endif 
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
<!--</div>-->
@php
$logo = \App\Models\Logo::where('id','=',1)->first();
@endphp
	<style>.content-wrapper {height: 100%;}</style>
	
    <script>

$(document).ready(function() {

  var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,4]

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

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

      table

        .columns(4)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();  

    $("#choice").on("change",function(){

 var _val = $(this).val();//alert(_val);

 

 if(_val == 'In-Active'){   

        table.columns(4).search(_val).draw();

  }

  else if(_val == 'Active'){  //alert();

         table.columns(4).search(_val).draw();

          table

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table.columns(4).search(_val).draw();

          table

        .columns(4)

  }

  else if(_val == 'Approval'){  //alert();

         table.columns(4).search(_val).draw();

          table

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table

        .columns(4)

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