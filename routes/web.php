<?php

use App\Http\Controllers\admin\TaxFederalController;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdminFrontQuoteController;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\HomeController; 

use App\Http\Controllers\customerss\CustomerDashboardController;

use App\Http\Controllers\admin\AdminProfileController;

use App\Http\Controllers\admin\AdminWorkstatusController;

use App\Http\Controllers\admin\HiringController;

use App\Http\Controllers\admin\AdminCandidateApplicationController;

use App\Http\Controllers\admin\AdminEmployeeController;

use App\Http\Controllers\admin\LeaveappController;

use App\Http\Controllers\admin\AdminInsuranceController;

use App\Http\Controllers\admin\AdminAgentInquiryController;

use App\Http\Controllers\admin\AdminagentLeadprospactController;

use App\Http\Controllers\admin\AdminAgentAgencyController;

use App\Http\Controllers\admin\AdminAgentController;

use App\Http\Controllers\admin\AdminCustomerInquiryController;

use App\Http\Controllers\admin\AdminLeadprospactController;

use App\Http\Controllers\admin\AdminCustomerRegistrationController;

use App\Http\Controllers\admin\AdminCustomerController;

use App\Http\Controllers\admin\AdmintasksController;

use App\Http\Controllers\admin\AppointmentController;

use App\Http\Controllers\admin\MessageController;

use App\Http\Controllers\CommonRequestController;

use App\Http\Controllers\admin\AdminUploadListController;

use App\Http\Controllers\admin\GeneralledgerController;

use App\Http\Controllers\admin\ReportController;

use App\Http\Controllers\admin\AccountcodeController;

use App\Http\Controllers\admin\AdminQuoteController;

use App\Http\Controllers\admin\AdminPolicyController;

use App\Http\Controllers\admin\AdvertiseController;

use App\Http\Controllers\admin\AdminWhoweareController; 

use App\Http\Controllers\admin\BannedEmailController;

use App\Http\Controllers\admin\EmailController;

use App\Http\Controllers\admin\EmailsenderinfoController;

use App\Http\Controllers\admin\HolidaysController;

use App\Http\Controllers\admin\BranchController;

use App\Http\Controllers\admin\PositionController;

use App\Http\Controllers\admin\RulesController;

use App\Http\Controllers\admin\TermsAgreementController;

use App\Http\Controllers\admin\StateController;

use App\Http\Controllers\admin\CountyController;

use App\Http\Controllers\admin\AdminCountryController;

use App\Http\Controllers\admin\AdminProductBond;

use App\Http\Controllers\admin\PricingCommercialController;

use App\Http\Controllers\admin\PersonalmembershipController;

use App\Http\Controllers\admin\BothcomandpermemController;

use App\Http\Controllers\admin\ResidentialLendorController;

use App\Http\Controllers\admin\AdminLoginDesignController;

use App\Http\Controllers\admin\AdminLoginScreenController;

use App\Http\Controllers\admin\AppointmentWorkTypeController;

use App\Http\Controllers\admin\RatingController;

use App\Http\Controllers\admin\FormsController;

use App\Http\Controllers\admin\SchedulesetupController;

use App\Http\Controllers\admin\GeneralsettingController;

use App\Http\Controllers\admin\ServicetypeController;

use App\Http\Controllers\admin\TimelogoutController;

use App\Http\Controllers\admin\BendemailsetupController;

use App\Http\Controllers\admin\IpaddressController; 

use App\Http\Controllers\admin\WCCodeController;

use App\Http\Controllers\admin\InsurancehistoryController;

use App\Http\Controllers\admin\AgenthistoryController;

use App\Http\Controllers\admin\MemberhistoryController;

use App\Http\Controllers\admin\AdmincontactinquiryController;

use App\Http\Controllers\admin\AdminComplaintController;

use App\Http\Controllers\admin\AdminHowtodoController;

use App\Http\Controllers\admin\ReferanceController;

use App\Http\Controllers\admin\RNDController;

use App\Http\Controllers\admin\HomedateController;

use App\Http\Controllers\admin\StartdateController;

use App\Http\Controllers\admin\CronJobController;

use App\Http\Controllers\admin\BackUpController;

use App\Http\Controllers\admin\AdminUploadController;

use App\Http\Controllers\admin\TaxStateController;

use App\Http\Controllers\admin\AdminStateController;

use App\Http\Controllers\admin\PricingAgencyController;

use App\Http\Controllers\admin\PersonalagencyController;

use App\Http\Controllers\admin\BothcomandperagencyController;

use App\Http\Controllers\admin\BankController;

use App\Http\Controllers\admin\VendorController;

use App\Http\Controllers\CommonController;

use App\Http\Controllers\admin\BrokerLoginScreenController;

use App\Http\Controllers\admin\CustomerLoginScreenController;

use App\Http\Controllers\admin\EmployeeLoginScreenController;

use App\Http\Controllers\admin\AgencyagentLoginScreenController;

use App\Http\Controllers\admin\AggrementController;

use App\Http\Controllers\admin\AdminfaqController;

use App\Http\Controllers\employee\AdminfaqController as EmpAdminfaqController;  

use App\Http\Controllers\AdminFrontAppointmentController;

use App\Http\Controllers\customerss\Auth\CustomerLoginController;

use App\Http\Controllers\customerss\Auth\LoginController as customerLoginControllernew;

use App\Http\Controllers\AdminFrontInsurancecompanyController;

use App\Http\Controllers\employee\Auth\EomployeeLoginController;

use App\Http\Controllers\admin\StateTaxationController;

use App\Http\Controllers\admin\EmployerController;

use App\Http\Controllers\brokeragent\AgentregistrationController;

use App\Http\Controllers\AdminFrontAgentController; 

use App\Http\Controllers\customerss\MemberinquiryController;   

use App\Http\Controllers\customerss\AdminPolicyController as MemberAdminPolicyController;  

use App\Http\Controllers\customerss\QuoteController;  

use App\Http\Controllers\customerss\MembertasksController; 

use App\Http\Controllers\customerss\HowtodoController;  

use App\Http\Controllers\customerss\MemberRNDController;

use App\Http\Controllers\customerss\MemberReferanceController;

use App\Http\Controllers\customerss\AppointmentController as MemberAppointmentController;

use App\Http\Controllers\customerss\CustomerProfileController;

use App\Http\Controllers\customerss\MemberProfileController; 

use App\Http\Controllers\brokeragent\Auth\AgentLoginController;  

use App\Http\Controllers\brokeragent\AgentProfileController;     

use App\Http\Controllers\brokeragent\AgenttasksController;

use App\Http\Controllers\brokeragent\AgentRNDController;

use App\Http\Controllers\brokeragent\AgentReferanceController;

use App\Http\Controllers\brokeragent\AgentAdvertiseController; 

use App\Http\Controllers\brokeragent\AppointmentController as BrokerAppointmentController;

use App\Http\Controllers\brokeragent\AgentDashboardController; 

use App\Http\Controllers\brokeragent\HowtodosController as BrokerHowtodosController;

use App\Http\Controllers\brokeragent\AgentPolicyController as BrokerAgentPolicyController;

use App\Http\Controllers\brokeragent\AdminQuoteController as BrokerAdminQuoteController;

use App\Http\Controllers\brokeragent\Auth\LoginController as agnLoginController;



use App\Http\Controllers\employee\Auth\LoginController as empLoginController;

use App\Http\Controllers\employee\EmployeeDashboardController;

use App\Http\Controllers\customerss\FrontcustomerController;

use App\Http\Controllers\admin\AdminCustomernewmemberController;

use App\Http\Controllers\employee\AdminCustomernewmemberController as empAdminCustomernewmemberController;

use App\Http\Controllers\employee\AdminCustomerInquiryController as empAdminCustomerInquiryController;

use App\Http\Controllers\employee\AdminCustomerController as empAdminCustomerController;

use App\Http\Controllers\employee\EmployeeQuoteController; 

use App\Http\Controllers\employee\EmployeePolicyController; 

use App\Http\Controllers\employee\EmployeecontactinquiryController; 

use App\Http\Controllers\employee\AdminAgentInquiryController as empAdminAgentInquiryController; 

use App\Http\Controllers\employee\AdminAgentController as empAdminAgentController; 



use App\Http\Controllers\employee\EmployeeInsuranceController;

use App\Http\Controllers\employee\EmployeeTaskController;

use App\Http\Controllers\employee\EmployeeProfileController;

use App\Http\Controllers\employee\AdminagentLeadprospactController as empAdminagentLeadprospactController;

use App\Http\Controllers\employee\AdminAgentAgencyController as empAdminAgentAgencyController;

use App\Http\Controllers\employee\AdminLeadprospactController as empAdminLeadprospactController;

use App\Http\Controllers\employee\AdminCustomerRegistrationController as empAdminCustomerRegistrationController;

use App\Http\Controllers\employee\AppointmentController as empAppointmentController;

use App\Http\Controllers\employee\MessageController as empMessageController;

use App\Http\Controllers\employee\EmployeeLeaveappController;

use App\Http\Controllers\employee\AdminUploadListController as empAdminUploadListController;

use App\Http\Controllers\employee\AdminUploadController as empAdminUploadController;

use App\Http\Controllers\employee\GeneralledgerController as empGeneralledgerController;

use App\Http\Controllers\employee\ReportController as empReportController;

use App\Http\Controllers\employee\AccountcodeController as empAccountcodeController;

use App\Http\Controllers\employee\AdvertiseController as empAdvertiseController;

use App\Http\Controllers\employee\AdminWhoweareController as empAdminWhoweareController; 

use App\Http\Controllers\employee\HolidaysController as empHolidaysController;

use App\Http\Controllers\employee\BranchController as empBranchController;

use App\Http\Controllers\employee\PositionController as empPositionController;

use App\Http\Controllers\employee\EmpRulesController;

use App\Http\Controllers\employee\TermsAgreementController as empTermsAgreementController;

use App\Http\Controllers\employee\EmailAccessController;

use App\Http\Controllers\employee\TaxFederalController as empTaxFederalController;

use App\Http\Controllers\employee\StateController as empStateController;

use App\Http\Controllers\employee\AdminCountryController as empAdminCountryController;

use App\Http\Controllers\employee\AdminProductBond as empAdminProductBond;

use App\Http\Controllers\employee\EmpPricingCommercialController;

use App\Http\Controllers\employee\EmpPersonalmembershipController;

use App\Http\Controllers\employee\EmpBothcomandpermemController;

use App\Http\Controllers\employee\ResidentialLendorController as empResidentialLendorController ;

use App\Http\Controllers\employee\AdminLoginDesignController as empAdminLoginDesignController;

use App\Http\Controllers\employee\AppointmentWorkTypeController as empAppointmentWorkTypeController;

use App\Http\Controllers\employee\RatingController as empRatingController;

use App\Http\Controllers\employee\FormsController as empFormsController;

use App\Http\Controllers\employee\SchedulesetupController as empSchedulesetupController;

use App\Http\Controllers\employee\ServicetypeController as empServicetypeController;

use App\Http\Controllers\employee\TimelogoutController as  empTimelogoutController;

use App\Http\Controllers\employee\BendemailsetupController as empBendemailsetupController;

use App\Http\Controllers\employee\WCCodeController as empWCCodeController;

use App\Http\Controllers\employee\InsurancehistoryController as empInsurancehistoryController;

use App\Http\Controllers\employee\AgenthistoryController as empAgenthistoryController;

use App\Http\Controllers\employee\MemberhistoryController as empMemberhistoryController;

use App\Http\Controllers\employee\HowtodosController as empHowtodosController;

use App\Http\Controllers\employee\EmployeeComplaintController;

use App\Http\Controllers\employee\ReferanceController as empReferanceController;

use App\Http\Controllers\employee\RNDController as empRNDController;

use App\Http\Controllers\employee\HomedateController as empHomedateController;

use App\Http\Controllers\employee\CronJobController as empCronJobController;

use App\Http\Controllers\employee\BackUpController as  empBackUpController;

use App\Http\Controllers\employee\BankControlle as empBankControlle;

use App\Http\Controllers\employee\VendorController as empVendorController;

use App\Http\Controllers\employee\EmployerController as empEmployerController;

use App\Http\Controllers\employee\AdminInsuranceQuoteList  as empAdminInsuranceQuoteList;

use App\Http\Controllers\admin\AdminInsuranceQuoteList;

use App\Http\Controllers\employee\StateTaxationController as  empStateTaxationController;

use App\Http\Controllers\employee\AdminStateController as empAdminStateController;

use App\Http\Controllers\employee\TaxStateController as empTaxStateController;

use App\Http\Controllers\employee\AdminCityController as empAdminCityController;

use App\Http\Controllers\employee\EmpPricingAgencyController;

use App\Http\Controllers\employee\EmpPersonalagencyController;

use App\Http\Controllers\employee\EmpBothcomandperagencyController;

use App\Http\Controllers\employee\BankController as empBankController;

use App\Http\Controllers\employee\AdminLoginScreenController as empAdminLoginScreenController;

use App\Http\Controllers\employee\EmployeeLoginScreenController as empEmployeeLoginScreenController;

use App\Http\Controllers\employee\BrokerLoginScreenController as empBrokerLoginScreenController;

use App\Http\Controllers\employee\AgencyagentLoginScreenController as empAgencyagentLoginScreenController;

use App\Http\Controllers\employee\CustomerLoginScreenController as empCustomerLoginScreenController;

use App\Http\Controllers\admin\CommonController as adminCommonController;

use App\Http\Controllers\brokeragent\Auth\LoginController as BrokerLoginController;

use App\Http\Controllers\brokeragent\AgencyagentController;

use App\Http\Middleware\RestrictIp;

use Illuminate\Support\Facades\Artisan;

/* use App\Http\Controllers\admin\RNDController;



 */



/*



|--------------------------------------------------------------------------



| Web Routes



|--------------------------------------------------------------------------



|



| Here is where you can register web routes for your application. These



| routes are loaded by the RouteServiceProvider within a group which



| contains the "web" middleware group. Now create something great!



|



*/





















//Route::middleware([RestrictIp::class])->group(function () {



Route::get('/', function () {



    return view('front2');



});







Route::get('/services', function () {



    return view('services');



});





Route::get('/clear-all-cache', function () {

    Artisan::call('optimize:clear');



    return response()->json([

        'status' => true,

        'message' => 'All Laravel cache cleared successfully.',

    ]);

});



Route::get('/quotation',[AdminFrontQuoteController::class,'quotation']);





Route::get('/getanappointment',[AdminFrontAppointmentController::class,'index']);



Route::get('/insurancecompany',[AdminFrontInsurancecompanyController::class,'index']);



Route::get('/helthservice',[AdminFrontInsurancecompanyController::class,'helthservice']);









Route::get('/employment',[AdminFrontQuoteController::class,'employment']);











Route::get('/register', function () {



    return view('register');



});







Route::get('/contact', function () {



    return view('contact');



});



Route::get('/complaints', function () {



    return view('complaint');



});











Route::get('/agentthank', function () {



    return view('/agentthank');



});







Route::get('/customerthanks', function () {



    return view('/customerthanks');



});



Route::get('/customers/customerlogin', function () {



    return view('/customers/customerlogin');



});







Route::get('/employe', function () {



    return view('Mohan-BA-Admin.employe');



});









Route::get('/Ganesh-Admin/ajax_fetch_notification_data', [HomeController::class,'ajaxFetchNotifications']);

Route::post('/statulist', [HomeController::class,'statulist'])->name('statulist');



Route::get('/Ganesh-Admin/addpasswordhistroy',[AdminProfileController::class,'addpasswordhistroy'])->name('addpasswordhistroy');



Route::get('/Ganesh-Admin/forgetpassword',[LoginController::class,'forgotpassword'])->name('admin.forgotpassword');



Route::get('/Ganesh-Admin/resetpassword/{token}/{email}',[LoginController::class,'resetpasswordform']);



Route::post('/Ganesh-Admin/resetpassword',[LoginController::class,'resetpassword'])->name('admin.resetpassword');



Route::post('/Ganesh-Admin/changepassword', [LoginController::class,'changepassword'])->name('admin.changepassword');



Route::post('/Ganesh-Admin/checksecurityquestions', [LoginController::class,'checksecurityquestions'])->name('admin.checksecurityquestions');



Route::get('/employee/forgetpassword', [empLoginController::class,'forgotpassword'])->name('employee.forgotpassword');



Route::post('/employee/checksecurityquestions', [empLoginController::class,'checksecurityquestions'])->name('employee.checksecurityquestions');



Route::get('/employee/resetpassword/{token}/{email}', [empLoginController::class,'resetpasswordform']);



Route::post('/employee/resetpassword', [empLoginController::class,'resetpassword'])->name('employee.resetpassword');



Route::post('/employee/changepassword', [empLoginController::class,'changepassword'])->name('employee.changepassword');





Route::get('/customers/forgetpassword', [LoginController::class, 'forgotpassword'])->name('customers.forgotpassword');

Route::get('/customers/resetpassword/{token}/{email}', 'customerss\Auth\LoginController@resetpasswordform');



Route::post('/customers/resetpassword', 'customerss\Auth\LoginController@resetpassword')->name('customers.resetpassword');



Route::post('/customers/changepassword', 'customerss\Auth\LoginController@changepassword')->name('customers.changepassword');



Route::post('/customers/checksecurityquestions', 'customerss\Auth\LoginController@checksecurityquestions')->name('customers.checksecurityquestions');







Route::get('/broker-agent/forgetpassword', [BrokerLoginController::class, 'forgotpassword'])->name('brokeragent.forgotpassword');

Route::get('/broker-agent/resetpassword/{token}/{email}', [BrokerLoginController::class, 'resetpasswordform']);

Route::post('/broker-agent/resetpassword', [BrokerLoginController::class, 'resetpassword'])->name('brokeragent.resetpassword');

Route::post('/broker-agent/changepassword', 'brokeragent\Auth\LoginController@changepassword')->name('brokeragent.changepassword');



Route::post('/broker-agent/checksecurityquestions', 'brokeragent\Auth\LoginController@checksecurityquestions')->name('brokeragent.checksecurityquestions');



Route::get('broker-agent/unlock','brokeragent\Auth\LoginController@showUnlockForm');



Route::post('broker-agent/unlock','brokeragent\Auth\LoginController@unlockAgent')->name('brokeragent.unlock');











 Route::post('Ganesh-Admin/adminshareinformation', [AdminProfileController::class,'adminshareinformation'])->name('admin.adminshareinformation');



  Route::post('Ganesh-Admin/adminshareinformationdelete', [AdminProfileController::class,'deleteadminshareinformation'])->name('admin.deleteadminshareinformation');



 Route::get('Ganesh-Admin/getadminshareinformation/{id}', [AdminProfileController::class,'getadminshareinformation'])->name('admin.getadminshareinformation');



 Route::post('Ganesh-Admin/updateadminshareinformation', [AdminProfileController::class,'updateadminshareinformation'])->name('admin.updateadminshareinformation');



 Route::post('Ganesh-Admin/adminshareinformations/{agent}', [AdminAgentController::class,'adminshareinformation'])->name('admin.adminshareinformations');

Route::post('Ganesh-Admin/updateadminshareinformations/{agent}', [AdminAgentController::class,'updateadminshareinformation'])->name('admin.updateadminshareinformations');

  Route::post('Ganesh-Admin/adminshareinformationdeletes/{agent}', [AdminAgentController::class,'deleteadminshareinformation'])->name('admin.deleteadminshareinformations');

Route::post('/deleteCertificate/{agent}',[AdminAgentController::class,'deleteCertificate'])->name('admin.deleteProfileCertis');



Route::patch('Ganesh-Admin/updateadminformationsinfo/{agent}', [AdminAgentController::class,'updateadminformationsinfo'])->name('admin.updateadminformationsinfo');









    /* Quote */



    Route::resource('/', AdminFrontQuoteController::class);



    Route::post('/service.servicesadd',[AdminFrontQuoteController::class,'serviceadd1'])->name('service.servicesadd');



    Route::post('/getcompanylogo',[AdminFrontQuoteController::class,'getcompanylogo'])->name('getcompanylogo');



     Route::post('/getstatusname',[AdminFrontQuoteController::class,'getstatusname'])->name('getstatusname');



    Route::get('/getquote',[AdminFrontQuoteController::class,'getquote']);



    Route::get('/getworktypeemp',[AppointmentController::class,'getworktypeemp'])->name('getworktypeemp');



    Route::get('/getworktypeempagent','brokeragent\AppointmentController@getworktypeemps');



    Route::get('/getworktypeempcust',[MemberAppointmentController::class,'getworktypeempcust']);



    Route::post('/get-subServices', [AppointmentController::class,'getSubType'])->name('getSubServices');

    Route::get('/clientid', [MessageController::class,'clientname12'])->name('clientid');



    Route::get('Ganesh-Admin/getavailabletime',[AppointmentController::class,'getavailabletime']);



    Route::get('customers/getavailabletimec',[MemberAppointmentController::class,'getavailabletimec']);

    

    Route::get('/getavailabletimea','brokeragent\AppointmentController@getavailabletime');



    Route::get('/getquotemember',[AdminFrontQuoteController::class,'getquotemember']);



    Route::get('/checkquoteemail',[AdminFrontQuoteController::class,'checkquoteemail']);



    Route::get('/getBondsubcat',[AdminFrontQuoteController::class,'getBondsubcat']);



    Route::get('/addservice',[AdminFrontQuoteController::class,'addservice']);



    Route::get('/frontservice',[AdminFrontQuoteController::class,'frontservice']);



    Route::post('/companyinfo',[AdminFrontQuoteController::class,'companyinfo']);



    Route::post('/contactinquiry',[AdminFrontQuoteController::class,'contactinquiry']);



    Route::post('/complaintinquiry',[AdminFrontQuoteController::class,'complaintinquiry']);

    Route::get('/store2',[AdminFrontQuoteController::class,'store2']);







     Route::get('/checkmemberemail',[AdminFrontQuoteController::class,'checkmemberemail']);



   Route::post('/memadd.registermember',[AdminFrontQuoteController::class,'registermember1'])->name('memadd.registermember');



    Route::get('/check-email-unique',[AdminFrontQuoteController::class,'checkemailunique'])->name('check-email-unique');



    Route::get('/subcategoryajax',[AdminFrontQuoteController::class,'subcategoryajax'])->name('subcategoryajax');

    

    



   Route::post('/memservice.memservicesadd',[AdminFrontQuoteController::class,'memserviceadd1'])->name('memservice.memservicesadd');









   Route::resource('/customerthank', AdminFrontQuoteController::class);



    Route::post('/qoutAvailability',[AdminFrontQuoteController::class,'checkemailAvailability']);



    Route::get('/getQuoteres',[AdminQuoteController::class,'getquote']);



    Route::get('/getbustype',[AdminFrontQuoteController::class,'getbustype']);



     Route::get('/getproduct',[AdminQuoteController::class,'getproduct']);



    Route::post('/getquotedata',[AdminQuoteController::class,'getquotedata']);

   

    Route::post('/getbonddata',[AdminQuoteController::class,'getbonddata']);



    Route::post('/getaggdata',[AdminAgentController::class,'getaggdata']);





     Route::get('/gettermsagreement',[AdminFrontQuoteController::class,'gettermsagreement'])->name('gettermsagreement');







    Route::post('/search',[HomeController::class,'search'])->name('search');



    Route::get('/autocomplete/',[HomeController::class,'autocomplete'])->name('autocomplete');



Auth::routes();



