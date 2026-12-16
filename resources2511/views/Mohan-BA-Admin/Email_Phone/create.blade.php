@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
	.dataTables_wrapper .dataTables_filter {
		float: left !important;
		text-align: right;
	}
	.dataTables_filter {
		width: 40%;
		float: left;
		margin-top: 0px;
		margin-bottom: 10px;
	}
	.form-check {
		width: 50%;
		float: left;
	}

	.preview_btns {

		position: absolute;

		width: auto;

		margin-top: 50px;

		margin-left: 33%;

		z-index: 100;

	}

	.btn-primary {

		background-color: #3c8dbc;

		border-color: #367fa9;

	}

	.fa-edit {

		color: #0f4cc5 !important;

		padding: 5px;

	}

	.btn-view-edit,
	.btn-delete {

		background: transparent;

	}

	.toggle-password1 {

		position: absolute;

		margin-top: 3px !important;

		margin-left: -20px !important;

	}

	/* === */

	.table>thead>tr>th {
		padding-right: 25px !important;
		white-space: nowrap;
	}

	table.dataTable thead .sorting::after,
	table.dataTable thead .sorting_asc::after,
	table.dataTable thead .sorting_desc::after,
	table.dataTable thead .sorting_asc_disabled::after,
	table.dataTable thead .sorting_desc_disabled::after {
		bottom: 5px;
		right: 5px;
	}

	div.dataTables_wrapper div.dataTables_filter label {
		display: flex;
		align-items: center;
	}

	div.dataTables_wrapper div.dataTables_filter input {
		width: 100% !important;
	}

	.table-responsive {
		width: 100%;
	}
	.pass-box {position: relative;display: flex;}
	.pass-box > .toggle-password {position: absolute;top: 50%;right: 10px;transform: translateY(-50%);}
	.pass-box > .form-control {width: 100%;}
	.box-tools .p_1200 {padding-left: 15px !important;}
	.box-tools > form {display: flex;justify-content: center;flex-wrap: wrap;}
	.table-footer {display: flex;align-items: center;flex-wrap: wrap;row-gap: 10px;justify-content: space-between;}
	.box{float: left;}
	.btn-action {
		margin: 0;
	}
	.dataTables_length, .dataTables_info {
		width: 25% !important;
		display: inline-block;
	}
	.dataTables_wrapper .dataTables_info {
		clear: both;
		float: unset !important;
		padding-top: .755em;
	}
	@media (max-width:1400px) {
		.button-box{display: flex; align-items: center; justify-content: center; flex-wrap: wrap; row-gap: 5px;}
		.preview_btns {position: unset;margin: 0 !important;width: 100%;margin-top: 15px !important;}
	}

	@media (max-width: 767px) {
		.box-tools > form {display: block;}
		table.table-bordered.dataTable th, table.table-bordered.dataTable td {
			border-left-width: 1px solid #000;
		}
		.table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
			border-left: 1px solid #000;
		}
		.table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
			border-top: 1px solid #000;
		}
		.table-responsive > .table-bordered > tbody > tr:last-child > td, .table-responsive > .table-bordered > tbody > tr:last-child > th, .table-responsive > .table-bordered > tfoot > tr:last-child > td, .table-responsive > .table-bordered > tfoot > tr:last-child > th {
			border-bottom: 1px solid #000;
		}
		div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
			text-align: center;
			width: 100%;
		}
	}

	@media (max-width:550px) {
		.dataTables_filter {width: 100%;}
		.col-xs-6{width: 100%;}
	}

	@media (min-width:1200px) and (max-width:1400px) {
		.get-access {width: 19%;}
	}
	@media (max-width:1151px) {
		.table-responsive:has(#exampleletter) {
			overflow-x: hidden !important;
		}

		.table-responsive:has(#exampleletter) table {
			display: block !important;
			overflow-x: auto !important;
		}
	}
	@media (max-width:1080px) {
		.dataTables_info {
			float: unset;
			margin-bottom: 0px;
			text-align: right;
		}
		.dataTables_length, .dataTables_info {
			width: 50% !important;
			display: inline-block;
		}
	}
	@media (max-width:450px) {
		.dataTables_length, .dataTables_info {
			width: 100% !important;
			display: inline-block;
		}
	}
