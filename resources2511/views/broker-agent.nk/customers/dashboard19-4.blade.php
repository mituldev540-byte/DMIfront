@extends('customers.layouts.app')

@section('main-content')

<style>

.panel .panel-body {

    padding-top: 7px !important;

    padding-bottom: 7px !important;

}

    .gif{width: 70px;position: absolute;top: -14px;}

    .main{padding-top:68px!important;}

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

.md-b {

    background: #35659b;

    BORDER: 1px solid #d5d5d5;

}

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

.color2 .number {

    background: rgb(33 110 197) !important;

}

.color3 .number {

    background: rgb(24 135 141) !important;

}

.color4 .number {

    background: rgb(219 177 48) !important;

}

.panel .panel-body{

        min-height: 500px;

}

</style>

<!-- MAIN -->

	

		<div class="main">

		    <section class="content-header  dashbaordheader">

     <h1>Dashboard</h1>

    </section>

			<!-- MAIN CONTENT -->

			<div class="main-content">

				<div class="container-fluid">

					<!-- OVERVIEW -->

					<div class="panel panel-headline">

											<div class="panel-body">

							<div class="row">

								<div class="col-md-3 mt-60px">

									<div class="metric color1">

									    <span class="icon col-sm-12 form-inline" style="background:rgb(2 131 35) !important;border:1px solid #fff;">

                                    <div class="md-card-header md-g col-sm-4">	

                                        <img src="https://domyinsurance.com/live/public/admincss/img/DoMy-Insurance-iCON-03.png" alt="">

                                    </div>

                                    <div class="box-title col-sm-8">

										Member

									</div>

                                </span>

										

										<ul class="bg_card_g">

											<li><a href="#"><span class="number">0</span> <span class="title">Quote</span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
										</ul>

									</div>

								</div>

								<div class="col-md-3 mt-60px">

									<div class="metric color2">

									    <span class="icon col-sm-12 form-inline" style="background:#0d4e68;border:1px solid #fff;">

									<div class="md-card-header md-b col-sm-4">	

										<img src="https://domyinsurance.com/live/public/admincss/img/dash_icon2.png" alt="">

									</div>

									<div class="box-title col-sm-8">

										Agent / Broker

									</div>

								</span>

										

										<ul class="bg_card_b">

											<li><a href="#"><span class="number">0</span> <span class="title">Agent</span></a></li>

											<li><a href="#"><span class="number">0</span> <span class="title">Broker</span></a></li>
                                            
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>
                                        </ul>

									</div>

								</div>

								<div class="col-md-3 mt-60px">

                                    <a href="{{url('employee/insurancecompany')}}">

                                        <div class="metric color3">

                                            <span class="icon col-sm-12 form-inline" style="background:#00656a;border:1px solid #fff;">

                                        <div class="md-card-header md-r col-sm-4">	

                                            <img src="https://domyinsurance.com/live/public/admincss/img/dash_icon3.png" alt="">

                                        </div>

                                        <div class="box-title col-sm-8">

                                            Insurance

                                        </div>

                                    </a>

								    </span>

										

										<ul class="bg_card_c">
                                  

                                 

                                    <li><a href="{{url('/employee/insurancecompany/?type=1')}}"><span class="number">0</span> <span class="title">Insurance Co. (P & C)</span></a></li>


                                 

                                    <li><a href="{{url('/employee/insurancecompany/?type=2')}}"><span class="number">0</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                   

                                   

                                    <li><a href="{{url('/employee/insurancecompany/?type=3')}}"><span class="number">0</span> <span class="title">Insurance Co. (Ann)</span></a></li>

                                   

                                  

                                    <li><a href="{{url('/employee/insurancecompany/?type=4')}}"><span class="number">0</span> <span class="title">Insurance Co. (Bond)</span></a></li>


											<li><a href="{{url('employee/insurancecompany')}}"><span class="number">0</span> <span class="title">Ins. Co. Wholesaler</span></a></li>

                                            <li><a href="{{url('employee/insurancecompany')}}"><span class="number">0</span> <span class="title">Ins. Company Broker</span></a></li>
										</ul>

									</div>

								</div>

								<div class="col-md-3 mt-60px">

                                    <a href="{{url('/employee/tasks')}}">

                                        <div class="metric color4">

                                            <span class="icon col-sm-12 form-inline" style="background:#d19610;border:1px solid #fff;">

                                        <div class="md-card-header md-y col-sm-4">	

                                            <img src="https://domyinsurance.com/live/public/admincss/img/dash_icon4.png" alt="">

                                        </div>

                                        <div class="box-title col-sm-8">

                                            My Work

                                        </div>

                                    </a>

								</span>

									

										<ul class="bg_card_d">

                                        <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title">Task</span></a></li>
                                        <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                        <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                        <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
                                        <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>
									    <li><a href="{{url('/employee/tasks')}}"><span class="number">0</span> <span class="title"></span></a></li>	
                                    </ul>

									</div>

								</div>

							</div>
                            <?php

                    $total_reminder_count =  count($adminClient['reminder']['ClientLogin']);

                    //+ count($adminInsurance['reminder']['InsuranceLogin']) + count($adminInsurancelice['reminder']['Insurancelicense']) remove this one

                    $total_notification_count = count($adminClient['notification']['ClientLogin']);

                    //+ count($adminInsurance['notification']['InsuranceLogin']) + count($adminInsurancelice['notification']['Insurancelicense']) remove this one

                    $total_warning_count =  count($adminClient['warning']['ClientLogin']);
                    //+ count($adminInsurance['warning']['InsuranceLogin']) + count($adminInsurancelice['warning']['Insurancelicense']) remove this one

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

			</div>
                        <div class="">

                <div class="panel " style="border: 1px solid #29abe2 !important;"> 

                    <div class="panel-body">

                        <div class="row">

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                           

                                   <div class="main-box">

                                        <div class="box2" style="margin-bottom: 2px;">

                                            <a href="{{url('Ganesh-Admin/message')}}" class="btn btn-info information-btn3" style="background-color: #00c0ef !important;padding: 0 20px; width:100%;border-radius:0px;height:91px !important">

                                                <div class="col-sm-3" style="padding-left: 0;">

                                                    <img src="https://www.financialservicecenter.net/public/images/desk_Message-03.png" alt="img" class="images-img" style="transform: translateY(+30%);width: 100%;">

                                                </div>

                                                <div class="col-sm-9">

                                                    <div class="row">

                                                        <h4 style="font-size: 18px;border: 1px solid;line-height: 20px;margin-bottom: 0;">Message</h4>

                                                    </div>

                                                    <div class="row">

                                                         <div class="col-sm-6">

                                                            <h5 style="float:right;margin-top:8px !important;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">{{$message}}</div>

                                                                <div><span></span></div>

                                                            </h5>

                                                        </div>

                                                        <!-- <div class="col-sm-1" style="

    padding: 0px 0px;

