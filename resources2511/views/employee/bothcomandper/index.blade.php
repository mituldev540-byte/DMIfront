@extends('employee.employeelayouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<style>
td {
	white-space: nowrap;
}
        .dataTables_length, .dataTables_info {
            width: 27% !important;
            display: inline-block;
        }

    .btn-primary {
    background-color: #52b6ef !important;
    border-color: #52b6ef !important;
}
.p-0{
    padding:0;
}
#sampleTable4_filter {
	margin-bottom: 10px;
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
    color: #0f4cc5!important;
}
.fa-trash{
    color: #ef1010!important;
}
.dt-buttons {
  z-index:11111;
}
.modal-dialog {
	width: 100%;
	margin: 30px auto;
}
/* ========= */

.dt-buttons img {width: 25px;}
.table > thead > tr > th {  padding-right: 25px !important; white-space: nowrap;}
table.dataTable thead .sorting::after, table.dataTable thead .sorting_asc::after, table.dataTable thead .sorting_desc::after, table.dataTable thead .sorting_asc_disabled::after, table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
.nav-tabs1 { display: flex; align-items: center; flex-wrap: wrap; row-gap: 5px; }
.nav-tabs1 > li {width: calc(50% - 2px) !important; margin-bottom: 0 !important;}
div.dataTables_wrapper div.dataTables_filter label {display: flex; align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
#req_sent .dt-buttons {margin-right: 166px;margin-bottom: 10px;}
#req_sent .add-btns {position: absolute;
    right: 35px;
    top: 0;}
.form-horizontal .form-group{ margin-left: 0; margin-right: 0;}
.select2-container .select2-selection--single .select2-selection__rendered {margin-top: -8px;}

@media (max-width: 1100px) {
    .table-responsive {overflow: hidden;}
    .table-responsive .table {display: block; overflow-x: auto;}
}

@media (max-width:1249px) {
    .table-responsive:has(#sampleTable4) {
        overflow-x: hidden !important;
    }

    .table-responsive:has(#sampleTable4) table {
        display: block !important;
        overflow-x: auto !important;
    }
}
@media (max-width:991px) {
    .text-right {
        text-align: left;
    }
    .p-0 {
        padding: 0 15px;
    }
}
@media (max-width: 767px) {
  .modal .modal-dialog {
    width: 95% !important;
    margin-left: auto;
    margin-right: auto;
  }
}
@media (max-width:600px) {
    .dt-buttons {width: 100%;text-align: right;margin-bottom: 8px;}
    .dataTables_filter {width: 100%;}  
}

@media (max-width:500px) {
    .nav-tabs1 > li {width: calc(100% - 2px) !important;}  
}
@media (max-width: 400px) {
    #req_sent .add-btns {margin-bottom: 0;}
    #req_sent .dt-buttons {margin-right: 0;	margin-top: 10px;}
}
.add-btns {
    position: absolute;
    right: 192px;
    top: 3px;
    z-index: 999;
}
.table-responsive {
    min-height: auto !important;
    overflow-x: auto !important;
}
.dataTables_paginate{
        width: 22%;
    margin-top: 5px !important;
}
.table {
        display: table;
}

