@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>

.add-btns {
    float: right;
    /* position: relative; */
    z-index: 1;
    /* top: 33px; */
    right: 20px;
}
@media (max-width:400px) {
    .add-btns {margin-bottom: 10px;}
    .dt-buttons {margin-right: 0px;}
    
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

 .table-title a{margin-right: 7px !important;}
 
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

    left: 75% !important;

    padding-left:228px;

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
section.content-header>h1 {
        font-size: 26px;
        margin: 10px;
    }

    .table-responsive{
        overflow-y: hidden;
    }
    .dataTables_paginate a {
	padding: 6px 10px;

}
#exampleletter_paginate {
	margin: -32px 0;
}
.dt-buttons {
	margin-bottom: 10px;
    margin-right: 170px;
}

@media (max-width:1399px) {
    
    .add-ref {
        padding: 0 !important;
        width: 150px;
    }
}
@media (max-width: 1250px) {
  .dt-buttons img {
    width: 25px;
  }
}
@media (max-width: 1100px) {

.add-ref {
	top: 70px;
	right: 15px;
	left: auto !important;
}
/* #exampleletter_wrapper .dt-buttons {
	width: 100%;
	text-align: right;
} */
}
@media (max-width: 992px) {
.add-ref {
	position: unset;
	display: block;
	width: 100%;
	margin-bottom: 10px;
}
.add-ref a {
	width: 150px;
	margin-left: auto;
	margin-right: 0;
}
#exampleletter_filter input {
  width: 100% !important;
  max-width: 65%;
}
#exampleletter_filter {
	width: 50% !important;
	margin-top: 6px;
}

#exampleletter_filter label {
	width: 100%;
}
#exampleletter_wrapper .dt-buttons {
	width: 50%;
	text-align: right;
}
}


@media (max-width: 767px) {
    .table-responsive {
	overflow: auto !important;
	border: none !important;
}
}
@media (max-width: 576px) {
    #exampleletter_filter {
	/* width: 100% !important; */
	margin-top: 0;
}
#exampleletter_wrapper .dt-buttons {
	/* width: 100%; */
	text-align: right;
}


}
@media (max-width: 480px) {
    #exampleletter_filter {
	width: 100% !important;
}
#exampleletter_wrapper .dt-buttons {
	width: 100%;
}
.add-ref a {
	margin: 0 auto !important;
}
#exampleletter_wrapper .dt-buttons {
	text-align: center;
}
section.content-header > h1 {
	font-size: 20px;
}
}

</style>
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
        
?>
<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">R & D<span style="float:right;">Add / View / Edit</span></h1>

      </section>
   
   <!-- Main content -->
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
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
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="exampleletter">
      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
      <div class="add-btns">
        <a href="{{route('emprnd.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp">Add R & D</a>
      </div>
      @else
      @if($userrights->emp_add_rnd_rights=='1')
      <div class="add-btns">
        <a href="{{route('emprnd.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp">Add R & D</a>
      </div>
        @endif
        @endif
       <thead>
        <tr>
         <th style="width:5%; min-width:60px;">ID</th>
         <th style="width:30%; min-width:150px;">Name</th>
         <th style="width:10%; min-width:150px;">Subject</th>
         
         
         <th style="width:12%;" class="noExport">Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($Referance as $Referance)
   <tr>
   <?php $totalhowtodos = DB::table('Referance')->where('id','=',$Referance->id)->count(); ?>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{!!$Referance->Referance_name!!}</td>
     <td>{!!$Referance->regarding!!}</td>
     <td style="width:128px; text-align:center" class="text-center ac-td">
     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
     <a class="btn-action btn-view-edit" href="{{route('emprnd.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
     @else
     @if($userrights->emp_edit_rnd_rights=='1')
      <a class="btn-action btn-view-edit" href="{{route('emprnd.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
      @endif
      @endif
      <form action="{{ route('emprnd.destroy',$Referance->id) }}" method="post" style="display:none" id="delete-id-{{$Referance->id}}">
        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
    @if($userrights->emp_delete_rnd_rights=='1')
     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @endif
    @endif

    <div id="myModal_<?php echo $Referance->id;?>" class="modal fade howtodopopup" role="dialog">
      <div class="modal-dialog" style="width:70%;">

        <!-- Modal content-->
        <div class="modal-content">
         
            <div class="modal-body" style="max-height:450px; overflow:auto">
          
               <?php  if($Referance->uplode!=''){ ?>
            <div class="row form-group">
               <div class="col-md-2 text-right">
                   <label class="control-label">Picture:</label>
               </div>
               <div class="col-md-9">
    <img src="{{ s3_public_url('uplode/' . $Referance->uplode) }}" class="img-fluid" alt="Image" />
</div>
           </div>
       
   <?php } ?>
   

