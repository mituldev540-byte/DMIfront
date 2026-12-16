@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>

.dataTables_length, .dataTables_info {
    width: 29% !important;
    display: inline-block;
}

div#conversationsheet_banktable_info {
    text-align: center;
}

	.modal-body {
		display: block !important;
	}
	div.dataTables_wrapper div.dataTables_filter {
		text-align: right;
		margin-top: 7px;
		margin-bottom: 11px;
	}

	.dt-buttons {
    float: right;
    margin-bottom: 10px;
    margin-right: 90px;
}

.box.box-success {
    border-color: #74b7f8;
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

#conversationsheet_banktable_wrapper > .dt-buttons {
        float: right;
        margin-bottom: 10px;
        margin-right: 190px;
    }

	.modal-dialog {
	max-width: 600px;
}
	    .panel-primary > .panel-heading {
			color: #fff !important;
			background-color: white !important;
			border-color: white !important;
		}
    .panel {
		box-shadow: none !important;
		border: none !important;
		margin-bottom:0;
		padding-bottom:0 !important;
	}
input[type="file"] {
	opacity: 1 !important;
	position: unset;
	text-align: left !important;
}
ul.curency li {
    border: 1px solid;
    padding: 5px 10px;
    margin-bottom: 7px;
    list-style: none;
}
	.Branch1 {
		width: 70%;
		/*! float: left; */
		/*! margin: 0 0 12px 0; */
		text-align: center;
		background: #fff2b3 !important;
		border: 2px solid #103b68;
		padding: 4px 0;
		margin: auto;
		margin-bottom: 12px;
		/*! margin-top: 0px; */
		/*! margin: 0 0 10; */
	}
	.pl-0 {
		padding-left: 0;
	}
	.Branch1 h1 {
		padding: 0px;
		margin: 0px 0 0 0;
		color: #103b68 !important;
		font-size: 22px;
	}
	ul.nav.nav-tabs.tabs1 {
		padding: 12px;
		/* background: #fffaf4 !important;
		border: 1px solid #df820f !important; */
	}
	ul.nav.nav-tabs.tabs1>li>a {
		/* background: #ffe2bf !important; */
		color: black !important;
		/* border: 1px solid #075387 !important; */
	}
	ul.nav.nav-tabs.tabs1 > li.active > a, ul.nav.nav-tabs.tabs1 > li.active > a:focus, ul.nav.nav-tabs.tabs1 > li.active > a:hover {
		border: 1px solid #945201;
		background: #075387 !important;
		color: #ffffff !important;
	}

	/* ===== */

	.add-btn {
		text-align: right;
		margin-bottom: -27px;
		margin-top: 0px;
		margin-right: 14px;
	}

.modal-header {position: relative;padding-right: 30px !important;}
	.close-btn {position: absolute;right: 10px;top: 50%;transform: translateY(-50%);}
	.form-control, .form-control-insu {border: 1px solid #2fa6f2 !important;}
	.btn-box > ul {width: 100% !important;}

	@media (max-width:991px) {
		.nav-tabs > li {
			width: calc(50% - 4px) !important;
			margin: 0 2px !important;
		}
		.panel-heading > ul#myTab {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			row-gap: 5px;
		}
		.add-btn {	margin-top: 0;}
		.error {padding-left: 15px !important;margin-top: 5px;}
		section.content-header.page-title h1 {text-align: center;width: 100%;}
		.pl-0 {padding-left: 15px !important;}
		.rpl-0 {padding-left: 15px !important;}
		.rp-0 {padding: 0;}
		.error22 {padding-left: 15px !important;}
	}
	@media (max-width:550px) {
		.col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9{width: 100%;    }
		.nav-tabs > li {width: 100% !important;}
		.name-box .row .mf-box {padding-left: 15px !important;	padding-right: 15px !important;}
	}
</style>

<style>

	.select2-container--default .select2-selection--single .select2-selection__rendered{
		font-size:16px !important;
		padding:0;
		color:#000;
	}
	.p-l-10{ padding-left:10px;}
	.select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:#000 transparent transparent transparent; }
	.select2-container--default .select2-selection--single .select2-selection__arrow{ top:6px; right:4px; }
	.select2-container {
		box-sizing: border-box;
		display: inline-block;
		margin: 0;
		position: relative;
		vertical-align: middle;
		width: 100% !important;
	}.select2-container--default .select2-selection--single {
		background-color: #fff;
		/* border: 1px solid #aaa; */
		border-radius: 4px;
		border: 2px solid #2fa6f2;
		height:40px;
		padding:8px;
	}
</style>
<style>
	.table-responsive > .table-bordered > tbody > tr > td:first-child, .table-responsive > .table-bordered > tbody > tr > th:first-child, .table-responsive > .table-bordered > tfoot > tr > td:first-child, .table-responsive > .table-bordered > tfoot > tr > th:first-child, .table-responsive > .table-bordered > thead > tr > td:first-child, .table-responsive > .table-bordered > thead > tr > th:first-child {
		border-left: 1px solid #000;
	}
	.table > caption + thead > tr:first-child > td, .table > caption + thead > tr:first-child > th, .table > colgroup + thead > tr:first-child > td, .table > colgroup + thead > tr:first-child > th, .table > thead:first-child > tr:first-child > td, .table > thead:first-child > tr:first-child > th {
		border-top: 1px solid #000;
	}
	/* .table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {
		border: 1px solid #000 !important;
	} */			
	.p-0{padding:0}
	.nav-tabs > li {
		width: calc(25% - 10px) ;
		margin: 2px 5px 0 5px;
	}

	@media (max-width:991px) {
		.col-md-6 {
			margin-bottom: 5px;
		}
	}
	@media (max-width:768px) {
		.p-0{padding:0 15px}
		.col-md-1 {
			width: 100% !important;
			margin-bottom: 5px;
		}
	}
	@media (max-width:767px) {
		.col-xs-4 {
			margin-bottom: 5px;
		}
		.col-xs-3 {
			width: 100%;
			margin-bottom: 5px;
		}
	}
	@media (max-width: 767px) {
		.modal .modal-dialog {
			width: 95% !important;
			margin-left: auto;
			margin-right: auto;
		}
	}

	#myModalnotes .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModaladdbank .select2-container--default .select2-selection--single .select2-selection__rendered, #notesModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 33px !important;
    padding-left: 3px !important;
}
.dt-buttons button img {
    width: 25px;
}

</style>
<div class="content-wrapper"style="margin: 0;">


	<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;"> Other Information / Edit</h3>
      </div>
   </div>
