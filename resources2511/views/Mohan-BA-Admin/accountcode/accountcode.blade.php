@extends('Mohan-BA-Admin.layouts.app')
@section('main-content')
<style>
.dataTables_filter {
	width: 40%;
	float: left;
	margin-top: 0px;
	margin-bottom: 10px;
}
.btn-action > i {
	border: 1px solid;
	padding: 3px 5px;
	border-radius: 5px;
	height: 27px;
	width: 27px;
	display: flex;
	align-items: center;
	justify-content: center;
}
    .dataTables_length, .dataTables_info {
        width: 26% !important;
        display: inline-block;
    }

.dt-buttons{

    text-align:right;

}

.pull-right-add {

    left: 70% !important;

}

/*.content-wrapper{

    margin-top: 30px !important;

}*/

.btn-block {

    width: 62% !important;

}

.btn-block {

    width: 100% !important;

}

.pull-right-add{

    left: 81%;

}

.btn-primary {

    background-color: #52b6ef !important;

    border-color: #52b6ef !important;

}

.buttons-copy{

    display:none;

}

.fa-edit{

    color: #0f4cc5!important;

}

.fa-trash{

    color: #ef1010!important;

}

/* ====================== */

.table > thead > tr > th{  white-space: nowrap;  padding-right: 25px !important;}

.add-btn {float: right;}
div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
.dt-button img {width: 25px !important;}
.dt-buttons {margin-right: 150px;}
.add-btn {float: right;padding-right: 15px;margin-bottom: -32px;   position: relative; z-index: 1;}


@media (max-width:1290px) {
    .table-responsive {	overflow-x: hidden;}
    .table-responsive .table{overflow-x: auto;display: block;}

}

@media (max-width: 767px) {
    .table-responsive{border: none;}
}

@media (max-width:600px) {
    .dataTables_filter {width: 100%;}
}

@media (max-width:360px) {
    .add-btn {	margin-bottom: 0;}
    .dt-buttons {margin-right: 0;margin-top: 10px;	margin-bottom: 10px;}
}
@media (max-width:1199px) {
    .dataTables_length,.dataTables_info {width: 50% !important;}
    .dataTables_paginate {width: 100% !important;margin-top: 10px !important;text-align: right !important;}
    .dataTables_paginate > .pagination {width: auto;}
}

@media (max-width: 767px) {
    .dataTables_length {text-align: left !important;}
    .dataTables_info {text-align: right !important;}

}

@media (max-width: 450px) {
    .dataTables_length, .dataTables_info {width: 100% !important;}
}
@media (max-width: 400px) {
    .dataTables_paginate{white-space: wrap !important;}
    .dataTables_paginate > span {margin-bottom: 10px;display: inline-block;}
}

</style>

    <div class="main">

      <!-- MAIN CONTENT -->

      <section class="content-header">

              <h1> List of Account Code<span style="float:right;">Add / View / Edit</span></h1>

      </section>

     
	 <!-- Content Header (Page header) -->
 
    <!-- Main content -->
    <section class="content">
	<div class="row">
	    <div class="col-xs-12">
<div class="box box-success">
   
   <div class="col-xs-12" style="padding-bottom: 15px;padding-top: 15px;">
      <div class="table-title">
      </div>
      @if(session()->has('success'))
         <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>
      @endif
        <div class="add-btns">
            <a href="#" data-toggle="modal" data-target="#modal-new-Supervisor">Add Account Code</a>
        </div>
        @php
        $grouped = [];
        
        foreach ($supervisors as $row) {
            $systems = json_decode($row->accounting_system, true);

            if (is_array($systems)) {
                foreach ($systems as $sys) {
                    $key = trim($sys);
                    $grouped[$key][] = $row;
                }
            } else {
                $key = trim($row->accounting_system);
                $grouped[$key][] = $row;
            }
        }

        uksort($grouped, function ($a, $b) {
            return strcasecmp($a, $b);
        });
        @endphp
        @foreach($grouped as $systemName => $accounts)

        <div class="panel-group" id="accordion" role="tablist" style="margin-top: 37px;">

            <div class="panel panel-default">

                    <div class="panel-heading" role="tab" id="heading34gf64">

                        <h4 class="panel-title" style="margin-bottom:0px;">

                            <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#collapse8{{ md5($systemName) }}">

                                

                                <div>

                                    <span class="ac_name_first">     

                                        {{ $systemName }}
                                       

                                    </span>

                                </div>
                                

                                <div>
                            
                                    <i class="more-less glyphicon glyphicon-plus" style="float: right;"></i>

                                </div>

                                                                                                                                                                                                                                                              

                            </a>

                        </h4>
                        
                    </div>

                    <div id="collapse8{{ md5($systemName) }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading34gf64">

                    <div class="panel-body accordion-body" style="padding-top:8px;">

                    <div class="table-responsive" style="overflow-x: auto !important;">

                        @if(count($accounts) > 0)

                        <table class="table table-bordered table-striped datatable tablefontsize">
                            <thead>
                                <tr style="background:#ffeb99;">
                                    <th>No.</th>
                                     @if($systemName == 'Custom Accouting')
                                     <th>Client ID</th>
                                     @endif
                                    <th>Account Code</th>
                                    <th>Account Name</th>
                                    <th>Branch Code / Name</th>
                                    <th>Account Category</th>
                                    <th width="7%">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            @foreach($accounts as $key => $row)
                                @php
                                    $typeac = DB::connection('mysql3')->table('tbl_account_type')
                                                ->where('id',$row->type_of_account)
                                                ->first();

                                    $branch = DB::connection('mysql3')->table('tbl_branch_type')
                                                ->where('id',$row->head_office)
                                                ->first();
                                @endphp

                                <tr>
                                    <td>{{ $key+1 }}</td>
                                     @if($systemName == 'Custom Accouting')
                                       <td> {{
                                                is_array(json_decode($row->clientid, true))
                                                    ? implode(', ', json_decode($row->clientid, true))
                                                    : $row->clientid
                                            }}</td>
                                      @endif
                                    <td>{{ $row->account_code_number }}</td>
                                    <td>{{ $row->account_name }}</td>
                                    <td>{{ $row->account_code_name }} | {{ $branch->name ?? 'Head Office' }}</td>
                                    <td>{{ $typeac->name ?? '' }}</td>
                                    <td class="text-center">

                                        <button class="btn btn-primarys btn-sm editdata" style="background-color: unset !important;outline: 0px;outline-offset: 0px;box-shadow: none;"
                                                data-id="{{ $row->id }}">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm delete-supervisor" style="background-color: unset !important;border: none;padding: 0px !important;"
                                                data-id="{{ $row->id }}">
                                            <i class="fa fa-trash"></i>
                                        </button>

                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>

                        @else
                            <div class="alert alert-warning">No records found</div>
                        @endif

                    </div>

                    </div>

                    </div>

            </div>

        </div>

        @endforeach
      </div>
</div>
</div>	
	</div>

    
