@extends('employee.employeelayouts.app')
@section('main-content')

<style>
.input-group { margin:0; }
.ft_checkbox { margin-bottom:10px; }
.ft_checkbox label.checkbox { display:inline-block; text-align:left; padding:6px 10px; }
.quote-sub-head { font-size:20px; color:#075387; margin:0 0 10px 0; padding:0 0 5px 0; border-bottom:1px solid #DDD;}
.help-block strong {
    color: #a94442;
}
.error {
    color: #a94442 !important;
}
</style> 
    
  <!--<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/css/bootstrap-datepicker.css" rel="stylesheet">-->
  <!--<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>-->
  <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js"></script>-->
  
<!--<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>-->

<!--<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>-->
<!--<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>-->


 <div class="main">
         <!-- MAIN CONTENT -->
         <div class="main-content" style="padding: 0 !important;">
        <section class="content-header">
            <div class="row">
                <div class="col-md-6 text-left">
                        <a href="{{url('employee/leaveapp')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                    </div>
                <div class="col-md-6 text-right">
                    <h3 style="margin:0;">Add Leave Application</h3>
                </div>
            </div>
        </section>
            <div class="container-fluid" style="padding:0px;">
                  <div class="panel-body">
                      <div class="tab-content mt-0" style="padding:15px 10px;">
                     <div class="panel-body-form">
                        <form method="post" action="{{route('leaveapp.update',$leaves->id)}}" id="register_form" class="form-horizontal">
                           {{csrf_field()}}{{method_field('PATCH')}}
                           <input name="id" type="hidden" value="{{$leaves->id}}">
                           
                           <div class="col-md-12">
                            <div class="form-tab{{ $errors->has('leavedate') ? ' has-error' : '' }}">
                                <label class="control-label col-md-3">Leave Date :</label>
                                <div class="col-md-7">
                                    <div class="">
                                        <input name="leavedate" type="text" id="leavedate" value="{{$leaves->leavedate}}" class="form-control" readonly>
                                    </div>
                                    @if ($errors->has('leavedate'))
            								<span class="help-block">
            									<strong>{{ $errors->first('leavedate') }}</strong>
            								</span>
            						@endif	
                                </div>
                            </div>
                    
                            <div class="form-tab{{ $errors->has('leavedays') ? ' has-error' : '' }}">
                                 <label class="control-label col-md-3">Total Days :</label>
                                 <div class="col-md-7">
                                    <input name="leavedays" type="text" id="leavedays" value="{{$leaves->leavedays}}" readonly class="form-control leavedaysnum">
								    @if ($errors->has('leavedays'))
										<span class="help-block">
											<strong>{{ $errors->first('leavedays') }}</strong>
										</span>
									@endif							
                                 </div>
                            </div>
                  
                            <div class="form-tab{{ $errors->has('enddate') ? ' has-error' : '' }}">
                                <label class="control-label col-md-3">End Date :</label>
                                <div class="col-md-7">
                                    <div class="">
                                        <input name="enddate" type="text" id="enddate" value="{{$leaves->enddate}}" class="form-control" readonly>
                                    </div>
                                    @if ($errors->has('enddate'))
            								<span class="help-block">
            									<strong>{{ $errors->first('enddate') }}</strong>
            								</span>
            						@endif	
                                </div>
                            </div>
                            <div class="form-tab{{ $errors->has('reason') ? ' has-error' : '' }}">
                                 <label class="control-label col-md-3">Leave Reason :</label>
                                 <div class="col-md-7">
							        <textarea id="editor1" name="reason" readonly rows="10" cols="65">{{ strip_tags($leaves->reason) }}</textarea>
					            </div>
							    @if ($errors->has('reason'))
									<span class="help-block">
										<strong>{{ $errors->first('reason') }}</strong>
									</span>
								@endif	
                            </div>
                            <div class="form-tab">
                                <label class="control-label col-md-3"></label>
                                <div class="col-md-8">
                                    <div class="card-footer d-flex justify-content-center gap-2"> 
                                        <input class="btn btn-success btn_new_save btn-primary1" type="submit" name="submit" value="Send">
                                        <a class=" btn_new_cancel" href="{{ url('employee/leaveapp') }}">Cancel</a>
                                    </div>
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

<style>
   .d-flex {
    display: flex;
    margin-left: 210px;
}
    </style>
@endsection()