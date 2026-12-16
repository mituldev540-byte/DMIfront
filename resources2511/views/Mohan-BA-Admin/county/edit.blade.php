@extends('fac-Bhavesh-0554.layouts.app')

@section('main-content')

<style>
    #mytable input[type=checkbox] {

        accent-color: #048f04;

    }

    body {

        font-size: 13px !important;

    }

    .subttl {
        margin-bottom: 10px;
    }

    .input-group {
        display: flex;           /* Use flexbox for layout */
        align-items: center;    /* Align items vertically */
    }

    .input-group .form-control {
        flex: 1;                /* Allow both elements to take available space */
        margin-right: 5px;     /* Space between input and select */
    }

    .input-group select {
        flex: 0 0 auto;        /* Allow the select to take only the necessary space */
        width: auto;           /* Ensure select width is based on content */
    }

    .subttl h4 {
        margin: 0px;
        padding: 0px;
    }

    .form-control {
        height: 30px;
        padding: 0px 5px;
    }

    .text-left {
        text-align: left;
    }

    .padleft20 {
        padding-left: 12px !important;
    }

    .wdth100 {
        width: 140px !important;
    }

    .wdth160 {
        width: 145px !important;
    }

    .wdth200 {
        width: 200px !important;
    }

    input[type=date]::-webkit-inner-spin-button,

    input[type=date]::-webkit-outer-spin-button {

        -webkit-appearance: none;

        margin: 0;

    }

    .table-bordered,
    .table-bordered>tbody>tr>td,
    .table-bordered>tbody>tr>th,
    .table-bordered>tfoot>tr>td,
    .table-bordered>tfoot>tr>th,
    .table-bordered>thead>tr>td,
    .table-bordered>thead>tr>th {

        vertical-align: middle;

    }

    input[type=date] {

        -moz-appearance: textfield;

    }

    .bold {
        font-weight: bold;
    }

    .clear {
        clear: both;
    }



    .formbox {
        margin-bottom: 10px;
    }

    .salestaxckbox label {
        display: block;
    }

    .salestaxckbox span {
        font-weight: 700;
    }

    .salestaxckbox label {
        margin-left: 6px !important;
    }





    .salestaxckbox table tr td {
        border-right: 1px solid #ccc !important;
        padding-top: 4px;
        position: relative;
    }

    .salestaxckbox table tr td:last-child {
        border-left: 0px !important;
        border-right: 0px !important;
    }

    input[type=checkbox] {
        top: 20px;
        left: 10px;
        z-index: 9
    }



    .tooltip {

        opacity: 100% !important;
        font-size: 13px;

    }

    .tooltip-inner {

        background: #e8f5f9 !important;

        border: 2px solid #99c2cd !important;

        color: #000;
        opacity: 100% !important;

        font-size: 16px;
        font-size: 14px;
        word-break: break-all;

        line-height: 16px;

        text-align: left;

        max-width: 280px;

    }

    .tooltip.top .tooltip-arrow {

        border-top-color: #99c2cd;

    }

    input[type=checkbox] {

        opacity: 1;

        /* position: absolute; */

    }

    input[type=checkbox]+label {

        background: none !important;

    }

    input[type=checkbox]:checked+label {

        background: none !important;

    }
    .Branch {margin-top: 15px;position: relative;}
    .formbox > div, .col-md-12 > .row > div {margin-bottom: 10px;}
    section.content-header.page-title h1 {width: 100% !important;text-align: center !important;}
    .Branch > #add_button_pro {position: absolute;top: 50%;bottom: 0;right: 10px !important;left: auto;height: 25px;padding: 0 !important;transform: translateY(-50%);line-height: 1.5;}
    .plus-btn > input {padding: 0px 8px;font-size: 20px; font-weight: 900;}
    .minus-btn .btn {padding: 0px 8px;font-size: 20px;font-weight: 900;line-height: 1.3;display: flex;align-items: center;justify-content: center;height: 30px;width: 30px;margin: 0 auto;}
    h4.text-center {text-align: center !important;}
    .rate-btn {display: block;color: #FFF !important;text-transform: capitalize;background: #00a0e3;border: 1px solid #006b98 !important;padding: 5px 8px !important;}
    .add-btns:has(> .rate-btn) {display: flex;justify-content: end;margin: -44px 0 10px 0;}


    @media (max-width: 1120px) {
        .add-btns:has(> .rate-btn) {margin: 5px 0 10px 0;}
    }

    @media (max-width: 600px) {
        .col-xs-6{width: 100%;}
    }

    @media (max-width: 500px) {
        .Branch > #add_button_pro {position: unset;transform: translateY(0);margin-left: auto;margin-right: 5px;margin-top: 5px;}
    }

</style>

<div class="content-wrapper">

    <!-- Content Header (Page header) -->

    <section class="page-title content-header">

        <span style="float:left;"><a style="color:#222 !important;font-size: 22px;font-weight : 600;margin:0;" class="" href="https://financialservicecenter.net/fac-Bhavesh-0554/taxstate">Index</a></span>
        <h1>County --- Taxation / License</h1>

    </section>

    <!-- Main content -->

    <section class="content">

        <div class="row">

            <div class="col-md-12">

                <div class="box box-success">

                    <div class="box-header">

                        <div class="box-tools pull-right">

                        </div>

                    </div>

                    <div class="col-md-12">

                        @if ( session()->has('success') )

                        <div class="alert alert-success alert-dismissable">{{session()->get('success') }}</div>

                        @endif

                        <!--<div class="Branch">-->

                        <!--    <h1>County - Taxation - License</h1>-->

                        <!--</div><br>-->

                        <form method="post" action="{{route('taxstate.update',$state->id)}}" class="form-horizontal" id="form_valid" enctype="multipart/form-data">

                            {{csrf_field()}}{{method_field('PATCH')}}

                            <?php $checkcountyexist = DB::table('commonregisters')->where('business_license_jurisdiction', '=', 'County')->where('location_county', $state->county)->where('physical_county_no', $state->countycode)->where('business_state_1', $state->state)->count(); ?>

                            <div class="col-md-12">

                                <div class="Branch subttl" style="background:#ffff99!important;">

                                    <h4 style="font-weight:bold;">County Information</h4>

                                </div>

                            </div>

                            <div class="formbox">

                                <div class="col-lg-2 col-md-2 col-xs-6">

                                    <div class=" {{ $errors->has('state') ? ' has-error' : '' }}">

                                        <label class="control-label">State</label>
                                        <?php $checkcountyexist = DB::table('commonregisters')->where('business_license_jurisdiction','=','County')->where('location_county',$state->county)->where('physical_county_no',$state->countycode)->where('business_state_1',$state->state)->count(); ?>
                                         <?php if($checkcountyexist!=0){ ?>
                                        <input type="text" name="state" value="{{$state->state}}" class="form-control fsc-input" readonly>
                                        <?php }else{ ?>
                                        <select type="text" name="state" id="state_county_first" class="form-control fsc-input" >
                                            <option value="">Select</option>
                                            <option value="AL" @if($state->state == "AL") selected @endif>AL</option>
                                            <option value="AK" @if($state->state == "AK") selected @endif>AK</option>
                                            <option value="AS" @if($state->state == "AS") selected @endif>AS</option>
                                            <option value="AZ" @if($state->state == "AZ") selected @endif>AZ</option>
                                            <option value="AR" @if($state->state == "AR") selected @endif>AR</option>
                                            <option value="AF" @if($state->state == "AF") selected @endif>AF</option>
                                            <option value="AA" @if($state->state == "AA") selected @endif>AA</option>
                                            <option value="AC" @if($state->state == "AC") selected @endif>AC</option>
                                            <option value="AE" @if($state->state == "AE") selected @endif>AE</option>
                                            <option value="AM" @if($state->state == "AM") selected @endif>AM</option>
                                            <option value="AP" @if($state->state == "AP") selected @endif>AP</option>
                                            <option value="CA" @if($state->state == "CA") selected @endif>CA</option>
                                            <option value="CO" @if($state->state == "CO") selected @endif>CO</option>
                                            <option value="CT" @if($state->state == "CT") selected @endif>CT</option>
                                            <option value="DE" @if($state->state == "DE") selected @endif>DE</option>
                                            <option value="DC" @if($state->state == "DC") selected @endif>DC</option>
                                            <option value="FM" @if($state->state == "FM") selected @endif>FM</option>
                                            <option value="FL" @if($state->state == "FL") selected @endif>FL</option>
                                            <option value="GA" @if($state->state == "GA") selected @endif>GA</option>
                                            <option value="GU" @if($state->state == "GU") selected @endif>GU</option>
                                            <option value="HI" @if($state->state == "HI") selected @endif>HI</option>
                                            <option value="ID" @if($state->state == "ID") selected @endif>ID</option>
                                            <option value="IL" @if($state->state == "IL") selected @endif>IL</option>
                                            <option value="IN" @if($state->state == "IN") selected @endif>IN</option>
                                            <option value="IA" @if($state->state == "IA") selected @endif>IA</option>
                                            <option value="KS" @if($state->state == "KS") selected @endif>KS</option>
                                            <option value="KY" @if($state->state == "KY") selected @endif>KY</option>
                                            <option value="LA" @if($state->state == "LA") selected @endif>LA</option>
                                            <option value="ME" @if($state->state == "ME") selected @endif>ME</option>
                                            <option value="MH" @if($state->state == "MH") selected @endif>MH</option>
                                            <option value="MD" @if($state->state == "MD") selected @endif>MD</option>
                                            <option value="MA" @if($state->state == "MA") selected @endif>MA</option>
                                            <option value="MI" @if($state->state == "MI") selected @endif>MI</option>
                                            <option value="MN" @if($state->state == "MN") selected @endif>MN</option>
                                            <option value="MS" @if($state->state == "MS") selected @endif>MS</option>
                                            <option value="MO" @if($state->state == "MO") selected @endif>MO</option>
                                            <option value="MT" @if($state->state == "MT") selected @endif>MT</option>
                                            <option value="NE" @if($state->state == "NE") selected @endif>NE</option>
                                            <option value="NV" @if($state->state == "NV") selected @endif>NV</option>
                                            <option value="NH" @if($state->state == "NH") selected @endif>NH</option>
                                            <option value="NJ" @if($state->state == "NJ") selected @endif>NJ</option>
                                            <option value="NM" @if($state->state == "NM") selected @endif>NM</option>
                                            <option value="NY" @if($state->state == "NY") selected @endif>NY</option>
                                            <option value="NC" @if($state->state == "NC") selected @endif>NC</option>
                                            <option value="ND" @if($state->state == "ND") selected @endif>ND</option>
                                            <option value="MP" @if($state->state == "MP") selected @endif>MP</option>
                                            <option value="OH" @if($state->state == "OH") selected @endif>OH</option>
                                            <option value="OK" @if($state->state == "OK") selected @endif>OK</option>
                                            <option value="OR" @if($state->state == "OR") selected @endif>OR</option>
                                            <option value="PW" @if($state->state == "PW") selected @endif>PW</option>
                                            <option value="PA" @if($state->state == "PA") selected @endif>PA</option>
                                            <option value="PR" @if($state->state == "PR") selected @endif>PR</option>
                                            <option value="RI" @if($state->state == "RI") selected @endif>RI</option>
                                            <option value="SC" @if($state->state == "SC") selected @endif>SC</option>
                                            <option value="SD" @if($state->state == "SD") selected @endif>SD</option>
                                            <option value="TN" @if($state->state == "TN") selected @endif>TN</option>
                                            <option value="TX" @if($state->state == "TX") selected @endif>TX</option>
                                            <option value="UT" @if($state->state == "UT") selected @endif>UT</option>
                                            <option value="VT" @if($state->state == "VT") selected @endif>VT</option>
                                            <option value="VI" @if($state->state == "VI") selected @endif>VI</option>
                                            <option value="VA" @if($state->state == "VA") selected @endif>VA</option>
                                            <option value="WA" @if($state->state == "WA") selected @endif>WA</option>
                                            <option value="WV" @if($state->state == "WV") selected @endif>WV</option>
                                            <option value="WI" @if($state->state == "WI") selected @endif>WI</option>
                                            <option value="WY" @if($state->state == "WY") selected @endif>WY</option>
                                        </select>
                                        <?php } ?>

                                    </div>



                                </div>

                                <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">County Name</label> <br />
                                    <?php if($checkcountyexist!=0){ ?>
                                    <input type="text" name="county" value="{{$state->county}}" class="form-control fsc-input" readonly>
                                    <?php }else{ 
                                    $countyRow = DB::table('county_master')->get();?>
                                    <select name="county" id="county" class="form-control fsc-input">
                                        <option value="">Select</option>
                                        @foreach($countyRow as $row)  
                                        <option value="{{$row->county_name}}" @if($state->county == $row->county_name) selected @endif >{{$row->county_name}}</option>
                                        @endforeach
                                    </select>
                                    <?php } ?>

                                </div>





                                <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">County Code</label>

                                    <input type="text" name="countycode" id="countycode" class="form-control" value="{{$state->countycode}}" placeholder="County Code" minlength="2" maxlength="6" readonly />
                                </div>



                                <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                    <label class="control-label" style="white-space: nowrap;">County Authority Name</label>

                                    <input type="text" name="county_authority_name" id="county_authority_name" class="form-control" value="{{$state->county_authority_name}}" data-toggle="tooltip" title="{{$state->county_authority_name}}" placeholder="County Authority Name" />



                                </div>



                                <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                    <label class="control-label">County Website</label>

                                    <input type="text" class="form-control" placeholder="County Website" id="county_website" name="county_website" data-toggle="tooltip" title="{{$state->county_website}}" value="{{$state->county_website}}" />

                                </div>



                                <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                    <label class="control-label">County Telephone</label>

                                    <input type="text" class="form-control" placeholder="County Telephone" id="county_telephone" name="county_telephone" value="{{$state->county_telephone}}">

                                </div>


                                <div class="col-lg-3 col-md-4 col-xs-6">

                                    <label class="control-label">County Address</label>

                                    <input type="text" class="form-control" placeholder="County Address" id="county_address" name="county_address" value="{{$state->county_address}}" />

                                </div>

                                <div class="col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">City</label>

                                    <input type="text" class="form-control" placeholder="City" id="county_city" name="county_city" value="{{$state->county_city}}" />

                                </div>

                                <div class="col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">State</label>

                                    <input type="text" class="form-control" placeholder="State" id="county_state" name="county_state" value="{{$state->state}}" readonly />

                                </div>

                                <div class="col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">Zip Code</label>

                                    <input type="text" class="form-control" placeholder="ZIP Code" id="county_zip" name="county_zip" value="{{$state->county_zip}}" />

                                </div>

                                <div class="col-md-3 col-xs-6 padleftzero">

                                    <label class="control-label">Fax</label>

                                    <input type="text" class="form-control" placeholder="Fax" id="county_fax" name="county_fax" value="{{$state->county_fax}}" />

                                </div>

                                <div class="clear"></div>



                            </div>



                            <!-- <div style="border-bottom:1px solid #ccc; margin:10px 0px; width:100%; display:inline-block;"></div -->



                            <div class="clear"></div>



                            <div class="col-md-12">

                                <div class="Branch subttl" style="background:#00b1ce; border-color:#016373;">
                                  

                                        <h1>Sales Tax Rate Information</h1>
                                         

                                        

                                    <!-- <h4 class="text-left padleft20 bold">

                                        <div class="col-sm-12" style="padding:0px !important;">

                                            <div class="col-sm-8" style="padding-top: 5px;"> </div>

                                            <div class="col-sm-4" style="padding:0px !important;"></div>

                                        </div>





                                    </h4> -->

                                </div>
                                





                                <!--   <div class="col-md-1">-->

                                <!--</div>-->

                                <div class="col-md-12">

                                    <div class="add-btns">
                                        <a href="#" data-toggle="modal" data-target="#myModalRateHistory" id="add_button_pro" class="btn_new rate-btn">Rate History</a>
                                    </div>






                                

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="mytable">

                                            <tr id="row">

                                                <!--<th>#Sr.</th>-->

                                                <input type="hidden" name="" id="hidden_saltax_year" <?php if (isset($countyrecord->county_tax_year)) { ?>value="{{{$countyrecord->county_tax_year}}}" <? } else { ?> value="" <? } ?>>

                                                <input type="hidden" name="" id="hidden_saltax_month" <?php if (isset($countyrecord->county_tax_month)) { ?>value="{{{$countyrecord->county_tax_month}}}" <? } else { ?> value="" <? } ?>>

                                                <th>Year</th>

                                                <th>Month</th>

                                                <th width="30%">State Sales Tax Rate<span style="font-size: 14px; padding:0px;visibility:hidden;"> + </span>County Sales Tax Rate</th>

                                                <th>County Sales Rate Type</th>

                                                <th style="padding-bottom: 6px !important;">
                                                    <div class="plus-btn">
                                                        <input type="button" class="add-row btn btn-primary" value="+">
                                                    </div>
                                                </th>

                                            </tr>



                                            <?php $i = 1;







                                            ?>

                                            @foreach($editcounty as $taxcounty)



                                            <?php $stcount = count($editcounty);

                                            $rcount = $stcount - 2;

                                            // echo $rcount;

                                            if ($stcount > 6) {

                                                $iii = 6;
                                            } else {

                                                $iii = $stcount;
                                            }



                                            if ($i == $stcount) {



                                                $readonly = "";

                                                $pointerevents = "";

                                                $background_color = '';
                                            } else {

                                                $readonly = "readonly";

                                                $pointerevents = "pointer-events: none;";

                                                $background_color = "background-color: lightgrey;";
                                            }



                                            if ($i == 1) {

                                                $displaynone = "display:none";
                                            }

                                            ?>

                                            <!--<td>-->

                                            <!--    <div class="col-md-3"><?php //echo $i;
                                                                            ?></div>-->

                                            <!--</td>-->

                                            <tr id="row<?= $i ?>" style="<?= $background_color ?> ">

                                                <?php if ($i >= $rcount) { ?>

                                                    <td style="position: relative; width: 120px;">
                                                        <div style="position: absolute; left: -11px; top: 21px;transform: rotate(270deg); color: blue; font-weight: bold;"> <?php if ($i == $stcount) { ?>Current <? } ?></div>

                                                        <div class="">



                                                            <select name="county_tax_year[<?php echo $i; ?>]" <?php echo $readonly; ?> id="county_tax_year_<?php echo $i; ?>" class="form-control fsc-input" style="width:80px;margin:auto;<?= $pointerevents ?>">

                                                                <option value="">Select year</option>

                                                                <option value="2024" @if($taxcounty->county_tax_year=='2024') selected @endif>2024</option>

                                                                <option value="2025" @if($taxcounty->county_tax_year=='2025') selected @endif>2025</option>

                                                            </select>

                                                        </div>

                                                    </td>



                                                    <td>

                                                        <div class="">

                                                            <input type="hidden" id="sid_<?php echo $i; ?>" name="sid[<?php echo $i; ?>]" value="{{$taxcounty->id}}">

                                                            <input type="hidden" id="countysalesid_<?php echo $i; ?>" name="countysalesid" value="{{$taxcounty->countysalesid}}">

                                                            <select name="county_tax_month[<?php echo $i; ?>]" <?php echo $readonly; ?> id="county_tax_month_<?php echo $i; ?>" class="form-control fsc-input" style="width:80px;margin:auto;<?= $pointerevents ?>">

                                                                <option value="">Select month</option>

                                                                <option value="01" @if($taxcounty->county_tax_month=='01') selected @endif>January</option>

                                                                <option value="02" @if($taxcounty->county_tax_month=='02') selected @endif>February</option>

                                                                <option value="03" @if($taxcounty->county_tax_month=='03') selected @endif>March</option>

                                                                <option value="04" @if($taxcounty->county_tax_month=='04') selected @endif>April</option>

                                                                <option value="05" @if($taxcounty->county_tax_month=='05') selected @endif>May</option>

                                                                <option value="06" @if($taxcounty->county_tax_month=='06') selected @endif>June</option>

                                                                <option value="07" @if($taxcounty->county_tax_month=='07') selected @endif>July</option>

                                                                <option value="08" @if($taxcounty->county_tax_month=='08') selected @endif>August</option>

                                                                <option value="09" @if($taxcounty->county_tax_month=='09') selected @endif>September</option>

                                                                <option value="10" @if($taxcounty->county_tax_month=='10') selected @endif>October</option>

                                                                <option value="11" @if($taxcounty->county_tax_month=='11') selected @endif>November</option>

                                                                <option value="12" @if($taxcounty->county_tax_month=='12') selected @endif>December</option>

                                                            </select>

                                                        </div>

                                                    </td>

                                                    <td>

                                                        <div class="" style="width:100%;display: inline-flex;">

                                                            <input type="text" <?php echo $readonly; ?> name="county_tax_personal_rate[<?php echo $i; ?>]" style="width:120px;margin: auto;margin-right: 10px;text-align:center;;<?= $pointerevents ?>" value="{{$taxcounty->county_tax_personal_rate}}" id="county_tax_personal_rate_<?php echo $i; ?>" class="form-control txtinput_1" placeholder="Rate" />

                                                            <h3 style="margin:0px;"> + </h3>

                                                            <input type="text" <?php echo $readonly; ?> name="county_salce_tax_rate[<?php echo $i; ?>]" style="width:120px;margin: auto;margin-right: 10px;text-align:center;<?= $pointerevents ?>" value="{{$taxcounty->county_salce_tax_rate}}" id="county_salce_tax_rate_<?php echo $i; ?>" class="form-control saltxtinput_1" placeholder="Rate" />

                                                            <h3 style="margin:0px;"> + </h3>

                                                        </div>

                                                    </td>



                                                    <td style="padding-top:0px!important; padding-right:0px!important;">

                                                        <div class="salestaxckbox">

                                                            <table style="margin:auto;">

                                                                <tr>

                                                                    <td>

                                                                        <span>M</span>









                                                                        @if ($taxcounty->county_marta == '1')

                                                                        <input type="checkbox" <?php echo $readonly; ?> style="<?= $pointerevents ?>" class="county_marta_<?php echo $i; ?>" name="county_marta[<?php echo $i; ?>]" id="county_marta_<?php echo $i; ?>" value="<?= $taxcounty->county_marta ?>" checked>

                                                                        @else

                                                                        <input type="checkbox" <?php echo $readonly; ?> style="<?= $pointerevents ?>" class="county_marta_<?php echo $i; ?>" name="county_marta[<?php echo $i; ?>]" id="county_marta_<?php echo $i; ?>" value="1">

                                                                        @endif



                                                                        <label for="county_marta_<?php echo $i; ?>" title="MARTA" style="<?= $pointerevents ?>"></label>







                                                                    </td>

                                                                    <td>



                                                                        <span>L</span>





                                                                        @if ($taxcounty->county_lost == '1')

                                                                        <input type="checkbox" <?php echo $readonly; ?> class="county_lost_<?php echo $i; ?>" name="county_lost[<?php echo $i; ?>]" id="county_lost_<?php echo $i; ?>" value="<?= $taxcounty->county_lost ?>" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" <?php echo $readonly; ?>class="county_lost_<?php echo $i; ?>" name="county_lost[<?php echo $i; ?>]" id="county_lost_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif



                                                                        <label for="county_lost_<?php echo $i; ?>" title="LOST" style="<?= $pointerevents ?>"></label>



                                                                    </td>

                                                                    <td>

                                                                        <span>E</span>





                                                                        @if ($taxcounty->county_educational == '1')

                                                                        <input type="checkbox" <?php echo $readonly; ?> class="county_educational_<?php echo $i; ?>" name="county_educational[<?php echo $i; ?>]" id="county_educational_<?php echo $i; ?>" value="<?= $taxcounty->county_educational ?>" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" <?php echo $readonly; ?>class="county_educational_<?php echo $i; ?>" name="county_educational[<?php echo $i; ?>]" id="county_educational_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif



                                                                        <label title="Educational" style="<?= $pointerevents ?>"></label>

                                                                    </td>



                                                                    <td>

                                                                        <span>H</span>

                                                                        @if ($taxcounty->county_host == '1')

                                                                        <input type="checkbox" class="county_host_<?php echo $i; ?>" name="county_host[<?php echo $i; ?>]" id="county_host_<?php echo $i; ?>" value="<?= $taxcounty->county_host ?>" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" class="county_host_<?php echo $i; ?>" name="county_host[<?php echo $i; ?>]" id="county_host_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif

                                                                        <label title="HOST or EHOST" style="<?= $pointerevents ?>"></label>

                                                                    </td>



                                                                    <td>

                                                                        <span>S</span>



                                                                        @if ($taxcounty->county_splost == '1')

                                                                        <input type="checkbox" class="county_splost_<?php echo $i; ?>" name="county_splost[<?php echo $i; ?>]" id="county_splost_<?php echo $i; ?>" value="<?= $taxcounty->county_splost ?>" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" class="county_splost_<?php echo $i; ?>" name="county_splost[<?php echo $i; ?>]" id="county_splost_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif







                                                                        <label title="SPLOST" style="<?= $pointerevents ?>"></label>

                                                                    </td>



                                                                    <td>

                                                                        <span>O</span>

                                                                        @if ($taxcounty->county_other == '1')

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_other_<?php echo $i; ?>" name="county_other[<?php echo $i; ?>]" id="county_other_<?php echo $i; ?>" value="1" checked>

                                                                        @else

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_other_<?php echo $i; ?>" name="county_other[<?php echo $i; ?>]" id="county_other_<?php echo $i; ?>" value="1">

                                                                        @endif

                                                                        <label title="Other" style="<?= $pointerevents ?>"></label>

                                                                    </td>



                                                                    <td>

                                                                        <span>T</span>

                                                                        @if ($taxcounty->county_tsplost == '1')

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_tsplost_<?php echo $i; ?>" name="county_tsplost[<?php echo $i; ?>]" id="county_tsplost_<?php echo $i; ?>" value="1" checked>

                                                                        @else

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_tsplost_<?php echo $i; ?>" name="county_tsplost[<?php echo $i; ?>]" id="county_tsplost_<?php echo $i; ?>" value="1">

                                                                        @endif

                                                                        <label title="TSPLOST 1" style="<?= $pointerevents ?>"></label>

                                                                    </td>



                                                                    <td>

                                                                        <span>T2</span>

                                                                        @if ($taxcounty->county_tsplost2 == '1')

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_tsplost2<?php echo $i; ?>" name="county_tsplost2[<?php echo $i; ?>]" id="county_tsplost2_<?php echo $i; ?>" value="1" checked>

                                                                        @else

                                                                        <input type="checkbox" style="<?= $pointerevents ?>" class="county_tsplost2<?php echo $i; ?>" name="county_tsplost2[<?php echo $i; ?>]" id="county_tsplost2_<?php echo $i; ?>" value="1">

                                                                        @endif

                                                                        <label title="TSPLOST 2" style="<?= $pointerevents ?>">&nbsp;</label>

                                                                    <td>



                                                                    <td>

                                                                        <span>m</span>











                                                                        @if ($taxcounty->local_county_marta == '1')

                                                                        <input type="checkbox" <?php echo $readonly; ?> style="<?= $pointerevents ?>" class="local_county_marta_<?php echo $i; ?>" name="local_county_marta[<?php echo $i; ?>]" id="local_county_marta_<?php echo $i; ?>" value="<?= $taxcounty->local_county_marta ?>" checked>

                                                                        @else

                                                                        <input type="checkbox" <?php echo $readonly; ?> style="<?= $pointerevents ?>" class="local_county_marta_<?php echo $i; ?>" name="local_county_marta[<?php echo $i; ?>]" id="local_county_marta_<?php echo $i; ?>" value="1">

                                                                        @endif



                                                                        <label for="local_county_marta_<?php echo $i; ?>" title="Local MARTA (Atlanta MARTA)" style="<?= $pointerevents ?>"></label>









                                                                    <td>



                                                                    <td>

                                                                        <span>Ta</span>

                                                                        @if ($taxcounty->county_atlantata == '1')

                                                                        <input type="checkbox" class="county_atlantata_<?php echo $i; ?>" name="county_atlantata[<?php echo $i; ?>]" id="county_atlantata_<?php echo $i; ?>" value="1" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" class="county_atlantata_<?php echo $i; ?>" name="county_atlantata[<?php echo $i; ?>]" id="county_atlantata_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif

                                                                        <label title="Atlanta TSPLOST" style="<?= $pointerevents ?>">&nbsp;</label>

                                                                    <td>



                                                                    <td>

                                                                        <span>Tf</span>

                                                                        @if ($taxcounty->county_filtontf == '1')

                                                                        <input type="checkbox" class="county_filtontf_<?php echo $i; ?>" name="county_filtontf[<?php echo $i; ?>]" id="county_filtontf_<?php echo $i; ?>" value="1" checked style="<?= $pointerevents ?>">

                                                                        @else

                                                                        <input type="checkbox" class="county_filtontf_<?php echo $i; ?>" name="county_filtontf[<?php echo $i; ?>]" id="county_filtontf_<?php echo $i; ?>" value="1" style="<?= $pointerevents ?>">

                                                                        @endif

                                                                        <label title="Fulton TSPLOST" style="<?= $pointerevents ?>">&nbsp;</label>

                                                                    <td>

                                                                </tr>

                                                            </table>

                                                        </div>

                                                    </td>

                                                    <?php



                                                    if ($i == $stcount) { ?>



                                                        <th>
                                                            <div class="minus-btn"> <a href="{{ route('taxstate.countydelete',  ['id'=>$taxcounty->id,'countyid'=>$state->id]) }}" class="btn btn-danger" value="-" onclick="return confirmDelete()"> -</a></div>
                                                        </th>







                                                    <?  } else { ?>



                                                    <? } ?>

                                            </tr>

                                        <?php

                                                }

                                                $i++; ?>

                                        @endforeach

                                        </table>
                                    </div>

                                </div>



                                <input type="hidden" name="hidden_flag" id="hidden_flag" <?php if (isset($stcount)) { ?> value="<?= $wordCount ?>" <? } ?>>

                            </div>



                            <div class="clear"></div>



                            <div class="col-md-12">

                                <div class="Branch subttl" style="background:#deeef7; border-color:#a3d3ef;">

                                    <h4 class="text-center padleft20 bold">Personal Property Tax Information </h4>

                                </div>

                                <div class="row">

                                    <div class="col-lg-2 col-md-3 col-xs-6">

                                        <label class="control-label">Form No.</label>

                                        <input type="text" class="form-control" placeholder="Form No" id="personal_form_number" name="personal_form_number" value="{{$state->personal_form_number}}" minlength="2" maxlength="50" />

                                    </div>

                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">

                                        <label class="control-label">Form Name</label>

                                        <input type="text" class="form-control" placeholder="Form Name" id="personal_form_name" name="personal_form_name" value="{{$state->personal_form_name}}" data-toggle="tooltip" title="{{$state->personal_form_name}}" minlength="2" maxlength="50" />

                                    </div>
                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">

                                        <label class="control-label">Filling Frequency</label>

                                        <input type="text" class="form-control" name="personal_filling_frequency" id="personal_filling_frequency" value="Annually" readonly>



                                    </div>

                                    <div class="col-lg-4 col-md-5 col-xs-6 padleftzero">
                                        <label class="control-label">Period</label>
                                        <div class="input-group">
                                            <select class="form-control" id="month" name="month">
                                                <option value="">Select Month</option>
                                                <option value="January" @if($state->month=='January') selected @endif>January</option>
                                                <option value="February" @if($state->month=='February') selected @endif>February</option>
                                                <option value="March" @if($state->month=='March') selected @endif>March</option>
                                                <option value="April" @if($state->month=='April') selected @endif>April</option>
                                                <option value="May" @if($state->month=='May') selected @endif>May</option>
                                                <option value="June" @if($state->month=='June') selected @endif>June</option>
                                                <option value="July" @if($state->month=='July') selected @endif>July</option>
                                                <option value="August" @if($state->month=='August') selected @endif>August</option>
                                                <option value="September" @if($state->month=='September') selected @endif>September</option>
                                                <option value="October" @if($state->month=='October') selected @endif>October</option>
                                                <option value="November" @if($state->month=='November') selected @endif>November</option>
                                                <option value="December" @if($state->month=='December') selected @endif>December</option>
                                            </select>
                                            <select class="form-control" name="period">
                                                <option value="">Select</option>
                                                 @for ($i = 1; $i <= 31; $i++)
                                                    <option value="{{ $i }}" @if($state->period==$i) selected @endif>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>



                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero" >

                                        <label class="control-label">Due Date</label>



                                        <input type="text" class="form-control" id="personal_due_date" name="personal_due_date" value="{{$state->personal_due_date}}" placeholder="mm-dd" readOnly />

                                    </div>



                                    <div class="col-lg-2 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Telephone</label>

                                        <input type="text" class="form-control" placeholder="Telephone" id="personal_telephone" name="personal_telephone" value="{{$state->personal_telephone}}" data-toggle="tooltip" title="{{$state->personal_telephone}}" />

                                    </div>


                                    

                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">



                                        <label class="control-label">File Online</label>



                                        <select class="form-control" name="personal_file">

                                            <option value="">---Select---</option>

                                            <option value="Yes" @if($state->personal_file=='Yes') selected @endif>Yes</option>

                                            <option value="No" @if($state->personal_file=='No') selected @endif>No</option>

                                        </select>



                                    </div>



                                    <div class="col-lg-3 col-md-3 col-xs-6 padleftzero">

                                        <label class="control-label">Payment Online</label>

                                        <select class="form-control" name="personal_payment_online">

                                            <option value="">---Select---</option>

                                            <option value="Yes" @if($state->personal_payment_online=='Yes') selected @endif>Yes</option>

                                            <option value="No" @if($state->personal_payment_online=='No') selected @endif>No</option>

                                        </select>

                                    </div>


                                    
                                    <div class="col-lg-2 col-md-4 col-xs-6">

                                        <label class="control-label">Person Name</label>

                                        <input type="text" class="form-control" placeholder="Contact Person Name" id="personal_contact_name" name="personal_contact_name" value="{{$state->personal_contact_name}}" data-toggle="tooltip" title="{{$state->personal_contact_name}}" minlength="2" maxlength="50" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Contact No.</label>

                                        <input type="text" class="form-control" placeholder="Contact Telephone" id="personal_secondary_telephone" name="personal_secondary_telephone" value="{{$state->personal_secondary_telephone}}" data-toggle="tooltip" title="{{$state->personal_secondary_telephone}}" />

                                    </div>
                                    <div class="col-lg-7 col-md-6 col-xs-6" >
    
                                        <label class="control-label">Note :</label>

                                        <input type="text" name="personal_tax_note" id="personal_tax_note" value="{{$state->personal_tax_note}}" class="form-control" placeholder="Note" />

                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Email</label>

                                        <input type="email" class="form-control" placeholder="Email" name="personal_email" value="{{$state->personal_email}}" data-toggle="tooltip" title="{{$state->personal_email}}" />

                                    </div>

                                    <div class="col-lg-4 col-md-8 col-xs-6 padleftzero">

                                        <label class="control-label">Website</label>

                                        <input type="text" class="form-control" placeholder="Website url" name="personal_website" id="personal_website" value="{{$state->personal_website}}" data-toggle="tooltip" title="{{$state->personal_website}}" />

                                    </div>
                                </div>

                                <br>

                            </div>



                            <div class="clear"></div>



                            <div class="col-md-12">

                                <div class="Branch subttl" style="background:#deeef7; border-color:#a3d3ef;">

                                    <h4 class="text-center padleft20 bold">Property Tax Information </h4>

                                </div>





                                <div class="row" style="padding-left:15px;">

                                    <div class="col-lg-2 col-md-2 col-xs-6">

                                        <label class="control-label">Form No.</label>

                                        <input type="text" class="form-control" placeholder="Form No." id="property_form_number" name="property_form_number" value="{{$state->property_form_number}}" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Form Name</label>

                                        <input type="text" class="form-control" placeholder="Form Name" id="property_form_name" name="property_form_name" value="{{$state->property_form_name}}" minlength="2" maxlength="50" />

                                    </div>

                                    <!-- <div class="col-md-2 padleftzero" style="width:100px;">

                                       <select name="property_tax_year" id="property_tax_year" class="form-control fsc-input">

                                           <option value="">---Select year---</option>

                                           <option value="2020" @if($state->property_tax_year==='2020') selected @endif>2020</option>

                                           <option value="2021" @if($state->property_tax_year==='2021') selected @endif>2021</option>

                                           <option value="2022" @if($state->property_tax_year==='2022') selected @endif>2022</option>

                                           <option value="2023" @if($state->property_tax_year==='2023') selected @endif>2023</option>

                                           <option value="2024" @if($state->property_tax_year==='2024') selected @endif>2024</option>

                                           <option value="2025" @if($state->property_tax_year==='2025') selected @endif>2025</option>

                                       </select>

                                    </div> -->

                                    
                                     <div class="col-lg-3 col-md-3 col-xs-6 padleftzero">

                                        <label class="control-label">Filling Frequency</label>

                                        <select class="form-control" name="property_filling_frequency" id="property_filling_frequency">

                                            <option value="">Select</option>

                                            <option value="Annually" @if($state->property_filling_frequency=='Annually') selected @endif>Annually</option>

                                            <option value="Quarterly" @if($state->property_filling_frequency=='Quarterly') selected @endif>Quarterly</option>

                                            <option value="Monthly" @if($state->property_filling_frequency=='Monthly') selected @endif>Monthly</option>



                                        </select>

                                    </div>



                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero">

                                        <label class="control-label">Due Date</label>

                                        <input type="text" class="form-control" id="property_due_date" name="property_due_date" value="{{$state->property_due_date}}" placeholder="mm-dd-yyyy" readOnly />

                                    </div>



                                    <div class="col-lg-2 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Telephone</label>

                                        <input type="text" class="form-control" placeholder="Telephone" id="property_telephone" name="property_telephone" value="{{$state->property_telephone}}" />

                                    </div>

                                    

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero ">

                                        <label class="control-label">File Online</label>

                                        <select class="form-control" name="property_file">

                                            <option value="">---Select---</option>

                                            <option value="Yes" @if($state->property_file=='Yes') selected @endif>Yes</option>

                                            <option value="No" @if($state->property_file=='No') selected @endif>No</option>

                                        </select>

                                    </div>
                   
                                    <!--<div class="col-md-3 padleftzero" style="width:23%;">-->

                                    <!--        <label class="col-md-5" style="padding-left: 0px;  padding-right: 0; width: 45%; padding-top:5px;font-size:13px !impotant;">Payment Online</label> -->

                                    <!--        <div class="col-md-6" style="padding-right:0px;">-->

                                    <!--            <select class="form-control" name="property_payment_online" >-->

                                    <!--                <option value="">---Select---</option>-->

                                    <!--                <option value="Yes" @if($state->property_payment_online=='Yes') selected @endif>Yes</option>-->

                                    <!--                <option value="No" @if($state->property_payment_online=='No') selected @endif>No</option>-->

                                    <!--            </select>-->

                                    <!--        </div>-->

                                    <!--</div> -->

                                <div class="col-lg-9 col-md-8 col-xs-12 " >

                                    <label class="control-label">Note :</label>

                                    <input type="text" name="property_tax_note" id="property_tax_note" class="form-control" value="{{$state->property_tax_note}}" placeholder="Note" />

                                </div>
                                <div class="col-lg-2 col-md-4 col-xs-6">

                                        <label class="control-label">Person Name</label>

                                        <input type="text" class="form-control" placeholder="Contact Person Name" id="property_contact_name" name="property_contact_name" value="{{$state->property_contact_name}}" minlength="2" maxlength="50" />

                                </div>

                                <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                    <label class="control-label">Contact No.</label>

                                    <input type="text" class="form-control" placeholder="Contact Telephone" id="property_secondary_telephone" name="property_secondary_telephone" value="{{$state->property_secondary_telephone}}" />

                                </div>

                                <div class="col-lg-3 col-md-4 col-xs-6 padleftzero" >

                                    <label class="control-label">Email</label>

                                    <input type="email" class="form-control" placeholder="Email" name="property_email" value="{{$state->property_email}}" />



                                </div>

                                <div class="col-lg-4 col-md-5 col-xs-6 padleftzero">

                                    <label class="control-label">Website</label>

                                    <input type="text" class="form-control" placeholder="Website url" name="property_website" id="property_website" value="{{$state->property_website}}" />

                                </div>
                            </div>
                                









                            </div>



                            <div class="clear"></div>



                            <div class="col-md-12">

                                <div class="Branch subttl" style="background:#f7e4ba; border-color:#e0c588;">

                                    <h4 class="text-center padleft20 bold">Business Licence Information</h4>

                                </div>

                                <div class="row" style="padding-left:15px;">

                                    <div class="col-lg-2 col-md-2 col-xs-6" >

                                        <label class="control-label">Form No.</label>

                                        <input type="text" class="form-control" placeholder="Form No" id="licence_form_number" name="licence_form_number" value="{{$state->licence_form_number}}" minlength="2" maxlength="50" />

                                    </div>

                                    <div class="col-lg-2 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Form Name</label>

                                        <input type="text" class="form-control" placeholder="Form Name" id="licence_form_name" name="licence_form_name" value="{{$state->licence_form_name}}" minlength="2" maxlength="50" />

                                    </div>



                                    



                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero" >

                                        <label class="control-label">Filling Frequency</label>

                                        <select class="form-control" name="licence_filling_frequency" id="licence_filling_frequency">

                                            <option value="">Select</option>

                                            <option value="Annually" @if($state->licence_filling_frequency=='Annually') selected @endif>Annually</option>

                                            <option value="Quarterly" @if($state->licence_filling_frequency=='Quarterly') selected @endif>Quarterly</option>

                                            <option value="Monthly" @if($state->licence_filling_frequency=='Monthly') selected @endif>Monthly</option>



                                        </select>

                                    </div>

                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero" >

                                        <label class="control-label">License End Date</label>


                                        <div class="input-group">
                                                <select name="licence_tax_year" id="licence_tax_year" class="form-control fsc-input">
                                            
                                                <option value="">Select Month</option>
                                                <option value="January" @if($state->licence_tax_year=='January') selected @endif>January</option>
                                                <option value="February" @if($state->licence_tax_year=='February') selected @endif>February</option>
                                                <option value="March" @if($state->licence_tax_year=='March') selected @endif>March</option>
                                                <option value="April" @if($state->licence_tax_year=='April') selected @endif>April</option>
                                                <option value="May" @if($state->licence_tax_year=='May') selected @endif>May</option>
                                                <option value="June" @if($state->licence_tax_year=='June') selected @endif>June</option>
                                                <option value="July" @if($state->licence_tax_year=='July') selected @endif>July</option>
                                                <option value="August" @if($state->licence_tax_year=='August') selected @endif>August</option>
                                                <option value="September" @if($state->licence_tax_year=='September') selected @endif>September</option>
                                                <option value="October" @if($state->licence_tax_year=='October') selected @endif>October</option>
                                                <option value="November" @if($state->licence_tax_year=='November') selected @endif>November</option>
                                                <option value="December" @if($state->licence_tax_year=='December') selected @endif>December</option>
                                            </select>
                                            <select class="form-control" name="licence_date">
                                                <option value="">Select</option>
                                                 @for ($i = 1; $i <= 31; $i++)
                                                    <option value="{{ $i }}" @if($state->licence_date==$i) selected @endif>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        </select>

                                    </div>



                                    <div class="col-lg-2 col-md-4 col-xs-6  padleftzero">

                                        <label class="control-label">Due Date</label>

                                        <!--<input type="text" class="date-own form-control" id="personal_due_date" name="personal_due_date" value="{{$state->personal_due_date}}" placeholder="mm-dd-yyyy" readOnly/>-->

                                            <div class="input-group">
                                                <select name="licence_due_month" id="licence_due_month" class="form-control fsc-input">
                                            
                                                <option value="">Select Month</option>
                                                <option value="January" @if($state->licence_due_month=='January') selected @endif>January</option>
                                                <option value="February" @if($state->licence_due_month=='February') selected @endif>February</option>
                                                <option value="March" @if($state->licence_due_month=='March') selected @endif>March</option>
                                                <option value="April" @if($state->licence_due_month=='April') selected @endif>April</option>
                                                <option value="May" @if($state->licence_due_month=='May') selected @endif>May</option>
                                                <option value="June" @if($state->licence_due_month=='June') selected @endif>June</option>
                                                <option value="July" @if($state->licence_due_month=='July') selected @endif>July</option>
                                                <option value="August" @if($state->licence_due_month=='August') selected @endif>August</option>
                                                <option value="September" @if($state->licence_due_month=='September') selected @endif>September</option>
                                                <option value="October" @if($state->licence_due_month=='October') selected @endif>October</option>
                                                <option value="November" @if($state->licence_due_month=='November') selected @endif>November</option>
                                                <option value="December" @if($state->licence_due_month=='December') selected @endif>December</option>
                                            </select>
                                            <select type="text" class="form-control" id="licence_due_date" name="licence_due_date" value="{{$state->licence_due_date}}" placeholder="mm-dd-yyyy" />
                                                <option value="">Select</option>
                                                 @for ($i = 1; $i <= 31; $i++)
                                                    <option value="{{ $i }}" @if($state->licence_due_date== $i) selected @endif>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Telephone</label>

                                        <input type="text" class="form-control" placeholder="Telephone" id="licence_telephone" name="licence_telephone" value="{{$state->licence_telephone}}" />

                                    </div>

                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero" >

                                        <label class="control-label">File Online</label>



                                        <select class="form-control" name="licence_file" id="licence_file">

                                            <option value="">---Select---</option>

                                            <option value="Yes" @if($state->licence_file=='Yes') selected @endif>Yes</option>

                                            <option value="No" @if($state->licence_file=='No') selected @endif>No</option>

                                        </select>



                                    </div>

                                    <div class="col-lg-2 col-md-3 col-xs-6 padleftzero" >

                                        <label class="control-label">Payment Online</label>

                                        <select class="form-control" name="licence_payment_online" id="licence_payment_online">

                                            <option value="">---Select---</option>

                                            <option value="Yes" @if($state->licence_payment_online=='Yes') selected @endif>Yes</option>

                                            <option value="No" @if($state->licence_payment_online=='No') selected @endif>No</option>

                                        </select>



                                    </div>

                                    <div class="col-lg-8 col-md-6 col-xs-12" >

                                        <label class="control-label">Note :</label>

                                        <input type="text" name="licence_note" id="licence_note" class="form-control" value="{{$state->licence_note}}" placeholder="Note" />

                                    </div>



                                    


                                    <div class="col-lg-2 col-md-4 col-xs-6">

                                        <label class="control-label">Person Name</label>

                                        <input type="text" class="form-control" placeholder="Contact Person Name" id="licence_contact_name" name="licence_contact_name" value="{{$state->licence_contact_name}}" minlength="2" maxlength="50" />

                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero" >

                                        <label class="control-label">Contact No.</label>

                                        <input type="text" class="form-control" placeholder="Contact Telephone" id="licence_secondary_telephone" name="licence_secondary_telephone" value="{{$state->licence_secondary_telephone}}" />

                                    </div>
                                    <div class="col-lg-4 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Email</label>

                                        <input type="email" class="form-control" placeholder="Email" name="licence_email" value="{{$state->licence_email}}" />

                                    </div>
                                    <div class="col-lg-3 col-md-6 col-xs-6 padleftzero" >

                                        <label class="control-label">Website</label>

                                        <input type="text" class="form-control" placeholder="Website url" name="licence_website" id="licence_website" value="{{$state->licence_website}}" />

                                    </div>

                                    
                                </div>

                                <div class="clear"></div>



                                <div class="Branch subttl" style="background:#00b1ce; border-color:#016373;">

                                    <div class="" style="position: relative;">

                                        <h1>Legal Newspaper Agency Information</h1>

                                        <a href="{{route('howtodo.index')}}" target="_blank" class="pull-right" style="float: right;text-align: right;margin-top: -18px;font-weight: bold;padding: 0px 0 !important;border-radius:0px;margin-right: 5px;"><b>HTD</b></a>

                                    </div>

                                </div>

                                <div class="row" >

                                    <!--   <div class="col-md-2" style="width:12%">

                                                <label class="control-label">Form No.</label> 

                                                <input type="text" class="form-control" placeholder="Form No" id="licence_form_number" name="licence_form_number" value="{{$state->licence_form_number}}" minlength="2" maxlength="50"/>

                                            </div> -->

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Newspaper Name</label>

                                        <input type="text" class="form-control" placeholder="Newspaper Name" id="newzpaper_name" name="newzpaper_name" data-toggle="tooltip" title="{{$state->newzpaper_name}}" value="{{$state->newzpaper_name}}" minlength="2" maxlength="50" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Email</label>

                                        <input type="email" class="form-control" placeholder="Email" name="newzpaper_email" value="{{$state->newzpaper_email}}" data-toggle="tooltip" title="{{$state->newzpaper_email}}" />

                                    </div>

                                    

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Telephone</label>

                                        <input type="text" class="form-control" placeholder="Telephone" id="newzpaper_telephone" name="newzpaper_telephone" value="{{$state->newzpaper_telephone}}" data-toggle="tooltip" title="{{$state->newzpaper_telephone}}" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="">Fax</label>

                                        <input type="text" class="form-control" placeholder="Fax" id="newzpaper_fax" name="newzpaper_fax" value="{{$state->newzpaper_fax}}" data-toggle="tooltip" title="{{$state->newzpaper_fax}}" />

                                    </div>


                                    <div class="col-lg-6 col-md-4 col-xs-6" >

                                        <label class="">Address</label>

                                        <input type="text" class="form-control" placeholder=" Address" id="newzpaper_address" name="newzpaper_address" value="{{$state->newzpaper_address}}" data-toggle="tooltip" title="{{$state->newzpaper_address}}" />

                                    </div>


                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="">City</label>

                                        <input type="text" class="form-control" placeholder="City" id="newzpaper_city" name="newzpaper_city" value="{{$state->newzpaper_city}}" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="">Zip Code</label>

                                        <input type="text" class="form-control" placeholder="ZIP Code" id="newzpaper_zip" name="newzpaper_zip" value="{{$state->newzpaper_zip}}" />

                                    </div>

                                    <div class="col-lg-9 col-md-8 col-xs-6">

                                        <label class="control-label">Note :</label>

                                        <input type="text" name="newzpaper_note" id="newzpaper_note" class="form-control" value="{{$state->newzpaper_note}}" placeholder="Note" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero" >

                                        <label class="">Fees</label>

                                        <input type="text" class="form-control" placeholder="Fees" id="newzpaper_fees" name="newzpaper_fees" value="{{$state->newzpaper_fees}}" onblur="change_newzpaper_fees_value()" />

                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6">

                                        <label class="control-label">Contact Name</label>

                                        <input type="text" class="form-control" placeholder="Contact Name" id="newzpaper_contact_name" name="newzpaper_contact_name" value="{{$state->newzpaper_contact_name}}" data-toggle="tooltip" title="{{$state->newzpaper_contact_name}}" minlength="2" maxlength="50" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Contact No</label>

                                        <input type="text" class="form-control" placeholder="Contact No" id="newzpaper_contactno" name="newzpaper_contactno" value="{{$state->newzpaper_contactno}}" data-toggle="tooltip" title="{{$state->newzpaper_contactno}}" />

                                    </div>

                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Contact Email</label>

                                        <input type="email" class="form-control" placeholder="Email" name="newzpaper_contactemail" value="{{$state->newzpaper_contactemail}}" data-toggle="tooltip" title="{{$state->newzpaper_contactemail}}" />

                                    </div>
                                    <div class="col-lg-3 col-md-4 col-xs-6 padleftzero">

                                        <label class="control-label">Website</label>

                                        <input type="text" class="form-control" placeholder="Website url" name="newzpaper_website" id="licence_website" data-toggle="tooltip" title="{{$state->newzpaper_website}}" value="{{$state->newzpaper_website}}" />

                                    </div>

                                </div>



                                <div class="card-footer">
                                    <div class="col-xs-12">
                                        <div class="btn-box">
                                            <ul>
                                                <li><input class="btn_new_save btn-primary1" style="margin-right:20px;" type="submit" name="submit" value="Save"></li>
                                                <li><a class="btn_new_cancel" href="{{url('fac-Bhavesh-0554/taxstate')}}">Cancel</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>







                            </div>



                        </form>

                    </div>

                </div>

            </div>

    </section>









    <div id="myModalRateHistory" class="modal fade in" role="dialog">

        <div class="modal-dialog" style="width:85%;">

            <form method="post" action="https://www.financialservicecenter.net/fac-Bhavesh-0554/addcoversationsheet" class="form-horizontal" enctype="multipart/form-data">

                <input type="hidden" name="_token" value="acn1pVyDuaK9dWorfAr0MjcZb2MICKGLmSYwIYQq">

                <!-- Modal content-->

                <div class="modal-content">

                    <div class="modal-header">



                        <h3 class="modal-title">



                            <div> <b>Rate History</b><a href="{{route('pdfview',$state->id)}}" target="_blank" style="float:right;margin-right: 10px;" class="btn btn-danger  fa fa-file-pdf-o" value="+"></a></div>

                        </h3>

                        <button type="button" class="close" data-dismiss="modal">×</button>

                    </div>

                    <div class="modal-body">

                        <div style="margin-left: auto;padding: 0px 40px;">

                            <div class="form-group">

                                <div class="row">

                                    <div class="col-md-12">

                                        <table class="table table-bordered table-striped" id="mytable">

                                            <tr id="row1">

                                                <!--<th>#Sr.</th>-->

                                                <input type="hidden" name="" id="hidden_saltax_year" <?php if (isset($countyrecord->county_tax_year)) { ?>value="{{{$countyrecord->county_tax_year}}}" <? } else { ?> value="" <? } ?>>

                                                <input type="hidden" name="" id="hidden_saltax_month" <?php if (isset($countyrecord->county_tax_month)) { ?>value="{{{$countyrecord->county_tax_month}}}" <? } else { ?> value="" <? } ?>>

                                                <th>Year</th>

                                                <th>Month</th>

                                                <th width="30%">State Sales Tax Rate<span style="font-size: 14px; padding:0px;visibility:hidden;"> + </span>County Sales Tax Rate</th>

                                                <th>County Sales Rate Type</th>



                                            </tr>

                                            <tr id="row2">

                                                <?php $i = 0; ?>

                                                @foreach($county as $taxcounty)

                                                <!--<td>-->

                                                <!--    <div class="col-md-3"><?php //echo $i;
                                                                                ?></div>-->

                                                <!--</td>-->



                                                <td>

                                                    <div class="">

                                                        <select readonly id="county_tax_year_<?php echo $i; ?>" class="form-control fsc-input" style="width:80px;margin:auto;pointer-events: none;">

                                                            <option value="">Select year</option>

                                                            <option value="2024" @if($taxcounty->county_tax_year=='2024') selected @endif>2024</option>

                                                            <option value="2025" @if($taxcounty->county_tax_year=='2025') selected @endif>2025</option>

                                                        </select>

                                                    </div>

                                                </td>



                                                <td>

                                                    <div class="">

                                                        <input type="hidden" id="sid_<?php echo $i; ?>" name="" value="{{$taxcounty->id}}">

                                                        <input type="hidden" id="countysalesid_<?php echo $i; ?>" name="" value="{{$taxcounty->countysalesid}}">

                                                        <select name="" readonly id="county_tax_month_<?php echo $i; ?>" class="form-control fsc-input" style="width:80px;margin:auto;pointer-events: none;">

                                                            <option value="">Select month</option>

                                                            <option value="01" @if($taxcounty->county_tax_month=='01') selected @endif>January</option>

                                                            <option value="02" @if($taxcounty->county_tax_month=='02') selected @endif>February</option>

                                                            <option value="03" @if($taxcounty->county_tax_month=='03') selected @endif>March</option>

                                                            <option value="04" @if($taxcounty->county_tax_month=='04') selected @endif>April</option>

                                                            <option value="05" @if($taxcounty->county_tax_month=='05') selected @endif>May</option>

                                                            <option value="06" @if($taxcounty->county_tax_month=='06') selected @endif>June</option>

                                                            <option value="07" @if($taxcounty->county_tax_month=='07') selected @endif>July</option>

                                                            <option value="08" @if($taxcounty->county_tax_month=='08') selected @endif>August</option>

                                                            <option value="09" @if($taxcounty->county_tax_month=='09') selected @endif>September</option>

                                                            <option value="10" @if($taxcounty->county_tax_month=='10') selected @endif>October</option>

                                                            <option value="11" @if($taxcounty->county_tax_month=='11') selected @endif>November</option>

                                                            <option value="12" @if($taxcounty->county_tax_month=='12') selected @endif>December</option>

                                                        </select>

                                                    </div>

                                                </td>

                                                <td>

                                                    <div class="" style="width:100%;display: inline-flex;">

                                                        <input type="text" readonly="" name="" style="width:120px;margin: auto;margin-right: 10px;pointer-events: none; text-align:center;" value="{{$taxcounty->county_tax_personal_rate}}" id="county_tax_personal_rate_<?php echo $i; ?>" class="form-control txtinput_1" placeholder="Rate" />



                                                        <input type="text" readonly="" name="" style="width:120px;margin: auto;margin-right: 10px;pointer-events: none;text-align:center;" value="{{$taxcounty->county_salce_tax_rate}}" id="county_salce_tax_rate_<?php echo $i; ?>" class="form-control saltxtinput_1" placeholder="Rate" />



                                                    </div>

                                                </td>



                                                <td style="padding-top:0px!important; padding-right:0px!important;">

                                                    <div class="salestaxckbox">

                                                        <table style="margin:auto;">

                                                            <tr>

                                                                <td>

                                                                    <span>M</span>







                                                                    <input type="checkbox" readonly="" style="pointer-events: none;" class="county_marta_<?php echo $i; ?>" id="county_marta_<?php echo $i; ?>" value="1" <?php if ($taxcounty->county_marta == '1') {
                                                                                                                                                                                                                                echo  'checked';
                                                                                                                                                                                                                            } ?>>

                                                                    <label for="county_marta_<?php echo $i; ?>" title="SPLOST"></label>

                                                                </td>

                                                </td>

                                                <td>



                                                    <span>L</span>











                                                    <input type="checkbox" readonly="" style="pointer-events: none;" class="county_lost_<?php echo $i; ?>" id="county_lost_<?php echo $i; ?>" value="1" <?php if ($taxcounty->county_lost == '1') {
                                                                                                                                                                                                            echo  'checked';
                                                                                                                                                                                                        } ?>>

                                                    <label for="county_lost_<?php echo $i; ?>" title="LOST"></label>





                                                </td>

                                                <td>

                                                    <span>E</span>

                                                    <input type="checkbox" readonly="" class="" name="" id="" value="1" <?php if ($taxcounty->county_educational == '1') {
                                                                                                                            echo  'checked';
                                                                                                                        } ?> style="pointer-events: none;">

                                                    <label title="Educational"></label>

                                                </td>



                                                <td>

                                                    <span>H</span>

                                                    @if ($taxcounty->county_host == '1')

                                                    <input type="checkbox" class="county_host_<?php echo $i; ?>" name="" id="county_host_<?php echo $i; ?>" value="1" checked>

                                                    @else

                                                    <input type="checkbox" class="county_host_<?php echo $i; ?>" name="" id="county_host_<?php echo $i; ?>" value="1">

                                                    @endif

                                                    <label for="county_host_<?php echo $i; ?>" data-toggle="tooltip" data-placement="top" title="HOST or EHOST"></label>

                                                </td>



                                                <td>

                                                    <span>S</span>



                                                    <input type="checkbox" class="county_splost_<?php echo $i; ?>" name="" id="county_splost_<?php echo $i; ?>" value="1" <?php if ($taxcounty->county_splost == '1') {
                                                                                                                                                                                echo  'checked';
                                                                                                                                                                            } ?>>



                                                    <label for="county_splost_<?php echo $i; ?>" data-toggle="tooltip" data-placement="top" title="SPLOST"></label>

                                                </td>



                                                <td>

                                                    <span>O</span>

                                                    @if ($taxcounty->county_other == '1')

                                                    <input type="checkbox" class="county_other_<?php echo $i; ?>" name="" id="county_other_<?php echo $i; ?>" value="1" checked>

                                                    @else

                                                    <input type="checkbox" class="county_other_<?php echo $i; ?>" name="" id="county_other_<?php echo $i; ?>" value="1">

                                                    @endif

                                                    <label for="county_other_<?php echo $i; ?>" data-toggle="tooltip" data-placement="top" title="Other"></label>

                                                </td>



                                                <td>

                                                    <span>T</span>

                                                    @if ($taxcounty->county_tsplost == '1')

                                                    <input type="checkbox" class="county_tsplost_<?php echo $i; ?>" name="" id="county_tsplost_<?php echo $i; ?>" value="1" checked>

                                                    @else

                                                    <input type="checkbox" class="county_tsplost_<?php echo $i; ?>" name="" id="county_tsplost_<?php echo $i; ?>" value="1">

                                                    @endif

                                                    <label for="county_tsplost_<?php echo $i; ?>" data-toggle="tooltip" data-placement="top" title="TSPLOST 1"></label>

                                                </td>



                                                <td>

                                                    <span>T2</span>

                                                    @if ($taxcounty->county_tsplost2 == '1')

                                                    <input type="checkbox" style="pointer-events: none;" class="county_tsplost2<?php echo $i; ?>" name="" id="county_tsplost2_<?php echo $i; ?>" value="1" checked>

                                                    @else

                                                    <input type="checkbox" style="pointer-events: none;" class="county_tsplost2<?php echo $i; ?>" name="" id="county_tsplost2_<?php echo $i; ?>" value="1">

                                                    @endif

                                                    <label title="TSPLOST 2">&nbsp;</label>

                                                <td>



                                                <td>

                                                    <span>m</span>





                                                    <input type="checkbox" readonly="" style="pointer-events: none;" class="local_county_marta_<?php echo $i; ?>" id="local_county_marta_<?php echo $i; ?>" value="1" <?php if ($taxcounty->local_county_marta == '1') {
                                                                                                                                                                                                                            echo  'checked';
                                                                                                                                                                                                                        } ?>>

                                                    <label title="Local MARTA (Atlanta MARTA)">&nbsp;</label>

                                                <td>



                                                <td>

                                                    <span>Ta</span>

                                                    @if ($taxcounty->county_atlantata == '1')

                                                    <input type="checkbox" class="county_atlantata_<?php echo $i; ?>" name="" id="county_atlantata_<?php echo $i; ?>" value="1" checked style="pointer-events: none;">

                                                    @else

                                                    <input type="checkbox" class="county_atlantata_<?php echo $i; ?>" name="" id="county_atlantata_<?php echo $i; ?>" value="1" style="pointer-events: none;">

                                                    @endif

                                                    <label title="Atlanta TSPLOST">&nbsp;</label>

                                                <td>



                                                <td>

                                                    <span>Tf</span>

                                                    @if ($taxcounty->county_filtontf == '1')

                                                    <input type="checkbox" class="county_filtontf_<?php echo $i; ?>" name="" id="county_filtontf_<?php echo $i; ?>" value="1" checked style="pointer-events: none;">

                                                    @else

                                                    <input type="checkbox" class="county_filtontf_<?php echo $i; ?>" name="" id="county_filtontf_<?php echo $i; ?>" value="1" style="pointer-events: none;">

                                                    @endif

                                                    <label title="Fulton TSPLOST">&nbsp;</label>



                                                </td>

                                        </table>

                                    </div>







                                    </tr>

                                    <?php



                                    $i++; ?>

                                    @endforeach

                                    </table>

                                </div>

                            </div>

                            <!-- <div class="row">

                        <label class="control-label col-md-3 no_resp" style="width:35%; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>

                        <div class="col-md-2 col-sm-4 col-xs-5">

                            <button class="btn_new_save btn-primary1" data-dismiss="modal" style="margin-bottom:0px !important;">Save</button>

                        </div>

                        <div class="col-md-2 col-sm-4 col-xs-5">

                           <button class="btn_new_cancel" data-dismiss="modal" style="margin-bottom:0px !important;">Cancel</button>

                        </div>

                     </div> -->

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->

                </div>

        </div>

        </form>

    </div>

</div>

























<!--</div>-->





<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>



<script>
    function change_newzpaper_fees_value() {

        var newzpaper_fees = $("#newzpaper_fees").val();

        var reg = newzpaper_fees.replace('$ ', '');

        var noCommas = reg.replace(/,/g, '');

        var newzpaper_fees1 = parseFloat(Math.round(noCommas * 100) / 100).toFixed(2);

        var newzpaper_fees11 = newzpaper_fees1.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        var newzpaper_fees111 = '$ ' + newzpaper_fees11;

        $("#newzpaper_fees").val(newzpaper_fees111);



    }

    $(document).ready(function() {

        $('[data-toggle="tooltip"]').tooltip();

    });

    
</script>

<script>
    $(document).ready(function() {
    $('#state_county_first').on('change', function() {
        var statecounty = $("#state_county_first").val();
        var fullcounty = statecounty;
        console.log(fullcounty);

        // Ensure URL is properly formatted
        var url = '{!! URL::to('getCountytaxstate') !!}?filecounty=' + encodeURIComponent(fullcounty);

        $.get(url, function(data) {
            console.log(data);

            // Clear previous options
            $('#county').empty();

            // Append new options
            // $('#county').append('<option value="">---Select---</option>');
            if (data.length > 0) {
                $.each(data, function(index, item) {
                    $('#county').append('<option value="' + item.value + '">' + item.text + '</option>');
                });
            }
        }).fail(function() {
            console.error("Request failed.");
        });
    });
});
</script>

<script>
    $('document').ready(function() {
        $('#county').on('change', function() {
            var id1 = $("#county").val();
            var id2 = $("#state_county_first").val();
            var fullid = id1;
            console.log(fullid);
            $.get('{!!URL::to('getCountycodetax')!!}?filename=' + fullid + '&filename2=' + id2,
                function(data) {
                    console.log(data);
                    if (data == "") {
                    } else {
                        $('#countycode').val(data.county_code);
                    }
                });
        });

    });
</script>

<script>
    $('document').ready(function() {

        $('#personal_tax_year').on('change', function() {

            var id1 = $("#personal_tax_year").val();

            $('#personal_due_date').val('Apr-01');

        });



    });
</script>





<script type="text/javascript">
    $(document).ready(function()

        {

            (function($) {

                var minNumber = -100;

                var maxNumber = 100;

                $('.spinner .btn:first-of-type').on('click', function() {

                    if ($('.spinner input').val() == maxNumber) {

                        return false;

                    } else {

                        $('.spinner input').val(parseInt($('.spinner input').val(), 10) + 5 + '%');

                    }

                });



                $('.txtinput_1').on("blur", function() {

                    var inputVal = parseFloat($(this).val().replace('%', '')) || 0

                    if (minNumber > inputVal) {

                        inputVal = -100;

                    } else if (maxNumber < inputVal) {

                        inputVal = 100;

                    }

                    $(this).val(inputVal.toFixed(2) + '%');

                });



                $('.saltxtinput_1').on("blur", function() {

                    var inputVal = parseFloat($(this).val().replace('%', '')) || 0

                    if (minNumber > inputVal) {

                        inputVal = -100;

                    } else if (maxNumber < inputVal) {

                        inputVal = 100;

                    }

                    $(this).val(inputVal.toFixed(2) + '%');

                });



                $('.spinner .btn:last-of-type').on('click', function() {

                    if ($('.spinner input').val() == minNumber) {

                        return false;

                    } else {

                        $('.spinner input').val(parseInt($('.spinner input').val(), 10) - 5 + '%');

                    }

                });

            })(jQuery);





            var k = '<?php echo $wordCount ?>';

            //var k=1;

            $(".add-row").click(function() {





                k++;



                markup = "<tr class=" + k + "><td class='years'><select name='county_tax_year[" + k + "]' id='county_tax_year_" + k + "' class='form-control fsc-input' style='width:80px;margin:auto;'><option>Select year</option> </select></td><td><div class=''> <select name='county_tax_month[" + k + "]' id='county_tax_month_" + k + "' class='form-control fsc-input' style='width:80px;margin:auto'><option>Select month</option></select></div></td><td><div class='' style='width:100%;display: inline-flex;'><input type='text' name='county_tax_personal_rate[" + k + "]' id='county_tax_personal_rate_" + k + "' class='form-control txtinput_" + k + "' style='width:120px;margin: auto;margin-right: 10px; text-align:center'  placeholder='Rate' value='<?php if (isset($singlecountyRow)) { ?> <?= $singlecountyRow->county_tax_personal_rate ?> <? } ?>'/> <h3 style='margin:0px;'> + </h3> <input type='text' name='county_salce_tax_rate[" + k + "]' id='county_salce_tax_rate_" + k + "' class='form-control saltxtinput_" + k + "' style='width:120px;margin: auto;margin-right: 10px;text-align:center'  placeholder='Rate'  value=' <?php if (isset($singlecountyRow)) { ?><?= $singlecountyRow->county_salce_tax_rate ?> <? } ?>'/> <h3 style='margin:0px;'> + </h3><td style='padding-top:0px!important; padding-right:0px!important;'><div class='salestaxckbox'><table style='margin:auto;'><tr><td><span>M</span><input type='checkbox' name='county_marta[" + k + "]' id='county_marta_" + k + "'value='1'<?php if (isset($singlecountyRow)) { ?> <?php if ($singlecountyRow->county_marta == '1') { ?> checked <? } ?> <? } ?>><label for='county_marta_" + k + "' data-toggle='tooltip' data-placement='top' title='MARTA'></label></td><td><span>L</span><input type='checkbox' name='county_lost[" + k + "]' id='county_lost_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?> <?php if ($singlecountyRow->county_lost == '1') { ?> checked <? } ?><? } ?>><label for='county_lost_" + k + "' data-toggle='tooltip' data-placement='top' title='Lost'> </label></td><td><span>E</span><input type='checkbox' name='county_educational[" + k + "]' id='county_educational_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->county_educational == '1') { ?> checked <? } ?> <? } ?>><label for='county_educational_" + k + "' data-toggle='tooltip' data-placement='top' title='Educational'></label></td><td><span>H</span><input type='checkbox' name='county_host[" + k + "]' id='county_host_" + k + "' value='1'  <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->county_host == '1') { ?> checked <? } ?><? } ?>><label for='county_host_" + k + "' data-toggle='tooltip' data-placement='top' title='HOST or EHOST'></label></td><td><span>S</span><input type='checkbox' name='county_splost[" + k + "]' id='county_splost_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?> <?php if ($singlecountyRow->county_splost == '1') { ?> checked <? } ?><? } ?>><label for='county_splost_" + k + "' data-toggle='tooltip' data-placement='top' title='SPLOST'></label></td><td><span>O</span><input type='checkbox' name='county_other[" + k + "]' id='county_other_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->county_other == '1') { ?> checked <? } ?><? } ?> ><label for='county_other_" + k + "' data-toggle='tooltip' data-placement='top' title='Other'></label></td><td><span>T</span><input type='checkbox' name='county_tsplost[" + k + "]' id='county_tsplost_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?>  <?php if ($singlecountyRow->county_tsplost == '1') { ?> checked <? } ?><? } ?>><label for='county_tsplost_" + k + "' data-toggle='tooltip' data-placement='top' title='TSPLOST 1'></label></td><td><span>T2</span><input type='checkbox' name='county_tsplost2[" + k + "]' id='county_tsplost2_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?> <?php if ($singlecountyRow->county_tsplost2 == '1') { ?> checked <? } ?><? } ?> ><label for='county_tsplost2_" + k + "' data-toggle='tooltip' data-placement='top' title='TSPLOST 2'>&nbsp;</label></td><td><span>m</span><input type='checkbox' name='local_county_marta[" + k + "]' id='local_county_marta" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->local_county_marta == '1') { ?> checked <? } ?><? } ?>><label for='county_m' data-toggle='tooltip' data-placement='top' title='' data-original-title='Local MARTA (Atlanta MARTA)'>&nbsp;</label></td><td><span>Ta</span><input type='checkbox' name='county_atlantata[" + k + "]' id='county_atlantata_" + k + "' value='1' <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->county_atlantata == '1') { ?> checked <? } ?><? } ?>  ><label for='county_atlantata_" + k + "' data-toggle='tooltip' data-placement='top' title='Atlanta TSPLOST'>&nbsp;</label></td><td><span>Tf</span><input type='checkbox' name='county_filtontf[" + k + "]' id='county_filtontf_" + k + "' value='1'  <?php if (isset($singlecountyRow)) { ?><?php if ($singlecountyRow->county_filtontf == '1') { ?> checked <? } ?><? } ?>><label for='county_filtontf_" + k + "' data-toggle='tooltip' data-placement='top' title='Fulton TSPLOST'>&nbsp;</label><td></tr></table></div></div></td><th><div class='minus-btn'> <button type='button' class='delete-row btn btn-danger' onclick='return confirmDelete()'>-</button></div></th></tr>";

                $("#mytable").append(markup);

                var minNumber = -100;

                var maxNumber = 100;

                $('.txtinput_' + k).on("blur", function() {

                    var inputVal = parseFloat($(this).val().replace('%', '')) || 0

                    if (minNumber > inputVal)

                    {

                        inputVal = -100;

                    } else if (maxNumber < inputVal) {

                        inputVal = 100;

                    }

                    $('.txtinput_' + k).val(inputVal.toFixed(2) + '%');

                });



                $('.saltxtinput_' + k).on("blur", function() {

                    var inputVal = parseFloat($(this).val().replace('%', '')) || 0

                    if (minNumber > inputVal)

                    {

                        inputVal = -100;

                    } else if (maxNumber < inputVal) {

                        inputVal = 100;

                    }

                    $('.saltxtinput_' + k).val(inputVal.toFixed(2) + '%');

                });







                var year = $('#hidden_saltax_year').val();

                var month = $('#hidden_saltax_month').val();

                $('#hidden_flag').val(k);





                $.ajax({

                    type: "GET",

                    data: 'year=' + year + '&month=' + month,

                    url: "{{route('getmonthyear')}}",

                    success: function(data) {

                        $('#county_tax_year_' + k).empty().append('<option value="">Select</option>' + data.year);

                        $('#county_tax_month_' + k).empty().append('<option value="">Select</option>' + data.month);



                    }

                });





                $('#county_tax_month_' + k).on('change', function() {

                    var selectyear = $(this).val();

                    $('#hidden_saltax_month').val(selectyear);





                });

                $('#county_tax_year_' + k).on('change', function() {

                    var selectyear = $(this).val();





                    var year = $('#hidden_saltax_year').val();

                    var month = $('#hidden_saltax_month').val();

                    $('#hidden_saltax_year').val(selectyear);

                    if (k > 0) {



                        if (year == selectyear) {

                            $('#hidden_saltax_month').val(month);

                        } else {

                            $('#county_tax_month_' + k).html('');


                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

                            html = '';
                            for (var i = 0; i < 12; i++) {
                                html += '<option value="' + (i + 1) + '">' + monthNames[i] + '</option>';
                            }



                            $('#county_tax_month_' + k).append(html);

                        }



                    }



                });



            });

        });









    $("body").on("click", ".delete-row", function() {





        $(this).parents("tr").remove();

    });
