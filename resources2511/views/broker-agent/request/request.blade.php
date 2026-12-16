@extends('broker-agent.brokerlayouts.app')
@section('main-content')
<style>
    .pull-right-add {
        position: absolute;
        left: 71%;
        z-index: 9;
        top: 3px;
    }
    .content-header {
        background: #fafbfc !important;
        color: #6c757d !important;
        padding-top: 9px !important;
        padding-bottom: 9px !important;
        text-align: center !important;
    }
    .content-header > h1 {
        margin: 0;
        font-size: 24px;
    }
    .dashbaordheader h1 {
        margin: 0px !important;
        text-align: center;
        width: 72%;
    }
    .container-fluid {
        padding-right: 15px !important;
        padding-left: 15px !important;
        margin-right: auto;
        margin-left: auto;
    }
    .panel {
        background-color: white !important;
    }
    .panel .panel-heading, .panel .panel-body, .panel .panel-footer {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    .dt-buttons {
        float: right;
        margin-bottom: 10px;
    }
    .nav-tabs > li > a:hover {
        color: #075387 !important;
        background-color: #FFF;
    }
    .nav > li > a:focus, .nav > li > a:hover {
        color: #075387 !important;
    }
</style>
<style>
    .btn-primary {
        background-color: #52b6ef !important;
        border-color: #52b6ef !important;
    }
    .buttons-copy{
        display:none;
    }
    .btn-view-edit,.btn-delete {
        background: transparent;
    }
    .select2-container
    {
    width:100% !important;
    }
    .error{
        color:red;
    }
    .star-required{
        color:red;
    }
    .fa-edit{
        color: #0f4cc5!important;
    }
    .fa-trash{
        color: #ef1010!important;
    }
    .dt-buttons {
    z-index:11111;
    }
    .nav>li>a:focus, .nav>li>a:hover {
        /* background-color:#075387 !important; */
        /* color:white !important; */
    }
    .nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
        background-color: #075387 !important;
        color: white !important;
    }
    .select2-container {
        width:100% !important;
    }
    .dataTables_wrapper .dataTables_filter {
		float: left !important;
		text-align: right !important;
		margin-bottom: 5px;
	}
    @media (max-width: 400px) {
            #exampleModal .table-responsive  {overflow-x: hidden;}
            #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
        }
    .table > tbody > tr > td{
        padding: 6px 8px 6px 8px !important;
        vertical-align: middle;
    }
    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}
    .dataTables_length, .dataTables_info {width: 25%;}
    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}
    .dataTables_paginate{width: 50%;}
    @media (max-width:1199px) {
        .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
        .dataTables_paginate{width: 100%;}
    }
    @media (max-width:991px) {
        .box-tools > form {
            display: block;
            justify-content: center;
            flex-wrap: wrap;
        }
    }
    .table-responsive:has(#sampleTable4) {
        overflow-y: hidden;
    }
    @media (max-width:1105px) {
        .table-responsive:has(#sampleTable4) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#sampleTable4) table {
            display: block !important;
            overflow-x: auto !important;
        }
    }
    @media (max-width: 450px) {
        .dataTables_length, .dataTables_info {width: 100% !important;}
        .m-10 {
            margin-top: 30px;
        }
    }
    @media (max-width: 400px) {
        .dataTables_paginate.paging_input{white-space: wrap !important;}
        .dataTables_paginate.paging_input > span {margin-bottom: 10px;display: inline-block;}
    }
    @media screen and (max-width: 767px) {
        .dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_paginate{width: 100%; text-align:right;}
        div.dataTables_wrapper div.dataTables_length{text-align:left;}
    }
    @media screen and (max-width: 767px) {
        .table-responsive {
        width: 100%;
        margin-bottom: 15px;
        overflow-y: hidden;
        -ms-overflow-style: -ms-autohiding-scrollbar;
        border: none;
        }
    }
    @media (max-width:450px) {
        div.dataTables_wrapper div.dataTables_length {
        text-align: right;
        }
        }
