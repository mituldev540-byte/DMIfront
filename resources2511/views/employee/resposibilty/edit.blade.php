@extends('employee.employeelayouts.app')

@section('main-content')



<!-- MAIN -->

<style>
   .pad {padding: 0px !important;  }

   @media (max-width:991px) {
      .form-horizontal .control-label {padding-left: 15px;}
   }

</style>

<div class="main">

   <!-- MAIN CONTENT -->

   <section class="content-header">

      <h1> </h1>

   </section>



<section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('employee/employeeprofile')}}?tab=11"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Responsibility</h3>
      </div>
   </div>
</section>

   <div class="main-content">

      <div class="container-fluid">

         <div class="panel">

            <div class="panel-body">

               <div class="panel-body-form">



			   <div class="panel with-nav-tabs panel-primary p-10 mb-0">



								<form method="post" action="{{route('resposibilty.update',$homecontent->id)}}" class="form-horizontal" id="homecontent" name="homecontent" enctype="multipart/form-data">

									{{csrf_field()}}{{method_field('PATCH')}}

									<div class="form-group">

										<label class="control-label col-lg-4 col-md-3">Date / Day / Time:</label>

										<div class="col-lg-7 col-md-8">

											<div class="row">

												<div class="col-lg-3 col-md-3 col-xs-4">
													<input type="text" name="date" id="date" class="form-control" value="{!!$homecontent->date!!}" placeholder="Date" readonly>

												</div>
												<div class="col-lg-3 col-md-3 col-xs-4 px-0">
													<input type="text" name="day" id="day" class="form-control" placeholder="Day"  value="{!!$homecontent->day!!}" readonly>

												</div>

												<input type="hidden" name="state" readonly id="state" value="employee"  class="form-control">

												<div class="col-lg-3 col-md-3 col-xs-4">
													<input type="text" name="time" id="time" class="form-control"  value="{!!$homecontent->time!!}" placeholder="Time" readonly>
												</div>

											</div></div>

										</div>

										<div class="form-group{{ $errors->has('type') ? ' has-error' : '' }}">

											<label class="control-label col-lg-4 col-md-3">Type :</label>

											<div class="col-lg-7 col-md-8">

												<input type="hidden" name="type" value="{{$homecontent->type}}">

												<select name="type" type="type" id="type" class="form-control" readonly disabled>

													<option value="">---Select---</option>

													<option value="Rules" @if($homecontent->type=='Rules') selected @endif>Rules</option>

													<option value="Resposibilty" @if($homecontent->type=='Resposibilty') selected @endif>Responsibility</option>

												</select>							

												@if ($errors->has('type'))

												<span class="help-block">

													<strong>{{ $errors->first('type') }}</strong>

												</span>

												@endif

											</div>

										</div>			



										<div class="form-group emp" @if($homecontent->type=='Resposibilty') @else style="display:none" @endif>

											<label class="control-label col-lg-4 col-md-3">Responsibility Type :</label>

											<div class="col-lg-7 col-md-8">

												<input type="hidden" name="respon_type" value="{{$homecontent->respon_type}}">

												<select name="respon_type" id="respon_type" class="form-control" readonly disabled>

													<option value="">Select</option>

													<option value="Daily"  @if($homecontent->respon_type=='Daily') selected @endif>Daily</option>

													<option value="Weekly" @if($homecontent->respon_type=='Weekly') selected @endif>Weekly</option>

													<option value="Monthly" @if($homecontent->respon_type=='Monthly') selected @endif>Monthly</option>

													<option value="Quarterly" @if($homecontent->respon_type=='Quarterly') selected @endif>Quarterly</option>

													<option value="Regular" @if($homecontent->respon_type=='Regular') selected @endif>Regular</option>

													<option value="Half-Yearly" @if($homecontent->respon_type=='Half-Yearly') selected @endif>Half-Yearly</option>

													<option value="Yearly" @if($homecontent->respon_type=='Yearly') selected @endif>Yearly</option>

												</select>	



											</div>

										</div>



										<div class="form-group choose_day"  @if($homecontent->respon_type=='Weekly')  @else style="display:none" @endif>

											<label class="control-label col-lg-4 col-md-3">Choose Day :</label>

											<div class="col-lg-7 col-md-8">



												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck1" @if($homecontent->choose_day1=='Monday') checked @endif name="choose_day1" value="Monday" readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck1">Monday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck2" name="choose_day2" value="Tuesday" @if($homecontent->choose_day2=='Tuesday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck2">Tuesday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck3" name="choose_day3" value="Wednesday" @if($homecontent->choose_day3=='Wednesday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck3">Wednesday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck4" name="choose_day4" value="Thursday" @if($homecontent->choose_day4=='Thursday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck4">Thursday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck5" name="choose_day5" value="Friday" @if($homecontent->choose_day5=='Friday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck5">Friday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck6" name="choose_day6" value="Saturday" @if($homecontent->choose_day6=='Saturday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck6">Saturday</label>

												</div>	

												<div class="form-check">

													<input type="checkbox" class="form-check-input" id="exampleCheck7" name="choose_day7" value="Sunday" @if($homecontent->choose_day7=='Sunday') checked @endif readonly onclick="return false;">

													<label class="form-check-label" for="exampleCheck7">Sunday</label>

												</div>					

											</div>

										</div>



										<div class="form-group emp1" @if(!empty($homecontent->choose_date)) @else style="display:none" @endif>

											<label class="control-label col-lg-4 col-md-3">Choose Date :</label>

											<div class="col-lg-7 col-md-8">

												<input type="hidden" name="choose_date" value="{{$homecontent->choose_date}}">

												<select name="choose_date" id="choose_date" class="form-control" readonly disabled>

													<option value="">Select</option>

													<?php 

													for( $i=1; $i<=31; $i++ )

														{?>

															<option value="<?php echo $i;?>" @if($homecontent->choose_date==$i) selected @endif><?php echo $i;?></option>

															<?php 

														}?>                     

													</select>	

													

												</div>

											</div>	

											

											<?php if($homecontent->howtodo_id!=''){ ?>

												<div class="form-group">

													<label class="control-label col-lg-4 col-md-3">How To Do :</label>

													<div class="col-lg-7 col-md-8 ">

														@foreach($howtodos as $howtodo)

														@if($homecontent->howtodo_id ==$howtodo->id) 

														<a style="display:block;" href="{{url('employee/howtodos')}}" target="_blank" class="btn_new btn-renew">{{$howtodo->subject}}</a>

														@endif

														@endforeach

													</div>

												</div>

											<?php } ?>

											<div class="form-group{{ $errors->has('title') ? ' has-error' : '' }}">

												<label class="control-label col-lg-4 col-md-3">Title :</label>

												<div class="col-lg-7 col-md-8">

													<input name="title"  type="text" id="title" value="{!!$homecontent->title!!}" class="form-control" readonly>

													@if ($errors->has('title'))

													<span class="help-block">

														<strong>{{ $errors->first('title') }}</strong>

													</span>

													@endif							

												</div>

											</div>	

											<div class="form-group{{ $errors->has('rules') ? ' has-error' : '' }}">

												<label class="control-label col-lg-4 col-md-3">Resposibilty :</label>

												<div class="col-lg-7 col-md-8">

													<div class="">

														<textarea id="editor1" name="rules" rows="10" cols="80" readonly>{!!$homecontent->rules!!}</textarea>

													</div>
														<script>
															CKEDITOR.replace('editor1');
														</script>

													@if ($errors->has('rules'))

													<span class="help-block">

														<strong>{{ $errors->first('rules') }}</strong>

													</span>

													@endif	

												</div>

											</div>

					

					<div class="form-group">

						<label class="control-label col-lg-4 col-md-3"></label>

						<div class="col-lg-7 col-md-8">

							<span style="display: block;"> If you have any question please contact the person who is assign responsibility to you, do not check untill you undersatnd this responsibility. Once you will checked, you will be responsible for this duty.

							</span>				

						</div>

					</div>

					<div class="form-group{{ $errors->has('rules') ? ' has-error' : '' }}">

						<label class="control-label col-lg-4 col-md-3"></label>

						<div class="col-lg-7 col-md-8">
						
							<div class="" style="display: flex;justify-content: space-between;align-items: center;flex-wrap: wrap;row-gap: 5px; <?php if($homecontent->isconfirm=='1'){echo "pointer-events: none;";} ?>">

								<input type="checkbox" id="checked"  @if($homecontent->status=='2') checked disabled @endif name="checked" value="2"  style="<?php if($homecontent->isconfirm=='1'){echo "readonly";} ?>">

								<label class="fsc-form-label" for="checked" > I Read, Understand & Accept this Responsibility</label>
							
									<div class="hiderulesdate" style="width: 180px;">

										@if($homecontent->rulesdate)<input name="rules_date" value="{{date('F-d-Y',strtotime($homecontent->rulesdate))}}" placeholder="" class="form-control fsc-input" id="rulesdate" readonly="" type="text"> @else 	<input name="rules_date" value="{{date("F-d-Y",strtotime(date('y-m-d')))}}" placeholder="" class="form-control fsc-input" id="rulesdatehide" readonly="" type="text"> @endif

										<input type="hidden" name="rulesdate" value="{{date("m/d/Y",strtotime(date('y-m-d')))}}">

									</div>

								</div>

								@if ($errors->has('rules'))

								<span class="help-block">

									<strong>{{ $errors->first('rules') }}</strong>

								</span>

								@endif	

							</div>

						</div>
			
						<div class="card-footer">
							<div class="col-xs-12">
								<div class="btn-box">
									<ul>
										<li>
											@if($homecontent->status=='2')
											@else
												<input class="btn_new_save"  type="submit" name="submit" value="Accept">
											@endif
										</li>
										<li><a class="btn_new_cancel" href="{{url('employee/employeeprofile')}}?tab=11">Cancel</a> </li>
									</ul>
								</div>
							</div>						

						</div>
					</form>

				</div>

			</div>

		</div>

	</div>

</div>

</div>

</section> 

</div>

<script>

	$(".answer").hide();

	$("#checked").click(function() {

		if($(this).is(":checked")) {

			$(".hiderulesdate").show(300);

		} else {

			$(".hiderulesdate").hide(200);

		}

	});

	$(document).ready(function(){

		var checked = $('#checked').val();

			if($('#checked').is(":checked")) {

				$(".hiderulesdate").show(300);

			} else {

				$(".hiderulesdate").hide(200);

			}



		$('#type').on('change', function(){

			if($('#type').val()=='Resposibilty')

			{

				$('.emp').show();

			}

			else

			{

				$('.emp').hide();  

			}

			var checked = $('#checked').val();

			if($('#checked').is(":checked")) {

				$(".hiderulesdate").show(300);

			} else {

				$(".hiderulesdate").hide(200);

			}

		});

	});

</script>
	<script>

    CKEDITOR.replace('editor1');
</script>
@endsection()