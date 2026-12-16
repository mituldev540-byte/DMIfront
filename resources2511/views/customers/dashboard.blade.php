@extends('customers.layouts.app')



@section('main-content')



<style>
    .panel .panel-body {
        padding-top: 7px !important;

        padding-bottom: 7px !important;
    }

    .gif {
        width: 70px;
        position: absolute;
        top: -14px;
    }

    .dashbaordheader {
        padding: 5px 11px 5px !important;
        background: #d2ebf5 !important;
    }

    .dashbaordheader h1 {
        margin: 0px !important;
        text-align: center;
        width: 72%;
    }

    .content-header a {
        border: 2px solid #2fa6f2 !important;
    }

    .modal-header {
        background: #96cbea;

        color: #000;

        border-bottom: 2px solid #062492 !important;
    }

    .modal-header .modal-title {
        text-align: center !important;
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

        color: #fff;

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

        color: #fff;

        padding: 8px 0;

        background: linear-gradient(-180deg, #e78585, #b38e08);

        margin-bottom: 20px;

        text-align: center;

        border-top: 1px solid #545454;

        border-left: 1px solid #545454;

        border-right: 1px solid #545454;

        border-bottom: 2px solid #545454;
    }

    .content-header > h1 {
        margin: 0;

        font-size: 24px;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .h1,
    .h2,
    .h3,
    .h4,
    .h5,
    .h6 {
        font-family: "Source Sans Pro", sans-serif;
    }

    .content-header {
        background: #fafbfc !important;

        color: #6c757d !important;

        padding-top: 10px !important;

        padding-bottom: 10px !important;

        text-align: center !important;
    }

    .dashbaordheader h1 {
        width: 100% !important;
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

        border: 1px solid #d5d5d5;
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

        color: #fff;

        background: rgba(0, 0, 0, 0.5);

        text-align: center;

        padding: 4px 0;

        margin-right: 5px;
    }

    .metric li a span.number {
        display: inline-block;

        width: 40px;

        font-size: 16px;

        color: #fff;

        background: rgba(0, 0, 0, 0.5);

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

        margin-bottom: 0px !important;
    }

    .title {
        color: #999 !important;
    }

    .color2 {
        background: #66b5d6;
    }

    .md-b {
        background: #35659b;

        border: 1px solid #d5d5d5;
    }

    .md-card-header {
        margin: -45px 0px 0;

        padding: 5px;

        border-radius: 5px;
    }

    .metric .icon img {
        width: 60px;

        display: inline-block;

        background: #fff;

        border-radius: 50px;
    }

    .md-r {
        background: #006368;

        border: 1px solid #d5d5d5;
    }

    .md-card-header {
        margin: -45px 0px 0;

        padding: 5px;

        border-radius: 5px;
    }

    .md-y {
        background: #ffca24de;

        border: 1px solid #d5d5d5;
    }

    .md-card-header {
        margin: -45px 0px 0;

        padding: 5px;

        border-radius: 5px;
    }

    .bg_card_b {
        background: #fff;

        clear: both;

        margin-bottom: 0px !important;
    }

    .bg_card_c {
        background: #fff;

        clear: both;

        margin-bottom: 0px !important;
    }

    .bg_card_d {
        background: #fff;

        clear: both;

        margin-bottom: 0px !important;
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

    .panel .panel-body {
        min-height: 0px;
    }
</style>



<!-- MAIN -->

  <?php

	 $comericialCount = \Illuminate\Support\Facades\DB::table('cust_commricial_ind')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->count();

                                $bondCount = \Illuminate\Support\Facades\DB::table('cust_commricial_bond')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->count();

                                $healthCount = \Illuminate\Support\Facades\DB::table('cust_commricial_health')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->count();

                                $lifeCount = \Illuminate\Support\Facades\DB::table('cust_commricial_life')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->count();

                                $annuityCount = \Illuminate\Support\Facades\DB::table('cust_commricial_annuity')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->count();



                                $insurance_policy = $comericialCount + $bondCount + $healthCount + $lifeCount + $annuityCount;



        ?>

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



								<div class="col-lg-3 col-md-6 mt-60px">



                                <a href="#">



									<div class="metric color1">



									    <span class="icon col-sm-12 form-inline" style="background:rgb(2 131 35) !important;border:1px solid #fff;">



                                    <div class="md-card-header md-g col-sm-4">	



                                        <img src="{{ s3_public_url('admincss/img/DoMy-Insurance-iCON-03.png')}}" alt="">



                                    </div>



                                    <div class="box-title col-sm-8">



										Member



									</div>



                                </span>



										



										<ul class="bg_card_g">



                                    @if(empty($quote_admin))



                                        <li><a href="{{url('/customers/memberquote/')}}"><span class="number">0</span> <span class="title">Quote</span></a></li>



                                        @else



                                        <li><a href="{{url('/customers/memberquote/')}}"><span class="number">{{$quote_admin}}</span> <span class="title">Quote</span></a></li>



                                    @endif



                                



                                     



                                      



                                        <li><a href="{{url('/customers/memberpolicy/')}}"><span class="number">{{ $insurance_policy }}</span> <span class="title">Policy</span></a></li>



                                       

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

										</ul>



									</div>



								</div>



								<div class="col-lg-3 col-md-6 mt-60px">



                                <a href="#">



									<div class="metric color2">



									    <span class="icon col-sm-12 form-inline" style="background:#0d4e68;border:1px solid #fff;">



									<div class="md-card-header md-b col-sm-4">	



										<img src="{{ s3_public_url('admincss/img/dash_icon2.png') }}" alt="">



									</div>



									<div class="box-title col-sm-8">



										Agent / Broker



									</div>

</a>



								</span>



										



										<ul class="bg_card_b">



                                        <li><a href="#"><span class="number">0</span> <span class="title">Agent / Agency Inquiry</span></a></li>



                                        @if(empty($agent))



                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI Agent </span></a></li>



                                    @else



                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI Agent</span></a></li>



                                    @endif



                                    @if(empty($agent1))



                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI Agency</span></a></li>



                                    @else



                                    <li><a href="#"><span class="number">0</span> <span class="title">DMI Agency</span></a></li>



                                    @endif

                                            

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                            <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                        </ul>



									</div>



								</div>



								<div class="col-lg-3 col-md-6 mt-60px">



                                    <a href="#">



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

                                    $totalcountpandc=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$pandc])->get()->count();

                                    $likeandhe='Life-Health';

                                    $totalcountlandh=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$likeandhe])->get()->count();  

                                    $bond='Bond';

                                    $totalcountbond=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$bond])->get()->count();  

                                    $Annuity='Annuity';

                                    $totalcountannuity=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type_of_insurance_company) > 0", [$Annuity])->get()->count(); 

                                   $Insurance='Insurance Company Wholesaler'; 

                                   $insurancecompany=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance])->get()->count();

                                   $Insurance2='Insurance Company Broker';

                                   $insurancecompany2=\Illuminate\Support\Facades\DB::table('insurancecompany')->whereRaw("FIND_IN_SET(?, type) > 0", [$Insurance2])->get()->count();

                                    ?>

                                  

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (P & C)</span></a></li>

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (L & H)</span></a></li>

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (Ann)</span></a></li>

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. (Bond)</span></a></li>

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. Wholesaler</span></a></li>

                                    <li><a href="#"><span class="number">0</span> <span class="title">Insurance Co. Broker</span></a></li>

									</ul>



									</div>



								</div>



								<div class="col-lg-3 col-md-6 mt-60px">



                                    <a href="{{url('/customers/membertask')}}">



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

                                        <li><a href="#"><span class="number">0</span> <span class="title">DMI Employee</span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title">DMI User</span></a></li>

                                        <li><a href="#"><span class="number">00</span> <span class="title">Leave Application</span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

                                        <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>

									    <li><a href="#"><span class="number">0</span> <span class="title"></span></a></li>	

                                    </ul>



									</div>



								</div>



							</div>

                               

                                <?php



                                $today = date('m/d/Y'); 

                                $warningrecord = \Illuminate\Support\Facades\DB::table('warning_productrenewal')->where('mem_id',\Illuminate\Support\Facades\Auth::user()->id)->get();

                                

                                $memberrecord = \Illuminate\Support\Facades\DB::table('customers')->where('id', \Illuminate\Support\Facades\Auth::user()->id)->get();



                                $renew = \Illuminate\Support\Facades\DB::table('corporation_renew_records')->get();

                                    $existingYears = [];

                                    

                                    foreach ($renew as $formation) {

                                        $years = explode(',', $formation->renew_year);

                                        foreach ($years as $year) {

                                            $existingYears[] = trim($year);

                                        }

                                    }

                                      $filteredWarningRecordsbond = $warningrecord->filter(function ($record) use ($existingYears) {

                                        $year = (int) date('Y', strtotime($record->date));

                                        return !in_array($year, $existingYears);

                                    });

                                    

                                    $filteredWarningRecords = $warningrecord->filter(function ($record) use ($existingYears) {

                                        $year = (int) date('Y', strtotime($record->date));

                                        return !in_array($year, $existingYears);

                                    });

                                    

                                    $filteredWarningCount = $filteredWarningRecords->count();

                                     $filteredWarningCountbond = $filteredWarningRecordsbond->count();

                                $date10DaysLater = date('m/d/Y', strtotime('+10 days'));

                                $notificationrecord = \Illuminate\Support\Facades\DB::table('notification_productrenewal')

                                    ->whereBetween(

                                        \Illuminate\Support\Facades\DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Converting date format to a comparable format

                                        [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date10DaysLater))] // Convert to Y-m-d for comparison

                                    )

                                    ->get();







                                $date30DaysLater = date('m/d/Y', strtotime('+30 days')); // 30 days from today



                                $reminderrecord = \Illuminate\Support\Facades\DB::table('reminder_productrenewal')

                                    ->whereBetween(

                                        \Illuminate\Support\Facades\DB::raw('STR_TO_DATE(date, "%m/%d/%Y")'), // Converting date format to a comparable format

                                        [date('Y-m-d', strtotime($today)), date('Y-m-d', strtotime($date30DaysLater))] // Convert to Y-m-d for comparison

                                    )

                                    ->get();

                                $e_and_o_ins = \Illuminate\Support\Facades\DB::table('e_and_o_ins')->get(); 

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

                                    //dd($reminderrecord);



                                /* $total_reminder_count = count($adminProfile['reminder']['AdminLogin']) + count($adminAgent['reminder']['AgentLogin']) + count($adminClient['reminder']['ClientLogin']) + count($adminEmployee['reminder']['EmployeeLogin']) + count($adminEmployeeReview['reminder']['EmployeeReviewInfo'])  + count($adminBusinesslicense['reminder']['Businesslicense']) + count($admin_licensebusinessandpro['reminder']['businessandpro']) + count($adminInsurancelice['reminder']['Insurancelicense']) + $reminderrecord->count();

                                $total_notification_count = count($adminProfile['notification']['AdminLogin']) + count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])  + count($adminBusinesslicense['notification']['Businesslicense']) + count($admin_licensebusinessandpro['notification']['businessandpro']) +count($adminInsurancelice['notification']['Insurancelicense']) + $notificationrecord->count(); */

                                $total_reminder_count = count($adminEmployee['reminder']['EmployeeLogin']) + count ($adminEmployeeReview['reminder']['EmployeeReviewInfo']) + $e_and_o_inscountr;

                                $total_notification_count = count($adminAgent['notification']['AgentLogin']) + count($adminClient['notification']['ClientLogin']) + count($adminEmployee['notification']['EmployeeLogin']) + count($adminEmployeeReview['notification']['EmployeeReviewInfo'])+ $notificationrecord->count() + $e_and_o_inscountn;

                                //$total_warning_count = count($adminAgent['warning']['AgentLogin']) + count($adminClient['warning']['ClientLogin']) + count($adminEmployee['warning']['EmployeeLogin']) + count($adminEmployeeReview['warning']['EmployeeReviewInfo']) + $notificationrecord->count() + $e_and_o_inscountw;

                                $total_warning_count = count($adminProfile['warning']['AdminLogin']) + count($adminEmployee['warning']['EmployeeLogin']) + count($adminAgent['warning']['AgentLogin']) + $filteredWarningCount + $e_and_o_inscountw;

                                //dd(count($adminAgent['warning']['AgentLogin']));

                             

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

            



    <div class="row dashboardbottom">

    <!-- To-Do List -->

    <div class="col-md-7" >

        <div class="panel" style="border: 1px solid #29abe2 !important;">

            <div class="panel-heading">

                <h3 class="panel-title panel_new" style="color: white !important;">To-Do List</h3>

            </div>

            <div class="panel-body" style="padding: 0px !important;">

                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true" style="margin-left: 0;    margin-bottom: 0;"> 

                    <!-- Item 1 -->

                    <div class="panel panel-default">

                        <div class="panel-heading" role="tab" id="headingOne">

                            <h4 class="panel-title">

                                <a role="button" data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                                    1

                                </a>

                            </h4>

                        </div>

                        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne" style="background-color: white;">

                            <div class="panel-body">Item 1</div>

                        </div>

                    </div>



                    <!-- Item 2 -->

                    <div class="panel panel-default">

                        <div class="panel-heading" role="tab" id="headingTwo">

                            <h4 class="panel-title">

                                <a class="collapsed" role="button" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">

                                    2

                                </a>

                            </h4>

                        </div>

                        <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo" style="background-color: white;">

                            <div class="panel-body">Item 2</div>

                        </div>

                    </div>



                    <!-- Item 3 -->

                    <div class="panel panel-default">

                        <div class="panel-heading" role="tab" id="headingThree">

                            <h4 class="panel-title">

                                <a class="collapsed" role="button" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">

                                    3

                                </a>

                            </h4>

                        </div>

                        <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree" style="background-color: white;">

                            <div class="panel-body">Item 3</div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- Insurance Report -->

    <div class="col-md-5" >

        <div class="panel" style="border: 1px solid #29abe2 !important;">

            <div class="panel-heading">

                <h3 class="panel-title panel_new2" style="color: white !important;">Insurance Policy Report  || Today Date : <span ><?php echo date('m/d/Y') . ' || ' . date('l'); ?></span> </h3>

            </div>

            <div class="panel-body">

                                        <?php

                                                $active1 = 'active';



                                                for ($i = 1; $i <= 5; $i++) {

                                                    $var = 'active' . $i;

                                                    $$var = '';



                                                    if (request('tab') == $i) {

                                                        $$var = 'active';

                                                    } elseif (!request()->has('tab')) {

                                                        $active1 = 'active';

                                                    }

                                                }

                                            ?>

                                        <ul class="nav nav-tabs nav-justified" role="tablist" style="display: flex;flex-wrap: wrap;">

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



                                            $comericiallines = \Illuminate\Support\Facades\DB::table('cust_commricial_ind')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->get();

                                         

                                            foreach ($comericiallines as $product) {

                                            

                                                $customer = \Illuminate\Support\Facades\DB::table('customers')

                                                    ->where('id',\Illuminate\Support\Facades\Auth::user()->id)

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



                                                 $commer = \Illuminate\Support\Facades\DB::table('commercial_industry')->where('comm_id',$product->id)->where('member_id',\Illuminate\Support\Facades\Auth::user()->id)->orderby('id','desc')->first(); 

                                                 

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

                                                @foreach($productCounts as $index => $product)

                                                    <div class="panel panel-default">

                                                     @if($product['active'] != 0)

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

                                                        <?php $color = \Illuminate\Support\Facades\DB::table('general_settings')->first(); ?>

                                                        <div id="collapse{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}" style="background-color: white;">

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

                                            </div>

                                        </div>

                                        <div class="tab-pane {{$active2}}" role="tabpanel" id="step2">

                                            <?php

                                                $productCounts = [];



                                                $comericiallines = \Illuminate\Support\Facades\DB::table('cust_commricial_bond')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->get();



                                                foreach ($comericiallines as $product) {

                                                    $customer = \Illuminate\Support\Facades\DB::table('customers')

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



                                                        $commer = \Illuminate\Support\Facades\DB::table('commercial_bond')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 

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

                                                        <?php $color = \Illuminate\Support\Facades\DB::table('general_settings')->first(); ?>

                                                        <div id="collapsebond{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}" style="background-color: white;">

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

                                            </div>

                                        </div>

                                        <div class="tab-pane {{$active3}}" role="tabpanel" id="step3">

                                            <?php

                                                $productCounts = [];



                                                $comericiallines = \Illuminate\Support\Facades\DB::table('cust_commricial_health')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->get();



                                                foreach ($comericiallines as $product) {

                                                    $customer = \Illuminate\Support\Facades\DB::table('customers')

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



                                                        $commer = \Illuminate\Support\Facades\DB::table('commercial_health')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 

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

                                                        <?php $color = \Illuminate\Support\Facades\DB::table('general_settings')->first(); ?>

                                                        <div id="collapsehealth{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}" style="background-color: white;">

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

                                            </div>

                                        </div>

                                        <div class="tab-pane {{$active4}}" role="tabpanel" id="step4">

                                            <?php

                                                $productCounts = [];



                                                $comericiallines = \Illuminate\Support\Facades\DB::table('cust_commricial_life')->where('customer_id',\Illuminate\Support\Facades\Auth::user()->id)->get();



                                                foreach ($comericiallines as $product) {

                                                    $customer = \Illuminate\Support\Facades\DB::table('customers')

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



                                                        $commer = \Illuminate\Support\Facades\DB::table('commercial_life')->where('comm_id',$product->id)->where('member_id',$product->customer_id)->orderby('id','desc')->first(); 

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

                                                        <?php $color = \Illuminate\Support\Facades\DB::table('general_settings')->first(); ?>

                                                        <div id="collapselife{{ $index }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading{{ $index }}" style="background-color: white;">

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

                                            </div>

                                        </div>

                                        

                                        </div>

                                    </div>

        </div>

    </div>

</div>





                <!-- END OVERVIEW -->



            </div>



                        



          </div>



         </div>



            </div>



		<!-- END MAIN -->



		<div class="clearfix"></div>





  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



        <div class="modal-dialog" role="document" style="width:auto !important;">



            <div class="modal-content">



                <div class="modal-header" style="background:#00c0ef;color:white;text-align:center;">



                <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox c-w" style="float:left;">{{$total_reminder_count}}</span>Reminder ( 30 Days )</h3>



                            <span aria-hidden="true" style="position: absolute;right: 12px;top: 11px;">×</span>



                        </button></h3>



                </div>



                <div class="modal-body">



                    @if(!empty($adminProfile['reminder']['AdminLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;margin-left: 0px !important;">



                        <div class="panel panel-default">







                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_1" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminProfile['reminder']['AdminLogin'])}}</span><span class="ac_name_first">Member Login Password </span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>







                            <div id="admincollapsr_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">







                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="ptable1">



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



                                                    <a class="btn-action btn-view-edit" href="{{url('/customers/memberprofile?tab=3')}}"> </a>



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



                    



               @if(!empty($adminEmployee['reminder']['EmployeeLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;margin-left: 0px !important;">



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



                                    <table class="table table-striped table-bordered" id="remindertable">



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



                                                    <a class="btn-action btn-view-edit" href="{{route('memberemployee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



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

                    <!-- @if(!empty($adminInsurancelice['reminder']['Insurancelicense']))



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



                                    <table class="table table-striped table-bordered" id="example6">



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



                    @endif -->

                    

                    @if(!empty($adminBusinesslicense['reminder']['Businesslicense']))



                    <!-- <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                    </div> -->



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

                        $e_and_o_insr = \Illuminate\Support\Facades\DB::table('e_and_o_ins')->get(); 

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

                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;width: 103%;margin-left: -12px;margin-left: 0px !important;">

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

                                                        <?php $agent = \Illuminate\Support\Facades\DB::table('agents')->where('id',$ins->agent_id)->first(); ?>

                                                        <td>{{$agent->agent_id ?? ''}}</td>

                                                        <td>{{$agent->company_name ?? ''}}</td>

                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>

                                                        <td><?php echo $ins->company_name; ?></td>

                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>

                                                        <td>

                                                        <a class="" href="{{ url('employee/emplAgentedit/' . $ins->agent_id. '?tab=18') }}" title="Agent -- E & O Ins.">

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



                    @if($reminderrecord->isNotEmpty())

                    <div class="panel-group" id="accordion" role="tablist" style="">



                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingreminder">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_16r" aria-expanded="false" style="display:inline-flex;width:100%">

                                        <span class="count_acc">{{ count($reminderrecord) }}</span><span class="ac_name_first">Policy Renewal </span>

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

                                                    <th style="min-width: 90px;">Member #</th>

                                                    <th style="min-width: 90px;">Member Name</th>

                                                    <th style="min-width: 250px;">Product</th>

                                                    <th>Expire Date</th>

                                                    <th>Action</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                @foreach($reminderrecord as $record)

                                                    <tr>

                                                        <td style="text-align:center;">{{ $loop->index + 1 }}</td>

                                                        <td  style="text-align:center">

                                                            {{ \Illuminate\Support\Facades\DB::table('customers')->where('id', $record->member_id)->value('filename') ?? '' }}

                                                        </td>

                                                        <td>

                                                            <?php 

                                                            $name2 = \Illuminate\Support\Facades\DB::table('customers')->where('id', $record->member_id)->first(); 

                                                            ?> 

                                                            {{ $name2->company_name ?? '' }}

                                                        </td>

                                                        <td>

                                                            <?php 

                                                            $product2 = \Illuminate\Support\Facades\DB::table('cust_commricial_ind')->where('id', $record->ins_id)->first(); 

                                                            ?> 

                                                            {{ $product2->ind_name ?? '' }}

                                                        </td>

                                                        <td style="text-align:center">{{ $record->date }}</td>

                                                        <td style="text-align:center"><a class="" href="{{ url('Ganesh-Admin/customer/' . $record->member_id . '/edit?tab=6&active=1')}}" title="Member-Commercial">

                                                            <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 25px; height: 25px; object-fit:contain;"><span class="redirectText"></span>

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



                                <div class="panel-body accordion-body" style="padding-top:15px;">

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



                   





<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">



    <div class="modal-dialog" role="document" style="width:auto !important;">



        <div class="modal-content">



            <div class="modal-header" style="background:#f39c12;color:white;text-align:center;">



                <h3 class="modal-title" id="exampleModalLabel"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;">{{$total_notification_count}}</span>Notification ( 10 Days )<button type="button" class="close" data-dismiss="modal" aria-label="Close">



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



                                        <span class="count_acc">{{count($adminProfile['notification']['AdminLogin'])}}</span><span class="ac_name_first">Member Login Password </span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>



                            <div id="admincollapsr_2" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="example8">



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



                                                            <i class="fa fa-edit" style="color:#3b98c8"></i>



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



                   <!-- @if(!empty($adminInsurancelice['notification']['Insurancelicense']))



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



                                    <table class="table table-striped table-bordered" id="table1">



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



                    @endif -->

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



                                    <table class="table table-striped table-bordered" id="example2">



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



                                    <table class="table table-striped table-bordered" id="table3">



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



                                                    <a class="btn-action btn-view-edit" href="{{route('memberemployee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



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



                                    <table class="table table-striped table-bordered" id="table4">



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



                                                <td>{{ date('d-m-Y',strtotime(client['resetdate'] ))}}</td>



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



                    



                    <!-- @if(!empty($adminAgent['notification']['AgentLogin']))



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







                                <div class="panel-body accordion-body" style="padding-top:15px;">



                                    <table class="table table-striped table-bordered" id="admincollapsr">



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



                    </div>



                    @endif -->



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



                                                <th>#</th>

                                                <th style="min-width: 90px;">Member #</th>

                                                <th style="min-width: 90px;">Member Name</th>



                                                <th style="min-width: 250px;">Product</th>



                                                <th>Expire Date</th>



                                                <th>Action</th>



                                            </tr>



                                        </thead>



                                        <tbody>







                                            @foreach($notificationrecord as $record) 

                                           



                                            <tr>



                                                <td style="text-align:center;">{{$loop->index+1}} </td>



                                                <td style="text-align:center;white-space:nowrap;"><?php $name1 = \Illuminate\Support\Facades\DB::table('customers')->where('id',$record->member_id)->first();?> {{$name1->filename}}</td>



                                                <td> {{$name1->company_name}}</td>



                                                <td><?php $product1 = \Illuminate\Support\Facades\DB::table('cust_commricial_ind')->where('id',$record->ins_id)->first();?> {{$product1->ind_name ?? ''}}</td>



                                                <td style="text-align:center">{{$record->date}}</td>

                                                

                                                 <td style="text-align:center"><a class="" href="Ganesh-Admin/customer/{{$record->member_id}}/edit?tab=6&active=1" title="Member-Commercial">

                                                                    <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 20px;height: 20px;object-fit:contain;"><span class="redirectText"></span>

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



                



                    @if(!empty($adminInsurance['notification']['InsuranceLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                                    <table class="table table-striped table-bordered" id="ptable2">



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



                    </div>



                    @endif



                    <?php 

                    $e_and_o_insn = \Illuminate\Support\Facades\DB::table('e_and_o_ins')->get(); 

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

                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;margin-left: 0px !important;">

                        <div class="panel panel-default padd-b">

                            <div class="panel-heading" role="tab" id="headingtwo">

                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinsncollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%;color: #ffffff;">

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

                                                    <?php $agent = \Illuminate\Support\Facades\DB::table('agents')->where('id',$ins->agent_id)->first(); ?>

                                                    <td>{{$agent->agent_id ?? ''}}</td>

                                                    <td>{{$agent->company_name ?? ''}}</td>

                                                    <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>

                                                    <td><?php echo $ins->company_name; ?></td>

                                                    <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>

                                                    <td>

                                                    <a class="" href="{{ url('Ganesh-Admin/agent/' . $ins->agent_id . '/edit?tab=18')}}" title="Agent -- E & O Ins.">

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



    <div class="modal-dialog" role="document" style="    width: auto !important;">



        <div class="modal-content">



            <div class="modal-header" style="background:#dd4b39  !important;color:white;text-align:center;">



                <!-- <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important;"><span class=" countbox" style="border:none !important;">Count :</span><span class="btn btn-primary countbox" style="float:left;color:white !important;">{{$total_warning_count}}</span>Warning ( 2 Days ) <button type="button" class="close" data-dismiss="modal" aria-label="Close">



                        <span aria-hidden="true">×</span>



                    </button></h3> -->



                    <h3 class="modal-title" id="exampleModalLabel" style="color:#fff !important;width:100%;">

                    <span class=" countbox " style="border:none !important;">Count :</span>

                <span class="btn btn-primary countbox c-w" style="float:left;color:white !important;">{{$total_warning_count}}</span>

                Warning ( 2 Days ) </h3>



            </div>



            <div class="modal-body">



                @if($memberrecord->isNotEmpty())



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;margin-left: 0px !important;">



                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#admincollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%;color: #ffffff;">



                                        <span class="count_acc">{{count($adminProfile['warning']['AdminLogin'])}}</span><span class="ac_name_first">Member Login Password </span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>

                            <div id="admincollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">

                                <div class="panel-body accordion-body" style="padding-top:15px;">

                                    <table class="table table-striped table-bordered" id="warning1">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th style="width:230px;">ID</th>

                                                <th style="width:90px;">Name</th>

                                                <th style="width:276px;">Regarding</th>

                                                <th style="width:154px;">Expire Date</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($memberrecord as $admin) 

                                            <tr>

                                                <td style="text-align:center;">{{$loop->index+1}} </td>

                                                <td>{{ $admin->filename }}</td>

                                                <td>{{ $admin->company_name }}</td>

                                                <td>{{ $admin->type }} Login Password Reset</td>

                                                <td style="text-align:center;">

                                                {{date('m/d/Y',strtotime($admin->resetdate))}}</td>

                                                <td style="text-align:center;">

                                                <a class="btn-action btn-view-edit" href="{{url('/customers/memberprofile?tab=3')}}" title="Profile Payinfo" class="new-box" style="background: transparent !important;border: none !important;"> 

                                                        <img src="{{ s3_public_url('storage/insuranceCompanylogo/Conv.png')}}" class="go-img" style="height:20px; width:20px; object-fit:contain;"></a>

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

                



                <!-- @if(!empty($adminInsurancelice['warning']['Insurancelicense']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                    </div>



                    @endif -->



                    @if(!empty($adminBusinesslicense['warning']['Businesslicense']))



                 





                    <!-- <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                    </div> -->



                    @endif



           @if(!empty($adminEmployee['warning']['EmployeeLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;margin-left: 0px !important;">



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



                                    <table class="table table-striped table-bordered" id="example2">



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



                </div>



                @endif -->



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



                            <div class="panel-body accordion-body" style="padding-top:15px;">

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



                </div>



                @endif -->



                <!-- @if(!empty($adminBusinesslicense['warning']['Businesslicense']))

                

                    <div class="panel-group" id="accordion" role="tablist" >



                        <div class="panel panel-default padd-b">



                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#agentcollapsr_busin3" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc count-w">{{count($adminBusinesslicense['warning']['Businesslicense'])}}</span><span class="ac_name_first">Business License Expiration</span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>



                            <div id="agentcollapsr_busin3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">



                                <div class="panel-body accordion-body" style="padding-top:15px;">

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

                                                         {{$Insurance['fname']}}  {{$Insurance['lname']}}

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



                    @endif -->



               @if(!empty($adminEmployeeReview['warning']['EmployeeReviewInfo']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



                        <div class="panel panel-default">



                            <div class="panel-heading" role="tab" id="headingtwo">



                                <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">



                                    <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#employeereviewcollapsr_3" aria-expanded="false" style="display:inline-flex;width:100%">



                                        <span class="count_acc">{{count($adminEmployeeReview['warning']['EmployeeReviewInfo'])}}</span><span class="ac_name_first">Employee Review Info3 </span>



                                        <i class="more-less glyphicon glyphicon-plus"></i>



                                        <i class="more-less glyphicon glyphicon-minus"></i>



                                    </a>



                                </h4>



                            </div>



                            <div style="clear:both;"></div>







                            <div id="employeereviewcollapsr_3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingtwo" aria-expanded="false" style="height: 0px;">







                                <div class="panel-body accordion-body" style="padding-top:15px;background: #fff;">



                                    <table class="table table-striped table-bordered" id="table5">



                                        <thead>



                                            <tr>



                                                <th style="text-align:center;">#</th>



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



                                                <td>{{$adminupload1['name']}}</td>



                                                <td style="text-align:center;">{{$adminupload1['regarding']}}</td>



                                                <td style="text-align:center">{{date('m/d/Y',strtotime($adminupload1['next_rev_date']))}}</td>



                                               <td style="text-align:center;">



                                                    <a class="btn-action btn-view-edit" href="{{route('memberemployee.edit',$adminupload1['id'])}}?tab=payinfo"><i class="fa fa-edit" style="color:#3b98c8"></i></a>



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



                

                 @if(!empty($adminAgent['warning']['AgentLogin']))



                    <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;margin-left: 0px !important;">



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



                                    <table class="table table-striped table-bordered" id="admincollapsr">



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



                    </div>



                @endif



                

                @if(!empty($adminInsurance['warning']['InsuranceLogin']))



                    <!-- <div class="panel-group" id="accordion" role="tablist" style="margin-top:15px;">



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



                    </div> -->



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

                                    <th style="min-width: 90px;">Member #</th>

                                    <th style="min-width: 90px;">Member Name</th>

                                    <th style="min-width: 250px;">Product</th>

                                    <th>Expire Date</th>

                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($warningrecord as $record)

                                <?php $completeyear=(int)date('Y', strtotime($record->date)); 

                                    $renew = \Illuminate\Support\Facades\DB::table('corporation_renew_records')->get();

                                    $existingYears = [];

                                    foreach ($renew as $formation) {

                                    $years = explode(',', $formation->renew_year);

                                    //dd($years);

                                    foreach ($years as $year) {

                                    $existingYears[] = trim($year); // Trim any space

                                    }

                                    } 

                                    $shouldShow = !in_array($completeyear, $existingYears);

                                    if($shouldShow) { ?>

                                    <tr>

                                        <td style="text-align:center;">{{ $loop->iteration }}</td>

                                         <td  style="text-align:center">

                                            {{ \Illuminate\Support\Facades\DB::table('customers')->where('id', $record->mem_id)->value('filename') ?? '' }}

                                        </td>

                                        

                                        <td>

                                            {{ \Illuminate\Support\Facades\DB::table('customers')->where('id', $record->mem_id)->value('company_name') ?? '' }}

                                        </td>

                                        <td>

                                            {{ \Illuminate\Support\Facades\DB::table('cust_commricial_ind')->where('id', $record->ins_id)->value('ind_name') ?? '' }}

                                        </td>

                                        <td style="text-align:center;">{{ $record->date }}</td>

                                        <td style="text-align:center"><a class="" href="{{ url('customers/memberprofile?tab=8&active=1')}}" title="Profile Commercial">

                                            <img src="{{ s3_public_url('images/Jump_Icon.png')}}" class="shareIcon" style="width: 20px; height: 20px; object-fit:contain;"><span class="redirectText"></span>

                                        </a></td>

                                    </tr>

                                    <?php } ?>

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

                        $e_and_o_ins = \Illuminate\Support\Facades\DB::table('e_and_o_ins')->get(); 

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

                        ?>

                        @if($e_and_o_inscount > 0)

                        <div class="panel-group" id="accordion" role="tablist" style="margin-top:0px;margin-left: 0px !important;">

                            <div class="panel panel-default padd-b">

                                <div class="panel-heading" role="tab" id="headingtwo">

                                    <h4 class="panel-title" style="margin-bottom:0px;padding:0px;">

                                        <a role="button" data-toggle="collapse" data-parent="#accordion" class="collapsed" href="#eoinscollapsr_13" aria-expanded="false" style="display:inline-flex;width:100%;color: #ffffff;">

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

                                                        <th style="min-width: 20px;">#</th>

                                                        <th style="min-width: 118px;">Agent #</th>

                                                        <th style="min-width: 180px;">Agent Name</th>

                                                        <th style="min-width: 140px;">Coverage Amount</th>

                                                        <th style="min-width: 126px;">Company Name</th>

                                                        <th style="min-width: 116px;">Expire Date</th>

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

                                                        <?php $agent = \Illuminate\Support\Facades\DB::table('agents')->where('id',$ins->agent_id)->first(); ?>

                                                        <td>{{$agent->agent_id ?? ''}}</td>

                                                        <td>{{$agent->company_name ?? ''}}</td>

                                                        <td style="text-align:right;"><?php echo $ins->coverage_amount; ?></td>

                                                        <td><?php echo $ins->company_name; ?></td>

                                                        <td style="text-align:center;"><?php echo $ins->policy_end_date; ?></td>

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



                    <input type="text" name="date" id="date" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>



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



       <div class="form-group{{ $errors->has('type_user') ? ' has-error' : '' }}  col-md-5">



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



       </div>



       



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



                    <input class="btn_new_save" style="

    padding: 0px !important;

    width:78px !important;

    height:26px !important;

    border-radius: 7px !important;

    border: 0.6px solid #0F2A70;

    background: #1885f2;

    display: block;

    border-radius: 11px !important;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #fff;

    padding: 6px 0;

    margin-bottom: 20px;

    text-align: center;

    width: 13%;

    width: 78px !important;

    padding: 0px !important;

    height: 26px !important;

    margin-left: 174px;

" id="recInsert" type="submit" name="submit" value="Save">



                </div>



                <div class="col-md-2">



                    <a class="btn_new_cancel" style="

    padding:0px !important;

    width:78px !important;

    height:26px !important;

    border-radius: 7px !important;

    margin-left: 100px;

    border: 0.6px solid #734848;

    background: #c10b29;

    display: block;

    border-radius: 11px !important;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #fff;

    padding: 6px 0;

    margin-bottom: 20px;

    text-align: center;

    margin-left: 150px !important;

    " data-dismiss="modal">Cancel</a>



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



                    <input type="text" name="notedate" id="date2" class="form-control" value="{{date('m/d/Y')}}" placeholder="Date" readonly>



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



                    <input class="btn_new_save" style="

    padding: 0px !important;

    width:78px !important;

    height:26px !important;

    border-radius: 7px !important;

    border: 0.6px solid #0F2A70;

    background: #1885f2;

    display: block;

    border-radius: 11px !important;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #fff;

    padding: 6px 0;

    margin-bottom: 20px;

    text-align: center;

    width: 13%;

    width: 78px !important;

    padding: 0px !important;

    height: 26px !important;

    margin-left: 174px;

" id="recInsert2" type="submit" name="submit" value="Save">



                </div>



                <div class="col-md-2">



                    <a class="btn_new_cancel" style="

    padding:0px !important;

    width:78px !important;

    height:26px !important;

    border-radius: 7px !important;

    margin-left: 100px;

    border: 0.6px solid #734848;

    background: #c10b29;

    display: block;

    border-radius: 11px !important;

    width: 100%;

    font-size: 16px;

    font-weight: bold;

    color: #fff;

    padding: 6px 0;

    margin-bottom: 20px;

    text-align: center;

    margin-left: 150px !important;

    " data-dismiss="modal">Cancel</a>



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

                "order": [

                    [1, 'asc']

                ]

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

                "order": [

                    [1, 'asc']

                ]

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

                "order": [

                    [1, 'asc']

                ]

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

                "order": [

                    [1, 'asc']

                ]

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

                "order": [

                    [0, 'asc']

                ]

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

                "order": [

                    [1, 'asc']

                ]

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

    var table = $('#warning12').DataTable( {

        dom: 'frtlip',

                "columnDefs": [

                    {

                        "searchable": true,

                        "orderable": true,

                        "targets": 0

                    },

                ],

            });

        });

</script>



<script type="text/javascript">

    $(document).ready(function() {

    var table = $('#ptable2').DataTable( {

        dom: 'frtlip',

                "columnDefs": [

                    {

                        "searchable": true,

                        "orderable": true,

                        "targets": 0

                    },

                ],

            });

        });

</script>



<script type="text/javascript">

    $(document).ready(function() {

    var table = $('#ptable1').DataTable( {

        dom: 'frtlip',

                "columnDefs": [

                    {

                        "searchable": true,

                        "orderable": true,

                        "targets": 0

                    },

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

    var table = $('#remindertable').DataTable( {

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

        });

</script>



<script type="text/javascript">

    $(document).ready(function() {

    var table = $('#admincollapsr').DataTable( {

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

                        "targets": [0, 4]

                    }

                ],

                "order": [

                    [0, 'asc']

                ]

            });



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

                        "targets": [0, 4]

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



<style type="text/css">
    .modal-header {
        border-bottom-color: #caa335;

        background: #ffe97d;

        color: #000;

        border-bottom: 2px solid #062492 !important;
    }

    .modal-header .modal-title {
        text-align: center !important;
    }

    .content-header a {
        border: 2px solid #2fa6f2 !important;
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
        background: none !important;

        border: 2px solid #ffffff !important;

        float: left !important;

        font-weight: bold;

        font-size: 18px;

        padding: 3px 11px;
    }

    #exampleModal .panel.panel-default .panel-heading h4 {
        font-size: 16px !important;

        padding: 0;

        border: 2px solid #269ef3 !important;

        background: #ffffff;

        color: #005ed2;
    }

    #exampleModal .count_acc {
        background: #005ed2;

        color: #ffffff;

        border: 1px solid #ffffff;
    }

    #accordion .panel .panel-heading .panel-title {
        border: 3px solid #4cabe2c2 !important;

        box-shadow:
            0 0 1px rgb(0 0 0 / 13%),
            0 1px 3px rgb(0 0 0 / 20%);

        background-color: #fff;

        background-clip: border-box;

        border: 0 solid rgba(0, 0, 0, 0.125);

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
    }

    .panel-title > a::before {
        padding-right: 30px;
    }

    .panel-title > a::before {
        float: right !important;

        font-family: FontAwesome;

        padding-right: 5px;
    }

    .panel-title > a {
        font-size: 15px;

        color: #075387;
    }

    .panel-title > a {
        padding: 3px;

        font-size: 15px;
    }

    .more-less {
        font-size: 15px;
    }

    #exampleModal1 .panel.panel-default .panel-heading h4 {
        font-size: 16px !important;

        border: 2px solid #f39c12 !important;

        background: none !important;

        color: #96cbea;
    }

    #exampleModal1 .count_acc {
        background: #f39c12;

        color: #ffffff;

        border: 1px solid #ffffff;
    }

    #exampleModal2 .panel.panel-default .panel-heading h4 {
        font-size: 16px !important;

        border: 2px solid #dd4b39 !important;

        background: none !important;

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

    .table-bordered table,
    tr,
    td,
    th {
        border: 1px solid #616161 !important;
    }

    .table > thead:first-child > tr:first-child > th {
        background-color: #ffff99 !important;

        font-size: 16px;
    }

    .table > tbody > tr > td,
    .table > tfoot > tr > td,
    .table > thead > tr > td {
        font-size: 15px;

        padding: 5px;
    }

    .modal-body {
        display: block !important;
    }

    #accordion .accordion-body {
        padding: 25px 0;
    }

    .color1 {
        background: #fff;
    }

    .md-card-header {
        margin: -45px 0px 0;

        padding: 5px;

        border-radius: 5px;
    }

    .panel-body {
        margin-top: 0px;
    }

    .box-title {
        color: #fff;

        font-weight: bold;

        font-size: 16px;

        padding: 0;

        text-align: center;
    }

    .metric li a span.title {
        color: #000;
    }

    .ol,
    ul {
        margin-bottom: 0px;
    }

    .metric .icon {
        margin: 0px;

        padding: 10px;
    }

    .bg_card_g {
        background: #fff;

        clear: both;
    }

    .md-g {
        background: #13ad3a;

        border: 1px solid #d5d5d5;
    }

    .md-b {
        background: #35659b;

        border: 1px solid #d5d5d5;
    }

    .bg_card_b {
        background: #fff;

        clear: both;
    }

    .md-r {
        background: #006368;

        border: 1px solid #d5d5d5;
    }

    .bg_card_r {
        background: #fff;

        clear: both;
    }

    .md-y {
        background: #ffca24de;

        border: 1px solid #d5d5d5;
    }

    .bg_card_y {
        background: #fff;

        clear: both;
    }

    .btn {
        border-radius: 5px;
    }

    .btn-info {
        border-color: transparent;
    }

    .btn-info:hover {
        border-color: transparent;
    }

    .title {
        color: #999 !important;
    }

    .metric li a span.number {
        width: 40px;
    }

    .icon {
        background: #e7e7e7;
    }

    .metric li:hover {
        background: #f9f9f9;
    }

    .box2 .information-btn3:hover {
        box-shadow:
            0 14px 26px -12px #00c0ef6b,
            0 4px 23px 0 rgb(0 0 0 / 12%),
            0 8px 10px -5px #00c0ef3b;
    }

    .box3 .information-btn3:hover {
        box-shadow:
            0 14px 26px -12px #f39c12b5,
            0 4px 23px 0 rgb(0 0 0 / 12%),
            0 8px 10px -5px #f39c1252;
    }

    .box .information-btn:hover {
        box-shadow:
            0 14px 26px -12px #dd4b39cf,
            0 4px 23px 0 rgb(0 0 0 / 12%),
            0 8px 10px -5px #dd4b3970;
    }

    .panel {
        border: 0px !important;
    }

    .panel .panel-heading .panel-title {
        font-size: 22px !important;

        padding: 15px;
    }

    .mt-60px {
        margin-top: 35px;
    }

    .mt-30px {
        margin-top: 0px;
    }

    .todo-list > li {
        background: transparent !important;

        border-left: none !important;
    }

    .todo-list > li:hover {
        background: #f9f9f9 !important;
    }

    .todo-list > li p {
        padding: 0px 0 0px 35px !important;
    }

    .color1 .number {
        background: #16ad68 !important;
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

    .bg_card_g,
    .bg_card_b,
    .bg_card_c,
    .bg_card_d {
        list-style: none !important;
        padding-left: 0;
    }
    .bg_card_g li,
    .bg_card_b li,
    .bg_card_c li,
    .bg_card_d li {
        padding: 4px 14px;
        margin: 0px !important;
        background: none !important;
        border: 1px solid #e5e5e5;
    }
    .metric.color1,
    .metric.color2,
    .metric.color3,
    .metric.color4 {
        padding: 0;
    }
    .mt-60px span.icon.col-sm-12.form-inline {
        border-radius: 0px !important;
        line-height: 26px;
    }
    .panel.panel-headline {
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        background-color: #fff !important;
        padding: 10px !important;
        margin: 15px 15px 15px 15px !important;
        border: 1px solid #29abe2 !important;
    }
    .dashboardbottom {
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        background-color: #fff !important;
        padding: 10px !important;
        margin: 0px 15px 15px 15px !important;
        border: 1px solid #29abe2 !important;
    }
    .panel .panel-heading {
        border: none !important;
    }
    .panel-default > .panel-heading + .panel-collapse > .panel-body {
        border-top-color: #eeeeee;
        font-size: 16px !important;
        padding-top: 7px !important;
        padding-bottom: 7px !important;
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
    h3.panel-title.panel_new,
    h3.panel-title.panel_new2 {
        background: #4cabe2c2;
        margin: 0;
        color: white !important;
        font-weight: 500;
        padding: 5px;
        font-size: 27px;
        text-align: center;
    }
    div#accordion {
        margin-left: 250px;
    }
    #accordion .accordion-body {
        background: white !important;
        padding: 10px 15px !important;
    }
    .nav-tabs.nav-justified>li{
                width: fit-content !important;
    }




</style>
	



@endsection()		