</section>
	<div class="panel-body">
		<section class="content">
			<div class="row">
				<div class="col-md-12">
					<div class="box box-success">
						<div class="box-header">
							<div class="box-tools pull-right">
							</div>
						@if(session()->has('success'))
						<div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
						@endif
						<div class="col-md-12" style="padding: 0;"> 
							<div class="panel with-nav-tabs panel-primary">
								<?php 
                                  $activeTab = (int) request('tab', 1);

									if ($activeTab < 1 || $activeTab > 11) {
										$activeTab = 1;
									}

									for ($i = 1; $i <= 11; $i++) {
										${'active' . $i} = ($activeTab == $i) ? 'active' : '';
									}
								?>
								<div class="panel-heading">
									<ul class="nav nav-tabs" id="myTab">
										<li class="{{$active1}}"><a href="#tab1primary" data-toggle="tab" aria-expanded="true">Basic Info</a></li>
										<li class="{{$active2}}"><a href="#tab2primary" data-toggle="tab" aria-expanded="true">Contacts </a></li>
										<li class="{{$active3}}"><a href="#tab3primary" data-toggle="tab" aria-expanded="false">Product / Service</a></li>
										<li class="{{$active4}}"><a href="#tab4primary" data-toggle="tab" aria-expanded="false">Misc</a></li>
									</ul>
								</div>

										<div class="panel-body">
											<div class="tab-content">
												<div class="tab-pane {{$active1}}" id="tab1primary" >
														<form method="post" action="{{route('residentialLendor.update', $lenderdetail->id)}}" class="form-horizontal" enctype="multipart/form-data">
															{{csrf_field()}}{{method_field('PATCH')}}
															<div class="Branch1">
															<a href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">
																<h4 style="margin: 0;">Index</h4>
															</a>
															</div>
															<div class="form-group ">
																<label class="control-label col-md-4">Type : </label>
																	<div class="col-lg-6 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
																		<select name="lendor_type" id="lendor_type" required="" class="form-control fsc-input ">
																			<option value=''>---Select---</option>
																			@foreach($lender_master as $lender_master1)
																			<option <?php if($lenderdetail->lendor_type==$lender_master1->id){echo "selected";} ?> value="{{$lender_master1->id}}">{{$lender_master1->lendertype}}</option>
																			@endforeach
																		</select>
																	</div>
																</div>
																<div class="form-group {{ $errors->has('cname') ? ' has-error' : '' }}">
																	<label class="control-label col-md-4"></span> Company Name : </label>
																	<div class="col-lg-6 col-md-7">
																		<input name="cname" type="text" id="cname" value="<?php echo $lenderdetail->cname; ?>" class="form-control p-l-10" />                                                            
																		@if ($errors->has('cname'))
																		<span class="help-block">
																			<strong>{{ $errors->first('cname') }}</strong>
																		</span>
																		@endif
																	</div>
																</div>

																<div class="form-group {{ $errors->has('name') ? ' has-error' : '' }}">
																	<label class="control-label col-md-4"><span class="changelendername"></span> Person Name : </label>
																	<div class="col-lg-6 col-md-7">
																		<div class="row">
																			<div class="col-md-6">
																				<input name="name" type="text" id="name" value="<?php echo $lenderdetail->name; ?>" class="form-control p-l-10" />                                                            
																				@if ($errors->has('name'))
																				<span class="help-block">
																					<strong>{{ $errors->first('name') }}</strong>
																				</span>
																				@endif
																			</div>
																			<div class="col-md-6">
																				<input name="lname" type="text" id="lname" value="<?php echo $lenderdetail->lname; ?>" class="form-control p-l-10" />                                                            
																				@if ($errors->has('lname'))
																				<span class="help-block">
																					<strong>{{ $errors->first('lname') }}</strong>
																				</span>
																				@endif
																			</div>
																		</div>
																	</div>
																</div>
																<div class="form-group {{ $errors->has('countryId') ? 'has-error' : ''}}">
																	<label class="control-label col-md-4">Country : </label>
																	<div class="col-lg-6 col-md-7 ac">
																		<div class="row">
																			<div class="col-md-4">
																				<div class="dropdown">
																					<select class="form-control" name="countryId"  id="bank_countryId" required="">
																						<option value="">Select</option>
																						@foreach($countriesmaster as $country)
																						<option value="{{$country->id}}"  <?php if($lenderdetail->countryId==$country->id){ ?> selected="" <?}?> >{{$country->iso3}}</option>
																						@endforeach
																					</select>
																				</div>
																				@if ($errors->has('countryId'))
																				<span class="help-block">
																					<strong>{{ $errors->first('countryId') }}</strong>
																				</span>
																				@endif  
																			</div>
																		</div>
																	</div>
																</div>

																<div class="form-group {{ $errors->has('address') ? ' has-error' : '' }}">
																	<label class="control-label col-md-4"> Address : </label>
																	<div class="col-lg-6 col-md-7">
																		<input name="address" type="text" id="address" value="<?php echo $lenderdetail->address; ?>" class="form-control p-l-10" />@if ($errors->has('address'))
																		<span class="help-block">
																			<strong>{{ $errors->first('address') }}</strong>
																		</span>
																		@endif
																	</div>
																</div>
																<div class="form-group">
																	<label class="control-label col-md-4"> Address2 : </label>
																	<div class="col-lg-6 col-md-7">
																		<input name="address2" type="text" value="<?php echo $lenderdetail->address2; ?>" id="address2" class="form-control p-l-10" />
																	</div>
																</div>
																
																<div class="form-group {{ $errors->has('zip') ? 'has-error' : ''}} {{ $errors->has('stateId') ? 'has-error' : ''}} {{ $errors->has('city') ? 'has-error' : ''}}">
																	<label class="control-label col-md-4">City / State / Zip :
																		</label>
																		<div class="col-lg-6 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
																			<div class="row">
																				<div class="col-lg-5 col-xs-4">
																					<input type="text" class="form-control fsc-input" id="city"
																					name="city" placeholder="City" value="<?php echo $lenderdetail->city; ?>">
																				</div>
																				<div class="col-lg-3 col-xs-4">
																					<div class="dropdown" >
																						<select class="form-control fsc-input" name="stateId" id="bankstate">
																							<option value="">Select</option>
																							<?php foreach($state as $row){ ?>
																							<option value="<?= $row->code ?>"<?= ($lenderdetail->stateId == $row->code) ? 'selected' : ''; ?>><?= $row->code ?></option>
																							<?}?>
																							<option value="AN" <?= ($lenderdetail->stateId == "AN") ? 'selected' : ''; ?>>AN</option>
																							<option value="AP" <?= ($lenderdetail->stateId == "AP") ? 'selected' : ''; ?>>AP</option>
																							<option value="AR" <?= ($lenderdetail->stateId == "AR") ? 'selected' : ''; ?>>AR</option>
																							<option value="AS" <?= ($lenderdetail->stateId == "AS") ? 'selected' : ''; ?>>AS</option>
																							<option value="BR" <?= ($lenderdetail->stateId == "BR") ? 'selected' : ''; ?>>BR</option>
																							<option value="CH" <?= ($lenderdetail->stateId == "CH") ? 'selected' : ''; ?>>CH</option>
																							<option value="CT" <?= ($lenderdetail->stateId == "CT") ? 'selected' : ''; ?>>CT</option>
																							<option value="DH" <?= ($lenderdetail->stateId == "DH") ? 'selected' : ''; ?>>DH</option>
																							<option value="DL" <?= ($lenderdetail->stateId == "DL") ? 'selected' : ''; ?>>DL</option>
																							<option value="GA" <?= ($lenderdetail->stateId == "GA") ? 'selected' : ''; ?>>GA</option>
																							<option value="GJ" <?= ($lenderdetail->stateId == "GJ") ? 'selected' : ''; ?>>GJ</option>
																							<option value="HP" <?= ($lenderdetail->stateId == "HP") ? 'selected' : ''; ?>>HP</option>
																							<option value="JH" <?= ($lenderdetail->stateId == "JH") ? 'selected' : ''; ?>>JH</option>
																							<option value="JK" <?= ($lenderdetail->stateId == "JK") ? 'selected' : ''; ?>>JK</option>
																							<option value="KA" <?= ($lenderdetail->stateId == "KA") ? 'selected' : ''; ?>>KA</option>
																							<option value="KL" <?= ($lenderdetail->stateId == "KL") ? 'selected' : ''; ?>>KL</option>
																							<option value="LA" <?= ($lenderdetail->stateId == "LA") ? 'selected' : ''; ?>>LA</option>
																							<option value="LD" <?= ($lenderdetail->stateId == "LD") ? 'selected' : ''; ?>>LD</option>
																							<option value="MH" <?= ($lenderdetail->stateId == "MH") ? 'selected' : ''; ?>>MH</option>
																							<option value="ML" <?= ($lenderdetail->stateId == "ML") ? 'selected' : ''; ?>>ML</option>
																							<option value="MN" <?= ($lenderdetail->stateId == "MN") ? 'selected' : ''; ?>>MN</option>
																							<option value="MP" <?= ($lenderdetail->stateId == "MP") ? 'selected' : ''; ?>>MP</option>
																							<option value="MZ" <?= ($lenderdetail->stateId == "MZ") ? 'selected' : ''; ?>>MZ</option>
																							<option value="NL" <?= ($lenderdetail->stateId == "NL") ? 'selected' : ''; ?>>NL</option>
																							<option value="OR" <?= ($lenderdetail->stateId == "OR") ? 'selected' : ''; ?>>OR</option>
																							<option value="PB" <?= ($lenderdetail->stateId == "PB") ? 'selected' : ''; ?>>PB</option>
																							<option value="PY" <?= ($lenderdetail->stateId == "PY") ? 'selected' : ''; ?>>PY</option>
																							<option value="RJ" <?= ($lenderdetail->stateId == "RJ") ? 'selected' : ''; ?>>RJ</option>
																							<option value="SK" <?= ($lenderdetail->stateId == "SK") ? 'selected' : ''; ?>>SK</option>
																							<option value="TG" <?= ($lenderdetail->stateId == "TG") ? 'selected' : ''; ?>>TG</option>
																							<option value="TN" <?= ($lenderdetail->stateId == "TN") ? 'selected' : ''; ?>>TN</option>
																							<option value="TR" <?= ($lenderdetail->stateId == "TR") ? 'selected' : ''; ?>>TR</option>
																							<option value="UP" <?= ($lenderdetail->stateId == "UP") ? 'selected' : ''; ?>>UP</option>
																							<option value="UT" <?= ($lenderdetail->stateId == "UT") ? 'selected' : ''; ?>>UT</option>
																							<option value="WB" <?= ($lenderdetail->stateId == "WB") ? 'selected' : ''; ?>>WB</option>
																						</select>
																					</div>
																				</div>
																				<div class="col-lg-4 col-xs-4">
																					<input type="text" class="form-control fsc-input zip" id="zip" name="zip" maxlength="6" placeholder="Zip" value="<?php echo $lenderdetail->zip; ?>">
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="form-group">
																		<label class="control-label col-md-4">Telephone No 1:
																			</label>
																			<div class="col-lg-6 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
																				<div class="row">
																					<div class="col-lg-5 col-xs-4">
																						<input name="business_no" value="<?php echo $lenderdetail->business_no; ?>" type="tel" id="motelephoneile" class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999" placeholder="(999) 999-9999">
																					</div>
																					<div class="col-lg-3 col-xs-4">
																						<select name="businesstype" id="telephoneNo1Type" class="form-control fsc-input">
																							<option value="">Select</option>
																							<option <?php if($lenderdetail->businesstype=='Business'){echo "selected";} ?> value="Business">Business</option>
																							<option <?php if($lenderdetail->businesstype=='Office'){echo "selected";} ?> value="Office">Office</option>
																							<option <?php if($lenderdetail->businesstype=='Mobile'){echo "selected";} ?> value="Mobile">Mobile</option>
																							<option <?php if($lenderdetail->businesstype=='Work'){echo "selected";} ?> value="Work">Work</option>
																							<option <?php if($lenderdetail->businesstype=='Other'){echo "selected";} ?> value="Other">Other</option>
																						</select>
																					</div>
																					<div class="col-lg-4 col-xs-4 hideyourself ">
																						<input class="form-control fsc-input" id="ext1" maxlength="5" readonly name="businessext" value="<?php echo $lenderdetail->businessext; ?>" placeholder="Ext" type="text">
																					</div>
																				</div>
																			</div>
																		</div>
																		<div class="form-group">
																			<label class="control-label col-md-4">Telephone No 2:</label>
																			<div class="col-lg-6 col-md-7 col-sm-12 col-xs-12 fsc-element-margin">
																				<div class="row">
																					<div class="col-lg-5 col-xs-4">
																						<input name="motelephoneile1" type="tel" id="motelephoneile1" class="form-control bfh-phone" value="<?php echo $lenderdetail->business_no2; ?>" data-country="countries_states1"
																						data-format="  (999) 999-9999"
																						placeholder="(999) 999-9999">
																					</div>
																					<div class="col-lg-3 col-xs-4">
																						<select name="telephoneNo2Type"
																						id="telephoneNo2Type"
																						class="form-control fsc-input">
																						<option value="">Select</option>
																						<option <?php if($lenderdetail->businesstype2=='Business'){echo "selected";} ?> value="Business">Business</option>
																						<option <?php if($lenderdetail->businesstype2=='Office'){echo "selected";} ?> value="Office">Office</option>
																						<option <?php if($lenderdetail->businesstype2=='Mobile'){echo "selected";} ?> value="Mobile">Mobile</option>
																						<option <?php if($lenderdetail->businesstype2=='Work'){echo "selected";} ?> value="Work">Work</option>
																						<option <?php if($lenderdetail->businesstype2=='Other'){echo "selected";} ?> value="Other">Other</option>
																					</select>
																				</div>
																				<div class="col-lg-4 col-xs-4 hideyourself1">
																					<input class="form-control fsc-input" id="ext2"
																					maxlength="5" readonly name="ext2"
																					placeholder="Ext" value="<?php echo $lenderdetail->businessext2; ?>" type="text">
																				</div>
																			</div>
																		</div>
																	</div>
																	<div class="form-group {{ $errors->has('email') ? ' has-error' : '' }}">
																		<label class="control-label col-md-4">Email :</label>
																		<div class="col-lg-6 col-md-7">
																			<input name="email" type="text" value="<?php echo $lenderdetail->email; ?>" id="email" class="form-control p-l-10" />                                                            
																			@if ($errors->has('email'))
																			<span class="help-block">
																				<strong>{{ $errors->first('email') }}</strong>
																			</span>
																			@endif
																		</div>
																	</div>
																	<div class="form-group {{ $errors->has('bcard') ? 'has-error' : ''}}">
																	<label class="control-label col-md-4">Business Card : </label>
																	<div class="col-lg-5 col-md-7 ac">
																		<div class="row">
																			<div class="col-md-6">
																				<input type="file" class="form-control fsc-input" id="bcard" name='bcard' >
																				@if ($errors->has('bcard'))
																				<span class="help-block">
																					<strong>{{ $errors->first('bcard') }}</strong>
																				</span>
																				@endif
																			</div>
																			@if(!empty($lenderdetail->bcard))
																			<div class="col-md-6">
																				<div style="max-width: 250px;border: 1px solid whitesmoke;text-align: center;position: relative;width: 100%;" id="image">
																					<img width="100%" height="100%" id="preview_image_5" src="{{ asset('public/employeeimage/') }}/{{ $lenderdetail	->bcard }}" />
																				</div>
																			</div>
																			@else
																			<div class="col-md-6">
																				<img id="bcard-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; height: auto;">
																			</div>
																			@endif
																		</div>
																	</div>
																</div>
																<script>
																	document.addEventListener('DOMContentLoaded', function () {
																		const fileInput = document.getElementById('bcard');
																		const previewImage = document.getElementById('preview_image_5');

																		fileInput.addEventListener('change', function(event) {
																			const file = event.target.files[0]; // Get the selected file

																			if (file) {
																				const reader = new FileReader(); // Create a FileReader object

																				reader.onload = function(e) {
																					// When the file is loaded, set the preview image source
																					previewImage.src = e.target.result;
																					previewImage.style.display = 'block'; // Show the image
																				};

																				reader.readAsDataURL(file); // Read the file as a data URL
																			} else {
																				previewImage.src = '#';
																				previewImage.style.display = 'none'; // Hide the image if no file is selected
																			}
																		});
																	});

																	document.addEventListener('DOMContentLoaded', function () {
																			const fileInput = document.getElementById('bcard');
																			const previewImage = document.getElementById('bcard-preview');

																			fileInput.addEventListener('change', function(event) {
																				const file = event.target.files[0]; // Get the selected file

																				if (file) {
																					const reader = new FileReader(); // Create a FileReader object

																					reader.onload = function(e) {
																						// When the file is loaded, set the preview image source
																						previewImage.src = e.target.result;
																						previewImage.style.display = 'block'; // Show the image
																					};

																					reader.readAsDataURL(file); // Read the file as a data URL
																				} else {
																					previewImage.src = '#';
																					previewImage.style.display = 'none'; // Hide the image if no file is selected
																				}
																			});
																		});
																	</script>

																	<div class="card-footer hidecontactsavebtn" style="padding-top:15px;">
																		<div class="btn-box">
																			<ul>
																				<li><input class="btn_new_save" type="submit" name="submit" value="Save"></li>
																				<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">Cancel</a> </li>
																			</ul>
																		</div>
																	</div>
																</form>

															</div>

															<!-- tab2primary Start -->
															<div class="tab-pane {{$active2}}" id="tab2primary">
																<div class="input_fields_wrap_text">
																	<div class="Branch" style="position: relative;">
																		<h1>Contacts Information</h1>																	
																	</div>
																	<div class="col-md-12 col-sm-12 col-xs-12">
																		<div class="add-btn">
																			<button type="button" class="btn btn-primary myModalcontactinfopopup" style="width: 50px; padding: 3px 12px;"  <?php if(count($contact_info)==0){?>data-contacttype="Primary"  <?}else{?>data-contacttype="Secondary" <?}?>>Add</button>
																		</div>
																		<div class="table-responsive">
																			<table class="table table-bordered" id="contact_info_table">
																				<thead>
																					<tr>
																						<th scope="col" style="width: 112px; text-align: center;">No</th>
																						<th scope="col" style="width: 112px; text-align: center;">Name</th>
																						<th scope="col" style="text-align: center;">Address</th>
																						<th scope="col" style="text-align: center;">Telephone</th>
																						<th scope="col" style="text-align: center;">Email</th>
																						<th scope="col" style="text-align: center;" class="noExport">Action</th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php 
																					$i=1;
																					if(count($contact_info)>0){?>
																						<?php  foreach($contact_info as $row){?>
																							<tr>
																								<td style="text-align: center; width: 5%;"><?=$i?></td>
																								<td style="width: 15% !important;">
																									<?= ucfirst($row->contact_nametype)?>
																									<?= ucfirst($row->contact_first_name)?>
																									<?= ucfirst($row->contact_middle_name)?>
																									<?= ucfirst($row->contact_last_name)?>
																								</td>
																								<td style="width: 30% !important;"><?= $row->contact_address?></td>
																								<td style="width: 11% !important; text-align: center;"><?= $row->contact_telno1?></td>
																								<td style="width: 17% !important;"><?= $row->contact_email?></td>
																								<td style="display: flex; justify-content: center; margin-bottom: 10px;">
																								<a data-id="{{$row->id}}" data-stid="2" 
																								@if($row->is_primary!='1') data-contacttype="Secondary"
																								@else data-contacttype="Primary" @endif
																								id="edit_button_contactdetail" role="button" class="edit_button_contactdetail">
																									<i class="fa fa-edit"></i>
																								</a>

																								<form action="{{ route('othersetup.delete', $row->id) }}" method="post" style="display:none" id="delete-id-{{$row->id}}">
																								@csrf
																								@method('DELETE')
																							</form>

																							<a class="btn-action btn-delete" 
																								onclick="if(confirm('Are you sure, You want to delete this record?')) 
																								{event.preventDefault();document.getElementById('delete-id-{{$row->id}}').submit();} 
																								else{event.preventDefault();}" href="#">
																								<i class="fa fa-trash"></i>
																							</a>
																								</td>
																							</tr>
																							<? $i++; }?>
																							<?}?>
																						</tbody>
																					</table>
																				</div>
																			</div>
																			<table id="myTable" style="border: 1px solid black;" class="table"></table>
																		</div>
																	</div>
																	<!-- tab2primary End -->

																	<!-- tab3primary Start -->
																	<div class="tab-pane {{$active3}}" id="tab3primary" >
																		<form method="post"  action="{{route('update.product')}}" class="form-horizontal" id="updateproduct" enctype="multipart/form-data">
																		{{csrf_field()}} 
																			<div class="Branch1" style="position:relative;">
																				<h4 style="margin: 0;">Product / Service Information</h4>
																			</div>
																			
																			<ul class="curency leproduct lenderproductdata" id="">
																				<?php $pi=0; ?>
																				<?php $typeofbusiness = DB::table('admin_lender')->where('id', $lenderdetail->id)->get(); ?>
																				<?php $product = explode(',', $lenderdetail->product); ?>

																				@foreach($typeofbusiness as $ledproduct)
																					<?php
																					// Split the business_type string by comma
																					$products = explode(',', $ledproduct->business_type);

																					// Trim whitespace from each product (optional)
																					$products = array_map('trim', $products);

																					// Retrieve product information from database based on $ledproduct->id
																					$product_info = DB::table('product_info')
																									->where('lender_id', $ledproduct->id)
																									->get()
																									->keyBy('lenderproducts');
																					?>
																					
																					@foreach($products as $index => $product_name)
																					<?php
																						// Determine if the product is checked
																						$product = $product_info->get($product_name);
																						$isChecked = $product && $product->productid === '1';
																						?>
																						@if(!empty($product_name))
																						<div class="col-md-3">
																							<input type="checkbox" value="1" id="lepro{{$ledproduct->id}}_{{$index}}" name="lepro{{$ledproduct->id}}_{{$index}}" 
																							{{ $isChecked ? 'checked' : '' }}>
																							<label for="lepro{{$ledproduct->id}}_{{$index}}">{{$product_name}}</label>
																							<input type="hidden" name="productid[{{$ledproduct->id}}][]" value="{{$product_name}}">
																						</div>
																						@endif
																					@endforeach
																				@endforeach
																			</ul>

																			<input type="hidden" name="totalproduct" id="totalproduct" value="<?=$pi?>">
																			<div class="modal-footer">                  
																				<div class="btn-box">
																					<ul>
																						<li><button type="submit" class="btn_new_save">Save</button></li>
																						<li><a class="btn_new_cancel" href="{{url('Ganesh-Admin/residentialLendor?tab=tab6primary')}}">Cancel</a> </li>
																					</ul>                      
																				</div>
																			</div>
																		</form>
																	</div>
																	<!-- tab3primary End -->

																	<!-- tab4primary Start -->
																	<div class="tab-pane {{$active4}}" id="tab4primary" style="padding: 0;">
																		<?php
																		$conversation_tab = 'active';
																		$notes_tab = '';
																		if (request('active') == 2) {
																			$conversation_tab = '';
																			$notes_tab = 'active';
																		}
																	?>

																	<ul class="nav nav-tabs tabs1" role="tablist">

																		<li class="{{$conversation_tab}}"><a href="#conv_sheet_tab" aria-controls="profile" role="tab" data-toggle="tab" aria-expanded="true"> <span>Conversation
																			
																		</span></a></li>

																		<li class="{{$notes_tab}}"><a href="#notes" aria-controls="settings" role="tab" data-toggle="tab" aria-expanded="true"><span>Notes</span></a></li>

																		</ul>
	<div class="tab-content">

		<div role="tabpanel" class="tab-pane {{$conversation_tab}} " id="conv_sheet_tab">

			<div class="col-md-12 col-sm-12 col-xs-12">

				<div class="Branch" style="text-align:left; padding-left:15px;">

				<h1 class="text-center">Conversation Sheet</h1>

			</div>

		</div>

		<!-- div class="add-btns">
			<a class="btn btn-primary" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Converasation</a>
			</div> -->

			<div class="add-btns" style="text-align:right; margin-bottom: -50px; position: relative;z-index: 1;">
				<a class="btn btn-primary" href="javascript:void(0)" data-toggle="modal" data-target="#myModalcustomershseetAdd">Add Converasation</a>
			</div>

			<br>

		<div class="col-md-12 col-sm-12 col-xs-12 text-right">

			<div class="clear"></div>

			<div class="table-responsive">

			<table class="table table-hover table-bordered dataTable no-footer" id="conversationsheet_banktable">

				<thead>

					<tr>

						<th style="width: 2%;">No.</th>

						<th style="width: 22%;"> Date - Day - Time</th>

						<th style="width: 15%">Related To</th>

						<th>Notes</th>

						<th style="width:8%" class="noExport">Action</th>

					</tr>

				</thead>
				
				<tbody>
				
				@if(isset($conversation))

				@if(count($conversation) > 0)

				@foreach($conversation as $conversation)

				<tr>

					<td style="text-align:center;">{{$loop->index+1}} </td>

					<td style="text-align:center;">{{ date('m/d/Y', strtotime($conversation->creattiondate)) }} - {{$conversation->day}} - {{$conversation->time}}</td>

					<td style="text-align:center;">{{$conversation->conrelatedname}} </td>

					<td><span class="truncate">{{$conversation->connotes}} </span></td>

					<td style="text-align:center;white-space: nowrap;">

						<a class="btn-action btn-view-edit conversationID" style="cursor:pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

						<a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.conversationdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>

					</td>

			</tr>                     

			@endforeach


			
			@endif

			@endif

			</tbody>



			</table>

		</div>

		</div>

		</div>

		<div role="tabpanel" class="tab-pane {{$notes_tab}}" id="notes" style="padding: 0;">

		<ul class="nav nav-tabs" role="tablist">

		<li role="presentation" class="active"><a href="#temp_note" aria-controls="profile" role="tab" data-toggle="tab" aria-expanded="true"> <span> Temporary Note </span></a></li>

		<li role="presentation"><a href="#per_note" aria-controls="messages" role="tab" data-toggle="tab" aria-expanded="true"><span> Permenant Note </span></a></li>

		<!-- <button class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 5px;">Add</button> -->

		</ul>

		<div class="tab-content">

		<div role="tabpanel" class="tab-pane active" id="temp_note">



			<div class="col-md-12 col-sm-12 col-xs-12">

				<div class="Branch" style="text-align:left; padding-left:15px;">

				<h1 class="text-center">Temporary Note</h1>

			</div>

		</div>
		<div class="add-btns" style="position: absolute;right: 48px;margin-top: 53px;    z-index: 9;">
			<a class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 5px;">Add Note</a>
		</div>
		

		<div class="col-md-12 col-sm-12 col-xs-12 text-right">

			<div class="clear"></div>

		

				<div class="table-responsive">

			<table class="table table-hover table-bordered dataTable no-footer" id="temporarynote_banktable">

				<thead>

					<tr>

					<th style="width: 2%;">No.</th>

					<th style="width: 22%;">Date - Day - Time</th>

					<th>Related To</th>

					<th>With Whom</th>

					<th>Notes</th>

					<th>Created By</th>

					<th style="width:8%">Action</th>

				</tr>

			</thead>

			<tbody>

					@if(isset($temporary_note))

					@if(count($temporary_note) > 0)

					@foreach($temporary_note as $conversation)

					<tr>

						<td style="text-align:center;">{{$loop->index+1}} </td>

						<td style="text-align:center;">{{ date('m/d/Y', strtotime($conversation->creattiondate)) }} - {{$conversation->noteday}} - {{$conversation->notetime}}</td>

						<td style="text-align:center;">{{$conversation->notesrelated}} </td>

						<td style="text-align:center;">{{$conversation->withwhomnote}} </td>

						<td><span class="truncate">{{$conversation->notes}} </span></td>

						<td style="text-align:center;">{{$conversation->created_by}} </td>

						<td style="text-align:center;">

						<a class="btn-action btn-view-edit notesID" style="cursor:pointer;" id="modal-Bank-records" data-id="{{$conversation->id}}"><i class="fa fa-edit"></i></a>

						<a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete',$conversation->id) }}" class="btn-action btn-delete"><i class="fa fa-trash"></i></a>

						</td>

					</td>

				</tr>                     

				@endforeach

				@endif
				@endif

			</tbody>

		</table>

		</div>

		</div>

		</div>

		<div role="tabpanel" class="tab-pane" id="per_note">

			<div class="col-md-12 col-sm-12 col-xs-12">

				<div class="Branch" style="text-align:left; padding-left:15px;">

				  <h1 class="text-center">Permenant Note</h1>

				</div>

			</div>

			<div class="add-btns" style="position: absolute;right: 46px;margin-top: 55px;    z-index: 9;">
			<a class="btn btn-primary addnoteaddbank" style="float: right;margin-top: 5px;">Add Note</a>
		</div>

		<div class="col-md-12 col-sm-12 col-xs-12 text-right">
			<div class="clear"></div>
			<div class="table-responsive">
				<table class="table table-hover table-bordered" id="permenantnote_banktable">
					<thead>
						<tr>
							<th style="width: 2%;">No.</th>
							<th style="width: 22%;">Date - Day - Time</th>
							<th>Related To</th>
							<th>With Whom</th>
							<th>Notes</th>
							<th>Created By</th>
							<th style="width:8%">Action</th>
						</tr>
					</thead>
					<tbody>
						@if(isset($permenant_note) && count($permenant_note) > 0)
							@foreach($permenant_note as $conversation)
								<tr>
									<td style="text-align:center;">{{ $loop->iteration }}</td>
									<td style="text-align:center;">{{ date('m/d/Y', strtotime($conversation->creattiondate)) }} - {{ $conversation->noteday }} - {{ $conversation->notetime }}</td>
									<td style="text-align:center;">{{ $conversation->notesrelated }}</td>
									<td style="text-align:center;">{{ $conversation->withwhomnote }}</td>
									<td><span class="truncate">{{ $conversation->notes }}</span></td>
									<td style="text-align:center;">{{ $conversation->created_by }}</td>
									<td style="display: flex; justify-content: center; margin-bottom: 15px;">
										<a class="btn-action btn-view-edit notesID" style="cursor:pointer;" id="modal-Bank-records" data-id="{{ $conversation->id }}">
											<i class="fa fa-edit"></i>
										</a>
										<a onclick="return confirm('Are you sure to remove this record?')" href="{{ route('clientsetup.notesheetdelete', $conversation->id) }}" class="btn-action btn-delete">
											<i class="fa fa-trash"></i>
										</a>
									</td>
								</tr>
							@endforeach
						@else
							<tr>
								<td style="text-align:center;" colspan="7">No records found</td>
							</tr>
						@endif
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

		</div>

		</div>

		</div>

		</div>