Route::middleware(['auth'])->group(function(){



    



    Route::post('/check_email','ApplyhiringController@checkemailAvailability1');







    Route::post('/qoutAvailability',[AdminFrontQuoteController::class,'checkemailAvailability']);

    



    Route::get('/minus-notes/',[HomeController::class,'minusNotes'])->name('minus-notes');



     Route::get('minus-converation/',[HomeController::class,'minusConversation'])->name('minus-converation');



    Route::get('minus-ratingcompany/',[AdminInsuranceController::class,'minusRatingCompany'])->name('minus-ratingcompany');



    Route::get('/removerelated', [HomeController::class,'removerelateds'])->name('removerelated');



    Route::get('/removeratingcompany', [AdminInsuranceController::class,'removeratingcompany'])->name('removeratingcompany');

    Route::get('/removenotes',[HomeController::class,'removenotes'])->name('removenotes');

    

   

    Route::post('/addRatingCompany',[AdminInsuranceController::class,'addRatingCompany'])->name('addRatingCompany');



    Route::post('/addRequirements',[AdminInsuranceController::class,'addRequirements'])->name('addRequirements');



     Route::post('/addInsApplicationRequirement',[AdminInsuranceController::class,'addInsApplicationRequirement'])->name('addInsApplicationRequirement');

     Route::post('/notesrelateds',[HomeController::class,'notesrelateds'])->name('notesrelateds');



    Route::post('Ganesh-Admin/profession',[VendorController::class,'profession'])->name('profile.profession');



     Route::post('/update-profession', [VendorController::class,'updateprofession'])->name('profession-update');





    Route::get('Ganesh-Admin/professionDelete', [VendorController::class,'professionDelete'])->name('profile.professionDelete');





        Route::get('admind/adminagentdelete', [AdminProfileController::class,'adminagentdelete'])->name('admind.adminagentdelete');

    Route::get('admind/admindelete/{id}', [AdminProfileController::class,'admindelete'])->name('admind.admindelete');

Route::get('admind1/admindelete1/{id}', [AdminProfileController::class,'admindelete1'])->name('admind1.admindelete1');





 

    Route::get('bank/adminbankdelete/{id}', [AdminProfileController::class,'adminbankdelete'])->name('bank.adminbankdelete');

    Route::get('bank/checkduplicationroutingnumber/{routingnumber}', [BankController::class,'checkduplicationroutingnumber'])->name('bank.checkduplicationroutingnumber');



    Route::get('card/admincarddelete/{id}', [AdminProfileController::class,'admincarddelete'])->name('card.admincarddelete');

        Route::get('note/notedelete/{id}', [AdminProfileController::class,'notedelete'])->name('note.notedelete');



        Route::get('/getAdmincertificate',[AdminProfileController::class,'getAdmincertificate']);



     Route::get('/getAdminaoi',[AdminProfileController::class,'getAdminaoi']);

    Route::get('/getadminformation',[AdminWorkstatusController::class,'getadminformation']);

    Route::get('/pgettransferdata',[AdminWorkstatusController::class,'gettransferdata']);



    Route::get('/getadminformation2',[AdminWorkstatusController::class,'getadminformation2']);

    Route::get('statef/statefdelete/{id}', [TaxFederalController::class,'statefaddelete'])->name('statef.statefdelete');

    



    /* Admin Onchnage Type of Entity */



    /* Route::get('/faderal','admin\AdminProfileController@getfaderal');



    Route::get('/getfaderalsss','admin\AdminProfileController@getfaderalss'); */



    /* Route::get('/getform','admin\AdminProfileController@getform1'); */



    Route::get('/getcontrol',[AdminProfileController::class,'getcontrol1']);



   Route::get('/getimage',[AdminProfileController::class,'getimages']);



    /*admin notes in profile */



   Route::post('/add-notes',[AdminProfileController::class,'addNotes'])->name('addNotes');



    Route::post('/add-workstatusnotes',[AdminWorkstatusController::class,'addWorkstatusNotes'])->name('addWorkstatusNotes');

    Route::post('/editAdminNotesheet',[AdminProfileController::class,'editAdminNotesheet'])->name('editAdminNotesheet');

    Route::post('/deleteAdminNotesheet/{id}',[AdminProfileController::class,'deleteAdminNotesheet'])->name('deleteAdminNotesheet');

        Route::post('/updateAdminNotesheet',[AdminProfileController::class,'updateAdminNotesheet'])->name('updateAdminNotesheet');

    /*admin banking in profile */



    Route::post('/add-banking',[AdminProfileController::class,'addBanking'])->name('addBanking');



  Route::post('/editAdminBanking',[AdminProfileController::class,'editAdminBanking'])->name('editAdminBanking');

    Route::post('/updateAdminBanking',[AdminProfileController::class,'updateAdminBanking'])->name('updateAdminBanking');

    Route::get('/deleteAdminBanking/{id}',[AdminProfileController::class,'deleteAdminBanking'])->name('deleteAdminBanking');

    /*admin credit-card in profile */



    Route::post('/add-credit-card',[AdminProfileController::class,'addCreditCard'])->name('addCreditCard');

        Route::post('/editAdminCreditCard',[AdminProfileController::class,'editAdminCreditCard'])->name('editAdminCreditCard');

    Route::post('/updateAdminCreditCard',[AdminProfileController::class,'updateAdminCreditCard'])->name('updateAdminCreditCard');

    Route::post('/deleteAdminCreditCard/{id}',[AdminProfileController::class,'deleteAdminCreditCard'])->name('deleteAdminCreditCard');

    /*admin loan in profile */



    Route::post('/add-loan',[AdminProfileController::class,'addLoan'])->name('addLoan');

    Route::post('/editAdminloan',[AdminProfileController::class,'editAdminloan'])->name('editAdminloan');

    Route::post('/updateAdminLoan',[AdminProfileController::class,'updateAdminLoan'])->name('updateAdminLoan');

    Route::post('/deleteAdminLoan/{id}',[AdminProfileController::class,'deleteAdminLoan'])->name('deleteAdminLoan');

    Route::get('/updateaprofileagent',[AdminProfileController::class,'updateaprofileagent'])->name('updateaprofileagent');

    Route::post('/addInsLicenseInfo',[AdminInsuranceController::class,'addInsLicenseInfo'])->name('insurance.addInsLicenseInfo'); 

     

    Route::post('/addInsagreement',[AdminInsuranceController::class,'addInsagreement'])->name('insurance.addInsagreement');





    Route::get('/getBranch1',[AdminEmployeeController::class,'getbranch1']);





    /* Employee Admin */



    Route::get('empind/employeedelete/{id}', [AdminEmployeeController::class,'employeedelete'])->name('empind.employeedelete');



    Route::get('emppay/employeepay/{id}',[AdminEmployeeController::class,'employeepay'] )->name('emppay.employeepay');



     Route::post('/emailValidation',[AdminEmployeeController::class,'emailValidation'])->name('employee.emailValidation');



   Route::post('/employeeUniqueIDValidation',[AdminEmployeeController::class,'uniqueIDValidation'])->name('employee.uniqueIDValidation');



    



    



    Route::post('/addcoversationsheet_emp',[AdminEmployeeController::class,'addcoversationsheet'])->name('addcoversationsheet_emp');



    Route::post('/deletenotesheet/{id}',[AdminEmployeeController::class,'deletenotesheet'])->name('deletenotesheet');

    Route::post('/deletenotesheetemp/{id}',[AdminEmployeeController::class,'deletenotesheetemp'])->name('deletenotesheetemp');

   Route::post('/deletenotesheets/{id}',[AdminInsuranceController::class,'deletenotesheet'])->name('admin.deletenotesheets'); 



     Route::post('/updatecoversationsheet',[AdminEmployeeController::class,'updatecoversationsheet'])->name('updatecoversationsheet');

    

    Route::post('/editcovObligee',[AdminEmployeeController::class,'editcovObligee'])->name('editcovObligee');



    Route::post('/updatenotesheet',[AdminEmployeeController::class,'updatenotesheet'])->name('updatenotesheet');



Route::post('/updatecoversationsheetedit',[AdminEmployeeController::class,'updatecoversationsheetedit'])->name('updatecoversationsheetedit');

    Route::post('/updatecoversationsheet_ico',[AdminInsuranceController::class,'updatecoversationsheet'])->name('updatecoversationsheet_ico');



    Route::post('/addcoversationsheet_ico',[AdminInsuranceController::class,'addcoversationsheet'])->name('addcoversationsheet_ico');



    Route::post('/deletecoversationsheet_ico/{id}',[AdminInsuranceController::class,'deletecoversationsheet'])->name('deletecoversationsheet_ico');



    Route::post('/deletecoversationsheet_ico/{id}',[AdminInsuranceController::class,'deletecoversationsheet'])->name('deletecoversationsheet_ico');



    Route::post('/agentEmailValidation',[AdminAgentController::class,'agentEmailValidation'])->name('agent.emailValidation');



    Route::post('/uniqueIDValidation',[AdminAgentController::class,'uniqueIDValidation'])->name('agent.uniqueIDValidation');



    Route::post('/deletesoscerti',[AdminAgentController::class,'deletesoscerti'])->name('agent.deletesoscerti');



  



    



     Route::get('contactus/bannedcontact/{id}/{cid}/{email}', [AdmincontactinquiryController::class,'bannedcontact'])->name('contactus.bannedcontact');

    Route::post('/updateInsLicenseInfo',[AdminInsuranceController::class,'updateInsLicenseInfo'])->name('updateInsLicenseInfo');

















    /* Insurance */



     Route::post('/adddepartment',[AdminInsuranceController::class,'adddepartment'])->name('adddepartment');

    Route::post('/addposition',[AdminInsuranceController::class,'addposition'])->name('addposition');

     Route::post('/addcommisionrate',[AdminInsuranceController::class,'addcommisionrate'])->name('addcommisionrate');

     Route::get('/get-commission-rate',[AdminInsuranceController::class,'getcommissionrate'])->name('getcommissionrate');



   Route::post('/deletedepartment',[AdminInsuranceController::class,'deletedepartment'])->name('deletedepartment');

   Route::post('/deleteposition',[AdminInsuranceController::class,'deleteposition'])->name('deleteposition'); 

     Route::post('/updatedepartment',[AdminInsuranceController::class,'updatedepartment'])->name('updatedepartment');

    Route::post('/updateposition',[AdminInsuranceController::class,'updateposition'])->name('updateposition');

Route::post('/insuranceEmailValidation',[AdminInsuranceController::class,'emailValidation'])->name('insurance.emailValidation');



    Route::post('/saveInsuranceProduct',[AdminInsuranceController::class,'saveInsuranceProduct'])->name('insurance.product.save');



    Route::post('/saveInsuranceLife',[AdminInsuranceController::class,'saveInsuranceLife'])->name('insurance.life.save');



    Route::post('/saveInsuranceBond',[AdminInsuranceController::class,'saveInsuranceBond'])->name('insurance.bond.save');



    Route::post('/saveInsuranceHelth',[AdminInsuranceController::class,'saveInsuranceHelth'])->name('insurance.helth.save');



    Route::post('/saveInsuranceAnnuity',[AdminInsuranceController::class,'saveInsuranceAnnuity'])->name('insurance.annuity.save');



    Route::post('/deleteInsuranceProduct',[AdminInsuranceController::class,'deleteInsuranceProduct'])->name('deleteInsuranceProduct');



    Route::post('/deleteInsuranceBond/{id}',[AdminInsuranceController::class,'deleteInsuranceBond'])->name('deleteInsuranceBond');



    Route::post('/deleteInsurancehelth/{id}',[AdminInsuranceController::class,'deleteInsurancehelth'])->name('deleteInsurancehelth');



    Route::post('/saveStateInsuranceProduct',[AdminInsuranceController::class,'saveStateInsuranceProduct'])->name('insurance.product-state.save');





    /* Insurance contact information */

    /* Customer */

 

    



   



    Route::post('/customerEmailValidation',[AdminCustomerController::class,'customerEmailValidation'])->name('customer.emailValidation');



    /* Add New Product Admin*/

   Route::get('review1/removebond', [AdminInsuranceController::class,'removebond2'])->name('removebond.removebond1');

Route::get('review1/removebond', [AdminProductBond::class,'removebond2'])->name('removebond.removebond1');

      Route::get('review1/removebondname', [AdminProductBond::class,'removebondname'])->name('removebond.removebondname');



    Route::post('/editProductBondInfo',[AdminProductBond::class,'editProductBondInfo'])->name('editProductBondInfo');

   Route::post('/updateProductBondInfo',[AdminProductBond::class,'updateProductBondInfo'])->name('adminupdateProductBondInfo');

        Route::post('/updateProductBondcategory',[AdminProductBond::class,'updateProductBondcategory'])->name('updateProductBondcategory');

    Route::post('/updateProductBond',[AdminProductBond::class,'updateProductBond'])->name('updateProductBond');



    Route::get('/getRequest',[AdminProductBond::class,'getcategory']);



    /* Admin Tax State */



    Route::get('getcount',[AdminProfileController::class,'getcounty2']);



    Route::get('getcountycod',[AdminProfileController::class,'getcountycode2']);



 /* Agent Dashboard */





       Route::get('/logout', [LoginController::class,'logout'])->name('Ganesh.logout');

     Route::get('/gethowtododocument',[AdminHowtodoController::class,'gethowtododocument']);

    Route::get('/gethowtodosdocument',[empHowtodosController::class,'gethowtododocument']);



    Route::prefix('Ganesh-Admin')->group(function() { 



        Route::get('/clear-cache', function() {



    $exitCode = Artisan::call('optimize:clear');

});

  Route::middleware(['auth:web'])->group(function () {



        Route::resource('/adminrequest',CommonRequestController::class);



        Route::resource('/servicetype',ServicetypeController::class);

        Route::resource('/insurancehistory',InsurancehistoryController::class);

        Route::resource('/agenthistory',AgenthistoryController::class);



        Route::resource('/memberhistory',MemberhistoryController::class);



        Route::resource('/generalledger',GeneralledgerController::class);

        Route::resource('/report',ReportController::class);

        Route::resource('/accountcode',AccountcodeController::class,);



        Route::post('/ajax/storeSupervisor',[AccountcodeController::class,'storeSupervisor'])->name('ajax.storeSupervisor');

       Route::get('/supervisor/edit/{id}', [AccountcodeController::class, 'editsuperedit'])->name('supervisor.edit');



       Route::post('/ajax/updateSupervisor',[AccountcodeController::class,'updateSupervisor'])->name('ajax.updateSupervisor');

       Route::delete('/Supervisor-delete/{id}', [AccountcodeController::class,'Supervisordelete'])->name('Supervisor.delete');

      Route::post('/branchaccount',[AccountcodeController::class,'branchaccount'])->name('branchaccount');

      Route::post('/account-types/{id}', [AccountcodeController::class, 'branchtypeupdate'])->name('branchtype.update');

      Route::delete('/account-types/{id}', [AccountcodeController::class, 'branchdestroy'])->name('branchtype.delete');

      Route::post('/typeaccount',[AccountcodeController::class,'typeaccount'])->name('typeaccount');

      Route::post('/accounttype/{id}', [AccountcodeController::class, 'accounttypeupdate'])->name('accounttype.update');

      Route::delete('/type-account/{id}', [AccountcodeController::class, 'deleteAccountType'])->name('accounttype.delete');

      Route::post('/productaccount',[AccountcodeController::class,'productaccount'])->name('productaccount');

      Route::post('/product-types/{id}', [AccountcodeController::class, 'producttypeupdate'])->name('producttype.update');

      Route::delete('/type-product/{id}', [AccountcodeController::class, 'deleteproductType'])->name('producttype.delete');

      

        Route::resource('/pricingCommercial',PricingCommercialController::class);

        Route::get('editpricingcommmem',[PricingCommercialController::class,'editpricingcommmem'])->name('editpricingcommmem');

        Route::post('updatepricingcommmem',[PricingCommercialController::class,'updatepricingcommmem'])->name('updatepricingcommmem');



        Route::resource('/pricingCommercialagencydue',PricingAgencyController::class);



       Route::get('editpricingcomagency',[PricingAgencyController::class,'editpricingcomagency'])->name('editpricingcomagency');

         Route::post('updatepricingcommagency',[PricingAgencyController::class,'updatepricingcommagency'])->name('updatepricingcommagency');



        Route::resource('/bothcomandper',BothcomandpermemController::class,);

        Route::get('editbothcomandpermem',[BothcomandpermemController::class,'editbothcomandpermem'])->name('editbothcomandpermem');

        Route::post('updatebothcomandpermem',[BothcomandpermemController::class,'updatebothcomandpermem'])->name('updatebothcomandpermem');



        Route::resource('/bothcomandperagencydue',BothcomandperagencyController::class);



        Route::get('editbothcomandperagency',[BothcomandperagencyController::class,'editbothcomandperagency'])->name('editbothcomandperagency');

        Route::post('updatebothcomandperagency',[BothcomandperagencyController::class,'updatebothcomandperagency'])->name('updatebothcomandperagency');



        Route::resource('/personalmembership',PersonalmembershipController::class);







        Route::resource('/personalagency',PersonalagencyController::class);

        Route::get('getpesonalmebership',[PersonalmembershipController::class,'getpesonalmebership'])->name('getpesonalmebership');

        

        Route::post('/updatepersonalmembership',[PersonalmembershipController::class,'updatepersonalmembership'])->name('updatepersonalmembership');



       Route::get('getpesonalagency',[PersonalagencyController::class,'getpesonalagency'])->name('getpesonalagency');

       Route::post('/updatepersonalagency',[PersonalagencyController::class,'updatepersonalagency'])->name('updatepersonalagency');

        



          Route::post('Ganesh-Admin/addRequest',[CommonRequestController::class,'addRequest'])->name('Ganesh-Admin.addRequest');

          Route::post('/editRequest',[CommonRequestController::class,'editRequest'])->name('editRequest');





        Route::post('/updateRequest',[CommonRequestController::class,'updateRequest'])->name('updateRequest');

        });



        

    Route::post('/deleteMemberContactInfo/{id}',[AdminCustomerController::class,'deleteMemberContactInfo'])->name('deleteMemberContactInfo');



    Route::post('/updatememberContactInfo',[AdminCustomerController::class,'updateContactInfo'])->name('admin.updatememberContactInfo'); 



         Route::resource('/bannedemail',BannedEmailController::class);



        Route::resource('/rating',RatingController::class);



        Route::resource('/forms',FormsController::class);

        Route::get('form/Addforms',[FormsController::class,'addform'])->name('addform');



        Route::get('Editforms/{id}',[FormsController::class,'Editform'])->name('Editform');

    Route::post('aggrement/update-aggrement', [FormsController::class,'updateaggrement'])->name('aggrement-type');

    Route::post('/aggrement/type',[FormsController::class,'addagrementtype'])->name('agrement.type');

   Route::post('/aggrement/delete_aggtype',[FormsController::class,'delete_aggtype'])->name('aggrement.delete_aggtype');

  Route::post('/add-aggrement', [FormsController::class,'addaggrement'])->name('aggrement.add');

   Route::post('/delete-aggrement',[FormsController::class,'deleteaggrement'])->name('aggrement.delete');

  Route::post('/get-aggrement', [FormsController::class,'getaggrement'])->name('aggrement.get');



    Route::post('/add-sub-agree', [AggrementController::class,'addsubtype'])->name('subtype.add'); 

   Route::post('/delete-sub-agree',[AggrementController::class,'deletesubtype'])->name('subtype.delete'); 

   Route::post('/get-sub-agree', [AggrementController::class,'getsubtype'])->name('subtype.get'); 

         Route::post('/update-sub-agree', [AggrementController::class,'updatesubtype'])->name('subtype-trans');  

        Route::resource('/empforms', empFormsController::class); 



        Route::resource('/epricingcommercial','employee\PricingCommercialController');



       



        



        Route::resource('/wccode',WCCodeController::class);

        Route::resource('/Referance',ReferanceController::class);



        Route::resource('/cronjob',CronJobController::class);



        Route::resource('/backup',BackUpController::class);



        /* Route::get('/Email_Phone/create', function () {



            return view('/Mohan-BA-Admin/Email_Phone/create');



        }); */

        Route::resource('/Email_Phone','admin\EmailtelephoneController');

        Route::resource('/businesstype','BusinessTypeContoller');

        Route::resource('/Homepagedate',HomedateController::class);

        Route::resource('/rnd',RNDController::class);



        Route::post('wccode/checkDuplication',[WCCodeController::class,'checkDuplication'])->name('wccode.checkDuplication');



        Route::post('wccode/checkDuplication1',[WCCodeController::class,'checkDuplication1'])->name('wccode.checkDuplication1');



        Route::post('/editFormInfo',[FormsController::class,'editFormInfo'])->name('editFormInfo');





        Route::post('/formUpdate',[FormsController::class,'Update'])->name('formUpdate');



        Route::post('/editWCCodeInfo',[WCCodeController::class,'editWCCodeInfo'])->name('editWCCodeInfo');



        Route::resource('/quote', AdminQuoteController::class); 

        Route::post('/quotebond/storebond', [AdminQuoteController::class,'storebond'])->name('quotebond.storebond');



        Route::resource('/policy', AdminPolicyController::class);  



        Route::get('/dashboard', [HomeController::class,'index'])->name('/Mohan-BA-Admin/dashboard');



        Route::post('/addcoversationsheet',[HomeController::class,'addcoversationsheet'])->name('addcoversationsheet');



        Route::post('/addnotesrelated',[HomeController::class,'addnotesrelated'])->name('addnotesrelated');



        Route::post('/addnotesrelatedinlice',[HomeController::class,'addnotesrelatedinlice'])->name('addnotesrelatedinlice');



         Route::post('/addAgreement',[HomeController::class,'addAgreement'])->name('addAgreement');

         Route::post('/addeandoinsadd',[HomeController::class,'addeandoinsadd'])->name('addeandoinsadd');

          Route::post('/editeandoinsedit',[HomeController::class,'editeandoinsedit'])->name('editeandoinsedit');



    

    Route::post('/updateeandoins',[HomeController::class,'updateeandoins'])->name('updateeandoins');

    Route::post('/eandoinsdelete/{id}', [HomeController::class,'eandoinsdelete'])->name('eandoinsdelete');





       Route::post('/addagentliceadd',[HomeController::class,'addagentliceadd'])->name('addagentliceadd');

        Route::post('/editagentliceedit',[HomeController::class,'editagentliceedit'])->name('editagentliceedit');



         Route::get('/updatearalatednamessheet',[HomeController::class,'updatearalatednamessheet'])->name('updatearalatednamessheet');

          Route::get('/updatearalatednamesnote',[HomeController::class,'updatearalatednamesnote'])->name('updatearalatednamesnote');

         Route::post('/updateagreement',[HomeController::class,'updateagreement'])->name('updateagreement');



        Route::post('/insurancelidestroy/{id}',[HomeController::class,'insurancelidestroy'])->name('insurancelidestroy');





        Route::post('/Agreementdestroy/{id}',[HomeController::class,'Agreementdestroy'])->name('Agreementdestroy');



        Route::post('/agentremovelice/{id}',[HomeController::class,'agentremovelice'])->name('agentremovelice');

        



        Route::post('/updatecoversationsheeteditagent',[HomeController::class,'updatecoversationsheeteditagent'])->name('updatecoversationsheeteditagent');



       Route::get('/appointments/getAppointmenta', [AppointmentController::class,'getAppointment']);



        /* Route::get('/Email_Phone/create', function () {



            return view('/Mohan-BA-Admin/Email_Phone/create');



        }); */



        Route::resource('/adminappointment', AppointmentController::class );



        Route::resource('/Emailsenderinfo',EmailsenderinfoController::class);

       Route::get('/Emailsenderinfo',[EmailsenderinfoController::class,'index'])->name('emailsenderinfo.index');

      Route::get('/emailsenderinfo/create',[EmailsenderinfoController::class,'create'])->name('emailsenderinfo.create');

       Route::post('/emailsenderinfo/store',[EmailsenderinfoController::class,'store'])->name('emailsenderinfo.store');



         Route::resource('/profile', AdminProfileController::class);

        Route::post('/profile/updateCompanyInfo/{id}', [AdminProfileController::class,'updateCompanyInfo'])->name('adminprofile.updateCompanyInfo');

       Route::post('/profile/updateContactInfo/{id}', [AdminProfileController::class,'updateContactInfo'])->name('adminprofile.updateContactInfo');

        Route::post('/profile/updateSecurityInfo/{id}', [AdminProfileController::class,'updateSecurityInfo'])->name('adminprofile.updateSecurityInfo');

        Route::post('/profile/updateFormationInfo/{id}', [AdminProfileController::class,'updateFormationInfo'])->name('adminprofile.updateFormationInfo');



        Route::post('/profile/updateLicenceInfo/{id}',[AdminProfileController::class,'updateLicenceInfo'])->name('adminprofile.updateLicenceInfo');

        Route::post('/profile/updateBankingInfo/{id}', [AdminProfileController::class,'updateBankingInfo'])->name('adminprofile.updateBankingInfo');

        Route::post('/profile/updateTaxationInfo/{id}', [AdminProfileController::class,'updateTaxationInfo'])->name('adminprofile.updateTaxationInfo');

       Route::post('/profile/updateOtherInfo/{id}', [AdminProfileController::class,'updateOtherInfo'])->name('adminprofile.updateOtherInfo');



        Route::post('/profile/{id}', [AdminProfileController::class,'update']); 

   



        Route::post('/profile?tab={id}', [AdminProfileController::class,'profile'])->name('profile');



        Route::get('/workstatus', [AdminWorkstatusController::class,'index'])->name('workstatus');

        Route::get('/deleteCertificate', [AdminProfileController::class,'deleteCertificate'])->name('deleteProfileCerti');



        Route::post('/wordstatus/save-renewal-record', [AdminWorkstatusController::class,'saveRenewalRecord'])->name('saveRenewalRecord');



        /* Route::get('/wordstatus/delete-renewal-record/{id}', 'admin\AdminWorkstatusController@deleteRenewalRecord')->name('deleteRenewalRecord'); */

        Route::get('deleteRenewalRecord/{id}', [AdminWorkstatusController::class,'deleteRenewalRecord'])->name('deleteRenewalRecord');



        Route::get('/workstatus/delete-workstatus-note', [AdminWorkstatusController::class,'deleteWorkstatusNote'])->name('deleteWorkstatusNote');



        /* Admin Setup Section */



        Route::resource('/position',PositionController::class); 



        Route::resource('/branch',BranchController::class);



        Route::post('/addbrachtype', [BranchController::class,'branchtype'])->name('branchtype');



        Route::get('/removebrachtype',[BranchController::class,'removebrachtype'])->name('removebrachtype');



       Route::post('updatebranch',  [BranchController::class,'updatebranch'])->name('updatebranch');



        Route::resource('/appointment_worktype',AppointmentWorkTypeController::class);

        Route::resource('/otherpage','admin\OtherpageController'); 



         Route::get('/applyemployee',[AdminEmployeeController::class,'applyindex']);

       Route::post('employee/addtax_witholding/{id}', [AdminEmployeeController::class,'addtax_witholding'])->name('employee.addtax_witholding');

                Route::post('employee/addcoversationsheet',[HomeController::class,'addcoversationsheet'])->name('employe.addcoversationsheet');



        Route::get('/employee/ajax_fetch_notification_data1', [HomeController::class,'ajaxFetchNotification']);  



        Route::post('employee/updatecoversationsheet',[AdminEmployeeController::class,'updatecoversationsheet'])->name('employee.updatecoversationsheet');







       Route::get('employee/empwhlock/{id}', [AdminEmployeeController::class,'empwhlock'])->name('empwh.empwhlock');



        Route::get('employee/empwhunlock/{id}', [AdminEmployeeController::class,'empwhunlock'])->name('empwh.empwhunlock');

      

         Route::post('/employee/{id}',[AdminEmployeeController::class,'update'])->name('employee.update');

        Route::post('/employee/updateemail/{id}',[AdminEmployeeController::class,'updateemail'])->name('employee.updateemail');

        



        Route::get('/employee/review-delete',[AdminEmployeeController::class,'deleteEmployeeReview'])->name('deleteEmployeeReview');

    

        Route::resource('/advertise',AdvertiseController::class); 





         Route::post('/advertiseupdate/{id}',[AdvertiseController::class,'update'])->name('advertise.custom_update');

        /* Control Admin */



        Route::resource('/control','admin\ControlController');







        /* Login Froms Admin */



       Route::resource('/setup',AdminLoginDesignController::class);

        Route::resource('/admin',AdminLoginScreenController::class);

       Route::resource('/setupemployee',EmployeeLoginScreenController::class);

       Route::resource('/broker',BrokerLoginScreenController::class);

       Route::resource('/agencyagent',AgencyagentLoginScreenController::class);

       Route::post('/adminupdateagencyagent/{id}',[AgencyagentLoginScreenController::class,'update'])->name('agencyagent.updateagencyagent');



       Route::resource('/setupcustomers',CustomerLoginScreenController::class);



       Route::post('/adminupdatebraker/{id}',[BrokerLoginScreenController::class,'update'])->name('admin.updatebraker');



      Route::post('/adminupdatecustomer/{id}',[empCustomerLoginScreenController::class,'update'])->name('admin.updatecustomer');





        /*Bank Controller*/

        Route::resource('/bank', BankController::class);

        Route::post('/addcoversationsheetemp',[BankController::class,'addcoversationsheet'])->name('addcoversationsheetemp');



        Route::post('/add-bank-boftype', [BankController::class,'addbanktype'])->name('bank.add');

       Route::post('/delete-bank-boftype', [BankController::class,'deletebusinesstype'])->name('bank.delete');



       /* Route::post('/get-bank-boftype', 'admin\BankController@getbusinesstype')->name('bank.get'); */

          Route::post('/update-bank-btype', [BankController::class,'updatebusinesstype'])->name('bank-update');



       Route::post('bankingsetup/addorupdatecontact',[BankController::class,'addorupdatecontact'])->name('bankingsetup.addorupdatecontact');



       Route::delete('/bankingsetupdelete/{id}',[BankController::class,'bankingsetupdelete'])->name('bankingsetup.bankingsetupdelete');



        Route::delete('/vendorsetupdelete/{id}', [VendorController::class,'vendorsetupdelete'])->name('admin.vendorsetup.delete');



        Route::delete('/othersetup/{id}',[BankController::class,'othersetup'])->name('othersetup.delete');



      Route::post('bank/updatenote',[BankController::class,'updatenotes'])->name('bank.updatenote');

       Route::get('bankingsetup/getcontactdata', [BankController::class,'getcontactdata'])->name('bankingsetup.getcontactdata');



         Route::resource('/vendor',VendorController::class);





        /* Route::post('/addcoversationsheetvendor','admin\VendorController@addcoversationsheet')->name('addcoversationsheetvendor'); */

        Route::resource('/residentialLendor',ResidentialLendorController::class);

        Route::resource('/employer',EmployerController::class);

        Route::resource('/language','admin\languagecontroller');



        Route::post('/add-business-type', 'BusinessTypeContoller@addBusinessType')->name('businesstype.add'); 

        /* Route::post('/delete-business-type', 'BusinessTypeContoller@deleteBusinessType')->name('businesstype.delete'); */



         Route::post('/add-business-othertype', 'BusinessTypeContoller@addBusinessTypeother')->name('businesstypeother.add'); 

         Route::post('/update-business-othertype',  'BusinessTypeContoller@otherupdate')->name('update-business-othertype');

         Route::post('/delete-business-othertype', 'BusinessTypeContoller@deleteBusinessType')->name('businessothertype.delete');



        Route::post('/get-business-options', 'BusinessTypeContoller@getBusinessOptions')->name('businesstype.get');

        Route::post('/update-business-type',  'BusinessTypeContoller@update')->name('update-business-type');

       



         Route::post('/add-vendor-boftype', [VendorController::class,'addvendortype'])->name('vendor.add');

        Route::post('/delete-vendor-boftype', [VendorController::class,'deletevendortype'])->name('vendor.delete');

        Route::post('/get-vendor-boftype', [VendorController::class,'getvendortype'])->name('vendor.get');

        Route::post('/update-vendor-btype',  [VendorController::class,'updatevendortype'])->name('vendor-update');

        Route::post('/add-vendor-softype', [VendorController::class,'addvendorstype'])->name('vendors.add');

        Route::post('/delete-vendor-softype', [VendorController::class,'deletevendorstype'])->name('vendors.delete');

        Route::post('/get-vendor-softype',  [VendorController::class,'getvendorstype'])->name('vendors.get');

        Route::post('/update-vendor-stype',  [VendorController::class,'updatevendorstype'])->name('vendors-update');



        Route::post('vendor/addorupdatecontact', [CommonController::class,'addorupdate_vendor_contactinfo'])->name('vendor.addorupdate_vendor_contactinfo');

        Route::post('/vendor/updateproduct', [ResidentialLendorController::class,'updateproduct'])->name('update.product');



          Route::post('updatecoversation', [CommonController::class,'updatecoversation'])->name('common.updatecoversation');

        Route::post('updatenote', [CommonController::class,'updatenotes'])->name('common.updatenote');

          Route::get('utilities/removeutilities', [VendorController::class,'removeutilitiess'])->name('removeutilities.removeutilitiess');

         Route::get('insurance_company/removeinsurance', [VendorController::class,'removeinsurances'])->name('removeinsurance.removeinsurances');

         Route::get('utilities/removebusiness', [VendorController::class,'removebusinesss'])->name('removebusiness.removebusinesss');

         Route::post('Ganesh-Admin/utilities',[VendorController::class,'utilitiess'])->name('utilities.utilitiess'); 



        Route::post('Ganesh-Admin/insurances',[VendorController::class,'insurances'])->name('insurance.insurances'); 

       Route::post('Ganesh-Admin/product',[VendorController::class,'productss'])->name('product.productss');



      Route::get('products/removeproduct', [VendorController::class,'removeproducts'])->name('removeproduct.removeproducts');  

     Route::get('position/removeposition', [VendorController::class,'removepositions'])->name('removeposition.removepositions');



         Route::get('teams/removeteam', [VendorController::class,'removeteams'])->name('removeteam.removeteams');

         



 

       Route::post('/is_federalId_available', [EmployerController::class,'isFederalIDAvailable'])->name('check-by-federalId');

         Route::post('/add-industry-oftype', [EmployerController::class,'addindustrytype'])->name('industry.add');

         Route::post('/delete-industry-oftype',[EmployerController::class,'deleteindustrytype'])->name('industry.delete');

        Route::post('/get-industry-oftype', [EmployerController::class,'getindustrytype'])->name('industry.get');

        Route::post('/update-industry-type',  [EmployerController::class,'updateindustrytype'])->name('industry-update');



   

          Route::post('/add-employee-softype',   [EmployerController::class,'addemployeetype'])->name('employee.add');

        Route::post('/delete-employee-softype',   [EmployerController::class,'deleteemployeetype'])->name('employee.delete');

        Route::post('/get-employee-softype',  [EmployerController::class,'getemployeetype'])->name('employee.get');

        Route::post('/update-employee-stype',    [EmployerController::class,'updateemployeetype'])->name('employee-update');



        Route::post('/lender',[ResidentialLendorController::class,'addlendertype'])->name('lender.addlendertype');

         Route::get('lender/removeaddlendertype', [ResidentialLendorController::class,'removeaddlendertype'])->name('lender.removeaddlendertype');

       Route::post('/lenderproduct',[ResidentialLendorController::class,'addlenderproduct'])->name('lender.addlenderproduct');

        Route::get('lender/removeaddlenderproduct', [ResidentialLendorController::class,'removeaddlenderproduct'])->name('lender.removeaddlenderproduct');



        Route::post('/add-business-oftype', 'admin\ResidentialcustomerController@addbusinesstype')->name('business.add');

        Route::post('/delete-business-oftype', 'admin\ResidentialcustomerController@deletebusinesstype')->name('business.delete');

        Route::post('/get-business-oftype', 'admin\ResidentialcustomerController@getbusinesstype')->name('business.get');

        Route::post('/update-businessof-type',  'admin\ResidentialcustomerController@updatebusinesstype')->name('business-update');

       Route::post('residentialLendor/addupdatenotes', [ResidentialLendorController::class,'add_update_adminnotes'])->name('other.add_update_adminnotes');

        Route::get('residentialLendor/getadmin_note', [ResidentialLendorController::class,'getadmin_note'])->name('other.getadmin_note');

       Route::get('/residentialLendor/admin_note_delete/{id}/{cid}', [ResidentialLendorController::class,'admin_note_delete'])->name('other.admin_note_delete');

        Route::post('residentialLendor/addorupdatecontact', [CommonController::class,'addorupdate_lender_contactinfo'])->name('residentialLendor.addorupdate_lender_contactinfo');





       Route::get('residentialcustomer/getadmin_note', 'admin\ResidentialcustomerController@getadmin_note')->name('res.getadmin_note');

        Route::get('/residentialcustomer/admin_note_delete/{id}/{cid}', ['as' => 'res.admin_note_delete', 'uses' => 'admin\ResidentialcustomerController@admin_note_delete']);



    

        /*Terms & conditions Controller*/



         Route::post('/termsagreement/addpanelnames',[TermsAgreementController::class,'addpanelname'])->name('addpanelnames');

       Route::post('updatelist',  [TermsAgreementController::class,'updatelist'])->name('updatelist');

       Route::get('termsagreement/deletepanelname',[TermsAgreementController::class,'deletepanelname'])->name('deletepanelname');

        Route::resource('/termsagreement',TermsAgreementController::class);



        Route::resource('/employee',AdminEmployeeController::class);



        Route::resource('/hiring',HiringController::class);



        /* Agent Admin */





        Route::resource('/agent', AdminAgentController::class);

        Route::post('/agent/duestatus', [AdminAgentController::class,'duestatus'])->name('agent.dueupdate');



        Route::post('/editAgentContactInfo',[AdminAgentController::class,'editAgentContactInfo'])->name('editAgentContactInfo');



       Route::post('/deleteAgentContactInfo/{id}',[AdminAgentController::class,'deleteAgentContactInfo'])->name('deleteAgentContactInfo');

        Route::post('/agentadddelete/{id}',[AdminAgentController::class,'agentadddelete'])->name('agentadd.destroy');



        Route::post('/addagentContactInfo',[AdminAgentController::class,'o'])->name('agent.addagentContactInfo');



        Route::post('/updateagentContactInfo',[AdminAgentController::class,'updateagentContactInfo'])->name('agent.updateagentContactInfo');



        Route::post('/agent/{id}',[AdminAgentController::class,'update'])->name('agent.update');



         Route::post('/uploadlicense/{id}',[AdminAgentController::class,'uploadlicense'])->name('uploadlicense');



        Route::post('/agent/updateemail/{id}',[AdminAgentController::class,'updateemail'])->name('agent.updateemail');



        Route::resource('/contact', AdmincontactinquiryController::class);



        Route::resource('complaints','admin\ComplaintsController');



        Route::get('contacts/store2','admin\ContactShowController@store2'); 



        Route::get('complaints/store2','admin\ComplaintsController@store2');  



       Route::post('/inquirydestroy/{id}', [AdmincontactinquiryController::class,'inquirydestroy'])->name('inquiry.destroy');



        Route::resource('/leave',LeaveappController::class);

         Route::resource('/insurance', AdminInsuranceController::class);

     

        Route::post('/insurance/{id}',[AdminInsuranceController::class,'update'])->name('insurance.update');



        Route::get('/insurance/product_list', [AdminInsuranceController::class,'product_list'])->name('insurance.product_list');



        /* Insurance Quote Add From Admin */



        Route::resource('/insurancequote',AdminInsuranceQuoteList::class);



         Route::resource('/customer', AdminCustomerController::class);



        Route::post('/customer/duestatus', [AdminCustomerController::class,'duestatus'])->name('customers.dueupdate');



        Route::resource('/customerinquiry', AdminCustomerInquiryController::class);

          Route::resource('/customernewmember', AdminCustomernewmemberController::class);



          Route::resource('/member_registration', AdminCustomerRegistrationController::class);

        Route::resource('/agentinquiry', AdminAgentInquiryController::class);

     Route::resource('/agent_agency_registration', AdminAgentAgencyController::class);



        Route::post('/customer/{id}',[AdminCustomerController::class,'update'])->name('customer.update');





         /* Agent Lead prospect */

         Route::get('agentleadprospact', [AdminagentLeadprospactController::class,'index']);

        Route::get('/add-agentLeadprospact',[AdminagentLeadprospactController::class,'create'])->name('addagentLeadprospact');

        Route::post('/storeagentLeadprospact',[AdminagentLeadprospactController::class,'store'])->name('storeagentLeadprospact');

        Route::get('/agentLeadprospactedit/{id}',[AdminagentLeadprospactController::class,'edit'])->name('agentLeadprospactedit');



         Route::post('/agentupdate/{id}',[AdminagentLeadprospactController::class,'update'])->name('agentupdate');

        Route::get('/agentLeadprospactdestroy/{id}', [AdminagentLeadprospactController::class,'agentLeadprospactdestroy'])->name('agentLeadprospactdestroy');



         Route::post('/productagentupdate/{id}',[AdminagentLeadprospactController::class,'productagentupdate'])->name('productagentupdate');

         /* Lead prospect */

        Route::get('leadprospact', [AdminLeadprospactController::class,'index']);



       Route::get('/add-Leadprospact',[AdminLeadprospactController::class,'create'])->name('addLeadprospact');

       Route::post('/storeLeadprospact',[AdminLeadprospactController::class,'store'])->name('storeLeadprospact'); 

       Route::get('/Leadprospactedit/{id}',[AdminLeadprospactController::class,'edit'])->name('Leadprospactedit');



        Route::post('/update/{id}',[AdminLeadprospactController::class,'update'])->name('leadprospect.update');

      Route::post('/productupdate/{id}',[AdminLeadprospactController::class,'productupdate'])->name('productupdate');

    Route::get('/Leadprospact/{id}', [AdminLeadprospactController::class,'Leadprospactdestroy'])->name('Leadprospactdestroy');

        /* howtodo for Admin */



        



        Route::resource('/complaint', AdminComplaintController::class); 



        Route::get('/tempcomplaint', [AdminComplaintController::class,'tempcomplaint'])->name('tempcomplaint');

        Route::delete('/tempcomplaintdelete/{complaintsId}', [AdminComplaintController::class,'tempcomplaintdelete'])->name('tempcomplaintdelete');



        Route::get('/tempcontact', [AdminComplaintController::class,'tempcontact'])->name('tempcontact');

        Route::delete('/tempcontactdelete/{contactsId}', [AdminComplaintController::class,'tempcontactdelete'])->name('tempcontactdelete');



        Route::post('/move-data', [AdminComplaintController::class,'movedatacontact'])->name('contact-movedata');



         Route::post('/movecomp-data',  [AdminComplaintController::class,'movedatacomplaint'])->name('contact-movedatacomplaint');



        Route::resource('/candidateapplication', AdminCandidateApplicationController::class);

        Route::resource('/howtodo',AdminHowtodoController::class);



        Route::post('/howtodo_add_form',[AdminHowtodoController::class,'howtodo_add_form'])->name('howtodo_add_form');



         Route::get('/howtodo1/howtododelete/{id}', [AdminHowtodoController::class,'howtodo11delete'])->name('howtodo1.howtododelete');



         Route::resource('/faq', AdminfaqController::class);



         Route::resource('/Timelogout', TimelogoutController::class);



         Route::resource('/Bendemailsetup', BendemailsetupController::class);



         Route::resource('/ipaddress', IpaddressController::class);



         

        /* Task for Admin*/





        Route::resource('/admintask',AdmintasksController::class);

        Route::resource('/schedulesetup',SchedulesetupController::class);

        Route::resource('/generalsetting',GeneralsettingController::class);

       Route::post('/generalsettingsecound/{id}',[GeneralsettingController::class,'generalsettingsecound'])->name('generalsettingsecound');



       Route::post('Ganesh-Admin/updatealignment', [GeneralsettingController::class,'updatealignment'])->name('updatealignment');

       Route::post('Ganesh-Admin/updatealignmentusaamount',[GeneralsettingController::class,'updatealignmentusaamount'])->name('updatealignmentusaamount');

       Route::post('Ganesh-Admin/updatealignmentusazipcode',[GeneralsettingController::class,'updatealignmentusazipcode'])->name('updatealignmentusazipcode'); 

      Route::post('Ganesh-Admin/updatealignmentusaTelephone', [GeneralsettingController::class,'updatealignmentusaTelephone'])->name('updatealignmentusaTelephone');

       Route::post('Ganesh-Admin/updatealignmentind', [GeneralsettingController::class,'updatealignmentind'])->name('updatealignmentind');

        Route::post('Ganesh-Admin/updatealignmentindamount', [GeneralsettingController::class,'updatealignmentindamount'])->name('updatealignmentindamount');

       Route::post('Ganesh-Admin/updatealignmentindzipcode', [GeneralsettingController::class,'updatealignmentindzipcode'])->name('updatealignmentindzipcode');

       Route::post('Ganesh-Admin/updatealignmentindTelephone', [GeneralsettingController::class,'updatealignmentindTelephone'])->name('updatealignmentindTelephone');



        Route::get('/deletequoteaddress/{id}', 'AdminProductBond@destroy');

        Route::post('/typeofbonds',[AdminProductBond::class,'typeofbonds'])->name('typeofbonds.bonds');



       Route::post('/typeofbondsname',[AdminProductBond::class,'typeofbondsname'])->name('typeofbondsname.bondsname');



        Route::post('/quotebondaddress',[AdminProductBond::class,'typeofbondsname_address'])->name('typeofbondsname.bondsname_address');



        Route::post('/relatedname',[AdminProductBond::class,'relatedname'])->name('relatedname');



       Route::post('/updateObligeeeditdetails',[AdminEmployeeController::class,'updateObligeeeditdetails'])->name('updateObligeeeditdetails'); 

        Route::post('/typeofedit/{id}',[AdminProductBond::class,'typeofedit'])->name('typeofedit.bonds');



        Route::get('/quote-address', [AdminProductBond::class,'destroyaddrees'])->name('quote-address.destroy');



       Route::get('/quote/destroyaddrees', [AdminProductBond::class,'destroyaddrees'])->name('quote.destroyaddrees');



      Route::get('/product/deletesubcategory', [AdminProductBond::class,'deletesubcategory'])->name('product.deletesubcategory');



      Route::get('/product/statename', [AdminProductBond::class,'statename'])->name('product.statename');



        Route::get('/product/stateNameEdit', [AdminProductBond::class,'stateNameEdit'])->name('product.stateNameEdit');



       Route::get('/product/deletecategory', [AdminProductBond::class,'deletecategory'])->name('adminproduct.deletecategory');

        



        Route::get('/product/deletecategoryhelth', [AdminProductBond::class,'deletecategoryhelth'])->name('product.deleteAcategoryhelth');

        



        Route::get('/product/deleteproduct', [AdminProductBond::class,'deleteproduct'])->name('product.deleteproduct');





        Route::resource('/product', AdminProductBond::class);



        Route::resource('/country', AdminCountryController::class);



         Route::resource('/state', AdminStateController::class);



        Route::resource('/city', 'admin\AdminCityController');







        Route::resource('/taxstate',TaxStateController::class);







        Route::post('/addCity',[AdminCountryController::class,'addCity'])->name('country.addCity');



         Route::post('/editCityInfo',[AdminCountryController::class,'editCityInfo'])->name('country.editCityInfo');



              Route::post('/updateCityInfo',[AdminCountryController::class,'updateCityInfo'])->name('country.updateCityInfo');



        Route::post('/deleteCityInfo/{id}',[AdminCountryController::class,'deleteCityInfo'])->name('country.deleteCityInfo');



        Route::post('/period',[AdminProductBond::class,'period1'])->name('period.periods');



        Route::post('/productnameValidation',[AdminProductBond::class,'productnameValidation'])->name('adminproduct.productnameValidation');



        Route::post('/product-edit',[AdminProductBond::class,'productCommercialEdit'])->name('product.commercial-edit');



         Route::post('/period1admin',[AdminProductBond::class,'period3'])->name('period1.periodssadmin');



        Route::post('/periodadmin',[AdminProductBond::class,'period6'])->name('period.periodssadmin');



         Route::post('/add_industry',[AdminProductBond::class,'add_industry'])->name('add_industry.addtitle');



         Route::post('/add_industry_type',[AdminProductBond::class,'add_industry_type'])->name('add_industry.addtitletype');



       Route::post('/industrynameValidation',[AdminProductBond::class,'industrynameValidation'])->name('product.industrynameValidation');



        /* Who We Are From Admin */



        Route::resource('/whoweare',AdminWhoweareController::class);



        /* Admin Setup Forms */



        Route::resource('/states',StateController::class);



        Route::resource('/county',CountyController::class);



       Route::resource('/taxations',StateTaxationController::class);

        Route::post('/add-typeoftaxation-pay', [StateTaxationController::class,'addtypeoftaxation'])->name('typeoftaxation.add');

      Route::post('/delete-typeoftaxation-pay', [StateTaxationController::class,'deletetypeoftaxation'])->name('typeoftaxation.delete');

       Route::post('/get-typeoftaxation-pay', [StateTaxationController::class,'gettypeoftaxation'] )->name('typeoftaxation.get');

       Route::post('/update-typeoftaxation-pay', [StateTaxationController::class,'updatetypeoftaxation'])->name('typeoftaxation-update');



         Route::resource('/taxfederals',TaxFederalController::class);

 Route::post('Ganesh-Admin/typeof',[TaxFederalController::class,'entityies'])->name('typeof.typeofentitys');

       /*  Route::get('taxfederal/removetypeofentity', ['as' => 'removetypeofentity.removetypeofentity134', 'uses' => 'admin\TaxFederalController@removetypeofentity1']); */



        Route::get('/removetypeofentity134', [TaxFederalController::class, 'removetypeofentity1'])->name('removetypeofentity.removetypeofentity134');





/* add_social_security_tax*/



Route::post('taxfederal/add_social_security_tax/{id}', [TaxFederalController::class,'add_social_security_tax'])->name('add_social_security_tax');



Route::get('/getsocial_security_tax',[TaxFederalController::class,'getsocial_security_tax'])->name('getsocial_security_tax');



Route::get('taxfederal/social_security_delete/{id}', [TaxFederalController::class,'social_security_delete'])->name('social_security_delete');



/*add_madicare_tax */







Route::post('taxfederal/add_madicare_tax/{id}', [TaxFederalController::class,'add_madicare_tax'])->name('add_madicare_tax');



Route::get('/getmadicare_tax',[TaxFederalController::class,'getmadicare_tax'])->name('getmadicare_tax');



Route::get('taxfederal/madicare_tax_delete/{id}', [TaxFederalController::class,'madicare_tax_delete'])->name('madicare_tax_delete');





/* End  Madicare Tax*/



Route::get('taxfederal/managestatetax/{id}', [TaxFederalController::class,'managestatetax'])->name('taxfederal.managestatetaxx');



Route::get('taxfederal/editstatetax/{id}/{sid}', [TaxFederalController::class,'editstatetax'])->name('taxfederal.editstatetaax');



Route::get('taxfederal/create_stateauthority/{id}', [TaxFederalController::class,'create_stateauthority'])->name('taxfederal.create_stateauthoritys');



Route::post('taxfederal/state_authority_store', [TaxFederalController::class,'state_authority_store'])->name('taxfederal.state_authoritys_store');





Route::post('taxfederal/updatestatetax/{id}', [TaxFederalController::class,'updatestatetax'])->name('taxfederal.updatestatetaax');





Route::get('taxfederal/taxfederaldelete/{id}/{businessid}', [TaxFederalController::class,'taxfederaldelete'])->name('taxfederal.taxfederaldelete');



Route::get('taxfederal/taxfederaldeletepay/{id}', [TaxFederalController::class,'taxfederaldeletepay'])->name('taxfederal.taxfederaldeletepay');



Route::get('taxfederal/delete_state_authority/{id}/{federalid}', [TaxFederalController::class,'delete_state_authority'])->name('taxfederal.delete_states_authority');



        Route::resource('/holidays',HolidaysController::class);







        Route::resource('/task','admin\TaskController');



        



        Route::resource('/message',MessageController::class);



         Route::get('/messageout', [MessageController::class,'getmessageout'] );



        /* Admin Upload PDF Forms */



        Route::resource('/adminupload',AdminUploadController::class);





        /* Admin Upload */



        Route::resource('/upload',AdminUploadListController::class);





        /* Admin Rules/Resposibilty  */



          Route::resource('/rules',RulesController::class);  



    });







});

