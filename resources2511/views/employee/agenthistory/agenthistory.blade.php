@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
@endphp
<style>

        .dataTables_length, .dataTables_info {
            width: 26% !important;
            display: inline-block;
        }

    .howtodopopup .form-group{margin-bottom:10px!important; display:block!important;}
    .howtodopopup .form-group .form-control{width:100%;}
    label{float:left;}
    .box-tools{
        position:absolute !important;
        margin-top: 7px !important;
        /*margin-right: 150px !important;*/
    }
    .page-title {
        display: -ms-flexbox;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: justify;
        justify-content: space-between;
        -ms-flex-direction: row;
        flex-direction: row;
        padding: 8px 18px !important;
        box-shadow: 0 1px 2px rgba(0,0,0,.1);
        background-color: #D6EBFA !important;
        text-align: center;
    }
   
    .buttons-excel:hover{
     background: #008d4c !important;
 }

 .table-title a{margin-right: 7px !important;}
 .buttons-pdf:hover{
     background: #f6f6f6  !important;
 }
 .buttons-print:hover{
     background: #367fa9 !important;
 }
 .fa{
    font-size: 16px !important;
}
.content-header.page-title h2 {
    margin: 0;
    font-size: 22px!important;
    font-weight: 600!important;
    color: #222!important;
}
@media only screen and (max-width: 991px){
    .table-title a {
        margin-top: 0px !important; 
        margin-right: -10px !important;
    }
}
@media only screen and (max-width: 860px){
    .box-header>.box-tools{
        position: relative !important;
        /*margin-right: 5px !important;*/
        margin-top: 0px !important;
    }
}
@media only screen and (max-width: 490px){
    div.dataTables_wrapper div.dataTables_filter{
        width: 98%;
        display: flex;
    }
    div.dataTables_wrapper div.dataTables_filter label{
        width: 84%;
    }
    .table-title a {
        margin-top: -34px !important;
        margin-right: 10px !important;
    }
    .box-header>.box-tools {
        position: relative !important;
        margin-top: 30px !important;
        /*margin-right: 120px !important;*/
    }
    .box-header {
        padding: 10px !important;
    }

    .table-title{ width: 100%;text-align: center;}
    .table-title a {
    margin-top: 4px !important;
    margin-right: 10px !important;
    float: none;
    text-align: center;
    display: inline-block;
}
}
div#work_to_do_table_paginate {
    display: block !important;
}
.pull-right-add {

    left: 51% !important;

    padding-left:134px;

}

/* ===== */

#exampleletter_info {
	padding-top: 2px;
	margin-left: 20px;
	margin-bottom: 0 !important;
      position: absolute;
    bottom: 14px;
}
.text-center.ac-td {
	white-space: nowrap;
}
.text-center.ac-td a {
	display: inline-block;
	width: 30px;
	margin-right: 5px !important;
}
.dt-buttons img {width: 25px;}
.table-responsive {width: 100%;}
.add-btns {float: right;margin-bottom: -32px;position: relative;z-index: 1;}
.dt-buttons {margin-right: 0px;margin-bottom: 10px;}
div.dataTables_wrapper div.dataTables_filter label { display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}


@media(max-width: 767px) {
    .table-responsive {
        overflow: auto !important;
        border: none !important;
    }
}

@media (max-width:550px) {
    .dataTables_filter {width: 100% !important;}
}

@media (max-width:400px) {
    .add-btns {margin-bottom: 10px;}
    .dt-buttons {margin-right: 0px;}
    
}

#customDateRange{
    padding-right:0px !important;
    padding-left:0px !important;
}

.row.align-items-end select.form-control {
    padding-bottom: 3px !important;
}

@media (max-width:1400px) {
.respbtn{

}
}

@media (max-width:1330px) {
    .responrow{
    flex-wrap: wrap;
        
    }
    div.respbtn{
margin-top: 14px !important;
}
}
@media (max-width:1555px) {
.resjum{
    right: 22px !important;
}
}


 table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_disabled, table.dataTable thead>tr>th.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>td.sorting{
 background: #ffff99 !important;
 }

 div#exampleletter_paginate {
    margin-top: 7px;
}

.panel-title {
    font-size: 24px !important;
}



</style>
<?php 
    $agents = DB::table('agents')->select('id', 'company_name')->orderby('company_name','ASC')->get();