<!-- Modal Convesation Start-->
<div id="myModalcustomershseetAdd" class="modal fade" role="dialog">
    <div class="modal-dialog" style="max-width:680px;">
        <form method="post" id="saveConversation" action="{{ route('addcoversationsheetemp') }}" class="form-horizontal" enctype="multipart/form-data">
            {{ csrf_field() }}

            <!-- Modal content-->
            <div class="modal-content" style="max-width:770px; padding: 0 !important;">
                <div class="modal-header icon-header">
                    <button type="button" class="close close-btn"  data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Conversation Sheet</h4>
                </div>
                <div class="modal-body" style="width:100%;">
                    <div class="row mt-3">
                        <div class="col-md-4 col-sm-4 date-box">
                            <label class="control-label col-md-6 text-right" style="padding-right: 15px !important;"><strong>Date:</strong></label>
                            <div class="col-md-6 p-0">
                            <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 day-box">
                            <div class="">
                            <label class="control-label col-md-5 text-right" style="padding-right: 15px !important;"><strong>Day:</strong></label>
                            <div class="col-md-7 p-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <div class="form-group">
                            <label class="control-label col-md-4" style="padding-right: 15px !important;"><strong>Time:</strong></label>
                            <div class="col-md-8 pl-0">
                                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group  " style="">
                        <label class="control-label col-md-2 text-right" style="padding-right: 15px !important;"><strong>Select :</strong></label>
                        <div class="col-md-3 p-0">
                            <div class="d-flex">
                                <input type="text" class="form-control fsc-input" name="type_user_add" value="Other" readonly>
                                
                            </div>
                            @if ($errors->has('type_user'))
                            <span class="help-block">
                                <strong>{{ $errors->first('type_user') }}</strong>
                            </span>
                            @endif
                        </div>

                    </div>        

                    <div class="form-group" id="bankid_add">
                        <div class="">
                            <label class="control-label col-md-2 text-right" style="padding-right: 15px !important;"><strong>Other:</strong></label>
                            <div class="col-md-10 pl-0">
                               <?php $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get();
                               ?>
                               
                               <select class="form-control" name="otherid" id="otherid2">
                                    <option value="">Select</option>
                                    @foreach ($admin_lender as $employee)
										<option value="{{ $employee->id }}" @if($lenderdetail->id ==$employee->id) Selected @endif>{{ $employee->name }} |
											{{ $employee->lname }}</option>
									@endforeach
                                </select> 
                                
                            </div>

                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" style="padding-right: 15px !important;"><strong>Subject:</strong></label>
                            <div class="col-md-8 pl-0">
							<select class="form-control relatedtab" name="conrelatedname" id="conrelatedname" required>
                                    <option value="">Select</option>
                                    @foreach (DB::table('relatednames')->get() as $relatedNames)
                                    <option value="{{ $relatedNames->relatednames }}">
                                        {{ $relatedNames->relatednames }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
							<div class="col-md-2 pm-btn" style="display: flex;">
                            <a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
                        </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="">
                            <label class="control-label col-md-2 text-right" style="padding-right: 15px !important;"><strong>Detail:</strong></label>
                            <div class="col-md-10 pl-0">
                                <textarea rows="3" cols="12" class="form-control" name="connotes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="padding-bottom:0;">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
                
            </div>

        </form>
    </div>
</div>
<!-- Modal Convesation Add End-->

<!--Modal Notes Add Start-->


<div id="notesModaladdbank" class="modal fade" role="dialog">

 <div class="modal-dialog" style="width:100%;max-width: 800px;">

  <form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('addnotesrelated')}}">

     {{csrf_field()}}

     <!-- Modal content-->

     <div class="modal-content">

        <div class="modal-header">



           <h4 class="modal-title">Add Note</h4>

           <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

       </div>

       <div class="modal-body">

            <div>

              <div class="row mt-3" style="margin-top:20px;">

                <div class="col-md-4 col-sm-4 date-box" style="padding-right: 0;">
                  <label class="control-label col-md-5 text-right" style="position: relative;right: -13px;"><strong>Date:</strong></label>
                  <div class="col-md-7 pr-0" style="padding-left: 28px;">

                      <!--<input type="text" class="form-control effective_date2"/>-->

                      <input type="hidden" name="NoteID" id="NoteIDs"> 

                      <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>

                  </div>
                </div>
                <div class="col-md-4 col-sm-4 day-box">      
                  <div class="form-group">
                    <label class="control-label col-md-5 text-right" ><strong>Day:</strong></label>
                    <div class="col-md-7 p-0">
                      <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>
                    </div>               
                  </div>       
                </div>
                <div class="col-md-4 col-sm-4 time-box">
                  <div class="form-group">
                    <label class="control-label col-md-4 text-right" ><strong>Time:</strong></label>
                    <div class="col-md-6 p-0 pr-15">
                      <input type="text" name="notetime" id="time2" class="form-control" value="{{date('g:i a')}}" placeholder="Time" readonly>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group" >

                    <div class="col-md-12 col-xs-5 type-user-select">
                        <div class="row" style="display: flex !important; align-items:center;flex-wrap: wrap;">
                            <label class="control-label col-md-2 col-xs-12 text-right sele-label" ><strong>Select:</strong></label>
                            <div class="col-md-10 col-xs-12 select-type-user">

                              <select class="form-control fsc-input notetype_user" readonly name="notetype_user" id="notetype_user1" style="pointer-events: none; appearance:none;">

                                  <option value="Other">Other</option>

                              </select>

                            </div>
                        </div>
                    </div>
                    
              </div>
              <div class="form-group " id="">
                  <label class="control-label col-md-2 text-right"><strong>Other Contact :</strong></label>
                  <div class="col-md-10">

                      <select class="form-control bankdetails_id" name="noteotherid" id="noteotherid2" style="width: 100%" id="note_otherids">

                          <?php $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get(); ?>

                          <option>Select</option>

						  @foreach ($admin_lender as $employee)
                                        <option value="{{ $employee->id }}" @if($lenderdetail->id ==$employee->id) Selected @endif>{{ $employee->name }} |
                                            {{ $employee->lname }}</option>
                                    @endforeach

                      </select>

                  </div>
              </div>
            <div class="form-group noteclientid2" id="noteclientid" style="display:none;">
                <label class="control-label col-md-2 text-right"><strong>Client :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="" class="form-control" value="" readonly="">
                    <input type="hidden"  name="noteclientid" id="noteclientid1">
                </div>
            </div>
            
            <div class="form-group" >
                <label class="control-label col-md-2 text-right"><strong>Subject :</strong></label>
                <div class="col-md-7">
				<?php 
					$notesRelatednew = DB::table('notesrelateds')->select('notesrelated','id')->get();
					?>

				<select class="form-control" name="noterelated"

					id="noterelated2" required>

					<option value="">Select</option>

					@foreach($notesRelatednew as $noterastenae)

					<option

					value="{{$noterastenae->id}}">{{$noterastenae->notesrelated}}</option>

					@endforeach

				</select>
                </div>
				<div class="col-md-3" style="display: flex;">
					<a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
					<a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
				</div>
            </div>

			<div class="form-group" >
                <label class="control-label col-md-2 text-right"><strong>With Whom :</strong></label>
                <div class="col-md-10">
                    <input type="text" name="withwhomnote" class="form-control" id="withwhomnotes">
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Types of Note:</strong></label>
                <div class="col-md-10">
                  <select class="form-control" name="notesrelatedcat" id="notesrelatedcat2" required>
                      <option value="Permenant Note">Permenant Note</option>
                      <option value="Temporary Note">Temporary  Note</option>
                  </select>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-md-2" style="text-align:right;"><strong>Note:</strong></label>
                <div class="col-md-10">
                  <textarea rows="3" cols="12" class="form-control" name="notes" id="notes2"> </textarea>
                </div>
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <div class="button-box">
                  <ul>
                    <li>
                      <input class="btn_new_save" id="recInsert2" type="submit" name="submit" value="Save">
                    </li>
                    <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                  </ul>
                </div>
              </div>
            </div>
