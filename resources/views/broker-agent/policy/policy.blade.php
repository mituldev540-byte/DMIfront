@extends('broker-agent.brokerlayouts.app')



@section('main-content')



<!-- MAIN -->



<style>

    div.dataTables_wrapper div.dataTables_info {

        padding-top: 1px;

        white-space: nowrap;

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

    

        /* .buttons-excel:hover{

        background: #008d4c !important;

    } */



    .table-title a{margin-right: 7px !important;}

    /* .buttons-pdf:hover{

        background: #f6f6f6  !important;

    }

    .buttons-print:hover{

        background: #367fa9 !important;

    } */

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

    .dt-buttons {margin-right: 130px;margin-bottom: 10px;}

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

</style>

<style>

  .btn-renew {

    display: block;

    width: 100%;

    color: #444;

    background: linear-gradient(180deg, #ffe4a3 30%, #f5c34d 70%);

    border: 1px solid #e2a616;

    padding: 8px 0px !important;

    font-size: 14px !important;

    margin-bottom: 0;

  }

  .btn-renew:hover {

    color: #444;

    background: linear-gradient(180deg, #ffe4a3 50%, #f5c34d 50%);

    border: 1px solid #1px solid #e2a616 !important;

    padding: 8px 0px !important;

    font-size: 14px !important;

  }

    .business_juris {

        width: 26%;

    }

    .add-btn {

        float: right;

        /* padding-right: 15px; */

        margin-bottom: -32px;

        position: relative;

        z-index: 1;

    }

    div.dataTables_wrapper div.dataTables_paginate {

        margin-top: 10px;

        white-space: nowrap;

        text-align: right;

    }

    td .btn-view-edit > i {

        border: 1px solid #367fa9;

        color: #3db0e1;

        height: 27px;

        width: 27px;

        line-height: 1.4;

        transition: all 0.2s;

        border-radius: 3px;

        text-align: center;

        margin: 0;

        background: none;

        display: flex;

        justify-content: center;

        align-items: center;

    }

    .fa-edit {

        color: #0f4cc5 !important;

        padding: 5px;

    }

    .fa-edit {

        color: #0f4cc5 !important;

        padding: 5px;

    }

    td .btn-view-edit, td .view-btn, td .btn-delete, td .btn-view-print {

        background: none !important;

        display: inline-block;

        cursor: pointer;

    }

    a:hover, a:focus {

        color: #3b98c8;

        text-decoration: none;

    }

    td .btn-delete > i {

        border: 1px solid #da0206;

        color: #da0206;

        height: 27px;

        width: 27px;

        line-height: 1.4;

        transition: all 0.2s;

        border-radius: 3px;

        text-align: center;

        margin: 0;

        background: none;

        display: flex;

        justify-content: center;

        align-items: center;

    }

    .fa-trash {

        color: #ef1010 !important;

        padding: 5px !important;

        margin: 0px !important;

    }

    .table > tbody > tr > td, .table > tfoot > tr > td, .table > thead > tr > td {

        vertical-align: middle;

    }

    /* .dt-buttons {

        float: right;

        margin-bottom: 10px;

        margin-right:210px;

    } */

    .w-10 {

        width: 32%;

    }

    .new_set {

        float: left;

        width: 68% !important;

        margin-left: 16% !important;

        margin-right: 20% !important;

    }

    .col-xs-6.col-md-3 > .row > .control-label, .col-xs-6.col-md-2 > .control-label, .col-xs-6.col-md-3 > .control-label, .business_tab.business_juris > .control-label, .business_tab.business_city > .control-label, .business_tab.business_county > .control-label, .business_tab.business_license > .control-label, .business_tab.business_expire > .control-label, .insu_tab.insu_state > label, .insu_tab.insu_type_l > label, .insu_tab.insu_licen_id > label, .insu_tab.insu_expire > label, .insu_tab.insu_notes > label, .insu_tab .insu_license > label {

        text-align: left !important;

        width: 100%;

    }

    .business_tab label {

        font-size: 16px;

        font-weight: normal;

    }

    .new_set {

        float: left;

        width: 68% !important;

        margin-left: 16% !important;

        margin-right: 20% !important;

    }

    .content-header {

        background: #fafbfc !important;

        color: #6c757d !important;

        padding-top: 8px !important;

        padding-bottom: 9px !important;

        text-align: center !important;

    }
/* 
    section.content-header {

        display: inline-block;

        background: #fafbfc !important;

        color: #6c757d !important;

        border: 2px solid #222 !important;

        text-align: center;

        width: 100%;

    } */

    .dashbaordheader {

        padding: 5px 11px 5px !important;

        background: #d2ebf5 !important;

    }

    .dashbaordheader h1 {

        width: 100% !important;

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

    .help-block strong { color:#bd2626; }

    .help-block { color:#bd2626; }

    .modal-dialog .modal-content {

        width: 100% !important;

        max-width: 800px;

        margin: auto;

    }

    #table3_length, #table7_length {

        width: 50%;

        text-align: left !important;

        float: left;

    }

    #table3_info, #table7_info {

        width: 50%;

        /* text-align: right !important; */

    }

    .close-btn {

	    position: absolute;

        top: 50%;

        right: 5px !important;

        transform: translateY(-50%);

        color: #000 !important;

        opacity: 1 !important;

        font-size: 25px;

        /* border: 1px solid #000 !important; */

        width: 25px;

        height: 25px;

        display: flex;

        justify-content: center;

        align-items: center;

        border-radius: 5px;

        cursor: pointer;

        margin-top: 0 !important;

    }

    button.close {

        -webkit-appearance: none;

        padding: 0;

        cursor: pointer;

        background: 0 0;

        border: 0;

    }

    .panel .panel-heading .panel-title {

        background: #4cabe2c2;

        margin: 0;

        color: #fff !important;

        font-weight: 500;

        padding: 5px;

        font-size: 27px;

        text-align: center;

    }

    .panel {

        background-color: white !important;

        margin-top: 10px;

    }

    .container-fluid {

        padding-right: 15px !important;

        padding-left: 15px !important;

        margin-right: auto ;

        margin-left: auto;

    }

    .panel-group .panel {

        margin-top: 0;

        padding: 10px 10px;

        margin: 10px 0;

    }

    .panel-group .panel {

        margin-top: 5px !important;

    }

    .panel-group .panel {

        margin-top: 5px !important;

    }

    #accordion .panel .panel-heading .panel-title {

        border-top: 3px solid #4cabe2c2 !important;

        box-shadow: 0 0 1px rgb(0 0 0 / 13%), 0 1px 3px rgb(0 0 0 / 20%);

        background-color: #fff;

        background-clip: border-box;

        border: 0 solid rgba(0, 0, 0, .125);

        border-radius: 0.25rem;

    }

    .panel .panel-heading .panel-title {

        padding: 0px;

    }

    .panel-title > a {

        display: block;

        font-size: 15px;

        color: #075387;

        padding: 15px;

        text-decoration: none;

    }

    .panel-title > a {

        text-align: left;

    }

    .panel-title > a.collapsed::before {

        float: right !important;

        content: "\f067";

    }

    .panel-title > a::before {

        padding-right: 30px;

    }

    .panel-title > a::before {

        float: right !important;

        font-family: FontAwesome;

        content: "\f068";

        padding-right: 5px;

    }

    .panel-title > a {

        font-size: 15px;

        color: #075387;

    }

	.panel .panel-body {

		padding: 15px !important;

	}

	.btn-box > ul {

		display: flex;

		justify-content: center;

		padding: 0;

		list-style: none;

		width: 100%;

		column-gap: var(--col-gap) !important;

	}

	.btn_new_save, .btn_new_cancel {

		padding: 0px !important;

		width: 78px !important;

		height: 26px !important;

		border-radius: 7px !important;

	}

	ol, ul {

		margin-top: 0;

		margin-bottom: 10px;

		list-style: none;

	}

	.btn_new_cancel {

		cursor: pointer;

		margin: 0 !important;

		margin-left: 15px !important;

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

        /* padding: 6px 8px 6px 8px !important; */

        vertical-align: middle;

    }

    .dataTables_length, .dataTables_info,.dataTables_paginate {display: inline-block;vertical-align: middle;padding-top: 0px;}

    .dataTables_length, .dataTables_info {width: 25%;}

    div.dataTables_wrapper div.dataTables_info {text-align: right !important; padding-top: 0; float: unset;}

    .dataTables_paginate{width: 50%;}

    @media (max-width:1199px) {



        .dataTables_paginate.paging_input {width: 100% !important;margin-top: 10px !important;text-align: right !important;}

        

    }

    @media (max-width:991px) {
                .dataTables_length,.dataTables_info {width: 50% !important;}
        .dataTables_paginate{width: 100%;}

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

        }}

        @media only screen and (min-width: 421px) and (max-width: 768px) {

    .panel-body {

        margin-top: 0px !important;

    }

    }

    @media (max-width: 1299px) {

        .nav-tabs > li {

            width: 25% !important;

            float: left !important;

            margin-bottom: 5px;

        }

    }

    @media (max-width:991px) {

        .form-tab label {

            padding: 5px 15px !important;

        }

    }

    @media (max-width: 600px) {

        .nav-tabs > li {

            width: 100% !important;

            margin-bottom: 5px;

            float: left !important;

        }

    }

    @media only screen and (min-width: 421px) and (max-width: 768px) {

        .panel-body {

            margin-top: 0px !important;

        }

    }

    @media only screen and (max-width: 420px) {

        .panel-body {

            margin-top: 0px !important;

        }

    }

    @media (max-width: 480px) {

        .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-8 {

            width: 100%;

        }

    }



</style>

@php

    $activeColor = DB::table('general_settings')->first();

@endphp

<div class="main">

    

    <!-- Content Header (Page header) -->



       <section class="content-header">



              <h1 class="panel-title">Insurance Policy<span style="float:right;">Add / View / Edit</span></h1>



      </section>

   

   <!-- Main content -->

   <section class="main-content">



        <div class="container-fluid">



            <div class="panel">



                <div class="panel-body">



                    <div class="">



      <div class="col-md-12">

        

     @if ( session()->has('success') )

     <div class="alert alert-success alert-dismissable">{{ session()->get('success') }}</div>

     @endif

     @if ( session()->has('error') )

     <div class="alert alert-danger alert-dismissable">{{ session()->get('error') }}</div>

     @endif  

     <div class="add-btns">



               <a href="{{route('agentpolicy.create')}}"  data-target="#addWCCode"  class="btn btn-primary add_new_emp" style="margin-right: 0 !important; min-width:120px">Add Policy</a>



       </div>

 <?php $comericialline = DB::table('cust_commricial_ind')->get();

        $bondline = DB::table('cust_commricial_bond')->get();

        $healthline = DB::table('cust_commricial_health')->get();

        $lifeline = DB::table('cust_commricial_life')->get();

        $annuityline = DB::table('cust_commricial_annuity')->get(); ?>

     <div class="table-responsive">

      <table class="table table-hover table-bordered" id="insurance">

       <thead>

        <tr>

         <th style="width:5%; min-width:60px;">ID</th>

         <th style="width:10%; min-width:150px;">Member ID</th>

         <th style="width:10%; min-width:150px;">Member Name</th>

         <th style="width:15%; min-width:150px;">Type Of Policy</th>

         <th style="width:10%; min-width:150px;">Policy Status</th>

        

     </tr>

 </thead>

 <tbody>

@foreach($comericialline as $com)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$com->customer_id)->first();

           ?>

     <td> {{ $cus->filename ?? '' }} </td>

     <td> {{ $cus->company_name ?? '' }} </td>

     <td>{{$com->ind_name}}</td>

     <?php $commer = DB::table('commercial_industry')->where('comm_id',$com->id)->where('member_id',$com->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

            if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

 

      <td  class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

   

</tr>



@endforeach

@foreach($bondline as $bond)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$bond->customer_id)->first();

           ?>

     <td>{{ $cus->filename ?? '' }} </td>

     <td> {{ $cus->company_name ?? '' }}</td>

     <td>{{$bond->ind_name}}</td>

     <?php $commer = DB::table('commercial_bond')->where('comm_id',$bond->id)->where('member_id',$bond->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

            if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

     

</tr>



@endforeach

@foreach($healthline as $health)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$health->customer_id)->first();

           ?>

     <td>{{ $cus->filename ?? '' }}</td>

     <td>{{ $cus->company_name ?? '' }}</td>

     <td>{{$health->ind_name}}</td>

     <?php $commer = DB::table('commercial_health')->where('comm_id',$health->id)->where('member_id',$health->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            }

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

             ?>

     <td  class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

    

</tr>



@endforeach

@foreach($lifeline as $life)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$life->customer_id)->first();

           ?>

     <td>{{ $cus->filename ?? '' }}</td>

     <td>{{ $cus->company_name ?? '' }}</td>

     <td>{{$life->ind_name}}</td>

     <?php $commer = DB::table('commercial_life')->where('comm_id',$life->id)->where('member_id',$life->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};">{{$status}} </td>

     