?>
<div class="main">
    
    <!-- Content Header (Page header) -->

       <section class="content-header">

              <h1 class="panel-title">Agent History<span style="float:right;">Add / View / Edit</span></h1>

      </section>
   
   <!-- Main content -->
   <section class="main-content">

        <div class="container-fluid">

            <div class="panel">

                <div class="panel-body">

                    <div class="panel-body-form">

      <div class="col-md-12">
        
     @if ( session()->has('success') )
     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>
     @endif
     @if ( session()->has('error') )
     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>
     @endif  
      <form class="form-horizontal" action="{{ route('empagenthistory.index') }}" method="post">

        {{csrf_field()}}
        <div class="row align-items-end responrow" style="display: flex;">

            <div class="col-md-3" style="position: relative;">
                <label for="AgentAgency" class="form-label">Agent / Agency</label>
                <select id="AgentAgency" name="AgentAgency" class="form-control">
                    <option value="">Select</option>
                    @foreach($agents as $agentsdetil)
                        <option value="{{ $agentsdetil->id }}" <?php if(isset($_POST['AgentAgency']) && $_POST['AgentAgency'] == $agentsdetil->id) { echo 'selected'; } ?>>{{ $agentsdetil->company_name }}</option>
                    @endforeach
                </select>
                <div class="col-md-1 resjum" style="position: absolute;top: 0;right: 20px;">
                <a href="{{ url('/employee/empagent') }}" title="Agent / Agency" target="_blank" style="display: inline-block;">
                <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   
            </div>
            </div>
            

            <div class="col-md-2" style="position: relative;">
                <label for="Product" class="form-label">Product</label>
                <input type="hidden" id="selectedProduct" value="<?php echo isset($_POST['Product']) ? $_POST['Product'] : ''; ?>">
                <select id="Product" name="Product" class="form-control">
                    <option value="">Select</option>
                    
                </select>
                <div class="col-md-1" style="position: absolute;top: 0;right: 20px;">
                <a href="" id="mylinkjump"  title="Product" target="_blank" style="display: inline-block;">
                <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   
            </div>
            </div>
            

            <div class="col-md-2">
                <label for="Companyname" class="form-label">Company Name</label>
                <input type="hidden" id="selectedCompanyname" value="<?php echo isset($_POST['Companyname']) ? $_POST['Companyname'] : ''; ?>">
                <select id="Companyname" name="Companyname" class="form-control">
                    <option value="">Select</option>
                    
                </select>
            </div>

            <div class="col-md-3">
                <label for="CompanyProduct" class="form-label">Company Product</label>
                <input type="hidden" id="selectedCompanyProduct" value="<?php echo isset($_POST['CompanyProduct']) ? $_POST['CompanyProduct'] : ''; ?>">
                <select id="CompanyProduct" name="CompanyProduct" class="form-control">
                    <option value="">Select</option>
                    
                </select>
            </div>

            <div class="col-md-2">
                <label for="Period" class="form-label">Period</label>
                <select id="Period" name="Period" class="form-control">
                    <option value="">Select</option>
                    <option value="Monthly" <?php if(isset($_POST['Period']) && $_POST['Period'] == 'Monthly') { echo 'selected'; } ?>>Monthly</option>
                    <option value="Yearly" <?php if(isset($_POST['Period']) && $_POST['Period'] == 'Yearly') { echo 'selected'; } ?>>Yearly</option>
                    <option value="Custom" <?php if(isset($_POST['Period']) && $_POST['Period'] == 'Custom') { echo 'selected'; } ?>>Custom</option>
                </select>
            </div>

            <div class="col-md-1" id="monthRange" <?php if(isset($_POST['Period']) && $_POST['Period'] == 'Monthly') { ?> style="display: block;"  <?php } else { ?> style="display: none;" <?php } ?>>
                <label for="Month" class="form-label">Month</label>
                <select id="Month" name="Month" class="form-control">
                    <option value="">Select</option>
                    <option value="01" <?php if(isset($_POST['Month']) && $_POST['Month'] == '01') { echo 'selected'; } ?>>January</option>
                    <option value="02" <?php if(isset($_POST['Month']) && $_POST['Month'] == '02') { echo 'selected'; } ?>>February</option>
                    <option value="03" <?php if(isset($_POST['Month']) && $_POST['Month'] == '03') { echo 'selected'; } ?>>March</option>
                    <option value="04" <?php if(isset($_POST['Month']) && $_POST['Month'] == '04') { echo 'selected'; } ?>>April</option>
                    <option value="05" <?php if(isset($_POST['Month']) && $_POST['Month'] == '05') { echo 'selected'; } ?>>May</option>
                    <option value="06" <?php if(isset($_POST['Month']) && $_POST['Month'] == '06') { echo 'selected'; } ?>>June</option>
                    <option value="07" <?php if(isset($_POST['Month']) && $_POST['Month'] == '07') { echo 'selected'; } ?>>July</option>
                    <option value="08" <?php if(isset($_POST['Month']) && $_POST['Month'] == '08') { echo 'selected'; } ?>>August</option>
                    <option value="09" <?php if(isset($_POST['Month']) && $_POST['Month'] == '09') { echo 'selected'; } ?>>September</option>
                    <option value="10" <?php if(isset($_POST['Month']) && $_POST['Month'] == '10') { echo 'selected'; } ?>>October</option>
                    <option value="11" <?php if(isset($_POST['Month']) && $_POST['Month'] == '11') { echo 'selected'; } ?>>November</option>
                    <option value="12" <?php if(isset($_POST['Month']) && $_POST['Month'] == '12') { echo 'selected'; } ?>>December</option>
                </select>
            </div>

            <div class="col-md-1" id="yearRange" <?php if (isset($_POST['Period']) && ($_POST['Period'] == 'Yearly' || $_POST['Period'] == 'Monthly')) { ?>style="display: block;" <?php } else { ?> style="display: none;" <?php } ?>>
                <label for="Year" class="form-label">Year</label>
                <select id="Year" name="Year" class="form-control">
                    <option value="">Select</option>
                    @for($y = 2018; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" <?php if(isset($_POST['Year']) && $_POST['Year'] == $y) { echo 'selected'; } ?>>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-3" id="customDateRange" <?php if(isset($_POST['Period']) && $_POST['Period'] == 'Custom') { ?> style="display: block;" <?php } else { ?> style="display: none;" <?php } ?>>
                <div class="col-md-6">
                    <label for="fromDate" class="form-label">From</label>
                    <input type="text" name="fromDate" id="fromDate" value="<?php echo isset($_POST['fromDate']) ? $_POST['fromDate'] : ''; ?>" class="form-control opendate">
                </div>
                <div class="col-md-6">
                    <label for="toDate" class="form-label">To</label>
                    <input type="text" name="toDate" id="toDate" value="<?php echo isset($_POST['toDate']) ? $_POST['toDate'] : ''; ?>" class="form-control opendate">
                </div>
            </div>

            <div class="col-md-1 respbtn" style="margin-top: 27px !important;">
                <button type="submit" id="searchButton" class="btn btn-primary w-100">Search</button>
            </div>

        </div>
     </form></br>
     
     <div class="add-btns">

    <!-- <a href="{{route('agenthistory.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important; min-width:120px">Add Insurance History</a> -->

       </div>
     <div class="table-responsive">
      <table class="table table-hover table-bordered" id="exampleletter">
       <thead>
        <tr>
           <tr>
                <th style="text-align: center;width: 20px;">No</th>
                <th style="text-align: center;width: 40px;">Effective Date <br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    Expire Date
                </th>
                <th style="text-align: center;width: 110px;">
                    Policy Number<br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    Type of Policy
                </th>
                <th style="text-align: center;width: 180px;">
                    Member ID<br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    Member Name
                </th>
                <th style="text-align: center;width: 130px;" class="noExport">Insurance Company</th>
                <th style="text-align: center;width: 180px;" class="noExport">Wholseller</th>
                <th style="text-align: center;width: 100px;">Total Premium</th>
                <th style="text-align: center;width: 130px;">State</th>
                <th style="text-align: center;width: 120px;" class="noExport">Com Rate </th> 
                <th style="text-align: center;width: 120px;" class="noExport">Amount </th> 
            </tr>
     </tr>
 </thead>
 <tbody>
  @foreach ($datains as $ins)
                <tr>
                    <td style="text-align: center;"></td>
                    <td style="text-align: center;">

                        {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                        <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                        {{date('m/d/Y',strtotime($ins->expiry_date))}}


                    </td>
                    
                    <td style="text-align: center;">
                    <a href="{{ url('https://domyinsurance.com/live/Ganesh-Admin/customer/' . $ins->member_id . '/edit?tab=6&active=1&modal='.$ins->id.'') }}" style="text-decoration: underline;">
                        {{ $ins->policy_number ?? '' }}

                        <br>
                    
                    <?php
                        $polidata = DB::table('cust_commricial_ind')->where('id', $ins->comm_id)->value('ind_name');
                        echo $polidata ?? '';
                        ?>
                        </a>
                    </td>
                    <td>
                        <?php
                            $cdata = DB::table('customers')
                                ->where('id', $ins->member_id)
                                ->select('company_name', 'filename')
                                ->first();

                            if (!empty($cdata)) {
                                // Filename with underline
                                echo '<a href="https://domyinsurance.com/live/Ganesh-Admin/customer" style="text-decoration: underline;">' 
                                    . htmlspecialchars($cdata->filename) . 
                                    '</a>';
                                
                                // Line break and company name below
                                echo '<br><a href="https://domyinsurance.com/live/Ganesh-Admin/customer">'
                                    . htmlspecialchars($cdata->company_name) . 
                                    '</a>';
                            } else {
                                echo '';
                            }
                            ?>
                    </td>
                    <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->ins_company ?? '' }}</a></td>
                    <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->wholseller ?? '' }}</a></td>
                    <td style="text-align: right;"><a href="#" data-toggle="modal" data-target="#editaddpriview" data-type="com" class="redius edit_prii"     data-memberid="{{ $ins->member_id }}" data-premiumid="{{ $ins->id }}"
        style="margin-right: 15px;">{{ $ins->total_prime ?? '' }}</a></td>
                    <?php 
                        $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                        ?>
                        <td style="text-align: center;">
                            @if(!empty($agentData->basic_state))
                                <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  
                                    data-content="{{ $agentData->basic_state }}">
                                    <i class="fa fa-eye"></i>
                                </a>
                            @endif
                        </td>
                        <?php
                        $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                        $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first();
                    
                        $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                        $rate = isset($list->rate) ? $list->rate : 0;
                    
                        $premium_count = str_replace(",", "", $premium_count);
                        $premium_count = (float) $premium_count; 
                        $rate = (float) $rate;
                        $total_amount = ($premium_count * $rate) / 100;

                        ?>
                        <td style="text-align: right;">{{ $rate }}%</td>
                        <?php $premium_count = DB::table('total_premium')->where('member_id',$ins->member_id)->where('policy_id',$ins->id)->first(); ?>
                        <td style="text-align: right;">{{ number_format((float) str_replace(',', '', $premium_count->premium_count) * 10 / 100, 2) }}</td>

                </tr>
            @endforeach
            @foreach ($datainb as $ins)
            <tr>
                <td style="text-align: center;"></td>
                <td style="text-align: center;">

                    {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    {{date('m/d/Y',strtotime($ins->expiry_date))}}


                </td>
                
                <td style="text-align: center;">
                <a href="{{ url('https://domyinsurance.com/live/Ganesh-Admin/customer/' . $ins->member_id . '/edit?tab=13&active=1&modalb='.$ins->id.'') }}" style="text-decoration: underline;">
                    {{ $ins->policy_number ?? '' }}

                    <br>
                
                <?php
                    $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');
                    echo $polidata ?? '';
                    ?>
                    </a>
                </td>
                <td>
                    <?php
                        $cdata = DB::table('customers')
                            ->where('id', $ins->member_id)
                            ->select('company_name', 'filename')
                            ->first();

                        if (!empty($cdata)) {
                            // Filename with underline
                            echo '<a href="https://domyinsurance.com/live/Ganesh-Admin/customer" style="text-decoration: underline;">' 
                                . htmlspecialchars($cdata->filename) . 
                                '</a>';
                            
                            // Line break and company name below
                            echo '<br><a href="https://domyinsurance.com/live/Ganesh-Admin/customer">'
                                . htmlspecialchars($cdata->company_name) . 
                                '</a>';
                        } else {
                            echo '';
                        }
                        ?>
                </td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->ins_company ?? '' }}</a></td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->wholseller ?? '' }}</a></td>
                <td style="text-align: right;"><a href="#" data-toggle="modal" data-target="#editaddpriview"  data-type="bond" class="redius edit_prii" data-memberid="{{ $ins->member_id }}" data-premiumid="{{ $ins->id }}"
        style="margin-right: 15px;">{{ $ins->total_prime ?? '' }}</a></td>
                <?php 
                    $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                    ?>
                    <td style="text-align: center;">
                        @if(!empty($agentData->basic_state))
                            <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  
                                data-content="{{ $agentData->basic_state }}">
                                <i class="fa fa-eye"></i>
                            </a>
                        @endif
                    </td>
                    <?php
                    $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                    if(isset($ins->wholseller)){
                $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();
                $polidata = DB::table('cust_commricial_bond')->where('id', $ins->comm_id)->value('ind_name');
                $list = DB::table('insurance_bond')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first();
                }
                
                    $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                    $rate = isset($list->commission_rate) ? $list->commission_rate : 0;
                
                    $premium_count = str_replace(",", "", $premium_count);
                    $premium_count = (float) $premium_count; 
                    $rate = (float) $rate;
                    $total_amount = ($premium_count * $rate) / 100;

                    ?>
                    <td style="text-align: right;">{{ $rate }}%</td>
                    <?php $premium_count = DB::table('total_premium')->where('member_id',$ins->member_id)->where('policy_id',$ins->id)->first(); ?>
                    <td style="text-align: right;">{{ number_format((float) str_replace(',', '', $premium_count->premium_count) * 10  / 100, 2) }}</td>

            </tr>
            @endforeach
            @foreach ($datainh as $ins)
            <tr>
                <td style="text-align: center;"></td>
                <td style="text-align: center;">

                    {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    {{date('m/d/Y',strtotime($ins->expiry_date))}}


                </td>
                
                <td style="text-align: center;">
                <a href="{{ url('https://domyinsurance.com/live/Ganesh-Admin/customer/' . $ins->member_id . '/edit?tab=10&active=1&modalh='.$ins->id.'') }}" style="text-decoration: underline;">
                {{ $ins->policy_number ?? '' }}

                <br>

            <?php
                $polidata = DB::table('cust_commricial_health')->where('id', $ins->comm_id)->value('ind_name');
                echo $polidata ?? '';
                ?>
                </a>
                </td>
                <td>
                    <?php
                        $cdata = DB::table('customers')
                            ->where('id', $ins->member_id)
                            ->select('company_name', 'filename')
                            ->first();

                        if (!empty($cdata)) {
                            // Filename with underline
                            echo '<a href="https://domyinsurance.com/live/Ganesh-Admin/customer" style="text-decoration: underline;">' 
                                . htmlspecialchars($cdata->filename) . 
                                '</a>';
                            
                            // Line break and company name below
                            echo '<br><a href="https://domyinsurance.com/live/Ganesh-Admin/customer">'
                                . htmlspecialchars($cdata->company_name) . 
                                '</a>';
                        } else {
                            echo '';
                        }
                        ?>
                </td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->ins_company ?? '' }}</a></td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->wholseller ?? '' }}</a></td>
                <td style="text-align: right;"><a href="#" data-toggle="modal" data-target="#editaddpriview"   data-type="health" class="redius edit_prii" data-memberid="{{ $ins->member_id }}" data-premiumid="{{ $ins->id }}"
        style="margin-right: 15px;">{{ $ins->total_prime ?? '' }}</a></td>
                <?php 
                    $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                    ?>
                    <td style="text-align: center;">
                        @if(!empty($agentData->basic_state))
                            <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  
                                data-content="{{ $agentData->basic_state }}">
                                <i class="fa fa-eye"></i>
                            </a>
                        @endif
                    </td>
                    <?php
                    $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                    $list = DB::table('commercialrate_product')->where('state', $agentData->basic_state)->select('rate')->first();
                
                    $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                    $rate = isset($list->rate) ? $list->rate : 0;
                
                    $premium_count = str_replace(",", "", $premium_count);
                    $premium_count = (float) $premium_count; 
                    $rate = (float) $rate;
                    $total_amount = ($premium_count * $rate) / 100;

                    ?>
                    <td style="text-align: right;">{{ $rate }}%</td>
                    <?php $premium_count = DB::table('total_premium')->where('member_id',$ins->member_id)->where('policy_id',$ins->id)->first(); ?>
                    <td style="text-align: right;">{{ number_format((float) str_replace(',', '', $premium_count->premium_count) * 10  / 100, 2) }}</td>

            </tr>
            @endforeach
            @foreach ($datainl as $ins)
            <tr>
                <td style="text-align: center;"></td>
                <td style="text-align: center;">

                    {{date('m/d/Y',strtotime($ins->effective_date))}}<br>
                    <div style="width: 100%; height: 1px; background-color: black; margin: 2px 0;"></div>
                    {{date('m/d/Y',strtotime($ins->expiry_date))}}


                </td>
                
                <td style="text-align: center;">
                <a href="{{ url('https://domyinsurance.com/live/Ganesh-Admin/customer/' . $ins->member_id . '/edit?tab=7&active=1&modall='.$ins->id.'') }}" style="text-decoration: underline;">
                    {{ $ins->policy_number ?? '' }}

                    <br>
                
                <?php
                    $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');
                    echo $polidata ?? '';
                    ?>
                    </a>
                </td>
                <td>
                    <?php
                        $cdata = DB::table('customers')
                            ->where('id', $ins->member_id)
                            ->select('company_name', 'filename')
                            ->first();

                        if (!empty($cdata)) {
                            // Filename with underline
                            echo '<a href="https://domyinsurance.com/live/Ganesh-Admin/customer" style="text-decoration: underline;">' 
                                . htmlspecialchars($cdata->filename) . 
                                '</a>';
                            
                            // Line break and company name below
                            echo '<br><a href="https://domyinsurance.com/live/Ganesh-Admin/customer">'
                                . htmlspecialchars($cdata->company_name) . 
                                '</a>';
                        } else {
                            echo '';
                        }
                        ?>
                </td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->ins_company ?? '' }}</a></td>
                <td><a href="https://domyinsurance.com/live/Ganesh-Admin/insurance">{{ $ins->wholseller ?? '' }}</a></td>
                <td style="text-align: right;"><a href="#" data-toggle="modal" data-target="#editaddpriview" data-type="life"  class="redius edit_prii" data-memberid="{{ $ins->member_id }}" data-premiumid="{{ $ins->id }}"
        style="margin-right: 15px;">{{ $ins->total_prime ?? '' }}</a></td>
                <?php 
                    $agentData = DB::table('agents')->where('id', $ins->agent)->select('basic_state')->first();
                    ?>
                    <td style="text-align: center;">
                        @if(!empty($agentData->basic_state))
                            <a class="btn-action myModalCommRate" data-toggle="popover" title="State" data-placement="top"  
                                data-content="{{ $agentData->basic_state }}">
                                <i class="fa fa-eye"></i>
                            </a>
                        @endif
                    </td>
                    <?php
                    $premium = DB::table('total_premium')->where('member_id', $ins->member_id)->where('policy_id', $ins->id)->select('premium_count')->first();
                    if(isset($ins->wholseller)){
                $inscompany = DB::table('insurancecompany')->where('company_name',$ins->wholseller)->first();
                $polidata = DB::table('cust_commricial_life')->where('id', $ins->comm_id)->value('ind_name');
                $list = DB::table('insurance_life')->where('insurance_id',$inscompany->id)->where('obilgee_name',$polidata)->first();
                }
                
                    $premium_count = isset($premium->premium_count) ? $premium->premium_count : 0;
                    $rate = isset($list->commission_rate) ? $list->commission_rate : 0;
                
                    $premium_count = str_replace(",", "", $premium_count);
                    $premium_count = (float) $premium_count; 
                    $rate = (float) $rate;
                    $total_amount = ($premium_count * $rate) / 100;

                    ?>
                    <td style="text-align: right;">{{ $rate }}%</td>
                    <?php $premium_count = DB::table('total_premium')->where('member_id',$ins->member_id)->where('policy_id',$ins->id)->first(); ?>
                    <td style="text-align: right;">{{ number_format((float) str_replace(',', '', $premium_count->premium_count) * 10 / 100, 2) }}</td>

            </tr>
            @endforeach
