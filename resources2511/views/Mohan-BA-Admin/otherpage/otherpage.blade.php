@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
/*****Setup Page CSS*****/
.todo-list { margin: 0; padding: 0;list-style: none;overflow: auto;}
.todo-list > li { border-radius: 2px; padding: 10px; background: #286db5; margin-bottom: 2px; border-left: 2px solid #e6e7e8; color: #444; width: 49%; display: inline-block;border: 1px solid #000;text-align: center;}
.todo-list > li a { color: #fff;}
.todo-list > li:hover {border: 1px solid;box-shadow: inset 0 0 20px rgba(255, 255, 255, .5), 0 0 20px rgba(255, 255, 255, .5);outline-color: rgba(255, 255, 255,0);outline-offset: 15px;text-shadow: 1px 1px 2px #427388;}
/*****Setup Page CSS*****/
.box-body{padding:10px}
</style>

<div class="main">
    <!-- MAIN CONTENT -->
     <section class="content-header">
           		<h1>Other Setup</h1>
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
                                  <h3 class="panel-title">Position Setup </h3>
                              </div>
                                <div class="box-body" style="">
                                  <ul class="todo-list ui-sortable">
                                    <li><a href="{{url('/Ganesh-Admin/position/create')}}">Add New Position</a></li>
                                    <li><a href="{{url('/Ganesh-Admin/position')}}">View / Edit Position</a></li>
                                  </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                              <div class="panel-heading">
                                  <h3 class="panel-title">Branch Setup </h3>
                              </div>
                              <div class="box-body" style="">
                                <ul class="todo-list ui-sortable">
                                  <li><a href="{{url('/Ganesh-Admin/branch/create')}}">Add New Branch</a></li>
                                  <li><a href="{{url('/Ganesh-Admin/branch')}}">View / Edit Branch</a></li>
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

@endsection()