</div>

</div>


</div>

</form>

</div>

</div>

<!--Modal Notes Add End-->

<div class="modal fade" id="addtitle" tabindex="-1" role="dialog" style="z-index: 1111;" aria-labelledby="addmonthdpayment" aria-hidden="true">
    <div class="modal-dialog" role="document" style="">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="addmonthdpayment">Title </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="post" id="title_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;">
                
                  <div class="col-xs-12">
                      <input type="text"  name="title" id="titleadd" class="form-control"
                          placeholder="Title"  style="text-align: left;margin-left: 2px;">
                  </div>               
                
                </div>
                <div class="modal-footer">
                  <div class="col-xs-12">
                    <div class="btn-box">
                      <ul style="margin-top: 5px;">
                        <li><input type="submit" value="Save" class="btn_new_save"></li>
                        <li><button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button> </li>
                      </ul>
                    </div>
                  </div>
                </div>
            </form>
        </div>
    </div>
</div>

@php
$Titles =  DB::table('fin_title')->orderby('title','asc')->get();
@endphp
<div class="modal fade" id="listtitle" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true"  style="z-index: 1111;">
<div class="modal-dialog" role="document">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4
            class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <!-- <div class="modal-body"style="width: 100%;">
            <ul class="curency"  id="servs1111" style="padding: 0;">
            @foreach($Titles as $Title)
            
            <li id="per_{{$Title->id}}" style="display: flex;justify-content: space-between;align-items: center;">
              {{ ucwords(strtoupper($Title->title))}}
                <div class="per_right">
                    
                  
                  <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123" class="basicExampleModal2_update123" data-id='{{$Title->id}}' data-periodname='{{$Title->title}}'>
                    <span><i class="fa fa-edit button_white_color" style="font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                  </a>

                  <a class="delete2" data-id="{{ $Title->id }}" style="margin-right: 5px;">
                    <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 15px !important;text-align: center;padding-top: 2px;"></i></span>
                </a>

                </div>    
                
            </li>

            @endforeach
            </ul>
        </div> -->
		<div class="modal-body" style="width: 100%;">
			<div id="servs1111">
			<table id="titlesTable" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>Title</th>
						<th style="width: 100px;">Actions</th>
					</tr>
				</thead>
				<tbody>
					@foreach($Titles as $Title)
					<tr id="per_{{$Title->id}}">
						<td>{{ ucwords(strtoupper($Title->title)) }}</td>
						<td style="text-align: center; vertical-align: middle;">
                            <div style="display: inline-flex; align-items: center;">
								<a href="#" data-toggle="modal" data-target="#basicExampleModal2_update123"
									class="basicExampleModal2_update123"
									data-id='{{$Title->id}}'
									data-periodname='{{$Title->title}}'>
									<i class="fa fa-edit button_white_color" style="font-size: 15px; padding-top: 2px;"></i>
								</a>
								<a class="delete2" data-id="{{ $Title->id }}">
									<i class="fa fa-trash button_white_color"
									style="border: 1px solid #da0206; font-size: 15px; padding-top: 2px;"></i>
								</a>
							</div>
						</td>
					</tr>
					@endforeach
				</tbody>
			</table>
		</div>
		</div>

        <div class="modal-footer">
          <div class="col-xs-12">
            

          </div>
        </div>
    </div>
</div>
</div>