</tr>



@endforeach

@foreach($annuityline as $annuity)

   <tr>

     <td class="text-center" style="text-align:center">{{$loop->index + 1}}</td>

     <?php $cus = DB::table('customers')->where('id',$annuity->customer_id)->first();

           ?>

     <td>{{ $cus->filename ?? '' }}</td>

     <td>{{ $cus->company_name ?? '' }}</td>

     <td>{{$annuity->ind_name}}</td>

     <?php $commer = DB::table('commercial_anuity')->where('comm_id',$annuity->id)->where('member_id',$annuity->customer_id)->orderby('id','desc')->first(); 

           $today = new \DateTime(date('m/d/Y'));

           $expiryDateTime = null;

           if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {

            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);

           }

           if(isset($expiryDateTime)){

            $status = $expiryDateTime < $today ? 'Expire' : 'Active';

            } else {

            $status = '';

            } 

             if($status == 'Active'){

                $color = $activeColor->activecolorbutton;

            }elseif($status == 'Expire'){

                 $color = $activeColor->inactivecolorbutton;

            }else{

                $color='';

            }

            

            ?>

     <td class="text-center" style="color: white;text-align:center;background-color: {{ $color }};" >{{$status}} </td>

    

</tr>



@endforeach

</tbody>    

</table>

