<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RestrictIp;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\customerss\CustomerApiController; 
use App\Http\Controllers\brokeragent\AgentApiController;
use App\Http\Controllers\admin\AdminApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/clear-cache', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return "All Cache Cleared ✅";
});
Route::get('/check-jwt', function () {
    return class_exists(\App\Http\Middleware\JwtMiddleware::class)
        ? "FOUND"
        : "NOT FOUND";
});

  Route::get('customers/termsconditions', [CustomerApiController::class, 'termsconditions']);  
  Route::post('customers/countrywisestate', [CustomerApiController::class, 'countrywisestate']);
  Route::post('customers/signup/check-email', [CustomerApiController::class, 'signupCheckEmail']);
  Route::post('customers/signup/get-code', [CustomerApiController::class, 'signupGetCode']);
  Route::post('customers/signup/verify-code', [CustomerApiController::class, 'signupVerifyCode']);
  Route::post('customers/signup/register', [CustomerApiController::class, 'signupRegister']);

Route::middleware(['jwt.verify'])->group(function () {
    Route::post('customers/logout', [CustomerApiController::class, 'logout']);
    Route::post('customers/generalinformationupdate', [CustomerApiController::class, 'generalinformationupdate']);
    Route::get('customers/getprofile', [CustomerApiController::class, 'getprofile']);
    Route::get('customers/getdashboardcount', [CustomerApiController::class, 'getdashboardcount']);
    Route::get('customers/usastates', [CustomerApiController::class, 'usastates']);
    Route::post('customers/profilecontactlist', [CustomerApiController::class, 'profilecontactlist']);
    Route::post('customers/profileaddupdatecontact', [CustomerApiController::class, 'profileaddupdatecontact']);
    Route::post('customers/profilecontactdelete', [CustomerApiController::class, 'profilecontactdelete']);
    Route::post('customers/profileupdatedata', [CustomerApiController::class, 'profileupdatedata']);
    Route::get('customers/profilegetduesdata', [CustomerApiController::class, 'profilegetduesdata']);
    Route::post('customers/profilegetduesupdatedata', [CustomerApiController::class, 'profilegetduesupdatedata']);

    Route::post('customers/profilegetconversationdata', [CustomerApiController::class, 'profilegetconversationdata']);
    Route::post('customers/profileconversationaddupdate', [CustomerApiController::class, 'profileconversationaddupdate']);
    Route::post('customers/profilegetconversationdelete', [CustomerApiController::class, 'profilegetconversationdelete']);
    Route::post('customers/profileconvsubjectaddupdate', [CustomerApiController::class, 'profileconvsubjectaddupdate']);
    Route::get('customers/profileconvsubjectlist', [CustomerApiController::class, 'profileconvsubjectlist']);
    Route::post('customers/profileconvsubjectdelete', [CustomerApiController::class, 'profileconvsubjectdelete']);

    Route::post('customers/profilegetnotedata', [CustomerApiController::class, 'profilegetnotedata']);
    Route::post('customers/profilenoteaddupdate', [CustomerApiController::class, 'profilenoteaddupdate']);
    Route::post('customers/profilenotedelete', [CustomerApiController::class, 'profilenotedelete']);
    Route::post('customers/profilenotesubjectaddupdate', [CustomerApiController::class, 'profilenotesubjectaddupdate']);
    Route::get('customers/profilenotesubjectlist', [CustomerApiController::class, 'profilenotesubjectlist']);
    Route::post('customers/profilenotesubjectdelete', [CustomerApiController::class, 'profilenotesubjectdelete']);
    Route::get('customers/profilecustomerlist', [CustomerApiController::class, 'profilecustomerlist']);
  
    Route::get('customers/addtypeofinsurance', [CustomerApiController::class, 'addtypeofinsurance']);
    Route::get('customers/addtypeofinsurancegetinsurance', [CustomerApiController::class, 'addtypeofinsurancegetinsurance']);
    Route::post('customers/addtypeofinsurancelist', [CustomerApiController::class, 'addtypeofinsurancelist']);
    Route::post('customers/profilequotelistdata', [CustomerApiController::class, 'profilequotelistdata']);
    
    Route::get('customers/appontmentgetregarding', [CustomerApiController::class, 'appontmentgetregarding']);
    Route::post('customers/appontmentgetsubdata', [CustomerApiController::class, 'appontmentgetsubdata']);
    Route::get('customers/gettypeofappt', [CustomerApiController::class, 'gettypeofappt']);
    Route::post('customers/getappointmentwith', [CustomerApiController::class, 'getappointmentwith']);
    Route::post('customers/getcustomerlist', [CustomerApiController::class, 'getcustomerlist']);
    Route::get('customers/getparticipantlist', [CustomerApiController::class, 'getparticipantlist']);
    Route::get('customers/getprioritylist', [CustomerApiController::class, 'getprioritylist']);
    Route::post('customers/appointmentaddupdate', [CustomerApiController::class, 'appointmentaddupdate']);
    Route::post('customers/appointmentlistdata', [CustomerApiController::class, 'appointmentlistdata']);
    Route::post('customers/appointmentdelete', [CustomerApiController::class, 'appointmentdelete']);
    Route::post('customers/appointmentcalanderdata', [CustomerApiController::class, 'appointmentcalanderdata']);
    
    Route::post('customers/tasklistdata', [CustomerApiController::class, 'tasklistdata']);
    Route::post('customers/taskaddupdate', [CustomerApiController::class, 'taskaddupdate']);
    Route::get('customers/taskaddgetemployee', [CustomerApiController::class, 'taskaddgetemployee']); 
    Route::post('customers/taskdeletedata', [CustomerApiController::class, 'taskdeletedata']); 
    Route::post('customers/taskgetforwhomwisedatalist', [CustomerApiController::class, 'taskgetforwhomwisedatalist']);

    Route::post('customers/howtodolist', [CustomerApiController::class, 'howtodolist']); 
    Route::post('customers/howtodoaddupdate', [CustomerApiController::class, 'howtodoaddupdate']);
    Route::post('customers/howtododelete', [CustomerApiController::class, 'howtododelete']);
    Route::get('customers/howtodoid', [CustomerApiController::class, 'howtodoid']);
    Route::post('customers/customerregister', [CustomerApiController::class, 'customerregister']);
    Route::post('customers/profileproductupdate', [CustomerApiController::class, 'profileproductupdate']); 
    Route::get('customers/profileproducttypeinsuracelist', [CustomerApiController::class, 'profileproducttypeinsuracelist']);
    Route::post('customers/profileproducttypeinsuraceadd', [CustomerApiController::class, 'profileproducttypeinsuraceadd']); 
    Route::post('customers/profileproducttypeinsurancedelete', [CustomerApiController::class, 'profileproducttypeinsurancedelete']);
    Route::post('customers/profileproductinsuracelist', [CustomerApiController::class, 'profileproductinsuracelist']);

    //Broker-Agent Apis
    Route::post('broker-agent/agentgeneralinformationupdate', [AgentApiController::class, 'agentgeneralinformationupdate']);
    Route::get('broker-agent/agentgettypeofappt', [AgentApiController::class, 'agentgettypeofappt']);
    Route::get('broker-agent/agentgetprofile', [AgentApiController::class, 'agentgetprofile']);
    Route::get('broker-agent/agentusastates', [AgentApiController::class, 'agentusastates']);
    Route::get('broker-agent/agentgetdashboardcount', [AgentApiController::class, 'agentgetdashboardcount']);
    Route::get('broker-agent/getagentlist', [AgentApiController::class, 'getagentlist']);
    Route::post('broker-agent/agenthowtodolist', [AgentApiController::class, 'agenthowtodolist']);
    Route::post('broker-agent/agenthowtodoaddupdate', [AgentApiController::class, 'agenthowtodoaddupdate']); 
    Route::post('broker-agent/agenthowtododelete', [AgentApiController::class, 'agenthowtododelete']);
    Route::get('broker-agent/agenthowtodoid', [AgentApiController::class, 'agenthowtodoid']);
    Route::post('broker-agent/agentprofileupdatedata', [AgentApiController::class, 'agentprofileupdatedata']);
    Route::post('broker-agent/agentlogout', [AgentApiController::class, 'agentlogout']);
    Route::post('broker-agent/agenttasklistdata', [AgentApiController::class, 'agenttasklistdata']);
    Route::post('broker-agent/agenttaskaddupdate', [AgentApiController::class, 'agenttaskaddupdate']);
    Route::post('broker-agent/agenttaskdeletedata', [AgentApiController::class, 'agenttaskdeletedata']);  
    Route::get('broker-agent/agenttaskgetemployee', [AgentApiController::class, 'agenttaskgetemployee']);
    Route::post('broker-agent/agenttaskgetforwhomwisedatalist', [AgentApiController::class, 'agenttaskgetforwhomwisedatalist']);
    Route::get('broker-agent/agenttaskgetprioritylist', [AgentApiController::class, 'agenttaskgetprioritylist']);
    Route::get('broker-agent/listofagentemployeeuser', [AgentApiController::class, 'listofagentemployeeuser']);
    Route::post('broker-agent/agentquotelistdata', [AgentApiController::class, 'agentquotelistdata']);
    Route::post('broker-agent/insurancepolicylist', [AgentApiController::class, 'insurancepolicylist']);
    Route::post('broker-agent/insurancepolicyadd', [AgentApiController::class, 'insurancepolicyadd']);
    //api
    Route::post('broker-agent/agentquoteupdate', [AgentApiController::class, 'agentquoteupdate']);
    Route::post('broker-agent/agentquotedelete', [AgentApiController::class, 'agentquotedelete']);
    Route::post('broker-agent/agentindustrylist', [AgentApiController::class, 'agentindustrylist']);
    Route::post('broker-agent/agentinsurancetypebyindustry', [AgentApiController::class, 'agentinsurancetypebyindustry']);
    Route::post('broker-agent/agentbondcategorylist', [AgentApiController::class, 'agentbondcategorylist']);
    Route::post('broker-agent/agentbondtypelist', [AgentApiController::class, 'agentbondtypelist']);
    Route::post('broker-agent/agentformlist', [AgentApiController::class, 'agentformlist']);

    //Broker-Agent Appointment 
    Route::post('broker-agent/agentappointmentlistdata', [AgentApiController::class, 'agentappointmentlistdata']);
    Route::get('broker-agent/agentappointmentgetregarding', [AgentApiController::class, 'agentappointmentgetregarding']);
    Route::post('broker-agent/agentappointmentgetsubdata', [AgentApiController::class, 'agentappointmentgetsubdata']);
    Route::get('broker-agent/agentappointmentgettypeofappt', [AgentApiController::class, 'agentappointmentgettypeofappt']);
    Route::post('broker-agent/agentgetappointmentwith', [AgentApiController::class, 'agentgetappointmentwith']);
    Route::post('broker-agent/agentappointmentnamewisedatalist', [AgentApiController::class, 'agentappointmentnamewisedatalist']); 
    Route::post('broker-agent/agentappointmentaddupdate', [AgentApiController::class, 'agentappointmentaddupdate']);
    Route::post('broker-agent/agentappointmentdeletedata', [AgentApiController::class, 'agentappointmentdeletedata']);
    Route::post('broker-agent/agentappointmentgetschedulelist', [AgentApiController::class, 'agentappointmentgetschedulelist']);
    Route::post('broker-agent/agentappointmentcalanderlistdata', [AgentApiController::class, 'agentappointmentcalanderlistdata']);

    //Advertisement apis
    Route::post('broker-agent/agentadvertisementlist', [AgentApiController::class, 'agentadvertisementlist']);
    Route::get('broker-agent/agentadvertisementtypelist', [AgentApiController::class, 'agentadvertisementtypelist']);
    Route::post('broker-agent/agentadvertisementaddupdate', [AgentApiController::class, 'agentadvertisementaddupdate']);
    Route::post('broker-agent/agentadvertisementdelete', [AgentApiController::class, 'agentadvertisementdelete']);

    //Small icon conversation sheet apis
    Route::post('broker-agent/conversationsheetaddupdate', [AgentApiController::class, 'conversationsheetaddupdate']);
    Route::post('broker-agent/conversationsheetlistdata', [AgentApiController::class, 'conversationsheetlistdata']);
    Route::post('broker-agent/conversationsheetsubjectaddupdate', [AgentApiController::class, 'conversationsheetsubjectaddupdate']);
    Route::get('broker-agent/conversationsheetsubjectlist', [AgentApiController::class, 'conversationsheetsubjectlist']);
    Route::post('broker-agent/conversationsheetsubjectdelete', [AgentApiController::class, 'conversationsheetsubjectdelete']); 
    Route::get('broker-agent/conversationsheetagentagencylist', [AgentApiController::class, 'conversationsheetagentagencylist']);
    Route::post('broker-agent/conversationsheetdelete', [AgentApiController::class, 'conversationsheetdelete']);


    //Small icon note sheet apis
    Route::post('broker-agent/notesheetaddupdate', [AgentApiController::class, 'notesheetaddupdate']); 
    Route::post('broker-agent/notesheetlistdata', [AgentApiController::class, 'notesheetlistdata']);
    Route::post('broker-agent/notesheetdelete', [AgentApiController::class, 'notesheetdelete']);
    Route::post('broker-agent/notesheetsubjectaddupdate', [AgentApiController::class, 'notesheetsubjectaddupdate']);
    Route::get('broker-agent/notesheetsubjectlist', [AgentApiController::class, 'notesheetsubjectlist']);
    Route::post('broker-agent/notesheetsubjectdelete', [AgentApiController::class, 'notesheetsubjectdelete']);
    Route::post('broker-agent/profileappointmentlist', [AgentApiController::class, 'profileappointmentlist']);
    Route::post('broker-agent/profiletraininglist', [AgentApiController::class, 'profiletraininglist']);
    Route::post('broker-agent/profilecontactaddupdate', [AgentApiController::class, 'profilecontactaddupdate']);
    Route::post('broker-agent/profilecontactlistdata', [AgentApiController::class, 'profilecontactlistdata']);
    Route::post('broker-agent/profilecontactdeletedata', [AgentApiController::class, 'profilecontactdeletedata']);

    //Admin Profile Apis
    Route::post('Ganesh-Admin/logout', [AdminApiController::class, 'logout']); 
    Route::post('Ganesh-Admin/dashboardcount', [AdminApiController::class, 'dashboardcount']); 
    Route::post('Ganesh-Admin/getprofile', [AdminApiController::class, 'getprofile']);
    Route::post('Ganesh-Admin/countrywisestate', [AdminApiController::class, 'countrywisestate']); 
    Route::get('Ganesh-Admin/countycodelist', [AdminApiController::class, 'countycodelist']);
    Route::post('Ganesh-Admin/profilecompanyinfoupdate', [AdminApiController::class, 'profilecompanyinfoupdate']);
    Route::post('Ganesh-Admin/profilecontactupdate', [AdminApiController::class, 'profilecontactupdate']);
    Route::post('Ganesh-Admin/profilesecurityupdate', [AdminApiController::class, 'profilesecurityupdate']);
    Route::get('Ganesh-Admin/profileformationtypeentitylist', [AdminApiController::class, 'profileformationtypeentitylist']);
    Route::post('Ganesh-Admin/profileformationcertificatedelete', [AdminApiController::class, 'profileformationcertificatedelete']);
    Route::post('Ganesh-Admin/profileformationcertificatedupdate', [AdminApiController::class, 'profileformationcertificatedupdate']); 
    Route::get('Ganesh-Admin/profileformationshareholderpositionlist', [AdminApiController::class, 'profileformationshareholderpositionlist']);
    Route::post('Ganesh-Admin/profileformationshareholderaddupdate', [AdminApiController::class, 'profileformationshareholderaddupdate']); 
    Route::post('Ganesh-Admin/profileformationshareholderlist', [AdminApiController::class, 'profileformationshareholderlist']);
    Route::post('Ganesh-Admin/profileformationshareholderdelete', [AdminApiController::class, 'profileformationshareholderdelete']);
    Route::get('Ganesh-Admin/profilebusinesslicenselist', [AdminApiController::class, 'profilebusinesslicenselist']); 
    Route::post('Ganesh-Admin/profilebusinesslicenseupdate', [AdminApiController::class, 'profilebusinesslicenseupdate']); 
    Route::get('Ganesh-Admin/professionTypeList', [AdminApiController::class, 'professionTypeList']); 
    Route::get('Ganesh-Admin/professionPeriodList', [AdminApiController::class, 'professionPeriodList']); 
    Route::get('Ganesh-Admin/professionplsmnsaddupdate', [AdminApiController::class, 'professionplsmnsaddupdate']); 
    Route::get('Ganesh-Admin/professionplsmnsList', [AdminApiController::class, 'professionplsmnsList']);
    Route::post('Ganesh-Admin/professionplsminsDelete', [AdminApiController::class, 'professionplsminsDelete']);
    Route::post('Ganesh-Admin/professionallisenceaddupdate', [AdminApiController::class, 'professionallisenceaddupdate']);
    Route::post('Ganesh-Admin/professionalliselist', [AdminApiController::class, 'professionalliselist']);
    Route::post('Ganesh-Admin/professionallicensedelete', [AdminApiController::class, 'professionallicensedelete']);
    Route::post('Ganesh-Admin/professionallicenseusaStateList', [AdminApiController::class, 'professionallicenseusaStateList']);
    // Route::get('Ganesh-Admin/professionallicenseindStateList', [AdminApiController::class, 'professionallicenseindStateList']); 
    Route::get('Ganesh-Admin/taxationentitylist', [AdminApiController::class, 'taxationentitylist']);
    Route::post('Ganesh-Admin/taxationupdate', [AdminApiController::class, 'taxationupdate']);
    Route::get('Ganesh-Admin/taxationaddbanklist', [AdminApiController::class, 'taxationaddbanklist']);
    Route::get('Ganesh-Admin/taxationaddbanklist', [AdminApiController::class, 'taxationaddbanklist']);
    Route::get('Ganesh-Admin/taxationaddbankCheckStatementStatus', [AdminApiController::class, 'taxationaddbankCheckStatementStatus']);
    Route::post('Ganesh-Admin/taxationaddbankaddupdate', [AdminApiController::class, 'taxationaddbankaddupdate']);
    Route::post('Ganesh-Admin/taxationaddbanklistdata', [AdminApiController::class, 'taxationaddbanklistdata']);
    Route::post('Ganesh-Admin/taxationaddbankdelete', [AdminApiController::class, 'taxationaddbankdelete']);
    Route::get('Ganesh-Admin/creditcardaddtypeofcclist', [AdminApiController::class, 'creditcardaddtypeofcclist']);
    Route::post('Ganesh-Admin/creditcardaddupdate', [AdminApiController::class, 'creditcardaddupdate']);
    Route::post('Ganesh-Admin/creditcardlistdata', [AdminApiController::class, 'creditcardlistdata']);
    Route::post('Ganesh-Admin/creditcarddeletedata', [AdminApiController::class, 'creditcarddeletedata']);
    Route::get('Ganesh-Admin/loanaddtypelist', [AdminApiController::class, 'loanaddtypelist']);
    Route::post('Ganesh-Admin/loanaddupdate', [AdminApiController::class, 'loanaddupdate']);
    Route::post('Ganesh-Admin/loanlist', [AdminApiController::class, 'loanlist']);
    Route::post('Ganesh-Admin/loandelete', [AdminApiController::class, 'loandelete']);
    Route::post('Ganesh-Admin/othernoteaddupdate', [AdminApiController::class, 'othernoteaddupdate']);
    Route::post('Ganesh-Admin/othernotelistdata', [AdminApiController::class, 'othernotelistdata']);
    Route::post('Ganesh-Admin/othernotedelete', [AdminApiController::class, 'othernotedelete']);

    //Task Apis
    Route::get('Ganesh-Admin/taskaddemployeelist', [AdminApiController::class, 'taskaddemployeelist']);
    Route::post('Ganesh-Admin/taskforwhomwisegetdata', [AdminApiController::class, 'taskforwhomwisegetdata']); 
    Route::get('Ganesh-Admin/taskprioritylist', [AdminApiController::class, 'taskprioritylist']);
    Route::post('Ganesh-Admin/taskAddUpdate', [AdminApiController::class, 'taskAddUpdate']); 
    Route::post('Ganesh-Admin/tasklistdata', [AdminApiController::class, 'tasklistdata']); 
    Route::post('Ganesh-Admin/taskdeletedata', [AdminApiController::class, 'taskdeletedata']);
    Route::get('Ganesh-Admin/taskStatusList', [AdminApiController::class, 'taskStatusList']); 
    Route::post('Ganesh-Admin/taskHistoryList', [AdminApiController::class, 'taskHistoryList']); 

    //Employee / User Apis
    Route::post('Ganesh-Admin/employeeidget', [AdminApiController::class, 'employeeidget']);
    Route::get('Ganesh-Admin/employeeteamlist', [AdminApiController::class, 'employeeteamlist']);
    Route::post('Ganesh-Admin/teamAddUpdate', [AdminApiController::class, 'teamAddUpdate']);
    Route::post('Ganesh-Admin/teamDelete', [AdminApiController::class, 'teamDelete']);
    Route::post('Ganesh-Admin/employeeAddUpdate', [AdminApiController::class, 'employeeAddUpdate']);
    Route::post('Ganesh-Admin/employeelistdata', [AdminApiController::class, 'employeelistdata']);
    Route::post('Ganesh-Admin/employeedeletedata', [AdminApiController::class, 'employeedeletedata']);

    //Agent / Agency Apis
    Route::post('Ganesh-Admin/getAgentDmiId', [AdminApiController::class, 'getAgentDmiId']); 
    Route::post('Ganesh-Admin/agentAddUpdate', [AdminApiController::class, 'agentAddUpdate']);
    Route::post('Ganesh-Admin/agentListData', [AdminApiController::class, 'agentListData']);
    Route::post('Ganesh-Admin/agentDeleteData', [AdminApiController::class, 'agentDeleteData']);

    //Member Add-Edit Apis
    Route::post('Ganesh-Admin/getTypeOfInsurance', [AdminApiController::class, 'getTypeOfInsurance']);
    Route::post('Ganesh-Admin/getMemberDmiId', [AdminApiController::class, 'getMemberDmiId']); 
    Route::post('Ganesh-Admin/memberAddUpdate', [AdminApiController::class, 'memberAddUpdate']);
    Route::post('Ganesh-Admin/memberListData', [AdminApiController::class, 'memberListData']);
    Route::post('Ganesh-Admin/memberDeleteData', [AdminApiController::class, 'memberDeleteData']);
    Route::get('Ganesh-Admin/memberTypeEntity', [AdminApiController::class, 'memberTypeEntity']);

    //Complaint Apis
    Route::post('Ganesh-Admin/complaintlistdata', [AdminApiController::class, 'complaintlistdata']);
    Route::post('Ganesh-Admin/complaintupdatedata', [AdminApiController::class, 'complaintupdatedata']);
    Route::get('Ganesh-Admin/complaintgetstatus', [AdminApiController::class, 'complaintgetstatus']);

    //Conversation sheet Apis
    Route::post('Ganesh-Admin/conversationsheetaddupdate', [AdminApiController::class, 'conversationsheetaddupdate']);
    Route::post('Ganesh-Admin/conversationsheetsubjectaddupdate', [AdminApiController::class, 'conversationsheetsubjectaddupdate']);
    Route::get('Ganesh-Admin/conversationsheetsubjectlist', [AdminApiController::class, 'conversationsheetsubjectlist']);
    Route::post('Ganesh-Admin/conversationsheetsubjectdelete', [AdminApiController::class, 'conversationsheetsubjectdelete']); 
    Route::post('Ganesh-Admin/conversationsheetselectdatalist', [AdminApiController::class, 'conversationsheetselectdatalist']);
    Route::post('Ganesh-Admin/conversationsheetgetwithwhom', [AdminApiController::class, 'conversationsheetgetwithwhom']);

    //Note sheet Apis
    Route::post('Ganesh-Admin/notesheetsubjectaddupdate', [AdminApiController::class, 'notesheetsubjectaddupdate']);
    Route::get('Ganesh-Admin/notesheetsubjectlist', [AdminApiController::class, 'notesheetsubjectlist']);
    Route::post('Ganesh-Admin/notesheetsubjectdelete', [AdminApiController::class, 'notesheetsubjectdelete']);
    Route::post('Ganesh-Admin/notesheetaddupdate', [AdminApiController::class, 'notesheetaddupdate']);

    //Howtodo apis
    Route::post('Ganesh-Admin/adminhowtodolist', [AdminApiController::class, 'adminhowtodolist']);
    Route::post('Ganesh-Admin/adminhowtodoaddupdate', [AdminApiController::class, 'adminhowtodoaddupdate']); 
    Route::post('Ganesh-Admin/adminhowtododelete', [AdminApiController::class, 'adminhowtododelete']);
    Route::get('Ganesh-Admin/adminhowtodoid', [AdminApiController::class, 'adminhowtodoid']);
    
    //Faq apis
    Route::post('Ganesh-Admin/faqAddUpdate', [AdminApiController::class, 'faqAddUpdate']);
    Route::post('Ganesh-Admin/faqlistdata', [AdminApiController::class, 'faqlistdata']);
    Route::post('Ganesh-Admin/faqdeletedata', [AdminApiController::class, 'faqdeletedata']);

    //Message Apis
    Route::post('Ganesh-Admin/messageAddUpdate', [AdminApiController::class, 'messageAddUpdate']);
    Route::post('Ganesh-Admin/messagelistdata', [AdminApiController::class, 'messagelistdata']);
    Route::post('Ganesh-Admin/messagedeletedata', [AdminApiController::class, 'messagedeletedata']);
    Route::get('Ganesh-Admin/messagegetemplist', [AdminApiController::class, 'messagegetemplist']);

    //Appointment Apis
    Route::get('Ganesh-Admin/adminappointmentgetregarding', [AdminApiController::class, 'adminappointmentgetregarding']);
    Route::post('Ganesh-Admin/adminappointmentgetsubdata', [AdminApiController::class, 'adminappointmentgetsubdata']);
    Route::get('Ganesh-Admin/adminappointmentgettypeofappt', [AdminApiController::class, 'adminappointmentgettypeofappt']);
    Route::post('Ganesh-Admin/admingetappointmentwith', [AdminApiController::class, 'admingetappointmentwith']);
    Route::post('Ganesh-Admin/adminappointmentnamewisedatalist', [AdminApiController::class, 'adminappointmentnamewisedatalist']);
    Route::post('Ganesh-Admin/adminappointmentaddupdate', [AdminApiController::class, 'adminappointmentaddupdate']);
    Route::get('Ganesh-Admin/adminappointmentlistdata', [AgentApiController::class, 'adminappointmentlistdata']);

    //Quote Apis
    Route::get('Ganesh-Admin/quotegetcustomerlist', [AdminApiController::class, 'quotegetcustomerlist']);
    Route::get('Ganesh-Admin/typeOfQuoteIndustryList', [AdminApiController::class, 'typeOfQuoteIndustryList']);
    Route::post('Ganesh-Admin/typeOfPolicy', [AdminApiController::class, 'typeOfPolicy']);
    Route::post('Ganesh-Admin/typeOfInsurance', [AdminApiController::class, 'typeOfInsurance']);
    Route::get('Ganesh-Admin/getStateList', [AdminApiController::class, 'getStateList']);
});    

