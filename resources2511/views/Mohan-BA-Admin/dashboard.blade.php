@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>
    .padd-b {
        padding: 0 !important;
        padding-bottom: 0px !important;
    }
    .panel-body.accordion-body {
        padding-top: 10px !important;
    }
    #table1_filter {
	margin-bottom: 10px;
}
    .panel-group .panel {
        margin-top: 0;
        padding: 10px 10px;
        margin: 10px 0;
        padding-bottom: 10px;
    }
    .panel-group .panel {
	margin-top: 0px !important;
}
#accordion .panel .panel-heading .panel-title {
	border: 3px solid #4cabe2c2 !important;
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
	color: #00c0ef;
	padding: 15px;
	text-decoration: none;
}
.panel-title > a {
	text-align: left;
}
/* .panel-title > a.collapsed::before {
	float: right !important;
	content: "\f067";
} */
/* .panel-title > a::before {
	padding-right: 30px;
}
.panel-title > a::before {
	float: right !important;
	font-family: FontAwesome;
	content: "\f068";
	padding-right: 5px;
} */
.panel-title > a {
	font-size: 15px;
	color: #075387;
}
.btn-primary1 {
	background-color: #e0f3ff;
	border-color: #075387;
	color: #075387;
}
.fa-trash {
	padding: 0px !important;
}
.fa-trash {
	color: #ef1010 !important;
	padding: 5px;
}
    /* .panel-title > a {
        display: block;
        font-size: 18px;
        color: black;
        padding: 15px;
        text-decoration: none;
    } */
    
    .panel {
        -webkit-border-radius: 3px;
        -moz-border-radius: 3px;
        border-radius: 3px;
        -moz-box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        -webkit-box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        margin-bottom: 30px;
        border: 1px solid #29abe2;
        padding-bottom: 0px !important;
    }
    .panel .panel-heading {
        padding-top: 10px;
        padding-bottom: 1px;
        position: relative;
    }
    footer {
	position: absolute;
	bottom: 0;
	right: 0;
	padding-top: 15px;
	padding-bottom: 0;
}
.panel{

    margin-bottom:10px !important;

}

    .btn-view-edit{

        background: #fff !important;

    }

    
    textarea.form-control{

        height:auto!important;

    }

    .modal-header {

        border-bottom-color: #caa335;

        background: #ffe97d;

        color: #000;

        border-bottom: 2px solid #062492!important;

    }

    .modal-dialog .modal-content {
    width: 115% !important;
    max-width: 900px;
    margin: auto;
    }


    .modal-header .modal-title {

        text-align: center!important;

    }

    .content-header  a {

        border: 2px solid #2fa6f2!important;

    }

    .skin-blue .content-header {

        background: #dae8f9;

        border-top: 2px solid #fff;

        text-align: center;

        color: #222;

        padding-top: 10px;

        padding-bottom: 9px;

    }

    .countbox {

        background: none!important;

        border: 2px solid #ffffff!important;

        float: left!important;

        font-weight: bold;

        font-size: 18px;

        padding: 5px 11px;

    }

    #exampleModal .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        padding: 0;

        border: 2px solid #00c0ef!important;

        background: #ffffff;

        color: #00c0ef;

    }

    #exampleModal .count_acc {

        background: #00c0ef;

        color: #ffffff;

        border: 1px solid #ffffff;

    }

    .panel-title > a {

        padding: 3px; 

        font-size: 15px;

    }

    .more-less {

        font-size: 15px;

    }

    #exampleModal1 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        border: 2px solid #f39c12!important;

        background: none!important;

        color: #96cbea;

    }

    #exampleModal1 .count_acc {

        background: #f39c12;

        color: #ffffff;

        border: 1px solid #ffffff;

    }

    

    #exampleModal2 .panel.panel-default .panel-heading h4 {

        font-size: 16px!important;

        border: 2px solid #dd4b39!important;

        background: none!important;

        color: #96cbea;

    }

    #exampleModal2 .count_acc {

        background: #dd4b39;

        color: #ffffff;

        border: 1px solid #ffffff;

    }



    .count_acc {

        float: left;

        padding: 8px;

        background: #fff;

        color: #269ef3;

        border-radius: 5px;

        width: 90px;

        text-align: center;

        font-size: 16px;

    }

    .ac_name_first {

        width: 100% !important;

        padding: 8px 10px;

        color: #000000;

        font-weight: bold;

        text-align: left;

    }

    #exampleModal i.more-less {

        float: right;

        padding: 8px;

        color: #00c0ef;

    }

    

    #exampleModal1 i.more-less {

        float: right;

        padding: 8px;

        color: #f39c12;

    }

    

    #exampleModal2 i.more-less {

        float: right;

        padding: 8px;

        color: #dd4b39;

    }

    .panel-title a.collapsed .glyphicon-plus {

        display: block;

    }

    .panel-title a.collapsed .glyphicon-minus {

        display: none;

    }

    .panel-title a .glyphicon-plus {

        display: none;

    }

    .panel-title a .glyphicon-minus {

        display: block;

    }

    .table-bordered table, tr, td, th {

        border: 1px solid #616161 !important;

    }

    .table>thead:first-child>tr:first-child>th {

        background-color: #ffff99 !important;

        font-size: 16px;

    }



    .table>tbody>tr>td, .table>tfoot>tr>td, .table>thead>tr>td {

        font-size: 15px;

        padding: 5px;

    }

    .modal-body {

        display: block !important;

    }

   
	.color1{

		background:#fff;

	}

	.md-card-header{

		margin:-45px 0px 0;

		padding: 5px;

		border-radius: 5px;

	}

	

	.panel-body{

		margin-top:0px;

	}

	.box-title{

		color: #fff;

    font-weight: bold;

    font-size: 16px;

    padding: 0;

    text-align: center;

	}

	.metric li a{

		margin:0px !important;

		background:none !important;

		border: 1px solid #e5e5e5;

	}

	.metric li a span.title{

		color:#000;

	}

	.ol, ul{

		margin-bottom:0px;

	}

	.metric .icon{

		margin:0px;

		padding:10px;

	}

	.bg_card_g{

		background: #fff;

		clear:both;

	}

	.md-g{

		background: #13ad3a;

		BORDER: 1px solid #d5d5d5;

	}

	.md-b{

		background: #0f6080;

		BORDER: 1px solid #d5d5d5;

	}

	.bg_card_b{

		background: #fff;

		clear:both;

	}

	.md-r{

		background: rgb(24 135 141);

		BORDER: 1px solid #d5d5d5;

	}

	.bg_card_r{

		background: #fff;

		clear:both;

	}

	.md-y{

		background: #f9c221;

		BORDER: 1px solid #d5d5d5;

	}

	.bg_card_y{

		background: #fff;

		clear:both;

	}

	.btn{

		border-radius:5px;

	}

	.btn-info{

		border-color:transparent;

	}

	.btn-info:hover{

		border-color:transparent;

	}

	.title{

		color:#999 !important;

	}

	.metric li a span.number{

		width:40px;

	}

	.icon{

		background:#e7e7e7;

	}

	.metric li:hover{

		background:#f9f9f9;

	}

	.box2 .information-btn3:hover{

		box-shadow:0 14px 26px -12px #00c0ef6b, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #00c0ef3b;

	}

	.box3 .information-btn3:hover{

		box-shadow:0 14px 26px -12px #f39c12b5, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #f39c1252;

	}

	.box .information-btn:hover{

		box-shadow:0 14px 26px -12px #dd4b39cf, 0 4px 23px 0 rgb(0 0 0 / 12%), 0 8px 10px -5px #dd4b3970;

	}

	.panel{

		border:0px !Important;

	}

	.panel .panel-heading .panel-title{

		font-size:22px !important;

		padding:15px;

	}



	.mt-60px{

		margin-top:35px;

	}

	.mt-30px{

		margin-top:0px;

	}

	.todo-list>li{

		background:transparent !important;

		border-left:none !important;

	}

	.todo-list>li:hover{

		background:#f9f9f9 !important;

	}

	.todo-list > li p{

		padding:0px 0 0px 35px !important;

	}

	.color1 .number{

		background:#16ad68 !important;

	}

	.color2 .number{

		background:#0f6080 !important;

	}

	.color3 .number{

		background:rgb(24 135 141) !important;

	}

	.color4 .number{

		background:#f9c221 !important;

	}
    #warning2_filter, #warning4_filter, #table7_filter, #warning5_filter {
        margin-bottom: 10px;
    }
    .table-striped > tbody > tr:nth-of-type(2n+1) {
	background-color: #fff;
}
    .padd-b{ margin-bottom:0 !important;padding-bottom:0 !important;}
    .panel-group{ margin-bottom:5px !important;}
     .padd-0{ padding:0 !important;}
     .add-p{padding: 10px 10px 10px !important}
     .count-w{ width: 40px !important;}
     #accordion .accordion-body{ padding-bottom:0;}
     .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>th{ height: 30px;line-height: 24px !important;}
     .table>tbody>tr>td, .table>tfoot>tr>td {
    line-height: 21px !important;
    height: 20px !important;
    padding: 5px 5px !important;
    vertical-align: inherit;}
    .c-w{padding: 0 5px!important;margin-top: 5px; color:#fff !important;}
	
	@media only screen and (max-width: 480px){
	    
   .add-img {width: auto !important;}
   .add-img2 {width: auto !important;}
   .add-img3 {width: auto !important;}
   .modal-content {width: 100%;}
   .modal-header .modal-title{ font-size:15px;}

	}

    @media (max-width:1199px) {
        .row.warning-box > div {margin-bottom: 5px;}
        
    }


    #exampleModal .table > thead > tr > th,
    #exampleModal1 .table > thead > tr > th, {  padding-right: 25px !important; white-space: nowrap; width: auto !important;}
    
    #exampleModal table.dataTable thead .sorting::after,
    #exampleModal table.dataTable thead .sorting_asc::after,
    #exampleModal table.dataTable thead .sorting_desc::after,
    #exampleModal table.dataTable thead .sorting_asc_disabled::after,
    #exampleModal table.dataTable thead .sorting_desc_disabled::after,
    #exampleModal1 table.dataTable thead .sorting::after,
    #exampleModal1 table.dataTable thead .sorting_asc::after,
    #exampleModal1 table.dataTable thead .sorting_desc::after,
    #exampleModal1 table.dataTable thead .sorting_asc_disabled::after,
    #exampleModal1 table.dataTable thead .sorting_desc_disabled::after,
    #exampleModal2 table.dataTable thead .sorting::after,
    #exampleModal2 table.dataTable thead .sorting_asc::after,
    #exampleModal2 table.dataTable thead .sorting_desc::after,
    #exampleModal2 table.dataTable thead .sorting_asc_disabled::after,
    #exampleModal2 table.dataTable thead .sorting_desc_disabled::after { bottom: 5px;right: 5px;}
    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important; margin-bottom: 15px;}
    
    
    @media (max-width: 991px) {
        .main-box .btn-info .images-img {max-width: 60px;height: 60px;object-fit: contain;transform: translateY(0) !important;}
        .panel .main-box > div > a:has(> div > img) {display: flex;align-items: center;}
    }

    @media (max-width: 767px) {
        .panel .main-box > div > a > .col-sm-3 {width: 25%;}
        .panel .main-box > div > a > .col-sm-9 {width: 75%;}
        .panel .main-box > div > a > .col-sm-9 .col-sm-6 {width: 45%; float: left;}
        .panel .main-box > div > a > .col-sm-9 .col-sm-1 {width: 8.33333333%; float: left;}
        .panel .main-box > div > a > .col-sm-9 .col-sm-5 {width: 41.66666667%; float: left;}
    }

    @media (max-width: 650px) {
        #exampleModal1 .table-responsive {overflow-x: hidden;}
        #exampleModal1 .table-responsive table{ display: block; overflow-x: auto !important;}
        .dataTables_filter {width: 100%;}
    }
    @media (max-width: 1300px) {
        #exampleModal2 .table-responsive {overflow-x: hidden;}
        #exampleModal2 .table-responsive table{ display: block; overflow-x: auto !important;}
    }

    @media (max-width: 480px) {
        .main-box .btn-info .images-img {max-width: 40px;height: 40px;}
    }

    @media (max-width: 400px) {
        #exampleModal .table-responsive  {overflow-x: hidden;}
        #exampleModal .table-responsive table{ display: block; overflow-x: auto !important;}
    }

    @media (max-width: 1303px) {

        .panel .panel-heading h3.panel-title.panel_new2 {
            font-size: 19px !important;
        }
    }


 @media (min-width: 1200px) {
    .col-lg-3.col-md-6.mt-60px.AgentAgency {
    padding-left: 0px;
    }
    .col-lg-3.col-md-6.mt-60px.InsuranceCompany {
        padding: 0;
    }
}

</style>

<section class="content-header">

    <h1>Dashboard</h1>

</section>