</div>

</div>

</div>

</div>



</div>

</section>      

<!--</div>-->





<!-- Modal -->



<script>







    var table = $('#insurance').DataTable({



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



            });



            $('input.column_filter').on( 'keyup click', function () {



        filterColumn( $(this).parents('tr').attr('data-column') );



    } );



$('input.global_filter').on( 'keyup click', function () {



        filterGlobal();



    } );



 



    $('input.column_filter').on( 'keyup click', function () {



        filterColumn( $(this).parents('tr').attr('data-column') );



    } );



  table.on( 'order.dt search.dt', function () {



       table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {



          cell.innerHTML = i + 1;



          table.cell(cell).invalidate('dom'); 



       } );



    } ).draw();



       table.columns(8)



        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)



        .draw();



    $("#choice").on("change",function(){



 var _val = $(this).val();//alert(_val);



 



 if(_val == 'Inactive'){   



        table.columns(8).search(_val).draw();



  }



 else if(_val == 'New'){   



        table.columns(8).search(_val).draw();



  }



  else if(_val == 'Active'){  //alert();



         table.columns(8).search(_val).draw();



          table.columns(8)



        .search('^(?:(?!Inactive|New|1).)*$\r?\n?', true, false)



        .draw();



  }



  else{



        table



        .columns()



        .search('')



        .draw(); 



  }



  })







    







    