</script>



<script>
    $(document).ready(function() {

        $('[data-toggle="tooltip"]').tooltip();







        $('.tobacco_lic_date').datepicker({

            format: "mm-yyyy",

            startView: "months",

            minViewMode: "months",



            defaultViewDate: {

                year: '2022'

            },

            startDate: '2022', //2021 -1950

            endDate: '+1y'

        });

    });



    function pdf_generate(id) {

        alert(id);

    }
</script>



<script type="text/javascript">
    $(document).ready(function()

        {

            $('#state_county_first').on('change', function()

                {

                    var state = $("#state_county_first").val();

                    $("#county_state").val(state);

                });







            $('#property_filling_frequency').on('change', function()

                {



                    if (this.value == 'Monthly')

                    {

                        if (this.value == 'Monthly' && 'Jan' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Feb' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Mar' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Apr' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'May' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Jun' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Jul' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Aug' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Sep' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("01 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Oct' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Nov' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Dec' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        }

                    } else if (this.value == 'Quarterly')

                    {

                        if (this.value == 'Quarterly' && 'Jan' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Feb' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Mar' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Apr' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'May' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Jun' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Jul' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Aug' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Sep' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Oct' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        } else if (this.value == 'Quarterly' && 'Nov' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        } else if (this.value == 'Quarterly' && 'Dec' == '<?php echo date("M"); ?>')

                        {

                            $("#property_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        }

                    } else if (this.value == 'Annually')

                    {

                        $("#property_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                    }

                });







            $('#licence_filling_frequency').on('change', function()

                {



                    if (this.value == 'Monthly')

                    {

                        if (this.value == 'Monthly' && 'Jan' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Feb' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Mar' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Apr' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'May' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Jun' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Jul' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Aug' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Sep' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Oct' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Nov' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Monthly' && 'Dec' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        }

                    } else if (this.value == 'Quarterly')

                    {

                        if (this.value == 'Quarterly' && 'Jan' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Feb' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Mar' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("1 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Apr' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'May' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Jun' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("4 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Jul' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Aug' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Sep' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo date("M", strtotime("7 month", strtotime(date("M")))) . '-' . "01" . '-' . date("Y"); ?>');

                        } else if (this.value == 'Quarterly' && 'Oct' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        } else if (this.value == 'Quarterly' && 'Nov' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        } else if (this.value == 'Quarterly' && 'Dec' == '<?php echo date("M"); ?>')

                        {

                            $("#licence_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                        }

                    } else if (this.value == 'Annually')

                    {

                        $("#licence_due_date").val('<?php echo "Jan" . '-' . "01" . '-' . date("Y", strtotime("1 year", strtotime(date("Y")))); ?>');

                    }

                });

        });
</script>



<script>
    $("#personal_telephone").mask("(999) 999-9999");

    $("#personal_secondary_telephone").mask("(999) 999-9999");

    $("#property_telephone").mask("(999) 999-9999");

    $("#property_secondary_telephone").mask("(999) 999-9999");



    $("#licence_telephone").mask("(999) 999-9999");

    $("#newzpaper_telephone").mask("(999) 999-9999");

    $("#newzpaper_contactno").mask("(999) 999-9999");

    $("#licence_secondary_telephone").mask("(999) 999-9999");

    $("#county_telephone").mask("(999) 999-9999");

    $("#county_fax").mask("(999) 999-9999");

    $("#newzpaper_fax").mask("(999) 999-9999");
</script>
<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete Sales Tax Information?");
}
</script>



@endsection()