@extends('employee.employeelayouts.app')
@section('main-content')

<style>

.professional_btn {width: 10%;}

</style>

<div class="content-wrapper">

	<!-- Content Header (Page header) -->

	<section class="page-title content-header">

		<h1>State Tax Authorities / Form</h1>

	</section>

	<!-- Main content -->

	<section class="content">

		<div class="row">

			<div class="col-md-12">

				<div class="box box-success">



					<div class="box-header">



						<div class="box-tools pull-right">



						</div>

					</div>

					<div class="col-md-12">

							<form method="post" action="{{route('taxfederal.updatestatetax',$bussiness->id)}}" class="form-horizontal" enctype="multipart/form-data">



							{{csrf_field()}}

							<input type="hidden" name="federalid" value="{{$id}}">

							<div class="form-group">

								<label class="control-label col-md-4">Type of Tax :</label>

								<div class="col-md-4">

									<input type="text" class="form-control" name="typeofform" value="{{$federal->typeofform}}" readonly>

								</div>

							</div>



							<div id="hh">

								<div class="form-group {{ $errors->has('authority_name') ? ' has-error' : '' }}">

									<label class="control-label col-md-4">Type of Entity :</label>

									<div class="col-md-4">

										<input type="text" class="form-control" name="authority_name" value="{{$federal->authority_name}}" readonly>

									</div>



								</div>

								<div class="form-group">

									<label class="control-label col-md-4">State : </label>

									<div class="col-md-4">

										<select name="statename" type="text" id="statename" class="form-control p-l-10" required />                                                            

										<option value="">Select</option>

										@foreach($datastate as $datastate)

										<?php

										$readonly_css = '';

										if (in_array($datastate->state, $added_states_array)) {

											$readonly_css = 'disabled';

										}

										?>

										<option value="{{$datastate->state}}" <?php echo $readonly_css; ?> @if($bussiness->statename == $datastate->state) selected @endif>{{$datastate->state}}</option>

										@endforeach

									</select>

									@if ($errors->has('statename'))

									<span class="help-block">

										<strong>{{ $errors->first('statename') }}</strong>

									</span>

									@endif

								</div>

							</div>



								<div class="form-group {{ $errors->has('filing_frequency') ? ' has-error' : '' }}">

								<label class="control-label col-md-4">Filing Frequency :</label>

								<div class="col-md-4">

									<select type="text" class="form-control fsc-input" name="filling_frequency" id="filling_frequency">

										<!-- <option value="">---Select---</option> -->

										<option value="Annually" @if($bussiness->filling_frequency == 'Annually') selected @endif>Annually</option>

										<option value="Monthly" @if($bussiness->filling_frequency == 'Monthly') selected @endif>Monthly</option>

										<option value="Quaterly" @if($bussiness->filling_frequency == 'Quaterly') selected @endif>Quaterly</option>

									</select>

									@if ($errors->has('filling_frequency'))

									<span class="help-block">

										<strong>{{ $errors->first('filling_frequency') }}</strong>

									</span>

									@endif

								</div>

							</div>



							<div class="form-group">

								<label class="control-label col-md-4">State Form # : </label>

								<div class="col-md-4">

									<input type="text" value="{{$bussiness->formname}}" name="formname" id="formname" class="form-control" placeholder="State Form No" required />

								</div>

							</div>



						



								<div class="form-group">

									<label class="control-label col-md-4">Origional Due Date : </label>

									<div class="col-md-4">

										<?php

										$due_date = explode('-', $bussiness->due_date);

										$due_month = $due_date[0];

										$due_day = $due_date[1];

										?>

<select name="due_state_month" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;">

	<option value="">--Select--</option>

	<option value="Jan" @if($due_month == "Jan") selected @endif>Jan</option>

	<option value="Feb" @if($due_month == "Feb") selected @endif>Feb</option>

	<option value="Mar" @if($due_month == "Mar") selected @endif>Mar</option>

	<option value="Apr" @if($due_month == "Apr") selected @endif>Apr</option>

	<option value="May" @if($due_month == "May") selected @endif>May</option>

	<option value="Jun" @if($due_month == "Jun") selected @endif>Jun</option>

	<option value="Jul" @if($due_month == "Jul") selected @endif>Jul</option>

	<option value="Aug" @if($due_month == "Aug") selected @endif>Aug</option>

	<option value="Sep" @if($due_month == "Sep") selected @endif>Sep</option>

	<option value="Oct" @if($due_month == "Oct") selected @endif>Oct</option>

	<option value="Nov" @if($due_month == "Nov") selected @endif>Nov</option>

	<option value="Dec" @if($due_month == "Dec") selected @endif>Dec</option>

</select>

										<select name="due_state_day" class="form-control fsc-input" style="width:45% !important;float:right">

											<option value="">--Select--</option>

											<?php

											for($i=1;$i<=31;$i++)

											{

												?>

												<option value="{{$i}}" @if($due_day == $i) selected @endif>{{$i}}</option>

												<?php

											}

											?>

										</select>

										<!-- <input type="text" name="duedate" id="duedate" class="form-control" placeholder="Due Date" value="{{$bussiness->due_date}}" required  /> -->

									</div>

								</div>



								<div class="form-group">

								<label class="control-label col-md-4">Extension Form # : </label>

								<div class="col-md-4">

									<input type="text"<?php if(isset($bussiness->extensionformname) && $bussiness->extensionformname!=''){?> value="{{$bussiness->extensionformname}}" <?}else{?> value="Form-4868" <?}?> name="extensionformname" id="extensionformname" class="form-control" placeholder="Extension Form No" required />

								</div>

							</div>



								<div class="form-group">

									<label class="control-label col-md-4">Extension Due Date  :</label>

									<div class="col-md-4">

										<?php

										$extension_due_date = explode('-', $bussiness->extension_due_date);

										$extdue_month = $extension_due_date[0];

										$extdue_day = $extension_due_date[1];

										?>

