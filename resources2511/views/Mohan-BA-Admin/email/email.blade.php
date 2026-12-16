@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

     #exampleletter_info {
	padding-top: 2px;
	margin-left: 50px;
	margin-bottom: 0 !important;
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

.table > tbody > tr > td:nth-child(4){ text-transform: lowercase;  }

.modal-title{ text-align:center;}

#sampleTable2_filter{

    display:none;

}

.page-title{

        padding: 8px 15px;

}

.dt-buttons{

    margin-bottom:5px;

}

.buttons-pdf {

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

}

.buttons-excel{

    font-size:0px !important;

    border-radius: 3px;

        padding: 8px 10px !important;

 
}

.Branch {

    width: 82%;

    margin: 0 auto 12px auto;

    float: initial;

}

.fa{

    font-size: 16px !important;

}

.print_btn1{

    position: absolute;

    margin-right: 80px;

    bottom: 52px;

    right: 0px;

}

.print_btn1 .btn{

    position: absolute;

    right: 0px;

    border:1px solid #333;

}

.modal button.dt-button.buttons-print {

    padding: 0px !important;

    background: transparent !important;

    border: none;

    margin-top:20px;

}

.preview_btns{

    position: absolute;

    width: auto;

    margin-top: 52px;

    margin-left: 35%;

    z-index:100;

}

@media (max-width: 1370px){

    .hide_1200{

        width:0% !important;

    }

    .telephone1{

        width:30%;

    }

    .telephone4 {

        width: 15%;

    }

    .telephone5{

        width: 18%;

    }

}

@media (max-width: 1199px){

    .telephone1{

        width:50%;

    }

    .telephone4 {

        width: 33.3333%;

    }

    .telephone5{

        width: 33.3333%;

    }

    .p_1200{

        padding-left:15px !important;

        padding-right:15px !important;

    }

}

@media (max-width: 1199px){

 

    .preview_btns{

        position: initial;

        width: 100%;

        margin: 20px auto 10px;

        z-index: 100;

        text-align: center;

        display: block;

    }

}

/* ====== */

.pass-box {
	position: relative;
}

.pass-box > label {
	position: absolute;
	margin: 0 !important;
	top: 50%;
	transform: translateY(-50%);
	right: 10px !important;
}

.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.btn-delete > i {border: 1px solid #da0206;}


/* #sampleTable1_paginate {	margin-right: 125px;	width: calc(50% - 160px) !important;}
#customPagination {	margin-top: -35px !important;} */

@media (max-width:1270px) {
    .preview_btns {	position: unset;width: 100%;margin: 20px auto 10px;	z-index: 100;text-align: center;display: block;}
}

@media (min-width:768px) and (max-width:950px) {
    .content-header.page-title h2 > span{        position: unset !important;        display: block;    }
}
@media (max-width:1199px) {
    .dataTables_length,.dataTables_info {width: 50% !important;}
    .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
}

@media (max-width: 1150px) {
    /* #sampleTable1_paginate {	width: calc(100% - 160px) !important;}
    #customPagination {	margin-top: -45px !important;} */
    section.content-header.page-title h1 {text-align: center; width: 100%;}
}


@media (max-width:991px) {
    .telephone1,.telephone2,.telephone3,.telephone4,.telephone5{width:100%;
}
}

@media (max-width:720px) {
    .content-header.page-title h2 > span{
        position: unset !important;
        display: block;
    }
}

@media (max-width: 666px) {
    .content-header.page-title h2 {	text-align: center !important;}
}

@media (max-width: 570px) {
    .preview_btns > div > div {	display: flex;	justify-content: center;	align-items: center;	flex-wrap: wrap;	row-gap: 5px;}
}
@media (max-width: 450px) {
    .dataTables_length, .dataTables_info {width: 100% !important;}
}
@media (max-width: 400px) {
    .dataTables_paginate.paging_input{white-space: wrap !important;}
    .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
}

@media (max-width: 480px) {
    /* #sampleTable1_paginate {	width: 100% !important;}
    #customPagination {	margin-top: 0px !important;} */
}


div#exampleletter_wrapper .dt-buttons {
    display: flex;
    align-items: center;
    gap: 13px;
}
div#exampleletter_wrapper .dt-buttons button {
    padding: 0px 0px !important;
}
div#exampleletter_filter {
    margin-bottom: 11px;
}

