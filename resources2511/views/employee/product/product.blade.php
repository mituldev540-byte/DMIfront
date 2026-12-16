@extends('employee.employeelayouts.app')

@section('main-content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
@endphp
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- MAIN -->

<style type="text/css">

div.dataTables_wrapper div.dataTables_info {
    padding-top: 8px;
    margin-left: 0px;
    white-space: nowrap;
}
a i.fa.fa-eye, button i.fa.fa-eye {
    color: #1b34b1 !important;
    border: 1px solid #1b34b1 !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    transition: all 0.2s;
    border-radius: 3px;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}    
div.dataTables_wrapper div.dataTables_paginate {
    margin: 10px;
    white-space: nowrap;
    text-align: right;
    width: auto !important;
     margin-right: 0px;
}
    .dataTables_info {
        float: unset;
        margin-bottom: -32px;
        text-align: center;
    }
    .col-md-offset-3 {
        margin-left: 0%;
    }
    .modal-dialog {
        width: 700px;
        margin: 30px auto;
    }
    .col-md-offset-4 {
        margin-left: 0;
    }
    .panel-group .panel {

        margin-top: 5px !important;

    }

    .padd-t {
        padding-top: 20px;
    }

    .padd-t0 {
        padding-top: 30px;
    }

    .panel-group .panel {
        margin-top: 0;
        padding: 10px 10px;
        margin: 10px 0;
    }

    .panel {
        padding-bottom: 10px !important;
    }

    .error {
        color: red !important;
    }

    #accordion .panel .panel-heading .panel-title {

        border: 2px solid #007bff !important;

        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);

        background-color: #fff;

        background-clip: border-box;

        border: 0 solid rgba(0, 0, 0, .125);

        border-radius: 0.25rem;

    }



    /*    .modal-backdrop.in:nth-child(odd){

            opacity: 0;

            display: none

        }*/

    .dt-buttons {

        display: none;

    }



    .panel-title>a:before {

        float: right !important;

        font-family: FontAwesome;

        content: "\f068";

        padding-right: 5px;

    }



    .content-header>h1 {

        margin-top: 0px;

        font-size: 24px;

        margin-bottom: 0;

    }



    .panel-title>a.collapsed:before {

        float: right !important;

        content: "\f067";

    }



    .nav-tabs>li {

        width: 20%;

    }



    .bs-example {

        width: 100%;

        display: inline-block;

    }



    .panel-title>a {

        display: block;

        font-size: 15px;

        color: #075387;

        padding: 15px;

        text-decoration: none;

    }



    ol,

    ul {

        margin-bottom: 0px;

    }



    .panel .panel-heading .panel-title {

        padding: 0px;

    }



    .btn-primary1 {

        background-color: #e0f3ff;

        border-color: #075387;

        color: #075387;

    }



    .btn-primary {

        background-color: #52b6ef !important;

        border-color: #52b6ef !important;

    }



    .delete_cat {

        background: transparent;

    }



    .delete_cat:before {

        display: none;

    }



    .delete_product:before {

        display: none;

    }



    .skin-blue .content-header {

        border: none !important;

        padding: 5px;

    }



    .panel-title>a:before {

        padding-right: 30px;

    }



    .fa-trash {

        padding: 0px !important;

    }



    /*.state_list {

      display: none;

      

    }*/



    .country:hover .state_list {

        display: block;

    }



    /*.div-flex{display:flex;align-item:center;}*/

    .div-flex .country {

        display: flex;

        align-item: center;

        justify-content: space-between
    }



    .industry_modal {

        font-size: 20px !important;

        color: #103b68 !important;

        padding: 5px 0;

        margin: 0;

        text-align: center;

        border: 2px solid #103b68 !important;

        background: #fff2b3 !important;

    }



    .btn-action i {

        color: #3287B2 !important;

    }



    .btn-delete i {

        color: #d9534f !important;

    }



    .btn-delete {

        background: transparent;

        cursor: pointer;

    }



    .panel-default>.panel-heading+.panel-collapse>.panel-body {

        background-color: #fff;

        background-clip: border-box;

        border: 0 solid rgba(0, 0, 0, .125);

        border-radius: 0.25rem;

    }



    .industry_modal {

        padding: 0px !important;

        width: 60% !important;

        margin-left: 20% !important;

        margin-right: 20% !important;

        font-size: 18px !important;

    }



    .table>tbody>tr>th,

    .table>tfoot>tr>th,

    .table>thead>tr>th {

        line-height: 1 !important;

        padding: 5px !important;
        height: 30px !important;
        line-height: 30px !important;

    }



    .table>tbody>tr>td,

    .table>tfoot>tr>td,

    .table>thead>tr>td {

        line-height: 1.2 !important;

        padding: 3px 10px !important;

        height: 25px !important;

    }

    .state-w {
        text-align: right;
    }

    .type-w {
        text-align: right;
    }

    .type-w2 {
        text-align: right;
    }

    .mod-w {
        max-width: 700px;
        width: 100%;
    }

    .btn-w {
        width: 33%;
        margin-left: -8% !important;
        display: flex;
    }

    .prod_tabs_main {
        margin-bottom: 8px !important;
    }

    div.dataTables_wrapper div.dataTables_filter {
        margin-bottom: 3px !important;
    }

    #accordion .accordion-body {
        padding-top: 10px !important;
    }

    .prod_tabs {
        padding-top: 0px !important;
    }

    .prod_tabs {
        border-bottom: 1px solid #bbb4b4;
    }

    .sbtn {
        width: 78px;
        height: 26px;
        line-height: 20px;
        padding: 0;
        margin-right: 10px;
    }

    .cbtn {
        width: 78px;
        height: 26px;
        line-height: 20px;
        padding: 0;
        margin: 0 !important;
    }

    @media only screen and (max-width: 1280px) {
        .table-responsive table.table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }
    @media (max-width:1208px) {
    .table-responsive:has(#sampleTable3) {
            overflow-x: hidden !important;
        }

        .table-responsive:has(#sampleTable3) table {
            display: block !important;
            overflow-x: auto !important;
        }
    }
    @media only screen and (max-width: 991px) {
        .prod_obilgee_name {
            width: 100%;
            padding-right: 10px;
        }
        .table-responsive {
            padding: 10px;
        }

        .pagination>li>a,
        .pagination>li>span {
            padding: 6px 7px !important;
        }

        .dataTables_filter {
            width: 80%;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            width: 100% !important;
        }
        .prod_adds {
            float: left;
            width: 4%;
            margin: 0px 0.5% 0 0.5%;
        }
        .prod_type {
            width: 100%;
            padding-right: 10px;
        }
        .prod_tab {
            float: left;
            margin: 6px 1% !important;
        }
        .prod_state_main {
            width: 98%;
        }
        .prod_adds {
            width: 50%;
        }

        .padd-t0 {
            padding-top: 100px;
        }

        .mod-w {
            max-width: 100%;
            width: 100%;
        }

        .state-w {
            text-align: left;
        }

        .type-w {
            text-align: left;
        }

        .type-w2 {
            text-align: left;
        }

        .modal-content {
            width: 100%;
        }

        .mod-w {
            max-width: 100%;
            width: 90%;
            margin: 0 auto;
        }

        .modal-dialog {
            margin: 10px auto;
        }

        .btn-w {
            width: 80%;
            justify-content: space-around;
        }

    }

    /* ==== */


    .top-title {position: relative;margin: 10px 0;}
    .add-industry {position: absolute;top: -2px;right: 0;}
    .add-industry>a {margin-right: 0 !important;}
    #exampleModal_product .form-group .col-sm-4 {text-align: right;}
    .prod_tabs_main .prod_adds {float: right !important;}
    div.dataTables_wrapper div.dataTables_filter label {display: flex;align-items: center;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important;}
    .table-responsive table.table{display: table !important;}
    .modal-body .form-group .col-md-4 {text-align: right !important;}

    @media (max-width: 991px) {
        .modal-body .form-group .col-md-3,.modal-body .form-group .col-md-4 {text-align: left !important;}
        .text-right {
            text-align: left;
        }
    }
    @media (max-width: 768px) {

        #exampleModal22 .modal-body label {text-align: left !important;width: 100%;}
        .dataTables_filter {width: 100% !important;}
        
    }
    @media (max-width: 767px) {
            .modal .modal-dialog {
                width: 95% !important;
                margin-left: auto;
                margin-right: auto;
            }
        }
    @media (max-width: 640px) {
        .add-industry {position: unset;margin: 10px 0 0 auto !important;}
        .top-title {display: flex;flex-wrap: wrap;}
        .industry_modal {width: 90% !important;	margin: auto !important;}
    }


    @media (min-width:768px) and (max-width:991px) {
        .add-industry {position: unset;margin: 10px 0 0 auto !important;}
        .top-title {display: flex;flex-wrap: wrap;}
    }

    .panel .panel-heading{
        padding: 0px !important;
    }
    div#sampleTable_filter {
    margin-bottom: 0 !important;
}

div#productTable_info
 {
    display: none;
}

div#sampleTable_info {
    text-align: left !important;
}

#exampleModal_product .modal-dialog .modal-content {
    max-width: 900px !important;
}

#exampleModal_product .modal-dialog {
    width: 900px !important;
}

.resastra {
    position: relative;
    top:6px;
}

@media (max-width:1200px) {
    .resastra {
    position: relative;
    top:12px;
}


}


@media (max-width:1200px) {
    .asrtaerwf {
    position: relative;
    top:40px;
}
}

#listproduct .modal-body {
    padding-left: 26px;
}

#exampleModalProductUpdate .modal-dialog .modal-content {
    max-width: 900px !important;
} 

#exampleModalProductUpdate .modal-dialog {
    width: 900px !important;
}
@media (max-width:1211px) {
    .seconcate {
    padding-left: 30px !important;
}

.newobligname{
    right: 25% !important;
}

.rewwqf{
    right: -11% !important;
}

.prod_adds {
    margin-top: -31px !important;
}
.prod_addsnew{
    margin-top: -31px !important;
}
}

table#sampleTable3categroybond td {
    padding: 0 !important;
}

#sampleTable3categroy td {
    padding: 0 !important;
}

div#exampleModal22 .modal-body
 {
    padding-top: 4px !important;
}

div#exampleModal22 .btn-box {
    padding-top: 10px;
}

span.select2-selection.select2-selection--multiple {
    border: 2px solid #29abe2 !important;
    color: #000 !important;
    border-radius: 0 !important;
}

.modal-body {
    display: inline-block !important;
    width: 100%;
}
.btn-box > ul{
align-items: flex-start !important;
}

div.dataTables_wrapper div.dataTables_filter {
    float: left !important;
}
div#sampleTable_length {
    display: none;
}

div.dataTables_wrapper div.dataTables_paginate
 {
    margin: 0px !important;
    padding: 0 !important;
}
div#Health .dataTables_wrapper .dataTables_length {
    float: left;
    display: none;
}

div#bs-example h4.panel-title {
    text-align: left;
}
div#bs-example h4.panel-title a{
    font-weight: 500;
    font-size: 18px;
}
</style>



<?php
    $segments = request()->segments();
    $employeeID = Auth::user()->id;
    $userrights=DB::table('employees')->where('id',$employeeID)->first();
?>

<div class="main">

    <!-- MAIN CONTENT -->
