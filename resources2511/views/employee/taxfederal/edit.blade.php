@extends('employee.employeelayouts.app')

@section('main-content')
 @php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
	.pr-0{
		padding-right:0px;
	}
	.professional_btn {
		width: 10%;
	}

	.federal_tabs_main {

		border: 1px solid #075387;

	}

	.comm_title_one {

		border: 2px solid #103b68;

	}

	.comm_title_two {

		border: 2px solid #103b68;

	}
	.btn-group-sm > .btn, .btn-sm {
		padding: 0px 7px;
	}


	.comm_title_payrate {

		border: 2px solid #103b68;

	}

	.filing_tabs {

		border-bottom: 2px solid #51b0ed;

		border-left: 2px solid #51b0ed;

		border-right: 2px solid #51b0ed;

		padding: 0 0 10px 0;

	}

	.payment_tabs {

		float: left;

		width: 98%;

		margin: 0 1%;

		background: #fff4e2;

		border-bottom: 2px solid #fbaf33;

		border-left: 2px solid #fbaf33;

		border-right: 2px solid #fbaf33;

		padding: 0 0 10px 0;

	}

	.payrate_tabs {

		border: 2px solid #ffd591
	}

	section.content-header.page-title h1{width: 100%; text-align: center;}

	@media (max-width: 1200px) {
		.plus-btn {margin-top: 7px;}
	}
</style>



