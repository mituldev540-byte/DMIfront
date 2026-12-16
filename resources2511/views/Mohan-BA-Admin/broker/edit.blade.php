@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
   textarea {
      height: 50px !important;
   }
</style>
<!-- MAIN -->

      <div class="main">
         <!-- MAIN CONTENT -->

                  <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/Ganesh-Admin/broker')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
        </div>
      <div class="col-md-6 text-right">
         <h3 style="margin:0;">Add Admin Login Page</h3>
      </div>
   </div>
</section>
<div class="main-content">

<div class="container-fluid">

<div class="panel">

<div class="panel-body">

    <div class="panel-body-form">

        <div class="col-md-12">
                        <form role="form" method="post" class="" id="" action="{{route('admin.updatebraker',$employee->id)}}"  enctype="multipart/form-data">
                           {{csrf_field()}} {{method_field('post')}} 
                              <div class="col-md-12">
                                 
                                 <div class="form-tab">
                                    <label class="col-md-4">Add Text :</label>
                                    <div class="col-md-5">
                                       <textarea class="form-control-main" name="details" rows="3" placeholder="Add Text in Login page">{{$employee->details}}</textarea>
                                    </div>
                                 </div>
                                 
                                 <div class="form-tab">
                                    <label class="col-md-4">Add Photo :</label>
                                    <div class="col-md-5">
                                       <input class="form-control" name="photo" placeholder="Email" type="file">
                                       <br>                
                                    <img src="{{s3_public_url('brokerlogin/img','')}}/{{$employee->photo}}" alt="img" width="100px">
                                       @if ($errors->has('photo'))
                                       <span class="help-block">
                                          <strong>{{ $errors->first('photo') }}</strong>
                                       </span>
                                       @endif  
                                    </div>
                                 </div>
                              </div>
                           </div>
                              <div class="modal-footer">
                                 <div class="col-xs-12">
                                    <div class="btn-box">
                                          <ul>
                                             <li><button type="submit" class="btn_new_save">Save</button></li>
                                             <li><a href="{{url('/Ganesh-Admin/broker')}}" class="btn_new_cancel" > Cancel </a></li>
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

@endsection()