@if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
    <section class="content-header">

        <h1> Product<span style="float:right;">View / Edit &nbsp;&nbsp;&nbsp;
        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_product" style="float: right;padding: 2px 10px;">Add Product</a></span>
        @else
        @if($userrights->emp_add_product_rights=='1')
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_product" style="float: right;padding: 2px 10px;">Add Product</a></span>
        @endif
        @endif
        </h1>
    </section>

    <div class="modal fade" id="exampleModal22new" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Type <button type="button" class=" close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button></h5>

                </div>

                <div class="modal-body" style="width:100%;">

                    <form action="{{route('add_industry.addtitletypes')}}" method="post" id="ajaximage3" enctype="multipart/form-data" id="industry_names">

                        {{ csrf_field() }}

                        <div class="form-group" style="">

                            <div class="col-md-2 text-right" style="">

                                <label for="industry_name">Name <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-9" style="">

                                <input type="text" class="form-control " id="category_namehelth" name="category_name" placeholder="Enter category Name" required>

                                <div class="nameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">

                                </div>

                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskcategory_namehelth error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group" style="">

                            <div class="col-md-2 text-right" style="margin-top:10px;">

                                <label for="product_type">Type </label>

                            </div>

                            <div class="col-md-9" style="margin-top:10px;">
                                <select class="form-control product_type" id="product_type" name="product_type" >

                                    <option value="">Select Type</option>

                                    <option value="Commercial">Commercial (Business)</option>

                                    <option value="Personal">Personal</option>

                                </select>

                            </div>

                        </div>
                        <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px;">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save" style="width: 78px; padding:0px !important; height:26px !important">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important;height:26px !important;padding:0px !important;margin-left: 0px !important;"> Cancel </a></li>
                                    </ul>
                                </div>                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>






    <div class="deleteError" style="display: none;"></div>

    <div class="modal fade" id="exampleModal_product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                   
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                    <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Insurance Product<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button></h5>
                        @else
                        @if($userrights->emp_add_product_rights=='1')
                        <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Insurance Product<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button></h5>
                        @endif
                        @endif

                </div>

                <div class="modal-body" style="width: 100%;">

                    <form action="{{ route('period.periodss') }}" method="post" name="productAdd" id="productAdd" enctype="multipart/form-data">

                        {{ csrf_field() }}

                        <!--<input type="hidden" name="_token" id="_token" value="" wfd-invisible="true">-->

                        <div class="form-group" style="margin-top:5px;">

                            <div class="col-md-4">

                                <label for="producttype">Product Type : <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="producttype" name="producttype" required>

                                    <option value="">Select Type</option>

                                    <option value="Commercial">Commercial (Business)</option>

                                    <option value="Personal">Personal</option>

                                    <option value="Life">Life</option>

                                    <option value="Health">Health</option>

                                    <option value="Annuity">Annuity</option>

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskproducttype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>



                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_div" required>

                            <div class="col-md-4">

                                <label for="industryname">Industry Name : <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="industryname" name="industryname">

                                    <option value="">Select Industry</option>

                                    @foreach ($industries_list as $prod1)

                                    <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskindustryname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group product_type" style="margin-top:5px; display:none;" id="product_type">
                            <div class="col-md-4">
                                <label for="industryname">Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="product_type2" name="product_type">
                                    <option value="">Select Type</option>
                                    <option value="aca">ACA (Health Care)</option>
                                    <option value="general">General</option>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_year">
                            <div class="col-md-4">
                                <label for="industryname">Year : </label>
                            </div>
                            <?php
                            $month = date('m');
                            ?>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="industry_year1" name="industry_year">
                                    <?php
                                    if ($month >= '11') {
                                        $current_year = date('Y') + 1;
                                    } else {
                                        $current_year = date('Y');
                                    }

                                    $start_from = date('Y');



                                    for ($i = $start_from; $i <= $current_year; $i++) {
                                        echo "<option value='" . $i . "'>" . $i . "</option>";
                                    }
                                    ?>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="product_subtype">
                            <div class="col-md-4">
                                <label for="industryname">Sub Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <?php
                                $helthcategory = DB::table('helthcategory')->get();
                                ?>
                                <select class="form-control" id="product_subtype" name="product_subtype">
                                    <option value="">Select Product</option>
                                    @foreach ($helthcategory as $helthca)
                                    <option value="{{$helthca->id}}">{{$helthca->name}}</option>
                                    @endforeach
                                </select>

                            </div>

                        </div>
                        <!--<div class="form-group" style="margin-top:5px; display:none;" id="product_language">
                                <div class="col-md-4">
                                    <label for="industryname">language :</label>
                                </div>
                                <div class="col-md-8" style="margin-top:5px;">
                                    <select class="form-control" id="product_language" name="product_language">
                                        <option value="">Select Language</option>
                                            <option value="English">English</option>
                                            <option value="Español">Español</option>
                                    </select>

                                </div>

                            </div>-->
                        <div class="form-group plannameshowold">

                            <div class="col-md-4">

                                <label for="productname">Product Name : <span class="star-required"></span></label>

                            </div>

                            @php
                            $pname =  DB::table('commercial_product')->orderby('productname','asc')->get();
                            @endphp

                            <div class="col-md-5" style="margin-top:5px;">

                                <select type="text" class="form-control" id="newopt2" name="newopt2" placeholder="Enter Product Name">
                                    <option value="">Select</option>
                                    @foreach ($pname as $name)
                                    <option value="{{ $name->productname }}" id="pert_{{$name->id}}" >{{ $name->productname }}</option>
                                    @endforeach
                                <select>


                                <div class="ProductNameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                            </div>
                                <div class="col-lg-2 col-md-2" style="margin-top: 6px;">
                                    <a href="#" data-toggle="modal" data-target="#addproduct" class="redius btn btn-primary" ><i class="fa fa-plus"></i></a>
                                    <a href="#" data-toggle="modal" data-target="#listproduct" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>      
                                </div>

                            <div class="col-lg-1 col-xs-1 purchase_estimate_date-asterisknewopt2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>
                        <div class="form-group plannameshownew" style="display:none;">

                            <div class="col-md-4">

                                <label for="productname">Product Name : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control" id="newopt3" name="newopt3" placeholder="Enter Plan Name">

                                <div class="ProductNameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                            </div>

                        </div>

                        <div class="form-group product_capacity" id="product_capacity">

                            <div class="col-md-4">

                                <label for="product_capacity">Product Capacity : <span class="star-required">&nbsp;&nbsp;</span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control" id="product_capacity" name="product_capacity" placeholder="Enter Product Capacity">

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname" class="productimages">Product Image : <span class="star-required">&nbsp;&nbsp;</span></label>

                                <label for="productname" class="plansummary" style="display: none;">Plan Summary : <span class="star-required">&nbsp;&nbsp;</span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="file" class="form-control" id="product_image" name="product_image">

                            </div>

                        </div>

                        <div class="form-group plan_brochure" id="plan_brochure" style="display:none;">

                            <div class="col-md-4">
                                <label for="productname">Plan Brochure : <span class="star-required">&nbsp;&nbsp;</span></label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <input type="file" class="form-control plan_brochure" id="plan_brochure" name="plan_brochure">
                            </div>
                        </div>
                        <div class="form-group displayinhome" style="margin-top:5px; display:none;" id="displayinhome">
                            <div class="col-md-4">
                                <label for="industryname" style="white-space: nowrap;">Display Tn Home Page : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control displayinhome" id="displayinhome1" name="displayinhome">
                                    <option value="">Select Type</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname">ATTACHMENTS : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select name="ATTACHMENTS[]" id="ATTACHMENTS"  class="form-control select2" placeholder="ATTACHMENTS" multiple>
                                   
                                    <option value="ACCOUNTS RECEIVABLE / VALUABLE PAPERS">ACCOUNTS RECEIVABLE / VALUABLE PAPERS</option>
                                    <option value="ADDITIONAL INTEREST SCHEDULE">ADDITIONAL INTEREST SCHEDULE</option>
                                    <option value="ADDITIONAL PREMISES INFORMATION SCHEDULE">ADDITIONAL PREMISES INFORMATION SCHEDULE</option>
                                    <option value="APARTMENT BUILDING SUPPLEMENT">APARTMENT BUILDING SUPPLEMENT</option>
                                    <option value="CONDO ASSN BYLAWS (for D&O Coverage only)">CONDO ASSN BYLAWS (for D&O Coverage only)</option>
                                    <option value="CONTRACTORS SUPPLEMENT">CONTRACTORS SUPPLEMENT</option>
                                    <option value="COVERAGES SCHEDULE">COVERAGES SCHEDULE</option>
                                    <option value="DEALERS SECTION">DEALERS SECTION</option>
                                    <option value="DRIVER INFORMATION SCHEDULE">DRIVER INFORMATION SCHEDULE</option>
                                    <option value="ELECTRONIC DATA PROCESSING SECTION">ELECTRONIC DATA PROCESSING SECTION</option>
                                    <option value="GLASS AND SIGN SECTION">GLASS AND SIGN SECTION</option>
                                    <option value="HOTEL / MOTEL SUPPLEMENT">HOTEL / MOTEL SUPPLEMENT</option>
                                    <option value="INSTALLATION / BUILDERS RISK SECTION">INSTALLATION / BUILDERS RISK SECTION</option>
                                    <option value="INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT">INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT</option>
                                    <option value="NTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT">INTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT</option>
                                    <option value="LOSS SUMMARY">LOSS SUMMARY</option>
                                    <option value="OPEN CARGO SECTION">OPEN CARGO SECTION</option>
                                    <option value="PREMIUM PAYMENT SUPPLEMENT">PREMIUM PAYMENT SUPPLEMENT</option>
                                    <option value="PROFESSIONAL LIABILITY SUPPLEMENT">PROFESSIONAL LIABILITY SUPPLEMENT</option>
                                    <option value="RESTAURANT / TAVERN SUPPLEMENT">RESTAURANT / TAVERN SUPPLEMENT</option>
                                    <option value="STATEMENT / SCHEDULE OF VALUES">STATEMENT / SCHEDULE OF VALUES</option>
                                    <option value="STATE SUPPLEMENT (If applicable)">STATE SUPPLEMENT (If applicable)</option>
                                    <option value="VACANT BUILDING SUPPLEMENT">VACANT BUILDING SUPPLEMENT</option>
                                    <option value="VEHICLE SCHEDULE">VEHICLE SCHEDULE</option>
                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname">Country : <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select name="country" id="countries_states1" data-country="" class="form-control" placeholder="State" required>

                                    <option value="">-- Select --</option>

                                    @foreach (App\Models\Country::get() as $con)

                                    <option value="{{ $con->code }}">{{ ucwords($con->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskcountries_states1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname">Select State : <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-8" style="margin-top:5px;" id="checkallbox">

                                <label for="productname"></label>

                                <input type="checkbox" value="" name="check_all" id="check_all">

                                <lable>check all</lable>

                            </div>

                        </div>

                        <div class="form-group">

                            <!--<div class="col-sm-12">-->

                            <div class="country_namelist"></div>

                            <!--</div>-->

                        </div>

                        <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px;">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save" id="addopt21" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;margin-left: 0px !important;"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>



    <div class="modal fade" id="exampleModalProductUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document"style="max-width: 900px;">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title" id="exampleModalLabel" style="">Edit Insurance Product </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                </div>
                                     
                <div class="modal-body" style="width: 100%;padding-top: 7px;">

                    <form action="{{ route('product.commercial-edits') }}" name="productEdit" method="post" id="productEdit" enctype="multipart/form-data">

                        {{ csrf_field() }}

                        <input type="hidden" name="product_id" id="product_id" value="">

                        <input type="hidden" name="industryid" id="industryid" value="">

                        <input type="hidden" name="productIndustryName" id="productIndustryName" value="">

                        <div class="form-group" style="margin-top:5px;">

                            <div class="col-md-4">

                                <label for="producttype">Product Type: <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-7" style="">

                                <select class="form-control producttypeedit" id="producttype_edit" name="producttype_edit" disabled>

                                    <option value="">Select Type</option>

                                    <option value="Personal">Personal</option>

                                    <option value="Commercial">Commercial (Business)</option>

                                    <option value="Life">Life</option>

                                    <option value="Health">Health</option>

                                </select>

                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group" style="margin-top:5px; display:none;" id="product_typeedit">
                            <div class="col-md-4">
                                <label for="industryname">Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="product_type2edit" name="product_type2edit">
                                    <option value="">Select Type</option>
                                    <option value="aca">ACA (Health Care)</option>
                                    <option value="general">general</option>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_yearedit">
                            <div class="col-md-4">
                                <label for="industryname">Year : </label>
                            </div>
                            <?php
                            $month = date('m');
                            ?>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="industry_year1edit" name="industry_year1edit">
                                    <?php
                                    if ($month >= '11') {
                                        $current_year = date('Y') + 1;
                                    } else {
                                        $current_year = date('Y');
                                    }

                                    $start_from = date('Y');



                                    for ($i = $start_from; $i <= $current_year; $i++) {
                                        echo "<option value='" . $i . "'>" . $i . "</option>";
                                    }
                                    ?>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="product_subtypeedit">
                            <div class="col-md-4">
                                <label for="industryname">Sub Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <?php
                                $helthcategory = DB::table('helthcategory')->get();
                                ?>
                                <select class="form-control" id="product_subtypeeditnew" name="product_subtypeedit">
                                    <option value="">Select Product</option>
                                    @foreach ($helthcategory as $helthca)
                                    <option value="{{$helthca->id}}">{{$helthca->name}}</option>
                                    @endforeach
                                </select>

                            </div>

                        </div>

                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_div">

                            <div class="col-md-4">

                                <label for="industry_name">Industry Name : <span class="star-required">*</span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="industryname_edit" name="industryname_edit" >

                                    <option value="">Select Industry</option>

                                    @foreach ($industries_list as $prod1)

                                    <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                        </div>



                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname" class="productnameedit">Product Name :</label>

                                <label for="productname" class="plannameedit" style="display: none;">Plan Name </label>

                            </div>
                            @php
                            $pname =  DB::table('commercial_product')->orderby('productname','asc')->get();
                            @endphp

                            <div class="col-md-5" style="margin-top:5px;">

                                <select type="text" class="form-control" id="productname_edit" name="productname_edit" placeholder="Enter Product Name">
                                <option value="">Select</option>
                                @foreach ($pname as $name)
                                <option value="{{ $name->productname }}" id="editpert_{{$name->id}}" >{{ $name->productname }}</option>
                                @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2" style="margin-top: 6px;">
                                <a href="#" data-toggle="modal" data-target="#addproduct" class="redius btn btn-primary" ><i class="fa fa-plus"></i></a>
                                <a href="#" data-toggle="modal" data-target="#listproduct" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>      
                            </div>

                        </div>

                        <div class="form-group productCapacity">

                            <div class="col-md-4">

                                <label for="product_capacity_edit">Product Capacity :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control" id="product_capacity_edit" name="product_capacity_edit" placeholder="Enter Product Capacity">

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname" class="productimages">Product Image :</label>

                                <label for="productname" class="PlanSummaryedit">Plan Summary :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="file" class="form-control" id="product_image" name="product_image">

                                <input type="hidden" class="form-control" id="old_product_image" name="old_product_image">

                                <a id="hrefProductImage" href="" target="_blank">

                                    <img id="displayProductImage" src="" style="width:30px; margin-top:5px;">

                                </a>

                            </div>

                        </div>

                        <div class="form-group" id="plan_brochureedit" style="display:none;">

                            <div class="col-md-4">
                                <label for="productname">Plan Brochure : <span class="star-required">&nbsp;&nbsp;</span></label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">


                                <input type="file" class="form-control" id="plan_brochurenewedit" name="plan_brochure">
                                <input type="hidden" class="form-control" id="old_plsbro_image" name="old_plsbro_image">
                                <a id="hrefProductImagebrochedit" href="" target="_blank">

                                    <img id="displayProductImagebrochureedit" src="" style="width:30px; margin-top: 5px;">

                                </a>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="displayinhomeedit">
                            <div class="col-md-4">
                                <label for="industryname"  style="white-space: nowrap;">Display Tn Home Page : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="displayinhome1editnew" name="displayinhome">
                                    <option value="">Select Type</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>

                            </div>

                        </div>
                         <div class="form-group">
                            <div class="col-md-4">
                                <label for="productname">ATTACHMENTS : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select name="ATTACHMENTS_edit[]" id="Edit_ATTACHMENTS"  class="form-control select2" placeholder="ATTACHMENTS" multiple>                               
                                    <option value="ACCOUNTS RECEIVABLE / VALUABLE PAPERS">ACCOUNTS RECEIVABLE / VALUABLE PAPERS</option>
                                    <option value="ADDITIONAL INTEREST SCHEDULE">ADDITIONAL INTEREST SCHEDULE</option>
                                    <option value="ADDITIONAL PREMISES INFORMATION SCHEDULE">ADDITIONAL PREMISES INFORMATION SCHEDULE</option>
                                    <option value="APARTMENT BUILDING SUPPLEMENT">APARTMENT BUILDING SUPPLEMENT</option>
                                    <option value="CONDO ASSN BYLAWS (for D&O Coverage only)">CONDO ASSN BYLAWS (for D&O Coverage only)</option>
                                    <option value="CONTRACTORS SUPPLEMENT">CONTRACTORS SUPPLEMENT</option>
                                    <option value="COVERAGES SCHEDULE">COVERAGES SCHEDULE</option>
                                    <option value="DEALERS SECTION">DEALERS SECTION</option>
                                    <option value="DRIVER INFORMATION SCHEDULE">DRIVER INFORMATION SCHEDULE</option>
                                    <option value="ELECTRONIC DATA PROCESSING SECTION">ELECTRONIC DATA PROCESSING SECTION</option>
                                    <option value="GLASS AND SIGN SECTION">GLASS AND SIGN SECTION</option>
                                    <option value="HOTEL / MOTEL SUPPLEMENT">HOTEL / MOTEL SUPPLEMENT</option>
                                    <option value="INSTALLATION / BUILDERS RISK SECTION">INSTALLATION / BUILDERS RISK SECTION</option>
                                    <option value="INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT">INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT</option>
                                    <option value="NTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT">INTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT</option>
                                    <option value="LOSS SUMMARY">LOSS SUMMARY</option>
                                    <option value="OPEN CARGO SECTION">OPEN CARGO SECTION</option>
                                    <option value="PREMIUM PAYMENT SUPPLEMENT">PREMIUM PAYMENT SUPPLEMENT</option>
                                    <option value="PROFESSIONAL LIABILITY SUPPLEMENT">PROFESSIONAL LIABILITY SUPPLEMENT</option>
                                    <option value="RESTAURANT / TAVERN SUPPLEMENT">RESTAURANT / TAVERN SUPPLEMENT</option>
                                    <option value="STATEMENT / SCHEDULE OF VALUES">STATEMENT / SCHEDULE OF VALUES</option>
                                    <option value="STATE SUPPLEMENT (If applicable)">STATE SUPPLEMENT (If applicable)</option>
                                    <option value="VACANT BUILDING SUPPLEMENT">VACANT BUILDING SUPPLEMENT</option>
                                    <option value="VEHICLE SCHEDULE">VEHICLE SCHEDULE</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname">Country :<span class="star-required"></span></label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select name="country_edit" id="country_edit" data-country="" class="form-control" placeholder="Country" required>

                                    <option value="">Country</option>

                                    @foreach (App\Models\Country::get() as $con)

                                    <option value="{{ $con->code }}">{{ ucwords($con->name) }}</option>

                                    @endforeach

                                </select>

                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group">

                            <div class="col-md-4">

                                <label for="productname">Select State :<span class="star-required"></span></label>

                            </div>

                            <div class="col-sm-7 checkallboxEdit" style="margin-top:5px;" id="checkallboxEdit">

                                <label for="productname"></label>

                                <input type="checkbox" style="position: relative;top: 2px;" value="" name="checkAll" id="checkAll" class="checkAll">

                                <lable>check all</lable>

                                <p id="viewstate"></p>
                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group">

                            <div class="country_namelist_edit"></div>

                        </div>

                        <div class="modal-footer" style="border: none;">
                            <div class="col-xs-12">
                                <div class="btn-box"style="margin-top: 15px;">
                                    <ul>
                                        <li><button type="submit" class="btn_new_save updateProduct" id="updateProduct">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px;">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save updateProduct" id="updateProduct" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel </a></li>
                                    </ul>
                                </div>                               

                            </div>

                        </div> -->

                    </form>

                </div>

            </div>

        </div>

    </div>

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">

                @if (session()->has('success'))

                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                @endif

                @if (session()->has('error'))

                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif

                <div class="panel-body">

                    <div class="bs-example" id="bs-example">

                        <ul class="nav nav-tabs" id="apptabs">

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                if ($producttype_val12 == 'Commercial' ||  $producttype_val12 == '') { ?>active <?php }
                                } else { ?> active <?php } ?>">

                                <a href="#Commercial" data-id="2" class="nav-link" data-toggle="tab">Commercial</a>

                            </li>

                            <li class="nav-item  <?php if (isset($producttype_val12)) {
                                                        if ($producttype_val12 == 'Personal') { ?>active <?php }
                                             } ?>">

                                <a href="#Personal" data-id="1" class="nav-link" data-toggle="tab">Personal</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                if ($producttype_val12 == 'Life') { ?>active <?php }
                                  } ?>">

                                <a href="#Life" data-id="3" class="nav-link" data-toggle="tab">Life</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                if ($producttype_val12 == 'Health') { ?>active <?php }
                                     } ?>">

                                <a href="#Health" data-id="4" class="nav-link" data-toggle="tab">Health</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                if ($producttype_val12 == 'Annuity') { ?>active <?php }
                                    } ?>">

                                <a href="#Annuity" data-id="4" class="nav-link" data-toggle="tab">Annuity</a>

                            </li>

                        </ul>

                        <div class="tab-content">

                            <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Commercial' ||  $producttype_val12=='') active in @endif @endif" id="Commercial">
                                <div class="top-title">
                                    <div class="panel panel-default industry_modal">Industry List </div>
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                    <a href="" class="btn btn-primary exampleModal_industry add-industry" data-toggle="modal" data-target_id="request_id" style="margin-right: 0 !important;">Add Industry</a>
                                    @else
                                    @if($userrights->emp_add_product_rights=='1')
                                    <a href="" class="btn btn-primary exampleModal_industry add-industry" data-toggle="modal" data-target_id="request_id" style="margin-right: 0 !important;">Add Industry</a>
                                    @endif
                                    @endif
                                </div>

                                

                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="headingOne">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                                                <i class=""></i>

                                                Bond

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">

                                        <div class="panel-body accordion-body">

                                            <form role="form" method="post" class="" id="ProductAddForm" action="{{ route('empproduct.store') }}">

                                                {{ csrf_field() }}

                                                <div class="prod_tabs_main">

                                                    <div class="prod_tabs">

                                                        <div class="prod_tab prod_state_main">

                                                            <label>State</label>

                                                            <select id="states" name="state" class="form-control" placeholder="State" onChange="statlist()">

                                                                <option value="AK">AK</option>

                                                                <option value="AS">AS</option>

                                                                <option value="AZ">AZ</option>

                                                                <option value="AR">AR</option>

                                                                <option value="CA">CA</option>

                                                                <option value="CO">CO</option>

                                                                <option value="CT">CT</option>

                                                                <option value="DE">DE</option>

                                                                <option value="DC">DC</option>

                                                                <option value="FM">FM</option>

                                                                <option value="FL">FL</option>

                                                                <option value="GA" selected>GA</option>

                                                                <option value="GU">GU</option>

                                                                <option value="HI">HI</option>

                                                                <option value="ID">ID</option>

                                                                <option value="IL">IL</option>

                                                                <option value="IN">IN</option>

                                                                <option value="IA">IA</option>

                                                                <option value="KS">KS</option>

                                                                <option value="KY">KY</option>

                                                                <option value="LA">LA</option>

                                                                <option value="ME">ME</option>

                                                                <option value="MH">MH</option>

                                                                <option value="MD">MD</option>

                                                                <option value="MA">MA</option>

                                                                <option value="MI">MI</option>

                                                                <option value="MN">MN</option>

                                                                <option value="MS">MS</option>

                                                                <option value="MO">MO</option>

                                                                <option value="MT">MT</option>

                                                                <option value="NE">NE</option>

                                                                <option value="NV">NV</option>

                                                                <option value="NH">NH</option>

                                                                <option value="NJ">NJ</option>

                                                                <option value="NM">NM</option>

                                                                <option value="NY">NY</option>

                                                                <option value="NC">NC</option>

                                                                <option value="ND">ND</option>

                                                                <option value="MP">MP</option>

                                                                <option value="OH">OH</option>

                                                                <option value="OK">OK</option>

                                                                <option value="OR">OR</option>

                                                                <option value="PW">PW</option>

                                                                <option value="PA">PA</option>

                                                                <option value="PR">PR</option>

                                                                <option value="RI">RI</option>

                                                                <option value="SC">SC</option>

                                                                <option value="SD">SD</option>

                                                                <option value="TN">TN</option>

                                                                <option value="TX">TX</option>

                                                                <option value="UT">UT</option>

                                                                <option value="VT">VT</option>

                                                                <option value="VI">VI</option>

                                                                <option value="VA">VA</option>

                                                                <option value="WA">WA</option>

                                                                <option value="WV">WV</option>

                                                                <option value="WI">WI</option>

                                                                <option value="WY">WY</option>

                                                            </select>

                                                            @if ($errors->has('state'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('state') }}</strong>

                                                            </span>

                                                            @endif

                                                        </div>

                                                        <div class="prod_tab prod_type {{ $errors->has('type_of_bond') ? ' has-error' : '' }}" id="div2">

                                                            <label>Type of Bond Category</label>

                                                            <?php

                                                            $typesofbonds = DB::table('typeofbonds')->get();

                                                            ?>
                                                        <div class="row">
                                                            <div class="col-md-11">
                                                                <select id="type_of_bond" name="type_of_bond" class="form-control" placeholder="Type of Bond">

                                                                    <option value="">Select</option>

                                                                    <?php

                                                                        if (!empty($typesofbonds))

                                                                            foreach ($typesofbonds as $key) {

                                                                        ?>

                                                                            <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                        <?php



                                                                            }

                                                                        ?>

                                                                </select>
                                                            </div>

                                                            <div class="col-lg-1 purchase_estimate_date-asterisktype_of_bond error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                                                <input type="hidden" name="bond_category" value="commercial">

                                                                @if ($errors->has('type_of_bond'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>
                                                        </div>

                                                        <div class="col-lg-2 col-md-2 padd-t0">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbond" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                                                            <a href="" data-toggle="modal" data-target="#typeofbondsModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>

                                                        <div class="prod_tab prod_obilgee_name {{ $errors->has('obilgee_name') ? ' has-error' : '' }}" id="div5">

                                                            <label>Type of Bond</label>

                                                            <?php
                                                            $obilgee_name = DB::table('product_bond')->where('bond_category', 'commercial')->get();
                                                            $subcategory = [];
                                                            foreach ($obilgee_name as $key2 => $obilgee_value) {

                                                                $subcategory[] = $obilgee_value->obilgee_name;
                                                            }

                                                            $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-11">
                                                                    <select id="obilgee_name" name="obilgee_name" class="form-control" placeholder="Obilgee Name">

                                                                        <option value="">Select</option>

                                                                        <?php

                                                                        if (!empty($typeofbonds_names))

                                                                            foreach ($typeofbonds_names as $key) {
                                                                                if (in_array($key->name, $subcategory)) {
                                                                                } else {
                                                                        ?>
                                                                                <option value="{{ $key->name }}">{{ $key->name }}</option>
                                                                        <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </div>

                                                                <div class="col-lg-1 purchase_estimate_date-asteriskobilgee_name error" style="color:red;padding: 0px; position: absolute;top: 265px;right: 20%;"> <i class="fa fa-asterisk "></i> </div>

                                                                @if ($errors->has('obilgee_name'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('obilgee_name') }}</strong>

                                                                </span>

                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 padd-t0">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbondname" class="redius btn btn-primary"style="margin-right: 10px;"><i class="fa fa-plus"></i></a>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsnameModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>



                                                        <div class="prod_adds" style="margin-top: 29px;">
                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @else
                                                            @if($userrights->emp_add_product_rights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @endif
                                                        @endif
                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered personaltable" id="sampleTable3s2">

                                                        <thead>

                                                            <tr>
                                                                <th style="width:1px !important;min-width: 70px;">No</th>
                                                                <th style="width:1px !important;min-width: 80px;">State</th>

                                                                <th style="min-width: 228px;">Type of Bond Category</th>

                                                                <th style="min-width: 300px;">Type of Bond</th>

                                                                <!--<th>Telephone</th>-->

                                                                <!--<th>Commission Rate</th>-->

                                                                <th style="min-width: 100px;">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            $inbod = DB::table('insurance_bond')->get();
                                                            $bonddat = [];
                                                            foreach ($inbod as $key => $value) {
                                                                $bonddat[] = $value->product_bond_id;
                                                            }

                                                            $i = 1;
                                                            ?>
                                                            @foreach ($bond_commercial as $prod)

                                                            <tr>
                                                                <td>{{$i}}</td>
                                                                <td>{{$prod->state}}</td>

                                                                <td>{{$prod->type_of_bond}}</td>

                                                                <td>{{$prod->obilgee_name}}</td>

                                                                <!--<td>{{ $prod->telephone }}</td>-->

                                                                <!--<td>{{ $prod->commission_rate }} %</td>-->

                                                                <td style="text-align:center">
                                                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @endif
                                                                    @endif

                                                                    <?php
                                                                    if (in_array($prod->id, $bonddat)) {
                                                                    } else {
                                                                    ?>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{ $prod->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $prod->id) }}"><i class="fa fa-trash"></i></a>

                                                                        <form action="{{ route('empproduct.destroy', $prod->id) }}" method="post" style="display:none" id="delete-id-{{ $prod->id }}">

                                                                            {{ csrf_field() }} {{ method_field('DELETE') }}

                                                                        </form>
                                                                    <?php } ?>
                                                                </td>

                                                            </tr>
                                                            <?php
                                                            $i++;
                                                            ?>
                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                            <!--                        <div class="form-tab-button">

                                                <div class="col-md-7 col-md-push-4">

                                                <div class="row">

                                                <div class="col-md-3">

                                                <button type="button" class="btn_new_save">Save</button>

                                                </div>

                                                <div class="col-md-3">

                                                <button type="button" class="btn_new_cancel">Cancel</button>

                                                </div>

                                                </div>

                                                </div>

                                                </div>-->

                                        </div>

                                    </div>

                                </div>


                                    @foreach ($industries_list as $pro)
                                    @if($pro->name != "Bond")

                                    <?php
                                    $productCount = DB::table('products')

                                        ->where('products.industry_id', $pro->id)

                                        ->get();

                                    $insuranceProductIndustry = DB::table('insurance_product')

                                        ->where('industry_id', $pro->id)

                                        ->get();

                                    ?>

                                    <div class="panel panel-default">

                                        <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                            <h4 class="panel-title">

                                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                    {{ ucwords($pro->name) }}

                                                </a>

                                                @if ($insuranceProductIndustry->count() == 0)

                                                <span>

                                                    <a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                                </span>
                                                @else
                                                 <a class="btn btn-primary1 btn-block " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>
                                                @endif

                                            </h4>

                                        </div>

                                        <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                            <div class="panel-body">



                                                <!--<ul id="ul" style="list-style-type: none;">-->

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered dataTable no-footer personaltable" id="commercialtable-{{ $pro->id }}">

                                                            <thead>

                                                                <tr role="row">

                                                                    <th> Product Full Name</th>

                                                                    <th> Product Short Name</th>

                                                                    <th style="width:25%;">Country</th>

                                                                    <th style="width:8%;">State</th>

                                                                    <th style="width:13%;" class="noExport">Action

                                                                    </th>

                                                                </tr>

                                                            </thead>

                                                            <tbody>

                                                                @foreach ($product1 as $key => $cate)

                                                                @if ($cate->industry_id == $pro->id)

                                                                <?php

                                                                $shortname = DB::table('commercial_product')->where('productname', '=', $cate->productname)->first(); 
                                                                $state_list = DB::table('product_state_master')

                                                                    ->where('product_id', $cate->id)

                                                                    ->get();

                                                                    /* dd($state_list);
                                                                    exit(); */

                                                                $insuranceProduct = DB::table('insurance_product')

                                                                    ->where('product_id', $cate->id)

                                                                    ->get();

                                                                ?>

                                                                <!--<li class="div-flex" style="padding-top:10px !important;">-->



                                                                <tr class="odd">

                                                                    <td>{{ ucwords($cate->productname) }}</td>

                                                                    <td>{{ ucwords($shortname->product_shortname ?? '') }}</td>

                                                                    <td style="text-align:center;">

                                                                        {{ ucwords($cate->country) }}
                                                                    </td>

                                                                    <td style="text-align:center;">

                                                                        <a class="btn-action" data-toggle="popover" title="State" data-placement="top" data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach" style="cursor: pointer;"><i class="fa fa-eye"></i></a>

                                                                    </td>

                                                                    <td style="display: flex; justify-content: center; margin-bottom: 10px;">
                                                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                  <!--                                       <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a> -->
                                                                        <a class="btn-action exampleModalProduct" style="" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}" data-state="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-edit" style="margin: 0;"></i>

                                                                        </a>
                                                                        @else
                                                                        @if($userrights->emp_edit_product_rights=='1')
                                                                        <!-- <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a> -->
                                                                        <a class="btn-action exampleModalProduct" style="" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}" data-state="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-edit" style="margin: 0;"></i>

                                                                        </a>
                                                                        @endif
                                                                        @endif

                                                                        @if ($insuranceProduct->count() == 0)

                                                                        <a class="btn-action btn-delete delete_product" id="{{$cate->id}}" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                        @else
                                                                        <a class="btn-action btn-delete " href="#" data-toggle="modal" data-target="#UserrightsModaldelete"style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                        @endif

                                                                    </td>

                                                                </tr>

                                                                <div style="display:none;">

                                                                    <b>Product Name:</b>

                                                                    {{ ucwords($cate->productname) }}<br>

                                                                    <b>Country:

                                                                    </b>{{ ucwords($cate->country) }}<br>

                                                                    <div>

                                                                        <b>State: </b>

                                                                        @foreach ($state_list as $key => $slist)

                                                                        <span>

                                                                            {{ $slist->state_code }}

                                                                            @if (++$key != count($state_list))

                                                                            ,

                                                                            @endif

                                                                        </span>

                                                                        @endforeach

                                                                    </div>

                                                                    <div class="col-md-1">
                                                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                        <!-- <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a> -->
                                                                        <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a>
                                                                        @else
                                                                        @if($userrights->emp_edit_product_rights=='1')
                                                                        <!-- <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a> -->
                                                                        <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a>

                                                                        @endif
                                                                        @endif

                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this subcategory')) {event.preventDefault();document.getElementById('delete-id-{{ $pro->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $pro->id) }}"><i class="fa fa-trash"></i></a>

                                                                    </div>

                                                                </div>

                                                    </div>



                                                    <!--                                                <div class="col-md-12 col-sm-12 col-xs-12">

                                                    <form>

                                                        <div class="stateEditList" id="stateEditList{{ $key }}" style="width:100%;display:none;">

                                                            

                                                        <div class="col-md-2">

                                                                    <a class="btn-action btn-info"><i class="fa fa-edit" ></i></a>

                                                                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this subcategory')) {event.preventDefault();document.getElementById('delete-id-{{ $pro->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $pro->id) }}"><i class="fa fa-trash" ></i></a>

                                                                </div>

                                                        </div>

                                                    </form>-->

                                                    <!--</div>-->

                                                    <!--</li>-->

                                                    @endif

                                                    @endforeach

                                                    </tbody>

                                                    </table>

                                                </div>
                                                <!--</ul>-->

                                                <!--<a class="btn btn-primary1 btn-block add_new_emp" data-request_id="{{ $pro->id }}">Add Subcategory</a> -->

                                                <!--<button type="button" class="btn btn-primary1 btn-block add_new_emp" data-request_id="{{ $pro->id }}">Add Subcategory</button>-->

                                                <!--<a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}">Delete Product</a> -->

                                            </div>

                                        </div>

                                    </div>

                                </div><!-- panel-group -->
                                @endif
                                @endforeach

                                <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button style="position: absolute;right: 6px;" type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-group">

                                                        <label for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control" id="newopt5" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="" name="newopt6" placeholder="Enter Subcategory Name">

                                                    </div>

                                                    <button type="button" class="btn btn-primary1" id="addopt43">Add4</button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="modal fade" id="exampleModal22" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Industry </h5>
                                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body" style="width:100%;">

                                        <form action="{{route('add_industry.addtitles')}}" method="post" id="ajaximage3" enctype="multipart/form-data" id="industry_names">

                                            {{ csrf_field() }}

                                            <div class="form-group" style="margin-top:5px;">

                                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                                    <label for="industry_name">Industry Name <span class="star-required"></span></label>

                                                </div>

                                                <div class="col-md-7" style="margin-top:5px;">

                                                    <input type="text" class="form-control " id="industry_name" name="industry_name" placeholder="Enter Industry Name" required>

                                                    <div class="nameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">

                                                    </div>
                                                    

                                                </div>
                                                <div class="col-lg-1 purchase_estimate_date-asteriskindustry_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>

                                            <div class="form-group" style="margin-top:5px;">

                                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                                    <label for="productname">Industry Icon</label>

                                                </div>

                                                <div class="col-md-7" style="margin-top:5px;">

                                                    <input type="file" class="form-control" id="industry_icon" name="industry_icon" placeholder="Icon">

                                                </div>

                                            </div>

                                            <div class="form-group">

                                                <div class="col-md-12 col-md-offset-4" style="margin-top: 5px;">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><button type="submit" class="btn primary1 btn_new_save" style="width: 78px; padding:0px !important; height:26px !important">Save</button></li>
                                                            <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important;margin-left:0 !important;"> Cancel </a></li>
                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Personal') active in @endif @endif" id="Personal">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">




                                <div class="panel panel-default industry_modal">Insurance Product List

                                </div>

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="headingOne">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">

                                                <i class=""></i>

                                                Bond

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapseOne1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">

                                        <div class="panel-body accordion-body">

                                            <form role="form" method="post" class="" id="ProductAddForm1" action="{{ route('empproduct.store') }}">

                                                {{ csrf_field() }}

                                                <div class="prod_tabs_main">

                                                    <div class="prod_tabs" style="display: flex;align-items: center;">

                                                        <div class="prod_tab prod_state_main">

                                                            <label>State</label>

                                                            <select id="states" name="state" class="form-control" placeholder="State" onChange="statlist()">

                                                                <option value="AK">AK</option>

                                                                <option value="AS">AS</option>

                                                                <option value="AZ">AZ</option>

                                                                <option value="AR">AR</option>

                                                                <option value="CA">CA</option>

                                                                <option value="CO">CO</option>

                                                                <option value="CT">CT</option>

                                                                <option value="DE">DE</option>

                                                                <option value="DC">DC</option>

                                                                <option value="FM">FM</option>

                                                                <option value="FL">FL</option>

                                                                <option value="GA" selected>GA</option>

                                                                <option value="GU">GU</option>

                                                                <option value="HI">HI</option>

                                                                <option value="ID">ID</option>

                                                                <option value="IL">IL</option>

                                                                <option value="IN">IN</option>

                                                                <option value="IA">IA</option>

                                                                <option value="KS">KS</option>

                                                                <option value="KY">KY</option>

                                                                <option value="LA">LA</option>

                                                                <option value="ME">ME</option>

                                                                <option value="MH">MH</option>

                                                                <option value="MD">MD</option>

                                                                <option value="MA">MA</option>

                                                                <option value="MI">MI</option>

                                                                <option value="MN">MN</option>

                                                                <option value="MS">MS</option>

                                                                <option value="MO">MO</option>

                                                                <option value="MT">MT</option>

                                                                <option value="NE">NE</option>

                                                                <option value="NV">NV</option>

                                                                <option value="NH">NH</option>

                                                                <option value="NJ">NJ</option>

                                                                <option value="NM">NM</option>

                                                                <option value="NY">NY</option>

                                                                <option value="NC">NC</option>

                                                                <option value="ND">ND</option>

                                                                <option value="MP">MP</option>

                                                                <option value="OH">OH</option>

                                                                <option value="OK">OK</option>

                                                                <option value="OR">OR</option>

                                                                <option value="PW">PW</option>

                                                                <option value="PA">PA</option>

                                                                <option value="PR">PR</option>

                                                                <option value="RI">RI</option>

                                                                <option value="SC">SC</option>

                                                                <option value="SD">SD</option>

                                                                <option value="TN">TN</option>

                                                                <option value="TX">TX</option>

                                                                <option value="UT">UT</option>

                                                                <option value="VT">VT</option>

                                                                <option value="VI">VI</option>

                                                                <option value="VA">VA</option>

                                                                <option value="WA">WA</option>

                                                                <option value="WV">WV</option>

                                                                <option value="WI">WI</option>

                                                                <option value="WY">WY</option>

                                                            </select>

                                                            @if ($errors->has('state'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('state') }}</strong>

                                                            </span>

                                                            @endif

                                                        </div>

                                                        <div class="col-prod_tab prod_type md-3 {{ $errors->has('type_of_bond') ? ' has-error' : '' }}" id="div2" style="position: relative;">

                                                            <label>Type of Bond Category</label>

                                                            <?php

                                                            $typesofbonds = DB::table('typeofbonds')->get();

                                                            ?>

                                                            <select id="type_of_bond1" name="type_of_bond" class="form-control" placeholder="Type of Category">

                                                                <option value="">Select</option>

                                                                <?php

                                                                if (!empty($typesofbonds))

                                                                    foreach ($typesofbonds as $key) {

                                                                ?>

                                                                    <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                <?php



                                                                    }

                                                                ?>

                                                            </select>

                                                            <div class="col-lg-1 purchase_estimate_date-asterisktype_of_bond1 error" style="color:red;padding: 0px;position: absolute;top: 24px;right: -11%;"> <i class="fa fa-asterisk "></i> </div>


                                                            <input type="hidden" name="bond_category" value="personal">



                                                            @if ($errors->has('type_of_bond'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                            </span>

                                                            @endif





                                                        </div>

                                                        <div class="col-md-2" style="padding-top: 29px;padding-left: 27px;">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbond" class="redius btn btn-primary"><i class="fa fa-plus"></i></a>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>

                                                        <script>
                                                            $(document).ready(function() {

                                                                // Obtain hash value from the url

                                                                var hash = window.location.hash;

                                                                //  console.log(hash);

                                                                // Try to find a nav-tabs with the hash

                                                                var hashNavLink = $('.nav-tabs[href="' + hash + '"]');

                                                                if (hash.split('#')[1] == 'Commercial') {

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Commercial').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Personal') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Personal').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Life') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Life').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Health') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Health').addClass('active in');

                                                                }



                                                                // If there is no link with the hash, take default link

                                                                if (hashNavLink.length === 0) {

                                                                    hashNavLink = $('.nav-tabs[href="#Commercial"]');

                                                                }



                                                                hashNavLink.addClass('active in');

                                                            });

                                                            $('.stateEdit').click(function() {

                                                                var dataId = $(this).data('id');

                                                                $('#stateEditList' + dataId).show();

                                                                //        $('#stateEdit'+dataId).hide();

                                                            });

                                                            $.ajaxSetup({

                                                                headers: {

                                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                                                }

                                                            });



                                                            $('#addopt').click(function() { //alert();

                                                                var typeofbond = $('#typeofbond').val();

                                                                if (typeofbond == '') {

                                                                    alert('Please enter something!');

                                                                    return;

                                                                }

                                                                //check if the option value is already in the select box

                                                                $('#type_of_bond option').each(function(index) {

                                                                    if ($(this).val() == typeofbond) {

                                                                        alert('Duplicate option, Please enter new!');

                                                                        $('#typeofbond').val('');

                                                                    }

                                                                })

                                                                $.ajax({

                                                                    type: "post",

                                                                    url: "{!! route('typeofbonds.bonds') !!}",

                                                                    dataType: "json",

                                                                    data: 'typeofbond=' + typeofbond,

                                                                    success: function(data) {

                                                                        alert('Successfully Add');

                                                                        $('#type_of_bond').append('<option value=' + typeofbond + '>' + typeofbond +

                                                                            '</option>');

                                                                        $("#div").load(" #div > *");

                                                                        $("#typeofbond").val('');

                                                                    },

                                                                });

                                                                $('#Addtypeofbond').modal('hide');

                                                                //window.location.reload(true);

                                                            });



                                                            $.ajaxSetup({

                                                                headers: {

                                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                                                }

                                                            });
                                                        </script>

                                                        <div class="prod_tab prod_obilgee_name  {{ $errors->has('obilgee_name') ? ' has-error' : '' }}" id="div5">

                                                            <label>Type of Bond</label>

                                                            <?php
                                                            $obilgee_name = DB::table('product_bond')->where('bond_category', 'personal')->get();
                                                            $subcategory = [];
                                                            foreach ($obilgee_name as $key2 => $obilgee_value) {

                                                                $subcategory[] = $obilgee_value->obilgee_name;
                                                            }
                                                            $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                                            ?>

                                                            <select id="obilgee_name1" name="obilgee_name" class="form-control" placeholder="Obilgee Name">

                                                                <option value="">Select</option>

                                                                <?php

                                                                if (!empty($typeofbonds_names))

                                                                    foreach ($typeofbonds_names as $key) {
                                                                        if (in_array($key->name, $subcategory)) {
                                                                        } else {

                                                                ?>

                                                                        <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                <?php
                                                                        }
                                                                    }

                                                                ?>

                                                            </select>

                                                            <div class="col-lg-1 purchase_estimate_date-asteriskobilgee_name1 error newobligname" style="color:red;padding: 0px;position: absolute;top: 265px;right: 18%;"> <i class="fa fa-asterisk "></i> </div>

                                                            @if ($errors->has('obilgee_name'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('obilgee_name') }}</strong>

                                                            </span>

                                                            @endif




                                                        </div>

                                                        <div class="col-lg-2 col-md-1" style="padding-top: 20px;padding-left: 38px;display: flex;">
                                                            

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbondname" class="redius btn btn-primary"><i class="fa fa-plus"></i></a><br>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsnameModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>



                                                        <div class="prod_adds" style="margin-top: 29px;">

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @else
                                                            @if($userrights->emp_add_product_rights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @endif
                                                        @endif

                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered personaltable" id="sampleTable3s">

                                                        <thead>

                                                            <tr>
                                                                <th style="width:1px !important;">No</th>
                                                                <th style="width:1px !important;">State</th>

                                                                <th>Type of Bond Category</th>

                                                                <th>Type of Bond</th>

                                                                <!--<th>Telephone</th>-->

                                                                <!--<th>Commission Rate</th>-->

                                                                <th>Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            $inbod = DB::table('insurance_bond')->get();
                                                            $bonddat = [];
                                                            foreach ($inbod as $key => $value) {
                                                                $bonddat[] = $value->product_bond_id;
                                                            }

                                                            $p = 1;
                                                            ?>
                                                            @foreach ($bond_personal as $prod)

                                                            <tr>
                                                                <td>{{$p}}</td>
                                                                <td>{{ $prod->state }}</td>

                                                                <td>{{ $prod->type_of_bond }}</td>

                                                                <td>{{ $prod->obilgee_name }}</td>

                                                                <!--<td>{{ $prod->telephone }}</td>-->

                                                                <!--<td>{{ $prod->commission_rate }} %</td>-->

                                                                <td style="text-align:center">
                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @endif
                                                                    @endif
                                                                    <?php

                                                                    if (in_array($prod->id, $bonddat)) {
                                                                    } else {
                                                                    ?>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{ $prod->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $prod->id) }}"><i class="fa fa-trash"></i></a>

                                                                        <form action="{{ route('empproduct.destroy', $prod->id) }}" method="post" style="display:none" id="delete-id-{{ $prod->id }}">

                                                                            {{ csrf_field() }} {{ method_field('DELETE') }}

                                                                        </form>
                                                                    <?php } ?>
                                                                </td>

                                                            </tr>
                                                            <?php
                                                            $p++;
                                                            ?>
                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                            <!--<div class="form-tab-button">

                                            <div class="col-md-7 col-md-push-4">

                                            <div class="row">

                                            <div class="col-md-3">

                                            <button type="button" class="btn_new_save">Save</button>

                                            </div>

                                            <div class="col-md-3">

                                            <button type="button" class="btn_new_cancel">Cancel</button>

                                            </div>

                                            </div>

                                            </div>

                                            </div>-->

                                        </div>

                                    </div>

                                </div>

                                @foreach ($product as $pro)
                                @if($pro->productname != "Bond")

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title" style="position:relative;">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <!-- <span> <a class="btn btn-primary1 btn-block delete_product" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;box-shadow: none !important;right: 0px;z-index: 3;top: 2px; border:none;background: transparent;"><i class="fa fa-trash " style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;font-size: 19px !important;margin-left: -7px;"></i></a></span> -->
                                                <span>
                                                    <a class="btn btn-primary1 btn-block delete_product" id="{{ $pro->id }}" style="position: absolute; width: 20px; height: 40px; right: 0px;z-index: 3;top: 7px; border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;font-size: 19px !important;margin-left: -7px;"></i></a>
                                                </span>
                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">
                                            <div class="text-right">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleModal{{ $pro->id }}"style="margin-right: 22;">Add Subcategory</a>
                                            </div>
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                <table class="table table-bordered personaltable" id="personaltable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="modal fade" id="exampleModal{{ @$pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add<button type="button" style="position: absolute;right: 6px;" class="close" data-dismiss="modal" aria-label="Close">

                                                        <span aria-hidden="true">&times;</span>

                                                    </button></h4>
                                            </div>

                                            <div class="modal-body form-inline" style="width:100%;">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <input type="hidden" class="form-control" id="newopt4" value="" name="newopt4" placeholder="Enter Subcategory Name">

                                                    <div class="form-inline col-sm-12">

                                                        <label for="productname" style="padding-top: 6px;" class="col-md-4">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt{{ @$pro->id }}" id="newopt3" name="newopt3" placeholder="Enter Subcategory Name">

                                                        <div class="col-md-4">

                                                            <button type="button" class="btn btn-primary1 " onclick="addCategory('{{ @$pro->id }}');">Add</button>

                                                        </div>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <script>
                                function addCategory(productId) {

                                var newopt = $('.newopt' + productId).val();

                                if (newopt == '') {

                                    alert('Please enter something!');

                                    return;

                                }

                                $.ajax({

                                    type: "post",

                                    url: "{!! route('period1.periodss') !!}",

                                    dataType: "json",

                                    data: "newopt3=" + newopt + "&_token={{ csrf_token() }}" + "&productId=" + productId,

                                    success: function(data) {

                                        alert('Successfully Add');

                                        $("#newopt3").val('');

                                    location.reload();

                                    },

                                    error: function(data) {

                                        alert("Error")

                                    }

                                });

                                }
                                </script>
                                
                                @endif
                                @endforeach

                                
                                

                            </div><!-- panel-group -->

                        </div>

                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Life') active in @endif @endif" id="Life">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default industry_modal">Insurance Product List

                                </div>

                                @foreach ($product2 as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <span> <a class="btn btn-primary1 btn-block delete_product" id="{{ $pro->id }}" style="position: absolute;width: 27px;height: 27px;right: -7px;z-index: 3;top: 11px; border:none;background: transparent;box-shadow: none !important;padding: 0;display: inline-block;">
                                                    <i class="fa fa-trash " style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;font-size: 19px !important;margin-left: -7px;"></i></a>

                                                </span>

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">
                                            <div class="text-right" style="position: absolute;right: 57px;">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleLifeModal{{ $pro->id }}">Add Subcategory</a>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personaltable" id="personallifetable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            


                                        </div>

                                    </div>

                                </div>

                                <div class="modal fade" id="exampleLifeModal{{ $pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button style="position: absolute;right: 6px;" type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-inline col-sm-12">

                                                        <label class="col-md-5" style="padding-top: 6px;" for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt6" id="newopthelth{{$pro->id}}" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="{{ $pro->id }}" name="newopt6" placeholder="Enter Subcategory Name">

                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-primary1" onclick="addCategoryLife('{{ $pro->id }}');">Add</button>
                                                    </div>

                                                    </div>
                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                            </div><!-- panel-group -->

                        </div>
                        
                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Annuity') active in @endif @endif" id="Annuity">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default industry_modal">Annuity Product list

                                </div>

                                @foreach ($annuity_products as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <span> <a class="btn btn-primary1 btn-block delete_annuity" id="{{ $pro->id }}" style="position: absolute;width: 27px;height: 27px;right: 0px;z-index: 3;top: -10px;border:none;background: transparent;box-shadow: none !important;padding: 0;display: inline-block;"><i class="fa fa-trash " style="margin: 0;

                                                  font-size: 19px !important"></i></a>

                                                </span>

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">

                                        
                                            <div class="col-md-12 col-sm-12 col-xs-12" style="position: relative;">
                                                 <div class="text-right" style="position: absolute;right: 15px;top: 10px;">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleAnnuityModal{{ $pro->id }}">Add Subcategory</a>
                                            </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personaltable" id="personalannuitytable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                           
                                            
                                            <!--<a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}">Delete Product</a> -->

                                        </div>

                                    </div>

                                </div>
                                 <div class="modal fade" id="exampleAnnuityModal{{ $pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                
                                    <div class="modal-dialog" role="document" style="max-width:600px;">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body"style="width: 100%;">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-inline col-sm-12   ">

                                                        <label class="col-md-4" for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt6" id="newAnnuity{{$pro->id}}" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="{{ $pro->id }}" name="newopt6" placeholder="Enter Subcategory Name">

                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-primary" onclick="addCategoryAnnuity('{{ $pro->id }}');">Add</button>
                                                        </div>
                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                                

                                @endforeach
                                

                            </div>

                        </div>

                        <!-- <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Health') active in @endif @endif" id="Health"> -->
                            
                        <div class="tab-pane fade {{ isset($producttype_val12) && $producttype_val12 == 'Health' ? 'active in' : '' }}" id="Health">

                            <div class="top-title">

                                <div class="panel panel-default industry_modal">Insurance Product List</div>
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a href="javascript:void(0)" data-target="#exampleModal22new" class="btn btn-primary add-industry" data-toggle="modal" style="">Add Type</a>
                                @else
                                @if($userrights->emp_add_product_rights=='1')
                                <a href="javascript:void(0)" data-target="#exampleModal22new" class="btn btn-primary add-industry" data-toggle="modal" style="">Add Type</a>
                                @endif
                                @endif
                            </div>

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                
                                <?php

                                $helthcategory = DB::table('helthcategory')->orderBy('name', 'asc')->get();
                                ?>
                                @foreach ($helthcategory as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsehelth-{{ $pro->id }}" aria-expanded="true" aria-controls="collapsehelth-{{ $pro->id }}">

                                                {{ ucwords($pro->name) }}

                                            </a>

                                            @if ($insuranceProductIndustry->count() == 0)

                                            <span>

                                                <a class="btn btn-primary1 btn-block delete_cathelth" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                            </span>
                                            @else
                                             <a class="btn btn-primary1 btn-block " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>
                                            @endif

                                        </h4>

                                    </div>

                                    <div id="collapsehelth-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">



                                            <!--<ul id="ul" style="list-style-type: none;">-->

                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered dataTable no-footer personaltable">

                                                        <thead>

                                                            <tr role="row">

                                                                <th style="min-width: 250px;">Health Product Name</th>

                                                                <th style="width:25%;">Country</th>

                                                                <th style="width:25%;">Type</th>
                                                                <th style="width:25%;">State</th>


                                                                <th style="width:13%;" class="noExport">Action

                                                                </th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            @foreach ($product3 as $key => $cate)

                                                            @if ($cate->product_subtype == $pro->id)

                                                            <?php

                                                            $state_list = DB::table('product_state_master')

                                                                ->where('product_id', $cate->id)

                                                                ->get();

                                                            $insuranceProduct = DB::table('insurance_product')

                                                                ->where('product_id', $cate->id)

                                                                ->get();

                                                            ?>

                                                            <!--<li class="div-flex" style="padding-top:10px !important;">-->



                                                            <tr class="odd">

                                                                <td>{{ ucwords($cate->productname) }}</td>

                                                                <td style="text-align:center;">

                                                                    {{ ucwords($cate->country) }}
                                                                </td>

                                                                <td style="text-align:center;">

                                                                    @if($cate->product_type=='aca')
                                                                    ACA (Health Care)
                                                                    @else
                                                                    General
                                                                    @endif
                                                                </td>
                                                                <td style="text-align:center;">

                                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top" data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-eye"></i></a>

                                                                </td>
                                                                <td style="width:13%;padding: 5px;text-align: center;">
                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <!-- <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"></i></a> -->
                                                                    <a class="btn-action exampleModalProduct"style="margin: 0; display: inline-block;" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"style="margin: 0;"></i>

                                                                       </a>
                                                                      @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <!--                                                                       <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"></i></a>
                                                                    -->                                  
                                                                    <a class="btn-action exampleModalProduct"style="margin: 0;display: inline-block;" data-toggle="modal" data-productName="{{ $cate->productname }}" data-attachments="{{ $cate->ATTACHMENTS }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"style="margin: 0;"></i>

                                                                    </a>
                                                                    @endif
                                                                @endif   
                                                                    @if ($insuranceProduct->count() == 0)
                                                                    <a class="btn-action btn-delete delete_product" id="{{$cate->id}}" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                    @else
                                                                     <a class="btn-action btn-delete " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                    
                                                                    @endif
                                                                </td>

                                                            </tr>
                                                            @endif

                                                            @endforeach

                                                </div>
                                                </tbody>

                                                </table>

                                            </div>
                                        </div>

                                    </div>

                                </div>


                            </div>

                            @endforeach

                        </div><!-- panel-group -->

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

</div>

</div>

<div class="modal fade" id="Addtypeofbond" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document"style="max-width: 600px;">

        <div class="modal-content">

            <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Category</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="clearfix"></div>

            <div class="modal-body" style="width:100%">

                <form action="#" method="post" name="typeofcommercialbond_ajax" id="typeofcommercialbond_ajax">

                    {{ csrf_field() }}
                    <div class="col-md-11">
                        <input type="text" id="typeofbond" name="typeofbond" class="form-control" placeholder="Enter Type of Category" />
                    </div>
 
                    <div class="col-lg-1 purchase_estimate_date-asterisktypeofbond error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    <span id="typeofcategory_error" style="display:none;color:red">This field is required!</span>

                    <div class="form-tab-button" style="margin-bottom: 0px;">

                        <div class="btn-box">
                            <ul>
                                <li><input type="button" class="btn_new_save sbtn" id="addopt1" name="submit" value="Save"></li>
                                <li><a data-dismiss="modal" class=" btn_new_cancel cbtn" onclick="reset_typeofcommercialbond_ajax()"> Cancel</a></li>
                            </ul>
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<div class="modal fade" id="typeofbondsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active>

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header icon-header" >

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Category</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="modal-body" style="width:100%">

                <div class="curency curency_ref" id="div">

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="table-responsive">

                            <table class="table table-bordered" id="sampleTable3categroy">

                                <thead>

                                    <tr>
                                        <th>Type of Category</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($typesofbonds as $cur)

                                    <tr>
                                        <td>
                                            <div id="cur_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">

                                                    <!-- <input type="text" name="$cur->name" value="{{ $cur->name }}" readonly> -->
                                                    <form action="{{ route('updateProductBondcategory') }}" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;">
                                                        {{ csrf_field() }}
                                                        <div class="input-container">
                                                            <input type="hidden" id="editInput_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                                            <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                                            <input type="text" id="editInput_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                                            <input type="submit" name="Save" value="Save">
                                                        </div>
                                                    </form>
                                                    {{ $cur->name }}

                                                    <a class="deletetypeofbond" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->name }}"><span class="pull-right">

                                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                                    <span class="pull-right">

                                                        <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                        <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                    </span>

                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!--@foreach ($typesofbonds as $cur)

                            <div id="cur_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">

                                   
                                    <form action="{{ route('updateProductBondcategory') }}" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;">
                                    {{ csrf_field() }}
                                    <div class="input-container" >
                                    <input type="hidden" id="editInput_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                    <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                        <input type="text" id="editInput_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                        <input type="submit" name="Save" value="Save">
                                    </div>
                                </form>
                                   {{ $cur->name }}

                                        <a class="deletetypeofbond" style="color:#000;" id="{{ $cur->id }}"  data-name="{{ $cur->name }}"><span class="pull-right">

                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                    <span class="pull-right">

                                   
                                    <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}"  style="padding: 6px!important; cursor: pointer;"></i>
                                </span>

                                </div>

                            </div>

                        @endforeach-->


                </div>

                <div class="form-tab-button">

                    <div class="btn-box">
                        <ul>
                            <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>
                        </ul>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>




<div class="modal fade" id="Addtypeofbondname" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="max-width:600px">

        <div class="modal-content">

            <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <form action="" method="post" name="typeofbondname_ajax" id="typeofbondname_ajax">

                {{ csrf_field() }}

                <div class="modal-body" style="width:100%">
                    <div class="col-md-11">
                        <input type="text" id="typeofbondname" name="typeofbondname" class="form-control" placeholder="Enter Type of Bond" />
                    </div>

                    <div class="col-lg-1 purchase_estimate_date-asterisktypeofbondname error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    <span id="typeofbondname_error" style="display:none;color:red">This field is required!</span>

                    <div class="form-tab-button" style="margin-top:5px; margin:0;">
                        <div class="btn-box">
                            <ul>
                                <li><input type="button" class="btn_new_save sbtn" id="add_opt_bname" name="submit" value="Save"></li>
                                <li><a data-dismiss="modal" class="btn_new_cancel cbtn" onclick="reset_typeofbondname_ajax()"> Cancel</a></li>
                            </ul>
                        </div>
                    </div>

                </div>

            </form>

        </div>

    </div>

</div>



<div class="modal fade" id="typeofbondsnameModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header icon-header" style="">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="modal-body" style="width:100%">

                <div class="curency curency_ref" id="div">

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="table-responsive">

                            <table class="table table-bordered" id="sampleTable3categroybond">

                                <thead>

                                    <tr>
                                        <th>Type of Bond</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($typeofbonds_names as $cur)
                                    <tr>
                                        <td>
                                            <div id="cur1_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                                    <form action="{{ route('updateProductBond') }}" method="post" name="typeofcommercialbond_ajax" id="editInputbond_{{$cur->id}}" style="display: none;">
                                                        {{ csrf_field() }}
                                                        <div class="input-container">
                                                            <input type="hidden" id="editInputbond_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                                            <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                                            <input type="text" id="editInputbond_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                                            <input type="submit" name="Save" value="Save">
                                                        </div>
                                                    </form>

                                                    {{ $cur->name }}

                                                    <a class="deletetypeofbondname" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->name }}"><span class="pull-right">

                                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span>

                                                    </a>
                                                    <span class="pull-right">

                                                        <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                        <i class="fa fa-pencil btn btn-primary removeButtonbond" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                    </span>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!--@foreach ($typeofbonds_names as $cur)

                            <div id="cur1_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                <form action="{{ route('updateProductBond') }}" method="post" name="typeofcommercialbond_ajax" id="editInputbond_{{$cur->id}}" style="display: none;">
                                    {{ csrf_field() }}
                                    <div class="input-container" >
                                    <input type="hidden" id="editInputbond_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                    <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                        <input type="text" id="editInputbond_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                        <input type="submit" name="Save" value="Save">
                                    </div>
                                </form>

                                    {{ $cur->name }}

                                         <a class="deletetypeofbondname" style="color:#000;" id="{{ $cur->id }}"  data-name="{{ $cur->name }}"><span class="pull-right">

                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span>

                                    </a>
                                    <span class="pull-right">

                                  
                                    <i class="fa fa-pencil btn btn-primary removeButtonbond" data-id="{{$cur->id}}"  style="padding: 6px!important; cursor: pointer;"></i>
                                </span>
                                </div>

                            </div>

                        @endforeach-->

                </div>

                <div class="form-tab-button" style="margin-bottom: 0;">
                    <div class="btn-box">
                        <ul>
                            <li><a data-dismiss="modal" class="btn_new_cancel cbtn"> Cancel </a></li>
                        </ul>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<div id="editBond" class="modal fade" role="dialog">

    <div class="modal-dialog mod-w">



        <!-- Modal content-->

        <div class="modal-content note mod-w2">

            <div class="modal-header icon-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

            </div>

            <form method="post" id="editBondForm">

                {{ csrf_field() }}

                <div class="modal-body">

                    <input name="editbondid" value="" type="hidden" placeholder="" id="editbondid" class="form-control">



                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 state-w">
                                    <label>State : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <select id="edit_bond_state" name="edit_bond_state" class="form-control" placeholder="State">

                                        <option value="AK">AK</option>

                                        <option value="AS">AS</option>

                                        <option value="AZ">AZ</option>

                                        <option value="AR">AR</option>

                                        <option value="CA">CA</option>

                                        <option value="CO">CO</option>

                                        <option value="CT">CT</option>

                                        <option value="DE">DE</option>

                                        <option value="DC">DC</option>

                                        <option value="FM">FM</option>

                                        <option value="FL">FL</option>

                                        <option value="GA">GA</option>

                                        <option value="GU">GU</option>

                                        <option value="HI">HI</option>

                                        <option value="ID">ID</option>

                                        <option value="IL">IL</option>

                                        <option value="IN">IN</option>

                                        <option value="IA">IA</option>

                                        <option value="KS">KS</option>

                                        <option value="KY">KY</option>

                                        <option value="LA">LA</option>

                                        <option value="ME">ME</option>

                                        <option value="MH">MH</option>

                                        <option value="MD">MD</option>

                                        <option value="MA">MA</option>

                                        <option value="MI">MI</option>

                                        <option value="MN">MN</option>

                                        <option value="MS">MS</option>

                                        <option value="MO">MO</option>

                                        <option value="MT">MT</option>

                                        <option value="NE">NE</option>

                                        <option value="NV">NV</option>

                                        <option value="NH">NH</option>

                                        <option value="NJ">NJ</option>

                                        <option value="NM">NM</option>

                                        <option value="NY">NY</option>

                                        <option value="NC">NC</option>

                                        <option value="ND">ND</option>

                                        <option value="MP">MP</option>

                                        <option value="OH">OH</option>

                                        <option value="OK">OK</option>

                                        <option value="OR">OR</option>

                                        <option value="PW">PW</option>

                                        <option value="PA">PA</option>

                                        <option value="PR">PR</option>

                                        <option value="RI">RI</option>

                                        <option value="SC">SC</option>

                                        <option value="SD">SD</option>

                                        <option value="TN">TN</option>

                                        <option value="TX">TX</option>

                                        <option value="UT">UT</option>

                                        <option value="VT">VT</option>

                                        <option value="VI">VI</option>

                                        <option value="VA">VA</option>

                                        <option value="WA">WA</option>

                                        <option value="WV">WV</option>

                                        <option value="WI">WI</option>

                                        <option value="WY">WY</option>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 type-w">
                                    <label>Type of Category : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <?php

                                    $typesofbonds = DB::table('typeofbonds')->get();

                                    ?>

                                    <select id="edit_type_of_bond" name="edit_type_of_bond" class="form-control" placeholder="Type of Bond">

                                        <option value="">Select</option>

                                        <?php

                                        if (!empty($typesofbonds))

                                            foreach ($typesofbonds as $key) {

                                        ?>

                                            <option value="{{ $key->name }}">{{ $key->name }}</option>

                                        <?php



                                            }

                                        ?>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 type-w2">
                                    <label>Type of Bond : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <?php

                                    $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                    ?>

                                    <select id="edit_obilgee_name" name="edit_obilgee_name" class="form-control" placeholder="Type of Bond">

                                        <option value="">Select</option>

                                        <?php

                                        if (!empty($typeofbonds_names))

                                            foreach ($typeofbonds_names as $key) {

                                        ?>

                                            <option value="{{ $key->name }}">{{ $key->name }}</option>

                                        <?php



                                            }

                                        ?>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="form-tab-button" style="margin-bottom:0;">

                        <div class="col-md-12 col-md-offset-3">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="editBondInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                    <li><a data-dismiss="modal" class="btn_new_cancel mt-0" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                </ul>
                            </div>

                            

                        </div>

                    </div>



                </div>

            </form>

        </div>

    </div>

    @else

    @if($userrights->emp_view_product_rights == '1')

    <section class="content-header">

        <h1> Product<span style="float:right;">View / Edit &nbsp;&nbsp;&nbsp;
        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_product" style="float: right;padding: 2px 10px;">Add Product</a></span>
        @else
        @if($userrights->emp_add_product_rights=='1')
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal_product" style="float: right;padding: 2px 10px;">Add Product</a></span>
        @else
        <a  class="btn btn-primary"  href="#" data-toggle="modal" data-target="#UserrightsModal" style="float: right;padding: 2px 10px;">Add Product</a></span>
        @endif
        @endif
        </h1>
    </section>

    <div class="modal fade" id="exampleModal22new" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Type <button type="button" class=" close close-btn" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                        </button></h5>

                </div>

                <div class="modal-body" style="width:100%;">

                    <form action="{{route('add_industry.addtitletypes')}}" method="post" id="ajaximage3" enctype="multipart/form-data" id="industry_names">

                        {{ csrf_field() }}

                        <div class="form-group" style="">

                            <div class="col-md-2 text-right" style="">

                                <label for="industry_name">Name <span class="star-required"></span></label>

                            </div>

                            <div class="col-md-9" style="">

                                <input type="text" class="form-control " id="category_namehelth" name="category_name" placeholder="Enter category Name" required>

                                <div class="nameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">

                                </div>

                            </div>
                            <div class="col-lg-1 purchase_estimate_date-asteriskcategory_namehelth error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group" style="">