Route::get('/Agentcode',[AgentregistrationController::class,'agent_getthecode']);





    /* Agent Dashboard */



    Route::prefix('broker-agent')->group(function() {

        

        Route::resource('/agenthowtodos',BrokerHowtodosController::class);

        Route::get('/howtodoscreate',[BrokerHowtodosController::class,'create'])->name('broker-agent.howtodoscreate');

        Route::resource('/agentfaq', 'brokeragent\AgentfaqController');

         Route::resource('appointmentss', BrokerAppointmentController::class);

        Route::resource('agenttask', AgenttasksController::class);

         Route::resource('howtodos', BrokerHowtodosController::class);

        Route::resource('/messagess','brokeragent\MessageController');

        Route::post('/howtodos', [BrokerHowtodosController::class, 'store'])->name('broker-agent.howtodostore');

        Route::get('/howtodoedit/{id}', [BrokerHowtodosController::class, 'edit'])->name('howtodoedit');

        Route::post('/howtodoupdate/{id}', [BrokerHowtodosController::class, 'update'])->name('howtodoupdate');

        Route::resource('agentprofile', AgentProfileController::class);

        Route::resource('/agentcomplaint', 'brokeragent\AgentComplaintController');

        Route::get('/brokergetAppointment', [BrokerAppointmentController::class,'brokergetAppointment']);

        Route::get('/getagenthowtododocument','brokeragent\HowtodosController@getagenthowtododocument');

        Route::post('/relatednamesagent','brokeragent\AgentDashboardController@relatednamesagent')->name('relatednamesagent');

        Route::post('/notrelatednamesagent','brokeragent\AgentDashboardController@notrelatednamesagent')->name('notrelatednamesagent');

        Route::post('/get-subbServices', 'brokeragent\AppointmentController@getbSubType')->name('getbSubServices');

        Route::get('/getbworktypeemp','brokeragent\AppointmentController@getbworktypeemp');

        Route::get('/appointments/getAppointmentb', 'brokeragent\AppointmentController@getbAppointment');

        Route::resource('agentemployee', 'brokeragent\MemberEmployeeController');

        Route::resource('agentcompany', 'brokeragent\MemberInsuranceController');

         Route::resource('agentrefrence', AgentReferanceController::class);

        Route::resource('agentrnd', AgentRNDController::class);

        Route::get('/messageout', ['uses' => 'brokeragent\MessageController@getmessageout']);

        Route::resource('agentadvertise', AgentAdvertiseController::class);



        

        Route::post('/agentadvertise/{agentadvertise}', [AgentAdvertiseController::class, 'update'])->name('agentadvertise.update');

        Route::post('/updatecoversationsheet_ico1','brokeragent\MemberInsuranceController@updatecoversationsheet_ico1')->name('updatecoversationsheet_ico1');

        Route::post('/deletecoversationsheet_ico1/{id}','brokeragent\MemberInsuranceController@deletecoversationsheet')->name('deletecoversationsheet_ico1');

        Route::post('/editcoversationsheet1','brokeragent\MemberInsuranceController@editcoversationsheet')->name('editcoversationsheets');

        Route::post('/addagentcoversationsheet','brokeragent\MemberInsuranceController@addcoversationsheet')->name('addagentcoversationsheet');

        Route::post('/updateagentcoversationsheet','brokeragent\MemberInsuranceController@updatecoversationsheet1')->name('updateagentcoversationsheet');

        Route::resource('/agentemailaccess','brokeragent\EmailAccessController');

        

        Route::post('/addInsQuestionInfo2','brokeragent\MemberInsuranceController@addInsQuestionInfo2')->name('agent.addInsQuestionInfo2');

        Route::post('/deleteInsQuestionInfo2/{id}','brokeragent\MemberInsuranceController@deleteInsQuestionInfo2')->name('deleteInsQuestionInfo2'); 

        Route::post('/editInsQuestionInfo1','brokeragent\MemberInsuranceController@editInsQuestionInfo2')->name('agent.editInsQuestionInfo1'); 

        Route::post('/updateInsQuestionInfo2','brokeragent\MemberInsuranceController@updateInsQuestionInfo2')->name('updateInsQuestionInfo2');

        

        Route::post('/addInsQuestionInfoup2','brokeragent\MemberInsuranceController@addInsQuestionInfoup2')->name('agent.addInsQuestionInfoup2');

        Route::post('/deleteInsQuestionInfoup2/{id}','brokeragent\MemberInsuranceController@deleteInsQuestionInfoup2')->name('agentcompany.deleteInsQuestionInfoup2');

        Route::post('/editInsQuestionInfoup2','brokeragent\MemberInsuranceController@editInsQuestionInfoup2')->name('editInsQuestionInfoup2');

        Route::post('/updateInsQuestionInfoup2','brokeragent\MemberInsuranceController@updateInsQuestionInfoup2')->name('updateInsQuestionInfoup2');



            Route::post('/addInsTasktodoInfo2','brokeragent\MemberInsuranceController@addInsTasktodoInfo2')->name('agent.addInsTasktodoInfo2');

            Route::post('/editInsTasktodoInfo2','brokeragent\MemberInsuranceController@editInsTasktodoInfo2')->name('editInsTasktodoInfo2');

            Route::post('/updateInstasktodoInfo2','brokeragent\MemberInsuranceController@updateInstasktodoInfo2')->name('updateInstasktodoInfo2');

            Route::post('/deleteInstasktodoInfo2/{id}','brokeragent\MemberInsuranceController@deleteInstasktodoInfo2')->name('deleteInstasktodoInfo2');



            Route::post('/addInsContactInfo2','brokeragent\AgentInsuranceController@addINSContactInfo2')->name('agent.addInsContactInfo2');

            Route::post('/updateInsContactInfo2','brokeragent\AgentInsuranceController@updateINSContactInfo2')->name('updateInsContactInfo2');

            Route::post('/deleteInsContactInfo2/{id}','brokeragent\AgentInsuranceController@deleteINSContactInfo2')->name('deleteInsContactInfo2');

            Route::post('/editInsContactInfo2','brokeragent\AgentInsuranceController@editINSContactInfo2')->name('editInsContactInfo2');



            Route::post('/addInsLicenseInfo2','brokeragent\AgentInsuranceController@addInsLicenseInfo2')->name('agent.addInsLicenseInfo2');

            Route::post('/editInsLicenseInfo2','brokeragent\AgentInsuranceController@editInsLicenseInfo2')->name('editInsLicenseInfo2');

            Route::post('/updateInsLicenseInfo2','brokeragent\AgentInsuranceController@updateInsLicenseInfo2')->name('updateInsLicenseInfo2');

            Route::post('/deleteInsLicenseInfo2/{id}','brokeragent\AgentInsuranceController@deleteInsLicenseInfo2')->name('deleteInsLicenseInfo2');



            Route::post('/addInsagreement2','brokeragent\AgentInsuranceController@addInsagreement2')->name('brokeragent.addInsagreement2');

            Route::post('/editInsagreement2','brokeragent\AgentInsuranceController@editInsagreement2')->name('editInsagreement2');

           Route::post('/updateInsagreement2','brokeragent\AgentInsuranceController@updateInsagreement2')->name('updateInsagreement2');

        Route::post('/deleteInsQuestionInfoagreement2/{id}','brokeragent\AgentInsuranceController@deleteInsQuestionInfoagreement2')->name('deleteInsQuestionInfoagreement2');



        Route::post('/addInsRatingInfo2','brokeragent\AgentInsuranceController@addInsRatingInfo2')->name('agent.addInsRatingInfo2');

           Route::post('/editInsRatingInfo2','brokeragent\AgentInsuranceController@editInsRatingInfo2')->name('editInsRatingInfo2');

            Route::post('/updateInsRatingInfo2','brokeragent\AgentInsuranceController@updateInsRatingInfo2')->name('updateInsRatingInfo2');

           Route::post('/deleteInsRatingInfo3/{id}','brokeragent\AgentInsuranceController@deleteInsRatingInfo3')->name('deleteInsRatingInfo3');

            



           Route::post('/agentupdatenotesheet','brokeragent\AgentInsuranceController@agentupdatenotesheet')->name('agentagentupdatenotesheet');

           Route::post('/agentdeletenotesheetss/{id}','brokeragent\AgentInsuranceController@agentdeletenotesheets')->name('agentdeletenotesheetss');

           

        Route::post('/deletecoversationsheets/{id}','brokeragent\AgentProfileController@deletecoversationsheet')->name('deletecoversationsheets');

        Route::post('/updatecoversationsheet_ico','brokeragent\AgentInsuranceController@updatecoversationsheet')->name('agent.updatecoversationsheet_icos');

        Route::post('/addcoversationsheet_icos','brokeragent\MemberInsuranceController@addcoversationsheet')->name('agent.addcoversationsheet_icos');

        Route::post('/agentaddInsLicenseInfoagreem','brokeragent\MemberInsuranceController@addInsLicenseInfoagreem')->name('insurance.agentaddInsLicenseInfoagreem');

        Route::post('/agentaddInsagreement','brokeragent\MemberInsuranceController@addInsagreement')->name('insurance.agentaddInsagreement');

        Route::post('/addInsLicenseInfos','brokeragent\MemberInsuranceController@addInsLicenseInfo')->name('insurance.agentaddInsLicenseInfos');

        Route::post('/agentupdateInsagreement','brokeragent\MemberInsuranceController@updateInsagreement')->name('agentupdateInsagreement');

        Route::post('/agentdeleteInsQuestionInfoagreement/{id}','brokeragent\MemberInsuranceController@deleteInsQuestionInfoagreement')->name('agentdeleteInsQuestionInfoagreement');

        Route::post('/deleteInsLicenseInfo/{id}','brokeragent\MemberInsuranceController@deleteInsLicenseInfo')->name('agentdeleteInsLicenseInfo');



        Route::post('/deletecoversationsheetss/{id}','brokeragent\AdminCustomerController@deletecoversationsheet')->name('agent.deletecoversationsheetss');

        

        Route::get('/deleteinsurance', [AdminCustomerController::class,'deleteinsurance'])->name('product.deleteinsurance');



         Route::get('/deleteempinsurance', [empAdminCustomerController::class,'deleteinsurance'])->name('product.empdeleteinsurance');

        Route::post('agentupdatearalatednamessheet/','brokeragent\AgentProfileController@agentupdatearalatednamessheet')->name('agentupdatearalatednamessheet');

        Route::resource('/agentpolicy', BrokerAgentPolicyController::class);

        Route::get('brokerupdatearalatednamessheet/','brokeragent\AgentDashboardController@brokerupdatearalatednamessheet')->name('brokerupdatearalatednamessheet');

        Route::post('brokerupdatearalatednamesnote/','brokeragent\AgentDashboardController@brokerupdatearalatednamesnote')->name('brokerupdatearalatednamesnote');

        Route::get('/removenote/removenotes2', ['as' => 'removenote.removenotes2', 'uses' => 'brokeragent\AgentDashboardController@removenote']);

        Route::get('/removerelated/removerelated3', ['as' => 'removerelated.removerelated3', 'uses' => 'brokeragent\AgentDashboardController@removerelated']);

        Route::post('/addagentnotesheet','brokeragent\MemberInsuranceController@addagentnotesheet')->name('addagentnotesheet');

        Route::post('/updateagentnotesheet','brokeragent\MemberInsuranceController@updateagentnotesheet')->name('updateagentnotesheet');



        Route::post('/updatedetails/{id}', [AgentProfileController::class,'updatedetails'])->name('agent.updatedetails');

        



          Route::post('/agent/update/{id}', [AgentProfileController::class, 'update'])->name('agent.updateagent');



            Route::get('/check_email11',[AdminFrontAgentController::class,'checkemailAvailability11']);



            Route::get('login', [agnLoginController::class,'showLoginForm'])->name('broker-agent.login');

            

            Route::get('inquiry', [AgentregistrationController::class,'showInquiryForm'])->name('broker-agent.inquiry');

             Route::post('inquiry',[AgentregistrationController::class,'submitInquiryForm'] )->name('broker-agent.inquirysubmit');

           Route::post('login',[ agnLoginController::class,'login']); 



            Route::post('logout', [AgentLoginController::class,'logout'])->name('broker-agent.logout');



           Route::get('logout', [AgentLoginController::class,'logout'])->name('broker-agents.logout');





            Route::post('/get-subcServicesbroker', [BrokerAppointmentController::class,'getcSubTypebroker'])->name('getcSubServicesbroker');

            Route::get('/getcworktypeempbroker','brokeragent\AppointmentController@getcworktypeempbroker');

            Route::get('/appointments/getAppointmentcbroker', 'brokeragent\AppointmentController@getcAppointmentbroker');

            Route::get('/clientcidbroker', 'brokeragent\AppointmentController@clientname12')->name('clientcidbroker');

            Route::get('/getcavailabletimebroker','brokeragent\AppointmentController@getcavailabletimebroker');

     



            Route::get('password/reset', 'brokeragent\Auth\AgentForgotPasswordController@showLinkRequestForm')->name('brokeragent.password.request');



            Route::post('password/email', 'brokeragent\Auth\AgentForgotPasswordController@sendResetLinkEmail')->name('brokeragent.password.email');



            Route::get('password/reset/{token}', 'brokeragent\Auth\AgentResetPasswordController@showResetForm')->name('brokeragent.password.reset.token');





            Route::resource('registration', AdminFrontAgentController::class);

              Route::resource('/customeragent', 'brokeragent\AdminCustomerController');



              Route::post('/add-customers','brokeragent\AdminCustomerController@addCustomers')->name('agent.addCustomer');

              Route::get('/agentquote', [BrokerAdminQuoteController::class, 'index'])->name('broker-agent.agentquote');

              Route::get('agentquotecreate', [AdminQuoteController::class, 'create'])->name('brokeragentquote.create');

              Route::post('/quotestorebond/storebond', 'brokeragent\AdminQuoteController@storebond')->name('quotebond.brokeragent');

              /* Route::resource('agentquote', 'brokeragent\AdminQuoteController'); */

              Route::get('/editquote/{id}/edit', [BrokerAdminQuoteController::class, 'edit'])->name('brokerquote.edit');

              Route::match(['put', 'patch'], '/updatequote/{id}', 'brokeragent\AdminQuoteController@update')->name('brokerquote.update');

              Route::delete('/destroyquote/{id}', [\App\Http\Controllers\brokeragent\AdminQuoteController::class, 'destroy'])->name('brokerquote.destroy');

              Route::get('/customeragentcreate', 'brokeragent\AdminCustomerController@create')->name('customeragentcreate');

              Route::post('/agentcustomerstore', 'brokeragent\AdminCustomerController@store')->name('agentcustomer.store');

              Route::post('/agentcustomerupdate/{id}', 'brokeragent\AdminCustomerController@update')->name('agentcustomerupdate');

              Route::post('/updateagentcontactinfos','brokeragent\AdminCustomerController@updateagentcontactinfos')->name('agent.updateagentcontactinfos');

              Route::post('/editMemberContactInfos','brokeragent\AdminCustomerController@editMemberContactInfos')->name('agent.editMemberContactInfos');

              Route::get('/customeragentedit/{id}', 'brokeragent\AdminCustomerController@edit')->name('customeragentedit');

              Route::post('/customeragentdestroy/{id}','brokeragent\AdminCustomerController@destroy')->name('customeragentdestroy');

              Route::post('/deleteagentmemContactInfo/{id}','brokeragent\AdminCustomerController@deleteagentmemContactInfo')->name('deleteagentmemContactInfo');

              



              Route::post('/add-customer-products','brokeragent\AdminCustomerController@addCustomerproducts')->name('agent.addCustomerproducts');

              Route::post('/deleteproductype','brokeragent\AdminCustomerController@deleteproductype')->name('deleteproductype');



              Route::resource('/Agencyagent', AgencyagentController::class);

              Route::get('/agencyagentcreate', [AgencyagentController::class, 'create'])->name('agencyagentcreate');

              Route::post('/agencyagentstore', [AgencyagentController::class, 'store'])->name('agencyagentstore');

              Route::get('/agencyagentedit/{id}', [AgencyagentController::class, 'edit'])->name('agencyagentedit');

              Route::post('/agentdestroyagency/{id}', 'brokeragent\AgencyagentController@agentdestroyagency')->name('agentdestroyagency');



               Route::post('/updatecoversationsheeteditagent','brokeragent\AgencyagentController@updatecoversationsheeteditagent')->name('updatecoversationsheeteditagent');



              Route::post('/addagentliceaddagency', [\App\Http\Controllers\brokeragent\AgencyagentController::class, 'addagentliceaddagency'])->name('addagentliceaddagency');

              Route::post('/agentremovelice/{id}', [AgencyagentController::class, 'agentremovelice'])->name('agentremovelice');

              Route::post('/agentupdateagency/{id}', 'brokeragent\AgencyagentController@agentupdateagency')->name('agentupdateagency');



        



            Route::get('emailValidation', [AdminFrontAgentController::class,'emailValidation'])->name('broker-agent.emailValidation');



            Route::get('contactemailValidation', [AdminFrontAgentController::class,'contactemailValidation'])->name('broker-agent.contactemailValidation');



            Route::get('checkusername', [AdminFrontAgentController::class,'checkusername'])->name('broker-agent.checkusername');

          



              Route::get('broker-agent/dashboard', [AgentDashboardController::class,'index'])->name('broker-agent.agentdashboard');

            



            Route::match(['put', 'patch'], '/updateaprofileadmin','brokeragent\AgentProfileController@updateaprofileadmin')->name('agentprofile.updateaprofileadmin');



             Route::post('/addcoversationsheetsbrokeragent',['as'=>'addcoversationsheetsbrokeragent','uses'=>'brokeragent\AgentProfileController@addcoversationsheetsbrokeragent']);



             Route::get('agentminus-notes/','brokeragent\AgentProfileController@agentminusNotes')->name('agent.minus-notes');

             Route::get('agentminus-converation/','brokeragent\AgentProfileController@agentminusConversation')->name('agent.minus-converation');



              Route::post('/agentaddnotesrelateds',['as'=>'agentaddnotesrelateds','uses'=>'brokeragent\AgentProfileController@agentaddnotesrelateds']);



              Route::post('/agentdeletenotesheet/{id}','brokeragent\AgentProfileController@agentdeletenotesheet')->name('agentdeletenotesheet');



              Route::post('/agentdeletenotesheets/{id}','brokeragent\AdminCustomerController@agentdeletenotesheet')->name('agentdeletenotesheets');

              



             Route::post('/agentupdatecoversationsheetedit','brokeragent\AgentProfileController@agentupdatecoversationsheetedit')->name('agentupdatecoversationsheetedit');



              Route::post('/agentupdatenotesheet','brokeragent\AgentProfileController@agentupdatenotesheet')->name('agentupdatenotesheet');



               



    });



    Route::get('employee/gethowtodosdocument',[empHowtodosController::class,'gethowtodosdocument']);

    



    Route::prefix('employee')->group(function() {

        Route::resource('/emprnd',empRNDController::class);

        Route::resource('/empReferance',empReferanceController::class);

         Route::resource('/empcronjob',empCronJobController::class);

        Route::resource('/empbackup',empBackUpController::class);

        Route::resource('/empforms', empFormsController::class);

       Route::resource('/emphomepagedate',empHomedateController::class);

         Route::resource('/emppricingCommercial',EmpPricingCommercialController::class);

	   Route::get('empeditpricingcommmem',[EmpPricingCommercialController::class,'empeditpricingcommmem'])->name('empeditpricingcommmem');

			Route::post('empupdatepricingcommmem',[EmpPricingCommercialController::class,'empupdatepricingcommmem'])->name('empupdatepricingcommmem');



		Route::resource('/emppricingCommercialagencydue',EmpPricingAgencyController::class);

		 Route::get('empeditpricingcomagency',[EmpPricingAgencyController::class,'empeditpricingcomagency'])->name('empeditpricingcomagency');

  Route::post('empupdatepricingcommagency',[EmpPricingAgencyController::class,'empupdatepricingcommagency'])->name('empupdatepricingcommagency');

     Route::resource('/emppersonalmembership',EmpPersonalmembershipController::class,);

		Route::get('empgetpesonalmebership',[EmpPersonalmembershipController::class,'empgetpesonalmebership'])->name('empgetpesonalmebership');

		Route::post('/empupdatepersonalmembership',[EmpPersonalmembershipController::class,'empupdatepersonalmembership'])->name('empupdatepersonalmembership');



    Route::resource('/emppersonalagency',EmpPersonalagencyController::class);

		Route::get('empgetpesonalagency',[EmpPersonalagencyController::class,'empgetpesonalagency'])->name('empgetpesonalagency');

  Route::post('/empupdatepersonalagency',[EmpPersonalagencyController::class,'empupdatepersonalagency'])->name('empupdatepersonalagency');



        Route::resource('/empbothcomandper',EmpBothcomandpermemController::class);

		Route::get('empeditbothcomandpermem',[EmpBothcomandpermemController::class,'empeditbothcomandpermem'])->name('empeditbothcomandpermem');

    Route::post('empupdatebothcomandpermem',[EmpBothcomandpermemController::class,'empupdatebothcomandpermem'])->name('empupdatebothcomandpermem');



		Route::resource('/empbothcomandperagencydue',EmpBothcomandperagencyController::class);

		Route::get('empeditbothcomandperagency',[EmpBothcomandperagencyController::class,'empeditbothcomandperagency'])->name('empeditbothcomandperagency');

   Route::post('empupdatebothcomandperagency',[EmpBothcomandperagencyController::class,'empupdatebothcomandperagency'])->name('empupdatebothcomandperagency');



       Route::post('empaggrement/update-aggrement',  [empFormsController::class,'empupdateaggrement'])->name('empaggrement-type');

        Route::post('/empaggrement/type',[empFormsController::class,'empaddagrementtype'])->name('empagrement.type');

       Route::post('/empaggrement/delete_aggtype',[empFormsController::class,'empdelete_aggtype'])->name('empaggrement.delete_aggtype');

         Route::post('/empadd-aggrement',[empFormsController::class,'empaddaggrement'])->name('empaggrement.add');

        Route::post('/empdelete-aggrements', [empFormsController::class,'empdeleteaggrement'])->name('empaggrements.delete');



        Route::post('/empget-aggrement', [empFormsController::class,'empgetaggrement'])->name('empaggrement.get');



        Route::post('/empadd-sub-agree', [empFormsController::class,'empaddsubtype'])->name('empsubtype.add');

       Route::post('/empdelete-sub-agree', [empFormsController::class,'empdeletesubtype'])->name('empsubtype.delete');

        Route::post('/empget-sub-agree', [empFormsController::class,'empgetsubtype'])->name('empsubtype.get');

        Route::post('/empupdate-sub-agree',  [empFormsController::class,'empupdatesubtypes'])->name('empsubtype-trans');



       Route::post('/delete-entity', [TaxFederalController::class,'deleteentity'])->name('adminentity.delete');

          Route::post('entity/update-entity',  [TaxFederalController::class,'updateentity'])->name('entity-type');

        Route::resource('/empschedulesetup',empSchedulesetupController::class);

        Route::resource('empfaq', EmpAdminfaqController::class);

        Route::post('getfaq', 'employee\AdminfaqController@getfaq')->name('getfaq');

        Route::post('ajax-action', [EmployeeDashboardController::class,'handleAjaxAction'])->name('employee.ajax-action');

        Route::resource('/emprules','employee\RulesController');



        Route::resource('/empBendemailsetup', empBendemailsetupController::class);

        Route::resource('/empTimelogout', empTimelogoutController::class);



        Route::resource('resposibilty','employee\ResposibiltyController');

         Route::resource('/employeerules',EmpRulesController::class);

        Route::resource('/empservicetype',empServicetypeController::class);

        Route::resource('/empservicetype',empServicetypeController::class);

        Route::resource('/empinsurancehistory',empInsurancehistoryController::class);

         Route::resource('/emphistoryagents',empAgenthistoryController::class);

        Route::resource('/empmemberhistory',empMemberhistoryController::class);

        Route::resource('/empgeneralledger',empGeneralledgerController::class);

        

        Route::resource('/empreport',empReportController::class);

        Route::resource('/empaccountcode',empAccountcodeController::class);

        Route::post('/add-empbusiness-othertype', 'BusinessTypeContoller@addBusinessTypeother')->name('empbusinesstypeother.add'); 

        Route::post('/update-business-othertype',  'BusinessTypeContoller@otherupdate')->name('update-business-othertype');

        Route::post('/empdelete-business-othertype', 'BusinessTypeContoller@deleteBusinessType')->name('empbusinessothertype.delete');



       Route::post('/get-business-options', 'BusinessTypeContoller@getBusinessOptions')->name('businesstype.get');

       Route::post('/empupdate-business-type',  'BusinessTypeContoller@update')->name('empupdate-business-type');



        Route::resource('/empproduct', empAdminProductBond::class);

        

        Route::post('/periods',[empAdminProductBond::class,'period1'])->name('period.periodss');

        Route::post('/productnameValidation',[empAdminProductBond::class,'productnameValidation'])->name('product.productnameValidation');

       Route::post('/product-edit',[empAdminProductBond::class,'productCommercialEdit'])->name('product.commercial-edits');

        Route::post('/period1',[empAdminProductBond::class,'period3'])->name('period1.periodss');

       Route::post('/add_industry',[empAdminProductBond::class,'add_industry'])->name('add_industry.addtitles');



       Route::post('/add_industry_type',[empAdminProductBond::class,'add_industry_type'])->name('add_industry.addtitletypes'); 

       Route::post('/industrynameValidation',[empAdminProductBond::class,'industrynameValidation'])->name('product.industrynameValidation'); 

       Route::get('/product/deleteproduct', [empAdminProductBond::class,'deleteproduct'])->name('product.deleteproducts');



      Route::get('review1/removebond', ['as' => 'removebond.removebond1', 'uses' => 'employee\AdminInsuranceController@removebond2']);

      Route::get('review1/removebond', [empAdminProductBond::class,'removebond2'])->name('removebond.removebond1');

      Route::get('review1/removebondname', [empAdminProductBond::class,'removebondname'])->name('removebond.removebondname');

      Route::post('/editProductBondInfo',[empAdminProductBond::class,'editProductBondInfo'])->name('empeditProductBondInfo');

        Route::post('/updateProductBondInfo',[empAdminProductBond::class,'updateProductBondInfo'])->name('updateProductBondInfo');



       Route::post('/updateProductBondcategory',[empAdminProductBond::class,'updateProductBondcategory'])->name('updateProductBondcategory'); 

      Route::post('/updateProductBond',[empAdminProductBond::class,'updateProductBond'])->name('updateProductBond'); 

      Route::get('/getRequest',[empAdminProductBond::class,'getcategory']);

       Route::get('/product/empstatename', [empAdminProductBond::class,'statename'])->name('product.empstatename');

        Route::get('/product/empstateNameEdit', [empAdminProductBond::class,'stateNameEdit'])->name('product.empstateNameEdit');  

       Route::get('/product/deletecategory', [empAdminProductBond::class,'deletecategory'])->name('product.deletecategory');

      Route::get('/product/deletecategoryhelth', [empAdminProductBond::class,'deletecategoryhelth'])->name('product.deletecategoryhelth');

        Route::resource('/empadvertise',empAdvertiseController::class);

       

        Route::post('/empadvertiseupdate/{id}',[empAdvertiseController::class,'update'])->name('empadvertise.update'); 

       Route::get('minus-converation/',[EmployeeDashboardController::class,'minusConversation'])->name('employee.minus-converation');

        Route::get('minus-notes/',[EmployeeDashboardController::class,'minusNotes'])->name('employee.minus-notes');

         Route::post('addRequirements',[EmployeeInsuranceController::class,'addRequirements'])->name('employee.addRequirements');

          Route::post('/addInsApplicationRequirement',[EmployeeInsuranceController::class,'addInsApplicationRequirement'])->name('employee.addInsApplicationRequirement');

     Route::resource('/messages',empMessageController::class);

        Route::get('/messageout', [empMessageController::class, 'getmessageout']);

        Route::get('/appointment/getAppointment',[empAppointmentController::class,'getAppointment']);

       Route::post('/get-esubServices', [empAppointmentController::class,'geteSubType'])->name('geteSubServices');

        Route::get('/geteavailabletime',[empAppointmentController::class,'geteavailabletime']);

  
       Route::get('/unlock',[EomployeeLoginController::class,'showUnlockForm']);

        Route::post('/unlock',[EomployeeLoginController::class,'unlockEmployee'])->name('employee.unlock');



       Route::post('empupdatecoversation', [CommonController::class,'empupdatecoversation'])->name('empcommon.updatecoversation');

       Route::post('empupdatenote', [CommonController::class,'empupdatenotes'])->name('empcommon.updatenote');



        Route::resource('/empcountry', empAdminCountryController::class);

        Route::resource('/empstate', empAdminStateController::class);



        Route::resource('/empcity', empAdminCityController::class);



      Route::resource('/emptaxstate',empTaxStateController::class);



        Route::post('/editCityInfo',[empAdminCountryController::class,'editCityInfo'])->name('empcountry.editCityInfo');



        Route::post('/updateCityInfo',[empAdminCountryController::class,'updateCityInfo'])->name('empcountry.updateCityInfo');



        Route::post('/deleteCityInfo',[empAdminCountryController::class,'deleteCityInfo'])->name('empcountry.deleteCityInfo');



        Route::resource('/empstates',empStateController::class);



       Route::resource('/taxation',empStateTaxationController::class);



        Route::post('/add-typeoftaxation-pays', [empStateTaxationController::class,'addtypeoftaxation'])->name('typeoftaxations.add');

        Route::post('/delete-typeoftaxation-pays', [empStateTaxationController::class,'deletetypeoftaxation'])->name('typeoftaxations.delete');

        Route::post('/get-typeoftaxation-pays', [empStateTaxationController::class,'gettypeoftaxation'])->name('typeoftaxations.get');

        Route::post('/update-typeoftaxation-pays', [empStateTaxationController::class,'updatetypeoftaxation'])->name('typeoftaxations-update');



        Route::resource('/taxfederal',empTaxFederalController::class);



        Route::resource('/home', EmployeeDashboardController::class);

        Route::post('employee/fetch11', [EmployeeDashboardController::class,'fetch11'])->name('employee.fetch11');

        Route::post('typeof',[empTaxFederalController::class,'entityies'])->name('typeof.typeofentity');



        Route::post('/delete-eempntity', [empTaxFederalController::class,'deleteentity'])->name('empentity.delete');



       Route::post('entity/empupdate-entity',  [empTaxFederalController::class,'updateentity'])->name('empentity-type');



       /*  Route::get('taxfederal/removetypeofentity', ['as' => 'removetypeofentity.removetypeofentity134', 'uses' => 'employee\TaxFederalController@removetypeofentity1']); */



        Route::get('/removetypeofentity134', [TaxFederalController::class, 'removetypeofentity1'])->name('removetypeofentity.removetypeofentity134');





/* add_social_security_tax*/



Route::post('taxfederal/add_social_security_tax/{id}', [empTaxFederalController::class,'add_social_security_tax'])->name('add_social_security_tax');



Route::get('/getsocial_security_tax',[empTaxFederalController::class,'getsocial_security_tax'])->name('getsocial_security_tax');



Route::get('taxfederal/social_security_delete/{id}', [empTaxFederalController::class,'social_security_delete'])->name('social_security_delete');



/*add_madicare_tax */







Route::post('taxfederal/add_madicare_tax/{id}', [empTaxFederalController::class,'add_madicare_tax'])->name('add_madicare_taxs');



Route::get('/getmadicare_tax',[empTaxFederalController::class,'getmadicare_tax'])->name('getmadicare_tax');



Route::get('taxfederal/madicare_tax_delete/{id}', [empTaxFederalController::class,'madicare_tax_delete'])->name('madicare_tax_delete');





/* End  Madicare Tax*/



Route::get('taxfederal/managestatetax/{id}', [empTaxFederalController::class,'managestatetax'])->name('taxfederal.managestatetax');



Route::get('taxfederal/editstatetax/{id}/{sid}', [empTaxFederalController::class,'editstatetax'])->name('taxfederal.editstatetax');



Route::get('taxfederal/create_stateauthority/{id}', [empTaxFederalController::class,'create_stateauthority'])->name('taxfederal.create_stateauthority');



Route::post('taxfederal/state_authority_store', [empTaxFederalController::class,'state_authority_store'])->name('taxfederal.state_authority_store');





Route::post('taxfederal/updatestatetax/{id}', [empTaxFederalController::class,'updatestatetax'])->name('taxfederal.updatestatetax');





Route::get('taxfederal/taxfederaldelete/{id}/{businessid}', [empTaxFederalController::class,'taxfederaldelete'])->name('taxfederal.taxfederaldelete');



Route::get('taxfederal/taxfederaldeletepay/{id}', [empTaxFederalController::class,'taxfederaldeletepay'])->name('taxfederal.taxfederaldeletepay');



Route::get('taxfederal/delete_state_authority/{id}/{federalid}',[empTaxFederalController::class,'delete_state_authority'])->name('taxfederal.delete_state_authority');





            Route::get('logout',[EomployeeLoginController::class,'logout'])->name('employees.logout');



            Route::post('logout', [EomployeeLoginController::class,'logout'])->name('employee.logout');





            Route::get('password/reset', 'employee\Auth\EmployeeForgotPasswordController@showLinkRequestForm')->name('employee.password.request');



            Route::post('password/email', 'employee\Auth\EmployeeForgotPasswordController@sendResetLinkEmail')->name('employee.password.email');



            Route::get('password/reset/{token}', 'employee\Auth\EmployeeResetPasswordController@showResetForm')->name('employee.password.reset.token');



            Route::get('employeedashboard', [EmployeeDashboardController::class,'index'])->name('employee.employeedashboard');

            

            Route::resource('/empwccode',empWCCodeController::class);

            Route::post('/empeditWCCodeInfo',[empWCCodeController::class,'editWCCodeInfo'])->name('empeditWCCodeInfo');

            Route::post('empwccode/checkDuplication',[empWCCodeController::class,'checkDuplication'])->name('empwccode.checkDuplication');

           Route::post('empwccode/checkDuplication1',[empWCCodeController::class,'checkDuplication1'])->name('empwccode.checkDuplication1');

            Route::resource('/empwhoweare',empAdminWhoweareController::class);

            Route::resource('/empholidays',empHolidaysController::class);

            Route::resource('/empbranch',empBranchController::class);

            Route::post('/empaddbrachtype', [empBranchController::class,'empbranchtype'])->name('empbranchtype');

           Route::get('/empremovebrachtype',[empBranchController::class,'empremovebrachtype'])->name('empremovebrachtype');

           Route::post('empupdatebranch',  [empBranchController::class,'empupdatebranch'])->name('empupdatebranch');

           Route::resource('/empposition',empPositionController::class); 

           Route::post('/emptermsagreement/addpanelname',[empTermsAgreementController::class,'addpanelname'])->name('addpanelname');

            Route::get('emptermsagreement/deletepanelname',[empTermsAgreementController::class,'deletepanelname'])->name('empdeletepanelname');

           Route::post('updatelists', [empTermsAgreementController::class,'updatelists'])->name('updatelists'); 

          Route::resource('/emptermsagreement', empTermsAgreementController::class);



            Route::resource('/empsetup',empAdminLoginDesignController::class);

            Route::resource('/empadmin',empAdminLoginScreenController::class);

            Route::resource('/employee-empsetup',empEmployeeLoginScreenController::class);

            Route::resource('/empbroker',empBrokerLoginScreenController::class);

          Route::resource('/empagencyagent',empAgencyagentLoginScreenController::class);



            Route::resource('/emprating',empRatingController::class);



           Route::post('/empadminupdateagencyagent/{id}',[empAgencyagentLoginScreenController::class,'update'])->name('empagencyagent.updateagencyagent');

             Route::resource('/customer-empsetup',empCustomerLoginScreenController::class);



           Route::post('/empupdatebraker/{id}',[empBrokerLoginScreenController::class,'update'])->name('employee.updatebraker');



            Route::post('/adminupdatecustomers/{id}',[empCustomerLoginScreenController::class,'update'])->name('employee.updatecustomer');



            Route::resource('/empresidentialLendor',empResidentialLendorController::class);

            Route::resource('/empbank', empBankController::class);

            Route::post('/add-etitle', [empBankController::class,'addtitle'])->name('etitle.add');

            Route::post('/delete-etitle',[empBankController::class,'deletetitle'])->name('etitle.delete');

            Route::post('/get-etitle',[empBankController::class,'gettitle'])->name('etitle.get');

            Route::post('/update-etitle', [empBankController::class,'updatetitle'])->name('etitle-update');



            Route::resource('/empvendor',empVendorController::class);



           Route::post('/empadd-bank-boftype', [empBankController::class,'addbanktype'])->name('empbank.add');

           Route::post('/empdelete-bank-boftype', [empBankController::class,'deletebusinesstype'])->name('empbank.delete');

          Route::post('/update-bank-btype', [empBankController::class,'updatebusinesstype'])->name('empbank-update');

          Route::post('bankingsetup/addorupdatecontact', [empBankController::class,'addorupdatecontact'])->name('empbankingsetup.addorupdatecontact');  

         Route::delete('/bankingsetupdelete/{id}', [empBankController::class,'bankingsetupdelete'])->name('bankingsetup.empbankingsetupdelete');    

         Route::delete('/vendorsetupdelete/{id}',[empVendorController::class,'vendorsetupdelete'])->name('vendorsetup.delete');  

            Route::delete('/empothersetup/{id}',[empBankController::class,'othersetup'])->name('empothersetup.delete');

           Route::post('empbank/updatenote', [empBankController::class,'updatenotes'])->name('empbank.updatenote'); 

          Route::get('empbankingsetup/getcontactdata', [empBankController::class,'getcontactdata'])->name('empbankingsetup.getcontactdata');

          Route::get('empclientsetup/conversationdelete/{id}', [empBankController::class,'conversationdelete'])->name('empclientsetup.conversationdelete');



               Route::post('/add-empvendor-boftype', [empVendorController::class,'addvendortype'])->name('empvendor.add');

        Route::post('/delete-empvendor-boftype',  [empVendorController::class,'deletevendortype'])->name('empvendor.delete');

        Route::post('/get-empvendor-boftype', [empVendorController::class,'getvendortype'])->name('empvendor.get');

        Route::post('/update-empvendor-btype', [empVendorController::class,'updatevendortype'])->name('empvendor-update');



         Route::post('/add-empvendor-softype',  [empVendorController::class,'addvendorstype'])->name('empvendors.add');

        Route::post('/delete-empvendor-softype', [empVendorController::class,'deletevendorstype'])->name('empvendors.delete');

        Route::post('/get-empvendor-softype',[empVendorController::class,'getvendorstype'])->name('empvendors.get');

        Route::post('/update-empvendor-stype', [empVendorController::class,'updatevendorstype'])->name('empvendors-update'); 

        Route::get('empVendorcontactinfo',[empVendorController::class,'getcontactdata'])->name('empvendor.getcontactdata');



        Route::post('empvendor/addorupdatecontact', [CommonController::class,'addorupdate_vendor_contactinfo'])->name('empvendor.addorupdate_vendor_contactinfo');

        Route::resource('/employeremp',empEmployerController::class);

        Route::get('empbankingsetup/getcontactdata', [empBankController::class,'getcontactdata'])->name('bankingsetup.empgetcontactdata');



        Route::post('/add-empbusiness-type', 'BusinessTypeContoller@addBusinessType')->name('empbusinesstype.add');

        /* Route::post('/delete-business-type', 'BusinessTypeContoller@deleteBusinessType')->name('businesstype.delete'); */



        Route::post('/get-empbusiness-options', 'BusinessTypeContoller@getBusinessOptions')->name('empbusiness.get');

        Route::post('/update-empbusiness-type',  'BusinessTypeContoller@update')->name('update-empbusiness-type');



        Route::post('/empis_federalId_available',  [empEmployerController::class,'isFederalIDAvailable'])->name('empcheck-by-federalId');

         Route::post('/add-empindustry-oftype', [empEmployerController::class,'addindustrytype'])->name('empindustry.add');

         Route::post('/delete-empindustry-oftype', [empEmployerController::class,'deleteindustrytype'])->name('empindustry.delete');

        Route::post('/get-empindustry-oftype', [empEmployerController::class,'getindustrytype'])->name('empindustry.get');

        Route::post('/update-empindustry-type',  [empEmployerController::class,'updateindustrytype'])->name('empindustry-update');

        

           Route::post('/add-empemployee-softype', [empEmployerController::class,'addemployeetype'])->name('empemployee.add');

        Route::post('/delete-empemployee-softype',  [empEmployerController::class,'deleteemployeetype'])->name('empemployee.delete');

        Route::post('/get-empemployee-softype',  [empEmployerController::class,'getemployeetype'])->name('empemployee.get');

        Route::post('/update-empemployee-stype',   [empEmployerController::class,'updateemployeetype'])->name('empemployee-update');



        Route::post('/emplender',[empResidentialLendorController::class,'addlendertype'])->name('emplender.addlendertype');

        Route::get('emplender/removeaddlendertype', [empResidentialLendorController::class,'removeaddlendertype'])->name('emplender.removeaddlendertype');

        Route::post('/lenderproduct',[empResidentialLendorController::class,'addlenderproduct'])->name('emplender.addlenderproduct'); 

         Route::get('emplender/removeaddlenderproduct', [empResidentialLendorController::class,'removeaddlenderproduct'])->name('emplender.removeaddlenderproduct');

        Route::resource('/empappointment_worktype',empAppointmentWorkTypeController::class);

            Route::resource('insurancecompany', EmployeeInsuranceController::class);



            Route::get('minus-ratingcompany/',[EmployeeInsuranceController::class,'minusRatingCompany'])->name('employee.minus-ratingcompany');



            Route::get('/removeratingcompany', [EmployeeInsuranceController::class,'removeratingcompany'])->name('employee.removeratingcompany');



            Route::post('addcoversationsheet_ico',[EmployeeInsuranceController::class,'addcoversationsheet'])->name('employee.addcoversationsheet_ico');

            Route::post('/updatecoversationsheet_icos',[EmployeeInsuranceController::class,'updatecoversationsheet'])->name('employee.updatecoversationsheet_ico');

             Route::post('employee/updatecoversationsheet1',[EmployeeProfileController::class,'updatecoversationsheet1'])->name('employee.updatecoversationsheet1');

             Route::post('/deletecoversationsheetemp/{id}',[EmployeeProfileController::class,'deletecoversationsheetemp'])->name('employee.deletecoversationsheetemp');

            Route::post('/deletecoversationsheet/{id}',[empAdminAgentController::class,'deletecoversationsheet'])->name('employee.deletecoversationsheet');

            



            Route::post('/empaddAgreement',[empAdminAgentController::class,'empaddAgreement'])->name('empaddAgreement');

             Route::post('/empeditAgreement',[empAdminAgentController::class,'empeditAgreement'])->name('empeditAgreement');

           Route::post('/empupdateagreement',[empAdminAgentController::class,'empupdateagreement'])->name('empupdateagreement'); 

              Route::post('/empAgreementdestroy/{id}',[empAdminAgentController::class,'empAgreementdestroy'])->name('empAgreementdestroy');



           Route::post('/empgetcompanyselectsate',[empAdminAgentController::class,'empgetcompanyselectsate'])->name('empgetcompanyselectsate');



             Route::post('/empeditAgeCommissionInfo',[empAdminAgentController::class,'empeditAgeCommissionInfo'])->name('empeditAgeCommissionInfo');

            Route::post('/empeditCommissionInfoagem', [empAdminAgentController::class,'empeditCommissionInfoagem'])->name('empeditCommissionInfoagem');







            Route::post('employee/updatenotesheet1',[EmployeeProfileController::class,'updatenotesheet1'])->name('employee.updatenotesheet1');



            Route::post('/updatenotesheet',[EmployeeInsuranceController::class,'updatenotesheet'])->name('employee.updatenotesheet');

            Route::post('/empupdatenotesheet',[EmployeeInsuranceController::class,'updatenotesheet'])->name('employee.empupdatenotesheet');



          Route::post('/addnotesrelated',[EmployeeInsuranceController::class,'addnotesrelated'])->name('employee.addnotesrelated');

             Route::post('/empaddnotesrelated',[HomeController::class,'empaddnotesrelated'])->name('empaddnotesrelated');



             Route::post('editcoversationsheet_ico',[EmployeeInsuranceController::class,'editcoversationsheet'])->name('employee.editcoversationsheet_ico');

            Route::post('/editcoversationsheetemp',[EmployeeInsuranceController::class,'editcoversationsheetemp'])->name('editcoversationsheetemp');



            Route::post('addInsContactInfo',[EmployeeInsuranceController::class,'addInsContactInfo'])->name('employee.insurance.addInsContactInfo');



            Route::post('editInsContactInfo',[EmployeeInsuranceController::class,'editInsContactInfo'])->name('employee.editInsContactInfo');



            Route::post('updateInsContactInfo',[EmployeeInsuranceController::class,'updateInsContactInfo'])->name('employee.updateInsContactInfo');



            Route::post('deleteInsContactInfo/{id}',[EmployeeInsuranceController::class,'deleteInsContactInfo'])->name('employee.deleteInsContactInfo');



            Route::post('deleteInsAppRequirementInfo/{id}',[EmployeeInsuranceController::class,'deleteInsAppRequirementInfo'])->name('employee.deleteInsAppRequirementInfo');



           Route::post('/addInsRatingInfo',[EmployeeInsuranceController::class,'addInsRatingInfo'])->name('employee.insurance.addInsRatingInfo');



            Route::post('/addInsQuestionInfo',[EmployeeInsuranceController::class,'addInsQuestionInfo'])->name('employee.insurance.addInsQuestionInfo');



            Route::post('/editInsQuestionInfo',[EmployeeInsuranceController::class,'editInsQuestionInfo'])->name('employee.editInsQuestionInfo');





           Route::post('/empaddInsLicenseInfo',[EmployeeInsuranceController::class,'addInsLicenseInfo'])->name('employee.insurance.addInsLicenseInfo');

           Route::post('/empaddInsagreement',[EmployeeInsuranceController::class,'addInsagreement'])->name('employee.insurance.addInsagreement');

            Route::post('/updateInsagreementemp',[EmployeeInsuranceController::class,'updateInsagreement'])->name('updateInsagreementemp');



            Route::post('/addInsCommissionInfo',[EmployeeInsuranceController::class,'addInsCommissionInfo'])->name('employee.insurance.addInsCommissionInfo');



            Route::post('/editInsCommissionInfo',[EmployeeInsuranceController::class,'editInsCommissionInfo'])->name('employee.editInsCommissionInfo');



            Route::post('/editInsBondInfo',[EmployeeInsuranceController::class,'editInsBondInfo'])->name('employee.editInsBondInfo');





            Route::post('/updateInsQuestionInfo',[EmployeeInsuranceController::class,'updateInsQuestionInfo'])->name('employee.updateInsQuestionInfo');



            Route::post('/updateInsCommissionInfo',[EmployeeInsuranceController::class,'updateInsCommissionInfo'])->name('employee.updateInsCommissionInfo');



            Route::post('/updateInsBondInfo',[EmployeeInsuranceController::class,'updateInsBondInfo'])->name('employee.updateInsBondInfo');



            Route::post('/deleteInsQuestionInfo/{id}',[EmployeeInsuranceController::class,'deleteInsQuestionInfo'])->name('employee.deleteInsQuestionInfo');



            Route::post('/deleteInsQuestionInfoup/{id}',[EmployeeInsuranceController::class,'deleteInsQuestionInfoup'])->name('employee.deleteInsQuestionInfoup');



             Route::post('/empdeleteInstasktodoInfo/{id}',[EmployeeInsuranceController::class,'deleteInstasktodoInfo'])->name('employee.deleteInstasktodoInfo');



              Route::post('/EmployeupdateInsQuestionInfoup',[EmployeeInsuranceController::class,'updateInsQuestionInfoup'])->name('employee.updateInsQuestionInfoup');



             Route::post('/saveInsuranceProduct',[EmployeeInsuranceController::class,'saveInsuranceProduct'])->name('employee.insurance.product.save');



             Route::post('/saveInsuranceHelth',[EmployeeInsuranceController::class,'saveInsuranceHelth'])->name('employee.insurance.helth.save');



            Route::post('/saveInsuranceLife',[EmployeeInsuranceController::class,'saveInsuranceLife'])->name('employee.insurance.life.save');



            Route::post('/empdeleteInsCommissionInfo/{id}',[EmployeeInsuranceController::class,'deleteInsCommissionInfo'])->name('employee.deleteInsCommissionInfo');



            Route::post('/deleteInsLicenseInfo/{id}',[EmployeeInsuranceController::class,'deleteInsLicenseInfo'])->name('employee.deleteInsLicenseInfo');



            Route::post('/editInsLicenseInfo',[EmployeeInsuranceController::class,'editInsLicenseInfo'])->name('employee.editInsLicenseInfo');



            Route::post('/updateInsLicenseInfo',[EmployeeInsuranceController::class,'updateInsLicenseInfo'])->name('employee.updateInsLicenseInfo');



            Route::post('/editInsRatingInfo',[EmployeeInsuranceController::class,'editInsRatingInfo'])->name('employee.editInsRatingInfo');



            Route::post('/updateInsRatingInfo',[EmployeeInsuranceController::class,'updateInsRatingInfo'])->name('employee.updateInsRatingInfo');



     Route::post('/deleteInsRatingInfo/{id}',[EmployeeInsuranceController::class,'deleteInsRatingInfo'])->name('employee.deleteInsRatingInfo');



    Route::post('/addRatingCompany',[EmployeeInsuranceController::class,'addRatingCompany'])->name('employee.addRatingCompany');



    Route::get('/stateNameEditInsurance',[EmployeeInsuranceController::class,'stateNameEditInsurance'])->name('employee.stateNameEditInsurance');



     Route::post('/empupdateStateInsuranceProduct',[EmployeeInsuranceController::class,'updateStateInsuranceProduct'])->name('employee.updateStateInsuranceProduct');



    Route::get('/product_list', [EmployeeInsuranceController::class,'product_list'])->name('employee.insurance.product_list');



    Route::post('/deleteInsuranceProduct',[EmployeeInsuranceController::class,'deleteInsuranceProduct'])->name('employee.deleteInsuranceProduct');



    Route::post('/deleteInsuranceBond/{id}',[EmployeeInsuranceController::class,'deleteInsuranceBond'])->name('employee.deleteInsuranceBond');



    Route::post('/editnotesheet',[EmployeeInsuranceController::class,'editnotesheet'])->name('employee.editnotesheet');



    Route::post('/updateinsurance/{id}',[EmployeeInsuranceController::class,'update'])->name('employee.updateall');



            Route::resource('employeeprofile', EmployeeProfileController::class);

          Route::post('deletecoversationsheetinsurance/{id}',[EmployeeInsuranceController::class,'deletecoversationsheetinsurance'])->name('employee.deletecoversationsheet_ico');

           Route::post('deletecoversationsheettt/{id}',[empAdminCustomerController::class,'deletecoversationsheettt'])->name('employee.deletecoversationsheettt');

            



          Route::post('deletenotesheet/{id}',[EmployeeInsuranceController::class,'deletenotesheet'])->name('employee.deletenotesheet');

            Route::post('deletenotesheet/{id}',[empAdminAgentController::class,'deletenotesheet'])->name('employee.deletenotesheett');



            Route::post('deletenotesheetinsurance/{id}',[EmployeeInsuranceController::class,'deletenotesheetinsurance'])->name('employee.deletenotesheetinsurance');



           Route::post('deletenoteshett/{id}',[empAdminCustomerController::class,'deletenoteshett'])->name('employee.deletenoteshett');

             Route::post('deletenotesheetemp/{id}',[EmployeeProfileController::class,'deletenotesheetemp'])->name('employee.deletenotesheetemp');

            Route::get('/employee/reviewdelete',[EmployeeProfileController::class,'deleteEmployeeRevieew'])->name('deleteEmployeeRevieew');



            Route::get('/employeedelete/{id}', [EmployeeProfileController::class,'employeedelete'])->name('employeed.employeedelete');



             Route::post('/updatedetails/{id}', [EmployeeProfileController::class,'updatedetails'])->name('employeeprofile.updatedetails');



             Route::resource('leaveapp', EmployeeLeaveappController::class);



            /* Howtodo*/



            Route::resource('/howtodos',empHowtodosController::class);



             Route::post('/howtodo_add_formemp',[empHowtodosController::class,'howtodo_add_formemp'])->name('howtodo_add_formemp');



             Route::resource('/empcomplaint',EmployeeComplaintController::class);



            Route::get('/emptempcomplaint', [EmployeeComplaintController::class,'tempcomplaint'])->name('emptempcomplaint');

             Route::delete('/emptempcomplaintdelete/{complaintsId}', [EmployeeComplaintController::class,'emptempcomplaintdelete'])->name('emptempcomplaintdelete');

            Route::resource('/contacts', EmployeecontactinquiryController::class);

              Route::get('/emptempcontact', [EmployeeComplaintController::class,'tempcontact'])->name('emptempcontact');

            Route::delete('/emptempcontactdelete/{contactsId}', [EmployeeComplaintController::class,'emptempcontactdelete'])->name('emptempcontactdelete');

            Route::post('/move-dataemp',  [EmployeeComplaintController::class,'movedatacontact'])->name('contact-empmovedata');



           Route::post('/movecomp-dataemp', [EmployeeComplaintController::class,'movedatacomplaint'])->name('contact-empmovedatacomplaint');



            Route::resource('/emailaccess',EmailAccessController::class);

             Route::resource('/appointments',empAppointmentController::class);

            /* Task*/



            Route::resource('/tasks',EmployeeTaskController::class);



            Route::post('/addcoversationsheets',[EmployeeDashboardController::class,'addcoversationsheets'])->name('addcoversationsheets');



            Route::post('/addnotesrelateds',[EmployeeDashboardController::class,'addnotesrelateds'])->name('addnotesrelateds');



            Route::post('/relatednamesemp',[EmployeeDashboardController::class,'relatednamesemp'])->name('relatednamesemp');



            Route::post('/notesrelateds',[EmployeeDashboardController::class,'notesrelateds'])->name('notesrelated.notesrelateds');



            Route::get('empupdatearalatednamesnote/',[EmployeeDashboardController::class,'empupdatearalatednamesnote'])->name('empupdatearalatednamesnote');

          Route::get('empupdatearalatednamessheet/',[EmployeeDashboardController::class,'empupdatearalatednamessheet'])->name('empupdatearalatednamessheet');

              Route::get('/removerelated/removerelated1', [EmployeeDashboardController::class,'removerelateds'])->name('removerelated.removerelated1');



             Route::get('/removenote/removenotes3', [EmployeeDashboardController::class,'removenotes'])->name('removenote.removenotes3');





              Route::post('/emailValidation',[EmployeeInsuranceController::class,'emailValidation'])->name('employee_insurance.emailValidation');



        Route::resource('/employeequote', EmployeeQuoteController::class);

        Route::post('/employeequote/storebond',[EmployeeQuoteController::class,'storebond'])->name('employeequote.brokeragent');



        Route::resource('/employeepolicy', EmployeePolicyController::class);

         /* Insurance Quote Add From Admin */



      Route::resource('/insurancequote',empAdminInsuranceQuoteList::class);

        /*new member emp panel*/



        Route::resource('/employeecustomer', empAdminCustomerController::class);

       Route::get('/emplcustomercreate', [empAdminCustomerController::class,'create'])->name('empcustomercreate');

       Route::get('/emplcustomeredit/{id}', [empAdminCustomerController::class,'edit'])->name('empcustomeredit');

        Route::post('/emplcustomeredit', [empAdminCustomerController::class,'store'])->name('empcustomer.store');

       Route::post('/add-customer-product',[empAdminCustomerController::class,'empaddCustomerproduct'])->name('empaddCustomerproduct');



        Route::post('/customer/duestatusemp', [empAdminCustomerController::class,'duestatusemp'])->name('customers.duestatusemp');



         Route::post('/empdeleteMemberContactInfo/{id}',[empAdminCustomerController::class,'employeedeleteMemberContactInfo'])->name('employeedeleteMemberContactInfo');



         Route::post('/employeeempdeleteMemberContactInfo/{id}',[empAdminCustomerController::class,'employeeeditMemberContactInfo'])->name('employeeeditMemberContactInfo');



       Route::resource('/employeecustomerinquiry', empAdminCustomerInquiryController::class);

        Route::resource('/employeecustomernewmember', empAdminCustomernewmemberController::class);

        Route::resource('/employeemember_registration', empAdminCustomerRegistrationController::class);

        Route::resource('/employeeagentinquiry', empAdminAgentInquiryController::class);

        Route::resource('/empl_agency_registration', empAdminAgentAgencyController::class);

      Route::post('/employeecustomer/{id}/edit',[empAdminCustomerController::class,'update'])->name('emplpoyeeupdate');



         /* Agent Lead prospect */

           Route::get('empagentleadprospact', [empAdminagentLeadprospactController::class,'index']);

        Route::get('/empladd-agentLeadprospact',[empAdminagentLeadprospactController::class,'create'])->name('empaddagentLeadprospact');

      Route::post('/empstoreagentLeadprospact',[empAdminagentLeadprospactController::class,'store'])->name('empstoreagentLeadprospact');

            Route::get('/emplagentLeadprospactedit/{id}',[empAdminagentLeadprospactController::class,'edit'])->name('empagentLeadprospactedit');  

     Route::post('/empagentupdate/{id}',[empAdminagentLeadprospactController::class,'update'])->name('empagentupdate');  

     Route::get('/emplagentLeadprospactdestroy/{id}',[empAdminagentLeadprospactController::class,'agentLeadprospactdestroy'])->name('empagentLeadprospactdestroy');   

     Route::post('/employeeproductagentupdate/{id}',[empAdminagentLeadprospactController::class,'productagentupdate'])->name('empproductagentupdate');

    /* Lead prospect */

       Route::get('emplleadprospact', [empAdminLeadprospactController::class,'index']);

       Route::post('/empladd-customer',[empAdminCustomerController::class,'addCustomer'])->name('addempCustomer');

        Route::get('/empladd-Leadprospact',[empAdminLeadprospactController::class,'create'])->name('empaddLeadprospact');

        Route::post('/empstoreLeadprospact',[empAdminLeadprospactController::class,'store'])->name('empstoreLeadprospact');

      Route::get('/empLeadprospactedit/{id}',[empAdminLeadprospactController::class,'edit'])->name('empLeadprospactedit'); 

     Route::post('/empupdate/{id}',[empAdminLeadprospactController::class,'update'])->name('empmemberupdate');

      Route::post('/empproductupdate/{id}',[empAdminLeadprospactController::class,'productupdate'])->name('empproductupdate');

     Route::get('/empLeadprospact/{id}', [empAdminLeadprospactController::class,'Leadprospactdestroy'])->name('empLeadprospactdestroy');

        /* howtodo for Admin */





       Route::resource('/empagent', empAdminAgentController::class);

          Route::get('/emplAgentcreate', [empAdminAgentController::class,'create'])->name('empAgentcreate');

        Route::post('/emplAgentstore',  [empAdminAgentController::class,'store'])->name('emplAgentstore');

        Route::get('/emplAgentedit/{id}', [empAdminAgentController::class,'edit'])->name('emplAgentedit');



         Route::post('/empeditAgentContactInfo',[empAdminAgentController::class,'editAgentContactInfo'])->name('empeditAgentContactInfo');

        Route::post('/empdeleteAgentContactInfo/{id}',[empAdminAgentController::class,'deleteAgentContactInfo'])->name('empdeleteAgentContactInfo');

        Route::post('/empaddagentContactInfo',[empAdminAgentController::class,'addagentContactInfo'])->name('empagent.addagentContactInfo');

        Route::post('/empupdateagentContactInfo',[empAdminAgentController::class,'updateagentContactInfo'])->name('empagent.updateagentContactInfo');



       Route::post('/empupdatemembercontactinfo',[empAdminCustomerController::class,'updatemembercontactinfo'])->name('empagent.updatemembercontactinfo'); 

       Route::post('/empagent/{id}',[empAdminAgentController::class,'update'])->name('empupdate');

        Route::post('/empuploadlicense/{id}',[empAdminAgentController::class,'uploadlicense'])->name('empuploadlicense');

        Route::post('/empagent/updateemail/{id}',[empAdminAgentController::class,'updateemail'])->name('empagent.updateemail');

        

        Route::resource('/empupload',empAdminUploadListController::class);

     Route::resource('/empadminupload',empAdminUploadController::class);

       







         Route::post('/empuniqueIDValidation',[empAdminAgentController::class,'uniqueIDValidation'])->name('empagent.uniqueIDValidation');

          Route::post('/empagentEmailValidation',[empAdminAgentController::class,'agentEmailValidation'])->name('empagent.emailValidation');

          Route::post('/addempagentContactInfo',[empAdminAgentController::class,'addempagentContactInfo'])->name('agent.addempagentContactInfo');



       Route::resource('/empagent_agency_registration',empAdminAgentAgencyController::class);

/* with whom route */

       Route::post('/empgetwithwhomheader',[EmployeeInsuranceController::class,'empgetwithwhomheader'])->name('empgetwithwhomheader');

      Route::post('/empgetwithwhomheadernote',[EmployeeInsuranceController::class,'empgetwithwhomheadernote'])->name('empgetwithwhomheadernote');  

      Route::post('/empgetwithwhom',[EmployeeInsuranceController::class,'empgetwithwhom'])->name('empgetwithwhom'); 

    Route::post('/empgetwithwhomnote',[EmployeeInsuranceController::class,'empgetwithwhomnote'])->name('empgetwithwhomnote');   

     Route::post('/employgetwithwhomins',[EmployeeInsuranceController::class,'employgetwithwhomins'])->name('employgetwithwhomins'); 

     Route::post('/employgetwithwhomnoteins',[EmployeeInsuranceController::class,'employgetwithwhomnoteins'])->name('employgetwithwhomnoteins');

     Route::post('/employgetwithwhomagent',[EmployeeInsuranceController::class,'employgetwithwhomagent'])->name('employgetwithwhomagent');    

   Route::post('/empgetwithwhomagentnote',[EmployeeInsuranceController::class,'empgetwithwhomagentnote'])->name('empgetwithwhomagentnote');   

    Route::post('/employgetwithwhommember',[EmployeeInsuranceController::class,'employgetwithwhommember'])->name('employgetwithwhommember');   

     Route::post('/employgetwithwhommembernote',[EmployeeInsuranceController::class,'employgetwithwhommembernote'])->name('employgetwithwhommembernote');   







    });







    Route::middleware(['auth:employee'])->group(function () {



        Route::resource('employee/employeerequest','CommonRequestController');



        Route::post('employee/addRequest','CommonRequestController@addRequest')->name('employee.addRequest');



        Route::post('employee/editRequest','CommonRequestController@editRequest')->name('employee.editRequest');



        Route::post('employee/updateRequest','CommonRequestController@updateRequest')->name('employee.updateRequest');



    });





    Route::middleware(['auth:customer'])->group(function () {



        Route::resource('customers/customersrequest','CommonRequestController');



        Route::post('customers/addRequest','CommonRequestController@addRequest')->name('customer.addRequest');

        Route::post('leadprospact/addRequest','CommonRequestController@addRequest')->name('leadprospact.addRequest');



        Route::post('customers/editRequest','CommonRequestController@editRequest')->name('customer.editRequest');



        Route::post('customers/updateRequest','CommonRequestController@updateRequest')->name('customer.updateRequest');



        /* with whom route */

        Route::post('/membergetwithwhomheader','customerss\MemberInsuranceController@membergetwithwhomheader')->name('membergetwithwhomheader');

        Route::post('/membergetwithwhomheadernote','customerss\MemberInsuranceController@getwithwhomheadernote')->name('membergetwithwhomheadernote');

        Route::post('/empgetwithwhom','customerss\MemberInsuranceController@empgetwithwhom')->name('empgetwithwhom');

        Route::post('/empgetwithwhomnote','customerss\MemberInsuranceController@empgetwithwhomnote')->name('empgetwithwhomnote');

        Route::post('/empgetwithwhomins','customerss\MemberInsuranceController@empgetwithwhomins')->name('empgetwithwhomins');

        Route::post('/empgetwithwhomnoteins','customerss\MemberInsuranceController@empgetwithwhomnoteins')->name('empgetwithwhomnoteins');

        Route::post('/empgetwithwhomagent','customerss\MemberInsuranceController@empgetwithwhomagent')->name('empgetwithwhomagent');

        Route::post('/empgetwithwhomagentnote','customerss\MemberInsuranceController@empgetwithwhomagentnote')->name('empgetwithwhomagentnote');

        Route::post('/membergetwithwhommember', [MemberInsuranceController::class, 'membergetwithwhommember'])->name('membergetwithwhommember');

        Route::post('/membergetwithwhommembernote','customerss\MemberInsuranceController@membergetwithwhommembernote')->name('membergetwithwhommembernote');



        Route::get('/mgetgivetoclientletter', 'customerss\MemberProfileController@getgivetoclientletter')->name('mgetgivetoclientletter');

        Route::post('/msendemailtoclientform', 'customerss\MemberProfileController@sendemailtoclientform')->name('msendemailtoclientform');



        Route::get('/getmemberhowtododocument','customerss\HowtodoController@gethowtododocument');





    });