</tbody>
</table>
</div>
</div>
</div>
</div>
<div style="margin-bottom: 15px;display: flex;justify-content: flex-end;padding-right: 14px;">
<label  style="margin: 6px 8px 0 0px;" for="">Total Amount:</label>
<input type="text" id="totalAmount" class="form-control" style="width: 10%;" placeholder="">
</div>
</div>
</section>   
<div class="modal fade" id="editaddpriview" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
            <div class="modal-dialog" role="document" style="width: 600px !important;">
                <div class="modal-content" style="max-width: 700px;">
                    <div class="modal-header">
                        <h4 class="modal-title" >Total Premium</h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="" method="post" id="">

                        {{ csrf_field() }}
                        <div class="modal-body" style="display: flex;">
                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px;"><label>Premium :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_premium_countview" class="form-control-insu" style="text-align:right !important;background-color: #dddddd;" data-type="currency" name="premium_count" placeholder="Premium" required="" aria-required="true" oninput="calculateTaxedit()" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>        

                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px; "><label>Policy Fee :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_tax_countview" class="form-control-insu" style="text-align:right !important;background-color: #dddddd;" data-type="currency" name="tax_count" placeholder="Policy Fee" required="" aria-required="true" oninput="calculateTaxedit()" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> 

                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px;"><label>Surplus Lines Tax :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_surplus_lines_taxview" class="form-control-insu" data-type="currency" style="text-align:right !important;background-color: #dddddd;" name="surplus_lines_tax" placeholder="Surplus Lines Tax" aria-required="true" oninput="calculateTaxedit()" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> 

                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px;"><label>Other Fees :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_otherfeesview" class="form-control-insu" data-type="currency" style="text-align:right !important;background-color: #dddddd;" name="otherfees" placeholder="Other Fees"  aria-required="true" oninput="calculateTaxedit()" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> 

                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px;"><label>Admin Fees :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_miscfeesview" class="form-control-insu" data-type="currency" style="text-align:right !important;background-color: #dddddd;" name="miscfees" placeholder="Amount Fees"  aria-required="true" oninput="calculateTaxedit()" readonly>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> 
                        

                        <div class="form-group" style="margin-top:5px;">
                            <div class="col-md-12">
                                <div class="col-md-5" style="text-align:right;margin-top:10px;"><label>Total Premium :</label></div>
                                <div class="col-md-6" style="margin-top:5px;">
                                    <div class="row">
                                        <div class="col-md-12" style="">
                                            <input type="text" id="edit_total_premium_countview" class="form-control-insu" data-type="currency" style="text-align:right !important;background-color: #dddddd;" name="total_premium_count" placeholder="Total Premium" required="" aria-required="true" readonly>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-1" style="position: absolute;top: 8px;right: 22px;">
                                    <a href="" id="mylinkjumps"  title="Total Premium" target="_blank" style="display: inline-block;">
                                        <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" style="height: 20px;"></a>   
                                </div>
                            </div>
                        </div> 
                        
                        </div>
                        
                    </form>
                </div>
            </div> 
        </div>      