</style>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1> Requests Logsheet<span style="float:right;">Agent</span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel" style="margin-top: 10px;box-shadow:none;">
            <div class="panel-body">
              <div class="">
              <div class="tabbable-custom nav-justified">

               <?php
                $req_recd = 'active';
                $req_sent = '';

                if (request('tab') == 'out') {
                    $req_recd = '';
                    $req_sent = 'active';
                }
            ?>
                <ul class="nav nav-tabs nav-tabs1 nav-justified otherTab" style="">
                    <li class="{{$req_recd}}"> <a href="#req_recd" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">Request Rec'd (In) </a> </li>
                    <li class="{{$req_sent}}"> <a href="#req_sent" data-toggle="tab" class="tab_click tab_border_bottom" aria-expanded="true">Request Sent (Out) </a> </li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane {{$req_recd}}" id="req_recd">
                    <div class="col-md-12">
                      
                      <div class="row">
                        @if ( session()->has('success') )
                        <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                        @endif
                        @if ( session()->has('error') )
                        <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                        @endif  
                      </div>
                      
                      <div class="clearfix"></div>
                    </div>
                    
                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable4">
                
                          <thead>
                            <tr>
                            <th style="text-align:center;">No</th>
                              <th style="text-align:center;">Date - Day - Time</th>
                              <th style="text-align:center;">Request From</th>
                              <th style="text-align:center;">Request To</th>
                              <th style="text-align:center;">Subject</th>
                              <th style="text-align:center;" class="noExport">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                            <?php 
                            $i = 1;
                            ?>
                              @foreach($requestsin as $req)  
                              <?php
                              if($req->request_from == 'Employee')
                              {
                                $sender = DB::table('employees')->where('id',$req->request_from_id)->first();
                                $sender_name = '<strong>Employee</strong>: '.$sender->fname.' '.$sender->lname;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>Employee</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                }
                              }
                              if($req->request_from == 'Agent')
                              {
                                $sender = DB::table('agents')->where('id',$req->request_from_id)->first();
                                $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->company_name;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->$sender->company_name;
                                }
                                
                              }
                              if($req->request_from == 'Member')
                              {
                                $sender = DB::table('customers')->where('id',$req->request_from_id)->first();
                                if ($sender) {
                                $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->lname;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                }
                              }else{
                                $sender_name = '<strong>Member</strong>: Not Found';
                              }
                            }
                              if($req->request_from == 'Admin')
                              {
                                $sender_name = '<strong>Admin</strong>';
                              }

                              if($req->request_to == 'Employee')
                              {
                                $receiver = DB::table('employees')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>Employee</strong>: '.$receiver->fname.' '.$receiver->lname;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>Employee</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;
                                }
                              }
                              if($req->request_to == 'Agent')
                              {
                                $receiver = DB::table('agents')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->company_name;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->company_name;
                                }
                                
                              }
                              if($req->request_to == 'Member')
                              {
                                $receiver = DB::table('customers')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>Member</strong>: '.$receiver->fname.' '.$receiver->lname;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>Member</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;
                                }
                              }
                              if($req->request_to == 'Admin')
                              {
                                $receiver_name = '<strong>Admin</strong>';
                              }
                              
                              ?>   
                              <tr>
                                <td style="text-align:center;">{{$i}}</td>  
                                <td>{{date('m/d/Y',strtotime($req->creattiondate))}} - {{$req->day}} - {{$req->time}}</td>    
                                <td>{!!$sender_name!!}</td> 
                                <td>{!!$receiver_name!!}</td> 
                                <td>{{ucfirst($req->subject)}}</td>   
                                <td style="text-align:center;"><a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getRequest({{ $req->id }});"><i class="fa fa-edit"></i></a></td>  
                              </tr>
                              <?php
                                $i++;
                              ?>
                              @endforeach
                          </tbody>
                          
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane {{$req_sent}}" id="req_sent">
                    <div class="col-md-12">
                      
                      <div class="row">
                        @if ( session()->has('success') )
                        <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>
                        @endif
                        @if ( session()->has('error') )
                        <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
                        @endif  
                      </div>
                      <div class="row">
                        
                      <div class="clearfix"></div>
                      
                      <div class="row">
                          <div class="col-md-2 pull-right-add" style="">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalRequestAdd"  class="btn btn-primary btn-block add_new_emp">Add Request</a>
                          </div>
                      </div>
                    </div>
                    
                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable5">
                
                          <thead>
                            <tr>
                            <th style="text-align:center;">No</th>
                              <th style="text-align:center;">Date - Day - Time</th>
                              <th style="text-align:center;">Request From</th>
                              <th style="text-align:center;">Request To</th>
                              <th style="text-align:center;">Subject</th>
                              <th style="text-align:center;" class="noExport">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                            <?php 
                            $i = 1;
                            ?>
                              @foreach($requestsout as $req)  
                              <?php
                              if($req->request_from == 'Employee')
                              {
                                $sender = DB::table('employees')->where('id',$req->request_from_id)->first();
                                $sender_name = '<strong>Employee</strong>: '.$sender->fname.' '.$sender->lname;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>Employee</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                }
                              }
                              if($req->request_from == 'Agent')
                              {
                                $sender = DB::table('agents')->where('id',$req->request_from_id)->first();
                                $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->company_name;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->company_name;
                                }
                                
                              }
                              if($req->request_from == 'Member')
                              {
                                $sender = DB::table('customers')->where('id',$req->request_from_id)->first();
                                $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->lname;
                                if($sender->mname)
                                {
                                  $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                }
                              }
                              if($req->request_from == 'Admin')
                              {
                                $sender_name = '<strong>Admin</strong>';
                              }

                              if($req->request_to == 'Employee')
                              {
                                $receiver = DB::table('employees')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>Employee</strong>: '.$receiver->fname.' '.$receiver->lname;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>Employee</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;
                                }
                              }
                              if($req->request_to == 'Agent')
                              {
                                $receiver = DB::table('agents')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->company_name;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->company_name;
                                }
                                
                              }
                              if($req->request_to == 'Member')
                              {
                                $receiver = DB::table('customers')->where('id',$req->request_to_id)->first();
                                $receiver_name = '<strong>Member</strong>: '.$receiver->fname.' '.$receiver->lname;
                                if($receiver->mname)
                                {
                                  $receiver_name = '<strong>Member</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;
                                }
                              }
                              if($req->request_to == 'Admin')
                              {
                                $receiver_name = '<strong>Admin</strong>';
                              }
                              
                              ?>   
                              <tr>
                                <td style="text-align:center;">{{$i}}</td>  
                                <td>{{date('m/d/Y',strtotime($req->creattiondate))}} - {{$req->day}} - {{$req->time}}</td>    
                                <td>{!!$sender_name!!}</td> 
                                <td>{!!$receiver_name!!}</td> 
                                <td>{{ucfirst($req->subject)}}</td>   
                                <td style="text-align:center;"><a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getRequest({{ $req->id }});"><i class="fa fa-edit"></i></a>
                                                    <form action="{{ route('agentrequest.destroy',$req->id) }}" method="post" style="display:none" id="delete-id-{{$req->id}}">
                                                    {{csrf_field()}} {{method_field('DELETE')}}
                                                    </form>
                                                    
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                        {event.preventDefault();document.getElementById('delete-id-{{$req->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>  
                              </tr>
                              <?php
                                $i++;
                              ?>
                              @endforeach
                          </tbody>
                          
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>  
            </div>
          </div>
        </div>    
      </div>
    </div>
  </div>
  <!-- Modal Request Start-->
  <div id="myModalRequestAdd" class="modal fade" role="dialog">
        <div class="modal-dialog" style="width:680px;">
            <form method="post" id="saveRequest" action="{{ route('agent.addRequest') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="width:770px; padding: 0 !important;">
                    <div class="modal-header icon-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Request Sent (Out) </h4>
                    </div>
                    <div class="modal-body" style="width:800px;">
                        <div style="max-width:700px; margin:0px auto;">
                            <div class="row mt-3" style="">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Date:</strong></label>
                                            <div class="col-md-5"
                                                style="padding-left:2px!important; padding-right:0px!important">
                                                <!--<input type="text" class="form-control effective_date2"/>-->
                                                <input type="text" name="date" id="date"
                                                    class="form-control" value="{{ date('m/d/Y') }}"
                                                    placeholder="Date" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3 text-right"
                                                style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>
                                            <div class="col-md-7"
                                                style="padding-right: 0px!important; padding-left: 0px;">
                                                <input type="text" name="day" id="day"
                                                    class="form-control" placeholder="Day"
                                                    value="{{ date('l') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3"><strong>Time:</strong></label>
                                            <div class="col-md-8" style="width: 174px;">
                                                <input type="text" name="time" id="time"
                                                    class="form-control" value="{{ date('g:i a') }}"
                                                    placeholder="Time" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group{{ $errors->has('type_user_add') ? ' has-error' : '' }}  col-md-12">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right"
                                            style="width:100px;"><strong>Select:</strong> <span class="star-required"></span></label>
                                          <div class="col-md-4">
                                            <div class="">
                                                <select class="form-control fsc-input" name="type_user_add"
                                                    id="type_user_add" required>
                                                    <option value="">Select</option>
                                                    <option>EE-User</option>
                                                    <option>Customer</option>
                                                    <option>Agent/Agency</option>
                                                </select>
                                            </div>
                                            @if ($errors->has('type_user_add'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('type_user_add') }}</strong>
                                                </span>
                                            @endif
                                        </div> 
                                          <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>                                       
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="employeeuserid_add" style="display:none">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>EE-User:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <select class="form-control select2" name="employeeuserid"> 
                                            <option value="">Select</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}">{{ $employee->fname }}
                                                    {{ $employee->mname }} {{ $employee->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                      <div class="col-lg-1 purchase_estimate_date-asteriskemployeeuserid_add error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            </div>

                            <div class="form-group" id="customerid_add" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Customer:</strong> <span class="star-required"></span></label>
                                      <div class="col-md-5">
                                        <select class="form-control select2" name="customerid">
                                            <option value="">Select</option>
                                            @foreach ($members as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                    {{ $customer->mname }} {{ $customer->lname }}</option>
                                            @endforeach
                                        </select>
                                      </div>
                                        <div class="col-lg-1 purchase_estimate_date-asteriskcustomerid_add error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            </div>

                            <div class="form-group" id="agentbrokerid_add" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent
                                            / Broker:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <select class="form-control select2" name="agentbrokerid">
                                            <option value="">Select</option>
                                            @foreach ($agents as $agent)
                                            @if(!empty($agent->company_name))
                                                <option value="{{ $agent->id }}">{{$agent->company_name}}</option>
                                            @endif
                                            @endforeach
                                        </select>
                                    </div>
                                      <div class="col-lg-1 purchase_estimate_date-asteriskagentbrokerid_add error " style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-10">
                                        <textarea rows="3" cols="12" class="form-control" name="subject"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                              <div class="row">
                                  <label class="control-label col-md-3"
                                      style="width:100px; text-align:right; padding-left:0px!important;"><strong>Details:</strong></label>
                                  <div class="col-md-10">
                                      <textarea rows="3" cols="12" class="form-control" name="details" style="height:60px !important"></textarea>
                                  </div>
                              </div>
                            </div>

                            <div class="form-group">
                              <div class="row">
                                  <label class="control-label col-md-3"
                                      style="width:100px; text-align:right; padding-left:0px!important;"><strong>Instructions:</strong></label>
                                  <div class="col-md-10">
                                      <textarea rows="3" cols="12" class="form-control" name="instructions" style="height:60px !important"></textarea>
                                  </div>
                              </div>
                            </div>

                            <div class="form-group">
                              <div class="row">
                              <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Attachment:</strong></label>
                                  <div class="col-md-10">
                                    <label for="attachment"  style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                        Browse for File <input type="file" accept="application/pdf,image/png,image/jpg" onchange="pressedfed_file()" class="form-control" id="attachment" name="attachment" placeholder="" style="visibility:hidden;position: absolute; top:0px;">
                                    </label>                                                
                                    <span id="photo_file1"></span>                                      
                                  </div>
                              </div>
                            </div>

                            <!-- <div class="form-group">
                              <div class="row">
                                <div class="col-md-12 col-md-offset-2" style="margin-left:26%">
                                    <div class="col-md-2" style="width:21.666667%">
                                        <input class="btn_new_save btn-primary1" id="recInserts" type="submit"
                                            name="submit" value="Save">
                                    </div>
                                    <div class="col-md-2" style="width:21.666667%">
                                        <a class="btn_new_cancel" style="width:100%" data-dismiss="modal">Cancel</a>
                                    </div>
                                  </div>
                              </div>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-box">
                            <ul>
                                <li><input class="btn_new_save " id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;"></li>
                                <li><a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a></li>
                            </ul>
                        </div>

                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

                    </div>
                </div>

            </form>
        </div>
    </div>
    <div id="myModalRequestedit" class="modal fade" role="dialog" style="z-index: 1050;">
        <div class="modal-dialog" style="width:900px;">
            <form method="post" id="updateRequest" action="{{ route('agent.updateRequest') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="cs_id" id="request_id" value="">
                <!-- Modal content-->
                <div class="modal-content" style="width:900px;">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Edit Request</h4>
                    </div>
                    <div class="modal-body" style="width:900px;">
                        <div style="max-width:700px; margin:0px auto;">
                            <div class="row mt-3" style="margin-top:20px;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-5 text-right"
                                                style="padding-right:28px!important;"><strong>Date:</strong></label>
                                            <div class="col-md-5"
                                                style="padding-left:2px!important; padding-right:0px!important">
                                                <!--<input type="text" class="form-control effective_date2"/>-->
                                                <input type="text" name="date" id="con_date"
                                                    class="form-control" value="{{ date('m/d/Y') }}"
                                                    placeholder="Date" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3 text-right"
                                                style="padding-left: 0px; padding-right: 25px!important;"><strong>Day:</strong></label>
                                            <div class="col-md-7"
                                                style="padding-right: 0px!important; padding-left: 0px;">
                                                <input type="text" name="day" id="con_day"
                                                    class="form-control" placeholder="Day"
                                                    value="{{ date('l') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="row">
                                            <label class="control-label col-md-3"><strong>Time:</strong></label>
                                            <div class="col-md-8" style="width: 174px;">
                                                <input type="text" name="time" id="con_time"
                                                    class="form-control" value="{{ date('g:i a') }}"
                                                    placeholder="Time" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                  <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5">
                                    <div class="row">
                                        <label class="control-label col-md-3 text-right"
                                          style="width:100px;"><strong>Select:</strong> <span class="star-required">*</span></label>
                                        <div class="col-md-8">
                                            <div class="">
                                              <select class="form-control fsc-input type_users" name="edittype_user_edit_request"
                                                  id="edittype_user_edit_request" style="pointer-events:none;appearance:none;">
                                                  <option>Select</option>
                                                  <option value="EE-User">Employee / User</option>
                                                  <option value="Insurance Company">Insurance Company</option>
                                                  <option value="Customer">Customer</option>
                                                  <option value="Agent/Agency">Agent / Agency</option>
                                              </select>
                                            </div>
                                          @if ($errors->has('type_user'))
                                              <span class="help-block">
                                                  <strong>{{ $errors->first('type_user') }}</strong>
                                              </span>
                                          @endif
                                        </div>
                                    </div>
                                  </div>
                              </div>

                            <div class="form-group" id="employeeuserid_ins" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>EE-User:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="editemployeeuserid" id="editemployeeuserid"
                                            style="pointer-events:none;appearance:none;">
                                            <option value="">Select</option>
                                            @foreach ($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->fname }}
                                                    {{ $emp->mname }} {{ $emp->lname }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                </div>
                            </div>
                            
                            <div class="form-group" id="customerid_ins" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"
                                        style="width:100px;"><strong>Customer:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-5">
                                        <select class="form-control" id="editcustomerid" name="editcustomerid" style="pointer-events:none;appearance:none;">
                                            <option value="">Select</option>
                                            @foreach ($members as $customer)
                                                <option value="{{ $customer->id }}">{{ $customer->fname }}
                                                    {{ $customer->mname }} {{ $customer->lname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="form-group" id="agentbrokerid_ins" style="display:none;">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Agent
                                            / Agency:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-5">
                                        <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" style="pointer-events:none;appearance:none;">
                                            <option value="">Select</option>
                                            @foreach ($agents as $agent)
                                                <option value="{{ $agent->id }}">{{$agent->company_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Subject:</strong> <span class="star-required">*</span></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="subject_edit" name="subject" required></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"
                                        style="width:100px; text-align:right; padding-left:0px!important;"><strong>Detail:</strong></label>
                                    <div class="col-md-9">
                                        <textarea rows="3" cols="12" class="form-control" id="details_edit" name="details" style="height:60px !important"></textarea>

                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                              <div class="row">
                                  <label class="control-label col-md-3"
                                      style="width:100px; text-align:right; padding-left:0px!important;"><strong>Instructions:</strong></label>
                                  <div class="col-md-10">
                                      <textarea rows="3" cols="12" class="form-control" name="instructions" id="instructions_edit" style="height:60px !important"></textarea>
                                  </div>
                              </div>
                            </div>

                            <div class="form-group">
                              <div class="row">
                              <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Attachment:</strong></label>
                                  <div class="col-md-10">
                                    <label for="attachment_edit"  style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">
                                        Browse for File <input type="file" accept="application/pdf,image/png,image/jpg" onchange="pressedfed_file1()" class="form-control" id="attachment_edit" name="attachment_edit" placeholder="" style="visibility:hidden;position: absolute; top:0px;">
                                    </label>        
                                    <input type="hidden" name="old_attachment" id="old_attachment">                                        
                                    <span id="photo_file2"></span>   
                                    <a target="_blank" href="#" style="display:none" id="attachmentFile"></a>                             
                                  </div>
                              </div>
                            </div>

                            <div class="form-group">
                                <div class="row" >
                                  <div class="col-md-12 col-md-offset-3" style="margin-left:26%">
                                      <div class="col-md-2" style="width:21.666667%">
                                          <input class="btn_new_save" id="recInserts" type="submit"
                                              name="submit" value="Save">
                                      </div>
                                      <div class="col-md-2" style="width:21.666667%">
                                          <a class="btn_new_cancel" style="width:100%" data-dismiss="modal">Cancel</a>
                                      </div>
                                  </div>
                                </div>
                            </div>


                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
    <!-- Modal Request End-->
    <script>
window.pressedfed_file = function(){
    var b = document.getElementById('attachment');
    if(b.value == "")
    {
        tax_fed_file12.innerHTML = "Choose file";
        $("#photo_file1").html('Choose file');
    }
    else
    {
        var theSplit = b.value.split('\\');
        $("#photo_file1").html(theSplit[theSplit.length-1]);
    }
};
window.pressedfed_file1 = function(){
    var b = document.getElementById('attachment_edit');
    if(b.value == "")
    {
        tax_fed_file12.innerHTML = "Choose file";
        $("#photo_file2").html('Choose file');
    }
    else
    {
        var theSplit = b.value.split('\\');
        $("#photo_file2").html(theSplit[theSplit.length-1]);
    }
};
function getRequest(id) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type: "post",
        url: "{{ route('agent.editRequest') }}",
        data: {
            id: id
        },
        success: function(data) {
            var date = data['creattiondate'].split('-');
            var con_date = date[1]+'/'+date[2]+'/'+date[0];
            $('#con_date').val(con_date);
            $('#con_day').val(data['day']);
            $('#con_time').val(data['time']);
            $("#conrelatedname_edit_conversation option[value='" + data['conrelatedname'] + "']").prop(
                "selected", true);
            $('#subject_edit').val(data['subject']);
            $('#details_edit').val(data['details']);
            $('#instructions_edit').val(data['instructions']);
            if(data['attachment'])
            {
              $('#old_attachment').val(data['attachment']);
              var href = "{{URL::asset('attachment/').'/'}}"+data['attachment'];
              $('#attachmentFile').text(data['attachment']);
              $('#attachmentFile').attr('href',href);
              $('#attachmentFile').show();
            }
            $('#request_id').val(data['id']);
              if(data['employeeuserid'])
              {
                $('#employeeuserid_ins').show();
              }
            $('#editemployeeuserid').val(data['employeeuserid']);
            if(data['customerid'])
              {
                $('#customerid_ins').show();
              }
            $('#editcustomerid').val(data['customerid']);
            $('#editagentbrokerid').val(data['agentbrokerid']);
            if(data['agentbrokerid'])
              {
                $('#agentbrokerid_ins').show();
              }
            $('#edittype_user_edit_request').val(data['type_user']);
            $('#myModalRequestedit').modal('show');
        }
    });
}

    $(document).ready(function() {
      $('#saveRequest').validate({
        rules: {
            type_user_add: {
                required: true
            },
            employeeuserid:{
            required: function() {
                if($('#type_user_add').val() == 'EE-User')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           customerid:{
            required: function() {
                if($('#type_user_add').val() == 'Customer')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           agentbrokerid:{
            required: function() {
                if($('#type_user_add').val() == 'Agent/Agency')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
        },
        messages: {
            type_user_add: {
                required: "This field is required."
            },
            employeeuserid: {
                required: "This field is required."
            },
            customerid: {
                required: "This field is required."
            },
            agentbrokerid: {
                required: "This field is required."
            },
        },
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
            error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
            error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
            error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
            error.appendTo(element.parent().parent());
            }
            else {
            error.insertAfter(element);
            }
        }
    });
      $('#updateRequest').validate({
        rules: {
            edittype_user_edit_request: {
                required: true
            },
            subject: {
                required: true
            },
            editemployeeuserid:{
            required: function() {
                if($('#edittype_user_edit_request').val() == 'EE-User')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           editcustomerid:{
            required: function() {
                if($('#edittype_user_edit_request').val() == 'Customer')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
           editagentbrokerid:{
            required: function() {
                if($('#edittype_user_edit_request').val() == 'Agent/Agency')
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
           },
        },
        messages: {
            edittype_user_edit_request: {
                required: "This field is required."
            },
            subject: {
                required: "This field is required."
            },
            editemployeeuserid: {
                required: "This field is required."
            },
            editcustomerid: {
                required: "This field is required."
            },
            editagentbrokerid: {
                required: "This field is required."
            },
        },
        errorPlacement: function (error, element) {
            if(element.hasClass('select2') && element.next('.select2-container').length) {
            error.insertAfter(element.next('.select2-container'));
            } else if (element.parent('.input-group').length) {
            error.insertAfter(element.parent());
            }
            else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {
            error.insertAfter(element.parent().parent());
            }
            else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {
            error.appendTo(element.parent().parent());
            }
            else {
            error.insertAfter(element);
            }
        }
    });
      $('.select2').select2();
      $('#type_user_edit_conversation').on('change', function() {
          //otherid,insurancecompanyid,employeeuserid,vendorid
          //Client,EE-User,Vendor,Other
          var thisss = $('#type_user_edit_conversation').val();
          //  alert(thisss);
          if (thisss == 'EE-User') {
              //  alert(thisss);
              $('#employeeuserid_ins').show();
              $('#agentbrokerid_ins').hide();
              $('#customerid_ins').hide();
          } else if (thisss == 'Agent/Agency') {
              $('#employeeuserid_ins').hide();
              $('#agentbrokerid_ins').show();
              $('#customerid_ins').hide();
          } else if (thisss == 'Customer') {
              $('#employeeuserid_ins').hide();
              $('#agentbrokerid_ins').hide();
              $('#customerid_ins').show();
          }
      });


      $('#type_user_add').on('change', function() {
          //otherid,insurancecompanyid,employeeuserid,vendorid
          //Client,EE-User,Vendor,Other
          var thisss = $('#type_user_add').val();
          //  alert(thisss);
          if (thisss == 'EE-User') {
              $('#employeeuserid_add').show();
              $('#agentbrokerid_add').hide();
              $('#customerid_add').hide();
          } else if (thisss == 'Agent/Agency') {
              $('#employeeuserid_add').hide();
              $('#agentbrokerid_add').show();
              $('#customerid_add').hide();
          } else if (thisss == 'Customer') {
              $('#employeeuserid_add').hide();
              $('#agentbrokerid_add').hide();
              $('#customerid_add').show();
          }
      });
  });
      $(document).ready(function() {
        var table = $('#sampleTable4').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,5]
        }
     ],
        "order": [[ 1, 'desc' ]],
        buttons: [
                        {
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'print',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

    } );
        var table1 = $('#sampleTable5').DataTable( {
        dom: 'Bfrtip',
        "oLanguage": { "sSearch": "Search" },
        "columnDefs": [ {
            "searchable": true,
            "orderable": true,
            "targets": [1,2,3,4]
        },
        {
            "searchable": false,
            "orderable": false,
            "targets": [0,5]
        }
     ],
        "order": [[ 1, 'desc' ]],
        buttons: [
                        {
                            extend: 'copyHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_copy.png') }}">',
                            titleAttr: 'Copy',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                            titleAttr: 'Excel',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                            titleAttr: 'CSV',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_pdf.png') }}">',
                            titleAttr: 'PDF',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        },
                        {
                            extend: 'print',
                            text: '<img src="{{ s3_public_url('admincss/img/icon_print.png') }}">',
                            titleAttr: 'Print',
                            exportOptions: {
                                columns: "thead th:not(.noExport)"
                            }
                        }
                    ]

    } );

    table.on( 'order.dt search.dt', function () {

table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {



cell.innerHTML = i + 1;

table.cell(cell).invalidate('dom'); 

} );

} ).draw();
    table1.on( 'order.dt search.dt', function () {

table1.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {



cell.innerHTML = i + 1;

table1.cell(cell).invalidate('dom'); 

} );

} ).draw();
    var _val = 'New';
    table.columns(6).search(_val).draw();
    $("#choice").on("change",function(){
         var _val = $(this).val();
         table.columns().search('').draw(); 

         if(_val == 'New'){ 
           table.columns(6).search(_val).draw();
         }

         else{
           table.columns(6).search(_val).draw();  
         }
       }) ;
       $('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

        } );
      });

      function filterGlobal () {

$('#sampleTable4').DataTable().search(

  $('#global_filter').val(),
  ).draw();

}
    </script> 

    <script type="text/javascript">
      $('#type_user_add').change(function(e) {
    $('.purchase_estimate_date-asterisktype_user_add').hide();
  });
      $('#employeeuserid_add').change(function(e) {
    $('.purchase_estimate_date-asteriskemployeeuserid_add').hide();
  });
      $('#customerid_add').change(function(e) {
    $('.purchase_estimate_date-asteriskcustomerid_add').hide();
  });
      $('#agentbrokerid_add').change(function(e) {
    $('.purchase_estimate_date-asteriskagentbrokerid_add').hide();
  });
    </script>

@endsection()