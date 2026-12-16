@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')


<style>
   @media (max-width:991px) {
      .form-tab label {	padding-left: 15px;}
   }
</style>


    <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{ url('Ganesh-Admin/advertise') }}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Edit Advertisement</h3>
      </div>
   </div>
</section>
      <div class="content">
         <!-- MAIN CONTENT -->
         <div class="">
               <div class="panel">
                  <div class="panel-body">
                     <div class="panel-body-form">
                        <form method="post" class="" id="" action="{{route('advertise.update',$business->id)}}" enctype="multipart/form-data">
                           {{csrf_field()}} 
                           <div class="col-md-12">
                                <div class="form-tab {{ $errors->has('advertise') ? ' has-error' : '' }}">
                                 <label class="col-md-4">Advertise Name :</label>
                                 <div class="col-md-5">
                                     <div class="row">
                                       <div class="col-md-12">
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
                                 <label class="col-md-4">Advertise Type :</label>
                                 <div class="col-md-5">
                                     <div class="row">
                                       <div class="col-md-12">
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
                                 <label class="col-md-4">Advertise Image :</label>
                                 <div class="col-md-5">
                                    <div class="row">
                                       <div class="col-md-12">
                                          <input type="file" class="form-control" id="advertise_image" name="advertise_image" placeholder="Photo" >
                                          <input type="hidden" name="upload1" id="upload1" value="{{$business->advertise_image}}">
                                          @if ($errors->has('advertise_image'))
                                          <span class="help-block">
                                          <strong>{{ $errors->first('advertise_image') }}</strong>
                                          </span>
                                          @endif
                                          <img src="{{asset('public/advertiser','')}}/{{$business->image_name}}" title="" alt="" width="100px">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              
                             <div class="form-tab">
                            	<div class="col-xs-12">
                                 <div class="btn-box">
                                    <ul>
                                       <li><button type="submit" class="btn_new_save">Save</button></li>
                                       <li><button type="submit" class="btn_new_cancel">Cancel</button></li>
                                    </ul>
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