<!--</div>-->


<!-- Modal -->

<script>

    var table = $('#exampleletter').DataTable({

                dom: 'Bfrtlip',

                "columnDefs": [{

                    "searchable": true,

                    "orderable": true,

                    "targets": [1,2]

                },

                {

                    "searchable": false,

                    "orderable": false,

                    "targets": [0,3]

                },

                ],

                "order": [

                    [1, 'asc']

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

                ],
            footerCallback: function (row, data, start, end, display) {
                var api = this.api();
                var total = api
                    .column(-1, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        var x = typeof a === 'string' ? parseFloat(a.replace(/[^0-9.-]+/g, '')) : a;
                        var y = typeof b === 'string' ? parseFloat(b.replace(/[^0-9.-]+/g, '')) : b;
                        return x + y;
                    }, 0);

                $('#totalAmount').val(total.toFixed(2));
            },
            drawCallback: function(settings) {
                var api = this.api();
                api.column(0, {page:'current'}).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }

            });
              $('#Period').on('change', function () {
            if ($(this).val() === 'Custom') {
                $('#customDateRange').show();
                $('#monthRange').hide();
                $('#yearRange').hide();
            } else if($(this).val() === 'Monthly') {
                $('#customDateRange').hide();
                $('#monthRange').show();
                $('#yearRange').show();
                $('#fromDate, #toDate').val('');
            } else if($(this).val() === 'Yearly') {
                $('#customDateRange').hide();
                $('#yearRange').show();
                $('#monthRange').hide();
                $('#fromDate, #toDate').val('');
            }
        });

        $('.opendate').datepicker({
            dateFormat: 'mm/dd/yy',
            changeMonth: true,
            changeYear: true
        });
        $(document).ready(function() {
            $('[data-toggle="popover"]').popover();
        });
        document.getElementById('fromDate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
            var formattedDate = '';

            if (input.length > 8) {
                input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
            }

            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });
        document.getElementById('toDate').addEventListener('input', function (e) {
            var input = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
            var formattedDate = '';

            if (input.length > 8) {
                input = input.slice(0, 8); // Ensure only DDMMYYYY format is considered
            }

            if (input.length <= 2) {
                formattedDate = input;
            } else if (input.length <= 4) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2);
            } else if (input.length <= 8) {
                formattedDate = input.slice(0, 2) + '/' + input.slice(2, 4) + '/' + input.slice(4);
            }

            e.target.value = formattedDate;
        });

        $('#AgentAgency').on('change', function() {
            var AgentAgency = $(this).val();
            var product = $('#selectedProduct').val();

            if (AgentAgency !== '') {
                $.ajax({
                    url: "{{ route('employee.getagentProduct') }}",
                    method: "GET",
                    data: { AgentAgency: AgentAgency },
                    success: function(response) {

                        $('#Product').empty().append('<option value="">Select Product</option>');

                        // Products
                        if (response.products.length > 0) {
                            $.each(response.products, function (key, product) {
                            let displayText = product.typeofinsurance === 'Health' ? 'Accident and Sickness' : product.typeofinsurance;

                                $('#Product').append('<option value="' + product.typeofinsurance + '">' + displayText + '</option>');
                            });
                            $('#Product').append('</optgroup>');
                        }


                          var dynamicURL = 'https://domyinsurance.com/live/Ganesh-Admin/insuagentance/'+AgentAgency+'/edit?tab=11';
                            document.getElementById("mylinkjump").href = dynamicURL;
                    },
                    error: function() {
                    }
                });
            } else {
            }
        });

        $('#Product').on('change', function() {
            var Product = $(this).val();
            var AgentAgency = $('#AgentAgency').val();

            if (AgentAgency !== '') {
                $.ajax({
                    url: "{{ route('employee.getagentCompany') }}",
                    method: "GET",
                    data: { AgentAgency: AgentAgency,
                            Product: Product },
                    success: function(response) {

                        $('#Companyname').empty().append('<option value="">Select</option>');

                        // Products
                        if (response.companies.length > 0) {
                            $.each(response.companies, function (key, company) {

                                $('#Companyname').append('<option value="' + company.company_name + '">' + company.company_name + '</option>');
                            });
                            $('#Companyname').append('</optgroup>');
                        }


                         
                    },
                    error: function() {
                    }
                });
            } else {
            }
        });

        $('#Companyname').on('change', function() {
            var Company = $(this).val();
        

            if (Company !== '') {
                $.ajax({
                    url: "{{ route('employee.getProduct') }}",
                    method: "GET",
                    data: { Company: Company },
                    success: function(response) {

                        $('#CompanyProduct').empty().append('<option value="">Select Product</option>');

                        // Products
                        if (response.products.length > 0) {
                            $.each(response.products, function (key, product) {
                                $('#CompanyProduct').append('<option value="' + product.id + '">' + product.productname + '</option>');
                            });
                            $('#CompanyProduct').append('</optgroup>');
                        }

                        // Bond
                        if (response.bond.length > 0) {
                            $.each(response.bond, function (key, item) {
                                $('#CompanyProduct').append('<option value=' + item.id + '">' + item.obilgee_name + '</option>');
                            });
                            $('#CompanyProduct').append('</optgroup>');
                        }

                        // Health
                        if (response.health.length > 0) {
                            $.each(response.health, function (key, item) {
                                $('#CompanyProduct').append('<option value="' + item.id + '">' + item.obilgee_name + '</option>');
                            });
                            $('#CompanyProduct').append('</optgroup>');
                        }

                        // Life
                        if (response.life.length > 0) {
                            $.each(response.life, function (key, item) {
                                $('#CompanyProduct').append('<option value="' + item.id + '">' + item.obilgee_name + '</option>');
                            });
                            $('#CompanyProduct').append('</optgroup>');
                        }

                    },
                    error: function() {
                    }
                });
            } else {
            }
        });

            