">

                                                            <h5 style="float:right;margin-top:3px !important;text-align:center;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                            </h5>

                                                        </div>

                                                        <div class="col-sm-5">

                                                            <h5 style="float:right;/* margin-right:25px  !important; */margin-top:3px !important;text-align:right;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">1</div>

                                                                <div><span>(Internal)</span></div>

                                                            </h5>

                                                        </div> -->

                                                    </div>

                                                    

                                                    

                                                </div> 

                                            </a>

                                        </div>

                                    </div>

                                

                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                           

                                   <div class="main-box">

                                        <div class="box2" style="margin-bottom: 2px;">

                                            <a data-toggle="modal" data-target="#exampleModal" class="btn btn-info information-btn3" style="background-color: #e9c029 !important;padding: 0 20px; width:100%;border-radius:0px;">

                                                <div class="col-sm-3" style="padding-left: 0;">

                                                    <img src="https://www.financialservicecenter.net/public/images/desk_Submission-05-05.png" alt="img" class="images-img" style="transform: translateY(+30%);width: 100%;">

                                                </div>

                                                <div class="col-sm-9">

                                                    <div class="row">

                                                        <h4 style="font-size: 18px;border: 1px solid;line-height: 20px;margin-bottom: 0;">My Work</h4>

                                                    </div>

                                                    <div class="row">

                                                         <div class="col-sm-6">

                                                            <h5 style="float:right;/* margin-right:25px !important; */margin-top:3px !important;text-align:right;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">22</div>

                                                                <div><span>(External)</span></div>

                                                            </h5>

                                                        </div>

                                                        <div class="col-sm-1" style="

    padding: 0px 0px;