<div class="modal fade" id="basicExampleModal2_update123" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1144;">
   <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Title</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="" method="post" id="update_title">
            {{csrf_field()}}
            <div class="modal-body">
               <input type="hidden" id="update_titleid" name="update_titleid"  class="form-control" value="" />
               <input type="text" id="update_titles" name="updatetitle"  class="form-control" />
            </div>
            <div class="modal-footer">
              <div class="col-xs-12">
                <div class="button-box">
                   <ul style="margin-top: 0;">
                      <li>
                         <button type="button" id="" class="addopt2_update btn_new_save">Save</button>
                      </li>
                      <li>
                         <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                      </li>
                   </ul>
                </div>
              </div>
            </div>
         </form>
      </div>
   </div>
</div>

<!--Modal Notes Update Start-->
<div id="notesModal" class="modal fade" role="dialog">
<div class="modal-dialog" style="width:800px !important; max-width: 800px !important;">
	<form method="post" class="form-horizontal" enctype="multipart/form-data"
		action="{{ route('common.updatenote') }}">
		{{ csrf_field() }}
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" style="position: absolute;right: 10px;top: 6px;">&times;</button>
				<h4 class="modal-title"> Note</h4>

			</div>



			<div class="modal-body">



				<div style="max-width:700px; margin:0px auto;">



				    <div class="row mt-3">
                        <div class="col-md-4 col-sm-4 date-box">
                            <label class="control-label col-md-6 text-right"><strong>Date:</strong></label>
                            <div class="col-md-6 pr-0">
                            <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 day-box">
                            <div class="">
                            <label class="control-label col-md-5 text-right"><strong>Day:</strong></label>
                            <div class="col-md-7 pr-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <div class="form-group">
                            <label class="control-label col-md-4"><strong>Time:</strong></label>
                            <div class="col-md-8 pr-0">
                                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group  " style="margin-top: 10px;">
                        <label class="control-label col-md-2 text-right"><strong>Select :</strong></label>
                        <div class="col-md-3 pr-0">
                            <div class="d-flex">
                                <input type="text" class="form-control fsc-input" name="type_user_add" value="Other" readonly>
                                
                            </div>
                            @if ($errors->has('type_user'))
                            <span class="help-block">
                                <strong>{{ $errors->first('type_user') }}</strong>
                            </span>
                            @endif
                        </div>

                    </div> 
					
								<div class="form-group noteotherid2">
									<label class="control-label col-md-2 text-right"><strong>Other :</strong></label>
									<div class="col-md-9 pr-0">
										<select type="text" class="form-control" name="noteotherid" id="noteotherid1">
											<?php $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get(); ?>
											<option>Select</option>
											@foreach ($admin_lender as $employee)
                                        <option value="{{ $employee->id }}" @if($lenderdetail->id ==$employee->id) Selected @endif>{{ $employee->name }} |
                                            {{ $employee->lname }}</option>
                                    @endforeach
										</select>
									</div>
								</div>
								
					<div class="form-group" >
						<label class="control-label col-md-2 text-right"><strong>Subject :</strong></label>
						<div class="col-md-7">
						<select class="form-control" name="notenotesrelatedname"
							id="noterelated1" required>

							<option>Select</option>

							@foreach ($NotesNames as $notesRelated)
								<option value="{{ $notesRelated->id }}">
									{{ $notesRelated->notesrelated }}</option>
							@endforeach

						</select>
						</div>
						<div class="col-md-3" style="display: flex;">
							<a href="#" style="margin: 0;" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a>&nbsp;&nbsp;&nbsp;
							<a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>
						</div>
					</div>

					<div class="form-group" >
						<label class="control-label col-md-2 text-right"><strong>With Whom :</strong></label>
						<div class="col-md-10">
							<input type="text" name="withwhomnote" class="form-control" id="withwhomnote1">
						</div>
					</div>

					<div class="form-group">
						<div class="row">
							<label class="control-label col-md-3"
								style="width: 137px; text-align:right; padding-left:0px!important;"><strong>Types
									of Note:</strong></label>
							<div class="col-md-5">
								<select class="form-control" name="notesrelatedcat" id="notesrelatedcat1"
									required>
									<option>Permenant Note</option>
									<option>Temporary Note</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row">
							<label class="control-label col-md-3"
								style="width:137px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>
							<div class="col-md-9 " style="">
								<textarea rows="3" cols="12" class="form-control" name="notes" id="notes1"> </textarea>
							</div>
						</div>
					</div>
					<div class="form-group">
						<div class="row" style="display: flex;justify-content: center;">
							
							<div class="col-md-2">
								<input class="btn_new_save" id="recInsert2" type="submit"
									name="submit" value="Save">
							</div>
							<div class="col-md-2">
							<a class="btn_new_cancel" data-dismiss="modal">Cancel</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</form>
</div>
</div>

<!--Modal Notes Update End-->

<!--Modal Conversation Update Start-->

<form method="post" class="form-horizontal" enctype="multipart/form-data" action="{{route('common.updatecoversation')}}" id="conversation_sheet">

   {{csrf_field()}}

   <div id="conversationModal" class="modal fade" role="dialog">

      <div class="modal-dialog" style="max-width: 700px !important;width: 100%;">

         <!-- Modal content-->

         <div class="modal-content">

		    <div class="modal-header icon-header">
                    <button type="button" class="close close-btn"  data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Conversation Sheet</h4>
		    </div>

            <div class="modal-body">

			<div class="row mt-3">
                        <div class="col-md-4 col-sm-4 date-box" style="padding: 0;">
                            <label class="control-label col-md-6 text-right"><strong>Date:</strong></label>
                            <div class="col-md-6 pr-0">
                            <input type="text" name="date" id="date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 day-box">
                            <div class="">
                            <label class="control-label col-md-5 text-right"><strong>Day:</strong></label>
                            <div class="col-md-7 pr-0">
                                <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly>
                            </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <div class="form-group">
                            <label class="control-label col-md-4"><strong>Time:</strong></label>
                            <div class="col-md-8 ">
                                <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly>
                            </div>
                            </div>
                        </div>
                    </div>

                <!-- <div class="form-group">

                    <div class="col-md-5 col-xs-5 type-user-select">
                      <div class="row" style="display: flex !important; align-items:center;flex-wrap: wrap;">
                        <label class="control-label col-md-4 col-xs-12 text-right sele-label" ><strong>Select:</strong></label>
                        <div class="col-md-8 col-xs-12 select-type-user">
                            <select class="form-control fsc-input" name="type_user"  value="Other" readonly  id="" style="pointer-events: none; appearance:none;" >
                                <option>Other</option>
                            </select>
                        </div>
                      </div>
                    </div>
                    
                </div> -->
				   <div class="form-group" style="">
                        <label class="control-label col-md-2 text-right"><strong>Select :</strong></label>
                        <div class="col-md-3 pr-0">
                            <div class="d-flex">
                                <input type="text" class="form-control fsc-input" name="type_user" value="Other" readonly>
                                
                            </div>
                            @if ($errors->has('type_user'))
                            <span class="help-block">
                                <strong>{{ $errors->first('type_user') }}</strong>
                            </span>
                            @endif
                        </div>

                    </div>

                <div class="form-group">

				   <label class="control-label col-md-2 text-right" style="padding-left: 0 !important;"><strong>Other Contact :</strong></label>
 
                    <div class="col-md-10">

                      <select class="form-control bankdetails_id" name="otherid" style="width: 100%" id="otherid1">

                          <?php $admin_lender = DB::table('admin_lender')->select('admin_lender.*','admin_lender_master.lendertype')->join('admin_lender_master','admin_lender_master.id','=','admin_lender.lendor_type')->orderBy('name', 'ASC')->get(); ?>

                          <option>Select</option>

						    @foreach ($admin_lender as $employee)
								<option value="{{$employee->id}}" @if($lenderdetail->id==$employee->id) selected @endif>{{$employee->name}} {{ $employee->lname }}</option>
						    @endforeach

                      </select>

                    </div>

                </div>



                <div class="form-group">

                      <label class="control-label col-md-2"><strong>Subject:</strong></label>

                      <div class="col-md-7">

					  @php
                            $relatedNames = DB::table('relatednames')->get();
                        @endphp

                        <select name="conrelatedname" id="conrelatedname1" class="form-control">
                            @foreach($relatedNames as $relatedName)
                                <option value="{{ $relatedName->relatednames }}">{{ $relatedName->relatednames }}</option>
                            @endforeach
                        </select>

                      </div>
					  <div class="col-md-3" style="display: flex;">
							<a class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
							<a class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a>
						</div>
                </div>

                <div class="form-group">

                      <label class="control-label col-md-2" ><strong>Note:</strong></label>

                      <div class="col-md-10" >

                          <textarea rows="3" cols="12" class="form-control" name="connotes" id="connotes1"> </textarea>

                      </div>

                </div>

            </div>

            <div class="modal-footer">
              <div class="btn-box">
                <ul>
                  <li><input class="btn_new_save" id="recInsert" type="submit" name="submit" value="Save"></li>
				  <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                </ul>
              </div>

            </div>

         </div>

      </div>

   </div>

</form>



							<div id="myModalcontactinfopopup" class="modal fade" role="dialog">
								<div class="modal-dialog width970" style=" max-width: 700px !important;">
									<div class="modal-content" style="background-color: #f3f3f3;">
										<div class="modal-header">
											<h4 class="modal-title" style="width:100%">
												<span class="pull-left"></span><i class="text-center" style="font-style: normal;"><span id="contacttype">Secondary</span> Contact Information</i>
												<span style="float: right;" class="contactaddedittitle">Add </span>
											</h4>
											<button type="button" class="close close-btn addorupdateresetmodal" data-dismiss="modal">&times;</button>
										</div>
										<form method="post" action="{{route('residentialLendor.addorupdate_lender_contactinfo')}}" class="form-horizontal" id="addorupdatecontactform" enctype="multipart/form-data">
											{{csrf_field()}}
											<div class="modal-body" style="padding: 25px 15px;">
												<div class="col-md-12 col-sm-12 col-xs-12">
													<input type="hidden" name="cid" value="<?=$lenderdetail->id?>" />
													<input type="hidden" name="ccid" id="ccid" value="0" />
													<input type="hidden" name="stid" id="stid" value="" />