.dt-buttons button img {
    width: 25px !important;
}

</style>

<div class="main">

       <!-- Content Header (Page header) -->

    <section class="content-header page-title">

     		<div class="" style="padding-right:0px !important;"> 

     		    <div style="text-align:center;">

     		        <h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

     		    </div>

     		    

     		</div>

    </section>

    <!-- Main content -->

   <!--  <section class="content">

	<div class="row">

		<div class="col-xs-12">

		<div class="box box-success">

		    

	      <div class="box-header"> -->
        <section class="content">
            <div class="">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-success">
                                <div class="box-header">
	            <div class="Branch" style="margin-bottom:0px;">

					<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

			    </div>

			   <div class="col-xs-12" style="padding: 10px 0px;">       

			  <div class="box-tools">

                	<form method="post" action="{{route('email.mainstore')}}">

                	    	{{csrf_field()}}

				

                	<div class="col-lg-1 hide_1200" style="width:6%;"></div>

                	<div class="col-lg-3 col-md-6 telephone1 p_1200">

                	    <label>Email</label>

						<input type="email" name="main_email" id="" class="form-control" required value="{{$mainemail->mainemail}}" placeholder="Main Email">

					</div>

					<div class="col-lg-2 col-md-6 telephone2 p_1200" style="padding-left:0px;">

					    <label>Telephone</label>

						<input type="text" name="main_telephone" id="main_telephone" required class="form-control" value="{{$mainemail->maintelephone}}" placeholder="Main Telephone">

					</div>

					<div class="col-lg-2 col-md-4 telephone3 p_1200" style="padding-left:0px;">

					    <label>Fax</label>

						<input type="text" name="main_fax" id="main_fax" required class="form-control" value="{{$mainemail->mainfax}}" placeholder="Main Fax">

					</div>

					<div class="col-lg-2 col-md-4 telephone4 p_1200" style="padding-left:0px;">

					    <label>Password</label>

                        <div class="pass-box">
                           
                            <label onclick="myFunctions()"><i class="fa fa-eye toggle-password1" style="margin-left:0px;cursor:pointer;color: #337ab7;"></i></label>
                            
                            <input type="password" name="password" id="myInput" required class="form-control" <?php if(isset($mainemail->password)) { ?> value="<?php echo $mainemail->password;?>" <?php } ?> placeholder="Password">
                        </div>

					</div>

					<div class="col-lg-2 col-md-4 telephone5 p_1200" style="padding-left:0px;">

					    <label style="margin-bottom:2px !important;">Get Access </label><br>

					    <a class="btn btn-warning" href="https://mystoresupply.com:2083/" style="margin-right:8px;padding: 6px 15px;margin-top: 0px;" target="_blank">Access</a>

						<input type="submit" class="btn btn-primary" style="margin-top: 0px;" name="submit" value="Save">

					</div>

				</form>	

              </div>

             </div>

            </div>

                

			    <hr style="border-top: 2px solid #575757;">

			    <div class="col-xs-12">

				    <div class="Branch" style="margin-bottom:0px;">

				<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

			    </div>

			    </div>

			    <div class="clear clearfix"></div>

              <div class="col-md-12 preview_btns">

                  <div class="">

                	<div class="">

                	    <a  data-toggle="modal" data-target="#exampleModal" style="color:#FFF;background:#e67300  !important;cursor:pointer; margin-right:10px;padding: 9px 15px;" target="_blank">Preview</a>

                	    <a href="https://mystoresupply.com:2083/" style="color:#FFF;background:#e67300  !important; margin-right:10px;padding: 9px 15px;" target="_blank">Access</a>

						<a class="add_nmail" href="{{route('email.create')}}" style="color:#FFF;background:#e67300  !important; margin-right:10px;padding: 9px 15px;">Add New Email / Telephone Extension</a> 

					</div>

                  </div>

              </div>

                <!-- table -->

				<div class="col-md-12">
							<div class="table-responsive" style="padding: 10px;">

								<p class="text-center"> We consider <strong style="font-size: 16px;">E</strong> - Employee &nbsp;&nbsp; | &nbsp;&nbsp;<strong style="font-size: 16px;">U</strong> - User &nbsp;&nbsp; | &nbsp;&nbsp;<strong style="font-size: 16px;">Z</strong> - Others In Below Table.</p>

								<div id="sampleTable1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">

									<div class="dt-buttons"> 
									</div>

									<div class="table-responsive">
									<table class="table table-hover table-bordered" id="exampleletter">
										<thead>

							  	<tr>

								    <th style="text-align:center">No.</th>

									<th style="text-align:center;width: 40.3125px !important;">E / U</th>

									<th style="text-align:center">Name </th>

									<th style="text-align:center;width:240px !important;">Email </th>

									<th style="text-align:center;width: 100px !important;">Telephone</th>

									<th style="text-align:center; width:60px !important;">Ext.</th>

									<th style="text-align:center; width:110px !important;">Location</th>
									
									<th style="text-align:center;width:130px !important;min-width: 120px;" >Password</th>

									<th style="text-align:center; width: 60.25px !important;min-width: 60px;">Action</th>

								</tr>

							</thead>

							<tbody><?php  $count=count($email);?>

								<?php //print_r($email);exit;?>

					

						            @foreach($email as $a)

        								<tr>

        									<td style="text-align:center;">{{$loop->index+1}}</td>

        									<td style="text-align:center;">@if($a->type =='Employee') E @elseif($a->type =='User') U @elseif($a->for_whom =="Other") Z @endif </td>

                                            <td>
                                                @if($a->for_whom != "Other")
                                                    <a href="{{ url('Ganesh-Admin/employee/' . $a->id . '/edit') }}">
                                                        {{ ucwords($a->firstName_1 . ' ' . $a->middleName_1 . ' ' . $a->lastName_1) }}
                                                    </a>
                                                @else
                                                    {{ 'Other' }}
                                                @endif
                                            </td>


        									<td>{{$a->email}}</td>

        									<td>{{$a->telephone}}</td>	

        									<td><center>{{$a->ext}}</center></td>

        									<td>@if($a->for_whom !="Other") {{$a->location}} @else {{'---'}} @endif</td>

        									

        									<td style=""><input type="password" style="width:100px  !important;" value="{{$a->password}}" disabled id="myInput_{{$a->ids}}">&nbsp;<lable onclick="myFunction{{$a->ids}}()"><i class="fa fa-eye toggle-password1" style="margin-left:10px;cursor:pointer;color: #337ab7;"></i></label></td>

        									<td style="display: flex; justify-content: center; margin-bottom: 12px;">
                                                <a class="btn-action btn-view-edit" href="{{route('email.edit', $a->ids)}}"><i class="fa fa-edit"></i></a>

                                                <form action="{{ route('email.destroy',$a->ids) }}" method="post" style="display:none" id="delete-id-{{$a->ids}}">

                                                {{csrf_field()}} {{method_field('DELETE')}}

                                                </form>                                        

        										<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) {event.preventDefault();document.getElementById('delete-id-{{$a->ids}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a>

    										</td>

        								</tr>

                                        <script>function myFunction{{$a->ids}}() {var x = document.getElementById("myInput_{{$a->ids}}");if (x.type === "password") {x.type = "text";} else {x.type = "password";}}</script>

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

	</section>

<!--</div>-->

<script>

    $(".toggle-password1").click(function() {



  $(this).toggleClass("fa-eye fa-eye-slash");



});

</script>

<script>

    function myFunctions() 

    {

    var x = document.getElementById("myInput");

    if (x.type === "password") 

    {

    x.type = "text";}

    else 

    {

    x.type = "password";

    }

    }</script>

<script type="text/javascript">

$(document).ready(function(){

     $("#main_telephone").mask("(999) 999-9999");

   $("#main_fax").mask("(999) 999-9999");

  

    var table = $('#sampleTable1').DataTable({
        "pagingType": "input",

       dom: 'Bfrtlip',

       buttons: [

            {

                extend:'excelHtml5',

                messageTop: 'List of Domyinsurance Email / Telephone Extension',

                text:  '<i class="fa fa-file-excel-o"></i>&nbsp; Excel',

                title: $('h4').text(),

                customize: function( xlsx ) 

                {

                var sheet = xlsx.xl.worksheets['sheet1.xml'];

                

                          $('row c[r^="A"]',sheet).attr('s','51'); 

                          $('c[r^="E"]', sheet).attr('s','50');

               },

                exportOptions: {

                columns: [0,1,2,3,4,5],

               }

            },

            

            {

                extend: 'pdfHtml5',

                text:   '<i class="fa fa-file-pdf-o"></i>&nbsp;  PDF',

                    customize: function (doc) {

                        doc.styles['td:nth-child(2)'] = { 

                            width: '300px',

                           'max-width': '300px'

                        };

						doc.content.splice(0,1);

						var now = new Date();

						var jsDate = now.getDate()+'-'+(now.getMonth()+1)+'-'+now.getFullYear();

						var logo = 'data:image/jpeg;base64,{{$logo->logourl}}';

						doc.pageMargins = [20,100,20,20];

						doc.defaultStyle.fontSize = 10;

						doc.styles.tableHeader.fontSize = 11;

						doc.styles.tableHeader.fillColor = '#ffff99';

						doc.styles.tableHeader.color = '#000000';

						doc['header']=(function() {

							return {

								columns: [{

									    alignment: 'center',

										image: logo,

										height:50,

										

										margin: [10,10,-140,10]

									},{

										alignment: 'center',

										text: 'List of Domyinsurance Email / Telephone Extension',

										fontSize: 12,

										margin: [-280,70,10,10],

									},],

								margin: [20, 0, 0,22],alignment: 'center',

							}

						});

						var objLayout = {};

						objLayout['hLineWidth'] = function(i) { return 1; };

						objLayout['vLineWidth'] = function(i) { return 1; };

						objLayout['hLineColor'] = function(i) { return '#000'; };

						objLayout['vLineColor'] = function(i) { return '#000'; };

						objLayout['paddingLeft'] = function(i) { return 12; };

						objLayout['paddingRight'] = function(i) { return 12; };

						objLayout['paddingTop'] = function(i) { return 8; };

						objLayout['paddingBottom'] = function(i) { return 8; };

						doc.content[0].layout = objLayout;

				},

                 exportOptions: {

                 columns: [0,1,2,3,4,5], // Only name, email and role

                },

                

            },

            {

           extend: 'print',

          text: '<i class="fa fa-print"></i>&nbsp; Print',

           title: $('h6').text(),

         customize: function ( win ) {

                    $(win.document.body)

                        .css( 'font-size', '10pt' )

                        .prepend(

                            '<center><img src="https://financialservicecenter.net/public/business/{{$logo->logo}}"/><br style="text-align:center;">List of Email / Telephone Extension</center>'

                        );

                    $(win.document.body).find( 'table' )

                        .addClass( 'compact' )

                        .css( 'font-size', 'inherit' );

                },

         exportOptions: {

          columns: [0,1,2,3,4,5]

      },

      footer: true,

      autoPrint: true

    },

        ],

       "columnDefs": [{

          "searchable": false,

          "orderable": true,

          "targets": 2,

          "orderData": [ 0, 1 ]

        } ],

        "order": [[ 1, 'asc' ]]

    });

    $('#goToPage').on('click', function() {
        var pageNumber = parseInt($('#pageInput').val(), 10) - 1; // DataTables is zero-based
        if (!isNaN(pageNumber) && pageNumber >= 0 && pageNumber < table.page.info().pages) {
            table.page(pageNumber).draw('page');
        }
    });

    table.on( 'order.dt search.dt', function () {

       table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

          cell.innerHTML = i + 1;

          table.cell(cell).invalidate('dom'); 

       } );

    } ).draw();

});