</style>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1> <span style="float:right;">Admin</span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body" style="padding-top:0px;">
              <div class="">
              <div class="tabbable-custom nav-justified">

               @php
                        $req_recd = 'active';
                        $req_sent = '';

                        if (request('tab') == 'out') {
                            $req_recd = '';
                            $req_sent = 'active';
                        }
                    @endphp
                  <ul class="nav nav-tabs nav-tabs1 nav-justified otherTab" >
                      <li class="{{$req_recd}}"> <a href="#req_recd" data-toggle="tab"
                              class="tab_click tab_border_bottom" aria-expanded="true">
                             Membership Due</a> </li>
                      <li class="{{$req_sent}}"> <a href="#req_sent" data-toggle="tab"
                              class="tab_click tab_border_bottom" aria-expanded="true">
                               Agency Due </a> </li>
                  </ul>
                <div class="tab-content" style="margin-top: 10px;">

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
                      
                     <div class="row">
                        
                      <div class="clearfix"></div>
                      
                      <div class="row">
                          <div class="add-btns" style="z-index: 10;">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalRequestAdd"  class="btn btn-primary btn-block add_new_emp" style="width: 202px;margin-left: auto;">Add Membership Due </a>
                          </div>
                      </div>
                    </div>
                    </div>
                    
                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable4">
                
                          <thead>
                            <tr>
                              <th style="text-align: center; width: 5%;">No</th>
                              <th style="text-align:center;width:20%">Effective date</th>
                              <th style="text-align:center;width:20%">Price</th>
                              <th style="text-align:center;width:20%">Stop Date</th>
                             
                              <th style="text-align:center; width:8%;" class="noExport">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                          @foreach($Bothcomandpermem as $bothcomandpermem)
                         <tr> 
                          <td>{{$bothcomandpermem->id }}</td> 
                          <td  style="text-align:center">{{$bothcomandpermem->pricing_effective_date}}</td> 
                            <td  style="text-align:right">${{$bothcomandpermem->net_price}}</td> 
                            <td style="text-align:center">{{$bothcomandpermem->stop_price_date}}</td> 
                              
                                <td style="text-align:center"><a class="btn-action btn-view-edit" href="javascript:void(0)" data-toggle="modal" data-target="#myModalRequestedit" onclick="getbothcomandpermem({{$bothcomandpermem->id}})" data-id="{{$bothcomandpermem->id}}"><i class="fa fa-edit"></i></a>
                                    <form action="{{ route('empbothcomandper.destroy',$bothcomandpermem->id) }}" method="post" style="display:none" id="delete-id-{{$bothcomandpermem->id}}">
                                    {{csrf_field()}} {{method_field('DELETE')}}
                                    </form>
                                                    
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                        {event.preventDefault();document.getElementById('delete-id-{{$bothcomandpermem->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>
                                 </tr>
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
                          <div class="add-btns">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalAgencyDueAdd"  class="btn btn-primary btn-block add_new_emp">Add Agency Due</a>
                          </div>
                      </div>
                    </div>
                    
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable5">
                
                          <thead>
                              <th style="text-align: center; width: 5%;">No</th>
                              <th style="text-align:center;width:20%">Effective date</th>
                              <th style="text-align:center;width:20%">Price</th>
                              <th style="text-align:center;width:20%">Stop Date</th>
                              <th style="text-align:center;width:20%">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                            @foreach($Bothcomandperagency as $bothcomandperanency) 
                         <tr> 
                          <td>{{$bothcomandperanency->id }}</td> 
                          <td  style="text-align:center">{{$bothcomandperanency->pricing_effective_date}}</td> 
                            <td  style="text-align:right">${{$bothcomandperanency->net_price}}</td> 
                            <td style="text-align:center">{{$bothcomandperanency->stop_price_date}}</td> 
                              
                                <td style="text-align:center"><a class="btn-action btn-view-edit" href="javascript:void(0)" data-toggle="modal" data-target="#myModalAgencyDueedit" onclick="getcomandpergency({{$bothcomandperanency->id}})" data-id="{{$bothcomandperanency->id}}"><i class="fa fa-edit"></i></a>
                                    <form action="{{ route('empbothcomandperagencydue.destroy',$bothcomandperanency->id) }}" method="post" style="display:none" id="delete-id-{{$bothcomandperanency->id}}">
                                    {{csrf_field()}} {{method_field('DELETE')}}
                                    </form>
                                                    
                                <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                        {event.preventDefault();document.getElementById('delete-id-{{$bothcomandperanency->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>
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
      </div>
    </div>
  </div>
  <!-- Modal  Membership Due  Start-->
  <div id="myModalRequestAdd" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('empbothcomandper.store') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title"> Add Membership Due  </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group request_row">
                                <div class="row ">
                                    <div class="request_disFlex">
                                        <label class="control-label col-md-3 text-right">Priceing Effective Date :</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-3 pr-0"> <input type="text" name="pricing_effective_date" id="priceingcommemate" class="form-control opendate" placeholder="Effective Date"></div>
                                           
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                               
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"><strong>Price:</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="price" id="Price" class="form-control" data-type="currencyss" value="" placeholder="Price" style="text-align:right" >
                                        
                                    </div>
                                </div>
                            </div>
                    
                                                        
                                                     
                            <div class="form-group{{ $errors->has('currency ') ? ' has-error' : '' }} ">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency :</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <div class="">
                                            <select class="form-control fsc-input" name="currency"
                                                id="currency" required>
                                                <option value="">Select</option>
                                                <option value="USD">USD</option>
                                                <option value="IND RS">IND RS</option>
                                                 <option value="CAN">CAN</option>
                                                
                                            </select>
                                        </div>
                                        @if ($errors->has('type_user_add'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type_user_add') }}</strong>
                                            </span>
                                        @endif
                                    </div> 
                                    <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>     
                                    <div class="col-md-3 pm-btn" style="text-align: left;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                            </div>                                  
                                </div>
                            </div>
                           
                            <div class="form-group"  style="">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="special_discount_amount" id="special_discount_amount">
                                            <option value="">Select</option>
                                            <option value="Percentage">Percentage</option>
                                            <option value="Amount">Amount</option>
                                        </select>
                                    </div>
                                     
                                    <div class="col-lg-1 col-md-1" style="padding:0px;">
                                    <input type="text" name="percentage_amount" id="percentage_amount" class="form-control" value="" placeholder="Discount"  style="text-align:right"> 
                                    </div>
                                     <div class="col-lg-2 col-md-2">
                                    <input type="text" name="price_percentage" id="price_percentage" class="form-control" value="" placeholder="Total Discount Amount" style="text-align:right" > 
                                    </div>
                                     <label class="control-label col-md-2 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-md-2">
                                    <input type="text" name="net_price" id="net_price" class="form-control" value="" placeholder="Net price"  style="text-align:right"> 
                                    </div>
                                </div>
                            </div>

                            

                           

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="special_discount_reason" id="special_discount_reason" class="form-control" value="" placeholder="Special Discount Reason" > 
                                    </div>
                                </div>
                            </div>
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Stop Pricing date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="stop_price_date" id="stop_price_date" class="form-control opendate" value="" placeholder="Stop Pricing date" > 
                                    </div>
                                </div>
                            </div>

                           

                           

                           

                            <div class="form-group">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <div id="myModalRequestedit" class="modal fade" role="dialog" style="z-index: 1050;">
        <div class="modal-dialog">
            <form method="post" id="updateRequest" action="{{ route('empupdatebothcomandpermem') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="memid" id="memid" value="">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Membership Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group request_row">
                                <div class="row ">
                                    <div class="request_disFlex">
                                        <label class="control-label col-md-3 text-right">Priceing Effective Date :</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-3 pr-0"> <input type="text" name="pricing_effective_date" id="edit_priceingcommemate" class="form-control opendate" placeholder="Effective Date"></div>
                                           
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                               
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"><strong>Price:</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="price" id="edit_Price" class="form-control" data-type="currencyss" value="" placeholder="Price" style="text-align:right">
                                        
                                    </div>
                                </div>
                            </div>
                    
                                                        
                                                     
                            <div class="form-group{{ $errors->has('currency ') ? ' has-error' : '' }} ">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency :</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <div class="">
                                            <select class="form-control fsc-input" name="currency"
                                                id="edit_currency" required>
                                                <option value="">Select</option>
                                                <option value="USD">USD</option>
                                                <option value="IND RS">IND RS</option>
                                                 <option value="CAN">CAN</option>
                                                
                                            </select>
                                        </div>
                                        @if ($errors->has('type_user_add'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type_user_add') }}</strong>
                                            </span>
                                        @endif
                                    </div> 
                                    <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>     
                                    <div class="col-md-3 pm-btn" style="text-align: left;">
                              	        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                            </div>                                  
                                </div>
                            </div>
                           
                            <div class="form-group"  style="">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="special_discount_amount" id="edit_special_discount_amount">
                                            <option value="">Select</option>
                                            <option value="Percentage">Percentage</option>
                                            <option value="Amount">Amount</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-1">
                                    <input type="text" name="percentage_amount" id="edit_percentage_amount" class="form-control" value="" placeholder="Discount"  style="text-align:right" > 
                                    </div>
                                     <div class="col-lg-2 col-md-2">
                                    <input type="text" name="price_percentage" id="edit_price_percentage" class="form-control" value="" placeholder="Total Discount Amount" style="text-align:right" > 
                                    </div>
                                     <label class="control-label col-md-2 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-md-2">
                                    <input type="text" name="net_price" id="edit_net_price" class="form-control" value="" placeholder="Net price" style="text-align:right"> 
                                    </div>
                                </div>
                            </div>

                            

                           

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="special_discount_reason" id="edit_special_discount_reason" class="form-control" value="" placeholder="Net price" > 
                                    </div>
                                </div>
                            </div>
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Stop Pricing date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="stop_price_date" id="edit_stop_price_date" class="form-control opendate" value="" placeholder="" > 
                                    </div>
                                </div>
                            </div>

                           

                           

                           

                            <div class="form-group">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
    <!-- Modal  Membership Due End-->
    <!-- Modal  Agency Due  Start-->
  <div id="myModalAgencyDueAdd" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('empbothcomandperagencydue.store') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title"> Add Agency Due  </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group request_row">
                                <div class="row ">
                                    <div class="request_disFlex">
                                        <label class="control-label col-md-3 text-right">Priceing Effective Date :</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-3 pr-0"> <input type="text" name="agencypricing_effective_date" id="agencypriceingcommemate" class="form-control opendate" placeholder="Effective Date"></div>
                                           
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                               
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"><strong>Price:</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="agencyprice" id="agencyprice" class="form-control" data-type="currencyss" value="" placeholder="Price" style="text-align:right" >
                                        
                                    </div>
                                </div>
                            </div>
                    
                                                        
                                 @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp                       
                            <div class="form-group{{ $errors->has('currency ') ? ' has-error' : '' }} ">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency :</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencycurrency"
                                                id="agencycurrency" required>
                                                <option value="">Select</option>
                                                @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="agencypert_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                                
                                            </select>
                                        </div>
                                        @if ($errors->has('type_user_add'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type_user_add') }}</strong>
                                            </span>
                                        @endif
                                    </div> 
                                    <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>     
                                    <div class="col-md-3 pm-btn" style="text-align: left;">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                            </div>                                  
                                </div>
                            </div>
                           
                            <div class="form-group"  style="">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="agencyspecial_discount_amount" id="agencyspecial_discount_amount">
                                            <option value="">Select</option>
                                            <option value="Percentage">Percentage</option>
                                            <option value="Amount">Amount</option>
                                        </select>
                                    </div>
                                     
                                    <div class="col-lg-1 col-md-1" style="padding: 0;">
                                    <input type="text" name="agencypercentage_amount" id="agencypercentage_amount" class="form-control" value="" placeholder="Discount"  style="text-align:right"> 
                                    </div>
                                     <div class="col-lg-2 col-md-2">
                                    <input type="text" name="agencyprice_percentage" id="agencyprice_percentage" class="form-control" value="" placeholder="Total Discount Amount" style="text-align:right" > 
                                    </div>
                                     <label class="control-label col-md-2 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-md-2">
                                    <input type="text" name="agencynet_price" id="agencynet_price" class="form-control" value="" placeholder="Net price"  style="text-align:right"> 
                                    </div>
                                </div>
                            </div>

                            

                           

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="agencyspecial_discount_reason" id="agencyspecial_discount_reason" class="form-control" value="" placeholder="Special Discount Reason" > 
                                    </div>
                                </div>
                            </div>
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Stop Pricing date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="agencystop_price_date" id="agencystop_price_date" class="form-control opendate" value="" placeholder="Stop Pricing date" > 
                                    </div>
                                </div>
                            </div>

                           

                           

                           

                            <div class="form-group">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <div id="myModalAgencyDueedit" class="modal fade" role="dialog" style="z-index: 1050;">
        <div class="modal-dialog">
            <form method="post" id="updateRequest" action="{{ route('empupdatebothcomandperagency') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="agencyid" id="agencyid" value="">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Agency Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group request_row">
                                <div class="row ">
                                    <div class="request_disFlex">
                                        <label class="control-label col-md-3 text-right">Priceing Effective Date :</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-3 pr-0"> <input type="text" name="agencypricing_effective_date" id="editagency_priceingcommemate" class="form-control opendate" placeholder="Effective Date"></div>
                                           
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                               
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right"><strong>Price:</strong></label>
                                    <div class="col-md-5">
                                        <input type="text" name="agencyprice" id="editagency_Price" data-type="currencyss" class="form-control" value="" placeholder="Price" style="text-align:right">
                                        
                                    </div>
                                </div>
                            </div>
                    
                                @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp                        
                                                     
                            <div class="form-group{{ $errors->has('currency ') ? ' has-error' : '' }} ">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency :</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencycurrency"
                                                id="editagency_currency" required>
                                                <option value="">Select</option>
                                                   @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="agencypertedit_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                                
                                            </select>
                                        </div>
                                        @if ($errors->has('type_user_add'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type_user_add') }}</strong>
                                            </span>
                                        @endif
                                    </div> 
                                    <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>     
                                    <div class="col-md-3 pm-btn" style="text-align: left;">
                                <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                            </div>                                  
                                </div>
                            </div>
                           
                            <div class="form-group"  style="">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="agencyspecial_discount_amount" id="editagency_special_discount_amount">
                                            <option value="">Select</option>
                                            <option value="Percentage">Percentage</option>
                                            <option value="Amount">Amount</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-lg-1 col-md-1">
                                    <input type="text" name="agencypercentage_amount" id="editagency_percentage_amount" class="form-control" value="" placeholder="Discount"  style="text-align:right" > 
                                    </div>
                                     <div class="col-lg-2 col-md-2">
                                    <input type="text" name="agencyprice_percentage" id="editagency_price_percentage" class="form-control" value="" placeholder="Total Discount Amount" style="text-align:right" > 
                                    </div>
                                     <label class="control-label col-md-2 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-md-2">
                                    <input type="text" name="agencynet_price" id="editagency_net_price" class="form-control" value="" placeholder="Net price" style="text-align:right"> 
                                    </div>
                                </div>
                            </div>

                            

                           

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="special_discount_reason" id="editagency_special_discount_reason" class="form-control" value="" placeholder="Net price" > 
                                    </div>
                                </div>
                            </div>
                             <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Stop Pricing date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-5">
                                       <input type="text" name="agencystop_price_date" id="editagency_stop_price_date" class="form-control opendate" value="" placeholder="" > 
                                    </div>
                                </div>
                            </div>

                           

                           

                           

                            <div class="form-group">
                                <div class="btn-box">
                                    <ul>
                                        <li><input class="btn_new_save" id="recInserts" type="submit" name="submit" value="Save"></li>
                                        <li><a class="btn_new_cancel" data-dismiss="modal">Cancel</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
    <!-- Modal Agency Due  End-->

    <!-- Modal Currency start -->
    <div id="addcurrency" class="modal" role="dialog">
        <div class="modal-dialog" style="width: 700px !important;">
            <!-- Modal content-->
            <div class="modal-content note">
                <div class="modal-header">
                    <h4 class="modal-title modal-heading"> Add Currency</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                </div>
                <form action="" method="post" id="currency_ajax" >

                    {{ csrf_field() }}
                    <div class="modal-body" style="display: flex !important; justify-content: center;">
                    
                        <div class="col-xs-10">
                            <input type="text"  name="currencys" id="currencys" class="form-control"
                                placeholder="Currency"  style="text-align: left;margin-left: 2px;">
                        </div>               
                    
                    </div>
                    <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="btn-box">
                        <ul>
                            <li><input type="submit" value="Save" class="btn_new_save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                            <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li>
                        </ul>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
    $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
    @endphp
    <div class="modal fade" id="listcurrency" tabindex="-1" role="dialog" aria-labelledby="listcurrency" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="max-width: 800px;">
                <div class="modal-header">
                    <h4
                    class="modal-title" id="exampleModalLabel" style="display: inline">Currency</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="    width: 100%;">
                    <div id="servcurrency">
                    <table class="table table-bordered table-striped" id="CurrencyTable">
                        <thead>
                            <tr>
                                <th>Currency</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($Currency as $Cur)
                            <tr id="pert_title{{$Cur->id}}">
                                <td>{{ $Cur->currency }}</td>
                                <td style="text-align: center; vertical-align: middle;">
                                <div style="display: inline-flex; align-items: center;">
                                    <a href="#" data-toggle="modal" data-target="#currency_update" class="currency_update"
                                    data-id="{{ $Cur->id }}" data-periodname="{{ $Cur->currency }}">
                                        <i class="fa fa-edit button_white_color" style="font-size: 15px !important;"></i>
                                    </a>
                                    <a href="#" class="deletecurrency" data-id="{{ $Cur->id }}">
                                        <i class="fa fa-trash button_white_color" style="border: 1px solid #da0206; font-size: 15px !important;"></i>
                                    </a>
                                </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </div>

                <div class="modal-footer">
                <div class="col-xs-12">
                    <div class="btn-box">
                    <ul>
                        <li>
                            <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin-bottom: 0;">Cancel</button>
                        </li>
                    </ul>
                    </div>

                </div>
                </div>
            </div>
        </div>
    </div> 
    <div class="modal fade" id="currency_update" tabindex="-1" role="dialog" aria-labelledby="currency_update" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Currency</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="post" id="update_currency">
                    {{csrf_field()}}
                    <div class="modal-body" style="    width: 100%;">
                    <input type="hidden" id="updatecurrencyid" name="updatecurrencyid"  class="form-control" value="" />
                    <input type="text" id="updatecurrency" name="updatecurrency"  class="form-control" />
                    </div>
                    <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="button-box">
                        <ul style="margin-top: 0;padding: 0px;list-style: none;display: flex;justify-content: center;gap: 10px;">
                            <li>
                                <button type="button" id="" class="addopt_updatecurrency btn_new_save" style="margin: 0;">Save</button>
                            </li>
                            <li>
                                <button type="button" class="btn_new_cancel" data-dismiss="modal" style="margin: 0;">Cancel</button>
                            </li>
                        </ul>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
        <!-- Modal Currency start -->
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
        "targets": [0,4]
    }
  ],
    "order": [[ 1, 'desc' ]],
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
var table1 = $('#sampleTable5').DataTable( {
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
        "targets": [0,4]
    }
  ],
  "order": [[ 1, 'asc' ]],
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
    table.columns(5).search(_val).draw();
    $("#choice").on("change",function(){
         var _val = $(this).val();
         table.columns().search('').draw(); 

         if(_val == 'New'){ 
           table.columns(5).search(_val).draw();
         }

         else{
           table.columns(5).search(_val).draw();  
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
$('.name1').change(function(e) {
    $('.purchase_estimate_date-asteriskname1').hide();
  });
$('#type_user_add').change(function(e) {
    $('.purchase_estimate_date-asterisktype_user_add').hide();
  });
$('#employeeid').change(function(e) {
    $('.purchase_estimate_date-asteriskemployeeid').hide();
  });
$('.name2').change(function(e) {
    $('.purchase_estimate_date-asteriskname2').hide();
  });
    </script>  
<script>
    document.getElementById('priceingcommemate').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
  document.getElementById('edit_priceingcommemate').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('edit_priceingcommemate').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('stop_price_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('edit_stop_price_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('agencypriceingcommemate').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('editagency_priceingcommemate').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('agencystop_price_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
document.getElementById('editagency_stop_price_date').addEventListener('input', function (e) { 
    const input = e.target;
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format value based on length
    if (value.length >= 3 && value.length <= 4) {
        value = value.slice(0, 2) + '/' + value.slice(2); // Format as MM/DD
    } else if (value.length > 4) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4); // Format as MM/DD/YYYY
    }

    // Handle 2-digit year to 4-digit year conversion
    if (value.length === 8) { // MM/DD/YY format
        const twoDigitYear = parseInt(value.slice(-2)); // Extract the last 2 digits (YY)
        
        // Always append 20 to years after 2000
        const fullYear = 2000 + twoDigitYear;

        value = value.slice(0, 6) + fullYear; // Update to MM/DD/YYYY
    }

    input.value = value.substring(0, 10); // Limit to 10 characters
});
</script>
<script>
  $(function() {
    $(".opendate").datepicker({
      dateFormat: "mm/dd/yy" // Set the date format to mm/dd/yyyy
    });
  });
</script>
<script>
$(document).ready(function () {
    $('#employeeid').change(function () {
        var selected = $(this).val();

        if (selected == 'Percentage') {
            $('#percentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                } else {
                    $(this).val('');
                }
            });
        } else if (selected == 'Amount') {
            $('#percentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace(/[^0-9.]/g, '');
                $(this).val(val);
            });
        } else {
            $('#percentage_amount').off('input');
            $('#percentage_amount').val('');
        }
    });
});
</script>
<script>
$(document).ready(function () {
    function calculateDiscount() {
        let basePrice = parseFloat($('#Price').val().replace(/,/g, ''));
        let discountType = $('#special_discount_amount').val();
        let discountValue = $('#percentage_amount').val().replace('%', '');
        
        if (isNaN(basePrice) || basePrice <= 0) {
            $('#price_percentage').val('');
            $('#net_price').val('');
            return;
        }

        let discount = 0;

        if (discountType === 'Percentage') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = basePrice * (parseFloat(discountValue) / 100);
                $('#price_percentage').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#net_price').val(numberWithCommas(netPrice));
            }
        } else if (discountType === 'Amount') {
           if (discountValue !== '' && !isNaN(discountValue)) {
                discount = parseFloat(discountValue);
                $('#price_percentage').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#net_price').val(numberWithCommas(netPrice));
            }
        } else {
            $('#price_percentage').val('');
            $('#net_price').val('');
        }
    }

    $('#Price, #special_discount_amount, #percentage_amount').on('input change', function () {
        calculateDiscount();
    });

    $('#special_discount_amount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#percentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#price_percentage').val('');
            $('#percentage_amount').val('');
            $('#net_price').val('');
        } else {
            $('#percentage_amount').off('input');
            $('#percentage_amount').val('');
            $('#price_percentage').val('');
            $('#net_price').val('');
        }
    });
});
</script>

<script>
$(document).ready(function () {
    function calculateDiscountedit() {
        let basePriceedit = parseFloat($('#edit_Price').val().replace(/,/g, ''));
        let discountTypeedit = $('#edit_special_discount_amount').val();
        let discountValueedit = $('#edit_percentage_amount').val().replace('%', '');
        
        if (isNaN(basePriceedit) || basePriceedit <= 0) {
            $('#edit_price_percentage').val('');
            $('#edit_net_price').val('');
            return;
        }

        let discount = 0;

        if (discountTypeedit === 'Percentage') {
            if (!isNaN(discountValueedit)) {
                discount = basePriceedit * (parseFloat(discountValueedit) / 100);
                $('#edit_price_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceedit - discount).toFixed(2);
                $('#edit_net_price').val(numberWithCommas(netPrice));
            }
        } else if (discountTypeedit === 'Amount') {
            if (!isNaN(discountValueedit)) {
                discount = parseFloat(discountValueedit);
                $('#edit_price_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceedit - discount).toFixed(2);
                $('#edit_net_price').val(numberWithCommas(netPrice));
            }
        } else {
            $('#edit_price_percentage').val('');
            $('#edit_net_price').val('');
        }
    }

    $('#edit_Price, #edit_special_discount_amount, #edit_percentage_amount').on('input change', function () {
        calculateDiscountedit();
    });

    $('#edit_special_discount_amount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#edit_percentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#edit_percentage_amount').val('');
            $('#edit_price_percentage').val('');
            $('#edit_net_price').val('');
        } else {
            $('#edit_percentage_amount').off('input');
            $('#edit_percentage_amount').val('');
            $('#edit_price_percentage').val('');
            $('#edit_net_price').val('');
        }
    });
});
</script>
<script>
$(document).ready(function () {
    function calculateDiscountagency() {
        let basePriceagency = parseFloat($('#agencyprice').val().replace(/,/g, ''));
        let discountTypeagency = $('#agencyspecial_discount_amount').val();
        let discountValueedit = $('#agencypercentage_amount').val().replace('%', '');
        
        if (isNaN(basePriceagency) || basePriceagency <= 0) {
            $('#agencyprice_percentage').val('');
            $('#agencynet_price').val('');
            return;
        }

        let discount = 0;

        if (discountTypeagency === 'Percentage') {
            if (discountValueedit !== '' && !isNaN(discountValueedit)) {
                discount = basePriceagency * (parseFloat(discountValueedit) / 100);
                $('#agencyprice_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceagency - discount).toFixed(2);
                $('#agencynet_price').val(numberWithCommas(netPrice));
            }
        } else if (discountTypeagency === 'Amount') {
           if (discountValueedit !== '' && !isNaN(discountValueedit)) {
                discount = parseFloat(discountValueedit);
                $('#agencyprice_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceagency - discount).toFixed(2);
                $('#agencynet_price').val(numberWithCommas(netPrice));
            }
        } else {
            $('#agencyprice_percentage').val('');
            $('#agencynet_price').val('');
        }
    }

    $('#agencyprice, #agencyspecial_discount_amount, #agencypercentage_amount').on('input change', function () {
        calculateDiscountagency();
    });

    $('#agencyspecial_discount_amount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#agencypercentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
             $('#agencyprice_percentage').val('');
            $('#agencypercentage_amount').val('');
            $('#agencynet_price').val('');
        } else {
            $('#agencypercentage_amount').off('input');
            $('#agencypercentage_amount').val('');
            $('#agencyprice_percentage').val('');
            $('#agencynet_price').val('');
        }
    });
});
</script>
<script>
$(document).ready(function () {
    function calculateDiscounteditagency() {
        let basePriceeditagency = parseFloat($('#editagency_Price').val().replace(/,/g, ''));
        let discountTypeeditagency = $('#editagency_special_discount_amount').val();
        let discountValueeditagency = $('#editagency_percentage_amount').val().replace('%', '');
        
        if (isNaN(basePriceeditagency) || basePriceeditagency <= 0) {
            $('#editagency_price_percentage').val('');
            $('#editagency_net_price').val('');
            return;
        }

        let discount = 0;

        if (discountTypeeditagency === 'Percentage') {
            if (!isNaN(discountValueeditagency)) {
                discount = basePriceeditagency * (parseFloat(discountValueeditagency) / 100);
                $('#editagency_price_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceeditagency - discount).toFixed(2);
                $('#editagency_net_price').val(numberWithCommas(netPrice));
            }
        } else if (discountTypeeditagency === 'Amount') {
            if (!isNaN(discountValueeditagency)) {
                discount = parseFloat(discountValueeditagency);
                $('#editagency_price_percentage').val(discount.toFixed(2));
                let netPrice = (basePriceeditagency - discount).toFixed(2);
                $('#editagency_net_price').val(numberWithCommas(netPrice));
            }
        } else {
            $('#editagency_price_percentage').val('');
            $('#editagency_net_price').val('');
        }
    }

    $('#editagency_Price, #editagency_special_discount_amount, #editagency_percentage_amount').on('input change', function () {
        calculateDiscounteditagency();
    });

    $('#editagency_special_discount_amount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#editagency_percentage_amount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#editagency_percentage_amount').val('');
            $('#editagency_price_percentage').val('');
            $('#editagency_net_price').val('');
        } else {
            $('#editagency_percentage_amount').off('input');
            $('#editagency_percentage_amount').val('');
            $('#editagency_price_percentage').val('');
            $('#editagency_net_price').val('');
        }
    });
});
</script>
<script>
$(function () {
    // Initialize pricing_effective_date datepicker
    $("#priceingcommemate").datepicker({
        dateFormat: "dd/mm/yy",
        onSelect: function (selectedDate) {
            var parts = selectedDate.split('/');
            var selectedDay = parseInt(parts[0]);
            var selectedMonth = parseInt(parts[1]) - 1; // JS months are 0-based
            var selectedYear = parseInt(parts[2]);

            // Create original date
            var originalDate = new Date(selectedYear, selectedMonth, selectedDay);

            // Calculate same day next month
            var nextMonth = selectedMonth + 1;
            var nextMonthYear = selectedYear;
            if (nextMonth > 11) {
                nextMonth = 0;
                nextMonthYear++;
            }

            // Try to create a date on the same day of next month
            var nextMonthDate = new Date(nextMonthYear, nextMonth, selectedDay);

            // Fallback for months without that date (e.g. 31st Feb)
            // Use the last valid day of the month
            if (nextMonthDate.getMonth() !== nextMonth) {
                nextMonthDate = new Date(nextMonthYear, nextMonth + 1, 0); // last day of the month
            }

            // Set minDate in stop_price_date
            $("#stop_price_date").datepicker("option", "minDate", nextMonthDate);

            // Clear any previously set date
            $('#stop_price_date').val('');
        }
    });

    // Initialize stop_price_date
    $("#stop_price_date").datepicker({
        dateFormat: "dd/mm/yy"
    });
});

</script>
<script>
$(document).ready(function() {
    // Get the formation date from PHP
   
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#stop_price_date").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#priceingcommemate').val();      
       
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);
 
      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: " + formationDate);
      }
    });
});
$(document).ready(function() {
    // Get the formation date from PHP
   
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#edit_stop_price_date").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#edit_priceingcommemate').val();      
       
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);
 
      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: " + formationDate);
      }
    });
});
$(document).ready(function() {
    // Get the formation date from PHP
   
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#agencystop_price_date").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#agencypriceingcommemate').val();      
       
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);
 
      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: " + formationDate);
      }
    });
});
 $(document).ready(function() {
    // Get the formation date from PHP
   
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#editagency_stop_price_date").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#editagency_priceingcommemate').val();      
       
      // Convert selectedDate and formationDate to Date objects
      var selectedDateObject = new Date(selectedDate);
      var formationDateObject = new Date(formationDate);
 
      // Compare the selected date with the formation date
      if (selectedDateObject.getTime() < formationDateObject.getTime()) {
         // Clear the input value
         $(this).val('');
         
         // Display an alert message
         alert("Cannot add before this date: " + formationDate);
      }
    });
});
$('#addcurrency').on('hidden.bs.modal', function (e) {
    console.log('Modal hidden event triggered');
});
    