<div class="col-md-2 text-right" style="margin-top:10px;">

    <label for="product_type">Type </label>

</div>

<div class="col-md-9" style="margin-top:10px;">
    <select class="form-control product_type" id="product_type" name="product_type" >

        <option value="">Select Type</option>

        <option value="Commercial">Commercial (Business)</option>

        <option value="Personal">Personal</option>

    </select>

</div>

</div>
                        <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px;">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save" style="width: 78px; padding:0px !important; height:26px !important">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important;height:26px !important;padding:0px !important;margin-left: 0px !important;"> Cancel </a></li>
                                    </ul>
                                </div>                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>






    <div class="deleteError" style="display: none;"></div>

    <div class="modal fade" id="exampleModal_product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                   
                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                    <h4 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Insurance Product<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button></h4>
                        @else
                        @if($userrights->emp_add_product_rights=='1')
                        <h4 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Insurance Product<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button></h4>
                        @endif
                        @endif

                </div>

                <div class="modal-body" style="width: 100%;">

                    <form action="{{ route('period.periodss') }}" method="post" name="productAdd" id="productAdd" enctype="multipart/form-data">

                        {{ csrf_field() }}

                        <!--<input type="hidden" name="_token" id="_token" value="" wfd-invisible="true">-->

                        <div class="form-group" style="margin-top:5px;">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="producttype">Product Type : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="producttype" name="producttype" required>

                                    <option value="">Select Type</option>

                                    <option value="Commercial">Commercial (Business)</option>

                                    <option value="Personal">Personal</option>

                                    <option value="Life">Life</option>

                                    <option value="Health">Health</option>

                                    <option value="Annuity">Annuity</option>

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskproducttype error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>



                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_div" required>

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="industryname">Industry Name : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="industryname" name="industryname">

                                    <option value="">Select Industry</option>

                                    @foreach ($industries_list as $prod1)

                                    <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskindustryname error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group product_type" style="margin-top:5px; display:none;" id="product_type">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">
                                <label for="industryname">Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="product_type2" name="product_type">
                                    <option value="">Select Type</option>
                                    <option value="aca">ACA (Health Care)</option>
                                    <option value="general">General</option>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_year">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">
                                <label for="industryname">Year : </label>
                            </div>
                            <?php
                            $month = date('m');
                            ?>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="industry_year1" name="industry_year">
                                    <?php
                                    if ($month >= '11') {
                                        $current_year = date('Y') + 1;
                                    } else {
                                        $current_year = date('Y');
                                    }

                                    $start_from = date('Y');

                                    for ($i = $start_from; $i <= $current_year; $i++) {
                                        echo "<option value='" . $i . "'>" . $i . "</option>";
                                    }
                                    ?>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="product_subtype">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">
                                <label for="industryname">Sub Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <?php
                                $helthcategory = DB::table('helthcategory')->orderBy('name', 'asc')->get();
                                ?>
                                <select class="form-control" id="product_subtype" name="product_subtype">
                                    <option value="">Select Product</option>
                                    @foreach ($helthcategory as $helthca)
                                    <option value="{{$helthca->id}}">{{$helthca->name}}</option>
                                    @endforeach
                                </select>

                            </div>

                        </div>
                        <!--<div class="form-group" style="margin-top:5px; display:none;" id="product_language">
                                <div class="col-md-4">
                                    <label for="industryname">language :</label>
                                </div>
                                <div class="col-md-8" style="margin-top:5px;">
                                    <select class="form-control" id="product_language" name="product_language">
                                        <option value="">Select Language</option>
                                            <option value="English">English</option>
                                            <option value="Español">Español</option>
                                    </select>

                                </div>

                            </div>-->
                        <div class="form-group plannameshowold">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="productname">Product Name : </label>

                            </div>


                            @php
                            $pname =  DB::table('commercial_product')->orderby('productname','asc')->get();
                            @endphp

                            <div class="col-md-7" style="margin-top:5px;">

                                <select type="text" class="form-control" id="newopt2" name="newopt2" placeholder="Enter Product Name">
                                    <option value="">Select</option>
                                    @foreach ($pname as $name)
                                    <option value="{{ $name->productname }}" id="pert_{{$name->id}}" >{{ $name->productname }}</option>
                                    @endforeach
                                <select>


                                <div class="ProductNameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                            </div>
                                

                            <div class="col-lg-2 resastra purchase_estimate_date-asterisknewopt2 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> 
                            <a style="margin-left: 16px;" href="#" data-toggle="modal" data-target="#addproduct" class="redius btn btn-primary" ><i class="fa fa-plus"></i></a>
                                    <a href="#" data-toggle="modal" data-target="#listproduct" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>
                                    </div>

                        </div>
                        <div class="form-group plannameshownew" style="display:none;">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="productname">Plan Name : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control" id="newopt3" name="newopt3" placeholder="Enter Plan Name">

                                <div class="ProductNameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;"></div>

                            </div>

                        </div>

                        <div class="form-group product_capacity" id="product_capacity">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="product_capacity">Product Capacity : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control product_capacity" id="product_capacity" name="product_capacity" placeholder="Enter Product Capacity">

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="productname" class="productimages">Product Image : </label>

                                <label for="productname" class="plansummary" style="display: none;">Plan Summary : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="file" class="form-control" id="product_image" name="product_image">

                            </div>

                        </div>

                        <div class="form-group plan_brochure" id="plan_brochure" style="display:none;">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">
                                <label for="productname">Plan Brochure : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <input type="file" class="form-control plan_brochure" id="plan_brochure" name="plan_brochure">
                            </div>
                        </div>
                        <div class="form-group displayinhome" style="margin-top:5px; display:none;" id="displayinhome">
                            <div class="col-md-3" style="text-align:right !important;">
                                <label for="industryname" style="white-space: nowrap;">Display Tn Home Page : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control displayinhome" id="displayinhome1" name="displayinhome">
                                    <option value="">Select Type</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="productname">Country :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select name="country" id="countries_states1" data-country="" class="form-control" placeholder="State" required>

                                    <option value="">-- Select --</option>

                                    @foreach (App\Models\Country::get() as $con)

                                    <option value="{{ $con->code }}">{{ ucwords($con->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-lg-1 purchase_estimate_date-asteriskcountries_states1 error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 10px;">

                                <label for="productname">Select State : </label>

                            </div>

                            <div class="col-md-8" style="margin-top:10px;" id="checkallbox">
                                <label for="check_all">Check All</label>
                                <input type="checkbox" value="1" name="check_all" id="check_all" style="position: relative;top: 2px;left: 5px;margin: 0;">
                            </div>

                        </div>

                        <div class="form-group">

                            <!--<div class="col-sm-12">-->

                            <div class="country_namelist"></div>

                            <!--</div>-->

                        </div>

                        <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px; ">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save" id="addopt21" style="width: 17%;padding:0px !important; width:78px !important; height:26px !important">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 17%;padding: 0px !important;width: 78px !important;height: 26px !important;margin-left: 0px !important;"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="exampleModalProductUpdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document"style="max-width: 900px;">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title" id="exampleModalLabel" style="">Edit Insurance Product </h4>
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

                </div>
                                     
                <div class="modal-body" style="width: 100%;padding-top: 7px;">

                    <form action="{{ route('product.commercial-edits') }}" name="productEdit" method="post" id="productEdit" enctype="multipart/form-data">

                        {{ csrf_field() }}

                        <input type="hidden" name="product_id" id="product_id" value="">

                        <input type="hidden" name="industryid" id="industryid" value="">

                        <input type="hidden" name="productIndustryName" id="productIndustryName" value="">

                        <div class="form-group" style="margin-top:5px;">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="producttype">Product Type:</label>

                            </div>

                            <div class="col-md-7" style="">

                                <select class="form-control producttypeedit" id="producttype_edit" name="producttype_edit" disabled>

                                    <option value="">Select Type</option>

                                    <option value="Personal">Personal</option>

                                    <option value="Commercial">Commercial (Business)</option>

                                    <option value="Life">Life</option>

                                    <option value="Health">Health</option>

                                </select>

                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group" style="margin-top:5px; display:none;" id="product_typeedit">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="industryname">Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="product_type2edit" name="product_type2edit">
                                    <option value="">Select Type</option>
                                    <option value="aca">ACA (Health Care)</option>
                                    <option value="general">general</option>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_yearedit">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="industryname">Year : </label>
                            </div>
                            <?php
                            $month = date('m');
                            ?>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="industry_year1edit" name="industry_year1edit">
                                    <?php
                                    if ($month >= '11') {
                                        $current_year = date('Y') + 1;
                                    } else {
                                        $current_year = date('Y');
                                    }

                                    $start_from = date('Y');



                                    for ($i = $start_from; $i <= $current_year; $i++) {
                                        echo "<option value='" . $i . "'>" . $i . "</option>";
                                    }
                                    ?>
                                </select>

                            </div>

                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="product_subtypeedit">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="industryname">Sub Type :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <?php
                                $helthcategory = DB::table('helthcategory')->get();
                                ?>
                                <select class="form-control" id="product_subtypeeditnew" name="product_subtypeedit">
                                    <option value="">Select Product</option>
                                    @foreach ($helthcategory as $helthca)
                                    <option value="{{$helthca->id}}">{{$helthca->name}}</option>
                                    @endforeach
                                </select>

                            </div>

                        </div>

                        <div class="form-group" style="margin-top:5px; display:none;" id="industry_div">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="industry_name">Industry Name : </label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select class="form-control" id="industryname_edit" name="industryname_edit" >

                                    <option value="">Select Industry</option>

                                    @foreach ($industries_list as $prod1)

                                    <option value="{{ $prod1->id }}">{{ ucwords($prod1->name) }}</option>

                                    @endforeach

                                </select>

                            </div>

                        </div>



                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="productname" class="productnameedit">Product Name :</label>

                                <label for="productname" class="plannameedit" style="display: none;">Plan Name </label>

                            </div>
                            @php
                            $pname =  DB::table('commercial_product')->orderby('productname','asc')->get();
                            @endphp

                            <div class="col-md-7" style="margin-top:5px; position: relative;">

                                <select type="text" class="form-control" id="productname_edit" name="productname_edit" placeholder="Enter Product Name">
                                <option value="">Select</option>
                                @foreach ($pname as $name)
                                <option value="{{ $name->productname }}" id="editpert_{{$name->id}}" >{{ $name->productname }}</option>
                                @endforeach
                                </select>

                                <div class="col-lg-3 asrtaerwf" style="margin-top: 4px;position: absolute;top: -3px;right: -144px;padding: 0;">
                                <a href="#" data-toggle="modal" data-target="#addproduct" class="redius btn btn-primary" ><i class="fa fa-plus"></i></a>
                                <a href="#" data-toggle="modal" data-target="#listproduct" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>      
                            </div>
                            </div>


                        </div>

                        <div class="form-group productCapacity">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="product_capacity_edit">Product Capacity :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="text" class="form-control" id="product_capacity_edit" name="product_capacity_edit" placeholder="Enter Product Capacity">

                            </div>

                        </div>

                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="productname" class="productimages">Product Image :</label>

                                <label for="productname" class="PlanSummaryedit">Plan Summary :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <input type="file" class="form-control" id="product_image" name="product_image">

                                <input type="hidden" class="form-control" id="old_product_image" name="old_product_image">

                                <a id="hrefProductImage" href="" target="_blank">

                                    <img id="displayProductImage" src="" style="width:30px; margin-top:5px;">

                                </a>

                            </div>

                        </div>

                        <div class="form-group" id="plan_brochureedit" style="display:none;">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="productname">Plan Brochure :</label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">


                                <input type="file" class="form-control" id="plan_brochurenewedit" name="plan_brochure">
                                <input type="hidden" class="form-control" id="old_plsbro_image" name="old_plsbro_image">
                                <a id="hrefProductImagebrochedit" href="" target="_blank">

                                    <img id="displayProductImagebrochureedit" src="" style="width:30px; margin-top: 5px;">

                                </a>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:5px; display:none;" id="displayinhomeedit">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="industryname"  style="white-space: nowrap;">Display Tn Home Page : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select class="form-control" id="displayinhome1editnew" name="displayinhome">
                                    <option value="">Select Type</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>

                            </div>

                        </div>
                         <div class="form-group">
                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">
                                <label for="productname">ATTACHMENTS : </label>
                            </div>
                            <div class="col-md-7" style="margin-top:5px;">
                                <select name="ATTACHMENTS_edit[]" id="Edit_ATTACHMENTS"  class="form-control select2" placeholder="ATTACHMENTS" multiple>                               
                                    <option value="ACCOUNTS RECEIVABLE / VALUABLE PAPERS">ACCOUNTS RECEIVABLE / VALUABLE PAPERS</option>
                                    <option value="ADDITIONAL INTEREST SCHEDULE">ADDITIONAL INTEREST SCHEDULE</option>
                                    <option value="ADDITIONAL PREMISES INFORMATION SCHEDULE">ADDITIONAL PREMISES INFORMATION SCHEDULE</option>
                                    <option value="APARTMENT BUILDING SUPPLEMENT">APARTMENT BUILDING SUPPLEMENT</option>
                                    <option value="CONDO ASSN BYLAWS (for D&O Coverage only)">CONDO ASSN BYLAWS (for D&O Coverage only)</option>
                                    <option value="CONTRACTORS SUPPLEMENT">CONTRACTORS SUPPLEMENT</option>
                                    <option value="COVERAGES SCHEDULE">COVERAGES SCHEDULE</option>
                                    <option value="DEALERS SECTION">DEALERS SECTION</option>
                                    <option value="DRIVER INFORMATION SCHEDULE">DRIVER INFORMATION SCHEDULE</option>
                                    <option value="ELECTRONIC DATA PROCESSING SECTION">ELECTRONIC DATA PROCESSING SECTION</option>
                                    <option value="GLASS AND SIGN SECTION">GLASS AND SIGN SECTION</option>
                                    <option value="HOTEL / MOTEL SUPPLEMENT">HOTEL / MOTEL SUPPLEMENT</option>
                                    <option value="INSTALLATION / BUILDERS RISK SECTION">INSTALLATION / BUILDERS RISK SECTION</option>
                                    <option value="INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT">INTERNATIONAL LIABILITY EXPOSURE SUPPLEMENT</option>
                                    <option value="NTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT">INTERNATIONAL PROPERTY EXPOSURE SUPPLEMENT</option>
                                    <option value="LOSS SUMMARY">LOSS SUMMARY</option>
                                    <option value="OPEN CARGO SECTION">OPEN CARGO SECTION</option>
                                    <option value="PREMIUM PAYMENT SUPPLEMENT">PREMIUM PAYMENT SUPPLEMENT</option>
                                    <option value="PROFESSIONAL LIABILITY SUPPLEMENT">PROFESSIONAL LIABILITY SUPPLEMENT</option>
                                    <option value="RESTAURANT / TAVERN SUPPLEMENT">RESTAURANT / TAVERN SUPPLEMENT</option>
                                    <option value="STATEMENT / SCHEDULE OF VALUES">STATEMENT / SCHEDULE OF VALUES</option>
                                    <option value="STATE SUPPLEMENT (If applicable)">STATE SUPPLEMENT (If applicable)</option>
                                    <option value="VACANT BUILDING SUPPLEMENT">VACANT BUILDING SUPPLEMENT</option>
                                    <option value="VEHICLE SCHEDULE">VEHICLE SCHEDULE</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="productname">Country :</label>

                            </div>

                            <div class="col-md-7" style="margin-top:5px;">

                                <select name="country_edit" id="country_edit" data-country="" class="form-control" placeholder="Country" required>

                                    <option value="">Country</option>

                                    @foreach (App\Models\Country::get() as $con)

                                    <option value="{{ $con->code }}">{{ ucwords($con->name) }}</option>

                                    @endforeach

                                </select>

                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group">

                            <div class="col-md-3" style="text-align:right !important; margin-top: 6px;">

                                <label for="productname">Select State :</label>

                            </div>

                            <div class="col-sm-7 checkallboxEdit" style="margin-top:5px;" id="checkallboxEdit">

                                <label for="productname"></label>

                                <input type="checkbox" style="position: relative;top: 2px;" value="" name="checkAll" id="checkAll" class="checkAll">

                                <lable>check all</lable>

                                <p id="viewstate"></p>
                            </div>
                            <!-- <div class="col-lg-1 purchase_estimate_date-asterisktype_user_add error" style="color: red; padding: 0px;"> <i class="fa fa-asterisk "></i> </div> -->
                        </div>

                        <div class="form-group">

                            <div class="country_namelist_edit"></div>

                        </div>

                        <div class="modal-footer" style="border: none;">
                            <div class="col-xs-12">
                                <div class="btn-box"style="margin-top: 15px;">
                                    <ul>
                                        <li><button type="submit" class="btn_new_save updateProduct" id="updateProduct">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="form-group">

                            <div class="col-md-12 col-md-offset-4" style="margin-top:15px;">
                                <div class="btn-box">
                                    <ul>
                                        <li><button type="submit" class="btn primary1 btn_new_save updateProduct" id="updateProduct" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Save</button></li>
                                        <li><a data-dismiss="modal" class="btn btn_new_cancel"style="width: 78px !important; padding:0px !important; height:26px !important; border-radius: 7px !important;"> Cancel </a></li>
                                    </ul>
                                </div>                               

                            </div>

                        </div> -->

                    </form>

                </div>

            </div>

        </div>

    </div>

    <div class="main-content">

        <div class="container-fluid">

            <div class="panel">



                @if (session()->has('success'))

                <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

                @endif

                @if (session()->has('error'))

                <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

                @endif

                <div class="panel-body">

                    <div class="bs-example" id="bs-example">

                        <ul class="nav nav-tabs" id="apptabs">





                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                                    if ($producttype_val12 == 'Commercial' ||  $producttype_val12 == '') { ?>active <?php }
                                                                                                                                                        } else { ?> active <?php } ?>">

                                <a href="#Commercial" data-id="2" class="nav-link" data-toggle="tab">Commercial</a>

                            </li>

                            <li class="nav-item  <?php if (isset($producttype_val12)) {
                                                        if ($producttype_val12 == 'Personal') { ?>active <?php }
                                                                                                                            } ?>">

                                <a href="#Personal" data-id="1" class="nav-link" data-toggle="tab">Personal</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                                    if ($producttype_val12 == 'Life') { ?>active <?php }
                                                                                                                        } ?>">

                                <a href="#Life" data-id="3" class="nav-link" data-toggle="tab">Life</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                                    if ($producttype_val12 == 'Health') { ?>active <?php }
                                                                                                                        } ?>">

                                <a href="#Health" data-id="4" class="nav-link" data-toggle="tab">Health</a>

                            </li>

                            <li class="nav-item <?php if (isset($producttype_val12)) {
                                                    if ($producttype_val12 == 'Annuity') { ?>active <?php }
                                                                                                                            } ?>">

                                <a href="#Annuity" data-id="4" class="nav-link" data-toggle="tab">Annuity</a>

                            </li>

                        </ul>

                        <script>
                            
    document.addEventListener('DOMContentLoaded', function () {
        // Get the hash from the URL (e.g., #Health)
        const hash = window.location.hash;

        // Check if the hash matches a tab
        if (hash) {
            // Remove 'active' class from all nav items
            document.querySelectorAll('.nav-item').forEach(function (item) {
                item.classList.remove('active');
            });

            // Add 'active' class to the matching tab
            const targetTab = document.querySelector(`a[href="${hash}"]`);
            if (targetTab) {
                targetTab.parentElement.classList.add('active');
                // Optionally activate the corresponding tab pane
                document.querySelectorAll('.tab-pane').forEach(function (pane) {
                    pane.classList.remove('active','in');
                });
                const targetPane = document.querySelector(hash);
                if (targetPane) {
                    targetPane.classList.add('active','in');
                }
            }
        }
    });
