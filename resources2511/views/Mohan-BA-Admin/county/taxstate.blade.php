@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')


<style>

    label{float:left;}

    .box-tools{

        position:absolute !important;

        margin-top: 7px !important;

        margin-right: 150px !important;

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

    .buttons-pdf {

        font-size: 0px !important;

        border-radius: 3px;

        padding: 4px 10px !important;

        background: #fff !important;

        border-color: #c6c6c6  !important;

        color:red !important;

    }

    .buttons-print {

        font-size: 0px !important;

        border-radius: 3px;

        padding: 4px 10px !important;

        background: #3c8dbc !important;

        border-color: #367fa9 !important;

    }

    .buttons-excel{

        font-size:0px !important;

        border-radius: 3px;

        padding: 4px 10px !important;

        background: #00a65a !important;

        border-color: #008d4c !important;

    }

    .buttons-excel:hover{

       background: #008d4c !important;

   }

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

.box-header { padding: 0px !important;}



@media only screen and (max-width: 991px){

    .table-title a {

        margin-top: 0px !important; 

        margin-right: -10px !important;

    }

}

@media only screen and (max-width: 860px){

    .box-header>.box-tools{

        position: relative !important;

        margin-right: 5px !important;

        margin-top: 0px !important;

    }

}

@media only screen and (max-width: 490px){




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

        padding: 0px !important;

    }

}

.box-header > .box-tools {

    position: inherit;

    right: 10px;

    top: 7px;

}

