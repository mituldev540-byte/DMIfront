@extends('employee.employeelayouts.app')

@section('main-content')

<style>
    td .btn-view-edit > i {
        border: 1px solid #3db0e1;
        color: #3db0e1;
        height: 27px;
        width: 27px;
        line-height: 1.5;
        transition: all 0.2s;
        border-radius: 3px;
        text-align: center;
        margin: 0;
        background: none;
        /* vertical-align: middle; */
    }
    a i.fa.fa-edit:hover, button i.fa.fa-edit:hover {
        background: #3db0e1 !important;
        color: #fff !important;
    }
    a i.fa.fa-trash:hover, button i.fa.fa-trash:hover {
        background: #d00b0b !important;
        color: #fff !important;
    }
.select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 2px solid #29abe2;
    border-radius: 0;
}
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

    .fa-edit{

        color: #3db0e1!important;

    }

    .fa-trash{

        color: #ef1010!important;

    }

    .dt-buttons {

    z-index:11111;

    }

    .nav>li>a:focus, .nav>li>a:hover {

        background-color:#075387 !important;

        color:white !important;

    }

    .select2-container {

        width:100% !important;

    }

    #sampleTable5_wrapper > .dt-buttons {
        margin-right: 120px;
    }

    /* === */

    .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
    table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

    .add-btns {position: absolute;right: 0px;top: 3px;}
    div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;}
    .dt-buttons {position: relative;z-index: 1;margin-bottom: 10px;}
    .table-responsive{width: 100%;}
    div.dataTables_wrapper div.dataTables_filter input{width: 100% !important;}
    div.dataTables_wrapper div.dataTables_filter label{display: flex; align-items: center;}
    .select2-container .select2-selection--single{height: unset;}
    #myModalRequestAdd .form-group > label,#myModalRequestedit .form-group > label {padding-right: 0;}
    .tabbable-custom > ul {display: flex;align-items: center;flex-wrap: wrap;row-gap: 5px;}
    .tabbable-custom > ul > li{width: calc(50%) !important;}

    @media (max-width:1024px) {
        .add-btns {position: unset;float: right;margin-right: 15px;margin-bottom: 10px;}
        .table-box {margin-top: 10px;}
    }

    @media (max-width: 991px) {
        #myModalRequestAdd .form-group > label {text-align: left !important;padding-left: 15px;}
        #myModalRequestAdd .form-group > label, #myModalRequestedit .form-group > label{text-align: left !important; padding-left: 15px !important; margin-bottom: 5px;}
        .tab-content .table-responsive {overflow-x: hidden;}
        .tab-content .table-responsive table {display: block; overflow-x: auto;}
    }

    @media (max-width: 600px) {
        .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}
        .add-btns > a{display: inline-block; max-width: 150px ;}
        div.dataTables_wrapper div.dataTables_filter{width: auto;}
    }
    @media (max-width: 480px) {
        .tabbable-custom > ul > li {width: calc(100%) !important;}
    }

</style>
<style>
    .panel .panel-body {
    padding: 10px !important;
}
    section.content-header {
        background: #fafbfc!important;
        color: #6c757d!important;
    }
    section.content-header {
        margin-top: 0 !important;
    }
    section.content-header {
        margin-top: 0 !important;
    }
    section.content-header {
        display: inline-block;
        /* background: #dae8f9 !important; */
        border: 2px solid #075387 !important;
        border-left: none !important;
        border-right: none !important;
        text-align: center;
        /* margin-top: -10px !important; */
        color: #222!important;
        width: 100%;
    }
    .content-header>h1 {
        margin: 0;
        font-size: 24px;
    }
