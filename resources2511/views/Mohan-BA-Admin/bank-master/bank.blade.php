@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->
<style>
/*.content-wrapper{
    margin-top: 30px !important;
}*/
label {
    float: left;
  }

  .box-tools {
    position: absolute !important;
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
    box-shadow: 0 1px 2px rgba(0, 0, 0, .1);
    background-color: #D6EBFA !important;
    text-align: center;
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
      width: 100%;
      display: flex;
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

  #addtitle a {
    display: inline-block;
    /* margin-left: 3% !important; */
  }

  #example_filter {
    display: block;
  }

  .search-btn {
    position: absolute;
    top: 5px;
    right: -9px;
    background: transparent;
    border: transparent;
  }

.panel-primary{width: 100%;}
a.add-oth {margin-right: 12%;position: relative;top: -5px;}
a.add-emp{margin-right: 12%;position: relative;top: -5px;}
.btn-action, .btn-stutus {margin-right: 4px;}

.panel-heading{border:0;}

#customPagination {	float: right;	margin-top: -35px;	margin-right: 0;}
.dataTables_paginate {  width:50% !important;display: inline-block; }
.dataTables_length,.dataTables_info {  width: 25%;  display: inline-block;  vertical-align: middle;}
.dataTables_length label {  float: none;}
.add-btns {display: flex;justify-content: end;margin-right: 150px;margin-bottom: -42px;}
.add-btns a {display: inline-block;font-size: 14px;color: #FFF;background: #e67300;padding: 2px 15px 2px;border: 1px solid #333;}
div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
.nav-tabs > li {width: calc(25% - 8px) !important; margin: 2px 4px 0 4px;}
div.dataTables_wrapper div.dataTables_info {
	text-align: right !important;
}
  @media (max-width:1300px) {
      a.add-b{margin-right: 14%;}
  }

  @media (max-width: 1380px) {
    #customPagination {margin-top: 10px;}
  }

  @media (max-width: 1080px) {
    .content .box.box-success .box-header .col-md-7 #addtitle {
      display: flex;
      flex-wrap: wrap;
      row-gap: 5px;
      justify-content: end;
    }

    .content .box.box-success .box-header .col-md-5 .row {
      display: flex;
      flex-wrap: wrap;
      row-gap: 5px;
    }
  }

  @media (max-width: 991px) {
    .table-responsive {width: 100%;}
    .nav-tabs > li {
    width: 32% !important;
    margin: 2px 0 0 8px;
    border: 1px solid #ccc;
    background: #fff;
    border-radius: 8px;
    margin-bottom: 4px !important;}

    .dt-buttons {
    position: relative;
    margin-top: 10px;margin-bottom: 10px;}
    .table-title a {
        margin-top: 0px !important;
        margin-right: 10px !important;
    }
    .dataTables_paginate{
      width: 100% !important;
    }
    div.dataTables_wrapper div.dataTables_info {text-align: right !important;}

    .content .box.box-success .box-header {
      
    }

    .content .box.box-success .box-header .col-md-7 {
      width: 58.33333333%;
    }

    .content .box.box-success .box-header .col-md-5 {
      width: 41.66666667%;
    }

    .content .box.box-success .box-header .col-md-5 .row .col-md-3 {
      width: 100%;
    }

    .content .box.box-success .box-header .col-md-7 #addtitle>a {
      margin-right: 0 !important;
    }
    
  }



  @media (max-width: 600px) {
    .nav-tabs > li { width: 48% !important;margin-bottom: 4px !important;}
    .dt-buttons {position: relative;margin-top: 10px;margin-bottom: 10px;}

    .table-title a { margin-top: 0px !important;margin-right: 10px !important;}
    div.dataTables_wrapper div.dataTables_filter {margin-top: 0;position: relative !important;z-index: 99999;}
   
    .add-btns {margin-bottom: 0;margin-right: 0;}

  }

  @media (max-width: 490px) {
    .table-title a {
      margin-top: 0 !important;
    }

    .content .box.box-success .box-header .col-md-5 {
      width: 100%;
      margin-bottom: 10px;
    }

    .content .box.box-success .box-header .col-md-7 {
      width: 100%;
    }

    .content .box.box-success .box-header .col-md-7 #addtitle {
      justify-content: center;
    }

    .nav-tabs > li {
        width: 96% !important;
        margin-bottom: 4px !important;
    }

    .dataTables_length label {
        width: 100%;
        float: right;
        text-align: center !important;
        margin-bottom: 10px;
    }
    div#example_info, div#sampleTable2_info, div#sampleTable1_info {
    text-align: center !important;
    margin-bottom: 10px;
    }
    div#sampleTable3_paginate, div#example_paginate, div#sampleTable2_paginate, div#sampleTable1_paginate {
            width: 100%;
            text-align: right;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-direction: column;
        }
        span.first.paginate_button, span.previous.paginate_button, span.next.paginate_button, span.last.paginate_button {
            padding: 6px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        div.dataTables_wrapper div.dataTables_info {
        text-align: center !important;
        margin-top: 40px;
        white-space: normal;
    }

   
    div.dataTables_wrapper div.dataTables_info {
	text-align: center !important;
	margin-top: 10px;
	white-space: normal;
}
    div.dataTables_wrapper div.dataTables_info {
      margin-top: 10px !important;
    }

  }

  @media (max-width: 420px) {
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
  }


  @media (min-width:768px) and (max-width:850px) {
    .add-btns {margin-bottom: 0;margin-right: 0;}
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
    padding: 0px 10px!important;
}