<div style="margin-top: -32px;">

    <div class="container-fluid">



        <div class="panel" style="margin-top: 30px;background: #ecf0f5;box-shadow:none;">

            <!-- OVERVIEW -->

            <div class="panel panel-headline" style="border: 1px solid #29abe2 !important;">

                <div class="panel-body">

                    <div class="row">

                        

                        

                        <div class="col-lg-3 col-md-6  mt-60px">

                            <div class="metric color1">

                               <!-- <p style="background: #05a728d6;text-align:center; padding: 10px 0 6px 0;">Member</p>-->

                                <span class="icon col-sm-12 form-inline" style="background:rgb(2 131 35) !important;border:1px solid #fff;">

                                    <div class="md-card-header md-g col-sm-4">	

                                        <img src="{{ s3_public_url('admincss/img/DoMy-Insurance-iCON-03.png') }}" alt="" />

                                    </div>

                                    <a href="{{url('/Ganesh-Admin/customer/')}}"><div class="box-title col-sm-8">

										Member

									</div></a>

                                </span>
                                <?php
                                use Illuminate\Support\Facades\DB;
                                $comericialCount = DB::table('cust_commricial_ind')->get();
                                $activeCountcomm = 0; 
                                foreach ($comericialCount as $pro) {
                                    $commer = DB::table('commercial_industry')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                    $today = new \DateTime(date('m/d/Y'));
                                    $expiryDateTime = null;
                                    $diffDays = null;
                                    
                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                    }
                                    
                                    // Ensure $expiryDateTime is valid before calculations
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $diffDays = $today->diff($expiryDateTime)->days;
                                        $isPast = $expiryDateTime < $today;
                                    } else {
                                        $isPast = false; // Default value to prevent errors
                                    }
                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                        $status = 'Cancel';
                                        $color  = 'blue';
                                    } else {
                                        if(isset($expiryDateTime)){
                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                        $color  = $expiryDateTime < $today ? 'red' : 'green';
                                        } else {
                                        $status = '';
                                        $color  = '';
                                        } 
                                    }
                                    if ($status === 'Active') {
                                        $activeCountcomm++;
                                    }
                                }
                                $bondCount = DB::table('cust_commricial_bond')->get();
                                $activeCountbond = 0; 
                                foreach ($bondCount as $pro) {
                                    $commer = DB::table('commercial_bond')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                    $today = new \DateTime(date('m/d/Y'));
                                    $expiryDateTime = null;
                                    $diffDays = null;
                                    
                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                    }
                                    
                                    // Ensure $expiryDateTime is valid before calculations
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $diffDays = $today->diff($expiryDateTime)->days;
                                        $isPast = $expiryDateTime < $today;
                                    } else {
                                        $isPast = false; // Default value to prevent errors
                                    }
                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                        $status = 'Cancel';
                                        $color  = 'blue';
                                    } else {
                                        if(isset($expiryDateTime)){
                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                        $color  = $expiryDateTime < $today ? 'red' : 'green';
                                        } else {
                                        $status = '';
                                        $color  = '';
                                        } 
                                    }
                                    if ($status === 'Active') {
                                        $activeCountbond++;
                                    }
                                }
                                $healthCount = DB::table('cust_commricial_health')->get();
                                $activeCounthealth = 0; 
                                foreach ($healthCount as $pro) {
                                    $commer = DB::table('commercial_health')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                    $today = new \DateTime(date('m/d/Y'));
                                    $expiryDateTime = null;
                                    $diffDays = null;
                                    
                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                    }
                                    
                                    // Ensure $expiryDateTime is valid before calculations
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $diffDays = $today->diff($expiryDateTime)->days;
                                        $isPast = $expiryDateTime < $today;
                                    } else {
                                        $isPast = false; // Default value to prevent errors
                                    }
                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                        $status = 'Cancel';
                                        $color  = 'blue';
                                    } else {
                                        if(isset($expiryDateTime)){
                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                        $color  = $expiryDateTime < $today ? 'red' : 'green';
                                        } else {
                                        $status = '';
                                        $color  = '';
                                        } 
                                    }
                                    if ($status === 'Active') {
                                        $activeCounthealth++;
                                    }
                                }
                                $lifeCount = DB::table('cust_commricial_life')->get();
                                $activeCountlife = 0; 
                                foreach ($lifeCount as $pro) {
                                    $commer = DB::table('commercial_life')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                    $today = new \DateTime(date('m/d/Y'));
                                    $expiryDateTime = null;
                                    $diffDays = null;
                                    
                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                    }
                                    
                                    // Ensure $expiryDateTime is valid before calculations
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $diffDays = $today->diff($expiryDateTime)->days;
                                        $isPast = $expiryDateTime < $today;
                                    } else {
                                        $isPast = false; // Default value to prevent errors
                                    }
                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                        $status = 'Cancel';
                                        $color  = 'blue';
                                    } else {
                                        if(isset($expiryDateTime)){
                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                        $color  = $expiryDateTime < $today ? 'red' : 'green';
                                        } else {
                                        $status = '';
                                        $color  = '';
                                        } 
                                    }
                                    if ($status === 'Active') {
                                        $activeCountlife++;
                                    }
                                }
                                $annuityCount = DB::table('cust_commricial_annuity')->get();
                                $activeCountannuity = 0; 
                                foreach ($annuityCount as $pro) {
                                    $commer = DB::table('commercial_anuity')->where('comm_id',$pro->id)->orderby('id','desc')->first();
                                    $today = new \DateTime(date('m/d/Y'));
                                    $expiryDateTime = null;
                                    $diffDays = null;
                                    
                                    if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                    }
                                    
                                    // Ensure $expiryDateTime is valid before calculations
                                    if ($expiryDateTime instanceof \DateTime) {
                                        $diffDays = $today->diff($expiryDateTime)->days;
                                        $isPast = $expiryDateTime < $today;
                                    } else {
                                        $isPast = false; // Default value to prevent errors
                                    }
                                    if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                        $status = 'Cancel';
                                        $color  = 'blue';
                                    } else {
                                        if(isset($expiryDateTime)){
                                        $status = $expiryDateTime < $today ? 'Expire' : 'Active';
                                        $color  = $expiryDateTime < $today ? 'red' : 'green';
                                        } else {
                                        $status = '';
                                        $color  = '';
                                        } 
                                    }
                                    if ($status === 'Active') {
                                        $activeCountannuity++;
                                    }
                                }

                                $insurance_policy = $activeCountcomm + $activeCountbond + $activeCounthealth + $activeCountlife + $activeCountannuity + 3;
                                ?>
                                <ul class="bg_card_g">
                                <?php
                                 $customersnew = DB::table('customers')->where('new_member','1')->get()->count();  
                                 $contactus = DB::table('contact_inquiry')->where('verify', '1')->get();
                               
                                 $filteredContacts = $contactus->filter(function ($contact) {
                                     return DB::table('banned_emails')->where('email', $contact->email)->count() === 0;
                                 });

                                 $bannedemail = 0; 
                                 $allowedContactCount = $filteredContacts->count();
                                 ?>
                                <li><a href="{{url('/Ganesh-Admin/customernewmember/')}}"><span class="number">{{ $customersnew }}</span> <span class="title">New Member</span></a></li>
                                <li><a href="{{url('/Ganesh-Admin/customerinquiry/')}}"><span class="number">{{$member}}</span> <span class="title">Member Inquiry</span></a></li>
                                    @if(empty($customers))
                                    <li><a href="{{url('/Ganesh-Admin/customer/')}}"><span class="number">0</span> <span class="title">Member</span></a></li>
                                    @else
                                    <li><a href="{{url('/Ganesh-Admin/customer/')}}"><span class="number">{{$customers}}</span> <span class="title">Member</span></a></li>
                                    @endif
                                    @if(empty($quote_admin))
                                    <li><a href="{{url('/Ganesh-Admin/quote/')}}"><span class="number">0</span> <span class="title">Quote</span></a></li>
                                    @else
                                    <li><a href="{{url('/Ganesh-Admin/quote/')}}"><span class="number">{{$quote_admin}}</span> <span class="title">Quote</span></a></li>
                                    @endif
                                    <li><a href="{{url('/Ganesh-Admin/policy')}}"><span class="number">{{$insurance_policy}}</span> <span class="title">Policy</span></a></li>
                                    @if($allowedContactCount == 0)
                                        @if(empty($policy))    
                                            <li><a href="{{url('/Ganesh-Admin/contact/')}}"><span class="number">0</span> <span class="title">Contact Us</span></a></li>
                                        @else
                                            <li><a href="{{url('/Ganesh-Admin/contact/')}}"><span class="number">0</span> <span class="title">Contact Us</span></a></li>
                                        @endif
                                    @else
                                        <li><a href="{{url('/Ganesh-Admin/contact/')}}"><span class="number">{{ $allowedContactCount }}</span> <span class="title">Contact Us</span></a></li>
                                    @endif
                                    
                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6  mt-60px AgentAgency">

                            <div class="metric color2">

                                <!--<p style="text-align:center; padding: 10px 0 6px 0;background: #4399fb;">Agent / Agency</p>-->

                                <span class="icon col-sm-12 form-inline" style="background:#0d4e68;border:1px solid #fff;">

									<div class="md-card-header md-b col-sm-4">	

								        <img src="{{ s3_public_url('admincss/img/dash_icon2.png') }}" alt="" />

									</div>

									<a href="{{url('/Ganesh-Admin/agent/')}}"><div class="box-title col-sm-8">

										Agent / Agency

									</div></a>

								</span>

                               

                                <ul class="bg_card_b">

                                <li><a href="{{url('/Ganesh-Admin/agentinquiry/')}}"><span class="number">{{$agent_agency_inquiry}}</span> <span class="title">Agent / Agency Inquiry</span></a></li>

                                    @if(empty($agent))

                                    <li><a href="{{url('/Ganesh-Admin/agent/')}}"><span class="number">0</span> <span class="title">DMI Agent </span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/agent/')}}"><span class="number">{{$agent}}</span> <span class="title">DMI Agent</span></a></li>

                                    @endif

                                    @if(empty($agent1))

                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI Agency</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/agent/')}}"><span class="number">{{$agent1}}</span> <span class="title">DMI Agency</span></a></li>

                                    @endif

                                    

                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>

                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                    <!-- <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li> -->

                                    <!--<li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>-->

                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6  mt-60px InsuranceCompany">

                            <div class="metric color3">

                               <!-- <p style="text-align:center; padding: 10px 0 6px 0;background:#ab2a07e3">Insurance Company</p>-->

                                <span class="icon col-sm-12 form-inline" style="background:#00656a;border:1px solid #fff;">

									<div class="md-card-header md-r col-sm-4">	
                                                
                                        <img src="{{ s3_public_url('admincss/img/dash_icon3.png') }}" alt="" />


									</div>

									<a href="{{url('/Ganesh-Admin/insurance/')}}"><div class="box-title col-sm-8">

										Insurance Company

									</div></a>

								</span>

                                

                                <ul class="bg_card_r">



                                    <?php 
                                    $pandc='Property-Casualty';
                                    $totalcountpandc=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$pandc])->get()->count();

                                    $likeandhe='Life-Health';
                                    $totalcountlandh=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$likeandhe])->get()->count();  

                                    $bond='Bond';
                                    $totalcountbond=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$bond])->get()->count();  

                                    $Annuity='Annuity';
                                    $totalcountannuity=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$Annuity])->get()->count(); 
                                    

                                    /* $insurancecompany2 = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Broker')->count(); */
                                   /*  $insurancecompany = DB::table('insurancecompany')->where('type', '=', 'Insurance Company Wholesaler')->count();*/
                                    $Insurance='Insurance Company Wholesaler'; 
                                    $insurancecompany=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance])->get()->count();

                                    $Insurance2='Insurance Company Broker';
                                    $insurancecompany2=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance2])->get()->count();
                                    $leave = DB::table('leaves')->select('leaves.*','employees.fname','employees.lname')->join('employees', 'employees.id', '=', 'leaves.emp_id')->count();


                                    ?>

                                    @if(empty($totalcountpandc))

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=1')}}"><span class="number">0</span> <span class="title">Insurance Co. (P & C)</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=1')}}"><span class="number">{{$totalcountpandc}}</span> <span class="title">Insurance Co. (P & C)</span></a></li>

                                    @endif

                                    @if(empty($totalcountlandh))

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=2')}}"><span class="number">0</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=2')}}"><span class="number">{{$totalcountlandh}}</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                    @endif

                                    @if(empty($totalcountannuity))

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=3')}}"><span class="number">0</span> <span class="title">Insurance Co. (Annuity)</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=3')}}"><span class="number">{{$totalcountannuity}}</span> <span class="title">Insurance Co. (Annuity)</span></a></li>

                                    @endif

                                    @if(empty($totalcountbond))

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=4')}}"><span class="number">0</span> <span class="title">Insurance Co. (Bond)</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=4')}}"><span class="number">{{$totalcountbond}}</span> <span class="title">Insurance Co. (Bond)</span></a></li>

                                    @endif
                                    
                                    @if(empty($insurancecompany))
                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=5')}}"><span class="number">0</span> <span class="title">Insurance Co. Wholesaler</span></a></li>
                                    @else
                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=5')}}"><span class="number">{{$insurancecompany}}</span> <span class="title">Insurance Co. Wholesaler</span></a></li>
                                    @endif

                                    @if(empty($insurancecompany2))
                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=6')}}"><span class="number">0</span> <span class="title">Insurance Co. Broker</span></a></li>
                                    @else
                                    <li><a href="{{url('/Ganesh-Admin/insurance/?type=6')}}"><span class="number">{{$insurancecompany2}}</span> <span class="title">Insurance Co. Broker</span></a></li>
                                    @endif

                                    <!--<li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>-->
                                

                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-3 col-md-6  mt-60px  ">

                            <div class="metric color4">

                                <!--<p style="text-align:center; padding: 10px 0 6px 0;background:#b7911ade">Employee / User</p>-->

                                <span class="icon col-sm-12 form-inline" style="background:#d19610;border:1px solid #fff;">

									<div class="md-card-header md-y col-sm-4">	
                                         <img src="{{ s3_public_url('admincss/img/dash_icon4.png') }}" alt="" />

									</div>

									<a href="{{url('/Ganesh-Admin/employee/')}}"><div class="box-title col-sm-8">

										Employee / User

									</div></a>

								</span>

                                

                                <ul class="bg_card_y">

                                    <li><a href="{{url('/Ganesh-Admin/applyemployee/')}}"><span class="number">00</span> <span class="title">Candidate</span></a></li>

                                    @if(empty($newemp))

                                    <li><a href="{{url('/Ganesh-Admin/employee/')}}"><span class="number">0</span> <span class="title">DMI Employee</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/employee/')}}"><span class="number">{{$newemp}}</span> <span class="title">DMI Employee</span></a></li>

                                    @endif



                                    @if(empty($newemp1))

                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI User</span></a></li>

                                    @else

                                    <li><a href="{{url('/Ganesh-Admin/employee/')}}"><span class="number">{{$newemp1}}</span> <span class="title">DMI User</span></a></li>

                                    @endif

                                    <!--<li><a href="#"><span class="number">00</span> <span class="title">Inquiry & Question</span></a></li>-->

                                    

                                    <li><a href="{{url('/Ganesh-Admin/leave/')}}"><span class="number">{{$leave}}</span> <span class="title">Leave Application</span></a></li>

                                    <!-- <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li> -->

                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                    <li><a href="#"><span class="number">00</span> <span class="title"></span></a></li>
                                </ul>

                            </div>

                        </div>

                    </div>

                    <?php

                    $today = date('m/d/Y'); 
                    
                    
                    $warningrecordbond = DB::table('warning_productrenewal')->where('type','Bond')->get();
                    
                $warningrecord = DB::table('warning_productrenewal')
                    ->whereIn('type', ['Commercial', 'Personal'])
                    ->get();

                    

                $allIds = [];
                $filteredWarningRecords = $warningrecord->filter(function ($record) use (&$allIds) {
                    $allIds[] = $record->mem_id ?? '';

                    
                    $businessstatus = DB::table('product_customerinfo')
                        ->where('c_id', $record->mem_id)
                        ->first();
                


                    if (!$businessstatus) {
                        return false;
                    }

                    if ($businessstatus->business_status == 1) {
                        return true;
                    }

                    

                    if (in_array($businessstatus->business_status, [2, 3])) {
                        $businessYear = !empty($businessstatus->business_date)
                            ? date('Y', strtotime($businessstatus->business_date))
                            : null;

                        $recordYear = !empty($record->date)
                            ? date('Y', strtotime($record->date))
                            : null;

                        return $businessYear !== $recordYear;
                    }

                    return false;
                });

                $filteredWarningCount = $filteredWarningRecords->count();

                

                //dd($filteredWarningCount);


                    $warningCount = 0; 

                    

                    foreach($warningrecordbond as $record){
                        $commer = DB::table('commercial_bond')
                                    ->where('comm_id', $record->ins_id)
                                    ->where('member_id', $record->mem_id)
                                    ->orderBy('id','desc')
                                    ->first();

                    

                        $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();
                        if ($businessstatus && $businessstatus->business_status == 1) {
                        $today = new \DateTime(date('m/d/Y'));
                        $expiryDateTime = null;
                        $diffDays = null;

                        

                        
                        if (!empty($commer) && !empty($commer->expiry_date)) {
                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                        }

                        if ($expiryDateTime instanceof \DateTime) {
                            $diffDays = $today->diff($expiryDateTime)->days;
                            $isPast = $expiryDateTime < $today;
                        } else {
                            $isPast = false;
                        }

                        

                        if (isset($commer->policystatus) && $commer->policystatus == 'Cancel') {
                            $status = 'Status<b>:</b> Cancel';
                            $excitstatus = ' ' . ($commer->canceldate ?? '');
                        } else {
                            if ($expiryDateTime instanceof \DateTime) {
                                $status = $expiryDateTime < $today ? 'Status<b>:</b> Expire' : 'Status<b>:</b> Active';
                                $excitstatus = ' ' . $commer->expiry_date;
                            } else {
                                $status = '';
                            }
                        }

                        if ($expiryDateTime instanceof \DateTime) {
                            if ($isPast || $diffDays <= 2) {
                                $warningCount++;
                            }
                        }
                        
                    
                    }
                    
                    elseif (isset($businessstatus->business_status) && in_array($businessstatus->business_status, [2, 3])) {
                        $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                        $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                        if ($businessYear !== null && $recordYear !== null) {
                            if ($businessYear !== $recordYear) {
                                $warningCount++;
                            }
                        }
                        
                    }
                    }
                    

                    $filteredWarningCountbond = $warningCount;

                    /* $warningrecordhealth = DB::table('warning_productrenewal')->where('type','Health')->get();
                    $warningrecordhealths = DB::table('warning_productrenewal as w')
                        ->join('product_customerinfo as p', 'p.c_id', '=', 'w.mem_id')
                        ->where('w.type', 'Health')
                        ->where('p.business_status', 1)
                        ->select('w.*', 'p.business_status')
                        ->get();

                   $filteredWarningRecordshealth = $warningrecordhealth->filter(function ($record) {
                    $businessstatus = DB::table('product_customerinfo')
                        ->where('c_id', $record->mem_id)
                        ->first();

                        

                    return $businessstatus && $businessstatus->business_status == 1;
                }); */
                


                $warningrecordhealth = DB::table('warning_productrenewal')
                        ->where('type','Health')
                        ->get();

                    $warningrecordhealths = DB::table('warning_productrenewal as w')
                        ->join('product_customerinfo as p', 'p.c_id', '=', 'w.mem_id')
                        ->where('w.type', 'Health')
                        ->where('p.business_status', 1)
                        ->select('w.*', 'p.business_status')
                        ->get();

                        

                    $filteredWarningRecordshealth = $warningrecordhealth->filter(function ($record) {
                    $memId = property_exists($record, 'mem_id') ? $record->mem_id : null;

                    if (empty($memId)) {
                        return false; // skip if no mem_id
                    }
                    
                    if(isset($memId)) {
                        $businessstatus = DB::table('product_customerinfo')
                            ->where('c_id', $memId)
                            ->first();
                    }

                    if (!$businessstatus || !isset($businessstatus->business_status)) {
                        return false;
                    }

                    // If business_status = 1, always include
                    if ($businessstatus->business_status == 1) {
                        return true;
                    }

                        // If business_status = 2 or 3, check year mismatch
                        if (in_array($businessstatus->business_status, [2, 3])) {
                            $businessYear = !empty($businessstatus->business_date) 
                                ? date('Y', strtotime($businessstatus->business_date)) 
                                : null;

                            $recordYear = !empty($record->date) 
                                ? date('Y', strtotime($record->date)) 
                                : null;

                            return $businessYear !== $recordYear;
                        }

                        return false;
                    });
                    

                    $filteredWarningCounthealth = $filteredWarningRecordshealth->count();

                    $today = \Carbon\Carbon::now();
                    $date10DaysLater = \Carbon\Carbon::today()->addDays(10);

                        $notificationrecord = DB::table('notification_productrenewal as n')
                            ->join('product_customerinfo as p', 'p.c_id', '=', 'n.member_id')
                            ->whereBetween(
                                DB::raw('STR_TO_DATE(n.date, "%m/%d/%Y")'),
                                [
                                    $today->format('Y-m-d'),
                                    $date10DaysLater->format('Y-m-d')
                                ]
                            )
                            ->where('p.business_status', 1) 
                            ->select('n.*', 'p.business_status') 
                            ->get();

                        $count = $notificationrecord->count();

                        
                        $notificationrecordbond = DB::table('notification_productrenewal as n')
                            ->join('product_customerinfo as p', 'p.c_id', '=', 'n.member_id')
                            ->whereBetween(
                                DB::raw('STR_TO_DATE(n.date, "%m/%d/%Y")'),
                                [
                                    $today->format('Y-m-d'),
                                    $date10DaysLater->format('Y-m-d')
                                ]
                            )
                            ->select('n.*', 'p.business_status', 'p.business_date')
                            ->get();


                        // Apply same filter logic as Health
                        $filteredNotificationRecords = $notificationrecordbond->filter(function ($record) {
                            // business_status = 1 → always include
                            if ($record->business_status == 1) {
                                return true;
                            }

                            // business_status = 2 or 3 → check year mismatch
                            if (in_array($record->business_status, [2, 3])) {
                                $businessYear = !empty($record->business_date) 
                                    ? date('Y', strtotime($record->business_date)) 
                                    : null;

                                $recordYear = !empty($record->date) 
                                    ? date('Y', strtotime($record->date)) 
                                    : null;

                                return $businessYear !== $recordYear;
                            }

                            return false;
                        });

                        
                            
                        $count = $filteredNotificationRecords->count();

                    $date30DaysLater = date('m/d/Y', strtotime('+30 days')); // 30 days from today

                    // Query to fetch records within the specified date range
                    /* $reminderrecord = DB::table('reminder_productrenewal')
                        ->whereBetween(
                            DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Converting date format to a comparable format
                            [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))] // Convert to Y-m-d for comparison
                        )->where('type','Commercial')
                        ->get(); */
                         
                                $reminderrecord = DB::table('reminder_productrenewal')
                                ->whereBetween(
                                    DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Convert string to date
                                    [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))]
                                )
                                ->where('type', 'Commercial')
                                ->get();

                            $allIds = [];
                            $filteredReminderRecords = $reminderrecord
                                ->filter(function ($record) {
                                    // Only allow valid objects
                                    return is_object($record) && isset($record->mem_id);
                                })
                                ->filter(function ($record) use (&$allIds) {
                                    $memId = $record->mem_id;
                                    $allIds[] = $memId ?? null;

                                    $businessstatus = DB::table('product_customerinfo')
                                        ->where('c_id', $memId)
                                        ->first();

                                    if (!$businessstatus || !isset($businessstatus->business_status)) {
                                        return false;
                                    }

                                    if ($businessstatus->business_status == 1) {
                                        return true;
                                    }

                                // Show if business_status = 2 or 3 and year mismatch
                                if (isset($businessstatus->business_status) && in_array($businessstatus->business_status, [2, 3])) {
                                    $businessYear = !empty($businessstatus->business_date)
                                        ? date('Y', strtotime($businessstatus->business_date))
                                        : null;

                                    $recordYear = !empty($record->date)
                                        ? date('Y', strtotime($record->date))
                                        : null;

                                    return $businessYear !== $recordYear;
                                }

                                return false;
                            });
                        

                            $filteredReminderCount = $filteredReminderRecords->count();
                            $filteredReminderBondCount = 0;


                                    $reminderrecordbond = DB::table('reminder_productrenewal as r')
                                        ->join('product_customerinfo as p', 'p.c_id', '=', 'r.member_id')
                                        ->whereBetween(
                                            DB::raw('STR_TO_DATE(r.date, "%m/%d/%Y")'),
                                            [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))]
                                        )
                                        ->where('r.type', 'Bond')
                                        ->select('r.*', 'p.business_status', 'p.business_date')
                                        ->get();

                                    if ($reminderrecordbond->isNotEmpty()) {
                                        $filteredReminderRecordBond = $reminderrecordbond->filter(function ($record) {
                                            // Safely check business_status
                                            if (isset($record->business_status)) {
                                                if ($record->business_status == 1) {
                                                    return true;
                                                }
                                                if (in_array($record->business_status, [2, 3])) {
                                                    $businessYear = !empty($record->business_date)
                                                        ? date('Y', strtotime($record->business_date))
                                                        : null;

                                                    $recordYear = !empty($record->date)
                                                        ? date('Y', strtotime($record->date))
                                                        : null;

                                                    return $businessYear !== $recordYear;
                                                }
                                            }
                                            return false;
                                        });
                                    $filteredReminderBondCount = $filteredReminderRecordBond->count();
                                    }

                                    // Final count
                                    


                    $e_and_o_ins = DB::table('e_and_o_ins')->get(); 
                    $e_and_o_inscountw = 0; 
                    $e_and_o_inscountn = 0; 
                    $e_and_o_inscountr = 0; 
                    foreach($e_and_o_ins as $ins){
                    $today = new \DateTime(date('m/d/Y'));
                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                    $isPast = $expiryDateTime < $today;
                    $diffDays = $today->diff($expiryDateTime)->days;

                    if ($isPast || $diffDays <= 2) { 
                        $e_and_o_inscountw++;
                    } elseif ($diffDays > 2 && $diffDays <= 10) {
                        $e_and_o_inscountn++;
                    } elseif ($diffDays > 10 && $diffDays <= 30) {
                        $e_and_o_inscountr++;
                    }
                    }

                    $total_reminder_count = count($adminProfile['reminder']['AdminLogin']) + count($adminAgent['reminder']['AgentLogin']) + count($adminClient['reminder']['ClientLogin']) + count($adminEmployee['reminder']['EmployeeLogin']) + count($adminEmployeeReview['reminder']['EmployeeReviewInfo'])  + count($adminBusinesslicense['reminder']['Businesslicense']) + count($admin_licensebusinessandpro['reminder']['businessandpro']) + count($adminInsurancelice['reminder']['Insurancelicense']) + $filteredReminderCount  + $filteredReminderBondCount + $e_and_o_inscountr;
                    $total_notification_count = count($adminProfile['notification']['AdminLogin']) + count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])  + count($adminBusinesslicense['notification']['Businesslicense']) + count($admin_licensebusinessandpro['notification']['businessandpro']) +count($adminInsurancelice['notification']['Insurancelicense']) + $notificationrecord->count() + $e_and_o_inscountn + $notificationrecordbond->count();
                    $total_warning_count = count($adminProfile['warning']['AdminLogin']) + count($adminAgent['warning']['AgentLogin']) + count($adminClient['warning']['ClientLogin']) + count($adminEmployee['warning']['EmployeeLogin']) + count($adminEmployeeReview['warning']['EmployeeReviewInfo']) + count($adminBusinesslicense['warning']['Businesslicense'])+ count($admin_licensebusinessandpro['warning']['businessandpro'])+ count($adminInsurancelice['warning']['Insurancelicense']) + $filteredWarningCount + $filteredWarningCountbond + $filteredWarningCounthealth + $e_and_o_inscountw;

                    ?>

                    <div class="row warning-box" style="margin-top: 10px;">

                        <div class="col-lg-4 col-md-6 col-xs-12">

                            <div class="main-box">

                                <div class="box2" style="margin-bottom: 2px;">

                                    <a data-toggle="modal" data-target="#exampleModal" class="btn btn-info information-btn3" style="background-color: #00c0ef !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_reminder_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">R</span>eminder<span style="margin-left:8px;">( 30 Days )</span></h3></a>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-4 col-md-6 col-xs-12">

                            <div class="main-box">

                                <div class="box3" style="margin-bottom: 2px;background:#fa3e3e">

                                    <a data-toggle="modal" data-target="#exampleModal1" class="btn btn-info information-btn3" style="background-color: #f39c12 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_notification_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">N</span>otification<span style="margin-left:8px;">( 10 Days )</span></h3></a>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-4 col-md-6 col-xs-12">

                            <div class="main-box">

                                <div class="box" style="border-top: none;margin-bottom: 2px;background-color: #f39c12 !important;">

                                    <a data-toggle="modal" data-target="#exampleModal2" class="btn btn-info information-btn" style="background-color: #dd4b39 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_warning_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">W</span>arning<span style="margin-left:8px;">( 2 Days )</span></h3></a>

                                </div>

                            </div>

                        </div>





                    </div>

                </div>

            </div>

           

            <div class="row">

                <div class="col-md-7 mt-30px">

                    <!-- TODO LIST -->

                    <div class="panel " style="border: 1px solid #29abe2 !important;">

                        <div class="panel-heading">

                            <h3 class="panel-title panel_new">To-Do List</h3>

                        </div>

                        <div class="panel-body">

                            <!-- <ul class="list-unstyled todo-list">

                                <li>

                                    

                                </li>

                                <li>

                                   

                                </li>

                            </ul> -->
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingOne">
                                    <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                       1
                                    </a>
                                    <!-- <span>
                                        <a class="btn btn-primary1 btn-block delete_cat" id="2" style="position: absolute;width: 20px;height: 40px;right: 0px;z-index: 3;top: 7px; border:none;background: transparent;box-shadow: none !important;">
                                            <i class="fa fa-trash" style="border: 0px solid #da0206 !important;display: flex;align-items: center;height: 100%; margin-left: -7px;font-size: 19px !important"></i>
                                        </a>
                                    </span> -->
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                    <div class="panel-body">
                                   Item 1
                                    </div>
                                </div>
                                </div>

                                <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingTwo">
                                    <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                       2
                                    </a>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                    <div class="panel-body">
                                    Item 2

                                    </div>
                                </div>
                                </div>

                                <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="headingThree">
                                    <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                       3
                                    </a>
                                    </h4>
                                </div>
                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                    <div class="panel-body">
                                  Item 3
                                    </div>
                                </div>
                                </div>

                                </div>
                            </div>

                    </div>

                    <!-- END TODO LIST -->

                </div>

                <div class="col-md-5 mt-30px">

                    <!-- TASKS -->
                    

                    <div class="panel" style="border: 1px solid #29abe2 !important;">

                        <div class="panel-heading">

                            <h3 class="panel-title panel_new2">Insurance Policy Report <br> Today Date : <span style=""><?php echo date('m/d/Y') . ' || ' . date('l'); ?></span> </h3>

                        </div>

                        <div class="panel-body">
                        <?php
                           $activeTab = (int) request('tab', 1);

                                    if ($activeTab < 1 || $activeTab > 5) {
                                        $activeTab = 1;
                                    }

                                    for ($i = 1; $i <= 5; $i++) {
                                        ${'active' . $i} = ($i == $activeTab) ? 'active' : '';
                                    }
                        ?>
                        <ul class="nav nav-tabs nav-justified" role="tablist" >
                            <li role="presentation" class="{{$active1}}">
                                <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Commercial</a>
                            </li>
                            <li role="presentation" class="{{$active2}}">
                                <a href="#step2" data-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Bond</a>
                            </li>
                            <li role="presentation" class="{{$active3}}">
                                <a href="#step3" data-toggle="tab" aria-controls="step3" role="tab" title="Step 3">Health</a>
                            </li>
                            <li role="presentation" class="{{$active4}}">
                                <a href="#step4" data-toggle="tab" aria-controls="step4" role="tab" title="Step 4">Life</a>
                            </li>
                            <li role="presentation" class="{{$active5}}">
                                <a href="#step5" data-toggle="tab" aria-controls="step5" role="tab" title="Step 5">Annuity</a>
                            </li>
                        </ul>
                        <div class="tab-pane {{$active1}}" role="tabpanel" id="step1">
                        <?php
                        
                            $productCounts = [];

                            $comericiallines = DB::table('cust_commricial_ind')->get();

                            foreach ($comericiallines as $product) {
                                $customer = DB::table('customers')
                                    ->where('id', $product->customer_id)
                                    ->first();

                                if ($customer) {
                                    $indName = $product->ind_name;

                                    if (!isset($productCounts[$indName])) {
                                        $productCounts[$indName] = [
                                            'ind_name' => $indName,
                                            'active' => 0,
                                            'inactive' => 0,
                                            'expired' => 0,
                                        ];
                                    }

                                    $commer = DB::table('commercial_industry')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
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

                                    if ($status == 'Active') {
                                        $productCounts[$indName]['active'] += 1;
                                    } elseif ($status == 'Cancel') {
                                        $productCounts[$indName]['inactive'] += 1;
                                    } elseif ($status == 'Expire') {
                                        $productCounts[$indName]['expired'] += 1;
                                    }
                                }
                            }

                            $productCounts = array_values($productCounts);
                           ?>
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            @if(!empty($productCounts))
                                @foreach($productCounts as $index => $product)
                                @if($product['active'] != 0)
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                </a>
                                            </h4>
                                        </div>
                                        <?php $color = DB::table('general_settings')->first(); ?>
                                        <div id="collapse{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                            <div class="panel-body">
                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                     <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @endforeach
                            @endif
                            </div>
                        </div>
                        <div class="tab-pane {{$active2}}" role="tabpanel" id="step2">
                        <?php
                            $productCounts = [];

                            $comericiallines = DB::table('cust_commricial_bond')->get();

                            foreach ($comericiallines as $product) {

                                $customer = DB::table('customers')
                                    ->where('id', $product->customer_id)
                                    ->first();
                                if ($customer) {
                                    $indName = $product->ind_name;

                                    if (!isset($productCounts[$indName])) {
                                        $productCounts[$indName] = [
                                            'ind_name' => $indName,
                                            'active' => 0,
                                            'inactive' => 0,
                                            'expired' => 0,
                                        ];
                                    }

                                    $commer = DB::table('commercial_bond')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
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

                                    if ($status == 'Active') {
                                        $productCounts[$indName]['active'] += 1;
                                    } elseif ($status == 'Cancel') {
                                        $productCounts[$indName]['inactive'] += 1;
                                    } elseif ($status == 'Expire') {
                                        $productCounts[$indName]['expired'] += 1;
                                    }
                                }
                            }

                            $productCounts = array_values($productCounts);
                           ?>
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            @if(!empty($productCounts))
                                @foreach($productCounts as $index => $product)
                                @if($product['active'] != 0)
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsebond{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                </a>
                                            </h4>
                                        </div>
                                        <?php $color = DB::table('general_settings')->first(); ?>
                                        <div id="collapsebond{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                            <div class="panel-body">
                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                     <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @endforeach
                            @endif
                            </div>
                        </div>
                        <div class="tab-pane {{$active3}}" role="tabpanel" id="step3">
                        <?php
                            $productCounts = [];

                            $comericiallines = DB::table('cust_commricial_health')->get();

                            foreach ($comericiallines as $product) {
                                $customer = DB::table('customers')
                                    ->where('id', $product->customer_id)
                                    ->first();

                                if ($customer) {
                                    $indName = $product->ind_name;

                                    if (!isset($productCounts[$indName])) {
                                        $productCounts[$indName] = [
                                            'ind_name' => $indName,
                                            'active' => 0,
                                            'inactive' => 0,
                                            'expired' => 0,
                                        ];
                                    }

                                    $commer = DB::table('commercial_health')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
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

                                    if ($status == 'Active') {
                                        $productCounts[$indName]['active'] += 1;
                                    } elseif ($status == 'Cancel') {
                                        $productCounts[$indName]['inactive'] += 1;
                                    } elseif ($status == 'Expire') {
                                        $productCounts[$indName]['expired'] += 1;
                                    }
                                }
                            }

                            $productCounts = array_values($productCounts);
                           ?>
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            @if(!empty($productCounts))
                                @foreach($productCounts as $index => $product)
                                @if($product['active'] != 0)
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsehealth{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                </a>
                                            </h4>
                                        </div>
                                        <?php $color = DB::table('general_settings')->first(); ?>
                                        <div id="collapsehealth{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                            <div class="panel-body">
                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                     <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @endforeach
                            @endif
                            </div>
                        </div>
                        <div class="tab-pane {{$active4}}" role="tabpanel" id="step4">
                        <?php
                            $productCounts = [];

                            $comericiallines = DB::table('cust_commricial_life')->get();

                            foreach ($comericiallines as $product) {
                                $customer = DB::table('customers')
                                    ->where('id', $product->customer_id)
                                    ->first();

                                if ($customer) {
                                    $indName = $product->ind_name;

                                    if (!isset($productCounts[$indName])) {
                                        $productCounts[$indName] = [
                                            'ind_name' => $indName,
                                            'active' => 0,
                                            'inactive' => 0,
                                            'expired' => 0,
                                        ];
                                    }

                                    $commer = DB::table('commercial_life')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 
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

                                    if ($status == 'Active') {
                                        $productCounts[$indName]['active'] += 1;
                                    } elseif ($status == 'Cancel') {
                                        $productCounts[$indName]['inactive'] += 1;
                                    } elseif ($status == 'Expire') {
                                        $productCounts[$indName]['expired'] += 1;
                                    }
                                }
                            }

                            $productCounts = array_values($productCounts);
                           ?>
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                            @if(!empty($productCounts))
                                @foreach($productCounts as $index => $product)
                                @if($product['active'] != 0)
                                    <div class="panel panel-default">
                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">
                                            <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapselife{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">
                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>
                                                </a>
                                            </h4>
                                        </div>
                                        <?php $color = DB::table('general_settings')->first(); ?>
                                        <div id="collapselife{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">
                                            <div class="panel-body">
                                                <p style="width: 100%; display: flex; justify-content: space-between; margin: 0;">
                                                    <strong style="color: {{ $color->activecolorbutton ?? '#000' }};">Active:</strong> 
                                                     <span style="color: {{ $color->activecolorbutton ?? '#000' }};">{{ $product['active'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->inactivecolorbutton ?? '#000' }};">Inactive:</strong>  
                                                    <span style="color: {{ $color->inactivecolorbutton ?? '#000' }};">{{ $product['inactive'] }}</span>&nbsp; | &nbsp;
                                                    <strong style="color: {{ $color->workexpired ?? '#000' }};">Expired:</strong>
                                                    <span style="color: {{ $color->workexpired ?? '#000' }};">{{ $product['expired'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @endforeach
                            @endif
                            </div>
                        </div>
                        <div class="tab-pane {{$active5}}" role="tabpanel" id="step5">
                       
                        </div>
                    </div>

                    <!-- END TASKS -->

                </div>

                <!-- END OVERVIEW -->

            </div>

        </div>

        <!-- END MAIN CONTENT -->

    </div>

    <!-- END MAIN -->

    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header" style="background:#00c0ef;color:white;text-align:center;">

                    <h3 class="modal-title" id="exampleModalLabel" style="width:100%;">
                        <span class=" countbox" style="border:none !important;">Count :</span>
                    <span class="btn btn-primary countbox c-w" style="float:left;">{{$total_reminder_count}}</span>
                    Reminder ( 30 Days )</h3>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

                </div>

                <div class="">

                    @if(!empty($adminProfile['reminder']['AdminLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="padding: 15px;">

                        <div class="panel panel-default" >



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc count-w">{{count($adminProfile['reminder']['AdminLogin'])}}</span><span class="ac_name_first">Admin Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>
                            <div id="admincollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example1">

                                            <thead>

                                                <tr>

                                                    <th>#</th>

                                                    <th>Name</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                    <th>Action</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($adminProfile['reminder']['AdminLogin'] as $admin) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$admin['name']}}</td>

                                                    <td>{{$admin['regarding']}}</td>

                                                    <td style="text-align:center;">
                                                        <?php 
                                                    $timestamp = $admin['resetdate'];
                                                    //echo $timestamp;
                                                    //echo date("F jS, Y", strtotime($timestamp));
                                                        ?>
                                                    {{$timestamp}}</td>

                                                    <td style="text-align:center;">

                                                        <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}" title="Profile Payinfo" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                       <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

                                                    </td>

                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                                
                            <div style="clear:both;"></div>



                            

                        </div>

                    </div>

                    @endif

                    

                    @if(!empty($adminEmployee['reminder']['EmployeeLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployee['reminder']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>
                            <div id="employeecollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example2">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Regarding</th>
                                                    <th>Next Review Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($adminEmployee['reminder']['EmployeeLogin'] as $adminupload1) 
                                                <tr>
                                                    <td style="text-align:center;">{{$loop->index+1}} </td>
                                                    <td>{{$adminupload1['name']}}</td>
                                                    <td>{{$adminupload1['regarding']}}</td>
                                                    <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['resetdate']))}}</td>
                                                </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endif



                    @if(!empty($adminEmployeeReview['reminder']['EmployeeReviewInfo']))

                    <div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminEmployeeReview['reminder']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="employeereviewcollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example3">

                                            <thead>

                                                <tr>

                                                    <th style="text-align:center;">#</th>

                                                    <th>Name</th>

                                                    <th style="text-align:center;">Regarding</th>

                                                    <th>Next Review Date</th>

                                                    <th style="text-align:center;">Action</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($adminEmployeeReview['reminder']['EmployeeReviewInfo'] as $adminupload1) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$adminupload1['name']}}</td>

                                                    <td style="text-align:center;">{{$adminupload1['regarding']}}</td>

                                                    <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>

                                                <td style="text-align:center;"> 

                                                        <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo" title="" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                       <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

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

                    @endif



                    @if(!empty($adminClient['reminder']['ClientLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#clientcollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminClient['reminder']['ClientLogin'])}}</span><span class="ac_name_first">Customer Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="clientcollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">

                                    <table class="table table-striped table-bordered" id="example4">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminClient['reminder']['ClientLogin'] as $client) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$client['name']}}</td>

                                                <td>{{$client['regarding']}}</td>

                                                <td style="text-align:center;">{{str_replace("-","/",$client['resetdate'])}}</td>

<!--                                                <td>

                                                    <a class="btn-action btn-view-edit" href="{{route('customer.edit',$client['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>-->

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif

                    

                    @if(!empty($adminAgent['reminder']['AgentLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminAgent['reminder']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body" style="">
                                <div class="table-responsive">

                                    <table class="table table-striped table-bordered" id="example5">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminAgent['reminder']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['name']}}</td>

                                                <td>{{$agent['regarding']}}</td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($agent['resetdate']))}}</td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    @if(!empty($adminInsurancelice['reminder']['Insurancelicense']))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default padd-b" style="padding: 20px 14px !important;">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurancelice['reminder']['Insurancelicense'])}}</span><span class="ac_name_first">Agent / Agency Insurance License Expire</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_insu1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body" style="">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example6">

                                            <thead>

                                                <tr>

                                                    <th>#</th>

                                                    <th>Name</th>
                                                    <th>Type of license</th>

                                                    <th>License</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                </tr>

                                            </thead>

                                            <tbody>



                                                @foreach($adminInsurancelice['reminder']['Insurancelicense'] as $Insurance) 
                                                   <?php 
                                                    $agentdetails=DB::table('agents')->where('id',$Insurance['agent_id'])->first();
                                                    
                                                    ?>
                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>@if(isset($agentdetails->company_name)){{$agentdetails->company_name}}@endif</td>

                                                    <td>{{$Insurance['typeoflicense']}}</td>
                                                    <td>{{$Insurance['license']}}</td>

                                                    <td>
                                                        @if(!empty($agentdetails->id))
                                                            <a href="{{ route('agent.edit', ['agent' => $agentdetails->id, 'tab' => 6, 'active' => 2]) }}">
                                                                {{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}
                                                            </a>
                                                        @else
                                                            <span>{{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}</span>
                                                        @endif
                                                    </td>

                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    
                    @if(!empty($adminBusinesslicense['reminder']['Businesslicense']))

                    <div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminBusinesslicense['reminder']['Businesslicense'])}}</span><span class="ac_name_first">Business License Expiration</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example7">

                                            <thead>

                                                <tr>

                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Name</th>
                                                    <th>License</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                    <!--<th>Action</th>-->

                                                </tr>

                                            </thead>

                                            <tbody>



                                                @foreach($adminBusinesslicense['reminder']['Businesslicense'] as $Insurance) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$Insurance['usertype']}}</td>

                                                    <td>
                                                        @if($Insurance['usertype']=='Agency')
                                                        {{$Insurance['company_name']}}
                                                        @else
                                                            {{ $Insurance['fname'] ?? '' }} {{ $Insurance['lname'] ?? '' }}
                                                        @endif
                                                    </td>

                                                    <td>{{$Insurance['name']}}</td>

                                                    <td>{{$Insurance['regarding']}}</td>

                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    @if(!empty($admin_licensebusinessandpro['reminder']['businessandpro']))

                    <div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($admin_licensebusinessandpro['reminder']['businessandpro'])}}</span><span class="ac_name_first">Admin Profile</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example7">

                                            <thead>

                                                <tr>

                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Name</th>
                                                    <th>License</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                    <!--<th>Action</th>-->

                                                </tr>

                                            </thead>

                                            <tbody>



                                                @foreach($admin_licensebusinessandpro['reminder']['businessandpro'] as $Insurance) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$Insurance['usertype']}}</td>

                                                    <td>
                                                            {{$Insurance['company_name']}}
                                                      
                                                    </td>

                                                    <td>{{$Insurance['name']}}</td>

                                                    <td>{{$Insurance['regarding']}}</td>

                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    @if(!empty($adminInsurance['reminder']['InsuranceLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#insurancecollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurance['reminder']['InsuranceLogin'])}}</span><span class="ac_name_first">Insurance Co. Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="insurancecollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                              <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminInsurance['reminder']['InsuranceLogin'] as $insurance) 

                                            <tr>

                                                <td>{{$loop->index+1}} </td>

                                                <td>{{$insurance['admin_id']}}</td>

                                                <td>{{$insurance['name']}}</td>

                                                <td>{{$insurance['regarding']}}</td>

                                                <td>{{str_replace("-","/",$insurance['resetdate']) ?: '-'}}</td>

<td>

                                                    <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insurance['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>-->

                    @endif

                </div>   
                
               
@if($reminderrecord->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="">

        <div class="panel panel-default padd-b" style="padding: 20px 14px !important;">
            <div class="panel-heading" role="tab" id="headingreminder">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16r" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredReminderCount }}</span><span class="ac_name_first">Policy Renewal </span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_16r" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingreminder" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="notii11">
                            <thead>
                                <tr>
                                    <th style="min-width: 40px;">#</th>
                                    <th style="min-width: 200px;">Member #</th>
                                    <th style="min-width: 250px;">Member Name</th>
                                    <th style="min-width: 167px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reminderrecord as $record)
                                <?php 
                                $businessstatus = isset($record->member_id) 
                                                    ? DB::table('product_customerinfo')->where('c_id', $record->member_id)->first()
                                                    : null;

                                    $showRecord = false;

                                    if ($businessstatus) {
                                        if ($businessstatus->business_status == 1) {
                                            $showRecord = true;
                                        } 
                                        elseif (in_array($businessstatus->business_status, [2,3])) {
                                            $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                            $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                            if ($businessYear !== $recordYear) {
                                                $showRecord = true;
                                            }
                                        }
                                    }
                                    ?>

                                    @if($showRecord)
                                    <tr>
                                        <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                        <td  style="text-align:center">
                                            <?php 
                                            $name2 = DB::table('customers')->where('id', $record->member_id)->first(); 
                                            ?> 
                                            {{ $name2->filename ?? '' }}
                                        </td>
                                       <td>
    <?php 
    $name2 = DB::table('customers')->where('id', $record->member_id)->first(); 
    $displayName = '';
    if ($name2) {
        if (!empty($name2->company_name)) {
            $displayName = $name2->company_name;
        } elseif (!empty($name2->fname) || !empty($name2->lname)) {
            $displayName = trim(($name2->fname ?? '') . ' ' . ($name2->lname ?? ''));
        }
    }
    ?>
    {{ $displayName }}
</td>
                                        <td>
                                            <?php 
                                            $product2 = DB::table('cust_commricial_ind')->where('id', $record->ins_id)->first(); 
                                            ?> 
                                            {{ $product2->ind_name ?? '' }}
                                        </td>
                                        <td style="text-align:center">{{ $record->date }}</td>
                                        <td style="text-align:center">{{ $record->type}}</td>
                                        <td style="text-align:center"><a class="" href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=6&active=1') }}" title="Member-Commercial">
                                                                   <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>
                                                                </a></td>
                                    </tr>
                                    @endif
                                    
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
   
@endif

@if($reminderrecordbond->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="">

        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingreminder">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16rbond" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ ($filteredReminderBondCount) }}</span><span class="ac_name_first">Bond Policy Renewal </span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_16rbond" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingreminder" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="notii11re">
                            <thead>
                                <tr>
                                    <th style="min-width: 40px;">#</th>
                                    <th style="min-width: 200px;">Member #</th>
                                    <th style="min-width: 250px;">Member Name</th>
                                    <th style="min-width: 167px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($reminderrecordbond as $record)
                                @php 
                                    $name2 = DB::table('product_customerinfo')->where('c_id', $record->member_id)->first();
                                    $name1 = DB::table('customers')->where('id', $record->member_id)->first();
                                    $product2 = DB::table('cust_commricial_bond')->where('id', $record->ins_id)->first(); 
                                @endphp

                                @if($name2) 
                                    @if($name2->business_status == 1)
                                        <tr>
                                            <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                            <td style="text-align:center">{{ $name1->filename ?? '' }}</td>
                                            <td>{{ $name1->company_name ?? '' }}</td>
                                            <td>{{ $product2->ind_name ?? '' }}</td>
                                            <td style="text-align:center">{{ $record->date }}</td>
                                            <td style="text-align:center">
                                                <a href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=13&active=1') }}" title="Member-Commercial">
                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width:25px; height:25px; object-fit:contain;">
                                                </a>
                                            </td>
                                        </tr>
                                    @elseif(in_array($name2->business_status, [2,3]))
                                        @php
                                            $businessYear = $name2->business_date ? date('Y', strtotime($name2->business_date)) : null;
                                            $recordYear   = $record->date ? date('Y', strtotime($record->date)) : null;
                                        @endphp

                                        @if($businessYear && $recordYear && $businessYear != $recordYear)
                                            <tr>
                                                <td style="text-align:center;">{{ $loop->index + 1 }}</td>
                                                <td style="text-align:center">{{ $name1->filename ?? '' }}</td>
                                                <td>{{ $name1->company_name ?? '' }}</td>
                                                <td>{{ $product2->ind_name ?? '' }}</td>
                                                <td style="text-align:center">{{ $record->date }}</td>
                                                <td style="text-align:center">
                                                    <a href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=13&active=1') }}" title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width:25px; height:25px; object-fit:contain;">
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endif
                            @endforeach

                        </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
   
@endif


                <?php 
                $e_and_o_insr = DB::table('e_and_o_ins')->get(); 
                $e_and_o_inscountr = 0; 
                foreach($e_and_o_insr as $ins){
                    $today = new \DateTime(date('m/d/Y'));
                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                    $isPast = $expiryDateTime < $today;
                    $diffDays = $today->diff($expiryDateTime)->days;
                    

                    if (!$isPast && $diffDays > 10 && $diffDays <= 30) {
                        // Incrementing $e_and_o_inscount as assumed
                        $e_and_o_inscountr++;
                    }
                }
                ?>  
                        @if($e_and_o_inscountr > 0)
                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;max-width: 98%;margin-left: 11px;">
                            <div class="panel panel-default padd-b">
                                <div class="panel-heading" role="tab" id="headingtwo">
                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinsrcollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                            <span class="count_acc"><?php echo $e_and_o_inscountr; ?></span>
                                            <span class="ac_name_first">E & O Ins.</span>
                                            <i class="more-less glyphicon glyphicon-plus"></i>
                                            <i class="more-less glyphicon glyphicon-minus"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div style="clear:both;"></div>
                                <div id="eoinsrcollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                    <div class="panel-body accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="warning12">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width: 16px;">#</th>
                                                        <th style="min-width: 130px;">Agent #</th>
                                                        <th style="min-width: 190px;">Agent Name</th>
                                                        <th style="min-width: 126px;">Coverage Amount</th>
                                                        <th style="min-width: 150px;">Company Name</th>
                                                        <th style="min-width: 120px;">Expire Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $index = 1;
                                                foreach($e_and_o_insr as $ins){
                                                    $today = new \DateTime(date('m/d/Y'));
                                                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                                    $isPast = $expiryDateTime < $today;
                                                    $diffDays = $today->diff($expiryDateTime)->days;

                                                    if (!$isPast && $diffDays > 10 && $diffDays <= 30) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index; ?></td>
                                                        <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                        <td>{{$agent->agent_id ?? ''}}</td>
                                                        <td>{{$agent->company_name ?? ''}}</td>
                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                        <td><?php echo $ins->company_name; ?></td>
                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                        <td>
                                                        <a class="" href="{{ url('Ganesh-Admin/agent/' . $ins->agent_id . '/edit?tab=18') }}" title="Agent -- E & O Ins.">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a></td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    <?php 
                                                        }
                                                    } 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        

                <!-- <div class="modal-footer">
                </div> -->

            </div>

        </div>

    </div>
    </div>
</div>



<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style=" width: 900px !important;!i;!;">

        <div class="modal-content" style="max-width: 900px !important;!i;!;">

            <div class="modal-header" style="background:#f39c12;color:white;text-align:center;">

                <h3 class="modal-title" id="exampleModalLabel" style="width: 100%;">
                    <span class="countbox c-w" style="border:none !important;">Count :</span>
                <span class="btn btn-primary countbox c-w" style="float:left;">{{$total_notification_count}}</span>
                Notification ( 10 Days )
            </h3>
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            </div>

            <div class="">

                    @if(!empty($adminProfile['notification']['AdminLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;padding-bottom: 10px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminProfile['notification']['AdminLogin'])}}</span><span class="ac_name_first">Admin Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="admincollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">

                                    <table class="table table-striped table-bordered" id="example8">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminProfile['notification']['AdminLogin'] as $admin) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$admin['name']}}</td>

                                                <td>{{$admin['regarding']}}</td>

                                                <td style="text-align:center;">{{$admin['resetdate']}}</td>

                                                <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}" title="Profile Payinfo" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                   <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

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

                    @endif

                   @if(!empty($adminInsurancelice['notification']['Insurancelicense']))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:10px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurancelice['notification']['Insurancelicense'])}}</span><span class="ac_name_first">Agent / Agency Insurance License Expire</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_insu2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table1">

                                        <thead>

                                            <tr>

                                                <th style="width: 10px;">#</th>

                                                <th style="width: 40px;">Name</th>

                                                <th style="width: 60px;">Type of license</th>

                                                <th style="width: 50px;">License</th>

                                                <th style="width: 110px;">Regarding</th>

                                                <th style="width: 30px;">Expire Date</th>

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminInsurancelice['notification']['Insurancelicense'] as $Insurance) 
                                             <?php 
                                                $agentdetails=DB::table('agents')->where('id',$Insurance['agent_id'])->first();
                                                
                                                ?>
                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>@if(isset($agentdetails->company_name)){{$agentdetails->company_name}}@endif</td>

                                                <td>{{$Insurance['typeoflicense']}}</td>
                                                <td style="text-align:center;">{{$Insurance['license']}}</td>

                                                <td>
    @if(!empty($agentdetails->id))
        <a href="{{ route('agent.edit', ['agent' => $agentdetails->id, 'tab' => 6, 'active' => 2]) }}">
            {{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}
        </a>
    @else
        <span>{{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}</span>
    @endif
</td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                     @if(!empty($adminBusinesslicense['notification']['Businesslicense']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminBusinesslicense['notification']['Businesslicense'])}}</span><span class="ac_name_first">Business License Expiration</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table2">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                               <th>Type</th>
                                                <th>Name</th>
                                                <th>License</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminBusinesslicense['notification']['Businesslicense'] as $Insurance) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                 <td>{{$Insurance['usertype']}}</td>

                                                <td>
                                                    @if($Insurance['usertype']=='Agency')
                                                    {{$Insurance['company_name']}}
                                                    @else
                                                       {{ $Insurance['fname'] ?? '' }} {{ $Insurance['lname'] ?? '' }}
                                                    @endif
                                                </td>

                                                 <td>{{$Insurance['name']}}</td>

                                                <td>{{$Insurance['regarding']}}</td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                            </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    @if(!empty($admin_licensebusinessandpro['notification']['businessandpro']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($admin_licensebusinessandpro['notification']['businessandpro'])}}</span><span class="ac_name_first">Admin Profile</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example7">

                                            <thead>

                                                <tr>

                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Name</th>
                                                    <th>License</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                    <!--<th>Action</th>-->

                                                </tr>

                                            </thead>

                                            <tbody>



                                                @foreach($admin_licensebusinessandpro['notification']['businessandpro'] as $Insurance) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$Insurance['usertype']}}</td>

                                                    <td>
                                                            {{$Insurance['company_name']}}
                                                      
                                                    </td>

                                                    <td>{{$Insurance['name']}}</td>

                                                    <td>{{$Insurance['regarding']}}</td>

                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif
                    @if(!empty($adminEmployee['notification']['EmployeeLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminEmployee['notification']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="employeecollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table3">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminEmployee['notification']['EmployeeLogin'] as $adminupload1) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td>{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate']))}}</td>