<div class="modal fade" id="modal-new-Supervisor" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="overflow-y: auto;">

    <div class="modal-dialog modal-lg" style="max-width: 900px;">

        <div class="modal-content" style="max-width: 900px;">

            <div class="modal-header text-center">

                    <h4 class="modal-title" id="myLargeModalLabel">Add Account Code</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            

            <div class="modal-body">

                <div class="card">

                    <div class="card-body">

                        <form class="control-form" method="POST" action="{{route('ajax.storeSupervisor')}}">
                            @csrf
                                <input type="hidden" class="form-control" value="mainaccountadd" name="mainaccountadd" id="mainaccountadd">
                            <!-- Account Code -->

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Accounting System :</label>
                                <?php $headofficenamess = DB::connection('mysql3')->table('tbl_accountsystem')->orderBy('main_account', 'asc')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control accounting_system3" name="accounting_system[]" id="accounting_systemadd" multiple required>
                                        <option value="all">All</option>
                                        @foreach($headofficenamess as $headofficename)
                                            <option value="{{ $headofficename->main_account }}">
                                                {{ $headofficename->main_account }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Type Of Category :</label>
                                <?php $business = DB::connection('mysql2')->table('businesses')->orderBy('bussiness_name', 'asc')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control typecategory" name="typecategory[]" id="typecategory" multiple>
                                        <option value="all">All</option>
                                        @foreach($business as $bs)
                                            <option value="{{ $bs->bussiness_name }}">
                                                {{ $bs->bussiness_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                           <div class="form-group row mb-3 custom_name" style="display: none;">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Custom Name :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="custom_name" id="custom_name">
                                </div>
                            </div>

                            <div class="form-group row mb-3 custom_name" style="display: none;">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Client ID :</label>
                                <?php $clients = DB::table('commonregisters')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control clientid" name="clientid[]" id="clientidss" multiple>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->filename }}">
                                                {{ $client->filename }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="account_code_name" style=" padding: 3px 0;">Branch Code / Name :</label>
                                <div class="col-md-3 col-sm-3">
                                    <input type="text" name="account_code_name" value="00" class="form-control" id="account_code_names" maxlength="2" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g,'');" required>
                                </div>
                                <?php $headofficenames = DB::connection('mysql3')->table('tbl_branch_type')->get();?>
                                <div class="col-md-4 col-sm-3">
                                    <select class="form-control head-office-dropdown" name="head_office" id="head_offices">
                                        <option value="Head office">Head Office</option>
                                        @foreach($headofficenames as $headofficename)
                                        <option value="{{ $headofficename->id }}">
                                                {{ $headofficename->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-2 d-flex gap-2">
                                    <ul class="plusminus">
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalbranch"><i class="fa fa-plus"></i></a></li>
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalbranchminus"><i class="fa fa-minus"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_names"> Account Name :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="account_names" id="account_names" placeholder="Account Name">
                                </div>
                            </div>

                            <!-- Account Type -->
                            @php $accountTypes = DB::connection('mysql3')->table('tbl_account_type')->get(); @endphp
                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_type"> Account Category :</label>
                                <div class="col-md-7 col-sm-7">
                                    <select name="type_of_account" id="delete_accounts" class="form-control dropdown-data select2data" required>
                                        <option value="">Select</option>
                                        @foreach($accountTypes as $account)
                                            <option value="{{ $account->id }}" data-shortname="{{ $account->shortname }}">{{ $account->name }} @if(!empty($account->type)) - [{{ $account->type }}]@endif</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-3 d-flex gap-2">
                                    <ul class="plusminus">
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modaltype"><i class="fa fa-plus"></i></a></li>
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modaltypeminus"><i class="fa fa-minus"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                             <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Account Code :</label>
                                
                                <div class="col-md-2">
                                         <input type="text" class="form-control" name="account_code_numbersshortname" id="account_code_numbersshortname"
                                          placeholder="Enter account Short Name" autocomplete="off" readonly>
                                    </div>
                                <div class="col-md-5" style="position:relative;">
                                         <input type="text" class="form-control" name="account_code_number" id="account_code_numbers"
                                        maxlength="5" required placeholder="Enter account code" autocomplete="off">

                                        <span id="acc_error"
                                            style="color:red; display:none; font-size:12px;">
                                            This account code already exists. Please enter a different account code.
                                        </span>

                                        <div id="account_code_suggestion"
                                            class="list-group position-absolute w-100"
                                            style="z-index:9999; display:none; max-height:220px; overflow-y:auto;">
                                        </div>

                                    <!-- <span id="acc_error" style="color:red; display:none; font-size:12px;">
                                        Wrong format! Account code (Example: 100, 123, 456)
                                    </span> -->
                                </div>
                            </div>

                            @php $clientemployees =DB::connection('mysql3')->table('expensetype')->get() @endphp
                            <div class="form-group row mb-3" id="expense_div" style="display:none;">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_type"> Type of Expense Title :</label>
                                <div class="col-md-7">
                                    <select name="expensetype" id="expensetype" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($clientemployees as $clientemployee)
                                            <option value="{{ $clientemployee->id }}">{{ $clientemployee->expensetype }} @if(!empty($account->expensetype)) - [{{ $account->type }}]@endif</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                            </div>
                            
                            <!-- Product/Service/Category Selection -->
                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Select :</label>
                                <div class="col-md-7">
                                    <select class="form-control productsers" id="productsers" name="productservice">
                                        <option value="">--Select--</option>
                                        <option value="product">Product</option>
                                        <option value="service">Service</option>
                                        <option value="category">Category</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Dynamic Fields -->
                            <div class="form-group row mb-3" id="productField" style="display:none;">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Product :</label>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" id="productss" name="product" maxlength="3" placeholder="Enter Product" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                </div>
                                <?php $productnames = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'product')->get();?>
                                <div class="col-md-4">
                                    <select class="form-control dynamic-dropdown" name="product_name" id="product_name" data-type="product">
                                        <option value="">-Select-</option>
                                            @foreach($productnames as $productname)
                                           <option value="{{ $productname->id }}"
                                                {{ isset($supervisor) && isset($supervisor->product_name) && $productname->id == $supervisor->product_name ? 'selected' : '' }}>
                                                {{ $productname->name }}
                                            </option>
                                            @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <ul class="plusminus">
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproductminus"><i class="fa fa-minus"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="form-group row mb-3" id="serviceField" style="display:none;">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Service :</label>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="service" maxlength="3" placeholder="Enter Service" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                </div>
                                <?php $productnamess = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'service')->get();?>
                                <div class="col-md-4">
                                    <select class="form-control dynamic-dropdown" name="service_name" id="service_name" data-type="service">
                                        <option value="">-Select-</option>
                                        @foreach($productnamess as $headofficename)
                                        <option value="{{ $headofficename->id }}">
                                            {{ $headofficename->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <ul class="plusminus">
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalserviceminus"><i class="fa fa-minus"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="form-group row mb-3" id="categoryField" style="display:none;">
                                <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Category :</label>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="category" maxlength="3" placeholder="Enter Category" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                </div>
                                <?php $productnamesss = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'category')->get();?>
                                <div class="col-md-4">
                                    <select class="form-control dynamic-dropdown" name="category_name" id="category_name" data-type="category">
                                        <option value="">-Select-</option>
                                        @foreach($productnamesss as $headofficename)
                                        <option value="{{ $headofficename->id }}">
                                            {{ $headofficename->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <ul class="plusminus">
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                        <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalcategoryminus"><i class="fa fa-minus"></i></a></li>
                                    </ul>
                                </div>
                            </div>

                            

                            <!-- Submit & Cancel -->
            

                                <div class="form-group row mb-3 text-center" style=" display: flex;justify-content: center;">
                                <button type="submit" class="btn_new_save" style="margin-right: 5px;">Save</button>
                                <!-- <button type="button" data-dismiss="modal" aria-hidden="true" class="btn_new_cancel">Cancel</button> -->                   
                            </div>

                            <!-- View Code Button -->

                                <div class="form-group row mb-3" style="display: flex;flex-wrap: wrap;margin-right: -12px;    margin-left: -12px;">
                                <label class="col-md-3 col-form-label text-right" for="account_type" style="padding-right: 2px;">View Code :</label>
                                <div class="col-md-7 col-sm-9">
                                    <div id="viewCodeTable"  style="padding: 15px !important; border: 1px solid #e5e8eb !important;">
                                        <!-- Dynamic rows will appear here -->
                                    </div>
                                </div>
                            </div>

                            
                            

                        </form>

                    </div>

                </div>

            </div>

        </div><!-- /.modal-content -->

    </div><!-- /.modal-dialog -->

</div>
<div class="modal fade" id="editAccountModalmain" tabindex="-1" aria-labelledby="editAccountModalLabel" style="overflow-y: auto;">


    <div class="modal-dialog modal-lg" style="max-width: 900px;">

        <div class="modal-content" style="max-width: 900px;">

            <div class="modal-header text-center">

                
                    <h4 class="modal-title" id="editAccountModalLabel">Edit Account Code</h4>
                    <button type="button" class="close" data-dismiss="modal">×</button>



            </div>

            <div class="modal-body">

                <div class="card">

                    <div class="card-body">
                            
                        <form class="control-form" method="POST" action="{{route('ajax.updateSupervisor')}}">

                            @csrf

                            <input type="hidden" name="supervisor_id" id="supervisor_id" value="{{$supervisor->id ?? ''}}">

                            <input type="hidden" name="editmainaccountadd" id="editmainaccountadd" value="editmainaccountadd">
                            

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Accounting System :</label>
                                <?php $headofficenam = DB::connection('mysql3')->table('tbl_accountsystem')->orderBy('main_account', 'asc')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control accounting_system3" name="accounting_system[]" id="accounting_systemedit" multiple>
                                        <option value="all">All</option>
                                        @foreach($headofficenam as $headofficename)
                                            <option value="{{ $headofficename->main_account }}">
                                                {{ $headofficename->main_account }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Type Of Category :</label>
                                <?php $business = DB::connection('mysql2')->table('businesses')->orderBy('bussiness_name', 'asc')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control typecategory" name="typecategory[]" id="edittypecategory" multiple>
                                        <option value="all">All</option>
                                        @foreach($business as $bs)
                                            <option value="{{ $bs->bussiness_name }}">
                                                {{ $bs->bussiness_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                             <div class="form-group row mb-3 editcustom_name" style="display: none;">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Custom Name :</label>
                                <div class="col-md-7">
                                    <input type="text" class="form-control" name="custom_name" id="editcustom_name">
                                </div>
                            </div>

                            <div class="form-group row mb-3 editcustom_name" style="display: none;">
                                <label class="col-md-3 col-form-label text-right" for="accounting_system" style=" padding: 3px 0;">Client ID :</label>
                                <?php $clients = DB::table('commonregisters')->get();?>
                                <div class="col-md-7">
                                    <select class="form-control clientid" name="clientid[]" id="editclientid" multiple>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->filename }}">
                                                {{ $client->filename }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            

                            <div class="form-group row mb-3">
                                <label class="col-md-3 col-form-label text-right" for="supervisor_code" style="padding:3px 0;">Branch Code / Name :</label>
                                <div class="col-md-3 col-sm-3">
                                    <input type="text" name="account_code_name" class="form-control" value="{{ $supervisor->account_code_name ?? ''}}" id="account_code_name" maxlength="2" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g,'');" required>
                                </div>
                                <?php $headofficenames = DB::connection('mysql3')->table('tbl_branch_type')->get();?>
                                    <div class="col-md-4 col-sm-4">
                                        <select class="form-control head-office-dropdown" name="head_office" id="head_office">
                                            <option value="Head office">Head Office</option>
                                            @foreach($headofficenames as $headofficename)
                                            <option value="{{ $headofficename->id }}" 
                                                {{ isset($supervisor->head_office) && $headofficename->id == $supervisor->head_office ? 'selected' : '' }}>
                                                {{ $headofficename->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-2  d-flex gap-2">
                                        <ul class="plusminus">
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalbranch"><i class="fa fa-plus"></i></a></li>
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalbranchminus"><i class="fa fa-minus"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_type"> Account Name :</label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control" name="account_names" id="account_editnames" value="{{ $supervisor->account_name ?? ''}}" placeholder="Account Name">
                                    </div>
                                </div>

                                 <?php $accountTypes = DB::connection('mysql3')->table('tbl_account_type')->get(); ?>
                                <div class="form-group row mb-3">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_type">Account Category :</label>
                                    <div class="col-md-7 col-sm-7">
                                        <select name="type_of_account" id="delete_account" class="form-control dropdown-data" required>
                                            <option value="">-- Select --</option>
                                            @foreach($accountTypes as $account)
                                                <option value="{{ $account->id }}" data-shortname="{{ $account->shortname }}"
                                                    {{ isset($supervisor) && isset($supervisor->type_of_account) && $account->id == $supervisor->type_of_account ? 'selected' : '' }}>
                                                    {{ $account->name }}
                                                </option>

                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-2  d-flex gap-2">
                                        <!-- + Button -->
                                        <ul class=plusminus>

                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modaltype"><i class="fa fa-plus"></i></a></li>
                                            <li>
                                                <a class="btn btn-primary p-6" data-toggle="modal" data-target="#modaltypeminus">
                                                    <i class="fa fa-minus"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>

                                <?php 
                                $shortname = '';
                                $accountCode = '';

                                if (!empty($supervisor->account_code_number)) {

                                    $clean = trim($supervisor->account_code_number);

                                    $parts = explode('-', $clean, 2);

                                    $shortname = ($parts[0] ?? '') . '-';
                                    $accountCode = $parts[1] ?? '';
                                }
                                ?>

                                
                                <div class="form-group row mb-3">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Account Code :</label>
                                    <div class="col-md-2">
                                         <input type="text" class="form-control" name="account_code_numbersshortname" id="account_code_numbersshortnames" value="{{ $shortname ?? ''}}"
                                          placeholder="Enter account Short Name" autocomplete="off" readonly>
                                    </div>
                                    <div class="col-md-5" style="position:relative;">
                                        <input type="text" class="form-control" id="account_code_number" name="account_code_number" value="{{ $accountCode ?? ''}}" maxlength="5" 
                                            title="Enter up to 5 digits" required  placeholder="Enter account code">
                                            <span id="acc_errorE"
                                                style="color:red; display:none; font-size:12px;">
                                                This account code already exists. Please enter a different account code.
                                            </span>

                                            <div id="account_code_suggestionE"
                                                class="list-group position-absolute w-100"
                                                style="z-index:9999; display:none; max-height:220px; overflow-y:auto;">
                                            </div>
                                    </div>
                                </div>

                                 @php $clientemployees =DB::connection('mysql3')->table('expensetype')->get() @endphp
                                <div class="form-group row mb-3" id="expense_div2" style="display:none;">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;" for="account_type"> Type of Expense Title :</label>
                                    <div class="col-md-7">
                                        <select name="expensetype" id="expensetype2" class="form-control dropdown-data" required>
                                            <option value="">Select</option>
                                            @foreach($clientemployees as $clientemployee)
                                                <option value="{{ $clientemployee->id }}">{{ $clientemployee->expensetype }} @if(!empty($account->expensetype)) - [{{ $account->type }}]@endif</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                </div>

                                <!-- Product/Service/Category Selection -->
                                <div class="form-group row mb-3">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Select :</label>
                                    <div class="col-md-7">
                                        <select class="form-control productsers" id="editproductsers" name="productservice">
                                            <option value="">--Select--</option>
                                                <option value="product" {{ isset($supervisor) && $supervisor->productservice == 'product' ? 'selected' : '' }}>Product</option>
                                                <option value="service" {{ isset($supervisor) && $supervisor->productservice == 'service' ? 'selected' : '' }}>Service</option>
                                                <option value="category" {{ isset($supervisor) && $supervisor->productservice == 'category' ? 'selected' : '' }}>Category</option>

                                        </select>
                                    </div>
                                </div>

                                <!-- Dynamic Fields -->
                                <div class="form-group row mb-3" id="editproductField" style="display:none;">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Product :</label>
                                    <div class="col-md-3 col-sm-3">
                                        <input type="text" class="form-control" id="editproductss" name="product" value="{{ $supervisor->product ?? ''}}" maxlength="3" placeholder="Enter Product" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                    </div>
                                    <?php $productnames = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'product')->get();?>
                                    <div class="col-md-4 col-sm-4">
                                        <select class="form-control dynamic-dropdown" name="product_name" id="editproduct_name" data-type="product">
                                            <option value="">-Select-</option>
                                            @foreach($productnames as $productname)
                                           <option value="{{ $productname->id }}"
                                                {{ isset($supervisor) && isset($supervisor->product_name) && $productname->id == $supervisor->product_name ? 'selected' : '' }}>
                                                {{ $productname->name }}
                                            </option>

                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-2 d-flex gap-2">
                                        <ul class="plusminus">
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproductminus"><i class="fa fa-minus"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="form-group row mb-3" id="editserviceField" style="display:none;">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Service :</label>
                                    <div class="col-md-3 col-sm-3">
                                        <input type="text" class="form-control" name="service" id="editservice" value="{{ $supervisor->service ?? ''}}" maxlength="3" placeholder="Enter Service" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                    </div>
                                    <?php $productnamess = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'service')->get();?>
                                    <div class="col-md-4 col-sm-4">
                                        <select class="form-control dynamic-dropdown" name="service_name" id="editservice_name" data-type="service">
                                            <option value="">-Select-</option>
                                            @foreach($productnamess as $headofficename)
                                        <option value="{{ $headofficename->id }}"
                                            {{ isset($supervisor) && isset($supervisor->service_name) && $headofficename->id == $supervisor->service_name ? 'selected' : '' }}>
                                            {{ $headofficename->name }}
                                        </option>

                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 col-sm-2 d-flex gap-2">
                                        <ul class="plusminus">
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalserviceminus"><i class="fa fa-minus"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="form-group row mb-3" id="editcategoryField" style="display:none;">
                                    <label class="col-md-3 col-form-label text-right" style=" padding: 3px 0;">Category :</label>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control" name="category" id="editcategory" value="{{ $supervisor->category ?? ''}}" maxlength="3" placeholder="Enter Category" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g,'');">
                                    </div>
                                    <?php $productnamesss = DB::connection('mysql3')->table('tbl_product_type')->where('types', 'category')->get();?>
                                    <div class="col-md-4">
                                        <select class="form-control dynamic-dropdown" name="category_name" id="editcategory_name" data-type="category">
                                            <option value="">-Select-</option>
                                            @foreach($productnamesss as $productname)
                                            <option value="{{ $productname->id }}"
                                                {{ isset($supervisor) && isset($supervisor->category_name) && $productname->id == $supervisor->category_name ? 'selected' : '' }}>
                                                {{ $productname->name }}
                                            </option>

                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex gap-2">
                                        <ul class="plusminus">
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalproduct"><i class="fa fa-plus"></i></a></li>
                                            <li><a class="btn btn-primary p-6" data-toggle="modal" data-target="#modalcategoryminus"><i class="fa fa-minus"></i></a></li>
                                        </ul>
                                    </div>
                                </div>

                           

                            <div class="form-group row mb-3 text-center" style="display: flex;justify-content: center;">
                                
                                <button type="submit" class="btn_new_save" style="margin-right: 5px;">Update</button>

                                <!-- <button type="button" data-dismiss="modal" aria-hidden="true" class="btn_new_cancel">Cancel</button> -->
                            
                                </div>

                                <div class="form-group row mb-3">
                                    <label class="col-md-3 col-form-label text-right" for="account_type" style="padding-right: 2px;">View Code :</label>
                                    <div class="col-md-7">
                                        <div id="editviewCodeContainer" style="padding: 15px !important; border: 1px solid #e5e8eb !important;">
                                            <!-- Dynamic rows will appear here -->
                                        </div>
                                    </div>
                                </div>
                        </form>

                    </div>

                </div>

            </div>

        </div><!-- /.modal-content -->

    </div><!-- /.modal-dialog -->

</div>
<div class="modal fade" id="modalbranch" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content" style="max-width: 600px;">

            <div class="modal-header text-center">

                    <h4 class="modal-title" id="">Branch Name</h4>
                    <button type="button" class="close" data-dismiss="modal">×</button>

            </div>

            <div class="clearfix"></div>

            <div class="modal-body" style="width: 100%;">

                <form action="#" id="departmentForm" method="post">

                    {{ csrf_field() }}

                    <div class="form-group" style="display: flex;align-items: center;flex-wrap: wrap; justify-content: center;">
                        <div class="col-xs-11">
                            <input type="text" id="branchname" name="branchname" class="form-control" placeholder="Enter Branch Name" required />
                        </div>
                    </div>
                    
                    <div class="form-tab-button">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save " style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;margin: 0;"></li>
                                <!-- <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="border-radius: 7px !important; width:78px !important; height:26px !important; padding:0px !important;margin: 0;">Cancel</button> </li> -->
                            </ul>
                        </div>                                              
                    </div>

                </form>

            </div>



        </div>

    </div>

</div>


<div class="modal fade" id="modalbranchminus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">

            <div class="modal-header" style="display: flex;">
                <h4 class="modal-title">List Of Branch Code </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped tablefontsize" id="branchTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Branch Code Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 1; ?>
                        @foreach(DB::connection('mysql3')->table('tbl_branch_type')->get() as $branch)
                         @php
                            $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $branch->id)->count();
                        @endphp
                        <tr id="row-{{ $branch->id }}">
                            <td>{{ $index }}</td>
                            <td class="branch-name">{{ $branch->name }}</td>
                            <td>
                                <button type="button" class="btn btn-primarys btn-sm brancheditBtn" style="background: none;"
                                        data-id="{{ $branch->id }}" 
                                        data-name="{{ $branch->name }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                 @if($usedCount > 0)
                                    <button class="btn btn-danger btn-sm" href="#" data-toggle="modal" data-target="#cannotDeleteModal" style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-danger btn-sm delete-branch" data-id="{{ $branch->id }}" style="background: none;border: none !important;padding: 0;" >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <?php $index++; ?>
                        @endforeach
                    </tbody>
                </table>

                <!-- Reusable Modal -->
               <div class="modal fade" id="editbranchModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editbranchForm">
                            @csrf
                            <input type="hidden" id="branch_id" name="id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Edit Branch Code Name</h4>
                                    <button type="button" class="close" onclick="$('#editbranchModal').modal('hide');" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="branchname" id="branch_name" class="form-control" required>
                                </div>
                                <div class="modal-footer"   style="display: flex;justify-content: center;"> 
                                    <!-- <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button> -->
                                    <button type="submit" class="btn_new_save">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="card-footer">

                    <div class="btn-box" style="margin-left: 0px;">

                        <ul>

                            <!-- <li><button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-danger text-center btn_new_cancel" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important;">Cancel</button></li> -->

                        </ul>

                    </div>

                </div>
        </div>
    </div>
    </div>
</div>
{{-- modaltype --}}
<div class="modal fade" id="modaltype" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header text-center">

                <h4 class="modal-title" id="">Account Category</h4>
                <button type="button" class="close" data-dismiss="modal">×</button>

            </div>

            <div class="modal-body">
                <form action="#" id="accounttypeForm" method="post">

                                {{ csrf_field() }}

                                {{ method_field('POST') }}

                                <div class="form-group row mb-3" style="align-items: center;justify-content: center;">
                                        <div style="display: flex;align-items: center;">
                                            <label for="typename" class="col-sm-3 col-form-label" style="text-align: right;padding: 10px 0;">Account Category :</label>
                                            <div class="col-sm-8">
                                                <div class="input-group" style="display: unset;">
                                                    <input type="text" id="typename" name="typename" 
                                                        class="form-control form-control-sm" 
                                                        placeholder="Account Category" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="display: flex;align-items: center;">
                                            <label for="typename" class="col-sm-3 col-form-label" style="text-align: right;padding: 10px 0;">Short Name :</label>
                                            <div class="col-sm-8">
                                                <div class="input-group" style="display: unset;">
                                                    <input type="text" id="shortname" name="shortname" 
                                                        class="form-control form-control-sm" 
                                                        placeholder="Short Name" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="display: flex;align-items: center;">

                                            <label for="typename" class="col-sm-3 col-form-label" style="text-align: right;padding: 10px 0;">Type :</label>
                                            <div class="col-sm-8">
                                                <div class="input-group" style="display: unset;">
                                                    <select type="text" id="type" name="type" 
                                                        class="form-control form-control-sm">
                                                        
                                                        <option value="">Select</option>
                                                        <option value="Balance Sheet (Assets Section)">Balance Sheet (Assets Section)</option>
                                                        <option value="Balance Sheet ( Liabilities Section)">Balance Sheet ( Liabilities Section)</option>
                                                        <option value="Balance Sheet ( Equity Section)">Balance Sheet ( Equity Section)</option>
                                                        <option value="Income">Income</option>
                                                        <option value="Expense">Expense</option>
                                                        <option value="Cost of sales">Cost of sales</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                       
                                  <div class="card-footer">

                                <div class="btn-box" style="margin-left: 0px;">

                                    <ul>

                                        <li><button class="btn btn-primary primary waves-effect waves-light btn_new_save" type="submit" style="width: 78px !important; height: 26px !important; padding: 0px !important; border-radius: 7px !important; margin-right:20px;">Save</button></li>


                                    </ul>

                                </div>

                            </div>

                                </div>

                            </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modaltypeminus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">

            <div class="modal-header" style="display: flex;">
                <h4 class="modal-title">List Of Account Type</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped tablefontsize" id="accountTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Account Name</th>
                            <th>Short Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $a = 1; ?>
                        @foreach(DB::connection('mysql3')->table('tbl_account_type')->get() as $account)
                            @php
                                $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $account->id)->count();
                            @endphp
                            <tr id="row-{{ $account->id }}">
                                <td>{{ $a }}</td>
                                <td class="account-name">{{ $account->name }} @if(!empty($account->type)) - [{{ $account->type }}]@endif</td>
                                <td class="account-name">{{ $account->shortname }}</td>
                                <td>
                                    <button type="button" class="btn btn-primarys btn-sm editBtn" style="background: none;"
                                        data-id="{{ $account->id }}" 
                                        data-name="{{ $account->name }}"
                                        data-type="{{ $account->type }}" data-shortname="{{ $account->shortname }}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    @if($usedCount > 0)
                                        <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cannotDeleteModal" style="background: none;border: none !important;padding: 0;">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-danger btn-sm delete-account" data-id="{{ $account->id }}" style="background: none;border: none !important;padding: 0;">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            <?php $a++;?>
                        @endforeach
                    </tbody>
                </table>
                </table>

                <!-- Reusable Modal -->
                <div class="modal fade" id="editAccountModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editAccountForm">
                            @csrf
                            <input type="hidden" id="account_id" name="id">
                            <div class="modal-content">
                                <div class="modal-header" style="display: flex;">
                                    <h4 class="modal-title">Edit Account Category</h4>
                                    <button type="button" class="close" onclick="$('#editAccountModal').modal('hide');" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group row mb-3" style="align-items: center;justify-content: center;">

                                    <div class="form-group row" >
                                        <label for="typename" class="col-sm-4 col-form-label" style="text-align: right;padding: 4px 0;">Account Name :</label>
                                        <div class="col-sm-7">
                                            <div class="input-group">
                                                <input type="text" id="account_name" name="typename" 
                                                    class="form-control form-control-sm" 
                                                    placeholder="Account Category" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row " >
                                        <label for="typename" class="col-sm-4 col-form-label" style="text-align: right;padding: 4px 0;">Short Name :</label>
                                        <div class="col-sm-7">
                                            <div class="input-group">
                                                <input type="text" id="account_shortname" name="shortname" 
                                                    class="form-control form-control-sm" 
                                                    placeholder="Short Name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row " >
                                        <label for="typename" class="col-sm-4 col-form-label" style="text-align: right;padding: 4px 0;">Type :</label>
                                        <div class="col-sm-7">
                                            <div class="input-group">
                                                <select type="text" id="account_type" name="type" 
                                                    class="form-control form-control-sm" 
                                                    required>
                                                    <option value="">Select</option>
                                                    <option value="Balance Sheet (Assets Section)">Balance Sheet (Assets Section)</option>
                                                    <option value="Balance Sheet ( Liabilities Section)">Balance Sheet ( Liabilities Section)</option>
                                                    <option value="Balance Sheet ( Equity Section)">Balance Sheet ( Equity Section)</option>
                                                    <option value="Income">Income</option>
                                                    <option value="Expense">Expense</option>
                                                    <option value="Cost of sales">Cost of sales</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>



                                        </div>
                                        <div class="modal-footer" style="display: flex;justify-content: center;"> 
                                            <!-- <button type="button" class="btn_new_cancel" data-bs-dismiss="modal">Cancel</button> -->
                                            <button type="submit" class="btn_new_save">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

                <div class="card-footer">

                    <div class="btn-box" style="margin-left: 0px;">

                        <ul>

                            <!-- <li><button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-danger text-center btn_new_cancel" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important;">Cancel</button></li> -->

                        </ul>

                    </div>

                </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalproduct" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header text-center">

                <h4 class="modal-title" id="">Type Name</h4>
                <button type="button" class="close" data-dismiss="modal">×</button>

            </div>

            <div class="modal-body">
                <form id="productForm" method="post">
                    {{ csrf_field() }}

                    <div class="form-group" style="display: flex;align-items:center;flex-wrap:wrap;">
                        <div class="col-xs-11">
                            <input type="text" id="productname" name="productname" class="form-control" placeholder="Enter Name" required />
                        </div>
                    </div>

                    <div class="form-tab-button">
                        <div class="btn-box">
                            <ul>
                                <li><input type="submit" value="Save" class="btn_new_save" style="width:78px;height:26px;border-radius:7px;"></li>
                                <!-- <li><button type="button" class="btn_new_cancel" data-dismiss="modal" style="width:78px;height:26px;border-radius:7px;">Cancel</button></li> -->
                            </ul>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

   <div class="modal fade" id="modalproductminus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">

            <div class="modal-header" style="display: flex;">
                <h4 class="modal-title">List Of Product Code </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped tablefontsize" id="productTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th> Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <!-- <tbody id="productTableBody" data-type="product">
                        <?php $index = 1; ?>
                        @foreach($productnames as $product)
                        @php
                            $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $product->id)->count();
                        @endphp
                        <tr id="row-{{ $product->id }}">
                            <td>{{ $index }}</td>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm producteditBtn"
                                        data-id="{{ $product->id }}" 
                                        data-types="{{ $product->types }}"
                                        data-name="{{ $product->name }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                @if($usedCount > 0)
                                    <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#cannotDeleteModal">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-danger btn-sm delete-product" data-id="{{ $product->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <?php $index++; ?>
                        @endforeach
                    </tbody> -->

                    <tbody id="productTableBody">
                        <?php $index = 1; ?>
                        @foreach(DB::connection('mysql3')->table('tbl_product_type')->where('types', 'product')->get() as $product)
                         @php
                            $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $product->id)->count();
                        @endphp
                        <tr id="row-{{ $product->id }}">
                            <td>{{ $index }}</td>
                            <td class="product-name">{{ $product->name }}</td>
                            <td>
                                <button type="button" class="btn btn-primarys btn-sm producteditBtn" style="background: none;"
                                        data-id="{{ $product->id }}" 
                                        data-types="{{ $product->types }}"
                                        data-name="{{ $product->name }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                 @if($usedCount > 0)
                                    <button class="btn btn-danger btn-sm" href="#" data-toggle="modal" data-target="#cannotDeleteModal" style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-danger btn-sm delete-product" data-id="{{ $product->id }}"  style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <?php $index++; ?>
                        @endforeach
                    </tbody>
                </table>

                <!-- Reusable Modal -->
                <div class="modal fade" id="editproductModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editproductForm" data-type="product">
                            @csrf
                            <input type="hidden" id="product_id" name="id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Edit Product Code Name</h4>
                                    <button type="button" class="close" onclick="$('#editproductModal').modal('hide');" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="productname" id="selectproduct_names" class="form-control" required>
                                </div>
                                <div class="modal-footer" style="display: flex;justify-content: center;">
                                    <!-- <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button> -->
                                    <button type="submit" class="btn_new_save">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

                <div class="card-footer">

                    <div class="btn-box" style="margin-left: 0px;">

                        <ul>

                            <!-- <li><button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-danger text-center btn_new_cancel" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important;">Cancel</button></li> -->

                        </ul>

                    </div>

                </div>
        </div>
    </div>
</div>
 <div class="modal fade" id="modalserviceminus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">

            <div class="modal-header" style="display: flex;">
                <h4 class="modal-title">List Of Service Code </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped tablefontsize" id="serviceTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th> Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTableBody">
                        <?php $index = 1; ?>
                        @foreach(DB::connection('mysql3')->table('tbl_product_type')->where('types', 'service')->get() as $service)
                         @php
                            $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $service->id)->count();
                        @endphp
                        <tr id="row-{{ $service->id }}">
                            <td>{{ $index }}</td>
                            <td class="service-name">{{ $service->name }}</td>
                            <td>
                                <button type="button" class="btn btn-primarys btn-sm serviceeditBtn" style="background: none;"
                                        data-id="{{ $service->id }}" 
                                        data-types="{{ $service->types }}"
                                        data-name="{{ $service->name }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                 @if($usedCount > 0)
                                    <button class="btn btn-danger btn-sm" href="#" data-toggle="modal" data-target="#cannotDeleteModal" style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-danger btn-sm delete-service" data-id="{{ $service->id }}" style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <?php $index++; ?>
                        @endforeach
                    </tbody>
                </table>

                <!-- Reusable Modal -->
                <div class="modal fade" id="editserviceModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editserviceForm" data-type="service">
                            @csrf
                            <input type="hidden" id="service_id" name="id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Edit Service Code Name</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="productname" id="selectservice_name" class="form-control" required>
                                </div>
                                <div class="modal-footer"  style="display: flex;justify-content: center; gap: 10px;">
                                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn_new_save">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

                <div class="card-footer">

                    <div class="btn-box" style="margin-left: 0px;">

                        <ul>

                            <!-- <li><button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-danger text-center btn_new_cancel" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important;">Cancel</button></li> -->

                        </ul>

                    </div>

                </div>
        </div>
    </div>
</div>



<!-- categoryminus -->
 <div class="modal fade" id="modalcategoryminus" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> 
        <div class="modal-content">

            <div class="modal-header" style="display: flex;">
                <h4 class="modal-title">List Of Category Code </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-striped tablefontsize" id="categoryTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th> Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTableBody">
                        <?php $index = 1; ?>
                        @foreach(DB::connection('mysql3')->table('tbl_product_type')->where('types', 'category')->get() as $category)
                         @php
                            $usedCount = DB::connection('mysql3')->table('tbl_account_code')->where('type_of_account', $category->id)->count();
                        @endphp
                        <tr id="row-{{ $category->id }}">
                            <td>{{ $index }}</td>
                            <td class="category-name">{{ $category->name }}</td>
                            <td>
                                <button type="button" class="btn btn-primarys btn-sm categoryeditBtn"
                                        data-id="{{ $category->id }}" 
                                         data-types="{{ $category->types }}" 
                                        data-name="{{ $category->name }}">
                                    <i class="fa fa-edit"></i>
                                </button>
                                 @if($usedCount > 0)
                                    <button class="btn btn-danger btn-sm" href="#" data-toggle="modal" data-target="#cannotDeleteModal">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-danger btn-sm delete-category" data-id="{{ $category->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        <?php $index++; ?>
                        @endforeach
                    </tbody>
                </table>

                <!-- Reusable Modal -->
                <div class="modal fade" id="editcategoryModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="editcategoryForm" data-type="category">
                            @csrf
                            <input type="hidden" id="category_id" name="id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Edit Category Code Name</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" name="productname" id="selectcategory_name" class="form-control" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn_new_cancel" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn_new_save">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

                <div class="card-footer">

                    <div class="btn-box" style="margin-left: 0px;">

                        <ul>

                            <!-- <li><button type="button" data-dismiss="modal" aria-hidden="true" class="btn btn-danger text-center btn_new_cancel" style="padding: 0px !important; width: 78px !important; height: 26px !important; border-radius: 7px !important;">Cancel</button></li> -->

                        </ul>

                    </div>

                </div>
        </div>
    </div>
</div>

	</section>

  
<!--</div>-->
@php
$logo = \App\Models\Logo::where('id','=',1)->first();
@endphp
	<style>.content-wrapper {height: 100%;}</style>
	
    <script>

$(document).ready(function() {

  var table = $('#sampleTable4').DataTable( {

        dom: 'Bfrtlip',

        "oLanguage": { "sSearch": "Search" },

        "columnDefs": [ {

            "searchable": true,

            "orderable": true,

            "targets": [1,2,3]

        },

        {

            "searchable": false,

            "orderable": false,

            "targets": [0,4]

        }

     ],

       
        buttons: [

            {

                extend:    'copyHtml5',

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Copy',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'excelHtml5',

                title: 'List of Employee / User',

                text:      '<img src="{{asset('/public/admincss/img/icon_copy.png')}}">',

                titleAttr: 'Excel',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'csvHtml5',

                title: 'List of Employee / User',

                text:      '<img src="{{asset('/public/admincss/img/icon_csv.png')}}">',

                titleAttr: 'CSV',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'pdfHtml5',

                title: 'List of Employee / User',

                text:      '<img src="{{asset('/public/admincss/img/icon_pdf.png')}}">',

                titleAttr: 'PDF',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            },

            {

                extend:    'print',

                text:      '<img src="{{asset('/public/admincss/img/icon_print.png')}}">',

                titleAttr: 'Print',

                exportOptions: {

                    columns: "thead th:not(.noExport)"

                }

            }

        ]



    } );

$('input.global_filter').on( 'keyup click', function () {

        filterGlobal();

    } );

 

    $('input.column_filter').on( 'keyup click', function () {

        filterColumn( $(this).parents('tr').attr('data-column') );

    } );

table.on( 'order.dt search.dt', function () {

        table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {

            cell.innerHTML = i+1;

        } );

    } ).draw();

    

     table

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

      table

        .columns(4)

        .search('^(?:(?!Approval).)*$\r?\n?', true, false)

        .draw();  

    $("#choice").on("change",function(){

 var _val = $(this).val();//alert(_val);

 

 if(_val == 'In-Active'){   

        table.columns(4).search(_val).draw();

  }

  else if(_val == 'Active'){  //alert();

         table.columns(4).search(_val).draw();

          table

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table.columns(4).search(_val).draw();

          table

        .columns(4)

  }

  else if(_val == 'Approval'){  //alert();

         table.columns(4).search(_val).draw();

          table

        .columns(4)

        .search('^(?:(?!In-Active).)*$\r?\n?', true, false)

        .draw();

        table

        .columns(4)

        .search('^(?:(?!Active).)*$\r?\n?', true, false)

        .draw();

  }

  else{

        table

        .columns()

        .search('')

        .draw(); 

  }

  })

} );





function filterGlobal () {

    $('#example').DataTable().search(

        $('#global_filter').val(),

        $('#global_regex').prop('checked'),

        $('#global_smart').prop('checked')

    ).draw();

}

 

function filterColumn ( i ) {

    $('#example').DataTable().column( i ).search(

        $('#col'+i+'_filter').val(),

        $('#col'+i+'_regex').prop('checked'),

        $('#col'+i+'_smart').prop('checked')

    ).draw();

}





$( "#types" ).on('change',function() {

  // For unique choice

  var selVal = $( "#types option:selected" ).val(); 

   if(selVal=='Type')  

  {

      $('#filter_global').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col7').hide();

      $('#filter_col2').show();

  }

  else if(selVal=='EE / User ID')  

  {

        $('#filter_col7').hide();

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col3').show();

  }

    else if(selVal=='Employee Name')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();

      $('#filter_col4').show();  

      $('#filter_col7').hide();

  }

   else if(selVal=='Email ID')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();  

      $('#filter_col7').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col6').hide();

      $('#filter_col5').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col7').hide();

      $('#filter_col6').show();

  }

  else if(selVal=='Tel. Number')  

  {

      $('#filter_global').hide();

      $('#filter_col2').hide();

      $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();  

      $('#filter_col6').hide();

      $('#filter_col7').show();

  }

  else{

      $('#filter_global').show();

       $('#filter_col3').hide();

      $('#filter_col4').hide();

      $('#filter_col5').hide();

      $('#filter_col6').hide();  

      $('#filter_col7').hide();

      $('#filter_col2').hide();

  }

});

</script>
<script>
$(document).ready(function(){
    $('#productsers').change(function(){
        var selected = $(this).val();

        $('#productField, #serviceField, #categoryField').hide();

        if(selected === 'product'){
            $('#productField').show();
        } else if(selected === 'service'){
            $('#serviceField').show();
        } else if(selected === 'category'){
            $('#categoryField').show();
        }
    });
});
</script>
<script>
$(document).ready(function () {

    function toggleExpense() {
        var selectedId = $('#delete_accounts').val();

        if (selectedId == '16') {
            $('#expense_div').show();
            $('#expensetype').attr('required', true);
        } else {
            $('#expense_div').hide();
            $('#expensetype').removeAttr('required').val('');
        }
    }

    toggleExpense(); // page load
    $('#delete_accounts').on('change', toggleExpense);

});
</script>
<script>
function updateView() {

    let container = $('#viewCodeTable');
    container.html('');

    function addRow(label, value) {
        if (value && value !== '-Select-' && value !== '') {
            container.append(`
                <div class="row border-bottom py-2">
                    <div class="col-md-6 font-weight-bold">${label}</div>
                    <div class="col-md-6">${value}</div>
                </div>
            `);
        }
    }

    let accounting_systemadd = $('#accounting_systemadd').val();
    let accountCode = $('#account_code_numbers').val() || '';
    let shortname = $('#account_code_numbersshortname').val() || '';

    let code = shortname + accountCode;

    let customname = $('#custom_name').val();
    let clientid = $('#clientidss').val();

    let accountnames = $('#account_names').val();
    let category = $('#typecategory').val();

    let branchCode = $('#account_code_names').val();
    let headOffice = $('#head_offices option:selected').text().trim();

    let typeSelect = $('#productsers option:selected').text().trim();

    let accountType = $('#delete_accounts option:selected').text().trim();
    let expensetitle = $('#expensetype option:selected').text().trim();

    let productVal = $('input[name="product"]').val();
    let serviceVal = $('input[name="service"]').val();
    let categoryVal = $('input[name="category"]').val();

    let productName = $('#product_name option:selected').text().trim();
    let serviceName = $('#service_name option:selected').text().trim();
    let categoryName = $('#category_name option:selected').text().trim();

    if (Array.isArray(accounting_systemadd)) {
        accounting_systemadd = accounting_systemadd.join(',<br>');
    }

    if (Array.isArray(clientid)) {
        clientid = clientid.join(',<br>');
    } else if (typeof clientid === 'string') {
        clientid = clientid
            .split(',')
            .map(v => v.trim())
            .join(',<br>');
    }

    if (Array.isArray(category)) {
        category = category.join(',<br>');
    } else if (typeof category === 'string') {
        category = category
            .split(',')
            .map(v => v.trim())
            .join(',<br>');
    }

    addRow('Accounting System', accounting_systemadd);
    addRow('Type Of Category', category);
    addRow('Custom Name', customname);
    addRow('Client ID', clientid);
    addRow('Account Code', code);
    addRow('Branch Code / Name', branchCode + (headOffice ? ' | ' + headOffice : ''));
    addRow('Select', typeSelect && typeSelect !== '--Select--' ? typeSelect : '');

    if (typeSelect === 'Product') {
        addRow('Product', productVal + (productName !== '-Select-' ? ' | ' + productName : ''));
    }

    if (typeSelect === 'Service') {
        addRow('Service', serviceVal + (serviceName !== '-Select-' ? ' | ' + serviceName : ''));
    }

    if (typeSelect === 'Category') {
        addRow('Category', categoryVal + (categoryName !== '-Select-' ? ' | ' + categoryName : ''));
    }

    addRow('Account Name', accountnames);
    addRow('Account Category', accountType !== 'Select' ? accountType : '');
    addRow('Type of Expense Title', expensetitle !== 'Select' ? expensetitle : '');
}

$(document).ready(function () {

    updateView();

    // Account Category Change
    $(document).on('change', '#delete_accounts', function () {

        let shortname = $(this).find(':selected').attr('data-shortname') || '';

        if (shortname !== '' && !shortname.endsWith('-')) {
            shortname += '-';
        }

        $('#account_code_numbersshortname').val(shortname);

        updateView();
    });

    // All fields change
    $(document).on('keyup input change',
        '#account_code_numbersshortname,' +
        '#account_code_numbers,' +
        '#delete_accounts,' +
        '#account_names,' +
        '#account_code_names,' +
        '#head_offices,' +
        '#productsers,' +
        '#product_name,' +
        '#service_name,' +
        '#category_name,' +
        '#expensetype,' +
        '#accounting_systemadd',
        function () {
            updateView();
        }
    );

});
</script>
<script>
$(document).ready(function(){

    function toggleExpense() {
        var selectedId = $('#delete_account').val();

        if (selectedId == '16') {
            $('#expense_div2').show();
            $('#expensetype2').attr('required', true);
        } else {
            $('#expense_div2').hide();
            $('#expensetype2').removeAttr('required').val('');
        }
    }

    // change event
    $('#delete_account').on('change', toggleExpense);

    $(document).on('click', '.editdata', function () {
        let id = $(this).data('id');
        let url = "{{ route('supervisor.edit', ['id' => '__id__']) }}";
        url = url.replace('__id__', id);
        $.get(url, function (data) {

            $('#supervisor_id').val(data.id);

            var systems = [];
            if (data.accounting_system) {
                try {
                    systems = JSON.parse(data.accounting_system);
                } catch (e) {
                    console.error("Invalid JSON in accounting_system");
                }
            }

            $('#accounting_systemedit').val(systems).trigger('change');

            if (systems.includes('Custom Accouting')) {
                $('.editcustom_name').show(); 
            } else {
                $('.editcustom_name').hide(); 
            }
            
            var clientid = [];
            if (data.clientid) {
                try {
                    clientid = JSON.parse(data.clientid);
                } catch (e) {
                    console.error("Invalid JSON in clientid");
                }
            }

            $('#editclientid').val(clientid).trigger('change');

            var typecategory = [];
            if (data.typecategory) {
                try {
                    typecategory = JSON.parse(data.typecategory);
                } catch (e) {
                    console.error("Invalid JSON in typecategory");
                }
            }

            $('#edittypecategory').val(typecategory).trigger('change');

            if (data.account_code_number) {

                let value = data.account_code_number.trim();

                let shortname = '';
                let accountCode = '';

                if (value.includes('-')) {
                    // Case: hjjhh-1245
                    let parts = value.split('-', 2);

                    shortname = (parts[0] || '') + '-';
                    accountCode = parts[1] || '';
                } else {
                    // Case: 4567 (only number)
                    shortname = '';
                    accountCode = value;
                }

                $('#account_code_numbersshortnames').val(shortname);
                $('#account_code_number').val(accountCode);
            }
            $('#account_code_name').val(data.account_code_name);
            $('#head_office').val(data.head_office);
            $('#editproductsers').val(data.productservice).trigger('change');
            $('#editproductss').val(data.product);
            $('#editproduct_name').val(data.product_name);
            $('#editservice').val(data.service);
            $('#editservice_name').val(data.service_name);
            $('#editcategory').val(data.category); 
            $('#editcategory_name').val(data.category_name);
            $('#account_editnames').val(data.account_name); 

            $('#editcustom_name').val(data.custom_name); 

            $('#delete_account').val(data.type_of_account).trigger('change');

            setTimeout(function(){
                $('#expensetype2').val(data.expensetype).trigger('change');
            }, 100);

            toggleExpense(); 

            $('#editAccountModalmain').modal('show');
        });
    });

});
</script>
<script>
$(document).ready(function(){

    function toggleEditFields(selected){
        $('#editproductField, #editserviceField, #editcategoryField').hide();

        if(selected === 'product'){
            $('#editproductField').show();
        } else if(selected === 'service'){
            $('#editserviceField').show();
        } else if(selected === 'category'){
            $('#editcategoryField').show();
        }
    }

    $('#editproductsers').change(function(){
        toggleEditFields($(this).val());
    });

    var selectedValue = $('#editproductsers').val();
    toggleEditFields(selectedValue);

    @isset($supervisor)
        @if($supervisor->productservice == 'product')
            $('#editproductss').val('{{ $supervisor->product ?? "" }}');
            $('#editproduct_name').val('{{ $supervisor->product_name ?? "" }}');
        @elseif($supervisor->productservice == 'service')
            $('input[name="service"]').val('{{ $supervisor->service ?? "" }}');
            $('#editservice_name').val('{{ $supervisor->service_name ?? "" }}');
        @elseif($supervisor->productservice == 'category')
            $('input[name="category"]').val('{{ $supervisor->category ?? "" }}');
            $('#editcategory_name').val('{{ $supervisor->category_name ?? "" }}');
        @endif
    @endisset

});
</script>
<script>
$(document).ready(function () {

    function showRelevantField() {

        let typeSelect = $('#editproductsers').val();

        $('#editproductField, #editserviceField, #editcategoryField').hide();

        if (typeSelect === 'product') {
            $('#editproductField').show();
        }
        else if (typeSelect === 'service') {
            $('#editserviceField').show();
        }
        else if (typeSelect === 'category') {
            $('#editcategoryField').show();
        }
    }

    function updateView() {

        let container = $('#editviewCodeContainer');
        container.empty();

        let accSys = $('#accounting_systemedit').val();
        let accountingSystem = Array.isArray(accSys) ? accSys.join(', ') : '';

        let client = $('#editclientid').val();
        let clientid = Array.isArray(client) ? client.join(', ') : '';

        let customname = $('#editcustom_name').val();

        let categorySys = $('#edittypecategory').val();
        let category = Array.isArray(categorySys) ? categorySys.join(', ') : '';

        let accountCode = $('#account_code_number').val() || '';
        let shortname   = $('#account_code_shortnames').val() || '';

        let branchCode = $('#account_code_name').val();
        let headOffice = $('#head_office option:selected').text().trim();

        let accountName = $('#account_editnames').val();
        let accountCategory = $('#delete_account option:selected').text().trim();
        let expensetype2 = $('#expensetype2 option:selected').text().trim();

        let selectTypeVal = $('#editproductsers').val();
        let selectTypeText = $('#editproductsers option:selected').text().trim();

        let productVal = $('#editproductss').val();
        let productName = $('#editproduct_name option:selected').text().trim();

        let serviceVal = $('#editservice').val();
        let serviceName = $('#editservice_name option:selected').text().trim();

        let categoryVal = $('#editcategory').val();
        let categoryName = $('#editcategory_name option:selected').text().trim();

        function addRow(label, value) {
            if (value && value !== '-- Select --' && value !== '-Select-' && value !== '') {
                container.append(`
                    <div class="row border-bottom py-2">
                        <div class="col-md-6 font-weight-bold">${label}</div>
                        <div class="col-md-6">${value}</div>
                    </div>
                `);
            }
        }

        if (Array.isArray(accountingSystem)) {
            accountingSystem = accountingSystem.join(',<br>');
        } else if (typeof accountingSystem === 'string') {
            accountingSystem = accountingSystem
                .split(',')
                .map(v => v.trim())
                .join(',<br>');
        }

        if (Array.isArray(clientid)) {
            // Multi-select case
            clientid = clientid.join(',<br>');
        } else if (typeof clientid === 'string') {
            // Single string case
            clientid = clientid
                .split(',')
                .map(v => v.trim())
                .join(',<br>');
        }

        if (Array.isArray(category)) {
            // Multi-select case
            category = category.join(',<br>');
        } else if (typeof category === 'string') {
            // Single string case
            category = category
                .split(',')
                .map(v => v.trim())
                .join(',<br>');
        }

        let code = shortname + accountCode;

        addRow('Accounting System', accountingSystem);
        addRow('Type Of Category', category);
        addRow('Custom Name', customname);
        addRow('Client ID', clientid);
        addRow('Account Code', code);
        addRow('Branch Code / Name', branchCode + (headOffice ? ' | ' + headOffice : ''));
        addRow('Account Name', accountName);
        addRow('Account Category', accountCategory);
        addRow('Type of Expense Title', expensetype2);
        addRow('Select', selectTypeText);

        if (selectTypeVal === 'product') {
            addRow('Product', productVal + (productName ? ' | ' + productName : ''));
        }

        if (selectTypeVal === 'service') {
            addRow('Service', serviceVal + (serviceName ? ' | ' + serviceName : ''));
        }

        if (selectTypeVal === 'category') {
            addRow('Category', categoryVal + (categoryName ? ' | ' + categoryName : ''));
        }
    }

    // Account Category Change => Shortname Auto Fill
    $(document).on('change', '#delete_account', function () {

        let shortname = $(this).find(':selected').attr('data-shortname') || '';

        if (shortname !== '' && !shortname.endsWith('-')) {
            shortname += '-';
        }

        $('#account_code_shortnames').val(shortname);

        updateView();
    });

    // Edit View Auto Refresh
    $(document).on('keyup input change',
        '#account_code_shortnames,' +
        '#account_code_number,' +
        '#delete_account,' +
        '#account_editnames,' +
        '#account_code_name,' +
        '#head_office,' +
        '#editproductsers,' +
        '#editproduct_name,' +
        '#editservice_name,' +
        '#editcategory_name,' +
        '#editproductss,' +
        '#editservice,' +
        '#editcategory,' +
        '#expensetype2,' +
        '#accounting_systemedit',
        function () {
            showRelevantField();
            updateView();
        }
    );

    $('#editAccountModalmain').on('shown.bs.modal', function () {
        showRelevantField();
        updateView();
    });

    updateView();

});
</script>
<script>
$(document).ready(function () {

    $('.delete-supervisor').click(function () {

        var id = $(this).data('id');

        if (confirm('Are you sure you want to delete this data?')) {

            $.ajax({
                url: "{{ route('Supervisor.delete', ':id') }}".replace(':id', id),
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    alert('Data deleted successfully');
                    location.reload();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });

        }

    });

});
</script>
<script>
$(document).ready(function () {

    $('#departmentForm').submit(function (e) {
        e.preventDefault();

        let name = $('#branchname').val();
        let token = $('input[name="_token"]').val();

        if (name !== "") {

            $.ajax({
                url: "{{ route('branchaccount') }}",
                type: "POST",
                data: {
                    _token: token,
                    branchname: name
                },
                success: function (data) {
                    if (data.status === "success") {
                        alert("Successfully added!");

                        $('.head-office-dropdown').append(
                            `<option value="${data.id}">${name}</option>`
                        );
                        $('.head-office-dropdown').val("Head office");

                        let rowCount = $('#branchTable tbody tr').length + 1;
                        $('#branchTable tbody').append(`
                            <tr id="row-${data.id}">
                                <td>${rowCount}</td>
                                <td class="branch-name">${name}</td>
                                <td>
                                    <button type="button" class="btn btn-primarys btn-sm brancheditBtn" style="background: none;"
                                            data-id="${data.id}" 
                                            data-name="${name}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-branch" data-id="${data.id}" style="background: none;border: none !important;padding: 0;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `);

                        $('#branchname').val('');

                        $('#modalbranch').modal('hide');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css({overflow:'auto', padding:'0'});
                        setTimeout(() => { $('.modal-backdrop').remove(); }, 200);

                    } else {
                        alert("Something went wrong!");
                    }
                },
                error: function (xhr) {
                    alert("Error: " + xhr.responseText);
                }
            });

        } else {
            alert("Please fill all fields");
        }
    });

});
</script>
<script>
$(document).on('click', '.brancheditBtn', function () {
    let id = $(this).data('id');
    let name = $('#row-' + id).find('.branch-name').text().trim();

    $('#branch_id').val(id);
    $('#branch_name').val(name);

    $('#editbranchModal').modal('show');
});

$(document).on('submit', '#editbranchForm', function (e) {
    e.preventDefault();

    let id = $('#branch_id').val();
    let branchname = $('#branch_name').val();
    let token = $('input[name="_token"]').val();

    $.ajax({
        url: "{{ route('branchtype.update', ':id') }}".replace(':id', id),
        type: 'POST',
        data: {
            _token: token,
            branchname: branchname
        },
        success: function (response) {
            $('#row-' + id).find('.branch-name').text(branchname);

            $('.head-office-dropdown option[value="' + id + '"]').text(branchname);

            $('#editbranchModal').modal('hide');
            alert('Branch code name updated successfully!');
        },
        error: function (xhr) {
            alert('Error: ' + xhr.responseText);
        }
    });
});
</script>
<script>
$(document).ready(function(){

    // Event delegation to handle dynamically added rows
    $(document).on('click', '.delete-branch', function(){
        var id = $(this).data('id');
        var token = '{{ csrf_token() }}'; 

        if(confirm('Are you sure you want to delete this branch code?')) {
            $.ajax({
                url: '/account-types/' + id,
                type: 'DELETE',
                data: {
                    "_token": token
                },
                success: function(response){
                    alert('Branch deleted successfully');

                    $('#row-' + id).remove();

                    $('.head-office-dropdown option[value="' + id + '"]').remove();

                    $('#branchTableBody tr').each(function(index){
                        $(this).find('td:first').text(index + 1);
                    });

                },
                error: function(xhr) {
                    alert('Something went wrong!');
                }
            });
        }
    });

});
</script>
<script>
$(document).ready(function(){

    // ADD NEW ACCOUNT TYPE
    $('#accounttypeForm').submit(function(e){
        e.preventDefault();

        let typename = $('#typename').val();
        let type = $('#type').val();
        let shortname = $('#shortname').val();
        let token = $('input[name="_token"]').val();

        if(typename != ""){
            $.ajax({
                url: "{{ route('typeaccount') }}",
                type: "POST",
                data: {
                    _token: token,
                    typename: typename,
                    type: type,
                    shortname: shortname,
                },
                success: function(data){
                    if(data.status === "success"){
                        let displayName = type ? `${typename} - [${type}]` : typename;

                        let newOption = $('<option></option>')
                            .val(data.id)
                            .text(displayName);

                        $('.dropdown-data').append(newOption);

                        let newRow = `
                            <tr id="row-${data.id}">
                                <td>${data.id}</td>
                                <td class="account-name">${displayName}</td>
                                <td>
                                    <button type="button" class="btn btn-primarys btn-sm editBtn"
                                        data-id="${data.id}"
                                        data-name="${typename}"
                                        data-type="${type}" data-shortname="${shortname}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-account" data-id="${data.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#accountTable tbody').append(newRow);

                        $('#typename').val('');
                        $('#shortname').val('');
                        $('#modaltype').modal('hide');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css({overflow:'auto', padding:'0'});
                        setTimeout(() => { $('.modal-backdrop').remove(); }, 200);

                        alert("Successfully added!");
                    } else {
                        alert("Something went wrong!");
                    }
                },
                error: function(xhr){
                    alert("Error: " + xhr.responseText);
                }
            });
        } else {
            alert("Please fill all fields");
        }
    });

    // DELETE ACCOUNT TYPE
   $(document).on('click', '.delete-account', function () {

        let id = $(this).data('id');

        if (confirm('Are you sure you want to delete this account type?')) {

            $.ajax({
                url: "{{ route('accounttype.delete', ':id') }}".replace(':id', id),
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (response.status === "success") {
                        $('#row-' + id).remove();
                        $('.dropdown-data option[value="' + id + '"]').remove();
                        alert('Deleted successfully!');
                    } else {
                        alert('Cannot delete this account type!');
                    }
                },
                error: function (xhr) {
                    alert(xhr.responseText);
                }
            });

        }
    });

});
</script>

    <script>
    $(document).ready(function(){
        $('.editBtn').on('click', function(){
            let id = $(this).data('id');
            let name = $(this).data('name');
            let shortname = $(this).data('shortname');
            let type = $(this).data('type');

            $('#account_id').val(id);
            $('#account_name').val(name);
            $('#account_shortname').val(shortname);
            $('#account_type').val(type);

            $('#editAccountModal').modal('show');
        });

        $('#editAccountForm').on('submit', function(e){
            e.preventDefault();

            let id = $('#account_id').val();
            let typename = $('#account_name').val();
            let shortname = $('#account_shortname').val();
            let type = $('#account_type').val();
            let token = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ route('accounttype.update', ':id') }}".replace(':id', id),
                type: 'POST',
                data: {
                    _token: token,
                    typename: typename,
                    shortname: shortname,
                    type: type
                },
                success: function(response){

                    let displayName = type ? `${typename} - [${type}]` : typename;
                    $('#row-' + id)
                        .find('.account-name')
                        .text(displayName);
                    $('.dropdown-data option[value="' + id + '"]')
                        .text(displayName);
                    $('#editAccountModal').modal('hide');
                    alert('Account type updated successfully!');
                },

                error: function(xhr){
                    alert('Error: ' + xhr.responseText);
                }
            });
        });

    });

    </script> 
    <script>
$(document).ready(function() {

     $('.productsers').on('change', function() {
        let type = $(this).val();
        $('#productField, #serviceField, #categoryField').hide();
        $('#editproductField, #editserviceField, #editcategoryField').hide();

        if(type === 'product') $('#productField, #editproductField').show();
        if(type === 'service') $('#serviceField, #editserviceField').show();
        if(type === 'category') $('#categoryField, #editcategoryField').show();
    });

    // Add new product/service/category
    $('#productForm').submit(function(e) {
        e.preventDefault();
        let productname = $('#productname').val().trim();
        let types = $('.productsers').val();
        let token = $('input[name="_token"]').val();

        if(productname && types) {
            $.ajax({
                url: "{{ route('productaccount') }}",
                type: "POST",
                data: { _token: token, productname, types },
                success: function(response) {
                    if(response.status === 'success') {
                        alert('Successfully added!');
                        $('#productname').val('');
                        $('#modalproduct').modal('hide');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open').css({overflow:'auto', padding:'0'});

                        // Append to dropdown
                        $(`#${types}_name`).append(`<option value="${response.id}">${productname}</option>`);
                        $(`#edit${types}_name`).append(`<option value="${response.id}">${productname}</option>`);

                        // Append to table
                        let rowCount = $(`#${types}TableBody tr`).length + 1;
                        let rowHTML = `
                            <tr id="row-${response.id}">
                                <td>${rowCount}</td>
                                <td class="${types}-name">${productname}</td>
                                <td>
                                    <button type="button" class="btn btn-primarys btn-sm ${types}editBtn"
                                            data-id="${response.id}" 
                                            data-types="${types}"
                                            data-name="${productname}">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-${types}" data-id="${response.id}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                        $(`#${types}TableBody`).append(rowHTML);
                    } else {
                        alert('Something went wrong!');
                    }
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                }
            });
        } else {
            alert('Please fill all fields');
        }
    });
});
</script>
<script>
$(document).ready(function(){
    $(document).on('click', '.producteditBtn', function() {
        let id = $(this).data('id');
        let types = $(this).data('types'); 
        let nameproduct = $(this).data('name');

        $('#product_id').val(id);
        $('#selectproduct_names').val(nameproduct);
        $('#productsers').val(types);

        $('#editproductModal').modal('show');
    });

    $('#editproductForm').on('submit', function(e){
        e.preventDefault();

        let id = $('#product_id').val();
        let productname = $('#selectproduct_names').val();
        let types = $('#productsers').val();
        let token = $('input[name="_token"]').val();

        $.ajax({
            url: "{{ route('producttype.update', ':id') }}".replace(':id', id),
            type: 'POST',
            data: {
                _token: token,
                productname: productname,
                types: types
            },
            success: function(response){
                $('#row-' + id).find('.product-name').text(productname);

                $('#editproductModal').modal('hide');

                alert('Data updated successfully!');
            },
            error: function(xhr){
                alert('Error: ' + xhr.responseText);
            }
        });
    });

});
</script>
<script>
$(document).ready(function () {

    $(document).on('click', '.delete-product, .delete-service, .delete-category', function () {

        var id = $(this).data('id');
        var token = "{{ csrf_token() }}";

        var type = '';
        if ($(this).hasClass('delete-product')) {
            type = 'product';
        } else if ($(this).hasClass('delete-service')) {
            type = 'service';
        } else if ($(this).hasClass('delete-category')) {
            type = 'category';
        }

        if (confirm('Are you sure you want to delete this ' + type + ' code?')) {

            $.ajax({
                url: "{{ route('producttype.delete', ['id' => ':id']) }}".replace(':id', id),
                type: "DELETE",
                data: {
                    _token: token
                },
                success: function (response) {

                    if (response.status == "success") {
                        alert("Deleted successfully");

                        $("#row-" + id).remove();

                        $("#" + type + "_name option[value='" + id + "']").remove();

                        $("#" + type + "TableBody tr").each(function (index) {
                            $(this).find("td:first").text(index + 1);
                        });

                    } else {
                        alert(response.message);
                    }
                },
                error: function (xhr) {
                    alert(xhr.responseText);
                }
            });

        }

    });

});
</script>
<script>
    $(document).ready(function(){
        $(document).on('click', '.serviceeditBtn', function(){
            let id = $(this).data('id');
            let types = $(this).data('types'); 
            let nameservice = $(this).data('name');

            $('#service_id').val(id);
            $('#selectservice_name').val(nameservice);
            $('#productsers').val(types);

            $('#editserviceModal').modal('show');
        });

        $('#editserviceForm').on('submit', function(e){
            e.preventDefault();

            let id = $('#service_id').val();
            let productname = $('#selectservice_name').val();
            let types = $('#productsers').val();
            let token = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ route('producttype.update', ':id') }}".replace(':id', id),
                type: 'POST',
                data: {
                    _token: token,
                    productname: productname,
                    types: types
                },
                    success: function(response){
                    $('#row-' + id).find('.service-name').text(productname);

                    $('#editserviceModal').modal('hide');

                    alert('Data updated successfully!');
                },
                error: function(xhr){
                    alert('Error: ' + xhr.responseText);
                }
            });
        });

    });