function filterGlobal () {



    $('#work_to_do_table').DataTable().search(



        $('#global_filter').val(),



        $('#global_regex').prop('checked'),



        $('#global_smart').prop('checked')



    ).draw();



}



 



function filterColumn ( i ) {



    $('#work_to_do_table').DataTable().column( i ).search(



        $('#col'+i+'_filter').val(),



        $('#col'+i+'_regex').prop('checked'),



        $('#col'+i+'_smart').prop('checked')



    ).draw();



}



$( "#types" ).on('change',function() {



  // For unique choice



  var selVal = $( "#types option:selected" ).val(); 



 



  if(selVal=='Createddate')  



  {



      $('#filter_global').hide();



      $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col2').show();



  }



  



  else if(selVal=='Priority')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col3').show();



  }



  else if(selVal=='Clientid')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col4').show();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col3').hide();



  }



    else if(selVal=='Clientname')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col3').hide();



      $('#filter_col5').show();



      $('#filter_col6').hide();



      $('#filter_col4').hide();



  }



   else if(selVal=='Category')  



  {



      $('#filter_global').hide();



      $('#filter_col2').hide();



      $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col6').show();



      $('#filter_col5').hide();



  }



 



  else{



      $('#filter_global').show();



       $('#filter_col3').hide();



      $('#filter_col4').hide();



      $('#filter_col5').hide();



      $('#filter_col6').hide();



      $('#filter_col2').hide();



  }



}); 







