@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
.container-fluid {
    /* padding: 0px !important; */
    padding-right: 15px !important;
    padding-left: 15px !important;
}
  /* ====== */
  .panel .panel-body {
    padding: 5px !important;
    padding-top: 10px !important;
}
  .help-block strong {

            color: #bd2626;

        }



        .help-block {

            color: #bd2626;

        }



        .nav-tabs.nav-justified>li {

            display: inline-block;

            width: 20%;

        }

        .nav-justified{

            display: flex;

            justify-content: space-between;

            flex-wrap: wrap;

        }

        .form-tab label{

            padding: 0px 0px !important;

        }

        .input-symbol-percent {

            position: relative;

        }

        .input-symbol-percent input {

            padding-left:15px !important;

        }

        .input-symbol-percent:after {

            position: absolute;

            top: 3px;

            content:"$";

            left: 5px;

            font-size: 19px;

        }

        .pull-right-add {

          left: 60% !important;

    width: 20%;

    position:absolute;

        }



.dt-buttons {

    float: right;

    margin-bottom: 20px;

    text-align: right;

}

.panel .panel-body-form {

    padding: 10px!important;

}

.buttons-copy {

    display: none;

}

div.dataTables_wrapper div.dataTables_filter

{

  text-align:left;

}

  .btnDone {

  width: 100%;

  font-weight: bold;

  text-align: center;

  color: black;

  background-color: #3ffc00 !important;

  border:1px solid #3ffc00 !important;

}

.btn-primary {

    padding: 5px 12px!important;

    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);

    border: 1px solid #e2a616 ;

    color: #000!important;

    font-weight: bold;

}

/* === */

 /* ====== */

 .table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
  table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}

  .panel-heading > h3 {margin: 0;color: #fff;font-weight: 500;font-size: 27px;text-align: center;}
  /* section.content-header { background: #fafbfc !important;color: #6c757d !important; position: relative; padding: 8px 15px 8px 15px;  border: none !important;} */
  section.content-header > h3 { margin: 0 !important;}
  .add-btns {position: absolute;right: 15px;top: 4px;}
  .dt-buttons {
    position: relative;
    z-index: 1;
    margin-bottom: 10px;
    margin-right: 140px;
}
  div.dataTables_wrapper div.dataTables_paginate{margin-top: 10px;}
  /* .dt-buttons {position: relative;z-index: 1;margin-bottom: 10px;} */
  div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
  div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
  .table-responsive {width: 100%;}

  @media (max-width: 1220px) {
    .table-responsive{overflow-x: hidden;}
    .table-responsive .table{display: block;overflow-x: auto;}
  }

  @media (max-width: 991px) {
    .modal-body:has(>.row.form-group) label {text-align: left !important;}
  }

  @media (max-width: 840px) {
    .add-btns {position: unset;float: right;margin-right: 0;margin-bottom: 10px;}
    
  }

  @media (max-width: 600px) {
    .add-btns {position: unset;float: none;margin-right: 15px;display: flex;justify-content: end;width: 100%;padding-top: 10px;}
    .add-btns > a{display: inline-block; max-width: 150px ;}
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: calc(50% - 30px);}
  }

  @media (max-width: 450px) {
    .col-lg-2.col-md-3.col-xs-4.cs1, .col-lg-2.col-md-3.col-xs-3.cs3 {width: 100%;padding-left: 15px !important;padding-right: 15px !important;}
    .add-btns > a {margin-right: 0px !important;}
    .col-lg-2.col-md-3.col-xs-3.cs3 > table{margin: 0 !important;}
    .dataTables_filter {width: 100%;}
  }

 div.dataTables_wrapper div.dataTables_info {
    margin-bottom: 20px !important;
}

 .table > thead > tr > th {
    padding-right: 25px !important;
    white-space: nowrap;
}

 td {
    white-space: nowrap;
}

  </style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">


