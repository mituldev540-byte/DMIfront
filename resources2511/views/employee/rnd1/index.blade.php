@extends('employee.employeelayouts.app')
@section('main-content')

<style>
.howtodopopup .form-group {
    margin-bottom: 10px !important;
    display: block !important;
}

.howtodopopup .form-group .form-control {
    width: 100%;
}

label {
    float: left;
}

.box-tools {
    position: absolute !important;
    margin-top: 7px !important;
    margin-right: 7px !important;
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
    box-shadow: 0 1px 2px rgba(0, 0, 0, .1);
    background-color: #D6EBFA !important;
    text-align: center;
}

.buttons-pdf {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #fff !important;
    border-color: #c6c6c6 !important;
    color: red !important;
}

.buttons-print {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #3c8dbc !important;
    border-color: #367fa9 !important;
}

.buttons-excel {
    font-size: 0px !important;
    border-radius: 3px;
    padding: 8px 10px !important;
    background: #00a65a !important;
    border-color: #008d4c !important;
}

.buttons-excel:hover {
    background: #008d4c !important;
}

.buttons-pdf:hover {
    background: #f6f6f6 !important;
}

.buttons-print:hover {
    background: #367fa9 !important;
}

.fa {
    font-size: 16px !important;
}

.content-header.page-title h2 {
    margin: 0;
    font-size: 22px !important;
    font-weight: 600 !important;
    color: #222 !important;
}

@media only screen and (max-width: 991px) {
    .table-title a {
        margin-top: 0px !important;
        margin-right: -10px !important;
    }
}

@media only screen and (max-width: 860px) {
    .box-header>.box-tools {
        position: relative !important;
        margin-right: 5px !important;
        margin-top: 0px !important;
    }
}

@media only screen and (max-width: 490px) {
    div.dataTables_wrapper div.dataTables_filter {
        width: 98%;
        display: flex;
    }

    div.dataTables_wrapper div.dataTables_filter label {
        width: 84%;
    }

    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }

    .box-header>.box-tools {
        position: absolute !important;
        margin-top: 51px !important;
        margin-right: 120px !important;
    }

    .box-header {
        padding: 10px !important;
    }
}