function gedtdtabyid(id,filename){



  var filename= filename;



  $('.modalmy_worktitle').text(filename);



  recordId=id;



  $.ajax({



    url: '/Mohan-BA-Admin/get-record/' + recordId,



    type: 'GET',



    success: function(response) {



        console.log(response);



        $('.selectclientid').val(response.clientid);



        $('#details').val(response.regarding);



        $('#worktodoid').val(response.id);



        $('#emp_id').val(response.emp_id);



        $('#employeeid').val(response.employee_id);



        var dateParts = response.worknew_duedate.split("-");

        var formattedDate = dateParts[1] + "/" + dateParts[2] + "/" + dateParts[0];

        $('#mywork_due_date').val(formattedDate);



    },



    error: function(xhr) {



        console.log(xhr.responseText); 



    }



});



}



$(document).ready(function() {



     var thisss = $('#work_relation').val();



     if (thisss == 'Client') {



         $('.work_clientid').show();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('.type_of_works').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'EE/User') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').show();



         $('.type_of_works').show();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'Vendor') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').show();



         $('.type_of_works').show();



         $('#work_bankid').hide();



         $('#work_otherid').hide();



     } else if (thisss == 'Bank') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').show();



         $('.type_of_works').show();



         $('#work_otherid').hide();



     } else if (thisss == 'Other') {



         $('.work_clientid').hide();



         $('#work_employeeuserid').hide();



         $('#work_vendorid').hide();



         $('#work_bankid').hide();



         $('#work_otherid').show();



         $('.type_of_works').show();



     }















 var id = $('#servicetype').val();







  $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)



      {  



        



        $('#serviceslists').empty();



        $('#serviceslists').append('<option value="">Select</option>');



      



        $.each(data, function(index, subcatobj)



        {



          if(subcatobj.servicename=="Tax-Form Preparation Service"){



            var selected = "selected";



          }else{



                var selected = "";



          }







         $('#serviceslists').append('<option value="'+subcatobj.servicename+'" '+selected+'>'+subcatobj.servicename+'</option>');



      



     })







    });







 });











  $(document).on('change','#servicetype', function()



    {



        //console.log('htm');



        var id = $(this).val();











    



      $.get('{!!URL::to('myworkservicetype')!!}?id='+id, function(data)



      {  



        



        $('#serviceslists').empty();



        $('#serviceslists').append('<option value="">Select</option>');



      



        $.each(data, function(index, subcatobj)



        {



         $('#serviceslists').append('<option value="'+subcatobj.servicename+'">'+subcatobj.servicename+'</option>');



      



     })







    });







  });







  var date = new Date();



date.setDate(date.getDate());







$(".opendate").datepicker({



             autoclose: true,



             format: "mm/dd/yyyy",



          });







$('#new_client').on('click',function(){



          $('#search').hide();



          $('#client_name').removeAttr("readonly");



      });



      $('#already_client').on('click',function(){



         $('#search').show();



         $('#client_name').attr("readonly","readonly");



     });



      $('#work_priority').on('change',function(){



         var selectedItem = $('#work_priority').find(":selected").val();



         //alert(selectedItem);



         if( selectedItem == "Appoinment"){



             $('#mywork_due_date').removeAttr("required");



             $('#showDate').hide();



         }else if(selectedItem == "Time Sensitive" ||selectedItem == "Regular" || selectedItem == "Urgent"){



             $('#mywork_due_date').attr("required","required");



             $('#showDate').show();



         }else{



             $('#showDate').hide();



         }



     });







      $("#mywork_form").validate({



        



       



      



     });



















  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').select2();



  // $('.selectclientid,.selectemployee,.selectvendor,.selectbank').on('select2:opening select2:closing', function (event) {



  //     var $searchfield = $(this).parent().find('.select2-search__field');



  //     $searchfield.prop('disabled', true);



  // });





</script>

<style>



    .dataTables_filter{display:block;}



</style>

@endsection()