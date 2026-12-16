@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<section class="content-header">

      <div class="caption">

        <i class="fa fa-users page-title-icon" aria-hidden="true"></i> Edit Leave Application

    </div>

    </section>



<!-- MAIN -->

      <div class="content">

       <div class="row">

      <div class="col-md-12">

         <div class="box box-success">



            <div class="box-header">

                <form method="post" action="{{route('leave.update',$leaves->id)}}" class="form-horizontal"  enctype="multipart/form-data">

                    {{csrf_field()}} {{method_field('PATCH')}}

                    

                    <input name="id" type="hidden"  value="{{$leaves->id}}">

                    <div class="form-tab{{ $errors->has('leavedate') ? ' has-error' : '' }}">

                                <label class="control-label col-md-3">Leave Date :</label>

                                <div class="col-md-5">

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

                                 <div class="col-md-5">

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

                                <div class="col-md-5">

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

                                 <div class="col-md-5">

							        <textarea id="editor1" readonly name="reason" rows="10" cols="80">{{ strip_tags($leaves->reason) }}</textarea>

					            </div>

							    @if ($errors->has('reason'))

									<span class="help-block">

										<strong>{{ $errors->first('reason') }}</strong>

									</span>

								@endif	

						

                            </div>

                            

                            <div class="form-tab{{ $errors->has('status') ? ' has-error' : '' }}">

                                <label class="control-label col-md-3">Status :</label>

                                <div class="col-md-5">

                                    <div class="">

                                        <select name="status" class="form-control">

                                            <option value="">Select</option>

                                            <option value="0" @if($leaves->status==0) selected @endif>Pending</option>

                                            <option value="1" @if($leaves->status==1) selected @endif>Not Approved</option>

                                            <option value="2" @if($leaves->status==2) selected @endif>Approved</option>

                                        </select>  

                                    </div>

                                    @if ($errors->has('status'))

            								<span class="help-block">

            									<strong>{{ $errors->first('status') }}</strong>

            								</span>

            						@endif	

                                    </div>

                                </div>

                            </div>

                            

                    <div class="card-footer">

                            <label class="control-label col-md-3"></label>

                            <div class="col-md-2" style="margin-left: 12% !important;">

                                <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important">

                            </div>

                            <div class="col-md-2 row" style="margin-left: -8% !important;">

                                <a class="btn_new_cancel" href="{{url('/Ganesh-Admin/leave')}}" style="padding:0px !important; width:78px !important; height:26px !important">Cancel</a> 

                            </div>

                    </div>

                </form>

            </div>

         </div>

      </div>

   </div>

   </div>



@endsection()