</script>

                           

                        <div class="tab-content">



                            <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Commercial' ||  $producttype_val12=='') active in @endif @endif" id="Commercial">
                                <div class="top-title">
                                    <div class="panel panel-default industry_modal">Industry List </div>
                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                    <a href="" class="btn btn-primary exampleModal_industry add-industry" data-toggle="modal" data-target_id="request_id" style="margin-right: 0 !important;">Add Industry</a>
                                    @else
                                    @if($userrights->emp_add_product_rights=='1')
                                    <a href="" class="btn btn-primary exampleModal_industry add-industry" data-toggle="modal" data-target_id="request_id" style="margin-right: 0 !important;">Add Industry</a>
                                    @endif
                                    @endif
                                </div>

                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                    <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="headingOne">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                                                <i class=""></i>

                                                Bond

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">

                                        <div class="panel-body accordion-body">

                                            <form role="form" method="post" class="" id="ProductAddForm" action="{{ route('empproduct.store') }}">

                                                {{ csrf_field() }}

                                                <div class="prod_tabs_main">

                                                    <div class="prod_tabs">

                                                        <div class="prod_tab prod_state_main">

                                                            <label>States</label>

                                                            <select id="states" name="state" class="form-control" placeholder="State" onChange="statlist()">

                                                                <option value="AK">AK</option>

                                                                <option value="AS">AS</option>

                                                                <option value="AZ">AZ</option>

                                                                <option value="AR">AR</option>

                                                                <option value="CA">CA</option>

                                                                <option value="CO">CO</option>

                                                                <option value="CT">CT</option>

                                                                <option value="DE">DE</option>

                                                                <option value="DC">DC</option>

                                                                <option value="FM">FM</option>

                                                                <option value="FL">FL</option>

                                                                <option value="GA" selected>GA</option>

                                                                <option value="GU">GU</option>

                                                                <option value="HI">HI</option>

                                                                <option value="ID">ID</option>

                                                                <option value="IL">IL</option>

                                                                <option value="IN">IN</option>

                                                                <option value="IA">IA</option>

                                                                <option value="KS">KS</option>

                                                                <option value="KY">KY</option>

                                                                <option value="LA">LA</option>

                                                                <option value="ME">ME</option>

                                                                <option value="MH">MH</option>

                                                                <option value="MD">MD</option>

                                                                <option value="MA">MA</option>

                                                                <option value="MI">MI</option>

                                                                <option value="MN">MN</option>

                                                                <option value="MS">MS</option>

                                                                <option value="MO">MO</option>

                                                                <option value="MT">MT</option>

                                                                <option value="NE">NE</option>

                                                                <option value="NV">NV</option>

                                                                <option value="NH">NH</option>

                                                                <option value="NJ">NJ</option>

                                                                <option value="NM">NM</option>

                                                                <option value="NY">NY</option>

                                                                <option value="NC">NC</option>

                                                                <option value="ND">ND</option>

                                                                <option value="MP">MP</option>

                                                                <option value="OH">OH</option>

                                                                <option value="OK">OK</option>

                                                                <option value="OR">OR</option>

                                                                <option value="PW">PW</option>

                                                                <option value="PA">PA</option>

                                                                <option value="PR">PR</option>

                                                                <option value="RI">RI</option>

                                                                <option value="SC">SC</option>

                                                                <option value="SD">SD</option>

                                                                <option value="TN">TN</option>

                                                                <option value="TX">TX</option>

                                                                <option value="UT">UT</option>

                                                                <option value="VT">VT</option>

                                                                <option value="VI">VI</option>

                                                                <option value="VA">VA</option>

                                                                <option value="WA">WA</option>

                                                                <option value="WV">WV</option>

                                                                <option value="WI">WI</option>

                                                                <option value="WY">WY</option>

                                                            </select>

                                                            @if ($errors->has('state'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('state') }}</strong>

                                                            </span>

                                                            @endif

                                                        </div>

                                                        <div class="prod_tab prod_type {{ $errors->has('type_of_bond') ? ' has-error' : '' }}" id="div2">

                                                            <label>Type of Bond Category</label>

                                                            <?php

                                                            $typesofbonds = DB::table('typeofbonds')->get();

                                                            ?>
                                                        <div class="row">
                                                            <div class="col-md-11">
                                                                <select id="type_of_bond" name="type_of_bond" class="form-control" placeholder="Type of Bond">

                                                                    <option value="">Select</option>

                                                                    <?php

                                                                    if (!empty($typesofbonds))

                                                                        foreach ($typesofbonds as $key) {

                                                                    ?>

                                                                        <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                    <?php



                                                                        }

                                                                    ?>

                                                                </select>
                                                            </div>

                                                            <div class="col-lg-1 purchase_estimate_date-asterisktype_of_bond error" style="color:red;padding: 0px; position: absolute;top: 265px;right: 18%;"> <i class="fa fa-asterisk "></i> </div>

                                                                <input type="hidden" name="bond_category" value="commercial">

                                                                @if ($errors->has('type_of_bond'))

                                                                <span class="help-block">

                                                                    <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                                </span>

                                                                @endif

                                                            </div>
                                                        </div>

                                                        <div class="col-lg-2 col-md-2 padd-t0">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbond" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>
                                                            <a href="" data-toggle="modal" data-target="#typeofbondsModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>

                                                        <div class="prod_tab prod_obilgee_name  {{ $errors->has('obilgee_name') ? ' has-error' : '' }}" id="div5">

                                                            <label>Type of Bond</label>

                                                            <?php
                                                            $obilgee_name = DB::table('product_bond')->where('bond_category', 'personal')->get();
                                                            $subcategory = [];
                                                            foreach ($obilgee_name as $key2 => $obilgee_value) {

                                                                $subcategory[] = $obilgee_value->obilgee_name;
                                                            }
                                                            $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                                            ?>

                                                            <select id="obilgee_name1" name="obilgee_name" class="form-control" placeholder="Obilgee Name">

                                                                <option value="">Select</option>

                                                                <?php

                                                                if (!empty($typeofbonds_names))

                                                                    foreach ($typeofbonds_names as $key) {
                                                                        if (in_array($key->name, $subcategory)) {
                                                                        } else {

                                                                ?>

                                                                        <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                <?php
                                                                        }
                                                                    }

                                                                ?>

                                                            </select>

                                                            <div class="col-lg-1 purchase_estimate_date-asteriskobilgee_name1 error newobligname" style="color:red;padding: 0px;position: absolute;top: 265px;right: 18%;"> <i class="fa fa-asterisk "></i> </div>

                                                            @if ($errors->has('obilgee_name'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('obilgee_name') }}</strong>

                                                            </span>

                                                            @endif

                                                        </div>
                                                        <div class="col-lg-2 col-md-2 padd-t0 seconcate" style="padding-left: 38px; ">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbondname" class="redius btn btn-primary" style="margin-right: 10px;"><i class="fa fa-plus"></i></a>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsnameModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>



                                                        <div class="prod_adds" style="display: flex;"       >
                                                            @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                                @else
                                                                @if($userrights->emp_add_product_rights=='1')
                                                                <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                                @endif
                                                            @endif
                                                        </div>
                                                        

                                                    </div>

                                                </div>

                                            </form>

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered" id="sampleTable">

                                                        <thead>

                                                            <tr>
                                                                <th style="width:1px !important;min-width: 70px;">No</th>
                                                                <th style="width:1px !important;min-width: 80px;">State</th>

                                                                <th style="min-width: 228px;">Type of Bond Category</th>

                                                                <th style="min-width: 300px;">Type of Bond</th>

                                                                <!--<th>Telephone</th>-->

                                                                <!--<th>Commission Rate</th>-->

                                                                <th style="min-width: 100px;">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            $inbod = DB::table('insurance_bond')->get();
                                                            $bonddat = [];
                                                            foreach ($inbod as $key => $value) {
                                                                $bonddat[] = $value->product_bond_id;
                                                            }

                                                            $i = 1;
                                                            ?>
                                                            @foreach ($bond_commercial as $prod)

                                                            <tr>
                                                                <td>{{$i}}</td>
                                                                <td>{{$prod->state}}</td>

                                                                <td>{{$prod->type_of_bond}}</td>

                                                                <td>{{$prod->obilgee_name}}</td>

                                                                <!--<td>{{ $prod->telephone }}</td>-->

                                                                <!--<td>{{ $prod->commission_rate }} %</td>-->

                                                                <td style="text-align:center">
                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @endif
                                                                    @endif
                                                                    <?php
                                                                    if (in_array($prod->id, $bonddat)) {
                                                                    } else {
                                                                    ?>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{ $prod->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $prod->id) }}"><i class="fa fa-trash"></i></a>

                                                                        <form action="{{ route('empproduct.destroy', $prod->id) }}" method="post" style="display:none" id="delete-id-{{ $prod->id }}">

                                                                            {{ csrf_field() }} {{ method_field('DELETE') }}

                                                                        </form>
                                                                    <?php } ?>
                                                                </td>

                                                            </tr>
                                                            <?php
                                                            $i++;
                                                            ?>
                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                            <!--                        <div class="form-tab-button">

                                                <div class="col-md-7 col-md-push-4">

                                                <div class="row">

                                                <div class="col-md-3">

                                                <button type="button" class="btn_new_save">Save</button>

                                                </div>

                                                <div class="col-md-3">

                                                <button type="button" class="btn_new_cancel">Cancel</button>

                                                </div>

                                                </div>

                                                </div>

                                                </div>-->

                                        </div>

                                    </div>

                                </div>


                                    @foreach ($industries_list as $pro)
                                    @if($pro->name != "Bond")

                                    <?php

                                    $productCount = DB::table('products')

                                        ->where('products.industry_id', $pro->id)

                                        ->get();

                                    $insuranceProductIndustry = DB::table('insurance_product')

                                        ->where('industry_id', $pro->id)

                                        ->get();

                                    ?>

                                    <div class="panel panel-default">

                                        <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                            <h4 class="panel-title">

                                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                    {{ ucwords($pro->name) }}

                                                </a>

                                                @if ($insuranceProductIndustry->count() == 0)

                                                <span>

                                                    <a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                                </span>
                                                @else
                                                    <span>

                                                    <a class="btn btn-primary1 btn-block " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                                </span>
                                                @endif

                                            </h4>

                                        </div>

                                        <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                            <div class="panel-body">



                                                <!--<ul id="ul" style="list-style-type: none;">-->

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered dataTable no-footer personaltable" id="commercialtable-{{ $pro->id }}">

                                                            <thead>

                                                                <tr role="row">

                                                                    <th>Insurance Product Name</th>

                                                                    <th style="width:25%;">Country</th>

                                                                    <th style="width:8%;">State</th>

                                                                    <th style="width:13%;" class="noExport">Action

                                                                    </th>

                                                                </tr>

                                                            </thead>

                                                            <tbody>

                                                                @foreach ($product1 as $key => $cate)

                                                                @if ($cate->industry_id == $pro->id)

                                                                <?php

                                                                $state_list = DB::table('product_state_master')

                                                                    ->where('product_id', $cate->id)

                                                                    ->get();

                                                                $insuranceProduct = DB::table('insurance_product')

                                                                    ->where('product_id', $cate->id)

                                                                    ->get();

                                                                ?>

                                                                <!--<li class="div-flex" style="padding-top:10px !important;">-->



                                                                <tr class="odd">

                                                                    <td>{{ ucwords($cate->productname) }}</td>

                                                                    <td style="text-align:center;">

                                                                        {{ ucwords($cate->country) }}
                                                                    </td>

                                                                    <td style="text-align:center;">

                                                                        <a class="btn-action" data-toggle="popover" title="State" data-placement="top" data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-eye"></i></a>

                                                                    </td>

                                                                    <td style="display: flex; justify-content: center; margin-bottom: 10px;">

                                                                        <!-- <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a> -->
                                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}"  data-attachments="{{ $cate->ATTACHMENTS }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}" data-state="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-edit"></i></a>
                                                                      @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                      <a class="btn-action exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}"  data-attachments="{{ $cate->ATTACHMENTS }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}" data-state="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach"><i class="fa fa-edit"></i></a>
                                                                    @endif
                                                                @endif

                                                                        @if ($insuranceProduct->count() == 0)

                                                                        <a class="btn-action btn-delete delete_product" id="{{$cate->id}}" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                        @else
                                                                         <a class="btn-action btn-delete " href="#" data-toggle="modal" data-target="#UserrightsModaldelete"style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                        
                                                                        @endif

                                                                    </td>

                                                                </tr>

                                                                <div style="display:none;">

                                                                    <b>Product Name:</b>

                                                                    {{ ucwords($cate->productname) }}<br>

                                                                    <b>Country:

                                                                    </b>{{ ucwords($cate->country) }}<br>

                                                                    <div>

                                                                        <b>State: </b>

                                                                        @foreach ($state_list as $key => $slist)

                                                                        <span>

                                                                            {{ $slist->state_code }}

                                                                            @if (++$key != count($state_list))

                                                                            ,

                                                                            @endif

                                                                        </span>

                                                                        @endforeach

                                                                    </div>

                                                                    <div class="col-md-1">
                                                                    @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                        <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a>
                                                                        @else
                                                                       @if($userrights->emp_edit_product_rights=='1')
                                                                       <a class="btn-action btn-info exampleModalProduct" data-toggle="modal" data-productName="{{ $cate->productname }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Commercial" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                        </a>
                                                                       @endif
                                                                       @endif
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this subcategory')) {event.preventDefault();document.getElementById('delete-id-{{ $pro->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $pro->id) }}"><i class="fa fa-trash"></i></a>

                                                                    </div>

                                                                </div>

                                                    </div>



                                                    <!--                                                <div class="col-md-12 col-sm-12 col-xs-12">

                                                    <form>

                                                        <div class="stateEditList" id="stateEditList{{ $key }}" style="width:100%;display:none;">

                                                            

                                                        <div class="col-md-2">

                                                                    <a class="btn-action btn-info"><i class="fa fa-edit" ></i></a>

                                                                    <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this subcategory')) {event.preventDefault();document.getElementById('delete-id-{{ $pro->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $pro->id) }}"><i class="fa fa-trash" ></i></a>

                                                                </div>

                                                        </div>

                                                    </form>-->

                                                    <!--</div>-->

                                                    <!--</li>-->

                                                    @endif

                                                    @endforeach

                                                    </tbody>

                                                    </table>

                                                </div>
                                                <!--</ul>-->

                                                <!--<a class="btn btn-primary1 btn-block add_new_emp" data-request_id="{{ $pro->id }}">Add Subcategory</a> -->

                                                <!--<button type="button" class="btn btn-primary1 btn-block add_new_emp" data-request_id="{{ $pro->id }}">Add Subcategory</button>-->

                                                <!--<a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}">Delete Product</a> -->

                                            </div>

                                        </div>

                                    </div>

                                </div><!-- panel-group -->
                                @endif
                                @endforeach

                            



                                <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button style="position: absolute;right: 6px;" type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-group">

                                                        <label for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control" id="newopt5" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="" name="newopt6" placeholder="Enter Subcategory Name">

                                                    </div>

                                                    <button type="button" class="btn btn-primary1" id="addopt43">Add4</button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="modal fade" id="exampleModal22" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="exampleModalLabel" style="font-weight:600">Add Industry </h5>
                                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body" style="width:100%;">

                                        <form action="{{route('add_industry.addtitles')}}" method="post" id="ajaximage3" enctype="multipart/form-data" id="industry_names">

                                            {{ csrf_field() }}

                                            <div class="form-group" style="margin-top:5px;">

                                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                                    <label for="industry_name">Industry Name <span class="star-required"></span></label>

                                                </div>

                                                <div class="col-md-7" style="margin-top:5px;">

                                                    <input type="text" class="form-control " id="industry_name" name="industry_name" placeholder="Enter Industry Name" required>

                                                    <div class="nameError" role="alert" style="display: none; color: #fb3b37; border-color: #fb3b37; font-weight: 700;">

                                                    </div>
                                                    

                                                </div>
                                                <div class="col-lg-1 purchase_estimate_date-asteriskindustry_name error" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                                            </div>

                                            <div class="form-group" style="margin-top:5px;">

                                                <div class="col-md-4" style="margin-top:5px;text-align:right">

                                                    <label for="productname">Industry Icon</label>

                                                </div>

                                                <div class="col-md-7" style="margin-top:5px;">

                                                    <input type="file" class="form-control" id="industry_icon" name="industry_icon" placeholder="Icon">

                                                </div>

                                            </div>

                                            <div class="form-group">

                                                <div class="col-md-12 col-md-offset-4" style="margin-top: 5px;">
                                                    <div class="btn-box">
                                                        <ul>
                                                            <li><button type="submit" class="btn primary1 btn_new_save" style="width: 78px; padding:0px !important; height:26px !important">Save</button></li>
                                                            <li><a data-dismiss="modal" class="btn btn_new_cancel" style="width: 78px !important; height:26px !important; padding:0px !important;margin-left:0 !important;"> Cancel </a></li>
                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Personal') active in @endif @endif" id="Personal">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">


                                <div class="panel panel-default industry_modal">Insurance Product List

                                </div>

                                @foreach ($product as $pro)
                                @if($pro->productname != "Bond")

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title" style="position:relative;">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <span> <a class="btn btn-primary1 btn-block delete_product" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;box-shadow: none !important;right: 0px;z-index: 3;top: 2px; border:none;background: transparent;"><i class="fa fa-trash " style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;font-size: 19px !important;margin-left: -7px;"></i></a></span>

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">
                                         <div class="col-md-12 col-sm-12 col-xs-12" style="position: relative;">
                                            <div class="text-right" style="position: absolute;right: 15px;top: 2px;z-index: 1;">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleModal{{ $pro->id }}"style="margin-right: 0;">Add Subcategory</a>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered personaltable" id="personaltable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>

                                            {{-- <a href="#" class="btn btn-primary1 btn-block add_new_emp" data-toggle="modal" data-target="#exampleModal{{ $pro->id }}">Add

                                                Subcategory2</a> --}}

                                            <!--<a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}">Delete Product</a> -->
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                @endif
                                @endforeach

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="headingOne">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">

                                                <i class=""></i>

                                                Bond

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapseOne1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">

                                        <div class="panel-body accordion-body">

                                            <form role="form" method="post" class="" id="ProductAddForm1" action="{{ route('empproduct.store') }}">

                                                {{ csrf_field() }}

                                                <div class="prod_tabs_main">

                                                    <div class="prod_tabs" style="display: flex;align-items: center;">

                                                        <div class="prod_tab prod_state_main">

                                                            <label>State</label>

                                                            <select id="states" name="state" class="form-control" placeholder="State" onChange="statlist()">

                                                                <option value="AK">AK</option>

                                                                <option value="AS">AS</option>

                                                                <option value="AZ">AZ</option>

                                                                <option value="AR">AR</option>

                                                                <option value="CA">CA</option>

                                                                <option value="CO">CO</option>

                                                                <option value="CT">CT</option>

                                                                <option value="DE">DE</option>

                                                                <option value="DC">DC</option>

                                                                <option value="FM">FM</option>

                                                                <option value="FL">FL</option>

                                                                <option value="GA" selected>GA</option>

                                                                <option value="GU">GU</option>

                                                                <option value="HI">HI</option>

                                                                <option value="ID">ID</option>

                                                                <option value="IL">IL</option>

                                                                <option value="IN">IN</option>

                                                                <option value="IA">IA</option>

                                                                <option value="KS">KS</option>

                                                                <option value="KY">KY</option>

                                                                <option value="LA">LA</option>

                                                                <option value="ME">ME</option>

                                                                <option value="MH">MH</option>

                                                                <option value="MD">MD</option>

                                                                <option value="MA">MA</option>

                                                                <option value="MI">MI</option>

                                                                <option value="MN">MN</option>

                                                                <option value="MS">MS</option>

                                                                <option value="MO">MO</option>

                                                                <option value="MT">MT</option>

                                                                <option value="NE">NE</option>

                                                                <option value="NV">NV</option>

                                                                <option value="NH">NH</option>

                                                                <option value="NJ">NJ</option>

                                                                <option value="NM">NM</option>

                                                                <option value="NY">NY</option>

                                                                <option value="NC">NC</option>

                                                                <option value="ND">ND</option>

                                                                <option value="MP">MP</option>

                                                                <option value="OH">OH</option>

                                                                <option value="OK">OK</option>

                                                                <option value="OR">OR</option>

                                                                <option value="PW">PW</option>

                                                                <option value="PA">PA</option>

                                                                <option value="PR">PR</option>

                                                                <option value="RI">RI</option>

                                                                <option value="SC">SC</option>

                                                                <option value="SD">SD</option>

                                                                <option value="TN">TN</option>

                                                                <option value="TX">TX</option>

                                                                <option value="UT">UT</option>

                                                                <option value="VT">VT</option>

                                                                <option value="VI">VI</option>

                                                                <option value="VA">VA</option>

                                                                <option value="WA">WA</option>

                                                                <option value="WV">WV</option>

                                                                <option value="WI">WI</option>

                                                                <option value="WY">WY</option>

                                                            </select>

                                                            @if ($errors->has('state'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('state') }}</strong>

                                                            </span>

                                                            @endif

                                                        </div>

                                                        <div class="prod_tab prod_type {{ $errors->has('type_of_bond') ? ' has-error' : '' }}" id="div2" style="position: relative;">

                                                            <label>Type of Bond Category</label>

                                                            <?php

                                                            $typesofbonds = DB::table('typeofbonds')->get();

                                                            ?>

                                                            <select id="type_of_bond1" name="type_of_bond" class="form-control" placeholder="Type of Category">

                                                                <option value="">Select</option>

                                                                <?php

                                                                if (!empty($typesofbonds))

                                                                    foreach ($typesofbonds as $key) {

                                                                ?>

                                                                    <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                <?php



                                                                    }

                                                                ?>

                                                            </select>

                                                            <div class="col-lg-1 purchase_estimate_date-asterisktype_of_bond1 error" style="color:red;padding: 0px;position: absolute;top: 24px;right: -11%;"> <i class="fa fa-asterisk "></i> </div>


                                                            <input type="hidden" name="bond_category" value="personal">



                                                            @if ($errors->has('type_of_bond'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('type_of_bond') }}</strong>

                                                            </span>

                                                            @endif





                                                        </div>

                                                        <div class="col-md-2" style="padding-top: 29px;padding-left: 27px;">

                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbond" class="redius btn btn-primary"><i class="fa fa-plus"></i></a>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>

                                                        <script>
                                                            $(document).ready(function() {

                                                                // Obtain hash value from the url

                                                                var hash = window.location.hash;

                                                                //  console.log(hash);

                                                                // Try to find a nav-tabs with the hash

                                                                var hashNavLink = $('.nav-tabs[href="' + hash + '"]');

                                                                /* if (hash.split('#')[1] == 'Commercial') {

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Commercial').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Personal') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Personal').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Life') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Health').removeClass('active in');

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Life').addClass('active in');

                                                                } else if (hash.split('#')[1] == 'Health') {

                                                                    $('#Commercial').removeClass('active in');

                                                                    $('#Personal').removeClass('active in');

                                                                    $('#Life').removeClass('active in');

                                                                    $('#Health').addClass('active in');

                                                                } */

                                                                // If there is no link with the hash, take default link

                                                                if (hashNavLink.length === 0) {

                                                                    hashNavLink = $('.nav-tabs[href="#Commercial"]');

                                                                }

                                                                hashNavLink.addClass('active in');

                                                            });

                                                            $('.stateEdit').click(function() {

                                                                var dataId = $(this).data('id');

                                                                $('#stateEditList' + dataId).show();

                                                                //        $('#stateEdit'+dataId).hide();

                                                            });

                                                            $.ajaxSetup({

                                                                headers: {

                                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                                                }

                                                            });



                                                            $('#addopt').click(function() { //alert();

                                                                var typeofbond = $('#typeofbond').val();

                                                                if (typeofbond == '') {

                                                                    alert('Please enter something!');

                                                                    return;

                                                                }

                                                                //check if the option value is already in the select box

                                                                $('#type_of_bond option').each(function(index) {

                                                                    if ($(this).val() == typeofbond) {

                                                                        alert('Duplicate option, Please enter new!');

                                                                        $('#typeofbond').val('');

                                                                    }

                                                                })

                                                                $.ajax({

                                                                    type: "post",

                                                                    url: "{!! route('typeofbonds.bonds') !!}",

                                                                    dataType: "json",

                                                                    data: 'typeofbond=' + typeofbond,

                                                                    success: function(data) {

                                                                        alert('Successfully Add');

                                                                        $('#type_of_bond').append('<option value=' + typeofbond + '>' + typeofbond +

                                                                            '</option>');

                                                                        $("#div").load(" #div > *");

                                                                        $("#typeofbond").val('');

                                                                    },

                                                                });

                                                                $('#Addtypeofbond').modal('hide');

                                                                //window.location.reload(true);

                                                            });



                                                            $.ajaxSetup({

                                                                headers: {

                                                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                                                }

                                                            });
                                                        </script>

                                                        <div class="prod_tab prod_obilgee_name  {{ $errors->has('obilgee_name') ? ' has-error' : '' }}" id="div5" style="position: relative;">

                                                            <label>Type of Bond</label>

                                                            <?php
                                                            $obilgee_name = DB::table('product_bond')->where('bond_category', 'personal')->get();
                                                            $subcategory = [];
                                                            foreach ($obilgee_name as $key2 => $obilgee_value) {

                                                                $subcategory[] = $obilgee_value->obilgee_name;
                                                            }
                                                            $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                                            ?>

                                                            <select id="obilgee_name1" name="obilgee_name" class="form-control" placeholder="Obilgee Name">

                                                                <option value="">Select</option>

                                                                <?php

                                                                if (!empty($typeofbonds_names))

                                                                    foreach ($typeofbonds_names as $key) {
                                                                        if (in_array($key->name, $subcategory)) {
                                                                        } else {

                                                                ?>

                                                                        <option value="{{ $key->name }}">{{ $key->name }}</option>

                                                                <?php
                                                                        }
                                                                    }

                                                                ?>

                                                            </select>

                                                            <div class="col-lg-1 purchase_estimate_date-asteriskobilgee_name1 error newobligname rewwqf" style="color:red;padding: 0px;position: absolute;top: 24px;right: -11%;"> <i class="fa fa-asterisk "></i> </div>

                                                            @if ($errors->has('obilgee_name'))

                                                            <span class="help-block">

                                                                <strong>{{ $errors->first('obilgee_name') }}</strong>

                                                            </span>

                                                            @endif



                                                        </div>

                                                        <div class="col-lg-2 col-md-2 seconcate" style="display: flex;">
                                                                    
                                                            <a href="" data-toggle="modal" data-target="#Addtypeofbondname" class="redius btn btn-primary"><i class="fa fa-plus"></i></a>

                                                            <a href="" data-toggle="modal" data-target="#typeofbondsnameModal" class="redius btn btn-primary"><i class="fa fa-minus"></i></a>

                                                        </div>



                                                        <div class="prod_adds prod_addsnew" style="margin-top: 29px;">

                                                        @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @else
                                                            @if($userrights->emp_add_product_rights=='1')
                                                            <button type="submit" id="add_row1" class="btn btn-primary add_new_emp">ADD</button>
                                                            @endif
                                                        @endif

                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                            <div class="col-md-12 col-sm-12 col-xs-12">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered personaltable" id="sampleTable3s1">

                                                        <thead>

                                                            <tr>
                                                                <th style="width:1px !important;">No</th>
                                                                <th style="width:1px !important;">State</th>

                                                                <th>Type of Bond Category</th>

                                                                <th>Type of Bond</th>

                                                                <!--<th>Telephone</th>-->

                                                                <!--<th>Commission Rate</th>-->

                                                                <th>Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>
                                                            <?php

                                                            $inbod = DB::table('insurance_bond')->get();
                                                            $bonddat = [];
                                                            foreach ($inbod as $key => $value) {
                                                                $bonddat[] = $value->product_bond_id;
                                                            }

                                                            $p = 1;
                                                            ?>
                                                            @foreach ($bond_personal as $prod)

                                                            <tr>
                                                                <td>{{$p}}</td>
                                                                <td>{{ $prod->state }}</td>

                                                                <td>{{ $prod->type_of_bond }}</td>

                                                                <td>{{ $prod->obilgee_name }}</td>

                                                                <!--<td>{{ $prod->telephone }}</td>-->

                                                                <!--<td>{{ $prod->commission_rate }} %</td>-->

                                                                <td style="text-align:center">
                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <a class="btn-action btn-view-edit" style="background:transparent" href="javascript:void(0)" onclick="getBond({{ $prod->id }})" data-id="{{ $prod->id }}"><i class="fa fa-edit"></i></a>
                                                                    @endif
                                                                    @endif
                                                                    <?php

                                                                    if (in_array($prod->id, $bonddat)) {
                                                                    } else {
                                                                    ?>
                                                                        <a class="btn-action btn-delete" onclick="if(confirm('Are you sure, You want to delete this record'))

                                                                                  {event.preventDefault();document.getElementById('delete-id-{{ $prod->id }}').submit();} else{event.preventDefault();}" href="{{ route('empproduct.destroy', $prod->id) }}"><i class="fa fa-trash"></i></a>

                                                                        <form action="{{ route('empproduct.destroy', $prod->id) }}" method="post" style="display:none" id="delete-id-{{ $prod->id }}">

                                                                            {{ csrf_field() }} {{ method_field('DELETE') }}

                                                                        </form>
                                                                    <?php } ?>
                                                                </td>

                                                            </tr>
                                                            <?php
                                                            $p++;
                                                            ?>
                                                            @endforeach

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                            <!--                        <div class="form-tab-button">

                <div class="col-md-7 col-md-push-4">

                <div class="row">

                <div class="col-md-3">

                <button type="button" class="btn_new_save">Save</button>

                </div>

                <div class="col-md-3">

                <button type="button" class="btn_new_cancel">Cancel</button>

                </div>

                </div>

                </div>

                </div>-->

                                        </div>

                                    </div>

                                </div>



                                <div class="modal fade" id="exampleModal{{ @$pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add<button type="button" style="position: absolute;right: 6px;" class="close" data-dismiss="modal" aria-label="Close">

                                                        <span aria-hidden="true">&times;</span>

                                                    </button></h4>



                                            </div>

                                            <div class="modal-body form-inline" style="width:100%;">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <input type="hidden" class="form-control" id="newopt4" value="" name="newopt4" placeholder="Enter Subcategory Name">

                                                    <div class="form-inline col-sm-12">

                                                        <label for="productname" style="padding-top: 6px;"  class="col-md-4">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt3" id="newopt3" name="newopt3" placeholder="Enter Subcategory Name">

                                                        <div class="col-md-4">

                                                            <button type="button" class="btn btn-primary1 " onclick="addCategory('{{ @$pro->id }}');">Add</button>

                                                        </div>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div><!-- panel-group -->

                        </div>

                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Life') active in @endif @endif" id="Life">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default industry_modal">Insurance Product List

                                </div>

                                @foreach ($product2 as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <span> <a class="btn btn-primary1 btn-block delete_product" id="{{ $pro->id }}" style="position: absolute;width: 27px;height: 27px;right: -8px;z-index: 3;top: 11px; border:none;background: transparent;box-shadow: none !important;padding: 0;display: inline-block;">
                                                    <i class="fa fa-trash " style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;font-size: 19px !important;margin-left: -7px;"></i></a>

                                                </span>

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body" style="position: relative;">
                                            <div class="text-right" style=" position: absolute; right: 10px;top: 8px; z-index: 1;">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleLifeModal{{ $pro->id }}">Add Subcategory</a>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personaltable" id="personallifetable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            


                                        </div>

                                    </div>

                                </div>

                                <div class="modal fade" id="exampleLifeModal{{ $pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                                    <div class="modal-dialog" role="document">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button style="position: absolute;right: 6px;" type="button" class="close" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-inline col-sm-12">

                                                        <label class="col-md-5" style="padding-top: 6px;"  for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt6" id="newopthelth{{$pro->id}}" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="{{ $pro->id }}" name="newopt6" placeholder="Enter Subcategory Name">

                                                    <div class="col-md-1">
                                                    <button type="button" class="btn btn-primary1" onclick="addCategoryLife('{{ $pro->id }}');">Add</button>
                                                    </div>

                                                    </div>


                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                            </div><!-- panel-group -->

                        </div>

                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Annuity') active in @endif @endif" id="Annuity">

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default industry_modal">Annuity Product list

                                </div>

                                @foreach ($annuity_products as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ $pro->id }}" aria-expanded="true" aria-controls="collapse-{{ $pro->id }}">

                                                {{ ucwords($pro->productname) }}

                                                <span> <a class="btn btn-primary1 btn-block delete_annuity" id="{{ $pro->id }}" style="position: absolute;width: 27px;height: 27px;right: 0px;z-index: 3;top: -10px;border:none;background: transparent;box-shadow: none !important;padding: 0;display: inline-block;"><i class="fa fa-trash " style="margin: 0;

                                                  font-size: 19px !important"></i></a>

                                                </span>

                                            </a>

                                        </h4>

                                    </div>

                                    <div id="collapse-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">

                                        
                                            <div class="col-md-12 col-sm-12 col-xs-12" style="position: relative;">
                                                 <div class="text-right" style="position: absolute;right: 15px;top: 10px;">
                                                <a href="#" class="btn btn-primary add_new_emp" data-toggle="modal" data-target="#exampleAnnuityModal1{{ $pro->id }}">Add Subcategory</a>
                                            </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered personaltable" id="personalannuitytable-{{ $pro->id }}">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Category</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php $p = 1; ?>
                                                            @foreach ($category as $cate)
                                                                @if ($cate->product_id == $pro->id)
                                                                    <tr>
                                                                        <td>{{ $p }}</td>
                                                                        <td>{{ ucwords($cate->categoryname) }}</td>
                                                                        <td style="text-align: center;">
                                                                            <a class="btn-action btn-delete delete" id="{{ $cate->id }}" style="color: white">
                                                                                <i class="fa fa-trash" style="font-size: 19px;"></i>
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <?php $p++; ?>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                           
                                            
                                            <!--<a class="btn btn-primary1 btn-block delete_cat" id="{{ $pro->id }}">Delete Product</a> -->

                                        </div>

                                    </div>

                                </div>
                                 <div class="modal fade" id="exampleAnnuityModal1{{ $pro->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                
                                    <div class="modal-dialog" role="document" style="max-width:600px;">

                                        <div class="modal-content">

                                            <div class="modal-header">

                                                <h4 class="modal-title" id="exampleModalLabel">Subcategory Add</h4>

                                                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                                                    <span aria-hidden="true">&times;</span>

                                                </button>

                                            </div>

                                            <div class="modal-body"style="width: 100%;">

                                                <form action="" method="post" id="ajax3">

                                                    {{ csrf_field() }}

                                                    <div class="form-inline col-sm-12   ">

                                                        <label class="col-md-4" for="productname">Subcategory Name</label>

                                                        <input type="text" class="form-control col-sm-6 newopt6" id="newAnnuity{{$pro->id}}" name="newopt5" placeholder="Enter Subcategory Name">

                                                        <input type="hidden" class="form-control" id="newopt6" value="{{ $pro->id }}" name="newopt6" placeholder="Enter Subcategory Name">

                                                        <div class="col-md-2">
                                                            <button type="button" class="btn btn-primary" onclick="addCategoryAnnuity('{{ $pro->id }}');">Add</button>
                                                        </div>
                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                                

                                @endforeach
                                

                            </div>

                        </div>



                        <div class="tab-pane fade @if(isset($producttype_val12)) @if($producttype_val12=='Health') active in @endif @endif" id="Health">

                            <div class="top-title">

                                <div class="panel panel-default industry_modal">Insurance Product List</div>
                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                <a href="javascript:void(0)" data-target="#exampleModal22new" class="btn btn-primary add-industry" data-toggle="modal" style="">Add Type</a>
                                @else
                                @if($userrights->emp_add_product_rights=='1')
                                <a href="javascript:void(0)" data-target="#exampleModal22new" class="btn btn-primary add-industry" data-toggle="modal" style="">Add Type</a>
                                @endif
                                @endif
                            </div>

                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                
                                <?php

                                $helthcategory = DB::table('helthcategory')->orderBy('name', 'asc')->get();
                                ?>
                                @foreach ($helthcategory as $pro)

                                <div class="panel panel-default">

                                    <div class="panel-heading" role="tab" id="heading-{{ $pro->id }}">

                                        <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsehelth-{{ $pro->id }}" aria-expanded="true" aria-controls="collapsehelth-{{ $pro->id }}">

                                                {{ ucwords($pro->name) }}

                                            </a>

                                            @if ($insuranceProductIndustry->count() == 0)

                                            <span>
                                                                                                                          
                                                <a class="btn btn-primary1 btn-block delete_cathelth" id="{{ $pro->id }}" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                            </span>
                                            @else
                                            <a class="btn btn-primary1 btn-block " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="position: absolute;width: 20px;height: 40px;right: -8px;z-index: 3;top: -5px;border:none;background: transparent;box-shadow: none !important;"><i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%;margin-left: -20px;margin-top: 9px;font-size: 19px !important"></i></a>

                                            @endif

                                        </h4>

                                    </div>

                                    <div id="collapsehelth-{{ $pro->id }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ $pro->id }}">

                                        <div class="panel-body">

                                            <!--<ul id="ul" style="list-style-type: none;">-->

                                            <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0px;">

                                                <div class="table-responsive">

                                                    <table class="table table-bordered dataTable no-footer" id="healthindivisual">

                                                        <thead>

                                                            <tr role="row">

                                                                <th style="min-width: 250px;">Health Product Name</th>

                                                                <th style="width:25%;">Country</th>

                                                                <th style="width:25%;">Type</th>
                                                                <th style="width:25%;">State</th>


                                                                <th style="width:13%;" class="noExport">Action

                                                                </th>

                                                            </tr>

                                                        </thead>

                                                        <tbody>

                                                            @foreach ($product3 as $key => $cate)

                                                            @if ($cate->product_subtype == $pro->id)

                                                            <?php

                                                            $state_list = DB::table('product_state_master')

                                                                ->where('product_id', $cate->id)

                                                                ->get();

                                                            $insuranceProduct = DB::table('insurance_product')

                                                                ->where('product_id', $cate->id)

                                                                ->get();

                                                            ?>

                                                            <!--<li class="div-flex" style="padding-top:10px !important;">-->



                                                            <tr class="odd">

                                                                <td>{{ ucwords($cate->productname) }}</td>

                                                                <td style="text-align:center;">

                                                                    {{ ucwords($cate->country) }}
                                                                </td>

                                                                <td style="text-align:center;">

                                                                    @if($cate->product_type=='aca')
                                                                    ACA (Health Care)
                                                                    @else
                                                                    General
                                                                    @endif
                                                                </td>
                                                                <td style="text-align:center;">

                                                                    <a class="btn-action" data-toggle="popover" title="State" data-placement="top" data-content="@foreach ($state_list as $key => $slist){{ $slist->state_code }}@if (++$key != count($state_list)), @endif @endforeach" style="cursor: pointer;"><i class="fa fa-eye"></i></a>

                                                                </td>
                                                                <td style="width:13%;padding: 5px;text-align: center;">
                                                                @if(isset($userrights->sameasadminallrights) && $userrights->sameasadminallrights=='1')
                                                                    <a class="btn-action exampleModalProduct" style="display: inline-block;" data-toggle="modal"  data-attachments="{{ $cate->ATTACHMENTS }}" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                    </a>
                                                                    @else
                                                                    @if($userrights->emp_edit_product_rights=='1')
                                                                    <a class="btn-action exampleModalProduct" style="display: inline-block;" data-toggle="modal"  data-attachments="{{ $cate->ATTACHMENTS }}" data-productName="{{ $cate->productname }}" data-productCapacity="{{ $cate->product_capacity }}" data-countryName="{{ $cate->country }}" data-id="{{ $cate->id }}" data-industryId="{{ $pro->id }}" data-industryName="{{ $pro->name }}" data-productType="Health" data-productType="{{$cate->product_type}}" data-productsubtype="{{$cate->product_type}}" data-productsubyear="{{$cate->industry_year}}" data-product_subtype="{{$cate->product_subtype}}" data-target="#exampleModalProductUpdate" id="stateEdit{{ $key }}" data-product_image="{{ $cate->product_image }}" data-plan_brochure="{{ $cate->plan_brochure }}" data-display_home="{{ $cate->displayinhome }}" data-id="{{ $key }}"><i class="fa fa-edit"></i>

                                                                    </a>
                                                                    @endif
                                                                    @endif
                                                                    @if ($insuranceProduct->count() == 0)

                                                                    <a class="btn-action btn-delete delete_product" id="{{$cate->id}}" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                    @else
                                                                    <a class="btn-action btn-delete " href="#" data-toggle="modal" data-target="#UserrightsModaldelete" style="background:transparent;"><i class="fa fa-trash"></i></a>
                                                                    
                                                                    @endif

                                                                </td>

                                                            </tr>
                                                            @endif

                                                            @endforeach

                                                </div>
                                                </tbody>

                                                </table>




                                            </div>
                                        </div>

                                    </div>

                                </div>


                            </div>



                            @endforeach

                        </div><!-- panel-group -->

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

