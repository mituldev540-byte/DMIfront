@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<!-- MAIN -->

      <div class="main">
         <!-- MAIN CONTENT -->
         <section class="content-header">
                     <h1>Agencyagent Login Page </h1>
                  </section>
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                  <div class="panel-body">
                     <div class="panel-body-form">
                     <form role="form" method="post" class="" id="" action="{{route('agencyagent.updateagencyagent',$employee->id)}}"  enctype="multipart/form-data">
                        {{csrf_field()}} {{method_field('post')}} 
                           <div class="col-md-12">
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Add Text :</label>
                                 <div class="col-md-6">
                                    <textarea class="form-control-main" name="details" rows="3" placeholder="Add Text in Login page">{{$employee->details}}</textarea>
                                 </div>
                              </div>
                              
                              <div class="form-tab">
                                 <label class="col-md-3">Add Photo :</label>
                                 <div class="col-md-6">
                                    <input class="form-control" name="photo" placeholder="Email" type="file">
                                     <br>                
                                  <img src="{{s3_public_url('agencyagent/img','')}}/{{$employee->photo}}" alt="img" width="100px">
                                    @if ($errors->has('photo'))
                                      <span class="help-block">
                                        <strong>{{ $errors->first('photo') }}</strong>
                                      </span>
                                    @endif  
                                 </div>
                              </div>
                              
                              <div class="form-tab">
                                 <div class="col-md-7 col-md-offset-3">
                                    <button type="submit" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important">Save</button>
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