$('#currency_ajax').submit(function (e) {
    e.preventDefault(); // Prevent the form from submitting normally

    var currency = $('#currencys').val();

    if (currency !== "") {
        $.ajax({
            type: 'POST',
            url: '{{ route('empcurrency.add') }}', 
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                alert('Successfully added!');
                
                // Append the new option to the select box
                $('#currency').append('<option value="' + currency + '" id="pert_' + data.id + '">' + currency + '</option>');
                $('#editcurrency').append('<option value="' + currency + '" id="pertedit_' + data.id + '">' + currency + '</option>');

                 // Append the new option to the select box
                $('#agencycurrency').append('<option value="' + currency + '" id="agencypert_' + data.id + '">' + currency + '</option>');
                $('#editagency_currency').append('<option value="' + currency + '" id="agencypertedit_' + data.id + '">' + currency + '</option>');
            
                // Optionally, you can clear the input field
                $('#currencys').val('');

                $('#addcurrency').modal('hide');
                $("#servcurrency").load(" #servcurrency > *");
            }else {
                    alert('Something went wrong. Try again.');
                }
            },
            error: function () {
                alert('AJAX error occurred.');
            }
        });
    } else {
        alert('Please enter a Currency.');
    }
});
$(document).ready(function () {
    $('.addopt_updatecurrency').click(function () {
    
        var updatecurrencyid = $('#updatecurrencyid').val();
        var updatecurrency = $('#updatecurrency').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('empcurrency-update') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'updatecurrencyid': updatecurrencyid,
                'updatecurrency': updatecurrency
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Currency updated successfully!');
                     $('#currency_update').modal('hide');
                        $("#servcurrency").load(" #servcurrency > *");
                        $('#pert_' + updatecurrencyid).text(updatecurrency);
                        $('#pertedit_' + updatecurrencyid).text(updatecurrency);
                        $('#agencypert_' + updatecurrencyid).text(updatecurrency);
                        $('#agencypertedit_' + updatecurrencyid).text(updatecurrency);
                } else {
                    console.error('Error updating Currency');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});


$(document).on('click','.currency_update' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');

    $('#updatecurrencyid').val(id);
    $('#updatecurrency').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.deletecurrency', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('empcurrency.delete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#pert_' + Id).remove();
                        $('#pertedit_' + Id).remove();
                        $('#agencypert_' + Id).remove();
                        $('#agencypertedit_' + Id).remove();
                        $("#servcurrency").load(" #servcurrency > *");
                    } else {
                        console.error('Error deleting record');
                    }
                },
                error: function () {
                    console.error('AJAX request failed');
                }
            });
        }
    });
});
</script>
<script>
 function getbothcomandpermem(id) {
               
                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    type: "get",

                    url: "{{ route('empeditbothcomandpermem') }}",

                    data: {
                        id: id
                    },

                    success: function(data)
                    {
                       
                        var conversationData = data[0];
                          $('#memid').val(data.id);
                        $('#edit_priceingcommemate').val(data.pricing_effective_date);
                         $('#edit_Price').val(data.price);
                          $('#edit_currency').val(data.currency);
                           $('#edit_special_discount_amount').val(data.special_discount_amount);
                            $('#edit_percentage_amount').val(data.percentage_amount);
                             $('#edit_price_percentage').val(data.price_persentage);
                             $('#edit_net_price').val(data.net_price);
                             $('#edit_special_discount_reason').val(data.special_discount_reason);
                             $('#edit_stop_price_date').val(data.stop_price_date);
                       
                    
                        

                       

                       

                        

                    }

                });

            }
