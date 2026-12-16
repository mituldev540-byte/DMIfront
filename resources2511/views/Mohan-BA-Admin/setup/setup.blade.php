@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
  
.box.box-success {
        border-color: #58aae0;
    }
    .box {
        position: relative;
        border-radius: 3px;
        background: #ffffff;
        border: 2px solid #d2d6de;
        margin-bottom: 20px;
        width: 100%;
        box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    }

    .panel .panel-body-form {
    width: 100%;
    float: left;
    background: #fafafa;
    padding-top: 10px;
    border: 1px dotted #DDD;
}
</style>
<!-- MAIN -->
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1>Setup</h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="">
            <div class="box box-success">
              <div class="box-header">
                  <div class="row" style="display: flex; flex-wrap: wrap; row-gap: 10px;">
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color5">
                        <a href="{{url('/Ganesh-Admin/admin')}}">
                          <span class="icon"><i class="fa fa-user-circle-o"></i></span>
                          <p>Admin</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color6">
                        <a href="{{url('/Ganesh-Admin/broker')}}">
                          <span class="icon"><i class="fa fa-user-secret"></i></span>
                          <p>Broker-Agent</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color7">
                        <a href="{{url('/Ganesh-Admin/setupcustomers')}}">
                          <span class="icon"><i class="fa fa-user"></i></span>
                          <p>Customer</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color8">
                        <a href="{{url('/Ganesh-Admin/setupemployee')}}">
                          <span class="icon"><i class="fa fa-users"></i></span>
                          <p>Employee</p>
                        </a>
                      </div>
                    </div>
                    
                  </div>
                  
                  <br>
                  <!-- <div class="row">
                    <div class="col-md-3">
                      <div class="setup_tab color8">
                        <a href="{{url('/Ganesh-Admin/position')}}">
                          <span class="icon"><i class="fa fa-users"></i></span>
                          <p>Position</p>
                        </a>
                      </div>
                    </div> 
                  </div> -->
                </div>
                <div class="panel-body">
                <div class="row">
                  
                  
                  <div class="col-lg-3 col-md-6 col-xs-12 ">
                    <div class="setup_tab color5">
                      <a href="{{url('/Ganesh-Admin/agencyagent')}}">
                        <span class="icon"><i class="fa fa-user-secret"></i></span>
                        <p>Agencyagent</p>
                      </a>
                    </div>
                  </div>
                </div>
                
                <br>
                <!-- <div class="row">
                  <div class="col-md-3">
                    <div class="setup_tab color8">
                      <a href="{{url('/Ganesh-Admin/position')}}">
                        <span class="icon"><i class="fa fa-users"></i></span>
                        <p>Position</p>
                      </a>
                    </div>
                  </div> 
                </div> -->
                </div>
              </div>
            
          </div>
            
        </div>
      </div>
    </div>

@endsection()