.dt-buttons {
    display: none !important;
}
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <section class="content-header page-title">
        <div>
            <div style="text-align:center;">
               <h2>R & D</h2>
            </div>

        </div>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">

            <div class="col-md-12">
                <div class="box box-success">
         <div class="box-header" style="padding:0px;">

          <div class="box-tools pull-right" style="position: absolute !important;margin-top: 7px !important;z-index: 1;margin-right: 150px;">
            <div class="table-title">

              <a href="{{route('emprnd.create')}}">Add R&D</a>
          </div>
      </div>
  </div>

  <div class="col-md-12">

     @if ( session()->has('success') )
     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
     @endif
     @if ( session()->has('error') )
     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
     @endif  
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="work_to_do_table">
       <thead>
        <tr>
         <th style="width:5%; min-width:60px;">ID</th>
         <th style="width:30%; min-width:150px;">Name</th>
         <th style="width:10%; min-width:150px;">Subject</th>
         
         
         <th style="width:12%;">Action </th>
     </tr>
 </thead>
 <tbody>
   @foreach($Referance as $Referance)
   <tr>
   <?php $totalhowtodos = DB::table('Referance')->where('id','=',$Referance->id)->count(); ?>
     <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
     <td>{!!$Referance->Referance_name!!}</td>
     <td>{!!$Referance->regarding!!}</td>
     <td style="width:128px;" class="text-center">
      <a class="btn-action btn-view-edit" href="{{route('emprnd.edit', $Referance->id)}}"><i class="fa fa-edit"></i></a>
      <form action="{{ route('emprnd.destroy',$Referance->id) }}" method="post" style="display:none" id="delete-id-{{$Referance->id}}">
        {{csrf_field()}} {{method_field('DELETE')}}
    </form>
   
     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
    {event.preventDefault();document.getElementById('delete-id-{{$Referance->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 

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
    </section>
    <!--</div>-->
    <!-- Modal -->
   <script>



    var table = $('#work_to_do_table').DataTable( {

        dom: 'Bfrtlip',

        "pagingType": "input",

    "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": 0

        } 
        ],

        "order": [[ 0, 'asc' ]],

        buttons: [

                 {

                extend:    'copyHtml5',

                text:      '<i class="fa fa-files-o"></i> &nbsp; Copy',

                titleAttr: 'Copy',

                title: $('h3').text(),

                  exportOptions: {

        columns: [0,1, 2, 3,4,5,6,7,8], // Only name, email and role

    }

            },

            {

                extend:    'excelHtml5',

                text:      '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',

               titleAttr: 'Excel',

                title: $('h3').text(),

                 customize: function( xlsx ) {

                var sheet = xlsx.xl.worksheets['sheet1.xml'];

 $('row c', sheet).attr('s', '51');

            },

                  exportOptions: {

        columns: [0,1, 2, 3,4,5,6,7,8], // Only name, email and role

    }

            },

            {

                extend:    'csvHtml5',

                text:      '<i class="fa fa-file-text-o"></i> &nbsp; CSV',

                titleAttr: 'CSV',

                title: $('h3').text(),

                  exportOptions: {

        columns: [0,1, 2, 3,4,5,6,7,8], // Only name, email and role

    }

            },

            {

                extend:    'pdfHtml5',

                text:      '<i class="fa fa-file-pdf-o"></i>&nbsp;  PDF',

                

              customize: function (doc) {

                        //Remove the title created by datatTables

                        doc.content.splice(0,1);

                        //Create a date string that we use in the footer. Format is dd-mm-yyyy

                        var now = new Date();

                        var jsDate = now.getDate()+'-'+(now.getMonth()+1)+'-'+now.getFullYear();

                        

                        doc.pageMargins = [20,60,20,20];

                        doc.defaultStyle.fontSize = 10;

                        doc.styles.tableHeader.fontSize = 10;

                        doc['header']=(function() {

                            return {

                                columns: [{

                                        alignment: 'left',

                                        image: logo,

                                        width: 50,margin: [200,5]

                                    },{

                                        alignment: 'CENTER',

                                        text: 'List of Client',

                                        fontSize: 20,

                                        margin: [10,35],

                                    },],

                                margin: [20, 0, 0,12],alignment: 'center',

                            }

                        });

                        var objLayout = {};

                        objLayout['hLineWidth'] = function(i) { return 2; };

                        objLayout['vLineWidth'] = function(i) { return 2; };

                        objLayout['hLineColor'] = function(i) { return '#ccc'; };

                        objLayout['vLineColor'] = function(i) { return '#ccc'; };

                        objLayout['paddingLeft'] = function(i) { return 14; };

                        objLayout['paddingRight'] = function(i) { return 14; };

                        doc.content[0].layout = objLayout;

                },

                titleAttr: 'PDF',

                  exportOptions: {

        columns: [0,1, 2, 3,4,5,6,7,8], // Only name, email and role

    }

            },

            {

           extend: 'print',

          text: '<i class="fa fa-print"></i>&nbsp; Print',

          titleAttr: 'Print',

        customize: function ( win ) {

                    $(win.document.body)

                        .css( 'font-size', '10pt' )

                        .prepend(

                            '<center><img src=""/></center>'

                        );

                    $(win.document.body).find( 'table' )

                        .addClass( 'compact' )

                        .css( 'font-size', 'inherit' );

                },

         exportOptions: {

          columns: [0,1, 2, 3,4,5,6,7,8]

      },

      footer: true,

      autoPrint: true

    },],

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

    url: '/fac-Bhavesh-0554/get-record/' + recordId,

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









  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').select2();

  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').on('select2:opening select2:closing', function (event) {

  //     var $searchfield = $(this).parent().find('.select2-search__field');

  //     $searchfield.prop('disabled', true);

  // });


</script>
<style>

    .dataTables_filter{display:block;}

</style>
    @endsection()