Route::post('Ganesh-Admin/login', [AdminApiController::class, 'login']);
Route::post('Ganesh-Admin/forgotsendcode', [AdminApiController::class, 'forgotsendcode']);
Route::post('Ganesh-Admin/verify-code', [AdminApiController::class, 'verifyCode']);
Route::post('Ganesh-Admin/update-password', [AdminApiController::class, 'updatePassword']);

Route::post('customers/login', [CustomerApiController::class, 'login']);
Route::post('customers/login/verify-otp', [CustomerApiController::class, 'verifyLoginOtp']);
Route::post('customers/login/resend-otp', [CustomerApiController::class, 'resendLoginOtp']);
Route::post('customers/forgotPassword', [CustomerApiController::class, 'forgotPassword']);
Route::post('customers/verifyForgotOtp', [CustomerApiController::class, 'verifyForgotOtp']);
Route::post('customers/resetPassword', [CustomerApiController::class, 'resetPassword']);

Route::post('broker-agent/agentlogin', [AgentApiController::class, 'agentlogin']);
Route::post('broker-agent/agentlogin/verify-otp', [AgentApiController::class, 'verifyAgentLoginOtp']);
Route::post('broker-agent/agentlogin/resend-otp', [AgentApiController::class, 'resendAgentLoginOtp']);
Route::post('broker-agent/agentforgotPassword', [AgentApiController::class, 'agentforgotPassword']);
Route::post('broker-agent/agentverifyForgotOtp', [AgentApiController::class, 'agentverifyForgotOtp']);
Route::post('broker-agent/agentresetPassword', [AgentApiController::class, 'agentresetPassword']);
Route::post('broker-agent/agentcountrywisestate', [AgentApiController::class, 'agentcountrywisestate']);
Route::post('broker-agent/agentregistration', [AgentApiController::class, 'agentregistration']);
Route::post('broker-agent/signup/check-email', [AgentApiController::class, 'signupCheckEmail']);
Route::post('broker-agent/signup/get-code', [AgentApiController::class, 'signupGetCode']);
Route::post('broker-agent/signup/verify-code', [AgentApiController::class, 'signupVerifyCode']);
Route::post('broker-agent/signup/register', [AgentApiController::class, 'signupRegister']);
Route::get('broker-agent/agentregistrationquestionlist', [AgentApiController::class, 'agentregistrationquestionlist']);
Route::get('broker-agent/agenttermsconditions', [AgentApiController::class, 'agenttermsconditions']);