</script>
<script>
    $(document).ready(function(){
    $(document).on('click', '.categoryeditBtn', function(){
        let id = $(this).data('id');
        let types = $(this).data('types'); 
        let namecategory = $(this).data('name');

        $('#category_id').val(id);
        $('#selectcategory_name').val(namecategory);
        $('#productsers').val(types);

        $('#editcategoryModal').modal('show');
    });

    // Form submission
    $(document).on('submit', '#editcategoryForm', function(e){
        e.preventDefault();

        let id = $('#category_id').val();
        let productname = $('#selectcategory_name').val();
        let types = $('#productsers').val();
        let token = $('input[name="_token"]').val();

        $.ajax({
            url: "{{ route('producttype.update', ':id') }}".replace(':id', id),
            type: 'POST',
            data: {
                _token: token,
                productname: productname,
                types: types
            },
            success: function(response){
                $('#row-' + id).find('.category-name').text(productname);
                $('#editcategoryModal').modal('hide');
                alert('Data updated successfully!');
            },
            error: function(xhr){
                alert('Error: ' + xhr.responseText);
            }
        });
    });
});

</script>
  <script type="text/javascript">
            $(document).ready(function() {

                $('#accountTable').DataTable({
                    dom: 'frtlip',

                    "columnDefs": [{
                        "searchable": true,
                        "orderable": true,
                        "targets": 0
                    }],

                    "order": [[0, 'asc']]
                });

            });
            </script>

    <script type="text/javascript">
			$(document).ready(function() {
				var table = $('#branchTable').DataTable({
					dom: 'frtlip', 
					"columnDefs": [{
						"searchable": true,
						"orderable": true,
						"targets": 0
					}],
					"order": [[0, 'asc']],
				});
			});
	</script>

    <script type="text/javascript">
			$(document).ready(function() {
				var table = $('#productTable').DataTable({
					dom: 'frtlip', 
					"columnDefs": [{
						"searchable": true,
						"orderable": true,
						"targets": 0
					}],
					"order": [[0, 'asc']],
				});
			});
	</script>
    <script type="text/javascript">
			$(document).ready(function() {
				var table = $('#serviceTable').DataTable({
					dom: 'frtlip', 
					"columnDefs": [{
						"searchable": true,
						"orderable": true,
						"targets": 0
					}],
					"order": [[0, 'asc']],
				});
			});
	</script>
    <script type="text/javascript">
			$(document).ready(function() {
				var table = $('#categoryTable').DataTable({
					dom: 'frtlip', 
					"columnDefs": [{
						"searchable": true,
						"orderable": true,
						"targets": 0
					}],
					"order": [[0, 'asc']],
				});
			});
	</script>
    
<script>
$(document).ready(function () {

    // Accordion Toggle
    $('.account-header').on('click', function () {

        let target = $(this).data('target');
        let icon   = $(this).find('.toggle-icon');

        $('#' + target).slideToggle(300);

        icon.text(icon.text() === '+' ? '-' : '+');
    });

    $('.panel-collapse').on('shown.bs.collapse', function () {

        var table = $(this).find('.datatable');

        if (!$.fn.DataTable.isDataTable(table)) {
            table.DataTable({
                order: [[0,'asc']],
                pageLength: 10,
                lengthMenu: [[10,25,50,100],[10,25,50,100]],
                destroy: true
            });
        }

    });

});
</script>

@endsection()