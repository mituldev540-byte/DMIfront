<?php
use App\Http\Controllers\admin\TaxFederalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\admin\AdminFrontQuoteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController; 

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
use App\Http\Controllers\admin\WCCodeController;
use App\Http\Controllers\admin\InsurancehistoryController;
use App\Http\Controllers\admin\AgenthistoryController;
use App\Http\Controllers\admin\MemberhistoryController;
use App\Http\Controllers\admin\AdmincontactinquiryController;
use App\Http\Controllers\admin\AdminComplaintController;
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



//Route::group(['middleware' => ['web']], function () {



//});

// Route::get('/employeemailtemplate', function () {

// return view('Mohan-BA-Admin.employeeemail.employe');

// });



Route::get('/', function () {

    return view('front2');

});



Route::get('/services', function () {

    return view('services');

});




//Route::get('/quotation','admin\AdminFrontQuoteController@quotation');
Route::get('/quotation',[AdminFrontQuoteController::class,'quotation']);


Route::get('/getanappointment','admin\AdminFrontAppointmentController@index');


Route::get('/insurancecompany','admin\AdminFrontInsurancecompanyController@index');


Route::get('/helthservice','admin\AdminFrontInsurancecompanyController@helthservice');

// Route::get('/employment', function () {

//     return view('/employment');

// });

Route::get('/employment','admin\AdminFrontQuoteController@employment');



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



Route::get('/Ganesh-Admin/ajax_fetch_notification_data', 'HomeController@ajaxFetchNotifications');

Route::post('/statulist', 'HomeController@statulist')->name('statulist');

//Route::get('/Ganesh-Admin/addpasswordhistroy','admin\AdminProfileController@addpasswordhistroy')->name('addpasswordhistroy');
Route::get('/Ganesh-Admin/addpasswordhistroy',[AdminProfileController::class,'addpasswordhistroy'])->name('addpasswordhistroy');

//Route::get('/Ganesh-Admin/forgetpassword', 'Auth\LoginController@forgotpassword')->name('admin.forgotpassword');
Route::get('/Ganesh-Admin/forgetpassword',[LoginController::class,'forgotpassword'])->name('admin.forgotpassword');

//Route::get('/Ganesh-Admin/resetpassword/{token}/{email}', 'Auth\LoginController@resetpasswordform');
Route::get('/Ganesh-Admin/resetpassword/{token}/{email}',[LoginController::class,'resetpasswordform']);

//Route::post('/Ganesh-Admin/resetpassword', 'Auth\LoginController@resetpassword')->name('admin.resetpassword');
Route::post('/Ganesh-Admin/resetpassword',[LoginController::class,'resetpassword'])->name('admin.resetpassword');

//Route::post('/Ganesh-Admin/changepassword', 'Auth\LoginController@changepassword')->name('admin.changepassword');
Route::post('/Ganesh-Admin/changepassword', [LoginController::class,'changepassword'])->name('admin.changepassword');

//Route::post('/Ganesh-Admin/checksecurityquestions', 'Auth\LoginController@checksecurityquestions')->name('admin.checksecurityquestions');
Route::post('/Ganesh-Admin/checksecurityquestions', [LoginController::class,'checksecurityquestions'])->name('admin.checksecurityquestions');

Route::get('/employee/forgetpassword', 'employee\Auth\LoginController@forgotpassword')->name('employee.forgotpassword');

Route::post('/employee/checksecurityquestions', 'employee\Auth\LoginController@checksecurityquestions')->name('employee.checksecurityquestions');

Route::get('/employee/resetpassword/{token}/{email}', 'employee\Auth\LoginController@resetpasswordform');

Route::post('/employee/resetpassword', 'employee\Auth\LoginController@resetpassword')->name('employee.resetpassword');

Route::post('/employee/changepassword', 'employee\Auth\LoginController@changepassword')->name('employee.changepassword');



Route::get('/customers/forgetpassword', 'customerss\Auth\LoginController@forgotpassword')->name('customers.forgotpassword');

Route::get('/customers/resetpassword/{token}/{email}', 'customerss\Auth\LoginController@resetpasswordform');

Route::post('/customers/resetpassword', 'customerss\Auth\LoginController@resetpassword')->name('customers.resetpassword');

Route::post('/customers/changepassword', 'customerss\Auth\LoginController@changepassword')->name('customers.changepassword');

Route::post('/customers/checksecurityquestions', 'customerss\Auth\LoginController@checksecurityquestions')->name('customers.checksecurityquestions');



Route::get('/broker-agent/forgetpassword', 'brokeragent\Auth\LoginController@forgotpassword')->name('brokeragent.forgotpassword');

Route::get('/broker-agent/resetpassword/{token}/{email}', 'brokeragent\Auth\LoginController@resetpasswordform');

Route::post('/broker-agent/resetpassword', 'brokeragent\Auth\LoginController@resetpassword')->name('brokeragent.resetpassword');

Route::post('/broker-agent/changepassword', 'brokeragent\Auth\LoginController@changepassword')->name('brokeragent.changepassword');

Route::post('/broker-agent/checksecurityquestions', 'brokeragent\Auth\LoginController@checksecurityquestions')->name('brokeragent.checksecurityquestions');

Route::get('broker-agent/unlock','brokeragent\Auth\LoginController@showUnlockForm');

Route::post('broker-agent/unlock','brokeragent\Auth\LoginController@unlockAgent')->name('brokeragent.unlock');



 //Route::get('/Ganesh-Admin/login', 'Auth\LoginController@showLoginForm')->name('Mohan-BA-Admin/login');
 Route::get('/Ganesh-Admin/login', [LoginController::class,'showLoginForm'])->name('Mohan-BA-Admin/login');

// Route::post('/Ganesh-Admin/login', 'Auth\LoginController@login')->name('login12');
 Route::post('/Ganesh-Admin/login', [LoginController::class,'login'])->name('login12');

 //Route::post('Ganesh-Admin/adminshareinformation', 'admin\AdminProfileController@adminshareinformation')->name('admin.adminshareinformation');

 Route::post('Ganesh-Admin/adminshareinformation', [AdminProfileController::class,'adminshareinformation'])->name('admin.adminshareinformation');

 //Route::post('Ganesh-Admin/adminshareinformationdelete', 'admin\AdminProfileController@deleteadminshareinformation')->name('admin.deleteadminshareinformation');
  Route::post('Ganesh-Admin/adminshareinformationdelete', [AdminProfileController::class,'deleteadminshareinformation'])->name('admin.deleteadminshareinformation');

 //Route::get('Ganesh-Admin/getadminshareinformation/{id}', 'admin\AdminProfileController@getadminshareinformation')->name('admin.getadminshareinformation');
 Route::get('Ganesh-Admin/getadminshareinformation/{id}', [AdminProfileController::class,'getadminshareinformation'])->name('admin.getadminshareinformation');

 //Route::post('Ganesh-Admin/updateadminshareinformation', 'admin\AdminProfileController@updateadminshareinformation')->name('admin.updateadminshareinformation');
 Route::post('Ganesh-Admin/updateadminshareinformation', [AdminProfileController::class,'updateadminshareinformation'])->name('admin.updateadminshareinformation');

 //Route::post('Ganesh-Admin/adminshareinformations/{agent}', 'admin\AdminAgentController@adminshareinformation')->name('admin.adminshareinformations');
 Route::post('Ganesh-Admin/adminshareinformations/{agent}', [AdminAgentController::class,'adminshareinformation'])->name('admin.adminshareinformations');
 //Route::post('Ganesh-Admin/updateadminshareinformations/{agent}', 'admin\AdminAgentController@updateadminshareinformation')->name('admin.updateadminshareinformations');
Route::post('Ganesh-Admin/updateadminshareinformations/{agent}', [AdminAgentController::class,'updateadminshareinformation'])->name('admin.updateadminshareinformations');
// Route::post('Ganesh-Admin/adminshareinformationdeletes/{agent}', 'admin\AdminAgentController@deleteadminshareinformation')->name('admin.deleteadminshareinformations');
  Route::post('Ganesh-Admin/adminshareinformationdeletes/{agent}', [AdminAgentController::class,'deleteadminshareinformation'])->name('admin.deleteadminshareinformations');
//Route::post('/deleteCertificate/{agent}', 'admin\AdminAgentController@deleteCertificate')->name('admin.deleteProfileCertis');
Route::post('/deleteCertificate/{agent}',[AdminAgentController::class,'deleteCertificate'])->name('admin.deleteProfileCertis');

 //Route::patch('Ganesh-Admin/updateadminformationsinfo/{agent}', 'admin\AdminAgentController@updateadminformationsinfo')->name('admin.updateadminformationsinfo');
Route::patch('Ganesh-Admin/updateadminformationsinfo/{agent}', [AdminAgentController::class,'updateadminformationsinfo'])->name('admin.updateadminformationsinfo');




    /* Quote */

    Route::resource('/', 'admin\AdminFrontQuoteController');

    Route::post('/service.servicesadd',['as'=>'service.servicesadd','uses'=>'admin\AdminFrontQuoteController@serviceadd1']);

    Route::post('/getcompanylogo',['as'=>'getcompanylogo','uses'=>'admin\AdminFrontQuoteController@getcompanylogo']);

     Route::post('/getstatusname',['as'=>'getstatusname','uses'=>'admin\AdminFrontQuoteController@getstatusname']);
    
    Route::get('/getquote','admin\AdminFrontQuoteController@getquote');

    //Route::get('/getworktypeemp','admin\AppointmentController@getworktypeemp');
    Route::get('/getworktypeemp',[AppointmentController::class,'getworktypeemp'])->name('getworktypeemp');

    Route::get('/getworktypeempagent','brokeragent\AppointmentController@getworktypeemps');

    Route::get('/getworktypeempcust','customerss\AppointmentController@getworktypeempcust');

    //Route::post('/get-subServices', 'admin\AppointmentController@getSubType')->name('getSubServices');
    Route::post('/get-subServices', [AppointmentController::class,'getSubType'])->name('getSubServices');
    //Route::get('/clientid', 'admin\MessageController@clientname12')->name('clientid');
    Route::get('/clientid', [MessageController::class,'clientname12'])->name('clientid');

    //Route::get('Ganesh-Admin/getavailabletime','admin\AppointmentController@getavailabletime');
    Route::get('Ganesh-Admin/getavailabletime',[AppointmentController::class,'getavailabletime']);

    Route::get('customers/getavailabletimec','customerss\AppointmentController@getavailabletimec'); 
    
    Route::get('/getavailabletimea','brokeragent\AppointmentController@getavailabletime');

    Route::get('/getquotemember','admin\AdminFrontQuoteController@getquotemember');

    Route::get('/checkquoteemail','admin\AdminFrontQuoteController@checkquoteemail');

    Route::get('/getBondsubcat','admin\AdminFrontQuoteController@getBondsubcat');


    Route::get('/addservice','admin\AdminFrontQuoteController@addservice');

    Route::get('/frontservice','admin\AdminFrontQuoteController@frontservice');

    Route::post('/companyinfo','admin\AdminFrontQuoteController@companyinfo');

    Route::post('/contactinquiry','admin\AdminFrontQuoteController@contactinquiry');

    Route::post('/complaintinquiry','admin\AdminFrontQuoteController@complaintinquiry');

    Route::get('/store2','admin\AdminFrontQuoteController@store2');



    Route::get('/checkmemberemail','admin\AdminFrontQuoteController@checkmemberemail');

    //Route::post('/registermember','admin\AdminFrontQuoteController@registermember');

    Route::post('/memadd.registermember',['as'=>'memadd.registermember','uses'=>'admin\AdminFrontQuoteController@registermember1']);

    Route::get('/check-email-unique','admin\AdminFrontQuoteController@checkemailunique')->name('check-email-unique');

      Route::get('/subcategoryajax','admin\AdminFrontQuoteController@subcategoryajax')->name('subcategoryajax');

    
    

    Route::post('/memservice.memservicesadd',['as'=>'memservice.memservicesadd','uses'=>'admin\AdminFrontQuoteController@memserviceadd1']);

    //Route::get('/getRequest','admin\AdminFrontQuoteController@getcategory');



    Route::resource('/customerthank', 'admin\AdminFrontQuoteController');

    Route::post('/qoutAvailability','admin\AdminFrontQuoteController@checkemailAvailability');

    //Route::get('/getQuoteres','admin\AdminQuoteController@getquote');
    Route::get('/getQuoteres',[AdminQuoteController::class,'getquote']);

    Route::get('/getbustype','admin\AdminFrontQuoteController@getbustype');

    //Route::get('/getproduct','admin\AdminQuoteController@getproduct');
     Route::get('/getproduct',[AdminQuoteController::class,'getproduct']);

    //Route::post('/getquotedata','admin\AdminQuoteController@getquotedata');
    //Route::post('/getbonddata','admin\AdminQuoteController@getbonddata');
    Route::post('/getquotedata',[AdminQuoteController::class,'getquotedata']);
   
    Route::post('/getbonddata',[AdminQuoteController::class,'getbonddata']);

     //Route::post('/getaggdata','admin\AdminAgentController@getaggdata');
    Route::post('/getaggdata',[AdminAgentController::class,'getaggdata']);


    Route::get('/gettermsagreement','admin\AdminFrontQuoteController@gettermsagreement')->name('gettermsagreement');



    Route::post('/search','HomeController@search')->name('search');

    Route::get('/autocomplete/','HomeController@autocomplete')->name('autocomplete');

Auth::routes();