</div>
</div>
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
@else
@if($userrights->emp_view_rnd_rights == '1')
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
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="exampleletter">
      @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
      <div class="add-btns">
        <a href="{{route('emprnd.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp">Add R & D</a>
      </div>
      @else
      @if($userrights->emp_add_rnd_rights=='1')
      <div class="add-btns">
        <a href="{{route('emprnd.create')}}"  data-target="#addWCCode"  class="btn btn-primary btn-block add_new_emp">Add R & D</a>
      </div>
      @else
      <div class="add-btns">
        <a href="#" data-toggle="modal" data-target="#UserrightsModal"  class="btn btn-primary btn-block add_new_emp">Add R & D</a>
      </div>
      @endif
      @endif
       <thead>
        <tr>
         <th style="width:5%; min-width:60px;">ID</th>
         <th style="width:30%; min-width:150px;">Name</th>
         <th style="width:10%; min-width:150px;">Subject</th>
         <th style="width:12%;" class="noExport">Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($Referance as $Referance)
   <tr>
   <?php $totalhowtodos = DB::table('Referance')->where('id','=',$Referance->id)->count(); ?>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{!!$Referance->Referance_name!!}</td>
     <td>{!!$Referance->regarding!!}</td>
     <td style="width:128px;" class="text-center ac-td">
     @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
     <a class="btn-action btn-view-edit" href="{{route('emprnd.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
     @else
     @if($userrights->emp_edit_rnd_rights=='1')
      <a class="btn-action btn-view-edit" href="{{route('emprnd.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
      @else
      <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-edit"></i></a>
      @endif
      @endif
      <form action="{{ route('emprnd.destroy',$Referance->id) }}" method="post" style="display:none" id="delete-id-{{$Referance->id}}">
        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
    @if($userrights->emp_delete_rnd_rights=='1')
     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
    @else
    <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModal"><i class="fa fa-trash"></i></a> 
    @endif
    @endif

    <div id="myModal_<?php echo $Referance->id;?>" class="modal fade howtodopopup" role="dialog">
      <div class="modal-dialog" style="width:70%;">

        <!-- Modal content-->
        <div class="modal-content">
         
            <div class="modal-body" style="max-height:450px; overflow:auto">
          
               <?php  if($Referance->uplode!=''){ ?>
            <div class="row form-group">
               <div class="col-md-2 text-right">
                   <label class="control-label">Picture:</label>
               </div>
               <div class="col-md-9">
    <img src="{{ s3_public_url('uplode/' . $Referance->uplode) }}" class="img-fluid" alt="Image" />
</div>
           </div>
       
   <?php } ?>
   

</div>
</div>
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
@else
<h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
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



    



    

function filterGlobal () {

    $('#work_to_do_table').DataTable().search(

        $('#global_filter').val(),

        $('#global_regex').prop('checked'),

        $('#global_smart').prop('checked')

    ).draw();

}

 

function filterColumn ( i ) {

    $('#work_to_do_table').DataTable().column( i ).search(

        $('#col'+i+'_filter').val(),

        $('#col'+i+'_regex').prop('checked'),

        $('#col'+i+'_smart').prop('checked')

    ).draw();

}

$( "#types" ).on('change',function() {

  // For unique choice

  var selVal = $( "#types option:selected" ).val(); 

 

  if(selVal=='Createddate')  

  {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col2').show();

  }

  

  else if(selVal=='Priority')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

  }

  else if(selVal=='Clientid')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').show();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').hide();

  }

    else if(selVal=='Clientname')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').show();

      $('#filter_col6').hide();

      $('#filter_col4').hide();

  }

   else if(selVal=='Category')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').show();

      $('#filter_col5').hide();

  }

  else{

      $('#filter_global').show();

       $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col2').hide();

  }

}); 