</div>

</div>



<div class="modal fade" id="Addtypeofbond1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document"style="max-width: 600px;">

        <div class="modal-content">

            <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Category</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="clearfix"></div>

            <div class="modal-body" style="width:100%">

                <form action="#" method="post" name="typeofcommercialbond_ajax" id="typeofcommercialbond_ajax">

                    {{ csrf_field() }}
                    <div class="col-md-11">
                        <input type="text" id="typeofbond" name="typeofbond" class="form-control" placeholder="Enter Type of Category" />
                    </div>
 
                    <div class="col-lg-1 purchase_estimate_date-asterisktypeofbond error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    <span id="typeofcategory_error" style="display:none;color:red">This field is required!</span>

                    <div class="form-tab-button" style="margin-bottom: 0px;">

                        <div class="btn-box">
                            <ul>
                                <li><input type="button" class="btn_new_save sbtn" id="addopt1" name="submit" value="Save"></li>
                                <li><a data-dismiss="modal" class="btn_new_cancel cbtn" onclick="reset_typeofcommercialbond_ajax()"> Cancel</a></li>
                            </ul>
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<div class="modal fade" id="typeofbondsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" active>

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header icon-header" >

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Category</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="modal-body" style="width:100%">

                <div class="curency curency_ref" id="div">

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="table-responsive">

                            <table class="table table-bordered" id="sampleTable3categroy">

                                <thead>

                                    <tr>
                                        <th>Type of Category</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($typesofbonds as $cur)

                                    <tr>
                                        <td>
                                            <div id="cur_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">

                                                    <!-- <input type="text" name="$cur->name" value="{{ $cur->name }}" readonly> -->
                                                    <form action="{{ route('updateProductBondcategory') }}" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;">
                                                        {{ csrf_field() }}
                                                        <div class="input-container">
                                                            <input type="hidden" id="editInput_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                                            <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                                            <input type="text" id="editInput_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                                            <input type="submit" name="Save" value="Save">
                                                        </div>
                                                    </form>
                                                    {{ $cur->name }}

                                                    <a class="deletetypeofbond" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->name }}"><span class="pull-right">

                                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                                    <span class="pull-right">

                                                        <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                        <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                    </span>

                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!--@foreach ($typesofbonds as $cur)

                            <div id="cur_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">

                                   
                                    <form action="{{ route('updateProductBondcategory') }}" method="post" name="typeofcommercialbond_ajax" id="editInput_{{$cur->id}}" style="display: none;">
                                    {{ csrf_field() }}
                                    <div class="input-container" >
                                    <input type="hidden" id="editInput_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                    <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                        <input type="text" id="editInput_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                        <input type="submit" name="Save" value="Save">
                                    </div>
                                </form>
                                   {{ $cur->name }}

                                        <a class="deletetypeofbond" style="color:#000;" id="{{ $cur->id }}"  data-name="{{ $cur->name }}"><span class="pull-right">

                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span></a>
                                    <span class="pull-right">

                                   
                                    <i class="fa fa-pencil btn btn-primary removeButton" data-id="{{$cur->id}}"  style="padding: 6px!important; cursor: pointer;"></i>
                                </span>

                                </div>

                            </div>

                        @endforeach-->


                </div>

                <div class="form-tab-button">

                    <div class="btn-box">
                        <ul>
                            <li><a data-dismiss="modal" class="btn_new_cancel"> Cancel </a></li>
                        </ul>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>




