@extends('Mohan-BA-Admin.layouts.app')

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
         <h3 style="margin:0;">Edit Admin Login Page</h3>
      </div>
   </div>
</section>

<div class="main-content">

<div class="container-fluid">

<div class="panel">

<div class="panel-body">

    <div class="panel-body-form">

        <div class="col-md-12">	

          <form method="post" action="{{route('admin.update',$admin->id)}}" class="form-horizontal" id="slidername" name="slidername" enctype="multipart/form-data">

          

          {{csrf_field()}}{{method_field('PATCH')}}

            

            <div class="form-tab {{ $errors->has('details') ? ' has-error' : '' }}">

              <label class="col-md-4">Description :</label>

              <div class="col-md-5">

                <input name="details" type="text" value="{{$admin->details}}" id="details" class="form-control"/>          

                @if ($errors->has('details'))

                    <span class="help-block">

                      <strong>{{ $errors->first('details') }}</strong>

                    </span>

                  @endif

              </div>

            </div>

            

            <div class="form-tab {{ $errors->has('photo') ? ' has-error' : '' }}">

              <label class="col-md-4">Image :</label>

              <div class="col-md-5">

                <input type="file" name="photo" id="photo" class="form-control" value="{{$admin->photo}}"/>

                <!-- <label name="photo" id="photo" type="file" value="{{$admin->photo}}" class="file-upload btn btn-primary">{{$admin->photo}}</label> -->

                <br>                

                <img src="{{s3_public_url('adminscreen','')}}/{{$admin->photo}}" alt="img" width="100px">

                  @if ($errors->has('photo'))

                    <span class="help-block">

                      <strong>{{ $errors->first('photo') }}</strong>

                    </span>

                  @endif  

              </div>

              <input type="hidden" name="slider_image1" id="slider_image1" value="{{$admin->photo}}">

            </div>

            </div>
            <div class="modal-footer">
                <div class="col-xs-12">
                    <div class="btn-box">
                        <ul>
                            <li> <input class="btn_new_save" type="submit" name="submit" value="save"></li>
                            <li><a href="{{url('/Ganesh-Admin/admin')}}" class="btn_new_cancel" > Cancel </a></li>
                        </ul>
                    </div>
                </div>
            </div>
            



            <!--<div class="form-tab">

                <div class="col-md-7 col-md-offset-3">

                  <button type="submit" class="btn btn-success btn-primary1">Save</button>

                  <a href='{{url('/Ganesh-Admin/setup')}}' class="btn btn-danger" > Cancel </a>

                </div>

            </div>-->

            

          </form>

            </div>

          </div>

      </div>

               

    </div>

  </div>

</div>

@endsection()

