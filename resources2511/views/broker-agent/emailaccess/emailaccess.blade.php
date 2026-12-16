@extends('broker-agent.brokerlayouts.app')

@section('main-content')

<style>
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

	@media (max-width:1400px) {
		.button-box{display: flex; align-items: center; justify-content: center; flex-wrap: wrap; row-gap: 5px;}
		.preview_btns {position: unset;margin: 0 !important;width: 100%;margin-top: 15px !important;}
	}

	@media (max-width: 767px) {
		.box-tools > form {display: block;}
	}

	@media (max-width:550px) {
		.dataTables_filter {width: 100%;}
	}
</style>


<style>
    .business_juris {
        width: 26%;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        /* margin-top: 10px; */
        white-space: nowrap;
        text-align: right;
    }
    td .btn-view-edit > i {
        border: 1px solid #367fa9;
        color: #3db0e1;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    .fa-edit {
        color: #0f4cc5 !important;
        padding: 5px;
    }
    td .btn-view-edit, td .view-btn, td .btn-delete, td .btn-view-print {
        background: none !important;
        display: inline-block;
        cursor: pointer;
    }
    a:hover, a:focus {
        color: #3b98c8;
        text-decoration: none;
    }
    td .btn-delete > i {
        border: 1px solid #da0206;
        color: #da0206;
        height: 27px;
        width: 27px;
        line-height: 1.4;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .fa-trash {
        color: #ef1010 !important;
        padding: 5px !important;
        margin: 0px !important;
    }
    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {
        vertical-align: middle;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
    }
    .w-10 {
        width: 32%;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label, .business_tab.business_juris > .control-label, .business_tab.business_city > .control-label, .business_tab.business_county > .control-label, .business_tab.business_license > .control-label, .business_tab.business_expire > .control-label, .insu_tab.insu_state > label, .insu_tab.insu_type_l > label, .insu_tab.insu_licen_id > label, .insu_tab.insu_expire > label, .insu_tab.insu_notes > label, .insu_tab .insu_license > label {
        text-align: left !important;
        width: 100%;
    }
    .business_tab label {
        font-size: 16px;
        font-weight: normal;
    }
    .new_set {
        float: left;
        width: 68% !important;
        margin-left: 16% !important;
        margin-right: 20% !important;
    }
    .content-header {
        background: #fafbfc !important;
        color: #6c757d !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-align: center !important;
    }
    section.content-header {
        display: inline-block;
        background: #fafbfc !important;
        color: #6c757d !important;
        border: 2px solid #222 !important;
        text-align: center;
        width: 100%;
    }
    .dashbaordheader {
        padding: 5px 11px 5px !important;
        background: #d2ebf5 !important;
    }
    .dashbaordheader h1 {
        width: 100% !important;
    }
    .content-header > h1 {
        margin: 0;
        font-size: 24px;
    }
    .dashbaordheader h1 {
        margin: 0px !important;
        text-align: center;
        width: 72%;
    }
    .help-block strong { color:#bd2626; }
    .help-block { color:#bd2626; }
    .modal-dialog .modal-content {
        width: 100% !important;
        max-width: 800px;
        margin: auto;
    }
    #table3_length, #table7_length {
        width: 50%;
        text-align: left !important;
        float: left;
    }
    #table3_info, #table7_info {
        width: 50%;
        /* text-align: right !important; */
    }
    .close-btn {
	    position: absolute;
        top: 50%;
        right: 5px !important;
        transform: translateY(-50%);
        color: #000 !important;
        opacity: 1 !important;
        font-size: 25px;
        /* border: 1px solid #000 !important; */
        width: 25px;
        height: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 0 !important;
    }
    button.close {
        -webkit-appearance: none;
        padding: 0;
        cursor: pointer;
        background: 0 0;
        border: 0;
    }
    .panel .panel-heading .panel-title {
        background: #4cabe2c2;
        margin: 0;
        color: #fff !important;
        font-weight: 500;
        padding: 5px;
        font-size: 27px;
        text-align: center;
    }
    .panel {
        background-color: white !important;
        margin-top: 10px;
    }
    .container-fluid {
        padding-right: 15px !important;
        padding-left: 15px !important;
        margin-right: auto ;
        margin-left: auto;
    }
    .panel-group .panel {
        margin-top: 0;
        padding: 10px 10px;
        margin: 10px 0;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    .panel-group .panel {
        margin-top: 5px !important;
    }
    #accordion .panel .panel-heading .panel-title {
        border-top: 3px solid #4cabe2c2 !important;
        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: 0.25rem;
    }
    .panel .panel-heading .panel-title {
        padding: 0px;
    }
    .panel-title > a {
        display: block;
        font-size: 15px;
        color: #075387;
        padding: 15px;
        text-decoration: none;
    }
    .panel-title > a {
        text-align: left;
    }
    .panel-title > a.collapsed::before {
        float: right !important;
        content: "\f067";
    }
    .panel-title > a::before {
        padding-right: 30px;
    }
    .panel-title > a::before {
        float: right !important;
        font-family: FontAwesome;
        content: "\f068";
        padding-right: 5px;
    }
    .panel-title > a {
        font-size: 15px;
        color: #075387;
    }
	.panel .panel-body {
		padding: 15px !important;
	}
	.btn-box > ul {
		display: flex;
		justify-content: center;
		padding: 0;
		list-style: none;
		width: 100%;
		column-gap: var(--col-gap) !important;
	}
	.btn_new_save, .btn_new_cancel {
		padding: 0px !important;
		width: 78px !important;
		height: 26px !important;
		border-radius: 7px !important;
	}
	ol, ul {
		margin-top: 0;
		margin-bottom: 10px;
		list-style: none;
	}
	.btn_new_cancel {
		cursor: pointer;
		margin: 0 !important;
		margin-left: 15px !important;
	}
	.dataTables_wrapper .dataTables_filter {
		float: left !important;
		text-align: right !important;
		margin-bottom: 5px;
	}
    @media (max-width: 400px) {
            #exampleModal .table-responsive  {overflow-x: hidden;}
            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
        }
    .table > tbody > tr > td{
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }
    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%;}
    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}
    .dataTables_paginate{width: 50%;}
    @media (max-width:1199px) {
        .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
        .dataTables_paginate{width: 100%;}
    }
    @media (max-width:991px) {
        .box-tools > form {
            display: block;
            justify-content: center;
            flex-wrap: wrap;
        }
    }
    @media (max-width:1278px) {
        .table-responsive:has(#exampleletter) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#exampleletter) table {
            display: block !important;
            overflow-x: auto !important;
        }
    }
    @media (max-width: 450px) {
        .dataTables_length, .dataTables_info {width: 100% !important;}
        .m-10 {
            margin-top: 30px;
        }
    }
    @media (max-width: 400px) {
        .dataTables_paginate.paging_input{white-space: wrap !important;}
        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
    }
    @media screen and (max-width: 767px) {
        .dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_length{text-align:left;}
    }
    @media screen and (max-width: 767px) {
        .table-responsive {
        width: 100%;
        margin-bottom: 15px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: none;
        }
    }
    @media (max-width:450px) {
        div.dataTables_wrapper div.dataTables_length {
        text-align: right;
        }}
        @media only screen and (min-width: 421px) and (max-width: 768px) {
    .panel-body {
        margin-top: 0px !important;
    }
    }
    @media (max-width: 1299px) {
        .nav-tabs > li {
            width: 25% !important;
            float: left !important;
            margin-bottom: 5px;
        }
    }
    @media (max-width:991px) {
        .form-tab label {
            padding: 5px 15px !important;
        }
    }
    @media (max-width: 600px) {
        .nav-tabs > li {
            width: 100% !important;
            margin-bottom: 5px;
            float: left !important;
        }
    }
    @media only screen and (min-width: 421px) and (max-width: 768px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media only screen and (max-width: 420px) {
        .panel-body {
            margin-top: 0px !important;
        }
    }
    @media (max-width: 480px) {
        .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-8 {
            width: 100%;
        }
    }
</style>
<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<!-- MAIN -->

<div class="main">

	<!-- MAIN CONTENT -->

	<section class="content-header  dashbaordheader">

		<h1>Email / Telephone Setup</h1>

	</section>

	<div class="main-content">



		<div class="container-fluid" style="">

			<div class="panel"style="margin-top: 10px;background: #ecf0f5;box-shadow:none;border-radius: 0;">

				<div class="panel-headline">

					<div class="panel-body">



						<div class="box-header">

							<div class="Branch" style="margin-bottom:0px;">

								<h1>Domyinsurance Main / &nbsp;&nbsp; Email - Telephone - Fax Information</h1>

							</div>

							<div class="col-md-12" style="padding: 10px 0px;">

								<div class="box-tools">

								 <form method="post" action="{{route('agentemailaccess.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">
									{{csrf_field()}}
								
									<div class="col-lg-2 col-md-6 col-xs-6 telephone3 p_1200">
										<label>Name</label>
										<input type="name" name="name" class="form-control" required placeholder="Please Enter Main Name">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone3 p_1200">
										<label>Address</label>
										<input type="text" name="address" class="form-control" required placeholder="Please Enter Main Address">
									</div>

									<div class="col-lg-3 col-md-6 col-xs-6 telephone1 p_1200">
										<label>Email</label>
										<input type="email" name="main_email" class="form-control" required placeholder="Please Enter Main Email">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone2 p_1200" style="padding-left:0px;">
										<label>Telephone</label>
										<input type="text" name="main_telephone" id="main_telephone" maxlength="10" required class="form-control" placeholder="Please Enter Main Telephone">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone2 p_1200" style="padding-left:0px;">
										<label>Fax</label>
										<input type="text" name="main_fax" id="main_fax" required class="form-control" placeholder="Please Enter Main Fax">
									</div>

									<div class="col-lg-2 col-md-6 col-xs-6 telephone2 p_1200" style="padding-left:0;">
										<label>Password</label>
										<label onclick="togglePasswordVisibility()" style="position: absolute; margin-top: 35px; right: 25px;">
											<i class="fa fa-eye toggle-password" style="cursor:pointer; color: #337ab7;"></i>
										</label>
										<input type="password" class="form-control" name="password" id="myInput" required placeholder="Please Enter Main Password">
									</div>

									<div class="col-lg-2 col-md-12 col-xs-12 telephone5 p_1200 get-access" style="padding-left:0px;">
										<label style="margin-bottom:0px;">Get Access</label><br>
										<a class="btn btn-warning" style="margin-right:8px; padding: 6px 15px; margin-top: 3px;" target="_blank">Access</a>
										<!-- <input type="submit" name="submit" class="btn btn-primary" style="margin-top: 4px;" value="Save"> -->
									</div>

									<div class="card-footer">
										<div class="form-group sc-btn">
											<div class="col-lg-6 col-md-8 col-md-offset-3" style="margin-top: 30px;">
												<div class="btn-box">
													<ul >
														<li class="m-10"><input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0; padding: 0 !important; color: #fff !important; width: 78px !important; border-radius: 7px !important;"></li>
														<li class="m-10"><a class="btn_new_cancel" href="" style="margin: 0; padding: 0 !important; width: 78px !important; border-radius: 7px !important;">Cancel</a></li>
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
											<th style="width:16%; min-width:80px;">Action </th>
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
												<a class="btn-action btn-view-edit" href="{{route('agentemailaccess.edit', $telephone->id)}}"><i class="fa fa-edit"></i></a>
												<form action="{{ route('agentemailaccess.destroy',$telephone->id) }}" method="post" style="display:none" id="delete-id-{{$telephone->id}}">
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

		</div>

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
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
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