<!-- 
													<div class="form-group contact_borrower_billingtoo_div">
														<label class="control-label col-md-3"></label>
														<div class="col-md-6"></div>
													</div> -->
													<div class="form-group same_as_b_address" style="margin-bottom:0px;display: none;">
														<label class="control-label col-md-3"></label>
														<div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
														<input type="checkbox" class="" id="billname" name="billingtooname" value="1" onclick="FillBillingname(this.form)"> <label for="billname">Same as Main Contact</label>
														</div>
													</div>

													<!--  -->

													<div class="form-group personal name-box">
														<label class="control-label col-md-3"> Name :</label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-lg-3 col-md-3 col-xs-3 fsc-form-col fsc-element-margin">
																	<select class="form-control fsc-input" id="contact_nametype" name="contact_nametype" required="">
																		<option value="">Select</option>
																		<option value="Mr.">Mr.</option>
																		<option value="Mrs.">Mrs.</option>
																		<option value="Miss.">Miss.</option>
																	</select>
																</div>
																<div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
																	<input type="text" class="form-control fsc-input textonly" id="contact_first_name" name="contact_first_name" placeholder="First Name" required="" />
																</div>
																<div class="col-lg-1 col-md-1 col-xs-1 fsc-element-margin mf-box p-0" >
																	<input type="text" class="form-control fsc-input textonly" id="contact_middle_name" maxlength="1" name="contact_middle_name" placeholder="M" />
																</div>
																<div class="col-lg-4 col-md-4 col-xs-4 fsc-element-margin">
																	<input type="text" class="form-control fsc-input textonly" id="contact_last_name" name="contact_last_name" placeholder="Last name" required="" />
																</div>
															</div>
														</div>
														<div class="col-xs-1 error1" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
													</div>
													<?php $titles = DB::table('fin_title')->orderby('title','asc')->get(); ?>
													<div class="form-group row">
														<label class="control-label col-lg-3 col-md-3">Title
														:</label>
														<div class="col-lg-6 col-md-6">
														<select type="text" class="form-control"id="contact_title" name="contact_title"
														value="">
															<option value="" >Select</option>
															@foreach ($titles as $title)
															<option value="{{ ucwords(strtoupper($title->title)) }}" id="per_{{$title->id}}">{{ ucwords(strtoupper($title->title)) }}</option>
															@endforeach
														</select>
														</div>
														<div class="col-md-2">
															<a href="#" data-toggle="modal" data-target="#addtitle" class="redius" style="margin-right: 15px;"><i class="fa fa-plus"></i></a>
															<a href="#" data-toggle="modal" data-target="#listtitle" class="redius"><i class="fa fa-minus"></i></a>      
														</div>
													</div>

													<div class="form-group same_as_b_address" style="margin-bottom:0px;display: none;">
														<label class="control-label col-md-3"></label>
														<div class="col-lg-6 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<input type="checkbox" value="1" id="faxbli3" name="faxbli3" onclick="faxbli233(this.form)">
															<label for="faxbli3"> Same As Basic Address</label>
														</div>
													</div>


													<div class="form-group {{ $errors->has('second_contact_borrower_address') ? 'has-error' : ''}}">
														<label class="control-label col-md-3"> Address 1 : </label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-md-12">
																	<input type="text" class="form-control fsc-input" id="contact_address" name="contact_address" placeholder=" Address 1" required="" />
																</div>
															</div>
														</div>
														<div class="col-xs-1 error2" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
													</div>
													<div class="form-group {{ $errors->has('second_contact_borrower_address1') ? 'has-error' : ''}}">
														<label class="control-label col-md-3"> Address 2 : </label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-md-12">
																	<input type="text" class="form-control fsc-input" id="contact_address1" name="contact_address1" placeholder=" Address 2" />
																</div>
															</div>
														</div>
													</div>

													<div
													class="form-group {{ $errors->has('contact_city') ? 'has-error' : ''}} {{ $errors->has('contact_city') ? 'has-error' : ''}}{{ $errors->has('contact_city') ? 'has-error' : ''}}"
													>
													<label class="control-label col-md-3">City / State / Zip :</label>
													<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
														<div class="row">
															<div class="col-md-4 col-xs-4">
																<input type="text" class="form-control fsc-input" id="contact_city" name="contact_city" placeholder="City" required="" />
															</div>
															<div class="col-md-4 col-xs-4">
																<div class="dropdown" >
																	<select class="form-control" name="contact_state" id="contact_state" >
																		<option value="">Select</option>
																		<?php foreach($state as $row){ ?>
																			<option value="<?= $row->code ?>"><?= $row->code ?></option>
																			<?}?>
																			<option value="AN" >AN</option>
																			<option value="AP" >AP</option>
																			<option value="AR" >AR</option>
																			<option value="AS" >AS</option>
																			<option value="BR" >BR</option>
																			<option value="CH" >CH</option>
																			<option value="CT" >CT</option>
																			<option value="DH" >DH</option>
																			<option value="DL" >DL</option>
																			<option value="GA" >GA</option>
																			<option value="GJ" >GJ</option>
																			<option value="HP" >HP</option>
																			<option value="JH" >JH</option>
																			<option value="JK" >JK</option>
																			<option value="KA" >KA</option>
																			<option value="KL" >KL</option>
																			<option value="LA" >LA</option>
																			<option value="LD" >LD</option>
																			<option value="MH" >MH</option>
																			<option value="ML" >ML</option>
																			<option value="MN" >MN</option>
																			<option value="MP" >MP</option>
																			<option value="MZ" >MZ</option>
																			<option value="NL" >NL</option>
																			<option value="OR" >OR</option>
																			<option value="PB" >PB</option>
																			<option value="PY" >PY</option>
																			<option value="RJ" >RJ</option>
																			<option value="SK" >SK</option>
																			<option value="TG" >TG</option>
																			<option value="TN" >TN</option>
																			<option value="TR" >TR</option>
																			<option value="UP" >UP</option>
																			<option value="UT" >>UT</option>
																			<option value="WB" >WB</option>
																		</select>
																	</div>
																</div>
																<div class="col-md-4 col-xs-4">
																	<input type="text" class="form-control fsc-input zip" id="contact_zip" name="contact_zip" maxlength="6" placeholder="Zip" required="" />
																</div>
															</div>
														</div>
														<div class="col-xs-1 error3" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
													</div>

													<div class="form-group same_as_b_address" style="margin-bottom:0px; display: none;">
														<label class="control-label col-md-3"></label>
														<div class="col-md-8">
															<input type="checkbox" class="" id="bill1" name="bill1" value="1" onclick="FillBilling123(this.form)"> <label for="bill1">Same as Business Telephone</label>
														</div>
													</div>

													<div class="form-group">
														<label class="control-label col-md-3">Telephone No 1 # : </label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-md-4 col-xs-4">
																	<input
																	name="contact_telno1" value=""type="tel" id="contact_telno1" class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999"placeholder="(999) 999-9999" required=""
																	/>
																</div>
																<div class="col-md-4 col-xs-4">
																	<select name="contact_telephoneNo1Type" id="contact_telephoneNo1Type" class="form-control fsc-input">
																		<option value="">Select</option>
																		<option value="Business">Business</option>
																		<option value="Office">Office</option>
																		<option value="Technical Support">Tech. Supp.</option>
																		<option value="Manager">Manager</option>
																		<option value="Customer Service">CSR</option>
                                                                        <option value="Work">Work</option>
																		<option value="Mobile">Mobile</option>
																	</select>
																</div>
																<div class="col-md-4 col-xs-4">
																	<input class="form-control fsc-input" id="contact_ext1" maxlength="5" readonly  name="contact_ext1" placeholder="Ext" type="text">
																</div>
															</div>
														</div>
														<div class="col-xs-1 error4" style="color:red;padding: 0px;"> <i class="fa fa-asterisk"></i> </div>
													</div>
													<div class="form-group">
														<label class="control-label col-md-3">Telephone No 2 # :</label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-md-4 col-xs-4">
																	<input name="contact_telno2" type="tel" id="contact_telno2" class="form-control bfh-phone" data-country="countries_states1" data-format="  (999) 999-9999" placeholder="(999) 999-9999" />
																</div>
																<div class="col-md-4 col-xs-4">
																	<select name="contact_telephoneNo2Type" id="contact_telephoneNo2Type" class="form-control fsc-input">
																		<option value="">Select</option>
																		<option value="Business">Business</option>
																		<option value="Office">Office</option>
																		<option value="Technical Support">Tech. Supp.</option>
																		<option value="Manager">Manager</option>
																		<option value="Customer Service">CSR</option>
                                                                        <option value="Work">Work</option>
																		<option value="Mobile">Mobile</option>
																	</select>
																</div>
																<div class="col-md-4 col-xs-4">
																	<input class="form-control fsc-input" id="contact_ext2" maxlength="5" readonly  name="contact_ext2" placeholder="Ext" type="text">
																</div>
															</div>
														</div>
													</div>

													<div class="form-group same_as_b_address" style="margin-bottom:0px;display: none;">
														<label class="control-label col-md-3"></label>
														<div class="col-md-8">
															<input id="bill3" type="checkbox" class="" name="emailbli2" value="1" onclick="emailbl12(this.form)"> <label for="bill3">Same As Above Email</label>
														</div>
													</div>

													<div class="form-group">
														<label class="control-label col-md-3"><span class="bus"></span> Email :</label>
														<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 fsc-element-margin">
															<div class="row">
																<div class="col-md-12">
																	<input type="email" class="form-control fsc-input valid" id="contact_email" name="contact_email" placeholder="Email ID" value="" aria-invalid="false" required="" />
																</div>
															</div>
														</div>
														<div class="col-xs-1 error5" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
													</div>
												</div>
											</div>
											<div class="modal-footer" style="border: none;padding-top: 0;">
												<div class="col-xs-12">
													<div class="btn-box">
														<ul>
															<li><button type="submit" class="btn_new_save">Save</button></li>
															<li><button type="button" class="btn_new_cancel addorupdateresetmodal" data-dismiss="modal">Cancel</button></li>
														</ul>
													</div>												
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
							<!-- Contact Info  Modal End -->
							<!--Product  Modal Start -->
							<div class="modal fade" id="basicExampleModa31" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title" id="exampleModalLabel" style="display: inline">Product</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form action="" method="post" id="lenderproduct_ajax">
											{{csrf_field()}}
											<div class="modal-body">
												<input type="text" id="lenderproduct" name="lenderproduct"  class="form-control" placeholder="Enter Product" />
											</div>
											<div class="modal-footer" style="border: none;padding-top: 0;">
												<button type="button" id="addopt31" class="btn btn-primary">Save</button>
												<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
											</div>
										</form>
									</div>
								</div>
							</div>
							<!--Product  Modal End -->
							<!--Product List  Modal start -->
							<div class="modal fade" id="basicExampleModal61" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h5
											class="modal-title" id="exampleModalLabel" style="display: inline">Product</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<ul class="curency "  id="leproduct1">
												@foreach($lender_product_master as $lender_pmaster1)
												<?php  $serviceperiod= DB::table('admin_lender')->whereRaw('FIND_IN_SET('.$lender_pmaster1->id.', product)')->count();
												?>

												<li id="lenproduct_{{$lender_pmaster1->id}}"><a <?php if($serviceperiod==0){?> class="delete61"<?}?>  id="{{$lender_pmaster1->id}}">{{$lender_pmaster1->lenderproduct}} 
													<?php if($serviceperiod==0){?>
														<span><i class="fa fa-trash button_white_color" style="border: 0px solid #da0206 !important;
														font-size: 19px !important;"></i></span>
														<?}?></a></li>
														@endforeach
													</ul>
												</div>
												<div class="modal-footer"style="border: none;padding-top: 0;">
													<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
												</div>
											</div>
										</div>
									</div>
									<!--Product List  Modal End -->

									<!-- contact Info Script Start -->
									<script>
										$('.js-example-tags').select2({
											tags: true,
											tokenSeparators: [",", " "]
										});



										$(document).ready(function(){
											$("#contactnumber").mask("(999) 999-9999");
											$("#contact_telno1").mask("(999) 999-9999");
											$("#contact_telno2").mask("(999) 999-9999");
											$('#addorupdatecontactform').validate({});
											$('#conversation_sheet').validate({});
											var id = $('#bank_countryId').val();
											if(id == 233){
												$("#contactnumber").mask("(999) 999-9999");
												$("#support_contactnumber").mask("(999) 999-9999");
												$("#csr_contactnumber").mask("(999) 999-9999");
												$("#zip").mask("99999");
											}else if(id== 101){
												$("#contactnumber").mask("(999) 999-9999");
												$("#support_contactnumber").mask("(999) 999-9999");
												$("#csr_contactnumber").mask("(999) 999-9999");
												$("#zip").mask("999999");
											}
											$.get('{!!URL::to('/getcountywise_state')!!}?id='+id, function(data)
											{  
												$('#bankstate').empty();
												$('#bankstate').append('<option value="">Select</option>');
												$.each(data, function(index, subcatobj)
												{
													var bankstate = "<?= $lenderdetail->stateId?>";
													if(bankstate==subcatobj.state){
														var Selected = "Selected";
													}
													$('#bankstate').append('<option value="'+subcatobj.state+'" '+ Selected +'>'+subcatobj.state+'</option>'); 
												})
											});


											$(document).on('change','#bank_countryId', function()
											{
												var id = $(this).val();
												if(id == 233){
													$("#contactnumber").mask("(999) 999-9999");
													$("#support_contactnumber").mask("(999) 999-9999");
													$("#csr_contactnumber").mask("(999) 999-9999");
													$("#zip").mask("99999");
												}else if(id== 101){
													$("#contactnumber").mask("9999999999");
													$("#support_contactnumber").mask("9999999999");
													$("#csr_contactnumber").mask("9999999999");
													$("#zip").mask("999999");
												}
												$.get('{!!URL::to('/getcountywise_state')!!}?id='+id, function(data)
												{  
													$('#bankstate').empty();
													$('#contact_state').empty();
													$('#bankstate').append('<option value="">Select</option>');
													$('#contact_state').append('<option value="">Select</option>');
													$.each(data, function(index, subcatobj)
													{
														$('#bankstate').append('<option value="'+subcatobj.state+'">'+subcatobj.state+'</option>');
													})
												});
											});
										});


										$(document).ready(function ()
										{

											$("#contact_telno1").mask("(999) 999-9999");
											$("#contact_ext1").mask("99999");
											$("#contact_telno2").mask("(999) 999-9999");
											$("#contact_ext2").mask("99999");


											$(document).on('change', '#lendor_type', function ()
											{
												var service_id = $(this).val();
											});

											var telephoneNo1Type = $('#telephoneNo1Type').val();
											if (telephoneNo1Type == 'Office' || telephoneNo1Type == 'Business') 
											{
												document.getElementById('ext1').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext1').readOnly = true;
											}
											var telephoneNo2Type = $('#telephoneNo2Type').val();
											if (telephoneNo2Type == 'Office' || telephoneNo2Type == 'Business') 
											{
												document.getElementById('ext2').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext2').readOnly = true;
												$('#ext2').val('');
											}

										});

										$(document).on('change', '#telephoneNo1Type', function ()
										{
											var mobiletype = $(this).val();
											if (mobiletype == 'Office' || mobiletype == 'Business') 
											{
												document.getElementById('ext1').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext1').readOnly = true;
												$('#ext1').val('');
											}  
										});
										$(document).on('change', '#telephoneNo2Type', function ()
										{
											var mobiletype = $(this).val();
											if (mobiletype == 'Office' || mobiletype == 'Business') 
											{
												document.getElementById('ext2').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext2').readOnly = true;
												$('#ext2').val('');
											}  
										});
										$(document).on('change', '#mobiletype_1', function ()
										{
											var mobiletype = $(this).val();
											if (mobiletype == 'Office' || mobiletype == 'Business') 
											{
												document.getElementById('ext2_1').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext2_1').readOnly = true;
												$('#ext2_1').val('');
											}  
										});
										$(document).on('change', '#mobiletype_2', function ()
										{
											var mobiletype = $(this).val();
											if (mobiletype == 'Office' || mobiletype == 'Business') 
											{
												document.getElementById('ext2_2').removeAttribute('readonly');
											}
											else 
											{
												document.getElementById('ext2_2').readOnly = true;
												$('#ext2_2').val('');
											}  
										});

										function faxbli233(f) {
											if (f.faxbli3.checked == true) {
												f.contact_address.value = $('#address').val();
												$('#contact_address').attr('readonly', 'readonly');
												f.contact_address1.value = $('#address2').val();
												$('#contact_address1').attr('readonly', 'readonly');
												f.contact_city.value = $('#city').val();
												$('#contact_city').attr('readonly', 'readonly');
												f.contact_state.value = $('#bankstate').val();
												$('#contact_state').attr('readonly', 'readonly');
												$('#contact_state').css("pointer-events", "none");
												$('#contact_state').css('appearance', 'none');
												f.contact_zip.value = $('#zip').val();
												$('#contact_zip').attr('readonly', 'readonly');

											} else {
												f.contact_address.value = '';
												$('#contact_address').removeAttr('readonly');
												f.contact_address1.value = '';
												$('#contact_address1').removeAttr('readonly');
												f.contact_city.value = '';
												$('#contact_city').removeAttr('readonly');
												f.contact_state.value = '';
												$('#contact_state').css("pointer-events", "");
												$('#contact_state').removeAttr("readonly");
												$('#contact_state').css('appearance', '');
												f.contact_zip.value = '';
												$('#contact_zip').removeAttr('readonly');
											}
										}

										function FillBillingname(f) {
											if(f.billingtooname.checked == true) {
											

												var name = $('#name').val();
												var lname = $('#lname').val();
												$('#contact_first_name').val(name);
												$('#contact_first_name').attr('readonly', 'readonly');
												$('#contact_last_name').val(lname);
												$('#contact_last_name').attr('readonly', 'readonly');
											}
											else
											{
												$('#contact_first_name').val('');
												$('#contact_first_name').removeAttr('readonly');
												$('#contact_last_name').val('');
												$('#contact_last_name').removeAttr('readonly');
											}
									}


										function FillBilling123(f) {
											if(f.bill1.checked == true) {
												contact_telephoneNo1Type = $('#telephoneNo1Type').val();

												contact_telno1=  $('#motelephoneile').val();
												$('#contact_telno1').val(contact_telno1);
												$('#contact_telno1').attr('readonly', 'readonly');
												contact_telephoneNo1Type = $('#telephoneNo1Type').val();
												$('#contact_telephoneNo1Type').val(contact_telephoneNo1Type);
												$('#contact_telephoneNo1Type').attr('readonly', 'readonly');
												$('#contact_telephoneNo1Type').css('appearance', 'none');
                                                $('#contact_telephoneNo1Type').prop('disabled', true);
												contact_ext1 =  $('#ext1').val();
												$('#contact_ext1').val(contact_ext1);

												contact_telno2 =  $('#motelephoneile1').val();
												$('#contact_telno2').val(contact_telno2);
												$('#contact_telno2').attr('readonly', 'readonly');
												contact_telephoneNo2Type =  $('#telephoneNo2Type').val();
												$('#contact_telephoneNo2Type').val(contact_telephoneNo2Type);
												$('#contact_telephoneNo2Type').attr('readonly', 'readonly');
												$('#contact_telephoneNo2Type').css('appearance', 'none');
                                                $('#contact_telephoneNo2Type').prop('disabled', true);
												contact_ext2 =  $('#ext2').val();
												$('#contact_ext2').val(contact_ext2);

											}
											else
											{
												$('.showcontactmanager1').hide();
												$('.showcontactmanager2').hide();

												$('#showcontactmanager1').hide();
												$('#showcontactmanager2').hide();

												$('#contact_telno1').val('');
												$('#contact_telno1').removeAttr('readonly');
												$('#contact_telephoneNo1Type').val('');
												$('#contact_telephoneNo1Type').removeAttr('readonly');
												$('#contact_telephoneNo1Type').css('appearance', '');
                                                $('#contact_telephoneNo1Type').prop('disabled', false);
					 							$('#contact_ext1').val('');
												$('#contact_telno2').val('');
												$('#contact_telno2').removeAttr('readonly');
												$('#contact_telephoneNo2Type').val('');
												$('#contact_telephoneNo2Type').removeAttr('readonly');
												$('#contact_telephoneNo2Type').css('appearance', '');
                                                $('#contact_telephoneNo2Type').prop('disabled', false);
												$('#contact_ext2').val('');

											}
										}
										
										function emailbl12(f) { 
											if (f.emailbli2.checked == true) {
												f.contact_email.value = $('#email').val();
												$('#contact_email').attr('readonly', 'readonly');

											} else {
												$('#contact_email').val('');
												$('#contact_email').removeAttr('readonly');
											}
										}

										$('.myModalcontactinfopopup').on('click',function() {
											var stid = $(this).attr('data-stid');
											var contacttype = $(this).attr('data-contacttype');
											$('#contacttype').html(contacttype);
											$('.contactaddedittitle').html('Add');

											if(contacttype == "Primary"){
												$('.same_as_b_address').show();
											}else{
												$('.same_as_b_address').hide();
											}
										});

										$('.edit_button_contactdetail').on('click',function() {
											var id = $(this).attr('data-id');
											var stid = $(this).attr('data-stid');
											var contacttype = $(this).attr('data-contacttype');
											$('#contacttype').html(contacttype);
											$('.contactaddedittitle').html('Edit');
											if(contacttype == "Primary"){
												$('.same_as_b_address').show();
											}else{
												$('.same_as_b_address').hide();
											}
											$.ajax({
												url: "{{route('residentialLendor.getcontactdatas')}}", 
												mehtod: "get",
												data: {id: id,stid:stid},
												success: function (data) {
													console.log(data);
													var json = JSON.stringify(data);
													var parsed = JSON.parse(json);
													$('#myModalcontactinfopopup').modal('show');
													$('#stid').val(stid);
													$('#contacttype').html(contacttype);
													$('#ccid').val(data.id);
													$('#contact_nametype').val(data.contact_nametype);
													$('#contact_title').val(data.title);
													$('#contact_first_name').val(data.contact_first_name);
													$('#contact_middle_name').val(data.contact_middle_name);
													$('#contact_last_name').val(data.contact_last_name);
													$('#contact_address').val(data.contact_address);
													$('#contact_address1').val(data.contact_address1);
													$('#contact_city').val(data.contact_city);
													$('#contact_state').val(data.contact_state);
													$('#contact_zip').val(data.contact_zip);
													$('#contact_telno1').val(data.contact_telno1);
													$('#contact_telno2').val(data.contact_telno2);
													$('#contact_email').val(data.contact_email);
													$('#contact_telephoneNo1Type').val(data.contact_telephoneNo1Type);
													$('#contact_telephoneNo2Type').val(data.contact_telephoneNo2Type);
													$('#contact_ext1').val(data.contact_ext1);
													$('#contact_ext2').val(data.contact_ext2);

													if(data.same_as_b_address==1){
														$('#faxbli3').prop('checked', true);

													}else{
														$('#faxbli3').prop('checked', false);
													}

													if(data.billingtooname==1){
														$('#billname').prop('checked', true);

													}else{
														$('#billname').prop('checked', false);
													}

													if(data.same_as_b_telephone==1){
														$('#bill1').prop('checked', true);

													}else{
														$('#bill1').prop('checked', false);
													}

													if(data.same_as_b_email==1){
														$('#bill3').prop('checked', true);

													}else{
														$('#bill3').prop('checked', false);
													}
													$('#full_page_loader').hide();
													$('.error1').hide('');
													$('.error2').hide('');
													$('.error3').hide('');
													$('.error4').hide('');
													$('.error5').hide('');
												}
											}); 
										});
									</script>


									<script>
										var date = $('#ext2_1').val();
										$('#mobiletype_1').on('change', function() {
											if(this.value=='Home')
											{
												document.getElementById('ext2_1').removeAttribute('readonly');
												$('#ext2_1').val();
											}
											else
											{
												document.getElementById('ext2_1').readOnly =true;
												$('#ext2_1').val('');
											}
										})
									</script>

									<script>
										var date = $('#ext1').val();
										$('#telephoneNo1Type').on('change', function() {
											if(this.value=='Office')
											{
												document.getElementById('ext1').removeAttribute('readonly');
												$('#ext1').val();
											}
											else if(this.value=='Business')
											{
												document.getElementById('ext1').removeAttribute('readonly');
												$('#ext1').val();
											}
											else
											{
												document.getElementById('ext1').readOnly =true;
												$('#ext1').val('');
											}
										});

										$('#contact_telephoneNo1Type').on('change', function() {
										    $('.error4').hide();

											if(this.value=='Office')
											{
												document.getElementById('contact_ext1').removeAttribute('readonly');
												$('#contact_ext1').val();
											}
											else if(this.value=='Manager')
											{
												document.getElementById('contact_ext1').removeAttribute('readonly');
												$('#contact_ext1').val();

											}

											else if(this.value=='Business')
											{
												document.getElementById('contact_ext1').removeAttribute('readonly');
												$('#contact_ext1').val();


											}
											else	
											{
												document.getElementById('contact_ext1').readOnly =true;
												$('#contact_ext1').val('');

											}
										});

										$('#contact_telephoneNo2Type').on('change', function() {

											if(this.value=='Home')
											{
												document.getElementById('contact_ext2').removeAttribute('readonly');
												$('#contact_ext2').val();
											}
											else
											{
												document.getElementById('contact_ext2').readOnly =true;
												$('#contact_ext2').val('');
											}
										});

									</script>

									<script>
										var date = $('#ext2').val();
										$('#telephoneNo2Type').on('change', function() {
											if(this.value=='Office')
											{
												document.getElementById('ext2').removeAttribute('readonly');
												$('#ext2').val();
											}

											else if(this.value=='Business')
											{
												document.getElementById('ext2').removeAttribute('readonly');
												$('#ext2').val();
											}
											else
											{
												document.getElementById('ext2').readOnly =true;
												$('#ext2').val('');
											}
										})
									</script>

									<script>
										var date = $('#ext2_2').val();
										$('#mobiletype_2').on('change', function() {
											if(this.value=='Home')
											{
												document.getElementById('ext2_2').removeAttribute('readonly');
												$('#ext2_2').val();
											}
											else
											{
												document.getElementById('ext2_2').readOnly =true;
												$('#ext2_2').val('');
											}
										})

									</script>

									<!--Prodcut Script Start -->
									<script>
										$('#addopt31').click(function()
										{
											var newopt = $('#lenderproduct').val();
											var totalproduct = $('#totalproduct').val();

											if(newopt == '')
											{
												alert('Please enter something!');
												return;
											}
											$.ajax(
											{
												type: "post",
												url: "{{route('lender.addlenderproduct')}}",
												dataType: "json",
												data: $('#lenderproduct_ajax').serialize(),
												success: function(data)
												{
													if(data.status=='duplicate')
													{
														alert('Duplicate option, Please enter new!');
														return false; 
													}
													alert('Successfully Add');
													totalproduct++;
													$('.leproduct').append('<div class="col-md-3"><input type="checkbox" value="1" id="lepro'+totalproduct+'" name="lenderproducts['+totalproduct+']"><label for="lepro'+totalproduct+'">'+data.lenderproduct+'</label><input type="hidden" name="productid['+totalproduct+']" value="'+data.lenderproductid+'"></div>');
													$('#totalproduct').val(totalproduct);

													$("#leproduct1").load(" #leproduct1 > *");

												},
												error: function(data)
												{
													alert("Error")
												}   
											});
											$('#basicExampleModa31').modal('hide');
										});
										$(document).on('click', '.delete61', function()
										{
											var id = $(this).attr('id');
											if(confirm("Are you sure you want to Delete this data?"))
											{
												$.ajax(
												{
													url: "{{route('lender.removeaddlenderproduct')}}",
													mehtod: "get",
													data:
													{
														id: id
													},
													success: function(data)
													{
														alert(data);
														$('#lenproduct_' + id).remove();
														$(".lenderproductdata").load(
															" .lenderproductdata > *");
													}
												})
											}
											else
											{
												return false;
											}
										});

										$('.hidecontactsavebtn').show();
										$('#myTab li a').click(function(){
											var tabname = $(this).attr('href');
											if(tabname=='#tab2primary')
											{
												$('.hidecontactsavebtn').hide();
											}
											else
											{
												$('.hidecontactsavebtn').show();
											}
										});
										$('.myModalcontactinfopopup').click(function (argument) {
											$('.contactaddedittitle').html('Add');
											$('#contacttype').html('Secondary');
											$('#myModalcontactinfopopup').modal('show');
											$('#ccid').val(0);
										});
										$('.addorupdateresetmodal').click(function (argument) {
											$('form#addorupdatecontactform').trigger("reset");
											$('form#addorupdatecontactform select, form input[type=checkbox]').trigger("change");
										});
									</script> 
									<!--Prodcut Script End -->

									<script>
									$(document).ready(function () {

    $('#add_update_adminnotes_form').validate();
    $('#addorupdatecontactform').validate();

});