">

                                                            <h5 style="float:right;margin-top:3px !important;text-align:center;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                            </h5>

                                                        </div>

                                                        <div class="col-sm-5">

                                                            <h5 style="float:right;/* margin-right:25px  !important; */margin-top:3px !important;text-align:right;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">1</div>

                                                                <div><span>(Internal)</span></div>

                                                            </h5>

                                                        </div>

                                                    </div>

                                                    

                                                    

                                                </div> 

                                            </a>

                                        </div>

                                    </div>

                                

                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">

                           

                                   <div class="main-box">

                                        <div class="box2" style="margin-bottom: 2px;">

                                            <a data-toggle="modal" data-target="#exampleModal" class="btn btn-info information-btn3" style="background-color: #e9c029 !important;padding: 0 20px; width:100%;border-radius:0px;">

                                                <div class="col-sm-3" style="padding-left: 0;">

                                                    <img src="https://www.financialservicecenter.net/public/images/desk_Submission-05-05.png" alt="img" class="images-img" style="transform: translateY(+30%);width: 100%;">

                                                </div>

                                                <div class="col-sm-9">

                                                    <div class="row">

                                                        <h4 style="font-size: 18px;border: 1px solid;line-height: 20px;margin-bottom: 0;">&nbsp;</h4>

                                                    </div>

                                                    <div class="row">

                                                         <div class="col-sm-6">

                                                            <h5 style="float:right;/* margin-right:25px !important; */margin-top:3px !important;text-align:right;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">22</div>

                                                                <div><span>(External)</span></div>

                                                            </h5>

                                                        </div>

                                                        <div class="col-sm-1" style="

    padding: 0px 0px;