Route::middleware(['auth:agent'])->group(function () {



                Route::resource('broker-agent/agentrequest','CommonRequestController');



                Route::post('broker-agent/addRequest','CommonRequestController@addRequest')->name('agent.addRequest');



                Route::post('broker-agent/editRequest','CommonRequestController@editRequest')->name('agent.editRequest');

                Route::post('broker-agent/editRequestagency','CommonRequestController@editRequest')->name('agent_agency_registration.editRequest');



                Route::post('broker-agent/updateRequest','CommonRequestController@updateRequest')->name('agent.updateRequest');



                 /* with whom route broker*/

                Route::post('/brokergetwithwhomheader','brokeragent\AgentInsuranceController@brokergetwithwhomheader')->name('brokergetwithwhomheader');

                Route::post('/getwithwhomheadernote','brokeragent\AgentInsuranceController@getwithwhomheadernote')->name('getwithwhomheadernote');

                Route::post('/empgetwithwhom','brokeragent\AgentInsuranceController@empgetwithwhom')->name('empgetwithwhom');

                Route::post('/empgetwithwhomnote','brokeragent\AgentInsuranceController@empgetwithwhomnote')->name('empgetwithwhomnote');

                Route::post('/empgetwithwhomins','brokeragent\AgentInsuranceController@empgetwithwhomins')->name('empgetwithwhomins');

                Route::post('/empgetwithwhomnoteins','brokeragent\AgentInsuranceController@empgetwithwhomnoteins')->name('empgetwithwhomnoteins');

                Route::post('/brokergetwithwhomagent','brokeragent\AgentInsuranceController@brokergetwithwhomagent')->name('brokergetwithwhomagent');

                Route::post('/brokergetwithwhomagentnote', [AgentInsuranceController::class, 'brokergetwithwhomagentnote'])->name('brokergetwithwhomagentnote');

                Route::post('/empgetwithwhommember','brokeragent\AgentInsuranceController@empgetwithwhommember')->name('empgetwithwhommember');

                Route::post('/empgetwithwhommembernote','brokeragent\AgentInsuranceController@empgetwithwhommembernote')->name('empgetwithwhommembernote');



            });

    







     	Route::get('/customers/customerlogin',[customerLoginControllernew::class,'showLoginForm'])->name('customers.login');

       Route::post('customers/login', [customerLoginControllernew::class, 'login'])->name('customersnew.login');







    /* Customer Dashboard */



    Route::prefix('customers')->group(function()



    {       

          Route::post('/updatedetails/{id}', [MemberProfileController::class,'updatedetails'])->name('memberprofile.updatedetails');

          Route::get('customers/unlock','customerss\Auth\LoginController@showUnlockForm');





          Route::post('customers/unlock',[customerLoginControllernew::class,'unlockCustomer'])->name('customers.unlock');

          



            Route::get('registration', [CustomerLoginController::class,'customerregistrationForm'])->name('customers.registration');



            Route::get('memberregistration', 'customerss\MemberRegistrationController@showRegistrationForm')->name('customers.memberregistration');



            Route::post('memberregistration', 'customerss\MemberRegistrationController@store')->name('memberregistration.store');



            Route::get('emailValidation', 'customerss\MemberRegistrationController@emailValidation')->name('customers.emailValidation');



            Route::get('inquiry', [CustomerLoginController::class,'customerInquiryForm'])->name('customers.inquiry');



           

           Route::post('logout', [CustomerLoginController::class,'logout'])->name('customers.logout');

           Route::get('logout', [CustomerLoginController::class,'logout'])->name('customer.logout');

           Route::get('/customerdashboard', [CustomerDashboardController::class,'index'])->name('customer.customerdashboard');



          

            Route::get('/customerregister', [FrontcustomerController::class,'showCustomerRegisterForm']);

            Route::post('/customerdetail',[FrontcustomerController::class,'customerdetail']);

            Route::get('memberinquiry', [MemberinquiryController::class,'showInquiryForm'])->name('customers.memberinquiry');



          Route::post('memberinquiry', [MemberinquiryController::class,'submitInquiryForm'])->name('customers.inquirysubmit');

            Route::resource('memberprofile', MemberProfileController::class);

            Route::resource('memberagent', 'customerss\MemberAgentController');

            Route::resource('membercompany', 'customerss\MemberInsuranceController');

            Route::resource('memberfaq', 'customerss\MemberfaqController');

            Route::resource('membertask', MembertasksController::class);

            Route::resource('membermessage', 'customerss\MemberMessageController');

            Route::resource('memberemployee', 'customerss\MemberEmployeeController');

             Route::resource('memberrefrence', MemberReferanceController::class);

            Route::resource('memberrnd', MemberRNDController::class);

           

            Route::post('/add-customer-product',[empAdminCustomerController::class,'empaddCustomerproduct'])->name('addCustomerproduct');



            Route::post('/deletenotesheet/{id}','customerss\MemberInsuranceController@deletenotesheet')->name('member.deletenotesheets');



            Route::post('/updatecoversationsheetedit2','customerss\AdminAgentController@updatecoversationsheetedit2')->name('updatecoversationsheetedit2');

            Route::post('/relatednamescus',[HomeController::class,'relatednamescus'])->name('relatednamescus');



            Route::post('/notrelatednamescus',[HomeController::class,'notrelatednamescus'])->name('notrelatednamescus');

           Route::post('/memberrelatedname','customerss\CustomerDashboardController@memberrelatedname')->name('memberrelatedname');

            Route::post('/notrelatednamescustomer','customerss\CustomerDashboardController@notrelatednamescus')->name('notrelatednamescustomer');

            Route::resource('/customersemailaccess','customerss\EmailAccessController'); 

               Route::resource('memberhowtodo',HowtodoController::class); 

            Route::resource('memberquote',QuoteController::class); 

            Route::resource('memberpolicy',MemberAdminPolicyController::class);

            Route::resource('memcomplaint','customerss\MemberComplaintController');





            Route::get('/getagecompanymember', 'customerss\MemberProfileController@getagecompany')->name('getagecompanymember');

            Route::get('/getinscompanymember', 'customerss\MemberProfileController@getinscompany')->name('getinscompanymember');

            Route::get('/admingetagentbond', 'customerss\MemberProfileController@getagentbond')->name('admingetagentbond');

            Route::post('/deletecommtypes','customerss\MemberProfileController@deletecommtype')->name('deletecommtypes');





            Route::post('/add-primem', 'customerss\MemberProfileController@addpri')->name('primem.add');

            Route::get('/get-priprimem', 'customerss\MemberProfileController@getpri')->name('primem.get');

            Route::post('/update-priprimem',  'customerss\MemberProfileController@updatepri')->name('primem-update');



            Route::post('/customer/duestatusmember', [MemberProfileController::class, 'duestatusmember'])->name('duestatusmember');

            Route::post('/add-addCustomerproductmember-product',[MemberProfileController::class,'addCustomerproduct'])->name('addCustomerproductmember');

            Route::post('/deleteproductypemember', [MemberProfileController::class, 'deleteproductype'])->name('deleteproductypemember');

            Route::post('/add-member-comm-producmemt','customerss\MemberProfileController@addCustomercommproduct')->name('addmembercommproduct');

            Route::get('/memberdeleteinsurance', ['as' => 'product.memberdeleteinsurance', 'uses' => 'customerss\MemberProfileController@memberdeleteinsurance']);



            Route::post('/add-customer-comm-bondmem','customerss\MemberProfileController@addCustomercommbond')->name('admemberdCustomercommbond');

            Route::post('/delete-bond-industrymem', 'customerss\MemberProfileController@deletebond')->name('delete.membond');



            Route::post('/add-customer-bondmem','customerss\MemberProfileController@addCustomerbond')->name('addmemCustomerbond');

            Route::post('/editmemcommbond','customerss\MemberProfileController@editcommbond')->name('editmemcommbond');

            Route::post('/edit-memcustomer-bond','customerss\MemberProfileController@editCustomercommbond')->name('editmemCustomercommbond');

            Route::post('/deletemembondtype','customerss\MemberProfileController@deletebondtype')->name('deletemembondtype');



            Route::post('/renew-memcustomer-bond','customerss\MemberProfileController@renewCustomercommbond')->name('renewmemCustomercommbond');



            Route::post('/editmemcomm','customerss\MemberProfileController@editcomm')->name('editmemcomm');



            Route::post('/edit-member-comm-industrymem','customerss\MemberProfileController@editCustomercommindustry')->name('editCustomercommindustrymember');

            Route::post('/renew-member-comm-industrymem','customerss\MemberProfileController@renewCustomercommindustry')->name('renewCustomercommindustrymember');

           

            Route::resource('/appointment',MemberAppointmentController::class);



            Route::post('/editContactInfomember','customerss\CustomerProfileController@editContactInfomember')->name('editContactInfomember');

            Route::post('/updateContactInfomember','customerss\CustomerProfileController@updateContactInfomember')->name('updateContactInfomember');

            



            Route::get('/getworktype','customerss\AppointmentController@getworktype');



            Route::resource('/memberadvertise','customerss\MemberAdvertiseController');

            Route::post('/memberadvertiseupdate/{id}','customerss\MemberAdvertiseController@update')->name('memberadvertise.update');  

           Route::post('/addAgreement1',[HomeController::class,'addAgreement1'])->name('addAgreement1');



            Route::post('/updateagreement1',[HomeController::class,'updateagreement1'])->name('updateagreement1');

             Route::post('/Agreementdestroy1/{id}',[HomeController::class,'Agreementdestroy1'])->name('Agreementdestroy1');



            Route::post('/customeraddInsagreement','customerss\MemberInsuranceController@addInsagreement')->name('customerss.customeraddInsagreement');

            Route::post('/customerupdateInsagreement','customerss\MemberInsuranceController@updateInsagreement')->name('customerupdateInsagreement');

           Route::post('/updateInsagreement1','customerss\MemberInsuranceController@updateInsagreement1')->name('updateInsagreement1');

           Route::post('/deleteInsQuestionInfoagreement1/{id}','customerss\MemberInsuranceController@deleteInsQuestionInfoagreement1')->name('deleteInsQuestionInfoagreement1');

             Route::post('/addagentliceadd1',[HomeController::class,'addagentliceadd1'])->name('addagentliceadd1');



          Route::post('/addnotesrelatedinlice2',[HomeController::class,'addnotesrelatedinlice2'])->name('addnotesrelatedinlice2');



          Route::post('/insurancelidestroy2/{id}',[HomeController::class,'insurancelidestroy2'])->name('insurancelidestroy2');



            Route::post('/updatecoversationsheeteditmember',[HomeController::class,'updatecoversationsheeteditmember'])->name('updatecoversationsheeteditmember');



          Route::post('/addInsLicenseInfo1','customerss\MemberInsuranceController@addInsLicenseInfo1')->name('member.addInsLicenseInfo1');

            Route::post('/updateInsLicenseInfo1','customerss\MemberInsuranceController@updateInsLicenseInfo1')->name('updateInsLicenseInfo1');

            Route::post('/deleteInsLicenseInfo1/{id}','customerss\MemberInsuranceController@deleteInsLicenseInfo1')->name('deleteInsLicenseInfo1');

            Route::post('/memberadd-customer', [MemberProfileController::class, 'memberaddCustomer'])->name('memberaddCustomer');

            Route::post('/memberdeleteCustomer/{id}','customerss\MemberProfileController@memberdeleteCustomer')->name('memberdeleteCustomer');



            Route::post('/addagentContactInfo1','customerss\AdminAgentController@addagentContactInfo1')->name('member.addagentContactInfo1');

            Route::post('/updateagentContactInfo1','customerss\AdminAgentController@updateagentContactInfo1')->name('agent.updateagentContactInfo1');

            Route::post('/deleteAgentContactInfo1/{id}','customerss\AdminAgentController@deleteAgentContactInfo1')->name('deleteAgentContactInfo1');

            Route::post('/editAgentContactInfo1','customerss\AdminAgentController@editAgentContactInfo1')->name('editAgentContactInfo1');



            

           Route::post('/addInsRatingInfo','customerss\MemberInsuranceController@addInsRatingInfo')->name('member.addInsRatingInfo');

           Route::post('/editInsRatingInfo','customerss\MemberInsuranceController@editInsRatingInfo')->name('customerss.editInsRatingInfo');

            Route::post('/updateInsRatingInfo','customerss\MemberInsuranceController@updateInsRatingInfo')->name('customerss.updateInsRatingInfo');

           Route::post('/deleteInsRatingInfo2/{id}','customerss\MemberInsuranceController@deleteInsRatingInfo2')->name('customerss.deleteInsRatingInfo2');



          

            Route::post('/addInsQuestionInfo1','customerss\MemberInsuranceController@addInsQuestionInfo1')->name('member.addInsQuestionInfo1');         

            Route::post('/deleteInsQuestionInfo1/{id}','customerss\MemberInsuranceController@deleteInsQuestionInfo1')->name('deleteInsQuestionInfo1'); 

            Route::post('/editInsQuestionInfo1','customerss\MemberInsuranceController@editInsQuestionInfo1')->name('editInsQuestionInfo1'); 

            Route::post('/updateInsQuestionInfo1','customerss\MemberInsuranceController@updateInsQuestionInfo1')->name('updateInsQuestionInfo1');

                 

            Route::post('/addInsQuestionInfoup1','customerss\MemberInsuranceController@addInsQuestionInfoup1')->name('Membercomppany.addInsQuestionInfoup1');

            Route::post('/deleteInsQuestionInfoup1/{id}','customerss\MemberInsuranceController@deleteInsQuestionInfoup1')->name('customers.deleteInsQuestionInfoup1');

            Route::post('/editInsQuestionInfoup1','customerss\MemberInsuranceController@editInsQuestionInfoup1')->name('editInsQuestionInfoup1');

            Route::post('/updateInsQuestionInfoup1','customerss\MemberInsuranceController@updateInsQuestionInfoup1')->name('updateInsQuestionInfoup1');



            Route::post('/addInsTasktodoInfo1','customerss\MemberInsuranceController@addInsTasktodoInfo1')->name('member.addInsTasktodoInfo1');

            Route::post('/editInsTasktodoInfo1','customerss\MemberInsuranceController@editInsTasktodoInfo1')->name('editInsTasktodoInfo1');

            Route::post('/updateInstasktodoInfo1','customerss\MemberInsuranceController@updateInstasktodoInfo1')->name('updateInstasktodoInfo1');

            Route::post('/deleteInstasktodoInfo1/{id}','customerss\MemberInsuranceController@deleteInstasktodoInfo1')->name('deleteInstasktodoInfo1');



                

            Route::post('/get-subcServices',[MemberAppointmentController::class,'getcSubType'])->name('getcSubServices');

            Route::get('/getcworktypeemp','customerss\AppointmentController@getcworktypeemp');

            Route::get('/appointments/getAppointmentc', 'customerss\AppointmentController@getcAppointment');

            Route::get('/clientcid', 'customerss\AppointmentController@clientname12')->name('clientcid');

            Route::get('/getcavailabletime','customerss\AppointmentController@getcavailabletime');

       

            Route::get('/messagecout', ['uses' => 'customerss\MemberMessageController@getmessageout']);



            Route::post('/addcoversationsheetscustomers',[CustomerProfileController::class,'addcoversationsheetscustomers'])->name('addcoversationsheetscustomers');

           Route::post('/updateagentcoversationsheet2','customerss\MemberInsuranceController@updatecoversationsheet2')->name('updateagentcoversationsheet2');

           Route::post('/deletecoversationsheet_ico2/{id}','customerss\MemberInsuranceController@deletecoversationsheet1')->name('deletecoversationsheet_ico2');



            Route::post('/customeraddnotesrelateds',[CustomerProfileController::class,'customeraddnotesrelateds'])->name('customeraddnotesrelateds');



            Route::post('/quotebond/storebond',[QuoteController::class,'storebond'])->name('quotebond.memberstorebond');

           

           Route::post('/add-customer', [MemberProfileController::class, 'addmemCustomer'])->name('addmemCustomer');

            Route::post('/addcoversationsheetsbrokermember',['as'=>'addcoversationsheetsbrokermember','uses'=>'customerss\MemberProfileController@addcoversationsheetsbrokermember']);

            Route::get('memberminus-notes/','customerss\MemberProfileController@memberminusNotes')->name('member.minus-notes');

            Route::get('memberminus-converation/','customerss\MemberProfileController@memberminusConversation')->name('member.minus-converation');

            Route::post('/memberaddnotesrelateds',['as'=>'memberaddnotesrelateds','uses'=>'customerss\MemberProfileController@memberaddnotesrelateds']);

            

            Route::get('/removerelated/removerelated2', ['as' => 'removerelated.removerelated2', 'uses' => 'customerss\CustomerDashboardController@removerelated']);

            Route::get('/removenote/removenotes1', ['as' => 'removenote.removenotes1', 'uses' => 'customerss\CustomerDashboardController@removenote']);







        Route::post('/memberdeletenotesheet/{id}','customerss\MemberProfileController@memberdeletenotesheet')->name('memberdeletenotesheet');

        Route::post('/memberupdatecoversationsheetedit', [MemberProfileController::class, 'memberupdatecoversationsheetedit'])->name('memberupdatecoversationsheetedit');

        Route::post('/memberupdatenotesheet','customerss\MemberProfileController@memberupdatenotesheet')->name('memberupdatenotesheet');

        Route::get('memberupdatearalatednamesnote/','customerss\MemberProfileController@memberupdatearalatednamesnote')->name('memberupdatearalatednamesnote');

        Route::get('memberupdatearalatednamessheet/','customerss\MemberProfileController@memberupdatearalatednamessheet')->name('memberupdatearalatednamessheet');



        Route::post('/memberdeleteconversationsheet/{id}','customerss\MemberProfileController@memberdeleteconversationsheet')->name('memberdeleteconversationsheet');

          



     Route::post('/memberupdatecoversationsheet','customerss\MemberEmployeeController@memberupdatecoversationsheets')->name('memberupdatecoversationsheet');

     Route::post('/memberdeletecoversationsheets/{id}','customerss\MemberEmployeeController@memberdeletecoversationsheets')->name('memberdeletecoversationsheets');

     Route::post('/memberagentdeletecoversationsheets/{id}','customerss\MemberAgentController@memberagentdeletecoversationsheets')->name('memberagentdeletecoversationsheets');



     Route::post('/memberupdatenotesheets','customerss\MemberEmployeeController@memberupdatenotesheets')->name('memberupdatenotesheets');

     Route::post('/memberdeletenotesheets/{id}','customerss\MemberEmployeeController@memberdeletenotesheets')->name('member.deletenotesheets');

     Route::post('/memberagentdeletenotesheets/{id}','customerss\MemberAgentController@memberagentdeletenotesheets')->name('member.agentdeletenotesheets');





Route::post('/addcoversationsheet_icos','customerss\MemberInsuranceController@addcoversationsheet')->name('member.addcoversationsheet_icos');

Route::post('/updatecoversationsheet_ico','customerss\MemberInsuranceController@updatecoversationsheet2')->name('member.updatecoversationsheet_icos');

Route::post('/deletecoversationsheet_ico1/{id}','customerss\MemberInsuranceController@deletecoversationsheet2')->name('member.deletecoversationsheet_ico1');



        Route::post('/memberupdatenotesheet', [MemberInsuranceController::class, 'memberupdatenotesheet'])->name('memberupdatenotesheet');

        Route::post('/memberdeletenotesheets/{id}','customerss\MemberInsuranceController@memberdeletenotesheets')->name('memberdeletenotesheets');





        Route::post('/addInsContactInfo1','customerss\MemberInsuranceController@addINSContactInfo1')->name('member.addInsContactInfo1');

        Route::post('/updateInsContactInfo1','customerss\MemberInsuranceController@updateINSContactInfo1')->name('updateInsContactInfo1');

        Route::post('/deleteInsContactInfo1/{id}','customerss\MemberInsuranceController@deleteINSContactInfo1')->name('deleteInsContactInfo1');

        Route::post('/editInsContactInfo1','customerss\MemberInsuranceController@editINSContactInfo1')->name('editInsContactInfo1');



    });

 Route::post('/ajax-action', [HomeController::class,'handleAjaxAction'])->name('ajax-action');



    Route::get('/Membercode',[MemberinquiryController::class,'member_getthecode']);

   Route::post('/addInsContactInfo',[AdminInsuranceController::class,'addInsContactInfo'])->name('insurance.addInsContactInfo');

   Route::post('/editInsContactInfo',[AdminInsuranceController::class,'editInsContactInfo'])->name('editInsContactInfo');

     Route::post('/updateInsContactInfo',[AdminInsuranceController::class,'updateInsContactInfo'])->name('updateInsContactInfo');





    Route::post('/deleteInsContactInfo/{id}',[AdminInsuranceController::class,'deleteInsContactInfo'])->name('deleteInsContactInfo');



    Route::post('/editInsLicenseInfo',[AdminInsuranceController::class,'editInsLicenseInfo'])->name('editInsLicenseInfo');



    Route::post('/editInsRatingInfo',[AdminInsuranceController::class,'editInsRatingInfo'])->name('editInsRatingInfo');



    Route::post('/updateInsRatingInfo',[AdminInsuranceController::class,'updateInsRatingInfo'])->name('updateInsRatingInfo');



    Route::post('/deleteInsRatingInfo/{id}',[AdminInsuranceController::class,'deleteInsRatingInfo'])->name('deleteInsRatingInfo');



    Route::post('/deleteInsAppRequirementInfo/{id}',[AdminInsuranceController::class,'deleteInsAppRequirementInfo'])->name('deleteInsAppRequirementInfo');

    



    Route::post('/deleteInsLicenseInfo/{id}',[AdminInsuranceController::class,'deleteInsLicenseInfo'])->name('deleteInsLicenseInfo');





    Route::get('/Ganesh-Admin/stateNameEditInsurance',[AdminInsuranceController::class,'stateNameEditInsurance'])->name('stateNameEditInsurance');



    Route::get('insurance/checkproduct',[AdminInsuranceController::class,'checkproduct'])->name('insurance.checkproduct');



    Route::post('/Ganesh-Admin/updateStateInsuranceProduct',[AdminInsuranceController::class,'updateStateInsuranceProduct'])->name('updateStateInsuranceProduct');



    Route::post('/addInsRatingInfo',[AdminInsuranceController::class,'addInsRatingInfo'])->name('insurance.addInsRatingInfo');

   

    Route::post('/addInsQuestionInfo',[AdminInsuranceController::class,'addInsQuestionInfo'])->name('insurance.addInsQuestionInfo');



    Route::post('/addInsTasktodoInfo',[AdminInsuranceController::class,'addInsTasktodoInfo'])->name('insurance.addInsTasktodoInfo');



    Route::post('/addInsQuestionInfoup',[AdminInsuranceController::class,'addInsQuestionInfoup'])->name('insurance.addInsQuestionInfoup');



    Route::post('/updateInsagreement',[AdminInsuranceController::class,'updateInsagreement'])->name('updateInsagreement');



    Route::post('/editInsagreement',[AdminInsuranceController::class,'editInsagreement'])->name('editInsagreement');



    Route::post('/editInsQuestionInfo',[AdminInsuranceController::class,'editInsQuestionInfo'])->name('editInsQuestionInfo');



    Route::post('/editInsTasktodoInfo',[AdminInsuranceController::class,'editInsTasktodoInfo'])->name('editInsTasktodoInfo');



    Route::post('/editInsQuestionInfoup',[AdminInsuranceController::class,'editInsQuestionInfoup'])->name('editInsQuestionInfoup');



    Route::post('/addInsCommissionInfo',[AdminInsuranceController::class,'addInsCommissionInfo'])->name('insurance.addInsCommissionInfo');



    Route::post('/addInsCommissionInfowolseler',[AdminInsuranceController::class,'addInsCommissionInfowolseler'])->name('insurance.addInsCommissionInfowolseler');

    



    



    Route::post('/editInsCommissionInfo',[AdminInsuranceController::class,'editInsCommissionInfo'])->name('editInsCommissionInfo');



    Route::post('/editInsBondInfo',[AdminInsuranceController::class,'editInsBondInfo'])->name('editInsBondInfo');



    Route::post('/editInshealthInfo',[AdminInsuranceController::class,'editInshealthInfo'])->name('editInshealthInfo');



    Route::post('/addagentInsCommissionInfo',[AdminAgentController::class,'addagentInsCommissionInfo'])->name('agent.addagentInsCommissionInfo');



    Route::post('/getcompanyselectsate',[AdminAgentController::class,'getcompanyselectsate'])->name('agent.getcompanyselectsate');

    



    



    Route::post('/updateInsQuestionInfo',[AdminInsuranceController::class,'updateInsQuestionInfo'])->name('updateInsQuestionInfo');



    Route::post('/updateInstasktodoInfo',[AdminInsuranceController::class,'updateInstasktodoInfo'])->name('updateInstasktodoInfo');



    Route::post('/updateInsQuestionInfoup',[AdminInsuranceController::class,'updateInsQuestionInfoup'])->name('updateInsQuestionInfoup');



    Route::post('/updateInsCommissionInfo',[AdminInsuranceController::class,'updateInsCommissionInfo'])->name('updateInsCommissionInfo');



    Route::post('/updateInsBondInfo',[AdminInsuranceController::class,'updateInsBondInfo'])->name('updateInsBondInfo');



    Route::post('/updateInshelthInfo',[AdminInsuranceController::class,'updateInshelthInfo'])->name('updateInshelthInfo');



    Route::post('/deleteINSQuestionInfo/{id}',[AdminInsuranceController::class,'deleteINSQuestionInfo'])->name('deleteINSQuestionInfo');



    Route::post('/deleteInstasktodoInfo/{id}',[AdminInsuranceController::class,'deleteInstasktodoInfo'])->name('deleteInstasktodoInfo');



    Route::post('/deleteInsQuestionInfoup/{id}',[AdminInsuranceController::class,'deleteInsQuestionInfoup'])->name('deleteInsQuestionInfoup');



    Route::post('/deleteInsQuestionInfoagreement/{id}',[AdminInsuranceController::class,'deleteInsQuestionInfoagreement'])->name('deleteInsQuestionInfoagreement');



    Route::post('/deleteInsCommissionInfo/{id}',[AdminInsuranceController::class,'deleteInsCommissionInfo'])->name('deleteInsCommissionInfo');



    Route::post('/addagentanyde',[AdminProfileController::class,'addagentanyde'])->name('profile.addagentanyde');



    Route::post('/addContactInsurance',[AdminProfileController::class,'addContactInsurance'])->name('profile.addContactInsurance');



    Route::post('/addContactInscheckpofes',[AdminProfileController::class,'addContactInscheckpofes'])->name('profile.addContactInscheckpofes');

   Route::post('/addContactInscheckpofes1',[AdminProfileController::class,'addContactInscheckpofes1'])->name('profile.addContactInscheckpofes1');

   Route::post('/editInsuranceLicense',[AdminProfileController::class,'editInsuranceLicense'])->name('editInsuranceLicense');

    Route::post('/editContactInsurance',[AdminProfileController::class,'editContactInsurance'])->name('profile.editContactInsurance');

   Route::post('/adminworkstatuslicen', [AdminWorkstatusController::class,'adminworkstatuslicen'])->name('adminworkstatuslicen.store');

    Route::post('/teams', [VendorController::class,'teams'])->name('teams');

      Route::post('/add-customer',[AdminCustomerController::class,'addCustomer'])->name('addCustomer');



    Route::get('adminworkstatus/destroylicense/{id}',[AdminWorkstatusController::class,'destroylicense'])->name('adminworkstatus.destroylicense');

     Route::get('/getAdminlicensedata',[AdminWorkstatusController::class,'getbuslicense'])->name('getbuslicense');

  Route::post('/updatingeprolicense',[AdminWorkstatusController::class,'updatingeprolicense'])->name('adminworkstatus.updatingeprolicense');

 Route::get('/getadminlic',[AdminWorkstatusController::class,'getadminlic']);

  Route::get('/removeteams',[VendorController::class,'removeteams'])->name('removeteams');