</script>
<script>
 function getcomandpergency(id) {
               
                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    type: "get",

                    url: "{{ route('empeditbothcomandperagency') }}",

                    data: {
                        id: id
                    },

                    success: function(data)
                    {
                       
                        var conversationData = data[0];
                          $('#agencyid').val(data.id);
                        $('#editagency_priceingcommemate').val(data.pricing_effective_date);
                         $('#editagency_Price').val(data.price);
                          $('#editagency_currency').val(data.currency);
                           $('#editagency_special_discount_amount').val(data.special_discount_amount);
                            $('#editagency_percentage_amount').val(data.percentage_amount);
                             $('#editagency_price_percentage').val(data.price_persentage);
                             $('#editagency_net_price').val(data.net_price);
                             $('#editagency_special_discount_reason').val(data.special_discount_reason);
                             $('#editagency_stop_price_date').val(data.stop_price_date);
                       
                    
                        

                       

                       

                        

                    }

                });

            }
$("input[data-type='currencyss']").on({
    keyup: function() {
        formatCurrencyss($(this));
    },
    blur: function() {
        formatCurrencyss($(this), "blur");
    }
});

function formatNumberss(n) {
    // format number 1000000 to 1,234,567
    return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
}

function formatCurrencyss(input, blur) {
    // appends $ to value, validates decimal side
    // and puts cursor back in right position.
    // get input value
    var input_val = input.val();
    // don't validate empty input
    if (input_val === "") {
        return;
    }
    // original length
    var original_len = input_val.length;
    // initial caret position 
    var caret_pos = input.prop("selectionStart");
    // check for decimal
    if (input_val.indexOf(".") >= 0) {
        // get position of first decimal
        // this prevents multiple decimals from
        // being entered
        var decimal_pos = input_val.indexOf(".");
        // split number by decimal point
        var left_side = input_val.substring(0, decimal_pos);
        var right_side = input_val.substring(decimal_pos);
        // add commas to left side of number
        left_side = formatNumberss(left_side);
        // validate right side
        right_side = formatNumberss(right_side);
        // On blur make sure 2 numbers after decimal
        if (blur === "blur") {
            right_side += "00";
        }
        // Limit decimal to only 2 digits
        right_side = right_side.substring(0, 2);
        // join number by .
        input_val = left_side + "." + right_side;
    } else {
        // no decimal entered
        // add commas to number
        // remove all non-digits
        input_val = formatNumberss(input_val);
        input_val = input_val;
        // final formatting
        if (blur === "blur") {
            input_val += ".00";
        }
    }
    // send updated string to input
    input.val(input_val);
    // put caret back in the right position
    var updated_len = input_val.length;
    caret_pos = updated_len - original_len + caret_pos;
    input[0].setSelectionRange(caret_pos, caret_pos);
}

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>

@endsection()