$('.adminnotes_modal').click(function (argument) {
 $('.adminnote_distitle').html('Add');
 $('#adminnotes_modal').modal('show');
 $('#client_notes_ids').val('{{$lenderdetail->id}}');
  $('#client_panel_by').val('customer');
});

$('.edit_adminnotes').on('click',function() {
 
    $("#add_update_adminnotes_form")[0].reset();
    $('#full_page_loader').show();
	$('.error22').hide();
    var id = $(this).attr('data-id');
    var stid = $(this).attr('data-stid');
    $('.adminnote_distitle').html('Edit');
    $.ajax({
       url: "{{route('other.getadmin_note')}}", 
       mehtod: "get",
       data: {id: id,stid:stid},
       success: function (data) {
	  
         
          var json = JSON.stringify(data);
          var parsed = JSON.parse(json);
         
          $('#adminnotes_modal').modal('show');
          $('#subject').val(parsed.subject);
          $('#notesadmin').val(data.notes);
          $('#notes_cid').val(parsed.id);
          $('#note_type').val(parsed.type);
		  $('#creattiondate1').val(data.creattiondate);
		  $('#noteday1').val(data.noteday);
		  $('#notetime1').val(data.notetime);
		  $('#notetype_user1').val(data.notetype_user);
			$('#noteclientid1').val(data.noteclientid);
			$('#noteemployeeuserid1').val(data.noteemployeeuserid);
			$('#notevendorid1').val(data.notevendorid);
			$('#noteotherid1').val(data.noteotherid);
			$('#noterelated1').val(data.noterelated);
			$('#notesrelatedcat1').val(data.notesrelatedcat);
			$('#notes1').val(data.notes);
			$('#withwhomnote1').val(data.withwhomnote);
			var thisss=$('#notetype_user1').val();



                                 if(thisss =='Client')



                                 {



                                     $('.noteclientid2').show();



                                     $('.noteemployeeuserid2').hide();



                                     $('.notevendorid2').hide();



                                     $('.noteotherid2').hide();



                                 }



                                 else if(thisss =='EE-User')



                                 {



                                     $('.noteclientid2').hide();



                                     $('.noteemployeeuserid2').show();



                                     $('.notevendorid2').hide();



                                     $('.noteotherid2').hide();



                                 }



                                 else if(thisss =='Vendor')



                                 {



                                     $('.noteclientid2').hide();



                                     $('.noteemployeeuserid2').hide();



                                     $('.notevendorid2').show();



                                     $('.noteotherid2').hide();



                                 }



                                 else if(thisss =='Other')



                                 {



                                     $('.noteclientid2').hide();



                                     $('.noteemployeeuserid2').hide();



                                     $('.notevendorid2').hide();



                                     $('.noteotherid2').show();



                                 }
          // $('#notes_cid').val('1');
         

$('#full_page_loader').hide();
}
});
});
$('#contact_last_name').keyup(function(e) {
	$('.error1').hide();
});
$('#contact_address').keyup(function(e) {
	$('.error2').hide();
});
$('#contact_zip').keyup(function(e) {
	$('.error3').hide();
});
$('#contact_email').keyup(function(e) {
	$('.error5').hide();
});
$('#notesadmin').keyup(function(e) {
	$('.error22').hide();
});
</script>
<script type="text/javascript">

    /* Conversation Update Satart*/

      $(".conversationID").click(function () 

      {

        var ids = $(this).attr('data-id');

          //alert(ids);

          $("#conversationid").val(ids);

          $('#conversationModal').modal('show');

          //console.log(ids);           

          $.get('{!!URL::to('getConversation_sheet_data')!!}?documentid='+ids, function(data)

          {  
              if(data == "")
              {
              }
              else
              {
                  //console.log(data.id);exit;

                  $('#CovID').val(data.id);

                  $('#creattiondate1').val(data.creattiondate);

                  $('#day1').val(data.day);

                  $('#time1').val(data.time);

                  $('#type_user1').val(data.type_user);

                  $('#clientid1').val(data.clientid);

                  $('#employeeuserid1').val(data.employeeuserid);

                  $('#bankid').val(data.bankid);

                  $('#otherid1').val(data.otherid);

                  $('#conrelatedname1').val(data.conrelatedname);

                  $('#condescription1').val(data.condescription);

                  $('#connotes1').val(data.connotes);

                  

                  



                  var thisss=$('#type_user1').val();

                  if(thisss =='Client')

                  {

                    $('.clientid2').show();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').hide();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='EE-User')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').show();

                    $('.vendorid2').hide();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='Vendor')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').show();

                    $('.otherid2').hide();

                 }

                 else if(thisss =='Other')

                 {

                    $('.clientid2').hide();

                    $('.employeeuserid2').hide();

                    $('.vendorid2').hide();

                    $('.otherid2').show();

                 }



              }

           });

       });

      /* Conversation Update End */

      $(".addnoteaddbank").click(function (){
        $('#notesModaladdbank').modal('show');
      });

      /* Notes Update Start */



      $(".notesID").click(function () 

      {

        var ids = $(this).attr('data-id');

          //alert(ids);

          $("#notesid").val(ids);

          $('#notesModal').modal('show');

          //console.log(ids);           

          $.get('{!!URL::to('getNotesemp')!!}?documentid='+ids, function(data)

          {  
              //console.log(data);exit;
              if(data == "")

              {

              }

              else

              {

               console.log(data);
             
               $('#NoteID').val(data.id);
               
               $('#creattiondate1').val(data.creattiondate);

               $('#noteday1').val(data.noteday);

               $('#notetime1').val(data.notetime);

               $('#notetype_user1').val(data.notetype_user);

               $('#noteclientid1').val(data.noteclientid);

               $('#noteemployeeuserid1').val(data.noteemployeeuserid);

               $('#notevendorid1').val(data.notevendorid);

               $('#noteotherid1').val(data.noteotherid);

               $('#noterelated1').val(data.noterelated);

               $('#note_bankid').val(data.bankid);

               $('#notesrelatedcat1').val(data.notesrelatedcat);

               $('#notes1').val(data.notes);

                $('#withwhomnote1').val(data.withwhomnote);

               var thisss=$('#notetype_user1').val();

               console.log(thisss);

               if(thisss =='Client')

               {
                 $('.noteclientid2').show();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='EE-User')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').show();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='Vendor')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').show();

                 $('.noteotherid2').hide();

              }

              else if(thisss =='Other')

              {

                 $('.noteclientid2').hide();

                 $('.noteemployeeuserid2').hide();

                 $('.notevendorid2').hide();

                 $('.noteotherid2').show();

              }

           }

        });

       });

      /* Notes Update End */

      setTimeout(function() {

        $(".alert-success").fadeOut("slow");

    }, 5000);

	$(document).ready(function () {
    $('#addtitle').on('hidden.bs.modal', function (e) {
        console.log('Modal hidden event triggered');
    });
    
    $('#title_ajax').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally
        
        var titleadd = $('#titleadd').val();
        
        if(titleadd != "")
        {
        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle.add') }}',
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                    alert('Successfully added!');
                    
                    // Append the new option to the select box
                    $('#contact_title').append('<option value="' + titleadd + '" id="per_' + data.id + '">' + titleadd + '</option>');
                    
                    // Optionally, you can clear the input field
                    $('#title').val('');

                    $('#addtitle').modal('hide');
                    $("#servs1111").load(" #servs1111 > *");
                } else {
                    console.error('Error adding business type');
                }
            },
            error: function (data) {
                console.error('AJAX request failed');
            }
        });
        }
    });
});
$(document).ready(function () {
    $('.addopt2_update').click(function () {
    
        var update_titleid = $('#update_titleid').val();
        var updatetitle = $('#update_titles').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('ftitle-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_titleid': update_titleid,
                'updatetitle': updatetitle
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Title updated successfully!');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#per_' + update_titleid).text(updatetitle);

                        $('#basicExampleModal2_update123').modal('hide');
                } else {
                    console.error('Error updating method of payment');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.basicExampleModal2_update123' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#update_titleid').val(id);
    $('#update_titles').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.delete2', function (e) {
        e.preventDefault();
        
        var BusinesstypeId = $(this).data('id');

        if (!BusinesstypeId) {
            console.error("No ID found for deletion");
            return;
        }

        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: '{{ route('title.deletee') }}',
                type: 'POST',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': BusinesstypeId  
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#per_' + BusinesstypeId).remove(); 
                        $("#servs1111").load(" #servs1111 > *"); 
                    } else {
                        alert('Error deleting record.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', error);
                }
            });
        }
    });
});
</script>
<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#contact_info_table').DataTable({
                dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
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

<script type="text/javascript">
        $(document).ready(function() {
			var table = $('#conversationsheet_banktable').DataTable({
                        dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
                        "columnDefs": [{
                            "searchable": true,
                            "orderable": true,
                            "targets": 0
                        }],
                        "order": [[0, 'asc']],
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

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#temporarynote_banktable').DataTable({
                dom: 'frtlip', // Removed 'B' from 'Bfrtlip'
                "columnDefs": [{
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                }],
                "order": [[0, 'asc']],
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

<script type="text/javascript">
    $(document).ready(function() {
        $('#permenantnote_banktable').DataTable({
            dom: 'frtip', // show search, pagination, info
            "paging": true,
            "lengthChange": true,
            "pageLength": 10,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "columnDefs": [
                { "orderable": true, "targets": 0 }
            ],
            "order": [[0, 'asc']]
        });
    });
</script>

<script>
$(document).ready(function () {
    $('#titlesTable').DataTable({
        paging: true,
        pageLength: 10,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false
    });
});
</script>

@endsection()  