div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

.dt-buttons {margin-right: 100px;margin-bottom: 10px;}
.add-btns {float: right;padding-right: 15px;margin-bottom: -32px;position: relative;z-index: 1;}

  @media (max-width:550px) {
    .dataTables_filter{width: 100%;}
  }


</style>
  <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1 class="panel-title"> Bank / Lender Information<span style="float:right;">View / Edit</span></h1>
      </section>
      <section class="content">
    <div class="row">
      <div class="col-md-12">


        <?php if (count($in_active_bank) > 0) { ?>
          <div class="alert alert-danger " role="=">
            <ul>
              <?php foreach ($in_active_bank as $a) {
                $client_data = DB::table('commonregisters')->select('filename', 'company_name')->where('id', $a->client_id)->first();
              ?>
                <li><b>{{$a->bankname}}</b> add by <b><?php if (isset($client_data)) { ?>{{$client_data->company_name}} <? } ?> Company </b> Please approved. </li>
              <? } ?>
            </ul>
          </div>
        <? } ?>
        <div class="box box-success" >

          <div class="box-header col-md-12">

            <div class="tab-pane fade <?php if(!isset($_REQUEST['action'])){ ?>in active<?php } ?>" id="tab1primary">             
              <div class="col-xs-12">
                <div class="add-btns">
                  <a href="{{url('/Ganesh-Admin/bank/create')}}">Add Bank</a>
                </div>
                <div class="table-responsive">
   <table class="table table-hover table-bordered" id="banktable">
      <thead>
         <tr>
            <th style="width:6%;">No</th>
            <th width="15%">Bank Name</th>
            <th style="width: 117px;">Address</th>
            <th style="width: 117px;">Rounting Number</th>
            <th width="10%">Telephone</th>
            <th style="text-align:center;width:50px;">Action</th>
         </tr>
      </thead>
      <tbody>
         <?php if (count($bankdata) > 0) {
            $i = 1;
            foreach ($bankdata as $bank) { ?>
               <tr>
                  <td class="text-center" style="width: 6%"><?php echo $i; ?></td>
                  <td>{{$bank->bankname}}</td>
                  <td class="text-center">{{$bank->bankaddress}} {{$bank->bankcity}}  {{$bank->bankstate}}</td>
                  <td class="text-center">{{$bank->routingnumber}}</td>
                  <td class="text-center">{{$bank->contactnumber}}</td>
                  
                     <?php /* if (isset($contact_info)) {
                        $fullname = ucwords($contact_info->contact_nametype) . ' ' . ucwords($contact_info->contact_first_name) . ' ' . ucwords($contact_info->contact_last_name);
                        echo $fullname;
                     }  */?>
                 
                  <td style="text-align:center;">
                     <a class="btn-action btn-view-edit" href="{{route('bank.edit',$bank->id)}}"><i class="fa fa-edit"></i></a>
                     <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                        {event.preventDefault();document.getElementById('delete-id-{{$bank->id}}').submit();} else{event.preventDefault();}" href="{{route('bank.destroy',$bank->id)}}"><i class="fa fa-trash"></i></a>
                     <form action="{{ route('bank.destroy',$bank->id) }}" method="post" style="display:none" id="delete-id-{{$bank->id}}">
                        {{csrf_field()}} {{method_field('DELETE')}}
                     </form>
                  </td>
               </tr>
               <?php $i++;
            }
         } ?>
      </tbody>
   </table>
</div>

              </div>
            </div>

            
    <script>
    $(document).ready(function() {
    var table = $('#banktable').DataTable( {
        dom: 'Bfrtlip',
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
        columns: [0,1, 2, 3,4,5], // Only name, email and role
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
        columns: [0,1, 2, 3,4,5], // Only name, email and role
    }
            },
            {
                extend:    'csvHtml5',
                text:      '<i class="fa fa-file-text-o"></i> &nbsp; CSV',
                titleAttr: 'CSV',
                title: $('h3').text(),
                  exportOptions: {
        columns: [0,1, 2, 3,4,5], // Only name, email and role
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

                                        alignment: 'CENTER',

                                        text: 'FSC Client Report',

                                        fontSize: 20,

                                        margin: [50,35,50,40],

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

                exportOptions: {
                extend:    'pdfHtml5',
                    columns: [0,1,2,3,4], // Only name, email and role
                    action: 'window' // Open in a new window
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
          columns: [0,1, 2, 3,4,5]
      },
      footer: true,
      autoPrint: true
    },],
    } );

} );
</script>
@endsection()