<div class="modal fade" id="Addtypeofbondname" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="max-width:600px">

        <div class="modal-content">

            <div class="modal-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <form action="" method="post" name="typeofbondname_ajax" id="typeofbondname_ajax">

                {{ csrf_field() }}

                <div class="modal-body" style="width:100%">
                    <div class="col-md-11">
                        <input type="text" id="typeofbondname" name="typeofbondname" class="form-control" placeholder="Enter Type of Bond" />
                    </div>

                    <div class="col-lg-1 purchase_estimate_date-asterisktypeofbondname error input-group" style="color:red;padding: 0px;"> <i class="fa fa-asterisk "></i> </div>

                    <span id="typeofbondname_error" style="display:none;color:red">This field is required!</span>

                    <div class="form-tab-button" style="margin-top:5px; margin:0;">
                        <div class="btn-box">
                            <ul>
                                <li><input type="button" class="btn_new_save sbtn" id="add_opt_bname" name="submit" value="Save"></li>
                                <li><a data-dismiss="modal" class="btn_new_cancel cbtn" onclick="reset_typeofbondname_ajax()"> Cancel</a></li>
                            </ul>
                        </div>
                    </div>

                </div>

            </form>

        </div>

    </div>

</div>



<div class="modal fade" id="typeofbondsnameModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <div class="modal-header icon-header" style="">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="text-align:center;">Type of Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

                </button>

            </div>

            <div class="modal-body" style="width:100%">

                <div class="curency curency_ref" id="div">

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="table-responsive">

                            <table class="table table-bordered" id="sampleTable3categroybond">

                                <thead>

                                    <tr>
                                        <th>Type of Bond</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach ($typeofbonds_names as $cur)
                                    <tr>
                                        <td>
                                            <div id="cur1_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                                    <form action="{{ route('updateProductBond') }}" method="post" name="typeofcommercialbond_ajax" id="editInputbond_{{$cur->id}}" style="display: none;">
                                                        {{ csrf_field() }}
                                                        <div class="input-container">
                                                            <input type="hidden" id="editInputbond_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                                            <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                                            <input type="text" id="editInputbond_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                                            <input type="submit" name="Save" value="Save">
                                                        </div>
                                                    </form>

                                                    {{ $cur->name }}

                                                    <a class="deletetypeofbondname" style="color:#000;" id="{{ $cur->id }}" data-name="{{ $cur->name }}"><span class="pull-right">

                                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span>

                                                    </a>
                                                    <span class="pull-right">

                                                        <!-- <i class="fa fa-pencil btn btn-primary" onclick="openForm()" style="padding:6px!important;"></i> -->
                                                        <i class="fa fa-pencil btn btn-primary removeButtonbond" data-id="{{$cur->id}}" style="padding: 6px!important; cursor: pointer;"></i>
                                                    </span>
                                                </div>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!--@foreach ($typeofbonds_names as $cur)

                            <div id="cur1_{{ $cur->id }}" class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid;background:#ffff99;">

                                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-bottom:5px;margin-top:5px">
                                <form action="{{ route('updateProductBond') }}" method="post" name="typeofcommercialbond_ajax" id="editInputbond_{{$cur->id}}" style="display: none;">
                                    {{ csrf_field() }}
                                    <div class="input-container" >
                                    <input type="hidden" id="editInputbond_{{$cur->id}}" name="id" value="{{ $cur->id }}" placeholder="Edit something...">
                                    <input name="editbond" value="{{ $cur->id }}" type="hidden" placeholder="" id="editbond" class="form-control">
                                        <input type="text" id="editInputbond_{{$cur->id}}" name="typesofbonds" value="{{ $cur->name }}" placeholder="Edit something...">
                                        <input type="submit" name="Save" value="Save">
                                    </div>
                                </form>

                                    {{ $cur->name }}

                                         <a class="deletetypeofbondname" style="color:#000;" id="{{ $cur->id }}"  data-name="{{ $cur->name }}"><span class="pull-right">

                                            <i class="fa fa-trash btn btn-danger" style="padding:6px!important;background: transparent;"></i></span>

                                    </a>
                                    <span class="pull-right">

                                  
                                    <i class="fa fa-pencil btn btn-primary removeButtonbond" data-id="{{$cur->id}}"  style="padding: 6px!important; cursor: pointer;"></i>
                                </span>
                                </div>

                            </div>

                        @endforeach-->

                </div>

                <div class="form-tab-button" style="margin-bottom: 0;">
                    <div class="btn-box">
                        <ul>
                            <li><a data-dismiss="modal" class="btn_new_cancel cbtn"> Cancel </a></li>
                        </ul>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<div id="editBond" class="modal fade" role="dialog">

    <div class="modal-dialog mod-w">



        <!-- Modal content-->

        <div class="modal-content note mod-w2">

            <div class="modal-header icon-header">

                <span class="pull-left col-md-4" style="font-weight:700;">&nbsp;</span>

                <h4 class="modal-title col-md-4" style="font-weight:700;">Edit Bond</h4>

                <span class="pull-right col-md-4" style="font-weight:700;text-align:right;">&nbsp;</span>

                <button type="button" class="close close-btn" data-dismiss="modal" style="position: absolute;float: right;right: 0;">×</button>

            </div>

            <form method="post" id="editBondForm">

                {{ csrf_field() }}

                <div class="modal-body">

                    <input name="editbondid" value="" type="hidden" placeholder="" id="editbondid" class="form-control">



                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 state-w">
                                    <label>State : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <select id="edit_bond_state" name="edit_bond_state" class="form-control" placeholder="State">

                                        <option value="AK">AK</option>

                                        <option value="AS">AS</option>

                                        <option value="AZ">AZ</option>

                                        <option value="AR">AR</option>

                                        <option value="CA">CA</option>

                                        <option value="CO">CO</option>

                                        <option value="CT">CT</option>

                                        <option value="DE">DE</option>

                                        <option value="DC">DC</option>

                                        <option value="FM">FM</option>

                                        <option value="FL">FL</option>

                                        <option value="GA">GA</option>

                                        <option value="GU">GU</option>

                                        <option value="HI">HI</option>

                                        <option value="ID">ID</option>

                                        <option value="IL">IL</option>

                                        <option value="IN">IN</option>

                                        <option value="IA">IA</option>

                                        <option value="KS">KS</option>

                                        <option value="KY">KY</option>

                                        <option value="LA">LA</option>

                                        <option value="ME">ME</option>

                                        <option value="MH">MH</option>

                                        <option value="MD">MD</option>

                                        <option value="MA">MA</option>

                                        <option value="MI">MI</option>

                                        <option value="MN">MN</option>

                                        <option value="MS">MS</option>

                                        <option value="MO">MO</option>

                                        <option value="MT">MT</option>

                                        <option value="NE">NE</option>

                                        <option value="NV">NV</option>

                                        <option value="NH">NH</option>

                                        <option value="NJ">NJ</option>

                                        <option value="NM">NM</option>

                                        <option value="NY">NY</option>

                                        <option value="NC">NC</option>

                                        <option value="ND">ND</option>

                                        <option value="MP">MP</option>

                                        <option value="OH">OH</option>

                                        <option value="OK">OK</option>

                                        <option value="OR">OR</option>

                                        <option value="PW">PW</option>

                                        <option value="PA">PA</option>

                                        <option value="PR">PR</option>

                                        <option value="RI">RI</option>

                                        <option value="SC">SC</option>

                                        <option value="SD">SD</option>

                                        <option value="TN">TN</option>

                                        <option value="TX">TX</option>

                                        <option value="UT">UT</option>

                                        <option value="VT">VT</option>

                                        <option value="VI">VI</option>

                                        <option value="VA">VA</option>

                                        <option value="WA">WA</option>

                                        <option value="WV">WV</option>

                                        <option value="WI">WI</option>

                                        <option value="WY">WY</option>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 type-w">
                                    <label>Type of Category : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <?php

                                    $typesofbonds = DB::table('typeofbonds')->get();

                                    ?>

                                    <select id="edit_type_of_bond" name="edit_type_of_bond" class="form-control" placeholder="Type of Bond">

                                        <option value="">Select</option>

                                        <?php

                                        if (!empty($typesofbonds))

                                            foreach ($typesofbonds as $key) {

                                        ?>

                                            <option value="{{ $key->name }}">{{ $key->name }}</option>

                                        <?php



                                            }

                                        ?>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-12 col-md-3 col-lg-3 type-w2">
                                    <label>Type of Bond : </label>
                                </div>

                                <div class="col-xs-12 col-md-9 col-lg-9">

                                    <?php

                                    $typeofbonds_names = DB::table('typeofbonds_names')->get();

                                    ?>

                                    <select id="edit_obilgee_name" name="edit_obilgee_name" class="form-control" placeholder="Type of Bond">

                                        <option value="">Select</option>

                                        <?php

                                        if (!empty($typeofbonds_names))

                                            foreach ($typeofbonds_names as $key) {

                                        ?>

                                            <option value="{{ $key->name }}">{{ $key->name }}</option>

                                        <?php



                                            }

                                        ?>

                                    </select>

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="form-tab-button" style="margin-bottom:0;">

                        <div class="col-md-12 col-md-offset-3">
                            <div class="btn-box">
                                <ul>
                                    <li><input type="button" class="btn_new_save" id="editBondInfo" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important"></li>
                                    <li><a data-dismiss="modal" class="btn_new_cancel mt-0" style="padding:0px !important; width:78px !important; height:26px !important"> Cancel </a></li>
                                </ul>
                            </div>

                            

                        </div>

                    </div>



                </div>

            </form>

        </div>

    </div>

    @else
    <h3 style="text-align: center;">You have no access. Please ask administrator.</h3>
    @endif  
    @endif