<div class="main">

	<!-- Content Header (Page header) -->




	<section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/taxfederal')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right">
                <h3 style="margin:0;">Federal Tax Authorities / Form</h3>
            </div>
        </div>
    </section>

	<!-- Main content -->

	<section class="main-content">

                  <div class="container-fluid">
          
                      <div class="panel">
          
                          <div class="panel-body">
          
                              <div class="panel-body-form">
          
                            <div class="col-md-12">


						<form method="post" action="{{route('taxfederal.update',$bussiness->id)}}" class="form-horizontal" enctype="multipart/form-data">

							<input type="hidden" name="_method" value="PUT">

							{{csrf_field()}}

							<div class="form-group {{ $errors->has('typeofform') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Type of Tax : <span class="star-required"> </span></label>

								<div class="col-lg-5 col-md-8">

									<!--<input type="hidden" name="id" value="{{$bussiness->id}}">-->

									<select type="text" class="form-control fsc-input" name="typeofform" id="typeofform" placeholder="Enter Your Company Name" required>

										<option value="">---Select---</option>

										<option value="Income Tax" @if($bussiness->typeofform=='Income Tax') selected @endif>Income Tax</option>

										<option value="Payroll Tax" @if($bussiness->typeofform=='Payroll Tax') selected @endif>Payroll Tax</option>



									</select>

									@if ($errors->has('typeofform'))

									<span class="help-block">

										<strong>{{ $errors->first('typeofform') }}</strong>

									</span>

									@endif

								</div>

							</div>

							@if($bussiness->typeofform == 'Income Tax')

							<div id="hh">

								<div class="form-group {{ $errors->has('authority_name') ? ' has-error' : '' }}">

									<label class="control-label col-md-4">Type of Entity : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-6">

										<select type="text" class="form-control fsc-input" name="authority_name" id="authority_name" placeholder="Enter Your Company Name" required>

											<option value="">---Select---</option>

											@foreach($entity as $entity1)

											<option value="{{$entity1->typeentity}}" @if($bussiness->authority_name==$entity1->typeentity) selected @endif>{{$entity1->typeentity}}</option>

											@endforeach

										</select>

										@if ($errors->has('authority_name'))

										<span class="help-block">

											<strong>{{ $errors->first('authority_name') }}</strong>

										</span>

										@endif

									</div>

									<div class="col-lg-2 col-md-2 plus-btn" style="display: flex;gap: 6px;"><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModals"><i class="fa fa-plus"></i></button>

										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#basicTeamListModal"><i class="fa fa-minus"></i></button>
									</div>

								</div>



								<div class="form-group">

									<label class="control-label col-md-4">Form # : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="formname" id="formname" class="form-control" placeholder="Form Name" value="{{$bussiness->formname}}" required />

									</div>

								</div>



								<div class="form-group {{ $errors->has('filing_frequency') ? ' has-error' : '' }}">

									<label class="control-label col-md-4">Filing Frequency :</label>

									<div class="col-lg-5 col-md-8">

										<select type="text" class="form-control fsc-input" name="filling_frequency" id="filling_frequency">

											<option value="">---Select---</option>

											<option value="Annually" @if($bussiness->filling_frequency=='Annually') selected @endif>Annually</option>

											<option value="Monthly" @if($bussiness->filling_frequency=="Monthly") selected @endif>Monthly</option>

											<option value="Quaterly" @if($bussiness->filling_frequency=='Quaterly') selected @endif>Quaterly</option>

										</select>

										@if ($errors->has('filling_frequency'))

										<span class="help-block">

											<strong>{{ $errors->first('filling_frequency') }}</strong>

										</span>

										@endif

									</div>

								</div>



								<div class="form-group">

									<label class="control-label col-md-4">Due Date : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<?php

										$due_date = explode('-', $bussiness->due_date);

										$due_month = $due_date[0];

										$due_day = $due_date[1];

										?>

										<select name="duemonth" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;">

											<option value="">--Select--</option>

											<option value="Jan" @if($due_month=="Jan" ) selected @endif>Jan</option>

											<option value="Feb" @if($due_month=="Feb" ) selected @endif>Feb</option>

											<option value="Mar" @if($due_month=="Mar" ) selected @endif>Mar</option>

											<option value="Apr" @if($due_month=="Apr" ) selected @endif>Apr</option>

											<option value="May" @if($due_month=="May" ) selected @endif>May</option>

											<option value="Jun" @if($due_month=="Jun" ) selected @endif>Jun</option>

											<option value="Jul" @if($due_month=="Jul" ) selected @endif>Jul</option>

											<option value="Aug" @if($due_month=="Aug" ) selected @endif>Aug</option>

											<option value="Sep" @if($due_month=="Sep" ) selected @endif>Sep</option>

											<option value="Oct" @if($due_month=="Oct" ) selected @endif>Oct</option>

											<option value="Nov" @if($due_month=="Nov" ) selected @endif>Nov</option>

											<option value="Dec" @if($due_month=="Dec" ) selected @endif>Dec</option>

										</select>

										<select name="dueday" class="form-control fsc-input" style="width:45% !important;float:right">

											<option value="">--Select--</option>

											<?php

											for ($i = 1; $i <= 31; $i++) {

											?>

												<option value="{{$i}}" @if($due_day==$i) selected @endif>{{$i}}</option>

											<?php

											}

											?>

										</select>



									</div>

								</div>



								<div class="form-group">

									<label class="control-label col-md-4">Extension Due Date :</label>

									<div class="col-lg-5 col-md-8">

										<?php

										$extension_due_date = explode('-', $bussiness->extension_due_date);

										$extdue_month = $extension_due_date[0];

										$extdue_day = $extension_due_date[1];

										?>

										<select name="extduemonth" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;">

											<option value="">--Select--</option>

											<option value="Jan" @if($extdue_month=="Jan" ) selected @endif>Jan</option>

											<option value="Feb" @if($extdue_month=="Feb" ) selected @endif>Feb</option>

											<option value="Mar" @if($extdue_month=="Mar" ) selected @endif>Mar</option>

											<option value="Apr" @if($extdue_month=="Apr" ) selected @endif>Apr</option>

											<option value="May" @if($extdue_month=="May" ) selected @endif>May</option>

											<option value="Jun" @if($extdue_month=="Jun" ) selected @endif>Jun</option>

											<option value="Jul" @if($extdue_month=="Jul" ) selected @endif>Jul</option>

											<option value="Aug" @if($extdue_month=="Aug" ) selected @endif>Aug</option>

											<option value="Sep" @if($extdue_month=="Sep" ) selected @endif>Sep</option>

											<option value="Oct" @if($extdue_month=="Oct" ) selected @endif>Oct</option>

											<option value="Nov" @if($extdue_month=="Nov" ) selected @endif>Nov</option>

											<option value="Dec" @if($extdue_month=="Dec" ) selected @endif>Dec</option>

										</select>

										<select name="extdueday" class="form-control fsc-input" style="width:45% !important;float:right">

											<option value="">--Select--</option>

											<?php

											for ($i = 1; $i <= 31; $i++) {

											?>

												<option value="{{$i}}" @if($extdue_day==$i) selected @endif>{{$i}}</option>

											<?php

											}

											?>

										</select>



									</div>

								</div>

								<div class="form-group">

									<label class="control-label col-md-4">Extension Form # : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="extension_federal_formname" id="extension_federal_formname" class="form-control" placeholder="Extension Form No" <?php if (isset($bussiness->extension_federal_formname) && $bussiness->extension_federal_formname != '') { ?> value="{{$bussiness->extension_federal_formname}}" <? } else { ?>value="Form-4868" <? } ?> required />

									</div>

								</div>



								<div class="form-group">

									<label class="control-label col-md-4">Amendment Form # : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="amendment_federal_formname" id="amendment_federal_formname" class="form-control" placeholder="Amendment Form Name" value="{{$bussiness->amendment_federal_formname}}" required />

									</div>

								</div>



								<div class="form-group">

									<label class="control-label col-md-4">Authority Short Name :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="authority_level" id="authority_level" class="form-control" placeholder="Authority Level" value="{{$bussiness->authority_level}}" />

									</div>

								</div>

								<div class="form-group">

									<label class="control-label col-md-4">Authority Full Name :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="authority_name1" id="authority_name1" class="form-control" placeholder="Authority Name" value="{{$bussiness->authority_name1}}" />

									</div>

								</div>

								<div class="form-group">

									<label class="control-label col-md-4">Website : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="website" id="website" class="form-control" placeholder="Website" value="{{$bussiness->website}}" required />

									</div>

								</div>

								<div class="form-group">

									<label class="control-label col-md-4">Telephone # :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="telephone" id="telephone" class="form-control" placeholder="Telephone" value="{{$bussiness->telephone}}" />

									</div>

								</div>
								<div class="form-group">

									<label class="control-label col-md-4">Business Income Line :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="businessincomeline" id="businessincomeline" class="form-control" placeholder="business income line" value="{{$bussiness->businessincomeline}}" />

									</div>

								</div>
								<div class="form-group">

									<label class="control-label col-md-4">Total Tax Line :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="totaltaxline" id="totaltaxline" class="form-control" placeholder="Total Tax line" value="{{$bussiness->totaltaxline}}" />

									</div>

								</div>
								<div class="form-group">

									<label class="control-label col-md-4">Total Tax Payment Line :</label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="totaltaxtaymentline" id="totaltaxtaymentline" class="form-control" placeholder="Total Tax Payment line" value="{{$bussiness->totaltaxtaymentline}}" />

									</div>

								</div>



							</div>
							</div>
							@endif





							<div class="Branch federalbranch" id="federal" <?php if ($bussiness->typeofform == 'Payroll Tax') {
																			} else { ?> style="display:none;" <?php } ?>>

								<div class="col-md-3" style="text-align:left;">

									<h1 id="fed" style="text-align: center">Federal</h1>

								</div>

								<div class="col-md-6">

									<h1 style="font-size:18px;">Payroll Tax</h1>

								</div>

							</div>



							<div class="federal_tabs_main width100" id="federal_tabs_main" <?php if ($bussiness->typeofform == 'Payroll Tax') {
																							} else { ?> style="display:none" <?php } ?>>

								<div class="federal_tabs">

									<div class="federal_tab federal_name" style="width:10% !important;">

										<label>Short Name</label>

										<input type="text" class="form-control" id="payroll_name" name="payroll_name" placeholder="Name" value="{{$bussiness->payroll_name}}">

									</div>

									<div class="federal_tab federal_depart" style="width:35% !important;">

										<label>Department Name</label>

										<input type="text" class="form-control" id="payroll_department_name" name="payroll_department_name" placeholder="Department Name" value="{{$bussiness->payroll_department_name}}">

									</div>

									<div class="federal_tab federal_link">

										<label>Link</label>

										<input type="text" class="form-control" id="payroll_link" name="payroll_link" placeholder="Payroll Link" value="{{$bussiness->payroll_link}}">

									</div>

									<div class="federal_tab federal_tele">

										<label>Telephone #</label>

										<input type="text" class="form-control" id="payroll_telephone" name="payroll_telephone" placeholder="Telephone" value="{{$bussiness->payroll_telephone}}">

									</div>

								</div>

							</div>

							<?php if (isset($fills)) {

							?>



								<div class="filing_tabs_main" id="filing_tabs_main" <?php if ($bussiness->typeofform == 'Payroll Tax') {
																					} else { ?> style="display:none" <?php } ?>>

									<h3 class="comm_title_one">Filing Frequency</h3>

									<?php

									$x = 0;

									?>

									@foreach($fills as $fills)

									<?php $x++; ?>

									<div class="filing_tabs">

										<div class="filing_tab filing_freq" style="width:10% !important;">

											<label>Form #</label>

											<input type="hidden" name="fid[]" value="{{$fills->id}}">



											<select type="text" class="form-control-insu form_number row_<?php echo $x; ?>" id="filing_frequency_form_<?php echo $x; ?>" name="filing_frequency_form[]">

												<option>-Select-</option>

												<option value="940" @if($fills->filing_frequency_form =='940') selected @endif>940</option>

												<option value="941" @if($fills->filing_frequency_form =='941') selected @endif >941</option>

												<option value="944" @if($fills->filing_frequency_form =='944') selected @endif>944</option>

											</select>

										</div>



										<div class="filing_tab filing_name" style="width:35% !important;">

											<label>Form Name</label>

											<input type="text" class="form-control form_name row_<?php echo $x; ?>" id="filing_frequency_name_<?php echo $x; ?>" placeholder="Form Name" name="filing_frequency_name[]" value="{{$fills->filing_frequency_name}}" readonly>

										</div>



										<div class="filing_tab filing_freq">

											<label>Filing Frquency</label>

											<?php

											if ($fills->filing_frequency == 'Annually') {

											?>

												<input type="text" class="form-control-insu row_<?php echo $x; ?>" id="filing_frequency_<?php echo $x; ?>" name="filing_frequency[]" value="{{$fills->filing_frequency}}" readonly>

											<?php

											} else if ($fills->filing_frequency == 'Quaterly') {

											?>

												<input type="text" class="form-control-insu row_<?php echo $x; ?>" id="filing_frequency_<?php echo $x; ?>" name="filing_frequency[]" value="{{$fills->filing_frequency}}" readonly>

											<?php

											} else {

											?>

												<input type="text" class="form-control-insu row_<?php echo $x; ?>" id="filing_frequency_<?php echo $x; ?>" name="filing_frequency[]" readonly>

											<?php

											}

											?>



										</div>



										<div class="filing_tab filing_due_date" style="width:10% !important;">

											<label>Due Date</label>

											<input type="text" class="form-control row_<?php echo $x; ?>" placeholder="" id="filing_frequency_due_date_<?php echo $x; ?>" readonly name="filing_frequency_due_date[]" value="<?php echo date('M-d-Y', strtotime($fills->filing_frequency_due_date)) ?>">

										</div>

										<!-- format: "M-dd-YY", -->

										<script type="text/javascript">
											$(document).ready(function() {



												$('#filing_frequency_form_<?php echo $x; ?>').on('change', function() {

													if (this.value == '940')

													{

														$("#filing_frequency_name_<?php echo $x; ?>").val('Employers Annual Federal Un Employment (FUTA) tax return');

														$("#filing_frequency_<?php echo $x; ?>").val('Annually');

														$("#filing_frequency_due_date_<?php echo $x; ?>").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

													} else if (this.value == '941')

													{

														$("#filing_frequency_name_<?php echo $x; ?>").val('Employers Quarterly Federal tax return');

														$("#filing_frequency_<?php echo $x; ?>").val('Quaterly');

														$("#filing_frequency_due_date_<?php echo $x; ?>").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

														//$("#filing_frequency_due_date_<?php echo $x; ?>").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>'); 

													} else if (this.value == '944')

													{

														$("#filing_frequency_name_<?php echo $x; ?>").val('Employers Annual Federal tax return');

														$("#filing_frequency_<?php echo $x; ?>").val('Annually');

														$("#filing_frequency_due_date_<?php echo $x; ?>").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

													}

												});



											});
										</script>



										<?php

										if ($x == '1') {

										?>

											<div class="filing_add">

												<button type="button" id="add_row1" class="filing_addbtn btn-success">ADD</button>

											</div>

										<?php

										}

										?>

										<?php

										if ($x > 1) {

										?>

											<div class="payment_add">

												<a href="{{ route('taxfederal.taxfederaldelete',[$fills->id,$bussiness->id]) }}" class='btn_professional btn_professional_remove'>Remove</a>

											</div>

										<?php

										}

										?>

									</div>

									@endforeach

								</div>

							<?php

							}





							if (isset($pay)) {

							?>

								<div class="payment_tabs_main" <?php if ($bussiness->typeofform == 'Payroll Tax') {
																} else { ?> style="display:none" <?php } ?>>

									<h3 class="comm_title_two">Payment Frequency </h3>

									<?php

									$x = 0;

									?>

									@foreach($pay as $pay)

									<?php $x++; ?>

									<div class="payment_tabs">

										<div class="payment_tab payment_form" style="width:10% !important;">

											<label>Form #</label>

											<input type="hidden" name="pid[]" value="{{$pay->id}}">

											<select type="text" class="form-control-insu form_number pay_<?php echo $x; ?>" id="filing_frequency_form1_<?php echo $x; ?>" name="filing_frequency_form1[]">

												<option>-Select-</option>

												<option value="940" @if($pay->filing_frequency_form1 =='940') selected @endif>940</option>

												<option value="941" @if($pay->filing_frequency_form1 =='941') selected @endif >941</option>

												<option value="944" @if($pay->filing_frequency_form1 =='944') selected @endif>944</option>

											</select>



										</div>

										<div class="payment_tab payment_name" style="width:35% !important;">

											<label>Form Name</label>

											<input type="text" class="form-control form_name pay_<?php echo $x; ?>" id="filing_frequency_name1_<?php echo $x; ?>" placeholder="Form Name" name="filing_frequency_name1[]" value="{{$pay->filing_frequency_name1}}" readonly>



										</div>

										<div class="payment_tab payment_freq">

											<label>Payment Frquency</label>

											<input type="hidden" class="form-control-insu pay_<?php echo $x; ?>" id="filing_frequency1_<?php echo $x; ?>" name="filing_frequency1[]">



											<?php

											if ($pay->filing_frequency1 == 'Annually') {

											?>

												<input type="text" class="form-control-insu pay_<?php echo $x; ?>" id="filing_frequency1_<?php echo $x; ?>" name="filing_frequency1[]" value="{{$pay->filing_frequency1}}" readonly>

											<?php

											} else if ($pay->filing_frequency1 == 'Quaterly') {

											?>

												<input type="text" class="form-control-insu pay_<?php echo $x; ?>" id="filing_frequency1_<?php echo $x; ?>" name="filing_frequency1[]" value="{{$pay->filing_frequency1}}" readonly>

											<?php

											} else {

											?>

												<input type="text" class="form-control-insu pay_<?php echo $x; ?>" id="filing_frequency1_<?php echo $x; ?>" name="filing_frequency1[]" readonly>

											<?php

											}

											?>





										</div>

										<div class="payment_tab payment_due_date" style="width:10% !important;">

											<label>Due Date</label>

											<input type="text" class="form-control pay_<?php echo $x; ?>" placeholder="" id="filing_frequency_due_date1_<?php echo $x; ?>" name="filing_frequency_due_date1[]" value="<?php echo date('M-d-Y', strtotime($pay->filing_frequency_due_date1)) ?>" readonly>

										</div>

										<script type="text/javascript">
											$(document).ready(function() {



												$('#filing_frequency_form1_<?php echo $x; ?>').on('change', function() {

													if (this.value == '940')

													{

														$("#filing_frequency_name1_<?php echo $x; ?>").val('Employers Annual Federal Un Employment (FUTA) tax return');

														$("#filing_frequency1_1").val('Annually');

														$("#filing_frequency_due_date1_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

													} else if (this.value == '941')

													{

														$("#filing_frequency_name1_<?php echo $x; ?>").val('Employers Quarterly Federal tax return');

														$("#filing_frequency1_<?php echo $x; ?>").val('Quaterly');

														$("#filing_frequency_due_date1_<?php echo $x; ?>").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

														//$("#filing_frequency_due_date1_<?php echo $x; ?>").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>'); 

													} else if (this.value == '944')

													{

														$("#filing_frequency_name1_<?php echo $x; ?>").val('Employers Annual Federal tax return');

														$("#filing_frequency1_<?php echo $x; ?>").val('Annually');

														$("#filing_frequency_due_date1_<?php echo $x; ?>").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

													}

												});



											});
										</script>





										<?php

										if ($x == '1') {

										?>

											<div class="payment_add">

												<button type="button" id="add_row2" class="payment_addbtn btn-success">ADD</button>

											</div>

										<?php

										} ?>



										<?php

										if ($x > 1) {

										?>

											<div class="payment_add">

												<a href="{{ route('taxfederal.taxfederaldeletepay',$fills->id) }}" class='btn_professional btn_professional_remove'>Remove</a>

											</div>

										<?php

										} ?>

									</div>

									@endforeach



								</div>

							<?php

							}

							?>



							<style type="text/css">
								/*****federal_payment*****/

								.payrate_tabs_main {
									float: left;
									width: 100%;
									margin-bottom: 10px;
								}

								.payrate_tabs {
									float: left;
									width: 98%;
									margin: 0 1%;
									background: #fff9e2e3;
									border-bottom: 1px solid #ffd591;
									padding: 0 0 10px 0;
								}

								.payrate_tabs_other {
									float: left;
									width: 100%;
								}

								.payrate_tab {
									float: left;
									margin: 6px 0.5%;
								}

								.payrate_tab label {
									font-size: 14px;
									color: #444;
									font-weight: bold;
									margin: 0;
								}



								.payrate_form {
									width: 16%;
								}

								.payrate_name {
									width: 25%;
								}

								.payrate_freq {
									width: 16%;
								}

								.payrate_due_date {
									width: 16%;
								}



								.payrate_add {
									float: left;
									width: 10%;
									margin: 26px 0.5% 0 0.5%;
								}

								.payrate_remove {
									float: left;
									width: 10%;
									margin: 26px 0.5% 0 0.5%;
								}

								.payrate_formula {
									float: left;
									width: 10%;
									margin: 26px 0.5% 0 0.5%;
								}



								.payrate_total {
									text-align: right;
									width: 100%;
									font-weight: normal;
								}

								.comm_title_payrate {

									width: 98%;

									font-size: 18px;

									color: #000;

									padding: 6px 0;

									background: #ffe18efa;

									margin: 0 1%;

									text-align: center;

								}
							</style>

							<div class="payrate_tabs_main" <?php if ($bussiness->typeofform != 'Payroll Tax') { ?> style="display: none;" <? } ?>>

								<h3 class="comm_title_payrate">Payroll Tax Rate</h3>

								<div class="payrate_tabs">

									@if(session()->has('success'))

									<div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

									@endif

									@if(session()->has('error'))

									<div class="alert alert-danger alert-dismissable">{{session()->get('error')}}</div>

									@endif

									<ul class="nav nav-tabs nav-sub-tabs" id="myTab" style="

											background: #ffff !important;

											border: none !important;

											">



										<li class="active" style="margin-top:0px;width: 32% !important"><a href="#socialtab" data-toggle="tab" class="alery" aria-expanded="true">Social Sec. Tax</a></li>

										<li style="margin-top:0px ;width: 33% !important"><a href="#medicaretab" data-toggle="tab" class="alery">Medicare Tax</a></li>

										<li style="margin-top:0px ;width: 32% !important"><a href="#fedralittab" data-toggle="tab" class="alery">Federal IT withholding </a></li>



									</ul>



									<div class="tab-content">

										<div class="tab-pane fade  active in" id="socialtab" style="margin-top: 10px">

											<div class="Branch" style="    margin-left: 13% !important; margin-bottom: 9px !important">

												<h1 class="titleleft">Social Security Tax (FICA) </h1>



											</div>

											<?php $Securitydatacount = DB::table('social_sec_payroll_tax_rate')->where('payroll_id', '=', $bussiness->id)->where('pay_year', '=', date('Y'))->count(); ?>

											<?php if ($Securitydatacount == 0) { ?>

												<a href="javascript:void(0);" class="btn btn-primary " data-toggle="modal" data-target="#exampleModal" style="padding: 6px 12px !important; float: right; margin-right: 1% !important;margin-top: -4%;">Add</a>



											<? } ?>







											<div class="">

												<div class="col-md-12">

													<div class="table-responsive">

														<table class="table table-hover table-bordered" id="example">

															<thead>

																<tr>

																	<th width="10%">#</th>

																	<th width="20%">Year </th>

																	<th width="20%">Limit</th>

																	<th width="20%">Rate(%) </th>

																	<th width="20%">Effective date </th>

																	<th width="10%">Action </th>

																</tr>

															</thead>

															<tbody>





																<?php if (isset($social_sec_payroll_tax_rate)) {

																	$i = 1; ?>

																	<?php foreach ($social_sec_payroll_tax_rate as $ss_rate) { ?>

																		<tr>



																			<td style="text-align:center;"><?= $i ?></td>

																			<td style="text-align:center;"><?= $ss_rate->pay_year ?></td>

																			<td style="text-align:center;"><?= $ss_rate->pay_limit ?></td>

																			<td style="text-align:center;"><?= $ss_rate->pay_rate ?> %</td>

																			<td style="text-align:center;"><?= $ss_rate->effectivedate ?></td>





																			<td style="text-align:center;">

																				<a href="#show_bank1" data-id="{{$ss_rate->id}}" id="edit_social_sec_tax" role="button" class="edit_social_sec_tax"><i class="fa fa-edit"></i></a>

																				<a href="#bankModal_{{$ss_rate->id}}" id="remove_button_bankdetail" role="button" data-toggle="modal"><i class="fa fa-trash"></i></a>



																			</td>



																		</tr>





																		<div id="bankModal_{{$ss_rate->id}}" class="modal fade">

																			<div class="modal-dialog">

																				<div class="modal-content">

																					<div class="modal-header">

																						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

																						<h4 class="modal-title">Confirmation</h4>

																					</div>

																					<div class="modal-body">

																						<p>Do you want to delete this record ?</p>

																					</div>

																					<div class="modal-footer">

																						<a href="{{ route('social_security_delete',$ss_rate->id) }}" class="btn btn-danger">Delete</a>

																						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

																					</div>

																				</div>

																			</div>

																		</div>



																	<?

																		$i++;
																	} ?>

																<? } ?>





															</tbody>

														</table>

													</div>

												</div>

											</div>



										</div>



										<div class="tab-pane fade " id="medicaretab" style="margin-top: 10px !important">

											<div class="Branch" style="margin-left: 13% !important; margin-bottom: 9px !important">

												<h1 class="titleleft">Medicare Tax (FICA) </h1>

											</div>

											<?php $Medicaredatacount = DB::table('madicare_payroll_tax_rate')->where('payroll_id', '=', $bussiness->id)->where('pay_year', '=', date('Y'))->count(); ?>

											<?php if ($Medicaredatacount == 0) { ?>

												<a href="javascript:void(0);" class="btn btn-primary " data-toggle="modal" data-target="#MedicareModal" style="padding: 6px 12px !important; float: right; margin-right: 1% !important;margin-top: -4%;">Add</a>

											<? } ?>



											<!-- 	<div class="col-md-12 col-xl-12 col-sm-12 mb-1 text-right" style="margin-bottom: 10px;">

													

													<a class="btn btn-warning waves-effect waves-light" data-toggle="modal" data-target="#MedicareModal">

														<span class="btn-label"><i class="mdi mdi-plus"></i></span>Add Medicare Tax

													</a>

													

												</div> -->





											<div class="">

												<div class="col-md-12">

													<div class="table-responsive">

														<table class="table table-hover table-bordered" id="example">

															<thead>

																<tr>

																	<th width="10%">#</th>

																	<th width="20%">Year </th>

																	<th width="20%">Limit</th>

																	<th width="20%">Rate(%) </th>

																	<th width="20%">Effective date </th>

																	<th width="10%">Action </th>

																</tr>

															</thead>

															<tbody>





																<?php if (isset($madicare_payroll_tax_rate)) {

																	$i = 1; ?>

																	<?php foreach ($madicare_payroll_tax_rate as $mad_tax_rate) { ?>

																		<tr>



																			<td style="text-align:center;"><?= $i ?></td>

																			<td style="text-align:center;"><?= $mad_tax_rate->pay_year ?></td>

																			<td style="text-align:center;"><?php if ($mad_tax_rate->pay_limit != '') { ?><?= $mad_tax_rate->pay_limit ?><? } else { ?>No limit<? } ?> </td>

																			<td style="text-align:center;"><?= $mad_tax_rate->pay_rate ?> %</td>

																			<td style="text-align:center;"><?= $mad_tax_rate->effectivedate ?> </td>





																			<td style="text-align:center;">

																				<a href="#show_bank1" data-id="{{$mad_tax_rate->id}}" id="edit_madicare_tax" role="button" class="edit_madicare_tax"><i class="fa fa-edit"></i></a>

																				<a href="#madicaredeleteModal_{{$mad_tax_rate->id}}" id="remove_button_bankdetail" role="button" data-toggle="modal"><i class="fa fa-trash"></i></a>



																			</td>



																		</tr>





																		<div id="madicaredeleteModal_{{$mad_tax_rate->id}}" class="modal fade">

																			<div class="modal-dialog">

																				<div class="modal-content">

																					<div class="modal-header">

																						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

																						<h4 class="modal-title">Confirmation</h4>

																					</div>

																					<div class="modal-body">

																						<p>Do you want to delete this record ?</p>

																					</div>

																					<div class="modal-footer">

																						<a href="{{ route('madicare_tax_delete',$mad_tax_rate->id) }}" class="btn btn-danger">Delete</a>

																						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

																					</div>

																				</div>

																			</div>

																		</div>



																	<?

																		$i++;
																	} ?>

																<? } ?>





															</tbody>

														</table>

													</div>

												</div>

											</div>

										</div>



										<div class="tab-pane fade " id="fedralittab" style="margin-top: 10px">

											<div class="Branch" style="margin-bottom: 9px !important; margin-left: 9% !important">

												<h1 class="titleleft">Federal IT withholding </h1>

											</div>





										</div>

									</div>







								</div>

							</div>
							<div class="modal-footer">
								<div class="col-xs-12">
									<div class="btn-box">
										<ul>
											<li><input class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" type="submit" name="submit" value="Save"></li>
											<li><a class="btn_new_cancel"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;" href="{{url('employee/taxfederal')}}">Cancel</a></li>
										</ul>
									</div>
								</div>
							</div>
							<!-- <div class="card-footer">
								<div class="col-lg-5 col-md-8 col-md-offset-3">

									<div class="btn-box">
										<ul>
											<li><input class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" type="submit" name="submit" value="Save"></li>
											<li><a class="btn_new_cancel"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;" href="{{url('employee/taxfederal')}}">Cancel</a></li>
										</ul>
									</div>				
								</div>				
						
							</div> -->

						</form>

					</div>

				</div>

			</div>

		</div>

	</section>



	<!--Social Security Tax (FICA) Start -->

	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

		<div class="modal-dialog" role="document">

			<div class="modal-content">

				<div class="modal-header">

					<h5 class="modal-title" id="exampleModalLabel">Social Security Tax (FICA)</h5>



				</div>

				<div class="modal-body">

					<form method="post" class="form-horizontal" id="bankdetail_form" enctype="multipart/form-data" action="{{ route('add_social_security_tax',$bussiness->id)}}" name="social_security_form">

						{{csrf_field()}} {{method_field('POST')}}



						<div class="col-md-12">

							<input type="hidden" id="security_tax_id" name="security_tax_id">

							<label class="control-label">Year <span class="star-required"> </span></label>



							<input type="text" class="form-control" readonly="" name="pay_year" id="pay_year" required="required" value="<?= date('Y') ?>">

						</div>

						<div class="col-md-12">

							<label class="control-label">Limit <span class="star-required"> </span></label>

							<input type="text" class="form-control" name="pay_limit" id="pay_limit" required="required" data-type='currency'>

						</div>

						<div class="col-md-12 full_991">

							<label class="control-label">Rate (%)</label>

							<input type="text" class="form-control " name="pay_rate" id="pay_rate" required="required" min="1" max="3">

						</div>

						<div class="col-md-12 full_991">

							<label class="control-label">Effective date </label>

							<input type="text" class="form-control opendate" name="effectivedate" id="seffectivedate" required="">

						</div>



						<div class="col-md-12"> <br></div>

						<div class="col-md-12 text-center">



							<input type="submit" value="Save" class="btn btn-primary " style="margin-right: 10px;">

							<button type="button" class="btn btn-secondary  " data-dismiss="modal">Close</button>

						</div>

					</form>

				</div>

				<div class="modal-footer">



				</div>

			</div>

		</div>

	</div>

	<!-- Social Security Tax (FICA)  End-->



	<!-- Medicare Tax (FICA)  End-->

	<div class="modal fade" id="MedicareModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

		<div class="modal-dialog" role="document">

			<div class="modal-content">

				<div class="modal-header">

					<h5 class="modal-title" id="exampleModalLabel">Medicare Tax (FICA)</h5>



				</div>

				<div class="modal-body">

					<form method="post" class="form-horizontal" id="madicaretax_form" enctype="multipart/form-data" action="{{ route('add_madicare_tax',$bussiness->id)}}" name="social_security_form">

						{{csrf_field()}} {{method_field('POST')}}



						<div class="col-md-12">

							<input type="hidden" id="madicare_tax_id" name="madicare_tax_id">

							<label class="control-label">Year <span class="star-required"> </span></label>



							<input type="text" class="form-control" readonly="" name="madicare_year" id="madicare_year" required="required" value="<?= date('Y') ?>">

						</div>

						<div class="col-md-12">

							<label class="control-label">Limit <span class="star-required"></span></label>

							<input type="text" class="form-control" name="madicare_limit" id="madicare_limit" data-type='currency'>

						</div>

						<div class="col-md-12 full_991">

							<label class="control-label">Rate (%)</label>

							<input type="text" class="form-control " name="madicare_rate" id="madicare_rate" required="required" min="1" max="3">

						</div>

						<div class="col-md-12 full_991">

							<label class="control-label">Effective date </label>

							<input type="text" class="form-control opendate" name="effectivedate" id="madicare_effectivedate" required="">

						</div>



						<div class="col-md-12"> <br></div>

						<div class="col-md-12 text-center">



							<input type="submit" value="Save" class="btn btn-primary " style="margin-right: 10px;">

							<button type="button" class="btn btn-secondary  " data-dismiss="modal">Close</button>

						</div>

					</form>

				</div>

				<div class="modal-footer">



				</div>

			</div>

		</div>

	</div>



	<!-- Medicare Tax (FICA)  End-->

	<!--</div>-->







	<script type="text/javascript">
		$(document).ready(function() {

			$('#filing_frequency_form_1').on('change', function() {

				if (this.value == '940')

				{

					$("#filing_frequency_name_1").val('Employers Annual Federal Un Employment (FUTA) tax return');

					$("#filing_frequency_1").val('Annually');

					$("#filing_frequency_due_date1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');



				} else if (this.value == '941')

				{

					$("#filing_frequency_name_1").val('Employers Quarterly Federal tax return');

					$("#filing_frequency_1").val('Quaterly');

					$("#filing_frequency_due_date_1").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

					//$("#filing_frequency_due_date_1").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>');   

				} else if (this.value == '944')

				{

					$("#filing_frequency_name_1").val('Employers Annual Federal tax return');

					$("#filing_frequency_1").val('Annually');

					$("#filing_frequency_due_date_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

				}

			});



			$('#filing_frequency_form1_1').on('change', function() {

				if (this.value == '940')

				{

					$("#filing_frequency_name1_1").val('Employers Annual Federal Un Employment (FUTA) tax return');

					$("#filing_frequency1_1").val('Annually');

					$("#filing_frequency_due_date1_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

				} else if (this.value == '941')

				{

					$("#filing_frequency_name1_1").val('Employers Quarterly Federal tax return');

					$("#filing_frequency1_1").val('Quaterly');

					$("#filing_frequency_due_date1_1").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

					//$("#filing_frequency_due_date1_1").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>'); 

				} else if (this.value == '944')

				{

					$("#filing_frequency_name1_1").val('Employers Annual Federal tax return');

					$("#filing_frequency1_1").val('Annually');

					$("#filing_frequency_due_date1_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

				}

			});





		});





		$(document).ready(function() {



			var k = 0 + <?php echo $fillsCount; ?>;

			var maxField = 10; //Input fields increment limitation

			var addButton = $('.add_button'); //Add button selector

			var wrapper = $('.filing_tabs_main'); //Input field wrapper

			$('#add_row1').click(function() { //Once add button is clicked

				k++;



				var fieldHTML = '<div class="filing_tabs"><div class="filing_tab filing_freq" style="width:10% !important;"><label>Form #</label><select type="text" class="form-control-insu form_number row_' + k + '" id="filing_frequency_form_' + k + '" name="filing_frequency_form[]"><option>-Select-</option><option value="940">940</option><option value="941">941</option><option value="944">944</option></select></div><div class="filing_tab filing_name" style="width:35% !important;"><label>Form Name</label><input type="text" class="form-control form_name row_' + k + '" id="filing_frequency_name_' + k + '" placeholder="Form Name" name="filing_frequency_name[]" readonly></div><div class="filing_tab filing_freq"><label>Filing Frquency</label><input type="text" class="form-control-insu row_' + k + '" id="filing_frequency_' + k + '" name="filing_frequency[]" readonly></div><div class="filing_tab filing_due_date" style="width:10% !important;"><label>Due Date</label><input type="text" class="form-control row_' + k + '" placeholder="Jan-1-2010" id="filing_frequency_due_date_' + k + '" name="filing_frequency_due_date[]" readonly></div><div class="professional_btn"><a href="javascript:void(0);" id="remove_button_pro" class="btn_professional btn_professional_remove">Remove</a></div>';

				$(wrapper).append(fieldHTML);

				$('#filing_frequency_due_date_' + k).datepicker({

					autoclose: true,

					format: "M-dd-yyyy",

				});



				$('.row_' + k).change(function()

					{

						var thiss = this.value;

						if (thiss == '940')

						{

							$("#filing_frequency_name_" + k).val('Employers Annual Federal Un Employment (FUTA) tax return');

							$("#filing_frequency_" + k).val('Annually');

							$("#filing_frequency_due_date_" + k).val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');



						} else if (thiss == '941')

						{

							$("#filing_frequency_name_" + k).val('Employers Quarterly Federal tax return');

							$("#filing_frequency_" + k).val('Quaterly');

							$("#filing_frequency_due_date_" + k).val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

							//$("#filing_frequency_due_date_"+k).val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>'); 

						} else if (thiss == '944')

						{

							$("#filing_frequency_name_" + k).val('Employers Annual Federal tax return');

							$("#filing_frequency_" + k).val('Annually');

							$("#filing_frequency_due_date_" + k).val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

						}

					});



			});

			$(wrapper).on('click', '#remove_button_pro', function(e) { //Once remove button is clicked

				e.preventDefault();

				$(this).parent().parent('.filing_tabs').remove(); //Remove field html

				x--; //Decrement field counter

				k--;

			});





		});
	</script>





	<script type="text/javascript">
		$(document).ready(function() {



			var j = 0 + <?php echo $payCount; ?>;

			var maxField = 10; //Input fields increment limitation

			var addButton = $('.add_button'); //Add button selector

			var wrapper = $('.payment_tabs_main'); //Input field wrapper

			$('#add_row2').click(function() { //Once add button is clicked

				j++;

				var fieldHTML = '<div class="payment_tabs"><div class="payment_tab payment_form" style="width:10% !important;"><label>Form #</label><select type="text" class="form-control-insu form_number pay_' + j + '" id="filing_frequency_form1_' + j + '" name="filing_frequency_form1[]" readonly><option>-Select-</option><option value="940">940</option><option value="941">941</option><option value="944">944</option></select></div><div class="payment_tab payment_name" style="width:35% !important;"><label>Form Name</label><input type="text" class="form-control form_name pay_' + j + '" id="filing_frequency_name1_' + j + '" placeholder="Form Name" name="filing_frequency_name1[]" readonly></div><div class="payment_tab payment_freq"><label>Payment Frquency</label><input type="text" class="form-control-insu pay_' + j + '" id="filing_frequency1_' + j + '" name="filing_frequency1[]" readonly></div><div class="payment_tab payment_due_date" style="width:10% !important;"><label>Due Date</label><input type="text" class="form-control pay_' + j + '" placeholder="Mar-1-2020" id="filing_frequency_due_date1_' + j + '" name="filing_frequency_due_date1[]" readonly></div><div class="payment_add"><a href="javascript:void(0);" id="remove_button_pro1" class="btn_professional btn_professional_remove">Remove</a></div></div>';

				$(wrapper).append(fieldHTML);

				$('#filing_frequency_due_date1_' + j).datepicker({

					autoclose: true,

					format: "M-dd-yyyy",

				});

				$('.pay_' + j).change(function()

					{

						var thiss = this.value;

						if (thiss == '940')

						{

							$("#filing_frequency_name1_" + j).val('Employers Annual Federal Un Employment (FUTA) tax return');

							$("#filing_frequency1_" + j).val('Annually');

							$("#filing_frequency_due_date1_" + j).val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

						} else if (thiss == '941')

						{

							$("#filing_frequency_name1_" + j).val('Employers Quarterly Federal tax return');

							$("#filing_frequency1_" + j).val('Quaterly');

							$("#filing_frequency_due_date1_" + j).val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

							//$("#filing_frequency_due_date1_"+j).val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>'); 

						} else if (thiss == '944')

						{

							$("#filing_frequency_name1_" + j).val('Employers Annual Federal tax return');

							$("#filing_frequency1_" + j).val('Annually');

							$("#filing_frequency_due_date1_" + j).val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

						}

					});

			});

			$(wrapper).on('click', '#remove_button_pro1', function(e) { //Once remove button is clicked

				e.preventDefault();

				$(this).parent().parent('.payment_tabs').remove(); //Remove field html

				x--; //Decrement field counter

				j--;

			});

		});
	</script>

	<script>
		$(document).ready(function() {

			$('#typeofform').change(function() {

				var selectedText = $('#typeofform').val();

				if (selectedText == 'Payroll Tax')

				{

					$('#filing_tabs_main').show();

					$('#federal').show();

					$('#payroll').show();

					$('#federal_tabs_main').show();

					$('.payment_tabs_main').show();

					$('#hh').hide();

				} else

				{



					$('#filing_tabs_main').hide();

					$('#federal').hide();

					$('#payroll').hide();

					$('#federal_tabs_main').hide();

					$('.payment_tabs_main').hide();
					$('#hh').show();

				}

			});

		});









		$(document).ready(function() {

			$('.payroll').click(function() {

				var va = $(this).val();

				$('#fed').html(va);

			});



		});
	</script>



	<script type="text/javascript">
		$(function() {

			$("#filing_frequency_form_1").change(function()

				{

					var selectedText = $('#filing_frequency_1').val();

					// alert(selectedText);

					if (selectedText == 'Annually')

					{

						$("#filing_frequency_due_date_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

					} else if (selectedText == 'Quaterly')

					{

						if (selectedText > '<?php echo date('M-d-Y'); ?>')

						{

							$("#filing_frequency_due_date_1").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');

						} else

						{

							$("#filing_frequency_due_date_1").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>');

						}

					}

				});

		});







		$(function() {

			$("#filing_frequency_form1_1").change(function()

				{

					var selectedText = $('#filing_frequency1_1').val();

					//alert(selectedText);

					if (selectedText == 'Annually')

					{

						$("#filing_frequency_due_date1_1").val('<?php echo "Jan" . '-' . date("t") . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

					} else if (selectedText == 'Quaterly')

					{

						if (selectedText > '<?php echo date('M-d-Y'); ?>')

						{

							$("#filing_frequency_due_date1_1").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "30" . '-' . date("Y"); ?>');



						} else

						{

							$("#filing_frequency_due_date1_1").val('<?php echo date("M", strtotime("3 month", strtotime(date("M")))) . '-' . date("t") . '-' . date("Y"); ?>');

						}

					}

				});

		});
	</script>



	<script type="text/javascript">
		$("#duedate").datepicker({

			todayBtn: 1,

			autoclose: true,

			format: "M-dd-yyyy",

		}).on('changeDate', function(selected) {

			var minDate = new Date(selected.date.valueOf());

			$('#extdate').datepicker('setStartDate', minDate);

			// $('#extdate').datepicker('setDate', minDate); // <--THIS IS THE LINE ADDED

		});



		$("#extdate").datepicker({

				autoclose: true,

				format: "M-dd-yyyy"

			})

			.on('changeDate', function(selected) {

				var maxDate = new Date(selected.date.valueOf());

				$('#duedate').datepicker('setEndDate', maxDate);

			});

		$("#payroll_telephone").mask("(999) 999-9999");

		$("#telephone").mask("(999) 999-9999");
	</script>

	<!-- Modal -->

	<div id="myModals" class="modal fade" role="dialog">

		<div class="modal-dialog" style="max-width:600px;">
 


			<!-- Modal content-->

			<div class="modal-content">

				<div class="modal-header">

					<h4 class="modal-title">Add Type of Entity</h4>
					<button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

				</div>

				<div class="modal-body" style="display: inline-table;">

					<form action="" method="post" id="ajax2">

						{{csrf_field()}}

						<div class="form-group">

							<label class="control-label col-md-3" style="padding-left: 0;">Type of Entity :</label>

							<div class="col-md-6">

								<div class="">

									<input type="text" name="newopt" id="newopt" class="form-control" placeholder="Type of Entity">

								</div>

							</div>

							<div class="col-md-3 pr-0">

								<div class="">

									<input type="button" id="addopt" class="btn btn-primary" value="Add Type of Entity">

								</div>

							</div>

						</div>

					</form>

					<div class="form-group">

						<label class="control-label col-md-3"></label>



					</div>

				</div>

				<div class="modal-footer">

					<button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: auto;">Close</button>

				</div>

			</div>



		</div>

	</div>

	<!---edit entity--->

	<div class="modal fade" id="basicTeamListModal" tabindex="-1" role="dialog"

                    aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document" >
            <div class="modal-content">
            <div class="modal-header" style="">

            <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;">Type of Entity<button
                    type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </h3>
        </div>
      @php
        $Aggrement = DB::table('typeofentity')->get();
      @endphp

  <div class="modal-body" style="width:100%">
    <div class="curency curency_ref" id="div">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered" id="sampleTable3categroy">
                    <thead>
                        <tr>
                            <th>Type of Entity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($Aggrement as $Aggrements)
                            <tr>
                                <td>
                                    <div id="cur_{{ $Aggrements->id }}" class="col-md-12" style="border:1px solid;background:#e1fffc;">
                                        <div class="col-md-12" style="margin-top: 7px; margin-bottom:5px;">
                                            <a class="" id="cur_{{ $Aggrements->id }}" style="color:#000;">{{ $Aggrements->typeentity }}</a>
                                            <div class="editdelete pull-right" style="display: flex;">
                                            <a class="edit btn-action btn-edit  removeButton" style="color: #000;" data-aggrement-id="{{ $Aggrements->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        
                                            <a class="delete22" data-id="{{$Aggrements->id}}"> 
                                              <span><i class="fa fa-trash button_white_color" style="border: 1px solid #da0206 !important;font-size: 22px !important;text-align: center;padding-top: 2px;"></i></span>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
									<form action="{{ route('empentity-type') }}" method="post" class="edit-form" id="editForm_{{ $Aggrements->id }}" style="display: none;">
										{{ csrf_field() }}
										<input type="hidden" name="fromToId" value="{{ $Aggrements->id }}">
										<div class="input-container">
											<ul style="display: flex;list-style: none;gap: 10px;padding-top: 10px;align-items: center;">
												<li>
													<input type="text" class="form-control" name="firstlastName" id="editForm_value_{{ $Aggrements->id }}" value="{{ $Aggrements->typeentity }}" placeholder="Edit something...">
												</li>
												<li>
													<input class="btn_new_save" type="submit" name="submit" value="Save" style="margin-bottom:0; margin-top:5px;">
												</li>
											</ul>
										</div>
									</form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div style="text-align:center;">
            <button type="button" style="margin-top:10px;border:1px solid; background-color:#cb191d; color:white;" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
    </div>
</div>
</div>
</div>
</div>

<script>
    $(document).ready(function () {
    $(document).on('click', '.delete22', function (e) {
        e.preventDefault();
        var entityId = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empentity.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'entity_id': entityId
                },
                
                success: function (data) {
                    if (data.status === 'success') {

                        alert('Record deleted successfully!');
                        $('#cur_' + entityId).remove(); // Remove the list item from the DOM
                    } else {
                        console.error('Error deleting record');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        }
    });
});
</script>

<script>
$(document).ready(function() {
    // Show the edit form when the edit button is clicked
    $(document).on('click', '.removeButton', function(e) {
        e.preventDefault();

        var target = $(this);
        var dataId = target.data('aggrement-id');
        var editForm = $('#editForm_' + dataId);

        // Hide all edit forms first
        $('.edit-form').hide();

        // Show the selected form
        editForm.show();
    });
});
</script>

	<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

	<script>
		/* $(document).on('click', '.feddelete1', function()

			{

				var id = $(this).attr('id');

				if (confirm("Are you sure you want to Delete this data?"))

				{

					$.ajax(

						{

							url: "{{route('removetypeofentity.removetypeofentity134')}}",

							mehtod: "get",

							data:

							{

								id: id

							},

							success: function(data)

							{

								alert(data);

								$('#ser_' + id).remove();

								//$("#typeofservice").load(" #typeofservice > *");

							}

						})

				} else

				{

					return false;

				}

			}); */

			$(document).on('click', '.feddelete1', function() {
    var id = $(this).attr('id');

    if (confirm("Are you sure you want to delete this data?")) {
        $.ajax({
            url: "{{ route('removetypeofentity.removetypeofentity134') }}",
            method: "GET", // Corrected method name
            data: {
                id: id
            },
            success: function(response) {
                if (response.status === 'success') {
                    alert('Data deleted successfully.');
                    $('#ser_' + id).remove(); // Remove the list item after successful deletion
                } else {
                    alert('Data deleted successfully.');
                }
				location.reload();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                alert('Something went wrong. Please try again.');
            }
        });
    } else {
        return false;
    }
});


		$(".opendate").datepicker({

			todayBtn: 1,

			autoclose: true,

			format: "mm/dd/yyyy",

		})

		$(document).ready(function()

			{

				$('#pay_rate').blur(function() {

					var payrate = $('#pay_rate').val();



					var payrate = parseFloat(payrate).toFixed(2);



					$('#pay_rate').val(payrate);

				});



				$('#madicare_rate').blur(function() {

					var madicare_rate = $('#madicare_rate').val();



					var madicare_rate = parseFloat(madicare_rate).toFixed(2);



					$('#madicare_rate').val(madicare_rate);

				});

				$("#social_security_form").validate(

					{

						rules: {

							pay_rate: {

								required: true,

								range: [0, 100]

							},

							pay_year: "required",

							pay_limit: "required"



						},

						messages: {

							pay_rate: "Please Enter Rate",

							pay_year: "Please Enter Year",

							pay_limit: "Please Enter Limit",

						}

						,

						submitHandler: function(form) {

							form.submit();

						}

					});



			});



		$(document).ready(function()

			{

				var dateInput = $('input[name="filing_frequency_due_date"]');

				var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';

				dateInput.datepicker({

					format: 'M-d-Y',

					container: container,

					todayHighlight: true,

					autoclose: true,

					startDate: false,

				});

				$('#filing_frequency_due_date_1').datepicker({

					autoclose: true,

					format: "M-dd-yyyy",

				});

			});





		$(document).ready(function()

			{

				var dateInput = $('input[name="filing_frequency_due_date1"]');

				var container = $('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : 'body';

				dateInput.datepicker({

					format: 'M-d-Y',

					container: container,

					todayHighlight: true,

					autoclose: true,

					startDate: false,

				});

				$('#filing_frequency_due_date1_1').datepicker({

					autoclose: true,

					format: "M-dd-yyyy",

				});

			});





		function truncateDate(date) {

			return new Date(date.getFullYear(), date.getMonth(), date.getDate());

		}









		$.ajaxSetup({

			headers: {

				'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

			}

		});



		$(function() {

			$('#addopt').click(function() { //alert();

				var newopt = $('#newopt').val();

				if (newopt == '') {

					alert('Please enter something!');

					return;

				}



				//check if the option value is already in the select box

				$('#purpose1 option').each(function(index) {

					if ($(this).val() == newopt) {

						alert('Duplicate option, Please enter new!');

					}

				})

				$.ajax({

					type: "post",

					url: "{!!route('typeof.typeofentity')!!}",

					dataType: "json",

					data: {
						_token: $('meta[name="csrf-token"]').attr('content'),
						newopt: newopt
					},

					success: function(data) {

						alert('Successfully Add');

						$('#authority_name').append('<option value=' + newopt + '>' + newopt + '</option>');

						$("#div").load(" #div > *");

						$("#newopt").val('');

						location.reload();

					},

					error: function(data) {

						alert("Error")

					}

				});



				$('#myModals').modal('hide');

			});

		});



		$('.edit_social_sec_tax').on('click', function() {

			var id = $(this).attr('data-id');



			$.ajax({

				url: "{{route('getsocial_security_tax')}}",

				mehtod: "get",

				data: {
					id: id
				},

				success: function(data) {

					var json = JSON.stringify(data);

					var parsed = JSON.parse(json);

					console.log(parsed.id);

					$('#security_tax_id').val(parsed.id);

					$('#pay_year').val(parsed.pay_year);

					$('#pay_limit').val(parsed.pay_limit);

					$('#pay_rate').val(parsed.pay_rate);

					$('#seffectivedate').val(parsed.effectivedate);

					$('#exampleModal').modal('show');

				}

			})

		});



		$('.edit_madicare_tax').on('click', function() {

			var id = $(this).attr('data-id');



			$.ajax({

				url: "{{route('getmadicare_tax')}}",

				mehtod: "get",

				data: {
					id: id
				},

				success: function(data) {

					var json = JSON.stringify(data);

					var parsed = JSON.parse(json);

					console.log(parsed.id);

					$('#madicare_tax_id').val(parsed.id);

					$('#madicare_year').val(parsed.pay_year);

					$('#madicare_limit').val(parsed.pay_limit);

					$('#madicare_rate').val(parsed.pay_rate);

					$('#madicare_effectivedate').val(parsed.effectivedate);

					$('#MedicareModal').modal('show');

				}

			})

		});
	</script>

	<script type="text/javascript">
		$(document).ready(function() {

			$("input[data-type='currency']").on({

				keyup: function() {

					formatCurrency($(this));

				},

				blur: function() {

					formatCurrency($(this), "blur");

				}

			});





			function formatNumber(n)

			{

				// format number 1000000 to 1,234,567

				return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")

			}





			function formatCurrency(input, blur) {

				// appends $ to value, validates decimal side

				// and puts cursor back in right position.



				// get input value

				var input_val = input.val();



				// don't validate empty input

				if (input_val === "") {
					return;
				}



				// original length

				var original_len = input_val.length;



				// initial caret position 

				var caret_pos = input.prop("selectionStart");



				// check for decimal

				if (input_val.indexOf(".") >= 0) {



					// get position of first decimal

					// this prevents multiple decimals from

					// being entered

					var decimal_pos = input_val.indexOf(".");



					// split number by decimal point

					var left_side = input_val.substring(0, decimal_pos);

					var right_side = input_val.substring(decimal_pos);



					// add commas to left side of number

					left_side = formatNumber(left_side);



					// validate right side

					right_side = formatNumber(right_side);



					// On blur make sure 2 numbers after decimal

					if (blur === "blur") {

						right_side += "00";

					}



					// Limit decimal to only 2 digits

					right_side = right_side.substring(0, 2);



					// join number by .

					input_val = left_side + "." + right_side;



				} else {

					// no decimal entered

					// add commas to number

					// remove all non-digits

					input_val = formatNumber(input_val);

					input_val = input_val;



					// final formatting

					if (blur === "blur") {

						input_val += ".00";

					}

				}



				// send updated string to input

				input.val(input_val);



				// put caret back in the right position

				var updated_len = input_val.length;

				caret_pos = updated_len - original_len + caret_pos;

				input[0].setSelectionRange(caret_pos, caret_pos);

			}

		});





		$("input[data-type='currency']").on({

			keyup: function() {

				formatCurrency($(this));

			},

			blur: function() {

				formatCurrency($(this), "blur");

			}

		});





		function formatNumber(n)

		{

			// format number 1000000 to 1,234,567

			return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")

		}





		function formatCurrency(input, blur) {

			// appends $ to value, validates decimal side

			// and puts cursor back in right position.



			// get input value

			var input_val = input.val();



			// don't validate empty input

			if (input_val === "") {
				return;
			}



			// original length

			var original_len = input_val.length;



			// initial caret position 

			var caret_pos = input.prop("selectionStart");



			// check for decimal

			if (input_val.indexOf(".") >= 0) {



				// get position of first decimal

				// this prevents multiple decimals from

				// being entered

				var decimal_pos = input_val.indexOf(".");



				// split number by decimal point

				var left_side = input_val.substring(0, decimal_pos);

				var right_side = input_val.substring(decimal_pos);



				// add commas to left side of number

				left_side = formatNumber(left_side);



				// validate right side

				right_side = formatNumber(right_side);



				// On blur make sure 2 numbers after decimal

				if (blur === "blur") {

					right_side += "00";

				}



				// Limit decimal to only 2 digits

				right_side = right_side.substring(0, 2);



				// join number by .

				input_val = left_side + "." + right_side;



			} else {

				// no decimal entered

				// add commas to number

				// remove all non-digits

				input_val = formatNumber(input_val);

				input_val = input_val;



				// final formatting

				if (blur === "blur") {

					input_val += ".00";

				}

			}



			// send updated string to input

			input.val(input_val);



			// put caret back in the right position

			var updated_len = input_val.length;

			caret_pos = updated_len - original_len + caret_pos;

			input[0].setSelectionRange(caret_pos, caret_pos);

		}
	</script>

	@endsection()