.table-title a {

    display: inline-block;

     float: none !important; 

    font-size: 14px;

    color: #FFF;

    background: #e67300;

    padding: 2px 15px 2px;

    border: 1px solid #333;

}
/* ==== */
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.add-btns {display: flex;justify-content: end;float: right;   margin: 15px 135px -36px 0;column-gap: 10px;}
.add-btns > a {display: inline-block;float: right;font-size: 14px;color: #FFF;background: #e67300;padding: 2px 15px 2px;border: 1px solid #333;}
div.dataTables_filter > label {display: flex;align-items: center;width: 100%;}
.table-responsive{ width: 100%;}
.btn-delete > i {border: 1px solid #da0206;}
.dataTables_length,.dataTables_info {width: 25%;}
.dataTables_length,.dataTables_info , .dataTables_paginate  {display: inline-block;vertical-align: middle;padding-top: 0px;}
.dataTables_paginate{width: 50%;}
.blank-space {display: inline-block;width: 37px;}
div.dataTables_wrapper div.dataTables_info {text-align: right !important;}
#sampleTable34511_filter {max-width: 250px;}

@media (max-width:1199px) {
    .dataTables_length,.dataTables_info {width: 50% !important;}
    .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
}
@media (max-width:991px) {
    div.dataTables_wrapper div.dataTables_filter input{margin-top: 0px !important;}
}

@media (max-width: 960px) {
    .add-btns { margin: 15px 0px 5px 0;}
}
@media (max-width: 666px) {
  .content-header.page-title h2 {
    text-align: center;
  }
}
@media (max-width: 450px) {
    .dataTables_length, .dataTables_info {width: 100% !important;}
    
}
@media (max-width: 430px) {
    div.dataTables_filter > label {margin-top: 10px;}
}
@media (max-width: 400px) {
    .dataTables_paginate.paging_input{white-space: wrap !important;}
    .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
}


</style>

<div class="main content">

    <!-- Content Header (Page header) -->

    

    <section class="content-header page-title" style="height:40px;">

     <div class="">

         <div class="" style="text-align:center;">

             <h2>List of County <span class="right_title" style="text-align:right;padding-right: 20px !important;position: absolute;right: 0;">Add / View / Edit</span></h2>

         </div>



     </div>

 </section>

 <!-- Main content -->

 <section class="content">

   <div class="row">

       <!--<div class="branch">Federal</div>-->

       <div class="col-xs-12">

          @if ( session()->has('success') )

          <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

          @endif



          <div class="box box-success">          
            <div class="col-xs-12" style="padding-bottom: 15px;">

            <div class="add-btns">
                <a href="{{route('salcetaxratechart.index')}}">Sales Tax Rate Sheet</a>
                <a href="{{route('county.create')}}" class="a">Add New</a>
            </div>

       <div class="table-responsive">

          <table class="table table-hover table-bordered" id="sampleTable34511">

             <thead>

                <tr>

                   <th>No</th>

                   <th>State</th>

                   <th>County</th>

                   <th>County Code</th>

                   <th> Sales Tax Rate</th>

                   <th>Effective Date</th>



                   <th>Action</th>

               </tr>

           </thead>

           <tbody>

            @foreach($price as $bus)

            <?php $checkcountyexist = DB::table('commonregisters')->where('business_license_jurisdiction','=','County')->where('location_county',$bus->county)->where('physical_county_no',$bus->countycode)->where('business_state_1',$bus->state)->count();



          $countydeta=  DB::table('countytosalestax')->where('countysalesid','=', $bus->id)->orderBy('id', 'desc')->first();

      $prrate='"0.00';

      $taxrate="0.00";

             ?>

            <tr>

               <td style="text-align:center;">{{$loop->index + 1}}</td>

               <td style="text-align:center;">{{$bus->state}}</td>

               <td style="text-align:left;"><a href="{{route('county.edit', $bus->id)}}">{{$bus->county}}</a></td>	



               <td style="text-align:center;"><a href="{{route('county.edit', $bus->id)}}">{{$bus->countycode}}</a></td>	

               <td><center> <?php if(isset($countydeta)){ 

                       $prrate=  str_replace("%","",$countydeta->county_tax_personal_rate); 

                       $taxrate="0.00";

                       if(isset($countydeta->county_salce_tax_rate) && $countydeta->county_salce_tax_rate !=''){

                         $taxrate=  str_replace("%","",$countydeta->county_salce_tax_rate);

                       }else{

                        $taxrate="0.00";

                       }

                     $total_rate = (float)$prrate + (float)$taxrate;

                    
                         echo  number_format((float)$total_rate, 2, '.', '') .' %';
               } ?>

               </center>

             </td>

               <td style="width: 15% ;text-align: center">

                 <?php if(isset($countydeta)){ 

               echo date('F', mktime(0, 0, 0, $countydeta->county_tax_month, 10))?> 01, <?php echo date('Y', strtotime($countydeta->county_tax_year));?>

                  <?}?>

                </td>  

               <td style="text-align:center;">

                  <a class="btn-action btn-view-edit" href="{{route('county.edit', $bus->id)}}"><i class="fa fa-edit"></i></a>

                  <form action="{{ route('county.destroy',$bus->id) }}" method="post" style="display:none" id="delete-id-{{$bus->id}}">

                    {{csrf_field()}} {{method_field('DELETE')}}

                </form>

                <?php if($checkcountyexist==0){ ?>

                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')){event.preventDefault();document.getElementById('delete-id-{{$bus->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

                <?php }else{ ?>
                     <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>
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

</section>

<!--</div>-->

<script>

    $(document).ready(function() {

        var table = $('#sampleTable34511').DataTable( {
            "pagingType": "input",

            dom: 'Bfrtlip',
            "pageLength": 25,

            "columnDefs": [ {

                "searchable": true,

                "orderable": true,

                "targets": 0

            } ],

            "order": [[ 0, 'asc' ]],

            buttons: [

            {

                extend:    'copyHtml5',

                text:      '<i class="fa fa-files-o"></i> &nbsp; Copy',

                titleAttr: 'Copy',

                title: $('h3').text(),

                exportOptions: {

        columns: [0,1, 2,3], // Only name, email and role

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

        columns: [0,1, 2,3], // Only name, email and role

    }

},

{

    extend:    'csvHtml5',

    text:      '<i class="fa fa-file-text-o"></i> &nbsp; CSV',

    titleAttr: 'CSV',

    title: $('h3').text(),

    exportOptions: {

        columns: [0,1, 2,3], // Only name, email and role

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

                                   image: 'data:image/jpg;base64,' + getBase64Image( '{{ s3_public_url('dashboard/images/logo_fsc.png') }}' ),

                                   width: 50,

                                   margin: [200,5]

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

        columns: [0,1, 2,3], // Only name, email and role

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

  columns: [0,1, 2, 3]

},

footer: true,

autoPrint: true

},],

} );

        $('#goToPage').on('click', function() {
        var pageNumber = parseInt($('#pageInput').val(), 10) - 1; // DataTables is zero-based
        if (!isNaN(pageNumber) && pageNumber >= 0 && pageNumber < table.page.info().pages) {
            table.page(pageNumber).draw('page');
        }
    });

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

        table.columns(6)

        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)

        .draw();

        $("#choice").on("change",function(){

 var _val = $(this).val();//alert(_val);

 if(_val == 'Inactive'){   

    table.columns(6).search(_val).draw();

}

else if(_val == 'New'){   

    table.columns(6).search(_val).draw();

}

  else if(_val == 'Active'){  //alert();

   table.columns(6).search(_val).draw();

   table.columns(6)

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

    } );

</script>

@endsection()