Route::get('/getAdminformationdata',[AdminWorkstatusController::class,'getformation'])->name('getformation');

Route::post('/adminworkstatus/update',[AdminWorkstatusController::class,'update'])->name('adminworkstatus.update');



Route::post('adminworkstatus/addnewbanking', [AdminWorkstatusController::class,'addnewbanking'])->name('adminworkstatus.addnewbanking');

Route::get('getbankcodenew',[AdminWorkstatusController::class,'getbankcodes']);

Route::get('adminworkstatus/newbankingdelete/{id}',[AdminWorkstatusController::class,'newbankingdelete'])->name('adminworkstatus.newbankingdelete');

Route::get('/getAdminnewbank',[AdminWorkstatusController::class,'getnewbank']);

Route::post('adminworkstatus/updatenewbanking', [AdminWorkstatusController::class,'updatenewbanking'])->name('adminworkstatus.updatenewbanking');

Route::post('adminworkstatus/storefederal', [AdminWorkstatusController::class,'storefederal'])->name('adminworkstatus.storefederal');





Route::get('/workstatus/certireset', [AdminWorkstatusController::class,'resetcerti'])->name('pcerti.reset');

Route::post('Ganesh-Admin/workstatus/getpagreementsviewsnewadd',[AdminWorkstatusController::class,'getagreementsviewsnewadd'])->name('getpagreementsviewsnewadd');