function gedtdtabyid(id,filename){

  var filename= filename;

  $('.modalmy_worktitle').text(filename);

  recordId=id;

  $.ajax({

    url: '/Mohan-BA-Admin/get-record/' + recordId,

    type: 'GET',

    success: function(response) {

        console.log(response);

        $('.selectclientid').val(response.clientid);

        $('#details').val(response.regarding);

        $('#worktodoid').val(response.id);

        $('#emp_id').val(response.emp_id);

        $('#employeeid').val(response.employee_id);

        var dateParts = response.worknew_duedate.split("-");
        var formattedDate = dateParts[1] + "/" + dateParts[2] + "/" + dateParts[0];
        $('#mywork_due_date').val(formattedDate);

    },

    error: function(xhr) {

        console.log(xhr.responseText); 

    }

});

}

$(document).ready(function() {

     var thisss = $('#work_relation').val();

     if (thisss == 'Client') {

         $('.work_clientid').show();

         $('#work_employeeuserid').hide();

         $('#work_vendorid').hide();

         $('#work_bankid').hide();

         $('.type_of_works').hide();

         $('#work_otherid').hide();

     } else if (thisss == 'EE/User') {

         $('.work_clientid').hide();

         $('#work_employeeuserid').show();

         $('.type_of_works').show();

         $('#work_vendorid').hide();

         $('#work_bankid').hide();

         $('#work_otherid').hide();

     } else if (thisss == 'Vendor') {

         $('.work_clientid').hide();

         $('#work_employeeuserid').hide();

         $('#work_vendorid').show();

         $('.type_of_works').show();

         $('#work_bankid').hide();

         $('#work_otherid').hide();

     } else if (thisss == 'Bank') {

         $('.work_clientid').hide();

         $('#work_employeeuserid').hide();

         $('#work_vendorid').hide();

         $('#work_bankid').show();

         $('.type_of_works').show();

         $('#work_otherid').hide();

     } else if (thisss == 'Other') {

         $('.work_clientid').hide();

         $('#work_employeeuserid').hide();

         $('#work_vendorid').hide();

         $('#work_bankid').hide();

         $('#work_otherid').show();

         $('.type_of_works').show();

     }

 var id = $('#servicetype').val();



  $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)

      {  

        

        $('#serviceslists').empty();

        $('#serviceslists').append('<option value="">Select</option>');

      

        $.each(data, function(index, subcatobj)

        {

          if(subcatobj.servicename=="Tax-Form Preparation Service"){

            var selected = "selected";

          }else{

                var selected = "";

          }



         $('#serviceslists').append('<option value="'+subcatobj.servicename+'" '+selected+'>'+subcatobj.servicename+'</option>');

      

     })



    });



 });


  $(document).on('change','#servicetype', function()

    {

        //console.log('htm');

        var id = $(this).val();

      $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)

      {  

        $('#serviceslists').empty();

        $('#serviceslists').append('<option value="">Select</option>');

      

        $.each(data, function(index, subcatobj)

        {

         $('#serviceslists').append('<option value="'+subcatobj.servicename+'">'+subcatobj.servicename+'</option>');

      

     })



    });

  });

  var date = new Date();

date.setDate(date.getDate());



$(".opendate").datepicker({

             autoclose: true,

             format: "mm/dd/yyyy",

          });



$('#new_client').on('click',function(){

          $('#search').hide();

          $('#client_name').removeAttr("readonly");

      });

      $('#already_client').on('click',function(){

         $('#search').show();

         $('#client_name').attr("readonly","readonly");

     });

      $('#work_priority').on('change',function(){

         var selectedItem = $('#work_priority').find(":selected").val();

         //alert(selectedItem);

         if( selectedItem == "Appoinment"){

             $('#mywork_due_date').removeAttr("required");

             $('#showDate').hide();

         }else if(selectedItem == "Time Sensitive" ||selectedItem == "Regular" || selectedItem == "Urgent"){

             $('#mywork_due_date').attr("required","required");

             $('#showDate').show();

         }else{

             $('#showDate').hide();

         }

     });

      $("#mywork_form").validate({

     
     });

</script>
<style>

    .dataTables_filter{display:block;}

</style>
@endsection()