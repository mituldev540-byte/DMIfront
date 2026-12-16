@extends('Mohan-BA-Admin.layouts.app')

@section('main-content')

<style>

    .form-check{width: 50%;float: left;}

    #photo{

        display:none;

    }

    input[type=checkbox] + label {

    background: url(icon_checkbox.png) no-repeat left top;

    padding-left: 10px;

    margin-top: 3px;

    height: 25px;

}

input[type=checkbox], input[type=radio]{

    width: 20px;

    height: 20px;

}

.form-check{

    display:flex;

}

.form-horizontal .control-label{

    padding-top:0px;

}

.fc-prev-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-right: 5px !important;

    border-radius: 3px !important;

}

th.fc-day-header.fc-widget-header {

    background: #9675ce;

    color: #ffffff;

    line-height: 30px;

}

.fc-myCustom1-button {

    background-image: none !important;

    border: 2px solid #5120a7 !important;

    margin-right: 4px !important;

}

.fc-next-button.fc-button {

    border: 2px solid #5120a7 !important;

    background-image: linear-gradient(to bottom, #c6acf1, #9675ce) !important;

    color: #ffffff !important;

    margin-left: 4px !important;

    border-radius: 3px !important;

}

.fc-state-down, .fc-state-active {

    background-color: #9675ce !important;

    color: #FFF !important;

}

</style>



<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" rel="stylesheet">

<script type="text/javascript" src="//code.jquery.com/jquery-1.11.3.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/jquery.validate.js"></script>

<script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.13.1/additional-methods.js"></script>

<div class="responsibility-8" style="clear:both;">                    

                                    <div id="responsibility">

                                        <div class="tabbable-custom nav-justified">

                                            <!-- Start Tab -->

                                            <ul class="nav nav-tabs nav-tabs1 nav-justified ">

                                                <li class="active"> <a href="#note" data-toggle="tab" class="tab_click" aria-expanded="true"> Appointment </a> </li>

                                                <li class=""> <a href="#tech_company_information" data-toggle="tab" class="tab_click" aria-expanded="false"> List of Appointment </a> </li>

                                                <li> <a href="#per_note" data-toggle="tab" class="tab_click"> Calendar </a> </li>

                                                <li> <a href="#holiday" data-toggle="tab" class="tab_click" aria-expanded="true"> Schedule</a> </li>

                                            </ul>

                                            <!-- End Tab -->

                                            <div class="tab-content">

                                                <!-- Start Company Info Tab -->

                                                <div class="tab-pane active" id="note">

                                                   <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="Branch" style="text-align:left; padding-left:15px;width:100% !important;margin:10px 0px !important;">

                                                            <h1 class="text-center"> Appointment </h1>

                                                        </div>

                                                    </div>

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Regarding :</label>

                                                            <div class="col-md-7">

                                                                <select name="regarding" id="regarding" class="form-control fsc-input select2-hidden-accessible" tabindex="-1" aria-hidden="true">

                                                        <option value="">---Select---</option>

                                                      						                					<option value="16">Accounting Bookkeeping and Taxation</option>

					                										                					<option value="17">Residential Mortgage Service</option>

					                										                					<option value="18">Commercial Mortgage Service</option>

					                										                					<option value="19">Financial Services</option>

					                										                					<option value="20">Insurance Service</option>

					                										                					<option value="21">Other Services</option>

					                					                                                       

                                                    </select>

                                                            </div>

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Type of Appt : </label>

                                                            <div class="col-md-4">

                                                                <select name="type_of_meeting" id="type_of_meeting" class="form-control fsc-input type_of_meeting">

                                                    <option value="">---Select---</option>

	                                                  																																					                																																									            					<option value="2">Meeting Person</option>

																						                																																									            					<option value="3">On Call</option>

																						                																																									            					<option value="4">Virtual Meeting</option>

																						                			                                                </select>

                                                            </div>

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Appointment With : </label>

                                                            <div class="col-md-4">

                                                                <textarea class="form-control" rows="1" id="address1" name="tech_address1" placeholder="Address 1" readonly="">4550 Jimmy Carter Blvd.</textarea>                                                            </div>

                                                            <label class="control-label col-lg-1 col-md-2 p_cmn_991 m_top_1200" style="padding-right:0px;">Name :</label>

                                                            <div class="col-md-2">

                                                                <select name="client_type" id="client_type" class="form-control fsc-input select2-hidden-accessible" tabindex="-1" aria-hidden="true">

                                                        <option value="">---Select---</option>

                                                        <option value="Client">Client</option>

                                                        <option value="new_client">New Client</option>

                                                        <option value="Other">Other</option>

                                                    </select>

                                                            </div>

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Appointment Date : </label>

                                                            <div class="col-md-2">

                                                                <input type="text" id="startdate1" name="date" value="" class="form-control  hasDatepicker" required="" autocomplete="off">

                                                            </div> 

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Participant : </label>

                                                            <div class="col-md-7">

                                                                <select name="regarding" id="regarding" class="form-control fsc-input select2-hidden-accessible" tabindex="-1" aria-hidden="true">

                                                        <option value="">---Select---</option>

                                                      						                					<option value="16">Accounting Bookkeeping and Taxation</option>

					                										                					<option value="17">Residential Mortgage Service</option>

					                										                					<option value="18">Commercial Mortgage Service</option>

					                										                					<option value="19">Financial Services</option>

					                										                					<option value="20">Insurance Service</option>

					                										                					<option value="21">Other Services</option>

					                					                                                       

                                                    </select>

                                                            </div> 

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Priority : </label>

                                                            <div class="col-md-7">

                                                                <select name="priority" id="priority" class="form-control">

                                                    <option value="">Select</option>

                                                    <option value="Time Sensitive">Time Sensitive</option>

                                                    <option value="Urgent">Urgent</option>

                                                    <option value="Regular">Regular</option>

                                                   

                                                </select>

                                                            </div> 

                                                        </div>

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Details :</label>

                                                            <div class="col-md-7">

                                                                <textarea class="form-control" name="details"></textarea>

                                                            </div>

                                                        </div>

                                                        <div class="form-tab">

                                                            <div class="col-md-3"></div>

                                                            <div class="col-md-2">

                							    <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">

                							</div>

                                                            <div class="col-md-2 row">

                							    <a class="btn_new_cancel" href="{{ url('Ganesh-Admin/howtodo') }}">Cancel</a> 

                							</div>

                                                        </div>

                                                    </div>



                                                </div>



                                                <div class="tab-pane" id="tech_company_information">

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                       <table class="table table-hover table-bordered" id="sampleTable345">

                                                <thead>

                                                    <tr>

                                                        <th width="4%">No.</th>

                                                        <th width="8%">Priority</th>

                                                        <th width="10%">Appt. Date</th>							

                                                        <th width="10%">Appt. Time</th>

                                                        <th width="6%">Type</th>

                                                        <th width="12%">Name</th>

                                                        <th width="9%">Regards</th>

                                                        <th width="12%">Appt. With</th>

                                                     

                                                        

                                                        <!--<th width="12%">With Whom</th>-->

                                                         <th width="8%">Appt.By</th>

                                                        <th width="8%">Action</th>

                                                    </tr>

                                                </thead>

                                                <tbody>

                                                        

                                                </tbody>

                                            </table>

                                                    </div>



                                                </div>

                                                 <div class="tab-pane" id="per_note">

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div id="calendar" class="fc fc-unthemed fc-ltr"><div class="fc-toolbar fc-header-toolbar"><div class="fc-left"><div class="fc-button-group"><button type="button" class="fc-prev-button fc-button fc-state-default fc-corner-left" aria-label="prev"><span class="fc-icon fc-icon-left-single-arrow"></span></button><button type="button" class="fc-myCustom1-button fc-button fc-state-default">02-21-2023</button><button type="button" class="fc-myCustom2-button fc-button fc-state-default">Tuesday</button><button type="button" class="fc-next-button fc-button fc-state-default fc-corner-right" aria-label="next"><span class="fc-icon fc-icon-right-single-arrow"></span></button></div></div><div class="fc-right"><div class="fc-button-group"><button type="button" class="fc-month-button fc-button fc-state-default fc-corner-left fc-state-active">Month</button><button type="button" class="fc-agendaWeek-button fc-button fc-state-default">Week</button><button type="button" class="fc-agendaDay-button fc-button fc-state-default fc-corner-right">Day</button></div></div><div class="fc-center"><h2>February 2023</h2></div><div class="fc-clear"></div></div><div class="fc-view-container" style=""><div class="fc-view fc-month-view fc-basic-view" style=""><table class=""><thead class="fc-head"><tr><td class="fc-head-container fc-widget-header"><div class="fc-row fc-widget-header"><table class=""><thead><tr><th class="fc-day-header fc-widget-header fc-mon"><span>Monday</span></th><th class="fc-day-header fc-widget-header fc-tue"><span>Tuesday</span></th><th class="fc-day-header fc-widget-header fc-wed"><span>Wednesday</span></th><th class="fc-day-header fc-widget-header fc-thu"><span>Thursday</span></th><th class="fc-day-header fc-widget-header fc-fri"><span>Friday</span></th><th class="fc-day-header fc-widget-header fc-sat"><span>Saturday</span></th><th class="fc-day-header fc-widget-header fc-sun"><span>Sunday</span></th></tr></thead></table></div></td></tr></thead><tbody class="fc-body"><tr><td class="fc-widget-content"><div class="fc-scroller fc-day-grid-container" style="overflow: hidden; height: auto;"><div class="fc-day-grid fc-unselectable"><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-other-month fc-past" data-date="2023-01-30"></td><td class="fc-day fc-widget-content fc-tue fc-other-month fc-past" data-date="2023-01-31"></td><td class="fc-day fc-widget-content fc-wed fc-past" data-date="2023-02-01"></td><td class="fc-day fc-widget-content fc-thu fc-past" data-date="2023-02-02"></td><td class="fc-day fc-widget-content fc-fri fc-past" data-date="2023-02-03"></td><td class="fc-day fc-widget-content fc-sat fc-past" data-date="2023-02-04"></td><td class="fc-day fc-widget-content fc-sun fc-past" data-date="2023-02-05"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-other-month fc-past" data-date="2023-01-30"><span class="fc-day-number">30</span></td><td class="fc-day-top fc-tue fc-other-month fc-past" data-date="2023-01-31"><span class="fc-day-number">31</span></td><td class="fc-day-top fc-wed fc-past" data-date="2023-02-01"><span class="fc-day-number">1</span></td><td class="fc-day-top fc-thu fc-past" data-date="2023-02-02"><span class="fc-day-number">2</span></td><td class="fc-day-top fc-fri fc-past" data-date="2023-02-03"><span class="fc-day-number">3</span></td><td class="fc-day-top fc-sat fc-past" data-date="2023-02-04"><span class="fc-day-number">4</span></td><td class="fc-day-top fc-sun fc-past" data-date="2023-02-05"><span class="fc-day-number">5</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr></tbody></table></div></div><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-past" data-date="2023-02-06"></td><td class="fc-day fc-widget-content fc-tue fc-past" data-date="2023-02-07"></td><td class="fc-day fc-widget-content fc-wed fc-past" data-date="2023-02-08"></td><td class="fc-day fc-widget-content fc-thu fc-past" data-date="2023-02-09"></td><td class="fc-day fc-widget-content fc-fri fc-past" data-date="2023-02-10"></td><td class="fc-day fc-widget-content fc-sat fc-past" data-date="2023-02-11"></td><td class="fc-day fc-widget-content fc-sun fc-past" data-date="2023-02-12"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-past" data-date="2023-02-06"><span class="fc-day-number">6</span></td><td class="fc-day-top fc-tue fc-past" data-date="2023-02-07"><span class="fc-day-number">7</span></td><td class="fc-day-top fc-wed fc-past" data-date="2023-02-08"><span class="fc-day-number">8</span></td><td class="fc-day-top fc-thu fc-past" data-date="2023-02-09"><span class="fc-day-number">9</span></td><td class="fc-day-top fc-fri fc-past" data-date="2023-02-10"><span class="fc-day-number">10</span></td><td class="fc-day-top fc-sat fc-past" data-date="2023-02-11"><span class="fc-day-number">11</span></td><td class="fc-day-top fc-sun fc-past" data-date="2023-02-12"><span class="fc-day-number">12</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr></tbody></table></div></div><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-past" data-date="2023-02-13"></td><td class="fc-day fc-widget-content fc-tue fc-past" data-date="2023-02-14"></td><td class="fc-day fc-widget-content fc-wed fc-past" data-date="2023-02-15"></td><td class="fc-day fc-widget-content fc-thu fc-past" data-date="2023-02-16"></td><td class="fc-day fc-widget-content fc-fri fc-past" data-date="2023-02-17"></td><td class="fc-day fc-widget-content fc-sat fc-past" data-date="2023-02-18"></td><td class="fc-day fc-widget-content fc-sun fc-past" data-date="2023-02-19"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-past" data-date="2023-02-13"><span class="fc-day-number">13</span></td><td class="fc-day-top fc-tue fc-past" data-date="2023-02-14"><span class="fc-day-number">14</span></td><td class="fc-day-top fc-wed fc-past" data-date="2023-02-15"><span class="fc-day-number">15</span></td><td class="fc-day-top fc-thu fc-past" data-date="2023-02-16"><span class="fc-day-number">16</span></td><td class="fc-day-top fc-fri fc-past" data-date="2023-02-17"><span class="fc-day-number">17</span></td><td class="fc-day-top fc-sat fc-past" data-date="2023-02-18"><span class="fc-day-number">18</span></td><td class="fc-day-top fc-sun fc-past" data-date="2023-02-19"><span class="fc-day-number">19</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr></tbody></table></div></div><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-past" data-date="2023-02-20"></td><td class="fc-day fc-widget-content fc-tue fc-today " data-date="2023-02-21"></td><td class="fc-day fc-widget-content fc-wed fc-future" data-date="2023-02-22"></td><td class="fc-day fc-widget-content fc-thu fc-future" data-date="2023-02-23"></td><td class="fc-day fc-widget-content fc-fri fc-future" data-date="2023-02-24"></td><td class="fc-day fc-widget-content fc-sat fc-future" data-date="2023-02-25"></td><td class="fc-day fc-widget-content fc-sun fc-future" data-date="2023-02-26"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-past" data-date="2023-02-20"><span class="fc-day-number">20</span></td><td class="fc-day-top fc-tue fc-today " data-date="2023-02-21"><span class="fc-day-number">21</span></td><td class="fc-day-top fc-wed fc-future" data-date="2023-02-22"><span class="fc-day-number">22</span></td><td class="fc-day-top fc-thu fc-future" data-date="2023-02-23"><span class="fc-day-number">23</span></td><td class="fc-day-top fc-fri fc-future" data-date="2023-02-24"><span class="fc-day-number">24</span></td><td class="fc-day-top fc-sat fc-future" data-date="2023-02-25"><span class="fc-day-number">25</span></td><td class="fc-day-top fc-sun fc-future" data-date="2023-02-26"><span class="fc-day-number">26</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></

                                                        <td><td></td></tr></tbody></table></div></div><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-future" data-date="2023-02-27"></td><td class="fc-day fc-widget-content fc-tue fc-future" data-date="2023-02-28"></td><td class="fc-day fc-widget-content fc-wed fc-other-month fc-future" data-date="2023-03-01"></td><td class="fc-day fc-widget-content fc-thu fc-other-month fc-future" data-date="2023-03-02"></td><td class="fc-day fc-widget-content fc-fri fc-other-month fc-future" data-date="2023-03-03"></td><td class="fc-day fc-widget-content fc-sat fc-other-month fc-future" data-date="2023-03-04"></td><td class="fc-day fc-widget-content fc-sun fc-other-month fc-future" data-date="2023-03-05"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-future" data-date="2023-02-27"><span class="fc-day-number">27</span></td><td class="fc-day-top fc-tue fc-future" data-date="2023-02-28"><span class="fc-day-number">28</span></td><td class="fc-day-top fc-wed fc-other-month fc-future" data-date="2023-03-01"><span class="fc-day-number">1</span></td><td class="fc-day-top fc-thu fc-other-month fc-future" data-date="2023-03-02"><span class="fc-day-number">2</span></td><td class="fc-day-top fc-fri fc-other-month fc-future" data-date="2023-03-03"><span class="fc-day-number">3</span></td><td class="fc-day-top fc-sat fc-other-month fc-future" data-date="2023-03-04"><span class="fc-day-number">4</span></td><td class="fc-day-top fc-sun fc-other-month fc-future" data-date="2023-03-05"><span class="fc-day-number">5</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr></tbody></table></div></div><div class="fc-row fc-week fc-widget-content"><div class="fc-bg"><table class=""><tbody><tr><td class="fc-day fc-widget-content fc-mon fc-other-month fc-future" data-date="2023-03-06"></td><td class="fc-day fc-widget-content fc-tue fc-other-month fc-future" data-date="2023-03-07"></td><td class="fc-day fc-widget-content fc-wed fc-other-month fc-future" data-date="2023-03-08"></td><td class="fc-day fc-widget-content fc-thu fc-other-month fc-future" data-date="2023-03-09"></td><td class="fc-day fc-widget-content fc-fri fc-other-month fc-future" data-date="2023-03-10"></td><td class="fc-day fc-widget-content fc-sat fc-other-month fc-future" data-date="2023-03-11"></td><td class="fc-day fc-widget-content fc-sun fc-other-month fc-future" data-date="2023-03-12"></td></tr></tbody></table></div><div class="fc-content-skeleton"><table><thead><tr><td class="fc-day-top fc-mon fc-other-month fc-future" data-date="2023-03-06"><span class="fc-day-number">6</span></td><td class="fc-day-top fc-tue fc-other-month fc-future" data-date="2023-03-07"><span class="fc-day-number">7</span></td><td class="fc-day-top fc-wed fc-other-month fc-future" data-date="2023-03-08"><span class="fc-day-number">8</span></td><td class="fc-day-top fc-thu fc-other-month fc-future" data-date="2023-03-09"><span class="fc-day-number">9</span></td><td class="fc-day-top fc-fri fc-other-month fc-future" data-date="2023-03-10"><span class="fc-day-number">10</span></td><td class="fc-day-top fc-sat fc-other-month fc-future" data-date="2023-03-11"><span class="fc-day-number">11</span></td><td class="fc-day-top fc-sun fc-other-month fc-future" data-date="2023-03-12"><span class="fc-day-number">12</span></td></tr></thead><tbody><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr></tbody></table></div></div></div></div></td></tr></tbody></table></div></div></div>

                                                    </div>

                                                 </div>

                                                 <div class="tab-pane" id="holiday">

                                                    <div class="col-md-12 col-sm-12 col-xs-12">

                                                        <div class="form-tab">

                                                            <label class="col-md-3">Schedule Date : *</label>

                                                            <div class="col-md-2">

                                                                <input class="form-control hasDatepicker" name="startdate" id="startdate" type="text">

                                                            </div>

                                                            <label class="control-label col-lg-1 col-md-1 p_cmn_991 m_top_1200" style="padding-right:0px;width: 2%;">To</label>

                                                            <div class="col-md-2">

                                                                <input class="form-control hasDatepicker" name="startdate" id="startdate" type="text">

                                                            </div>

                                                        </div>

                                                        <div class="form-tab">

                                                            <div class="col-md-3"></div>

                                                            <div class="col-md-2">

                							    <input class="btn_new_save btn-primary1" type="submit" name="submit" value="Save">

                							</div>

                                                            <div class="col-md-2 row">

                							    <a class="btn_new_cancel" href="{{ url('Ganesh-Admin/howtodo') }}">Cancel</a> 

                							</div>

                                                        </div>

                                                    </div>

                                                 </div>

                                            </div>

                                        </div>



                                    </div>

                                </div>



@endsection()



