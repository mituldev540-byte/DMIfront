@extends('broker-agent.brokerlayouts.app')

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

        padding-top: 0px;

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

    width: 100% !important;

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



		font-size:20px !important;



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

    div.dataTables_wrapper div.dataTables_filter input {width: 100% !important; margin-bottom: 0px;}

    

    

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

</style>

<style>



/* .panel .panel-body {



    padding-top: 7px !important;



    padding-bottom: 7px !important;



} */



    .gif{width: 70px;position: absolute;top: -14px;}



    /* .main{padding-top:68px!important;} */



    .dashbaordheader{padding:5px 11px 5px!important; background:#d2ebf5!important;}



    .dashbaordheader h1{margin:0px!important; text-align:center; width:72%;}



    .content-header a {



    border: 2px solid #2fa6f2!important;



}



.modal-header {



    background: #96cbea;



    color: #000;



    border-bottom: 2px solid #062492!important;



}



.modal-header .modal-title {



    text-align: center!important;



}



.modal-title {



    margin: 0;



    line-height: 1.42857143;



}



textarea.form-control {



    height: auto;



    padding: 4px 10px;



}



.btn_new_save {



    display: block;



    width: 100%;



    font-size: 16px;



    font-weight: bold;



    color: #FFF;



    padding: 8px 0;



    background: linear-gradient(-180deg, #a3dff3, #286db5);



    margin-bottom: 20px;



    text-align: center;



    border-top: 1px solid #286db5;



    border-left: 1px solid #286db5;



    border-right: 1px solid #286db5;



    border-bottom: 2px solid #286db5;



}



.btn_new_cancel {



    display: block;



    width: 100%;



    font-size: 16px;



    font-weight: bold;



    color: #FFF;



    padding: 8px 0;



    background: linear-gradient(-180deg, #e78585, #b38e08);



    margin-bottom: 20px;



    text-align: center;



    border-top: 1px solid #545454;



    border-left: 1px solid #545454;



    border-right: 1px solid #545454;



    border-bottom: 2px solid #545454;



}



.content-header>h1 {



    margin: 0;



    font-size: 24px;



}



h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {



    font-family: 'Source Sans Pro',sans-serif;



}



.content-header {



    background: #fafbfc!important;



    color: #6c757d!important;



        padding-top: 10px !important;



    padding-bottom: 10px !important;



    text-align: center !important;



}



.dashbaordheader h1{



    width:100% !important;



}



.mt-60px {



    margin-top: 35px;



}



.color1 {



    background: #fff;



}



.metric .icon {



    margin: 0px;



    padding: 10px;



}



.metric .icon {



    display: block;



    width: 100%;



    margin: 0px auto;



    text-align: center;



}



.md-g {



    background: #13ad3a;



    BORDER: 1px solid #d5d5d5;



}



.md-card-header {



    margin: -45px 0px 0;



    padding: 5px;



    border-radius: 5px;



}



.box-title {



    color: #fff;



    font-weight: bold;



    font-size: 15px;



    padding: 0;



    text-align: center;



}







element.style {



}



.metric li a span.number {



    width: 40px;



}



.metric li a span.number {



    display: inline-block;



    width: 30px;



    font-size: 16px;



    color: #FFF;



    background: rgba(0, 0, 0, 0.50);



    text-align: center;



    padding: 4px 0;



    margin-right: 5px;



}



.metric li a span.number {



    display: inline-block;



    width: 40px;



    font-size: 16px;



    color: #FFF;



    background: rgba(0, 0, 0, 0.50);



    text-align: center;



    padding: 4px 0;



    margin-right: 10px;



}



.color1 .number {



    background: #16ad68 !important;



}



.bg_card_g {



    background: #fff;



    clear: both;



    margin-bottom:0px !Important;



}



.metric li a {



    margin: 0px !important;



    background: none !important;



    border: 1px solid #e5e5e5;



}



.title {



    color: #999 !important;



}



.color2 {



    background: #66b5d6;



}



/* .md-b {



    background: #35659b;



    BORDER: 1px solid #d5d5d5;



} */



.md-card-header {



    margin: -45px 0px 0;



    padding: 5px;



    border-radius: 5px;



}



.metric .icon img {



    width: 60px;



    display: inline-block;



    background: #FFF;



    border-radius: 50px;



}



.md-r {



    background: #006368;



    BORDER: 1px solid #d5d5d5;



}







.md-card-header {



    margin: -45px 0px 0;



    padding: 5px;



    border-radius: 5px;



}



.md-y {



    background: #ffca24de;



    BORDER: 1px solid #d5d5d5;



}



.md-card-header {



    margin: -45px 0px 0;



    padding: 5px;



    border-radius: 5px;



}



.bg_card_b {



    background: #fff;



    clear: both;



     margin-bottom:0px !Important;



}



.bg_card_c {



    background: #fff;



    clear: both;



     margin-bottom:0px !Important;



}



.bg_card_d {



    background: #fff;



    clear: both;



     margin-bottom:0px !Important;



}



/* .color2 .number {



    background: rgb(33 110 197) !important;



} */



.color3 .number {



    background: rgb(24 135 141) !important;



}



.color4 .number {



    background: rgb(219 177 48) !important;



}



/* .panel .panel-body{



        min-height: 500px;



} */

.panel .panel-body, .panel .panel-footer {

	padding-left: 15px !important;

	padding-right: 15px !important;

}

.panel .panel-body {

	padding-top: 7px !important;

    padding-bottom: 7px !important;

}


body, .main, .main-content {
    overflow-x: hidden !important;
}

.modal-dialog .modal-content {
    width: 100% !important;
}
div#wadmin1_length, div#wadmin1_info, div#warning2_length, div#warning2_info {
    width: 25%;
        margin-bottom: 8px;
}
div#wadmin1_info, div#warning2_info {
    margin: 0px;
    position: absolute;
    bottom: 19px;
    left: 35%;
}
div#wadmin1_paginate, div#warning2_paginate {
    position: absolute;
    bottom: 5px;
    right: 15px;
}

i.fa.fa-edit {
    color: #3db0e1 !important;
    border: 1px solid #3db0e1 !important;
    height: 27px;
    width: 27px;
    line-height: 1.4;
    border-radius: 3px;
    margin: 0px 2px;
}
footer {
    bottom: -20px;
}


</style>



<!-- MAIN -->



	



		<div class="main">



		    <section class="content-header  dashbaordheader">



     <h1>Dashboard</h1>



    </section>



			<!-- MAIN CONTENT -->



			<div class="main-content">



				<div class="container-fluid" style="background: #ecf0f5;">

                    <div class="panel" style="margin-top: 10px;background: #ecf0f5;box-shadow:none;">



					<!-- OVERVIEW -->



					<div class="panel panel-headline" style="border: 1px solid #29abe2 !important;margin: 0px 10px !important;background: white !important;">



							<div class="panel-body">



							<div class="row">

                                <div class="col-lg-3 col-md-6  mt-60px">



                                    <a href="#">



                                        <div class="metric color1">



                                            <span class="icon col-sm-12 form-inline" style="background:rgb(2 131 35) !important;border:1px solid #fff;">



                                        <div class="md-card-header md-g col-sm-4">  



                                            <img src="{{ s3_public_url('admincss/img/DoMy-Insurance-iCON-03.png')}}" alt="">



                                        </div>



                                        <div class="box-title col-sm-8">



                                            Member



                                        </div>



                                    </a>



                                    </span>



                                    <?php

                                          $comericialCount = DB::table('cust_commricial_ind')->count();

                                $bondCount = DB::table('cust_commricial_bond')->count();

                                $healthCount = DB::table('cust_commricial_health')->count();

                                $lifeCount = DB::table('cust_commricial_life')->count();

                                $annuityCount = DB::table('cust_commricial_annuity')->count();



                                $insurance_policy = $comericialCount + $bondCount + $healthCount + $lifeCount + $annuityCount;



                                            $customersnew = DB::table('customers')->where('new_member','1')->get()->count();  

                                            $customersmem = DB::table('customers')->get()->count();  

                                            $Agency = DB::table('agents')->where('usertype','Agency')->get()->count();  

                                            $Agent = DB::table('agents')->where('usertype','Agent')->get()->count(); 

                                            $policyCount = DB::table('insurance_policy')->whereNotNull('agent_id')->get()->count();

                                            $quote = DB::table('quote_admin')->get()->count();



                                            ?>

                                        

                                    <ul class="bg_card_g">

                                        @if(empty($quote))

                                            <li><a href="#"><span class="number">0</span> <span class="title">quote</span></a></li>

                                        @else

                                        <li><a href="{{url ('/broker-agent/agentquote') }}"><span class="number">{{$quote}}</span> <span class="title">quote</span></a></li>

                                        @endif



                                            @if(empty($insurance_policy))



                                            <li><a href="{{url('/broker-agent/agentpolicy/')}}"><span class="number">0</span> <span class="title">Policy</span></a></li>



                                            @else



                                            <li><a href="{{url('/broker-agent/agentpolicy/')}}"><span class="number">{{$insurance_policy }}</span> <span class="title">Policy</span></a></li>



                                            @endif



                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>



                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                        

                                    </ul>



                                    </div>



                                </div>



                                <div class="col-lg-3 col-md-6  mt-60px">



                                        <a href="#">

