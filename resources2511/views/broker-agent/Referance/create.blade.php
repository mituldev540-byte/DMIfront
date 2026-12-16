@extends('broker-agent.brokerlayouts.app')

@section('main-content')

<style>
	.modal-footer {
		padding: 15px;
		text-align: right;
		border-top: 1px solid #e5e5e5;
		margin-top: 20px;
	}
	.form-horizontal .control-label {
        padding-top: 2px !important;
        margin-bottom: 0;
        text-align: right;
    }
	.form-check{width: 50%;float: left;}

	.form-group label {
		text-align: right;
		font-weight: 700;
	}
	.form-group.file-group {
		display: flex;
		align-items: center;
	}
	.file-upload.btn.btn-primary {
		position: relative;
		width: 160px;
		text-align: center;
	}
	.file-upload.btn.btn-primary input {
		position: absolute;
		top: 0;
		left: 0;
		visibility: hidden;
		height: 100%;
		width: 100%;
	}
	.form-group.file-group .col-md-3.control-label{
		flex: 0 0 25%;
		width: 25%;
	}

	.form-group.file-group .col-lg-6.col-md-12.col-sm-12.col-xs-12.fsc-element-margin {
		flex: 0 0 50%;
		width: 50%;
	}


	@media (max-width:992px) {
		.form-group.file-group {
			display: flex;
		}
		.form-group.file-group .col-md-3.control-label,.form-group.file-group .col-lg-6.col-md-12.col-sm-12.col-xs-12.fsc-element-margin {
			flex: unset;
			width: auto;
			margin: 0 !important;
		}
		}
	@media (max-width:767px) {
		
		.form-group {
			display: block;
		}
		.form-group label {
			text-align: left;
			width: auto;
			white-space: nowrap;
		}
		.file-group{
			display: flex;
		}
		.card-footer .form-group.file-group {
			justify-content: center;
			align-items: center;
		}
		.card-footer .form-group.file-group input, .card-footer .form-group.file-group a {
			margin: 0 !important;
		}
	}