</div>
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
<div id="addproduct" class="modal" role="dialog">
    <div class="modal-dialog" style="width: 700px !important;">
        <!-- Modal content-->
        <div class="modal-content note">
            <div class="modal-header">
                <h4 class="modal-title modal-heading"> Add Product</h4>
                <button type="button" class="close close-btn" data-dismiss="modal">&times;</button>
            </div>
            <form action="" method="post" id="product_ajax" >

                {{ csrf_field() }}
                <div class="modal-body" style="display: flex;">
                
                    <div class="col-xs-12" style="">
                        <input type="text"  name="product_name" id="product_name" class="form-control"
                            placeholder="Product Full Name"  style="text-align: left;margin-left: 2px;">
                    </div> 
                    
                    <div class="col-xs-12" style="top: 6px;">
                        <input type="text"  name="product_shortname" id="product_shortname" class="form-control"
                            placeholder="Product Short Name"  style="text-align: left;margin-left: 2px;">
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
$nameofp =  DB::table('commercial_product')->orderby('productname','asc')->get();
@endphp
<div class="modal fade" id="listproduct" tabindex="-1" role="dialog" aria-labelledby="addmonthdpayment" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h4
                class="modal-title" id="exampleModalLabel" style="display: inline">Product Name</h4>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="servs1111">
                <table class="table table-bordered table-striped" id="productTable" style="width:543px;">
                    <thead>
                        <tr>
                            <th>Product Full Name</th>
                            <th>Product Short Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nameofp as $name)
                        <tr id="pert_title{{$name->id}}">
                            <td>{{ $name->productname }}</td>
                            <td>{{ $name->product_shortname }}</td>
                            <td style="text-align: center; vertical-align: middle;">
                            <div style="display: inline-flex; align-items: center;">
                                <a href="#" data-toggle="modal" data-target="#basicExampleModal2_update" class="basicExampleModal2_update"
                                data-id="{{ $name->id }}" data-periodname="{{ $name->productname }}" data-periodshortname="{{ $name->product_shortname }}">
                                    <i class="fa fa-edit button_white_color" style="font-size: 15px !important;"></i>
                                </a>
                                <a href="#" class="deleteproduct" data-id="{{ $name->id }}">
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
<div class="modal fade" id="basicExampleModal2_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document" style="width: 100%;max-width:600px;">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="exampleModalLabel" style="display: inline">Edit Product</h4>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form action="" method="post" id="update_product">
            {{csrf_field()}}
            <div class="modal-body" style="width:560px;">
            <input type="hidden" id="update_pid" name="update_pid"  class="form-control" value="" />
            <input type="text" id="update_p" name="update_p"  class="form-control" />
            <input type="text" id="update_shortp" name="update_shortp" class="form-control" style="margin-top: 6px;"/>
            
            </div>
            <div class="modal-footer">
            <div class="col-xs-12">
                <div class="button-box">
                <ul style="margin-top: 0;padding-left: 0;list-style: none;display: flex;justify-content: center;gap: 10px;">
                    <li>
                        <button type="button" id="" class="addopt2_updateproduct btn_new_save" style="margin: 0;">Save</button>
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

<script src="{{URL::asset('public/admincss/js/')}}/jquery.prefix-input.js"></script>
<script>
    function getBond(id) {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $.ajax({

            type: "post",

            url: "{{ route('empeditProductBondInfo') }}",

            data: {

                id: id

            },

            success: function(data) {

                $('#edit_bond_state').val(data['state']);

                $('#edit_type_of_bond').val(data['type_of_bond']);

                $('#edit_obilgee_name').val(data['obilgee_name']);

                $('#editbondid').val(data['id']);

                $('#editBond').modal('show');

            }

        });

    }



    function reset_typeofcommercialbond_ajax() {

        $('#typeofcategory_error').hide();

        $('#typeofbond').val('');

        $('#Addtypeofbond').modal('hide');

    }

    function reset_typeofbondname_ajax() {

        $('#typeofbondname_error').hide();

        $('#typeofbondname').val('');

        $('#Addtypeofbondname').modal('hide');

    }

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    
    
    $(document).on('click', '.deletetypeofbond', function() {

        var id = $(this).attr('id');

        var name = $(this).attr('data-name');

        if (confirm("Are you sure you want to Delete this data?")) {

            $.ajax({

                url: "{{ route('removebond.removebond1') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    // alert(data);

                    if (data)

                    {

                        $('#cur_' + id).remove();

                        $("#type_of_bond option[value='" + name + "']").detach();

                    } else

                    {

                        alert('Type of Category is already used! Can not delete!');

                    }



                }

            })

        } else {

            return false;

        }

    });

    $(document).on('click', '.deletetypeofbondname', function() {

        var id = $(this).attr('id');

        var name = $(this).attr('data-name');

        if (confirm("Are you sure you want to Delete this data?")) {

            $.ajax({

                url: "{{ route('removebond.removebondname') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    // alert(data);

                    if (data)

                    {

                        $('#cur1_' + id).remove();

                        $("#obilgee_name option[value='" + name + "']").detach();

                        $("#obilgee_name1 option[value='" + name + "']").detach();

                    } else

                    {

                        alert('Type of Bond is already used! Can not delete!');

                    }



                }

            })

        } else {

            return false;

        }

    });



    $(document).on('change', '#type_of_bond', function() {

        var id = $('#type_of_bond').val();

        //           alert(id);    

    });



    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

    });



    $('#add_opt_bname').click(function() { //alert();

        var typeofbondname = $('#typeofbondname').val();

        var typeofbond = $('#type_of_bond').val();

        if (typeofbondname == '') {

            $('#typeofbondname').focus();

            $('#typeofbondname_error').show();

            return;

        }

        //check if the option value is already in the select box

        $('#obilgee_name option').each(function(index) {

            if ($(this).val() == typeofbondname) {

                alert('Duplicate option, Please enter new!');

                $('#typeofbondname').val('');

            }

        })

        $.ajax({

            type: "post",

            url: "{!! route('emptypeofbondsname.bondsname') !!}",

            dataType: "json",

            data: {
                'typeofbond': typeofbond,
                'typeofbondname': typeofbondname
            },

            success: function(data) {

                alert('Successfully Add');
                window.location.reload(true);
                $('#obilgee_name').append('<option value=' + typeofbondname + '>' + typeofbondname +

                    '</option>');

                $('#obilgee_name1').append('<option value=' + typeofbondname + '>' + typeofbondname +

                    '</option>');

                $("#typeofbondsnameModal").load(" #typeofbondsnameModal > *");

                $("#typeofbondname").val('');

            },

        });

        $('#Addtypeofbondname').modal('hide');

        //window.location.reload(true);

    });
</script>

<script>
    $("#telephone").mask("(999) 999-9999");

    $("#zip").mask("99999");
</script>

<script>
    function statlist() {

        var cx = document.getElementById("state").value;

        $('#statebond').html('<option value="' + cx + '">' + cx + '</option>');

        //$('#address').val(cx);

    }
</script>

<script src="https://www.jqueryvalidation.org/files/dist/additional-methods.min.js"></script>