Route::post('/getpagreementsviews',[AdminWorkstatusController::class,'getagreementsviews'])->name('getpagreementsviews');

Route::post('/insertcertificate', [AdminWorkstatusController::class,'insertpData'])->name('insert.certificate.pdata');

Route::post('/add-certificate', [AdminWorkstatusController::class,'CertificateAdd'])->name('CertificateAdd');



Route::get('/certificates/{certi_id}', [AdminWorkstatusController::class,'delete'])->name('CertificateDelete');



Route::get('/deletetranstype/{id}', [AdminWorkstatusController::class,'deletetranstype'])->name('deletetranstype');

Route::post('/storetranstype', [AdminWorkstatusController::class,'storetranstype'])->name('storetranstype');

/* Route::post('/storeminutes', 'admin\AdminWorkstatusController@storeminutes')->name('storeminutes');

 */

Route::post('/updatetranstype/{id}',[AdminWorkstatusController::class,'updatetranstype'])->name('updatetranstype');

Route::get('/gettranstypedata',[AdminWorkstatusController::class,'gettranstype']);



Route::post('Ganesh-Admin/workstatus/getagreementsviewsnewadd',[AdminWorkstatusController::class,'getagreementsviewsnewadd'])->name('getagreementsviewsnewadd');

Route::get('/get-shareholder-admindata',[AdminWorkstatusController::class,'getShareholderData'] )->name('shareholder.admindata');



Route::get('/gettransferdata',[AdminWorkstatusController::class,'gettransferdata']);





Route::post('/add-fromto-trans', [AdminWorkstatusController::class,'addfromtotrans'])->name('fromto.add');

Route::post('/delete-fromto-trans', [AdminWorkstatusController::class,'deleteaddfromtotrans'])->name('fromto.delete');

Route::post('/get-fromto-trans', [AdminWorkstatusController::class,'getfromtoName'])->name('fromto.get');

Route::post('/update-fromto-trans',  [AdminWorkstatusController::class,'updatefromto'])->name('fromto-trans');

Route::post('/storeminutes', [AdminWorkstatusController::class,'storeminutes'])->name('storeminutes');

Route::get('/getMinutesdata',[AdminWorkstatusController::class,'getMinutes']);

Route::get('/getaggrementminutess',[AdminWorkstatusController::class,'getaggrementminutess']);

Route::get('/getaggrementminutes',[AdminWorkstatusController::class,'getaggrementminutes']);

Route::get('/getpaggrementmindata',[AdminWorkstatusController::class,'getaggrementmindata']);



Route::post('Ganesh-Admin/workstatus/updatedocument',[AdminWorkstatusController::class,'updatedocument'])->name('adminworkstatus.updatedocument');



Route::get('/getaggrementtypedoc',[AdminWorkstatusController::class,'getaggrementtypedoc']);

Route::get('destroydocument/{id}', [AdminWorkstatusController::class,'destroyadmindocument'])->name('adminworkstatus.destroydocument');

Route::get('/getpaggrementdocdata',[AdminWorkstatusController::class,'getaggrementdocdata']);

Route::get('/getaggrementdocdatas',[AdminWorkstatusController::class,'getaggrementdocdatas']);

Route::get('/getaggrementtypedocs',[AdminWorkstatusController::class,'getaggrementtypedocs']);



Route::post('/storeminutes', [AdminWorkstatusController::class,'storeminutes'])->name('storeminutes');

Route::post('/updateminutes/{id}',[AdminWorkstatusController::class,'updateminutes'])->name('updateminutes');

Route::get('/deleteminutes/{id}', [AdminWorkstatusController::class,'deleteminutes'])->name('deleteminutes');



Route::post('adminworkstatus/storefederal', [AdminWorkstatusController::class,'storefederal'])->name('adminworkstatus.storefederal');