</style>

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

<div class="main">

	<!-- MAIN CONTENT -->

	<section class="content-header">

		<h1>Email / Telephone Setup</h1>

	</section>

	<div class="main-content">

		<section class="content">

			<div class="container-fluid">

				<div class="panel">

					<div class="panel-body" style="padding: 0;">

						<div class="box-header">

							<div class="Branch" style="margin-bottom:0px;">

								<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

							</div>

							<div class="col-md-12" style="padding: 10px 0px;">

								<div class="box-tools">

								<form method="post" action="{{ route('Email_Phone.store') }}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
									{{ csrf_field() }}

									<div class="col-lg-2 col-md-6 col-xs-6 telephone3 p_1200" style="padding-left:0;">
										<label>Name</label>
										<input type="text" name="name" id="name" required class="form-control" placeholder="Please Enter Main Name">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone3 p_1200" style="padding-left:0;">
										<label>Address</label>
										<input type="text" name="address" id="address" required class="form-control" placeholder="Please Enter Main Address">
									</div>

									<div class="col-lg-3 col-md-6 col-xs-6 telephone1 p_1200">
										<label>Email</label>
										<input type="email" name="main_email" class="form-control" required placeholder="Please Enter Main Email">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone2 p_1200" style="padding-left:0;">
										<label>Telephone</label>
										<input type="text" name="main_telephone" id="main_telephone" required class="form-control" maxlength="10" placeholder="9999999999">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone3 p_1200" style="padding-left:0;">
										<label>Fax</label>
										<input type="text" name="main_fax" id="main_fax" class="form-control" placeholder="Please Enter Main Fax">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone4 p_1200" style="padding-left:0;">
										<label>Password</label>
										<label onclick="togglePasswordVisibility()" style="position: absolute; margin-top: 35px; right: 25px;">
											<i class="fa fa-eye toggle-password" style="cursor:pointer; color: #337ab7;"></i>
										</label>
										<input type="password" class="form-control" name="password" id="myInput" required placeholder="Please Enter Main Password">
									</div>

									<div class="col-lg-2 col-md-12 col-xs-12 telephone5 p_1200 get-access" style="padding-left:0;">
										<label style="margin-bottom:0;">Get Access</label><br>
										<a class="btn btn-warning" href="{{ url('your-access-url') }}" style="margin-right:8px; padding: 6px 15px; margin-top: 3px;">Access</a>
									</div>

									<div class="card-footer" style="margin-top: 30px;">
										<div class="form-group sc-btn">
											<div class="col-xs-12">
												<div class="btn-box">
													<ul>
														<li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
														<li><a class="btn_new_cancel" href="{{ url('Ganesh-Admin/Email_Phone/create') }}">Cancel</a></li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</form>
								
								</div>

							</div>

						</div>

						<hr style="border-top: 2px solid #575757;">

						<div class="col-md-12">

							<div class="Branch" style="margin-bottom:0px;">

								<h1>List of Domyinsurance EE / User Email - Telephone Extension Information</h1>

							</div>

						</div>

						<div class="clear clearfix"></div>

						<!-- <div class="col-md-12 preview_btns">

							<div class="button-box">

								<a data-toggle="modal" data-target="#exampleModal" style="color:#FFF;background:#e67300  !important;cursor:pointer; margin-right:10px;padding: 9px 15px;" target="_blank">Preview</a>

								<a style="color:#FFF;background:#e67300 !important;cursor:pointer; !important; margin-right:10px;padding: 9px 15px;" target="_blank">Access</a>

								<a class="add_nmail" href="#" style="color:#FFF;background:#e67300  !important; margin-right:10px;padding: 9px 15px;">Add New Email / Telephone Extension</a>

								<a  data-toggle="modal" data-target="#exampleModal" style="cursor: pointer;margin-right:8px;background:linear-gradient(to bottom, #ffb963 0%, #ff9966 100%) !important;" target="_blank">Preview</a>

							</div>

						</div> -->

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
											<th style="width: 40px; min-width: 40px;">ID</th>
											<th style="width:30%; min-width:150px;">Name</th>
											<th style="width:30%; min-width:150px;">Email</th>
											<th style="width:30%; min-width:150px;">Address</th>
											<th style="width: 80px; min-width: 80px;">Telephone</th>
											<th style="width: 75px;min-width: 75px;">Action </th>
										</tr>
									</thead>
									<tbody>
									 @foreach($emailtelephone as $telephone)
                                        <tr>
										    <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
											<td  class="" style="">{{$telephone->name}}</td>
											<td  class="" style="">{{$telephone->main_email}}</td>
											<td  class="" style="">{{$telephone->address}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->main_telephone}}</td>
											<td  class="text-center" style="text-align:center">
												<a class="btn-action btn-view-edit" href="{{route('Email_Phone.edit', $telephone->id)}}"style="margin: 0;"><i class="fa fa-edit"style="margin: 0;"></i></a>
												<form action="{{ route('Email_Phone.destroy',$telephone->id) }}" method="post" style="display:none" id="delete-id-{{$telephone->id}}">
													{{csrf_field()}} {{method_field('DELETE')}}
												</form>
												<a class="btn-action btn-delete" style="margin: 0;" onclick="if(confirm('Are you sure, You want to delete this record ?'))
												{event.preventDefault();document.getElementById('delete-id-{{$telephone->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
											</td>
							            </tr>
									 @endforeach
									 </tbody>
									</table>
									</div>
									<!-- <div class="table-footer">
										<div class="dataTables_length" id="sampleTable1_length">
											<label>Show <select name="sampleTable1_length" aria-controls="sampleTable1" class="form-control input-sm">
													<option value="10">10</option>
													<option value="25">25</option>
													<option value="50">50</option>
													<option value="100">100</option>
												</select> entries
											</label>
										</div>
										<div class="dataTables_info" id="sampleTable1_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div>
										<div class="dataTables_paginate paging_simple_numbers" id="sampleTable1_paginate">
											<ul class="pagination">
												<li class="paginate_button previous disabled" id="sampleTable1_previous"><a href="#" aria-controls="sampleTable1" data-dt-idx="0" tabindex="0">Previous</a></li>
												<li class="paginate_button active"><a href="#" aria-controls="sampleTable1" data-dt-idx="1" tabindex="0">1</a></li>
												<li class="paginate_button next" id="sampleTable1_next"><a href="#" aria-controls="sampleTable1" data-dt-idx="3" tabindex="0">Next</a></li>
											</ul>
										</div>
									</div> -->
								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

		</section>
	<div>
</div>

<script>
	function togglePasswordVisibility() {
		const passwordInput = document.getElementById("myInput");
		const toggleIcon = document.querySelector(".toggle-password");
		
		if (passwordInput.type === "password") {
			passwordInput.type = "text";
			toggleIcon.classList.remove("fa-eye");
			toggleIcon.classList.add("fa-eye-slash");
		} else {
			passwordInput.type = "password";
			toggleIcon.classList.remove("fa-eye-slash");
			toggleIcon.classList.add("fa-eye");
		}
	}
</script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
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

extend:    'copyHtml5',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_copy.png">',

titleAttr: 'Copy',

exportOptions: {

	columns: "thead th:not(.noExport)"

}

},

{

extend:    'excelHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_xlsx.png">',

titleAttr: 'Excel',

exportOptions: {

	columns: "thead th:not(.noExport)"

}

},

{

extend:    'csvHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_csv.png">',

titleAttr: 'CSV',

exportOptions: {

	columns: "thead th:not(.noExport)"

}

},

{

extend:    'pdfHtml5',

title: 'List of Ratings',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_pdf.png">',

titleAttr: 'PDF',

exportOptions: {

	columns: "thead th:not(.noExport)"

}

},

{

extend:    'print',

text:      '<img src="http://www.domyinsurance.com/live/public/admincss/img/icon_print.png">',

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