<select name="extdue_state_month" class="form-control fsc-input" style="width:45% !important;display: inline;margin-right: 20px;">

	<option value="">--Select--</option>

	<option value="Jan" @if($extdue_month == "Jan") selected @endif>Jan</option>

	<option value="Feb" @if($extdue_month == "Feb") selected @endif>Feb</option>

	<option value="Mar" @if($extdue_month == "Mar") selected @endif>Mar</option>

	<option value="Apr" @if($extdue_month == "Apr") selected @endif>Apr</option>

	<option value="May" @if($extdue_month == "May") selected @endif>May</option>

	<option value="Jun" @if($extdue_month == "Jun") selected @endif>Jun</option>

	<option value="Jul" @if($extdue_month == "Jul") selected @endif>Jul</option>

	<option value="Aug" @if($extdue_month == "Aug") selected @endif>Aug</option>

	<option value="Sep" @if($extdue_month == "Sep") selected @endif>Sep</option>

	<option value="Oct" @if($extdue_month == "Oct") selected @endif>Oct</option>

	<option value="Nov" @if($extdue_month == "Nov") selected @endif>Nov</option>

	<option value="Dec" @if($extdue_month == "Dec") selected @endif>Dec</option>

</select>

										<select name="extdue_state_day" class="form-control fsc-input" style="width:45% !important;float:right">

											<option value="">--Select--</option>

											<?php

											for($i=1;$i<=31;$i++)

											{

												?>

												<option value="{{$i}}" @if($extdue_day == $i) selected @endif>{{$i}}</option>

												<?php

											}

											?>

										</select>

									

									</div>

								</div>



							

							<div class="form-group">

									<label class="control-label col-md-4">Amendment Form # : </label>

									<div class="col-md-4">

										<input type="text" name="amendment_state_formname" id="amendment_state_formname" class="form-control" placeholder="Amendment Form Name" value="{{$bussiness->amendment_state_formname}}" required/>

									</div>

								</div>



							<div class="form-group">

								<label class="control-label col-md-4">Authority Short Name :</label>

								<div class="col-md-4">

									<input type="text" name="authority_level" id="authority_level" class="form-control" value="{{$bussiness->authority_level}}" placeholder="Authority Level" />

								</div>

							</div>

							<div class="form-group">

								<label class="control-label col-md-4">Authority Full Name :</label>

								<div class="col-md-4">

									<input type="text" name="authority_name1" id="authority_name1" class="form-control" value="{{$bussiness->authority_name1}}" placeholder="Authority Name" />

								</div>

							</div>

							<div class="form-group">

								<label class="control-label col-md-4">Website : </label>

								<div class="col-md-4">

									<input type="text" name="website" id="website" class="form-control" placeholder="Website" value="{{$bussiness->website}}"  required />

								</div>

							</div>

							<div class="form-group">

								<label class="control-label col-md-4">Telephone # :</label>

								<div class="col-md-4">

									<input type="text" name="telephone" value="{{$bussiness->telephone}}" id="telephone" class="form-control" placeholder="Telephone" />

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

										<label>Form No #</label>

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

									<!-- <div class="card-footer">
										<div class="button-box">
											<ul>
												<li>
													<input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">
												</li>
												<li>
													<a class="btn_new_cancel" href="{{route('taxfederal.managestatetax',$stateid)}}">Cancel</a>
												</li>
											</ul>
										</div>

									</div> -->

									<div class="modal-footer">
										<div class="col-xs-12">
											<div class="btn-box">
												<ul>
													<li><input class="btn_new_save btn-primary1" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;" type="submit" name="submit" value="Save"></li>
													<li><a class="btn_new_cancel" style="" href="{{route('taxfederal.managestatetax',$stateid)}}" style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
												</ul>
											</div>
										</div>
									</div>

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

					},

					messages:{

						typeofform: {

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

	    format: "M-dd-yyyy",

	}).on('changeDate', function (selected) {

	    var minDate = new Date(selected.date.valueOf());

	    $('#extdate').datepicker('setStartDate', minDate);

	    // $('#extdate').datepicker('setDate', minDate); // <--THIS IS THE LINE ADDED

	});



	$("#extdate").datepicker({

		autoclose: true,

		format: "M-dd-yyyy"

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

	<div class="modal-dialog">



		<!-- Modal content-->

		<div class="modal-content">

			<div class="modal-header">

				<button type="button" class="close" data-dismiss="modal">&times;</button>

				<h4 class="modal-title">Add Type of Entity</h4>

			</div>

			<div class="modal-body" style="display: inline-table;">

				<form action="" method="post" id="ajax2">

					{{csrf_field()}}

					<div class="form-group">

						<label class="control-label col-md-4">Type of Entity :</label>

						<div class="col-md-6">

							<div class="">

								<input type="text" name="newopt" id="newopt" class="form-control" placeholder="Type of Entity">

							</div>

						</div>

						<div class="col-md-2">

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

				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

			</div>

		</div>



	</div>

</div>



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

                   	data: $('#ajax2').serialize(),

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

                   

                   $('#myModal').modal('hide');

               });

            });



        </script>

        @endsection()