<!--                                                <td>

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>-->

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif



                    @if(!empty($adminEmployeeReview['notification']['EmployeeReviewInfo']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminEmployeeReview['notification']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="employeereviewcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table4">

                                        <thead>

                                            <tr>

                                                <th style="text-align:center;">#</th>

                                                <th>Name</th>

                                                <th style="text-align:center;">Regarding</th>

                                                <th>Next Review Date</th>

                                                <th style="text-align:center;">Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminEmployeeReview['notification']['EmployeeReviewInfo'] as $adminupload1) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['next_rev_date']))}}</td>

                                               <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo" title="Profile Payinfo" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                   <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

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

                    @endif



                    @if(!empty($adminClient['notification']['ClientLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#clientcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminClient['notification']['ClientLogin'])}}</span><span class="ac_name_first">Customer Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="clientcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table5">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminClient['notification']['ClientLogin'] as $client) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$client['name']}}</td>

                                                <td>{{$client['regarding']}}</td>

                                                <td>{{ date('d-m-Y',strtotime($client['resetdate']))}}</td>

<!--                                                <td>

                                                    <a class="btn-action btn-view-edit" href="{{route('customer.edit',$client['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>-->

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif

                    

                    @if(!empty($adminAgent['notification']['AgentLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default padd-b">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminAgent['notification']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="notificationtable">

                                        <thead>

                                            <tr>

                                                <th>#</th>
                                            
                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminAgent['notification']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['name']}}</td>

                                                <td>{{$agent['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($agent['resetdate']))}}</td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif

                

                    @if(!empty($adminInsurance['notification']['InsuranceLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#insurancecollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurance['notification']['InsuranceLogin'])}}</span><span class="ac_name_first">Insurance Co. Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="insurancecollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminInsurance['notification']['InsuranceLogin'] as $insurance) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$insurance['admin_id']}}</td>

                                                <td>{{$insurance['name']}}</td>

                                                <td>{{$insurance['regarding']}}</td>

                                                <td>{{str_replace("-","/",$insurance['resetdate']) ?: '-'}}</td>

<td>

                                                    <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insurance['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>-->

                    @endif

                </div>       

              
                
                @if($notificationrecord->isNotEmpty())

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;padding-bottom: 1px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingnoti">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16n" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($notificationrecord)}}</span><span class="ac_name_first">Policy Renewal </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_16n" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingnoti" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="notii11">

                                        <thead>

                                            <tr>

                                                <th style="min-width: 40px;">#</th>
                                                <th style="min-width: 200px;">Member #</th>
                                                <th style="min-width: 250px;">Member Name</th>

                                                <th style="min-width: 167px;">Product</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($notificationrecord as $record) 
                                           

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td style="text-align:center;white-space:nowrap;"><?php $name1 = DB::table('customers')->where('id',$record->member_id)->first();?> {{$name1->filename}}</td>

                                                <td> {{$name1->company_name}}</td>

                                                <td><?php $product1 = DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first();?> {{$product1->ind_name ?? ''}}</td>

                                                <td style="text-align:center">{{$record->date}}</td>
                                                
                                                 <td style="text-align:center"><a class="" href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=6&active=1') }}" title="Member-Commercial">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px;height: 20px;object-fit:contain;"><span class="redirectText"></span>
                                                                </a></td>
                                                

                                            </tr>
                               

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    @else

                @endif

                @if($notificationrecord->isNotEmpty())

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;padding-bottom: 1px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingnoti">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16n" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{($notificationrecordbond)}}</span><span class="ac_name_first">Bond Policy Renewal </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_16n" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingnoti" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="notii11">

                                        <thead>

                                            <tr>

                                                <th style="min-width: 40px;">#</th>
                                                <th style="min-width: 200px;">Member #</th>
                                                <th style="min-width: 250px;">Member Name</th>

                                                <th style="min-width: 167px;">Product</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <!-- <tbody>

                                            @foreach($notificationrecord as $record) 
                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td style="text-align:center;white-space:nowrap;"><?php $name1 = DB::table('customers')->where('id',$record->member_id)->first();?> {{$name1->filename}}</td>

                                                <td> {{$name1->company_name}}</td>

                                                <td><?php //$product1 = DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first();?> {{$product1->ind_name ?? ''}}</td>

                                                <td style="text-align:center">{{$record->date}}</td>
                                                
                                                 <td style="text-align:center"><a class="" href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=6&active=1') }}" title="Member-Commercial">
                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px;height: 20px;object-fit:contain;"><span class="redirectText"></span>
                                                                </a></td>
                                                

                                            </tr>
                                             @endforeach

 

                                        </tbody> -->

                                        <tbody>
                                            @foreach($filteredNotificationRecords as $record) 
                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}}</td>

                                                <td style="text-align:center;white-space:nowrap;">
                                                    <?php $name1 = DB::table('customers')->where('id',$record->member_id)->first(); ?>
                                                    {{$name1->filename ?? 'N/A'}}
                                                </td>

                                                <td>
                                                  {{ isset($name1) ? ($name1->company_name ?? ($name1->fname ?? '') . ' ' . ($name1->lname ?? '')) : '' }}
                                                </td>

                                                <td>
                                                    <?php $product1 = DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first(); ?>
                                                    {{$product1->ind_name ?? ''}}
                                                </td>

                                                <td style="text-align:center">{{$record->date}}</td>

                                                <td style="text-align:center">
                                                    <a href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=6&active=1') }}" 
                                                    title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" 
                                                            class="shareIcon" 
                                                            style="width: 20px;height: 20px;object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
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
                    @else

                @endif

                <?php 
                $e_and_o_insn = DB::table('e_and_o_ins')->get(); 
                $e_and_o_inscountn = 0; 
                foreach($e_and_o_insn as $ins){
                    $today = new \DateTime(date('m/d/Y'));
                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                    $isPast = $expiryDateTime < $today;
                    $diffDays = $today->diff($expiryDateTime)->days;

                    if (!$isPast && $diffDays > 2 && $diffDays <= 10) {
                        // Incrementing $e_and_o_inscount as assumed
                        $e_and_o_inscountn++;
                    }
                }

                        ?>
                        @if($e_and_o_inscountn > 0)
                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
                            <div class="panel panel-default padd-b">
                                <div class="panel-heading" role="tab" id="headingtwo">
                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinsncollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                            <span class="count_acc"><?php echo $e_and_o_inscountn; ?></span>
                                            <span class="ac_name_first">E & O Ins.</span>
                                            <i class="more-less glyphicon glyphicon-plus"></i>
                                            <i class="more-less glyphicon glyphicon-minus"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div style="clear:both;"></div>
                                <div id="eoinsncollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                    <div class="panel-body accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="warning12">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width: 16px;">#</th>
                                                        <th style="min-width: 112px;">Agent #</th>
                                                        <th style="min-width: 162px;">Agent Name</th>
                                                        <th style="min-width: 112px;">Coverage Amount</th>
                                                        <th style="min-width: 120px;">Company Name</th>
                                                        <th style="min-width: 96px;">Expire Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $index = 1;
                                                foreach($e_and_o_insn as $ins){
                                                    $today = new \DateTime(date('m/d/Y'));
                                                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                                    $isPast = $expiryDateTime < $today;
                                                    $diffDays = $today->diff($expiryDateTime)->days;

                                                    if (!$isPast && $diffDays > 2 && $diffDays <= 10) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index; ?></td>
                                                        <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                        <td>{{$agent->agent_id ?? ''}}</td>
                                                        <td>{{$agent->company_name ?? ''}}</td>
                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                        <td><?php echo $ins->company_name; ?></td>
                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                        <td>
                                                        <a class="" href="{{ url('Ganesh-Admin/agent/' . $ins->agent_id . '/edit?tab=18') }}" title="Agent -- E & O Ins.">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a></td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    <?php 
                                                        }
                                                    } 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        

            <!-- <div class="modal-footer">

            </div> -->

        </div>

    </div>

</div>

<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="width: 900px !important;max-width: 900px !important;">

        <div class="modal-content"style="max-width: 900px;">

            <div class="modal-header" style="background:#dd4b39  !important;color:white;text-align:center;">

                <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important;width:100%;">
                    <span class=" countbox " style="border:none !important;">Count :</span>
                <span class="btn btn-primary countbox c-w" style="float:left;color:white !important;">{{$total_warning_count}}</span>
                Warning ( 2 Days ) </h3>
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            </div>

            <div class="modal-body add-p">

                @if(!empty($adminProfile['warning']['AdminLogin']))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminProfile['warning']['AdminLogin'])}}</span><span class="ac_name_first">Admin Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>

                            <div id="admincollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning1">

                                        <thead>

                                            <tr>

                                                <th >#</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminProfile['warning']['AdminLogin'] as $admin) 

                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$admin['name']}}</td>

                                                <td>{{$admin['regarding']}}</td>
                                                <td style="text-align:center;">
                                                    <?php 

                                                    $date = date('m/d/Y', strtotime($admin['resetdate']));
                                                    $timestamp = $date;
                                                    $finaldate=date("F jS, Y", strtotime($timestamp));
                                                    ?>
                                                {{$admin['resetdate']}}</td>

                                                <!--<td style="text-align:center;">{{str_replace("-","/",$admin['resetdate']) ?: '-'}}</td>-->

                                                <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}" title="Profile Security" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                   <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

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

                @endif

                @if(!empty($adminInsurancelice['warning']['Insurancelicense']))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurancelice['warning']['Insurancelicense'])}}</span><span class="ac_name_first">Agent / Agency Insurance License Expire</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>

                            <div id="agentcollapsr_insu3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning2">

                                        <thead>

                                            <tr>

                                                <th style="width: 10px;">#</th>

                                                <th style="width: 90px;">Name</th>

                                                 <th style="width: 50px;">Type of license</th>

                                                <th style="width: 30px;">License</th>

                                                <th style="width: 90px;">Regarding</th>

                                                <th style="width: 0px;">Expire Date</th>

                                            </tr>

                                        </thead>

                                        <tbody>
                                             
                                            @foreach($adminInsurancelice['warning']['Insurancelicense'] as $Insurance) 
                                                <?php 
                                                $agentdetails=DB::table('agents')->where('id',$Insurance['agent_id'])->first();
                                              
                                                ?>
                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}}</td>

                                                <td>@if(isset($agentdetails->company_name)){{$agentdetails->company_name}}@endif</td>

                                                <td>{{$Insurance['typeoflicense']}}</td>
                                                <td style="text-align:center;">{{$Insurance['license']}}</td>

                                                <td>
    @if(!empty($agentdetails->id))
        <a href="{{ route('agent.edit', ['agent' => $agentdetails->id, 'tab' => 6, 'active' => 2]) }}">
            {{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}
        </a>
    @else
        <span>{{ $Insurance['regarding'] ?? '' }} / {{ $Insurance['state'] ?? '' }}</span>
    @endif
</td>

                                                <td style="text-align:center"> {{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>
                                            </tr>
                                           
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                             </div>

                            </div>

                        </div>

                    </div>

                    @endif

                    @if(!empty($adminBusinesslicense['warning']['Businesslicense']))

                 


                    <div class="panel-group" id="accordion" role="tablist" >
                        <div class="panel panel-default padd-b">
                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminBusinesslicense['warning']['Businesslicense'])}}</span><span class="ac_name_first">Business License Expiration </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>
                            <div id="agentcollapsr_busin3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table6">

                                        <thead>

                                            <tr>

                                                <th>#</th>
                                                <th>Type</th>
                                                <th>Name</th>
                                                <th>License</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php $i = 1; ?>
                                            @foreach($adminBusinesslicense['warning']['Businesslicense'] as $Insurance) 

                                            <tr>

                                                <td style="text-align:center;"><?=$i;?> </td>

                                                <td>{{$Insurance['usertype']}}</td>

                                                <td>
                                                    @if($Insurance['usertype']=='Agency')
                                                    {{$Insurance['company_name']}}
                                                    @else
                                                       {{ $Insurance['fname'] ?? '' }} {{ $Insurance['lname'] ?? '' }}
                                                    @endif
                                                </td>

                                                 <td>{{$Insurance['name']}}</td>

                                                <td>{{$Insurance['regarding']}}</td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                            </tr>
                                              <?php $i++;?>
                                            @endforeach



                                        </tbody>



                                    </table>

                                </div></div>

                            </div>

                        </div>

                    </div>

                    @endif

                    @if(!empty($admin_licensebusinessandpro['warning']['businessandpro']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">
                               
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin1" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($admin_licensebusinessandpro['warning']['businessandpro'])}}</span><span class="ac_name_first">Admin Profile</span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>

                            </div>

                            <div style="clear:both;"></div>

                            <div id="agentcollapsr_busin1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body"  >
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="example7">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Type</th>
                                                    <th>Name</th>
                                                    <th>License</th>

                                                    <th>Regarding</th>

                                                    <th>Expire Date</th>

                                                    <!--<th>Action</th>-->

                                                </tr>

                                            </thead>

                                            <tbody>



                                                @foreach($admin_licensebusinessandpro['warning']['businessandpro'] as $Insurance) 

                                                <tr>

                                                    <td style="text-align:center;">{{$loop->index+1}} </td>

                                                    <td>{{$Insurance['usertype']}}</td>

                                                    <td>
                                                            {{$Insurance['company_name']}}
                                                      
                                                    </td>

                                                    <td>{{$Insurance['name']}}</td>

                                                    <td>{{$Insurance['regarding']}}</td>

                                                    <td style="text-align:center">{{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                                </tr>

                                                @endforeach



                                            </tbody>



                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    @endif

                @if(!empty($adminEmployee['warning']['EmployeeLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeecollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminEmployee['warning']['EmployeeLogin'])}}</span><span class="ac_name_first">EE / User Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="employeecollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning4">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th style="min-width: 90px;">Name</th>

                                                <th style="min-width: 250px;">Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminEmployee['warning']['EmployeeLogin'] as $adminupload1) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td>{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate'])) ?: '-'}}</td>

<!--                                                <td>

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>-->

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                @endif

                @if(!empty($adminEmployeeReview['warning']['EmployeeReviewInfo']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
                        <div class="panel panel-default padd-b">
                            <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminEmployeeReview['warning']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>
                            <div id="employeereviewcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="table7">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;">#</th>
                                                <th style="width: 180px;">Name</th>
                                                <th style="text-align:center;">Regarding</th>
                                                <th>Expire Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($adminEmployeeReview['warning']['EmployeeReviewInfo'] as $adminupload1) 
                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}} </td>
                                                <td>{{$adminupload1['name']}}</td>
                                                <td style="">{{$adminupload1['regarding']}}</td>
                                                <td style="text-align:center">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>
                                               <td style="text-align:center;">
                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo" title="Profile Payinfo" class="new-box" style="background: transparent !important;border: none !important;"> 
                                                   <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>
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

                @endif

                

                @if(!empty($adminClient['warning']['ClientLogin']))

                <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
                    <div class="panel panel-default padd-b">
                        <div class="panel-heading" role="tab" id="headingtwo">
                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#clientcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">
                                        <span class="count_acc">{{count($adminClient['warning']['ClientLogin'])}}</span><span class="ac_name_first">Customer Login Password </span>
                                        <i class="more-less glyphicon glyphicon-plus"></i>
                                        <i class="more-less glyphicon glyphicon-minus"></i>
                                    </a>
                                </h4>
                            </div>
                            <div style="clear:both;"></div>
                            <div id="clientcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning3">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Regarding</th>
                                                <th>Expire Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($adminClient['warning']['ClientLogin'] as $client) 
                                            <tr>
                                                <td style="text-align:center;">{{$loop->index+1}} </td>
                                                <td>{{$client['name']}}</td>
                                                <td>{{$client['regarding']}}</td>
                                                <td style="text-align:center;">{{date("m/d/Y",strtotime($client['resetdate'])) ?: '-'}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @endif

                

                @if(!empty($adminAgent['warning']['AgentLogin']))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default padd-b">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminAgent['warning']['AgentLogin'])}}</span><span class="ac_name_first">Agent / Broker Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" id="warning5">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th style="min-width: 120px;">Name</th>

                                                <th style="min-width: 200px;">Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminAgent['warning']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['name']}}</td>

                                                <td>{{$agent['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($agent['resetdate'])) ?: '-'}}</td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>
                                </div>

                            </div>

                        </div>

                    </div>

                @endif

    @if($warningrecord->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingtwo">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_11" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredWarningCount }}</span>
                        <span class="ac_name_first">Policy Renewal</span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_11" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="warning11">
                            <thead>
                                <tr>
                                    <th style="min-width: 40px;">#</th>
                                    <th style="min-width: 200px;">Member #</th>
                                    <th style="min-width: 250px;">Member Name</th>
                                    <th style="min-width: 167px;">Product</th>
                                    <th style="min-width: 167px;">Type</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 1; ?>
                                @foreach($warningrecord as $record)
                                    <?php
                                    $customer = DB::table('customers')->where('id', $record->mem_id)->first();
                                    $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();

                                    $showRecord = false;

                                    if ($businessstatus) {
                                        if ($businessstatus->business_status == 1) {
                                            $showRecord = true;
                                        } 
                                        elseif (in_array($businessstatus->business_status, [2,3])) {
                                            $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                            $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                            if ($businessYear !== $recordYear) {
                                                $showRecord = true;
                                            }
                                        }
                                    }
                                    ?>

                                    @if($showRecord)
                                    <tr>
                                        <td style="text-align:center;">{{ $index }}</td>
                                        <td style="text-align:center;">
                                            {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                        </td>
                                       <td>
    {{ ($customer = DB::table('customers')->where('id', $record->mem_id)->first()) 
        ? ($customer->company_name ?: trim(($customer->fname ?? '') . ' ' . ($customer->lname ?? ''))) 
        : '' }}
</td>
                                        <td>
                                            {{ DB::table('cust_commricial_ind')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                        </td>
                                        <td style="text-align:center;">{{ $record->type }}</td>
                                        <td style="text-align:center;">{{ $record->date }}</td>
                                        <td style="text-align:center">
                                            <a href="{{ url('Ganesh-Admin/customer/ ' . $record->mem_id . '/edit?tab=6&active=1') }}" title="Member-Commercial">
                                                <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                <span class="redirectText"></span>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php $index++; ?>
                                    @endif
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    
@endif

@if($warningrecordbond->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingtwo">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_12" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredWarningCountbond }}</span>
                        <span class="ac_name_first">Bond Policy Renewal</span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_12" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="warning12s">
                            <thead>
                                <tr>
                                    <th style="min-width: 40px;">#</th>
                                    <th style="min-width: 200px;">Member #</th>
                                    <th style="min-width: 250px;">Member Name</th>
                                    <th style="min-width: 167px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                <?php $index = 1; ?>
                                @foreach($warningrecordbond as $record)
                                <?php $completeyear = (int) date('Y', strtotime($record->date));

                                $shouldShow = true;
                                $commer = DB::table('commercial_bond')->where('comm_id',$record->ins_id)->where('member_id',$record->mem_id)->orderby('id','desc')->first();
                                $businessstatus = DB::table('product_customerinfo')->where('c_id', $record->mem_id)->first();
                                
                                    if ($businessstatus->business_status == 1) {
                                        $today = new \DateTime(date('m/d/Y'));
                                        $expiryDateTime = null;
                                        $diffDays = null;
                                        
                                        if (isset($commer) && is_object($commer) && !empty($commer->expiry_date)) {
                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $commer->expiry_date);
                                        }
                                        
                                        if ($expiryDateTime instanceof \DateTime) {
                                            $diffDays = $today->diff($expiryDateTime)->days;
                                            $isPast = $expiryDateTime < $today;
                                        } else {
                                            $isPast = false; 
                                        }

                                        if(isset($commer->policystatus) && $commer->policystatus == 'Cancel'){
                                            $status = 'Status<b>:</b> Cancel';
                                            $excitstatus = ' ' . $commer->canceldate ?? '';
                                        } else {
                                            if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Status<b>:</b> Expire' : 'Status<b>:</b> Active';
                                                $excitstatus = ' ' . $commer->expiry_date;
                                            } else {
                                                $status = '';
                                            }
                                        }

                                        if ($expiryDateTime instanceof \DateTime) {
                                            if ($isPast || $diffDays <= 2) { 
                                                ?>
                                                <tr>
                                                    <td style="text-align:center;"></td>
                                                    <td  style="text-align:center">
                                                        {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                    </td>
                                                    <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                                   <td>{{ $customer ? (trim($customer->company_name ?? '') ?: trim(($customer->fname ?? '') . ' ' . ($customer->lname ?? ''))) ?: 'N/A' : 'N/A' }}</td>
                                                    <td>
                                                        {{ DB::table('cust_commricial_bond')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                    </td>
                                                    <td style="text-align:center;">{{ $record->date }} </td>
                                                    <td style="text-align:center">
                                                        <a class="" href="{{ url('Ganesh-Admin/customer/' . $record->mem_id . '/edit?tab=13&active=1') }}" title="Member-Commercial">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                            <span class="redirectText"></span>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php 
                                            }
                                        }

                                    } elseif (in_array($businessstatus->business_status, [2,3])) {
                                        $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                        $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;

                                        if ($businessYear === $recordYear) {
                                        } else {
                                            ?>
                                            <tr>
                                                <td style="text-align:center;"></td>
                                                <td  style="text-align:center">
                                                    {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                </td>
                                                <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                                <td style="text-align:center">
    {{ $customer ? ($customer->company_name ?? trim(($customer->fname ?? '') . ' ' . ($customer->lname ?? ''))) : '' }}
</td>
                                                <td>
                                                    {{ DB::table('cust_commricial_bond')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                </td>
                                                <td style="text-align:center;">{{ $record->date }} </td>
                                                <td style="text-align:center">
                                                    <a class="" href="{{ url('Ganesh-Admin/customer/' . $record->mem_id . '/edit?tab=13&active=1') }}" title="Member-Commercial">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>

                                    <?php $index++; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    
@endif

@if($warningrecordhealth->isNotEmpty())
    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
        <div class="panel panel-default padd-b">
            <div class="panel-heading" role="tab" id="headingtwo">
                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                        <span class="count_acc">{{ $filteredWarningCounthealth }}</span>
                        <span class="ac_name_first">Health Policy Renewal</span>
                        <i class="more-less glyphicon glyphicon-plus"></i>
                        <i class="more-less glyphicon glyphicon-minus"></i>
                    </a>
                </h4>
            </div>
            <div style="clear:both;"></div>
            <div id="agentcollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                <div class="panel-body accordion-body"  >
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="warning12">
                            <thead>
                                <tr>
                                    <th style="min-width: 40px;">#</th>
                                    <th style="min-width: 200px;">Member #</th>
                                    <th style="min-width: 250px;">Member Name</th>
                                    <th style="min-width: 167px;">Product</th>
                                    <th>Expire Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 1; ?>
                                @foreach($warningrecordhealth as $record)
                                    <?php 
                                    $health = DB::table('commercial_health')
                                        ->where('comm_id', $record->ins_id)
                                        ->where('member_id', $record->mem_id)
                                        ->orderby('id','desc')
                                        ->first();

                                    $businessstatus = DB::table('product_customerinfo')
                                        ->where('c_id', $record->mem_id)
                                        ->first();
                                    ?>

                                    @if($businessstatus && $businessstatus->business_status == 1)
                                        <?php
                                        $today = new \DateTime(date('m/d/Y'));
                                        $expiryDateTime = null;
                                        $diffDays = null;
                                        
                                        if (isset($health) && is_object($health) && !empty($health->expiry_date)) {
                                            $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $health->expiry_date);
                                        }

                                        if ($expiryDateTime instanceof \DateTime) {
                                            $diffDays = $today->diff($expiryDateTime)->days;
                                            $isPast = $expiryDateTime < $today;
                                        } else {
                                            $isPast = false;
                                        }

                                        if(isset($health->policystatus) && $health->policystatus == 'Cancel'){
                                            $status = 'Status<b>:</b> Cancel';
                                            $excitstatus = ' ' . $health->canceldate ?? '';
                                        } else {
                                            if(isset($expiryDateTime)){
                                                $status = $expiryDateTime < $today ? 'Status<b>:</b> Expire' : 'Status<b>:</b> Active';
                                                $excitstatus = ' ' . $health->expiry_date;
                                            } else {
                                                $status = '';
                                            }
                                        }

                                        if ($expiryDateTime instanceof \DateTime) {
                                            if ($isPast || $diffDays <= 2) {
                                        ?>
                                            <tr>
                                                <td style="text-align:center;">{{ $index }}</td>
                                                <td style="text-align:center">
                                                    {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                </td>
                                                <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                               <td style="text-align:center">
    {{ $customer ? ($customer->company_name ?? trim(($customer->fname ?? '') . ' ' . ($customer->lname ?? ''))) : '' }}
</td>
                                                <td>
                                                    {{ DB::table('cust_commricial_health')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                </td>
                                                <td style="text-align:center;">{{ $record->date }} </td>
                                                <td style="text-align:center">
                                                    <a class="" href="{{ url('Ganesh-Admin/customer/' . $record->mem_id . '/edit?tab=10&active=1') }}" title="Member-Health">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                            $index++;
                                            }
                                        }
                                        ?>
                                    @elseif($businessstatus && in_array($businessstatus->business_status, [2,3]))
                                        <?php
                                        $businessYear = !empty($businessstatus->business_date) ? date('Y', strtotime($businessstatus->business_date)) : null;
                                        $recordYear   = !empty($record->date) ? date('Y', strtotime($record->date)) : null;
                                        ?>

                                        @if($businessYear !== $recordYear)
                                            <tr>
                                                <td style="text-align:center;">{{ $index }}</td>
                                                <td style="text-align:center">
                                                    {{ DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? 'N/A' }}
                                                </td>
                                                <?php  $customer = DB::table('customers')->where('id', $record->mem_id)->first(); ?>
                                                <td>
                                                    <td style="text-align:center">
                                                @if($customer)
                                                    {{ trim($customer->company_name ?: trim(($customer->fname ?? '') . ' ' . ($customer->lname ?? ''))) }}
                                                @endif
</td>
                                                </td>
                                                
                                                <td>
                                                    {{ DB::table('cust_commricial_health')->where('id', $record->ins_id)->value('ind_name') ?? 'N/A' }}
                                                </td>
                                                <td style="text-align:center;">{{ $record->date }} </td>
                                                <td style="text-align:center">
                                                    <a class="" href="{{ url('Ganesh-Admin/customer/' . $record->mem_id . '/edit?tab=10&active=1') }}" title="Member-Health">
                                                        <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;">
                                                        <span class="redirectText"></span>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php $index++; ?>
                                        @endif
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    
@endif

                <?php 
                $e_and_o_ins = DB::table('e_and_o_ins')->get(); 
                $e_and_o_inscount = 0; 
            
                foreach($e_and_o_ins as $ins){
                    $today = new \DateTime(date('m/d/Y'));
                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                    $isPast = $expiryDateTime < $today;
                    $diffDays = $today->diff($expiryDateTime)->days;

                    if ($isPast || $diffDays <= 2) { 
                        // Incrementing $e_and_o_inscount as assumed
                        $e_and_o_inscount++;

                        }
                    }?>
                        @if($e_and_o_inscount > 0)
                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">
                            <div class="panel panel-default padd-b">
                                <div class="panel-heading" role="tab" id="headingtwo">
                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinscollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%">
                                            <span class="count_acc"><?php echo $e_and_o_inscount; ?></span>
                                            <span class="ac_name_first">E & O Ins.</span>
                                            <i class="more-less glyphicon glyphicon-plus"></i>
                                            <i class="more-less glyphicon glyphicon-minus"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div style="clear:both;"></div>
                                <div id="eoinscollapsr_13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">
                                    <div class="panel-body accordion-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="warning12">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width: 40px;">#</th>
                                                        <th style="min-width: 150px;">Agent #</th>
                                                        <th style="min-width: 210px;">Agent Name</th>
                                                        <th style="min-width: 100px;">Coverage Amount</th>
                                                        <th style="min-width: 156px;">Company Name</th>
                                                        <th style="min-width: 130px;">Expire Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $index = 1;
                                                foreach($e_and_o_ins as $ins){
                                                        $today = new \DateTime(date('m/d/Y'));
                                                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);

                                                        $isPast = $expiryDateTime < $today;
                                                        $diffDays = $today->diff($expiryDateTime)->days;

                                                        if ($isPast || $diffDays <= 2) { 
                                                        
                                                ?>
                                                    <tr>
                                                        <td><?php echo $index; ?></td>
                                                        <?php $agent = DB::table('agents')->where('id',$ins->agent_id)->first(); ?>
                                                        <td>{{$agent->agent_id ?? ''}}</td>
                                                        <td>{{$agent->company_name ?? ''}}</td>
                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>
                                                        <td><?php echo $ins->company_name; ?></td>
                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>
                                                        <td>
                                                        <a class="" href="{{ url('Ganesh-Admin/agent/' . $ins->agent_id . '/edit?tab=18') }}" title="Agent -- E & O Ins.">
                                                            <img src="{{ s3_public_url('images/Jump_Icon.png') }}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>
                                                        </a></td>
                                                    </tr>
                                                    <?php $index++; ?>
                                                    <?php 
                                                        }
                                                    } 
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        


                

                @if(!empty($adminInsurance['warning']['InsuranceLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#insurancecollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurance['warning']['InsuranceLogin'])}}</span><span class="ac_name_first">Insurance Co. Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="insurancecollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body"  >

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminInsurance['warning']['InsuranceLogin'] as $insurance) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$insurance['admin_id']}}</td>

                                                <td>{{$insurance['name']}}</td>

                                                <td>{{$insurance['regarding']}}</td>

                                                <td>{{str_replace("-","/",$insurance['resetdate']) ?: '-'}}</td>

                                               <td>

                                                    <a class="btn-action btn-view-edit" href="{{route('insurance.edit',$insurance['id'])}}"><i class="fa fa-edit"></i></a>

                                                </td>

                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>-->

                @endif

                </div>       

            <div class="modal-footer padd-0">



            </div>

        </div>

    </div>

</div>

</div>



<script>

    $('#toggle_icon').toggle(function () {



        $('#toggle_icon').text('-');

        $('#toggle_text').slideToggle();



    }, function () {



        $('#toggle_icon').text('+');

        $('#toggle_text').slideToggle();



    });



</script>
@if(isset($sessionLifetime))
    <div id="sessionExpiryModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="sessionExpiryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="text-align: center;  position: relative;justify-content: unset;">
                    <span class="modal-icon">&#x1F6A8;</span> <!-- Replace this with your desired icon -->
                    <h4 class="modal-title" id="sessionExpiryModalLabel" style="margin: 0 auto;">Session Expiration Warning</h4>
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- <p style="text-align: center;">
                        For your security, this session will expire in <strong id="timer">{{ $sessionLifetime }}</strong> due to inactivity.
                        If you want to extend your session, please select the 'Continue' button.
                        If you select the 'Log Out' button or do not respond, your session will automatically close.
                    </p> -->
                </div>
                <div class="modal-footer" style=" display: flex; flex-wrap: wrap; justify-content: center;">
                   <!-- <a href="{{url('/Ganesh-Admin/dashboard')}}"> <button type="button" class="btn btn-primary" id="continueButton" data-dismiss="modal" style="padding: 6px 6px !important;border-radius: 5px !important;margin-right: 10px !important;">Continue</button></a> -->
                    <!-- <a href="{{url('/Ganesh-Admin/login')}}"><button type="button" class="btn btn-danger" style="border-radius: 5px !important; height: 33px;display: flex; justify-content: center; align-items: center;" >Log Out</button></a> -->
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
    $(document).ready(function() {
    var table = $('#notificationtable').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
                
            });
        });
</script>
    <script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#warning1').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
                
            });
        });
</script>
  <script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#warning2').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
                
            });
        });
</script>
  <script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#warning3').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
  <script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#warning4').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
  <script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#warning5').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            var table = $('#warning11').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            }); 

            var table = $('#warning12').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            var table = $('#warning12s').DataTable( {
                dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });

            table.on('order.dt search.dt', function () {
                table.column(0, { search: 'applied', order: 'applied' })
                    .nodes()
                    .each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
            }).draw();
        });
</script>
<script type="text/javascript"> 
    
    $(document).ready(function() {
    var table = $('#example1').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example2').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example3').DataTable( {
       dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example4').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example5').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example6').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example7').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#example8').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table1').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table2').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table3').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table4').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table5').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table6').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
<script type="text/javascript">
    
    $(document).ready(function() {
    var table = $('#table7').DataTable( {
        dom: 'frtlip',
                "columnDefs": [
                    {
                        "searchable": true,
                        "orderable": true,
                        "targets": [1, 2]
                    },
                    {
                        "searchable": false,
                        "orderable": false,
                        "targets": [0, 3]
                    }
                ],
            });
        });
</script>
@php
    $timer = DB::table('Timer_Log_out')->where('type', 'Adminpanel')->value('time'); 
    list($h,$m) = explode(":", $timer);
    $totalMilliseconds = (($h*3600)+($m*60))*1000;
@endphp

<!-- HTML modal + countdown -->
<div class="modal fade" id="newmyModals" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="margin-left: 386px;">Session Timeout Warning</h5>
        <button type="button" class="close" data-dismiss="modal" style="margin-left: auto;">&times;</button>
      </div>
      <div class="modal-body text-center">
        <div id="countdownDisplay" style="display:none; background-color:rgba(255,0,0,0.7); color:white; padding:10px; font-size:16px; border-radius:4px;">
          Your session will expire in <span id="countdownTimer">05:00</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  var idleTime       = <?= $totalMilliseconds ?>;
  var sessionStart   = Date.now();
  var sessionEndDate = new Date(sessionStart + idleTime);

  $(function(){
    var countdownStarted = false,
        idleTimer;

    function resetIdleTimer(){
      clearTimeout(idleTimer);

      // how many ms until session end?
      var msToEnd = sessionEndDate.getTime() - Date.now();
      if (msToEnd < 0) msToEnd = 0;

      // schedule logout exactly at sessionEndDate
      idleTimer = setTimeout(function(){
        window.location.href = "{{ route('logout') }}";
      }, msToEnd);

      // schedule countdown 5 minutes before end
      var msToWarning = msToEnd - 5*60*1000;
      if (msToWarning > 0 && !countdownStarted){
        setTimeout(startCountdown, msToWarning);
        countdownStarted = true;
      }
    }

    function startCountdown(){
      // show modal
      $('#newmyModals').modal('show');

      // show countdown box
      $('#countdownDisplay').show();

      var timeLeft = 5*60; // seconds
      var timerSpan = $('#countdownTimer');

      countdownTimer = setInterval(function(){
        var mm = Math.floor(timeLeft/60),
            ss = timeLeft % 60;
        if (ss<10) ss = '0'+ss;
        timerSpan.text(mm+':'+ss);

        if (timeLeft-- <= 0){
          clearInterval(countdownTimer);
        }
      }, 1000);
    }

    // reset on any activity
    $(document).on('mousemove keydown scroll', resetIdleTimer);

    // start first cycle
    resetIdleTimer();
  });
</script>
@endif

@endsection()		 