Route::middleware(['auth'])->group(function(){

    

    Route::post('/check_email','ApplyhiringController@checkemailAvailability1');



    Route::post('/qoutAvailability','admin\AdminFrontQuoteController@checkemailAvailability');

    

    Route::get('/minus-notes/','HomeController@minusNotes')->name('minus-notes');

    Route::get('/minus-converation/','HomeController@minusConversation')->name('minus-converation');

    //Route::get('minus-ratingcompany/','admin\AdminInsuranceController@minusRatingCompany')->name('minus-ratingcompany');
    Route::get('minus-ratingcompany/',[AdminInsuranceController::class,'minusRatingCompany'])->name('minus-ratingcompany');

    Route::get('/removerelated', 'HomeController@removerelateds')->name('removerelated');

    //Route::get('/removeratingcompany', 'admin\AdminInsuranceController@removeratingcompany')->name('removeratingcompany');
    Route::get('/removeratingcompany', [AdminInsuranceController::class,'removeratingcompany'])->name('removeratingcompany');
    Route::get('/removenotes', 'HomeController@removenotes')->name('removenotes');
    
   
    //Route::post('/addRatingCompany','admin\AdminInsuranceController@addRatingCompany')->name('addRatingCompany');
    Route::post('/addRatingCompany',[AdminInsuranceController::class,'addRatingCompany'])->name('addRatingCompany');

    //Route::post('/addRequirements','admin\AdminInsuranceController@addRequirements')->name('addRequirements');
    Route::post('/addRequirements',[AdminInsuranceController::class,'addRequirements'])->name('addRequirements');

   // Route::post('/addInsApplicationRequirement','admin\AdminInsuranceController@addInsApplicationRequirement')->name('addInsApplicationRequirement');
     Route::post('/addInsApplicationRequirement',[AdminInsuranceController::class,'addInsApplicationRequirement'])->name('addInsApplicationRequirement');
    Route::post('/notesrelateds','HomeController@notesrelateds')->name('notesrelateds');

    Route::post('Ganesh-Admin/profession',['as'=>'profile.profession','uses'=>'admin\VendorController@profession']);
    Route::post('/update-profession',  'admin\VendorController@updateprofession')->name('profession-update');
    
    Route::get('Ganesh-Admin/professionDelete', ['as' => 'profile.professionDelete', 'uses' => 'admin\VendorController@professionDelete']);


    //Route::get('admind/adminagentdelete', ['as' => 'admind.adminagentdelete', 'uses' => 'admin\AdminProfileController@adminagentdelete']);
        Route::get('admind/adminagentdelete', [AdminProfileController::class,'adminagentdelete'])->name('admind.adminagentdelete');
    //Route::get('admind/admindelete/{id}', ['as' => 'admind.admindelete', 'uses' => 'admin\AdminProfileController@admindelete']);
    Route::get('admind/admindelete/{id}', [AdminProfileController::class,'admindelete'])->name('admind.admindelete');
    //Route::get('admind1/admindelete1/{id}', ['as' => 'admind1.admindelete1', 'uses' => 'admin\AdminProfileController@admindelete1']);
Route::get('admind1/admindelete1/{id}', [AdminProfileController::class,'admindelete1'])->name('admind1.admindelete1');


    //Route::get('bank/adminbankdelete/{id}', ['as' => 'bank.adminbankdelete', 'uses' => 'admin\AdminProfileController@adminbankdelete']);
 
    Route::get('bank/adminbankdelete/{id}', [AdminProfileController::class,'adminbankdelete'])->name('bank.adminbankdelete');
    Route::get('bank/checkduplicationroutingnumber/{routingnumber}', ['as' => 'bank.checkduplicationroutingnumber', 'uses' => 'admin\BankController@checkduplicationroutingnumber']);

    //Route::get('card/admincarddelete/{id}', ['as' => 'card.admincarddelete', 'uses' => 'admin\AdminProfileController@admincarddelete']);
    Route::get('card/admincarddelete/{id}', [AdminProfileController::class,'admincarddelete'])->name('card.admincarddelete');
    //Route::get('note/notedelete/{id}', ['as' => 'note.notedelete', 'uses' => 'admin\AdminProfileController@notedelete']);
        Route::get('note/notedelete/{id}', [AdminProfileController::class,'notedelete'])->name('note.notedelete');

    //Route::get('/getAdmincertificate','admin\AdminProfileController@getAdmincertificate');
        Route::get('/getAdmincertificate',[AdminProfileController::class,'getAdmincertificate']);

    //Route::get('/getAdminaoi','admin\AdminProfileController@getAdminaoi');
     Route::get('/getAdminaoi',[AdminProfileController::class,'getAdminaoi']);
    //Route::get('/getadminformation','admin\AdminWorkstatusController@getadminformation');
    Route::get('/getadminformation',[AdminWorkstatusController::class,'getadminformation']);
    //Route::get('/pgettransferdata','admin\AdminWorkstatusController@gettransferdata');
    Route::get('/pgettransferdata',[AdminWorkstatusController::class,'gettransferdata']);

    //Route::get('/getadminformation2','admin\AdminWorkstatusController@getadminformation2');
    Route::get('/getadminformation2',[AdminWorkstatusController::class,'getadminformation2']);
    //Route::get('statef/statefdelete/{id}', ['as' => 'statef.statefdelete', 'uses' => 'admin\TaxFederalController@statefaddelete']);
    Route::get('statef/statefdelete/{id}', [TaxFederalController::class,'statefaddelete'])->name('statef.statefdelete');
    

    /* Admin Onchnage Type of Entity */

    /* Route::get('/faderal','admin\AdminProfileController@getfaderal');

    Route::get('/getfaderalsss','admin\AdminProfileController@getfaderalss'); */

    /* Route::get('/getform','admin\AdminProfileController@getform1'); */

    //Route::get('/getcontrol','admin\AdminProfileController@getcontrol1');
    Route::get('/getcontrol',[AdminProfileController::class,'getcontrol1']);

   // Route::get('/getimage','admin\AdminProfileController@getimages');
   Route::get('/getimage',[AdminProfileController::class,'getimages']);

    /*admin notes in profile */

    //Route::post('/add-notes','admin\AdminProfileController@addNotes')->name('addNotes');
   Route::post('/add-notes',[AdminProfileController::class,'addNotes'])->name('addNotes');

    //Route::post('/add-workstatusnotes','admin\AdminWorkstatusController@addWorkstatusNotes')->name('addWorkstatusNotes');
    Route::post('/add-workstatusnotes',[AdminWorkstatusController::class,'addWorkstatusNotes'])->name('addWorkstatusNotes');
    //Route::post('/editAdminNotesheet','admin\AdminProfileController@editAdminNotesheet')->name('editAdminNotesheet');
    Route::post('/editAdminNotesheet',[AdminProfileController::class,'editAdminNotesheet'])->name('editAdminNotesheet');
    //Route::post('/deleteAdminNotesheet/{id}','admin\AdminProfileController@deleteAdminNotesheet')->name('deleteAdminNotesheet');
    Route::post('/deleteAdminNotesheet/{id}',[AdminProfileController::class,'deleteAdminNotesheet'])->name('deleteAdminNotesheet');
    //Route::post('/updateAdminNotesheet','admin\AdminProfileController@updateAdminNotesheet')->name('updateAdminNotesheet');
        Route::post('/updateAdminNotesheet',[AdminProfileController::class,'updateAdminNotesheet'])->name('updateAdminNotesheet');
    /*admin banking in profile */

    //Route::post('/add-banking','admin\AdminProfileController@addBanking')->name('addBanking');
    Route::post('/add-banking',[AdminProfileController::class,'addBanking'])->name('addBanking');

    //Route::post('/editAdminBanking','admin\AdminProfileController@editAdminBanking')->name('editAdminBanking');
  Route::post('/editAdminBanking',[AdminProfileController::class,'editAdminBanking'])->name('editAdminBanking');
    //Route::post('/updateAdminBanking','admin\AdminProfileController@updateAdminBanking')->name('updateAdminBanking');
    Route::post('/updateAdminBanking',[AdminProfileController::class,'updateAdminBanking'])->name('updateAdminBanking');
    //Route::get('/deleteAdminBanking/{id}','admin\AdminProfileController@deleteAdminBanking')->name('deleteAdminBanking');
    Route::get('/deleteAdminBanking/{id}',[AdminProfileController::class,'deleteAdminBanking'])->name('deleteAdminBanking');
    /*admin credit-card in profile */

    //Route::post('/add-credit-card','admin\AdminProfileController@addCreditCard')->name('addCreditCard');
    Route::post('/add-credit-card',[AdminProfileController::class,'addCreditCard'])->name('addCreditCard');
    //Route::post('/editAdminCreditCard','admin\AdminProfileController@editAdminCreditCard')->name('editAdminCreditCard');
        Route::post('/editAdminCreditCard',[AdminProfileController::class,'editAdminCreditCard'])->name('editAdminCreditCard');
    //Route::post('/updateAdminCreditCard','admin\AdminProfileController@updateAdminCreditCard')->name('updateAdminCreditCard');
    Route::post('/updateAdminCreditCard',[AdminProfileController::class,'updateAdminCreditCard'])->name('updateAdminCreditCard');
    //Route::post('/deleteAdminCreditCard/{id}','admin\AdminProfileController@deleteAdminCreditCard')->name('deleteAdminCreditCard');
    Route::post('/deleteAdminCreditCard/{id}',[AdminProfileController::class,'deleteAdminCreditCard'])->name('deleteAdminCreditCard');
    /*admin loan in profile */

    //Route::post('/add-loan','admin\AdminProfileController@addLoan')->name('addLoan');
    Route::post('/add-loan',[AdminProfileController::class,'addLoan'])->name('addLoan');
    //Route::post('/editAdminloan','admin\AdminProfileController@editAdminloan')->name('editAdminloan');
    Route::post('/editAdminloan',[AdminProfileController::class,'editAdminloan'])->name('editAdminloan');
    //Route::post('/updateAdminLoan','admin\AdminProfileController@updateAdminLoan')->name('updateAdminLoan');
    Route::post('/updateAdminLoan',[AdminProfileController::class,'updateAdminLoan'])->name('updateAdminLoan');
    //Route::post('/deleteAdminLoan/{id}','admin\AdminProfileController@deleteAdminLoan')->name('deleteAdminLoan');
    Route::post('/deleteAdminLoan/{id}',[AdminProfileController::class,'deleteAdminLoan'])->name('deleteAdminLoan');
    //Route::get('/updateaprofileagent','admin\AdminProfileController@updateaprofileagent')->name('updateaprofileagent');
    Route::get('/updateaprofileagent',[AdminProfileController::class,'updateaprofileagent'])->name('updateaprofileagent');
     //Route::post('/addInsLicenseInfo','admin\AdminInsuranceController@addInsLicenseInfo')->name('insurance.addInsLicenseInfo');
    Route::post('/addInsLicenseInfo',[AdminInsuranceController::class,'addInsLicenseInfo'])->name('insurance.addInsLicenseInfo'); 
     
    //Route::post('/addInsagreement','admin\AdminInsuranceController@addInsagreement')->name('insurance.addInsagreement');
    Route::post('/addInsagreement',[AdminInsuranceController::class,'addInsagreement'])->name('insurance.addInsagreement');

    //Route::get('/gentmail1','admin\AdminFrontAgentController@agentemail');

    //Route::get('/getBranch1','admin\AdminEmployeeController@getbranch1');
    Route::get('/getBranch1',[AdminEmployeeController::class,'getbranch1']);


    /* Employee Admin */

    //Route::get('empind/employeedelete/{id}', ['as' => 'empind.employeedelete', 'uses' => 'admin\AdminEmployeeController@employeedelete']);
    Route::get('empind/employeedelete/{id}', [AdminEmployeeController::class,'employeedelete'])->name('empind.employeedelete');

    //Route::get('emppay/employeepay/{id}', ['as' => 'emppay.employeepay', 'uses' => 'admin\AdminEmployeeController@employeepay']);
    Route::get('emppay/employeepay/{id}',[AdminEmployeeController::class,'employeepay'] )->name('emppay.employeepay');

    //Route::post('/emailValidation','admin\AdminEmployeeController@emailValidation')->name('employee.emailValidation');
     Route::post('/emailValidation',[AdminEmployeeController::class,'emailValidation'])->name('employee.emailValidation');

    //Route::post('/employeeUniqueIDValidation','admin\AdminEmployeeController@uniqueIDValidation')->name('employee.uniqueIDValidation');
   Route::post('/employeeUniqueIDValidation',[AdminEmployeeController::class,'uniqueIDValidation'])->name('employee.uniqueIDValidation');

    

    

    //Route::post('/addcoversationsheet_emp','admin\AdminEmployeeController@addcoversationsheet')->name('addcoversationsheet_emp');
    Route::post('/addcoversationsheet_emp',[AdminEmployeeController::class,'addcoversationsheet'])->name('addcoversationsheet_emp');

    //Route::post('/deletenotesheet/{id}','admin\AdminEmployeeController@deletenotesheet')->name('deletenotesheet');
    Route::post('/deletenotesheet/{id}',[AdminEmployeeController::class,'deletenotesheet'])->name('deletenotesheet');
    //Route::post('/deletenotesheetemp/{id}','admin\AdminEmployeeController@deletenotesheetemp')->name('deletenotesheetemp');
    Route::post('/deletenotesheetemp/{id}',[AdminEmployeeController::class,'deletenotesheetemp'])->name('deletenotesheetemp');
   // Route::post('/deletenotesheets/{id}','admin\AdminInsuranceController@deletenotesheet')->name('admin.deletenotesheets');
   Route::post('/deletenotesheets/{id}',[AdminInsuranceController::class,'deletenotesheet'])->name('admin.deletenotesheets'); 

    //Route::post('/updatecoversationsheet','admin\AdminEmployeeController@updatecoversationsheet')->name('updatecoversationsheet');
     Route::post('/updatecoversationsheet',[AdminEmployeeController::class,'updatecoversationsheet'])->name('updatecoversationsheet');
    
    //Route::post('/editcovObligee','admin\AdminEmployeeController@editcovObligee')->name('editcovObligee');
    Route::post('/editcovObligee',[AdminEmployeeController::class,'editcovObligee'])->name('editcovObligee');

    //Route::post('/updatenotesheet','admin\AdminEmployeeController@updatenotesheet')->name('updatenotesheet');
    Route::post('/updatenotesheet',[AdminEmployeeController::class,'updatenotesheet'])->name('updatenotesheet');

     //Route::post('/updatecoversationsheetedit','admin\AdminEmployeeController@updatecoversationsheetedit')->name('updatecoversationsheetedit');
Route::post('/updatecoversationsheetedit',[AdminEmployeeController::class,'updatecoversationsheetedit'])->name('updatecoversationsheetedit');
    //Route::post('/updatecoversationsheet_ico','admin\AdminInsuranceController@updatecoversationsheet')->name('updatecoversationsheet_ico');
    Route::post('/updatecoversationsheet_ico',[AdminInsuranceController::class,'updatecoversationsheet'])->name('updatecoversationsheet_ico');

    //Route::post('/addcoversationsheet_ico','admin\AdminInsuranceController@addcoversationsheet')->name('addcoversationsheet_ico');
    Route::post('/addcoversationsheet_ico',[AdminInsuranceController::class,'addcoversationsheet'])->name('addcoversationsheet_ico');

    //Route::post('/deletecoversationsheet_ico/{id}','admin\AdminInsuranceController@deletecoversationsheet')->name('deletecoversationsheet_ico');
    Route::post('/deletecoversationsheet_ico/{id}',[AdminInsuranceController::class,'deletecoversationsheet'])->name('deletecoversationsheet_ico');

    //Route::post('/deletecoversationsheet_ico/{id}','admin\AdminInsuranceController@deletecoversationsheet')->name('deletecoversationsheet_ico');
    Route::post('/deletecoversationsheet_ico/{id}',[AdminInsuranceController::class,'deletecoversationsheet'])->name('deletecoversationsheet_ico');

    //Route::post('/agentEmailValidation','admin\AdminAgentController@agentEmailValidation')->name('agent.emailValidation');
    Route::post('/agentEmailValidation',[AdminAgentController::class,'agentEmailValidation'])->name('agent.emailValidation');

    //Route::post('/uniqueIDValidation','admin\AdminAgentController@uniqueIDValidation')->name('agent.uniqueIDValidation');
    Route::post('/uniqueIDValidation',[AdminAgentController::class,'uniqueIDValidation'])->name('agent.uniqueIDValidation');

    //Route::post('/deletesoscerti','admin\AdminAgentController@deletesoscerti')->name('agent.deletesoscerti');
    Route::post('/deletesoscerti',[AdminAgentController::class,'deletesoscerti'])->name('agent.deletesoscerti');

  

    

    //Route::get('contactus/bannedcontact/{id}/{cid}/{email}', 'admin\AdmincontactinquiryController@bannedcontact')->name('contactus.bannedcontact');
     Route::get('contactus/bannedcontact/{id}/{cid}/{email}', [AdmincontactinquiryController::class,'bannedcontact'])->name('contactus.bannedcontact');
    //Route::post('/updateInsLicenseInfo','admin\AdminInsuranceController@updateInsLicenseInfo')->name('updateInsLicenseInfo');
    Route::post('/updateInsLicenseInfo',[AdminInsuranceController::class,'updateInsLicenseInfo'])->name('updateInsLicenseInfo');

    //Route::get('/getimage','admin\AdminAgentController@getimages');



    //Route::post('/password/email','brokeragent\Auth\AgentResetPasswordController@sendResetLinkEmail')->name('broker-agent.password.email');

    //Route::get('/password/reset','brokeragent\Auth\AgentForgotPasswordController@showLinkRequestForm')->name('broker-agent.password.request');



    /* Insurance */

    //Route::post('/adddepartment','admin\AdminInsuranceController@adddepartment')->name('adddepartment');
     Route::post('/adddepartment',[AdminInsuranceController::class,'adddepartment'])->name('adddepartment');
    //Route::post('/addposition','admin\AdminInsuranceController@addposition')->name('addposition');
    Route::post('/addposition',[AdminInsuranceController::class,'addposition'])->name('addposition');
    //Route::post('/addcommisionrate','admin\AdminInsuranceController@addcommisionrate')->name('addcommisionrate');
     Route::post('/addcommisionrate',[AdminInsuranceController::class,'addcommisionrate'])->name('addcommisionrate');
    //Route::get('/get-commission-rate','admin\AdminInsuranceController@getcommissionrate')->name('getcommissionrate');
     Route::get('/get-commission-rate',[AdminInsuranceController::class,'getcommissionrate'])->name('getcommissionrate');

    //Route::post('/deletedepartment','admin\AdminInsuranceController@deletedepartment')->name('deletedepartment');
   Route::post('/deletedepartment',[AdminInsuranceController::class,'deletedepartment'])->name('deletedepartment');
   // Route::post('/deleteposition','admin\AdminInsuranceController@deleteposition')->name('deleteposition');
   Route::post('/deleteposition',[AdminInsuranceController::class,'deleteposition'])->name('deleteposition'); 
   //Route::post('/updatedepartment','admin\AdminInsuranceController@updatedepartment')->name('updatedepartment');
     Route::post('/updatedepartment',[AdminInsuranceController::class,'updatedepartment'])->name('updatedepartment');
   ///Route::post('/updateposition','admin\AdminInsuranceController@updateposition')->name('updateposition');
    Route::post('/updateposition',[AdminInsuranceController::class,'updateposition'])->name('updateposition');
   //Route::post('/insuranceEmailValidation','admin\AdminInsuranceController@emailValidation')->name('insurance.emailValidation');
Route::post('/insuranceEmailValidation',[AdminInsuranceController::class,'emailValidation'])->name('insurance.emailValidation');

    //Route::post('/saveInsuranceProduct','admin\AdminInsuranceController@saveInsuranceProduct')->name('insurance.product.save');
    Route::post('/saveInsuranceProduct',[AdminInsuranceController::class,'saveInsuranceProduct'])->name('insurance.product.save');

    //Route::post('/saveInsuranceLife','admin\AdminInsuranceController@saveInsuranceLife')->name('insurance.life.save');
    Route::post('/saveInsuranceLife',[AdminInsuranceController::class,'saveInsuranceLife'])->name('insurance.life.save');

    //Route::post('/saveInsuranceBond','admin\AdminInsuranceController@saveInsuranceBond')->name('insurance.bond.save');
    Route::post('/saveInsuranceBond',[AdminInsuranceController::class,'saveInsuranceBond'])->name('insurance.bond.save');

    //Route::post('/saveInsuranceHelth','admin\AdminInsuranceController@saveInsuranceHelth')->name('insurance.helth.save');
    Route::post('/saveInsuranceHelth',[AdminInsuranceController::class,'saveInsuranceHelth'])->name('insurance.helth.save');

    //Route::post('/saveInsuranceAnnuity','admin\AdminInsuranceController@saveInsuranceAnnuity')->name('insurance.annuity.save');
    Route::post('/saveInsuranceAnnuity',[AdminInsuranceController::class,'saveInsuranceAnnuity'])->name('insurance.annuity.save');

    //Route::post('/deleteInsuranceProduct','admin\AdminInsuranceController@deleteInsuranceProduct')->name('deleteInsuranceProduct');
    Route::post('/deleteInsuranceProduct',[AdminInsuranceController::class,'deleteInsuranceProduct'])->name('deleteInsuranceProduct');

   // Route::post('/deleteInsuranceBond/{id}','admin\AdminInsuranceController@deleteInsuranceBond')->name('deleteInsuranceBond');
    Route::post('/deleteInsuranceBond/{id}',[AdminInsuranceController::class,'deleteInsuranceBond'])->name('deleteInsuranceBond');

    //Route::post('/deleteInsurancehelth/{id}','admin\AdminInsuranceController@deleteInsurancehelth')->name('deleteInsurancehelth');
    Route::post('/deleteInsurancehelth/{id}',[AdminInsuranceController::class,'deleteInsurancehelth'])->name('deleteInsurancehelth');

    //Route::post('/saveStateInsuranceProduct','admin\AdminInsuranceController@saveStateInsuranceProduct')->name('insurance.product-state.save');
    Route::post('/saveStateInsuranceProduct',[AdminInsuranceController::class,'saveStateInsuranceProduct'])->name('insurance.product-state.save');


    /* Insurance contact information */
    /* Customer */
 
    

   

    //Route::post('/customerEmailValidation','admin\AdminCustomerController@customerEmailValidation')->name('customer.emailValidation');
    Route::post('/customerEmailValidation',[AdminCustomerController::class,'customerEmailValidation'])->name('customer.emailValidation');

    /* Add New Product Admin*/
   // Route::get('review1/removebond', ['as' => 'removebond.removebond1', 'uses' => 'admin\AdminInsuranceController@removebond2']);
   Route::get('review1/removebond', [AdminInsuranceController::class,'removebond2'])->name('removebond.removebond1');
  // Route::get('review1/removebond', ['as' => 'removebond.removebond1', 'uses' => 'admin\AdminProductBond@removebond2']);
Route::get('review1/removebond', [AdminProductBond::class,'removebond2'])->name('removebond.removebond1');
   // Route::get('review1/removebondname', ['as' => 'removebond.removebondname', 'uses' => 'admin\AdminProductBond@removebondname']);
      Route::get('review1/removebondname', [AdminProductBond::class,'removebondname'])->name('removebond.removebondname');

    //Route::post('/editProductBondInfo','admin\AdminProductBond@editProductBondInfo')->name('editProductBondInfo');
    Route::post('/editProductBondInfo',[AdminProductBond::class,'editProductBondInfo'])->name('editProductBondInfo');
    //Route::post('/updateProductBondInfo','admin\AdminProductBond@updateProductBondInfo')->name('adminupdateProductBondInfo');
   Route::post('/updateProductBondInfo',[AdminProductBond::class,'updateProductBondInfo'])->name('adminupdateProductBondInfo');
    //Route::post('/updateProductBondcategory','admin\AdminProductBond@updateProductBondcategory')->name('updateProductBondcategory');
        Route::post('/updateProductBondcategory',[AdminProductBond::class,'updateProductBondcategory'])->name('updateProductBondcategory');
    //Route::post('/updateProductBond','admin\AdminProductBond@updateProductBond')->name('updateProductBond');
    Route::post('/updateProductBond',[AdminProductBond::class,'updateProductBond'])->name('updateProductBond');

   // Route::get('/getRequest','admin\AdminProductBond@getcategory');
    Route::get('/getRequest',[AdminProductBond::class,'getcategory']);

    /* Admin Tax State */

    //Route::get('getcount','admin\AdminProfileController@getcounty2');
    Route::get('getcount',[AdminProfileController::class,'getcounty2']);

    //Route::get('getcountycod','admin\AdminProfileController@getcountycode2');
    Route::get('getcountycod',[AdminProfileController::class,'getcountycode2']);

 /* Agent Dashboard */

    //Route::get('/logout', 'Auth\LoginController@logout')->name('Ganesh.logout');

       Route::get('/logout', [LoginController::class,'logout'])->name('Ganesh.logout');
    Route::get('/gethowtododocument','admin\AdminHowtodoController@gethowtododocument');

    Route::get('/gethowtodosdocument','employee\HowtodosController@gethowtododocument');


    Route::prefix('Ganesh-Admin')->group(function() { 

        Route::get('/clear-cache', function() {

    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});
  Route::middleware(['auth:web'])->group(function () {

        //Route::resource('/adminrequest','CommonRequestController');
        Route::resource('/adminrequest',CommonRequestController::class);
//Accounting code

        //Route::resource('/servicetype','admin\ServicetypeController');
        Route::resource('/servicetype',ServicetypeController::class);
        //Route::resource('/insurancehistory','admin\InsurancehistoryController');
        Route::resource('/insurancehistory',InsurancehistoryController::class);
        //Route::resource('/agenthistory','admin\AgenthistoryController');
        Route::resource('/agenthistory',AgenthistoryController::class);

        //Route::resource('/memberhistory','admin\MemberhistoryController');
        Route::resource('/memberhistory',MemberhistoryController::class);

        //Route::resource('/generalledger','admin\GeneralledgerController');
        Route::resource('/generalledger',GeneralledgerController::class);
        //Route::resource('/report','admin\ReportController');
        Route::resource('/report',ReportController::class);
        //Route::resource('/accountcode','admin\AccountcodeController');
        Route::resource('/accountcode',AccountcodeController::class,);
       
       // Route::resource('/pricingCommercial','admin\PricingCommercialController');
        Route::resource('/pricingCommercial',PricingCommercialController::class);
        //Route::get('editpricingcommmem','admin\PricingCommercialController@editpricingcommmem')->name('editpricingcommmem');
        Route::get('editpricingcommmem',[PricingCommercialController::class,'editpricingcommmem'])->name('editpricingcommmem');
        //Route::post('updatepricingcommmem','admin\PricingCommercialController@updatepricingcommmem')->name('updatepricingcommmem');
        Route::post('updatepricingcommmem',[PricingCommercialController::class,'updatepricingcommmem'])->name('updatepricingcommmem');

        Route::resource('/pricingCommercialagencydue','admin\PricingAgencyController');

        Route::get('editpricingcomagency','admin\PricingAgencyController@editpricingcomagency')->name('editpricingcomagency');
        Route::post('updatepricingcommagency','admin\PricingAgencyController@updatepricingcommagency')->name('updatepricingcommagency');
         
        //Route::resource('/bothcomandper','admin\BothcomandpermemController');
        Route::resource('/bothcomandper',BothcomandpermemController::class,);
        //Route::get('editbothcomandpermem','admin\BothcomandpermemController@editbothcomandpermem')->name('editbothcomandpermem');
        Route::get('editbothcomandpermem',[BothcomandpermemController::class,'editbothcomandpermem'])->name('editbothcomandpermem');
        //Route::post('updatebothcomandpermem','admin\BothcomandpermemController@updatebothcomandpermem')->name('updatebothcomandpermem');
        Route::post('updatebothcomandpermem',[BothcomandpermemController::class,'updatebothcomandpermem'])->name('updatebothcomandpermem');

        Route::resource('/bothcomandperagencydue','admin\BothcomandperagencyController');

        Route::get('editbothcomandperagency','admin\BothcomandperagencyController@editbothcomandperagency')->name('editbothcomandperagency');
        Route::post('updatebothcomandperagency','admin\BothcomandperagencyController@updatebothcomandperagency')->name('updatebothcomandperagency');

        //Route::resource('/personalmembership','admin\PersonalmembershipController');
        Route::resource('/personalmembership',PersonalmembershipController::class);



        Route::resource('/personalagency','admin\PersonalagencyController');
        //Route::get('getpesonalmebership','admin\PersonalmembershipController@getpesonalmebership')->name('getpesonalmebership');
        Route::get('getpesonalmebership',[PersonalmembershipController::class,'getpesonalmebership'])->name('getpesonalmebership');
        
        //Route::post('/updatepersonalmembership','admin\PersonalmembershipController@updatepersonalmembership')->name('updatepersonalmembership');
        Route::post('/updatepersonalmembership',[PersonalmembershipController::class,'updatepersonalmembership'])->name('updatepersonalmembership');

        Route::get('getpesonalagency','admin\PersonalagencyController@getpesonalagency')->name('getpesonalagency');
        Route::post('/updatepersonalagency','admin\PersonalagencyController@updatepersonalagency')->name('updatepersonalagency');

        

       // Route::post('Ganesh-Admin/addRequest','CommonRequestController@addRequest')->name('Ganesh-Admin.addRequest');
          Route::post('Ganesh-Admin/addRequest',[CommonRequestController::class,'addRequest'])->name('Ganesh-Admin.addRequest');
        //Route::post('/editRequest','CommonRequestController@editRequest')->name('editRequest');
          Route::post('/editRequest',[CommonRequestController::class,'editRequest'])->name('editRequest');


        //Route::post('/updateRequest','CommonRequestController@updateRequest')->name('updateRequest');
        Route::post('/updateRequest',[CommonRequestController::class,'updateRequest'])->name('updateRequest');
        });

        
    //Route::post('/deleteMemberContactInfo/{id}','admin\AdminCustomerController@deleteMemberContactInfo')->name('deleteMemberContactInfo');
    Route::post('/deleteMemberContactInfo/{id}',[AdminCustomerController::class,'deleteMemberContactInfo'])->name('deleteMemberContactInfo');

    //Route::post('/updatememberContactInfo','admin\AdminCustomerController@updateContactInfo')->name('admin.updatememberContactInfo'); 
    Route::post('/updatememberContactInfo',[AdminCustomerController::class,'updateContactInfo'])->name('admin.updatememberContactInfo'); 

       // Route::resource('/bannedemail','admin\BannedEmailController');
         Route::resource('/bannedemail',BannedEmailController::class);

        //Route::resource('/rating','admin\RatingController');
        Route::resource('/rating',RatingController::class);

       // Route::resource('/forms','admin\FormsController');
        Route::resource('/forms',FormsController::class);
       // Route::get('form/Addforms','admin\FormsController@addform')->name('addform');
        Route::get('form/Addforms',[FormsController::class,'addform'])->name('addform');

        //Route::get('Editforms/{id}','admin\FormsController@Editform')->name('Editform');
        Route::get('Editforms/{id}',[FormsController::class,'Editform'])->name('Editform');
      //agreement  
      //Route::post('aggrement/update-aggrement',  'admin\FormsController@updateaggrement')->name('aggrement-type');
    Route::post('aggrement/update-aggrement', [FormsController::class,'updateaggrement'])->name('aggrement-type');
    // Route::post('/aggrement/type','admin\FormsController@addagrementtype')->name('agrement.type');
    Route::post('/aggrement/type',[FormsController::class,'addagrementtype'])->name('agrement.type');
   // Route::post('/aggrement/delete_aggtype','admin\FormsController@delete_aggtype')->name('aggrement.delete_aggtype');
   Route::post('/aggrement/delete_aggtype',[FormsController::class,'delete_aggtype'])->name('aggrement.delete_aggtype');
   //Route::post('/add-aggrement', 'admin\FormsController@addaggrement')->name('aggrement.add');
  Route::post('/add-aggrement', [FormsController::class,'addaggrement'])->name('aggrement.add');
   //Route::post('/delete-aggrement', 'admin\FormsController@deleteaggrement')->name('aggrement.delete');
   Route::post('/delete-aggrement',[FormsController::class,'deleteaggrement'])->name('aggrement.delete');
    //Route::post('/get-aggrement', 'admin\FormsController@getaggrement')->name('aggrement.get');
  Route::post('/get-aggrement', [FormsController::class,'getaggrement'])->name('aggrement.get');

  //subtype
    Route::post('/add-sub-agree', 'admin\AggrementController@addsubtype')->name('subtype.add');
    Route::post('/delete-sub-agree', 'admin\AggrementController@deletesubtype')->name('subtype.delete');
    Route::post('/get-sub-agree', 'admin\AggrementController@getsubtype')->name('subtype.get');
    Route::post('/update-sub-agree',  'admin\AggrementController@updatesubtype')->name('subtype-trans');  
        
        Route::resource('/empforms', 'employee\FormsController');
        

        Route::resource('/epricingcommercial','employee\PricingCommercialController');

       

        

        //Route::resource('/wccode','admin\WCCodeController');
        Route::resource('/wccode',WCCodeController::class);
        Route::resource('/Referance','admin\ReferanceController');

        Route::resource('/cronjob','admin\CronJobController');

        Route::resource('/backup','admin\BackUpController');

        /* Route::get('/Email_Phone/create', function () {

            return view('/Mohan-BA-Admin/Email_Phone/create');

        }); */
        Route::resource('/Email_Phone','admin\EmailtelephoneController');
        Route::resource('/businesstype','BusinessTypeContoller');
        Route::resource('/Homepagedate','admin\HomedateController');
        Route::resource('/rnd','admin\RNDController');


        //Route::post('wccode/checkDuplication','admin\WCCodeController@checkDuplication')->name('wccode.checkDuplication');
        Route::post('wccode/checkDuplication',[WCCodeController::class,'checkDuplication'])->name('wccode.checkDuplication');

        //Route::post('wccode/checkDuplication1','admin\WCCodeController@checkDuplication1')->name('wccode.checkDuplication1');
        Route::post('wccode/checkDuplication1',[WCCodeController::class,'checkDuplication1'])->name('wccode.checkDuplication1');

        //Route::post('/editFormInfo','admin\FormsController@editFormInfo')->name('editFormInfo');
        Route::post('/editFormInfo',[FormsController::class,'editFormInfo'])->name('editFormInfo');


       // Route::post('/formUpdate','admin\FormsController@Update')->name('formUpdate');
        Route::post('/formUpdate',[FormsController::class,'Update'])->name('formUpdate');

        //Route::post('/editWCCodeInfo','admin\WCCodeController@editWCCodeInfo')->name('editWCCodeInfo');
        Route::post('/editWCCodeInfo',[WCCodeController::class,'editWCCodeInfo'])->name('editWCCodeInfo');

        //Route::resource('/quote', 'admin\AdminQuoteController'); 
        Route::resource('/quote', AdminQuoteController::class); 
        //Route::resource('/quotebond', 'admin\AdminQuoteController');   
        //Route::post('/quotebond/storebond', 'admin\AdminQuoteController@storebond')->name('quotebond.storebond');
        Route::post('/quotebond/storebond', [AdminQuoteController::class,'storebond'])->name('quotebond.storebond');

       // Route::resource('/policy', 'admin\AdminPolicyController');  
        Route::resource('/policy', AdminPolicyController::class);  

        //Route::get('/dashboard', 'HomeController@index')->name('/Mohan-BA-Admin/dashboard');
        Route::get('/dashboard', [HomeController::class,'index'])->name('/Mohan-BA-Admin/dashboard');

        Route::post('/addcoversationsheet',['as'=>'addcoversationsheet','uses'=>'HomeController@addcoversationsheet']);

        Route::post('/addnotesrelated',['as'=>'addnotesrelated','uses'=>'HomeController@addnotesrelated']);

        Route::post('/addnotesrelatedinlice',['as'=>'addnotesrelatedinlice','uses'=>'HomeController@addnotesrelatedinlice']);


        Route::post('/addAgreement',['as'=>'addAgreement','uses'=>'HomeController@addAgreement']);
         Route::post('/addeandoinsadd',['as'=>'addeandoinsadd','uses'=>'HomeController@addeandoinsadd']);
         Route::post('/editeandoinsedit',['as'=>'editeandoinsedit','uses'=>'HomeController@editeandoinsedit']);
         Route::post('/updateeandoins',['as'=>'updateeandoins','uses'=>'HomeController@updateeandoins']);
         Route::post('/updateeandoins',['as'=>'updateeandoins','uses'=>'HomeController@updateeandoins']);
         Route::post('/eandoinsdelete/{id}', 'HomeController@eandoinsdelete')->name('eandoinsdelete');



         Route::post('/addagentliceadd',['as'=>'addagentliceadd','uses'=>'HomeController@addagentliceadd']);
         Route::post('/editagentliceedit',['as'=>'editagentliceedit','uses'=>'HomeController@editagentliceedit']);

         Route::get('/updatearalatednamessheet','HomeController@updatearalatednamessheet')->name('updatearalatednamessheet');
         Route::get('/updatearalatednamesnote','HomeController@updatearalatednamesnote')->name('updatearalatednamesnote');
         
         Route::post('/updateagreement','HomeController@updateagreement')->name('updateagreement');


        Route::post('/insurancelidestroy/{id}',['as'=>'insurancelidestroy','uses'=>'HomeController@insurancelidestroy']);



         Route::post('/Agreementdestroy/{id}',['as'=>'Agreementdestroy','uses'=>'HomeController@Agreementdestroy']);
        

        Route::post('/agentremovelice/{id}',['as'=>'agentremovelice','uses'=>'HomeController@agentremovelice']);

        

        Route::post('/updatecoversationsheeteditagent','HomeController@updatecoversationsheeteditagent')->name('updatecoversationsheeteditagent');
     

        //Route::get('/appointments/getAppointmenta', 'admin\AppointmentController@getAppointment');
       Route::get('/appointments/getAppointmenta', [AppointmentController::class,'getAppointment']);

        /* Route::get('/Email_Phone/create', function () {

            return view('/Mohan-BA-Admin/Email_Phone/create');

        }); */

        //Route::resource('/adminappointment', 'admin\AppointmentController');
        Route::resource('/adminappointment', AppointmentController::class );

        //Emailsenderinfo in admin
       // Route::resource('/Emailsenderinfo','admin\EmailsenderinfoController');
        Route::resource('/Emailsenderinfo',EmailsenderinfoController::class);
        //Route::get('/Emailsenderinfo','admin\EmailsenderinfoController@index')->name('emailsenderinfo.index');
       Route::get('/Emailsenderinfo',[EmailsenderinfoController::class,'index'])->name('emailsenderinfo.index');
        //Route::get('/emailsenderinfo/create','admin\EmailsenderinfoController@create')->name('emailsenderinfo.create');
      Route::get('/emailsenderinfo/create',[EmailsenderinfoController::class,'create'])->name('emailsenderinfo.create');
        //Route::post('/emailsenderinfo/store','admin\EmailsenderinfoController@store')->name('emailsenderinfo.store');
       Route::post('/emailsenderinfo/store',[EmailsenderinfoController::class,'store'])->name('emailsenderinfo.store');

       // Route::resource('/profile', 'admin\AdminProfileController');
         Route::resource('/profile', AdminProfileController::class);
      //Profile update
        //Route::post('/profile/updateCompanyInfo/{id}', 'admin\AdminProfileController@updateCompanyInfo')->name('adminprofile.updateCompanyInfo');
        Route::post('/profile/updateCompanyInfo/{id}', [AdminProfileController::class,'updateCompanyInfo'])->name('adminprofile.updateCompanyInfo');
        //Route::post('/profile/updateContactInfo/{id}', 'admin\AdminProfileController@updateContactInfo')->name('adminprofile.updateContactInfo');
       Route::post('/profile/updateContactInfo/{id}', [AdminProfileController::class,'updateContactInfo'])->name('adminprofile.updateContactInfo');
        //Route::post('/profile/updateSecurityInfo/{id}', 'admin\AdminProfileController@updateSecurityInfo')->name('adminprofile.updateSecurityInfo');
        Route::post('/profile/updateSecurityInfo/{id}', [AdminProfileController::class,'updateSecurityInfo'])->name('adminprofile.updateSecurityInfo');
        //Route::post('/profile/updateFormationInfo/{id}', 'admin\AdminProfileController@updateFormationInfo')->name('adminprofile.updateFormationInfo');
        Route::post('/profile/updateFormationInfo/{id}', [AdminProfileController::class,'updateFormationInfo'])->name('adminprofile.updateFormationInfo');

        //Route::post('/profile/updateLicenceInfo/{id}', 'admin\AdminProfileController@updateLicenceInfo')->name('adminprofile.updateLicenceInfo');
        Route::post('/profile/updateLicenceInfo/{id}',[AdminProfileController::class,'updateLicenceInfo'])->name('adminprofile.updateLicenceInfo');
        //Route::post('/profile/updateBankingInfo/{id}', 'admin\AdminProfileController@updateBankingInfo')->name('adminprofile.updateBankingInfo');
        Route::post('/profile/updateBankingInfo/{id}', [AdminProfileController::class,'updateBankingInfo'])->name('adminprofile.updateBankingInfo');
        //Route::post('/profile/updateTaxationInfo/{id}', 'admin\AdminProfileController@updateTaxationInfo')->name('adminprofile.updateTaxationInfo');
        Route::post('/profile/updateTaxationInfo/{id}', [AdminProfileController::class,'updateTaxationInfo'])->name('adminprofile.updateTaxationInfo');
        //Route::post('/profile/updateOtherInfo/{id}', 'admin\AdminProfileController@updateOtherInfo')->name('adminprofile.updateOtherInfo');
       Route::post('/profile/updateOtherInfo/{id}', [AdminProfileController::class,'updateOtherInfo'])->name('adminprofile.updateOtherInfo');

        //Route::post('/profile/{id}', 'admin\AdminProfileController@update');  
        Route::post('/profile/{id}', [AdminProfileController::class,'update']); 
   

        //Route::post('/profile?tab={id}', 'admin\AdminProfileController@profile')->name('profile');
        Route::post('/profile?tab={id}', [AdminProfileController::class,'profile'])->name('profile');

        //Route::get('/workstatus', 'admin\AdminWorkstatusController@index')->name('workstatus');
        Route::get('/workstatus', [AdminWorkstatusController::class,'index'])->name('workstatus');
        //Route::get('/deleteCertificate', 'admin\AdminProfileController@deleteCertificate')->name('deleteProfileCerti');
        Route::get('/deleteCertificate', [AdminProfileController::class,'deleteCertificate'])->name('deleteProfileCerti');

        //Route::post('/wordstatus/save-renewal-record', 'admin\AdminWorkstatusController@saveRenewalRecord')->name('saveRenewalRecord');
        Route::post('/wordstatus/save-renewal-record', [AdminWorkstatusController::class,'saveRenewalRecord'])->name('saveRenewalRecord');

        /* Route::get('/wordstatus/delete-renewal-record/{id}', 'admin\AdminWorkstatusController@deleteRenewalRecord')->name('deleteRenewalRecord'); */
        //Route::get('deleteRenewalRecord/{id}', 'admin\AdminWorkstatusController@deleteRenewalRecord')->name('deleteRenewalRecord');
        Route::get('deleteRenewalRecord/{id}', [AdminWorkstatusController::class,'deleteRenewalRecord'])->name('deleteRenewalRecord');

        //Route::get('/workstatus/delete-workstatus-note', 'admin\AdminWorkstatusController@deleteWorkstatusNote')->name('deleteWorkstatusNote');
        Route::get('/workstatus/delete-workstatus-note', [AdminWorkstatusController::class,'deleteWorkstatusNote'])->name('deleteWorkstatusNote');

        /* Admin Setup Section */

        //Route::resource('/position','admin\PositionController'); 
        Route::resource('/position',PositionController::class); 

        //Route::resource('/branch','admin\BranchController');
        Route::resource('/branch',BranchController::class);

        //Route::post('/addbrachtype', 'admin\BranchController@branchtype')->name('branchtype');
        Route::post('/addbrachtype', [BranchController::class,'branchtype'])->name('branchtype');

        //Route::get('/removebrachtype','admin\BranchController@removebrachtype')->name('removebrachtype');
        Route::get('/removebrachtype',[BranchController::class,'removebrachtype'])->name('removebrachtype');

        //Route::post('updatebranch',  'admin\BranchController@updatebranch')->name('updatebranch');
       Route::post('updatebranch',  [BranchController::class,'updatebranch'])->name('updatebranch');

        //Route::resource('/appointment_worktype','admin\AppointmentWorkTypeController');
        Route::resource('/appointment_worktype',AppointmentWorkTypeController::class);
        Route::resource('/otherpage','admin\OtherpageController'); 

        //Route::get('/applyemployee','admin\AdminEmployeeController@applyindex');
         Route::get('/applyemployee',[AdminEmployeeController::class,'applyindex']);
       // Route::post('employee/addtax_witholding/{id}', 'admin\AdminEmployeeController@addtax_witholding')->name('employee.addtax_witholding');
       Route::post('employee/addtax_witholding/{id}', [AdminEmployeeController::class,'addtax_witholding'])->name('employee.addtax_witholding');
        Route::post('employee/addcoversationsheet','HomeController@addcoversationsheet')->name('employe.addcoversationsheet');
        
        Route::get('/employee/ajax_fetch_notification_data1', 'HomeController@ajaxFetchNotification');      

        //Route::post('employee/updatecoversationsheet','admin\AdminEmployeeController@updatecoversationsheet')->name('employee.updatecoversationsheet');
        Route::post('employee/updatecoversationsheet',[AdminEmployeeController::class,'updatecoversationsheet'])->name('employee.updatecoversationsheet');



        //Route::get('employee/empwhlock/{id}', ['as' => 'empwh.empwhlock', 'uses' => 'admin\AdminEmployeeController@empwhlock']);
       Route::get('employee/empwhlock/{id}', [AdminEmployeeController::class,'empwhlock'])->name('empwh.empwhlock');

       // Route::get('employee/empwhunlock/{id}', ['as' => 'empwh.empwhunlock', 'uses' => 'admin\AdminEmployeeController@empwhunlock']);
   Route::get('employee/empwhunlock/{id}', [AdminEmployeeController::class,'empwhunlock'])->name('empwh.empwhunlock');
       // Route::post('/employee/{id}','admin\AdminEmployeeController@update')->name('update');
         Route::post('/employee/{id}',[AdminEmployeeController::class,'update'])->name('update');
        //Route::post('/employee/updateemail/{id}','admin\AdminEmployeeController@updateemail')->name('employee.updateemail');
        Route::post('/employee/updateemail/{id}',[AdminEmployeeController::class,'updateemail'])->name('employee.updateemail');
        

        //Route::get('/employee/review-delete','admin\AdminEmployeeController@deleteEmployeeReview')->name('deleteEmployeeReview');
        Route::get('/employee/review-delete',[AdminEmployeeController::class,'deleteEmployeeReview'])->name('deleteEmployeeReview');
    
        //Route::resource('/advertise','admin\AdvertiseController'); 
        Route::resource('/advertise',AdvertiseController::class); 

        // Route::post('/advertiseupdate/{id}','admin\AdvertiseController@update')->name('advertise.update'); 
         Route::post('/advertiseupdate/{id}',[AdvertiseController::class,'update'])->name('advertise.update');
        /* Control Admin */

        Route::resource('/control','admin\ControlController');



        /* Login Froms Admin */

        //Route::resource('/setup','admin\AdminLoginDesignController');
       Route::resource('/setup',AdminLoginDesignController::class);
        //Route::resource('/admin','admin\AdminLoginScreenController');
        Route::resource('/admin',AdminLoginScreenController::class);
        Route::resource('/setupemployee','admin\EmployeeLoginScreenController');

       Route::resource('/broker','admin\BrokerLoginScreenController');
       Route::resource('/agencyagent','admin\AgencyagentLoginScreenController');
       Route::post('/adminupdateagencyagent/{id}','admin\AgencyagentLoginScreenController@update')->name('agencyagent.updateagencyagent');

        Route::resource('/setupcustomers','admin\CustomerLoginScreenController');

       Route::post('/adminupdatebraker/{id}','admin\BrokerLoginScreenController@update')->name('admin.updatebraker');

       Route::post('/adminupdatecustomer/{id}','admin\CustomerLoginScreenController@update')->name('admin.updatecustomer');



        /*Bank Controller*/
        Route::resource('/bank', 'admin\BankController');
        //bank conversation sheet
        Route::post('/addcoversationsheetemp','admin\BankController@addcoversationsheet')->name('addcoversationsheetemp');

        Route::post('/add-bank-boftype', 'admin\BankController@addbanktype')->name('bank.add');
        Route::post('/delete-bank-boftype', 'admin\BankController@deletebusinesstype')->name('bank.delete');
        /* Route::post('/get-bank-boftype', 'admin\BankController@getbusinesstype')->name('bank.get'); */
        Route::post('/update-bank-btype',  'admin\BankController@updatebusinesstype')->name('bank-update');
        Route::post('bankingsetup/addorupdatecontact', 'admin\BankController@addorupdatecontact')->name('bankingsetup.addorupdatecontact');
        Route::delete('/bankingsetupdelete/{id}', 'admin\BankController@bankingsetupdelete')->name('bankingsetup.bankingsetupdelete');
        Route::delete('/vendorsetupdelete/{id}', 'admin\VendorController@vendorsetupdelete')->name('vendorsetup.delete');
        Route::delete('/othersetup/{id}', 'admin\BankController@othersetup')->name('othersetup.delete');
        Route::post('bank/updatenote', 'admin\BankController@updatenotes')->name('bank.updatenote');
        Route::get('bankingsetup/getcontactdata', ['as' => 'bankingsetup.getcontactdata', 'uses' => 'admin\BankController@getcontactdata']);
       

        Route::resource('/vendor','admin\VendorController');

        //vendor conversation

        /* Route::post('/addcoversationsheetvendor','admin\VendorController@addcoversationsheet')->name('addcoversationsheetvendor'); */
        //Route::resource('/residentialLendor','admin\ResidentialLendorController');
        Route::resource('/residentialLendor',ResidentialLendorController::class);
        Route::resource('/employer','admin\EmployerController');
        Route::resource('/language','admin\languagecontroller');

        //businesstype addBusinessType
        Route::post('/add-business-type', 'BusinessTypeContoller@addBusinessType')->name('businesstype.add'); 
        /* Route::post('/delete-business-type', 'BusinessTypeContoller@deleteBusinessType')->name('businesstype.delete'); */

         //Otherbusiness 
         Route::post('/add-business-othertype', 'BusinessTypeContoller@addBusinessTypeother')->name('businesstypeother.add'); 
         Route::post('/update-business-othertype',  'BusinessTypeContoller@otherupdate')->name('update-business-othertype');
         Route::post('/delete-business-othertype', 'BusinessTypeContoller@deleteBusinessType')->name('businessothertype.delete');

        Route::post('/get-business-options', 'BusinessTypeContoller@getBusinessOptions')->name('businesstype.get');
        Route::post('/update-business-type',  'BusinessTypeContoller@update')->name('update-business-type');
       
       //vendor
        Route::post('/add-vendor-boftype', 'admin\VendorController@addvendortype')->name('vendor.add');
        Route::post('/delete-vendor-boftype', 'admin\VendorController@deletevendortype')->name('vendor.delete');
        Route::post('/get-vendor-boftype', 'admin\VendorController@getvendortype')->name('vendor.get');
        Route::post('/update-vendor-btype',  'admin\VendorController@updatevendortype')->name('vendor-update');

       //vendors
        Route::post('/add-vendor-softype', 'admin\VendorController@addvendorstype')->name('vendors.add');
        Route::post('/delete-vendor-softype', 'admin\VendorController@deletevendorstype')->name('vendors.delete');
        Route::post('/get-vendor-softype', 'admin\VendorController@getvendorstype')->name('vendors.get');
        Route::post('/update-vendor-stype',  'admin\VendorController@updatevendorstype')->name('vendors-update'); 

        Route::post('vendor/addorupdatecontact', 'CommonController@addorupdate_vendor_contactinfo')->name('vendor.addorupdate_vendor_contactinfo');
        //Route::post('/vendor/updateproduct', 'admin\ResidentialLendorController@updateproduct')->name('update.product');
        Route::post('/vendor/updateproduct', [ResidentialLendorController::class,'updateproduct'])->name('update.product');

         Route::post('updatecoversation', 'CommonController@updatecoversation')->name('common.updatecoversation');
         Route::post('updatenote', 'CommonController@updatenotes')->name('common.updatenote');
         Route::get('utilities/removeutilities', ['as' => 'removeutilities.removeutilitiess', 'uses' => 'admin\VendorController@removeutilitiess']);
         Route::get('insurance_company/removeinsurance', ['as' => 'removeinsurance.removeinsurances', 'uses' => 'admin\VendorController@removeinsurances']);
         Route::get('utilities/removebusiness', ['as' => 'removebusiness.removebusinesss', 'uses' => 'admin\VendorController@removebusinesss']);
         Route::post('Ganesh-Admin/utilities',['as'=>'utilities.utilitiess','uses'=>'admin\VendorController@utilitiess']); 
         Route::post('Ganesh-Admin/insurances',['as'=>'insurance.insurances','uses'=>'admin\VendorController@insurances']);
         Route::post('Ganesh-Admin/product',['as'=>'product.productss','uses'=>'admin\VendorController@productss']);
         Route::get('products/removeproduct', ['as' => 'removeproduct.removeproducts', 'uses' => 'VendorController@removeproducts']);
         Route::get('position/removeposition', ['as' => 'removeposition.removepositions', 'uses' => 'admin\VendorController@removepositions']);
         Route::get('teams/removeteam', ['as' => 'removeteam.removeteams', 'uses' => 'admin\VendorController@removeteams']);
         
         

         Route::post('/is_federalId_available',  'admin\EmployerController@isFederalIDAvailable')->name('check-by-federalId');
         Route::post('/add-industry-oftype', 'admin\EmployerController@addindustrytype')->name('industry.add');
         Route::post('/delete-industry-oftype', 'admin\EmployerController@deleteindustrytype')->name('industry.delete');
        Route::post('/get-industry-oftype', 'admin\EmployerController@getindustrytype')->name('industry.get');
        Route::post('/update-industry-type',  'admin\EmployerController@updateindustrytype')->name('industry-update');

        //employee
        Route::post('/add-employee-softype', 'admin\EmployerController@addemployeetype')->name('employee.add');
        Route::post('/delete-employee-softype', 'admin\EmployerController@deleteemployeetype')->name('employee.delete');
        Route::post('/get-employee-softype', 'admin\EmployerController@getemployeetype')->name('employee.get');
        Route::post('/update-employee-stype',  'admin\EmployerController@updateemployeetype')->name('employee-update');

        //Route::post('/lender',['as'=>'lender.addlendertype','uses'=>'admin\ResidentialLendorController@addlendertype']);
        Route::post('/lender',[ResidentialLendorController::class,'addlendertype'])->name('lender.addlendertype');
        //Route::get('lender/removeaddlendertype', ['as' => 'lender.removeaddlendertype', 'uses' => 'admin\ResidentialLendorController@removeaddlendertype']);
         Route::get('lender/removeaddlendertype', [ResidentialLendorController::class,'removeaddlendertype'])->name('lender.removeaddlendertype');
        //Route::post('/lenderproduct',['as'=>'lender.addlenderproduct','uses'=>'admin\ResidentialLendorController@addlenderproduct']);
       Route::post('/lenderproduct',[ResidentialLendorController::class,'addlenderproduct'])->name('lender.addlenderproduct');
       // Route::get('lender/removeaddlenderproduct', ['as' => 'lender.removeaddlenderproduct', 'uses' => 'admin\ResidentialLendorController@removeaddlenderproduct']);
        Route::get('lender/removeaddlenderproduct', [ResidentialLendorController::class,'removeaddlenderproduct'])->name('lender.removeaddlenderproduct');

        //businesstype
        Route::post('/add-business-oftype', 'admin\ResidentialcustomerController@addbusinesstype')->name('business.add');
        Route::post('/delete-business-oftype', 'admin\ResidentialcustomerController@deletebusinesstype')->name('business.delete');
        Route::post('/get-business-oftype', 'admin\ResidentialcustomerController@getbusinesstype')->name('business.get');
        Route::post('/update-businessof-type',  'admin\ResidentialcustomerController@updatebusinesstype')->name('business-update');
        //Route::post('residentialLendor/addupdatenotes', 'admin\ResidentialLendorController@add_update_adminnotes')->name('other.add_update_adminnotes');
       Route::post('residentialLendor/addupdatenotes', [ResidentialLendorController::class,'add_update_adminnotes'])->name('other.add_update_adminnotes');
        //Route::get('residentialLendor/getadmin_note', 'admin\ResidentialLendorController@getadmin_note')->name('other.getadmin_note');
        Route::get('residentialLendor/getadmin_note', [ResidentialLendorController::class,'getadmin_note'])->name('other.getadmin_note');
        //Route::get('/residentialLendor/admin_note_delete/{id}/{cid}', ['as' => 'other.admin_note_delete', 'uses' => 'admin\ResidentialLendorController@admin_note_delete']);
       Route::get('/residentialLendor/admin_note_delete/{id}/{cid}', [ResidentialLendorController::class,'admin_note_delete'])->name('other.admin_note_delete');
        Route::post('residentialLendor/addorupdatecontact', 'CommonController@addorupdate_lender_contactinfo')->name('residentialLendor.addorupdate_lender_contactinfo');

        Route::post('employer/addorupdatecontacts', 'admin\CommonController@addorupdate_employee_contactinfos')->name('empaddorupdatecontacts');
        Route::get('employer/empgetcontactdata', ['as' => 'employer.empgetcontactdata', 'uses' => 'admin\CommonController@getcontactdata']);
        Route::get('residentialcustomer/getadmin_note', 'admin\ResidentialcustomerController@getadmin_note')->name('res.getadmin_note');
        Route::get('/residentialcustomer/admin_note_delete/{id}/{cid}', ['as' => 'res.admin_note_delete', 'uses' => 'admin\ResidentialcustomerController@admin_note_delete']);

    
        /*Terms & conditions Controller*/

       // Route::post('/termsagreement/addpanelnames',['as'=>'addpanelnames','uses'=>'admin\TermsAgreementController@addpanelname']);
         Route::post('/termsagreement/addpanelnames',[TermsAgreementController::class,'addpanelname'])->name('addpanelnames');
       //Route::post('updatelist',  'admin\TermsAgreementController@updatelist')->name('updatelist');
       Route::post('updatelist',  [TermsAgreementController::class,'updatelist'])->name('updatelist');
      // Route::get('termsagreement/deletepanelname','admin\TermsAgreementController@deletepanelname')->name('deletepanelname');
       Route::get('termsagreement/deletepanelname',[TermsAgreementController::class,'deletepanelname'])->name('deletepanelname');
       // Route::resource('/termsagreement', 'admin\TermsAgreementController');
        Route::resource('/termsagreement',TermsAgreementController::class);

       // Route::resource('/employee','admin\AdminEmployeeController');
        Route::resource('/employee',AdminEmployeeController::class);

        //Route::resource('/hiring','admin\HiringController');
        Route::resource('/hiring',HiringController::class);

        /* Agent Admin */

        //Route::get('/agent/create', 'admin\AdminAgentController@create');

        //Route::resource('/agent', 'admin\AdminAgentController');
        Route::resource('/agent', AdminAgentController::class);
        //Route::post('/agent/duestatus', 'admin\AdminAgentController@duestatus')->name('agent.dueupdate');
        Route::post('/agent/duestatus', [AdminAgentController::class,'duestatus'])->name('agent.dueupdate');

        //Route::post('/editAgentContactInfo','admin\AdminAgentController@editAgentContactInfo')->name('editAgentContactInfo');
        Route::post('/editAgentContactInfo',[AdminAgentController::class,'editAgentContactInfo'])->name('editAgentContactInfo');

        //Route::post('/deleteAgentContactInfo/{id}','admin\AdminAgentController@deleteAgentContactInfo')->name('deleteAgentContactInfo');
       Route::post('/deleteAgentContactInfo/{id}',[AdminAgentController::class,'deleteAgentContactInfo'])->name('deleteAgentContactInfo');
       // Route::post('/agentadddelete/{id}','admin\AdminAgentController@agentadddelete')->name('agentadd.destroy');
        Route::post('/agentadddelete/{id}',[AdminAgentController::class,'agentadddelete'])->name('agentadd.destroy');

        //Route::post('/addagentContactInfo','admin\AdminAgentController@o')->name('agent.addagentContactInfo');
        Route::post('/addagentContactInfo',[AdminAgentController::class,'o'])->name('agent.addagentContactInfo');

        //Route::post('/updateagentContactInfo','admin\AdminAgentController@updateagentContactInfo')->name('agent.updateagentContactInfo');
        Route::post('/updateagentContactInfo',[AdminAgentController::class,'updateagentContactInfo'])->name('agent.updateagentContactInfo');

        //Route::post('/agent/{id}','admin\AdminAgentController@update')->name('update');
        Route::post('/agent/{id}',[AdminAgentController::class,'update'])->name('update');

        // Route::post('/uploadlicense/{id}','admin\AdminAgentController@uploadlicense')->name('uploadlicense');
         Route::post('/uploadlicense/{id}',[AdminAgentController::class,'uploadlicense'])->name('uploadlicense');

        //Route::post('/agent/updateemail/{id}','admin\AdminAgentController@updateemail')->name('agent.updateemail');
        Route::post('/agent/updateemail/{id}',[AdminAgentController::class,'updateemail'])->name('agent.updateemail');

        //Route::resource('/contact', 'admin\AdmincontactinquiryController');
        Route::resource('/contact', AdmincontactinquiryController::class);

        Route::resource('complaints','admin\ComplaintsController');

        Route::get('contacts/store2','admin\ContactShowController@store2'); 

        Route::get('complaints/store2','admin\ComplaintsController@store2');  

        //Route::post('/inquirydestroy/{id}', 'admin\AdmincontactinquiryController@inquirydestroy')->name('inquiry.destroy');
       Route::post('/inquirydestroy/{id}', [AdmincontactinquiryController::class,'inquirydestroy'])->name('inquiry.destroy');

        //Route::resource('/leave','admin\LeaveappController');
        Route::resource('/leave',LeaveappController::class);
       // Route::resource('/insurance', 'admin\AdminInsuranceController');
         Route::resource('/insurance', AdminInsuranceController::class);
        //Route::post('/insurance/{id}','admin\AdminInsuranceController@update')->name('update');
        Route::post('/insurance/{id}',[AdminInsuranceController::class,'update'])->name('update');

        //Route::get('/insurance/product_list', ['as' => 'insurance.product_list', 'uses' => 'admin\AdminInsuranceController@product_list']);
        Route::get('/insurance/product_list', [AdminInsuranceController::class,'product_list'])->name('insurance.product_list');

        /* Insurance Quote Add From Admin */

        Route::resource('/insurancequote','admin\AdminInsuranceQuoteList');

        //Route::resource('/customer', 'admin\AdminCustomerController');
         Route::resource('/customer', AdminCustomerController::class);

        //Route::post('/customer/duestatus', 'admin\AdminCustomerController@duestatus')->name('customers.dueupdate');
        Route::post('/customer/duestatus', [AdminCustomerController::class,'duestatus'])->name('customers.dueupdate');

        //Route::resource('/customerinquiry', 'admin\AdminCustomerInquiryController');
        Route::resource('/customerinquiry', AdminCustomerInquiryController::class);
        Route::resource('/customernewmember', 'admin\AdminCustomernewmemberController');

        //Route::resource('/member_registration', 'admin\AdminCustomerRegistrationController');
          Route::resource('/member_registration', AdminCustomerRegistrationController::class);
        //Route::resource('/agentinquiry', 'admin\AdminAgentInquiryController');
        Route::resource('/agentinquiry', AdminAgentInquiryController::class);
       // Route::resource('/agent_agency_registration', 'admin\AdminAgentAgencyController');
     Route::resource('/agent_agency_registration', AdminAgentAgencyController::class);
        //Route::post('/customer/{id}','admin\AdminCustomerController@update')->name('update');
        Route::post('/customer/{id}',[AdminCustomerController::class,'update'])->name('update');

        //Route::get('/customer', 'admin\AdminCustomerController@index');

         /* Agent Lead prospect */
         //Route::get('agentleadprospact', 'admin\AdminagentLeadprospactController@index');
         Route::get('agentleadprospact', [AdminagentLeadprospactController::class,'index']);
         //Route::get('/add-agentLeadprospact','admin\AdminagentLeadprospactController@create')->name('addagentLeadprospact');
        Route::get('/add-agentLeadprospact',[AdminagentLeadprospactController::class,'create'])->name('addagentLeadprospact');
         //Route::post('/storeagentLeadprospact','admin\AdminagentLeadprospactController@store')->name('storeagentLeadprospact');
        Route::post('/storeagentLeadprospact',[AdminagentLeadprospactController::class,'store'])->name('storeagentLeadprospact');
         //Route::get('/agentLeadprospactedit/{id}','admin\AdminagentLeadprospactController@edit')->name('agentLeadprospactedit');
        Route::get('/agentLeadprospactedit/{id}',[AdminagentLeadprospactController::class,'edit'])->name('agentLeadprospactedit');

         //Route::post('/agentupdate/{id}','admin\AdminagentLeadprospactController@update')->name('agentupdate');
         Route::post('/agentupdate/{id}',[AdminagentLeadprospactController::class,'update'])->name('agentupdate');
         //Route::get('/agentLeadprospactdestroy/{id}', 'admin\AdminagentLeadprospactController@agentLeadprospactdestroy')->name('agentLeadprospactdestroy');
        Route::get('/agentLeadprospactdestroy/{id}', [AdminagentLeadprospactController::class,'agentLeadprospactdestroy'])->name('agentLeadprospactdestroy');

         //Route::post('/productagentupdate/{id}','admin\AdminagentLeadprospactController@productagentupdate')->name('productagentupdate');
         Route::post('/productagentupdate/{id}',[AdminagentLeadprospactController::class,'productagentupdate'])->name('productagentupdate');
         /* Lead prospect */
        //Route::get('leadprospact', 'admin\AdminLeadprospactController@index');
        Route::get('leadprospact', [AdminLeadprospactController::class,'index']);

        //Route::get('/add-Leadprospact','admin\AdminLeadprospactController@create')->name('addLeadprospact');
       Route::get('/add-Leadprospact',[AdminLeadprospactController::class,'create'])->name('addLeadprospact');
       // Route::post('/storeLeadprospact','admin\AdminLeadprospactController@store')->name('storeLeadprospact');
       Route::post('/storeLeadprospact',[AdminLeadprospactController::class,'store'])->name('storeLeadprospact'); 
       //Route::get('/Leadprospactedit/{id}','admin\AdminLeadprospactController@edit')->name('Leadprospactedit');
       Route::get('/Leadprospactedit/{id}',[AdminLeadprospactController::class,'edit'])->name('Leadprospactedit');
      // Route::post('/update/{id}','admin\AdminLeadprospactController@update')->name('update');
        Route::post('/update/{id}',[AdminLeadprospactController::class,'update'])->name('update');
      //Route::post('/productupdate/{id}','admin\AdminLeadprospactController@productupdate')->name('productupdate');
      Route::post('/productupdate/{id}',[AdminLeadprospactController::class,'productupdate'])->name('productupdate');
      //Route::get('/Leadprospact/{id}', 'admin\AdminLeadprospactController@Leadprospactdestroy')->name('Leadprospactdestroy');
    Route::get('/Leadprospact/{id}', [AdminLeadprospactController::class,'Leadprospactdestroy'])->name('Leadprospactdestroy');
        /* howtodo for Admin */

        

        //Route::resource('/complaint', 'admin\AdminComplaintController');  
        Route::resource('/complaint', AdminComplaintController::class); 

        //Route::get('/tempcomplaint', 'admin\AdminComplaintController@tempcomplaint')->name('tempcomplaint');
        Route::get('/tempcomplaint', [AdminComplaintController::class,'tempcomplaint'])->name('tempcomplaint');
        //Route::delete('/tempcomplaintdelete/{complaintsId}', 'admin\AdminComplaintController@tempcomplaintdelete')->name('tempcomplaintdelete');
        Route::delete('/tempcomplaintdelete/{complaintsId}', [AdminComplaintController::class,'tempcomplaintdelete'])->name('tempcomplaintdelete');

        //Route::get('/tempcontact', 'admin\AdminComplaintController@tempcontact')->name('tempcontact');
        Route::get('/tempcontact', [AdminComplaintController::class,'tempcontact'])->name('tempcontact');
        //Route::delete('/tempcontactdelete/{contactsId}', 'admin\AdminComplaintController@tempcontactdelete')->name('tempcontactdelete');
        Route::delete('/tempcontactdelete/{contactsId}', [AdminComplaintController::class,'tempcontactdelete'])->name('tempcontactdelete');

        //Route::post('/move-data',  'admin\AdminComplaintController@movedatacontact')->name('contact-movedata');
        Route::post('/move-data', [AdminComplaintController::class,'movedatacontact'])->name('contact-movedata');

        //Route::post('/movecomp-data',  'admin\AdminComplaintController@movedatacomplaint')->name('contact-movedatacomplaint');
         Route::post('/movecomp-data',  [AdminComplaintController::class,'movedatacomplaint'])->name('contact-movedatacomplaint');

        //Route::resource('/candidateapplication', 'admin\AdminCandidateApplicationController');
        Route::resource('/candidateapplication', AdminCandidateApplicationController::class);
        Route::resource('/howtodo', 'admin\AdminHowtodoController');

        Route::post('/howtodo_add_form','admin\AdminHowtodoController@howtodo_add_form')->name('howtodo_add_form');

        Route::get('/howtodo1/howtododelete/{id}', ['as' => 'howtodo1.howtododelete', 'uses' => 'admin\AdminHowtodoController@howtodo11delete']);
        
         Route::resource('/faq', 'admin\AdminfaqController');

         //Route::resource('/Timelogout', 'admin\TimelogoutController');
         Route::resource('/Timelogout', TimelogoutController::class);

         //Route::resource('/Bendemailsetup', 'admin\BendemailsetupController');
         Route::resource('/Bendemailsetup', BendemailsetupController::class);

         
        /* Task for Admin*/

        //Route::resource('/task','admin\AdminTaskController');

        //Route::resource('/admintask','admin\AdmintasksController');
        Route::resource('/admintask',AdmintasksController::class);
        //Route::resource('/schedulesetup','admin\SchedulesetupController');
        Route::resource('/schedulesetup',SchedulesetupController::class);
        //Route::resource('/generalsetting','admin\GeneralsettingController');
        Route::resource('/generalsetting',GeneralsettingController::class);
        //Route::post('/generalsettingsecound/{id}','admin\GeneralsettingController@generalsettingsecound')->name('generalsettingsecound');
       Route::post('/generalsettingsecound/{id}',[GeneralsettingController::class,'generalsettingsecound'])->name('generalsettingsecound');

        //Route::post('Ganesh-Admin/updatealignment', 'admin\GeneralsettingController@updatealignment')->name('updatealignment');
       Route::post('Ganesh-Admin/updatealignment', [GeneralsettingController::class,'updatealignment'])->name('updatealignment');
       // Route::post('Ganesh-Admin/updatealignmentusaamount', 'admin\GeneralsettingController@updatealignmentusaamount')->name('updatealignmentusaamount');
       Route::post('Ganesh-Admin/updatealignmentusaamount',[GeneralsettingController::class,'updatealignmentusaamount'])->name('updatealignmentusaamount');
       //Route::post('Ganesh-Admin/updatealignmentusazipcode', 'admin\GeneralsettingController@updatealignmentusazipcode')->name('updatealignmentusazipcode');
       Route::post('Ganesh-Admin/updatealignmentusazipcode',[GeneralsettingController::class,'updatealignmentusazipcode'])->name('updatealignmentusazipcode'); 
       //Route::post('Ganesh-Admin/updatealignmentusaTelephone', 'admin\GeneralsettingController@updatealignmentusaTelephone')->name('updatealignmentusaTelephone');
      Route::post('Ganesh-Admin/updatealignmentusaTelephone', [GeneralsettingController::class,'updatealignmentusaTelephone'])->name('updatealignmentusaTelephone');
        //ind
        //Route::post('Ganesh-Admin/updatealignmentind', 'admin\GeneralsettingController@updatealignmentind')->name('updatealignmentind');
       Route::post('Ganesh-Admin/updatealignmentind', [GeneralsettingController::class,'updatealignmentind'])->name('updatealignmentind');
        //Route::post('Ganesh-Admin/updatealignmentindamount', 'admin\GeneralsettingController@updatealignmentindamount')->name('updatealignmentindamount');
        Route::post('Ganesh-Admin/updatealignmentindamount', [GeneralsettingController::class,'updatealignmentindamount'])->name('updatealignmentindamount');
        //Route::post('Ganesh-Admin/updatealignmentindzipcode', 'admin\GeneralsettingController@updatealignmentindzipcode')->name('updatealignmentindzipcode');
       Route::post('Ganesh-Admin/updatealignmentindzipcode', [GeneralsettingController::class,'updatealignmentindzipcode'])->name('updatealignmentindzipcode');
        //Route::post('Ganesh-Admin/updatealignmentindTelephone', 'admin\GeneralsettingController@updatealignmentindTelephone')->name('updatealignmentindTelephone');
       Route::post('Ganesh-Admin/updatealignmentindTelephone', [GeneralsettingController::class,'updatealignmentindTelephone'])->name('updatealignmentindTelephone');

        //Route::delete('/delete-quote-address/{id}', 'QuoteAddressController@destroy');
        Route::get('/deletequoteaddress/{id}', 'AdminProductBond@destroy');
        //Route::post('/typeofbonds',['as'=>'typeofbonds.bonds','uses'=>'admin\AdminProductBond@typeofbonds']);
        Route::post('/typeofbonds',[AdminProductBond::class,'typeofbonds'])->name('typeofbonds.bonds');

        //Route::post('/typeofbondsname',['as'=>'typeofbondsname.bondsname','uses'=>'admin\AdminProductBond@typeofbondsname']);
       Route::post('/typeofbondsname',[AdminProductBond::class,'typeofbondsname'])->name('typeofbondsname.bondsname');

        //Route::post('/quotebondaddress',['as'=>'typeofbondsname.bondsname_address','uses'=>'admin\AdminProductBond@typeofbondsname_address']);
        Route::post('/quotebondaddress',[AdminProductBond::class,'typeofbondsname_address'])->name('typeofbondsname.bondsname_address');

        //Route::post('/typeofbondsname_address','admin\AdminProductBond@typeofbondsname_address')->name('typeofbondsname_address');
       // Route::post('/relatedname','admin\AdminProductBond@relatedname')->name('relatedname');
        Route::post('/relatedname',[AdminProductBond::class,'relatedname'])->name('relatedname');

        //Route::post('/updateObligeeeditdetails','admin\AdminEmployeeController@updateObligeeeditdetails')->name('updateObligeeeditdetails');
       Route::post('/updateObligeeeditdetails',[AdminEmployeeController::class,'updateObligeeeditdetails'])->name('updateObligeeeditdetails'); 
        //Route::post('/typeofedit/{id}',['as'=>'typeofedit.bonds','uses'=>'admin\AdminProductBond@typeofedit']);
        Route::post('/typeofedit/{id}',[AdminProductBond::class,'typeofedit'])->name('typeofedit.bonds');

        // Route::get('/product/deletesubcategory/{id}','admin\AdminProductBond@deletesubcategory');
       // Route::get('/quote-address', 'admin\AdminProductBond@destroyaddrees')->name('quote-address.destroy');
        Route::get('/quote-address', [AdminProductBond::class,'destroyaddrees'])->name('quote-address.destroy');

       //Route::get('/quote/destroyaddrees', ['as' => 'quote.destroyaddrees', 'uses' => 'admin\AdminProductBond@destroyaddrees']);
       Route::get('/quote/destroyaddrees', [AdminProductBond::class,'destroyaddrees'])->name('quote.destroyaddrees');

        //Route::get('/product/deletesubcategory', ['as' => 'product.deletesubcategory', 'uses' => 'admin\AdminProductBond@deletesubcategory']);
      Route::get('/product/deletesubcategory', [AdminProductBond::class,'deletesubcategory'])->name('product.deletesubcategory');

        //Route::get('/product/statename', ['as' => 'product.statename', 'uses' => 'admin\AdminProductBond@statename']);
      Route::get('/product/statename', [AdminProductBond::class,'statename'])->name('product.statename');

       // Route::get('/product/stateNameEdit', ['as' => 'product.stateNameEdit', 'uses' => 'admin\AdminProductBond@stateNameEdit']);
        Route::get('/product/stateNameEdit', [AdminProductBond::class,'stateNameEdit'])->name('product.stateNameEdit');

        //Route::get('/product/deletecategory', ['as' => 'adminproduct.deletecategory', 'uses' => 'admin\AdminProductBond@deletecategory']);
       Route::get('/product/deletecategory', [AdminProductBond::class,'deletecategory'])->name('adminproduct.deletecategory');
        

        //Route::get('/product/deletecategoryhelth', ['as' => 'product.deleteAcategoryhelth', 'uses' => 'admin\AdminProductBond@deletecategoryhelth']);
        Route::get('/product/deletecategoryhelth', [AdminProductBond::class,'deletecategoryhelth'])->name('product.deleteAcategoryhelth');
        

        //Route::get('/product/deleteproduct', ['as' => 'product.deleteproduct', 'uses' => 'admin\AdminProductBond@deleteproduct']);
        Route::get('/product/deleteproduct', [AdminProductBond::class,'deleteproduct'])->name('product.deleteproduct');


        //Route::resource('/product', 'admin\AdminProductBond');
        Route::resource('/product', AdminProductBond::class);

        //Route::resource('/country', 'admin\AdminCountryController');
        Route::resource('/country', AdminCountryController::class);

        Route::resource('/state', 'admin\AdminStateController');

        Route::resource('/city', 'admin\AdminCityController');



        Route::resource('/taxstate','admin\TaxStateController');



        //Route::post('/addCity',['as'=>'country.addCity','uses'=>'admin\AdminCountryController@addCity']);
        Route::post('/addCity',[AdminCountryController::class,'addCity'])->name('country.addCity');

        //Route::post('/editCityInfo',['as'=>'country.editCityInfo','uses'=>'admin\AdminCountryController@editCityInfo']);
         Route::post('/editCityInfo',[AdminCountryController::class,'editCityInfo'])->name('country.editCityInfo');

       // Route::post('/updateCityInfo',['as'=>'country.updateCityInfo','uses'=>'admin\AdminCountryController@updateCityInfo']);
              Route::post('/updateCityInfo',[AdminCountryController::class,'updateCityInfo'])->name('country.updateCityInfo');

        //Route::post('/deleteCityInfo/{id}','admin\AdminCountryController@deleteCityInfo')->name('country.deleteCityInfo');
        Route::post('/deleteCityInfo/{id}',[AdminCountryController::class,'deleteCityInfo'])->name('country.deleteCityInfo');

        //Route::post('/period',['as'=>'period.periods','uses'=>'admin\AdminProductBond@period1']);
        Route::post('/period',[AdminProductBond::class,'period1'])->name('period.periods');

        //Route::post('/productnameValidation',['as'=>'adminproduct.productnameValidation','uses'=>'admin\AdminProductBond@productnameValidation']);
        Route::post('/productnameValidation',[AdminProductBond::class,'productnameValidation'])->name('adminproduct.productnameValidation');

       // Route::post('/product-edit',['as'=>'product.commercial-edit','uses'=>'admin\AdminProductBond@productCommercialEdit']);
        Route::post('/product-edit',[AdminProductBond::class,'productCommercialEdit'])->name('product.commercial-edit');

        //Route::post('/period1admin',['as'=>'period1.periodssadmin','uses'=>'admin\AdminProductBond@period3']);
         Route::post('/period1admin',[AdminProductBond::class,'period3'])->name('period1.periodssadmin');

        //Route::post('/periodadmin',['as'=>'period.periodssadmin','uses'=>'admin\AdminProductBond@period6']);
        Route::post('/periodadmin',[AdminProductBond::class,'period6'])->name('period.periodssadmin');

       // Route::post('/add_industry',['as'=>'add_industry.addtitle','uses'=>'admin\AdminProductBond@add_industry']);
         Route::post('/add_industry',[AdminProductBond::class,'add_industry'])->name('add_industry.addtitle');

        //Route::post('/add_industry_type',['as'=>'add_industry.addtitletype','uses'=>'admin\AdminProductBond@add_industry_type']);
         Route::post('/add_industry_type',[AdminProductBond::class,'add_industry_type'])->name('add_industry.addtitletype');

        //Route::post('/industrynameValidation',['as'=>'product.industrynameValidation','uses'=>'admin\AdminProductBond@industrynameValidation']);
       Route::post('/industrynameValidation',[AdminProductBond::class,'industrynameValidation'])->name('product.industrynameValidation');

        /* Who We Are From Admin */

       // Route::resource('/whoweare','admin\AdminWhoweareController');
        Route::resource('/whoweare',AdminWhoweareController::class);

        /* Admin Setup Forms */

        //Route::resource('/states','admin\StateController');
        Route::resource('/states',StateController::class);

        //Route::resource('/county','admin\CountyController');
        Route::resource('/county',CountyController::class);

        Route::resource('/taxations','admin\StateTaxationController');

        Route::post('/add-typeoftaxation-pay', 'admin\StateTaxationController@addtypeoftaxation')->name('typeoftaxation.add');
        Route::post('/delete-typeoftaxation-pay', 'admin\StateTaxationController@deletetypeoftaxation')->name('typeoftaxation.delete');
        Route::post('/get-typeoftaxation-pay', 'admin\StateTaxationController@gettypeoftaxation')->name('typeoftaxation.get');
        Route::post('/update-typeoftaxation-pay',  'admin\StateTaxationController@updatetypeoftaxation')->name('typeoftaxation-update');

       // Route::resource('/taxfederals','admin\TaxFederalController');
         Route::resource('/taxfederals',TaxFederalController::class);
       // Route::post('Ganesh-Admin/typeof',['as'=>'typeof.typeofentitys','uses'=>'admin\TaxFederalController@entityies']);
 Route::post('Ganesh-Admin/typeof',[TaxFederalController::class,'entityies'])->name('typeof.typeofentitys');
       /*  Route::get('taxfederal/removetypeofentity', ['as' => 'removetypeofentity.removetypeofentity134', 'uses' => 'admin\TaxFederalController@removetypeofentity1']); */

        Route::get('/removetypeofentity134', [TaxFederalController::class, 'removetypeofentity1'])->name('removetypeofentity.removetypeofentity134');


/* add_social_security_tax*/

//Route::post('taxfederal/add_social_security_tax/{id}', ['as' => 'add_social_security_tax', 'uses' => 'admin\TaxFederalController@add_social_security_tax']);
Route::post('taxfederal/add_social_security_tax/{id}', [TaxFederalController::class,'add_social_security_tax'])->name('add_social_security_tax');

//Route::get('/getsocial_security_tax','admin\TaxFederalController@getsocial_security_tax')->name('getsocial_security_tax');
Route::get('/getsocial_security_tax',[TaxFederalController::class,'getsocial_security_tax'])->name('getsocial_security_tax');

//Route::get('taxfederal/social_security_delete/{id}', ['as' => 'social_security_delete', 'uses' => 'admin\TaxFederalController@social_security_delete']);
Route::get('taxfederal/social_security_delete/{id}', [TaxFederalController::class,'social_security_delete'])->name('social_security_delete');

/*add_madicare_tax */



//Route::post('taxfederal/add_madicare_tax/{id}', ['as' => 'add_madicare_tax', 'uses' => 'admin\TaxFederalController@add_madicare_tax']);
Route::post('taxfederal/add_madicare_tax/{id}', [TaxFederalController::class,'add_madicare_tax'])->name('add_madicare_tax');

//Route::get('/getmadicare_tax','admin\TaxFederalController@getmadicare_tax')->name('getmadicare_tax');
Route::get('/getmadicare_tax',[TaxFederalController::class,'getmadicare_tax'])->name('getmadicare_tax');

//Route::get('taxfederal/madicare_tax_delete/{id}', ['as' => 'madicare_tax_delete', 'uses' => 'admin\TaxFederalController@madicare_tax_delete']);
Route::get('taxfederal/madicare_tax_delete/{id}', [TaxFederalController::class,'madicare_tax_delete'])->name('madicare_tax_delete');


/* End  Madicare Tax*/

//Route::get('taxfederal/managestatetax/{id}', ['as' => 'taxfederal.managestatetaxx', 'uses' => 'admin\TaxFederalController@managestatetax']);
Route::get('taxfederal/managestatetax/{id}', [TaxFederalController::class,'managestatetax'])->name('taxfederal.managestatetaxx');

//Route::get('taxfederal/editstatetax/{id}/{sid}', ['as' => 'taxfederal.editstatetaax', 'uses' => 'admin\TaxFederalController@editstatetax']);
Route::get('taxfederal/editstatetax/{id}/{sid}', [TaxFederalController::class,'editstatetax'])->name('taxfederal.editstatetaax');

//Route::get('taxfederal/create_stateauthority/{id}', ['as' => 'taxfederal.create_stateauthoritys', 'uses' => 'admin\TaxFederalController@create_stateauthority']);
Route::get('taxfederal/create_stateauthority/{id}', [TaxFederalController::class,'create_stateauthority'])->name('taxfederal.create_stateauthoritys');

//Route::post('taxfederal/state_authority_store', ['as' => 'taxfederal.state_authoritys_store', 'uses' => 'admin\TaxFederalController@state_authority_store']);
Route::post('taxfederal/state_authority_store', [TaxFederalController::class,'state_authority_store'])->name('taxfederal.state_authoritys_store');


//Route::post('taxfederal/updatestatetax/{id}', ['as' => 'taxfederal.updatestatetaax', 'uses' => 'admin\TaxFederalController@updatestatetax']);
Route::post('taxfederal/updatestatetax/{id}', [TaxFederalController::class,'updatestatetax'])->name('taxfederal.updatestatetaax');


//Route::get('taxfederal/taxfederaldelete/{id}/{businessid}', ['as' => 'taxfederal.taxfederaldelete', 'uses' => 'admin\TaxFederalController@taxfederaldelete']);
Route::get('taxfederal/taxfederaldelete/{id}/{businessid}', [TaxFederalController::class,'taxfederaldelete'])->name('taxfederal.taxfederaldelete');

//Route::get('taxfederal/taxfederaldeletepay/{id}', ['as' => 'taxfederal.taxfederaldeletepay', 'uses' => 'admin\TaxFederalController@taxfederaldeletepay']);
Route::get('taxfederal/taxfederaldeletepay/{id}', [TaxFederalController::class,'taxfederaldeletepay'])->name('taxfederal.taxfederaldeletepay');

//Route::get('taxfederal/delete_state_authority/{id}/{federalid}', ['as' => 'taxfederal.delete_states_authority', 'uses' => 'admin\TaxFederalController@delete_state_authority']);
Route::get('taxfederal/delete_state_authority/{id}/{federalid}', [TaxFederalController::class,'delete_state_authority'])->name('taxfederal.delete_states_authority');

        //Route::resource('/holidays','admin\HolidaysController');
        Route::resource('/holidays',HolidaysController::class);



        Route::resource('/task','admin\TaskController');

        

        //Route::resource('/message','admin\MessageController');
        Route::resource('/message',MessageController::class);

        // Route::get('/messageout', ['uses' => 'admin\MessageController@getmessageout']);
         Route::get('/messageout', [MessageController::class,'getmessageout'] );

        /* Admin Upload PDF Forms */

        Route::resource('/adminupload','admin\AdminUploadController');



        /* Admin Upload */

        //Route::resource('/upload','admin\AdminUploadListController');
        Route::resource('/upload',AdminUploadListController::class);


        /* Admin Rules/Resposibilty  */

        //Route::resource('/rules','admin\RulesController');  
          Route::resource('/rules',RulesController::class);  

    });



});Route::get('/Agentcode','brokeragent\AgentregistrationController@agent_getthecode');



    /* Agent Dashboard */

    Route::prefix('broker-agent')->group(function() {
        
        Route::resource('/agenthowtodos','brokeragent\HowtodosController');
        Route::get('/howtodoscreate', 'brokeragent\HowtodosController@create')->name('broker-agent.howtodoscreate');
        Route::resource('/agentfaq', 'brokeragent\AgentfaqController');
        Route::resource('/appointmentss', 'brokeragent\AppointmentController');
        Route::resource('agenttask', 'brokeragent\AgenttasksController');
        Route::resource('/howtodos', 'brokeragent\HowtodosController');
        Route::resource('/messagess','brokeragent\MessageController');
        Route::post('/howtodos', 'brokeragent\HowtodosController@store')->name('broker-agent.howtodostore');
        Route::get('/howtodoedit/{id}', 'brokeragent\HowtodosController@edit')->name('howtodoedit');
        Route::post('/howtodoupdate/{id}','brokeragent\HowtodosController@update')->name('howtodoupdate');
        Route::resource('agentprofile', 'brokeragent\AgentProfileController');
        Route::resource('/agentcomplaint', 'brokeragent\AgentComplaintController');
        Route::get('/brokergetAppointment','brokeragent\AppointmentController@brokergetAppointment');
        Route::get('/getagenthowtododocument','brokeragent\HowtodosController@getagenthowtododocument');
        Route::post('/relatednamesagent','brokeragent\AgentDashboardController@relatednamesagent')->name('relatednamesagent');
        Route::post('/notrelatednamesagent','brokeragent\AgentDashboardController@notrelatednamesagent')->name('notrelatednamesagent');
        Route::post('/get-subbServices', 'brokeragent\AppointmentController@getbSubType')->name('getbSubServices');
        Route::get('/getbworktypeemp','brokeragent\AppointmentController@getbworktypeemp');
        Route::get('/appointments/getAppointmentb', 'brokeragent\AppointmentController@getbAppointment');
        Route::resource('agentemployee', 'brokeragent\MemberEmployeeController');
        Route::resource('agentcompany', 'brokeragent\MemberInsuranceController');
        Route::resource('agentrefrence', 'brokeragent\AgentReferanceController');
        Route::resource('agentrnd', 'brokeragent\AgentRNDController');
        Route::get('/messageout', ['uses' => 'brokeragent\MessageController@getmessageout']);
        Route::resource('/agentadvertise','brokeragent\AgentAdvertiseController');
        Route::post('/agentadvertiseupdate/{id}','brokeragent\AgentAdvertiseController@update')->name('agentadvertise.update');  
        Route::post('/updatecoversationsheet_ico1','brokeragent\MemberInsuranceController@updatecoversationsheet_ico1')->name('updatecoversationsheet_ico1');
        Route::post('/deletecoversationsheet_ico1/{id}','brokeragent\MemberInsuranceController@deletecoversationsheet')->name('deletecoversationsheet_ico1');
        Route::post('/editcoversationsheet1','brokeragent\MemberInsuranceController@editcoversationsheet')->name('editcoversationsheets');
        Route::post('/addagentcoversationsheet','brokeragent\MemberInsuranceController@addcoversationsheet')->name('addagentcoversationsheet');
        Route::post('/updateagentcoversationsheet','brokeragent\MemberInsuranceController@updatecoversationsheet1')->name('updateagentcoversationsheet');
        Route::resource('/agentemailaccess','brokeragent\EmailAccessController');
        
        //insurance company question
        Route::post('/addInsQuestionInfo2','brokeragent\MemberInsuranceController@addInsQuestionInfo2')->name('agent.addInsQuestionInfo2');
        Route::post('/deleteInsQuestionInfo2/{id}','brokeragent\MemberInsuranceController@deleteInsQuestionInfo2')->name('deleteInsQuestionInfo2'); 
        Route::post('/editInsQuestionInfo1','brokeragent\MemberInsuranceController@editInsQuestionInfo2')->name('agent.editInsQuestionInfo1'); 
        Route::post('/updateInsQuestionInfo2','brokeragent\MemberInsuranceController@updateInsQuestionInfo2')->name('updateInsQuestionInfo2');
        
        //insurance company follow up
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

               //agent rating 
            Route::post('/addInsagreement2','brokeragent\AgentInsuranceController@addInsagreement2')->name('brokeragent.addInsagreement2');
            Route::post('/editInsagreement2','brokeragent\AgentInsuranceController@editInsagreement2')->name('editInsagreement2');
           Route::post('/updateInsagreement2','brokeragent\AgentInsuranceController@updateInsagreement2')->name('updateInsagreement2');
        Route::post('/deleteInsQuestionInfoagreement2/{id}','brokeragent\AgentInsuranceController@deleteInsQuestionInfoagreement2')->name('deleteInsQuestionInfoagreement2');

        Route::post('/addInsRatingInfo2','brokeragent\AgentInsuranceController@addInsRatingInfo2')->name('agent.addInsRatingInfo2');
           Route::post('/editInsRatingInfo2','brokeragent\AgentInsuranceController@editInsRatingInfo2')->name('editInsRatingInfo2');
            Route::post('/updateInsRatingInfo2','brokeragent\AgentInsuranceController@updateInsRatingInfo2')->name('updateInsRatingInfo2');
           Route::post('/deleteInsRatingInfo3/{id}','brokeragent\AgentInsuranceController@deleteInsRatingInfo3')->name('deleteInsRatingInfo3');
            
           //agent insurance note

           Route::post('/agentupdatenotesheet','brokeragent\AgentInsuranceController@agentupdatenotesheet')->name('agentagentupdatenotesheet');
           Route::post('/agentdeletenotesheetss/{id}','brokeragent\AgentInsuranceController@agentdeletenotesheets')->name('agentdeletenotesheetss');
           
        //agent profile other
        Route::post('/deletecoversationsheets/{id}','brokeragent\AgentProfileController@deletecoversationsheet')->name('deletecoversationsheets');
        Route::post('/updatecoversationsheet_ico','brokeragent\AgentInsuranceController@updatecoversationsheet')->name('agent.updatecoversationsheet_icos');
        //agent other
        Route::post('/addcoversationsheet_icos','brokeragent\MemberInsuranceController@addcoversationsheet')->name('agent.addcoversationsheet_icos');
        Route::post('/agentaddInsLicenseInfoagreem','brokeragent\MemberInsuranceController@addInsLicenseInfoagreem')->name('insurance.agentaddInsLicenseInfoagreem');
        Route::post('/agentaddInsagreement','brokeragent\MemberInsuranceController@addInsagreement')->name('insurance.agentaddInsagreement');
        Route::post('/addInsLicenseInfos','brokeragent\MemberInsuranceController@addInsLicenseInfo')->name('insurance.agentaddInsLicenseInfos');
        Route::post('/agentupdateInsagreement','brokeragent\MemberInsuranceController@updateInsagreement')->name('agentupdateInsagreement');
        Route::post('/agentdeleteInsQuestionInfoagreement/{id}','brokeragent\MemberInsuranceController@deleteInsQuestionInfoagreement')->name('agentdeleteInsQuestionInfoagreement');
        Route::post('/deleteInsLicenseInfo/{id}','brokeragent\MemberInsuranceController@deleteInsLicenseInfo')->name('agentdeleteInsLicenseInfo');

        Route::post('/deletecoversationsheetss/{id}','brokeragent\AdminCustomerController@deletecoversationsheet')->name('agent.deletecoversationsheetss');
        
        //Route::get('/deleteinsurance', ['as' => 'product.deleteinsurance', 'uses' => 'admin\AdminCustomerController@deleteinsurance']);
        Route::get('/deleteinsurance', [AdminCustomerController::class,'deleteinsurance'])->name('product.deleteinsurance');

        Route::get('/deleteempinsurance', ['as' => 'product.empdeleteinsurance', 'uses' => 'employee\AdminCustomerController@deleteinsurance']);

        Route::post('agentupdatearalatednamessheet/','brokeragent\AgentProfileController@agentupdatearalatednamessheet')->name('agentupdatearalatednamessheet');
        //Route::get('agentupdatearalatednamesnote/','brokeragent\AgentProfileController@agentupdatearalatednamesnote')->name('agentupdatearalatednamesnote');
        Route::resource('/agentpolicy', 'brokeragent\AgentPolicyController');
        Route::get('brokerupdatearalatednamessheet/','brokeragent\AgentDashboardController@brokerupdatearalatednamessheet')->name('brokerupdatearalatednamessheet');
        Route::post('brokerupdatearalatednamesnote/','brokeragent\AgentDashboardController@brokerupdatearalatednamesnote')->name('brokerupdatearalatednamesnote');
        Route::get('/removenote/removenotes2', ['as' => 'removenote.removenotes2', 'uses' => 'brokeragent\AgentDashboardController@removenote']);
        Route::get('/removerelated/removerelated3', ['as' => 'removerelated.removerelated3', 'uses' => 'brokeragent\AgentDashboardController@removerelated']);
        Route::post('/addagentnotesheet','brokeragent\MemberInsuranceController@addagentnotesheet')->name('addagentnotesheet');
        Route::post('/updateagentnotesheet','brokeragent\MemberInsuranceController@updateagentnotesheet')->name('updateagentnotesheet');

        Route::post('/updatedetails/{id}', ['as' => 'agent.updatedetails', 'uses' => 'brokeragent\AgentProfileController@updatedetails']);

        //Route::post('/updateagent/{id}', ['as' => 'agent.updateagent', 'uses' => 'brokeragent\AgentProfileController@update']);
        Route::post('/agent/update/{id}', 'brokeragent\AgentProfileController@update')->name('agent.updateagent');


            Route::get('/check_email11','admin\AdminFrontAgentController@checkemailAvailability11');

            Route::get('login', 'brokeragent\Auth\AgentLoginController@showLoginForm')->name('broker-agent.login');

            Route::get('inquiry', 'brokeragent\AgentregistrationController@showInquiryForm')->name('broker-agent.inquiry');

            Route::post('inquiry', 'brokeragent\AgentregistrationController@submitInquiryForm')->name('broker-agent.inquirysubmit');

            Route::post('login', 'brokeragent\Auth\LoginController@login'); 

            Route::post('logout', 'brokeragent\Auth\AgentLoginController@logout')->name('broker-agent.logout');
            Route::get('logout', 'brokeragent\Auth\AgentLoginController@logout')->name('broker-agents.logout');

            //broker appointment route

            Route::post('/get-subcServicesbroker', 'brokeragent\AppointmentController@getcSubTypebroker')->name('getcSubServicesbroker');
            Route::get('/getcworktypeempbroker','brokeragent\AppointmentController@getcworktypeempbroker');
            Route::get('/appointments/getAppointmentcbroker', 'brokeragent\AppointmentController@getcAppointmentbroker');
            Route::get('/clientcidbroker', 'brokeragent\AppointmentController@clientname12')->name('clientcidbroker');
            Route::get('/getcavailabletimebroker','brokeragent\AppointmentController@getcavailabletimebroker');
     
            // Password Reset Routes...

            Route::get('password/reset', 'brokeragent\Auth\AgentForgotPasswordController@showLinkRequestForm')->name('brokeragent.password.request');

            Route::post('password/email', 'brokeragent\Auth\AgentForgotPasswordController@sendResetLinkEmail')->name('brokeragent.password.email');

            Route::get('password/reset/{token}', 'brokeragent\Auth\AgentResetPasswordController@showResetForm')->name('brokeragent.password.reset.token');

            //Route::post('password/reset','brokeragent\Auth\AgentResetPasswordController@reset');

            Route::resource('registration', 'admin\AdminFrontAgentController');
              Route::resource('/customeragent', 'brokeragent\AdminCustomerController');

              Route::post('/add-customers','brokeragent\AdminCustomerController@addCustomers')->name('agent.addCustomer');
              Route::get('agentquote', 'brokeragent\AdminQuoteController@index')->name('broker-agent.agentquote');
              Route::get('agentquotecreate', 'brokeragent\AdminQuoteController@create')->name('brokeragentquote.create');
              Route::post('/quotestorebond/storebond', 'brokeragent\AdminQuoteController@storebond')->name('quotebond.brokeragent');
              /* Route::resource('agentquote', 'brokeragent\AdminQuoteController'); */
              Route::get('/editquote/{id}/edit', 'brokeragent\AdminQuoteController@edit')->name('brokerquote.edit');
              Route::match(['put', 'patch'], '/updatequote/{id}', 'brokeragent\AdminQuoteController@update')->name('brokerquote.update');
              Route::delete('/destroyquote/{id}', 'brokeragent\AdminQuoteController@destroy')->name('brokerquote.destroy');
              Route::get('/customeragentcreate', 'brokeragent\AdminCustomerController@create')->name('customeragentcreate');
              Route::post('/agentcustomerstore', 'brokeragent\AdminCustomerController@store')->name('agentcustomer.store');
              Route::post('/agentcustomerupdate/{id}', 'brokeragent\AdminCustomerController@update')->name('agentcustomerupdate');
              Route::post('/updateagentcontactinfos','brokeragent\AdminCustomerController@updateagentcontactinfos')->name('agent.updateagentcontactinfos');
              Route::post('/editMemberContactInfos','brokeragent\AdminCustomerController@editMemberContactInfos')->name('agent.editMemberContactInfos');
              Route::get('/customeragentedit/{id}', 'brokeragent\AdminCustomerController@edit')->name('customeragentedit');
              Route::post('/customeragentdestroy/{id}','brokeragent\AdminCustomerController@destroy')->name('customeragentdestroy');
              Route::post('/deleteagentmemContactInfo/{id}','brokeragent\AdminCustomerController@deleteagentmemContactInfo')->name('deleteagentmemContactInfo');
              
              //
              //agent customer contact

              Route::post('/add-customer-products','brokeragent\AdminCustomerController@addCustomerproducts')->name('agent.addCustomerproducts');
              Route::post('/deleteproductype','brokeragent\AdminCustomerController@deleteproductype')->name('deleteproductype');

              Route::resource('/Agencyagent', 'brokeragent\AgencyagentController');
              Route::get('/agencyagentcreate', 'brokeragent\AgencyagentController@create')->name('agencyagentcreate');
              Route::post('/agencyagentstore', 'brokeragent\AgencyagentController@store')->name('agencyagentstore');
              Route::get('/agencyagentedit/{id}', 'brokeragent\AgencyagentController@edit')->name('agencyagentedit');

              Route::post('/agentdestroyagency/{id}', 'brokeragent\AgencyagentController@agentdestroyagency')->name('agentdestroyagency');

               Route::post('/updatecoversationsheeteditagent','brokeragent\AgencyagentController@updatecoversationsheeteditagent')->name('updatecoversationsheeteditagent');

              Route::post('/addagentliceaddagency', 'brokeragent\AgencyagentController@addagentliceaddagency')->name('addagentliceaddagency');
              Route::post('/agentremovelice/{id}', 'brokeragent\AgencyagentController@agentremovelice')->name('agentremovelice');
              Route::post('/agentupdateagency/{id}', 'brokeragent\AgencyagentController@agentupdateagency')->name('agentupdateagency');

        
            // Route::get('emailValidation', 'admin\AdminFrontAgentController@emailValidation')->name('broker-agent.emailValidation');

            Route::get('emailValidation', 'admin\AdminFrontAgentController@emailValidation')->name('broker-agent.emailValidation');

            Route::get('contactemailValidation', 'admin\AdminFrontAgentController@contactemailValidation')->name('broker-agent.contactemailValidation');

            Route::get('checkusername', 'admin\AdminFrontAgentController@checkusername')->name('broker-agent.checkusername');

          
    //Route::resource('registration', 'brokeragent\AgentregistrationController');

            Route::get('agentdashboard', 'brokeragent\AgentDashboardController@index')->name('broker-agent.agentdashboard');

            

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

    Route::get('employee/gethowtodosdocument','employee\HowtodosController@gethowtodosdocument');

    Route::prefix('employee')->group(function() {
        Route::resource('/emprnd','employee\RNDController');
        Route::resource('/empReferance','employee\ReferanceController');
        Route::resource('/empcronjob','employee\CronJobController');
        Route::resource('/empbackup','employee\BackUpController');
        Route::resource('/empforms', 'employee\FormsController');
        Route::resource('/emphomepagedate','employee\HomedateController');

        Route::resource('/emppricingCommercial','employee\EmpPricingCommercialController');
		Route::get('empeditpricingcommmem','employee\EmpPricingCommercialController@empeditpricingcommmem')->name('empeditpricingcommmem');
		Route::post('empupdatepricingcommmem','employee\EmpPricingCommercialController@empupdatepricingcommmem')->name('empupdatepricingcommmem');
						
		Route::resource('/emppricingCommercialagencydue','employee\EmpPricingAgencyController');
		Route::get('empeditpricingcomagency','employee\EmpPricingAgencyController@empeditpricingcomagency')->name('empeditpricingcomagency');
		Route::post('empupdatepricingcommagency','employee\EmpPricingAgencyController@empupdatepricingcommagency')->name('empupdatepricingcommagency');

        Route::resource('/emppersonalmembership','employee\EmpPersonalmembershipController');
		Route::get('empgetpesonalmebership','employee\EmpPersonalmembershipController@empgetpesonalmebership')->name('empgetpesonalmebership');
		Route::post('/empupdatepersonalmembership','employee\EmpPersonalmembershipController@empupdatepersonalmembership')->name('empupdatepersonalmembership');
							
		Route::resource('/emppersonalagency','employee\EmpPersonalagencyController');
		Route::get('empgetpesonalagency','employee\EmpPersonalagencyController@empgetpesonalagency')->name('empgetpesonalagency');
		Route::post('/empupdatepersonalagency','employee\EmpPersonalagencyController@empupdatepersonalagency')->name('empupdatepersonalagency');

        Route::resource('/empbothcomandper','employee\EmpBothcomandpermemController');
		Route::get('empeditbothcomandpermem','employee\EmpBothcomandpermemController@empeditbothcomandpermem')->name('empeditbothcomandpermem');
		Route::post('empupdatebothcomandpermem','employee\EmpBothcomandpermemController@empupdatebothcomandpermem')->name('empupdatebothcomandpermem');

		Route::resource('/empbothcomandperagencydue','employee\EmpBothcomandperagencyController');
		Route::get('empeditbothcomandperagency','employee\EmpBothcomandperagencyController@empeditbothcomandperagency')->name('empeditbothcomandperagency');
		Route::post('empupdatebothcomandperagency','employee\EmpBothcomandperagencyController@empupdatebothcomandperagency')->name('empupdatebothcomandperagency');

        Route::post('empaggrement/update-aggrement',  'employee\FormsController@empupdateaggrement')->name('empaggrement-type');
        Route::post('/empaggrement/type','employee\FormsController@empaddagrementtype')->name('empagrement.type');
        Route::post('/empaggrement/delete_aggtype','employee\FormsController@empdelete_aggtype')->name('empaggrement.delete_aggtype');
        Route::post('/empadd-aggrement', 'employee\FormsController@empaddaggrement')->name('empaggrement.add');
        Route::post('/empdelete-aggrements', 'employee\FormsController@empdeleteaggrement')->name('empaggrements.delete');
        Route::post('/empget-aggrement', 'employee\FormsController@empgetaggrement')->name('empaggrement.get');

        //subtype
        Route::post('/empadd-sub-agree', 'employee\FormsController@empaddsubtype')->name('empsubtype.add');
        Route::post('/empdelete-sub-agree', 'employee\FormsController@empdeletesubtype')->name('empsubtype.delete');
        Route::post('/empget-sub-agree', 'employee\FormsController@empgetsubtype')->name('empsubtype.get');
        Route::post('/empupdate-sub-agree',  'employee\FormsController@empupdatesubtype')->name('empsubtype-trans');

       // Route::post('/delete-entity', 'admin\TaxFederalController@deleteentity')->name('adminentity.delete');
       Route::post('/delete-entity', [TaxFederalController::class,'deleteentity'])->name('adminentity.delete');
       //Route::post('entity/update-entity',  'admin\TaxFederalController@updateentity')->name('entity-type');
          Route::post('entity/update-entity',  [TaxFederalController::class,'updateentity'])->name('entity-type');
        Route::resource('/empschedulesetup','employee\SchedulesetupController');
        Route::resource('/empfaq', 'employee\AdminfaqController');
        Route::post('getfaq', 'employee\AdminfaqController@getfaq')->name('getfaq');
        Route::post('ajax-action', 'employee\EmployeeDashboardController@handleAjaxAction')->name('employee.ajax-action');
        Route::resource('/emprules','employee\RulesController');

        Route::resource('/empBendemailsetup', 'employee\BendemailsetupController');
        Route::resource('/empTimelogout', 'employee\TimelogoutController');

        Route::resource('resposibilty','employee\ResposibiltyController');
        Route::resource('/employeerules','employee\EmpRulesController');
        Route::resource('/empservicetype','employee\ServicetypeController');

    //Emp Accounting code
        Route::resource('/empservicetype','employee\ServicetypeController');
        Route::resource('/empinsurancehistory','employee\InsurancehistoryController');
        Route::resource('/emphistoryagents','employee\AgenthistoryController');
        Route::resource('/empmemberhistory','employee\MemberhistoryController');
        Route::resource('/empgeneralledger','employee\GeneralledgerController');
        Route::resource('/empreport','employee\ReportController');
        Route::resource('/empaccountcode','employee\AccountcodeController');

    //vendor other business
        Route::post('/add-empbusiness-othertype', 'BusinessTypeContoller@addBusinessTypeother')->name('empbusinesstypeother.add'); 
        Route::post('/update-business-othertype',  'BusinessTypeContoller@otherupdate')->name('update-business-othertype');
        Route::post('/empdelete-business-othertype', 'BusinessTypeContoller@deleteBusinessType')->name('empbusinessothertype.delete');

       Route::post('/get-business-options', 'BusinessTypeContoller@getBusinessOptions')->name('businesstype.get');
       Route::post('/empupdate-business-type',  'BusinessTypeContoller@update')->name('empupdate-business-type');

//employee product
        Route::resource('/empproduct', 'employee\AdminProductBond');
        Route::post('/periods',['as'=>'period.periodss','uses'=>'employee\AdminProductBond@period1']);
        Route::post('/productnameValidation',['as'=>'product.productnameValidation','uses'=>'employee\AdminProductBond@productnameValidation']);
        Route::post('/product-edit',['as'=>'product.commercial-edits','uses'=>'employee\AdminProductBond@productCommercialEdit']);
        Route::post('/period1',['as'=>'period1.periodss','uses'=>'employee\AdminProductBond@period3']);
        Route::post('/add_industry',['as'=>'add_industry.addtitles','uses'=>'employee\AdminProductBond@add_industry']);
        Route::post('/add_industry_type',['as'=>'add_industry.addtitletypes','uses'=>'employee\AdminProductBond@add_industry_type']);
        Route::post('/industrynameValidation',['as'=>'product.industrynameValidation','uses'=>'employee\AdminProductBond@industrynameValidation']);
        Route::get('/product/deleteproduct', ['as' => 'product.deleteproducts', 'uses' => 'employee\AdminProductBond@deleteproduct']);
        Route::get('review1/removebond', ['as' => 'removebond.removebond1', 'uses' => 'employee\AdminInsuranceController@removebond2']);
        Route::get('review1/removebond', ['as' => 'removebond.removebond1', 'uses' => 'employee\AdminProductBond@removebond2']);
        Route::get('review1/removebondname', ['as' => 'removebond.removebondname', 'uses' => 'employee\AdminProductBond@removebondname']);
        Route::post('/editProductBondInfo','employee\AdminProductBond@editProductBondInfo')->name('empeditProductBondInfo');
        Route::post('/updateProductBondInfo','employee\AdminProductBond@updateProductBondInfo')->name('updateProductBondInfo');
        Route::post('/updateProductBondcategory','employee\AdminProductBond@updateProductBondcategory')->name('updateProductBondcategory');
        Route::post('/updateProductBond','employee\AdminProductBond@updateProductBond')->name('updateProductBond');
        Route::get('/getRequest','employee\AdminProductBond@getcategory');
        Route::get('/product/empstatename', ['as' => 'product.empstatename', 'uses' => 'employee\AdminProductBond@statename']);
        Route::get('/product/empstateNameEdit', ['as' => 'product.empstateNameEdit', 'uses' => 'employee\AdminProductBond@stateNameEdit']);
        Route::get('/product/deletecategory', ['as' => 'product.deletecategory', 'uses' => 'employee\AdminProductBond@deletecategory']);
        Route::get('/product/deletecategoryhelth', ['as' => 'product.deletecategoryhelth', 'uses' => 'employee\AdminProductBond@deletecategoryhelth']);

        Route::resource('/empadvertise','employee\AdvertiseController'); 
        Route::post('/empadvertiseupdate/{id}','employee\AdvertiseController@update')->name('empadvertise.update'); 
        Route::get('minus-converation/','employee\EmployeeDashboardController@minusConversation')->name('employee.minus-converation');
        Route::get('minus-notes/','employee\EmployeeDashboardController@minusNotes')->name('employee.minus-notes');
        Route::post('addRequirements','employee\EmployeeInsuranceController@addRequirements')->name('employee.addRequirements');
        Route::post('/addInsApplicationRequirement','employee\EmployeeInsuranceController@addInsApplicationRequirement')->name('employee.addInsApplicationRequirement');
        Route::resource('/messages','employee\MessageController');

        Route::get('/messageout', ['uses' => 'employee\MessageController@getmessageout']);
        Route::get('/appointment/getAppointment', 'employee\AppointmentController@getAppointment');
        Route::post('/get-esubServices', 'employee\AppointmentController@geteSubType')->name('geteSubServices');
        Route::get('/geteavailabletime','employee\AppointmentController@geteavailabletime');
        Route::get('login', 'employee\Auth\EomployeeLoginController@employeeLoginForm')->name('employee.login');
        Route::post('login', 'employee\Auth\LoginController@login'); 
        Route::get('/unlock','employee\Auth\EomployeeLoginController@showUnlockForm');
        Route::post('/unlock','employee\Auth\EomployeeLoginController@unlockEmployee')->name('employee.unlock');

        Route::post('empupdatecoversation', 'CommonController@empupdatecoversation')->name('empcommon.updatecoversation');
        Route::post('empupdatenote', 'CommonController@empupdatenotes')->name('empcommon.updatenote');

        //employee Federal

        Route::resource('/empcountry', 'employee\AdminCountryController');

        Route::resource('/empstate', 'employee\AdminStateController');

        Route::resource('/empcity', 'employee\AdminCityController');

        Route::resource('/emptaxstate','employee\TaxStateController');


        Route::post('/editCityInfo',['as'=>'empcountry.editCityInfo','uses'=>'employee\AdminCountryController@editCityInfo']);

        Route::post('/updateCityInfo',['as'=>'empcountry.updateCityInfo','uses'=>'employee\AdminCountryController@updateCityInfo']);

        Route::post('/deleteCityInfo',['as'=>'empcountry.deleteCityInfo','uses'=>'employee\AdminCountryController@deleteCityInfo']);

        Route::resource('/empstates','employee\StateController');

        Route::resource('/taxation','employee\StateTaxationController');

        Route::post('/add-typeoftaxation-pays', 'employee\StateTaxationController@addtypeoftaxation')->name('typeoftaxations.add');
        Route::post('/delete-typeoftaxation-pays', 'employee\StateTaxationController@deletetypeoftaxation')->name('typeoftaxations.delete');
        Route::post('/get-typeoftaxation-pays', 'employee\StateTaxationController@gettypeoftaxation')->name('typeoftaxations.get');
        Route::post('/update-typeoftaxation-pays',  'employee\StateTaxationController@updatetypeoftaxation')->name('typeoftaxations-update');

        Route::resource('/taxfederal','employee\TaxFederalController');

        Route::resource('/home', 'employee\EmployeeDashboardController');
        Route::post('employee/fetch11', 'employee\EmployeeDashboardController@fetch11')->name('employee.fetch11');

        Route::post('typeof',['as'=>'typeof.typeofentity','uses'=>'employee\TaxFederalController@entityies']);

        Route::post('/delete-eempntity', 'employee\TaxFederalController@deleteentity')->name('empentity.delete');
        Route::post('entity/empupdate-entity',  'employee\TaxFederalController@updateentity')->name('empentity-type');

       /*  Route::get('taxfederal/removetypeofentity', ['as' => 'removetypeofentity.removetypeofentity134', 'uses' => 'employee\TaxFederalController@removetypeofentity1']); */

        Route::get('/removetypeofentity134', [TaxFederalController::class, 'removetypeofentity1'])->name('removetypeofentity.removetypeofentity134');


/* add_social_security_tax*/

Route::post('taxfederal/add_social_security_tax/{id}', ['as' => 'add_social_security_tax', 'uses' => 'employee\TaxFederalController@add_social_security_tax']);

Route::get('/getsocial_security_tax','employee\TaxFederalController@getsocial_security_tax')->name('getsocial_security_tax');

Route::get('taxfederal/social_security_delete/{id}', ['as' => 'social_security_delete', 'uses' => 'employee\TaxFederalController@social_security_delete']);

/*add_madicare_tax */



Route::post('taxfederal/add_madicare_tax/{id}', ['as' => 'add_madicare_tax', 'uses' => 'employee\TaxFederalController@add_madicare_tax']);

Route::get('/getmadicare_tax','employee\TaxFederalController@getmadicare_tax')->name('getmadicare_tax');

Route::get('taxfederal/madicare_tax_delete/{id}', ['as' => 'madicare_tax_delete', 'uses' => 'employee\TaxFederalController@madicare_tax_delete']);



/* End  Madicare Tax*/

Route::get('taxfederal/managestatetax/{id}', ['as' => 'taxfederal.managestatetax', 'uses' => 'employee\TaxFederalController@managestatetax']);

Route::get('taxfederal/editstatetax/{id}/{sid}', ['as' => 'taxfederal.editstatetax', 'uses' => 'employee\TaxFederalController@editstatetax']);

Route::get('taxfederal/create_stateauthority/{id}', ['as' => 'taxfederal.create_stateauthority', 'uses' => 'employee\TaxFederalController@create_stateauthority']);

Route::post('taxfederal/state_authority_store', ['as' => 'taxfederal.state_authority_store', 'uses' => 'employee\TaxFederalController@state_authority_store']);



Route::post('taxfederal/updatestatetax/{id}', ['as' => 'taxfederal.updatestatetax', 'uses' => 'employee\TaxFederalController@updatestatetax']);



Route::get('taxfederal/taxfederaldelete/{id}/{businessid}', ['as' => 'taxfederal.taxfederaldelete', 'uses' => 'employee\TaxFederalController@taxfederaldelete']);

Route::get('taxfederal/taxfederaldeletepay/{id}', ['as' => 'taxfederal.taxfederaldeletepay', 'uses' => 'employee\TaxFederalController@taxfederaldeletepay']);

Route::get('taxfederal/delete_state_authority/{id}/{federalid}', ['as' => 'taxfederal.delete_state_authority', 'uses' => 'employee\TaxFederalController@delete_state_authority']);

//        Route::middleware(['employee-auth'])->group(function(){

            Route::get('logout', 'employee\Auth\EomployeeLoginController@logout')->name('employees.logout');

            Route::post('logout', 'employee\Auth\EomployeeLoginController@logout')->name('employee.logout');

            // Password Reset Routes...

            Route::get('password/reset', 'employee\Auth\EmployeeForgotPasswordController@showLinkRequestForm')->name('employee.password.request');

            Route::post('password/email', 'employee\Auth\EmployeeForgotPasswordController@sendResetLinkEmail')->name('employee.password.email');

            Route::get('password/reset/{token}', 'employee\Auth\EmployeeResetPasswordController@showResetForm')->name('employee.password.reset.token');

            Route::get('employeedashboard', 'employee\EmployeeDashboardController@index')->name('employee.employeedashboard');

            
//emp setup
            Route::resource('/empwccode','employee\WCCodeController');
            Route::post('/empeditWCCodeInfo','employee\WCCodeController@editWCCodeInfo')->name('empeditWCCodeInfo');
            Route::post('empwccode/checkDuplication','employee\WCCodeController@checkDuplication')->name('empwccode.checkDuplication');

            Route::post('empwccode/checkDuplication1','employee\WCCodeController@checkDuplication1')->name('empwccode.checkDuplication1');
            Route::resource('/empwhoweare','employee\AdminWhoweareController');
            Route::resource('/empholidays','employee\HolidaysController');
            Route::resource('/empbranch','employee\BranchController');
            Route::post('/empaddbrachtype', 'employee\BranchController@empbranchtype')->name('empbranchtype');
            Route::get('/empremovebrachtype','employee\BranchController@empremovebrachtype')->name('empremovebrachtype');
            Route::post('empupdatebranch',  'employee\BranchController@empupdatebranch')->name('empupdatebranch');
            Route::resource('/empposition','employee\PositionController'); 
            Route::post('/emptermsagreement/addpanelname',['as'=>'addpanelname','uses'=>'employee\TermsAgreementController@addpanelname']);
            Route::get('emptermsagreement/deletepanelname','employee\TermsAgreementController@deletepanelname')->name('empdeletepanelname');
            Route::post('updatelists',  'employee\TermsAgreementController@updatelists')->name('updatelists');
            Route::resource('/emptermsagreement', 'employee\TermsAgreementController');

            Route::resource('/empsetup','employee\AdminLoginDesignController');
            Route::resource('/empadmin','employee\AdminLoginScreenController');
            Route::resource('/employee-empsetup','employee\EmployeeLoginScreenController');
            Route::resource('/empbroker','employee\BrokerLoginScreenController');
            Route::resource('/empagencyagent','employee\AgencyagentLoginScreenController');

            Route::resource('/emprating','employee\RatingController');

            Route::post('/empadminupdateagencyagent/{id}','employee\AgencyagentLoginScreenController@update')->name('empagencyagent.updateagencyagent');

            Route::resource('/customer-empsetup','employee\CustomerLoginScreenController');

            Route::post('/empupdatebraker/{id}','employee\BrokerLoginScreenController@update')->name('employee.updatebraker');

            Route::post('/adminupdatecustomers/{id}','employee\CustomerLoginScreenController@update')->name('employee.updatecustomer');

            Route::resource('/empresidentialLendor','employee\ResidentialLendorController');
            Route::resource('/empbank', 'employee\BankController');
            Route::post('/add-etitle', 'employee\BankController@addtitle')->name('etitle.add');
            Route::post('/delete-etitle', 'employee\BankController@deletetitle')->name('etitle.delete');
            Route::post('/get-etitle', 'employee\BankController@gettitle')->name('etitle.get');
            Route::post('/update-etitle',  'employee\BankController@updatetitle')->name('etitle-update');
            Route::resource('/empvendor','employee\VendorController');

            Route::post('/empadd-bank-boftype', 'employee\BankController@addbanktype')->name('empbank.add');
            Route::post('/empdelete-bank-boftype', 'employee\BankController@deletebusinesstype')->name('empbank.delete');
            Route::post('/update-bank-btype',  'employee\BankController@updatebusinesstype')->name('empbank-update');
            Route::post('bankingsetup/addorupdatecontact', 'employee\BankController@addorupdatecontact')->name('empbankingsetup.addorupdatecontact');
            Route::delete('/bankingsetupdelete/{id}', 'employee\BankController@bankingsetupdelete')->name('bankingsetup.empbankingsetupdelete');
            Route::delete('/vendorsetupdelete/{id}', 'employee\VendorController@vendorsetupdelete')->name('vendorsetup.delete');
            Route::delete('/empothersetup/{id}', 'employee\BankController@othersetup')->name('empothersetup.delete');
            Route::post('empbank/updatenote', 'employee\BankController@updatenotes')->name('empbank.updatenote');
            Route::get('empbankingsetup/getcontactdata', ['as' => 'empbankingsetup.getcontactdata', 'uses' => 'employee\BankController@getcontactdata']);
            Route::get('empclientsetup/conversationdelete/{id}', 'employee\BankController@conversationdelete')->name('empclientsetup.conversationdelete');

            //vendor
        Route::post('/add-empvendor-boftype', 'employee\VendorController@addvendortype')->name('empvendor.add');
        Route::post('/delete-empvendor-boftype', 'employee\VendorController@deletevendortype')->name('empvendor.delete');
        Route::post('/get-empvendor-boftype', 'employee\VendorController@getvendortype')->name('empvendor.get');
        Route::post('/update-empvendor-btype',  'employee\VendorController@updatevendortype')->name('empvendor-update');
       //vendors
        Route::post('/add-empvendor-softype', 'employee\VendorController@addvendorstype')->name('empvendors.add');
        Route::post('/delete-empvendor-softype', 'employee\VendorController@deletevendorstype')->name('empvendors.delete');
        Route::post('/get-empvendor-softype', 'employee\VendorController@getvendorstype')->name('empvendors.get');
        Route::post('/update-empvendor-stype',  'employee\VendorController@updatevendorstype')->name('empvendors-update'); 
        Route::get('empVendorcontactinfo', 'employee\VendorController@getcontactdata')->name('empvendor.getcontactdata');
        Route::post('empvendor/addorupdatecontact', 'CommonController@addorupdate_vendor_contactinfo')->name('empvendor.addorupdate_vendor_contactinfo');
        Route::resource('/employeremp','employee\EmployerController');

        Route::get('empbankingsetup/getcontactdata', ['as' => 'bankingsetup.empgetcontactdata', 'uses' => 'employee\BankController@getcontactdata']);

        Route::post('/add-empbusiness-type', 'BusinessTypeContoller@addBusinessType')->name('empbusinesstype.add');
        /* Route::post('/delete-business-type', 'BusinessTypeContoller@deleteBusinessType')->name('businesstype.delete'); */

        Route::post('/get-empbusiness-options', 'BusinessTypeContoller@getBusinessOptions')->name('empbusiness.get');
        Route::post('/update-empbusiness-type',  'BusinessTypeContoller@update')->name('update-empbusiness-type');

        Route::post('/empis_federalId_available',  'employee\EmployerController@isFederalIDAvailable')->name('empcheck-by-federalId');
         Route::post('/add-empindustry-oftype', 'employee\EmployerController@addindustrytype')->name('empindustry.add');
         Route::post('/delete-empindustry-oftype', 'employee\EmployerController@deleteindustrytype')->name('empindustry.delete');
        Route::post('/get-empindustry-oftype', 'employee\EmployerController@getindustrytype')->name('empindustry.get');
        Route::post('/update-empindustry-type',  'employee\EmployerController@updateindustrytype')->name('empindustry-update');

        //employee
        Route::post('/add-empemployee-softype', 'employee\EmployerController@addemployeetype')->name('empemployee.add');
        Route::post('/delete-empemployee-softype', 'employee\EmployerController@deleteemployeetype')->name('empemployee.delete');
        Route::post('/get-empemployee-softype', 'employee\EmployerController@getemployeetype')->name('empemployee.get');
        Route::post('/update-empemployee-stype',  'employee\EmployerController@updateemployeetype')->name('empemployee-update');

        Route::post('/emplender',['as'=>'emplender.addlendertype','uses'=>'employee\ResidentialLendorController@addlendertype']);
        Route::get('emplender/removeaddlendertype', ['as' => 'emplender.removeaddlendertype', 'uses' => 'employee\ResidentialLendorController@removeaddlendertype']);
        Route::post('/lenderproduct',['as'=>'emplender.addlenderproduct','uses'=>'employee\ResidentialLendorController@addlenderproduct']);
        Route::get('emplender/removeaddlenderproduct', ['as' => 'emplender.removeaddlenderproduct', 'uses' => 'employee\ResidentialLendorController@removeaddlenderproduct']);

        Route::resource('/empappointment_worktype','employee\AppointmentWorkTypeController');

            Route::resource('insurancecompany', 'employee\EmployeeInsuranceController');

            Route::get('minus-ratingcompany/','employee\EmployeeInsuranceController@minusRatingCompany')->name('employee.minus-ratingcompany');

            Route::get('/removeratingcompany', 'employee\EmployeeInsuranceController@removeratingcompany')->name('employee.removeratingcompany');

            //profile coversation sheet
            Route::post('addcoversationsheet_ico','employee\EmployeeInsuranceController@addcoversationsheet')->name('employee.addcoversationsheet_ico');
            Route::post('/updatecoversationsheet_icos','employee\EmployeeInsuranceController@updatecoversationsheet')->name('employee.updatecoversationsheet_ico');
            Route::post('employee/updatecoversationsheet1','employee\EmployeeProfileController@updatecoversationsheet1')->name('employee.updatecoversationsheet1');
            Route::post('/deletecoversationsheetemp/{id}','employee\EmployeeProfileController@deletecoversationsheetemp')->name('employee.deletecoversationsheetemp');
            Route::post('/deletecoversationsheet/{id}','employee\AdminAgentController@deletecoversationsheet')->name('employee.deletecoversationsheet');

            Route::post('/empaddAgreement','employee\AdminAgentController@empaddAgreement')->name('empaddAgreement');
            Route::post('/empeditAgreement','employee\AdminAgentController@empeditAgreement')->name('empeditAgreement');
            Route::post('/empupdateagreement','employee\AdminAgentController@empupdateagreement')->name('empupdateagreement');
            Route::post('/empAgreementdestroy/{id}','employee\AdminAgentController@empAgreementdestroy')->name('empAgreementdestroy');
            Route::post('/empgetcompanyselectsate','employee\AdminAgentController@empgetcompanyselectsate')->name('empgetcompanyselectsate');


            Route::post('/empeditAgeCommissionInfo','employee\AdminAgentController@empeditAgeCommissionInfo')->name('empeditAgeCommissionInfo');
            Route::post('/empeditCommissionInfoagem', 'employee\AdminAgentController@empeditCommissionInfoagem')->name('empeditCommissionInfoagem');
           


             Route::post('employee/updatenotesheet1','employee\EmployeeProfileController@updatenotesheet1')->name('employee.updatenotesheet1');
            Route::post('/updatenotesheet','employee\EmployeeInsuranceController@updatenotesheet')->name('employee.updatenotesheet');
            Route::post('/empupdatenotesheet','employee\EmployeeInsuranceController@updatenotesheet')->name('employee.empupdatenotesheet');

            Route::post('/addnotesrelated',['as'=>'employee.addnotesrelated','uses'=>'employee\EmployeeInsuranceController@addnotesrelated']);
            Route::post('/empaddnotesrelated',['as'=>'empaddnotesrelated','uses'=>'HomeController@empaddnotesrelated']);

            Route::post('editcoversationsheet_ico','employee\EmployeeInsuranceController@editcoversationsheet')->name('employee.editcoversationsheet_ico');
            Route::post('/editcoversationsheetemp','employee\EmployeeInsuranceController@editcoversationsheetemp')->name('editcoversationsheetemp');

            Route::post('addInsContactInfo','employee\EmployeeInsuranceController@addInsContactInfo')->name('employee.insurance.addInsContactInfo');

            Route::post('editInsContactInfo','employee\EmployeeInsuranceController@editInsContactInfo')->name('employee.editInsContactInfo');

            Route::post('updateInsContactInfo','employee\EmployeeInsuranceController@updateInsContactInfo')->name('employee.updateInsContactInfo');

            Route::post('deleteInsContactInfo/{id}','employee\EmployeeInsuranceController@deleteInsContactInfo')->name('employee.deleteInsContactInfo');

            Route::post('deleteInsAppRequirementInfo/{id}','employee\EmployeeInsuranceController@deleteInsAppRequirementInfo')->name('employee.deleteInsAppRequirementInfo');

            Route::post('/addInsRatingInfo','employee\EmployeeInsuranceController@addInsRatingInfo')->name('employee.insurance.addInsRatingInfo');

            //Route::post('/addInsLicenseInfo','employee\EmployeeInsuranceController@addInsLicenseInfo')->name('employee.insurance.addInsLicenseInfo');

            Route::post('/addInsQuestionInfo','employee\EmployeeInsuranceController@addInsQuestionInfo')->name('employee.insurance.addInsQuestionInfo');

            Route::post('/editInsQuestionInfo','employee\EmployeeInsuranceController@editInsQuestionInfo')->name('employee.editInsQuestionInfo');



            Route::post('/empaddInsLicenseInfo','employee\EmployeeInsuranceController@addInsLicenseInfo')->name('employee.insurance.addInsLicenseInfo');
            Route::post('/empaddInsagreement','employee\EmployeeInsuranceController@addInsagreement')->name('employee.insurance.addInsagreement');
            Route::post('/updateInsagreementemp','employee\EmployeeInsuranceController@updateInsagreement')->name('updateInsagreementemp');
            

            Route::post('/addInsCommissionInfo','employee\EmployeeInsuranceController@addInsCommissionInfo')->name('employee.insurance.addInsCommissionInfo');

            Route::post('/editInsCommissionInfo','employee\EmployeeInsuranceController@editInsCommissionInfo')->name('employee.editInsCommissionInfo');

            Route::post('/editInsBondInfo','employee\EmployeeInsuranceController@editInsBondInfo')->name('employee.editInsBondInfo');



            Route::post('/updateInsQuestionInfo','employee\EmployeeInsuranceController@updateInsQuestionInfo')->name('employee.updateInsQuestionInfo');

            Route::post('/updateInsCommissionInfo','employee\EmployeeInsuranceController@updateInsCommissionInfo')->name('employee.updateInsCommissionInfo');

            Route::post('/updateInsBondInfo','employee\EmployeeInsuranceController@updateInsBondInfo')->name('employee.updateInsBondInfo');

            Route::post('/deleteInsQuestionInfo/{id}','employee\EmployeeInsuranceController@deleteInsQuestionInfo')->name('employee.deleteInsQuestionInfo');

             Route::post('/deleteInsQuestionInfoup/{id}','employee\EmployeeInsuranceController@deleteInsQuestionInfoup')->name('employee.deleteInsQuestionInfoup');

               Route::post('/empdeleteInstasktodoInfo/{id}','employee\EmployeeInsuranceController@deleteInstasktodoInfo')->name('employee.deleteInstasktodoInfo');

              Route::post('/EmployeupdateInsQuestionInfoup','employee\EmployeeInsuranceController@updateInsQuestionInfoup')->name('employee.updateInsQuestionInfoup');

            Route::post('/saveInsuranceProduct','employee\EmployeeInsuranceController@saveInsuranceProduct')->name('employee.insurance.product.save');

            Route::post('/saveInsuranceHelth','employee\EmployeeInsuranceController@saveInsuranceHelth')->name('employee.insurance.helth.save');

            Route::post('/saveInsuranceLife','employee\EmployeeInsuranceController@saveInsuranceLife')->name('employee.insurance.life.save');

            Route::post('/empdeleteInsCommissionInfo/{id}','employee\EmployeeInsuranceController@deleteInsCommissionInfo')->name('employee.deleteInsCommissionInfo');

            Route::post('/deleteInsLicenseInfo/{id}','employee\EmployeeInsuranceController@deleteInsLicenseInfo')->name('employee.deleteInsLicenseInfo');

            Route::post('/editInsLicenseInfo','employee\EmployeeInsuranceController@editInsLicenseInfo')->name('employee.editInsLicenseInfo');

            Route::post('/updateInsLicenseInfo','employee\EmployeeInsuranceController@updateInsLicenseInfo')->name('employee.updateInsLicenseInfo');

            Route::post('/editInsRatingInfo','employee\EmployeeInsuranceController@editInsRatingInfo')->name('employee.editInsRatingInfo');

            Route::post('/updateInsRatingInfo','employee\EmployeeInsuranceController@updateInsRatingInfo')->name('employee.updateInsRatingInfo');

    Route::post('/deleteInsRatingInfo/{id}','employee\EmployeeInsuranceController@deleteInsRatingInfo')->name('employee.deleteInsRatingInfo');

    Route::post('/addRatingCompany','employee\EmployeeInsuranceController@addRatingCompany')->name('employee.addRatingCompany');

    Route::get('/stateNameEditInsurance','employee\EmployeeInsuranceController@stateNameEditInsurance')->name('employee.stateNameEditInsurance');

    Route::post('/empupdateStateInsuranceProduct','employee\AdminInsuranceController@updateStateInsuranceProduct')->name('employee.updateStateInsuranceProduct');

    Route::get('/product_list', ['as' => 'employee.insurance.product_list', 'uses' => 'employee\EmployeeInsuranceController@product_list']);

    Route::post('/deleteInsuranceProduct','employee\EmployeeInsuranceController@deleteInsuranceProduct')->name('employee.deleteInsuranceProduct');

    Route::post('/deleteInsuranceBond/{id}','employee\EmployeeInsuranceController@deleteInsuranceBond')->name('employee.deleteInsuranceBond');

    Route::post('/editnotesheet','employee\EmployeeInsuranceController@editnotesheet')->name('employee.editnotesheet');

    Route::post('/updateinsurance/{id}','employee\EmployeeInsuranceController@update')->name('employee.updateall');

            Route::resource('employeeprofile', 'employee\EmployeeProfileController');

            Route::post('deletecoversationsheetinsurance/{id}','employee\EmployeeInsuranceController@deletecoversationsheetinsurance')->name('employee.deletecoversationsheet_ico');
            Route::post('deletecoversationsheettt/{id}','employee\AdminCustomerController@deletecoversationsheettt')->name('employee.deletecoversationsheettt');
          
            Route::post('deletenotesheet/{id}','employee\EmployeeInsuranceController@deletenotesheet')->name('employee.deletenotesheet');
            Route::post('deletenotesheet/{id}','employee\AdminAgentController@deletenotesheet')->name('employee.deletenotesheett');
            Route::post('deletenotesheetinsurance/{id}','employee\EmployeeInsuranceController@deletenotesheetinsurance')->name('employee.deletenotesheetinsurance');
            Route::post('deletenoteshett/{id}','employee\AdminCustomerController@deletenoteshett')->name('employee.deletenoteshett');
            Route::post('deletenotesheetemp/{id}','employee\EmployeeProfileController@deletenotesheetemp')->name('employee.deletenotesheetemp');
            Route::get('/employee/reviewdelete','employee\EmployeeProfileController@deleteEmployeeRevieew')->name('deleteEmployeeRevieew');

            Route::get('/employeedelete/{id}', ['as' => 'employeed.employeedelete', 'uses' => 'employee\EmployeeProfileController@employeedelete']);

            Route::post('/updatedetails/{id}', ['as' => 'employeeprofile.updatedetails', 'uses' => 'employee\EmployeeProfileController@updatedetails']);

            Route::resource('leaveapp','employee\EmployeeLeaveappController');


            /* Howtodo*/

            Route::resource('/howtodos','employee\HowtodosController');

            Route::post('/howtodo_add_formemp','employee\HowtodosController@howtodo_add_formemp')->name('howtodo_add_formemp');

            Route::resource('/empcomplaint','employee\EmployeeComplaintController');

            Route::get('/emptempcomplaint', 'employee\EmployeeComplaintController@tempcomplaint')->name('emptempcomplaint');
            Route::delete('/emptempcomplaintdelete/{complaintsId}', 'employee\EmployeeComplaintController@emptempcomplaintdelete')->name('emptempcomplaintdelete');

            Route::resource('/contacts', 'employee\EmployeecontactinquiryController');

            Route::get('/emptempcontact', 'employee\EmployeeComplaintController@tempcontact')->name('emptempcontact');
            Route::delete('/emptempcontactdelete/{contactsId}', 'employee\EmployeeComplaintController@emptempcontactdelete')->name('emptempcontactdelete');

            Route::post('/move-dataemp',  'employee\EmployeeComplaintController@movedatacontact')->name('contact-empmovedata');

           Route::post('/movecomp-dataemp',  'employee\EmployeeComplaintController@movedatacomplaint')->name('contact-empmovedatacomplaint');

            Route::resource('/emailaccess','employee\EmailAccessController');

            Route::resource('/appointments','employee\AppointmentController');

            /* Task*/

            Route::resource('/tasks','employee\EmployeeTaskController');

            Route::post('/addcoversationsheets',['as'=>'addcoversationsheets','uses'=>'employee\EmployeeDashboardController@addcoversationsheets']);

            Route::post('/addnotesrelateds',['as'=>'addnotesrelateds','uses'=>'employee\EmployeeDashboardController@addnotesrelateds']);

            Route::post('/relatednamesemp',['as'=>'relatednamesemp','uses'=>'employee\EmployeeDashboardController@relatednamesemp']);

            Route::post('/notesrelateds',['as'=>'notesrelated.notesrelateds','uses'=>'employee\EmployeeDashboardController@notesrelateds']);

            Route::get('empupdatearalatednamesnote/','employee\EmployeeDashboardController@empupdatearalatednamesnote')->name('empupdatearalatednamesnote');
            Route::get('empupdatearalatednamessheet/','employee\EmployeeDashboardController@empupdatearalatednamessheet')->name('empupdatearalatednamessheet');

            Route::get('/removerelated/removerelated1', ['as' => 'removerelated.removerelated1', 'uses' => 'employee\EmployeeDashboardController@removerelateds']);

            Route::get('/removenote/removenotes3', ['as' => 'removenote.removenotes3', 'uses' => 'employee\EmployeeDashboardController@removenotes']);



            Route::post('/emailValidation','employee\EmployeeInsuranceController@emailValidation')->name('employee_insurance.emailValidation');

//        });

        Route::resource('/employeequote', 'employee\EmployeeQuoteController');  

        Route::post('/employeequote/storebond', 'employee\EmployeeQuoteController@storebond')->name('employeequote.brokeragent');

        Route::resource('/employeepolicy', 'employee\EmployeePolicyController'); 

         /* Insurance Quote Add From Admin */

        Route::resource('/insurancequote','employee\AdminInsuranceQuoteList');

        /*new member emp panel*/

        Route::resource('/employeecustomer', 'employee\AdminCustomerController');
        Route::get('/emplcustomercreate', 'employee\AdminCustomerController@create')->name('empcustomercreate');
        Route::get('/emplcustomeredit/{id}', 'employee\AdminCustomerController@edit')->name('empcustomeredit');
        Route::post('/emplcustomeredit', 'employee\AdminCustomerController@store')->name('empcustomer.store');
        Route::post('/add-customer-product','employee\AdminCustomerController@empaddCustomerproduct')->name('empaddCustomerproduct');

        Route::post('/customer/duestatusemp', 'employee\AdminCustomerController@duestatusemp')->name('customers.duestatusemp');
        

         Route::post('/empdeleteMemberContactInfo/{id}','employee\AdminCustomerController@employeedeleteMemberContactInfo')->name('employeedeleteMemberContactInfo');

          Route::post('/employeeempdeleteMemberContactInfo/{id}','employee\AdminCustomerController@employeeeditMemberContactInfo')->name('employeeeditMemberContactInfo');
      
        Route::resource('/employeecustomerinquiry', 'employee\AdminCustomerInquiryController');
        Route::resource('/employeecustomernewmember', 'employee\AdminCustomernewmemberController');
        Route::resource('/employeemember_registration', 'employee\AdminCustomerRegistrationController');
        Route::resource('/employeeagentinquiry', 'employee\AdminAgentInquiryController');
        Route::resource('/empl_agency_registration', 'employee\AdminAgentAgencyController');
        Route::post('/employeecustomer/{id}/edit','employee\AdminCustomerController@update')->name('emplpoyeeupdate');


        //Route::get('/customer', 'admin\AdminCustomerController@index');
         /* Agent Lead prospect */
         Route::get('empagentleadprospact', 'employee\AdminagentLeadprospactController@index');
         Route::get('/empladd-agentLeadprospact','employee\AdminagentLeadprospactController@create')->name('empaddagentLeadprospact');
         Route::post('/empstoreagentLeadprospact','employee\AdminagentLeadprospactController@store')->name('empstoreagentLeadprospact');
         Route::get('/emplagentLeadprospactedit/{id}','employee\AdminagentLeadprospactController@edit')->name('empagentLeadprospactedit');
         Route::post('/empagentupdate/{id}','employee\AdminagentLeadprospactController@update')->name('empagentupdate');
         Route::get('/emplagentLeadprospactdestroy/{id}', 'employee\AdminagentLeadprospactController@agentLeadprospactdestroy')->name('empagentLeadprospactdestroy');
         Route::post('/employeeproductagentupdate/{id}','employee\AdminagentLeadprospactController@productagentupdate')->name('empproductagentupdate');
         /* Lead prospect */
        Route::get('emplleadprospact', 'employee\AdminLeadprospactController@index');
        Route::post('/empladd-customer','employee\AdminCustomerController@addCustomer')->name('addempCustomer');
        Route::get('/empladd-Leadprospact','employee\AdminLeadprospactController@create')->name('empaddLeadprospact');
        Route::post('/empstoreLeadprospact','employee\AdminLeadprospactController@store')->name('empstoreLeadprospact');
        Route::get('/empLeadprospactedit/{id}','employee\AdminLeadprospactController@edit')->name('empLeadprospactedit');
        Route::post('/empupdate/{id}','employee\AdminLeadprospactController@update')->name('empmemberupdate');
        Route::post('/empproductupdate/{id}','employee\AdminLeadprospactController@productupdate')->name('empproductupdate');
        Route::get('/empLeadprospact/{id}', 'employee\AdminLeadprospactController@Leadprospactdestroy')->name('empLeadprospactdestroy');

        /* howtodo for Admin */


        Route::resource('/empagent', 'employee\AdminAgentController');
        Route::get('/emplAgentcreate', 'employee\AdminAgentController@create')->name('empAgentcreate');
        Route::post('/emplAgentstore', 'employee\AdminAgentController@store')->name('emplAgentstore');
        Route::get('/emplAgentedit/{id}', 'employee\AdminAgentController@edit')->name('emplAgentedit');

        Route::post('/empeditAgentContactInfo','employee\AdminAgentController@editAgentContactInfo')->name('empeditAgentContactInfo');
        Route::post('/empdeleteAgentContactInfo/{id}','employee\AdminAgentController@deleteAgentContactInfo')->name('empdeleteAgentContactInfo');
        Route::post('/empaddagentContactInfo','employee\AdminAgentController@addagentContactInfo')->name('empagent.addagentContactInfo');
        Route::post('/empupdateagentContactInfo','employee\AdminAgentController@updateagentContactInfo')->name('empagent.updateagentContactInfo');
        Route::post('/empupdatemembercontactinfo','employee\AdminCustomerController@updatemembercontactinfo')->name('empagent.updatemembercontactinfo'); 
        Route::post('/empagent/{id}','employee\AdminAgentController@update')->name('empupdate');
        Route::post('/empuploadlicense/{id}','employee\AdminAgentController@uploadlicense')->name('empuploadlicense');
        Route::post('/empagent/updateemail/{id}','employee\AdminAgentController@updateemail')->name('empagent.updateemail');

        Route::resource('/empupload','employee\AdminUploadListController');
        Route::resource('/empadminupload','employee\AdminUploadController');

         Route::post('/empuniqueIDValidation','employee\AdminAgentController@uniqueIDValidation')->name('empagent.uniqueIDValidation');
          Route::post('/empagentEmailValidation','employee\AdminAgentController@agentEmailValidation')->name('empagent.emailValidation');
          Route::post('/addempagentContactInfo','employee\AdminAgentController@addempagentContactInfo')->name('agent.addempagentContactInfo');
        

        Route::resource('/empagent_agency_registration', 'employee\AdminAgentAgencyController');
/* with whom route */
        Route::post('/empgetwithwhomheader','employee\EmployeeInsuranceController@empgetwithwhomheader')->name('empgetwithwhomheader');
        Route::post('/empgetwithwhomheadernote','employee\EmployeeInsuranceController@empgetwithwhomheadernote')->name('empgetwithwhomheadernote');
        Route::post('/empgetwithwhom','employee\EmployeeInsuranceController@empgetwithwhom')->name('empgetwithwhom');
        Route::post('/empgetwithwhomnote','employee\EmployeeInsuranceController@empgetwithwhomnote')->name('empgetwithwhomnote');
        Route::post('/employgetwithwhomins','employee\EmployeeInsuranceController@employgetwithwhomins')->name('employgetwithwhomins');
        Route::post('/employgetwithwhomnoteins','employee\EmployeeInsuranceController@employgetwithwhomnoteins')->name('employgetwithwhomnoteins');
        Route::post('/employgetwithwhomagent','employee\EmployeeInsuranceController@employgetwithwhomagent')->name('employgetwithwhomagent');
        Route::post('/empgetwithwhomagentnote','employee\EmployeeInsuranceController@empgetwithwhomagentnote')->name('empgetwithwhomagentnote');
        Route::post('/employgetwithwhommember','employee\EmployeeInsuranceController@employgetwithwhommember')->name('employgetwithwhommember');
        Route::post('/employgetwithwhommembernote','employee\EmployeeInsuranceController@employgetwithwhommembernote')->name('employgetwithwhommembernote');
       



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
        Route::post('/membergetwithwhommember','customerss\MemberInsuranceController@membergetwithwhommember')->name('membergetwithwhommember');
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
                Route::post('/brokergetwithwhomagentnote','brokeragent\AgentInsuranceController@brokergetwithwhomagentnote')->name('brokergetwithwhomagentnote');
                Route::post('/empgetwithwhommember','brokeragent\AgentInsuranceController@empgetwithwhommember')->name('empgetwithwhommember');
                Route::post('/empgetwithwhommembernote','brokeragent\AgentInsuranceController@empgetwithwhommembernote')->name('empgetwithwhommembernote');

            });
    


    //Route::get('/customers/customerlogin', 'customerss\Auth\CustomerLoginController@customerLoginForm');

     	Route::get('/customers/customerlogin', 'customerss\Auth\LoginController@showLoginForm')->name('customers.login');



    /* Customer Dashboard */

    Route::prefix('customers')->group(function()

    {       
        Route::post('/updatedetails/{id}', ['as' => 'memberprofile.updatedetails', 'uses' => 'customerss\MemberProfileController@updatedetails']);
          Route::get('customers/unlock','customerss\Auth\LoginController@showUnlockForm');

          Route::post('customers/unlock','customerss\Auth\LoginController@unlockCustomer')->name('customers.unlock');

            Route::get('login', 'customerss\Auth\CustomerLoginController@customerLoginForm')->name('customers.login');
            
            Route::get('customerdashboard', 'customerss\CustomerDashboardController@index')->name('customers.customerdashboard');
            
            Route::get('registration', 'customerss\Auth\CustomerLoginController@customerregistrationForm')->name('customers.registration');

            Route::get('memberregistration', 'customerss\MemberRegistrationController@showRegistrationForm')->name('customers.memberregistration');

            Route::post('memberregistration', 'customerss\MemberRegistrationController@store')->name('memberregistration.store');

            Route::get('emailValidation', 'customerss\MemberRegistrationController@emailValidation')->name('customers.emailValidation');

            Route::get('inquiry', 'customerss\Auth\CustomerLoginController@customerInquiryForm')->name('customers.inquiry');
            

            Route::post('login', 'customerss\Auth\LoginController@login');

            Route::post('logout', 'customerss\Auth\CustomerLoginController@logout')->name('customers.logout');
            Route::get('logout', 'customerss\Auth\CustomerLoginController@logout')->name('customer.logout');

            Route::get('/customerdashboard', 'customerss\CustomerDashboardController@index')->name('customer.customerdashboard');	

            Route::get('/customerregister', 'customerss\FrontcustomerController@showCustomerRegisterForm');
            Route::post('/customerdetail','customerss\FrontcustomerController@customerdetail');
            Route::get('memberinquiry', 'customerss\MemberinquiryController@showInquiryForm')->name('customers.memberinquiry');
            Route::post('memberinquiry', 'customerss\MemberinquiryController@submitInquiryForm')->name('customers.inquirysubmit');
            Route::resource('memberprofile', 'customerss\MemberProfileController');
            Route::resource('memberagent', 'customerss\MemberAgentController');
            Route::resource('membercompany', 'customerss\MemberInsuranceController');
            Route::resource('memberfaq', 'customerss\MemberfaqController');
            Route::resource('membertask', 'customerss\MembertasksController');
            Route::resource('membermessage', 'customerss\MemberMessageController');
            Route::resource('memberemployee', 'customerss\MemberEmployeeController');
            Route::resource('memberrefrence', 'customerss\MemberReferanceController');
            Route::resource('memberrnd', 'customerss\MemberRNDController');
           
            Route::post('/add-customer-product','employee\AdminCustomerController@empaddCustomerproduct')->name('addCustomerproduct');

            Route::post('/deletenotesheet/{id}','customerss\MemberInsuranceController@deletenotesheet')->name('member.deletenotesheets');

            Route::post('/updatecoversationsheetedit2','customerss\AdminAgentController@updatecoversationsheetedit2')->name('updatecoversationsheetedit2');
            Route::post('/relatednamescus','HomeController@relatednamescus')->name('relatednamescus');
            Route::post('/notrelatednamescus','HomeController@notrelatednamescus')->name('notrelatednamescus');
            Route::post('/memberrelatedname','customerss\CustomerDashboardController@memberrelatedname')->name('memberrelatedname');
            Route::post('/notrelatednamescustomer','customerss\CustomerDashboardController@notrelatednamescus')->name('notrelatednamescustomer');
            Route::resource('/customersemailaccess','customerss\EmailAccessController'); 
            Route::resource('memberhowtodo', 'customerss\HowtodoController');
            Route::resource('memberquote', 'customerss\QuoteController');
            Route::resource('memberpolicy', 'customerss\AdminPolicyController');
            Route::resource('memcomplaint','customerss\MemberComplaintController');

            //commercial route

            Route::get('/getagecompanymember', 'customerss\MemberProfileController@getagecompany')->name('getagecompanymember');
            Route::get('/getinscompanymember', 'customerss\MemberProfileController@getinscompany')->name('getinscompanymember');
            Route::get('/admingetagentbond', 'customerss\MemberProfileController@getagentbond')->name('admingetagentbond');
            Route::post('/deletecommtypes','customerss\MemberProfileController@deletecommtype')->name('deletecommtypes');


            Route::post('/add-primem', 'customerss\MemberProfileController@addpri')->name('primem.add');
            Route::get('/get-priprimem', 'customerss\MemberProfileController@getpri')->name('primem.get');
            Route::post('/update-priprimem',  'customerss\MemberProfileController@updatepri')->name('primem-update');

            Route::post('/customer/duestatusmember', 'customerss\MemberProfileController@duestatusmember')->name('duestatusmember');
            Route::post('/add-addCustomerproductmember-product','customerss\MemberProfileController@addCustomerproduct')->name('addCustomerproductmember');
            Route::post('/deleteproductypemember','customerss\MemberProfileController@deleteproductype')->name('deleteproductypemember');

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

            Route::resource('/appointment', 'customerss\AppointmentController');

            Route::post('/editContactInfomember','customerss\CustomerProfileController@editContactInfomember')->name('editContactInfomember');
            Route::post('/updateContactInfomember','customerss\CustomerProfileController@updateContactInfomember')->name('updateContactInfomember');
            

            Route::get('/getworktype','customerss\AppointmentController@getworktype');

            Route::resource('/memberadvertise','customerss\MemberAdvertiseController');
            Route::post('/memberadvertiseupdate/{id}','customerss\MemberAdvertiseController@update')->name('memberadvertise.update');  
//Agreement
            Route::post('/addAgreement1',['as'=>'addAgreement1','uses'=>'HomeController@addAgreement1']);
            Route::post('/updateagreement1','HomeController@updateagreement1')->name('updateagreement1');
            Route::post('/Agreementdestroy1/{id}',['as'=>'Agreementdestroy1','uses'=>'HomeController@Agreementdestroy1']);
            Route::post('/customeraddInsagreement','customerss\MemberInsuranceController@addInsagreement')->name('customerss.customeraddInsagreement');
            Route::post('/customerupdateInsagreement','customerss\MemberInsuranceController@updateInsagreement')->name('customerupdateInsagreement');
           Route::post('/updateInsagreement1','customerss\MemberInsuranceController@updateInsagreement1')->name('updateInsagreement1');
           Route::post('/deleteInsQuestionInfoagreement1/{id}','customerss\MemberInsuranceController@deleteInsQuestionInfoagreement1')->name('deleteInsQuestionInfoagreement1');
 //License
            Route::post('/addagentliceadd1',['as'=>'addagentliceadd1','uses'=>'HomeController@addagentliceadd1']);
            Route::post('/addnotesrelatedinlice2',['as'=>'addnotesrelatedinlice2','uses'=>'HomeController@addnotesrelatedinlice2']);
            Route::post('/insurancelidestroy2/{id}',['as'=>'insurancelidestroy2','uses'=>'HomeController@insurancelidestroy2']);
            Route::post('/updatecoversationsheeteditmember','HomeController@updatecoversationsheeteditmember')->name('updatecoversationsheeteditmember');
            Route::post('/addInsLicenseInfo1','customerss\MemberInsuranceController@addInsLicenseInfo1')->name('member.addInsLicenseInfo1');
            Route::post('/updateInsLicenseInfo1','customerss\MemberInsuranceController@updateInsLicenseInfo1')->name('updateInsLicenseInfo1');
            Route::post('/deleteInsLicenseInfo1/{id}','customerss\MemberInsuranceController@deleteInsLicenseInfo1')->name('deleteInsLicenseInfo1');
//Contact
            Route::post('/memberadd-customer','customerss\MemberProfileController@memeraddCustomer')->name('memberaddCustomer');
            Route::post('/memberdeleteCustomer/{id}','customerss\MemberProfileController@memberdeleteCustomer')->name('memberdeleteCustomer');

            Route::post('/addagentContactInfo1','customerss\AdminAgentController@addagentContactInfo1')->name('member.addagentContactInfo1');
            Route::post('/updateagentContactInfo1','customerss\AdminAgentController@updateagentContactInfo1')->name('agent.updateagentContactInfo1');
            Route::post('/deleteAgentContactInfo1/{id}','customerss\AdminAgentController@deleteAgentContactInfo1')->name('deleteAgentContactInfo1');
            Route::post('/editAgentContactInfo1','customerss\AdminAgentController@editAgentContactInfo1')->name('editAgentContactInfo1');

    //Ratting        
            
           Route::post('/addInsRatingInfo','customerss\MemberInsuranceController@addInsRatingInfo')->name('member.addInsRatingInfo');
           Route::post('/editInsRatingInfo','customerss\MemberInsuranceController@editInsRatingInfo')->name('customerss.editInsRatingInfo');
            Route::post('/updateInsRatingInfo','customerss\MemberInsuranceController@updateInsRatingInfo')->name('customerss.updateInsRatingInfo');
           Route::post('/deleteInsRatingInfo2/{id}','customerss\MemberInsuranceController@deleteInsRatingInfo2')->name('customerss.deleteInsRatingInfo2');

//Application
          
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

            //Agent
                
            Route::post('/get-subcServices', 'customerss\AppointmentController@getcSubType')->name('getcSubServices');
            Route::get('/getcworktypeemp','customerss\AppointmentController@getcworktypeemp');
            Route::get('/appointments/getAppointmentc', 'customerss\AppointmentController@getcAppointment');
            Route::get('/clientcid', 'customerss\AppointmentController@clientname12')->name('clientcid');
            Route::get('/getcavailabletime','customerss\AppointmentController@getcavailabletime');
       
            Route::get('/messagecout', ['uses' => 'customerss\MemberMessageController@getmessageout']);

            Route::post('/addcoversationsheetscustomers',['as'=>'addcoversationsheetscustomers','uses'=>'customerss\CustomerProfileController@addcoversationsheetscustomers']);
           Route::post('/updateagentcoversationsheet2','customerss\MemberInsuranceController@updatecoversationsheet2')->name('updateagentcoversationsheet2');
           Route::post('/deletecoversationsheet_ico2/{id}','customerss\MemberInsuranceController@deletecoversationsheet1')->name('deletecoversationsheet_ico2');

            Route::post('/customeraddnotesrelateds',['as'=>'customeraddnotesrelateds','uses'=>'customerss\CustomerProfileController@customeraddnotesrelateds']);

            Route::post('/quotebond/storebond', 'customerss\QuoteController@storebond')->name('quotebond.memberstorebond');
           
            Route::post('/add-customer','customerss\MemberProfileController@addmemCustomer')->name('addmemCustomer');

            Route::post('/addcoversationsheetsbrokermember',['as'=>'addcoversationsheetsbrokermember','uses'=>'customerss\MemberProfileController@addcoversationsheetsbrokermember']);
            Route::get('memberminus-notes/','customerss\MemberProfileController@memberminusNotes')->name('member.minus-notes');
            Route::get('memberminus-converation/','customerss\MemberProfileController@memberminusConversation')->name('member.minus-converation');
            Route::post('/memberaddnotesrelateds',['as'=>'memberaddnotesrelateds','uses'=>'customerss\MemberProfileController@memberaddnotesrelateds']);
            
            Route::get('/removerelated/removerelated2', ['as' => 'removerelated.removerelated2', 'uses' => 'customerss\CustomerDashboardController@removerelated']);
            Route::get('/removenote/removenotes1', ['as' => 'removenote.removenotes1', 'uses' => 'customerss\CustomerDashboardController@removenote']);


// member profile 

        Route::post('/memberdeletenotesheet/{id}','customerss\MemberProfileController@memberdeletenotesheet')->name('memberdeletenotesheet');
        Route::post('/memberupdatecoversationsheetedit','customerss\MemberProfileController@memberupdatecoversationsheetedit')->name('memberupdatecoversationsheetedit');
        Route::post('/memberupdatenotesheet','customerss\MemberProfileController@memberupdatenotesheet')->name('memberupdatenotesheet');
        Route::get('memberupdatearalatednamesnote/','customerss\MemberProfileController@memberupdatearalatednamesnote')->name('memberupdatearalatednamesnote');
        Route::get('memberupdatearalatednamessheet/','customerss\MemberProfileController@memberupdatearalatednamessheet')->name('memberupdatearalatednamessheet');

        Route::post('/memberdeleteconversationsheet/{id}','customerss\MemberProfileController@memberdeleteconversationsheet')->name('memberdeleteconversationsheet');
          
    //customer employee-add/edit

     Route::post('/memberupdatecoversationsheet','customerss\MemberEmployeeController@memberupdatecoversationsheets')->name('memberupdatecoversationsheet');
     Route::post('/memberdeletecoversationsheets/{id}','customerss\MemberEmployeeController@memberdeletecoversationsheets')->name('memberdeletecoversationsheets');
     Route::post('/memberagentdeletecoversationsheets/{id}','customerss\MemberAgentController@memberagentdeletecoversationsheets')->name('memberagentdeletecoversationsheets');

     Route::post('/memberupdatenotesheets','customerss\MemberEmployeeController@memberupdatenotesheets')->name('memberupdatenotesheets');
     Route::post('/memberdeletenotesheets/{id}','customerss\MemberEmployeeController@memberdeletenotesheets')->name('member.deletenotesheets');
     Route::post('/memberagentdeletenotesheets/{id}','customerss\MemberAgentController@memberagentdeletenotesheets')->name('member.agentdeletenotesheets');

//customer insurance other

Route::post('/addcoversationsheet_icos','customerss\MemberInsuranceController@addcoversationsheet')->name('member.addcoversationsheet_icos');
Route::post('/updatecoversationsheet_ico','customerss\MemberInsuranceController@updatecoversationsheet2')->name('member.updatecoversationsheet_icos');
Route::post('/deletecoversationsheet_ico1/{id}','customerss\MemberInsuranceController@deletecoversationsheet2')->name('member.deletecoversationsheet_ico1');

//note
        Route::post('/memberupdatenotesheet','customerss\MemberInsuranceController@memberupdatenotesheet')->name('memberupdatenotesheet');
        Route::post('/memberdeletenotesheets/{id}','customerss\MemberInsuranceController@memberdeletenotesheets')->name('memberdeletenotesheets');

       // contact1

        Route::post('/addInsContactInfo1','customerss\MemberInsuranceController@addINSContactInfo1')->name('member.addInsContactInfo1');
        Route::post('/updateInsContactInfo1','customerss\MemberInsuranceController@updateINSContactInfo1')->name('updateInsContactInfo1');
        Route::post('/deleteInsContactInfo1/{id}','customerss\MemberInsuranceController@deleteINSContactInfo1')->name('deleteInsContactInfo1');
        Route::post('/editInsContactInfo1','customerss\MemberInsuranceController@editINSContactInfo1')->name('editInsContactInfo1');

    });
 Route::post('/ajax-action', 'HomeController@handleAjaxAction')->name('ajax-action');
    Route::get('/Membercode','customerss\MemberinquiryController@member_getthecode');
    //Route::post('/addInsContactInfo','admin\AdminInsuranceController@addInsContactInfo')->name('insurance.addInsContactInfo');
   Route::post('/addInsContactInfo',[AdminInsuranceController::class,'addInsContactInfo'])->name('insurance.addInsContactInfo');
    //Route::post('/editInsContactInfo','admin\AdminInsuranceController@editInsContactInfo')->name('editInsContactInfo');
   Route::post('/editInsContactInfo',[AdminInsuranceController::class,'editInsContactInfo'])->name('editInsContactInfo');
   // Route::post('/updateInsContactInfo','admin\AdminInsuranceController@updateInsContactInfo')->name('updateInsContactInfo');
     Route::post('/updateInsContactInfo',[AdminInsuranceController::class,'updateInsContactInfo'])->name('updateInsContactInfo');


    //Route::post('/deleteInsContactInfo/{id}','admin\AdminInsuranceController@deleteInsContactInfo')->name('deleteInsContactInfo');
    Route::post('/deleteInsContactInfo/{id}',[AdminInsuranceController::class,'deleteInsContactInfo'])->name('deleteInsContactInfo');

    //Route::post('/editInsLicenseInfo','admin\AdminInsuranceController@editInsLicenseInfo')->name('editInsLicenseInfo');
    Route::post('/editInsLicenseInfo',[AdminInsuranceController::class,'editInsLicenseInfo'])->name('editInsLicenseInfo');

    //Route::post('/editInsRatingInfo','admin\AdminInsuranceController@editInsRatingInfo')->name('editInsRatingInfo');
    Route::post('/editInsRatingInfo',[AdminInsuranceController::class,'editInsRatingInfo'])->name('editInsRatingInfo');

    //Route::post('/updateInsRatingInfo','admin\AdminInsuranceController@updateInsRatingInfo')->name('updateInsRatingInfo');
    Route::post('/updateInsRatingInfo',[AdminInsuranceController::class,'updateInsRatingInfo'])->name('updateInsRatingInfo');

    //Route::post('/deleteInsRatingInfo/{id}','admin\AdminInsuranceController@deleteInsRatingInfo')->name('deleteInsRatingInfo');
    Route::post('/deleteInsRatingInfo/{id}',[AdminInsuranceController::class,'deleteInsRatingInfo'])->name('deleteInsRatingInfo');

    //Route::post('/deleteInsAppRequirementInfo/{id}','admin\AdminInsuranceController@deleteInsAppRequirementInfo')->name('deleteInsAppRequirementInfo');
    Route::post('/deleteInsAppRequirementInfo/{id}',[AdminInsuranceController::class,'deleteInsAppRequirementInfo'])->name('deleteInsAppRequirementInfo');
    

    //Route::post('/deleteInsLicenseInfo/{id}','admin\AdminInsuranceController@deleteInsLicenseInfo')->name('deleteInsLicenseInfo');
    Route::post('/deleteInsLicenseInfo/{id}',[AdminInsuranceController::class,'deleteInsLicenseInfo'])->name('deleteInsLicenseInfo');


    //Route::get('/Ganesh-Admin/stateNameEditInsurance','admin\AdminInsuranceController@stateNameEditInsurance')->name('stateNameEditInsurance');
    Route::get('/Ganesh-Admin/stateNameEditInsurance',[AdminInsuranceController::class,'stateNameEditInsurance'])->name('stateNameEditInsurance');

    //Route::get('insurance/checkproduct','admin\AdminInsuranceController@checkproduct')->name('insurance.checkproduct');
    Route::get('insurance/checkproduct',[AdminInsuranceController::class,'checkproduct'])->name('insurance.checkproduct');

    //Route::post('/Ganesh-Admin/updateStateInsuranceProduct','admin\AdminInsuranceController@updateStateInsuranceProduct')->name('updateStateInsuranceProduct');
    Route::post('/Ganesh-Admin/updateStateInsuranceProduct',[AdminInsuranceController::class,'updateStateInsuranceProduct'])->name('updateStateInsuranceProduct');

    //Route::post('/addInsRatingInfo','admin\AdminInsuranceController@addInsRatingInfo')->name('insurance.addInsRatingInfo');
    Route::post('/addInsRatingInfo',[AdminInsuranceController::class,'addInsRatingInfo'])->name('insurance.addInsRatingInfo');
   
    //Route::post('/addInsQuestionInfo','admin\AdminInsuranceController@addInsQuestionInfo')->name('insurance.addInsQuestionInfo');
    Route::post('/addInsQuestionInfo',[AdminInsuranceController::class,'addInsQuestionInfo'])->name('insurance.addInsQuestionInfo');

    //Route::post('/addInsTasktodoInfo','admin\AdminInsuranceController@addInsTasktodoInfo')->name('insurance.addInsTasktodoInfo');
    Route::post('/addInsTasktodoInfo',[AdminInsuranceController::class,'addInsTasktodoInfo'])->name('insurance.addInsTasktodoInfo');

    //Route::post('/addInsQuestionInfoup','admin\AdminInsuranceController@addInsQuestionInfoup')->name('insurance.addInsQuestionInfoup');
    Route::post('/addInsQuestionInfoup',[AdminInsuranceController::class,'addInsQuestionInfoup'])->name('insurance.addInsQuestionInfoup');

    //Route::post('/updateInsagreement','admin\AdminInsuranceController@updateInsagreement')->name('updateInsagreement');
    Route::post('/updateInsagreement',[AdminInsuranceController::class,'updateInsagreement'])->name('updateInsagreement');

    //Route::post('/editInsagreement','admin\AdminInsuranceController@editInsagreement')->name('editInsagreement');
    Route::post('/editInsagreement',[AdminInsuranceController::class,'editInsagreement'])->name('editInsagreement');

    //Route::post('/editInsQuestionInfo','admin\AdminInsuranceController@editInsQuestionInfo')->name('editInsQuestionInfo');
    Route::post('/editInsQuestionInfo',[AdminInsuranceController::class,'editInsQuestionInfo'])->name('editInsQuestionInfo');

    //Route::post('/editInsTasktodoInfo','admin\AdminInsuranceController@editInsTasktodoInfo')->name('editInsTasktodoInfo');
    Route::post('/editInsTasktodoInfo',[AdminInsuranceController::class,'editInsTasktodoInfo'])->name('editInsTasktodoInfo');

    //Route::post('/editInsQuestionInfoup','admin\AdminInsuranceController@editInsQuestionInfoup')->name('editInsQuestionInfoup');
    Route::post('/editInsQuestionInfoup',[AdminInsuranceController::class,'editInsQuestionInfoup'])->name('editInsQuestionInfoup');

    //Route::post('/addInsCommissionInfo','admin\AdminInsuranceController@addInsCommissionInfo')->name('insurance.addInsCommissionInfo');
    Route::post('/addInsCommissionInfo',[AdminInsuranceController::class,'addInsCommissionInfo'])->name('insurance.addInsCommissionInfo');

    //Route::post('/addInsCommissionInfowolseler','admin\AdminInsuranceController@addInsCommissionInfowolseler')->name('insurance.addInsCommissionInfowolseler');
    Route::post('/addInsCommissionInfowolseler',[AdminInsuranceController::class,'addInsCommissionInfowolseler'])->name('insurance.addInsCommissionInfowolseler');
    

    

    //Route::post('/editInsCommissionInfo','admin\AdminInsuranceController@editInsCommissionInfo')->name('editInsCommissionInfo');
    Route::post('/editInsCommissionInfo',[AdminInsuranceController::class,'editInsCommissionInfo'])->name('editInsCommissionInfo');

    //Route::post('/editInsBondInfo','admin\AdminInsuranceController@editInsBondInfo')->name('editInsBondInfo');
    Route::post('/editInsBondInfo',[AdminInsuranceController::class,'editInsBondInfo'])->name('editInsBondInfo');

    //Route::post('/editInshealthInfo','admin\AdminInsuranceController@editInshealthInfo')->name('editInshealthInfo');
    Route::post('/editInshealthInfo',[AdminInsuranceController::class,'editInshealthInfo'])->name('editInshealthInfo');

    //Route::post('/addagentInsCommissionInfo','admin\AdminAgentController@addagentInsCommissionInfo')->name('agent.addagentInsCommissionInfo');
    Route::post('/addagentInsCommissionInfo',[AdminAgentController::class,'addagentInsCommissionInfo'])->name('agent.addagentInsCommissionInfo');

    //Route::post('/getcompanyselectsate','admin\AdminAgentController@getcompanyselectsate')->name('agent.getcompanyselectsate');
    Route::post('/getcompanyselectsate',[AdminAgentController::class,'getcompanyselectsate'])->name('agent.getcompanyselectsate');
    

    

    //Route::post('/updateInsQuestionInfo','admin\AdminInsuranceController@updateInsQuestionInfo')->name('updateInsQuestionInfo');
    Route::post('/updateInsQuestionInfo',[AdminInsuranceController::class,'updateInsQuestionInfo'])->name('updateInsQuestionInfo');

    //Route::post('/updateInstasktodoInfo','admin\AdminInsuranceController@updateInstasktodoInfo')->name('updateInstasktodoInfo');
    Route::post('/updateInstasktodoInfo',[AdminInsuranceController::class,'updateInstasktodoInfo'])->name('updateInstasktodoInfo');

    //Route::post('/updateInsQuestionInfoup','admin\AdminInsuranceController@updateInsQuestionInfoup')->name('updateInsQuestionInfoup');
    Route::post('/updateInsQuestionInfoup',[AdminInsuranceController::class,'updateInsQuestionInfoup'])->name('updateInsQuestionInfoup');

    //Route::post('/updateInsCommissionInfo','admin\AdminInsuranceController@updateInsCommissionInfo')->name('updateInsCommissionInfo');
    Route::post('/updateInsCommissionInfo',[AdminInsuranceController::class,'updateInsCommissionInfo'])->name('updateInsCommissionInfo');

    //Route::post('/updateInsBondInfo','admin\AdminInsuranceController@updateInsBondInfo')->name('updateInsBondInfo');
    Route::post('/updateInsBondInfo',[AdminInsuranceController::class,'updateInsBondInfo'])->name('updateInsBondInfo');

    //Route::post('/updateInshelthInfo','admin\AdminInsuranceController@updateInshelthInfo')->name('updateInshelthInfo');
    Route::post('/updateInshelthInfo',[AdminInsuranceController::class,'updateInshelthInfo'])->name('updateInshelthInfo');

    //Route::post('/deleteINSQuestionInfo/{id}','admin\AdminInsuranceController@deleteINSQuestionInfo')->name('deleteINSQuestionInfo');
    Route::post('/deleteINSQuestionInfo/{id}',[AdminInsuranceController::class,'deleteINSQuestionInfo'])->name('deleteINSQuestionInfo');

    //Route::post('/deleteInstasktodoInfo/{id}','admin\AdminInsuranceController@deleteInstasktodoInfo')->name('deleteInstasktodoInfo');
    Route::post('/deleteInstasktodoInfo/{id}',[AdminInsuranceController::class,'deleteInstasktodoInfo'])->name('deleteInstasktodoInfo');

    //Route::post('/deleteInsQuestionInfoup/{id}','admin\AdminInsuranceController@deleteInsQuestionInfoup')->name('deleteInsQuestionInfoup');
    Route::post('/deleteInsQuestionInfoup/{id}',[AdminInsuranceController::class,'deleteInsQuestionInfoup'])->name('deleteInsQuestionInfoup');

    //Route::post('/deleteInsQuestionInfoagreement/{id}','admin\AdminInsuranceController@deleteInsQuestionInfoagreement')->name('deleteInsQuestionInfoagreement');
    Route::post('/deleteInsQuestionInfoagreement/{id}',[AdminInsuranceController::class,'deleteInsQuestionInfoagreement'])->name('deleteInsQuestionInfoagreement');

    //Route::post('/deleteInsCommissionInfo/{id}','admin\AdminInsuranceController@deleteInsCommissionInfo')->name('deleteInsCommissionInfo');
    Route::post('/deleteInsCommissionInfo/{id}',[AdminInsuranceController::class,'deleteInsCommissionInfo'])->name('deleteInsCommissionInfo');

    //Route::post('/addagentanyde','admin\AdminProfileController@addagentanyde')->name('profile.addagentanyde');
    Route::post('/addagentanyde',[AdminProfileController::class,'addagentanyde'])->name('profile.addagentanyde');

    //Route::post('/addContactInsurance','admin\AdminProfileController@addContactInsurance')->name('profile.addContactInsurance');
    Route::post('/addContactInsurance',[AdminProfileController::class,'addContactInsurance'])->name('profile.addContactInsurance');

    //Route::post('/addContactInscheckpofes','admin\AdminProfileController@addContactInscheckpofes')->name('profile.addContactInscheckpofes');
    Route::post('/addContactInscheckpofes',[AdminProfileController::class,'addContactInscheckpofes'])->name('profile.addContactInscheckpofes');
    //Route::post('/addContactInscheckpofes1','admin\AdminProfileController@addContactInscheckpofes1')->name('profile.addContactInscheckpofes1');
   Route::post('/addContactInscheckpofes1',[AdminProfileController::class,'addContactInscheckpofes1'])->name('profile.addContactInscheckpofes1');
   // Route::post('/editInsuranceLicense','admin\AdminProfileController@editInsuranceLicense')->name('editInsuranceLicense');
   Route::post('/editInsuranceLicense',[AdminProfileController::class,'editInsuranceLicense'])->name('editInsuranceLicense');
   //Route::post('/editContactInsurance','admin\AdminProfileController@editContactInsurance')->name('profile.editContactInsurance');
    Route::post('/editContactInsurance',[AdminProfileController::class,'editContactInsurance'])->name('profile.editContactInsurance');
   //Route::post('/adminworkstatuslicen', 'admin\AdminWorkstatusController@adminworkstatuslicen')->name('adminworkstatuslicen.store');
   Route::post('/adminworkstatuslicen', [AdminWorkstatusController::class,'adminworkstatuslicen'])->name('adminworkstatuslicen.store');
   Route::post('/teams', 'admin\VendorController@teams')->name('teams');
    // Route::post('/add-customer','admin\AdminCustomerController@addCustomer')->name('addCustomer');
      Route::post('/add-customer',[AdminCustomerController::class,'addCustomer'])->name('addCustomer');

     //Route::get('adminworkstatus/destroylicense/{id}','admin\AdminWorkstatusController@destroylicense')->name('adminworkstatus.destroylicense');
    Route::get('adminworkstatus/destroylicense/{id}',[AdminWorkstatusController::class,'destroylicense'])->name('adminworkstatus.destroylicense');
     //Route::get('/getAdminlicensedata','admin\AdminWorkstatusController@getbuslicense')->name('getbuslicense');
     Route::get('/getAdminlicensedata',[AdminWorkstatusController::class,'getbuslicense'])->name('getbuslicense');
 //Route::post('/updatingeprolicense','admin\AdminWorkstatusController@updatingeprolicense')->name('adminworkstatus.updatingeprolicense');
  Route::post('/updatingeprolicense',[AdminWorkstatusController::class,'updatingeprolicense'])->name('adminworkstatus.updatingeprolicense');
 //Route::get('/getadminlic','admin\AdminWorkstatusController@getadminlic');
 Route::get('/getadminlic',[AdminWorkstatusController::class,'getadminlic']);
  Route::get('/removeteams','admin\VendorController@removeteams')->name('removeteams');


//Route::get('/getAdminformationdata','admin\AdminWorkstatusController@getformation')->name('getformation');
Route::get('/getAdminformationdata',[AdminWorkstatusController::class,'getformation'])->name('getformation');
//Route::post('/adminworkstatus/update','admin\AdminWorkstatusController@update')->name('adminworkstatus.update');
Route::post('/adminworkstatus/update',[AdminWorkstatusController::class,'update'])->name('adminworkstatus.update');

//Route::post('adminworkstatus/addnewbanking', 'admin\AdminWorkstatusController@addnewbanking')->name('adminworkstatus.addnewbanking');
Route::post('adminworkstatus/addnewbanking', [AdminWorkstatusController::class,'addnewbanking'])->name('adminworkstatus.addnewbanking');
//Route::get('getbankcodenew','admin\AdminWorkstatusController@getbankcodes');
Route::get('getbankcodenew',[AdminWorkstatusController::class,'getbankcodes']);
//Route::get('adminworkstatus/newbankingdelete/{id}','admin\AdminWorkstatusController@newbankingdelete')->name('adminworkstatus.newbankingdelete');
Route::get('adminworkstatus/newbankingdelete/{id}',[AdminWorkstatusController::class,'newbankingdelete'])->name('adminworkstatus.newbankingdelete');
//Route::get('/getAdminnewbank','admin\AdminWorkstatusController@getnewbank');
Route::get('/getAdminnewbank',[AdminWorkstatusController::class,'getnewbank']);
//Route::post('adminworkstatus/updatenewbanking', 'admin\AdminWorkstatusController@updatenewbanking')->name('adminworkstatus.updatenewbanking');
Route::post('adminworkstatus/updatenewbanking', [AdminWorkstatusController::class,'updatenewbanking'])->name('adminworkstatus.updatenewbanking');
//Route::post('adminworkstatus/storefederal', 'admin\AdminWorkstatusController@storefederal')->name('adminworkstatus.storefederal');
Route::post('adminworkstatus/storefederal', [AdminWorkstatusController::class,'storefederal'])->name('adminworkstatus.storefederal');

//workstatus corporation

//Route::get('/workstatus/certireset', ['as' => 'pcerti.reset', 'uses' => 'admin\AdminWorkstatusController@resetcerti']);
Route::get('/workstatus/certireset', [AdminWorkstatusController::class,'resetcerti'])->name('pcerti.reset');
//Route::post('Ganesh-Admin/workstatus/getpagreementsviewsnewadd','admin\AdminWorkstatusController@getagreementsviewsnewadd')->name('getpagreementsviewsnewadd');
Route::post('Ganesh-Admin/workstatus/getpagreementsviewsnewadd',[AdminWorkstatusController::class,'getagreementsviewsnewadd'])->name('getpagreementsviewsnewadd');
//Route::post('/getpagreementsviews','admin\AdminWorkstatusController@getagreementsviews')->name('getpagreementsviews');
Route::post('/getpagreementsviews',[AdminWorkstatusController::class,'getagreementsviews'])->name('getpagreementsviews');
//Route::post('/insertcertificate', 'admin\AdminWorkstatusController@insertpData')->name('insert.certificate.pdata');
Route::post('/insertcertificate', [AdminWorkstatusController::class,'insertpData'])->name('insert.certificate.pdata');
//Route::post('/add-certificate', 'admin\AdminWorkstatusController@CertificateAdd')->name('CertificateAdd');
Route::post('/add-certificate', [AdminWorkstatusController::class,'CertificateAdd'])->name('CertificateAdd');

//Route::get('/certificates/{certi_id}', 'admin\AdminWorkstatusController@delete')->name('CertificateDelete');
Route::get('/certificates/{certi_id}', [AdminWorkstatusController::class,'delete'])->name('CertificateDelete');

//Route::get('/deletetranstype/{id}', 'admin\AdminWorkstatusController@deletetranstype')->name('deletetranstype');
Route::get('/deletetranstype/{id}', [AdminWorkstatusController::class,'deletetranstype'])->name('deletetranstype');
//Route::post('/storetranstype', 'admin\AdminWorkstatusController@storetranstype')->name('storetranstype');
Route::post('/storetranstype', [AdminWorkstatusController::class,''])->name('storetranstype');
/* Route::post('/storeminutes', 'admin\AdminWorkstatusController@storeminutes')->name('storeminutes');
 */
//Route::post('/updatetranstype/{id}', 'admin\AdminWorkstatusController@updatetranstype')->name('updatetranstype');
Route::post('/updatetranstype/{id}',[AdminWorkstatusController::class,'updatetranstype'])->name('updatetranstype');
//Route::get('/gettranstypedata','admin\AdminWorkstatusController@gettranstype');
Route::get('/gettranstypedata',[AdminWorkstatusController::class,'gettranstype']);

//Route::post('Ganesh-Admin/workstatus/getagreementsviewsnewadd','admin\AdminWorkstatusController@getagreementsviewsnewadd')->name('getagreementsviewsnewadd');
Route::post('Ganesh-Admin/workstatus/getagreementsviewsnewadd',[AdminWorkstatusController::class,'getagreementsviewsnewadd'])->name('getagreementsviewsnewadd');
//Route::get('/get-shareholder-admindata', 'admin\AdminWorkstatusController@getShareholderData')->name('shareholder.admindata');
Route::get('/get-shareholder-admindata',[AdminWorkstatusController::class,'getShareholderData'] )->name('shareholder.admindata');

//Route::get('/gettransferdata','admin\AdminWorkstatusController@gettransferdata');
Route::get('/gettransferdata',[AdminWorkstatusController::class,'gettransferdata']);

//Route::post('/add-fromto-trans', 'admin\AdminWorkstatusController@addfromtotrans')->name('fromto.add');
//Route::post('/delete-fromto-trans', 'admin\AdminWorkstatusController@deleteaddfromtotrans')->name('fromto.delete');
//Route::post('/get-fromto-trans', 'admin\AdminWorkstatusController@getfromtoName')->name('fromto.get');
//Route::post('/update-fromto-trans',  'admin\AdminWorkstatusController@updatefromto')->name('fromto-trans');

Route::post('/add-fromto-trans', [AdminWorkstatusController::class,'addfromtotrans'])->name('fromto.add');
Route::post('/delete-fromto-trans', [AdminWorkstatusController::class,'deleteaddfromtotrans'])->name('fromto.delete');
Route::post('/get-fromto-trans', [AdminWorkstatusController::class,'getfromtoName'])->name('fromto.get');
Route::post('/update-fromto-trans',  [AdminWorkstatusController::class,'updatefromto'])->name('fromto-trans');
//minutes
//Route::post('/storeminutes', 'admin\AdminWorkstatusController@storeminutes')->name('storeminutes');
Route::post('/storeminutes', [AdminWorkstatusController::class,'storeminutes'])->name('storeminutes');
//Route::get('/getMinutesdata','admin\AdminWorkstatusController@getMinutes');
Route::get('/getMinutesdata',[AdminWorkstatusController::class,'getMinutes']);
//Route::get('/getaggrementminutess','admin\AdminWorkstatusController@getaggrementminutess');
Route::get('/getaggrementminutess',[AdminWorkstatusController::class,'getaggrementminutess']);
//Route::get('/getaggrementminutes','admin\AdminWorkstatusController@getaggrementminutes');
Route::get('/getaggrementminutes',[AdminWorkstatusController::class,'getaggrementminutes']);
//Route::get('/getpaggrementmindata','admin\AdminWorkstatusController@getaggrementmindata');
Route::get('/getpaggrementmindata',[AdminWorkstatusController::class,'getaggrementmindata']);
//docs

//Route::post('Ganesh-Admin/workstatus/updatedocument',['as'=>'adminworkstatus.updatedocument','uses'=>'admin\AdminWorkstatusController@updatedocument']);
Route::post('Ganesh-Admin/workstatus/updatedocument',[AdminWorkstatusController::class,'updatedocument'])->name('adminworkstatus.updatedocument');

//Route::get('/getaggrementtypedoc','admin\AdminWorkstatusController@getaggrementtypedoc');
Route::get('/getaggrementtypedoc',[AdminWorkstatusController::class,'getaggrementtypedoc']);
//Route::get('destroydocument/{id}', 'admin\AdminWorkstatusController@destroyadmindocument')->name('adminworkstatus.destroydocument');
Route::get('destroydocument/{id}', [AdminWorkstatusController::class,'destroyadmindocument'])->name('adminworkstatus.destroydocument');
//Route::get('/getpaggrementdocdata','admin\AdminWorkstatusController@getaggrementdocdata');
Route::get('/getpaggrementdocdata',[AdminWorkstatusController::class,'getaggrementdocdata']);
//Route::get('/getaggrementdocdatas','admin\AdminWorkstatusController@getaggrementdocdatas');
Route::get('/getaggrementdocdatas',[AdminWorkstatusController::class,'getaggrementdocdatas']);
//Route::get('/getaggrementtypedocs','admin\AdminWorkstatusController@getaggrementtypedocs');
Route::get('/getaggrementtypedocs',[AdminWorkstatusController::class,'getaggrementtypedocs']);

//Route::post('/storeminutes', 'admin\AdminWorkstatusController@storeminutes')->name('storeminutes');
Route::post('/storeminutes', [AdminWorkstatusController::class,'storeminutes'])->name('storeminutes');
//Route::post('/updateminutes/{id}', 'admin\AdminWorkstatusController@updateminutes')->name('updateminutes');
Route::post('/updateminutes/{id}',[AdminWorkstatusController::class,'updateminutes'])->name('updateminutes');
//Route::get('/deleteminutes/{id}', 'admin\AdminWorkstatusController@deleteminutes')->name('deleteminutes');
Route::get('/deleteminutes/{id}', [AdminWorkstatusController::class,'deleteminutes'])->name('deleteminutes');

//Route::post('adminworkstatus/storefederal', 'admin\AdminWorkstatusController@storefederal')->name('adminworkstatus.storefederal');
Route::post('adminworkstatus/storefederal', [AdminWorkstatusController::class,'storefederal'])->name('adminworkstatus.storefederal');
//Route::post('adminworkstatus/updatetaxation', 'admin\AdminWorkstatusController@updatetaxation')->name('adminworkstatus.updatetaxation');
Route::post('adminworkstatus/updatetaxation', [AdminWorkstatusController::class,'updatetaxation'])->name('adminworkstatus.updatetaxation');
    //Route::post('/editcoversationsheet','admin\AdminEmployeeController@editcoversationsheet')->name('editcoversationsheet');
    Route::post('/editcoversationsheet',[AdminEmployeeController::class,'editcoversationsheet'])->name('editcoversationsheet');
   
    //Route::post('/deletecoversationsheet/{id}','admin\AdminEmployeeController@deletecoversationsheet')->name('deletecoversationsheet');
   Route::post('/deletecoversationsheet/{id}',[AdminEmployeeController::class,'deletecoversationsheet'])->name('deletecoversationsheet');
    //Route::post('/deletecoversationsheetemp/{id}','admin\AdminEmployeeController@deletecoversationsheetemp')->name('deletecoversationsheetemp');
      Route::post('/deletecoversationsheetemp/{id}',[AdminEmployeeController::class,'deletecoversationsheetemp'])->name('deletecoversationsheetemp');

    //Route::get('adminworkstatus/destroyfedtax/{id}', 'admin\AdminWorkstatusController@destroyfedtax')->name('adminworkstatus.destroyfedtax');
    Route::get('adminworkstatus/destroyfedtax/{id}', [AdminWorkstatusController::class,'destroyfedtax'])->name('adminworkstatus.destroyfedtax');
    //Route::get('/getAdmintaxtiondata','admin\AdminWorkstatusController@gettaxation');
        Route::get('/getAdmintaxtiondata',[AdminWorkstatusController::class,'gettaxation']);

    //Route::post('workstatus/addtaxation', 'admin\AdminWorkstatusController@addtaxation')->name('workstatus.addtaxation');
    Route::post('workstatus/addtaxation', [AdminWorkstatusController::class,'addtaxation'])->name('workstatus.addtaxation');

    //Route::get('/getadminClienttaxationdata','admin\AdminWorkstatusController@getadminclienttaxation');
   Route::get('/getadminClienttaxationdata',[AdminWorkstatusController::class,'getadminclienttaxation']);

    //Route::post('workstatus/updateworktaxation', 'admin\AdminWorkstatusController@updateworktaxation')->name('adminworkstatus.updateworktaxation');
    Route::post('workstatus/updateworktaxation', [AdminWorkstatusController::class,'updateworktaxation'])->name('adminworkstatus.updateworktaxation');

    //Route::get('workstatus/destroytaxation/{id}', 'admin\AdminWorkstatusController@destroytaxation')->name('adminworkstatus.destroytaxation');
    Route::get('workstatus/destroytaxation/{id}', [AdminWorkstatusController::class,'destroytaxation'])->name('adminworkstatus.destroytaxation');

    //Route::post('/add-admincustomer-product','admin\AdminCustomerController@addCustomerproduct')->name('admin.addCustomerproduct');
    Route::post('/add-admincustomer-product',[AdminCustomerController::class,'addCustomerproduct'])->name('admin.addCustomerproduct');

    //Route::post('/add-customer-comm-product','admin\AdminCustomerController@addCustomercommproduct')->name('addCustomercommproduct');
    Route::post('/add-customer-comm-product',[AdminCustomerController::class,'addCustomercommproduct'])->name('addCustomercommproduct');
    //Route::post('/add-customer-comm-industry','admin\AdminCustomerController@addCustomercommindustry')->name('addCustomercommindustry');
    Route::post('/add-customer-comm-industry',[AdminCustomerController::class,'addCustomercommindustry'])->name('addCustomercommindustry');

    //Route::post('/edit-customer-comm-industry','admin\AdminCustomerController@editCustomercommindustry')->name('editCustomercommindustry');
    Route::post('/edit-customer-comm-industry',[AdminCustomerController::class,'editCustomercommindustry'])->name('editCustomercommindustry');

    //Route::post('/renew-customer-comm-industry','admin\AdminCustomerController@renewCustomercommindustry')->name('renewCustomercommindustry');
    Route::post('/renew-customer-comm-industry',[AdminCustomerController::class,'renewCustomercommindustry'])->name('renewCustomercommindustry');

    //Route::post('/add-customer-personal-industry','admin\AdminCustomerController@addCustomerpersonalindustry')->name('addCustomerpersonalindustry');
  Route::post('/add-customer-personal-industry',[AdminCustomerController::class,'addCustomerpersonalindustry'])->name('addCustomerpersonalindustry');
   // Route::post('/edit-customer-personal-industry','admin\AdminCustomerController@editCustomerpersonalindustry')->name('editCustomerpersonalindustry');
      Route::post('/edit-customer-personal-industry',[AdminCustomerController::class,'editCustomerpersonalindustry'])->name('editCustomerpersonalindustry');
   //Route::post('/renew-customer-personal-industry','admin\AdminCustomerController@renewCustomerpersonalindustry')->name('renewCustomerpersonalindustry');
   Route::post('/renew-customer-personal-industry',[AdminCustomerController::class,'renewCustomerpersonalindustry'])->name('renewCustomerpersonalindustry');
    //bond  addCustomercommhealth
        //Route::post('/add-customer-comm-bond','admin\AdminCustomerController@addCustomercommbond')->name('addCustomercommbond');
       Route::post('/add-customer-comm-bond',[AdminCustomerController::class,'addCustomercommbond'])->name('addCustomercommbond');
        //Route::post('/update-customer-comm-bond', 'admin\AdminCustomerController@updateCustomercommbond')->name('updateCustomercommbond');
        Route::post('/update-customer-comm-bond', [AdminCustomerController::class,'updateCustomercommbond'])->name('updateCustomercommbond');

        //Route::post('/edit-customer-comm-bond','admin\AdminCustomerController@editCustomercommbond')->name('editCustomercommbond');
         Route::post('/edit-customer-comm-bond',[AdminCustomerController::class,'editCustomercommbond'])->name('editCustomercommbond');
        //Route::post('/add-customer-bond','admin\AdminCustomerController@addCustomerbond')->name('addCustomerbond');
        Route::post('/add-customer-bond',[AdminCustomerController::class,'addCustomerbond'])->name('addCustomerbond');
        //Route::post('/editcommbond','admin\AdminCustomerController@editcommbond')->name('editcommbond');
        Route::post('/editcommbond',[AdminCustomerController::class,'editcommbond'])->name('editcommbond');
        //Route::post('/deletebondtype','admin\AdminCustomerController@deletebondtype')->name('deletebondtype');
        Route::post('/deletebondtype',[AdminCustomerController::class,'deletebondtype'])->name('deletebondtype');
        //Route::post('/edit-customer-bond','admin\AdminCustomerController@editCustomercommbond')->name('editCustomercommbond');
        Route::post('/edit-customer-bond',[AdminCustomerController::class,'editCustomercommbond'])->name('editCustomercommbond');
        //Route::post('/renew-customer-bond','admin\AdminCustomerController@renewCustomercommbond')->name('renewCustomercommbond');
        Route::post('/renew-customer-bond',[AdminCustomerController::class,'renewCustomercommbond'])->name('renewCustomercommbond');

        //Health
        //Route::get('/get-health-products', 'admin\AdminCustomerController@getHealthProducts')->name('get.health.products');
       Route::get('/get-health-products', [AdminCustomerController::class,'getHealthProducts'])->name('get.health.products');
        //Route::post('/add-customer-comm-health','admin\AdminCustomerController@addCustomercommhealth')->name('addCustomercommhealth');
       Route::post('/add-customer-comm-health',[AdminCustomerController::class,'addCustomercommhealth'])->name('addCustomercommhealth');
       // Route::post('/add-customer-health','admin\AdminCustomerController@addCustomerhealth')->name('addCustomerhealth');
        Route::post('/add-customer-health',[AdminCustomerController::class,'addCustomerhealth'])->name('addCustomerhealth');
      // Route::post('/editcommhealth','admin\AdminCustomerController@editcommhealth')->name('editcommhealth');
      Route::post('/editcommhealth',[AdminCustomerController::class,'editcommhealth'])->name('editcommhealth'); 
      //Route::post('/deletehealthtype','admin\AdminCustomerController@deletehealthtype')->name('deletehealthtype');
     Route::post('/deletehealthtype',[AdminCustomerController::class,'deletehealthtype'])->name('deletehealthtype');
      //Route::post('/edit-customer-health','admin\AdminCustomerController@editCustomercommhealth')->name('editCustomercommhealth');
       Route::post('/edit-customer-health',[AdminCustomerController::class,'editCustomercommhealth'])->name('editCustomercommhealth'); 
     // Route::post('/renew-customer-health','admin\AdminCustomerController@renewCustomercommhealth')->name('renewCustomercommhealth');
         Route::post('/renew-customer-health',[AdminCustomerController::class,'renewCustomercommhealth'])->name('renewCustomercommhealth');
       // Route::post('/delete-health-industry', 'admin\AdminCustomerController@deletehealth')->name('delete.health');
        Route::post('/delete-health-industry', [AdminCustomerController::class,'deletehealth'])->name('delete.health');

        Route::post('/delete-emphealth-industry', 'employee\AdminCustomerController@deletehealth')->name('empdelete.health');
        Route::get('/get-emphealth-products', 'employee\AdminCustomerController@getHealthProducts')->name('get.emphealth.products');
        Route::post('/editeInshealthInfo','employee\EmployeeInsuranceController@editInshealthInfo')->name('editeInshealthInfo');
        Route::post('/updateeInshelthInfo','employee\EmployeeInsuranceController@updateInshelthInfo')->name('updateeInshelthInfo');
        Route::post('/deleteeInsurancehelth/{id}','employee\EmployeeInsuranceController@deleteInsurancehelth')->name('deleteeInsurancehelth');

        //Life
       // Route::get('/get-life-products', 'admin\AdminCustomerController@getLifeProducts')->name('get.life.products');
         Route::get('/get-life-products', [AdminCustomerController::class,'getLifeProducts'])->name('get.life.products');
      // Route::post('/add-customer-comm-life','admin\AdminCustomerController@addCustomercommlife')->name('addCustomercommlife');
         Route::post('/add-customer-comm-life',[AdminCustomerController::class,'addCustomercommlife'])->name('addCustomercommlife');
      //Route::post('/delete-life-industry', 'admin\AdminCustomerController@deletelife')->name('delete.life');
       Route::post('/delete-life-industry', [AdminCustomerController::class,'deletelife'])->name('delete.life');
      //Route::post('/add-customer-life','admin\AdminCustomerController@addCustomerlife')->name('addCustomerlife');
      Route::post('/add-customer-life',[AdminCustomerController::class,'addCustomerlife'])->name('addCustomerlife'); 
      //Route::post('/deletelifetype','admin\AdminCustomerController@deletelifetype')->name('deletelifetype');
       Route::post('/deletelifetype',[AdminCustomerController::class,'deletelifetype'])->name('deletelifetype');
      //Route::post('/editcommlife','admin\AdminCustomerController@editcommlife')->name('editcommlife');
      Route::post('/editcommlife',[AdminCustomerController::class,'editcommlife'])->name('editcommlife');
      //Route::post('/editcommannuity','admin\AdminCustomerController@editcommannuity')->name('editcommannuity');
      Route::post('/editcommannuity',[AdminCustomerController::class,'editcommannuity'])->name('editcommannuity');

      //Route::post('/edit-customer-life','admin\AdminCustomerController@editCustomercommlife')->name('editCustomercommlife');
       Route::post('/edit-customer-life',[AdminCustomerController::class,'editCustomercommlife'])->name('editCustomercommlife'); 
      //Route::post('/renew-customer-life','admin\AdminCustomerController@renewCustomercommlife')->name('renewCustomercommlife');
     Route::post('/renew-customer-life',[AdminCustomerController::class,'renewCustomercommlife'])->name('renewCustomercommlife');

        //Route::post('/deleteannuitytype','admin\AdminCustomerController@deleteannuitytype')->name('deleteannuitytype');
         Route::post('/deleteannuitytype',[AdminCustomerController::class,'deleteannuitytype'])->name('deleteannuitytype');
        //Route::post('/renew-customer-annuity','admin\AdminCustomerController@renewCustomercommannuity')->name('renewCustomercommannuity');
        Route::post('/renew-customer-annuity',[AdminCustomerController::class,'renewCustomercommannuity'])->name('renewCustomercommannuity');
        //Route::post('/edit-customer-annuity','admin\AdminCustomerController@editCustomercommannuity')->name('editCustomercommannuity');
       Route::post('/edit-customer-annuity',[AdminCustomerController::class,'editCustomercommannuity'])->name('editCustomercommannuity');
        //Route::post('/deleteInsurancelife/{id}','admin\AdminInsuranceController@deleteInsurancelife')->name('deleteInsurancelife');
        Route::post('/deleteInsurancelife/{id}',[AdminInsuranceController::class,'deleteInsurancelife'])->name('deleteInsurancelife');
        //Route::post('/editInslifeInfo','admin\AdminInsuranceController@editInslifeInfo')->name('editInslifeInfo');
         Route::post('/editInslifeInfo',[AdminInsuranceController::class,'editInslifeInfo'])->name('editInslifeInfo');
        //Route::post('/updateInslifeInfo','admin\AdminInsuranceController@updateInslifeInfo')->name('updateInslifeInfo');
        Route::post('/updateInslifeInfo',[AdminInsuranceController::class,'updateInslifeInfo'])->name('updateInslifeInfo');



        //Annuity
         

        //Route::get('/get-health-anuity', 'admin\AdminCustomerController@getanuity')->name('get.health.anuity');
        Route::get('/get-health-anuity', [AdminCustomerController::class,'getanuity'])->name('get.health.anuity');
        //Route::get('/get-annuity-products', 'admin\AdminCustomerController@getAnnuityProducts')->name('get.annuity.products');
       Route::get('/get-annuity-products', [AdminCustomerController::class,'getAnnuityProducts'])->name('get.annuity.products');
        //Route::post('/add-customer-comm-annuity','admin\AdminCustomerController@addCustomercommannuity')->name('addCustomercommannuity');
       Route::post('/add-customer-comm-annuity',[AdminCustomerController::class,'addCustomercommannuity'])->name('addCustomercommannuity');
        //Route::post('/delete-annuity-industry', 'admin\AdminCustomerController@deleteannuity')->name('delete.annuity');
        Route::post('/delete-annuity-industry', [AdminCustomerController::class,'deleteannuity'])->name('delete.annuity');

        //Route::post('/editInsannuityInfo','admin\AdminInsuranceController@editInsannuityInfo')->name('editInsannuityInfo');
       Route::post('/editInsannuityInfo',[AdminInsuranceController::class,'editInsannuityInfo'])->name('editInsannuityInfo');
        //Route::post('/updateInsannuityInfo','admin\AdminInsuranceController@updateInsannuityInfo')->name('updateInsannuityInfo');
        Route::post('/updateInsannuityInfo',[AdminInsuranceController::class,'updateInsannuityInfo'])->name('updateInsannuityInfo');
        //Route::post('/deleteInsuranceannuity/{id}','admin\AdminInsuranceController@deleteInsuranceannuity')->name('deleteInsuranceannuity');
      Route::post('/deleteInsuranceannuity/{id}',[AdminInsuranceController::class,'deleteInsuranceannuity'])->name('deleteInsuranceannuity');
        /*  Route::post('/add-customer-comm-health','admin\AdminCustomerController@addCustomercommhealth')->name('addCustomercommhealth');
        Route::post('/add-customer-health','admin\AdminCustomerController@addCustomerhealth')->name('addCustomerhealth');
        Route::post('/editcommhealth','admin\AdminCustomerController@editcommhealth')->name('editcommhealth');
        Route::post('/deletehealthtype','admin\AdminCustomerController@deletehealthtype')->name('deletehealthtype');
        Route::post('/edit-customer-health','admin\AdminCustomerController@editCustomercommhealth')->name('editCustomercommhealth');
        Route::post('/renew-customer-health','admin\AdminCustomerController@renewCustomercommhealth')->name('renewCustomercommhealth'); */


        //Route::get('/deletebond', ['as' => 'bond.deleteinsurance', 'uses' => 'admin\AdminCustomerController@deletebond']);
        //Route::post('/delete-bond-industry', 'admin\AdminCustomerController@deletebond')->name('delete.bond');
        Route::post('/delete-bond-industry', [AdminCustomerController::class,'deletebond'])->name('delete.bond');

        Route::post('/add-empcustomer-comm-product','employee\AdminCustomerController@addCustomercommproduct')->name('empaddCustomercommproduct');
        Route::post('/add-empcustomer-comm-industry','employee\AdminCustomerController@addCustomercommindustry')->name('empaddCustomercommindustry');
        Route::post('/edit-empcustomer-comm-industry','employee\AdminCustomerController@editCustomercommindustry')->name('empeditCustomercommindustry');
        Route::post('/renew-empcustomer-comm-industry','employee\AdminCustomerController@renewCustomercommindustry')->name('emprenewCustomercommindustry');

        Route::post('/add-empcustomer-comm-bond','employee\AdminCustomerController@addCustomercommbond')->name('empaddCustomercommbond');
        //Route::get('/deletebond', ['as' => 'bond.deleteinsurance', 'uses' => 'employee\AdminCustomerController@deletebond']);
        Route::post('/delete-empbond-industry', 'employee\AdminCustomerController@deletebond')->name('empdelete.bond');

        //emp Life
        Route::get('/get-life-eproducts', 'employee\AdminCustomerController@getLifeProducts')->name('get.life.eproducts');
        Route::post('/add-ecustomer-comm-life','employee\AdminCustomerController@addCustomercommlife')->name('addeCustomercommlife');
        Route::post('/delete-life-eindustry', 'employee\AdminCustomerController@deletelife')->name('edelete.life');
        Route::post('/add-ecustomer-life','employee\AdminCustomerController@addCustomerlife')->name('addeCustomerlife');
        Route::post('/add-ecustomer-annuity','employee\AdminCustomerController@addCustomerannuity')->name('addeCustomerannuity');
        Route::post('/deleteelifetype','employee\AdminCustomerController@deletelifetype')->name('deleteelifetype');
        Route::post('/deleteeannuitytype','employee\AdminCustomerController@deleteannuitytype')->name('deleteeannuitytype');
        Route::post('/editecommlife','employee\AdminCustomerController@editcommlife')->name('editecommlife');
        Route::post('/edit-ecustomer-life','employee\AdminCustomerController@editCustomercommlife')->name('editeCustomercommlife');
         Route::post('/edit-ecustomer-annuity','employee\AdminCustomerController@editCustomercommannuity')->name('editeCustomercommannuity');
 
        Route::post('/renew-ecustomer-life','employee\AdminCustomerController@renewCustomercommlife')->name('reneweCustomercommlife');
         Route::post('/editecommannuity','employee\AdminCustomerController@editcommannuity')->name('editecommannuity');
         Route::post('/renew-ecustomer-annuity','employee\AdminCustomerController@renewCustomercommannuity')->name('reneweCustomercommannuity');

        Route::post('/deleteeInsurancelife/{id}','employee\EmployeeInsuranceController@deleteInsurancelife')->name('deleteeInsurancelife');
        Route::post('/editeInslifeInfo','employee\EmployeeInsuranceController@editInslifeInfo')->name('editeInslifeInfo');
        Route::post('/updateeInslifeInfo','employee\EmployeeInsuranceController@updateInslifeInfo')->name('updateeInslifeInfo');


        //emp Bond

        Route::post('/add-customer-empbond','employee\AdminCustomerController@addCustomerbond')->name('empaddCustomerbond');
        Route::post('/empdeletebondtype','employee\AdminCustomerController@deletebondtype')->name('empdeletebondtype');
        Route::post('/edit-empcustomer-bond','employee\AdminCustomerController@editCustomercommbond')->name('empeditCustomercommbond');
        Route::post('/empeditcommbond','employee\AdminCustomerController@editcommbond')->name('empeditcommbond');
        Route::post('/renew-empcustomer-bond','employee\AdminCustomerController@renewCustomercommbond')->name('emprenewCustomercommbond');

        /* emp health */

        Route::get('/get-emphealth-products', 'employee\AdminCustomerController@getHealthProducts')->name('get.emphealth.products');
        Route::post('/add-customer-comm-emphealth','employee\AdminCustomerController@addCustomercommhealth')->name('empaddCustomercommhealth');
        Route::post('/add-customer-emphealth','employee\AdminCustomerController@addCustomerhealth')->name('empaddCustomerhealth');
        Route::post('/empeditcommhealth','employee\AdminCustomerController@editcommhealth')->name('empeditcommhealth');
        Route::post('/empdeletehealthtype','employee\AdminCustomerController@deletehealthtype')->name('empdeletehealthtype');
        Route::post('/empedit-customer-health','employee\AdminCustomerController@editCustomercommhealth')->name('empeditCustomercommhealth');
        Route::post('/emprenew-customer-health','employee\AdminCustomerController@renewCustomercommhealth')->name('emprenewCustomercommhealth');
   
        //Route::post('/editcomm','admin\AdminCustomerController@editcomm')->name('editcomm');
        Route::post('/editcomm',[AdminCustomerController::class,'editcomm'])->name('editcomm');
        //Route::post('/editfinancedata','admin\AdminCustomerController@editfinancedata')->name('editfinancedata');
        Route::post('/editfinancedata',[AdminCustomerController::class,'editfinancedata'])->name('editfinancedata');
        //Route::post('/deletefinnins','admin\AdminCustomerController@deletefinnins')->name('deletefinnins');
         Route::post('/deletefinnins',[AdminCustomerController::class,'deletefinnins'])->name('deletefinnins');
        //Route::post('/addfinance-data','admin\AdminCustomerController@addfinancedata')->name('addfinancedata');
        Route::post('/addfinance-data',[AdminCustomerController::class,'addfinancedata'])->name('addfinancedata');
        //Route::post('/editfinance','admin\AdminCustomerController@editfinance')->name('editfinance');
        Route::post('/editfinance',[AdminCustomerController::class,'editfinance'])->name('editfinance');

        //Route::post('/editpersonal','admin\AdminCustomerController@editpersonal')->name('editpersonal');
         Route::post('/editpersonal',[AdminCustomerController::class,'editpersonal'])->name('editpersonal');

      // Route::post('/deleteproductypeadmin','admin\AdminCustomerController@deleteproductype')->name('deleteproductypeadmin');
         Route::post('/deleteproductypeadmin',[AdminCustomerController::class,'deleteproductype'])->name('deleteproductypeadmin');

       Route::post('/deleteproductypeemp','employee\AdminCustomerController@deleteproductype')->name('deleteproductypeemp');
       
       //Route::post('/editMemberContactInfo','admin\AdminCustomerController@editMemberContactInfo')->name('editMemberContactInfo');
      Route::post('/editMemberContactInfo',[AdminCustomerController::class,'editMemberContactInfo'])->name('editMemberContactInfo');
       //Route::post('/deletecommtype','admin\AdminCustomerController@deletecommtype')->name('deletecommtype');
        Route::post('/deletecommtype',[AdminCustomerController::class,'deletecommtype'])->name('deletecommtype');

       //Route::post('/deletepersonaltype','admin\AdminCustomerController@deletepersonaltype')->name('deletepersonaltype');
       Route::post('/deletepersonaltype',[AdminCustomerController::class,'deletepersonaltype'])->name('deletepersonaltype');

       Route::get('employee/employeegetcountycod','employee\EmployeeProfileController@getcountycode2emp');
       Route::post('/empdeletecommtype','employee\AdminCustomerController@deletecommtype')->name('empdeletecommtype');

       Route::post('/empsaveInsuranceBond','employee\EmployeeInsuranceController@employeesaveInsuranceBond')->name('employee.insurance.bond.save');


       Route::post('/empeditFormInfo','employee\FormsController@empeditFormInfo')->name('empeditFormInfo');

        Route::post('/empformUpdate','employee\FormsController@empformUpdate')->name('empformUpdate');
        
        //Route::post('/addInsLicenseInfoagreem','admin\AdminInsuranceController@addInsLicenseInfoagreem')->name('insurance.addInsLicenseInfoagreem');
        Route::post('/addInsLicenseInfoagreem',[AdminInsuranceController::class,'addInsLicenseInfoagreem'])->name('insurance.addInsLicenseInfoagreem');
     Route::post('/addnotesrelatedinlice1','employee\AdminAgentController@addnotesrelatedinlice1')->name('addnotesrelatedinlice1');
      Route::post('/insurancelidestroy1/{id}','employee\AdminAgentController@insurancelidestroy1')->name('insurancelidestroy1');
     //Route::post('/editcoversationsheetinli','admin\AdminEmployeeController@editcoversationsheetinli')->name('editcoversationsheetinli');
     Route::post('/editcoversationsheetinli',[AdminEmployeeController::class,'editcoversationsheetinli'])->name('editcoversationsheetinli');

     Route::post('employee/empaddcoversationsheet','HomeController@empaddcoversationsheet')->name('employee.empaddcoversationsheet');

      Route::post('/empaddcoversationsheetemp','employee\BankController@addcoversationsheet')->name('empaddcoversationsheetemp');

     Route::post('/updatecoversationsheetedit1','employee\AdminAgentController@updatecoversationsheetedit1')->name('updatecoversationsheetedit1');
     
     Route::post('/editcoversationsheetinliagent','HomeController@editcoversationsheetinliagent')->name('editcoversationsheetinliagent');

     Route::post('/editcoversationsheetinliagreement','HomeController@editcoversationsheetinliagreement')->name('editcoversationsheetinliagreement');

     Route::post('/relatednames','HomeController@relatednames')->name('relatednames');
    // Route::post('/editnotesheet','admin\AdminEmployeeController@editnotesheet')->name('editnotesheet');
     Route::post('/editnotesheet',[AdminEmployeeController::class,'editnotesheet'])->name('editnotesheet');  
    Route::get('/Contactcode','admin\AdminFrontQuoteController@getthecode');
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

   Route::get('/getAggreCounty','admin\AggrementController@getAggreCounty');

   //training  
   Route::get('/geteTrainingdataemp','employee\EmployeeProfileController@geteTrainingdataemp');
   Route::post('employee/eupdatetraining', 'employee\EmployeeProfileController@eupdatetraining')->name('employee.eupdatetraining');
   //Route::get('/getusertype','admin\RulesController@getusertype');
   Route::get('/getusertype',[RulesController::class,'getusertype']);
   Route::get('/type-profession', 'admin\AdminProfileController@getTypeProfession')->name('type.professional');
   //Route::get('/type-professions', 'admin\AdminWorkstatusController@getTypeProfession')->name('type.professionall');
   Route::get('/type-professions', [AdminWorkstatusController::class,'getTypeProfession'])->name('type.professionall');
   Route::get('/edit-profession', 'admin\AdminProfileController@editTypeProfession')->name('edit.profesional');
    Route::post('/updateprolic', 'admin\AdminProfileController@updateprolic')->name('adminprofile.updateprolic');
    Route::get('/faderal','admin\AdminProfileController@getfaderal');

    Route::get('/getfaderalsss','admin\AdminProfileController@getfaderalss');

    Route::post('Ganesh-Admin/adminprofile/getfederaldata',['as'=>'adminprofile.getfederaldata','uses'=>'admin\AdminProfileController@getfederaldata']);
    Route::get('/getforms','admin\AdminProfileController@getformss');

    //Route::get('/year-origin', 'admin\AdminWorkstatusController@getYearOrigin')->name('year.origin');
  Route::get('/year-origin', [AdminWorkstatusController::class,'getYearOrigin'])->name('year.origin');
    //Route::get('/stateyear-origin', 'admin\AdminWorkstatusController@getstateYearOrigin')->name('stateyear.origin');
    Route::get('/stateyear-origin', [AdminWorkstatusController::class,'getstateYearOrigin'])->name('stateyear.origin');
    //Route::get('/get-bonds-by-state', 'admin\AdminQuoteController@getBondsByState');
    Route::get('/get-bonds-by-state', [AdminQuoteController::class,'getBondsByState']);

    //Route::get('/get-type', 'admin\AdminQuoteController@getType')->name('get.type');
    Route::get('/get-type', [AdminQuoteController::class,'getType'])->name('get.type');

    //Route::get('/get-client', 'admin\AdminQuoteController@getClient')->name('get.client_name');
     Route::get('/get-client', [AdminQuoteController::class,'getClient'])->name('get.client_name');
    //Route::get('workstatus/destroystatetax/{id}', 'admin\AdminWorkstatusController@destroystatetax')->name('workstatus.destroystatetax');
  Route::get('workstatus/destroystatetax/{id}', [AdminWorkstatusController::class,'destroystatetax'])->name('workstatus.destroystatetax');

    //Route::get('/getAdmintaxtionstatedata','admin\AdminWorkstatusController@gettaxationstatedata');
    Route::get('/getAdmintaxtionstatedata',[AdminWorkstatusController::class,'gettaxationstatedata']);

    //Route::post('adminworkstatus/updatestatetaxation', 'admin\AdminWorkstatusController@updatestatetaxation')->name('adminworkstatus.updatestatetaxation');
    Route::post('adminworkstatus/updatestatetaxation', [AdminWorkstatusController::class,'updatestatetaxation'])->name('adminworkstatus.updatestatetaxation');

    Route::get('/get-types', 'brokeragent\AdminQuoteController@getTypes')->name('get.types');

    Route::get('/get-clientss', 'brokeragent\AdminQuoteController@getClients')->name('get.client_namess');

    Route::get('/getproductss','brokeragent\AdminQuoteController@getproductss');

    Route::get('/get-types', 'customerss\QuoteController@getTypes')->name('get.types');

    Route::get('/get-clients', 'customerss\QuoteController@getClients')->name('get.client_names');

    Route::get('/getproducts','customerss\QuoteController@getproducts');

    Route::get('/get-clientt', 'employee\EmployeeQuoteController@getClientt')->name('get.client_namee');

    Route::get('/getproductt','employee\EmployeeQuoteController@getproductt');

    Route::get('/get-emppersonal-data', 'employee\AdminCustomerController@getPersonalData');

   /*  Route::get('/getProductTypes', 'admin\AdminCustomerController@getProductTypes')->name('getProductTypes'); */
   //Route::get('/get-personal-data', 'admin\AdminCustomerController@getPersonalData');
     Route::get('/get-personal-data', [AdminCustomerController::class,'getPersonalData']);

   //Route::get('/get-memberid-data', 'admin\AdminCustomerController@getMemberidData');
 Route::get('/get-memberid-data', [AdminCustomerController::class,'getMemberidData']);

   //Route::get('/get-inccomapny-data', 'admin\AdminInsuranceController@getinccomapnyidData');
    Route::get('/get-inccomapny-data', [AdminInsuranceController::class,'getinccomapnyidData']);

   //Route::get('/get-agencomapny-data', 'admin\AdminAgentController@getagenidData');
    Route::get('/get-agencomapny-data', [AdminAgentController::class,'getagenidData']);

   Route::get('/get-empagencomapny-data', 'employee\AdminAgentController@getagenidData');
   Route::get('/get-empagenveluecomapny-data', 'employee\AdminAgentController@getagenidDatavelue');
   Route::get('/get-empageid-data', 'employee\AdminAgentController@getIdDataage');

   

   //Route::get('/get-agenveluecomapny-data', 'admin\AdminAgentController@getagenidDatavelue');
   Route::get('/get-agenveluecomapny-data', [AdminAgentController::class,'getagenidDatavelue']);

   //Route::get('/get-ageid-data', 'admin\AdminAgentController@getIdDataage');
    Route::get('/get-ageid-data', [AdminAgentController::class,'getIdDataage']);

    //Route::get('/get-id-data', 'admin\AdminCustomerController@getIdData');
     Route::get('/get-id-data', [AdminCustomerController::class,'getIdData']);

    //Route::get('/get-incid-data', 'admin\AdminInsuranceController@getIdDatainc');
    Route::get('/get-incid-data',[AdminInsuranceController::class,'getIdDatainc']);

   //Route::get('/get-agepersonal-data', 'admin\AdminCustomerController@getPersonalData');
   Route::get('/get-agepersonal-data', [AdminCustomerController::class,'getPersonalData']);

   //Route::get('/get-commercial-data', 'admin\AdminCustomerController@getCommercialData');
   Route::get('/get-commercial-data', [AdminCustomerController::class,'getCommercialData']);

   Route::post('/emprelatednames','employee\AdminProductBond@relatednames')->name('emprelatednames');
   Route::post('/editcovObligees','employee\AdminProductBond@editcovObligees')->name('editcovObligees');
   Route::post('/updateObligeeeditdetail', 'employee\AdminProductBond@updateObligeeeditdetail')->name('updateObligeeeditdetail');
   Route::get('/quote-addres', 'employee\AdminProductBond@destroyaddree')->name('quote-addres.destroy');

   Route::post('/relatednamee','customerss\QuoteController@relatednamee')->name('relatednamee');
   Route::post('/editcovObliges','customerss\QuoteController@editcovObliges')->name('editcovObliges');
   Route::post('/updateObligeeeditdetaill', 'customerss\QuoteController@updateObligeeeditdetaill')->name('updateObligeeeditdetaill');
   Route::get('/quote-addree', 'customerss\QuoteController@destroyaddre')->name('quote-addree.destroy');

   Route::resource('/agentquote', 'brokeragent\AdminQuoteController');
   Route::post('/agentrelatednamee','brokeragent\AdminQuoteController@relatednamee')->name('agentrelatednamee');
   Route::post('/agenteditcovObliges','brokeragent\AdminQuoteController@editcovObliges')->name('agenteditcovObliges');
   Route::post('/agentupdateObligeeeditdetaill', 'brokeragent\AdminQuoteController@updateObligeeeditdetaill')->name('agentupdateObligeeeditdetaill');
   Route::get('/agent-quote-addree', 'brokeragent\AdminQuoteController@destroyaddre')->name('agent-quote-addree.destroy');

    /* Route::get('/empsubcategoryajax','employee\EmployeeQuoteController@subcategoryajax')->name('empsubcategoryajax'); */
    Route::post('/addeCity',['as'=>'empcountry.addCity','uses'=>'employee\AdminCountryController@addCity']);
    Route::post('deleteCity/{id}', 'employee\AdminCountryController@deleteCity')->name('empcountry.deleteCity');

    Route::get('/getConversation_sheet_data','CommonController@getConversation_sheet_data');
    Route::get('clientsetup/conversationdelete/{id}', 'admin\BankController@conversationdelete')->name('clientsetup.conversationdelete');
    Route::get('clientsetup/conversationdeletevendor/{id}', 'admin\BankController@conversationdeletevendor')->name('clientsetup.conversationdeletevendor');
    Route::get('getcountywise_state', ['as' => 'getcountywise_state', 'uses' => 'CommonController@getcountywise_state']);
    Route::get('clientsetup/notesheetdelete/{id}', 'admin\BankController@notesheetdelete')->name('clientsetup.notesheetdelete');
    Route::get('/getNotesemp','admin\BankController@getNotesemp');
    Route::get('/getConversationdataemp','admin\BankController@getConversationdataemp');
   // Route::post('/get-county-code', 'admin\AdminAgentController@getcountycode')->name('get.county.code');
  //  Route::post('/get-county-codes', 'admin\AdminAgentController@getcountycodes')->name('get.county.codes');
   Route::post('/get-county-code', [AdminAgentController::class,'getcountycode'])->name('get.county.code');
    Route::post('/get-county-codes', [AdminAgentController::class,'getcountycodes'])->name('get.county.codes');

  Route::post('/empget-county-codes', 'employee\AdminAgentController@getcountycodes')->name('empget.county.codes');
    Route::post('/empget-county-code', 'employee\AdminAgentController@getcountycode')->name('empget.county.code');
    Route::post('/memberget-county-code', 'customerss\MemberAgentController@getcountycode')->name('memberget.county.code');
    Route::post('/memberget-county-codes', 'customerss\MemberAgentController@getcountycodes')->name('memberget.county.codes');
    //Route::get('/get-products/{categoryId}', 'admin\AdminInsuranceController@getProductsByCategory');
  Route::get('/get-products/{categoryId}', [AdminInsuranceController::class,'getProductsByCategory']);
    //Route::post('/save-product-states', 'admin\AdminInsuranceController@saveStates');
    Route::post('/save-product-states', [AdminInsuranceController::class,'saveStates']);
    //Route::post('/delete-ins-commission/{id}', 'admin\AdminInsuranceController@updateInsCommission')->name('updateInsCommission');
    Route::post('/delete-ins-commission/{id}', [AdminInsuranceController::class,'updateInsCommission'])->name('updateInsCommission');
    //Route::post('/delete-ins-commissions/{id}', 'admin\AdminInsuranceController@updateInsCommissionemp')->name('updateInsCommissions');
    Route::post('/delete-ins-commissions/{id}',[AdminInsuranceController::class,'updateInsCommissionemp'] )->name('updateInsCommissions');
    
    Route::post('/delete-ins-empcommissions/{id}', 'employee\EmployeeInsuranceController@updateInsCommissions')->name('empupdateInsCommission');
   // Route::post('/agendelete-ins-commission/{id}', 'admin\AdminAgentController@ageupdateInsCommission')->name('ageupdateInsCommission');
    Route::post('/agendelete-ins-commission/{id}',[AdminAgentController::class,'ageupdateInsCommission'])->name('ageupdateInsCommission'); 
   /* Route::post('/saveInsuranceProduct','brokeragent\MemberInsuranceController@saveInsuranceProduct')->name('agent.product.save'); */
    /* Route::post('/updateStateInsuranceProduct','brokeragent\MemberInsuranceController@updateStateInsuranceProduct')->name('agent.updateStateInsuranceProduct');
    Route::post('/deleteInsuranceProduct','brokeragent\MemberInsuranceController@deleteInsuranceProduct')->name('agent.deleteInsuranceProduct'); */
    Route::post('/saveInsuranceBondss','brokeragent\MemberInsuranceController@saveInsuranceBond')->name('agent.bondsave');
    Route::post('/saveInsuranceProductss','brokeragent\MemberInsuranceController@saveInsuranceProduct')->name('agent.productsave');
    Route::post('/deleteInsuranceBondss/{id}','brokeragent\MemberInsuranceController@deleteInsuranceBond')->name('agent.deleteInsuranceBondsd');
    Route::post('/updateStateInsuranceProductss','brokeragent\MemberInsuranceController@updateStateInsuranceProduct')->name('agent.updateStateInsuranceProductss');
    Route::post('/deleteInsuranceProductss','brokeragent\MemberInsuranceController@deleteInsuranceProduct')->name('agent.deleteInsuranceProductss');
//member product
    Route::post('/addInsLicenseInfos','customerss\MemberInsuranceController@addInsLicenseInfo')->name('member.addInsLicenseInfos');
    Route::post('/saveInsuranceProducts','customerss\MemberInsuranceController@saveInsuranceProduct')->name('member.product.saves');
    Route::post('/saveInsuranceBonds','customerss\MemberInsuranceController@saveInsuranceBond')->name('member.bond.saves');
    Route::post('/updateStateInsuranceProducts','customerss\MemberInsuranceController@updateStateInsuranceProduct')->name('member.updateStateInsuranceProducts');
    Route::post('/deleteInsuranceProducts','customerss\MemberInsuranceController@deleteInsuranceProduct')->name('member.deleteInsuranceProducts');
    Route::post('/deleteInsuranceBonds/{id}','customerss\MemberInsuranceController@deleteInsuranceBond')->name('member.deleteInsuranceBonds');
    Route::post('/delete-ins-commissions/{id}', 'customerss\MemberInsuranceController@updateInsCommission')->name('member.updateInsCommissions');
    Route::post('/delete-ins-commissionss/{id}', 'brokeragent\MemberInsuranceController@updateInsCommission')->name('agent.updateInsCommissionss');
    Route::post('/agentadddepartment','brokeragent\MemberInsuranceController@adddepartment')->name('agent.adddepartment');
    //Route::post('/addposition','admin\AdminInsuranceController@addposition')->name('addposition');
   // Route::get('/deletedepartment','admin\AdminInsuranceController@deletedepartment')->name('deletedepartment');
    //Route::get('/deleteposition','admin\AdminInsuranceController@deleteposition')->name('deleteposition');
   // Route::get('/updatedepartment','admin\AdminInsuranceController@updatedepartment')->name('updatedepartment');
   // Route::get('/updateposition','admin\AdminInsuranceController@updateposition')->name('updateposition');
    Route::post('/addposition',[AdminInsuranceController::class,'addposition'])->name('addposition');
    Route::get('/deletedepartment',[AdminInsuranceController::class,'deletedepartment'])->name('deletedepartment');
    Route::get('/deleteposition',[AdminInsuranceController::class,'deleteposition'])->name('deleteposition');
    Route::get('/updatedepartment',[AdminInsuranceController::class,'updatedepartment'])->name('updatedepartment');
    Route::get('/updateposition',[AdminInsuranceController::class,'updateposition'])->name('updateposition');

    Route::post('/add-ftitle', 'admin\BankController@addtitle')->name('ftitle.add');
    Route::post('/delete-ftitle', 'admin\BankController@deletetitle')->name('ftitle.delete');
    Route::post('/get-ftitle', 'admin\BankController@gettitle')->name('ftitle.get');
    Route::post('/update-ftitle',  'admin\BankController@updatetitle')->name('ftitle-update');
   // Route::get('/lendercontactinfo','admin\ResidentialLendorController@getcontactdatas')->name('residentialLendor.getcontactdatas');
      Route::get('/lendercontactinfo',[ResidentialLendorController::class,'getcontactdatas'])->name('residentialLendor.getcontactdatas');
   Route::get('Vendorcontactinfo', 'admin\VendorController@getcontactdata')->name('vendor.getcontactdata');

    Route::post('/empdeleteCertificate/{agent}', 'employee\AdminAgentController@empdeleteCertificate')->name('employee.empdeleteProfileCertis');
    Route::patch('/empupdateadminformationsinfo/{agent}', 'employee\AdminAgentController@empupdateadminformationsinfo')->name('employee.empupdateadminformationsinfo');

   // Route::post('/addbusinessstate', 'admin\AdminInsuranceController@addbusinessstate')->name('add.addbusinessstate');
    Route::post('/addbusinessstate', [AdminInsuranceController::class,'addbusinessstate'])->name('add.addbusinessstate'); 
   // Route::post('/editCommissionInfo', 'admin\AdminInsuranceController@editCommissionInfo')->name('edit.editCommissionInfoinc');
    Route::post('/editCommissionInfo', [AdminInsuranceController::class,'editCommissionInfo'])->name('edit.editCommissionInfoinc');
   Route::post('/editempCommissionInfo', 'employee\EmployeeInsuranceController@editCommissionInfo')->name('edit.editrmpCommissionInfoinc');

   // Route::post('/editAgeCommissionInfo','admin\AdminAgentController@editAgeCommissionInfo')->name('editAgeCommissionInfo');
    //Route::post('/editCommissionInfoagem', 'admin\AdminAgentController@editCommissionInfoagen')->name('edit.editCommissionInfoagen');
      Route::post('/editAgeCommissionInfo',[AdminAgentController::class,'editAgeCommissionInfo'])->name('editAgeCommissionInfo');
    Route::post('/editCommissionInfoagem', [AdminAgentController::class,'editCommissionInfoagen'])->name('edit.editCommissionInfoagen');


    Route::post('employee/updateempshareinformations/{agent}', 'employee\AdminAgentController@updateempshareinformation')->name('employee.updateempshareinformations');
     Route::post('employee/deleteempshareinformations/{agent}', 'employee\AdminAgentController@deleteempshareinformation')->name('employee.deleteempshareinformations');
    Route::post('employee/empshareinformations/{agent}', 'employee\AdminAgentController@empshareinformation')->name('employee.empshareinformations');
    Route::get('employee/getempshareinformation/{id}', 'employee\AdminAgentController@getempshareinformation')->name('employee.getempshareinformation');

    Route::post('/addempbusinessstate', 'employee\EmployeeInsuranceController@addempbusinessstate')->name('add.addempbusinessstate');
    Route::post('/delete-empins-commission/{id}', 'employee\EmployeeInsuranceController@updateempInsCommission')->name('updateempInsCommission');
    Route::post('/addempInsCommissionInfowolseler','employee\EmployeeInsuranceController@addempInsCommissionInfowolseler')->name('insurance.addempInsCommissionInfowolseler');
    
    Route::post('/addempagentInsCommissionInfo','employee\AdminAgentController@addempagentInsCommissionInfo')->name('agent.addempagentInsCommissionInfo');
    Route::post('/editempAgeCommissionInfo','employee\AdminAgentController@editempAgeCommissionInfo')->name('editempAgeCommissionInfo');
    Route::post('/editempCommissionInfoagen', 'employee\AdminAgentController@editempCommissionInfoagen')->name('edit.editempCommissionInfoagen');
    Route::post('/agendelete-empins-commission/{id}', 'employee\AdminAgentController@ageempupdateInsCommission')->name('ageempupdateInsCommission');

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

    Route::post('/addAgreement3',['as'=>'addAgreement3','uses'=>'HomeController@addAgreement3']);
    Route::post('/updateagreement3','HomeController@updateagreement3')->name('updateagreement3');
    Route::post('/editmembercoversationsheetinliagreement','HomeController@editmembercoversationsheetinliagreement')->name('editmembercoversationsheetinliagreement');

    Route::post('/Agreementmemberdestroy/{id}',['as'=>'Agreementmemberdestroy','uses'=>'HomeController@Agreementmemberdestroy']);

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

    Route::post('/accountcodedetail', 'admin\VendorController@accountcodedetail')->name('admin.accountcodedetail');

    //account code Admin
    //Route::post('/add-accname', 'admin\AccountcodeController@addaccname')->name('accname.add');
    //Route::post('/update-accname',  'admin\AccountcodeController@updateaccname')->name('accname-update');
   // Route::post('/delete-accname', 'admin\AccountcodeController@deleteaccname')->name('accname.delete');
   Route::post('/add-accname', [AccountcodeController::class,'addaccname'])->name('accname.add');
    Route::post('/update-accname',  [AccountcodeController::class,'updateaccname'])->name('accname-update');
    Route::post('/delete-accname', [AccountcodeController::class,'deleteaccname'])->name('accname.delete');

    //Route::post('/add-rtype', 'admin\RulesController@addrtype')->name('rtype.add');
    Route::post('/add-rtype', [RulesController::class,'addrtype'])->name('rtype.add');
    //Route::post('/update-rtype',  'admin\RulesController@updatertype')->name('rtype-update');
    Route::post('/update-rtype',  [RulesController::class,'updatertype'])->name('rtype-update');
    //Route::post('/delete-rtype', 'admin\RulesController@deletertype')->name('rtype.delete');
    Route::post('/delete-rtype', [RulesController::class,'deletertype'])->name('rtype.delete');

    //Route::post('/add-general', 'admin\RulesController@addgeneral')->name('general.add');
    Route::post('/add-general', [RulesController::class,'addgeneral'])->name('general.add');
   //Route::post('/delete-general', 'admin\RulesController@deletegeneral')->name('general.delete');
   Route::post('/delete-general',[RulesController::class,'deletegeneral'])->name('general.delete');

Route::post('/add-emprtype', 'employee\EmpRulesController@addrtype')->name('emprtype.add');
    Route::post('/update-emprtype',  'employee\EmpRulesController@updatertype')->name('emprtype-update');
    Route::post('/delete-emprtype', 'employee\EmpRulesController@deletertype')->name('emprtype.delete');

    Route::post('/add-empgeneral', 'employee\EmpRulesController@addgeneral')->name('empgeneral.add');
Route::post('/delete-empgeneral', 'employee\EmpRulesController@deletegeneral')->name('empgeneral.delete');


//employee account code Admin
Route::post('/add-empaccname', 'employee\AccountcodeController@addaccname')->name('empaccname.add');
Route::post('/update-empaccname',  'employee\AccountcodeController@updateaccname')->name('empaccname-update');
Route::post('/delete-empaccname', 'employee\AccountcodeController@deleteaccname')->name('empaccname.delete');

//Route::post('/addagentproductlice', 'admin\AdminAgentController@addagentproductlice')->name('agent.addagentproductlice');
//Route::get('/delete-agentproduct/{id}', 'admin\AdminAgentController@agentdeleteproduct')->name('agent.agentdeleteproduct');
Route::post('/addagentproductlice', [AdminAgentController::class,'addagentproductlice'])->name('agent.addagentproductlice');
Route::get('/delete-agentproduct/{id}', [AdminAgentController::class,'addagentproductlice'])->name('agent.agentdeleteproduct');

Route::post('/addempagentproductlice', 'employee\AdminAgentController@addagentproductlice')->name('agent.empaddagentproductlice');
Route::get('/delete-empagentproduct/{id}', 'employee\AdminAgentController@agentdeleteproduct')->name('agent.empagentdeleteproduct');

//Route::post('/delete-titlee', 'admin\AdminCustomerController@deletetitlee')->name('title.deletee');
Route::post('/delete-titlee', [AdminCustomerController::class,'deletetitlee'])->name('title.deletee');

//Route::post('/add-title', 'admin\AdminCustomerController@addtitle')->name('title.add');
Route::post('/add-title', [AdminCustomerController::class,'addtitle'])->name('title.add');

//Route::post('/delete-title', 'admin\AdminCustomerController@deletetitle')->name('title.delete');
Route::post('/delete-title', [AdminCustomerController::class,'deletetitle'])->name('title.delete');
//Route::post('/get-title', 'admin\AdminCustomerController@gettitle')->name('title.get');
Route::post('/get-title', [AdminCustomerController::class,'gettitle'])->name('title.get');
//Route::post('/update-title',  'admin\AdminCustomerController@updatetitle')->name('title-update');
Route::post('/update-title', [AdminCustomerController::class,'updatetitle'])->name('title-update');

/* Payment Method */

//Route::post('/add-payment', 'admin\AdminCustomerController@addpayment')->name('payment.add');
Route::post('/add-payment', [AdminCustomerController::class,'addpayment'])->name('payment.add');
//Route::post('/delete-payment', 'admin\AdminCustomerController@deletepayment')->name('payment.delete');
Route::post('/delete-payment', [AdminCustomerController::class,'deletepayment'])->name('payment.delete');
//Route::post('/get-payment', 'admin\AdminCustomerController@getpayment')->name('payment.get');
Route::post('/get-payment', [AdminCustomerController::class,'getpayment'])->name('payment.get');
//Route::post('/update-payment',  'admin\AdminCustomerController@updatepayment')->name('payment-update');
Route::post('/update-payment', [AdminCustomerController::class,'updatepayment'])->name('payment-update');

Route::post('/add-emptitle', 'employee\AdminCustomerController@addtitle')->name('emptitle.add');
Route::post('/delete-emptitle', 'employee\AdminCustomerController@deletetitle')->name('emptitle.delete');
Route::post('/get-emptitle', 'employee\AdminCustomerController@gettitle')->name('emptitle.get');
Route::post('/update-emptitle',  'employee\AdminCustomerController@updatetitle')->name('emptitle-update');

/* Payment mwthod emp */
Route::post('/add-emppayment', 'employee\AdminCustomerController@addpayment')->name('emppayment.add');
Route::post('/delete-emppayment', 'employee\AdminCustomerController@deletepayment')->name('emppayment.delete');
Route::post('/get-emppayment', 'employee\AdminCustomerController@getpayment')->name('emppayment.get');
Route::post('/update-emppayment',  'employee\AdminCustomerController@updatepayment')->name('emppayment-update');

//Route::post('/add-pri', 'admin\AdminCustomerController@addpri')->name('pri.add');
Route::post('/add-pri', [AdminCustomerController::class,'addpri'])->name('pri.add');
//Route::get('/get-pri', 'admin\AdminCustomerController@getpri')->name('pri.get');
Route::get('/get-pri', [AdminCustomerController::class,'getpri'])->name('pri.get');
//Route::post('/update-pri',  'admin\AdminCustomerController@updatepri')->name('pri-update');
Route::post('/update-pri',  [AdminCustomerController::class,'updatepri'])->name('pri-update');

Route::get('/eget-memberid-data', 'employee\AdminCustomerController@getMemberidData');
Route::get('/eget-id-data', 'employee\AdminCustomerController@getIdData');

Route::post('Ganesh-Admin/profile/addupdatetechinfo', 'admin\Adminprofilecontroller@addupdatetechinfo')->name('techinfo.addupdate');
//Route::post('/address/store-or-update', 'admin\AdminCustomerController@addupdatetechinfo')->name('address.storeOrUpdate');
Route::post('/address/store-or-update', [AdminCustomerController::class,'addupdatetechinfo'])->name('address.storeOrUpdate');

//Route::get('/getinscompany', 'admin\AdminCustomerController@getinscompany')->name('admin.getinscompany');
Route::get('/getinscompany', [AdminCustomerController::class,'getinscompany'])->name('admin.getinscompany');
//Route::get('/getinsurancecom', 'admin\AdminInsuranceController@getinsurancecom')->name('admin.getinsurancecom');  
Route::get('/getinsurancecom', [AdminInsuranceController::class,'getinsurancecom'])->name('admin.getinsurancecom');

//Route::get('/getagecompany', 'admin\AdminCustomerController@getagecompany')->name('admin.getagecompany');
Route::get('/getagecompany', [AdminCustomerController::class,'getagecompany'])->name('admin.getagecompany');
//Route::get('/getagentbond', 'admin\AdminCustomerController@getagentbond')->name('admin.getagentbond');
Route::get('/getagentbond', [AdminCustomerController::class,'getagentbond'])->name('admin.getagentbond');

Route::get('/empgetagecompany', 'employee\AdminCustomerController@getagecompany')->name('employee.getagecompany');
Route::get('/empgetagentbond', 'employee\AdminCustomerController@empgetagentbond')->name('employee.getagentbond');
Route::get('/empgetinscompany', 'employee\AdminCustomerController@getinscompany')->name('employee.getinscompany');
Route::post('/empeditpersonal','employee\AdminCustomerController@empeditpersonal')->name('empeditpersonal');

Route::get('/getempagecompany', 'employee\AdminCustomerController@getagecompany')->name('employee.getempagecompany');
Route::get('/getempagentbond', 'employee\AdminCustomerController@getagentbond')->name('employee.getempagentbond');
Route::get('/getempinscompany', 'employee\AdminCustomerController@getinscompany')->name('employee.getempinscompany');

Route::post('/add-emppri', 'employee\AdminCustomerController@addpri')->name('pri.empadd');
Route::get('/get-emppri', 'employee\AdminCustomerController@getpri')->name('pri.empget');
Route::post('/update-emppri',  'employee\AdminCustomerController@updatepri')->name('pri-empupdate');
Route::post('/editempcomm','employee\AdminCustomerController@editcomm')->name('editempcomm');

Route::post('/editempfinancedata','employee\AdminCustomerController@editfinancedata')->name('editempfinancedata');
Route::post('/deleteempfinnins','employee\AdminCustomerController@deletefinnins')->name('deleteempfinnins');
Route::post('/addempfinance-data','employee\AdminCustomerController@addfinancedata')->name('addempfinancedata');
Route::post('/editempfinance','employee\AdminCustomerController@editfinance')->name('editempfinance');

Route::post('/address/store-empor-update', 'employee\AdminCustomerController@addupdatetechinfo')->name('address.empstoreOrUpdate');
Route::post('/getwithwhom','HomeController@getwithwhom')->name('getwithwhom');
Route::post('/getwithwhomnote','HomeController@getwithwhomnote')->name('getwithwhomnote');
Route::post('/getwithwhomagent','HomeController@getwithwhomagent')->name('getwithwhomagent');
Route::post('/getwithwhomagentnote','HomeController@getwithwhomagentnote')->name('getwithwhomagentnote');
Route::post('/getwithwhominsurance','HomeController@getwithwhominsurance')->name('getwithwhominsurance');
Route::post('/getwithwhominsurancenote','HomeController@getwithwhominsurancenote')->name('getwithwhominsurancenote');
Route::post('/getwithwhomagentheader','HomeController@getwithwhomagentheader')->name('getwithwhomagentheader');
Route::post('/getwithwhomagentheadernote','HomeController@getwithwhomagentheadernote')->name('getwithwhomagentheadernote');
Route::post('/getwithwhomemp','HomeController@getwithwhomemp')->name('getwithwhomemp');
Route::post('/getwithwhomuser','HomeController@getwithwhomuser')->name('getwithwhomuser');
Route::post('/getwithwhomusernote','HomeController@getwithwhomusernote')->name('getwithwhomusernote');

//Route::get('/get-aggrements', 'admin\AdminCustomerController@getAggrements')->name('get.aggrements');
Route::get('/get-aggrements', [AdminCustomerController::class,'getAggrements'])->name('get.aggrements');

//Route::get('/getgivetoclientletter', 'admin\AdminCustomerController@getgivetoclientletter')->name('getgivetoclientletter');
Route::get('/getgivetoclientletter', [AdminCustomerController::class,'getgivetoclientletter'])->name('getgivetoclientletter');

//Route::post('/sendemailtoclientform', 'admin\AdminCustomerController@sendemailtoclientform')->name('sendemailtoclientform');
Route::post('/sendemailtoclientform', [AdminCustomerController::class,'sendemailtoclientform'])->name('sendemailtoclientform');

//Route::get('/get-productname', 'admin\AdminQuoteController@getProductName')->name('getProductName');
Route::get('/get-productname', [AdminQuoteController::class,'getProductName'])->name('getProductName');

//Route::get('/get-productnameedit', 'admin\AdminQuoteController@getProductNameedit')->name('getProductNameedit');
Route::get('/get-productnameedit', [AdminQuoteController::class,'getProductNameedit'])->name('getProductNameedit');

Route::get('/get-ProductNameemp', 'employee\EmployeeQuoteController@getProductNameemp')->name('getProductNameemp');

Route::get('/egetgivetoclientletter', 'employee\AdminCustomerController@getgivetoclientletter')->name('egetgivetoclientletter');

Route::post('/empaddcommisionrate','employee\AdminInsuranceController@addcommisionrate')->name('empaddcommisionrate');

Route::get('/empgetinsurancecom', 'employee\employeeinsurancecontroller@getinsurancecom')->name('employee.getinsurancecom');

Route::post('/insert-start-record','employee\EmployeeDashboardController@insertstartrecord')->name('insertstartrecord');

Route::get('/get-start-record','employee\EmployeeDashboardController@getstartrecord')->name('getstartrecord');

Route::get('/get-stop-record','employee\EmployeeDashboardController@getstoprecord')->name('getstoprecord');

Route::get('empclientsetup/notesheetdelete/{id}', 'employee\BankController@notesheetdelete')->name('empclientsetup.notesheetdelete');

Route::post('/insert-end-record','employee\EmployeeDashboardController@insertendrecord')->name('insertendrecord');

Route::post('/empgetclientcontact','employee\EmployeeDashboardController@empgetclientcontact')->name('empgetclientcontact');
Route::post('/empgetcagentcontact','employee\EmployeeDashboardController@empgetcagentcontact')->name('empgetcagentcontact');
Route::post('/empgetmembercontact','employee\EmployeeDashboardController@empgetmembercontact')->name('empgetmembercontact');
Route::get('/check-new-tasks','employee\EmployeeDashboardController@checknewtasks')->name('check-new-tasks');
Route::post('/empgetemployee','employee\EmployeeDashboardController@empgetemployee')->name('empgetemployee');

Route::post('/addCustomercommindustrymember', 'customerss\MemberProfileController@addCustomercommindustrys')->name('addCustomercommindustrymember');
Route::post('/membergetquotedata','customerss\QuoteController@membergetquotedata');
Route::post('/empgetquotedata','employee\EmployeeQuoteController@empgetquotedata');
Route::post('/agentgetquotedata','brokeragent\AdminQuoteController@agentgetquotedata');  
Route::get('/getworktypebrokers','brokeragent\AppointmentController@getworktypebroker');

Route::post('/howtodo_add_formbroker','brokeragent\HowtodosController@howtodo_add_form')->name('howtodo_add_formbroker');

Route::post('/brokerget-county-code', 'brokeragent\AgentProfileController@getcountycode')->name('brokerget.county.code');
Route::post('/brokerget-county-codes', 'brokeragent\AgentProfileController@getcountycodes')->name('brokerget.county.codes');
Route::post('/addbrokerContactInfo','brokeragent\AgentProfileController@addbrokerContactInfo')->name('broker.addbrokerContactInfo');
Route::post('/deletememberContactInfo/{id}','brokeragent\AgentProfileController@deleteAgentContactInfo')->name('deletememberContactInfo');
Route::post('/editbrokerContactInfo','brokeragent\AgentProfileController@editAgentContactInfo')->name('editbrokerContactInfo');
Route::post('/updatebrokerContactInfo','brokeragent\AgentProfileController@updateagentContactInfo')->name('agent.updatebrokerContactInfo');
//agent formation
Route::post('broker-agent/brokershareinformations/{agent}', 'brokeragent\AgentProfileController@adminshareinformation')->name('admin.brokershareinformations');
 Route::post('broker-agent/updatebrokershareinformations/{agent}', 'brokeragent\AgentProfileController@updateadminshareinformation')->name('admin.updatebrokershareinformations');
 Route::post('broker-agent/brokershareinformationdeletes/{agent}', 'brokeragent\AgentProfileController@deleteadminshareinformation')->name('admin.brokershareinformationdeletes');
 Route::post('broker-agent/deleteCertificatebroker/{agent}', 'brokeragent\AgentProfileController@deleteCertificate')->name('admin.deleteCertificatebroker');
 Route::get('broker-agent/getbrokershareinformation/{id}', 'brokeragent\AgentProfileController@getadminshareinformation')->name('admin.getbrokershareinformation');
 Route::patch('broker-agent/updatebrokerformationsinfo/{agent}', 'brokeragent\AgentProfileController@updateadminformationsinfo')->name('admin.updatebrokerformationsinfo');
 Route::post('/agent/update-security/{id}', 'brokeragent\AgentProfileController@updateAgentSecurity')->name('agent.updateagentsecurity');
 Route::post('/broker-agent/updatebusiness/{id}', 'brokeragent\AgentProfileController@updateBusiness')->name('agent.updatebusiness');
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
 Route::post('/broker-agent/update-status/{id}', 'brokeragent\AgentProfileController@updateStatus')->name('agent.updateStatus');

 
 Route::post('/howtodo_add_formmember','customerss\HowtodoController@howtodo_add_form')->name('howtodo_add_formmember');
 Route::get('/eempgetusertyp','employee\EmpRulesController@getusertypeemp');

 Route::get('/product/deletesubcategoryemp', ['as' => 'product.deletesubcategoryemp', 'uses' => 'employee\AdminProductBond@deletesubcategoryemp']);
 Route::get('getcountycodemp','employee\AdminCustomerController@getcountycodeemp');

 Route::resource('Ganesh-Admin/startdate','admin\StartdateController');

 Route::post('/get-empagreement-states', 'employee\AdminAgentController@getAgreementStates')->name('empget.agreement.states');
 Route::post('/get-eagreement-states', 'employee\AdminAgentController@getempAgreementStates')->name('get.eagreement.states');
 Route::post('/get-eagreement-typeproduct', 'employee\AdminAgentController@getAgreementtypeproduct')->name('get.eagreement.typeproduct');
 //Route::post('/get-agreement-states', 'admin\AdminAgentController@getAgreementStates')->name('get.agreement.states');
 //Route::post('/get-agreement-product', 'admin\AdminAgentController@getAgreementproduct')->name('get.agreement.product');
 //Route::post('/get-agreement-typeproduct', 'admin\AdminAgentController@getAgreementtypeproduct')->name('get.agreement.typeproduct');
 //Route::post('/get-agreement-name', 'admin\AdminAgentController@getAgreementName')->name('get.agreement.name');
  Route::post('/get-agreement-states', [AdminAgentController::class,'getAgreementStates'])->name('get.agreement.states');
 Route::post('/get-agreement-product', [AdminAgentController::class,'getAgreementproduct'])->name('get.agreement.product');
 Route::post('/get-agreement-typeproduct', [AdminAgentController::class,'getAgreementtypeproduct'])->name('get.agreement.typeproduct');
 Route::post('/get-agreement-name',[AdminAgentController::class,'getAgreementName'])->name('get.agreement.name');
 
 Route::post('/get-eagreement-name', 'employee\AdminAgentController@getAgreementName')->name('get.eagreement.name');

 Route::post('/get-empagreement-product', 'employee\AdminAgentController@getAgreementproduct')->name('get.empagreement.product');

 //Route::post('/get-agreementstates', 'admin\AdminAgentController@getAgreementStatess')->name('get.agreementstates'); 
 //Route::post('/getaggdata','admin\AdminAgentController@getaggdata');

  Route::post('/get-agreementstates', [AdminAgentController::class,'getAgreementStatess'])->name('get.agreementstates'); 
 Route::post('/getaggdata',[AdminAgentController::class,'getaggdata']);

 Route::post('/egetaggdata','employee\AdminAgentController@getaggdata');
 Route::post('/esendEmail','employee\AdminAgentController@sendEmail')->name('esendEmail'); 
 //Route::post('/sendEmail','admin\AdminAgentController@sendEmail')->name('sendEmail'); 
 Route::post('/sendEmail',[AdminAgentController::class,'sendEmail'])->name('sendEmail');

 //Route::post('/agent-ee-userdelete/{id}', 'admin\AdminAgentController@agenteeuserdelete')->name('agenteeuserdelete');
 Route::post('/agent-ee-userdelete/{id}', [AdminAgentController::class,'agenteeuserdelete'])->name('agenteeuserdelete');
 //Route::post('/editAgenteeInfo','admin\AdminAgentController@editAgenteeInfo')->name('editAgenteeInfo');
Route::post('/editAgenteeInfo',[AdminAgentController::class,'editAgenteeInfo'])->name('editAgenteeInfo');

//Route::resource('Ganesh-Admin/email', 'admin\EmailController');
Route::resource('Ganesh-Admin/email', EmailController::class);
//Route::post('Ganesh-Admin/email/mainstore/',['as'=>'email.mainstore','uses'=>'admin\EmailController@mainstore']);
Route::post('Ganesh-Admin/email/mainstore/',[EmailController::class,'mainstore'])->name('email.mainstore');

Route::post('/empaddeandoins',['as'=>'empaddeandoins','uses'=>'employee\AdminAgentController@empaddeandoins']);
Route::post('/empupdateeandoins',['as'=>'empupdateeandoins','uses'=>'employee\AdminAgentController@empupdateeandoins']);
Route::post('/editeandoinsget',['as'=>'editeandoinsget','uses'=>'employee\AdminAgentController@editeandoinsget']);
 Route::post('/empeandoinsdelete/{id}', 'employee\AdminAgentController@empeandoinsdelete')->name('empeandoinsdelete');

Route::post('/eaddagentliceadd',['as'=>'eaddagentliceadd','uses'=>'employee\AdminAgentController@addagentliceadd']);
Route::post('/eeditagentliceedit',['as'=>'eeditagentliceedit','uses'=>'employee\AdminAgentController@editagentliceedit']);
Route::post('/eagent-ee-userdelete/{id}', 'employee\AdminAgentController@agenteeuserdelete')->name('eagenteeuserdelete');
Route::post('/eeditAgenteeInfo','employee\AdminAgentController@editAgenteeInfo')->name('eeditAgenteeInfo');

Route::post('/eperiodadmin',['as'=>'period.eperiodssadmin','uses'=>'employee\AdminProductBond@period6']);
Route::post('/esendemailtoclientform', 'employee\AdminCustomerController@sendemailtoclientform')->name('esendemailtoclientform');
Route::post('/empupdate-customer-comm-bond', 'employee\AdminCustomerController@empupdateCustomercommbond')->name('empupdateCustomercommbond');
Route::post('/annityemployee',['as'=>'annityemployee.annityemployee','uses'=>'employee\AdminProductBond@annityaddcategory']);
Route::get('/product/annuityempdeletecategory', ['as' => 'employeeannuity.deletecategory', 'uses' => 'employee\AdminProductBond@annuitydeletecategory']);

//Route::post('/annityadmin',['as'=>'annityadmin.annityaddadmin','uses'=>'admin\AdminProductBond@annityaddcategory']);
Route::post('/annityadmin',[AdminProductBond::class,'annityaddcategory'])->name('annityadmin.annityaddadmin');
//Route::get('/product/annuitydeletecategory', ['as' => 'annuity.deletecategory', 'uses' => 'admin\AdminProductBond@annuitydeletecategory']);
 Route::get('/product/annuitydeletecategory', [AdminProductBond::class,'annuitydeletecategory'])->name('annuity.deletecategory');
 

//Route::post('/add-product', 'admin\AdminProductBond@addproduct')->name('product.add');
//Route::post('/delete-product', 'admin\AdminProductBond@deleteproducts')->name('product.delete');
//Route::post('/get-product', 'admin\AdminProductBond@getproduct')->name('product.get');
//Route::post('/update-product',  'admin\AdminProductBond@updateproduct')->name('product-update');

Route::post('/add-product',[AdminProductBond::class,'addproduct'])->name('product.add');
Route::post('/delete-product', [AdminProductBond::class,'deleteproducts'])->name('product.delete');
Route::post('/get-product', [AdminProductBond::class,'getproduct'])->name('product.get');
Route::post('/update-product',  [AdminProductBond::class,'updateproduct'])->name('product-update');

Route::post('/add-eproduct', 'employee\AdminProductBond@addproduct')->name('product.eadd');
Route::post('/delete-eproduct', 'employee\AdminProductBond@deleteproducts')->name('product.edelete');
Route::post('/get-eproduct', 'employee\AdminProductBond@getproduct')->name('product.eget');
Route::post('/update-eproduct',  'employee\AdminProductBond@updateproduct')->name('product-eupdate');
Route::get('empemployer/empgetcontactdata', ['as' => 'employeremp.empgetcontactdata', 'uses' => 'employee\EmployerController@empgetcontactdata']);

//Route::post('/insurance-history', 'admin\InsurancehistoryController@insurancehistory')->name('insurancehistory.index');
Route::post('/insurance-history', [InsurancehistoryController::class,'insurancehistory'])->name('insurancehistory.index');
//Route::post('/agent-history', 'admin\AgenthistoryController@agenthistory')->name('agenthistory.index');
Route::post('/agent-history', [AgenthistoryController::class,'agenthistory'])->name('agenthistory.index');

//Route::post('/member-history', 'admin\MemberhistoryController@memberhistory')->name('memberhistory.index');
Route::post('/member-history', [MemberhistoryController::class,'memberhistory'])->name('memberhistory.index');

//Route::get('/insurancehistory', ['as' => 'admin.getProduct', 'uses' => 'admin\InsurancehistoryController@getProduct']);
Route::get('/insurancehistory', [InsurancehistoryController::class,'getProduct'])->name('admin.getProduct');
//Route::get('/agenthistory', ['as' => 'admin.getagentProduct', 'uses' => 'admin\AgenthistoryController@getagentProduct']);
Route::get('/agenthistory', [AgenthistoryController::class,'getagentProduct'])->name('admin.getagentProduct');

//Route::get('/agentcompanyhistory', ['as' => 'admin.getagentCompany', 'uses' => 'admin\AgenthistoryController@getagentCompany']);
Route::get('/agentcompanyhistory', [AgenthistoryController::class,'getagentCompany'])->name('admin.getagentCompany');

//Route::get('/memberhistory', ['as' => 'admin.getmemberProduct', 'uses' => 'admin\MemberhistoryController@getmemberProduct']);
Route::get('/memberhistory', [MemberhistoryController::class,'getmemberProduct'])->name('admin.getmemberProduct');

Route::post('/empinsurance-history', 'employee\InsurancehistoryController@empinsurancehistory')->name('empinsurancehistory.index');
Route::get('/empinsurancehistory', ['as' => 'employee.getProduct', 'uses' => 'employee\InsurancehistoryController@empgetProduct']);

Route::post('/empagent-history', 'employee\AgenthistoryController@empagenthistory')->name('empagenthistory.index');
Route::get('/empagenthistory', ['as' => 'employee.getagentProduct', 'uses' => 'employee\AgenthistoryController@empgetagentProduct']);
Route::get('/empagentcompanyhistory', ['as' => 'employee.getagentCompany', 'uses' => 'employee\AgenthistoryController@empgetagentCompany']);

Route::post('/empmember-history', 'employee\MemberhistoryController@empmemberhistory')->name('empmemberhistory.index');
Route::get('/empmemberhistoryemp', ['as' => 'employee.getmemberProduct', 'uses' => 'employee\MemberhistoryController@empgetmemberProduct']);
 Route::post('emptypeofbonds',['as'=>'emptypeofbonds.bonds','uses'=>'employee\AdminProductBond@typeofbonds']);
Route::post('/emptypeofbondsname',['as'=>'emptypeofbondsname.bondsname','uses'=>'employee\AdminProductBond@typeofbondsname']);

Route::post('/memeditcommhealth','customerss\MemberProfileController@editcommhealth')->name('memeditcommhealth');
Route::post('/memeditcommlife','customerss\MemberProfileController@editcommlife')->name('memeditcommlife');
Route::post('/memrenewCustomerpersonalindustry','customerss\MemberProfileController@memrenewCustomerpersonalindustry')->name('memrenewCustomerpersonalindustry');

//Route::get('/get-insurance-company', 'admin\AdminQuoteController@getinsurancecompany')->name('get.insurancecompany');
Route::get('/get-insurance-company', [AdminQuoteController::class,'getinsurancecompany'])->name('get.insurancecompany');
//Route::get('/get-company-form', 'admin\AdminQuoteController@getcompanyform')->name('get.companyform');
Route::get('/get-company-form', [AdminQuoteController::class,'getcompanyform'])->name('get.companyform');
//Route::get('/get-policy', 'admin\AdminQuoteController@getpolicy')->name('get.policy');
Route::get('/get-policy',[AdminQuoteController::class,'getpolicy'])->name('get.policy');

//Route::post('/add-currency', 'admin\PersonalmembershipController@addcurrency')->name('currency.add');
//Route::post('/delete-currency', 'admin\PersonalmembershipController@deletecurrency')->name('currency.delete');
//Route::post('/get-currency', 'admin\PersonalmembershipController@getcurrency')->name('currency.get');
//Route::post('/update-currency',  'admin\PersonalmembershipController@updatecurrency')->name('currency-update');
Route::post('/add-currency', [PersonalmembershipController::class,'addcurrency'])->name('currency.add');
Route::post('/delete-currency', [PersonalmembershipController::class,'deletecurrency'])->name('currency.delete');
Route::post('/get-currency', [PersonalmembershipController::class,'getcurrency'])->name('currency.get');
Route::post('/update-currency',  [PersonalmembershipController::class,'updatecurrency'])->name('currency-update');

Route::post('/empadd-currency', 'employee\EmpPersonalmembershipController@empaddcurrency')->name('empcurrency.add');
Route::post('/empdelete-currency', 'employee\EmpPersonalmembershipController@empdeletecurrency')->name('empcurrency.delete');
Route::post('/empget-currency', 'employee\EmpPersonalmembershipController@empgetcurrency')->name('empcurrency.get');
Route::post('/empupdate-currency',  'employee\EmpPersonalmembershipController@empupdatecurrency')->name('empcurrency-update');

Route::get('/eget-policy', 'employee\EmployeeQuoteController@getpolicy')->name('eget.policy');
Route::get('/eget-insurance-company', 'employee\EmployeeQuoteController@getinsurancecompany')->name('eget.insurancecompany');
Route::get('/eget-company-form', 'employee\EmployeeQuoteController@getcompanyform')->name('eget.companyform');

Route::post('/egetbonddata','employee\EmployeeQuoteController@getbonddata');
Route::post('/empadd-customer-personal-industry','employee\AdminCustomerController@addCustomerpersonalindustry')->name('empaddCustomerpersonalindustry');
Route::post('/empedit-customer-personal-industry','employee\AdminCustomerController@editCustomerpersonalindustry')->name('empeditCustomerpersonalindustry');
Route::post('/empdeletepersonaltype','employee\AdminCustomerController@deletepersonaltype')->name('empdeletepersonaltype');
    Route::post('/emprenew-customer-personal-industry','employee\AdminCustomerController@renewCustomerpersonalindustry')->name('emprenewCustomerpersonalindustry');
 //Route::post('/add-customer-annuity','admin\AdminCustomerController@addCustomerannuity')->name('addCustomerannuity');
Route::post('/add-customer-annuity',[AdminCustomerController::class,'addCustomerannuity'])->name('addCustomerannuity');

//Route::get('/getclient','admin\AdminAgentController@getclient')->name('getclient');
Route::get('/getclient',[AdminAgentController::class,'getclient'])->name('getclient');

//Route::post('/agent/update-client/{id}', 'admin\AdminAgentController@updateClient')->name('agent.updateclient');
Route::post('/agent/update-client/{id}',[AdminAgentController::class,'updateClient'])->name('agent.updateclient');
Route::get('/empgetclient','employee\AdminAgentController@getclient')->name('empgetclient');
Route::post('/agent/update-eeclient/{id}', 'employee\AdminAgentController@updateClient')->name('agent.eeupdateclient');

        
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