<!-- {{url('/broker-agent/agentdashboard')}} -->

                                        <div class="metric color2">



                                            <span class="icon col-sm-12 form-inline" style="background:#0d4e68;border:1px solid #fff;">

                                                <div class="md-card-header md-b col-sm-4">  

                                                    <img src="{{ s3_public_url('admincss/img/dash_icon2.png')}}" alt="">

                                                </div>

                                                <div class="box-title col-sm-8">

                                                    Agent / Employee / User

                                                </div>

                                            </a>

                                            </span>

                                            <?php 

                                        $newemp = DB::table('employees')->where('type','=','Employee')->count();

                                        $newemp1 = DB::table('employees')->where('type', '=', 'User')->count();

                                            ?>

                                            <ul class="bg_card_g">

                                                <li><a href="#"><span class="number">0</span> <span class="title">Candidate</span></a></li>

                                                <li><a href="#"><span class="number">0</span> <span class="title">Employee / User</span></a></li>

                                                <li><a href="#"><span class="number">0</span> <span class="title">Employee / EE</span></a></li>

                                                <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>                                            

                                                <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                                <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            </ul>

                                        </div>

                                        </div>

                                

                                <div class="col-lg-3 col-md-6  mt-60px">



                                    <a href="{{url('/broker-agent/agentdashboard')}}">   



                                        <div class="metric color3">



                                            <span class="icon col-sm-12 form-inline" style="background:#00656a;border:1px solid #fff;">

                                                <div class="md-card-header md-r col-sm-4">  

                                                    <img src="{{ s3_public_url('admincss/img/dash_icon3.png')}}" alt="">

                                                </div>

                                                <div class="box-title col-sm-8">   

                                                Insurance                                         

                                                </div>

                                    </a>

                                            </span>

                                    <ul class="bg_card_c">

                                        <?php 

                                    $pandc='Property-Casualty';

                                    $totalcountpandc=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$pandc])->get()->count();



                                    $likeandhe='Life-Health';

                                    $totalcountlandh=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$likeandhe])->get()->count();  



                                    $bond='Bond';

                                    $totalcountbond=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$bond])->get()->count();  



                                    $Annuity='Annuity';

                                    $totalcountannuity=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$Annuity])->get()->count();  





                                       $Insurance='Insurance Company Wholesaler'; 

                                    $insurancecompany=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance])->get()->count();



                                    $Insurance2='Insurance Company Broker';

                                    $insurancecompany2=DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance2])->get()->count();







                                    ?>

                                   

                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (P & C)</span></a></li>



                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (L & H)</span></a></li>



                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (Annuity)</span></a></li>

                                      

                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (Bond)</span></a></li>



                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. Wholesaler</span></a></li>

                                           

                                        <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. Broker</span></a></li>

                                           

                                    </ul>

                                    </div>

                                    </div>

								<div class="col-lg-3 col-md-6  mt-60px">



                                    <a href="{{url('/broker-agent/agentdashboard')}}">



                                        <div class="metric color4">



                                            <span class="icon col-sm-12 form-inline" style="background:#d19610;border:1px solid #fff;">



                                                <div class="md-card-header md-y col-sm-4">	



                                                    <img src="{{ s3_public_url('admincss/img/dash_icon4.png')}}" alt="">



                                                </div>



                                                <div class="box-title col-sm-8">



                                                    My Work



                                                        </div>



                                                    </a>



        								    </span>



									



										<ul class="bg_card_d">

                                        <li><a href="#"><span class="number">0</span> <span class="title">Leave Application</span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title">DMI EMPLOYEE</span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

									    <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>	

                                    </ul>



									</div>



								</div>

                                    

                                    </div>

                                        <?php

                                            $e_and_o_ins = DB::table('e_and_o_ins')->where('agent_id',Auth::user()->id)->get(); 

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

                                                }

                                                

                                        $agent = DB::table('agents')->where('id',Auth::user()->id)->get();

                                        $Insurancelicenses = DB::table('Insurancelicense')->where('agent_id', Auth::user()->id)->get();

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

                                            //$total_reminder_count = $agent->count() + count($adminInsurancelice['reminder']['Insurancelicense']);

                                            //$total_notification_count = $agent->count() + count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])  + count($adminBusinesslicense['notification']['Businesslicense']) + count($admin_licensebusinessandpro['notification']['businessandpro']) +count($adminInsurancelice['notification']['Insurancelicense']);

                                            $total_reminder_count = count($adminInsurancelice['reminder']['Insurancelicense']) + $e_and_o_inscountr;

                                            $total_notification_count = count($adminInsurancelice['notification']['Insurancelicense']) + $e_and_o_inscountn;

                                            $total_warning_count = $agent->count() +  $Insurancelicenses->count() + $e_and_o_inscount;



                                        ?>



                    <div class="row" style="margin-top: 10px;">



                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">



                            <div class="main-box">



                                <div class="box2" style="margin-bottom: 2px;">



                                    <a data-toggle="modal" data-target="#exampleModal" class="btn btn-info information-btn3" style="background-color: #00c0ef !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_reminder_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">R</span>eminder<span style="margin-left:8px;">( 30 Days )</span></h3></a>



                                </div>



                            </div>



                        </div>



                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">



                            <div class="main-box">



                                <div class="box3" style="margin-bottom: 2px;background:#fa3e3e">



                                    <a data-toggle="modal" data-target="#exampleModal1" class="btn btn-info information-btn3" style="background-color: #f39c12 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_notification_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">N</span>otification<span style="margin-left:8px;">( 10 Days )</span></h3></a>



                                </div>



                            </div>



                        </div>



                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">



                            <div class="main-box">



                                <div class="box" style="border-top: none;margin-bottom: 2px;background-color: #f39c12 !important;">



                                    <a data-toggle="modal" data-target="#exampleModal2" class="btn btn-info information-btn" style="background-color: #dd4b39 !important;padding: 0 20px; width:100%;border-radius:0px;"><h4 style="font-size: 24px;line-height: 24px;float: left;">{{$total_warning_count}}</h4><h3 style="font-size: 15px;float: right;margin: 0;line-height: 41px;"><span class="big-font" style="font-size: 24px;">W</span>arning<span style="margin-left:8px;">( 2 Days )</span></h3></a>



                                </div>



                            </div>



                        </div>



                    </div>



						</div>



					</div>



				</div>



             <div class="">

                

                        <div class="row">



                            <div class="col-md-7 mt-30px" >



                                <!-- TODO LIST -->



                                <div class="panel " style="border: 1px solid #29abe2 !important;margin-left: 10px  !important;background: white !important;">



                                    <div class="panel-heading">



                                        <h3 class="panel-title panel_new" style="color: white !important;">To-Do List</h3>



                                    </div>



                                    <div class="panel-body">



                                        <!-- <ul class="list-unstyled todo-list">



                                            <li>



                                                



                                            </li>



                                            <li>



                                            



                                            </li>



                                        </ul> -->



                                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">



                                        <div class="panel panel-default" style="padding: 0px;">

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

                                        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">

                                            <div class="panel-body" style="background: #fafafa;">

                                        Item 1

                                            </div>

                                        </div>

                                        </div>



                                        <div class="panel panel-default" style="padding: 0px;">

                                        <div class="panel-heading" role="tab" id="headingTwo">

                                            <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">

                                            2

                                            </a>

                                            </h4>

                                        </div>

                                        <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">

                                            <div class="panel-body" style="background: #fafafa;">
                                            Item 2



                                            </div>

                                        </div>

                                        </div>



                                        <div class="panel panel-default" style="padding: 0px;">

                                        <div class="panel-heading" role="tab" id="headingThree">

                                            <h4 class="panel-title">

                                            <a class="collapsed" role="button" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">

                                            3

                                            </a>

                                            </h4>

                                        </div>

                                        <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">

                                            <div class="panel-body" style="background: #fafafa;">

                                        Item 3

                                            </div>

                                        </div>

                                        </div>



                                        </div>

                                        </div>



                                </div>



                                <!-- END TODO LIST -->



                            </div>



                             <div class="col-md-5" style="padding-left: 0px;">

                                <div class="panel" style="border: 1px solid #29abe2 !important;margin-right: 10px  !important;background: white !important;">

                                    <div class="panel-heading">

                                      <h3 class="panel-title panel_new2" style="color: white !important;">Insurance Report || Today Date : <span><?php echo date('m/d/Y') . ' || ' . date('l'); ?></span> </h3>

                                    </div>

                                    <div class="panel-body">

                                        <?php

                                        

                                                $activeTabs = array_fill(1, 5, '');

                                                $tab = request('tab');



                                                $active1 = ($tab === null || $tab == 1) ? 'active' : '';

                                                $active2 = ($tab == 2) ? 'active' : '';

                                                $active3 = ($tab == 3) ? 'active' : '';

                                                $active4 = ($tab == 4) ? 'active' : '';

                                                $active5 = ($tab == 5) ? 'active' : '';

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



                                                

                                                    if ($customer->policystatus == 1) {

                                                        $productCounts[$indName]['active'] += 1;

                                                    } elseif ($customer->policystatus == 0) {

                                                        $productCounts[$indName]['inactive'] += 1;

                                                    } elseif ($customer->policystatus == 2) {

                                                        $productCounts[$indName]['expired'] += 1;

                                                    }

                                                }

                                            }



                                    

                                            $productCounts = array_values($productCounts);

                                            ?>



                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default" style="padding: 0px;">

                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">

                                                            <h4 class="panel-title">

                                                                <a role="button"

                                                                data-toggle="collapse"

                                                                data-parent="#accordion"

                                                                href="#collapse{{ $index }}"

                                                                aria-expanded="false"

                                                                aria-controls="collapse{{ $index }}"

                                                                class="collapsed"

                                                                style="cursor: pointer;">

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

                                                @endforeach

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



                                                        if ($customer->policystatus == 1) {

                                                            $productCounts[$indName]['active'] += 1;

                                                        } elseif ($customer->policystatus == 0) {

                                                            $productCounts[$indName]['inactive'] += 1;

                                                        } elseif ($customer->policystatus == 2) {

                                                            $productCounts[$indName]['expired'] += 1;

                                                        }

                                                    }

                                                }



                                                $productCounts = array_values($productCounts);

                                            ?>

                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default" style="padding: 0px;">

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

                                                @endforeach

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



                                                        if ($customer->policystatus == 1) {

                                                            $productCounts[$indName]['active'] += 1;

                                                        } elseif ($customer->policystatus == 0) {

                                                            $productCounts[$indName]['inactive'] += 1;

                                                        } elseif ($customer->policystatus == 2) {

                                                            $productCounts[$indName]['expired'] += 1;

                                                        }

                                                    }

                                                }



                                                $productCounts = array_values($productCounts);

                                            ?>

                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default"  style="padding: 0px;">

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

                                                @endforeach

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



                                                        if ($customer->policystatus == 1) {

                                                            $productCounts[$indName]['active'] += 1;

                                                        } elseif ($customer->policystatus == 0) {

                                                            $productCounts[$indName]['inactive'] += 1;

                                                        } elseif ($customer->policystatus == 2) {

                                                            $productCounts[$indName]['expired'] += 1;

                                                        }

                                                    }

                                                }



                                                $productCounts = array_values($productCounts);

                                            ?>

                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default"  style="padding: 0px;">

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

                                                @endforeach

                                            </div>

                                        </div>

                                        <div class="tab-pane {{$active5}}" role="tabpanel" id="step5">

                                            <?php

                                                $productCounts = [];



                                                $comericiallines = DB::table('cust_commricial_annuity')->get();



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



                                                        if ($customer->policystatus == 1) {

                                                            $productCounts[$indName]['active'] += 1;

                                                        } elseif ($customer->policystatus == 0) {

                                                            $productCounts[$indName]['inactive'] += 1;

                                                        } elseif ($customer->policystatus == 2) {

                                                            $productCounts[$indName]['expired'] += 1;

                                                        }

                                                    }

                                                }



                                                $productCounts = array_values($productCounts);

                                            ?>

                                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default"  style="padding: 0px;">

                                                        <div class="panel-heading" role="tab" id="heading{{ $index }}">

                                                            <h4 class="panel-title">

                                                                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseannuity{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}" class="collapsed">

                                                                    {{ $product['ind_name'] }}<span style="float: right;">{{ $product['active'] }}</span>

                                                                </a>

                                                            </h4>

                                                        </div>

                                                        <?php $color = DB::table('general_settings')->first(); ?>

                                                        <div id="collapseannuity{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}">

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

                                                @endforeach

                                            </div>

                                        </div>

                                        </div>

                                    </div>

                                </div>

                            </div>



                <!-- END OVERVIEW -->



                        



                        



                        </div>



                

            </div>

            

		<!-- END MAIN -->



		<div class="clearfix"></div>



        </div>

  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



        <div class="modal-dialog" role="document" style="width: 800px !important;">



            <div class="modal-content">



                <div class="modal-header" style="background:#00c0ef;color:white;text-align:center;">



                <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox c-w" style="float:left;">{{$total_reminder_count}}</span>Reminder ( 30 Days )</h3>



                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" style="position: absolute;right: 10px;top: 12px;"><span aria-hidden="true">×</span></button>



                        </button></h3>



                </div>



                <div class="modal-body">

                    <!-- @if(!empty($agent))

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($agent)}}</span><span class="ac_name_first">Agent Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>

                            <div id="admincollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;">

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

                                            @foreach($adminProfile['reminder']['AdminLogin'] as $admin) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td >{{$admin['admin_id']}}</td>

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

                                                    <a class="btn-action btn-view-edit" href="{{route('agentprofile','#3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

                                                </td>

                                            </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                    @endif -->



                    



                    <!-- @if(!empty($adminEmployee['reminder']['EmployeeLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="remployee">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Next Review Date</th>



                              





                                            </tr>



                                        </thead>



                                        <tbody>



                                            @foreach($adminEmployee['reminder']['EmployeeLogin'] as $adminupload1) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$adminupload1['admin_id']}}</td>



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



                    @endif -->







                    <!-- @if(!empty($adminEmployeeReview['reminder']['EmployeeReviewInfo']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table1">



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



                                                    <a class="btn-action btn-view-edit" href="{{route('agentemployee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



                                                </td>



                                            </tr>



                                            @endforeach



                                        </tbody>



                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif -->







                    <!-- @if(!empty($adminClient['reminder']['ClientLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table2">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminClient['reminder']['ClientLogin'] as $client) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$client['name']}}</td>



                                                <td>{{$client['regarding']}}</td>



                                                <td style="text-align:center;">{{ date('d-m-Y',strtotime($client['resetdate'] ))}}</td>







                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif -->





                    @if(!empty($adminAgent['reminder']['AgentLogin']))



                  <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table3">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminAgent['reminder']['AgentLogin'] as $agent) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$agent['name']}}</td>



                                                <td>{{$agent['regarding']}}</td>



                                                <td style="text-align:center">{{date('m-d-Y',strtotime($agent['resetdate']))}}</td>







                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif

                    @if(!empty($adminInsurancelice['reminder']['Insurancelicense']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">







                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu1" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminInsurancelice['reminder']['Insurancelicense'])}}</span><span class="ac_name_first">Agent/Agency Insurance License Expiration</span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>







                            <div id="agentcollapsr_insu1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Name</th>

                                                 <th>Type of license</th>



                                                <th>License</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminInsurancelice['reminder']['Insurancelicense'] as $Insurance) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$Insurance['admin_id']}}</td>



                                                <td>{{$Insurance['name']}}</td>



                                                <td>{{$Insurance['typeoflicense']}}</td>

                                                <td>{{$Insurance['license']}}</td>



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



                    @endif

                    

                    <!-- @if(!empty($adminBusinesslicense['reminder']['Businesslicense']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>

                                                <th>Type</th>

                                                <th>Name</th>

                                                <th>License</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminBusinesslicense['reminder']['Businesslicense'] as $Insurance) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$Insurance['admin_id']}}</td>

                                                 <td>{{$Insurance['usertype']}}</td>



                                                <td>

                                                    @if($Insurance['usertype']=='Agency')

                                                    {{$Insurance['company_name']}}

                                                    @else

                                                         {{$Insurance['fname']}}  {{$Insurance['lname']}}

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



                    @endif -->



                    @if(!empty($admin_licensebusinessandpro['reminder']['businessandpro']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">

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



                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">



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



                <?php 

                $e_and_o_insr = DB::table('e_and_o_ins')->where('agent_id',Auth::user()->id)->get(); 

                $e_and_o_inscountr = 0; 

                foreach($e_and_o_insr as $ins){

                    $today = new \DateTime(date('m/d/Y'));

                    $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);



                    $isPast = $expiryDateTime < $today;

                    $diffDays = $today->diff($expiryDateTime)->days;

                    



                    if (!$isPast && $diffDays > 10 && $diffDays <= 30) {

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

                                                <a class="" href="https://domyinsurance.com/live/broker-agent/agentprofile?tab=16" title="Agent -- E & O Ins.">

                                                    <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>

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



                </div>       



                <div class="modal-footer">







                </div>



            </div>



        </div>



    </div>



</div>







<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document" style="width: 800px !important;">



        <div class="modal-content">



            <div class="modal-header" style="background:#f39c12;color:white;text-align:center;">



                <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;">{{$total_notification_count}}</span>Notification ( 10 Days )

                

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" style="margin-top: 7px;">



                        <span aria-hidden="true">×</span>



                    </button></h3>



            </div>



            <div class="modal-body">



                    @if(!empty($adminProfile['notification']['AdminLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_2" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminProfile['notification']['AdminLogin'])}}</span><span class="ac_name_first">Agent Login Password </span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>







                            <div id="admincollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">







                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="noti2">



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



                                            @foreach($adminProfile['notification']['AdminLogin'] as $admin) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$admin['admin_id']}}</td>



                                                <td>{{$admin['name']}}</td>



                                                <td>{{$admin['regarding']}}</td>



                                                <td style="text-align:center;">{{$admin['resetdate']}}</td>



                                                <td style="text-align:center;">



                                                    <a class="btn-action btn-view-edit" href="{{route('agentprofile','tab=3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



                                                </td>



                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif



                   @if(!empty($adminInsurancelice['notification']['Insurancelicense']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">







                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu2" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminInsurancelice['notification']['Insurancelicense'])}}</span><span class="ac_name_first">Agent/Agency Insurance License Expiration</span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>







                            <div id="agentcollapsr_insu2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="notification1">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Name</th>



                                                <th>Type of license</th>



                                                <th>License</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminInsurancelice['notification']['Insurancelicense'] as $Insurance) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$Insurance['admin_id']}}</td>



                                                <td>{{$Insurance['name']}}</td>



                                                <td>{{$Insurance['typeoflicense']}}</td>

                                                <td>{{$Insurance['license']}}</td>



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



                    @endif

                    <!-- @if(!empty($adminBusinesslicense['notification']['Businesslicense']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered">



                                        <thead>



                                            <tr>

                                                <th>#</th>



                                                <th>ID</th>



                                               <th>Type</th>

                                                <th>Name</th>

                                                <th>License</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminBusinesslicense['notification']['Businesslicense'] as $Insurance) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$Insurance['admin_id']}}</td>



                                                 <td>{{$Insurance['usertype']}}</td>



                                                <td>

                                                    @if($Insurance['usertype']=='Agency')

                                                    {{$Insurance['company_name']}}

                                                    @else

                                                         {{$Insurance['fname']}}  {{$Insurance['lname']}}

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



                    @endif -->



                    @if(!empty($admin_licensebusinessandpro['notification']['businessandpro']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">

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



                    <!-- @if(!empty($adminEmployee['notification']['EmployeeLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                                



                                            </tr>



                                        </thead>



                                        <tbody>



                                            @foreach($adminEmployee['notification']['EmployeeLogin'] as $adminupload1) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$adminupload1['admin_id']}}</td>



                                                <td>{{$adminupload1['name']}}</td>



                                                <td>{{$adminupload1['regarding']}}</td>



                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate']))}}</td>







                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif -->







                    <!-- @if(!empty($adminEmployeeReview['notification']['EmployeeReviewInfo']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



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



                                                    <a class="btn-action btn-view-edit" href="{{route('agentemployee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



                                                </td>



                                            </tr>



                                            @endforeach



                                        </tbody>



                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif -->







                    <!-- @if(!empty($adminClient['notification']['ClientLogin']))



                   <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table5">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminClient['notification']['ClientLogin'] as $client) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$client['name']}}</td>



                                                <td>{{$client['regarding']}}</td>



                                                <td>{{ date('m-d-Y',strtotime($client['resetdate']))}}</td>







                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif -->



                    



                    @if(!empty($adminAgent['notification']['AgentLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">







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







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table6">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminAgent['notification']['AgentLogin'] as $agent) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$agent['name']}}</td>



                                                <td>{{$agent['regarding']}}</td>



                                                <td style="text-align:center">{{date('m-d-Y',strtotime($agent['resetdate']))}}</td>









                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                    @endif



                



                    @if(!empty($adminInsurance['notification']['InsuranceLogin']))



                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">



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



                    <?php 

                    $e_and_o_insn = DB::table('e_and_o_ins')->where('agent_id',Auth::user()->id)->get(); 

                    $e_and_o_inscountn = 0; 

                    foreach($e_and_o_insn as $ins){

                        $today = new \DateTime(date('m/d/Y'));

                        $expiryDateTime = \DateTime::createFromFormat('m/d/Y', $ins->policy_end_date);



                        $isPast = $expiryDateTime < $today;

                        $diffDays = $today->diff($expiryDateTime)->days;



                        if (!$isPast && $diffDays > 2 && $diffDays <= 10) {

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

                                                    <a class="" href="https://domyinsurance.com/live/broker-agent/agentprofile?tab=16" title="Agent -- E & O Ins.">

                                                        <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>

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



                </div>       



            <div class="modal-footer">



            </div>



        </div>



    </div>



</div>



<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document" style="width: 800px !important;">



        <div class="modal-content">



            <div class="modal-header" style="background:#dd4b39  !important;color:white;text-align:center;">



                <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color:white !important;">{{$total_warning_count}}</span>Warning ( 2 Days ) <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" style="margin-top: 7px;">



                        <span aria-hidden="true">×</span>



                    </button></h3>



            </div>



            <div class="modal-body">

                @if(!empty($agent))

                    <div class="panel-group" id="accordion" role="tablist">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminProfile['warning']['AdminLogin'])}}</span><span class="ac_name_first">Agent Login Password </span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>



                            <div style="clear:both;"></div>

                            <div id="admincollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;position: relative ;" >

                                <div class="panel-body accordion-body" style="padding-top:15px;">

                                    <table class="table table-striped table-bordered" id="wadmin1">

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

                                            @foreach($agent as $admin)

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{ $admin->agent_id ?? '' }}</td>

                                                <td>{{ $admin->company_name ?? ''}}</td>

                                                <td>{{ $admin->usertype ?? ''}} Login password Reset</td>

                                                <td style="text-align:center;">

                                                {{ date('m/d/Y',strtotime($admin->resetdate ?? ''))}}</td>

                                                <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('agentprofile.index','tab=3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

                                                </td>

                                            </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                @endif



                @if(!empty($Insurancelicenses))

                <div class="panel-group" id="accordion" role="tablist">

                    <div class="panel panel-default padd-b">

                        <div class="panel-heading" role="tab" id="headingtwo">

                            <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu3" aria-expanded="false" style="display:inline-flex;width:100%">

                                <span class="count_acc">{{count($Insurancelicenses)}}</span><span class="ac_name_first">Agent/Agency Insurance License Expiration</span>

                                    <i class="more-less glyphicon glyphicon-plus"></i>

                                    <i class="more-less glyphicon glyphicon-minus"></i>

                                </a>

                            </h4>

                        </div>

                        <div style="clear:both;"></div>

                        <div id="agentcollapsr_insu3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px; position: relative;">

                            <div class="panel-body accordion-body"  >

                            <div class="table-responsive">

                                <table class="table table-striped table-bordered" id="warning2">

                                    <thead>

                                        <tr>

                                        <th>#</th>

                                            <th>ID</th>

                                            <th>Name</th>

                                            <th>Type of license</th>

                                            <th>License</th>

                                            <th>Regarding</th>

                                            <th>Expire Date</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($Insurancelicenses as $Insurance) 

                                    <?php $agent = DB::table('agents')->where('id',$Insurance->agent_id)->first(); ?>

                                    <tr>

                                        <td style="text-align:center;">{{$loop->index+1}} </td>

                                        <td>{{ $agent->company_name }}</td>

                                        <td>{{ $Insurance->profession }}</td>

                                        <td>{{ $Insurance->typeoflicense }}</td>

                                        <td>{{ $Insurance->license }}</td>

                                        <td>Insurance License / {{ $Insurance->state }}</td>

                                        <td style="text-align:center"> {{ date('m/d/Y',strtotime($Insurance->duedate ))}}</td>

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





                    <?php 

                $e_and_o_ins = DB::table('e_and_o_ins')->where('agent_id',Auth::user()->id)->get(); 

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

                                                    <a class="" href="https://domyinsurance.com/live/broker-agent/agentprofile?tab=16" title="Agent -- E & O Ins.">

                                                        <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 20px; margin-left: 12px; height: 20px; object-fit:contain;"><span class="redirectText"></span>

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

                    

                    <!-- @if(!empty($adminBusinesslicense['warning']['Businesslicense'])) -->



                    <!-- <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin3" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminBusinesslicense['warning']['Businesslicense'])}}</span><span class="ac_name_first">Business License Expiration</span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="wadmin6">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Type</th>

                                                <th>Name</th>

                                                <th>License</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>

   



                                            @foreach($adminBusinesslicense['warning']['Businesslicense'] as $Insurance) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$Insurance['admin_id']}}</td>



                                                <td>{{$Insurance['usertype']}}</td>



                                                <td>

                                                    @if($Insurance['usertype']=='Agency')

                                                    {{$Insurance['company_name']}}

                                                    @else

                                                         {{$Insurance['fname']}}  {{$Insurance['lname']}}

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



                    </div> -->



                   <!--  @endif -->



                   @if(!empty($admin_licensebusinessandpro['notification']['businessandpro']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">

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



                <!-- @if(!empty($adminEmployee['warning']['EmployeeLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="wadmin3">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>ID</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                               





                                            </tr>



                                        </thead>



                                        <tbody>



                                            @foreach($adminEmployee['warning']['EmployeeLogin'] as $adminupload1) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$adminupload1['admin_id']}}</td>



                                                <td>{{$adminupload1['name']}}</td>



                                                <td>{{$adminupload1['regarding']}}</td>



                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['resetdate'])) ?: '-'}}</td>









                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                @endif -->





                <!-- @if(!empty($adminEmployeeReview['warning']['EmployeeReviewInfo']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="wadmin4">



                                        <thead>



                                            <tr>



                                                <th style="text-align:center;">#</th>



                                                <th>Name</th>



                                                <th style="text-align:center;">Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>



                                            @foreach($adminEmployeeReview['warning']['EmployeeReviewInfo'] as $adminupload1) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$adminupload1['name']}}</td>



                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>



                                                <td style="text-align:center">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>



                                            </tr>



                                            @endforeach



                                        </tbody>



                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                @endif -->

                



                <!-- @if(!empty($adminClient['warning']['ClientLogin']))



                   <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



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



                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="wadmin5">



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



                                                <td>{{date('m/d/Y',strtotime($client['resetdate']))}}</td>



                                            </tr>



                                            @endforeach



                                        </tbody>



                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                @endif -->



                



                @if(!empty($adminAgent['warning']['AgentLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">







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







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table9">



                                        <thead>



                                            <tr>



                                                <th>#</th>



                                                <th>Name</th>



                                                <th>Regarding</th>



                                                <th>Expire Date</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($adminAgent['warning']['AgentLogin'] as $agent) 



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td>{{$agent['name']}}</td>



                                                <td>{{$agent['regarding']}}</td>



                                                <td style="text-align:center">{{date('m-d-Y',strtotime($agent['resetdate'])) ?: '-'}}</td>







                                            </tr>



                                            @endforeach







                                        </tbody>







                                    </table>



                                </div>



                            </div>



                        </div>



                    </div>



                @endif



                



                @if(!empty($adminInsurance['warning']['InsuranceLogin']))



                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">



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



            <div class="modal-footer">







            </div>



        </div>



    </div>



</div>







        <!-- Modal Convesation Start-->



<div id="myModalcustomershseet" class="modal fade" role="dialog">



  <div class="modal-dialog" style="width:900px;">



    <form method="post" action="{{route('addcoversationsheetsbrokeragent')}}" class="form-horizontal" enctype="multipart/form-data">



                  {{csrf_field()}}



    



    <!-- Modal content-->



    <div class="modal-content"  style="width:900px;">



      <div class="modal-header">



        <button type="button" class="close" data-dismiss="modal" >&times;</button>



        <h4 class="modal-title">Conversation Sheet</h4>



      </div>



      <div class="modal-body"  style="width:900px;">



          <div style="max-width:700px; margin:0px auto;">



       <div class="row mt-3" style="margin-top:20px;">



           <div class="col-md-4">



               <div class="form-group">



               <div class="row">



                   <label class="control-label col-md-5 text-right" style="padding-right:28px!important;"><strong>Date:</strong></label>



                   <div class="col-md-5" style="padding-left:2px!important; padding-right:0px!important">



                    <!--<input type="text" class="form-control effective_date2"/>-->



                    <input type="text" name="date" id="date" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>



                   </div>



               </div>



               </div>



           </div>



            <div class="col-md-3">



                <div class="form-group">



                <div class="row">



               <label class="control-label col-md-3 text-right" style="padding-left: 0px; padding-right: 25px!important;" ><strong>Day:</strong></label>



               <div class="col-md-7" style="padding-right: 0px!important; padding-left: 0px;">



               <input type="text" name="day" id="day" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>



               </div>



               </div>



               </div>



           </div>



            <div class="col-md-4">



                <div class="form-group">



                <div class="row">



                   <label class="control-label col-md-3"><strong>Time:</strong></label>



                   <div class="col-md-8" style="width: 174px;">



                        <input type="text" name="time" id="time" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>



                   </div>



               </div>



               </div>



           </div>



       </div>



       <div class="row">



       <!--<div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5">



            <div class="row">



            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Select:</strong></label>



                <div class="col-md-8">



                    <div class="">



                    <select class="form-control fsc-input" name="type_user" id="type_user" required>



                        <option>Select</option>



                     



                        <option>EE-User</option>



                    </select>



                    </div>



                    @if($errors->has('type_user'))



                        <span class="help-block">



                        <strong>{{ $errors->first('type_user') }}</strong>



                        </span>



                    @endif



                </div>



              



            </div>



       </div>-->



       



         <div class="form-group{{ $errors->has('conrelatedname') ? ' has-error' : '' }} col-md-7">



           <div class="row">



                <label class="control-label col-md-4" style=" text-align:right; width:122px;"><strong>Related to:</strong></label>



                   <div class="col-md-4">

                       <div class="">

                        <select class="form-control" name="conrelatedname" id="conrelatedname" required>

                              <option>Select</option>

                              @foreach($relatedNames as $relatedName)

                              <option value="{{$relatedName->relatednames}}">{{$relatedName->relatednames}}</option>

                              @endforeach

                        </select>

                        </div>

                        @if($errors->has('conrelatedname'))



                            <span class="help-block">



                            <strong>{{ $errors->first('conrelatedname') }}</strong>



                            </span>



                        @endif



                   </div>



                   <div class="col-md-4" style="padding-left:6px; margin-top:3px;display:flex;">



                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModal" class="redius"><i class="fa fa-plus"></i></a>



                       <a href="#" class="btn btn-primary modalConveration" data-toggle="modal" data-target="#basicExampleModal3" class="redius"><i class="fa fa-minus"></i></a> 



                   </div>



           </div>



       </div>



       </div>



       



       <!--<div class="form-group" id="clientid" style="display:none;">-->



       <!--     <div class="row">-->



       <!--     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Client :</strong></label>-->



       <!--         <div class="col-md-5">-->



       <!--             <select class="form-control" name="clientid">-->



       <!--                 <option>Select</option>-->



                        



       <!--             </select>-->



       <!--         </div>-->



               



       <!--     </div>-->



       <!--</div>-->



       



       <div class="form-group" id="employeeuserid" style="display:none;">



            <div class="row">



            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Employee/User:</strong></label>



                <div class="col-md-5">



                    <select class="form-control" name="employeeuserid" >



                        <option>Select</option>



                        



                            <option value="">Fname</option>



                      

                    </select>



                </div>



               



            </div>



       </div>



       



        <!--<div class="form-group" id="vendorid" style="display:none;">-->



       <!--     <div class="row">-->



       <!--     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Vendor:</strong></label>-->



       <!--         <div class="col-md-5">-->



       <!--             <select class="form-control" name="vendorid">-->



       <!--                 <option>Select</option>-->



                        



       <!--             </select>-->



       <!--         </div>-->



               



       <!--     </div>-->



       <!--</div>-->



       



        <!-- <div class="form-group" id="otherid" style="display:none;">-->



       <!--    <div class="row">-->



       <!--         <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Other :</strong></label>-->



       <!--            <div class="col-md-5">-->



       <!--                 <input type="text" class="form-control" name="otherid">-->



       <!--            </div>-->



                   



       <!--    </div>-->



       <!--</div>-->



       



        <div class="form-group">



            <div class="row">



                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Conversation:</strong></label>



                <div class="col-md-9">



                    <textarea rows="3" cols="12" class="form-control" name="condescription"> </textarea>



               </div>



            </div>



       </div>



       



        <div class="form-group">



           <div class="row">



                <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>



                   <div class="col-md-9">



                  <textarea rows="3" cols="12" class="form-control" name="connotes"> </textarea>



                   </div>



           </div>



       </div>



       



        <div class="form-group">



            <div class="row">



            <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>



                <div class="col-md-2">



                    <input class="btn_new_save btn-primary1" id="recInsert" type="submit" name="submit" value="Save">



			    </div>



				<div class="col-md-2">



					<a class="btn_new_cancel" data-dismiss="modal">Cancel</a>



               </div>



            </div>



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



<!-- Modal Convesation End-->







<!--Modal Notes Start-->



<div id="myModalnotes" class="modal fade" role="dialog">



  <div class="modal-dialog" style="width:850px;">



    <form method="post" action="{{route('agentaddnotesrelateds')}}" class="form-horizontal" enctype="multipart/form-data">



                  {{csrf_field()}}



                  



    



    <!-- Modal content-->



    <div class="modal-content">



      <div class="modal-header">



        <button type="button" class="close" data-dismiss="modal">&times;</button>



        <h4 class="modal-title"> Note</h4>



      </div>



      <div class="">



          <div style="max-width:750px; margin:0px auto;">



       <div class="row mt-3" style="margin-top:20px;">



           <div class="col-md-4">



               <div class="form-group">



               <div class="row">



                   <label class="control-label col-md-5 text-right"  style="padding-right:28px!important;" ><strong>Date:</strong></label>



                   <div class="col-md-6" style="padding-left:12px!important; padding-right:0px!important;">



                    <!--<input type="text" class="form-control effective_date2"/>-->



                    <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m-d-Y')}}" placeholder="Date" readonly>



                   </div>



               </div>



               </div>



           </div>



            <div class="col-md-4">



                <div class="form-group">



                <div class="row">



               <label class="control-label col-md-4 text-right" style="padding-right:15px;"><strong>Day:</strong></label>



               <div class="col-md-6" style=" padding-right:0px!important; padding-left:0px!important;">



               <input type="text" name="noteday" id="day2" class="form-control" placeholder="Day" value="{{date('l')}}" readonly>



               </div>



               </div>



               </div>



           </div>



            <div class="col-md-4">



                <div class="form-group">



                <div class="row">



                   <label class="control-label col-md-3"><strong>Time:</strong></label>



                   <div class="col-md-5" style="padding-right:0px!important;">



                        <input type="text" name="notetime" id="time2" class="form-control" value="{{date("g:i a")}}" placeholder="Time" readonly>



                   </div>



               </div>



               </div>



           </div>



       </div>



            



    <div class="row">   



       <!--<div class="form-group col-md-5">



            <div class="row">



            <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Select:</strong></label>



                <div class="col-md-8" style="width: 193px; padding-right: 0px;">



                    <div class="">



                    <select class="form-control fsc-input" name="notetype_user" id="notetype_user" required>



                        <option>Select</option>



                        <option>EE-User</option>



                    </select>



                    </div>



                </div>



              



            </div>



       </div>-->



       <div class="form-group{{ $errors->has('notesrelated') ? ' has-error' : '' }}  col-md-7">



           <div class="row">



                <label class="control-label col-md-4 text-right"><strong>Related to :</strong></label>



                   <div class="col-md-4">



                       <div class="">



                        <select class="form-control" name="noterelated" id="notesrelatedname" required>



                              <option>Select</option>

                              @foreach($notesRelated as $notesRelateds)

                              <option value="{{$notesRelateds->notesrelated}}">{{$notesRelateds->notesrelated}}</option>

                              @endforeach



                        </select>



                        </div>



                        @if($errors->has('notesrelated'))



                            <span class="help-block">



                            <strong>{{ $errors->first('notesrelated') }}</strong>



                            </span>



                        @endif



                   </div>



                   <div class="col-md-4" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right;">



                       <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#basicExampleModalNotes" class="redius"><i class="fa fa-plus"></i></a> 



                       <a href="#" class="btn btn-primary modalsubjects" data-toggle="modal" data-target="#basicExampleModal4" class="redius"><i class="fa fa-minus"></i></a>



                   </div>



           </div>



       </div>



       



       </div>



       



       



       <!-- <div class="form-group" id="noteclientid" style="display:none;">-->



       <!--     <div class="row">-->



       <!--     <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Client :</strong></label>-->



       <!--         <div class="col-md-5">-->



       <!--             <select class="form-control" name="noteclientid">-->



       <!--                 <option>Select</option>-->



                        



       <!--             </select>-->



       <!--         </div>-->



               



       <!--     </div>-->



       <!--</div>-->



       



       <div class="form-group" id="noteemployeeuserid" style="display:none;">



            <div class="row">



            <label class="control-label col-md-3 text-right" style="width:100px;"><strong>Employee/User:</strong></label>



                <div class="col-md-5">



                    <select class="form-control" name="noteemployeeuserid" >



                        <option>Select</option>





                            <option value="">Fname</option>



                   



                    </select>



                </div>



               



            </div>



       </div>



       



       <!--<div class="form-group" id="notevendorid" style="display:none;">-->



       <!--     <div class="row">-->



            



       <!--     <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Vendor :</strong></label>-->



       <!--         <div class="col-md-5">-->



       <!--             <select class="form-control" name="notevendorid">-->



       <!--                 <option>Select</option>-->



                        



       <!--             </select>-->



       <!--         </div>-->



               



       <!--     </div>-->



       <!--</div>-->



       



       <!--<div class="form-group" id="noteotherid" style="display:none;">-->



       <!--    <div class="row">-->



                



       <!--         <label class="control-label col-md-3 text-right" style="width:110px;"><strong>Other :</strong></label>-->



       <!--            <div class="col-md-5">-->



       <!--                 <input type="text" class="form-control" name="noteotherid">-->



       <!--            </div>-->



                   



       <!--    </div>-->



       <!--</div>-->



       



       







       



        <div class="form-group">



            <div class="row">



                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important; white-space:nowrap"><strong>Types of Note:</strong></label>



                <div class="col-md-5">



                    <select class="form-control" name="notesrelatedcat" id="notesrelatedcat" required>



                        <option>Permenant Note</option>



                        <option>Temporary  Note</option>



                    </select>



               </div>



            </div>



       </div>



       



        <div class="form-group">



           <div class="row">



                <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>Note:</strong></label>



                   <div class="col-md-9" style="padding-right:10px;">



                  <textarea rows="3" cols="12" class="form-control" name="notes"> </textarea>



                   </div>



           </div>



       </div>



       



        <div class="form-group">



            <div class="row">



            <label class="control-label col-md-3" style="width:110px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>



                <div class="col-md-2">



                    <input class="btn_new_save btn-primary1" id="recInsert2" type="submit" name="submit" value="Save">



			    </div>



				<div class="col-md-2">



					<a class="btn_new_cancel" data-dismiss="modal">Cancel</a>



               </div>



            </div>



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



<!--Modal Notes End-->



    



 <!--Add plus Notes Value Model Start-->



    <div class="modal fade" id="basicExampleModalNotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



   <div class="modal-dialog" role="document">



      <div class="modal-content">



         <div class="modal-header">



              <button type="button" class="close" data-dismiss="modal" aria-label="Close">



            <span aria-hidden="true">&times;</span>



            </button>



            <h4 class="modal-title" id="exampleModalLabel">Related to Notes</h4>



           



         </div>



         <form action="" method="post" id="ajax2">



            {{csrf_field()}}



            <div class="modal-body">



               <input type="text" id="newnotesrelated" name="newopt2"  class="form-control" placeholder="Related Name"/>



            </div>



            <div class="modal-footer">



               <button type="button" id="notesrelated" class="btn btn-primary">Save</button>



               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



            </div>



         </form>



      </div>



   </div>



</div>



 <!--Add plus value Model End-->











 <!--Add plus Conversation Value Model Start-->



    <div class="modal fade" id="basicExampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



   <div class="modal-dialog" role="document">



      <div class="modal-content">



         <div class="modal-header">



              <button type="button" class="close" data-dismiss="modal" aria-label="Close">



            <span aria-hidden="true">&times;</span>



            </button>



            <h4 class="modal-title" id="exampleModalLabel">Related to Coversation</h4>



           



         </div>



         <form action="" method="post" id="ajax1">



            {{csrf_field()}}



            <div class="modal-body">



               <input type="text" id="newrelatednames" name="newopt"  class="form-control" placeholder="Related Name"/>



            </div>



            <div class="modal-footer">



               <button type="button" id="addrelatedname" class="btn btn-primary">Save</button>



               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>



            </div>



         </form>



      </div>



   </div>



</div>



 <!--Add plus value Model End-->



 



 



 <!--Minus Convesation value Model Start-->



 <div class="modal fade" id="basicExampleModal3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



  <div class="modal-dialog" role="document">



    <div class="modal-content">



      <div class="modal-header" style="background:#038ee0;">



        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Convesation<button type="button" class="close" data-dismiss="modal" aria-label="Close">



          <span aria-hidden="true">&times;</span>



        </button></h4>



        



      </div>



      <div class="modal-body" style="background:#ffff99;padding:0px !important;">



         



      </div>



      <div class="modal-footer" style="text-align:center;">



        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>



      </div>



    </div>



  </div>



</div>



<!--MinusConvesation value Model End-->







<!--Minus Notes value Model Start-->



 <div class="modal fade" id="basicExampleModal4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



  <div class="modal-dialog" role="document">



    <div class="modal-content">



      <div class="modal-header" style="background:#038ee0;">



        <h4 class="modal-title" id="exampleModalLabel" style="text-align:center;color:#fff;">Related to Notes<button type="button" class="close" data-dismiss="modal" aria-label="Close">



          <span aria-hidden="true">&times;</span>



        </button></h4>



        



      </div>



      <div class="modal-body" style="background:#ffff99;padding:0px !important;">



          <div class="curency curency_ref" id="div">



        



          </div>



      </div>



      <div class="modal-footer" style="text-align:center;">



        <button type="button" style="margin-top:10px;border:1px solid;" class="btn btn-secondary" data-dismiss="modal">Close</button>



      </div>



    </div>



  </div>



</div>



<!--Minus Notes value Model End-->



    



    



<!-- Task Modal Start-->



 <div id="mytask1" class="modal fade" role="dialog">



  <div class="modal-dialog" style="width:850px;">



    <form method="post" action="" class="form-horizontal" enctype="multipart/form-data">



                 



    <!-- Modal content-->



    <div class="modal-content">



      <div class="modal-header">



        <button type="button" class="close" data-dismiss="modal">&times;</button>



        <h4 class="modal-title"> Task</h4>



      </div>



      <div class="modal-body" style="width:100%;">



            <div >



               <div class="table-responsive">



						<table class="table table-hover table-bordered" id="sampleTable2" >



							<thead>



								<tr>



									<th style="width:15%">Task Date</th>



									<th style="width:20%">Assign To</th>



									<th style="width:20%">Subject</th>



								    <th style="width:25%">Task Status</th>



                                    <th style="width:20%" class="noExport">Action</th>



								</tr>



							</thead>



							<tbody>



							  



			



							



								<tr>



								    



									<td style="width:10%"></td>



									



							



									<td style="width:15%"></td>



								



									<td style="width:15%"></td>



								    <td></td>



                                    <td><a class="btn-action btn-view-edit" ><i class="fa fa-edit"></i></a></td>



								</tr>



								



							</tbody>



						</table>



            </div>



        </div>



       



      </div>



      <div class="modal-footer">



          <div class="col-md-5 pull-right" style="padding-left:6px; margin-top:3px; padding-right:0px; text-align:right;">



                       <a href="{{url('employee/tasks/create')}}" class="btn btn-primary"  class="redius">New Task</a>&nbsp;&nbsp;&nbsp; 



                       <a href="{{url('employee/tasks')}}" class="btn btn-primary"  class="redius">Task List</a>



                   </div>



      </div>



    </div>







    </form>



  </div>



</div>



<!-- Task Modal End-->    



<script type="text/javascript">

    $(document).ready(function() {

    var table = $('#remployee').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



        var table = $('#wadmin1').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#noti2').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#notification1').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#wadmin2').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#wadmin3').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#wadmin4').DataTable( {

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

                "order": [

                    [0, 'asc']

                ]

            });



        var table = $('#wadmin5').DataTable( {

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

                "order": [

                    [0, 'asc']

                ]

            });



            var table = $('#wadmin6').DataTable( {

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

                "order": [

                    [0, 'asc']

                ]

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

<script type="text/javascript">

         $(document).ready(function() {

            var table = $('#table8').DataTable({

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

    var table = $('#table9').DataTable( {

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



<script>



     $(document).on('click', '.deleterelated', function()



        {



            var id = $(this).attr('id');//alert();



            if(confirm("Are you sure you want to Delete this data?"))



            {



                $.ajax({



                    url:"{{route('removerelated.removerelated1')}}",



                    mehtod:"get",



                    data:{id:id},



                    success:function(data)



                    {



                        location.reload(true);



                    }



                })



            }



            else



            {



                return false;



            }



        }); 



        



        $(document).on('click', '.deletenotes', function()



        {



            var id = $(this).attr('id');//alert();



            if(confirm("Are you sure you want to Delete this data?"))



            {



                $.ajax({



                    url:"{{route('removenote.removenotes1')}}",



                    mehtod:"get",



                    data:{id:id},



                    success:function(data)



                    {



                        location.reload(true);



                    }



                })



            }



            else



            {



                return false;



            }



        }); 







    $(document).ready(function()



    {



        $('#notetype_user').on('change', function()



        {   



             //otherid,clientid,employeeuserid,vendorid



             //Client,EE-User,Vendor,Other



             var thisss=$('#notetype_user').val();



             if(thisss =='Client')



             {



                 $('#noteclientid').show();



                 $('#noteemployeeuserid').hide();



                 $('#notevendorid').hide();



                 $('#noteotherid').hide();



             }



             else if(thisss =='EE-User')



             {



                 $('#noteclientid').hide();



                 $('#noteemployeeuserid').show();



                 $('#notevendorid').hide();



                 $('#noteotherid').hide();



             }



             else if(thisss =='Vendor')



             {



                 $('#noteclientid').hide();



                 $('#noteemployeeuserid').hide();



                 $('#notevendorid').show();



                 $('#noteotherid').hide();



             }



             else if(thisss =='Other')



             {



                 $('#noteclientid').hide();



                 $('#noteemployeeuserid').hide();



                 $('#notevendorid').hide();



                 $('#noteotherid').show();



             }



        });



        $('#type_user').on('change', function()



        {   



             var thisss=$('#type_user').val();



             if(thisss =='Client')



             {



                 $('#clientid').show();



                 $('#employeeuserid').hide();



                 $('#vendorid').hide();



                 $('#otherid').hide();



             }



             else if(thisss =='EE-User')



             {



                 $('#clientid').hide();



                 $('#employeeuserid').show();



                 $('#vendorid').hide();



                 $('#otherid').hide();



             }



             else if(thisss =='Vendor')



             {



                 $('#clientid').hide();



                 $('#employeeuserid').hide();



                 $('#vendorid').show();



                 $('#otherid').hide();



             }



             else if(thisss =='Other')



             {



                 $('#clientid').hide();



                 $('#employeeuserid').hide();



                 $('#vendorid').hide();



                 $('#otherid').show();



             }



        });



    });



</script>



<script>



        $.ajaxSetup({



           headers: {



               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')

           }



        });



        $(function()



        {

           

                $('#notesrelated').click(function () { //alert();



             var newopt2 = $('#newnotesrelated').val();

            

             if (newopt2 == '') {



                 alert('Please enter somethings!');



                 return;

             }



             $('#vendor_product option').each(function (index) {



                 if ($(this).val() == newopt2) {



                     alert('Duplicate option, Please enter new!');



                 }



             })



             $.ajax({



               type: "post",



               url: "{!!route('notesrelated.notesrelateds')!!}",



               dataType: "json",



               data: $('#ajax2').serialize(),



               success: function(data){



                  alert('Successfully Added');



                  $('#vendor_product').append('<option value=' + newopt2 + '>' + newopt2 + '</option>');



                  $("#div").load(" #div > *");



                  $("#newnotesrelated").val('');



                  location.reload();



               },



               error: function(data){



                  alert("Error")



               }



               });



              $('#basicExampleModalposition').modal('hide');

         });    



        });



  $(document).ready(function()



    {

        $(function () {







            $(document).on('click', '#addrelatedname', function()



        {



             var newopt = $('#newrelatednames').val();



             



             if (newopt == '') {



                 alert('Please enter somethings!');



                 return;



             }



   

             $('#vendor_product option').each(function (index) {



                 if ($(this).val() == newopt) {



                     alert('Duplicate option, Please enter new!');



                 }



             })



             $.ajax({



               type: "post",



               url: "{!!route('relatednames')!!}",



               dataType: "json",



               data: $('#ajax1').serialize(),



               success: function(data){



                  alert('Successfully Added');



                  $('#vendor_product').append('<option value=' + newopt + '>' + newopt + '</option>');



                  $("#div").load(" #div > *");



                  $("#newrelatednames").val('');



               },



               error: function(data){



                  alert("Error")



               }



               });



            



              $('#basicExampleModalposition').modal('hide');



         });



     });

});

</script>







	<script>



		$(document).ready(function(){



			$(".collapse").on('show.bs.collapse', function(e){



				$(".collapse").collapse("hide");



			});



		});



	</script>

    <style type="text/css">

      .modal-header {



        border-bottom-color: #caa335;



        /* background: #ffe97d; */



        color: #000;



        border-bottom: 2px solid #062492!important;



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



        padding-bottom: 5px;



    }



    .countbox {



        background: none!important;



        border: 2px solid #ffffff!important;



        float: left!important;



        font-weight: bold;



        font-size: 18px;



        padding: 3px 11px;



    }



    #exampleModal .panel.panel-default .panel-heading h4 {



        font-size: 16px!important;



        padding: 0;



        border: 2px solid #269ef3!important;



        background: #ffffff;



        color: #005ed2;



    }



    #exampleModal .count_acc {



        background: #005ed2;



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



        color: #005ed2;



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

    #accordion .accordion-body {

    padding: 25px 0;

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



    /* .md-b{



        background: #35659b;



        BORDER: 1px solid #d5d5d5;



    } */



    .bg_card_b{



        background: #fff;



        clear:both;



    }



    .md-r{



        background: #006368;



        BORDER: 1px solid #d5d5d5;



    }



    .bg_card_r{



        background: #fff;



        clear:both;



    }



    .md-y{



        background: #ffca24de;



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



        font-size:20px !important;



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



    /* .color2 .number{



        background:rgb(33 110 197) !important;



    } */



    .color3 .number{



        background:rgb(24 135 141) !important;



    }



    .color4 .number{



        background:rgb(219 177 48) !important;



    }

    </style>

		

		

@endsection()		