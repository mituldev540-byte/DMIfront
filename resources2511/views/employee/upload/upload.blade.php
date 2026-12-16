@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
@endphp
<style>
/*****Setup Page CSS*****/
.todo-list { margin: 0; padding: 0;list-style: none;overflow: auto;}
.todo-list > li { border-radius: 2px; padding: 10px; background: #286db5; margin-bottom: 2px; border-left: 2px solid #e6e7e8; color: #444; width: 49%; display: inline-block;border: 1px solid #000;text-align: center;}
.todo-list > li a { color: #fff;width: 100%;display: inline-block;}
.todo-list > li:hover {border: 1px solid;box-shadow: inset 0 0 20px rgba(255, 255, 255, .5), 0 0 20px rgba(255, 255, 255, .5);outline-color: rgba(255, 255, 255,0);outline-offset: 15px;text-shadow: 1px 1px 2px #427388;}
/*****Setup Page CSS*****/
.box-body{padding:10px}

</style>
<?php
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>
@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
              <h1>All Uploads</h1>
      </section>
    <div class="main-content">
        <div class="container-fluid">
          <div class="panel">

                <div class="panel-body">
                    <div class="panel-body-form">
                        <div class="col-md-12">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Admin Upload </h3>
                              </div>
                                <div class="box-body" style="">
                                  <ul class="todo-list ui-sortable">
                                  
                                    <li><a href="{{url('/employee/empadminupload/create')}}">Add New </a></li>
                                    <li><a href="{{url('/employee/empadminupload')}}">View / Edit </a></li>
                                  </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Employee Upload </h3>
                              </div>
                              <div class="box-body" style="">
                                <ul class="todo-list ui-sortable">
                                  <li><a href="#">Add New </a></li>
                                  <li><a href="#">View / Edit </a></li>
                                </ul>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Agent Upload </h3>
                              </div>
                                <div class="box-body" style="">
                                  <ul class="todo-list ui-sortable">
                                    <li><a href="#">Add New </a></li>
                                    <li><a href="#">View / Edit </a></li>
                                  </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Customer Upload </h3>
                              </div>
                              <div class="box-body" style="">
                                <ul class="todo-list ui-sortable">
                                  <li><a href="#">Add New </a></li>
                                  <li><a href="#">View / Edit </a></li>
                                </ul>
                              </div>
                            </div>
                          </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
      <!-- ./endsection -->
        
</div>
@else
<div class="main">
    <!-- MAIN CONTENT -->
    <section class="content-header">
              <h1>All Uploads</h1>
      </section>
    <div class="main-content">
        <div class="container-fluid">
          <div class="panel">

                <div class="panel-body">
                    <div class="panel-body-form">
                        <div class="col-md-12">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Admin Upload </h3>
                              </div>
                                <div class="box-body" style="">
                                  <ul class="todo-list ui-sortable">
                                    <li>
                                    @if($userrights->addaccess=='1')
                                    <a href="{{url('/employee/empadminupload/create')}}">Add New </a>
                                    @else
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal">Add New </a>
                                    @endif
                                    </li>
                                    <li>
                                    @if($userrights->editaccess=='1' && $userrights->updateaccess=='1')
                                    <a href="{{url('/employee/empadminupload')}}">View / Edit </a>
                                    @else
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal">View / Edit </a>
                                    @endif
                                    </li>
                                  </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Employee Upload </h3>
                              </div>
                              <div class="box-body" style="">
                                <ul class="todo-list ui-sortable">
                                  <li>
                                  @if($userrights->addaccess=='1')
                                  <a href="#">Add New </a>
                                  @else
                                  <a href="#" data-toggle="modal" data-target="#UserrightsModal">Add New </a>
                                  @endif
                                  </li>
                                  <li>
                                  @if($userrights->editaccess=='1' && $userrights->updateaccess=='1')
                                  <a href="#">View / Edit </a>
                                  @else
                                  <a href="#" data-toggle="modal" data-target="#UserrightsModal">View / Edit  </a>
                                  @endif
                                  </li>
                                </ul>
                              </div>
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Agent Upload </h3>
                              </div>
                                <div class="box-body" style="">
                                  <ul class="todo-list ui-sortable">
                                    <li>
                                    @if($userrights->addaccess=='1')
                                    <a href="#">Add New </a>
                                    @else
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal">Add New </a>
                                    @endif
                                    </li>
                                    <li>
                                    @if($userrights->editaccess=='1' && $userrights->updateaccess=='1')
                                    <a href="#">View / Edit </a>
                                    @else
                                    <a href="#" data-toggle="modal" data-target="#UserrightsModal">View / Edit  </a>
                                    @endif
                                    </li>
                                  </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Customer Upload </h3>
                              </div>
                              <div class="box-body" style="">
                                <ul class="todo-list ui-sortable">
                                  <li>
                                  @if($userrights->addaccess=='1')
                                  <a href="#">Add New </a>
                                  @else
                                  <a href="#" data-toggle="modal" data-target="#UserrightsModal">Add New </a>
                                  @endif
                                  </li>
                                  <li>
                                  @if($userrights->editaccess=='1' && $userrights->updateaccess=='1')
                                  <a href="#">View / Edit </a>
                                  @else
                                  <a href="#" data-toggle="modal" data-target="#UserrightsModal">View / Edit  </a>
                                  @endif
                                  </li>
                                </ul>
                              </div>
                            </div>
                          </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
      <!-- ./endsection -->
        
</div>
@endif
@endsection()