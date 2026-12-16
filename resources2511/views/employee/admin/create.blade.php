@extends('employee.employeelayouts.app')
@section('main-content')
<!-- MAIN -->
      <div class="main">
         <!-- MAIN CONTENT -->
     

      <section class="content-header">
   <div class="row">
      <div class="col-md-6 text-left">
            <a href="{{url('/Ganesh-Admin/setup')}}"><h3 style="color: #6c757d !important; margin:0;">Index</h3></a>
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

                  <form method="post" action="{{route('empadmin.store')}}" class="form-horizontal" id="slider" name="slider" enctype="multipart/form-data">
                  {{csrf_field()}}
                  <div class="form-group{{ $errors->has('details') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Description :</label>
                     <div class="col-md-8">
                        <input name="details" type="text" id="details" class="form-control" value="" />   
                        @if ($errors->has('details'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('details') }}</strong>
                              </span>
                           @endif                     
                     </div>
                  </div>   

                  <div class="form-group{{ $errors->has('photo') ? ' has-error' : '' }}">
                     <label class="control-label col-md-3">Image :</label>
                     <div class="col-md-4">
                        <input type="file" name="photo" id="photo" class="form-control"  />
                        @if ($errors->has('photo'))
                              <span class="help-block">
                                 <strong>{{ $errors->first('photo') }}</strong>
                              </span>
                           @endif   
                     </div>
                  </div>

                  <div class="form-tab">
                     <div class="col-md-7 col-md-offset-3">
                        <button type="submit" class="btn btn-success btn-primary1">Save</button>
                        <a href='{{url('/Ganesh-Admin/setup')}}' class="btn btn-danger" > Cancel </a>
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