</script>
<script>
var AgentAgency = $('#AgentAgency').val();
var selectedValue = $('#selectedProduct').val();

if (AgentAgency != '') {
    $.ajax({
        url: "{{ route('employee.getagentProduct') }}",
        method: "GET",
        data: { AgentAgency: AgentAgency },
        success: function(response) {

            $('#Product').empty().append('<option value="">Select Product</option>');

            // Products
            if (response.products.length > 0) {
                $.each(response.products, function (key, product) {
                    var selected = (product.typeofinsurance == selectedValue) ? 'selected' : '';
                    let displayText = product.typeofinsurance === 'Health' ? 'Accident and Sickness' : product.typeofinsurance;

                    $('#Product').append('<option value="' + product.typeofinsurance + '" '+ selected + '>' + displayText + '</option>');
                });
                $('#Product').append('</optgroup>');
            }

                 var baseUrl = "{{ url('/') }}";
                 
            var dynamicURL = baseUrl + '/employee/emphistoryagents/' + AgentAgency + '/edit?tab=11';
            document.getElementById("mylinkjump").href = dynamicURL;

        },
        error: function() {
        }
    });
} else {
}

</script>
<script>
var Product =  $('#selectedProduct').val();
var AgentAgency = $('#AgentAgency').val();
var selectCompanyname = $('#selectedCompanyname').val();

