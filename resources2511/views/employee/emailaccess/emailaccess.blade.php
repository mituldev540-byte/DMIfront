@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>

a i.fa.fa-edit, button i.fa.fa-edit {
    color: #3db0e1 !important;
    border: 1px solid #3db0e1 !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    transition: all 0.2s;
    border-radius: 3px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    margin-top: 6px;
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
	
    
    div.dataTables_wrapper div.dataTables_paginate {margin: 0;white-space: nowrap;text-align: right;}    
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
	.box {position: relative;border-radius: 3px;background: #ffffff;border-top: 3px solid #d2d6de;border-top-color: rgb(210, 214, 222);margin-bottom: 20px;width: 100%;box-shadow: 0 1px 1px rgba(0,0,0,0.1);height: 100%;display: inline-block;}
	.box.box-success {border-top-color: #00a65a;}
	.box-header {color: #444;display: block;padding: 10px;position: relative;}
	.table-responsive:has(> #sampleTable1){margin-bottom: 15px;}

	@media (max-width:1400px) {
		.button-box{display: flex; align-items: center; justify-content: center; flex-wrap: wrap; row-gap: 5px;}
		.preview_btns {position: unset;margin: 0 !important;width: 100%;margin-top: 15px !important;}
	}

	@media (max-width: 1199px) {
		.box-tools > #myForm > div:not(:last-child) {margin-bottom: 10px;}
	}

	@media (max-width: 991px) {
		.Branch {width: 90% !important;margin-left: auto !important;margin-right: auto !important;float: none;}
		.Branch h1{padding: 5px;}
		div.dataTables_wrapper div.dataTables_length {width: 50%;}
		div.dataTables_wrapper div.dataTables_info{margin-bottom: 10px; text-align: right;}
	}

	@media (max-width: 767px) {
		.box-tools > form {display: block;}
	}

	@media (max-width:550px) {
		.dataTables_filter {width: 100%;}
	}

	@media (min-width: 1200px) and (max-width: 1400px) {
		.get-access {width: 20%;}
	}


	.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
div#exampleletter_filter{
	width: 100% !important;
}


.dataTables_info, .dataTables_length {
	
		width: 25%;float: left;
	}
	.dataTables_info{
		position: absolute;
		left: 30%;
	}
</style>



<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>

<div class="main">

	<!-- MAIN CONTENT -->

	<section class="content-header">

		<h3>Email / Telephone Setup</h3>

	</section>

	<div class="main-content">
	@if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
		<section class="content">

			<div class="row">

				<div class="col-md-12">

					<div class="box box-success">



						<div class="box-header">

							<div class="Branch" style="margin-bottom:0px;">

								<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

							</div>

							<div class="col-xs-12" style="padding: 10px 0px;">

								<div class="box-tools">

						        <form method="post" action="{{ route('emailaccess.store') }}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
									{{ csrf_field() }}

									<div class="col-lg-3 col-md-6 col-xs-6 p_1200">
										<label>Name</label>
										<input type="name" name="name" class="form-control" required placeholder="Please Enter Main Name">
									</div>

									<div class="col-lg-3 col-md-6 col-xs-6 p_1200">
										<label>Address</label>
										<input type="name" name="address" class="form-control" required placeholder="Please Enter Main Address">
									</div>
									
									<div class="col-lg-3 col-md-6 col-xs-6 telephone1 p_1200">
										<label>Email</label>
										<input type="email" name="main_email" class="form-control" required placeholder="Please Enter Main Email">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6  telephone2 p_1200" style="padding-left:0px;">
										<label>Telephone</label>
										<input type="text" name="main_telephone" id="main_telephone" maxlength="10" required class="form-control" placeholder="9999999999">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6  telephone3 p_1200" style="padding-left:0px;">
										<label>Fax</label>
										<input type="text" name="main_fax" id="main_fax" required class="form-control" placeholder="Please Enter Main Fax">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone4 p_1200" style="padding-left:0;">
										<label>Password</label>
										<label onclick="togglePasswordVisibility()" style="position: absolute; margin-top: 35px; right: 25px;">
											<i class="fa fa-eye toggle-password" style="cursor:pointer; color: #337ab7;"></i>
										</label>
										<input type="password" class="form-control" name="password" id="myInput" required placeholder="Please Enter Main Password">
									</div>

									<div class="col-lg-2 col-md-12 col-xs-12  telephone5 p_1200 get-access" style="padding-left:0px;">
										<label style="margin-bottom:0px;">Get Access</label><br>
										<a class="btn btn-warning" style="margin-right:8px; padding: 6px 15px; margin-top: 3px;" target="_blank">Access</a>
										<input type="submit" name="submit" class="btn btn-primary" style="margin-top: 4px;" value="Save">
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

						<div class="col-md-12 preview_btns">

							<div class="button-box">

								<a data-toggle="modal" data-target="#exampleModal" style="color:#FFF;background:#e67300  !important;cursor:pointer; margin-right:10px;padding: 9px 15px;" target="_blank">Preview</a>

								<a style="color:#FFF;background:#e67300 !important;cursor:pointer; !important; margin-right:10px;padding: 9px 15px;" target="_blank">Access</a>

								<a class="add_nmail" href="#" style="color:#FFF;background:#e67300  !important; margin-right:10px;padding: 9px 15px;">Add New Email / Telephone Extension</a>

								<!--<a  data-toggle="modal" data-target="#exampleModal" style="cursor: pointer;margin-right:8px;background:linear-gradient(to bottom, #ffb963 0%, #ff9966 100%) !important;" target="_blank">Preview</a>-->

							</div>

						</div>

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
											<th style="width:5%; min-width:60px;">ID</th>
											<th style="width:30%; min-width:150px;">Name</th>
											<th style="width:30%; min-width:150px;">Email</th>
											<th style="width:30%; min-width:150px;">Address</th>
											<th style="width:30%; min-width:150px;">Telephone</th>
											<th style="width:12%;">Action </th>
										    </tr>
									    </thead>
									 <tbody>
										
									 @foreach($emailtelephone as $telephone)
                                        <tr>
										    <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->name}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->main_email}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->address}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->main_telephone}}</td>
											<td class="text-center" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
											<a class="btn-action btn-view-edit" href="{{ route('emailaccess.edit', $telephone->id) }}">
												<i class="fa fa-edit"></i>
											</a>
											
											<form action="{{ route('emailaccess.destroy', $telephone->id) }}" method="post" style="display:none" id="delete-id-{{ $telephone->id }}">
												{{ csrf_field() }} {{ method_field('DELETE') }}
											</form>
											
											<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?')) { event.preventDefault(); document.getElementById('delete-id-{{ $telephone->id }}').submit(); } else { event.preventDefault(); }" href="#">
												<i class="fa fa-trash"></i>
											</a> 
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

		</section>
		@else
		@if($emp->email_access == '1')
		<section class="content">

			<div class="row">

				<div class="col-md-12">

					<div class="box box-success">



						<div class="box-header">

							<div class="Branch" style="margin-bottom:0px;">

								<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

							</div>

							<div class="col-md-12" style="padding: 10px 0px;">

								<div class="box-tools">

								<form method="post" action="{{ route('emailaccess.store') }}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
									{{ csrf_field() }}

									<div class="col-lg-3 col-md-6 col-xs-6 p_1200">
										<label>Name</label>
										<input type="name" name="name" class="form-control" required placeholder="Please Enter Main Name">
									</div>

									<div class="col-lg-3 col-md-6 col-xs-6 p_1200">
										<label>Address</label>
										<input type="name" name="address" class="form-control" required placeholder="Please Enter Main Address">
									</div>
									
									<div class="col-lg-3 col-md-6 col-xs-6 telephone1 p_1200">
										<label>Email</label>
										<input type="email" name="main_email" class="form-control" required placeholder="Please Enter Main Email">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6  telephone2 p_1200" style="padding-left:0px;">
										<label>Telephone</label>
										<input type="text" name="main_telephone" id="main_telephone" maxlength="10" required class="form-control" placeholder="9999999999">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6  telephone3 p_1200" style="padding-left:0px;">
										<label>Fax</label>
										<input type="text" name="main_fax" id="main_fax" required class="form-control" placeholder="Please Enter Main Fax">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone4 p_1200" style="padding-left:0;">
										<label>Password</label>
										<label onclick="togglePasswordVisibility()" style="position: absolute; margin-top: 35px; right: 25px;">
											<i class="fa fa-eye toggle-password" style="cursor:pointer; color: #337ab7;"></i>
										</label>
										<input type="password" class="form-control" name="password" id="myInput" required placeholder="Please Enter Main Password">
									</div>

									<div class="col-lg-2 col-md-12 col-xs-12  telephone5 p_1200 get-access" style="padding-left:0px;">
										<label style="margin-bottom:0px;">Get Access</label><br>
										<a class="btn btn-warning" style="margin-right:8px; padding: 6px 15px; margin-top: 3px;" target="_blank">Access</a>
									</div>

									<div class="card-footer">
										<div class="form-group sc-btn">
											<div class="col-lg-6 col-md-8 col-md-offset-3" style="margin-top: 10px;">
												<div class="btn-box">
													<ul>
														<li><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0; padding: 0 !important; color: #fff !important; width: 78px !important; border-radius: 7px !important;"></li>
														<li><a class="btn_new_cancel" href="{{ url('employee/emailaccess') }}" style="margin: 0; padding: 0 !important; width: 78px !important; border-radius: 7px !important;">Cancel</a></li>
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

						<div class="col-md-12 preview_btns">

							<div class="button-box">

								<a data-toggle="modal" data-target="#exampleModal" style="color:#FFF;background:#e67300  !important;cursor:pointer; margin-right:10px;padding: 9px 15px;" target="_blank">Preview</a>

								<a style="color:#FFF;background:#e67300 !important;cursor:pointer; !important; margin-right:10px;padding: 9px 15px;" target="_blank">Access</a>

								<a class="add_nmail" href="#" style="color:#FFF;background:#e67300  !important; margin-right:10px;padding: 9px 15px;">Add New Email / Telephone Extension</a>

								<!--<a  data-toggle="modal" data-target="#exampleModal" style="cursor: pointer;margin-right:8px;background:linear-gradient(to bottom, #ffb963 0%, #ff9966 100%) !important;" target="_blank">Preview</a>-->

							</div>

						</div>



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
											<th style="width:5%; min-width:60px;">ID</th>
											<th style="width:30%; min-width:150px;">Name</th>
											<th style="width:30%; min-width:150px;">Email</th>
											<th style="width:30%; min-width:150px;">Address</th>
											<th style="width:30%; min-width:150px;">Telephone</th>
											<th style="width:12%;">Action </th>
										    </tr>
									    </thead>
									 <tbody>
										
									 @foreach($emailtelephone as $telephone)
                                        <tr>
										    <td  class="text-center" style="text-align:center">{{$loop->index + 1}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->name}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->main_email}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->address}}</td>
											<td  class="text-center" style="text-align:center">{{$telephone->main_telephone}}</td>
											<td  class="text-center" style="text-align:center">
												<a class="btn-action btn-view-edit" href="{{route('emailaccess.edit', $telephone->id)}}"><i class="fa fa-edit"></i></a>
												<form action="{{ route('emailaccess.destroy',$telephone->id) }}" method="post" style="display:none" id="delete-id-{{$telephone->id}}">
													{{csrf_field()}} {{method_field('DELETE')}}
												</form>
												<a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record ?'))
												{event.preventDefault();document.getElementById('delete-id-{{$telephone->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a> 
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

		</section>
		@else
		<h3>You have no access. Please ask administrator.</h3>
		@endif  
		@endif

    </div>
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
});
</script>
@endsection()