">

                                                            <h5 style="float:right;margin-top:3px !important;text-align:center;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">|</div>

                                                            </h5>

                                                        </div>

                                                        <div class="col-sm-5">

                                                            <h5 style="float:right;/* margin-right:25px  !important; */margin-top:3px !important;text-align:right;">

                                                                <div class="big-font" style="font-weight:bold;font-size:20px !important;">1</div>

                                                                <div><span>(Internal)</span></div>

                                                            </h5>

                                                        </div>

                                                    </div>

                                                    

                                                    

                                                </div> 

                                            </a>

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

                            <ul class="list-unstyled todo-list">

                                <li>

                                    

                                </li>

                                <li>

                                   

                                </li>

                            </ul>

                        </div>

                    </div>

                    <!-- END TODO LIST -->

                </div>

                <div class="col-md-5 mt-30px">

                    <!-- TASKS -->

                    <div class="panel" style="border: 1px solid #29abe2 !important;">

                        <div class="panel-heading">

                            <h3 class="panel-title panel_new2">My Insurance</h3>

                            

                        </div>

                        <div class="panel-body">

                            <ul class="list-unstyled task-list">

                                <li>

                                    <p>Auto Insurance <span class="label-percent">23%</span></p>

                                    <div class="progress progress-xs">

                                        <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="23" aria-valuemin="0" aria-valuemax="100" style="width:23%">

                                            <span class="sr-only">23% Complete</span>

                                        </div>

                                    </div>

                                </li>

                                <li>

                                    <p>Home Insurance <span class="label-percent">80%</span></p>

                                    <div class="progress progress-xs">

                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%">

                                            <span class="sr-only">80% Complete</span>

                                        </div>

                                    </div>

                                </li>

                                <li>

                                    <p>Business Bonds <span class="label-percent">100%</span></p>

                                    <div class="progress progress-xs">

                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">

                                            <span class="sr-only">Success</span>

                                        </div>

                                    </div>

                                </li>

                                <li>

                                    <p>Professional Liability <span class="label-percent">45%</span></p>

                                    <div class="progress progress-xs">

                                        <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 45%">

                                            <span class="sr-only">45% Complete</span>

                                        </div>

                                    </div>

                                </li>

                                <li>

                                    <p>Hotel/Motel Insurance <span class="label-percent">10%</span></p>

                                    <div class="progress progress-xs">

                                        <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100" style="width: 10%">

                                            <span class="sr-only">10% Complete</span>

                                        </div>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <!-- END TASKS -->

                </div>

                <!-- END OVERVIEW -->

            </div>

                        

                        </div>

                </div>

            </div>

		<!-- END MAIN -->

		<div class="clearfix"></div>


  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document" style="width:30%;">

            <div class="modal-content">

                <div class="modal-header" style="background:#00c0ef;color:white;text-align:center;">

                    <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;">{{$total_reminder_count}}</span>Reminder ( 30 Days )<button type="button" class="close" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">×</span>

                        </button></h3>

                </div>

                <div class="modal-body">

                    @if(!empty($adminProfile['reminder']['AdminLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminProfile['reminder']['AdminLogin'])}}</span><span class="ac_name_first">Admin Login Password </span>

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

                                                    <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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

                    

                    @if(!empty($adminEmployee['reminder']['EmployeeLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                                    <table class="table table-striped table-bordered">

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

                    </div>-->

                    @endif



                    @if(!empty($adminEmployeeReview['reminder']['EmployeeReviewInfo']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th style="text-align:center;">#</th>

                                                <th style="text-align:center;">ID</th>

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

                                                <td style="text-align:center;">{{$adminupload1['admin_id']}}</td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center;">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>

                                               <td style="text-align:center;"> 

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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



                    @if(!empty($adminClient['reminder']['ClientLogin']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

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

                                                <td>{{$client['admin_id']}}</td>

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

                    @endif

                    

                    @if(!empty($adminAgent['reminder']['AgentLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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



                                            @foreach($adminAgent['reminder']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['admin_id']}}</td>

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

                    </div>-->

                    @endif
                    @if(!empty($adminInsurancelice['reminder']['Insurancelicense']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                    </div>-->

                    @endif
                    
                    @if(!empty($adminBusinesslicense['reminder']['Businesslicense']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin1" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminBusinesslicense['reminder']['Businesslicense'])}}</span><span class="ac_name_first">Business License expiration</span>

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

                    </div>-->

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

                </div>       

                <div class="modal-footer">



                </div>

            </div>

        </div>

    </div>

</div>



<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="width:30%;">

        <div class="modal-content">

            <div class="modal-header" style="background:#f39c12;color:white;text-align:center;">

                <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;">{{$total_notification_count}}</span>Notification ( 10 Days )<button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">×</span>

                    </button></h3>

            </div>

            <div class="modal-body">

                    @if(!empty($adminProfile['notification']['AdminLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                                            @foreach($adminProfile['notification']['AdminLogin'] as $admin) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$admin['admin_id']}}</td>

                                                <td>{{$admin['name']}}</td>

                                                <td>{{$admin['regarding']}}</td>

                                                <td style="text-align:center;">{{$admin['resetdate']}}</td>

                                                <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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

                   @if(!empty($adminInsurancelice['notification']['Insurancelicense']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                    </div>-->

                    @endif
                     @if(!empty($adminBusinesslicense['notification']['Businesslicense']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin2" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminBusinesslicense['notification']['Businesslicense'])}}</span><span class="ac_name_first">Business License expiration</span>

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

                    </div>-->

                    @endif
                    @if(!empty($adminEmployee['notification']['EmployeeLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                    </div>-->

                    @endif



                    @if(!empty($adminEmployeeReview['notification']['EmployeeReviewInfo']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th style="text-align:center;">#</th>

                                                <th style="text-align:center;">ID</th>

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

                                                <td style="text-align:center;">{{$adminupload1['admin_id']}}</td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center">{{date("m/d/Y",strtotime($adminupload1['next_rev_date']))}}</td>

                                               <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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



                    @if(!empty($adminClient['notification']['ClientLogin']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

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

                                                <td>{{$client['admin_id']}}</td>

                                                <td>{{$client['name']}}</td>

                                                <td>{{$client['regarding']}}</td>

                                                <td>{{str_replace("-","/",$client['resetdate'])}}</td>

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

                    @endif

                    

                    @if(!empty($adminAgent['notification']['AgentLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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



                                            @foreach($adminAgent['notification']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['admin_id']}}</td>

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

                    </div>-->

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

                </div>       

            <div class="modal-footer">

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document" style="width:30%;">

        <div class="modal-content">

            <div class="modal-header" style="background:#dd4b39  !important;color:white;text-align:center;">

                <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color:white !important;">{{$total_warning_count}}</span>Warning ( 2 Days ) <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">×</span>

                    </button></h3>

            </div>

            <div class="modal-body">

                @if(!empty($adminProfile['warning']['AdminLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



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

                                            @foreach($adminProfile['warning']['AdminLogin'] as $admin) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$admin['admin_id']}}</td>

                                                <td>{{$admin['name']}}</td>

                                                <td>{{$admin['regarding']}}</td>
                                                <td style="text-align:center;">
                                                    <?php 

                                                    $date = date('m-d-Y', strtotime($admin['resetdate']));
                                                    $timestamp = $date;
                                                    $finaldate=date("F jS, Y", strtotime($timestamp));
                                                    ?>
                                                {{$admin['resetdate']}}</td>

                                              

                                                <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('profile','#3')}}"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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

                @if(!empty($adminInsurancelice['warning']['Insurancelicense']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_insu3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminInsurancelice['warning']['Insurancelicense'])}}</span><span class="ac_name_first">Agent/Agency Insurance License Expiration</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_insu3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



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



                                            @foreach($adminInsurancelice['warning']['Insurancelicense'] as $Insurance) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$Insurance['admin_id']}}</td>

                                                <td>{{$Insurance['name']}}</td>

                                                <td>{{$Insurance['typeoflicense']}}</td>
                                                <td>{{$Insurance['license']}}</td>

                                                <td>{{$Insurance['regarding']}}</td>

                                                <td style="text-align:center"> {{date('m/d/Y',strtotime($Insurance['resetdate']))}}</td>



                                            </tr>

                                            @endforeach



                                        </tbody>



                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>-->

                    @endif

                    @if(!empty($adminBusinesslicense['warning']['Businesslicense']))

                 


                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin3" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{count($adminBusinesslicense['warning']['Businesslicense'])}}</span><span class="ac_name_first">Business License expiration</span>

                                        <i class="more-less glyphicon glyphicon-plus"></i>

                                        <i class="more-less glyphicon glyphicon-minus"></i>

                                    </a>

                                </h4>

                            </div>

                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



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

                    </div>-->

                    @endif

                @if(!empty($adminEmployee['warning']['EmployeeLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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

                    </div>-->

                @endif



                @if(!empty($adminEmployeeReview['warning']['EmployeeReviewInfo']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th style="text-align:center;">#</th>

                                                <th style="text-align:center;">ID</th>

                                                <th>Name</th>

                                                <th style="text-align:center;">Regarding</th>

                                                <th>Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($adminEmployeeReview['warning']['EmployeeReviewInfo'] as $adminupload1) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td style="text-align:center;">{{$adminupload1['admin_id']}}</td>

                                                <td>{{$adminupload1['name']}}</td>

                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>

                                                <td style="text-align:center">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>

                                               <td style="text-align:center;">

                                                    <a class="btn-action btn-view-edit" href="{{route('employee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>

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

                

                @if(!empty($adminClient['warning']['ClientLogin']))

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

                                    <table class="table table-striped table-bordered">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>ID</th>

                                                <th>Name</th>

                                                <th>Regarding</th>

                                                <th>Expire Date</th>

                                                <!--<th>Action</th>-->

                                            </tr>

                                        </thead>

                                        <tbody>



                                            @foreach($adminClient['warning']['ClientLogin'] as $client) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$client['admin_id']}}</td>

                                                <td>{{$client['name']}}</td>

                                                <td>{{$client['regarding']}}</td>

                                                <td>{{str_replace("-","/",$client['resetdate']) ?: '-'}}</td>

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

                @endif

                

                @if(!empty($adminAgent['warning']['AgentLogin']))

                    <!--<div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">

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



                                            @foreach($adminAgent['warning']['AgentLogin'] as $agent) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{$agent['admin_id']}}</td>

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

                    </div>-->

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



    <div id="myModalcustomershseet" class="modal fade" role="dialog">

  <div class="modal-dialog" style="width:900px;">

    <form method="post" action="{{route('addcoversationsheetsbrokermember')}}" class="form-horizontal" enctype="multipart/form-data">

                  {{csrf_field()}}

    

    <!-- Modal content-->

    <div class="modal-content"  style="width:900px;">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal">&times;</button>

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
                <div class="col-md-2" style="margin-left: 22% !important;">
                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
			    </div>
				<div class="col-md-2" style="margin-left: -5% !important;">
					<a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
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

    <form method="post" action="{{route('memberaddnotesrelateds')}}" class="form-horizontal" enctype="multipart/form-data">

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
            <label class="control-label col-md-3" style="width:100px; text-align:right; padding-left:0px!important;"><strong>&nbsp;</strong></label>
                <div class="col-md-2" style="margin-left: 22% !important;">
                    <input class="btn_new_save btn-primary1" id="recInserts" type="submit" name="submit" value="Save" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">
			    </div>
				<div class="col-md-2" style="margin-left: -5% !important;">
					<a class="btn_new_cancel" data-dismiss="modal" style="padding:0px !important; width:78px !important; height:26px !important; border-radius: 7px !important;">Cancel</a>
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

                       <a href="#" class="btn btn-primary"  class="redius">New Task</a>&nbsp;&nbsp;&nbsp; 

                       <a href="#" class="btn btn-primary"  class="redius">Task List</a>

                   </div>

      </div>

    </div>



    </form>

  </div>

</div>

<!-- Task Modal End-->    

    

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

             //otherid,clientid,employeeuserid,vendorid

             //Client,EE-User,Vendor,Other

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

   

            //check if the option value is already in the select box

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



       

        $(function () {

         $('#addrelatedname').click(function () { //alert();

             var newopt = $('#newrelatednames').val();

             

             if (newopt == '') {

                 alert('Please enter somethings!');

                 return;

             }

   

            //check if the option value is already in the select box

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

        background: #ffe97d;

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

    .md-b{

        background: #35659b;

        BORDER: 1px solid #d5d5d5;

    }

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

        background:rgb(33 110 197) !important;

    }

    .color3 .number{

        background:rgb(24 135 141) !important;

    }

    .color4 .number{

        background:rgb(219 177 48) !important;

    }
    </style>

		

@endsection()		