<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\BaseController;
use App\Services\FCMService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Protected API routes - require authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/job-applicant-edit-link', [ApiController::class, 'jobApplicantEditLink']);
    Route::post('/verify-vehicle', [ApiController::class, 'verify_vehicle']);
});



//
Route::group(['prefix' => 'v1'], function () {

    // Route::group(['prefix' => 'driver'], function(){
    // });

    // Route::group(['prefix' => 'assistant'], function(){

    // Route::post("register", [ApiController::class, 'assistant_register']);

    // Route::post("login", [ApiController::class, 'assistant_login']);

    // });

    // Vehicle Location Get - Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/vehicle_location', [ApiController::class, 'vehicle_location']);
    });

    // Public routes (login, register, etc.)
    Route::get("schedulejob", [ApiController::class, 'scheduledtime']);
    Route::post("register", [ApiController::class, 'register']);
    Route::post("login", [ApiController::class, 'login']);
    Route::post("login_new", [ApiController::class, 'login_new']);
    Route::get("servicelist", [ApiController::class, 'getservicelist']);


    // Protected document and vehicle management routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post("adddocument", [ApiController::class, 'adddocument']);
        // Route to update a document
        Route::post("driver-document-update/{id}", [ApiController::class, 'updateDocument']);

        // Route to delete a document
        Route::get("driver-document-delete/{id}", [ApiController::class, 'deleteDocument']);
        Route::post('/manage-vehicle', [ApiController::class, 'assignOrReassignVehicle']);
        Route::post('/validate-route', [ApiController::class, 'validateRoute']);
    });

    // Route::middleware('driver-api')->post('/punch-in', [ApiController::class, 'punchIn']);


    Route::middleware('driver')->group(function () {

        Route::get("getuserdetails", [ApiController::class, 'getuserdetails']);

        Route::post("addvehicle", [ApiController::class, 'addvehicle']);

        Route::post("adddriverproof", [ApiController::class, 'driver_proof']);

        Route::get("getdriverprooflist", [ApiController::class, 'getdriverproof']);

        Route::get("setbroadcast", [ApiController::class, 'setbroadcast']);

        Route::post("adddriveravailiblity", [ApiController::class, 'adddriveravailbility']);

        Route::get("getdriveravailiblitylist", [ApiController::class, 'getdriveravailiblitylist']);

        Route::post("updatedriveravailiblity", [ApiController::class, 'updatedriveravailbility']);

        Route::get("deletedriveravailiblity", [ApiController::class, 'deletedriveravailiblity']);

        Route::get("acceptrejectrequest", [ApiController::class, 'acceptrejectbroadcastrequest']);

        // Route::get("getcurrentlocation",[ApiController::class ,'getcurrentlocation']);

        Route::post("driverfeedback", [ApiController::class, 'driverfeedback']);

        // Route::get("getwallettransection",[ApiController::class,'getwallettransection']);

        Route::post("adddriverbankdetails", [ApiController::class, 'addbankdetails']);

        // Route::post("updatebankdetails",[ApiController::class,'updatebankdetails']);

        // Route::post("updatejobstatus",[ApiController::class ,'updatedriverjobstatus']);



        // Route::post("updatedriverstatus",[ApiController::class ,'updatestatususer']);

        // Route::get("riderhistory",[ApiController::class ,'riderhistory']);

        // Route::get("riderearning",[ApiController::class ,'riderearning']);

        // Route::get("notificationhistory",[ApiController::class ,'NotificationHistory']);

        // Route::get("schedulednotification",[ApiController::class ,'NotificationHistory']);
        Route::post('/punch-in', [ApiController::class, 'punchIn']);
        Route::post('/punch-out', [ApiController::class, 'punchOut']);
        Route::post("jobs", [ApiController::class, 'jobs']);
        Route::post("notification_jobs", [ApiController::class, 'notification_jobs']);
        Route::post("/get-driver-punch-in-out", [ApiController::class, 'getDriverPunchInOut']);
        Route::post("/update_qr_route", [ApiController::class, 'update_qr_route']);
        Route::post('employee_update/{id}', [ApiController::class, 'employee_update']);
        Route::post('inspection_answers/', [ApiController::class, 'inspection_form_answer']);
        Route::get("documentslist", [ApiController::class, 'getdocumentslist']);
        Route::post('assign-pluggable-job', [ApiController::class, 'assigend_plugable_job']);
        Route::get('optimize-route', [ApiController::class, 'getOptimizedRoute']);
        Route::get('scanned-pluggable-jobs', [ApiController::class, 'getScannedJobs']);
        Route::post('pluggable-jobs-update-status', [ApiController::class, 'pluggablejobsupdatestatus']);
    });

    Route::middleware('assistant')->group(function () {

        Route::get("getassistantuserdetails", [ApiController::class, 'getassistantuserdetails']);

        Route::post("addassistantproof", [ApiController::class, 'assistantproof']);

        Route::get("getassistantprooflist", [ApiController::class, 'getassistantproof']);

        Route::get("getassistantavailiblitylist", [ApiController::class, 'getassistantavailiblitylist']);

        Route::post("addassistantavailiblity", [ApiController::class, 'addassistantavailiblity']);

        Route::post("updateassistantavailiblity", [ApiController::class, 'updateassistantavailiblity']);

        Route::get("deleteassistantavailiblity", [ApiController::class, 'deleteassistantavailiblity']);
    });

    // Protected job details route
    Route::middleware('auth:sanctum')->group(function () {
        Route::get("getdetailsjob", [ApiController::class, 'getdetailbyjob']);
    });

    // Route::middleware('assistant')->group(function () {
    //     // Route::post("updateprofile",[ApiController::class,'updateprofile']);
    // });

    Route::middleware('driver_or_assistant')->group(function () {

        Route::get("getsettings", [ApiController::class, 'getsettings']);

        Route::post("jobcompleted", [ApiController::class, 'jobcompleted']);

        Route::post("updatebankdetails", [ApiController::class, 'updatebankdetails']);

        Route::post("updatedriverstatus", [ApiController::class, 'updatestatususer']);

        Route::get("getwallettransection", [ApiController::class, 'getwallettransection']);

        Route::post("adddriverbankdetails", [ApiController::class, 'addbankdetails']);

        Route::get("getcurrentlocation", [ApiController::class, 'getcurrentlocation']);

        Route::post("updatejobstatus", [ApiController::class, 'updatedriverjobstatus']);

        // Route::get("checkjobstatus",[ApiController::class ,'checkjobstatus']);
        // Route::middleware(['throttle:none'])->group(function () {
        Route::get("checkjobstatus", [ApiController::class, 'checkjobstatus']);
        // });

        Route::get("riderearning", [ApiController::class, 'riderearning']);

        Route::get("riderhistory", [ApiController::class, 'riderhistory']);

        Route::get("notificationhistory", [ApiController::class, 'NotificationHistory']);

        // Route::get("getuserdetails",[ApiController::class ,'getuserdetails']);

        Route::post("updateprofile", [ApiController::class, 'updateprofile']);

        Route::post("forgetpassword", [ApiController::class, 'forget_password']);

        Route::get("deleteaccount", [ApiController::class, 'deleteaccount']);

        Route::post("logout", [ApiController::class, 'logout']);

        Route::post("uploadjobdocument", [ApiController::class, 'uplaodjobdocument']);
    });

    // Protected password change and job applicant data routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post("changepassword", [ApiController::class, 'change_password']);
        Route::post('/job_applicant_data', [ApiController::class, 'job_applicant_data']);
    });


    //Customer

    Route::group(['prefix' => 'customer'], function () {
        Route::post('register', [ApiController::class, 'customer_register']);
        Route::post('login', [ApiController::class, 'customer_login']);
        Route::post('logout', [ApiController::class, 'customer_logout']);
        Route::delete('delete_account', [ApiController::class, 'customer_delete_account']);
        Route::get('profile', [ApiController::class, 'get_customer_profile']);
        Route::post('profile/update', [ApiController::class, 'update_customer_profile']);
        Route::post('forgot_password', [ApiController::class, 'customer_forget_password']);
        Route::post('change_password', [ApiController::class, 'customer_change_password']);
        Route::get("service", [ApiController::class, 'getcustomerservicelist']);
        Route::get("service_categories", [ApiController::class, 'customer_categories']);
        Route::post('feedback', [ApiController::class, 'customer_feedback']);
        Route::post('complain', [ApiController::class, 'customer_complain']);
        Route::post('ride_history', [ApiController::class, 'customer_ride_history']);
        Route::post('complain_list', [ApiController::class, 'customer_complaint_list']);
        Route::post('update_status', [ApiController::class, 'updateCustomerStatus']);
        Route::post('near_driver', [ApiController::class, 'nearbyDrivers']);
        Route::post('cancle_job', [ApiController::class, 'customer_cancle_job']);
        Route::post('get_customer_location', [ApiController::class, 'getCustomerCurrentLocation']);
        Route::post('estimate', [ApiController::class, 'customerEstimatePrice']);
        Route::post('job_place', [ApiController::class, 'customer_job_create']);
        Route::get("customer_special_assistants", [ApiController::class, 'customer_special_assistants']);
        Route::get("notification_history", [ApiController::class, 'customer_notification_history']);
        Route::get('add-dummy-notifications', [ApiController::class, 'addDummyCustomerNotifications']);
        Route::post('scheduled_job', [ApiController::class, 'customer_scheduled_job']);
    });
    // Protected job response and details routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('job_response', [ApiController::class, 'jobResponse']);
        Route::post('get_details', [ApiController::class, 'getJobDetails']);
    });

    Route::get('aboutus', [ApiController::class, 'about_us']);
    Route::get('policy', [ApiController::class, 'policy']);
});