</script>

<script src="https://cdn.rawgit.com/simonbengtsson/jsPDF/requirejs-fix-dist/dist/jspdf.debug.js"></script>

<script src="https://unpkg.com/jspdf-autotable@2.3.2"></script>

<script>

    function generate() {

  var doc = new jsPDF('p', 'pt');

  var res = doc.autoTableHtmlToJson(document.getElementById("sampleTable1"));

  doc.autoTable(res.columns, res.data, {margin: {top: 80}});

  var header = function(data) {

    doc.setFontSize(20);

    doc.setTextColor(10);

    doc.setFontStyle('normal');

   // doc.addImage(headerImgData, 'JPEG', data.settings.margin.left, 20, 50, 50);

    doc.text("List of Email / Telephone Extension", data.settings.margin.left, 50);

  };

  var options = {

    beforePageContent: header,

    margin: {

      top: 80

    },

    startY: doc.autoTableEndPosY() + 20

  };

  doc.autoTable(res.columns, res.data, {margin: {top: 80}}, options);

  doc.save("table.pdf");

}

</script>

<!-- Modal -->

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog modal-lg" role="document">

    <div class="modal-content">

      <div class="modal-body" style="width: 100%;">

      <div class="table-responsive" id="printThis">

          <div style=" text-align: center; "> <img src="{{asset('/public/admincss/img/logo.png')}}" alt=""> </div>

        <h5 class="modal-title" id="exampleModalLabel"><p style="text-align:center;margin: 10px 0px;font-size: 16px;padding-top: 7px;border-top: 1px solid;font-weight:bold;">List of EE / User &nbsp; Email - Telephone Extension</p></h5>

					<table class="table table-hover table-bordered" id="emailtable">

							<thead>

							  	<tr>

								    <th style="text-align:center">No.</th>

									<th style="text-align:center" width="80px;">E / U</th>

									<th style="text-align:center">Name </th>

									<th style="text-align:center;width:200px !important;">Email </th>

									<th style="text-align:center">Ext.</th>

									<th style="text-align:center">Location</th>

								</tr>

							</thead>

							<tbody>

							    @foreach($email as $a)

								<tr>

									<td style="text-align:center;">{{$loop->index+1}}</td>

									<td style="text-align:center;">@if($a->type =='employee') E @elseif($a->type =='user') U @elseif($a->for_whom =="Other") Z @endif </td>

									<td>@if($a->for_whom !="Other"){{ucwords($a->firstName_1.' '.$a->middleName_1.' '.$a->lastName_1)}} @else {{'Other'}} @endif</td>

									<td>{{$a->email}}</td>	

									<td><center>{{$a->ext}}</center></td>

									<td>@if($a->for_whom !="Other") {{$a->location}} @else {{'---'}} @endif</td>

								</tr>

								@endforeach

                             </tbody>

						</table>

					</div>

				<div class="row ">

				<div class="col-xs-12" style="text-align: center;">

				    <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>

                    <button id="btnPrint" type="button" class="btn btn-success" style="visibility:hidden;">Print</button>

				</div>

				</div>

      </div>



    </div>

  </div>

</div>

<script>

document.getElementById("btnPrint").addEventListener("click", function() {

     var printContents = document.getElementById('printThis').innerHTML;

     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;

});
</script>

<script type="text/javascript">
$(document).ready(function() {
	var table = $('#emailtable').DataTable({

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

text:      '<img src="{{ s3_public_url('admincss/img/icon_csv.png')}}">',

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
});
    </script>

    <script type="text/javascript">
$(document).ready(function() {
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
});
    </script>

@endsection() 