<script>
    $(function() {

        $('#ProductAddForm').validate({

            rules: {

                state: {

                    required: true

                },

                type_of_bond: {

                    required: true

                },

                obilgee_name: {

                    required: true

                }

            },

            messages: {

                state: {

                    required: "Please select atleast 1 state."

                },

                type_of_bond: {

                    required: "This field is required."

                },

                obilgee_name: {

                    required: "This field is required."

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });

        $('#ProductAddForm1').validate({

            rules: {

                state: {

                    required: true

                },

                type_of_bond: {

                    required: true

                },

                obilgee_name: {

                    required: true

                }

            },

            messages: {

                state: {

                    required: "Please select atleast 1 state."

                },

                type_of_bond: {

                    required: "This field is required."

                },

                obilgee_name: {

                    required: "This field is required."

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });



        $('#productEdit').validate({

            rules: {

                producttype: {

                    required: true,

                },

                newopt2: {

                    required: true,

                    remote: function() {

                        var name = $('#newopt2').val();

                        var type = $('#producttype').val();
                        
                        var industryname = $('#industryname').val();

                        if (name != '') {

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('product.productnameValidation')}}",

                                data: {

                                    name: name,

                                    type: type,

                                    industryname: industryname,

                                },

                                dataType: "json",

                                success: function(result, status, xhr) {

                                    if (result['name'] === name) {

                                        $('.ProductNameError').text('This Product name has already been taken.').show();

                                        $(':button[type="submit"]').prop('disabled', true);

                                    } else {

                                        $('.emailError').text('').hide();

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

                industryname: {

                    required: true,

                },

                'state[]': {

                    required: true,

                },

                product_image: {
                    maxsize: 2000000,

                }

            },

            messages: {

                producttype: {

                    required: "This field is required.",

                },

                newopt2: {

                    required: "This field is required.",

                },

                industryname: {

                    required: "This field is required.",

                },

                'state[]': {

                    required: "Please select atleast 1 state.",

                },

                product_image: {

                    maxsize: " Please choose Image less than 2MB",

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });

    });

    $(function() {

        $('#productAdd').validate({

            rules: {

                producttype: {

                    required: true,

                },

                newopt2: {

                    required: true,

                    remote: function() {

                        var name = $('#newopt2').val();

                        var type = $('#producttype').val();

                        var industryname = $('#industryname').val();

                        if (name != '') {

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('product.productnameValidation')}}",

                                data: {

                                    name: name,

                                    type: type,

                                    industryname: industryname,

                                },

                                dataType: "json",

                                success: function(result, status, xhr) {

                                    if (result['productname'] === name) {

                                        $('.ProductNameError').text('This Product name has already been taken.').show();

                                        $(':button[type="submit"]').prop('disabled', true);

                                    } else {

                                        $('.ProductNameError').text('').hide();

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                },

                industryname: {

                    required: true,

                },

                'state[]': {

                    required: true,

                },

                product_image: {

                    maxsize: 2000000,

                }

            },

            messages: {

                producttype: {

                    required: "This field is required.",

                },

                newopt2: {

                    required: "This field is required.",

                },

                industryname: {

                    required: "This field is required.",

                },

                'state[]': {

                    required: "Please select atleast 1 state.",

                },

                product_image: {


                    maxsize: " Please choose Image less than 2MB",

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });

        $('#editBondForm').validate({

            rules: {

                edit_bond_state: {

                    required: true

                },

                edit_type_of_bond: {

                    required: true

                },

                edit_obilgee_name: {

                    required: true

                }

            },

            messages: {

                edit_bond_state: {

                    required: "This field is required."

                },

                edit_type_of_bond: {

                    required: "This field is required."

                },

                edit_obilgee_name: {

                    required: "This field is required."

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });



    });



    $(document).ready(function() {



        $('#editBondInfo').click(function() {

            var valid = $('#editBondForm').valid();

            if (valid)

            {

                var editbondid = $('#editbondid').val();

                var edit_bond_state = $('#edit_bond_state').val();

                var edit_type_of_bond = $('#edit_type_of_bond').val();

                var edit_obilgee_name = $('#edit_obilgee_name').val();



                $.ajax({

                    url: "{{ route('updateProductBondInfo') }}",

                    type: "post",

                    data: {

                        state: edit_bond_state,

                        type_of_bond: edit_type_of_bond,

                        obilgee_name: edit_obilgee_name,

                        editbondid: editbondid,

                    },

                    dataType: "json",

                    success: function(response) {

                        $.ajax({

                            url: "{{ route('ajax-action') }}",

                            method: "POST",

                            data: {

                                message: "Bond updated successfully!"

                            },

                            success: function(response) {

                                // Reload the page after the Ajax request is successful

                                location.reload();

                            },

                            error: function(xhr, status, error) {

                                // Handle error if needed

                                console.error(xhr.responseText);

                            }

                        });





                    }

                });



            }

        });

        // Obtain hash value from the url

        var hash = window.location.hash;

        //  console.log(hash);

        // Try to find a nav-tabs with the hash

        var hashNavLink = $('.nav-tabs[href="' + hash + '"]');

        if (hash.split('#')[1] == 'state') {

            $('#country').removeClass('active');

            $('#state').addClass('active');

        }

        // If there is no link with the hash, take default link

        if (hashNavLink.length === 0) {

            hashNavLink = $('.nav-tabs[href="#country"]');

        }



        hashNavLink.addClass('active');


    });



    $(document).on("click", ".exampleModalProduct", function() {


        var productId = $(this).data('id');

        var productName = $(this).data('productname');

        var productCapacity = $(this).data('productcapacity');

        var productCountry = $(this).data('countryname');

        var productIndustryId = $(this).data('industryid');

        var productIndustryName = $(this).data('industryname');

        var productType = $(this).data('producttype');

        var product_image = $(this).data('product_image');

        var product_attachment = $(this).data('attachments');


        var productsubtype = $(this).data('productsubtype');
        var productsubyear = $(this).data('productsubyear');
        var product_subtypedemo = $(this).data('product_subtype');
        var plan_brochure = $(this).data('plan_brochure');
        var homepagedisplya = $(this).data('display_home');

        var state = $(this).data('state');

        if (productType == 'Health') {
          
            $("#product_typeedit").show();
            $("#industry_yearedit").show();
            $("#industry_yearedit").show();
            $("#product_subtypeedit").show();
            $('.plannameedit').show();
            $('.productnameedit').hide();
            $('.productCapacity').hide();
            $('.PlanSummaryedit').show();
            $('.productimages').hide();
            $('#plan_brochureedit').show();

            $('#displayinhomeedit').show();

            $('#industry_year1edit').val(productsubyear);
            $("#product_type2edit").val(productsubtype);
            $("#product_subtypeeditnew").val(product_subtypedemo);
            $("#displayinhome1editnew").val(homepagedisplya);


            $(".modal-body #old_plsbro_image").val(plan_brochure);



            //$(".modal-body #displayProductImage").show();

            //$(".modal-body #hrefProductImage").show();

            if (plan_brochure)

            {
                $(".modal-body #displayProductImagebrochureedit").attr('src', '<?= env('APP_URL') ?>' +

                    '/live/public/plan_brochure/pdf-logo.png');

                $(".modal-body #hrefProductImagebrochedit").attr('href', '<?= env('APP_URL') ?>' +

                    '/live/public/plan_brochure/' + plan_brochure);
            }


        } else {
            $('.plannameedit').hide();
            $('.productnameedit').show();
            $('.productCapacity').show();
            $('.PlanSummaryedit').hide();
            $('.productimages').show();
            $('#plan_brochureedit').hide();
            $('#displayinhomeedit').hide();
        }
     
        $(".modal-body #producttype_edit").val(productType);

        $(".modal-body #productname_edit").val(productName);

        $(".modal-body #product_capacity_edit").val(productCapacity);

        $(".modal-body #country_edit").val(productCountry);
        $(".modal-body #check_edit").val(productCountry);

        $(".modal-body #product_id").val(productId);

        $(".modal-body #industryid").val(productIndustryId);

        $(".modal-body #productIndustryName").val(productIndustryName);

        $(".modal-body #old_product_image").val(product_image);

        $('.modal-body #viewstate').text(state);

        if (state && state.trim() !== '') {
            $('.modal-body #checkAll').prop('checked', true);
        }

        // Convert the string into an array (split by commas)
        let attachmentArray = product_attachment.split(",");
        // Set values in the Select2 dropdown
        $(".modal-body #Edit_ATTACHMENTS").val(attachmentArray).trigger("change");






        if (product_image)

        {
            if (productType == 'Health') {
                $(".modal-body #displayProductImage").attr('src', '<?= env('APP_URL') ?>' +

                    '/live/public/plan_brochure/pdf-logo.png');

                $(".modal-body #hrefProductImage").attr('href', '<?= env('APP_URL') ?>' +

                    '/live/public/product_image/' + product_image);
            } else {
                $(".modal-body #displayProductImage").attr('src', '<?= env('APP_URL') ?>' +

                    '/live/public/product_image/' + product_image);

                $(".modal-body #hrefProductImage").attr('href', '<?= env('APP_URL') ?>' +

                    '/live/public/product_image/' + product_image);

                $(".modal-body #displayProductImage").show();

                $(".modal-body #hrefProductImage").show();
            }


        } else

        {

            $(".modal-body #displayProductImage").hide();

            $(".modal-body #hrefProductImage").hide();

        }





    });



    $(document).on('click', '.exampleModalProduct', function() {

        var country_name = $(this).data('countryname');

        var productId = $(this).data('id');
        var conceptName = $('#producttype_edit').find(":selected").val();

        $.ajax({

            url: "{{ route('product.stateNameEdit') }}",

            mehtod: "get",

            data: {

                country_name: country_name,

                productId: productId,
                producttype: conceptName,

            },

            success: function(data) {

                $('.country_namelist_edit').empty();

                $('#checkallboxEdit').show();

                $('.country_namelist_edit').append(data.statecount);



            }

        })

    });

    $('.checkAll').change(function() {

        console.log('fdg');

        if (this.checked) {

            $("input[type=checkbox]").prop('checked', $(this).prop('checked'));

        }

        if (!this.checked) {

            $("input[type=checkbox]").prop("checked", false);

        }

        $('.checkAll').val(this.checked);

    });

    /* $('.checkAll').change(function() {
    // Log the action for debugging
    console.log('Checkbox toggled');

    // Check if the "checkAll" checkbox is checked
    if (this.checked) {
        // Set all checkboxes to checked
        $("input[type=checkbox]").prop('checked', 1);
        // Set the value of "checkAll" to 1
        $('.checkAll').val(1);
    } else {
        // Uncheck all checkboxes
        $("input[type=checkbox]").prop('checked', 0);
        // Set the value of "checkAll" to 0
        $('.checkAll').val(0);
    }
}); */

    $('.updateProduct1').click(function() {

        var productType = $("#producttype_edit").val();

        var productName = $("#productname_edit").val();

        var productCountry = $("#country_edit").val();

        var productId = $("#product_id").val();

        var productIndustryId = $("#industryid").val();

        var productIndustryName = $("#productIndustryName").val();

        var product_image = $("#product_image").val();

        var product_type2 = $("#product_type2edit").val();
        var industry_year1 = $("#industry_year1edit").val();
        var product_subtype = $("#product_subtypeeditnew").val();
        var plan_brochur = $("#plan_brochurenewedit").val();

        //        console.log(formData);return;

        if (productName == '' || productName == '' || product_image == '') {

            alert('Please enter something!');

            return;

        }



        var state = [];



        $("input[name='state']:checked").each(function() {

            state.push(this.value);

        });

        //  alert(state);

        $.ajax({

            type: "post",

            url: "{{ route('product.commercial-edits') }}",



            data: "_token={{ csrf_token() }}" + "&producttype=" + productType + "&productName=" +

                productName +

                "&state=" + state + "&productCountry=" + productCountry + "&productIndustryName=" +

                productIndustryName + "&productId=" + productId +

                "&productIndustryId=" + productIndustryId + "&product_image=" + product_image + "&product_type2=" + product_type2 + "&industry_year1=" + industry_year1 + "&product_subtype=" + product_subtype + "&plan_brochur=" + plan_brochur,

            dataType: "json",

            success: function(data) {

                alert('Successfully Update');

                // let text1 = "#";

                // let result = text1.concat(producttype);

                // // alert(result);

                // $(result).addClass( "active" );

                var url = "product#" + productType;

                // alert(url);

                //          window.location.href = url;

                location.reload();

            },

            error: function(data) {

                alert("Error")

            }

        });

        $('#exampleModalProductUpdate').modal('hide');

    });



    $(document).on('change', '#country_edit', function() {

        var country_name = $('#country_edit :selected').val();

        var productId = $('#product_id').val();

        var product_image = $('#product_image').val();

        $.ajax({

            url: "{{ route('product.stateNameEdit') }}",

            mehtod: "get",

            data: {

                country_name: country_name,

                productId: productId,

                product_image: product_image,

            },

            success: function(data) {

                $('.country_namelist_edit').empty();

                $('#checkallboxEdit').show();

                $('.country_namelist_edit').append(data.statecount);



            }

        })

    });
</script>



<script>
    $(document).ready(function() {

        $('[data-toggle="popover"]').popover();

    });
</script>

<script>
    //   $.ajaxSetup({

    //           headers: {

    //               'X-CSRF-TOKEN': $('meta[id="_token"]').attr('content')

    //           }

    //       });

    $(function() {

        $('#addopt2').click(function() {

            var producttype = '';

            var industrytype = '';

            var newopt = $('#newopt2').val();

            producttype = $('#producttype').val();

            industrytype = $('#industryname').val();

            var product_image = $("#product_image").val();

            if (newopt == '' || product_image == '') {

                alert('Please enter something!');

                return;

            }



            var country = $('#countries_states1').val();

            var state = [];



            $("input[name='state']:checked").each(function() {

                state.push(this.value);

            });

            //  alert(state);

            $.ajax({

                type: "post",

                url: "{{ route('period.periods') }}",



                data: "newopt2=" + newopt + "&_token={{ csrf_token() }}" + "&producttype=" +

                    producttype + "&state=" + state + "&country=" + country + "&industrytype=" +

                    industrytype + "&product_image=" + product_image,

                dataType: "json",

                success: function(data) {

                    alert('Successfully Add');

                    //$("#bs-example").load("#bs-example > *");

                    $("#newopt2").val('');

                    $("#producttype").val('');

                    // setInterval('location.reload()', 1000); 

                    $('#Personal').removeClass("active");

                    // let text1 = "#";

                    // let result = text1.concat(producttype);

                    // // alert(result);

                    // $(result).addClass( "active" );

                    var url = "product?id=" + producttype;

                    // alert(url);

                    window.location.href = url;

                },

                error: function(data) {

                    alert("Error")

                }

            });

            $('#exampleModal').modal('hide');

        });

    });
</script>





<script>
    function addCategoryhelth(productId) {

        var newopt = $('#newopt5helth').val();
        alert(newopt);
        if (newopt == '') {

            alert('Please enter something!');

            return;

        }

        $.ajax({

            type: "post",

            url: "{!! route('period1.periodss') !!}",

            dataType: "json",

            data: "newopt3=" + newopt + "&_token={{ csrf_token() }}" + "&productId=" + productId,

            success: function(data) {

                alert('Successfully Add');

                // $("#ul").load("#ul > *");

                $("#newopt3").val('');

                //                console.log($('ul#apptabs li a.active').parent().attr('id'));

                setInterval('location.reload()', 1000);

            },

            error: function(data) {

                alert("Error")

            }

        });

    }



function addCategoryLife(productId) {
        var newopt = $('#newopthelth'+productId).val();

        if (newopt == '') {

            alert('Please enter something!');

            return;

        }

        $.ajax({

            type: "post",

            url: "{!! route('period.eperiodssadmin') !!}",

            dataType: "json",

            data: "newopt6=" + newopt + "&_token={{ csrf_token() }}" + "&productId=" + productId,

            /* success: function(data) {

                alert('Successfully Add');

                // $("#ul").load("#ul > *");

                $("#newopt3").val('');

                //                console.log($('ul#apptabs li a.active').parent().attr('id'));

                setInterval('location.reload()', 1000);

            }, */
            success: function(data) {

                alert('Successfully Add');

                $("#newopt6").val('');

                location.reload();

            },

            error: function(data) {

                alert("Error")

            }

        });

    }

    function addCategoryAnnuity(productId) {
        var newoptannuity = $('#newAnnuity'+productId).val();

        if (newoptannuity == '') {

            alert('Please enter something!');

            return;

        }

        $.ajax({

            type: "post",

            url: "{!! route('annityemployee.annityemployee') !!}",

            dataType: "json",

            data: "newopt6=" + newoptannuity + "&_token={{ csrf_token() }}" + "&productId=" + productId,

            /* success: function(data) {

                alert('Successfully Add');

                // $("#ul").load("#ul > *");

                $("#newopt3").val('');

                //                console.log($('ul#apptabs li a.active').parent().attr('id'));

                setInterval('location.reload()', 1000);

            }, */
            success: function(data) {

                alert('Successfully Add');

                $("#newopt6").val('');

                location.reload();

            },

            error: function(data) {

                alert("Error")

            }

        });

    }

    $(function() {

        $('#addopt3').click(function() {

            var newopt = $('#newopt3').val();

            var newopt4 = $('#newopt4').val();

            if (newopt == '') {

                alert('Please enter something!');

                return;

            }

            alert(newopt);

            $.ajax({

                type: "post",

                url: "{!! route('period1.periodss') !!}",

                dataType: "json",

                data: "newopt3=" + newopt + "&_token={{ csrf_token() }}" + "&newopt4=" +

                    newopt4,

                //   data: $('#ajax3').serialize(),

                success: function(data) {

                    alert('Successfully Add');

                    // $("#ul").load("#ul > *");

                    $("#newopt3").val('');

                    setInterval('location.reload()', 1000);

                },

                error: function(data) {

                    alert("Error")

                }

            });

            //$('#exampleModal').modal('hide');

        });

    });
</script>



<script>
    $(function() {

        $('.deleteError').hide();

        $('#addopt43').click(function() {

            var newopt = $('#newopt5').val();

            var newopt4 = $('#newopt6').val();

            //   alert(newopt4);

            if (newopt == '') {

                alert('Please enter something!');

                return;

            }



            $.ajax({

                type: "post",

                url: "{!! route('period1.periodss') !!}",

                dataType: "json",

                data: "newopt3=" + newopt + "&_token={{ csrf_token() }}" + "&newopt4=" +

                    newopt4,

                //   data: $('#ajax3').serialize(),

                success: function(data) {

                    alert('Successfully Add');

                    // $("#ul").load("#ul > *");

                    $("#newopt3").val('');

                    setInterval('location.reload()', 1000);

                },

                error: function(data) {

                    alert("Error")

                }

            });

            //$('#exampleModal').modal('hide');

        });

    });



    $(document).on('click', '.delete', function() {

        var id = $(this).attr('id');

        if (confirm("Are you sure you want to Delete this Subcategory?")) {

            $.ajax({

                url: "{{ route('product.deletesubcategoryemp') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    location.reload();

                }

            })

        } else {

            return false;

        }

    });



    $(document).on('click', '.delete_cat', function() {

        var id = $(this).attr('id');

        if (confirm(

                " If this Product is deleted ,Subcategories of this product also deleted , Are you sure you want to Delete ?"

            )) {

            $.ajax({

                url: "{{ route('product.deletecategory') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    location.reload();

                }

            })

        } else {

            return false;

        }

    });

    $(document).on('click', '.delete_cathelth', function() {

        var id = $(this).attr('id');

        if (confirm(

                " If this Product is deleted ,Subcategories of this product also deleted , Are you sure you want to Delete ?"

            )) {

            $.ajax({

                url: "{{ route('product.deletecategoryhelth') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    location.reload();

                }

            })

        } else {

            return false;

        }

    });



    $(document).on('click', '.delete_product', function() {

        var id = $(this).attr('id');

        if (confirm(

                "Are you sure you want to Delete this Product ?"

            )) {

            $.ajax({

                url: "{{ route('product.deleteproducts') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    location.reload();

                }

            })

        } else {

            return false;

        }

    });


    $(document).on('click', '.delete_annuity', function() {

        var id = $(this).attr('id');

        if (confirm(

                "Are you sure you want to Delete this Annuity ?"

            )) {

            $.ajax({

                url: "{{ route('employeeannuity.deletecategory') }}",

                mehtod: "get",

                data: {

                    id: id

                },

                success: function(data) {

                    location.reload();

                }

            })

        } else {

            return false;

        }

    });



    $(document).ready(function() {

        $(".nav-item").on("click", function(e) {

            var target = $(e.target).attr("data-id");

            if (target == "3" || target == "4") {

                $(".bond").hide();

            } else {

                $(".bond").show();

            }

        });



        var ref_this = $("ul.nav-item li.active");

        //   alert(ref_this);

    });



    $(document).on('change', '#countries_states1', function() {

        var product_type = $('#producttype :selected').val();
        var country_code = $('#countries_states1 :selected').val();

        $.ajax({

            url: "{{ route('product.empstatename') }}",

            mehtod: "get",

            data: {

                country_code: country_code,
                product_type: product_type,

            },

            success: function(data) {

                $('.country_namelist').empty();

                $('#checkallbox').show();

                $('.country_namelist').append(data.statecount);



            }

        })

    });

    $('#check_all').change(function() {

        if (this.checked) {

            $("input[type=checkbox]").prop('checked', $(this).prop('checked'));

        }

        if (!this.checked) {

            $("input[type=checkbox]").prop("checked", false);

        }

        $('#check_all').val(this.checked);

    });



    $(document).ready(function() {

        //             $('.add_new_emp').click(function () {

        //                var id = $(this).data('request_id');

        //                        $('#exampleModal1').modal('show');

        //                        $('#newopt6').val(id);

        //               

        //            });



        $('.exampleModal_industry').click(function() {

            var id = $(this).data('request_id');

            $('#exampleModal22').modal('show');





        });

        /* $('.exampleModal_industrytype').click(function() {

                var id = $(this).data('request_id1');

                $('#exampleModal22new').modal('show');





            });*/

    });





 
    $('select[name="producttype"]').change(function () {
        var selectedVal = $(this).val();

        if (selectedVal == "Commercial") {
            $('#industry_div').show();
        } else {
            $('#industry_div').hide();
        }

        if (selectedVal == "Health") {
            $('.product_type').show();
            $('.planname').show();
            $('.productname').hide();
            $('.product_capacity').hide();
            $('.productimages').hide();
            $('.plansummary').show();
            $('.plan_brochure').show();
            $('.displayinhome').show();
            $('.plannameshownew').show();
            $('.plannameshowold').hide();
            $('#product_language').show();
        } else {
            $('.product_type').hide();
            $('.planname').hide();
            $('#industry_year').hide(); // Note: this was commented in your original
            $('.product_capacity').show();
            $('.productimages').show();
            $('.productname').show();
            $('.plansummary').hide();
            $('.plan_brochure').hide();
            $('.displayinhome').hide();
            $('.plannameshownew').hide();
            $('.plannameshowold').show();
            $('#product_language').hide();
        }
    });


    $('select[name="product_type"]').change(function() {
        if ($(this).val() == "aca") {
            $('#industry_year').show();
            $('#product_subtype').show();
        } else {
            $('#industry_year').hide();
            $('#product_subtype').hide();
        }


    });


    $(function() {

        $('#ajaximage3').validate({

            rules: {

                industry_name: {

                    required: true,

                    remote: function() {

                        var industry_name = $('#industry_name').val();

                        if (industry_name != '') {

                            $.ajaxSetup({

                                headers: {

                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                }

                            });

                            $.ajax({

                                type: "POST",

                                url: "{{route('product.industrynameValidation')}}",

                                data: {

                                    industry_name: industry_name,

                                },

                                dataType: "json",

                                success: function(result, status, xhr) {

                                    if (result['name'] === industry_name) {

                                        $('.nameError').text('The name has already been taken.').show();

                                        $(':button[type="submit"]').prop('disabled', true);

                                    } else {

                                        $('.nameError').text('').hide();

                                        $(':button[type="submit"]').prop('disabled', false);

                                    }



                                },

                            });

                        }

                    },

                }

            },

            messages: {

                industry_name: {

                    required: "This field is required."

                }

            },

            errorPlacement: function(error, element) {

                if (element.hasClass('select2') && element.next('.select2-container').length) {

                    error.insertAfter(element.next('.select2-container'));

                } else if (element.parent('.input-group').length) {

                    error.insertAfter(element.parent());

                } else if (element.prop('type') === 'radio' && element.parent('.radio-inline').length) {

                    error.insertAfter(element.parent().parent());

                } else if (element.prop('type') === 'checkbox' || element.prop('type') === 'radio') {

                    error.appendTo(element.parent().parent());

                } else {

                    error.insertAfter(element);

                }

            }

        });

    });
</script>
<script>
    // JavaScript function to toggle the input box visibility
    // function toggleInputBox(e) {
    $(document).on('click', '.removeButton', function(e) {
        var inputContainer = document.querySelector(".input-container");
        var target = e.target;
        var data = $(target).attr('data-id');

        var editInput = document.getElementById("editInput_" + data);

        $('#editInput_' + data).show();


    });

    // Function to save changes (you can implement this according to your needs)
    function saveChanges() {
        var editInput = document.getElementById("editInput");
        var inputValue = editInput.value;

        // Perform your save operation here, e.g., update the data on the server/database
        console.log("Saved changes: " + inputValue);

        // Hide the input box after saving
        toggleInputBox();
    }
</script>

<script>
    // JavaScript function to toggle the input box visibility
    // function toggleInputBox(e) {
    $(document).on('click', '.removeButtonbond', function(e) {
        var inputContainer = document.querySelector(".input-container");
        var target = e.target;
        var data = $(target).attr('data-id');

        var editInputbond = document.getElementById("editInputbond_" + data);

        $('#editInputbond_' + data).show();


    });

    // Function to save changes (you can implement this according to your needs)
    function saveChanges() {
        var editInputbond_ = document.getElementById("editInputbond_");
        var inputValue = editInputbond_.value;

        // Perform your save operation here, e.g., update the data on the server/database
        console.log("Saved changes: " + inputValue);

        // Hide the input box after saving
        toggleInputBox();
    }

    var table10category = $('#sampleTable3categroy').DataTable({
        dom: 'Bfrtip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
        ],
        "columns": [{
                "width": '1%'
            },

        ],



    });

    var table10category = $('#sampleTable3categroybond').DataTable({
        dom: 'Bfrtip',
        "oLanguage": {
            "sSearch": "Search"
        },
        "autoWidth": false,
        "columnDefs": [{
                "searchable": true,
            },
            {
                "searchable": false,
            }
        ],
        "columns": [{
                "width": '1%'
            },

        ],
    });

 


  $('#industry_name').keyup(function(e) {
        $('.purchase_estimate_date-asteriskindustry_name').hide();
    });  
  $('#producttype').change(function(e) {
        $('.purchase_estimate_date-asteriskproducttype').hide();
    });
  $('#industryname').change(function(e) {
        $('.purchase_estimate_date-asteriskindustryname').hide();
    });  
  $('#newopt2').change(function(e) {
        $('.purchase_estimate_date-asterisknewopt2').hide();
    });
  $('#countries_states1').change(function(e) {
        $('.purchase_estimate_date-asteriskcountries_states1').hide();
    });
$('#type_of_bond').change(function(e) {
        $('.purchase_estimate_date-asterisktype_of_bond').hide();
    });
  $('#obilgee_name').change(function(e) {
        $('.purchase_estimate_date-asteriskobilgee_name').hide();
    });
  $('#obilgee_name1').change(function(e) {
        $('.purchase_estimate_date-asteriskobilgee_name1').hide();
    });
  $('#type_of_bond1').change(function(e) {
        $('.purchase_estimate_date-asterisktype_of_bond1').hide();
    });
  $('#category_namehelth').keyup(function(e) {
        $('.purchase_estimate_date-asteriskcategory_namehelth').hide();
    });
    $('#typeofbond').keyup(function(e) {
        $('.purchase_estimate_date-asterisktypeofbond').hide();
    });
    $('#typeofbondname').keyup(function(e) {
        $('.purchase_estimate_date-asterisktypeofbondname').hide();
    });  
</script>

<script type="text/javascript">
        $(document).ready(function() {
            var table = $('#sampleTable').DataTable({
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
            var table = $('#sampleTable3').DataTable({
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
            var table = $('#healthindivisual').DataTable({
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
            var table = $('#healthindivisual2').DataTable({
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

$('#addproduct').on('hidden.bs.modal', function (e) {
    console.log('Modal hidden event triggered');
});

$('#product_ajax').submit(function (e) {
    e.preventDefault(); // Prevent the form from submitting normally

    var productname = $('#product_name').val();
    var productshortname = $('#product_shortname').val();

    if (productname !== "") {
        $.ajax({
            type: 'POST',
            url: '{{ route('product.eadd') }}', 
            data: $(this).serialize(),
            success: function (data) {
                if (data.status === 'success') {
                alert('Successfully added!');
                
                // Append the new option to the select box
                $('#newopt2').append('<option value="' + productname + '" id="pert_' + data.id + '">' + productname + '</option>');
                $('#productname_edit').append('<option value="' + productname + '" id="editpert_' + data.id + '">' + productname + '</option>');

                // Optionally, you can clear the input field
                $('#product_name').val('');
                $('#product_shortname').val('');

                $('#addproduct').modal('hide');
                $("#servs1111").load(" #servs1111 > *");
            }else {
                    alert('Something went wrong. Try again.');
                }
            },
            error: function () {
                alert('AJAX error occurred.');
            }
        });
    } else {
        alert('Please enter a product name.');
    }
});

$(document).on('click','.basicExampleModal2_update' , function() {
    var id = $(this).attr('data-id');
    var period = $(this).attr('data-periodname');
     var shortperiod = $(this).attr('data-periodshortname');

    $('#update_pid').val(id);
    $('#update_shortp').val(shortperiod);
    $('#update_p').val(period);
});

$(document).ready(function () {
    $(document).on('click', '.deleteproduct', function (e) {
        e.preventDefault();
        var Id = $(this).data('id');
        
        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'POST',
                url: '{{ route('product.edelete') }}',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'id': Id
                },
                success: function (data) {
                    if (data.status === 'success') {
                        alert('Record deleted successfully!');
                        $('#pert_' + Id).remove();
                        $("#servs1111").load(" #servs1111 > *");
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

$(document).ready(function () {
    $('.addopt2_updateproduct').click(function () {
    
        var update_p = $('#update_p').val();
        var update_shortp = $('#update_shortp').val();
        var update_pid = $('#update_pid').val();

        $.ajax({
            type: 'POST',
            url: '{{ route('product-eupdate') }}',
            data: {
                '_token': $('input[name=_token]').val(),
                'update_p': update_p,
                'update_pid': update_pid,
                'update_shortp' : update_shortp
            },
            success: function (data) {
                if (data.status === 'success') {
                    alert('Product method updated successfully!');
                     $('#basicExampleModal2_update').modal('hide');
                        $("#servs1111").load(" #servs1111 > *");
                        $('#pert_' + update_pid).text(update_p + ' (' + update_shortp + ')');
                } else {
                    console.error('Error updating method of Product');
                }
            },
            error: function () {
                console.error('AJAX request failed');
            }
        });
    });
        
});

var table = $('#productTable').DataTable({  
        dom: 'Bfrtlip', // Removed 'B' from 'Bfrtlip'
        "columnDefs": [{
            "searchable": true,
            "orderable": true,
            "targets": 0
        }],
        "order": [[0, 'asc']],
    });
</script>

<script>
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#addopt1').click(function () {
        var typeofbond = $('#typeofbond').val();

        if (typeofbond == '') {
            $('#typeofcategory_error').show();
            $('#typeofbond').focus();
            return;
        }

        var isDuplicate = false;

        $('#type_of_bond option').each(function () {
            if ($(this).val() == typeofbond) {
                alert('Duplicate option, Please enter new!');
                $('#typeofbond').val('');
                isDuplicate = true;
                return false;
            }
        });

        if (isDuplicate) return;

        $.ajax({
            type: "POST",
            url: "{!! route('emptypeofbonds.bonds') !!}",
            dataType: "json",
            data: {
                'typeofbond': typeofbond
            },
            success: function (data) {
                alert('Successfully Add');
                $('#type_of_bond').append('<option value="' + typeofbond + '">' + typeofbond + '</option>');
                $('#type_of_bond1').append('<option value="' + typeofbond + '">' + typeofbond + '</option>');
                
                $('#typeofbond').val('');
               window.location.reload();
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Error occurred. Please try again.');
            }
        });
    });
});
</script>
<script>
$(document).ready(function () {
    $('.personaltable').each(function () {
        $(this).DataTable({
            dom: 'frtip',
            oLanguage: {
                sSearch: "Search"
            },
            autoWidth: false,
            columnDefs: [
                { searchable: true },
                { searchable: false }
            ],
        });
    });
});
</script>

@endsection()