Route::post('adminworkstatus/updatetaxation', [AdminWorkstatusController::class,'updatetaxation'])->name('adminworkstatus.updatetaxation');

    Route::post('/editcoversationsheet',[AdminEmployeeController::class,'editcoversationsheet'])->name('editcoversationsheet');

   

   Route::post('/deletecoversationsheet/{id}',[AdminEmployeeController::class,'deletecoversationsheet'])->name('deletecoversationsheet');

      Route::post('/deletecoversationsheetemp/{id}',[AdminEmployeeController::class,'deletecoversationsheetemp'])->name('deletecoversationsheetemp');



    Route::get('adminworkstatus/destroyfedtax/{id}', [AdminWorkstatusController::class,'destroyfedtax'])->name('adminworkstatus.destroyfedtax');

        Route::get('/getAdmintaxtiondata',[AdminWorkstatusController::class,'gettaxation']);



    Route::post('workstatus/addtaxation', [AdminWorkstatusController::class,'addtaxation'])->name('workstatus.addtaxation');



   Route::get('/getadminClienttaxationdata',[AdminWorkstatusController::class,'getadminclienttaxation']);



    Route::post('workstatus/updateworktaxation', [AdminWorkstatusController::class,'updateworktaxation'])->name('adminworkstatus.updateworktaxation');



    Route::get('workstatus/destroytaxation/{id}', [AdminWorkstatusController::class,'destroytaxation'])->name('adminworkstatus.destroytaxation');



    Route::post('/add-admincustomer-product',[AdminCustomerController::class,'addCustomerproduct'])->name('admin.addCustomerproduct');



    Route::post('/add-customer-comm-product',[AdminCustomerController::class,'addCustomercommproduct'])->name('addCustomercommproduct');

    Route::post('/add-customer-comm-industry',[AdminCustomerController::class,'addCustomercommindustry'])->name('addCustomercommindustry');



    Route::post('/edit-customer-comm-industry',[AdminCustomerController::class,'editCustomercommindustry'])->name('editCustomercommindustry');



    Route::post('/renew-customer-comm-industry',[AdminCustomerController::class,'renewCustomercommindustry'])->name('renewCustomercommindustry');



  Route::post('/add-customer-personal-industry',[AdminCustomerController::class,'addCustomerpersonalindustry'])->name('addCustomerpersonalindustry');

      Route::post('/edit-customer-personal-industry',[AdminCustomerController::class,'editCustomerpersonalindustry'])->name('editCustomerpersonalindustry');

   Route::post('/renew-customer-personal-industry',[AdminCustomerController::class,'renewCustomerpersonalindustry'])->name('renewCustomerpersonalindustry');

       Route::post('/add-customer-comm-bond',[AdminCustomerController::class,'addCustomercommbond'])->name('addCustomercommbond');

        Route::post('/update-customer-comm-bond', [AdminCustomerController::class,'updateCustomercommbond'])->name('updateCustomercommbond');



         Route::post('/edit-customer-comm-bond',[AdminCustomerController::class,'editCustomercommbond'])->name('editCustomercommbond');

        Route::post('/add-customer-bond',[AdminCustomerController::class,'addCustomerbond'])->name('addCustomerbond');

        Route::post('/editcommbond',[AdminCustomerController::class,'editcommbond'])->name('editcommbond');

        Route::post('/deletebondtype',[AdminCustomerController::class,'deletebondtype'])->name('deletebondtype');

        Route::post('/edit-customer-bond',[AdminCustomerController::class,'editCustomercommbond'])->name('editCustomercommbond');

        Route::post('/renew-customer-bond',[AdminCustomerController::class,'renewCustomercommbond'])->name('renewCustomercommbond');



       Route::get('/get-health-products', [AdminCustomerController::class,'getHealthProducts'])->name('get.health.products');

       Route::post('/add-customer-comm-health',[AdminCustomerController::class,'addCustomercommhealth'])->name('addCustomercommhealth');

        Route::post('/add-customer-health',[AdminCustomerController::class,'addCustomerhealth'])->name('addCustomerhealth');

      Route::post('/editcommhealth',[AdminCustomerController::class,'editcommhealth'])->name('editcommhealth'); 

     Route::post('/deletehealthtype',[AdminCustomerController::class,'deletehealthtype'])->name('deletehealthtype');

       Route::post('/edit-customer-health',[AdminCustomerController::class,'editCustomercommhealth'])->name('editCustomercommhealth'); 

         Route::post('/renew-customer-health',[AdminCustomerController::class,'renewCustomercommhealth'])->name('renewCustomercommhealth');

        Route::post('/delete-health-industry', [AdminCustomerController::class,'deletehealth'])->name('delete.health');



       Route::post('/delete-emphealth-industry', [empAdminCustomerController::class,'deletehealth'])->name('empdelete.health');

        Route::get('/get-emphealth-products',[empAdminCustomerController::class,'getHealthProducts'])->name('get.emphealth.products');

      Route::post('/editeInshealthInfo',[EmployeeInsuranceController::class,'editInshealthInfo'])->name('editeInshealthInfo');

        Route::post('/updateeInshelthInfo',[EmployeeInsuranceController::class,'updateInshelthInfo'])->name('updateeInshelthInfo');

        Route::post('/deleteeInsurancehelth/{id}',[EmployeeInsuranceController::class,'deleteInsurancehelth'])->name('deleteeInsurancehelth');



         Route::get('/get-life-products', [AdminCustomerController::class,'getLifeProducts'])->name('get.life.products');

         Route::post('/add-customer-comm-life',[AdminCustomerController::class,'addCustomercommlife'])->name('addCustomercommlife');

       Route::post('/delete-life-industry', [AdminCustomerController::class,'deletelife'])->name('delete.life');

      Route::post('/add-customer-life',[AdminCustomerController::class,'addCustomerlife'])->name('addCustomerlife'); 

       Route::post('/deletelifetype',[AdminCustomerController::class,'deletelifetype'])->name('deletelifetype');

      Route::post('/editcommlife',[AdminCustomerController::class,'editcommlife'])->name('editcommlife');

      Route::post('/editcommannuity',[AdminCustomerController::class,'editcommannuity'])->name('editcommannuity');



       Route::post('/edit-customer-life',[AdminCustomerController::class,'editCustomercommlife'])->name('editCustomercommlife'); 

     Route::post('/renew-customer-life',[AdminCustomerController::class,'renewCustomercommlife'])->name('renewCustomercommlife');



         Route::post('/deleteannuitytype',[AdminCustomerController::class,'deleteannuitytype'])->name('deleteannuitytype');

        Route::post('/renew-customer-annuity',[AdminCustomerController::class,'renewCustomercommannuity'])->name('renewCustomercommannuity');

       Route::post('/edit-customer-annuity',[AdminCustomerController::class,'editCustomercommannuity'])->name('editCustomercommannuity');

        Route::post('/deleteInsurancelife/{id}',[AdminInsuranceController::class,'deleteInsurancelife'])->name('deleteInsurancelife');

         Route::post('/editInslifeInfo',[AdminInsuranceController::class,'editInslifeInfo'])->name('editInslifeInfo');

        Route::post('/updateInslifeInfo',[AdminInsuranceController::class,'updateInslifeInfo'])->name('updateInslifeInfo');







         



        Route::get('/get-health-anuity', [AdminCustomerController::class,'getanuity'])->name('get.health.anuity');

       Route::get('/get-annuity-products', [AdminCustomerController::class,'getAnnuityProducts'])->name('get.annuity.products');

       Route::post('/add-customer-comm-annuity',[AdminCustomerController::class,'addCustomercommannuity'])->name('addCustomercommannuity');

        Route::post('/delete-annuity-industry', [AdminCustomerController::class,'deleteannuity'])->name('delete.annuity');



       Route::post('/editInsannuityInfo',[AdminInsuranceController::class,'editInsannuityInfo'])->name('editInsannuityInfo');

        Route::post('/updateInsannuityInfo',[AdminInsuranceController::class,'updateInsannuityInfo'])->name('updateInsannuityInfo');

      Route::post('/deleteInsuranceannuity/{id}',[AdminInsuranceController::class,'deleteInsuranceannuity'])->name('deleteInsuranceannuity');

        /*  Route::post('/add-customer-comm-health','admin\AdminCustomerController@addCustomercommhealth')->name('addCustomercommhealth');

        Route::post('/add-customer-health','admin\AdminCustomerController@addCustomerhealth')->name('addCustomerhealth');

        Route::post('/editcommhealth','admin\AdminCustomerController@editcommhealth')->name('editcommhealth');

        Route::post('/deletehealthtype','admin\AdminCustomerController@deletehealthtype')->name('deletehealthtype');

        Route::post('/edit-customer-health','admin\AdminCustomerController@editCustomercommhealth')->name('editCustomercommhealth');

        Route::post('/renew-customer-health','admin\AdminCustomerController@renewCustomercommhealth')->name('renewCustomercommhealth'); */





        Route::post('/delete-bond-industry', [AdminCustomerController::class,'deletebond'])->name('delete.bond');



        Route::post('/add-empcustomer-comm-product',[empAdminCustomerController::class,'addCustomercommproduct'])->name('empaddCustomercommproduct');

          Route::post('/add-empcustomer-comm-industry',[empAdminCustomerController::class,'addCustomercommindustry'])->name('empaddCustomercommindustry');

        Route::post('/edit-empcustomer-comm-industry',[empAdminCustomerController::class,'editCustomercommindustry'])->name('empeditCustomercommindustry');

        Route::post('/renew-empcustomer-comm-industry',[empAdminCustomerController::class,'renewCustomercommindustry'])->name('emprenewCustomercommindustry');



        Route::post('/add-empcustomer-comm-bond',[empAdminCustomerController::class,'addCustomercommbond'])->name('empaddCustomercommbond');

        Route::post('/delete-empbond-industry', [empAdminCustomerController::class,'deletebond'])->name('empdelete.bond');

        Route::get('/get-life-eproducts',[empAdminCustomerController::class,'getLifeProducts'])->name('get.life.eproducts');

       Route::post('/add-ecustomer-comm-life',[empAdminCustomerController::class,'addCustomercommlife'])->name('addeCustomercommlife');



        Route::post('/delete-life-eindustry', [empAdminCustomerController::class,'deletelife'])->name('edelete.life');



        Route::post('/add-ecustomer-life',[empAdminCustomerController::class,'addCustomerlife'])->name('addeCustomerlife');



        Route::post('/add-ecustomer-annuity',[empAdminCustomerController::class,'addCustomerannuity'])->name('addeCustomerannuity');



        Route::post('/deleteelifetype',[empAdminCustomerController::class,'deletelifetype'])->name('deleteelifetype');

      Route::post('/deleteeannuitytype',[empAdminCustomerController::class,'deleteannuitytype'])->name('deleteeannuitytype');

        Route::post('/editecommlife',[empAdminCustomerController::class,'editcommlife'])->name('editecommlife'); 

        Route::post('/edit-ecustomer-life',[empAdminCustomerController::class,'editCustomercommlife'])->name('editeCustomercommlife');



      Route::post('/edit-ecustomer-annuity',[empAdminCustomerController::class,'editCustomercommannuity'])->name('editeCustomercommannuity');



        Route::post('/renew-ecustomer-life',[empAdminCustomerController::class,'renewCustomercommlife'])->name('reneweCustomercommlife');



        Route::post('/editecommannuity',[empAdminCustomerController::class,'editcommannuity'])->name('editecommannuity');



         Route::post('/renew-ecustomer-annuity',[empAdminCustomerController::class,'renewCustomercommannuity'])->name('reneweCustomercommannuity');



        Route::post('/deleteeInsurancelife/{id}',[EmployeeInsuranceController::class,'deleteInsurancelife'])->name('deleteeInsurancelife');

        Route::post('/editeInslifeInfo',[EmployeeInsuranceController::class,'editInslifeInfo'])->name('editeInslifeInfo');

        Route::post('/updateeInslifeInfo',[EmployeeInsuranceController::class,'updateInslifeInfo'])->name('updateeInslifeInfo');





          Route::post('/add-customer-empbond',[empAdminCustomerController::class,'addCustomerbond'])->name('empaddCustomerbond');

        Route::post('/empdeletebondtype',[empAdminCustomerController::class,'deletebondtype'])->name('empdeletebondtype');

        Route::post('/edit-empcustomer-bond',[empAdminCustomerController::class,'editCustomercommbond'])->name('empeditCustomercommbond');

        Route::post('/empeditcommbond',[empAdminCustomerController::class,'editcommbond'])->name('empeditcommbond');

        Route::post('/renew-empcustomer-bond',[empAdminCustomerController::class,'renewCustomercommbond'])->name('emprenewCustomercommbond');



        /* emp health */



        Route::get('/get-emphealth-products', [empAdminCustomerController::class,'getHealthProducts'])->name('get.emphealth.products');

        Route::post('/add-customer-comm-emphealth',[empAdminCustomerController::class,'addCustomercommhealth'])->name('empaddCustomercommhealth');

        Route::post('/add-customer-emphealth',[empAdminCustomerController::class,'addCustomerhealth'])->name('empaddCustomerhealth');

        Route::post('/empeditcommhealth',[empAdminCustomerController::class,'editcommhealth'])->name('empeditcommhealth');

        Route::post('/empdeletehealthtype',[empAdminCustomerController::class,'deletehealthtype'])->name('empdeletehealthtype');

        Route::post('/empedit-customer-health',[empAdminCustomerController::class,'editCustomercommhealth'])->name('empeditCustomercommhealth');

        Route::post('/emprenew-customer-health',[empAdminCustomerController::class,'renewCustomercommhealth'])->name('emprenewCustomercommhealth');



        Route::post('/editcomm',[AdminCustomerController::class,'editcomm'])->name('editcomm');

        Route::post('/editfinancedata',[AdminCustomerController::class,'editfinancedata'])->name('editfinancedata');

         Route::post('/deletefinnins',[AdminCustomerController::class,'deletefinnins'])->name('deletefinnins');

        Route::post('/addfinance-data',[AdminCustomerController::class,'addfinancedata'])->name('addfinancedata');

        Route::post('/editfinance',[AdminCustomerController::class,'editfinance'])->name('editfinance');



         Route::post('/editpersonal',[AdminCustomerController::class,'editpersonal'])->name('editpersonal');



         Route::post('/deleteproductypeadmin',[AdminCustomerController::class,'deleteproductype'])->name('deleteproductypeadmin');



        Route::post('/deleteproductypeemp',[empAdminCustomerController::class,'deleteproductype'])->name('deleteproductypeemp');



      Route::post('/editMemberContactInfo',[AdminCustomerController::class,'editMemberContactInfo'])->name('editMemberContactInfo');

        Route::post('/deletecommtype',[AdminCustomerController::class,'deletecommtype'])->name('deletecommtype');



       Route::post('/deletepersonaltype',[AdminCustomerController::class,'deletepersonaltype'])->name('deletepersonaltype');



      Route::get('employee/employeegetcountycod',[EmployeeProfileController::class,'getcountycode2emp']);



      Route::post('/empdeletecommtype',[empAdminCustomerController::class,'deletecommtype'])->name('empdeletecommtype');



        Route::post('/empsaveInsuranceBond',[EmployeeInsuranceController::class,'employeesaveInsuranceBond'])->name('employee.insurance.bond.save');



        Route::post('/empeditFormInfo',[empFormsController::class,'empeditFormInfo'])->name('empeditFormInfo');



        Route::post('/empformUpdate',[empFormsController::class,'empformUpdate'])->name('empformUpdate');



        Route::post('/addInsLicenseInfoagreem',[AdminInsuranceController::class,'addInsLicenseInfoagreem'])->name('insurance.addInsLicenseInfoagreem');

          Route::post('/addnotesrelatedinlice1',[empAdminAgentController::class,'addnotesrelatedinlice1'])->name('addnotesrelatedinlice1');

      Route::post('/insurancelidestroy1/{id}',[empAdminAgentController::class,'insurancelidestroy1'])->name('insurancelidestroy1');



     Route::post('/editcoversationsheetinli',[AdminEmployeeController::class,'editcoversationsheetinli'])->name('editcoversationsheetinli');



     Route::post('employee/empaddcoversationsheet',[HomeController::class,'empaddcoversationsheet'])->name('employee.empaddcoversationsheet');



    Route::post('/empaddcoversationsheetemp',[empBankController::class,'addcoversationsheet'])->name('empaddcoversationsheetemp');



      Route::post('/updatecoversationsheetedit1',[empAdminAgentController::class,'updatecoversationsheetedit1'])->name('updatecoversationsheetedit1');



     Route::post('/editcoversationsheetinliagent',[HomeController::class,'editcoversationsheetinliagent'])->name('editcoversationsheetinliagent');



    Route::post('/editcoversationsheetinliagreement',[HomeController::class,'editcoversationsheetinliagreement'])->name('editcoversationsheetinliagreement');



     Route::post('/relatednames',[HomeController::class,'relatednames'])->name('relatednames');

     Route::post('/editnotesheet',[AdminEmployeeController::class,'editnotesheet'])->name('editnotesheet');  

    // Route::get('/Contactcode',[AdminFrontQuoteController::class,'getthecode']);
    Route::post('/Contactcode', [AdminFrontQuoteController::class, 'getthecode']);

       Route::post('/empadddepartment','employee\AdminInsuranceController@adddepartment')->name('empadddepartment');

       Route::post('/empupdatedepartment','employee\AdminInsuranceController@updatedepartment')->name('empupdatedepartment');

       Route::post('/empdeletedepartment','employee\AdminInsuranceController@deletedepartment')->name('empdeletedepartment');

       Route::post('/empaddposition','employee\AdminInsuranceController@addposition')->name('empaddposition');

       

       Route::get('/get-empcommission-rate','employee\AdminInsuranceController@getcommissionrate')->name('empgetcommissionrate');

       Route::post('/empupdateposition','employee\AdminInsuranceController@updateposition')->name('empupdateposition');

       Route::post('/empdeleteposition','employee\AdminInsuranceController@deleteposition')->name('empdeleteposition');





       Route::prefix('Agencyagent')->group(function() {



         Route::get('login', 'Agencyagent\Auth\LoginController@showLoginForm');

          Route::post('login', 'Agencyagent\Auth\LoginController@login')->name('Agencyagent.login');

          Route::resource('/agentadmintask','Agencyagent\AdmintasksController');

          Route::post('/agencyagentaddnotesrelateds',['as'=>'agencyagentaddnotesrelateds','uses'=>'Agencyagent\AdmintasksController@agencyagentaddnotesrelateds']);

          Route::post('/agencyagentupdatenotesheet','Agencyagent\AdmintasksController@agencyagentupdatenotesheet')->name('agencyagentupdatenotesheet');

          Route::post('/agencyagentdeletenotesheet/{id}','Agencyagent\AdmintasksController@agencyagentdeletenotesheet')->name('agencyagentdeletenotesheet');

          Route::post('/agencyagentnotesrelateds',['as'=>'agencyagentnotesrelateds','uses'=>'Agencyagent\AdmintasksController@agencyagentnotesrelateds']);

          Route::get('Agencyagentminusnotes/','Agencyagent\AdmintasksController@Agencyagentminusnotes')->name('Agencyagentminusnotes');

          Route::get('Agencyagentupdatearalatednamesnote/','Agencyagent\AdmintasksController@Agencyagentupdatearalatednamesnote')->name('Agencyagentupdatearalatednamesnote');





          Route::post('/addcoversationsheetsagencyagent',['as'=>'addcoversationsheetsagencyagent','uses'=>'Agencyagent\AgencyagentProfileController@addcoversationsheetsagencyagent']); 

          Route::post('/agencyagentupdatecoversationsheetedit','Agencyagent\AgencyagentProfileController@agencyagentupdatecoversationsheetedit')->name('agencyagentupdatecoversationsheetedit');

          Route::post('/agencyagendeletecoversationsheet/{id}','Agencyagent\AgencyagentProfileController@agencyagendeletecoversationsheet')->name('agencyagendeletecoversationsheet');

          Route::post('/agencyagentrelatednames',['as'=>'agencyagentrelatednames','uses'=>'Agencyagent\AgencyagentProfileController@agencyagentrelatednames']);

          Route::get('agencyagenminusconveration/','Agencyagent\AgencyagentProfileController@agencyagenminusconveration')->name('agencyagenminusconveration');

          Route::get('agencyageupdatearalatednamessheet/','Agencyagent\AgencyagentProfileController@agencyageupdatearalatednamessheet')->name('agencyageupdatearalatednamessheet');

          Route::get('/agencyageremoverelated', ['as' => 'agencyageremoverelated', 'uses' => 'Agencyagent\AgencyagentProfileController@agencyageremoverelated']);



          Route::get('Agencyagentdashboard', 'Agencyagent\AgencyagentDashboardController@index')->name('Agencyagent.customerdashboard');

          Route::post('logout', 'Agencyagent\Auth\LoginController@logout')->name('Agencyagent.logout');

          Route::resource('Agencyagentprofile', 'Agencyagent\AgencyagentProfileController');

          Route::post('/updatedetails/{id}', ['as' => 'profile.updatedetails', 'uses' => 'Agencyagent\AgencyagentProfileController@updatedetails']);



    });



   Route::get('/getAggreCounty',[AggrementController::class,'getAggreCounty']);



   Route::get('/geteTrainingdataemp',[EmployeeProfileController::class,'geteTrainingdataemp']);

  Route::post('employee/eupdatetraining',[EmployeeProfileController::class,'eupdatetraining'])->name('employee.eupdatetraining');

   Route::get('/getusertype',[RulesController::class,'getusertype']);

   Route::get('/type-profession', 'admin\AdminProfileController@getTypeProfession')->name('type.professional');

   Route::get('/type-professions', [AdminWorkstatusController::class,'getTypeProfession'])->name('type.professionall');

   Route::get('/edit-profession', 'admin\AdminProfileController@editTypeProfession')->name('edit.profesional');

    Route::post('/updateprolic', 'admin\AdminProfileController@updateprolic')->name('adminprofile.updateprolic');

    Route::get('/faderal', [AdminProfileController::class,'getfaderal'])->name('getfaderal');



    Route::get('/getfaderalsss', [AdminProfileController::class,'getfaderalss'])->name('getfaderalss');



    Route::post('Ganesh-Admin/adminprofile/getfederaldata',['as'=>'adminprofile.getfederaldata','uses'=>'admin\AdminProfileController@getfederaldata']);

    Route::get('/getforms','admin\AdminProfileController@getformss');



  Route::get('/year-origin', [AdminWorkstatusController::class,'getYearOrigin'])->name('year.origin');

    Route::get('/stateyear-origin', [AdminWorkstatusController::class,'getstateYearOrigin'])->name('stateyear.origin');

    Route::get('/get-bonds-by-state', [AdminQuoteController::class,'getBondsByState']);



    Route::get('/get-type', [AdminQuoteController::class,'getType'])->name('get.type');



     Route::get('/get-client', [AdminQuoteController::class,'getClient'])->name('get.client_name');

  Route::get('workstatus/destroystatetax/{id}', [AdminWorkstatusController::class,'destroystatetax'])->name('workstatus.destroystatetax');



    Route::get('/getAdmintaxtionstatedata',[AdminWorkstatusController::class,'gettaxationstatedata']);



    Route::post('adminworkstatus/updatestatetaxation', [AdminWorkstatusController::class,'updatestatetaxation'])->name('adminworkstatus.updatestatetaxation');



    Route::get('/get-types', 'brokeragent\AdminQuoteController@getTypes')->name('get.types');



    Route::get('/get-clientss', 'brokeragent\AdminQuoteController@getClients')->name('get.client_namess');



    Route::get('/getproductss','brokeragent\AdminQuoteController@getproductss');



    Route::get('/get-types', 'customerss\QuoteController@getTypes')->name('get.types');



    Route::get('/get-clients', 'customerss\QuoteController@getClients')->name('get.client_names');



    Route::get('/getproducts','customerss\QuoteController@getproducts');



    Route::get('/get-clientt', [EmployeeQuoteController::class,'getClientt'])->name('get.client_namee');



     Route::get('/getproductt',[EmployeeQuoteController::class,'getproductt']);



     Route::get('/get-emppersonal-data', [empAdminCustomerController::class,'getPersonalData']);



   /*  Route::get('/getProductTypes', 'admin\AdminCustomerController@getProductTypes')->name('getProductTypes'); */

     Route::get('/get-personal-data', [AdminCustomerController::class,'getPersonalData']);



 Route::get('/get-memberid-data', [AdminCustomerController::class,'getMemberidData']);



    Route::get('/get-inccomapny-data', [AdminInsuranceController::class,'getinccomapnyidData']);



    Route::get('/get-agencomapny-data', [AdminAgentController::class,'getagenidData']);



   Route::get('/get-empagencomapny-data',[empAdminAgentController::class,'getagenidData']);

   Route::get('/get-empagenveluecomapny-data', [empAdminAgentController::class,'getagenidDatavelue']);

   Route::get('/get-empageid-data', [empAdminAgentController::class,'getIdDataage']);

   



   Route::get('/get-agenveluecomapny-data', [AdminAgentController::class,'getagenidDatavelue']);



    Route::get('/get-ageid-data', [AdminAgentController::class,'getIdDataage']);



     Route::get('/get-id-data', [AdminCustomerController::class,'getIdData']);



    Route::get('/get-incid-data',[AdminInsuranceController::class,'getIdDatainc']);



   Route::get('/get-agepersonal-data', [AdminCustomerController::class,'getPersonalData']);



   Route::get('/get-commercial-data', [AdminCustomerController::class,'getCommercialData']);



     Route::post('/emprelatednames',[empAdminProductBond::class,'relatednames'])->name('emprelatednames');

   Route::post('/editcovObligees',[empAdminProductBond::class,'editcovObligees'])->name('editcovObligees');

   Route::post('/updateObligeeeditdetail',[empAdminProductBond::class,'updateObligeeeditdetail'])->name('updateObligeeeditdetail');

   Route::get('/quote-addres', [empAdminProductBond::class,'destroyaddree'])->name('quote-addres.destroy');



   Route::post('/relatednamee','customerss\QuoteController@relatednamee')->name('relatednamee');

   Route::post('/editcovObliges','customerss\QuoteController@editcovObliges')->name('editcovObliges');

   Route::post('/updateObligeeeditdetaill', 'customerss\QuoteController@updateObligeeeditdetaill')->name('updateObligeeeditdetaill');

   Route::get('/quote-addree', 'customerss\QuoteController@destroyaddre')->name('quote-addree.destroy');



   Route::resource('/agentquote', BrokerAdminQuoteController::class);

   Route::post('/agentrelatednamee','brokeragent\AdminQuoteController@relatednamee')->name('agentrelatednamee');

   Route::post('/agenteditcovObliges','brokeragent\AdminQuoteController@editcovObliges')->name('agenteditcovObliges');

   Route::post('/agentupdateObligeeeditdetaill', 'brokeragent\AdminQuoteController@updateObligeeeditdetaill')->name('agentupdateObligeeeditdetaill');

   Route::get('/agent-quote-addree', 'brokeragent\AdminQuoteController@destroyaddre')->name('agent-quote-addree.destroy');



    /* Route::get('/empsubcategoryajax','employee\EmployeeQuoteController@subcategoryajax')->name('empsubcategoryajax'); */

    Route::post('/addeCity',[empAdminCountryController::class,'addCity'])->name('empcountry.addCity');

    Route::post('deleteCity/{id}', [empAdminCountryController::class,'deleteCitys'])->name('empcountry.deleteCity');



    Route::get('/getConversation_sheet_data',[CommonController::class,'getConversation_sheet_data']);

   Route::get('clientsetup/conversationdelete/{id}', [BankController::class,'conversationdelete'])->name('clientsetup.conversationdelete');

   Route::get('clientsetup/conversationdeletevendor/{id}',[BankController::class,'conversationdeletevendor'])->name('clientsetup.conversationdeletevendor');

       Route::get('getcountywise_state', [CommonController::class,'getcountywise_state'])->name('getcountywise_state');



   Route::get('clientsetup/notesheetdelete/{id}', [BankController::class,'notesheetdelete'])->name('clientsetup.notesheetdelete');

    Route::get('/getNotesemp',[BankController::class,'getNotesemp']);



    Route::get('/getConversationdataemp',[BankController::class,'getConversationdataemp']);



   Route::post('/get-county-code', [AdminAgentController::class,'getcountycode'])->name('get.county.code');

    Route::post('/get-county-codes', [AdminAgentController::class,'getcountycodes'])->name('get.county.codes');



     Route::post('/empget-county-codes', [empAdminAgentController::class,'getcountycodes'])->name('empget.county.codes');

    Route::post('/empget-county-code', [empAdminAgentController::class,'getcountycode'])->name('empget.county.code');



    Route::post('/memberget-county-code', 'customerss\MemberAgentController@getcountycode')->name('memberget.county.code');

    Route::post('/memberget-county-codes', 'customerss\MemberAgentController@getcountycodes')->name('memberget.county.codes');

  Route::get('/get-products/{categoryId}', [AdminInsuranceController::class,'getProductsByCategory']);

    Route::post('/save-product-states', [AdminInsuranceController::class,'saveStates']);

    Route::post('/delete-ins-commission/{id}', [AdminInsuranceController::class,'updateInsCommission'])->name('updateInsCommission');

    Route::post('/delete-ins-commissions/{id}',[AdminInsuranceController::class,'updateInsCommissionemp'] )->name('updateInsCommissions');

    

   Route::post('/delete-ins-empcommissions/{id}', [EmployeeInsuranceController::class,'updateInsCommissions'])->name('empupdateInsCommission');

    Route::post('/agendelete-ins-commission/{id}',[AdminAgentController::class,'ageupdateInsCommission'])->name('ageupdateInsCommission'); 

   /* Route::post('/saveInsuranceProduct','brokeragent\MemberInsuranceController@saveInsuranceProduct')->name('agent.product.save'); */

    /* Route::post('/updateStateInsuranceProduct','brokeragent\MemberInsuranceController@updateStateInsuranceProduct')->name('agent.updateStateInsuranceProduct');

    Route::post('/deleteInsuranceProduct','brokeragent\MemberInsuranceController@deleteInsuranceProduct')->name('agent.deleteInsuranceProduct'); */

    Route::post('/saveInsuranceBondss','brokeragent\MemberInsuranceController@saveInsuranceBond')->name('agent.bondsave');

    Route::post('/saveInsuranceProductss','brokeragent\MemberInsuranceController@saveInsuranceProduct')->name('agent.productsave');

    Route::post('/deleteInsuranceBondss/{id}','brokeragent\MemberInsuranceController@deleteInsuranceBond')->name('agent.deleteInsuranceBondsd');

    Route::post('/updateStateInsuranceProductss','brokeragent\MemberInsuranceController@updateStateInsuranceProduct')->name('agent.updateStateInsuranceProductss');

    Route::post('/deleteInsuranceProductss','brokeragent\MemberInsuranceController@deleteInsuranceProduct')->name('agent.deleteInsuranceProductss');

    Route::post('/addInsLicenseInfos','customerss\MemberInsuranceController@addInsLicenseInfo')->name('member.addInsLicenseInfos');

    Route::post('/saveInsuranceProducts','customerss\MemberInsuranceController@saveInsuranceProduct')->name('member.product.saves');

    Route::post('/saveInsuranceBonds','customerss\MemberInsuranceController@saveInsuranceBond')->name('member.bond.saves');

    Route::post('/updateStateInsuranceProducts','customerss\MemberInsuranceController@updateStateInsuranceProduct')->name('member.updateStateInsuranceProducts');

    Route::post('/deleteInsuranceProducts','customerss\MemberInsuranceController@deleteInsuranceProduct')->name('member.deleteInsuranceProducts');

    Route::post('/deleteInsuranceBonds/{id}','customerss\MemberInsuranceController@deleteInsuranceBond')->name('member.deleteInsuranceBonds');

    Route::post('/delete-ins-commissions/{id}', 'customerss\MemberInsuranceController@updateInsCommission')->name('member.updateInsCommissions');

    Route::post('/delete-ins-commissionss/{id}', 'brokeragent\MemberInsuranceController@updateInsCommission')->name('agent.updateInsCommissionss');

    Route::post('/agentadddepartment','brokeragent\MemberInsuranceController@adddepartment')->name('agent.adddepartment');

    Route::post('/addposition',[AdminInsuranceController::class,'addposition'])->name('addposition');

    Route::get('/deletedepartment',[AdminInsuranceController::class,'deletedepartment'])->name('deletedepartment');

    Route::get('/deleteposition',[AdminInsuranceController::class,'deleteposition'])->name('deleteposition');

    Route::get('/updatedepartment',[AdminInsuranceController::class,'updatedepartment'])->name('updatedepartment');

    Route::get('/updateposition',[AdminInsuranceController::class,'updateposition'])->name('updateposition');



   Route::post('/add-ftitle', [BankController::class,'addtitle'])->name('ftitle.add');

    Route::post('/delete-ftitle',[BankController::class,'deletetitle'])->name('ftitle.delete');

    Route::post('/get-ftitle', [BankController::class,'gettitle'])->name('ftitle.get');

    Route::post('/update-ftitle',  [BankController::class,'updatetitle'])->name('ftitle-update');

      Route::get('/lendercontactinfo',[ResidentialLendorController::class,'getcontactdatas'])->name('residentialLendor.getcontactdatas');

  Route::get('Vendorcontactinfo', [VendorController::class,'getcontactdata'])->name('vendor.getcontactdata');



       Route::post('/empdeleteCertificate/{agent}', [empAdminAgentController::class,'empdeleteCertificate'])->name('employee.empdeleteProfileCertis');

    Route::patch('/empupdateadminformationsinfo/{agent}',  [empAdminAgentController::class,'empupdateadminformationsinfo'])->name('employee.empupdateadminformationsinfo');



    Route::post('/addbusinessstate', [AdminInsuranceController::class,'addbusinessstate'])->name('add.addbusinessstate'); 

    Route::post('/editCommissionInfo', [AdminInsuranceController::class,'editCommissionInfo'])->name('edit.editCommissionInfoinc');

   Route::post('/editempCommissionInfo', [EmployeeInsuranceController::class,'editCommissionInfo'])->name('edit.editrmpCommissionInfoinc');



      Route::post('/editAgeCommissionInfo',[AdminAgentController::class,'editAgeCommissionInfo'])->name('editAgeCommissionInfo');

    Route::post('/editCommissionInfoagem', [AdminAgentController::class,'editCommissionInfoagen'])->name('edit.editCommissionInfoagen');





   Route::post('employee/updateempshareinformations/{agent}', [empAdminAgentController::class,'updateempshareinformation'])->name('employee.updateempshareinformations');

     Route::post('employee/deleteempshareinformations/{agent}',[empAdminAgentController::class,'deleteempshareinformation'])->name('employee.deleteempshareinformations');

    Route::post('employee/empshareinformations/{agent}', [empAdminAgentController::class,'empshareinformation'])->name('employee.empshareinformations');

    Route::get('employee/getempshareinformation/{id}', [empAdminAgentController::class,'getempshareinformation'])->name('employee.getempshareinformation');



    

    Route::post('/addempbusinessstate', [EmployeeInsuranceController::class,'addempbusinessstate'])->name('add.addempbusinessstate');

    Route::post('/delete-empins-commission/{id}', [EmployeeInsuranceController::class,'updateempInsCommission'])->name('updateempInsCommission');

    Route::post('/addempInsCommissionInfowolseler',[EmployeeInsuranceController::class,'addempInsCommissionInfowolseler'])->name('insurance.addempInsCommissionInfowolseler');



       Route::post('/addempagentInsCommissionInfo',[empAdminAgentController::class,'addempagentInsCommissionInfo'])->name('agent.addempagentInsCommissionInfo');

    Route::post('/editempAgeCommissionInfo',[empAdminAgentController::class,'editempAgeCommissionInfo'])->name('editempAgeCommissionInfo');

    Route::post('/editempCommissionInfoagen',[empAdminAgentController::class,'editempCommissionInfoagen'])->name('edit.editempCommissionInfoagen');

    Route::post('/agendelete-empins-commission/{id}', [empAdminAgentController::class,'ageempupdateInsCommission'])->name('ageempupdateInsCommission');



    Route::post('/addagentbusinessstate', 'brokeragent\AgentInsuranceController@addagentbusinessstate')->name('add.addagentbusinessstate');



    Route::post('/addagentInsCommissionInfowolseler','brokeragent\AgentInsuranceController@addagentInsCommissionInfowolseler')->name('insurance.addagentInsCommissionInfowolseler');

    Route::post('/editagentInsCommissionInfo','brokeragent\AgentInsuranceController@editagentInsCommissionInfo')->name('editagentInsCommissionInfo');

    Route::post('/editagentCommissionInfo', 'brokeragent\AgentInsuranceController@editagentCommissionInfo')->name('edit.editagentCommissionInfoinc');

    Route::post('/updateagentInsCommission/{id}','brokeragent\AgentInsuranceController@updateagentInsCommission')->name('updateagentInsCommission');



    Route::post('/addmemberbusinessstate', 'customerss\MemberInsuranceController@addmemberbusinessstate')->name('add.addmemberbusinessstate');

    Route::post('/editmemberCommissionInfo', 'customerss\MemberInsuranceController@editagentCommissionInfo')->name('edit.editmemberCommissionInfoinc');

    Route::post('/addmemberInsCommissionInfowolseler','customerss\MemberInsuranceController@addmemberInsCommissionInfowolseler')->name('insurance.addmemberInsCommissionInfowolseler');

    Route::post('/editmemberInsCommissionInfo','customerss\MemberInsuranceController@editmemberInsCommissionInfo')->name('editmemberInsCommissionInfo');

    Route::post('/updatememberInsCommission/{id}','customerss\MemberInsuranceController@updatememberInsCommission')->name('updatememberInsCommission');



   Route::post('/addAgreement3',[HomeController::class,'addAgreement3'])->name('addAgreement3');



    Route::post('/updateagreement3',[HomeController::class,'updateagreement3'])->name('updateagreement3');



    Route::post('/editmembercoversationsheetinliagreement',[HomeController::class,'editmembercoversationsheetinliagreement'])->name('editmembercoversationsheetinliagreement');



    Route::post('/Agreementmemberdestroy/{id}',[HomeController::class,'Agreementmemberdestroy'])->name('Agreementmemberdestroy');



    Route::patch('/updatememberformationsinfo/{agent}', 'customerss\MemberAgentController@updatememberformationsinfo')->name('admin.updatememberformationsinfo');

    Route::post('/deletememberCertificate/{agent}', 'customerss\MemberAgentController@deletememberCertificate')->name('admin.deletememberCertificate');



    Route::post('/membershareinformations/{agent}', 'customerss\MemberAgentController@membershareinformations')->name('member.membershareinformations');

    Route::get('/getmembershareinformation/{id}', 'customerss\MemberAgentController@getmembershareinformation')->name('member.getmembershareinformation');

    Route::post('customers/memberagent/{agent}/edit', 'customerss\MemberAgentController@updatemembershareinformations')->name('member.updatemembershareinformations');

    Route::post('customers/deletemembershareinformations/{agent}', 'customerss\MemberAgentController@deletemembershareinformations')->name('member.deletemembershareinformations');



    Route::post('/membergetcompanyselectsate','customerss\MemberAgentController@membergetcompanyselectsate')->name('member.membergetcompanyselectsate');

    Route::post('/addmemberagentInsCommissionInfo','customerss\MemberAgentController@addmemberagentInsCommissionInfo')->name('member.addmemberagentInsCommissionInfo');

    Route::post('/membereditAgeCommissionInfo','customerss\MemberAgentController@membereditAgeCommissionInfo')->name('membereditAgeCommissionInfo');

    Route::post('/editmemberCommissionInfoagen', 'customerss\MemberAgentController@editmemberCommissionInfoagen')->name('edit.editmemberCommissionInfoagen');

    Route::post('/agendelete-memberins-commission/{id}', 'customerss\MemberAgentController@memberupdateInsCommission')->name('memberupdateInsCommission');



    Route::post('/agentgetcompanyselectsate','brokeragent\AgentInsuranceController@agentgetcompanyselectsate')->name('agent.agentgetcompanyselectsate');



    Route::post('/accountcodedetail', [VendorController::class,'accountcodedetail'])->name('admin.accountcodedetail');



   Route::post('/add-accname', [AccountcodeController::class,'addaccname'])->name('accname.add');

    Route::post('/update-accname',  [AccountcodeController::class,'updateaccname'])->name('accname-update');

    Route::post('/delete-accname', [AccountcodeController::class,'deleteaccname'])->name('accname.delete');



    Route::post('/add-rtype', [RulesController::class,'addrtype'])->name('rtype.add');

    Route::post('/update-rtype',  [RulesController::class,'updatertype'])->name('rtype-update');

    Route::post('/delete-rtype', [RulesController::class,'deletertype'])->name('rtype.delete');



    Route::post('/add-general', [RulesController::class,'addgeneral'])->name('general.add');

   Route::post('/delete-general',[RulesController::class,'deletegeneral'])->name('general.delete');