</style>
    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h3> Requests Logsheet<span style="float:right;">Employee</span></h3>

      </section>

      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body">

              <div class="">

              <div class="tabbable-custom nav-justified">



                <?php

                 $req_recd = 'active';
                    $req_sent = '';

                    if (request('tab') === 'out') {
                        $req_recd = '';
                        $req_sent = 'active';
                    }

                  ?>

                  <ul class="nav nav-tabs nav-tabs1 nav-justified otherTab"

                      style="padding-bottom: 7px ;">

                      <li class="{{$req_recd}}"> <a href="#req_recd" data-toggle="tab"

                              class="tab_click tab_border_bottom" aria-expanded="true">

                              Request Rec'd (In) </a> </li>

                      <li class="{{$req_sent}}"> <a href="#req_sent" data-toggle="tab"

                              class="tab_click tab_border_bottom" aria-expanded="true">

                              Request Sent (Out) </a> </li>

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

                              <th style="text-align:center;min-width: 65px;" class="noExport">Action</th>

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

                              if ($req->request_from == 'Agent') {
                                $sender = DB::table('agents')->where('id', $req->request_from_id)->first();

                                if ($sender) { 
                                    $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->fname.' '.$sender->lname;

                                    if ($sender->mname) {
                                        $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                    }
                                } else {
                                    $sender_name = 'Unknown Sender'; 
                                }
                            }


                              if($req->request_from == 'Member')

                              {

                                $sender = DB::table('customers')->where('id',$req->request_from_id)->first();

                                if($sender){

                                $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->lname;

                                if($sender->mname)

                                {

                                  $sender_name = '<strong>Member</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;
                                }

                                }else{
                                   $sender_name = 'Unknown Sender'; 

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

                                $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->fname.' '.$receiver->lname;

                                if($receiver->mname)

                                {

                                  $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;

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

                        <!-- <div class="row">
                            <div class="clearfix"></div>
                            <div class="row">

                                <div class="col-md-2 pull-right-add" style="">

                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalRequestAdd"  class="btn btn-primary btn-block add_new_emp">Add Request</a>

                                </div>
                            </div>
                        </div> -->

                        <div class="col-md-12 top-box" style="position: relative; z-index:1;">   
                            <div class="add-btns">
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalRequestAdd"  class="btn btn-primary btn-block add_new_emp">Add Request</a>
                            </div>
                        </div>

                        <div class="col-md-12 table-box px-0">
                            <div class="table-responsive">

                                <table class="table table-hover table-bordered" id="sampleTable5">

                        

                                <thead>

                                    <tr>

                                    <th style="text-align: center;width: 22px;">No</th>

                                    <th style="text-align: center;width: 180px;">Date - Day - Time</th>

                                    <th style="text-align: center;width: 200px;">Request From</th>

                                    <th style="text-align: center;width: 200px;">Request To</th>

                                    <th style="text-align: center;width: 245px;">Subject</th>

                                    <th style="text-align: center;width: 55px;" class="noExport">Action</th>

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

                                        $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->fname.' '.$sender->lname;

                                        if($sender->mname)

                                        {

                                        $sender_name = '<strong>'.ucfirst($sender->usertype).'</strong>: '.$sender->fname.' '.$sender->mname.' '.$sender->lname;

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

                                        $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->fname.' '.$receiver->lname;

                                        if($receiver->mname)

                                        {

                                        $receiver_name = '<strong>'.ucfirst($receiver->usertype).'</strong>: '.$receiver->fname.' '.$receiver->mname.' '.$receiver->lname;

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

                                        <td style="text-align:center;">{{date('m/d/Y',strtotime($req->creattiondate))}} - {{$req->day}} - {{$req->time}}</td>    

                                        <td>{!!$sender_name!!}</td> 

                                        <td>{!!$receiver_name!!}</td> 

                                        <td>{{ucfirst($req->subject)}}</td>   

                                        <td style="text-align:center;"><a class="btn-action btn-view-edit" href="javascript:void(0)" onclick="getRequest({{ $req->id }});"><i class="fa fa-edit"></i></a>

                                                            <form action="{{ route('employeerequest.destroy',$req->id) }}" method="post" style="display:none" id="delete-id-{{$req->id}}">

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

        <div class="modal-dialog" style="max-width:700px;width:100%;">

            <form method="post" id="saveRequest" action="{{ route('employee.addRequest') }}"

                class="form-horizontal" enctype="multipart/form-data">

                {{ csrf_field() }}



                <!-- Modal content-->

                <div class="modal-content" >

                    <div class="modal-header icon-header">

                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                        <h4 class="modal-title">Request Sent (Out)</h4>

                    </div>

                    <div class="modal-body" style="width:100%;">

                        <div style="max-width:700px; margin:0px auto;">

                            <div class="form-group mt-3">
                                  
                                <label class="control-label col-md-2 col-xs-12 text-right ws-n" ><strong>Date :</strong></label>

                                <div class="col-md-3 col-xs-4" >

                                    <!--<input type="text" class="form-control effective_date2"/>-->

                                    <input type="text" name="date" id="date"

                                        class="form-control" value="{{ date('m/d/Y') }}"

                                        placeholder="Date" readonly>

                                </div>

                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"  style="padding-right: 15px;"><strong>Day :</strong></label>

                                <div class="col-md-2 col-xs-4 pl-0">

                                    <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{ date('l') }}" readonly  style="padding-right:0;">

                                </div>

                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time :</strong></label>

                                <div class="col-md-2 col-xs-4" >

                                    <input type="text" name="time" id="time" class="form-control" value="{{ date('g:i a') }}"placeholder="Time" readonly style="padding-right: 0;"> 

                                </div>
                               
                            </div>


                            <div class="form-group{{ $errors->has('type_user_add') ? ' has-error' : '' }} ">
                                <label class="control-label col-md-2 text-right ws-n" ><strong>Select :</strong> <span class="star-required"></span></label>

                                <div class="col-md-6">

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
                                <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>                                      

                            </div>

                            <div class="form-group" id="employeeuserid_add" style="display:none">
                                <label class="control-label col-md-2 text-right ws-n "><strong>EE-User :</strong> <span class="star-required"></span></label>

                                <div class="col-md-9">

                                    <select class="form-control select2" name="employeeuserid">

                                        <option value="">Select</option>

                                        @foreach ($employees as $employee)

                                            <option value="{{ $employee->id }}">{{ $employee->fname }}

                                                {{ $employee->mname }} {{ $employee->lname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="col-lg-1 purchase_estimate_date-asteriskemployeeuserid_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

                            </div>



                            <div class="form-group" id="customerid_add" style="display:none;">

                                <label class="control-label col-md-2 text-right ws-n" ><strong>Customer :</strong> <span class="star-required"></span></label>

                                <div class="col-md-9">

                                    <select class="form-control select2" name="customerid">

                                        <option value="">Select</option>

                                        @foreach ($members as $customer)

                                            <option value="{{ $customer->id }}">{{ $customer->fname }}

                                                {{ $customer->mname }} {{ $customer->lname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                                    <div class="col-lg-1 purchase_estimate_date-asteriskcustomerid_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 


                            </div>



                            <div class="form-group" id="agentbrokerid_add" style="display:none;">
                                    <label class="control-label col-md-2 text-right ws-n"  ><strong>Agent / Broker :</strong> <span class="star-required"></span></label>

                                    <div class="col-md-9">

                                        <select class="form-control select2" name="agentbrokerid">

                                            <option value="">Select</option>

                                            @foreach ($agents as $agent)
                                                @if(!empty($agent->fname) || !empty($agent->lname))
                                                    <option value="{{$agent->id}}">{{$agent->fname}} {{$agent->mname}} {{$agent->lname}}</option>
                                                @endif

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-lg-1 purchase_estimate_date-asteriskagentbrokerid_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div> 

                            </div>



                            <div class="form-group">
                                    <label class="control-label col-md-2 ws-n" ><strong>Subject :</strong> <span class="star-required"></span></label>

                                    <div class="col-md-9">

                                        <textarea rows="3" cols="12" class="form-control" name="subject"></textarea>

                                    </div>

                            </div>



                            <div class="form-group">
                                  <label class="control-label col-md-2 ws-n" ><strong>Details :</strong></label>

                                  <div class="col-md-9">

                                      <textarea rows="3" cols="12" class="form-control" name="details" style="height:60px !important"></textarea>

                                  </div>
                            </div>



                            <div class="form-group">
                                  <label class="control-label col-md-2 ws-n"><strong>Instructions :</strong></label>

                                  <div class="col-md-9">

                                      <textarea rows="3" cols="12" class="form-control" name="instructions" style="height:60px !important"></textarea>

                                  </div>
                            </div>



                            <div class="form-group">
                                <label class="control-label col-md-2 ws-n" ><strong>Attachment :</strong></label>

                                <div class="col-md-9">

                                    <label for="attachment"  style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                        Browse for File <input type="file" accept="application/pdf,image/png,image/jpg" onchange="pressedfed_file()" class="form-control" id="attachment" name="attachment" placeholder="" style="visibility:hidden;position: absolute; top:0px;">

                                    </label>                                                

                                    <span id="photo_file1" style="margin-left: 10px;"></span>                                      

                                </div>
                            </div>



                            <div class="form-group">
                                <div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save btn-primary1" id="recInserts" type="submit"name="submit" value="Save"></li>
                                            <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                                        </ul>
                                    </div>
                                </div>                             

                            </div>

                        </div>

                    </div>

                </div>



            </form>

        </div>

    </div>

    <div id="myModalRequestedit" class="modal fade" role="dialog" style="z-index: 1050;">

        <div class="modal-dialog" style="max-width:700px;width:100%;">

            <form method="post" id="updateRequest" action="{{ route('employee.updateRequest') }}"

                class="form-horizontal" enctype="multipart/form-data">

                {{ csrf_field() }}

                <input type="hidden" name="cs_id" id="request_id" value="">

                <!-- Modal content-->

                <div class="modal-content" >

                    <div class="modal-header">

                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                        <h4 class="modal-title">Edit Request</h4>

                    </div>

                    <div class="modal-body" style="width:100%;">

                        <div>

                            <div class="form-group mt-3" >
                                <label class="control-label col-md-2 col-xs-12 text-right ws-n"><strong>Date :</strong></label>

                                <div class="col-md-3 col-xs-4">

                                    <!--<input type="text" class="form-control effective_date2"/>-->

                                    <input type="text" name="date" id="con_date" class="form-control" value="{{ date('m/d/Y') }}" placeholder="Date" readonly>

                                </div>

                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"  style="padding-right: 15px;"><strong>Day :</strong></label>

                                <div class="col-md-2 col-xs-4 pl-0">

                                    <input type="text" name="day" id="con_day"class="form-control" placeholder="Day"value="{{ date('l') }}" readonly style="padding-right: 0;"> 

                                </div>

                                <label class="control-label col-md-1 col-xs-12 text-right px-0 ws-n"><strong>Time :</strong></label>

                                <div class="col-md-2 col-xs-4" >

                                    <input type="text" name="time" id="con_time" class="form-control" value="{{ date('g:i a') }}" placeholder="Time" readonly  style="padding-right: 0;">

                                </div>

                            </div>

                            <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}">

                                <label class="control-label col-md-2 ws-n"><strong>Select :</strong> </label>

                                <div class="col-md-6">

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

                            <div class="form-group" id="employeeuserid_ins" style="display:none;">

                                <label class="control-label col-md-2 ws-n" ><strong>EE-User :</strong> </label>

                                <div class="col-md-9">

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

                            <div class="form-group" id="customerid_ins" style="display:none;">


                                <label class="control-label col-md-2 ws-n" ><strong>Customer :</strong></label>

                                <div class="col-md-9">

                                    <select class="form-control" id="editcustomerid" name="editcustomerid" style="pointer-events:none;appearance:none;">

                                        <option value="">Select</option>

                                        @foreach ($members as $customer)

                                            <option value="{{ $customer->id }}">{{ $customer->fname }}

                                                {{ $customer->mname }} {{ $customer->lname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>

                            <div class="form-group" id="agentbrokerid_ins" style="display:none;">


                                <label class="control-label col-md-2 ws-n"><strong>Agent / Agency :</strong> </label>

                                <div class="col-md-9">

                                    <select class="form-control" name="editagentbrokerid" id="editagentbrokerid" style="pointer-events:none;appearance:none;">

                                        <option value="">Select</option>

                                        @foreach ($agents as $agent)

                                            <option value="{{ $agent->id }}">{{ $agent->fname }}

                                                {{ $agent->mname }} {{ $agent->lname }}</option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>

                            <div class="form-group">

                                <label class="control-label col-md-2 ws-n"><strong>Subject :</strong> </label>

                                <div class="col-md-9">

                                    <textarea rows="3" cols="12" class="form-control" id="subject_edit" name="subject" required></textarea>

                                </div>
                            </div>

                            <div class="form-group">

                                <label class="control-label col-md-2 ws-n" ><strong>Detail :</strong></label>

                                <div class="col-md-9">

                                    <textarea rows="3" cols="12" class="form-control" id="details_edit" name="details" style="height:60px !important"></textarea>
                                </div>

                            </div>



                            <div class="form-group">

                                <label class="control-label col-md-2 ws-n" ><strong>Instructions :</strong></label>

                                <div class="col-md-9">

                                    <textarea rows="3" cols="12" class="form-control" name="instructions" id="instructions_edit" style="height:60px !important"></textarea>

                                </div>
                            </div>

                            <div class="form-group">

                              <label class="control-label col-md-2 ws-n"><strong>Attachment :</strong></label>

                                <div class="col-md-9">

                                    <label for="attachment_edit"  style="background-color: #0f5387; padding: 7px !important; color: #fff; border-radius: 4px; cursor:pointer;">

                                        Browse for File <input type="file" accept="application/pdf,image/png,image/jpg" onchange="pressedfed_file1()" class="form-control" id="attachment_edit" name="attachment_edit" placeholder="" style="visibility:hidden;position: absolute; top:0px;">

                                    </label>        

                                    <input type="hidden" name="old_attachment" id="old_attachment">                                        

                                    <span id="photo_file2" style="margin-left: 10px;"></span>   

                                    <a target="_blank" href="#" style="display:none" id="attachmentFile"></a>                             

                                </div>

                            </div>

                            <div class="form-group">

                                <div class="col-xs-12">
                                    <div class="btn-box">
                                        <ul>
                                            <li><input class="btn_new_save" id="recInserts" type="submit"name="submit" value="Save" style="margin-bottom: 0;"></li>
                                            <li><a class="btn_new_cancel" data-dismiss="modal"  style="margin-bottom: 0;">Cancel</a></li>
                                        </ul>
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

        url: "{{ route('employee.editRequest') }}",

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

                extend:    'copyHtml5',

                text:      '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',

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

        "order": [[ 1, 'asc' ]],

        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="{{ asset('/public/admincss/img/icon_copy.png') }}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_xlsx.png') }}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_csv.png') }}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Messages(In)',

                text:      '<img src="{{ asset('/public/admincss/img/icon_pdf.png') }}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{ asset('/public/admincss/img/icon_print.png') }}">',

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

<script>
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