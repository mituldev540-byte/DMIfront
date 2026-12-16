@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
@php
use Illuminate\Support\Facades\DB;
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
#req_sent .dt-buttons {margin-right: 146px;margin-bottom: 10px;}
#req_recd .dt-buttons {margin-right: 196px;margin-bottom: 10px;}
#req_sent .add-btns {float: right;	padding-right: 30px;margin-bottom: -32px;position: relative;z-index: 1;}
#req_recd .add-btns {float: right;	padding-right: 30px;margin-bottom: -32px;position: relative;z-index: 1;}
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
@media (max-width: 400px) {
    #req_recd .add-btns {margin-bottom: 0;}
    #req_recd .dt-buttons {margin-right: 0;	margin-top: 10px;}
}


</style>
    <div class="main">
      <!-- MAIN CONTENT -->
      <section class="content-header">
              <h1> Personal<span style="float:right;">Admin</span></h1>
      </section>
      <div class="main-content">
        <div class="container-fluid">
          <div class="panel">
            <div class="panel-body" style="padding-top:0px;">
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
                  <ul class="nav nav-tabs nav-tabs1 nav-justified otherTab" >
                      <li class="{{$req_recd}}"> <a href="#req_recd" data-toggle="tab"
                              class="tab_click tab_border_bottom" aria-expanded="true">
                              Membership Due </a> </li>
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
                      
                      <div class="clearfix"></div>

                      <div class="row">
                          <div class="add-btns">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalmember"  class="btn btn-primary btn-block add_new_emp">Add Membership Due</a>
                          </div>
                      </div>
                    </div>
                    
                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable4">
                
                          <thead>
                            <tr>
                              <th style="text-align: center; width: 5%;">No</th>
                              <th style="text-align:center;width:20%">Effective Date</th>
                              <th style="text-align:center;width:20%">Price</th>
                              <th style="text-align:center;width:20%">Stop Date</th>
                              <th style="text-align:center; width:8%;" class="noExport">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                          <?php 
                            $i = 1;
                            ?>
                            @foreach($Personalmembership as $membership)  
                            <tr>
                            <td style="text-align:center;">{{$i}}</td>  
                            <td style="">{{$membership->effectivedate}}</td> 
                            <td style="text-align:right">${{$membership->netprice}}</td>    
                            <td style="">{{$membership->stopdate}}</td> 
                            <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="javascript:void(0)" data-toggle="modal" data-target="#editmyModalmember" onclick="getMembership({{ $membership->id }});"><i class="fa fa-edit"></i></a>

                            <form action="{{ route('personalmembership.destroy',$membership->id) }}" method="post" style="display:none" id="delete-id-{{$membership->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                    {event.preventDefault();document.getElementById('delete-id-{{$membership->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>  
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
                          <div class="add-btns">
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalagent"  class="btn btn-primary btn-block add_new_emp">Add Agency Due</a>
                          </div>
                      </div>
                    </div>
                    
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable5">
                
                          <thead>
                            <tr>
                              <th style="text-align: center; width: 5%;">No</th>
                              <th style="text-align:center;width:20%">Effective Date</th>
                              <th style="text-align:center;width:20%">Price</th>
                              <th style="text-align:center;width:20%">Stop Date</th>
                              <th style="text-align:center; width:8%;" class="noExport">Action</th>
                            </tr>
                          </thead>							
                          <tbody>
                            <?php 
                            $i = 1;
                            ?>
                            @foreach($Personalagency as $agency)  
                            <tr>
                            <td style="text-align:center;">{{$i}}</td>  
                            <td style="">{{$agency->effectivedate}}</td> 
                            <td style="text-align:right">${{$agency->netprice}}</td>    
                            <td style="">{{$agency->stopdate}}</td> 
                            <td style="text-align:center;">
                            <a class="btn-action btn-view-edit" href="javascript:void(0)" data-toggle="modal" data-target="#editmyModalagency" onclick="getpersonalAgency({{ $agency->id }});"><i class="fa fa-edit"></i></a>

                            <form action="{{ route('personalagency.destroy',$agency->id) }}" method="post" style="display:none" id="delete-id-{{$agency->id}}">
                            {{csrf_field()}} {{method_field('DELETE')}}
                            </form>
                            <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))
                                                    {event.preventDefault();document.getElementById('delete-id-{{$agency->id}}').submit();} else{event.preventDefault();}" href=""><i class="fa fa-trash"></i></a></td>  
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
  <!-- Modal Request Start-->
    <div id="myModalmember" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('personalmembership.store') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title">Membership Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group">
                                <div class="row ">
                                    <div class="">
                                        <label class="control-label col-md-3 text-right">Pricing Effective Date:</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-5 pr-0"><input type="text" name="effectivedate" id="effectivedate" class="form-control opendate"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp
                               
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <div class="">
                                            <select class="form-control fsc-input" name="currency"
                                                id="currency">
                                                <option value="">Select</option>
                                                @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="pert_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-md-3">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="price" id="price" data-type="currencyss" placeholder="Price" style="text-align:right;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <div class="">
                                            <select class="form-control fsc-input" name="discount"
                                                id="discount">
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Amount">Amount</option>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-1 col-md-2" style="padding-left: 0;width: 12%;">
                                    <input type="text" name="peramount" id="peramount" class="form-control" placeholder="Discount" style="text-align:right;"> 
                                    </div>
                                     <div class="col-lg-1 col-md-2" style="padding: 0px;">
                                    <input type="text" name="amount" id="amount" class="form-control" placeholder="Total Discount Amount" style="text-align:right;"> 
                                    </div>
                                     <label class="control-label col-lg-2 col-md-1 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-xs-2">
                                    <input type="text" name="netprice" id="netprice" class="form-control" value="" placeholder="Net Price" style="text-align:right;"> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="reason" id="reason" placeholder="Special Discount Reason">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Stop Pricing Date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control opendate" name="stopdate" id="stopdate">
                                    </div>
                                </div>
                            </div>
                            
                            </br>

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
    <div id="editmyModalmember" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('updatepersonalmembership') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title">Membership Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group">
                                <div class="row ">
                                    <div class="">
                                        <label class="control-label col-md-3 text-right">Pricing Effective Date:</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-5 pr-0"><input type="text" name="effectivedate" id="editeffectivedate" class="form-control opendate"></div>
                                            <input type="hidden" name="editmemberid" id="editmemberid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp
                               
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <div class="">
                                            <select class="form-control fsc-input" name="currency"
                                                id="editcurrency">
                                                <option value="">Select</option>
                                                @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="pertedit_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-md-3">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="price" id="editprice" data-type="currencyss" placeholder="Price" style="text-align:right;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <div class="">
                                            <select class="form-control fsc-input" name="discount"
                                                id="editdiscount">
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Amount">Amount</option>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-1 col-md-2" style="padding-left: 0;width: 12%;">
                                    <input type="text" name="peramount" id="editperamount" class="form-control" placeholder="Discount" style="text-align:right;"> 
                                    </div>
                                     <div  class="col-lg-1 col-md-2" style="padding: 0px;">
                                    <input type="text" name="amount" id="editamount" class="form-control" placeholder="Total Discount Amount" style="text-align:right;"> 
                                    </div>
                                     <label class="control-label col-lg-2 col-md-1 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-xs-2">
                                    <input type="text" name="netprice" id="editnetprice" class="form-control" value="" placeholder="Net Price" style="text-align:right;"> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="reason" id="editreason" placeholder="Special Discount Reason">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Stop Pricing Date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control opendate" name="stopdate" id="editstopdate">
                                    </div>
                                </div>
                            </div>
                            
                            </br>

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

    <div id="myModalagent" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('personalagency.store') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title">Agency Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group">
                                <div class="row ">
                                    <div class="">
                                        <label class="control-label col-md-3 text-right">Pricing Effective Date:</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-5 pr-0"><input type="text" name="agencyeffectivedate" id="agencyeffectivedate" class="form-control opendate"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp
                               
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencycurrency"
                                                id="agencycurrency">
                                                <option value="">Select</option>
                                                @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="agencypert_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-md-3">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="agencyprice" id="agencyprice" data-type="currencyss" placeholder="Price" style="text-align:right;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencydiscount"
                                                id="agencydiscount">
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Amount">Amount</option>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-1 col-md-2" style="padding-left: 0;width: 12%;">
                                    <input type="text" name="agencyperamount" id="agencyperamount" class="form-control" placeholder="Discount" style="text-align:right;"> 
                                    </div>
                                     <div class="col-lg-1 col-md-2" style="padding: 0px;">
                                    <input type="text" name="agencyamount" id="agencyamount" class="form-control" placeholder="Total Discount Amount" style="text-align:right;"> 
                                    </div>
                                     <label class="control-label col-lg-2 col-md-1 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-xs-2">
                                    <input type="text" name="agencynetprice" id="agencynetprice" class="form-control" value="" placeholder="Net Price" style="text-align:right;"> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="agencyreason" id="agencyreason" placeholder="Special Discount Reason">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Stop Pricing Date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control opendate" name="agencystopdate" id="agencystopdate">
                                    </div>
                                </div>
                            </div>
                            
                            </br>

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
     <div id="editmyModalagency" class="modal fade" role="dialog">
        <div class="modal-dialog" style="">
            <form method="post" id="saveRequest" action="{{ route('updatepersonalagency') }}"
                class="form-horizontal" enctype="multipart/form-data">
                {{ csrf_field() }}

                <!-- Modal content-->
                <div class="modal-content" style="">
                    <div class="modal-header icon-header">
                        <h4 class="modal-title">Agency Due</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" style="max-width: 800px;width: 100%;">
                        <div style="">
                            <div class="form-group">
                                <div class="row ">
                                    <div class="">
                                        <label class="control-label col-md-3 text-right">Pricing Effective Date:</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-5 pr-0"><input type="text" name="agencyeffectivedate" id="edit_agencyeffectivedate" class="form-control opendate"></div>
                                             <input type="hidden" name="editagencyid" id="editagencyid">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php
                            $Currency =  DB::table('Currency')->orderby('currency','asc')->get();
                            @endphp
                               
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Currency:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencycurrency"
                                                id="edit_agencycurrency">
                                                <option value="">Select</option>
                                                @foreach ($Currency as $cur)
                                                <option value="{{ $cur->currency }}" id="agencyedit_pertedit_{{$cur->id}}" >{{ $cur->currency }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-md-3">
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#addcurrency" style="margin-right: 0;"><i class="fa fa-plus"></i></a> &nbsp;&nbsp;&nbsp;
                                        <a class="btn btn-primary" data-toggle="modal" data-target="#listcurrency"><i class="fa fa-minus"></i></a>
                                    </div>
                                </div>
                            </div>
                           
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="agencyprice" id="edit_agencyprice" data-type="currencyss" placeholder="Price" style="text-align:right;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Amount:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-2">
                                        <div class="">
                                            <select class="form-control fsc-input" name="agencydiscount"
                                                id="edit_agencydiscount">
                                                <option value="">Select</option>
                                                <option value="Percentage">Percentage</option>
                                                <option value="Amount">Amount</option>
                                            </select>
                                        </div>
                                    </div> 
                                    <div class="col-lg-1 col-md-2" style="padding-left: 0;width: 12%;">
                                    <input type="text" name="agencyperamount" id="edit_agencyperamount" class="form-control" placeholder="Discount" style="text-align:right;"> 
                                    </div>
                                     <div  class="col-lg-1 col-md-2" style="padding: 0px;">
                                    <input type="text" name="agencyamount" id="edit_agencyamount" class="form-control" placeholder="Total Discount Amount" style="text-align:right;"> 
                                    </div>
                                     <label class="control-label col-lg-2 col-md-1 text-right" ><strong>Net Price:</strong> <span class="star-required"></span></label>
                                    <div class="col-lg-2 col-xs-2">
                                    <input type="text" name="agencynetprice" id="edit_agencynetprice" class="form-control" value="" placeholder="Net Price" style="text-align:right;"> 
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Special Discount Reason:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control" name="agencyreason" id="edit_agencyreason" placeholder="Special Discount Reason">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <label class="control-label col-md-3 text-right" ><strong>Stop Pricing Date:</strong> <span class="star-required"></span></label>
                                    <div class="col-md-4">
                                        <input class="form-control opendate" name="agencystopdate" id="edit_agencystopdate">
                                    </div>
                                </div>
                            </div>
                            
                            </br>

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
                <div class="modal-body" style="width: 100%;">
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
                    <div class="modal-body" style="width: 100%;">
                    <input type="hidden" id="updatecurrencyid" name="updatecurrencyid"  class="form-control" value="" />
                    <input type="text" id="updatecurrency" name="updatecurrency"  class="form-control" />
                    </div>
                    <div class="modal-footer">
                    <div class="col-xs-12">
                        <div class="button-box">
                        <ul style="margin-top: 0;">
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
    </script>  
<script>
  $(function() {
    $(".opendate").datepicker({
      dateFormat: "mm/dd/yy" // Set the date format to mm/dd/yyyy
    });
  });
document.getElementById('effectivedate').addEventListener('input', function (e) { 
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
document.getElementById('stopdate').addEventListener('input', function (e) { 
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

document.getElementById('editeffectivedate').addEventListener('input', function (e) { 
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
document.getElementById('editstopdate').addEventListener('input', function (e) { 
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

document.getElementById('agencyeffectivedate').addEventListener('input', function (e) { 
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
document.getElementById('edit_agencyeffectivedate').addEventListener('input', function (e) { 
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
document.getElementById('agencystopdate').addEventListener('input', function (e) { 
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

document.getElementById('edit_agencystopdate').addEventListener('input', function (e) { 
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
$(document).ready(function () {
    $('#discount').change(function () {
        var selected = $(this).val();

        if (selected == 'Percentage') {
            $('#peramount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                } else {
                    $(this).val('');
                }
            });
        } else if (selected == 'Amount') {
            $('#peramount').off('input').on('input', function () {
                let val = $(this).val().replace(/[^0-9.]/g, '');
                $(this).val(val);
            });
        } else {
            $('#peramount').off('input');
            $('#peramount').val('');
        }
    });
});
$(document).ready(function () {
    function calculateDiscount() {
        let basePrice = parseFloat($('#price').val().replace(/,/g, ''));
        let discountType = $('#discount').val();
        let discountValue = $('#peramount').val().replace('%', '');
        
        if (isNaN(basePrice) || basePrice <= 0) {
            $('#amount').val('');
            $('#netprice').val('');
            return;
        }

        let discount = 0;

        if (discountType === 'Percentage') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = basePrice * (parseFloat(discountValue) / 100);
                $('#amount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#netprice').val(numberWithCommas(netPrice));
            }
        } else if (discountType === 'Amount') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = parseFloat(discountValue);
                $('#amount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#netprice').val(numberWithCommas(netPrice));
            }
        } else {
            $('#amount').val('');
            $('#netprice').val('');
        }
    }

    $('#price, #discount, #peramount').on('input change', function () {
        calculateDiscount();
    });

    $('#discount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#peramount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#amount').val('');
            $('#peramount').val('');
            $('#netprice').val('');
        } else {
            $('#peramount').off('input');
            $('#peramount').val('');
            $('#amount').val('');
            $('#netprice').val('');
        }
    });
});
$(document).ready(function() {
    // Get the formation date from PHP
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#stopdate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#effectivedate').val();       
        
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
$(document).ready(function () {
    $('#editdiscount').change(function () {
        var selected = $(this).val();

        if (selected == 'Percentage') {
            $('#editperamount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                } else {
                    $(this).val('');
                }
            });
        } else if (selected == 'Amount') {
            $('#editperamount').off('input').on('input', function () {
                let val = $(this).val().replace(/[^0-9.]/g, '');
                $(this).val(val);
            });
        } else {
            $('#editperamount').off('input');
            $('#editperamount').val('');
        }
    });
});
$(document).ready(function () {
    function editcalculateDiscount() {
        let basePrice = parseFloat($('#editprice').val().replace(/,/g, ''));
        let discountType = $('#editdiscount').val();
        let discountValue = $('#editperamount').val().replace('%', '');
        
        if (isNaN(basePrice) || basePrice <= 0) {
            $('#editamount').val('');
            $('#editnetprice').val('');
            return;
        }

        let discount = 0;

        if (discountType === 'Percentage') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = basePrice * (parseFloat(discountValue) / 100);
                $('#editamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#editnetprice').val(numberWithCommas(netPrice));
            }
        } else if (discountType === 'Amount') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = parseFloat(discountValue);
                $('#editamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#editnetprice').val(numberWithCommas(netPrice));
            }
        } else {
            $('#editamount').val('');
            $('#editnetprice').val('');
        }
    }

    $('#editprice, #editdiscount, #editperamount').on('input change', function () {
        editcalculateDiscount();
    });

    $('#editdiscount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#editperamount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#editamount').val('');
            $('#editperamount').val('');
            $('#editnetprice').val('');
        } else {
            $('#editperamount').off('input');
            $('#editperamount').val('');
            $('#editamount').val('');
            $('#editnetprice').val('');
        }
    });
});
$(document).ready(function() {
    // Get the formation date from PHP
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#editstopdate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#editeffectivedate').val();       
        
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
    $("#edit_agencystopdate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#edit_agencyeffectivedate').val();       
        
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
function getMembership(id) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "get",
        url: "{{ route('getpesonalmebership') }}",
        data: {
            id: id
        },
    success: function(response) {
        
        if (response.success && response.data) {
            $('#editmemberid').val(response.data.id);
            $('#editeffectivedate').val(response.data.effectivedate);
            $('#editcurrency').val(response.data.currency);
            $('#editprice').val(response.data.price);
            $('#editdiscount').val(response.data.discount);
            $('#editperamount').val(response.data.peramount);
            $('#editamount').val(response.data.amount);
            $('#editnetprice').val(response.data.netprice);
            $('#editreason').val(response.data.reason);
            $('#editstopdate').val(response.data.stopdate);
        } else {
            alert('Personal membership data not found.');
        }
    }
});
}

$(document).ready(function () {
    $('#agencydiscount').change(function () {
        var selected = $(this).val();

        if (selected == 'Percentage') {
            $('#agencyperamount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                } else {
                    $(this).val('');
                }
            });
        } else if (selected == 'Amount') {
            $('#agencyperamount').off('input').on('input', function () {
                let val = $(this).val().replace(/[^0-9.]/g, '');
                $(this).val(val);
            });
        } else {
            $('#agencyperamount').off('input');
            $('#agencyperamount').val('');
        }
    });
});
$(document).ready(function () {
    function agencycalculateDiscount() {
        let basePrice = parseFloat($('#agencyprice').val().replace(/,/g, ''));
        let discountType = $('#agencydiscount').val();
        let discountValue = $('#agencyperamount').val().replace('%', '');
        
        if (isNaN(basePrice) || basePrice <= 0) {
            $('#agencyamount').val('');
            $('#agencynetprice').val('');
            return;
        }

        let discount = 0;

        if (discountType === 'Percentage') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = basePrice * (parseFloat(discountValue) / 100);
                $('#agencyamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#agencynetprice').val(numberWithCommas(netPrice));
            }
        } else if (discountType === 'Amount') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = parseFloat(discountValue);
                $('#agencyamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#agencynetprice').val(numberWithCommas(netPrice));
            }
        } else {
            $('#agencyamount').val('');
            $('#agencynetprice').val('');
        }
    }

    $('#agencyprice, #agencydiscount, #agencyperamount').on('input change', function () {
        agencycalculateDiscount();
    });

    $('#agencydiscount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#agencyperamount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#agencyamount').val('');
            $('#agencyperamount').val('');
            $('#agencynetprice').val('');
        } else {
            $('#agencyperamount').off('input');
            $('#agencyperamount').val('');
            $('#agencyamount').val('');
            $('#agencynetprice').val('');
        }
    });
});
$(document).ready(function () {
    function editagencycalculateDiscount() {
        let basePrice = parseFloat($('#edit_agencyprice').val().replace(/,/g, ''));
        let discountType = $('#edit_agencydiscount').val();
        let discountValue = $('#edit_agencyperamount').val().replace('%', '');
        
        if (isNaN(basePrice) || basePrice <= 0) {
            $('#edit_agencyamount').val('');
            $('#edit_agencynetprice').val('');
            return;
        }

        let discount = 0;

        if (discountType === 'Percentage') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = basePrice * (parseFloat(discountValue) / 100);
                $('#edit_agencyamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#edit_agencynetprice').val(numberWithCommas(netPrice));
            }
        } else if (discountType === 'Amount') {
            if (discountValue !== '' && !isNaN(discountValue)) {
                discount = parseFloat(discountValue);
                $('#edit_agencyamount').val(discount.toFixed(2));
                let netPrice = (basePrice - discount).toFixed(2);
                $('#edit_agencynetprice').val(numberWithCommas(netPrice));
            }
        } else {
            $('#edit_agencyamount').val('');
            $('#edit_agencynetprice').val('');
        }
    }

    $('#edit_agencyprice, #edit_agencydiscount, #edit_agencyperamount').on('input change', function () {
        editagencycalculateDiscount();
    });

    $('#edit_agencydiscount').on('change', function () {
        if ($(this).val() === 'Percentage') {
            $('#edit_agencyperamount').off('input').on('input', function () {
                let val = $(this).val().replace('%', '');
                if (!isNaN(val) && val !== '') {
                    $(this).val(val + '%');
                }
            });
            $('#edit_agencyamount').val('');
            $('#edit_agencyperamount').val('');
            $('#edit_agencynetprice').val('');
        } else {
            $('#edit_agencyperamount').off('input');
            $('#edit_agencyperamount').val('');
            $('#edit_agencyamount').val('');
            $('#edit_agencynetprice').val('');
        }
    });
});
$(document).ready(function() {
    // Get the formation date from PHP
    
    // Listen for changes in the input field (assuming the calendar updates the input)
    $("#agencystopdate").on('change', function() {
        // Get the selected date
        var selectedDate = $(this).val();
        var formationDate = $('#agencyeffectivedate').val();       
        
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
            url: '{{ route('currency.add') }}', 
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                alert('Successfully added!');
                
                // Append the new option to the select box
                $('#currency').append('<option value="' + currency + '" id="pert_' + data.id + '">' + currency + '</option>');
                $('#editcurrency').append('<option value="' + currency + '" id="pertedit_' + data.id + '">' + currency + '</option>');

                 $('#agencycurrency').append('<option value="' + currency + '" id="agencypert_' + data.id + '">' + currency + '</option>');
                $('#editagency_currency').append('<option value="' + currency + '" id="agencyedit_pertedit_' + data.id + '">' + currency + '</option>');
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
            url: '{{ route('currency-update') }}',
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
                url: '{{ route('currency.delete') }}',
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
 function getpersonalAgency(id) {
               
                $.ajaxSetup({

                    headers: {

                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                    }

                });

                $.ajax({

                    type: "get",

                    url: "{{ route('getpesonalagency') }}",

                    data: {
                        id: id
                    },

                     success: function(response) {
        
                        if (response.success && response.data) {
                            $('#editagencyid').val(response.data.id);
                            $('#edit_agencyeffectivedate').val(response.data.effectivedate);
                            $('#edit_agencycurrency').val(response.data.currency);
                            $('#edit_agencyprice').val(response.data.price);
                            $('#edit_agencydiscount').val(response.data.discount);
                            $('#edit_agencyperamount').val(response.data.peramount);
                            $('#edit_agencyamount').val(response.data.amount);
                            $('#edit_agencynetprice').val(response.data.netprice);
                            $('#edit_agencyreason').val(response.data.reason);
                            $('#edit_agencystopdate').val(response.data.stopdate);
                        } else {
                            alert('Personal membership data not found.');
                        }
                    }

                });

            }
function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
</script>
@endsection()