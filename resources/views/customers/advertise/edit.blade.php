@extends('customers.layouts.app')
@section('main-content')

    <div class="main">
         <!-- MAIN CONTENT -->
         <section class="content-header">
        <div class="row" bis_skin_checked="1">
            <div class="col-md-6 text-left" bis_skin_checked="1">
                    <a href="{{url('/customers/memberadvertise')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
                </div>
            <div class="col-md-6 text-right" bis_skin_checked="1">
                <h3 style="margin:0;">Edit Advertisement</h3>
            </div>
        </div>
    </section>
         <!-- MAIN CONTENT -->
         <div class="main-content">
               <div class="panel" >
                  <div class="panel-body">
                     <div class="panel-body-form">
                        <form method="post" class="" id="" action="{{route('memberadvertise.update',$business->id)}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                                <div class="form-tab {{ $errors->has('advertise') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Name :</label>
                                 <div class="col-md-7">
                                     <div class="row">
                                       <div class="col-md-8">
                                    <input type="text" name="advertise" value="{{$business->advertise_name}}" id="advertise" class="form-control" placeholder="Advertise Name">
                                       @if ($errors->has('advertise'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('advertise') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                                 </div>
                                 </div>
                              </div>
                            <div class="form-tab {{ $errors->has('advertise_type') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Type :</label>
                                 <div class="col-md-7">
                                     <div class="row">
                                       <div class="col-md-8">
                                    <select type="text" name="advertise_type" id="advertise_type" class="form-control" placeholder="Advertise Type">
                                        <option value="">---Select---</option>
                                        <option value="admin" @if($business->type=='admin') selected @endif>Admin</option>
                                        <option value="customer" @if($business->type=='customer') selected @endif>Customer</option>
                                        <option value="employee" @if($business->type=='employee') selected @endif>Employee</option>
                                        <option value="agent" @if($business->type=='agent') selected @endif>Agent</option>
                                        <option value="insurance" @if($business->type=='insurance') selected @endif>Insurance</option>
                                    </select>
                                       @if ($errors->has('advertise_type'))
                                       <span class="help-block">
                                       <strong>{{ $errors->first('advertise_type') }}</strong>
                                       </span>
                                       @endif
                                 </div>
                                 </div>
                                 </div>
                              </div>
                              
                              <div class="form-tab {{ $errors->has('advertise_image') ? ' has-error' : '' }}">
                                 <label class="col-md-3">Advertise Image :</label>
                                 <div class="col-md-7">
                                    <div class="row">
                                       <div class="col-md-8">
                                          <input type="file" class="form-control" id="advertise_image" name="advertise_image" placeholder="Photo" >
                                          <input type="hidden" name="upload1" id="upload1" value="{{$business->advertise_image}}">
                                          @if ($errors->has('advertise_image'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('advertise_image') }}</strong>
                                          </span>
                                          @endif
                                          <img src="{{s3_public_url('advertiser','')}}/{{$business->image_name}}" title="" alt="" width="100px">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                             <div class="form-tab">
                            	<div class="col-md-7 col-md-offset-3" style="margin-left: 34% !important;">
                            		<div class="row">
                            			<div class="col-md-3">
                            				<button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
                            			</div>
                            			<div class="col-md-3">
                            				<button type="submit" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin-left: -60px;">Cancel</button>
                            			</div>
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
@endsection()