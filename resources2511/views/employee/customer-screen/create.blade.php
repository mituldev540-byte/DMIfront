@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
@endphp
<!-- MAIN -->
      <div class="main">
         <!-- MAIN CONTENT -->
         <section class="content-header">
              <h1>Add Employee Login Page</h1>
      </section>
         <div class="main-content">
            <div class="container-fluid">
               <div class="panel">
                  <div class="panel-body">
                     <div class="panel-body-form">

                  <form method="post" action="{{route('employee-empsetup.store')}}" class="form-horizontal" id="slider" name="slider" enctype="multipart/form-data">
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
                        <a href="{{url('/employee/empsetup')}}" class="btn btn-danger" > Cancel </a>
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