<!-- MAIN -->

    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">
        <h3> How To Do<span style="float:right;">View / Edit</span></h3>
      </section>

    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
      <div class="main-content">

        <div class="container-fluid">

          <div class="panel">

            <div class="panel-body">

              <div class="">

                @if ( session()->has('success') )

				        <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

				        @endif

                @if ( session()->has('error') )

                <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif 
               
                <div class="col-md-12 top-box" style="position: relative; z-index:1;">      
                  <div class="add-btns">
                    @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')                      
                      <a href="{{url('/employee/howtodos/create')}}" class="btn btn-primary btn-block add_new_emp">Add How To Do</a>                    
                        @else
                        @if($emp->emp_add_access_howtodo == '1' || $emp->add_how_to_do == '1')
                      
                        <a href="{{url('/employee/howtodos/create')}}" class="btn btn-primary btn-block add_new_emp">Add How To Do</a>
                        @else
                         <a href="#" data-toggle="modal" data-target="#UserrightsModaldelete" class="btn btn-primary btn-block add_new_emp">Add How To Do</a>
                    @endif
                    @endif
                  </div>
                </div>
               

                <div class="col-md-12 table-box">

                  <div class="table-responsive">

                    <table class="table table-bordered" id="sampleTable4">
                    
                    <div class="clearfix"></div>
                    
                      <thead>

                        <tr>

                          <th style="text-align:center;">No </th>

                          <th style="text-align:center;">How To Do # </th>

                          <th style="text-align:center;">Subject</th>

                          <th style="text-align:center;">Software</th>

                          <th style="text-align:center;">Website</th>

                          <th style="text-align:center;">Telephone</th>

                          <th style="text-align:center;max-width:125px;min-width:125px;" class="noExport">Action</th>

                        </tr>

                      </thead>

                      <tbody>

                     @foreach($homecontent as $sli)
                       <?php  $backupused = DB::table('tab_backup')->where('how_to_do' ,'=', $sli->howtodoid)->get()->count();
                       $howtodos = DB::table('howtodos_steps')->where('howtodo_id','=',$sli->id)->first(); ?>
                         <tr>

                          <td style="text-align:center;">{{$loop->index+1}}</td>

                          <td style="text-align:center;">
                             <a href="{{route('howtodos.edit',$sli->id)}}">
                            {!!$sli->howtodoid!!} </a> </td>

                          <td>
                             
                          <a href="{{route('howtodos.edit',$sli->id)}}">
                              {!!$sli->subject!!} 
                            </a> </td>

                          <td>{!!$sli->software!!}</td>

                          
                          <td>{!! nl2br(wordwrap($sli->website, 40, "\n", true)) !!}</td>

                          <td style="text-align:center;white-space:nowrap;">{!!$sli->telephone!!}</td>
                        
                          <td style="">
                            
                              @if (!empty($howtodos->photo))
                              <a class="btn-action btn-view-pdf" data-toggle="modal" num="{{ $howtodos->photo ?? '' }}" href="{{ s3_private_url('adminupload/' . ($howtodos->photo ?? ''), 10) }}" target="_blank"><i class="fas fa-file-pdf" style="color: red;border: 1px red solid;padding: 5px;"></i></a>
                              @else
                              @endif

                              <a class="btn-action view-btn" style="background:#e67300;" href="#" data-toggle="modal" data-target="#myModal_<?php echo $sli->id;?>"><i class="fa fa-eye" style="height: 26px;line-height: 24px;"></i></a>
                              @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                              <a class="btn-action btn-view-edit" href="{{route('howtodos.edit',$sli->id)}}"><i class="fa fa-edit"></i></a>
                              @else
                              @if($emp->emp_edit_access_howtodo == '1' || $emp->edit_how_to_do == '1')
                              <a class="btn-action btn-view-edit" href="{{route('howtodos.edit',$sli->id)}}"><i class="fa fa-edit"></i></a>
                               @else
                                <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-edit"></i></a>
                               @endif
                               @endif

                               <form action="{{ route('howtodos.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">
                                {{csrf_field()}} {{method_field('DELETE')}}
                                </form>

                               @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                               <?php
                                if ($backupused > 0) {
                                ?>
                                
                                    <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>
                                <?php
                                } else {
                                    if ($sli->finalstep == "1") {

                                    } else {
                                ?>
                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
            				                   {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$sli->id)}}"><i class="fa fa-trash"></i></a>
                                <?php
                                    }
                                ?>
                                    <a class="deleteNone" href="#"  style="width: 35px; display: inline-block;"></a>
                                <?php
                                }
                                ?>
                               
                                
                                @else
                              @if($emp->emp_delete_access_howtodo == '1' || $emp->delete_how_to_do == '1')
                              <form action="{{ route('howtodos.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">
                              {{csrf_field()}} {{method_field('DELETE')}}
                              </form>

                              <?php
                                if ($backupused > 0) {
                                ?>
                                     <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>
                                <?php
                                } else {
                                    if ($sli->finalstep == "1") {
                                    } else {
                                ?>
                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
            				          {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$sli->id)}}"><i class="fa fa-trash"></i></a>
                                <?php
                                    }
                                ?>
                                    <a class=""  href="#"  data-toggle="modal" data-target="#UserrightsModaldelete" style="width: 35px; display: inline-block;"></a>
                                <?php
                                }
                                ?>
                              
                              @endif
                              @endif
                            <div id="myModal_<?php echo $sli->id;?>" class="modal fade howtodopopup" role="dialog">
                              <div class="modal-dialog" style="width:70%;">


                          <!-- Modal content-->

                          <div class="modal-content">

                            <div class="modal-header" style="display: block;">
                              <div class="pull-left">
                                <img src="{{ s3_public_url('admincss/img/logo.png') }}" class="" style="width:70px;"/> 
                              </div>
                              <h4 class="modal-title text-center" style="font-size: 22px;">    
                                <span style="vertical-align: sub; font-weight: bold;">How To Do  - <?php echo $sli->subject;?></span> 
                              </h4>
                              <div class=""></div>
                              <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>

                            </div>

                            <div class="modal-body" style="width:100%">

                                    <div class="row form-group">
                                      <label class="control-label col-md-2 col-xs-12 text-right">Subject :</label>
                                      <div class="col-md-9 col-xs-12 ">

                                          <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="<?php echo $sli->subject;?>" readonly/>

                                      </div>

                                    </div>

                            <?php if($sli->website!=''){ ?>

                                      <div class="row form-group">
                                        <label class="control-label col-md-2 col-xs-12  text-right">Website :</label>

                                        <div class="col-md-9 col-xs-12 ">
                                          <a style="display:block; margin-bottom:0;" href="{{$sli->website}}" target="_blank" class="btn_new btn-renew">{{$sli->website}}</a>
                                        </div>

                                      </div>

                              <?php } if($sli->software!=''){ ?>

                                  <div class="row form-group">
                                    <label class="control-label col-md-2  col-xs-12 text-right">Software :</label>
                                    <div class="col-md-9 col-xs-12 ">
                                        <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->software;?>" readonly/>
                                    </div>
                                </div>

                            <?php }

                            if($sli->telephone!=''){ ?>

                              <div class="row form-group" style="text-align: right;">
                                <label class="control-label col-md-2  col-xs-12 text-right">Telephone :</label>
                                <div class="col-md-9 col-xs-12 ">
                                    <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->telephone;?>" readonly/>
                                </div>

                              </div>

                        <?php } ?>

                            <?php $l=1; 

                            $notecon = count($howtodo);?>

                          @if($notecon != NULL)

                              @foreach($howtodo as $how)  

                              @if($sli->id == $how->howtodo_id)

                              <?php //echo $how->id;?>

                              <?php if($how->steps!=''){?>

                              <div class="row form-group">

                                  <div class="col-md-2  text-left" style="text-align: right;">

                                      <label class="control-label">Step <?php echo $l; $l++;?> : </label>

                                  </div>

                                  <div class="col-md-9">

                                  <p style="text-align: left;    border-radius: 3px;border: 2px solid #ccd4d9;font-size: 16px !important;outline: 0;color: #000; padding: 6px 6px; background-color: #f1f1f1;"> <?php echo nl2br(stripslashes($how->steps));?></p>

                                  </div>

                                  <?php $ext = pathinfo($how->photo, PATHINFO_EXTENSION); ?>

                                  <?php if($how->photo !='' && $ext == 'pdf') { ?>

                                    <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-pdf-o" style="font-size:23px!important;color:red;margin-top: 8px!important"></i></a></div>

                                    <?php }else if($how->photo !='' && $ext == 'docx'){ ?>

                                      <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-word-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                                    <?php }else if($how->photo !='' && ($ext == 'xlsx' || $ext == 'csv')){ ?>

                                      <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-excel-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                                    <?php }else if($how->photo !=''){ ?>

                                 

                                    <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-image" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                                  <?php } ?>

                            </div>

                            <?}?>

                            @foreach($howtodo1 as $notes1)

														 @if($notes1->noteid==$how->id)

													

													<div class="form-group col-md-12">

													     <div class="col-md-2  text-left" style="text-align: right;">

															<label class="control-label">Step <?php echo $l; $l++;?> :</label>

															 </div>

															<div class="col-md-9" style="text-align:left;">

													<input type="text" class="form-control" value="<?php echo $notes1->steps;?>" readonly/>

														</div>  

														

														

														</div>

														<div><img src=""></div>

														@endif

														 @endforeach

                                    @endif

                                  @endforeach

                                  @endif

                                  <?php if($sli->finalstep==1){ ?>

                            <div class="row form-group">

                              <div class="col-md-2 text-right">

                                  <label class="control-label"></label>

                              </div>

                              <div class="col-md-9">

                                  <button type="button" class="btn btnDone">Done</button>

                              </div>

                            </div>

                            <?php } ?>

                                  </div>

                                  <div class="modal-footer">

                                  <div class="btn-box">
                                    <ul>
                                      <li>
                                        <button type="button" class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;">Cancel</button>
                                      </li>
                                    </ul>
                                  </div>


                                  </div>

                                </div>



                              </div>

                            </div>

            				

                          </td>

                        </tr>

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
      @else
      @if($emp->emp_view_access_howtodo == '1')
      <div class="main-content">

      <div class="container-fluid">

        <div class="panel">

          <!-- <div class="panel-heading">

            <h3 class="panel-title">How To Do<span style="float:right;">View / Edit</span></h3>

          </div> -->
        
          <div class="panel-body">

            <div class="panel-body-form">

            @if ( session()->has('success') )

      <div class="col-md-4 alert alert-success alert-dismissable">{{session()->get('success') }}</div>

      @endif

      @if ( session()->has('error') )

      <div class="col-md-4 alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

      @endif 

        <div class="col-md-12">

          <div class="table-responsive">

            <table class="table table-bordered" id="sampleTable4">
            @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
            <div class="col-md-3 pull-right-add">
              <a href="{{url('/employee/howtodos/create')}}" class="btn btn-primary btn-block add_new_emp">Add How To Do</a>
              </div>
              @else
              @if($emp->emp_add_access_howtodo == '1' ||  $emp->add_how_to_do == '1')
                <div class="col-md-3 pull-right-add">
              <a href="{{url('/employee/howtodos/create')}}" class="btn btn-primary btn-block add_new_emp">Add How To Do</a>
            </div>
            @else
            <div class="col-md-3 pull-right-add">
              <a href="#" data-toggle="modal" data-target="#UserrightsModaldelete"  class="btn btn-primary btn-block add_new_emp">Add How To Do</a>
            </div>
            @endif
            @endif

            <div class="clearfix"></div>
            
              <thead>

                <tr>

                  <th style="text-align:center;">No </th>

                  <th style="text-align:center;">How To Do # </th>

                  <th style="text-align:center;">Subject</th>

                  <th style="text-align:center;">Software</th>

                  <th style="text-align:center;">Website</th>

                  <th style="text-align:center;">Telephone</th>

                  <th style="text-align:center;" class="noExport">Action</th>

                </tr>

              </thead>

              <tbody>

             @foreach($homecontent as $sli)
             <?php $backupused = DB::table('tab_backup')->where('how_to_do' ,'=', $sli->howtodoid)->get()->count();
                   $howtodos = DB::table('howtodos_steps')->where('howtodo_id','=',$sli->id)->first(); ?> 

                <tr>

                  <td style="text-align:center;">{{$loop->index+1}}</td>

                  <td style="text-align:center;"> <a href="{{route('howtodos.edit',$sli->id)}}"> {!!$sli->howtodoid!!} </a></td>

                  <td>
                     
                <a href="{{route('howtodos.edit',$sli->id)}}"> {!!$sli->subject!!} </a></td>

                  <td>{!!$sli->software!!}</td>

                  <td>{!!$sli->website!!}</td>

                  <td style="text-align:center;">{!!$sli->telephone!!}</td>
                
                  <td style="text-align:center;">
                    @if (!empty($howtodos->photo))
                    <a class="btn-action btn-view-pdf" data-toggle="modal" num="{{ $howtodos->photo ?? '' }}" href="{{ URL::asset('public/adminupload/') }}/{{ $howtodos->photo ?? '' }}" target="_blank"><i class="fas fa-file-pdf " style="color: red;border: 1px red solid;padding: 5px;"   > </i></a>
                    @else
                    @endif
                      <a class="btn-action btn-view-edit" style="background:#e67300!important;" href="#" data-toggle="modal" data-target="#myModal_<?php echo $sli->id;?>"><i class="fa fa-eye" style="height: 26px;line-height: 24px;"></i></a>
                      @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                      <a class="btn-action btn-view-edit" href="{{route('howtodos.edit',$sli->id)}}"><i class="fa fa-edit"></i></a>
                      @else
                      @if($emp->emp_edit_access_howtodo == '1' || $emp->edit_how_to_do == '1')
                      <a class="btn-action btn-view-edit" href="{{route('howtodos.edit',$sli->id)}}"><i class="fa fa-edit"></i></a>
                      @else
                       <a class="btn-action btn-view-edit" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-edit"></i></a>
                      @endif
                       @endif
    
                       <form action="{{ route('howtodos.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">

                    {{csrf_field()}} {{method_field('DELETE')}}

                    </form>

                       @if(isset($emp->sameasadminallrights) && $emp->sameasadminallrights=='1')
                       <?php
                      if ($backupused > 0) {
                      ?>
                           <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>
                      <?php
                      } else {
                          if ($sli->finalstep == "1") {
                          } else {
                      ?>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                      {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$sli->id)}}"><i class="fa fa-trash"></i></a>
                      <?php
                          }
                      ?>
                          <a class="deleteNone" href="#" style="width: 35px; display: inline-block;"></a>
                      <?php
                      }
                    ?>
                    
                    @else
                      @if($emp->emp_delete_access_howtodo == '1' || $emp->delete_how_to_do == '1' )

                      <form action="{{ route('howtodos.destroy',$sli->id) }}" method="post" style="display:none" id="delete-id-{{$sli->id}}">

                    {{csrf_field()}} {{method_field('DELETE')}}

                    </form>

                    <?php
                      if ($backupused > 0) {
                      ?>
                           <a class="btn-action btn-delete" href="#" data-toggle="modal" data-target="#UserrightsModaldelete"><i class="fa fa-trash"></i></a>
                      <?php
                      } else {
                          if ($sli->finalstep == "1") {
                          } else {
                      ?>
                          <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                          {event.preventDefault();document.getElementById('delete-id-{{$sli->id}}').submit();} else{event.preventDefault();}" href="{{route('customer.destroy',$sli->id)}}"><i class="fa fa-trash"></i></a>
                      <?php
                          }
                      ?>
                          
                      <?php
                      }
                    ?>
                      @else
                     
                      
                    @endif
                    @endif

            
            <div id="myModal_<?php echo $sli->id;?>" class="modal fade howtodopopup" role="dialog">
              <div class="modal-dialog" style="width:70%;">


                      <!-- Modal content-->

                      <div class="modal-content">

                      <div class="modal-header">



                      <h4 class="modal-title text-center" style="font-size: 22px;line-height:1.9">

                      <img src="{{ s3_public_url('admincss/img/logo.png') }}" class="pull-left" style="width:70px;"/> 

                      <span style="vertical-align: sub; font-weight: bold;">How To Do - <?php echo $sli->subject;?></span> </h4>

                      <button type="button" class="close" data-dismiss="modal">&times;</button>

                      </div>

                      <div class="modal-body col-md-12" style="overflow:auto">

                      <div class="row form-group">

                        <div class="col-md-2 text-left">

                            <label class="control-label">Subject:</label>

                        </div>

                        <div class="col-md-9">

                            <input type="text" class="form-control" style="background-color: #2fa6f2 !important;text-align: center;color: #ffffff;font-weight: bold;font-size: 19px !important;" value="<?php echo $sli->subject;?>" readonly/>

                        </div>

                      </div>

                      <?php if($sli->website!=''){ ?>

                              <div class="row form-group">

                                <div class="col-md-2 text-left">

                                    <label class="control-label">Website:</label>

                                </div>

                                <div class="col-md-9">

                                  <a style="display:block;" href="{{$sli->website}}" target="_blank" class="btn_new btn-renew">{{$sli->website}}</a>

                              </div>

                          </div>

                      <?php } if($sli->software!=''){ ?>

                          <div class="row form-group">

                            <div class="col-md-2 text-left">

                                <label class="control-label">Software:</label>

                            </div>

                            <div class="col-md-9">

                                <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->software;?>" readonly/>

                            </div>

                        </div>

                      <?php }

                      if($sli->telephone!=''){ ?>

                      <div class="row form-group">

                        <div class="col-md-2 text-left" style="text-align: right;">

                            <label class="control-label">Telephone:</label>

                        </div>

                        <div class="col-md-9">

                            <input type="text" class="form-control" style="font-weight: bold;" value="<?php echo $sli->telephone;?>" readonly/>

                        </div>

                      </div>

                      <?php } ?>

                      <?php $l=1; 

                      $notecon = count($howtodo);?>

                      @if($notecon != NULL)

                      @foreach($howtodo as $how)  

                      @if($sli->id == $how->howtodo_id)

                      <?php //echo $how->id;?>

                      <?php if($how->steps!=''){?>

                      <div class="row form-group">

                          <div class="col-md-2  text-left" style="text-align: right;">

                              <label class="control-label">Step <?php echo $l; $l++;?>: </label>

                          </div>

                          <div class="col-md-9">

                          <p style="text-align: left;    border-radius: 3px;border: 2px solid #ccd4d9;font-size: 16px !important;outline: 0;color: #000; padding: 6px 6px; background-color: #f1f1f1;"> <?php echo nl2br(stripslashes($how->steps));?></p>

                          </div>

                          <?php $ext = pathinfo($how->photo, PATHINFO_EXTENSION); ?>

                          <?php if($how->photo !='' && $ext == 'pdf') { ?>

                            <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-pdf-o" style="font-size:23px!important;color:red;margin-top: 8px!important"></i></a></div>

                            <?php }else if($how->photo !='' && $ext == 'docx'){ ?>

                              <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-word-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                            <?php }else if($how->photo !='' && ($ext == 'xlsx' || $ext == 'csv')){ ?>

                              <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-file-excel-o" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                            <?php }else if($how->photo !=''){ ?>


                            <div class="col-md-1"><a href="{{ asset('public/adminupload/' . $how->photo) }}" target="_blank"><i class="fa fa-image" style="font-size:23px!important;margin-top: 8px!important"></i></a></div>

                          <?php } ?>

                      </div>

                      <?}?>

                      @foreach($howtodo1 as $notes1)

                     @if($notes1->noteid==$how->id)

                  

                  <div class="form-group col-md-12">

                       <div class="col-md-2  text-left" style="text-align: right;">

                      <label class="control-label">Step <?php echo $l; $l++;?>:</label>

                       </div>

                      <div class="col-md-9" style="text-align:left;">

                  <input type="text" class="form-control" value="<?php echo $notes1->steps;?>" readonly/>

                    </div>  

                    

                    

                    </div>

                    <div><img src=""></div>

                    @endif

                     @endforeach

                      @endif

                      @endforeach

                      @endif

                      <?php if($sli->finalstep==1){ ?>

                      <div class="row form-group">

                      <div class="col-md-2 text-right">

                      <label class="control-label"></label>

                      </div>

                      <div class="col-md-9">

                      <button type="button" class="btn btnDone">Done</button>

                      </div>

                      </div>

                      <?php } ?>

                      </div>

                      <div class="modal-footer">

                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>
                      </div>
                      </div>
                    </div>
                  </td>
                </tr>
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
@else

<h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
@endif  
@endif


</div>
<div id="UserrightsModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="UserrightsModaldelete" aria-hidden="true">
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
<script>

      $(document).ready(function() {

        var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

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

         buttons: [

                    {
                        extend: 'excelHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_xlsx.png') }}">',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'csvHtml5',
                        title: 'List of Ratings',
                        text: '<img src="{{ s3_public_url('admincss/img/icon_csv.png') }}">',
                        titleAttr: 'CSV',
                        exportOptions: {
                            columns: "thead th:not(.noExport)"
                        }
                    },

                    {
                        extend: 'pdfHtml5',
                        title: 'List of Ratings',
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

      });

    </script> 

@endsection()



