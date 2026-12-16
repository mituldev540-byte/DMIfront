@extends('employee.employeelayouts.app')
@section('main-content')
<!-- MAIN -->
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $emp=DB::table('employees')->where('id',$employeeID)->first();
?>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1>Setup</h1>
      </section>
    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
      <div class="main-content">
        <div class="container-fluid">
          <div class="">
            <div class="box box-success">
              <div class="box-header">
                  <div class="row" style="display: flex; flex-wrap: wrap; row-gap: 10px;">
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color5">

                        <a href="{{url('/employee/empadmin')}}">
                          <span class="icon"><i class="fa fa-user-circle-o"></i></span>
                          <p>Admin</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color6">
                        <a href="{{url('/employee/empbroker')}}">
                          <span class="icon"><i class="fa fa-user-secret"></i></span>
                          <p>Broker-Agent</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color7">
                        <a href="{{url('/employee/customer-empsetup')}}">
                          <span class="icon"><i class="fa fa-user"></i></span>
                          <p>Customer</p>
                        </a>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color8">
                        <a href="{{url('/employee/employee-empsetup')}}">
                          <span class="icon"><i class="fa fa-users"></i></span>
                          <p>Employee</p>
                        </a>
                      </div>
                    </div>
                    
                  </div>
                  
                  <br>
                 
                </div>
                <div class="panel-body">
                <div class="row">
                  
                  
                  <div class="col-lg-3 col-md-6 col-xs-12 ">
                    <div class="setup_tab color5">
                      <a href="{{url('/employee/empagencyagent')}}">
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
    @else
   
    <div class="main-content">
        <div class="container-fluid">
          <div class="">
            <div class="box box-success">
              <div class="box-header">
                  <div class="row" style="display: flex; flex-wrap: wrap; row-gap: 10px;">
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color5">
                         @if($emp->emp_view_form_rights == '1') 
                        <a href="{{url('/employee/empadmin')}}">
                          <span class="icon"><i class="fa fa-user-circle-o"></i></span>
                          <p>Admin</p>
                        </a>
                        @else
                         <a href="#" data-toggle="modal" data-target="#UserrightsModal">
                          <span class="icon"><i class="fa fa-user-circle-o"></i></span>
                          <p>Admin</p>
                        </a>
                        @endif 
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color6">
                      @if($emp->emp_view_form_rights == '1') 
                        <a href="{{url('/employee/empbroker')}}">
                          <span class="icon"><i class="fa fa-user-secret"></i></span>
                          <p>Broker-Agent</p>
                        </a>
                        @else
                        <a href="#" data-toggle="modal" data-target="#UserrightsModal">
                          <span class="icon"><i class="fa fa-user-secret"></i></span>
                          <p>Broker-Agent</p>
                        </a>
                        @endif
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color7">
                         @if($emp->emp_view_form_rights == '1') 
                        <a href="{{url('/employee/customer-empsetup')}}">
                          <span class="icon"><i class="fa fa-user"></i></span>
                          <p>Customer</p>
                        </a>
                        @else
                        <a href="#" data-toggle="modal" data-target="#UserrightsModal">
                          <span class="icon"><i class="fa fa-user"></i></span>
                          <p>Customer</p>
                        </a>
                        @endif
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12">
                      <div class="setup_tab color8">
                      @if($emp->emp_view_form_rights == '1') 
                        <a href="{{url('/employee/employee-empsetup')}}">
                          <span class="icon"><i class="fa fa-users"></i></span>
                          <p>Employee</p>
                        </a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal" >
                          <span class="icon"><i class="fa fa-users"></i></span>
                          <p>Employee</p>
                        </a>
                      @endif
                      </div>
                    </div>
                    
                  </div>
                  
                  <br>
                 
                </div>
                <div class="panel-body">
                <div class="row">
                  
                  
                  <div class="col-lg-3 col-md-6 col-xs-12 ">
                    <div class="setup_tab color5">
                    @if($emp->emp_view_form_rights == '1') 
                      <a href="{{url('employee/empagencyagent')}}">
                        <span class="icon"><i class="fa fa-user-secret"></i></span>
                        <p>Agencyagent</p>
                      </a>
                      @else
                       <a href="#" data-toggle="modal" data-target="#UserrightsModal" >
                        <span class="icon"><i class="fa fa-user-secret"></i></span>
                        <p>Agencyagent</p>
                      </a>
                      @endif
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
    
    @endif
    <div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModal" aria-hidden="true">
	<div class="modal-dialog" role="document" style="width: 500px;">
		<div class="modal-content">
			<div class="modal-header" style="text-align: center;position: relative;display: block;">
				<h5 class="modal-title" id="sessionExpiryModalLabel">User Right</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; top: 0; right: 8px;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<p style="margin-left: 146px;text-align: center;">
					You have not access to this tab
				</p>
			</div>
		</div>
	</div>
</div>
@endsection()