</style>
<style>
  .btn-renew {
    display: block;
    width: 100%;
    color: #444;
    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);
    border: 1px solid #e2a616;
    padding: 8px 0px !important;
    font-size: 14px !important;
    margin-bottom: 0;
  }
  .btn-renew:hover {
    color: #444;
    background: linear-gradient(180deg, #ffe4a3 50%, #f5c34d 50%);
    border: 1px solid #1px solid #e2a616 !important;
    padding: 8px 0px !important;
    font-size: 14px !important;
  }
    .business_juris {
        width: 26%;
    }
    .add-btn {
        float: right;
        /* padding-right: 15px; */
        margin-bottom: -32px;
        position: relative;
        z-index: 1;
    }
    div.dataTables_wrapper div.dataTables_paginate {
        margin-top: 10px;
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
        margin-right:130px;
    }
    .btn-primary {
        box-shadow: none !important;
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
        padding-top: 8px !important;
        padding-bottom: 9px !important;
        text-align: center !important;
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
        /* padding: 6px 8px 6px 8px !important; */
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
    .table-responsive:has(#sampleTable4) {
        overflow-y: hidden;
    }
    @media (max-width:1105px) {
        .table-responsive:has(#sampleTable4) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#sampleTable4) table {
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
<div class="main">

	<!-- Content Header (Page header) -->

    <section class="content-header">
        <div class="row">
            <div class="col-md-6 col-xs-6 text-left">
                    <a href="{{url('broker-agent/agentrefrence')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6  col-xs-6  text-right">
                <h3 style="margin:0;">Reference</h3>
            </div>
        </div>
    </section>

	<!-- Main content -->

	<section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="	">

						<div class="col-md-12">


						<form method="post" action="{{route('agentrefrence.store')}}" class="form-horizontal" id="content" name="content" enctype="multipart/form-data">

							{{csrf_field()}}

							<div class="form-group{{ $errors->has('Referance_name') ? ' has-error' : '' }}">
							<label class="control-label col-md-4" for="Referance_name">Name : <span style="color: red;"></span></label>
							<div class="col-lg-5 col-md-7 col-xs-11">
								<input name="Referance_name" type="text" id="Referance_name" class="form-control" autocomplete="off" required>
								<!-- <span class="text-danger" style="position: absolute;margin-left: 615px;margin-top: -17px;color: red;">*</span> -->
								@if ($errors->has('Referance_name'))
								<span class="help-block">
									<strong>{{ $errors->first('Referance_name') }}</strong>
								</span>
								@endif
							</div>
								<div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskReferance_name error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
						</div>	

							<div class="form-group{{ $errors->has('regarding') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Regarding :</label>

								<div class="col-lg-5 col-md-7 col-xs-11">

									<input name="regarding" type="text" id="website" class="form-control" autocomplete="off" required>			

								</div>

								<div class="col-lg-1 col-xs-1 purchase_estimate_date-asteriskwebsite error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

							</div>
							<div class="form-group{{ $errors->has('description') ? ' has-error' : '' }}">
							<label class="control-label col-md-4">Description:</label>
							<div class="col-lg-5 col-md-7 col-xs-11">
								<textarea name="description" id="description" class="form-control" rows="4" autocomplete="off"></textarea>			
							</div>
						</div>
						<div class="form-group{{ $errors->has('note') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Note :</label>

								<div class="col-lg-5 col-md-8">

									<input name="note" type="text" id="note" class="form-control" autocomplete="off">			

								</div>

							</div>
							<div class="form-group file-group ">
								<label class="col-md-4 control-label">Picture : </label>
								<div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 fsc-element-margin">
									<label class="file-upload btn btn-primary upload-btn">
										Browse for file ... <input name="uplode" style="opacity: 0" placeholder="Upload Service Image" id="uplode" type="file" onchange="displayFileName()">
									</label>
									<span id="file-name"></span>
							</div>
						</div>
							
<!-- 
							<div class="card-footer">

								<div class="form-group  file-group">

									<label class="control-label col-md-5 hide_991"></label>

									<div class="col-xs-2" style="width:90px;">

										<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="margin: 0;padding:0px 0px !important;color:#fff !important; width: 78px !important; border-radius: 7px !important;">

									</div>

									<div class="col-xs-2" style="width:155px;">

										<a class="btn_new_cancel" href="{{url('broker-agent/agentrefrence')}}" style="margin: 0;padding:0px 0px !important; width: 78px !important; border-radius: 7px !important;">Cancel</a> 

									</div>

								</div>

							</div> -->



						</form>
						<div class="modal-footer">
							<div class="btn-box">
								<ul>
									<li><input class="btn_new_save "  type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
									<li><a class="btn_new_cancel" href="{{url('broker-agent/agentrefrence')}}" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
								</ul>
							</div>
						</div>
					</div>

				</div>

			</div>

		</div>

	</section>

	<!--</div>-->

	<script>



		function finalstep1()

		{

			if ($('#finalCheck1').is(":checked"))

			{

				$('.hideaddbtn').hide();

			}

			else

			{

				$('.hideaddbtn').show();

			}

		}

				window.pressedfed_file = function(){

				var b = document.getElementById('photo1');

				if(b.value == "")

				{

					tax_fed_file12.innerHTML = "Choose file";

					$("#photo_file1").html('Choose file');

				}

				else

				{

					var theSplit = b.value.split('\\');

					$("#photo_file1").html(theSplit[theSplit.length-1]);

				}

			};



		$("#telephone").mask("(999) 999-9999");

		var room1 = 1;

		var coun ='';

		var z = room1 + coun; 

		function education_field_note() {

			room1++;

			z++;

			var objTo = document.getElementById('input_fields_wrap_notes')

			var divtest = document.createElement("div");

			divtest.setAttribute("class", "form-group removeclass"+z);

			divtest.innerHTML = '<label class="control-label col-md-3 col-sm-12 left_991">Step '+ z +' :</label><div class="col-lg-6 col-md-6 col-sm-8"><input name="stepid[]" value="" type="hidden" placeholder="" id="stepid" class=""><textarea name="step[]" rows="1" type="text" id="step" placeholder="Create Step" class="form-control" style="height: 80px;"></textarea></div><div class="col-lg-2 col-md-2 col-sm-3 fsc-element-margin p_cmn_767 add_htd_btn" style="padding-left:0px; width: 12%;"><label class="file-upload btn btn-primary">Browse for file<input name="photo[]" onchange="pressedfed_file7()" style="opecity:0" placeholder="Upload Service Image" id="photo'+ z +'" type="file"></label><span id="photo_file'+ z +'"></span><button type="button" class="btn btn-danger" onclick="clearFileInput('+ z +')"> Remove File</button></div></div><div class="col-lg-1 col-sm-1 p_cmn_767 add_htd_btn" style="padding-left:0px;"> <button class="btn btn-danger" type="button" onclick="remove_education_fields('+ z +');" ><span class="glyphicon glyphicon-minus" aria-hidden="true"></span> </button></div></div></div>';

			var rdiv = 'removeclass'+z;

			var rdiv1 = 'Schoolname'+z;

			objTo.appendChild(divtest)

			window.pressedfed_file7 = function(){

				var b = document.getElementById('photo'+z);

				if(b.value == "")

				{

					tax_fed_file12.innerHTML = "Choose file";

					$("#photo_file"+z).html('Choose file');

				}

				else

				{

					var theSplit = b.value.split('\\');

					$("#photo_file"+z).html(theSplit[theSplit.length-1]);

				}

			};

		}



		function remove_education_fields(rid) {

			$('.removeclass'+rid).remove();

//z--;

room1--;

}



function clearFileInput(id){

	$('#photo'+id).val('');

	$('#photo_file'+id).html('Choose file');
}

		

</script>
 <script>
   $('#Referance_name').keyup(function(e) {
		$('.purchase_estimate_date-asteriskReferance_name').hide();
	});
   $('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskwebsite').hide();
	});
</script> 
@endsection()