@extends('employee.employeelayouts.app')
@section('main-content')

<style>
   .layout-fullwidth #wrapper .content-wrapper {
      width: 100% !important;
      margin-left: 60px;
   }

   #wrapper .content-wrapper {
      width: calc(100% - 240px) !important;
      margin-left: 240px;
   }

   section.content-header h1 {
      margin: 10px 0;
   }

   label {
      text-align: right;
   }

   .file-upload.btn.btn-primary {
      position: relative;
      width: 160px;
      text-align: left;
      margin-top: 10px;
   }

   .file-upload.btn.btn-primary input {
      position: absolute;
      top: 0;
      left: 0;
      visibility: hidden;
      height: 100%;
      width: 100%;
   }

   @media (max-width:992px) {
      label {
         padding: 0 !important;
      }
   }

   @media (max-width: 767px) {
      #wrapper .content-wrapper {
         width: 100% !important;
         margin-left: 0px !important;
      }
   }
</style>


<section class="content-header">
        <div class="row">
            <div class="col-md-6 text-left">
                    <a href="{{url('employee/empadvertise')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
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
               <form method="post" class="" id="" action="{{route('empadvertise.update',$business->id)}}" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <div class="col-md-12">
                     <div class="form-group{{ $errors->has('advertise') ? ' has-error' : '' }}">
                        <label class="control-label col-md-3">Advertise Name :</label>

                        <div class="row">
                           <div class="col-lg-6 col-md-8">
                              <input type="text" name="advertise" value="{{$business->advertise_name}}" id="advertisement" class="form-control" placeholder="Advertise Name">
                              @if ($errors->has('advertise'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('advertise') }}</strong>
                              </span>
                              @endif
                           </div>
                        </div>

                     </div>
                     <div class="form-group {{ $errors->has('advertise_type') ? ' has-error' : '' }}">
                        <label class="control-label col-md-3">Advertise Type :</label>

                        <div class="row">
                           <div class="col-lg-6 col-md-8">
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

                     <div class="form-group {{ $errors->has('advertise_image') ? ' has-error' : '' }}">
                        <label class="control-label col-md-3">Advertise Image :</label>

                        <div class="row">
                           <div class="col-lg-6 col-md-8">
                              <div style="width: 100%; margin-bottom:10px">
                                 <label class="file-upload btn btn-primary upload-btn">
                                    Browse for file ...
                                    <input type="file" class="form-control" id="advertise_image" name="advertise_image" placeholder="Photo">
                                 </label>
                              </div>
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

                     <div class="form-tab">
                        <div class="col-md-12">
                           <div class="row" style="display: flex;justify-content: center;">
                              <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important;margin: 0;">Save</button>
                              <button type="submit" class="btn_new_cancel" style="padding:0px !important; width:78px !important; height:26px !important;margin:0px; margin-left: 15px;">Cancel</button>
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