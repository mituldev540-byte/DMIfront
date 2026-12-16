@extends('employee.employeelayouts.app')

@section('main-content')
 @php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<style>
	.modal-footer {
		text-align: center;
	}
	.pr-0{
		padding-right:0px;
	}
	.pl-0{
		padding-left:0px;
	}
	.btn {
		margin-right: 0px;
	}
    .professional_btn {width: 10%;}
	.error {color:red;float: left;}
	
	.pl-0{padding-left: 0;}
	.plus-btn{text-align: right;}

	@media (max-width:991px) {
		.error {padding-left: 15px !important; margin-top: 5px;}
		/* .plus-btn > .btn {margin-top: 5px;} */
	}

	@media (max-width:550px) {
		.col-xs-6, .col-xs-2, .col-xs-11, .col-xs-1 {width: 100%;}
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
                <h3 style="margin:0;">Federal Tax Authorities / Form 123</h3>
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


               <form method="post" action="{{route('taxfederal.store')}}" id="form_valid" class="form-horizontal" enctype="multipart/form-data">

                  {{csrf_field()}}

                  <div class="form-group">

                     <label class="control-label col-md-4">Type of Tax : <span class="star-required"> </span></label>

                     <div class="col-lg-5 col-md-7">

                                <select type="text" class="form-control fsc-input" name="typeofform" id="typeofform" required>

                                    <option value="">---Select---</option>

                                    <option value="Income Tax">Income Tax</option>

                                    <option value="Payroll Tax">Payroll Tax</option>

                                </select>

                     </div>
					 <div class="col-lg-1 purchase_estimate_date-asterisktax error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                  <div id="hh">

                 <div class="form-group {{ $errors->has('authority_name') ? ' has-error' : '' }}">

                     <label class="control-label col-md-4">Type of Entity : <span class="star-required"> </span></label>

                     <div class="col-lg-4 col-md-6 col-xs-11">

                        <select type="text" class="form-control fsc-input" name="authority_name" id="authority_name" placeholder="Enter Your Company Name" required >

                                    <option value="">---Select---</option>

                                    @foreach($entity as $entity1)

                                    <option value="{{$entity1->typeentity}}">{{$entity1->typeentity}}</option>

                                    @endforeach

                                 </select>

                        @if ($errors->has('authority_name'))

                        <span class="help-block">

                        <strong>{{ $errors->first('authority_name') }}</strong>

                        </span>

                        @endif

                     </div>
                     <div class="col-lg-1 col-md-1 col-xs-1 pl-0 plus-btn" style="display: flex;gap: 6px;"><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModals" ><i class="fa fa-plus"></i></button>
					 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#basicTeamListModal"><i class="fa fa-minus"></i></button>
					</div>
                     <div class="col-lg-1 col-md-1 col-xs-1 purchase_estimate_date-asteriskentity error" style="color:red;padding: 0px;padding-left: 14px;"> <i class="fa fa-asterisk "></i> </div>

                  </div>

                        <div class="form-group {{ $errors->has('formname') ? ' has-error' : '' }}">

							<label class="control-label col-md-4">Form # : <span class="star-required"> </span></label>

							<div class="col-lg-5 col-md-7">

								<input type="text" name="formname" id="formname" class="form-control" placeholder="Form Name" required />

							</div>
							@if ($errors->has('formname'))

                        <span class="help-block">

                        <strong>{{ $errors->first('formname') }}</strong>

                        </span>

                        @endif
							<div class="col-lg-1 purchase_estimate_date-asteriskfname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

						</div>

						 <div class="form-group {{ $errors->has('filing_frequency') ? ' has-error' : '' }}">

                            <label class="control-label col-md-4">Filing Frequency :</label>

                            <div class="col-lg-5 col-md-8">

                                <select type="text" class="form-control fsc-input" name="filling_frequency" id="filling_frequency">

                                   	<option value="Annually" >Annually</option>

			                    	<option value="Monthly" >Monthly</option>

			                    	<option value="Quaterly" >Quaterly</option>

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

								<select name="duemonth" id="duemonth" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;" onchange="checkasterisk('duemonth');">

											<option value="">--Select--</option>

											<option value="Jan">Jan</option>

											<option value="Feb">Feb</option>

											<option value="Mar">Mar</option>

											<option value="Apr">Apr</option>

											<option value="May">May</option>

											<option value="Jun">Jun</option>

											<option value="Jul">Jul</option>

											<option value="Aug">Aug</option>

											<option value="Sep">Sep</option>

											<option value="Oct">Oct</option>

											<option value="Nov">Nov</option>

											<option value="Dec">Dec</option>

										</select>

										<select name="dueday" id="dueday" class="form-control fsc-input" style="width:45% !important;float:right" onchange="checkasterisk('dueday');">

											<option value="">--Select--</option>

											<?php

											for($i=1;$i<=31;$i++)

											{

												?>

												<option value="{{$i}}">{{$i}}</option>

												<?php

											}

											?>

										</select>

								<!-- <input type="text" name="duedate" id="duedate" class="form-control" placeholder="Due Date" required /> -->

							</div>
							<!-- <div class="col-lg-1 purchase_estimate_date-asteriskdate error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

						</div>

						<div class="form-group">

							<label class="control-label col-md-4">Extension Due Date  :</label>

							<div class="col-lg-5 col-md-8">

								<select name="extduemonth" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;">

											<option value="">--Select--</option>

											<option value="Jan">Jan</option>

											<option value="Feb">Feb</option>

											<option value="Mar">Mar</option>

											<option value="Apr">Apr</option>

											<option value="May">May</option>

											<option value="Jun">Jun</option>

											<option value="Jul">Jul</option>

											<option value="Aug">Aug</option>

											<option value="Sep">Sep</option>

											<option value="Oct">Oct</option>

											<option value="Nov">Nov</option>

											<option value="Dec">Dec</option>

										</select>

										<select name="extdueday" class="form-control fsc-input" style="width:45% !important;float:right">

											<option value="">--Select--</option>

											<?php

											for($i=1;$i<=31;$i++)

											{

												?>

												<option value="{{$i}}">{{$i}}</option>

												<?php

											}

											?>

										</select>

								<!-- <input type="text" name="extdate" id="extdate" class="form-control" placeholder="Extension Due Date" /> -->

							</div>

						</div>

						<div class="form-group">

									<label class="control-label col-md-4">Extension Form # : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-8">

										<input type="text" name="extension_federal_formname" id="extension_federal_formname" class="form-control" placeholder="Extension Form No" value="Form-4868" required/>

									</div>
									<!-- <div class="col-lg-1 purchase_estimate_date-asterisk error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->

								</div>

						<div class="form-group">

									<label class="control-label col-md-4">Amendment Form # : <span class="star-required"> </span></label>

									<div class="col-lg-5 col-md-7">

										<input type="text" name="amendment_federal_formname" id="amendment_federal_formname" class="form-control" placeholder="Amendment Form Name" value="" required/>

									</div>
									<div class="col-lg-1 purchase_estimate_date-asteriskafname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

								</div>

                  	<div class="form-group">

							<label class="control-label col-md-4">Authority Short Name :</label>

							<div class="col-lg-5 col-md-8">

								<input type="text" name="authority_level" id="authority_level" class="form-control" placeholder="Authority Level" />

							</div>

						</div>

                  	<div class="form-group">

							<label class="control-label col-md-4">Authority Full Name :</label>

							<div class="col-lg-5 col-md-8">

								<input type="text" name="authority_name1" id="authority_name1" class="form-control" placeholder="Authority Name" />

							</div>

						</div>

							<div class="form-group">

							<label class="control-label col-md-4">Website : <span class="star-required"> </span></label>

							<div class="col-lg-5 col-md-7">

								<input type="text" name="website" id="website" class="form-control" placeholder="Website" required />

							</div>
							<div class="col-lg-1 purchase_estimate_date-asteriskweb error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

						</div>

							<div class="form-group">

							<label class="control-label col-md-4">Telephone # :</label>

							<div class="col-lg-5 col-md-8">

								<input type="text" name="telephone" id="telephone" class="form-control" placeholder="Telephone" />

							</div>

						</div>

						</div>

	                    <div class="Branch" id="federal" style="display:none">

							<div class="col-md-3" style="text-align:left;">

								<h1 id="fed">Federal</h1>

							</div>

							<div class="col-md-6">

								<h1 style="font-size:20px;">Payroll Tax</h1>

							</div>

						</div>

						<div class="federal_tabs_main" id="federal_tabs_main"  style="display:none">

							<div class="federal_tabs">

								<div class="federal_tab federal_name" style="width:10% !important;">

									<label>Short Name</label>

									<input type="text" class="form-control" id="payroll_name" name="payroll_name" placeholder="Name">

								</div>

								<div class="federal_tab federal_depart" style="width:35% !important;">

									<label>Department Name</label>

									<input type="text" class="form-control" id="payroll_department_name" name="payroll_department_name" placeholder="Department Name">

								</div>

								<div class="federal_tab federal_link">

									<label>Link</label>

									<input type="text" class="form-control" id="payroll_link" name="payroll_link" placeholder="Payroll Link">

								</div>

								<div class="federal_tab federal_tele">

									<label>Telephone #</label>

									<input type="text" class="form-control" id="payroll_telephone" name="payroll_telephone" placeholder="Telephone">

								</div>

							</div>

						</div>

						<div class="filing_tabs_main" id="filing_tabs_main"  style="display:none">

							<h3 class="comm_title_one">Filing Frequency</h3>

							<div class="filing_tabs">

								<div class="filing_tab filing_freq" style="width:10% !important;">

									<label>Form #</label>

            							<select type="text" class="form-control-insu form_number row_1" id="filing_frequency_form_1" name="filing_frequency_form[]">

            							    <option>-Select-</option>

            					            <option value="940">940</option>

            				            	<option value="941">941</option>

            					            <option value="944">944</option>

            					        </select>

								</div>

								<div class="filing_tab filing_name" style="width:35% !important;">

									<label>Form Name</label>

									<input type="text" class="form-control form_name row_1" id="filing_frequency_name_1" placeholder="Form Name" name="filing_frequency_name[]" readonly>

								</div>

								<div class="filing_tab filing_freq">

									<label>Filing Frquency</label>

									<input type="text" class="form-control-insu row_1" id="filing_frequency_1" name="filing_frequency[]" readonly>

								</div>

								<div class="filing_tab filing_due_date" style="width:10% !important;">

									<label>Due Date</label>

									<input type="text" class="form-control row_1" placeholder="Mar-1-2020" id="filing_frequency_due_date_1" name="filing_frequency_due_date[]" readonly>

								</div>

								<div class="filing_add">

									<button type="button" id="add_row1" class="filing_addbtn btn-success">ADD</button>

								</div>

							</div>

						</div>

						<div class="payment_tabs_main" style="display:none">

							<h3 class="comm_title_two">Payment Frequency</h3>

							<div class="payment_tabs">

								<div class="payment_tab payment_form" style="width:10% !important;">

									<label>Form #</label>

            							<select type="text" class="form-control-insu form_number pay_1" id="filing_frequency_form1_1" name="filing_frequency_form1[]">

            							    <option>-Select-</option>

            					            <option value="940">940</option>

            				            	<option value="941">941</option>

            					            <option value="944">944</option>

            					        </select>

								</div>

								<div class="payment_tab payment_name" style="width:35% !important;">

									<label>Form Name</label>

									<input type="text" class="form-control form_name pay_1" id="filing_frequency_name1_1" placeholder="Form Name" name="filing_frequency_name1[]" readonly>

								</div>

								<div class="payment_tab payment_freq">

									<label>Payment Frquency</label>

									    <input type="text" class="form-control-insu pay_1" name="filing_frequency1[]" id="filing_frequency1_1" readonly>

								</div>

								<div class="payment_tab payment_due_date" style="width:10% !important;">

									<label>Due Date</label>

									<input type="text" class="form-control pay_1" placeholder="Mar-1-2020" id="filing_frequency_due_date1_1" name="filing_frequency_due_date1[]" readonly>

								</div>

								<div class="payment_add">

									<button type="button" id="add_row2" class="payment_addbtn btn-success">ADD</button>

								</div>

							</div>

						</div>

					</div>
					<div class="modal-footer">
						<div class="col-xs-12">
							<div class="btn-box">
								<ul>
									<li><input class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" type="submit" name="submit" value="Save"></li>
									<li><a class="btn_new_cancel" style="" href="{{url('employee/taxfederal')}}"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
								</ul>
							</div>
						</div>
					</div>
                    <!-- <div class="card-footer">
						<div class="col-md-offset-3 col-lg-5 col-md-8">
							<div class="btn-box">
								<ul>
									<li><input class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" type="submit" name="submit" value="Save"></li>
									<li><a class="btn_new_cancel" style="" href="{{url('employee/taxfederal')}}"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a> </li>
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

</div>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

<script type="text/javascript">

    $(document).ready(function()

    {

		$("#form_valid").validate(

		{

				rules:{

						typeofform: {

							required: true,

								}

								formname: {

						required: true,

							}

							authority_name: {

						required: true,

							}

							amendment_federal_formname: {

						required: true,

							}

							website: {

							required: true,

								}

					},

				messages:{

				typeofform: {

						required: "Please select type of tax",

						}
						formname: {

						required: "Please select type of tax",

						}
						authority_name: {

						required: "Please select type of tax",

						}
						amendment_federal_formname: {

						required: "Please select type of tax",

						}
						website: {

						required: "Please select type of tax",

						}
						
				}

		});

   });	

$(document).ready(function(){

    $('#filing_frequency_form_1').on('change', function() {

      if(this.value == '940')

      {

        $("#filing_frequency_name_1").val('Employers Annual Federal Un Employment (FUTA) tax return');

        $("#filing_frequency_1").val('Annually');

        //$("#filing_frequency_due_date_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

      }

      else if(this.value == '941')

      {

        $("#filing_frequency_name_1").val('Employers Quarterly Federal tax return');

	    $("#filing_frequency_1").val('Quaterly');

	   //$("#filing_frequency_due_date_1").val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

      }

      else if(this.value == '944')

      {

        $("#filing_frequency_name_1").val('Employers Annual Federal tax return');

		$("#filing_frequency_1").val('Annually');

		//$("#filing_frequency_due_date_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

      }

    });

    $('#filing_frequency_form1_1').on('change', function() {

      if(this.value == '940')

      {

        $("#filing_frequency_name1_1").val('Employers Annual Federal Un Employment (FUTA) tax return');

        $("#filing_frequency1_1").val('Annually');

        //$("#filing_frequency_due_date1_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

      }

      else if(this.value == '941')

      {

        $("#filing_frequency_name1_1").val('Employers Quarterly Federal tax return');

	    $("#filing_frequency1_1").val('Quaterly');

	    //$("#filing_frequency_due_date1_1").val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

      }

      else if(this.value == '944')

      {

        $("#filing_frequency_name1_1").val('Employers Annual Federal tax return');

		$("#filing_frequency1_1").val('Annually');

	//	$("#filing_frequency_due_date1_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

      }

    });

});

$(document).ready(function(){

    var k=1;

	var maxField = 10; //Input fields increment limitation

	var addButton = $('.add_button'); //Add button selector

	var wrapper = $('.filing_tabs_main'); //Input field wrapper

	$('#add_row1').click(function(){ //Once add button is clicked

	k++;

	var fieldHTML = '<div class="filing_tabs"><div class="filing_tab filing_freq" style="width:10% !important;"><label>Form #</label><select type="text" class="form-control-insu form_number row_'+k+'" id="filing_frequency_form_'+k+'" name="filing_frequency_form[]"><option>-Select-</option><option value="940">940</option><option value="941">941</option><option value="944">944</option></select></div><div class="filing_tab filing_name" style="width:35% !important;"><label>Form Name</label><input type="text" class="form-control form_name row_'+k+'" id="filing_frequency_name_'+k+'" placeholder="Form Name" name="filing_frequency_name[]" readonly></div><div class="filing_tab filing_freq"><label>Filing Frquency</label><input type="text" class="form-control-insu row_'+k+'" id="filing_frequency_'+k+'" name="filing_frequency[]" readonly></div><div class="filing_tab filing_due_date" style="width:10% !important;"><label>Due Date</label><input type="text" class="form-control row_'+k+'" placeholder="Jan-1-2010" id="filing_frequency_due_date_'+k+'" name="filing_frequency_due_date[]" readonly></div><div class="professional_btn"><a href="javascript:void(0);" id="remove_button_pro" class="btn_professional btn_professional_remove">Remove</a></div>';

	        $(wrapper).append(fieldHTML);

	        $('.row_'+k).change(function()

	        {

                var thiss=this.value;

                if(thiss == '940')

                {

                    $("#filing_frequency_name_"+k).val('Employers Annual Federal Un Employment (FUTA) tax return');

                    $("#filing_frequency_"+k).val('Annually');

                    $("#filing_frequency_due_date_"+k).val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

                }

                else if(thiss == '941')

                {

                    $("#filing_frequency_name_"+k).val('Employers Quarterly Federal tax return');

            	    $("#filing_frequency_"+k).val('Quaterly');

                    $("#filing_frequency_due_date_"+k).val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

                }

                else if(thiss == '944')

                {

                    $("#filing_frequency_name_"+k).val('Employers Annual Federal tax return');

            		$("#filing_frequency_"+k).val('Annually');

            		$("#filing_frequency_due_date_"+k).val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

                }

            });

	});

	$(wrapper).on('click', '#remove_button_pro', function(e){ //Once remove button is clicked

		e.preventDefault();

		$(this).parent().parent('.filing_tabs').remove(); //Remove field html

		x--; //Decrement field counter

		k--;

	});

});

</script>

<script type="text/javascript">

$(document).ready(function(){

	var j=1;

	var maxField = 10; //Input fields increment limitation

	var addButton = $('.add_button'); //Add button selector

	var wrapper = $('.payment_tabs_main'); //Input field wrapper

	$('#add_row2').click(function(){ //Once add button is clicked

	j++;

	var fieldHTML = '<div class="payment_tabs"><div class="payment_tab payment_form" style="width:10% !important;"><label>Form #</label><select type="text" class="form-control-insu form_number pay_'+j+'" id="filing_frequency_form1_'+j+'" name="filing_frequency_form1[]" readonly><option>-Select-</option><option value="940">940</option><option value="941">941</option><option value="944">944</option></select></div><div class="payment_tab payment_name" style="width:35% !important;"><label>Form Name</label><input type="text" class="form-control form_name pay_'+j+'" id="filing_frequency_name1_'+j+'" placeholder="Form Name" name="filing_frequency_name1[]" readonly></div><div class="payment_tab payment_freq"><label>Payment Frquency</label><input type="text" class="form-control-insu pay_'+j+'" id="filing_frequency1_'+j+'" name="filing_frequency1[]" readonly></div><div class="payment_tab payment_due_date" style="width:10% !important;"><label>Due Date</label><input type="text" class="form-control pay_'+j+'" placeholder="Mar-1-2020" id="filing_frequency_due_date1_'+j+'" name="filing_frequency_due_date1[]" readonly></div><div class="payment_add"><a href="javascript:void(0);" id="remove_button_pro1" class="btn_professional btn_professional_remove">Remove</a></div></div>';

	        $(wrapper).append(fieldHTML);

            $('.pay_'+j).change(function()

	        {

                var thiss=this.value;

                if(thiss == '940')

                {

                    $("#filing_frequency_name1_"+j).val('Employers Annual Federal Un Employment (FUTA) tax return');

                    $("#filing_frequency1_"+j).val('Annually');

                    $("#filing_frequency_due_date1_"+j).val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

                }

                else if(thiss == '941')

                {

                    $("#filing_frequency_name1_"+j).val('Employers Quarterly Federal tax return');

            	    $("#filing_frequency1_"+j).val('Quaterly');

            	    $("#filing_frequency_due_date1_"+j).val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

                }

                else if(thiss == '944')

                {

                    $("#filing_frequency_name1_"+j).val('Employers Annual Federal tax return');

            		$("#filing_frequency1_"+j).val('Annually');

            	    $("#filing_frequency_due_date1_"+j).val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

                }

            });

	});

	$(wrapper).on('click', '#remove_button_pro1', function(e){ //Once remove button is clicked

		e.preventDefault();

		$(this).parent().parent('.payment_tabs').remove(); //Remove field html

		x--; //Decrement field counter

		j--;

	});

});

</script>

<script>

   $(document).ready(function(){

        $('#typeofform').change(function (){

            var selectedText =  $('#typeofform').val();

            if(selectedText=='Payroll Tax')

            {

                $('#filing_tabs_main').show();

                $('#federal').show();

                $('#payroll').show();

                $('#federal_tabs_main').show();

                $('.payment_tabs_main').show();  

                $('#hh').hide();

            }

            else 

            {

                $('#filing_tabs_main').hide();

                $('#federal').hide();

                $('#payroll').hide();

                $('#federal_tabs_main').hide();

                $('.payment_tabs_main').hide();  $('#hh').show();     

            }

        })

    })

    $(document).ready(function () {

       $('.payroll').click(function () {

     var va= $(this).val();

    $('#fed').html(va);

       });

   });

</script>

<script type="text/javascript">

   $(function () {

        $("#filing_frequency_form1_1").change(function ()

        {

            var selectedText =  $('#filing_frequency1_1').val();

            //alert(selectedText);

            if(selectedText =='Annually')

            {

                $("#filing_frequency_due_date1_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

            }

            else if(selectedText =='Quaterly')

            {

                if(selectedText > '<?php echo date('M-d-Y');?>') 

                {

                    $("#filing_frequency_due_date1_1").val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

                }

                else

                { 

                    $("#filing_frequency_due_date1_1").val('<?php echo date("M",strtotime("3 month",strtotime(date("M")))).'-'.date("t").'-'.date("Y");?>'); 

                }

           }

       });

   });

</script>

<script type="text/javascript">

$(document).ready(function () {

    });

</script>

<script type="text/javascript">

   $(function () {

        $("#filing_frequency_form_1").change(function ()

        {

            var selectedText =  $('#filing_frequency_1').val();

           // alert(selectedText);

            if(selectedText =='Annually')

            {

                $("#filing_frequency_due_date_1").val('<?php echo "Jan".'-'.date("t").'-'.date("Y",strtotime("1 year",strtotime(date("Y"))));?>');

            }

            else if(selectedText =='Quaterly')

            {

                if(selectedText > '<?php echo date('M-d-Y');?>') 

                {

                    $("#filing_frequency_due_date_1").val('<?php echo date("M",strtotime("1 month",strtotime(date("M")))).'-'."30".'-'.date("Y");?>');

                }

                else

                { 

                    $("#filing_frequency_due_date_1").val('<?php echo date("M",strtotime("3 month",strtotime(date("M")))).'-'.date("t").'-'.date("Y");?>'); 

                }

           }

       });

   });

   	$("#duedate").datepicker({

	    todayBtn:  1,

	    autoclose: true,

	    format: "M-dd",

	}).on('changeDate', function (selected) {

	    var minDate = new Date(selected.date.valueOf());

	    $('#extdate').datepicker('setStartDate', minDate);

	    // $('#extdate').datepicker('setDate', minDate); // <--THIS IS THE LINE ADDED

	});

	$("#extdate").datepicker({

		autoclose: true,

		format: "M-dd"

	})

	    .on('changeDate', function (selected) {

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

            <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

        <h4 class="modal-title">Add Type of Entity</h4>

        </div>

        <div class="modal-body" style="display: inline-table;">

            <form action="" method="post" id="ajax2">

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

                <label class="control-label col-md-4"></label>

            </div>

        </div>

        <div class="modal-footer">

            <button type="button" class="btn btn_new_cancel" data-dismiss="modal" style="margin: auto;">Close</button>

        </div>

    </div>

    </div>

</div>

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

<script>

          $.ajaxSetup({

                  headers: {

                      'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

                  }

              });

          $(function () {

                $('#addopt').click(function () { //alert();

                	var newopt = $('#newopt').val();

                	if (newopt == '') {

                		alert('Please enter something!');

                		return;

                	}

                   //check if the option value is already in the select box

                   $('#purpose1 option').each(function (index) {

                   	if ($(this).val() == newopt) {

                   		alert('Duplicate option, Please enter new!');

                   	}

                   })

                   $.ajax({

                   	type: "post",

                   	url: "{!!route('typeof.typeofentity')!!}",

                   	dataType: "json",

                  data: {_token : $('meta[name="csrf-token"]').attr('content'), 

				  	newopt:newopt

				  },

                   	success: function(data){

                   		alert('Successfully Add');

                   		$('#authority_name').append('<option value=' + newopt + '>' + newopt + '</option>');

                   		$("#div").load(" #div > *");

                   		$("#newopt").val('');

                   	},

                   	error: function(data){

                   		alert("Error")

                   	}

                   });

                   $('#myModals').modal('hide');

               });

            });

</script>
<script>
		$('#typeofform').change(function(e) {
		$('.purchase_estimate_date-asterisktax').hide();
	});
		$('#authority_name').change(function(e) {
		$('.purchase_estimate_date-asteriskentity').hide();
	});
	    $('#formname').keyup(function(e) {
		$('.purchase_estimate_date-asteriskfname').hide();
	});
	$('#amendment_federal_formname').keyup(function(e) {
		$('.purchase_estimate_date-asteriskafname').hide();
	});
	$('#website').keyup(function(e) {
		$('.purchase_estimate_date-asteriskweb').hide();
	});
	function checkasterisk(value){

       if(value=="duemonth" || value=="dueday") {
           month= $('#duemonth').val();
		   day= $('#dueday').val();
            
            if(month.length>0 && day.length>0){
             $('.purchase_estimate_date-asteriskdate').hide();
            }else{
             $('.purchase_estimate_date-asteriskdate').show();
         } 

     }
	}
	
</script>
@endsection()