Route::post('/add-emprtype', [EmpRulesController::class,'addrtype'])->name('emprtype.add');

    Route::post('/update-emprtype',  [EmpRulesController::class,'updatertype'])->name('emprtype-update');

 Route::post('/delete-emprtype',[EmpRulesController::class,'deletertype'])->name('emprtype.delete');



    Route::post('/add-empgeneral',[EmpRulesController::class,'addgeneral'])->name('empgeneral.add');

Route::post('/delete-empgeneral', [EmpRulesController::class,'deletegeneral'])->name('empgeneral.delete');



Route::post('/add-empaccname', [empAccountcodeController::class,'addaccname'])->name('empaccname.add');

Route::post('/update-empaccname', [empAccountcodeController::class,'updateaccname'])->name('empaccname-update');

Route::post('/delete-empaccname', [empAccountcodeController::class,'deleteaccname'])->name('empaccname.delete');



Route::post('/addagentproductlice', [AdminAgentController::class,'addagentproductlice'])->name('agent.addagentproductlice');

Route::get('/delete-agentproduct/{id}', [AdminAgentController::class,'addagentproductlice'])->name('agent.agentdeleteproduct');



Route::post('/addempagentproductlice', [empAdminAgentController::class,'addagentproductlice'])->name('agent.empaddagentproductlice');

Route::get('/delete-empagentproduct/{id}', [empAdminAgentController::class,'agentdeleteproduct'])->name('agent.empagentdeleteproduct');





Route::post('/delete-titlee', [AdminCustomerController::class,'deletetitlee'])->name('title.deletee');



Route::post('/add-title', [AdminCustomerController::class,'addtitle'])->name('title.add');



Route::post('/delete-title', [AdminCustomerController::class,'deletetitle'])->name('title.delete');

Route::post('/get-title', [AdminCustomerController::class,'gettitle'])->name('title.get');

Route::post('/update-title', [AdminCustomerController::class,'updatetitle'])->name('title-update');



/* Payment Method */



Route::post('/add-payment', [AdminCustomerController::class,'addpayment'])->name('payment.add');

Route::post('/delete-payment', [AdminCustomerController::class,'deletepayment'])->name('payment.delete');

Route::post('/get-payment', [AdminCustomerController::class,'getpayment'])->name('payment.get');

Route::post('/update-payment', [AdminCustomerController::class,'updatepayment'])->name('payment-update');



Route::post('/add-emptitle', [empAdminCustomerController::class,'addtitle'])->name('emptitle.add');

Route::post('/delete-emptitle', [empAdminCustomerController::class,'deletetitle'])->name('emptitle.delete');

Route::post('/get-emptitle',  [empAdminCustomerController::class,'gettitle'])->name('emptitle.get');

Route::post('/update-emptitle',  [empAdminCustomerController::class,'updatetitle'])->name('emptitle-update');



/* Payment mwthod emp */

Route::post('/add-emppayment', [empAdminCustomerController::class,'addpayment'])->name('emppayment.add');

Route::post('/delete-emppayment', [empAdminCustomerController::class,'deletepayment'])->name('emppayment.delete');

Route::post('/get-emppayment', [empAdminCustomerController::class,'getpayment'])->name('emppayment.get');

Route::post('/update-emppayment', [empAdminCustomerController::class,'updatepayment'])->name('emppayment-update');



Route::post('/add-pri', [AdminCustomerController::class,'addpri'])->name('pri.add');

Route::get('/get-pri', [AdminCustomerController::class,'getpri'])->name('pri.get');

Route::post('/update-pri',  [AdminCustomerController::class,'updatepri'])->name('pri-update');



Route::get('/eget-memberid-data', [empAdminCustomerController::class,'getMemberidData']);

Route::get('/eget-id-data', [empAdminCustomerController::class,'getIdData']);



Route::post('Ganesh-Admin/profile/addupdatetechinfo', 'admin\Adminprofilecontroller@addupdatetechinfo')->name('techinfo.addupdate');

Route::post('/address/store-or-update', [AdminCustomerController::class,'addupdatetechinfo'])->name('address.storeOrUpdate');



Route::get('/getinscompany', [AdminCustomerController::class,'getinscompany'])->name('admin.getinscompany');

Route::get('/getinsurancecom', [AdminInsuranceController::class,'getinsurancecom'])->name('admin.getinsurancecom');



Route::get('/getagecompany', [AdminCustomerController::class,'getagecompany'])->name('admin.getagecompany');

Route::get('/getagentbond', [AdminCustomerController::class,'getagentbond'])->name('admin.getagentbond');



Route::get('/empgetagecompany',[empAdminCustomerController::class,'getagecompany'])->name('employee.getagecompany');

Route::get('/empgetagentbond', [empAdminCustomerController::class,'empgetagentbond'])->name('employee.getagentbond');

Route::get('/empgetinscompany',  [empAdminCustomerController::class,'getinscompany'])->name('employee.getinscompany');

Route::post('/empeditpersonal', [empAdminCustomerController::class,'empeditpersonal'])->name('empeditpersonal');



Route::get('/getempagecompany', [empAdminCustomerController::class,'getagecompany'])->name('employee.getempagecompany');

Route::get('/getempagentbond', [empAdminCustomerController::class,'getagentbond'])->name('employee.getempagentbond');

Route::get('/getempinscompany', [empAdminCustomerController::class,'getinscompany'])->name('employee.getempinscompany');



Route::post('/add-emppri', [empAdminCustomerController::class,'addpri'])->name('pri.empadd');

Route::get('/get-emppri', [empAdminCustomerController::class,'getpri'])->name('pri.empget');

Route::post('/update-emppri', [empAdminCustomerController::class,'updatepri'])->name('pri-empupdate');

Route::post('/editempcomm',[empAdminCustomerController::class,'editcomm'])->name('editempcomm');



Route::post('/editempfinancedata',[empAdminCustomerController::class,'editfinancedata'])->name('editempfinancedata');

Route::post('/deleteempfinnins',[empAdminCustomerController::class,'deletefinnins'])->name('deleteempfinnins');

Route::post('/addempfinance-data',[empAdminCustomerController::class,'addfinancedata'])->name('addempfinancedata');

Route::post('/editempfinance',[empAdminCustomerController::class,'editfinance'])->name('editempfinance');



Route::post('/address/store-empor-update', [empAdminCustomerController::class,'addupdatetechinfo'])->name('address.empstoreOrUpdate');

Route::post('/getwithwhom',[HomeController::class,'getwithwhom'])->name('getwithwhom');



Route::post('/getwithwhomnote',[HomeController::class,'getwithwhomnote'])->name('getwithwhomnote');



Route::post('/getwithwhomagent',[HomeController::class,'getwithwhomagent'])->name('getwithwhomagent');



Route::post('/getwithwhomagentnote',[HomeController::class,'getwithwhomagentnote'])->name('getwithwhomagentnote');



Route::post('/getwithwhominsurance',[HomeController::class,'getwithwhominsurance'])->name('getwithwhominsurance');



Route::post('/getwithwhominsurancenote',[HomeController::class,'getwithwhominsurancenote'])->name('getwithwhominsurancenote');



Route::post('/getwithwhomagentheader',[HomeController::class,'getwithwhomagentheader'])->name('getwithwhomagentheader');



Route::post('/getwithwhomagentheadernote',[HomeController::class,'getwithwhomagentheadernote'])->name('getwithwhomagentheadernote');



Route::post('/getwithwhomemp',[HomeController::class,'getwithwhomemp'])->name('getwithwhomemp');



Route::post('/getwithwhomuser',[HomeController::class,'getwithwhomuser'])->name('getwithwhomuser');



Route::post('/getwithwhomusernote',[HomeController::class,'getwithwhomusernote'])->name('getwithwhomusernote');



Route::get('/get-aggrements', [AdminCustomerController::class,'getAggrements'])->name('get.aggrements');



Route::get('/getgivetoclientletter', [AdminCustomerController::class,'getgivetoclientletter'])->name('getgivetoclientletter');



Route::post('/sendemailtoclientform', [AdminCustomerController::class,'sendemailtoclientform'])->name('sendemailtoclientform');



Route::get('/get-productname', [AdminQuoteController::class,'getProductName'])->name('getProductName');



Route::get('/get-productnameedit', [AdminQuoteController::class,'getProductNameedit'])->name('getProductNameedit');



Route::get('/get-ProductNameemp', [EmployeeQuoteController::class,'getProductNameemp'])->name('getProductNameemp');



Route::get('/egetgivetoclientletter', [empAdminCustomerController::class,'getgivetoclientletter'])->name('egetgivetoclientletter');



Route::post('/empaddcommisionrate','employee\AdminInsuranceController@addcommisionrate')->name('empaddcommisionrate');



Route::get('/empgetinsurancecom', 'employee\employeeinsurancecontroller@getinsurancecom')->name('employee.getinsurancecom');



Route::post('/insert-start-record',[EmployeeDashboardController::class,'insertstartrecord'])->name('insertstartrecord');



Route::get('/get-start-record',[EmployeeDashboardController::class,'getstartrecord'])->name('getstartrecord');



Route::get('/get-stop-record',[EmployeeDashboardController::class,'getstoprecord'])->name('getstoprecord');



Route::get('empclientsetup/notesheetdelete/{id}', [empBankController::class,'notesheetdelete'])->name('empclientsetup.notesheetdelete');



Route::post('/insert-end-record',[EmployeeDashboardController::class,'insertendrecord'])->name('insertendrecord');



Route::post('/empgetclientcontact',[EmployeeDashboardController::class,'empgetclientcontact'])->name('empgetclientcontact');

Route::post('/empgetcagentcontact',[EmployeeDashboardController::class,'empgetcagentcontact'])->name('empgetcagentcontact');



Route::post('/empgetmembercontact',[EmployeeDashboardController::class,'empgetmembercontact'])->name('empgetmembercontact');

Route::get('/check-new-tasks',[EmployeeDashboardController::class,'checknewtasks'])->name('check-new-tasks');

Route::post('/empgetemployee',[EmployeeDashboardController::class,'empgetemployee'])->name('empgetemployee');



Route::post('/addCustomercommindustrymember', 'customerss\MemberProfileController@addCustomercommindustrys')->name('addCustomercommindustrymember');

Route::post('/membergetquotedata','customerss\QuoteController@membergetquotedata');

Route::post('/empgetquotedata',[EmployeeQuoteController::class,'empgetquotedata']);

Route::post('/agentgetquotedata','brokeragent\AdminQuoteController@agentgetquotedata');  

Route::get('/getworktypebrokers',[BrokerAppointmentController::class,'getworktypebroker']);



Route::post('/howtodo_add_formbroker','brokeragent\HowtodosController@howtodo_add_form')->name('howtodo_add_formbroker');



Route::post('/brokerget-county-code', 'brokeragent\AgentProfileController@getcountycode')->name('brokerget.county.code');

Route::post('/brokerget-county-codes', 'brokeragent\AgentProfileController@getcountycodes')->name('brokerget.county.codes');

Route::post('/addbrokerContactInfo','brokeragent\AgentProfileController@addbrokerContactInfo')->name('broker.addbrokerContactInfo');

Route::post('/deletememberContactInfo/{id}','brokeragent\AgentProfileController@deleteAgentContactInfo')->name('deletememberContactInfo');

Route::post('/editbrokerContactInfo','brokeragent\AgentProfileController@editAgentContactInfo')->name('editbrokerContactInfo');

Route::post('/updatebrokerContactInfo','brokeragent\AgentProfileController@updateagentContactInfo')->name('agent.updatebrokerContactInfo');

Route::post('/brokershareinformations/{id}', [AgentProfileController::class, 'brokershareinformations'])->name('admin.brokershareinformations');

 Route::post('broker-agent/updatebrokershareinformations/{agent}', [AgentProfileController::class, 'updateadminshareinformation'])->name('admin.updatebrokershareinformations');

 Route::post('broker-agent/brokershareinformationdeletes/{agent}', 'brokeragent\AgentProfileController@deleteadminshareinformation')->name('admin.brokershareinformationdeletes');

 Route::post('broker-agent/deleteCertificatebroker/{agent}', 'brokeragent\AgentProfileController@deleteCertificate')->name('admin.deleteCertificatebroker');

 Route::get('broker-agent/getbrokershareinformation/{id}', 'brokeragent\AgentProfileController@getadminshareinformation')->name('admin.getbrokershareinformation');

 Route::patch('broker-agent/updatebrokerformationsinfo/{agent}', 'brokeragent\AgentProfileController@updateadminformationsinfo')->name('admin.updatebrokerformationsinfo');

 Route::post('/agent/update-security/{id}', [AgentProfileController::class, 'updateAgentSecurity'])->name('agent.updateagentsecurity');

Route::post('/broker-agent/updatebusiness/{id}', [AgentProfileController::class, 'updateBusiness'])->name('agent.updatebusiness');

 Route::post('/broker-agent/brokeraddnotesrelatedinlice',['as'=>'brokeraddnotesrelatedinlice','uses'=>'brokeragent\AgentProfileController@brokeraddnotesrelatedinlice']);

 Route::post('/broker-agent/brokerinsurancelidestroy/{id}',['as'=>'brokerinsurancelidestroy','uses'=>'brokeragent\AgentProfileController@brokerinsurancelidestroy']);

 Route::post('/brokereditcoversationsheetinli','brokeragent\AgentProfileController@brokereditcoversationsheetinli')->name('brokereditcoversationsheetinli');

 Route::post('/broker-agent/brokerupdatecoversationsheetedit','brokeragent\AgentProfileController@brokerupdatecoversationsheetedit')->name('brokerupdatecoversationsheetedit');

 Route::post('/broker-agent/brokeraddAgreement',['as'=>'brokeraddAgreement','uses'=>'brokeragent\AgentProfileController@brokeraddAgreement']);

 Route::post('/brokerupdateagreement','brokeragent\AgentProfileController@brokerupdateagreement')->name('brokerupdateagreement');

 Route::post('/brokerAgreementdestroy/{id}',['as'=>'brokerAgreementdestroy','uses'=>'brokeragent\AgentProfileController@brokerAgreementdestroy']);

 Route::post('/brokeraddagentproductlice', 'brokeragent\AgentProfileController@brokeraddagentproductlice')->name('agent.brokeraddagentproductlice');

 Route::get('/brokerdelete-agentproduct/{id}', 'brokeragent\AgentProfileController@brokeragentdeleteproduct')->name('agent.brokeragentdeleteproduct');

 Route::post('/brokeraddagentInsCommissionInfo','brokeragent\AgentProfileController@brokeraddagentInsCommissionInfo')->name('agent.brokeraddagentInsCommissionInfo');

 Route::post('/brokereditAgeCommissionInfo','brokeragent\AgentProfileController@brokereditAgeCommissionInfo')->name('brokereditAgeCommissionInfo');

 Route::post('/brokergetcompanyselectsate','brokeragent\AgentProfileController@brokergetcompanyselectsate')->name('agent.brokergetcompanyselectsate');

 Route::post('/brokeragendelete-ins-commission/{id}', 'brokeragent\AgentProfileController@brokerageupdateInsCommission')->name('brokerageupdateInsCommission');

 Route::post('/brokereditCommissionInfoagem', 'brokeragent\AgentProfileController@brokereditCommissionInfoagem')->name('edit.brokereditCommissionInfoagem');

Route::post('/broker-agent/update-status/{id}', [AgentProfileController::class, 'updateStatus'])->name('agent.updateStatus');



 

 Route::post('/howtodo_add_formmember','customerss\HowtodoController@howtodo_add_form')->name('howtodo_add_formmember');

  Route::get('/eempgetusertyp',[EmpRulesController::class,'getusertypeemp']);



  Route::get('/product/deletesubcategoryemp', [empAdminProductBond::class,'deletesubcategoryemp'])->name('product.deletesubcategoryemp');

  Route::get('getcountycodemp',[empAdminCustomerController::class,'getcountycodeemp']);



Route::resource('Ganesh-Admin/startdate',StartdateController::class);



 Route::post('/get-empagreement-states',[empAdminAgentController::class,'getAgreementStates'])->name('empget.agreement.states');

 Route::post('/get-eagreement-states', [empAdminAgentController::class,'getempAgreementStates'])->name('get.eagreement.states');

 Route::post('/get-eagreement-typeproduct', [empAdminAgentController::class,'getAgreementtypeproduct'])->name('get.eagreement.typeproduct');



  Route::post('/get-agreement-states', [AdminAgentController::class,'getAgreementStates'])->name('get.agreement.states');

 Route::post('/get-agreement-product', [AdminAgentController::class,'getAgreementproduct'])->name('get.agreement.product');

 Route::post('/get-agreement-typeproduct', [AdminAgentController::class,'getAgreementtypeproduct'])->name('get.agreement.typeproduct');

 Route::post('/get-agreement-name',[AdminAgentController::class,'getAgreementName'])->name('get.agreement.name');

 

 Route::post('/get-eagreement-name', [empAdminAgentController::class,'getAgreementName'])->name('get.eagreement.name');

 Route::post('/get-empagreement-product', [empAdminAgentController::class,'getAgreementproduct'])->name('get.empagreement.product');





  Route::post('/get-agreementstates', [AdminAgentController::class,'getAgreementStatess'])->name('get.agreementstates'); 

 Route::post('/getaggdata',[AdminAgentController::class,'getaggdata']);



  Route::post('/egetaggdata',[empAdminAgentController::class,'getaggdata']);

 Route::post('/esendEmail',[empAdminAgentController::class,'sendEmail'])->name('esendEmail'); 



 Route::post('/sendEmail',[AdminAgentController::class,'sendEmail'])->name('sendEmail');



 Route::post('/agent-ee-userdelete/{id}', [AdminAgentController::class,'agenteeuserdelete'])->name('agenteeuserdelete');

Route::post('/editAgenteeInfo',[AdminAgentController::class,'editAgenteeInfo'])->name('editAgenteeInfo');



Route::resource('Ganesh-Admin/email', EmailController::class);

Route::post('Ganesh-Admin/email/mainstore/',[EmailController::class,'mainstore'])->name('email.mainstore');



Route::post('/empaddeandoins',[empAdminAgentController::class,'empaddeandoins'])->name('empaddeandoins');



Route::post('/empupdateeandoins',[empAdminAgentController::class,'empupdateeandoins'])->name('empupdateeandoins');



Route::post('/editeandoinsget',[empAdminAgentController::class,'editeandoinsget'])->name('editeandoinsget');



Route::post('/empeandoinsdelete/{id}', [empAdminAgentController::class,'empeandoinsdelete'])->name('empeandoinsdelete');



Route::post('/eaddagentliceadd',[empAdminAgentController::class,'addagentliceadd'])->name('eaddagentliceadd');

Route::post('/eeditagentliceedit',[empAdminAgentController::class,'editagentliceedit'])->name('eeditagentliceedit');



Route::post('/eagent-ee-userdelete/{id}', [empAdminAgentController::class,'agenteeuserdelete'])->name('eagenteeuserdelete');

Route::post('/eeditAgenteeInfo',[empAdminAgentController::class,'editAgenteeInfo'])->name('eeditAgenteeInfo');



Route::post('/eperiodadmin',[empAdminProductBond::class,'period6'])->name('period.eperiodssadmin');

Route::post('/esendemailtoclientform', [empAdminCustomerController::class,'sendemailtoclientform'])->name('esendemailtoclientform');

Route::post('/empupdate-customer-comm-bond',[empAdminCustomerController::class,'empupdateCustomercommbond'])->name('empupdateCustomercommbond');



Route::post('/annityemployee',[empAdminProductBond::class,'annityaddcategory'])->name('annityemployee.annityemployee');

Route::get('/product/annuityempdeletecategory', [empAdminProductBond::class,'annuitydeletecategory'])->name('employeeannuity.deletecategory');



Route::post('/annityadmin',[AdminProductBond::class,'annityaddcategory'])->name('annityadmin.annityaddadmin');

 Route::get('/product/annuitydeletecategory', [AdminProductBond::class,'annuitydeletecategory'])->name('annuity.deletecategory');

 





Route::post('/add-product',[AdminProductBond::class,'addproduct'])->name('product.add');

Route::post('/delete-product', [AdminProductBond::class,'deleteproducts'])->name('product.delete');

Route::post('/get-product', [AdminProductBond::class,'getproduct'])->name('product.get');

Route::post('/update-product',  [AdminProductBond::class,'updateproduct'])->name('product-update');



Route::post('/add-eproduct', [empAdminProductBond::class,'addproduct'])->name('product.eadd');

Route::post('/delete-eproduct', [empAdminProductBond::class,'deleteproducts'])->name('product.edelete');

Route::post('/get-eproduct', [empAdminProductBond::class,'getproduct'])->name('product.eget');

Route::post('/update-eproduct', [empAdminProductBond::class,'updateproduct'])->name('product-eupdate');

Route::get('empemployer/empgetcontactdata', [empEmployerController::class,'empgetcontactdata'])->name('employeremp.empgetcontactdata');



Route::post('/insurance-history', [InsurancehistoryController::class,'insurancehistory'])->name('insurancehistory.index');

Route::post('/agent-history', [AgenthistoryController::class,'agenthistory'])->name('agenthistory.index');



Route::post('/member-history', [MemberhistoryController::class,'memberhistory'])->name('memberhistory.index');



Route::get('/insurancehistory', [InsurancehistoryController::class,'getProduct'])->name('admin.getProduct');

Route::get('/agenthistory', [AgenthistoryController::class,'getagentProduct'])->name('admin.getagentProduct');



Route::get('/agentcompanyhistory', [AgenthistoryController::class,'getagentCompany'])->name('admin.getagentCompany');



Route::get('/memberhistory', [MemberhistoryController::class,'getmemberProduct'])->name('admin.getmemberProduct');



Route::post('/empinsurance-history', [empInsurancehistoryController::class,'empinsurancehistory'])->name('empinsurancehistory.index');

Route::get('/empinsurancehistory', [empInsurancehistoryController::class,'empgetProduct'])->name('employee.getProduct');



Route::post('/empagent-history',[empAgenthistoryController::class,'empagenthistory'])->name('empagenthistory.index');

Route::get('/empagenthistory', [empAgenthistoryController::class,'empgetagentProduct'])->name('employee.getagentProduct');

Route::get('/empagentcompanyhistory', [empAgenthistoryController::class,'empgetagentCompany'])->name('employee.getagentCompany');



Route::post('/empmember-history', [empMemberhistoryController::class,'empmemberhistory'])->name('empmemberhistory.index');

Route::get('/empmemberhistoryemp', [empMemberhistoryController::class,'empgetmemberProduct'])->name('employee.getmemberProduct');



 Route::post('emptypeofbonds',[empAdminProductBond::class,'typeofbonds'])->name('emptypeofbonds.bonds');

Route::post('/emptypeofbondsname',[empAdminProductBond::class,'typeofbondsname'])->name('emptypeofbondsname.bondsname');



Route::post('/memeditcommhealth','customerss\MemberProfileController@editcommhealth')->name('memeditcommhealth');

Route::post('/memeditcommlife','customerss\MemberProfileController@editcommlife')->name('memeditcommlife');

Route::post('/memrenewCustomerpersonalindustry','customerss\MemberProfileController@memrenewCustomerpersonalindustry')->name('memrenewCustomerpersonalindustry');



Route::get('/get-insurance-company', [AdminQuoteController::class,'getinsurancecompany'])->name('get.insurancecompany');

Route::get('/get-company-form', [AdminQuoteController::class,'getcompanyform'])->name('get.companyform');

Route::get('/get-policy',[AdminQuoteController::class,'getpolicy'])->name('get.policy');



Route::post('/add-currency', [PersonalmembershipController::class,'addcurrency'])->name('currency.add');

Route::post('/delete-currency', [PersonalmembershipController::class,'deletecurrency'])->name('currency.delete');

Route::post('/get-currency', [PersonalmembershipController::class,'getcurrency'])->name('currency.get');

Route::post('/update-currency',  [PersonalmembershipController::class,'updatecurrency'])->name('currency-update');



Route::post('/empadd-currency', [EmpPersonalmembershipController::class,'empaddcurrency'])->name('empcurrency.add');

Route::post('/empdelete-currency', [EmpPersonalmembershipController::class,'empdeletecurrency'])->name('empcurrency.delete');

Route::post('/empget-currency', [EmpPersonalmembershipController::class,'empgetcurrency'])->name('empcurrency.get');

Route::post('/empupdate-currency',  [EmpPersonalmembershipController::class,'empupdatecurrency'])->name('empcurrency-update');



Route::get('/eget-policy', [EmployeeQuoteController::class,'getpolicy'])->name('eget.policy');



Route::get('/eget-insurance-company', [EmployeeQuoteController::class,'getinsurancecompany'])->name('eget.insurancecompany');



Route::get('/eget-company-form', [EmployeeQuoteController::class,'getcompanyform'])->name('eget.companyform');



Route::post('/egetbonddata',[EmployeeQuoteController::class,'getbonddata']);

Route::post('/empadd-customer-personal-industry',[empAdminCustomerController::class,'addCustomerpersonalindustry'])->name('empaddCustomerpersonalindustry');



Route::post('/empedit-customer-personal-industry',[empAdminCustomerController::class,'editCustomerpersonalindustry'])->name('empeditCustomerpersonalindustry');



    Route::post('/empdeletepersonaltype',[empAdminCustomerController::class,'deletepersonaltype'])->name('empdeletepersonaltype');

 Route::post('/emprenew-customer-personal-industry',[empAdminCustomerController::class,'renewCustomerpersonalindustry'])->name('emprenewCustomerpersonalindustry');

Route::post('/add-customer-annuity',[AdminCustomerController::class,'addCustomerannuity'])->name('addCustomerannuity');



Route::get('/getclient',[AdminAgentController::class,'getclient'])->name('getclient');



Route::post('/agent/update-client/{id}',[AdminAgentController::class,'updateClient'])->name('agent.updateclient');

Route::get('/empgetclient',[empAdminAgentController::class,'getclient'])->name('empgetclient');

Route::post('/agent/update-eeclient/{id}', [empAdminAgentController::class,'updateClient'])->name('agent.eeupdateclient');

     

      

       Route::post('employer/addorupdatecontacts', [adminCommonController::class,'addorupdate_employee_contactinfos'])->name('empaddorupdatecontacts');

        Route::get('employer/empgetcontactdata', [adminCommonController::class,'getcontactdata'])->name('employer.empgetcontactdata');   

Auth::routes();



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//});