if (AgentAgency !== '') {
    $.ajax({
        url: "{{ route('employee.getagentCompany') }}",
        method: "GET",
        data: { AgentAgency: AgentAgency,
                Product: Product },
        success: function(response) {

            $('#Companyname').empty().append('<option value="">Select</option>');

            // Products
            if (response.companies.length > 0) {
                $.each(response.companies, function (key, company) {
                    var selected = (company.company_name == selectCompanyname) ? 'selected' : '';

                    $('#Companyname').append('<option value="' + company.company_name + '" '+ selected + '>' + company.company_name + '</option>');
                });
                $('#Companyname').append('</optgroup>');
            }


                
        },
        error: function() {
        }
    });
} else {
}
 
</script>

<script>
var Company = $('#selectedCompanyname').val();
var selectedCompanyname = $('#selectedCompanyProduct').val();

if (Company !== '') {
    $.ajax({
        url: "{{ route('employee.getProduct') }}",
        method: "GET",
        data: { Company: Company },
        success: function(response) {

            $('#CompanyProduct').empty().append('<option value="">Select Product</option>');

            // Products
            if (response.products.length > 0) {
                $.each(response.products, function (key, product) {
                    var selected = (product.id == selectedCompanyname) ? 'selected' : '';
                    $('#CompanyProduct').append('<option value="' + product.id + '" '+ selected + '>' + product.productname + '</option>');
                });
                $('#CompanyProduct').append('</optgroup>');
            }

            // Bond
            if (response.bond.length > 0) {
                $.each(response.bond, function (key, item) {
                    var selected = (item.id == selectedCompanyname) ? 'selected' : '';
                    $('#CompanyProduct').append('<option value=' + item.id + '" '+ selected + '>' + item.obilgee_name + '</option>');
                });
                $('#CompanyProduct').append('</optgroup>');
            }

            // Health
            if (response.health.length > 0) {
                $.each(response.health, function (key, item) {
                    var selected = (item.id == selectedCompanyname) ? 'selected' : '';
                    $('#CompanyProduct').append('<option value="' + item.id + '" '+ selected + '>' + item.obilgee_name + '</option>');
                });
                $('#CompanyProduct').append('</optgroup>');
            }

            // Life
            if (response.life.length > 0) {
                $.each(response.life, function (key, item) {
                    var selected = (item.id == selectedCompanyname) ? 'selected' : '';
                    $('#CompanyProduct').append('<option value="' + item.id + '" '+ selected + '>' + item.obilgee_name + '</option>');
                });
                $('#CompanyProduct').append('</optgroup>');
            }

        },
        error: function() {
        }
    });
} else {
}
$(document).ready(function(){
                        $(document).on('click', '.edit_prii', function() {

                            var poliid = $(this).data('premiumid'); 
                            var memberId = $(this).data('memberid');
                            var types = $(this).data('type');
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $.ajax({
                                type: "GET",
                                url: "{{ route('pri.get') }}", 
                                data: {
                                    poliid: poliid,
                                    memberId: memberId
                                },
                                success: function(response) {
                                    // Log the full response to the console for debugging
                                    console.log("AJAX Success Response:", response);

                                    // Check if there's an error in the response
                                    if (response.error) {
                                        alert(response.error); // Show the error message to the user
                                    } else {
                                        // Populate modal fields with the response data
                                        $('#edit_premium_countview').val(response.premium_count);
                                        $('#edit_tax_countview').val(response.tax_count);
                                        $('#edit_surplus_lines_taxview').val(response.surplus_lines_tax);
                                        $('#edit_otherfeesview').val(response.otherfees);
                                        $('#edit_miscfeesview').val(response.miscfees);
                                        $('#edit_total_premium_countview').val(response.total_premium_count);
                                        $('#poliidview').val(response.id);
                                          if(types == 'com') {
                                        //var dynamicURL = 'https://domyinsurance.com/live/employee/employeecustomer/' +memberId+ '/edit?tab=6&active=1&modalcom='+poliid+'';
                                         var dynamicURL =  "{{ url('employee/employeecustomer') }}/" + memberId +"/edit?tab=6&active=1&modalcom=" +poliid;
                                        document.getElementById("mylinkjumps").href = dynamicURL;
                                        } else if(types == 'bond') {
                                        //var dynamicURL = 'https://domyinsurance.com/live/employee/employeecustomer/' +memberId+ '/edit?tab=12&active=1&modalbond='+poliid+'';
                                           var dynamicURL =  "{{ url('employee/employeecustomer') }}/" + memberId +"/edit?tab=12&active=1&modalbond=" +poliid;
                                        document.getElementById("mylinkjumps").href = dynamicURL;
                                        } else if(types == 'health') {
                                        //var dynamicURL = 'https://domyinsurance.com/live/employee/employeecustomer/' +memberId+ '/edit?tab=10&active=1&modalhealth='+poliid+'';
                                          var dynamicURL =  "{{ url('employee/employeecustomer') }}/" + memberId +"/edit?tab=10&active=1&modalhealth=" +poliid;
                                        document.getElementById("mylinkjumps").href = dynamicURL;
                                        } else if(types == 'life') {
                                        //var dynamicURL = 'https://domyinsurance.com/live/employee/employeecustomer/' +memberId+ '/edit?tab=7&active=1&modallife='+poliid+'';
                                          var dynamicURL =  "{{ url('employee/employeecustomer') }}/" + memberId +"/edit?tab=7&active=1&modallife=" +poliid;
                                        document.getElementById("mylinkjumps").href = dynamicURL;
                                        }
                                        console.log("Modal populated successfully!");
                                    }
                                },
                                error: function(xhr, status, error) {
                                    // Log error details to debug
                                    console.error("AJAX Error:", status, error);
                                    console.log("Response Text:", xhr.responseText);
                                }
                            });
                            

                        });

                    });
</script>
<style>

    .dataTables_filter{display:block;}

</style>
@endsection()