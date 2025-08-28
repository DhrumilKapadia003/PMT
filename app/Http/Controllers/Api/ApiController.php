<?php

namespace App\Http\Controllers\Api;

use App\Models\DriverLocationTrack;
use App\Models\GeoLocation;
use App\Models\JobCustomerDriverNotification;
use App\Models\ServiceDocuments;
use App\Models\SpecialAssistantDocument;
use App\Models\Subscription;
use App\Models\SettingsConfiguration;
use App\Models\ScanPluggableJob;
use App\Models\Invoice;
use App\Models\PluggableJob;
use App\Models\Page;
use Brackets\AdminAuth\Models\AdminUser;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\ProfileSetting;
use Illuminate\Support\Arr;
use App\Models\VehicleLocation;
use Illuminate\Support\Facades\File;
// use Carbon\Carbon;
use Exception;
use App\Models\InspectionForm;
use App\Models\CustomerLocation;
use App\Models\CancellationPolicy;
use App\Models\VendorSetPricing;
use App\Models\CustomerFeedback;
use App\Events\JobStatusChecked;
use Illuminate\Validation\Rule;
use App\Models\DriverProof;
use App\Models\CustomerNotificationHistory;
use App\Models\CustomerComplain;
use App\Models\AssistantCertificate;
use App\Models\AssistantAvailbility;
use App\Models\DriverDocument;
use App\Models\DriverAvailiblity;
use App\Models\DriverFeedback;
use App\Models\InspectionAnswer;
use App\Models\DriverLocation;
use App\Models\Transaction;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Route;
use App\Models\Job;
use App\Models\JobLocation;
use App\Models\Provider;
use App\Models\Vehicle;
use App\Models\Vendor;
use App\Models\SpecialAssistance;
use Carbon\Carbon;
use App\Models\ServiceCategory;
use App\Models\Assistant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Validator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
// use DB;
use Illuminate\Support\Facades\DB;
use App\Services\FCMService;
use Illuminate\Support\Facades\Storage;
use App\Models\driver_vehicle;
use App\Mail\forgetPasswordotp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\BaseController as BaseController;
use App\Models\DailyAttendance;
use App\Notifications\AdminNotification;

/**
 * API Controller for handling all API requests
 * 
 * This controller manages all API endpoints for the PMT application including
 * user registration, authentication, job management, driver operations,
 * customer operations, and various business logic operations.
 * 
 * @package App\Http\Controllers\Api
 * @author PMT Development Team
 * @version 1.0
 */
class ApiController extends BaseController
{
    /**
     * Firebase Cloud Messaging service instance
     * 
     * @var FCMService
     */
    protected $fcmService;

    /**
     * Constructor for ApiController
     * 
     * @param FCMService $fcmService Firebase Cloud Messaging service
     */
    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Calculate age from date of birth
     * 
     * @param string $dateOfBirth Date of birth in Y-m-d format
     * @return int Age in years
     */
    public function calculateAge($dateOfBirth)
    {
        // dd($dateOfBirth);
        $dob = new \DateTime($dateOfBirth); // Use \DateTime instead of App\Http\Controllers\Api\DateTime
        $now = new \DateTime();
        $age = $now->diff($dob)->y;
        return $age;
    }

    /**
     * Register a new user (driver, assistant, or job applicant)
     * 
     * @param Request $request The HTTP request containing user registration data
     * @return \Illuminate\Http\JsonResponse
     */
    function register(Request $request)
    {
        $user_role = $request->userRole == 'job_applicant';

        if ($user_role) {
            $validator = Validator::make(
                $request->all(),
                [
                    'userRole' => 'required|string|in:driver,assistant,job_applicant',
                    'first_name' => 'required|string',
                    'middle_name' => 'required|string',
                    'last_name' => 'required|string',
                    'email' => 'required|string|email|max:256|unique:drivers,email',
                    'phone_number' => 'required|numeric',  // Only required, not unique for job_applicant
                    // 'password' => 'required|string|min:8',
                    'address' => 'required|string',
                    'ssn' => 'required|string|unique:drivers,ssn',
                    'dob' => 'required|date|before:-18 years',
                    'is_on_special_assistant' => 'nullable',

                    // Driver-specific fields
                    // 'driver_pin' => $request->userRole == 'driver' ? 'required|string|unique:drivers,driver_pin' : '',
                    // 'license_number' => $request->userRole == 'driver' ? 'required|string|unique:drivers,license_number' : '',
                    // 'license_expiry_date' => $request->userRole == 'driver' ? 'required' : '',
                    // 'working_hours' => $request->userRole == 'driver' ? 'required|numeric' : '',
                    'services' => $request->userRole == 'driver' ? 'required|string' : '',
                    'can_servce_kids' => $request->userRole == 'driver' ? 'required|boolean' : '',

                    // Assistant-specific fields
                    // 'payroll_number' => $request->userRole == 'assistant' ? 'required|string|unique:drivers,payroll_number' : '',
                    // 'assistant_pin' => $request->userRole == 'assistant' ? 'required|string|unique:drivers,assistant_pin' : '',
                    // 'driver_license_number' => $request->userRole == 'assistant' ? 'nullable' : '',

                    'country_code' => 'required|string',
                    'fcm_token' => 'nullable|string'
                ],
                [
                    'userRole.required' => 'The user role is required.',
                    'userRole.string' => 'The user role should be a string.',
                    'userRole.in' => 'Invalid user role specified.',
                    'email.required' => 'The email address is required.',
                    'email.string' => 'The email address should be a string.',
                    'email.email' => 'The email address should be a valid email address.',
                    'email.max' => 'The email address should not exceed 256 characters.',
                    'email.unique' => 'The email address is already taken.',
                    'phone_number.required' => 'The phone number is required.',
                    'phone_number.numeric' => 'The phone number should be numeric.',
                    'phone_number.digits' => 'The phone number should be 10 digits.',
                    'phone_number.regex' => 'The phone number is not in a valid format.',
                    // 'password.required' => 'The password is required.',
                    // 'password.string' => 'The password should be a string.',
                    // 'password.min' => 'The password should be at least 8 characters long.',
                    'address.required' => 'The address is required.',
                    'address.string' => 'The address should be a string.',
                    'ssn.required' => 'The SSN is required.',
                    'ssn.string' => 'The SSN should be a string.',
                    'ssn.unique' => 'The SSN is already registered.',
                    'dob.required' => 'The date of birth is required.',
                    'dob.before' => 'You must be at least 18 years old.',
                    // 'driver_pin.required' => 'The driver pin is required.',
                    'country_code.required' => 'The country code is required.',
                    // 'driver_pin.string' => 'The driver pin should be a string.',
                    // 'driver_pin.unique' => 'The driver pin is already taken.',
                    // 'license_number.required' => 'The license number is required.',
                    // 'license_number.string' => 'The license number should be a string.',
                    // 'license_number.unique' => 'The license number is already taken.',
                    // 'payroll_number.required' => 'The payroll number is required.',
                    // 'payroll_number.string' => 'The payroll number should be a string.',
                    // 'payroll_number.unique' => 'The payroll number is already taken.',
                    // 'license_expiry_date.required' => 'The license expiry date is required.',
                    // 'working_hours.required' => 'The working hours are required.',
                    // 'working_hours.numeric' => 'The working hours should be numeric.',
                    'services.required' => 'The services field is required.',
                    'services.string' => 'The services field should be a string.',
                    'can_servce_kids.required' => 'The can serve kids field is required.',
                    'can_servce_kids.boolean' => 'The can serve kids field should be true or false.',
                    // 'assistant_pin.required' => 'The assistant pin is required.',
                    // 'assistant_pin.string' => 'The assistant pin should be a string.',
                    // 'assistant_pin.unique' => 'The assistant pin is already taken.',
                    // 'driver_license_number.required' => 'The driver license number is required.',
                    // 'driver_license_number.string' => 'The driver license number should be a string.',
                    // 'driver_license_number.unique' => 'The driver license number is already taken.',
                ]
            );
        } else {
            $validator = Validator::make(
                $request->all(),
                [
                    'userRole' => 'required|string|in:driver,assistant,job_applicant',
                    'first_name' => 'required|string',
                    'middle_name' => 'required|string',
                    'last_name' => 'required|string',
                    'email' => 'required|string|email|max:256|unique:drivers,email',
                    'phone_number' => 'required|numeric|unique:drivers,phone_number', // Unique for driver and assistant
                    // 'password' => 'required|string|min:8',
                    'address' => 'required|string',
                    'ssn' => 'required|string|unique:drivers,ssn',
                    'dob' => 'required|date|before:-18 years',
                    'is_on_special_assistant' => 'nullable',

                    // Driver-specific fields
                    // 'driver_pin' => $request->userRole == 'driver' ? 'required|string|unique:drivers,driver_pin' : '',
                    // 'license_number' => $request->userRole == 'driver' ? 'required|string|unique:drivers,license_number' : '',
                    // 'license_expiry_date' => $request->userRole == 'driver' ? 'required' : '',
                    // 'working_hours' => $request->userRole == 'driver' ? 'required|numeric' : '',
                    'services' => $request->userRole == 'driver' ? 'required|string' : '',
                    'can_servce_kids' => $request->userRole == 'driver' ? 'required|boolean' : '',

                    // Assistant-specific fields
                    // 'payroll_number' => $request->userRole == 'assistant' ? 'required|string|unique:drivers,payroll_number' : '',
                    // 'assistant_pin' => $request->userRole == 'assistant' ? 'required|string|unique:drivers,assistant_pin' : '',
                    // 'driver_license_number' => $request->userRole == 'assistant' ? 'nullable' : '',

                    'country_code' => 'required|string',
                    'fcm_token' => 'nullable|string'
                ],
                [
                    'userRole.required' => 'The user role is required.',
                    'userRole.string' => 'The user role should be a string.',
                    'userRole.in' => 'Invalid user role specified.',
                    'email.required' => 'The email address is required.',
                    'email.string' => 'The email address should be a string.',
                    'email.email' => 'The email address should be a valid email address.',
                    'email.max' => 'The email address should not exceed 256 characters.',
                    'email.unique' => 'The email address is already taken.',
                    'phone_number.required' => 'The phone number is required.',
                    'phone_number.numeric' => 'The phone number should be numeric.',
                    'phone_number.digits' => 'The phone number should be 10 digits.',
                    'phone_number.regex' => 'The phone number is not in a valid format.',
                    'phone_number.unique' => 'The phone number is already registered.',
                    // 'password.required' => 'The password is required.',
                    // 'password.string' => 'The password should be a string.',
                    // 'password.min' => 'The password should be at least 8 characters long.',
                    'address.required' => 'The address is required.',
                    'address.string' => 'The address should be a string.',
                    'ssn.required' => 'The SSN is required.',
                    'ssn.string' => 'The SSN should be a string.',
                    'ssn.unique' => 'The SSN is already registered.',
                    'dob.required' => 'The date of birth is required.',
                    'dob.before' => 'You must be at least 18 years old.',
                    // 'driver_pin.required' => 'The driver pin is required.',
                    'country_code.required' => 'The country code is required.',
                    // 'driver_pin.string' => 'The driver pin should be a string.',
                    // 'driver_pin.unique' => 'The driver pin is already taken.',
                    // 'license_number.required' => 'The license number is required.',
                    // 'license_number.string' => 'The license number should be a string.',
                    // 'license_number.unique' => 'The license number is already taken.',
                    // 'payroll_number.required' => 'The payroll number is required.',
                    // 'payroll_number.string' => 'The payroll number should be a string.',
                    // 'payroll_number.unique' => 'The payroll number is already taken.',
                    // 'license_expiry_date.required' => 'The license expiry date is required.',
                    // 'working_hours.required' => 'The working hours are required.',
                    // 'working_hours.numeric' => 'The working hours should be numeric.',
                    'services.required' => 'The services field is required.',
                    'services.string' => 'The services field should be a string.',
                    'can_servce_kids.required' => 'The can serve kids field is required.',
                    'can_servce_kids.boolean' => 'The can serve kids field should be true or false.',
                    // 'assistant_pin.required' => 'The assistant pin is required.',
                    // 'assistant_pin.string' => 'The assistant pin should be a string.',
                    // 'assistant_pin.unique' => 'The assistant pin is already taken.',
                    'driver_license_number.required' => 'The driver license number is required.',
                    // 'driver_license_number.string' => 'The driver license number should be a string.',
                    // 'driver_license_number.unique' => 'The driver license number is already taken.',
                ]
            );
        }

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }


        // if ($validator->fails()) {
        //     $response = [
        //         'success' => false,
        //         'error' => true,
        //         'message' => $validator->errors()  // This will return all validation errors
        //     ];
        //     return response()->json($response);
        // }


        $age = $this->calculateAge($request->dob);
        $input['age'] = $age;

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only([
            'first_name',
            'last_name',
            'middle_name',
            'email',
            'phone_number',
            'country_code',
            'dob',
            'gender',
            'address',
            'city',
            'state_id',
            'country_id',
            'postal_code',
            'device_type',
            'language',
            'password',
            'services',
            'can_servce_kids',
            'employee_type',
            'is_on_special_assistant',
            'special_assistance',
            'is_applicant',
            'fcm_token'
        ]);

        if (isset($input['country_code'])) {
            $input['country_code'] = str_replace('+', '', $input['country_code']);
        }
        // $input['password'] = bcrypt($request->password);


        $role = DB::table('roles')->where('name', $request->userRole)->first();
        if (!$role) {
            return response()->json([
                'success' => false,
                // 'error' => true,
                'message' => 'Role not found for ' . $request->userRole
            ]);
        }

        if ($request->userRole === 'job_applicant') {
            $driver = Driver::where('phone_number', $request->phone_number)->where('employee_type', 2)->first();
            // dd($driver);
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'error' => true,
                    'message' => 'Job Applicant Not Found'
                ]);
            }

            // Update existing driver data
            // dd($request->password);
            $input['service_ids'] = $request->services;
            $input['employee_type'] = $driver->employee_type;
            $input['is_service_kids'] = $request->can_servce_kids;
            $input['prefer_type'] = $request->employee_type;
            $input['birth_date'] = $request->dob;
            $input['fcm_token'] = $request->fcm_token;
            $input['is_on_special_assistant'] = $request->is_on_special_assistant;
            $input['special_assistant_ids'] = $request->special_assistance;
            $input['is_created_from'] = 'provider';
            $input['is_applicant'] = $request->is_applicant;
            $driver->update($input);
            if ($driver && $driver->provider_id) {
                $provider_data = Provider::where('id', $driver->provider_id)->first();

                if ($provider_data && $provider_data->admin_id) {
                    $admin_user = AdminUser::where('id', $provider_data->admin_id)->first();

                    if ($admin_user) {
                        $title = "Job Applicant sent Request";
                        $description = "Job Applicant #{$driver->first_name} {$driver->last_name} has filled form please approved as driver or assistant.";

                        // Construct the correct route using the driver ID
                        $link = url("admin/drivers/{$driver->id}/edit");
                        $type = 'driver_proof';

                        $admin_user->notify(new AdminNotification($title, $description, $admin_user->id, $type, $link));
                    } else {
                        \Log::warning("Admin user not found for admin ID: {$provider_data->admin_id}");
                    }
                } else {
                    \Log::warning("Provider data not found or missing admin_id for provider ID: {$driver->provider_id}");
                }
            } else {
                \Log::warning("Driver not found or missing provider_id for driver ID: {$user->driver_id}");
            }

            // $userRole = $driver->employee_type == 0 ? 'driver' : 'assistant';
            $userRole = $request->employee_type === 2
                ? 'job_applicant'
                : ($request->employee_type === 1
                    ? 'assistant'
                    : 'driver');


            return response()->json([
                'success' => true,
                'message' => 'Job Applicant Data Updated Successfully',
                'data' => $driver,
                'userRole' => ucfirst($userRole)
            ]);
        }

        if ($request->userRole === 'driver') {
            $input['service_ids'] = $request->services;
            $input['is_service_kids'] = $request->can_servce_kids;
            $input['birth_date'] = $request->dob;
            $input['role_id'] = $role->id;
            $input['fcm_token'] = $request->fcm_token;
            $input['is_on_special_assistant'] = $request->is_on_special_assistant;
            $input['is_created_from'] = 'freelancer';
            $input['employee_type'] = $request->employee_type;
            $input['is_applicant'] = $request->is_applicant;
            $user = Driver::create($input);
        } elseif ($request->userRole === 'assistant') {
            $input['fcm_token'] = $request->fcm_token;
            $input['role_id'] = $role->id;
            $input['is_on_special_assistant'] = $request->is_on_special_assistant;
            $input['employee_type'] = $request->employee_type;
            $input['is_applicant'] = $request->is_applicant;
            $user = Driver::create($input);
        }

        $success = [
            'userRole' => $request->userRole == 'job_applicant' ? 'driver' : $request->userRole,
            'id' => $user->id,
            'first_name' => $user->first_name,
            'middle_name' => $user->middle_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'phone' => $user->phone_number,
            'address' => $user->address,
            'dob' => $request->userRole === 'driver' ? $user->birth_date : $user->dob,
            'token' => $user->createToken('MyApp')->accessToken
        ];

        if ($request->userRole === 'driver') {
            $success['license_number'] = $user->license_number;
        } elseif ($request->userRole === 'assistant') {
            $success['payroll_number'] = $user->payroll_number;
        }


        if ($request->userRole === 'job_applicant') {
            $request->userRole === 'driver';
        }

        return $this->sendResponse($success, ucfirst($request->userRole) . ' Register Successfully.');
    }


    public function login(Request $request)
    {
        $rules = [
            'phone_number' => 'required|numeric|digits:10',
            'password' => 'required',
            'fcm_token' => 'nullable|string'
        ];

        $messages = [
            'phone_number.required' => 'The phone number fsield is required.',
            'phone_number.numeric' => 'The phone number must be a valid number.',
            'phone_number.digits' => 'The phone number must be exactly 10 digits.',
            'password.required' => 'The password field is required.',
            'fcm_token.string' => 'The FCM token must be a string.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        $credentials = $request->only('phone_number', 'password');

        $driverAttempt = ['phone_number' => $request->phone_number, 'password' => $request->password];
        $assistantAttempt = ['phone_number' => $request->phone_number, 'password' => $request->password];

        if (Auth::guard('driver')->attempt($driverAttempt)) {
            $user = Auth::guard('driver')->user();
            $role = $user->role()->first()->name;


            if ($request->has('fcm_token')) {
                $user->fcm_token = $request->fcm_token;
                $user->save();

                // DB::table('fcm_tokens')->insert([
                //     'fcm_token' => $request->fcm_token,
                //     'driver_id' => $user->id,
                //     'created_at' => now(),
                //     'updated_at' => now(),
                // ]);
            }

            $userArray = $user->toArray();

            $userArray['isVerifiedDriver'] = $user->status;
            $userArray['is_service_kids'] = (string) $user->is_service_kids;

            $userArray['isOnline'] = 0;
            $userArray['isAvailble'] = 0;
            $userArray['login_status'] = (string) $userArray['login_status'];

            //changed
            $userArray['status'] = (string) $user->status;
            $userArray['wallet_balance'] = (string) $user->wallet_balance;
            $userArray['language'] = (string) $user->language;
            $userArray['state_id'] = (string) $user->state_id;
            $userArray['country_id'] = (string) $user->country_id;
            $userArray['earnings'] = (string) $user->earnings;
            $userArray['is_service_kids'] = (string) $user->is_service_kids;
            $userArray['provider_id'] = (string) $user->provider_id;
            $userArray['created_by'] = (string) $user->created_by;
            $userArray['role_id'] = (string) $user->role_id;
            $userArray['is_on_special_assistance'] = (string) $user->is_on_special_assistance;
            $userArray['phone_verified'] = (string) $user->phone_verified;
            $userArray['email_verified'] = (string) $user->email_verified;
            $userArray['age'] = (string) $user->age;
            $userArray['working_hours'] = (string) $user->aworking_hours;

            $userArray['is_driver_online'] = (string) $user->is_driver_online;
            $userArray['latitude'] = (string) $user->latitude;
            $userArray['longitude'] = (string) $user->longitude;
            $userArray['isVerifiedDriver'] = (string) $user->status;
            $userArray['isOnline'] = (string) $user->isOnline;
            $userArray['isAvailble'] = (string) $user->isAvailble;
            $userArray['special_assistant_id'] = (string) $user->special_assistant_id;

            array_walk_recursive($userArray, function (&$value) {
                $value = $value ?? '';
            });

            $token = $user->createToken('driverToken')->accessToken;

            if ($token) {
                // dd($request->fcm_token);
                // Store token in fcm_tokens table
                DB::table('fcm_tokens')->insert([
                    'fcm_token' => $request->fcm_token, // Store the access token,
                    'token' => $token,
                    'driver_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if ($token) {
                $user->token = $token;
                $user->save();
            }

            return $this->sendResponse([
                'user' => $userArray,
                'role' => $role,
                'token' => $token,
            ], 'Driver login successfully');
        } elseif (Auth::guard('driver')->attempt($assistantAttempt)) {
            $user = Auth::guard('driver')->user();
            $role = $user->role()->first()->name;

            // dd($user);

            if ($request->has('fcm_token')) {
                $user->fcm_token = $request->fcm_token;
                $user->save();
            }

            $userArray = $user->toArray();
            array_walk_recursive($userArray, function (&$value) {
                $value = $value ?? '';
            });

            $userArray['isVerifiedDriver'] = "";
            $userArray['is_service_kids'] = "";

            $userArray['isOnline'] = 0;
            $userArray['isAvailble'] = 0;
            $userArray['login_status'] = "";

            //changed
            $userArray['status'] = "";
            $userArray['business_name'] = "";
            $userArray['business_address'] = "";
            $userArray['main_line_phone'] = "";
            $userArray['business_tdlr'] = "";
            $userArray['business_ein'] = "";
            $userArray['agent_contact_info'] = "";
            $userArray['hear_about_tug'] = "";
            $userArray['request_territory'] = "";
            $userArray['dispatch_system'] = "";
            $userArray['year_business'] = "";
            $userArray['electronic_signature'] = "";
            $userArray['social_id'] = "";
            $userArray['social_type'] = "";
            $userArray['electronic_signature'] = "";
            $userArray['salt'] = "";
            $userArray['invite_code'] = "";
            $userArray['referral_code'] = "";
            $userArray['check_all'] = "";
            $userArray['gender'] = "";
            $userArray['profile_description'] = "";
            $userArray['driver_certificate'] = "";
            $userArray['phone_verified'] = "";
            $userArray['email_verified'] = "";
            $userArray['service_ids'] = "";
            $userArray['postal_code'] = "";
            $userArray['device_type'] = "";
            $userArray['device_token'] = "";
            $userArray['login_token'] = "";
            $userArray['reset_pass_token'] = "";
            $userArray['service_description'] = "";
            $userArray['currency'] = "";
            $userArray['last_seen'] = "";
            $userArray['account_holder_name'] = "";
            $userArray['bank_name'] = "";
            $userArray['bank_location'] = "";
            $userArray['bank_code'] = "";
            $userArray['bank_account_number'] = "";
            $userArray['bank_state_id'] = "";
            $userArray['invite_code'] = "";
            $userArray['availble_slots'] = "";
            $userArray['address'] = "";
            $userArray['city'] = "";
            $userArray['payment_email'] = "";
            $userArray['driver_pin'] = "";
            $userArray['license_number'] = "";
            $userArray['expiry_date'] = "";
            $userArray['service_id'] = "";
            $userArray['deleted_at'] = "";
            $userArray['salary_type'] = "";
            $userArray['is_created_from'] = "";
            $userArray['image_url'] = "";
            $userArray['manage_document'] = "";
            $userArray['manage_bankdetails'] = "";
            $userArray['driver_availiblity'] = "";

            $userArray['wallet_balance'] = "";
            $userArray['language'] = "";
            $userArray['state_id'] = "";
            $userArray['country_id'] = "";
            $userArray['earnings'] = "";
            $userArray['is_service_kids'] = "";
            $userArray['provider_id'] = "";
            $userArray['role_id'] = (string) $user->role_id;
            $userArray['is_on_special_assistance'] = "";
            $userArray['phone_verified'] = "";
            $userArray['email_verified'] = "";
            $userArray['age'] = (string) $user->age;
            $userArray['working_hours'] = "";

            $userArray['is_driver_online'] = "";
            $userArray['latitude'] = "";
            $userArray['longitude'] = "";
            $userArray['isVerifiedDriver'] = "";
            $userArray['isOnline'] = "";
            $userArray['isAvailble'] = "";
            $userArray['birth_date'] = $userArray['dob'];
            $userArray['special_assistant_id'] = (string) $userArray['special_assistant_id'];
            $userArray['created_by'] = (string) $userArray['created_by'];


            unset($userArray['dob']);
            unset($userArray['password']);

            $token = $user->createToken('assistantToken')->accessToken;


            if ($token) {
                $user->token = $token;
                $user->save();

                DB::table('fcm_tokens')->insert([
                    'fcm_token' => $request->fcm_token,
                    'token' => $token,
                    'assistant_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $this->sendResponse([
                'user' => $userArray,
                'role' => $role,
                'token' => $token,
            ], 'Assistant login successfully');
        } else {
            return $this->sendError('Invalid credentials. Please check your phone number and password.', [], 200);
        }
    }


    protected function formatDriverArray($user)
    {
        $userArray = $user->toArray();
        // Apply necessary formatting for the driver user
        array_walk_recursive($userArray, function (&$value) {
            $value = $value ?? '';
        });
        return $userArray;
    }

    protected function formatAssistantArray($user)
    {
        $userArray = $user->toArray();
        // Apply necessary formatting for the assistant user
        array_walk_recursive($userArray, function (&$value) {
            $value = $value ?? '';
        });
        return $userArray;
    }

    public function forgetPassword(Request $request)
    {
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
        ], [
            'email.required' => 'The Email ID field is required.',
            'email.email' => 'The Email ID should be a string.',
            'email.email' => 'The Email ID should have a valid email format.',
            'email.unique' => 'The Email ID is already taken.',
            'email.max' => 'The Email ID should not exceed 256 characters.'
        ]);
        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        if (Auth::guard('driver-api')->check()) {
            $user = Driver::findOrFail($user->id);

            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            $user->otp = $otp;
            $user->save();
        } elseif (Auth::guard('assistant-api')->check()) {
            $user = Assistant::findOrFail($user->id);

            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            $user->otp = $otp;
            $user->save();
        }

        if (!$user) {
            // If no franchise found with the provided email, return an error response
            return $this->sendError('Invalid Email.', 'Please provide a valid email address.');
        }

        try {
            Mail::to($user->email)->send(new forgetPasswordotp($user->email, $otp, $user->id));
        } catch (\Exception $e) {
            \Log::error('Error sending email: ' . $e->getMessage());
            // Handle the error, perhaps notify the user that OTP could not be sent
            return $this->sendError('Error sending email');
        }
        return $this->sendResponse($user, 'Forget Password OTP sent successfully.');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'mobile_number' => 'required|min:10',
                'new_password' => 'required|min:8',
                'confirm_password' => 'required|min:8|same:new_password'
            ],
            [
                'mobile_number.required' => 'The Mobile Number is required.',
                'mobile_number.min' => 'The Mobile Number must be at least 10 digits.',
                'confirm_password.required' => 'The Confirm Password is required.',
                'confirm_password.min' => 'The Confirm Password must be at least 8 characters.',
                'confirm_password.same' => 'The Confirm Password must match the New Password.',
                'new_password.required' => 'The New Password is required.',
                'new_password.min' => 'The New Password must be at least 8 characters.',
            ]
        );

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        // Find the user (driver or assistant) by mobile number
        $driver = Driver::where('phone_number', $request->mobile_number)->first();
        $assistant = Assistant::where('phone_number', $request->mobile_number)->first();

        if (!$driver && !$assistant) {
            return response()->json([
                'error' => true,
                'success' => false,
                'message' => 'The mobile number is not registered.'
            ], 404);
        }

        $user = $driver ?: $assistant;

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'error' => false,
            'success' => true,
            'message' => 'Password changed successfully!'
        ], 200);
    }


    public function getservicelist()
    {
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();
        if ($user) {
            $services = collect();
            if ($user->provider_id) {
                $provider = Provider::find($user->provider_id);

                if ($provider && $provider->provider_selected_services) {
                    $ids = array_filter(explode(',', $provider->provider_selected_services));
                    $services = Service::whereIn('id', $ids)->get();

                    foreach ($services as $service) {
                        // Fetch and attach category
                        $category = ServiceCategory::find($service->category_id);
                        $service->category = $category;
                        foreach ($service->getAttributes() as $key => $value) {
                            if (is_null($value)) {
                                $service->$key = new \stdClass();
                            }
                        }
                        if ($category) {
                            foreach ($category->getAttributes() as $key => $value) {
                                if (is_null($value)) {
                                    $category->$key = new \stdClass();
                                }
                            }
                        }
                    }
                }
            }

            return $this->sendResponse($services, 'Filtered Service list with Categories');
        } else {
            $services = Service::all(); // Fetch all services

            foreach ($services as $service) {
                // For each service, fetch its category
                $category = ServiceCategory::find($service->category_id);

                // Add category information to the service object
                $service->category = $category;

                // Convert null values to empty strings for service attributes
                foreach ($service->getAttributes() as $key => $value) {
                    if (is_null($value)) {
                        $service->$key = new \stdClass();
                    }
                }

                // Convert null values to empty strings for category attributes
                if ($category) {
                    foreach ($category->getAttributes() as $key => $value) {
                        if (is_null($value)) {
                            $category->$key = new \stdClass();
                        }
                    }
                }
            }
        }

        return $this->sendResponse($services, 'All Service list with Categories');
    }

    public function addvehicle(Request $request)
    {

        $user = Auth::guard('driver-api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized user.'
            ]);
        }
        $validator = Validator::make(
            $request->all(),
            [
                'service' => ['required', 'string', 'regex:/^(\d+,)*\d+$/'],
                'name' => 'required|string',
                'transport_capacity' => 'required|numeric',
                'service_capacity' => 'required|numeric',
                'status' => 'required|boolean',
                'make' => 'required|string',
                'model' => 'required|string',
                'license_plate_number' => 'required|string',
                'license_expiry_date' => 'nullable|date',
                'garaging_site' => 'required',
                'active_time' => 'required',
                'vehicle_images' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ],
            [
                'service.required' => 'Service field is required.',
                'service.string' => 'Service must be a string.',
                'service.regex' => 'Service must be a comma-separated list of numbers.',
                'name.required' => 'Name field is required.',
                'name.string' => 'Name must be a string.',
                'transport_capacity.required' => 'Transport capacity field is required.',
                'transport_capacity.numeric' => 'Transport capacity must be a number.',
                'service_capacity.required' => 'Service capacity field is required.',
                'service_capacity.numeric' => 'Service capacity must be a number.',
                'status.required' => 'Status field is required.',
                'status.boolean' => 'Status must be a boolean value.',
                'make.required' => 'Make field is required.',
                'make.string' => 'Make must be a string.',
                'model.required' => 'Model field is required.',
                'model.string' => 'Model must be a string.',
                // 'license_plate_number.required' => 'License plate number field is required.',
                'license_plate_number.string' => 'License plate number must be a string.',
                'license_expiry_date.required' => 'License expiry date field is required.',
                'license_expiry_date.date' => 'License expiry date must be a valid date.',
                'garaging_site.required' => 'Garaging site field is required.',
                'active_time.required' => 'Active time field is required.',
                // 'active_time.date_format' => 'Active time must be in valid time format (HH:MM).',
            ]
        );

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only([
            'name',
            'transport_capacity',
            'service_capacity',
            'license_plate_number',
            'license_expiry_date',
            'garaging_site',
            'active_time',
            'status',
            'service_category_id',
            'provider_id'
        ]);
        $service_ids = $user->service_ids;
        $capacity = $input['service_capacity'];
        $serviceIdArray = explode(',', $service_ids);
        $capacities = array_fill(0, count($serviceIdArray), $capacity);
        $input['service_capacity'] = implode(',', $capacities);
        // $input['service_category_id'] = $input['service'][0];
        $input['service_id'] =  $service_ids ? $service_ids  : "";
        // $input['service_category_ids'] = $input['service'];
        $input['driver_id'] = $user->id;
        $vehicle = Vehicle::create($input);

        if ($request->hasFile('vehicle_images')) {
            $image = $request->file('vehicle_images');
            $vehicle_image = $vehicle->addMedia($image)->toMediaCollection('vehicle_image');
        } else {
            $vehicle_image = $vehicle->getFirstMediaUrl('vehicle_image') ?? 'No vehicle Image';
        }
        if ($vehicle) {
            $driver = DB::table('drivers')
                ->where('id', $vehicle->driver_id)
                ->first();

            // Only create route if provider_id is NULL or empty string
            if ($driver && ($driver->provider_id == NULL || $driver->provider_id == '')) {

                $route_data = [
                    'name' => $vehicle->name,
                    'vehicle_id' => $vehicle->id,
                ];

                if ($driver->employee_type == 0) {
                    $route_data['driver_id'] = $vehicle->driver_id;
                } elseif ($driver->employee_type == 1) {
                    $route_data['driver_id'] = $vehicle->driver_id;
                }

                Route::create($route_data);
            }
        }
        $provider = Provider::where('id', $vehicle->provider_id)->first();
        $service = Service::where('id', $vehicle->service_category_id)->first();

        // Convert null values in the service object to empty strings
        $serviceArray = $service ? $this->convertNullToEmptyString($service->toArray()) : [];

        $success = [
            'id' => $vehicle->id,
            'name' => $vehicle->name,
            'driver_id' => $vehicle->driver_id,
            'transport_capacity' => $vehicle->transport_capacity,
            'service_capacity' => $vehicle->service_capacity,
            'service_category' => $vehicle->service_category_ids,
            'provider' => $vehicle->provider_id,
            'status' => $vehicle->status,
            'license_plate_number' => $vehicle->license_plate_number,
            'license_expiry_date' => $vehicle->license_expiry_date ?? '',
            'garaging_site' => $vehicle->garaging_site,
            'active_time' => $vehicle->active_time,
            'image_url' => $vehicle_image
        ];

        // Convert null values to empty strings
        $success = $this->convertNullToEmptyString($success);

        return $this->sendResponse($success, 'Vehicle Registered Successfully.');
    }

    private function convertNullToEmptyString($data)
    {
        foreach ($data as $key => $value) {
            if (is_null($value)) {
                $data[$key] = '';
            } elseif (is_array($value) || is_object($value)) {
                $data[$key] = $this->convertNullToEmptyString((array) $value);
            }
        }
        return $data;
    }

    public function driverProof(Request $request)
    {
        $user = Auth::guard('driver-api')->user();
        $validator = Validator::make(
            $request->all(),
            [
                // 'driver_id' => 'required|string|exists:services,id',
                'document_id' => 'required|string|exists:driver_documents,id',
                'expiry_date' => 'nullable',
                'status' => 'required|boolean',
                'images' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'issue_date' => 'nullable',
            ],
            [
                // 'driver_id.required' => 'The driver ID is required.',
                // 'driver_id.exists' => 'The selected driver ID does not exist.',
                'document_id.required' => 'The document ID is required.',
                'document_id.exists' => 'The selected document ID does not exist.',
                // 'expiry_date.required' => 'The expiry date is required.',
                // 'issue_date.required' => 'The expiry date is required.',
                // 'expiry_date.date_format' => 'The expiry date must be in the format Y-m-d H:i:s.',
                'status.required' => 'The status is required.',
                'status.boolean' => 'The status must be true or false.',
                'images.image' => 'The file must be an image.',
                'images.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
                'images.max' => 'The image may not be greater than 2048 kilobytes.',
            ]
        );

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only([
            'document_id',
            'expiry_date',
            'status',
            'issue_date'
        ]);

        $input['driver_id'] = $user->id;
        $user = DriverProof::create($input);

        if ($request->hasFile('images')) {
            $image = $request->file('images');
            $aadharcard_image = $user->addMedia($image)->toMediaCollection('image');
        } else {
            $aadharcard_image = $user->getFirstMediaUrl('image') ?? 'No Driver Document Image';
        }

        $success = [
            'id' => $user->id,
            'driver' => $user->driver_id,
            'document' => $user->document_id,
            'expiry_date' => $user->expiry_date,
            'issue_date' => $user->issue_date,
            'status' => $user->status,
            'image_url' => $user->image_url
        ];

        $driver = Driver::where('id', $user->driver_id)->first();
        // $provider = $driver->provider_id;
        // $provider_data = Provider::where('id', $provider)->first();
        // $provider_id = $provider_data->admin_id;
        // $admin_user = AdminUser::where('id', $provider_id)->first();

        // if ($admin_user) { // Check if admin user exists before notifying
        //     $title = "New Driver Proof Uploaded";
        //     $description = "Driver #{$driver->first_name} {$driver->last_name} has uploaded a new document.";
        //     $admin_user->notify(new AdminNotification($title, $description, $driver->id));
        // } else {
        //     \Log::warning("Admin user not found for provider ID: $provider_id");
        // }
        if ($driver && $driver->provider_id) {
            $provider_data = Provider::where('id', $driver->provider_id)->first();

            if ($provider_data && $provider_data->admin_id) {
                $admin_user = AdminUser::where('id', $provider_data->admin_id)->first();

                if ($admin_user) {
                    $title = "New Driver Proof Uploaded";
                    $description = "Driver #{$driver->first_name} {$driver->last_name} has uploaded a new document.";

                    // Construct the correct route using the driver ID
                    $link = url("admin/drivers/{$driver->id}/driver-proofs");
                    $type = 'driver_proof';

                    $admin_user->notify(new AdminNotification($title, $description, $admin_user->id, $type, $link));
                } else {
                    \Log::warning("Admin user not found for admin ID: {$provider_data->admin_id}");
                }
            } else {
                \Log::warning("Provider data not found or missing admin_id for provider ID: {$driver->provider_id}");
            }
        } else {
            \Log::warning("Driver not found or missing provider_id for driver ID: {$user->driver_id}");
        }

        return $this->sendResponse($success, 'Driver Document uploaded Successfully.');
    }


    public function getdocumentslist()
    {
        $user = Auth::guard('driver-api')->user();
        $driver = Driver::where('id', $user->id)->first();
        $serviceIds = explode(',', $driver->service_ids);

        // Fetch document IDs related to the driver's services
        $documentIds = ServiceDocuments::whereIn('service_id', $serviceIds)
            ->pluck('document_id')
            ->toArray();

        // Fetch general documents (is_general = 1)
        // $generalDocumentIds = DriverDocument::where('is_general', 1)
        //     ->pluck('id')
        //     ->toArray();
        $generalDocumentIds = [];

        if (!empty($driver->provider_id)) {
            $provider = Provider::find($driver->provider_id);
            if ($provider && !empty($provider->provider_selected_certificates)) {
                $selectedIds = array_filter(explode(',', $provider->provider_selected_certificates));

                // Fetch only documents with general_status = 1 among selected IDs
                $generalDocumentIds = DriverDocument::whereIn('id', $selectedIds)
                    ->where('is_general', 1)
                    ->pluck('id')
                    ->toArray();
            }
        } else {
            $generalDocumentIds = DriverDocument::where('is_general', 1)
                ->pluck('id')
                ->toArray();
        }


        $specialAssistantDocumentIds = [];
        if (!empty($driver->special_assistant_ids)) {
            $specialAssistantIds = explode(',', $driver->special_assistant_ids); // Convert to array

            $specialAssistantDocumentIds = SpecialAssistantDocument::whereIn('special_assistant_id', $specialAssistantIds)
                ->pluck('document_id')
                ->toArray();
        }

        // Merge service-related and general documents, then get unique values
        $allDocumentIds = array_unique(array_merge($documentIds, $generalDocumentIds, $specialAssistantDocumentIds));

        // Fetch document details
        $documents = DriverDocument::whereIn('id', $allDocumentIds)->get();

        // Convert collection to array and replace null values with empty strings
        $documentsArray = $documents->map(function ($doc) use ($documentIds, $specialAssistantDocumentIds) {
            // If document is in both service and special assistant, prioritize service (do not set is_general = 2)
            if (in_array($doc->id, $specialAssistantDocumentIds) && !in_array($doc->id, $documentIds)) {
                $doc->is_general = 2; // Mark special assistant documents
            }
            return $doc;
        })->toArray();

        array_walk_recursive($documentsArray, function (&$item) {
            $item = $item === null ? 0 : $item;
        });

        return $this->sendResponse($documentsArray, 'All Documents list');
    }


    public function adddocument(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'document_name' => 'required|string|unique:driver_documents',
                'status' => 'required|boolean',
            ],
            [
                'document_name.required' => 'The Document Name is required.',
                'document_name.unique' => 'The Document Name already exists.',
                'status.required' => 'The status is required.',
            ]
        );

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only(['document_name', 'status']);
        $user = DriverDocument::create($input);

        $success = [
            'id' => $user->id,
            'document' => $user->document_name,
            'status' => $user->status
        ];

        return $this->sendResponse($success, 'Document Added Successfully.');
    }
    public function deleteDocument($id)
    {
        $document = DriverProof::find($id);

        // dd($document);

        if (!$document) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Document not found.'
            ]);
        }

        $document->delete();

        return $this->sendResponse([], 'Document Deleted Successfully.');
    }

    public function updateDocument(Request $request, $id)
    {

        $document = DriverProof::find($id);

        if (!$document) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Document not found.'
            ]);
        }
        // dd($document);
        // $existingImage = $document->getFirstMedia('image');

        $document->clearMediaCollection('image');

        if ($request->hasFile('document_file')) {
            $imageFiles = $request->file('document_file');
            $media = $document->addMedia($imageFiles)->toMediaCollection('image');
            $imageUrl = $media->getUrl();
            // dd($imageUrl);
            // $imageFiles = is_array($imageFiles) ? $imageFiles : [$imageFiles];

            // $imageUrls = []; // To store URLs of all newly uploaded images.

            // foreach ($request->file('image') as $newImage) {
            //     // Add each new image to the 'avatar' collection.

            //     $media = $document->addMedia($newImage)->toMediaCollection('image');
            //     $imageUrls[] = $media->getUrl(); // Store the URL of each new image.
            // }
        }



        // $document->document_name = $request->input('document_name');
        $document->expiry_date = $request->input('expiry_date');
        $document->issue_date = $request->input('issue_date');
        $document->status = $request->input('status');
        $document->updated_at = now();
        $document->save();

        // $success = [
        //     'document' => $document,
        //     // 'success' => true,
        //     // 'error' => false,
        //     'id' => $document->id,
        //     // 'document' => $document->document_name,
        //     'status' => $document->status
        // ];

        return $this->sendResponse($document, 'Document Updated Successfully.');
    }


    public function setbroadcast()
    {
        $user = Auth::guard('driver-api')->user();
        $routes = Route::where('driver_id', $user->id)->get();

        $transformedJobs = collect();

        foreach ($routes as $route) {
            $jobs = Job::where('route_id', $route->id)->get();

            foreach ($jobs as $job) {
                $joblocation = DB::table('job_location')->where('job_id', $job->id)->get();
                $job->joblocation = $joblocation; // Add joblocation to each job object
                $transformedJob = collect($job)->map(function ($value, $key) {
                    return $value === null ? '' : $value;
                })->toArray();
                $transformedJobs->push($transformedJob); // Add transformed job to the collection
            }
        }

        return $this->sendResponse($transformedJobs, 'Broadcasted Jobs Successfully!');
    }

    public function acceptrejectbroadcastrequest(Request $request)
    {

        $user = Auth::guard('driver-api')->user();

        $responseMessage = '';

        $routes = Route::where('driver_id', $user->id)->get();
        $transformedJobs = collect();

        if ($request['accept']) {
            foreach ($routes as $route) {
                $jobs = Job::where('id', $request['job_id'])->get();

                foreach ($jobs as $job) {
                    $job->update(['status' => 3]);

                    $job->status = (string) $job->status;

                    $joblocations = DB::table('job_location')->where('job_id', $job->id)->get();

                    $transformedJoblocations = $joblocations->map(function ($joblocation) {
                        return collect($joblocation)->map(function ($value, $key) {
                            return $value === null ? '' : $value;
                        })->toArray();
                    });

                    $job->joblocation = $transformedJoblocations; // Add transformed joblocations to each job object
                    $transformedJob = collect($job)->map(function ($value, $key) {
                        return $value === null ? '' : $value;
                    })->toArray();
                    $transformedJobs->push($transformedJob); // Add transformed job to the collection

                }
            }

            $responseMessage = 'Accepted Jobs Successfully!';
        } else {

            $jobs = Job::where('id', $request['job_id'])->get(); // Retrieve jobs for rejection

            foreach ($jobs as $job) {
                $job->update(['status' => 7]); // Update status to 7 for rejection

                $job->status = (string) $job->status;

                $joblocations = DB::table('job_location')->where('job_id', $job->id)->get();

                $transformedJoblocations = $joblocations->map(function ($joblocation) {
                    return collect($joblocation)->map(function ($value, $key) {
                        return $value === null ? '' : $value;
                    })->toArray();
                });

                $job->joblocation = $transformedJoblocations; // Add transformed joblocations to each job object
                $transformedJob = collect($job)->map(function ($value, $key) {
                    return $value === null ? '' : $value;
                })->toArray();
                $transformedJobs->push($transformedJob); // Add transformed job to the collection
            }

            $responseMessage = 'Rejected Jobs Successfully!';
        }

        return $this->sendResponse($transformedJobs, $responseMessage);
    }

    public function getdriveravailiblitylist()
    {
        $user = Auth::guard('driver-api')->user();

        $driveravailiblities = DriverAvailiblity::where('driver_id', $user->id)->get();

        foreach ($driveravailiblities as $driveravailiblity) {
            $driver = Driver::where('id', $driveravailiblity->driver_id)->first();

            if ($driver) {
                // Concatenate first_name, middle_name, and last_name
                $driveravailiblity->driver_name = trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}");
            } else {
                $driveravailability->driver_name = 'Unknown Driver'; // Set default or handle as needed
            }
        }

        $driveravailiblitiesArray = $driveravailiblities->toArray();
        array_walk_recursive($driveravailiblitiesArray, function (&$item) {
            $item = $item === null ? '' : $item;
        });

        return $this->sendResponse($driveravailiblitiesArray, 'Driver Availiblity Successfully!');
    }


    public function adddriveravailbility(Request $request)
    {
        $days = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];

        $user = Auth::guard('driver-api')->user();

        $validator = Validator::make(
            $request->all(),
            [
                'from_day' => 'required|numeric|in:0,1,2,3,4,5,6',
                'to_day' => 'required|numeric|in:0,1,2,3,4,5,6',
                'start_time' => 'required',
                'end_time' => 'required|different:start_time',
                'days' => 'nullable|numeric|in:0,1,2,3,4,5,6',
            ],
            [
                'from_day.required' => 'The from_day field is required.',
                'from_day.numeric' => 'The from_day must be a numeric value.',
                'from_day.in' => 'Invalid from_day selected.',
                'to_day.required' => 'The to_day field is required.',
                'to_day.numeric' => 'The to_day must be a numeric value.',
                'to_day.in' => 'Invalid to_day selected.',
                'start_time.required' => 'The start time is required.',
                'end_time.required' => 'The end time is required.',
                'end_time.different' => 'The end time must be different from the start time.',
                'days.numeric' => 'Days must be a numeric value.',
                'days.in' => 'Invalid day selected.'
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        $fromDay = $request->from_day;
        $toDay = $request->to_day;

        if ($toDay < $fromDay) {
            $daysToInsert = array_merge(
                range($fromDay, 6),
                range(0, $toDay)
            );
        } else {
            $daysToInsert = range($fromDay, $toDay);
        }

        if ($request->has('days')) {
            $daysToInsert = array_filter($daysToInsert, function ($day) use ($request) {
                return $day == $request->days;
            });
        }

        // Check for existing availability
        $existingAvailabilities = DriverAvailiblity::where('driver_id', $user->id)
            ->whereIn('days', $daysToInsert)
            ->get();

        $existingDays = $existingAvailabilities->pluck('days')->toArray();

        if (!empty($existingDays)) {
            $existingDaysNames = array_map(function ($day) use ($days) {
                return $days[$day];
            }, $existingDays);

            \Log::info('Existing availability check triggered.');


            $message = 'Availability already exists for the following days: ' . implode(', ', $existingDaysNames) . '.';
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $message
            ]);
        }

        // Insert availability for new days
        DB::transaction(function () use ($daysToInsert, $fromDay, $toDay, $request, $user, &$responses, $days) {
            foreach ($daysToInsert as $day) {
                $driverAvailability = new DriverAvailiblity();
                $driverAvailability->driver_id = $user->id;
                $driverAvailability->days = $day;
                $driverAvailability->from_day = $fromDay;
                $driverAvailability->to_day = $toDay;
                $driverAvailability->start_time = $request->start_time;
                $driverAvailability->end_time = $request->end_time;
                $driverAvailability->save();

                $driver = Driver::find($user->id);

                $responses[] = [
                    'driver_name' => trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}") ?? '',
                    'day' => $days[$day],
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time
                ];
            }
        });

        return response()->json([
            'success' => true,
            'data' => $responses,
            'message' => 'Driver availability added successfully.'
        ]);
    }


    public function updatedriveravailbility(Request $request)
    {
        $user = Auth::guard('driver-api')->user();

        $validator = Validator::make(
            $request->all(),
            [
                'days' => 'required|numeric|in:0,1,2,3,4,5,6',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|different:start_time', // Ensure end_time is different from start_time
            ],
            [
                'days.required' => 'Days field is required.',
                'days.numeric' => 'Days must be a numeric value.',
                'days.in' => 'Invalid day selected.',
                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in the format HH:MM.',
                'end_time.required' => 'End time is required.',
                'end_time.date_format' => 'End time must be in the format HH:MM.',
                'end_time.different' => 'End time must be different from start time.'
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        // Find the driver availability record for the specified day
        $driverAvailability = DriverAvailiblity::where('driver_id', $user->id)
            ->where('days', $request->days)
            ->first();

        if (!$driverAvailability) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Driver availability not found for the specified day.'
            ]);
        }

        // Update only start_time and end_time for the specified day
        $driverAvailability->start_time = $request->start_time;
        $driverAvailability->end_time = $request->end_time;
        $driverAvailability->save();

        // Get driver information
        $driver = Driver::find($driverAvailability->driver_id);

        // Prepare the response data
        $driverAvailability->driver_name = trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}") ?? '';
        $responseData = $driverAvailability->toArray();
        foreach ($responseData as $key => $value) {
            if ($value == null) {
                $responseData[$key] = '';
            }
        }

        return response()->json([
            'success' => true,
            'data' => $responseData,
            'message' => 'Driver availability updated successfully.'
        ]);
    }

    public function deletedriveravailiblity(Request $request)
    {
        $id = $request->query('id');
        $user = Auth::guard('driver-api')->user();

        $driverAvailability = DriverAvailiblity::find($id);

        if ($driverAvailability) {
            // Assuming the user has a relationship with DriverAvailability
            if ($driverAvailability->driver_id == $user->id) {
                $driverAvailability->delete();
                $response = [
                    'success' => true,
                    'message' => 'Driver availability deleted successfully.'
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Driver Not Found!.'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Driver availability not found.'
            ];
        }

        return response()->json($response);
    }

    public function getdriverproof()
    {
        $user = Auth::guard('driver-api')->user();
        // dd($user);
        $driverproofs = DriverProof::where('driver_id', $user->id)->get();
        foreach ($driverproofs as $driverproof) {
            $driver = Driver::find($driverproof->driver_id);
            $driverdocument = DriverDocument::find($driverproof->document_id);
            if ($driver) {
                $driverproof->driver_name = trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}");
                $driverproof->document_name = $driverdocument->document_name ?? '';
            } else {
                $driverproof->driver_name = 'Unknown Driver';
            }
            $driverproof->remark = $driverproof->remark ?? '';
            if ($driverproof->created_by == null) {
                $driverproof->created_by = 0;
            }
        }

        // $driverproofArray = $driverproof->toArray();
        // array_walk_recursive($ $driverproofArray, function (&$item) {
        //     $item = $item === null ? '' : $item;
        // });

        return $this->sendResponse($driverproofs, 'Driver Proof List!');
    }

    public function getDetailByJob(Request $request)
    {
        $jobId = $request->query('job_id');

        // Check if job_id is provided

        if ($jobId == 0) {
            $job = Job::all();
        } else {
            $job = Job::where('id', $jobId)->first();
        }

        // Check if job exists
        if (!$job) {
            return $this->sendError('Invalid job ID.', [], 404);
        }

        $jobArray = $job->toArray();

        array_walk_recursive($jobArray, function (&$item) {
            $item = $item === null ? '' : $item;
        });

        return $this->sendResponse($jobArray, 'Job Details!');
    }

    private function formatDateTime($date)
    {
        if (empty($date)) {
            return '0000-00-00 00:00:00';
        }
        if (!strpos($date, ' ')) {
            return $date . ' 00:00:00';
        }
        return $date;
    }


    public function getuserdetails()
    {
        $user = Auth::guard('driver-api')->user();
        $driver_proof = DriverProof::where('driver_id', $user->id)->get();
        // dd($user->employee_type);
        $employee_type = (int) $user->employee_type;
        $contact_details = SettingsConfiguration::whereIn('type', ['contact_number', 'email'])
            ->pluck('value', 'type')
            ->toArray();        // dd($contact_details);
        $about_us = Page::where('page_name', 'About us')
            ->value('description');
        // dd($about_us);
        $user_role = match ($employee_type) {
            0 => 'Driver',
            1 => 'Assistant',
            default => 'Unknown',
        };


        // dd($user->employee_type, $user_role);


        $is_verify = $driver_proof->every(function ($proof) {
            return $proof->status == 1;
        }) ? 1 : 0;

        // dd($is_verify,$driver_proof);

        // dd($user);
        $driver = Driver::where('id', $user->id)->first();
        $inspectionAnswers = InspectionAnswer::where('driver_id', $driver->id)
            ->get();

        $criticalTriggered = false;

        foreach ($inspectionAnswers as $inspectionAnswer) {
            $inspectionForm = InspectionForm::where('id', $inspectionAnswer->inspection_form_id)->first();

            if ($inspectionForm && $inspectionForm->is_critical == 1) {
                $driverAnswers = explode(',', $inspectionAnswer->answers);
                $criticalAnswers = explode(',', $inspectionForm->critical_checkbox_options);

                foreach ($driverAnswers as $key => $value) {
                    if (isset($criticalAnswers[$key]) && $criticalAnswers[$key] == "1" && $value == "1") {
                        $criticalTriggered = true;
                        break 2; // Exit both loops as soon as one critical answer is found
                    }
                }
            }
        }

        // Add the critical_triggered flag to the response
        $driver->critical_triggered = $criticalTriggered ? "1" : "0";
        //online - ofline logic
        // Online - offline logic
        $today = now()->setTimezone('UTC')->toDateString(); // Match database timezone
        $punch_record = DailyAttendance::where('driver_id', $driver->id)
            ->whereDate('punch_in', $today)
            ->whereNull('punch_out')
            ->first();

        $driver->is_punched = $punch_record ? 1 : 0;

        // Force is_driver_online = 1 only if is_punched = 1
        $driver->is_driver_online = $driver->is_punched == 1 ? 1 : 0;

        // Get current day of the week (0 for Sunday, 1 for Monday, ..., 6 for Saturday)
        $currentDay = Carbon::now()->dayOfWeek;
        $currentTime = Carbon::now()->format('H:i:s');
        $isOnline = DriverAvailiblity::where('driver_id', $user->id)
            ->where('days', $currentDay)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime)
            ->exists();

        if ($driver->is_punched == 1) {
            $driver->is_driver_online = 1;
        } else {
            $driver->is_driver_online = 0;
        }



        $driver->password = $driver->password;


        $role = DB::table('roles')->where('id', $driver->role_id)->first();

        // Fetch the vehicle and driverproof data
        $vehicles = Vehicle::where('driver_id', $user->id)->get();
        $driverproofs = DriverProof::where('driver_id', $user->id)->get();

        foreach ($driverproofs as $driverproof) {
            $driverdocument_name = DriverDocument::find($driverproof->document_id);
            $driverproof->document_name = $driverdocument_name->document_name;
        }

        $driveravailability = DriverAvailiblity::where('driver_id', $user->id)->get();
        $routes = Route::where('driver_id', $user->id)->get();
        $geo_location = GeoLocation::where('id', $driver->geo_location_id)->first();
        // Convert the comma-separated string to an array
        $serviceIds = explode(',', $driver->service_ids);

        // Fetch services
        $services = Service::whereIn('id', $serviceIds)->get();

        foreach ($routes as $route) {
            $jobs = Job::where('route_id', $route->id)->get();

            // Replace empty strings with null
            foreach ($jobs as $job) {
                $job->service_id = (string) $job->service_id;
                foreach ($job->getAttributes() as $key => $value) {
                    if ($value == null) {
                        $job->$key = '';
                    }
                    // Format job date fields
                    if (in_array($key, ['job_date', 'request_date'])) {
                        $job->$key = $this->formatDateTime($value);
                    }
                }
                $job->customer_id = (string) $job->customer_id;
                $job->category_id = (string) $job->category_id;
                $job->vendor_id = (string) $job->vendor_id;
                $job->created_by = (string) $job->created_by;
                $job->special_assistant_id = (string) $job->special_assistant_id;
                $job->route_id = (string) $job->route_id;
                $job->drop_lat = (string) $job->drop_lat;
                $job->drop_lon = (string) $job->drop_lon;
                $job->drop_location = (string) $job->drop_location;
                $job->status = (string) $job->status;
                $job->total_distance = (string) $job->total_distance;
            }
            $driver->jobs = $jobs;
        }
        $workingJobsRaw = Job::with([
            'customer',
            'service',
            'serviceCategory',
            'vendor',
            'provider',
            'specialAssistance',
            'jobLocations',
            'driver',
        ])
            ->leftJoin('route', 'jobs.route_id', '=', 'route.id')
            ->where(function ($q) use ($user) {
                $q->where('route.driver_id', $user->id)
                    ->orWhere('route.assistant_id', $user->id);
            })
            ->whereIn('jobs.status', [2, 5, 6, 3])          // 2 = In Progress, 5 = Arriving, 6 = Arrived
            ->select('jobs.*', 'route.name as route_name')
            ->orderBy('jobs.id', 'desc')
            ->get();

        /* -- identical job‑card formatting --------------------------------------- */
        $workingJobs = $workingJobsRaw->map(function ($job) {

            $trackLatitude  = '';
            $trackLongitude = '';
            $trackDistance  = '';
            $route  = Route::find($job->route_id);
            $driver = $route ? Driver::find($route->driver_id) : null;
            if ($driver) {
                $trackData = DB::table('driver_location_tracks')
                    ->where('driver_id', $driver->id)
                    ->where('job_id', $job->id)
                    ->value('track_data');

                if (!empty($trackData)) {
                    $trackArray = json_decode($trackData, true);
                    if (!empty($trackArray) && is_array($trackArray)) {
                        $lastTrack = end($trackArray);

                        $trackLatitude =  $lastTrack['latitude'] ?? '';
                        $trackLongitude =  $lastTrack['longitude'] ?? '';
                        $trackDistance  = $lastTrack['distance'] ?? '';
                    }
                }
            }
            /* verification flags */
            $verificationTypes     = explode(',', $job->service->verification_type ?? '');
            $documentVerification  = in_array('4', $verificationTypes) ? 1 : 0;
            $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
            $noneVerification      = in_array('3', $verificationTypes) ? 1 : 0;
            $otpVerification       = in_array('1', $verificationTypes) ? 1 : 0;

            /* date/time handling */
            $tzSetting    = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
            $tz           = $tzSetting->time_zone ?? 'UTC';
            $combinedDate = $job->job_date && $job->scheduled_time
                ? Carbon::parse("{$job->job_date} {$job->scheduled_time}", 'UTC')->setTimezone($tz)
                : null;

            $job_date      = $combinedDate?->format('Y-m-d') ?? ($job->job_date ?: '');
            $scheduledTime = $combinedDate?->format('H:i:s') ?? '';

            /* pre / post inspection questions */
            $questionMap = function ($type) use ($job) {
                return DB::table('inspection_form')
                    ->where('service_id', $job->service_id)
                    ->where('questions_type', $type)
                    ->get()
                    ->map(function ($q) {
                        $qType   = (string) ($q->status_type ?? '0');
                        $answer  = DB::table('inspection_answers')->where('inspection_form_id', $q->id)->first();
                        $driverId = $answer->driver_id ?? null;
                        $answers  = isset($answer->answers) ? explode(',', $answer->answers) : [];
                        $isAns    = $driverId !== null ? 1 : 0;

                        if ($qType === '0') {
                            return [
                                'id'        => $q->id,
                                'question'  => $q->questions ?? '',
                                'type'      => $qType,
                                'option'    => new \stdClass(),
                                'is_answer' => $isAns,
                                'answers'   => $isAns
                                    ? ['driver_id' => $driverId, 'answer' => $answer->answers ?? '']
                                    : new \stdClass(),
                            ];
                        }

                        /* checkbox question */
                        $optsArr  = explode(',', $q->checkbox_question ?? '');
                        $optsObj  = new \stdClass();
                        $ansObj   = new \stdClass();

                        foreach ($optsArr as $idx => $opt) {
                            $optsObj->$idx = $opt;
                            $ansObj->$idx  = isset($answers[$idx]) && $answers[$idx] === '1';
                        }

                        return [
                            'id'        => $q->id,
                            'question'  => $q->questions ?? '',
                            'type'      => $qType,
                            'option'    => $optsObj,
                            'is_answer' => $isAns,
                            'answers'   => $isAns
                                ? array_merge(['driver_id' => $driverId], (array) $ansObj)
                                : new \stdClass(),
                        ];
                    });
            };

            $preQuestions  = $questionMap('pre job');
            $postQuestions = $questionMap('post job');

            /* subscription (if any) */
            $subscription = $job->is_it_subscription
                ? DB::table('subscriptions')->where('job_id', $job->id)->first()
                : null;

            return [
                'job_id'              => $job->id,
                'job_date'            => $job_date,
                'customer_id'         => $job->customer_id,
                'service_id'          => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id'           => $job->vendor_id,
                'route_id'            => $job->route_id ?? '',
                'driver_name'         => $driver
                    ? trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}")
                    : '',
                'driver_phone_number' => $driver->phone_number ?? '',
                'customer_name'       => $job->customer
                    ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
                    : '',
                'customer_bith_date'            => $job->customer->birth_date ?? '',
                'customer_weight'               => $job->customer->weight ?? '',
                'customer_gender'               => $job->customer->gender ?? '',
                'customer_number'               => $job->customer->phone_number ?? '',
                'customer_special_assistants'   => !empty($job->customer->special_assistant_ids)
                    ? SpecialAssistance::whereIn('id', explode(',', $job->customer->special_assistant_ids))
                    ->pluck('name')
                    ->implode(', ')
                    : '',
                'notes'                 => $job->customer->notes ?? '',
                'service_name'          => $job->service->service_name ?? '',
                'verification_type'     => [
                    'document'  => $documentVerification,
                    'signature' => $signatureVerification,
                    'none'      => $noneVerification,
                    'otp'       => $otpVerification,
                ],
                'description'           => $job->description ?? '',
                'otp'                   => $job->otp,
                'service_category_name' => $job->serviceCategory->category_name ?? '',
                'route_name'            => $job->route_name ?? '',
                'price'                 => $job->price,
                'locations'             => $job->jobLocations->map(fn($loc) => [
                    'pickup_address'   => $loc->pickup_address,
                    'pickup_latitude'  => $loc->pickup_lat,
                    'pickup_longitude' => $loc->pickup_long,
                    'drop_address'     => $loc->drop_address,
                    'drop_latitude'    => $loc->drop_lat,
                    'drop_longitude'   => $loc->drop_long,
                ]),
                'vendor'              => $job->vendor->name ?? '',
                'provider'            => $job->provider->name ?? '',
                'special_assistance'  => $job->specialAssistance->name ?? '',
                'status'              => (string) $job->status,
                'is_payment_received' => $job->is_payment_received ?? 0,
                'is_created_from'     => $driver->is_created_from ?? ($job->provider ? 'provider' : 'freelancer'),
                'document_url'        => $job->document_url ?? '',
                'pre_question'        => $preQuestions,
                'post_question'       => $postQuestions,
                'scheduled_time'      => $scheduledTime,
                'is_subscription'     => $job->is_it_subscription ?? 0,
                'track_latitude'  => $trackLatitude,
                'track_longitude' => $trackLongitude,
                'track_distance'  => $trackDistance,
                'subscription'        => $subscription
                    ? [
                        'job_id'     => $subscription->job_id,
                        'start_date' => $subscription->start_date_time,
                        'end_date'   => $subscription->end_date_time,
                        'sunday'     => $subscription->sunday,
                        'monday'     => $subscription->monday,
                        'tuesday'    => $subscription->tuesday,
                        'wednesday'  => $subscription->wednesday,
                        'thursday'   => $subscription->thursday,
                        'friday'     => $subscription->friday,
                        'saturday'   => $subscription->saturday,
                        'status'     => $subscription->status,
                    ]
                    : (object) [],

            ];
        });
        $driver->working_jobs = $workingJobs;

        foreach ($routes as $route) {
            foreach ($route->getAttributes() as $key => $value) {
                if ($value == null) {
                    $route->$key = '';
                }
                if (in_array($key, ['created_at', 'updated_at'])) {
                    $route->$key = $this->formatDateTime($value);
                }

                $route->driver_id = (string) $route->driver_id;
                $route->vehicle_id = (string) $route->vehicle_id;
                $route->provider_id = (string) $route->provider_id;
                $route->assistant_id = (string) $route->assistant_id;
                $route->status = (string) $route->status;
                $route->created_by = (string) $route->created_by;
            }

            $route->created_at = $this->formatDateTime($route->created_at);
            $route->updated_at = $this->formatDateTime($route->updated_at);
        }

        foreach ($driveravailability as $driveravailabilit) {
            foreach ($driveravailabilit->getAttributes() as $key => $value) {
                if ($value == null) {
                    $driveravailabilit->$key = '';
                }

                $driveravailabilit->driver_id = (string) $driveravailabilit->driver_id;
                $driveravailabilit->from_day = (string) $driveravailabilit->from_day;
                $driveravailabilit->to_day = (string) $driveravailabilit->to_day;
                $driveravailabilit->created_by = (string) $driveravailabilit->created_by;
                $driveravailabilit->days = (string) $driveravailabilit->days;
            }
        }

        foreach ($vehicles as $vehicle) {
            foreach ($vehicle->getAttributes() as $key => $value) {
                if ($value == null) {
                    $vehicle->$key = '';
                }
            }
        }

        foreach ($driverproofs as $driverproof) {
            foreach ($driverproof->getAttributes() as $key => $value) {
                if ($value == null) {
                    $driverproof->$key = '';
                }

                $driverproof->created_by = (string) $driverproof->created_by;
                $driverproof->status = (string) $driverproof->status;
                $driverproof->document_id = (string) $driverproof->document_id;
                $driverproof->driver_id = (string) $driverproof->driver_id;
            }
        }

        foreach ($services as $service) {
            foreach ($service->getAttributes() as $key => $value) {
                if ($value == null) {
                    $service->$key = '';
                }
            }
        }

        // Set additional driver attributes
        $driver->role = $user_role;
        $driver->rating = '';
        $driver->is_online = 1;
        $driver->is_availble = 0;
        $driver->routes = $routes;
        $driver->DriverAvailability = $driveravailability;
        $driver->is_user_verfied = $is_verify;
        $driver->vehicle = $vehicles;
        $driver->driverproofs = $driverproofs;
        $driver->services = $services;
        $driver->image_urls = $driver->image_url;

        $driver->is_service_kids = (string) $driver->is_service_kids;
        $driver->working_hours = (string) $driver->working_hours;


        $driver->birth_date = $this->formatDateTime($driver->birth_date);
        $driver->expiry_date = $this->formatDateTime($driver->expiry_date);
        $driver->contract_start_date = $this->formatDateTime($driver->contract_start_date);
        $driver->contract_end_date = $this->formatDateTime($driver->contract_end_date);

        $driver->status = (string) $driver->status;
        $driver->wallet_balance = (string) $driver->wallet_balance;
        $driver->language = (string) $driver->language;
        $driver->state_id = (string) $driver->state_id;
        $driver->country_id = (string) $driver->country_id;
        $driver->earnings = (string) $driver->earnings;
        $driver->is_service_kids = (string) $driver->is_service_kids;
        $driver->provider_id = (string) $driver->provider_id;
        $driver->created_by = (string) $driver->created_by;
        $driver->role_id = (string) $driver->role_id;
        $driver->is_on_special_assistance = (string) $driver->is_on_special_assistance;
        $driver->phone_verified = (string) $driver->phone_verified;
        $driver->email_verified = (string) $driver->email_verified;
        $driver->age = (string) $driver->age;
        $driver->working_hours = (string) $driver->aworking_hours;

        $driver->is_driver_online = (string) $driver->is_driver_online;
        $driver->latitude = (string) $driver->latitude;
        $driver->longitude = (string) $driver->longitude;
        $driver->isVerifiedDriver = (string) $driver->status;
        $driver->is_online = "1";
        $driver->is_availble = (string) $driver->is_availbles;
        $driver->is_user_verfied = (string) $is_verify;
        $driver->is_online = "1";

        $driver->garage_location_name = isset($geo_location->location_name) ? $geo_location->location_name : "";
        $driver->garage_address = isset($geo_location->address) ? $geo_location->address : "";
        $driver->garage_fence_distance = isset($geo_location->geo_fence) ? $geo_location->geo_fence : 0;
        $driver->garage_latitude = isset($geo_location->latitude) ? $geo_location->latitude : "";
        $driver->garage_longitude = isset($geo_location->longitude) ? $geo_location->longitude : "";
        $driver->contact_number = $contact_details['contact_number'] ?? '';
        $driver->contact_us_email = $contact_details['email'] ?? '';
        $driver->about_us = strip_tags($about_us ?? '');

        return $this->sendResponse($driver, 'user details!');
    }

    public function getassistantuserdetails()
    {

        // dd('ok');

        $user = Auth::guard('assistant-api')->user();

        // dd($user);

        $assistant = Assistant::where('id', $user->id)->first();

        //online - ofline logic

        // Get current day of the week (0 for Sunday, 1 for Monday, ..., 6 for Saturday)
        $currentDay = Carbon::now()->dayOfWeek;
        $currentTime = Carbon::now()->format('H:i:s');
        $isOnline = AssistantAvailbility::where('assistant_id', $user->id)
            ->where('days', $currentDay)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime)
            ->exists();

        if ($isOnline) {
            $assistant->is_assistant_online = 1;
        } else {
            $assistant->is_assistant_online = 0;
        }


        $assistant->address = $assistant->home_address;

        $role = DB::table('roles')->where('id', $assistant->role_id)->first();

        // Fetch the vehicle and driverproof data
        // $vehicles = Vehicle::where('assisatnt_id', $user->id)->get();
        $assistantproofs = AssistantCertificate::where('assistant_id', $user->id)->get();

        // foreach($assistantproofs as $assistantproof){
        //     $driverdocument_name = DriverDocument::find($driverproof->document_id);
        //     $driverproof->document_name = $driverdocument_name->document_name;
        // }

        $assistantavailability = AssistantAvailbility::where('assistant_id', $user->id)->get();

        // dd($assistantavailability);

        $routes = Route::where('assistant_id', $user->id)->get();

        // $serviceIds = explode(',', $a->service_ids);

        // $services = Service::whereIn('id', $assistant->serviceIds)->get();

        foreach ($routes as $route) {
            $jobs = Job::where('route_id', $route->id)->get();

            // Replace empty strings with null
            // foreach ($jobs as $job) {
            //     $job->service_id=(string)$job->service_id;
            //     foreach ($job->getAttributes() as $key => $value) {
            //         if ($value == null) {
            //             $job->$key = '';
            //         }
            //         // Format job date fields
            //         if (in_array($key, ['job_date', 'request_date'])) {
            //             $job->$key = $this->formatDateTime($value);
            //         }
            //     }
            //     $job->customer_id=(string)$job->customer_id;
            //     $job->category_id=(string)$job->category_id;
            //     $job->vendor_id=(string)$job->vendor_id;
            //     $job->created_by=(string)$job->created_by;
            //     $job->special_assistant_id=(string)$job->special_assistant_id;
            //     $job->route_id=(string)$job->route_id;
            //     $job->drop_lat=(string)$job->drop_lat;
            //     $job->drop_lon=(string)$job->drop_lon;
            //     $job->drop_location=(string)$job->drop_location;
            //     $job->status=(string)$job->status;
            //     $job->total_distance=(string)$job->total_distance;
            // }
            // $driver->jobs = $jobs;
        }

        foreach ($routes as $route) {
            foreach ($route->getAttributes() as $key => $value) {
                if ($value == null) {
                    $route->$key = '';
                }
                if (in_array($key, ['created_at', 'updated_at'])) {
                    $route->$key = $this->formatDateTime($value);
                }

                $route->driver_id = (string) $route->driver_id;
                $route->vehicle_id = (string) $route->vehicle_id;
                $route->provider_id = (string) $route->provider_id;
                $route->assistant_id = (string) $route->assistant_id;
                $route->status = (string) $route->status;
                $route->created_by = (string) $route->created_by;
            }

            $route->created_at = $this->formatDateTime($route->created_at);
            $route->updated_at = $this->formatDateTime($route->updated_at);
        }

        foreach ($assistantavailability as $assistantavailabilit) {
            foreach ($assistantavailabilit->getAttributes() as $key => $value) {
                if ($value == null) {
                    $assistantavailabilit->$key = '';
                }

                $assistantavailabilit->driver_id = (string) $assistantavailabilit->driver_id;
                $assistantavailabilit->from_day = (string) $assistantavailabilit->from_day;
                $assistantavailabilit->to_day = (string) $assistantavailabilit->to_day;
                $assistantavailabilit->created_by = (string) $assistantavailabilit->created_by;
                $assistantavailabilit->days = (string) $assistantavailabilit->days;
            }
        }

        $assistant->assistantavailability = $assistantavailability;

        // foreach ($vehicles as $vehicle) {
        //     foreach ($vehicle->getAttributes() as $key => $value) {
        //         if ($value == null) {
        //             $vehicle->$key = '';
        //         }
        //     }
        // }

        foreach ($assistantproofs as $assistantproof) {
            foreach ($assistantproof->getAttributes() as $key => $value) {
                if ($value == null) {
                    $assistantproof->$key = '';
                }

                $assistantproof->created_by = (string) $assistantproof->created_by;
                $assistantproof->status = (string) $assistantproof->status;
                $assistantproof->document_id = (string) $assistantproof->document_id;
                $assistantproof->driver_id = (string) $assistantproof->driver_id;
            }
        }

        $assistant->assistantproofs = $assistantproofs;
        $assistant->image_urls = 'https://plus.unsplash.com/premium_photo-1680553492268-516537c44d91?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D';
        $assistant->age = (string) $assistant->age;
        $assistant->special_assistant_id = (string) $assistant->special_assistant_id;
        $assistant->created_by = (string) $assistant->created_by;
        $assistant->role_id = (string) $assistant->role_id;
        $assistant->bank_location = (string) $assistant->bank_location;
        $assistant->isVerifiedDriver = "";
        $assistant->is_online = (string) $assistant->is_assistant_online;

        // dd($assistant);
        return $this->sendResponse($assistant, 'user details!');
    }

    public function getcurrentlocation(Request $request)
    {
        Log::info("Request Latitude and Longitude: {$request->latitude}, {$request->longitude}");
        // dd($request->all());
        // $user = Auth::guard('driver-api')->user();

        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();
        // dd($user);

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',

        ]);



        // dd($request->all());
        // Get latitude and longitude from request
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        // Construct Google Maps Geocoding API URL
        $apiKey = 'AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$latitude},{$longitude}&key={$apiKey}";

        // Initialize cURL session
        $curl = curl_init();

        // Set cURL options
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
            ],
        ]);

        // Execute cURL request
        $response = curl_exec($curl);

        // dd($response);
        // Check for cURL errors
        if ($response === false) {
            return response()->json(['error' => 'Unable to fetch location data'], 500);
        }

        // Close cURL session
        curl_close($curl);

        // Decode JSON response
        $data = json_decode($response, true);


        // Check if the response contains a valid address
        if (isset($data['results'][0]['formatted_address'])) {
            $address = $data['results'][0]['formatted_address'];


            if ($user) {
                $now = Carbon::now('UTC');
                if (Auth::guard('driver-api')->check()) {

                    $location = DriverLocation::firstOrNew(['driver_id' => $user->id]);
                    $location->current_latitude = $latitude;
                    $location->current_longitude = $longitude;
                    $location->is_pluggable = $request->input('is_pluggable');
                    $location->updated_at = $now; // or $now
                    $location->save();

                    // Driver::where('id', $user->id)->update([
                    //     'latitude' => $latitude,
                    //     'longitude' => $longitude
                    // ]);
                } elseif (Auth::guard('assistant-api')->check()) {

                    $location = DriverLocation::firstOrNew(['driver_id' => $user->id]);
                    $location->current_latitude = $latitude;
                    $location->current_longitude = $longitude;
                    $location->updated_at = $now; // or $now
                    $location->save();

                    // Driver::where('id', $user->id)->update([
                    //     'latitude' => $latitude,
                    //     'longitude' => $longitude
                    // ]);
                }
            }

            if ($user) {

                $profileSetting = DB::table('profile_settings')->where('provider_id', $user->provider_id)->first();
                $userTimezone = $profileSetting->time_zone ?? 'UTC';
                if (!in_array($userTimezone, \DateTimeZone::listIdentifiers())) {
                    $userTimezone = 'UTC';
                }

                $nowUtc = Carbon::now($userTimezone);

                $utc_time = $nowUtc->setTimezone('UTC');

                if (Auth::guard('driver-api')->check()) {

                    Driver::where('id', $user->id)->update([
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'updated_at' => $utc_time
                    ]);
                } elseif (Auth::guard('assistant-api')->check()) {

                    Driver::where('id', $user->id)->update([
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'updated_at' => $utc_time
                    ]);
                }
                if ($request->filled(['job_id', 'distance'])) {
                    $driverId = $user->id;
                    $jobId = $request->job_id;

                    $trackEntry = [
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'distance' => $request->distance
                    ];

                    if ($request->is_pluggable == 1) {
                        $track = DriverLocationTrack::where('driver_id', $driverId)
                            ->where('job_id', $jobId)
                            ->where('is_pluggable', 1)
                            ->first();
                    } else {

                        $track = DriverLocationTrack::where('driver_id', $driverId)
                            ->where('job_id', $jobId)
                            ->first();
                    }

                    if ($track) {
                        $data = $track->track_data;
                        $data[] = $trackEntry;
                        $track->track_data = $data;
                        $track->save();
                    } else {
                        DriverLocationTrack::create([
                            'driver_id' => $driverId,
                            'job_id' => $jobId,
                            'is_pluggable' => $request->is_pluggable,
                            'track_data' => [$trackEntry]
                        ]);
                    }
                }
            }


            return $this->sendResponse($address, 'location details!');
        } else {
            // return response()->json(['error' => 'No address found for the provided coordinates'], 404);
            return $this->sendResponse($address, 'No address found for the provided coordinates');
        }

        return $this->sendResponse($data, 'Driver details!');
    }

    public function updateprofile(Request $request)
    {
        $user = Auth::guard('driver-api')->user() ? Auth::guard('driver-api')->user() : Auth::guard('assistant-api')->user();

        if (!$user) {
            return response()->json(['success' => false, 'error' => true, 'message' => 'User not found.']);
        }

        $userRole = $user instanceof Driver ? 'driver' : 'assistant';

        $rules = [
            'email' => 'nullable|string|email|max:256|unique:' . ($userRole == 'driver' ? 'drivers' : 'assistant') . ',email,' . $user->id,
            'phone_number' => 'nullable|numeric|unique:' . ($userRole == 'driver' ? 'drivers' : 'assistant') . ',phone_number,' . $user->id,
            'password' => 'nullable|string|min:8',
            'address' => 'nullable|string',
            'ssn' => 'nullable|string:' . ($userRole == 'driver' ? 'drivers' : 'assistant') . ',ssn,' . $user->id,
            'dob' => 'nullable',
            'country_code' => 'nullable|string',
            ($userRole == 'driver' ? 'driver_image' : 'assistant_image') => 'sometimes',
        ];
        if ($request->has('country_code')) {
            $request->merge(['country_code' => ltrim($request->country_code, '+')]);
        }
        if ($userRole === 'driver') {
            $rules['driver_pin'] = 'sometimes|string|unique:drivers,driver_pin,' . $user->id;
            $rules['license_number'] = 'sometimes|string|unique:drivers,license_number,' . $user->id;
            $rules['license_expiry_date'] = 'sometimes';
            $rules['working_hours'] = 'sometimes|numeric';
            $rules['services'] = 'sometimes|string';
            $rules['can_servce_kids'] = 'sometimes|boolean';
        } elseif ($userRole === 'assistant') {
            $rules['payroll_number'] = 'sometimes|string|unique:assistant,payroll_number,' . $user->id;
            $rules['assistant_pin'] = 'sometimes|string|unique:assistant,assistant_pin,' . $user->id;
            $rules['driver_license_number'] = 'sometimes|string|unique:assistant,driver_license_number,' . $user->id;
        }

        $messages = [
            'email.unique' => 'The email has already been taken.',
            'phone_number.unique' => 'The phone number has already been taken.',
            'ssn.unique' => 'The SSN has already been taken.',
            'driver_pin.unique' => 'The driver PIN has already been taken.',
            'license_number.unique' => 'The license number has already been taken.',
            'payroll_number.unique' => 'The payroll number has already been taken.',
            'assistant_pin.unique' => 'The assistant PIN has already been taken.',
            'driver_license_number.unique' => 'The driver license number has already been taken.',
        ];
        // echo "<PRE>";print_r($request->all());exit;
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        $input = array_filter($request->all());

        if ($request->has('password')) {
            $input['password'] = bcrypt($request->password);
        }

        $imageUrl = null;

        if ($userRole === 'driver') {

            $input['is_service_kids'] = $request->can_servce_kids;
            $input['service_ids'] = $request->services;
            $input['birth_date'] = $request->dob;

            $existingImage = $user->getFirstMedia('avatar');

            if ($existingImage) {
                if ($request->hasFile('driver_image')) {
                    $existingImage->delete();
                    $newImage = $request->file('driver_image');
                    $media = $user->addMedia($newImage)->toMediaCollection('avatar');
                    $imageUrl = $media->getUrl();
                }
            } else {
                if ($request->hasFile('driver_image')) {
                    $newImage = $request->file(key: 'driver_image');
                    $media = $user->addMedia($newImage)->toMediaCollection('avatar');
                    $imageUrl = $media->getUrl();
                }
            }
        } elseif ($userRole === 'assistant') {


            $input['home_address'] = $input['address'];
            $existingImage = $user->getFirstMedia(collectionName: 'assistant_image');


            //avoid error .. debug left for profile update
            if ($existingImage) {

                if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {

                    $existingImage->delete();





                    //                     $newImage = $request->file('assistant_image'); // Replace 'assistant_image' with your actual input name
                    // $media = $user->addMedia($newImage)->toMediaCollection('assistant_image');

                    $newImage = $request->file('avatar');
                    $media = $user->addMedia($newImage)->toMediaCollection('assistant_image');

                    $imageUrl = $media->getUrl();


                    // echo 'ok';
                    // $newImage = $request->file();
                    // print_r($newImage);
                    // dd('ok');
                    // dd('not ok');

                    // $media = $user->addMedia($newImage)->toMediaCollection('assistant_image');

                    // dd($media);
                    $imageUrl = $media->getUrl();

                    // echo '<pre>';
                    // echo 'newImage-->';
                    // print_r($newImage);
                    // echo 'media-->';
                    // print_r($media);
                    // echo 'imageUrl-->';
                    // print_r($imageUrl);
                    // echo '</pre>';
                    // // dd($media);
                    // die();


                }
            } else {

                // assistant_image
                if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                    $newImage = $request->file('avatar');
                    $media = $user->addMedia($newImage)->toMediaCollection('assistant_image');
                    $imageUrl = $media->getUrl();
                }
            }
        }
        // dd($imageUrl);
        // dd($input);
        $user->update($input);


        $role = DB::table('roles')->where('id', $user->role_id)->first();

        $vehicles = Vehicle::where('driver_id', $user->id)->get();
        $driverproofs = DriverProof::where('driver_id', $user->id)->get();

        foreach ($driverproofs as $driverproof) {
            $driverdocument_name = DriverDocument::find($driverproof->document_id);
            $driverproof->document_name = $driverdocument_name->document_name;
        }

        $driveravailability = DriverAvailiblity::where('driver_id', $user->id)->get();
        $routes = Route::where('driver_id', $user->id)->get();

        $serviceIds = explode(',', $user->service_ids);

        $services = Service::whereIn('id', $serviceIds)->get();

        foreach ($routes as $route) {
            $jobs = Job::where('route_id', $route->id)->get();

            foreach ($jobs as $job) {
                $job->service_id = (string) $job->service_id;
                foreach ($job->getAttributes() as $key => $value) {
                    if ($value == null) {
                        $job->$key = '';
                    }
                    if (in_array($key, ['job_date', 'request_date'])) {
                        $job->$key = $this->formatDateTime($value);
                    }
                }
                $job->customer_id = (string) $job->customer_id;
                $job->category_id = (string) $job->category_id;
                $job->vendor_id = (string) $job->vendor_id;
                $job->created_by = (string) $job->created_by;
                $job->special_assistant_id = (string) $job->special_assistant_id;
                $job->route_id = (string) $job->route_id;
            }

            $user->jobs = $jobs;
        }

        foreach ($routes as $route) {
            foreach ($route->getAttributes() as $key => $value) {
                if ($value == null) {
                    $route->$key = '';
                }
                if (in_array($key, ['created_at', 'updated_at'])) {
                    $route->$key = $this->formatDateTime($value);
                }
            }

            $route->created_at = $this->formatDateTime($route->created_at);
            $route->updated_at = $this->formatDateTime($route->updated_at);

            $route->driver_id = (string) $route->driver_id;
            $route->vehicle_id = (string) $route->vehicle_id;
            $route->provider_id = (string) $route->provider_id;
            $route->assistant_id = (string) $route->assistant_id;
            $route->status = (string) $route->status;
            $route->created_by = (string) $route->created_by;
        }

        foreach ($driveravailability as $driveravailabilit) {
            foreach ($driveravailabilit->getAttributes() as $key => $value) {
                if ($value == null) {
                    $driveravailabilit->$key = '';
                }

                $driveravailabilit->driver_id = (string) $route->driver_id;
                $driveravailabilit->from_day = (string) $driveravailabilit->from_day;
                $driveravailabilit->to_day = (string) $driveravailabilit->to_day;
                $driveravailabilit->created_by = (string) $route->created_by;
                $driveravailabilit->days = (string) $route->days;
            }
        }

        foreach ($vehicles as $vehicle) {
            foreach ($vehicle->getAttributes() as $key => $value) {
                if ($value == null) {
                    $vehicle->$key = '';
                }
            }
        }

        foreach ($driverproofs as $driverproof) {
            foreach ($driverproof->getAttributes() as $key => $value) {
                if ($value == null) {
                    $driverproof->$key = '';
                }

                $driverproof->created_by = (string) $driverproof->created_by;
                $driverproof->status = (string) $driverproof->status;
                $driverproof->document_id = (string) $driverproof->document_id;
                $driverproof->driver_id = (string) $driverproof->driver_id;
            }
        }

        foreach ($services as $service) {
            foreach ($service->getAttributes() as $key => $value) {
                if ($value == null) {
                    $service->$key = '';
                }
            }
        }

        $user->role = $role->name;
        $user->rating = '';
        $user->is_online = 0;
        $user->is_availble = 0;
        $user->routes = $routes;
        $user->DriverAvailability = $driveravailability;
        $user->is_user_verfied = $user->status;
        $user->vehicle = $vehicles;
        $user->driverproofs = $driverproofs;
        $user->services = $services;

        $user->birth_date = $this->formatDateTime($user->birth_date);
        $user->expiry_date = $this->formatDateTime($user->expiry_date);
        $user->contract_start_date = $this->formatDateTime($user->contract_start_date);
        $user->contract_end_date = $this->formatDateTime($user->contract_end_date);


        $user->status = (string) $user->status;
        $user->wallet_balance = (string) $user->wallet_balance;
        $user->language = (string) $user->language;
        $user->state_id = (string) $user->state_id;
        $user->country_id = (string) $user->country_id;
        $user->earnings = (string) $user->earnings;
        $user->is_service_kids = (string) $user->is_service_kids;
        $user->provider_id = (string) $user->provider_id;
        $user->created_by = (string) $user->created_by;
        $user->role_id = (string) $user->role_id;
        $user->is_on_special_assistance = (string) $user->is_on_special_assistance;
        $user->phone_verified = (string) $user->phone_verified;
        $user->email_verified = (string) $user->email_verified;
        $user->age = (string) $user->age;
        $user->working_hours = (string) $user->aworking_hours;

        $user->is_driver_online = (string) $user->is_driver_online;
        $user->latitude = (string) $user->latitude;
        $user->longitude = (string) $user->longitude;
        $user->isVerifiedDriver = (string) $user->status;
        $user->is_online = (string) $user->is_online;
        $user->is_availble = (string) $user->is_availbles;
        $user->is_user_verfied = (string) $user->is_user_verfied;

        // $user->image_urls = $imageUrl ?: ($user->media->isNotEmpty() ? 'http://192.168.1.19:9801/media/' . $user->media[0]->id . '/' . $user->media[0]->file_name : "");
        $mediaBaseUrl = env('APP_URL') . '/media/'; // Use APP_URL and append 'media/'
        $user->image_urls = $imageUrl ?: (
            $user->media->isNotEmpty()
            ? $mediaBaseUrl . $user->media[0]->id . '/' . $user->media[0]->file_name
            : ""
        );

        return response()->json([
            'success' => true,
            'data' => $user, // Return the updated user object
            'message' => ucfirst($userRole) . ' Profile updated successfully.',
        ]);
    }

    public function driverfeedback(Request $request)
    {
        $user = Auth::guard('driver-api')->user();

        $validator = Validator::make(
            $request->all(),
            [
                'from_id' => 'required',
                'to_id' => 'required',
                'job_id' => 'required',
                'rating' => 'required',
                'feedback' => 'required'
            ],
            [
                'from_id.required' => 'from field is required.',
                'to_id.required' => 'to field is required.',
                'job_id.required' => 'Job field is required.',
                'rating.required' => 'Rating field is required.',
                'feedback.required' => 'feedback is required.'
            ]
        );

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only([
            'driver_id',
            'rating',
            'comment',
            'job_id'
        ]);
        $input['status'] = 0;
        $rating = DriverFeedback::create($input);

        $response = [
            'success' => true,
            'data' => $rating,
            'message' => 'Driver Feedback Added successfully.'
        ];
        return response()->json($response);
    }


    public function getwallettransection()
    {
        // Get the authenticated user from either the driver or assistant guard
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        // If no user is authenticated, return an error response
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated.'
            ]);
        }

        // Initialize the walletTransactions variable
        $walletTransactions = null;

        // Check if the authenticated user is a driver or an assistant and fetch their transactions
        if (Auth::guard('driver-api')->check()) {
            $walletTransactions = Transaction::where('driver_id', $user->id)->get();
            $userType = 'driver';
        } elseif (Auth::guard('assistant-api')->check()) {
            $walletTransactions = Transaction::where('assistant_id', $user->id)->get();
            $userType = 'assistant';
        }

        // If no transactions are found, return an appropriate message
        if ($walletTransactions->isEmpty()) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => "No {$userType} wallet transactions found."
            ]);
        }

        // Replace all null values with empty strings in the transactions
        $walletTransactions = $walletTransactions->map(function ($transaction) {

            return array_map(function ($value) {
                return $value === null ? '' : $value;
            }, $transaction->toArray());
        });

        $walletTransactions = $walletTransactions->map(function ($transaction) {
            $transaction['id'] = (string) $transaction['id'];
            $transaction['driver_id'] = (string) $transaction['driver_id'];
            $transaction['transaction_token'] = (string) $transaction['transaction_token'];
            $transaction['customer_id'] = (string) $transaction['customer_id'];
            $transaction['transaction_amount'] = (string) $transaction['transaction_amount'];
            $transaction['transaction_status'] = (string) $transaction['transaction_status'];
            $transaction['assistant_id'] = (string) $transaction['assistant_id'];

            return $transaction;
        });

        // Return the transactions if they exist
        return response()->json([
            'success' => true,
            'data' => $walletTransactions,
            'message' => ucfirst($userType) . ' wallet transactions retrieved successfully.'
        ]);
    }


    public function addBankDetails(Request $request)
    {
        // Get the authenticated user either from driver-api or assistant-api guard
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        // Validator to check for nullable fields
        $validator = Validator::make($request->all(), [
            'account_holder_name' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_location' => 'nullable|string',
            'bank_code' => 'nullable|string',
            'bank_account_number' => 'nullable|numeric',
        ], [
            'account_holder_name.string' => 'The account holder name should be a string.',
            'bank_name.string' => 'The bank name should be a string.',
            'bank_location.string' => 'The bank location should be a string.',
            'bank_code.string' => 'The bank code should be a string.',
            'bank_account_number.numeric' => 'The bank account number should be numeric.',
        ]);

        // If validation fails, return the first error message
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first(),
            ]);
        }

        if ($user) {
            if (Auth::guard('driver-api')->check()) {
                // Update driver bank details
                $driver = Driver::find($user->id);

                if (!$driver) {
                    return response()->json([
                        'success' => false,
                        'error' => true,
                        'message' => 'Driver not found.'
                    ]);
                }

                $driver->update($request->only([
                    'account_holder_name',
                    'bank_name',
                    'bank_location',
                    'bank_code',
                    'bank_account_number',
                ]));

                return response()->json([
                    'success' => true,
                    'data' => $driver,
                    'message' => 'Driver bank details updated successfully.'
                ]);
            } elseif (Auth::guard('assistant-api')->check()) {
                // Update assistant bank details
                $assistant = Assistant::find($user->id);

                if (!$assistant) {
                    return response()->json([
                        'success' => false,
                        'error' => true,
                        'message' => 'Assistant not found.'
                    ]);
                }

                $assistant->update($request->only([
                    'account_holder_name',
                    'bank_name',
                    'bank_location',
                    'bank_code',
                    'bank_account_number',
                ]));

                return response()->json([
                    'success' => true,
                    'data' => $assistant,
                    'message' => 'Assistant bank details updated successfully.'
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'error' => true,
            'message' => 'User not authenticated.'
        ]);
    }


    public function updatebankdetails(Request $request)
    {

        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        // $user = Auth::guard('driver-api')->user();

        $validator = Validator::make($request->all(), [
            'account_holder_name' => 'sometimes|required|string',
            'bank_name' => 'sometimes|required|string',
            'bank_location' => 'sometimes|required|string',
            'bank_code' => 'sometimes|required|string',
            'bank_account_number' => 'sometimes|required|numeric',
        ], [
            'account_holder_name.required' => 'The account holder name is required.',
            'account_holder_name.string' => 'The account holder name should be a string.',
            'bank_name.required' => 'The bank name is required.',
            'bank_name.string' => 'The bank name should be a string.',
            'bank_location.required' => 'The bank location is required.',
            'bank_location.string' => 'The bank location should be a string.',
            'bank_code.required' => 'The bank code is required.',
            'bank_code.string' => 'The bank code should be a string.',
            'bank_account_number.required' => 'The bank account number is required.',
            'bank_account_number.numeric' => 'The bank account number should be numeric.',
        ]);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        if ($user) {
            if (Auth::guard('driver-api')->check()) {
                // Update driver's bank details
                $driver = Driver::find($user->id);

                if (!$driver) {
                    return response()->json([
                        'success' => false,
                        'error' => true,
                        'message' => 'Driver not found.'
                    ]);
                }

                $driver->update($request->only([
                    'account_holder_name',
                    'bank_name',
                    'bank_location',
                    'bank_code',
                    'bank_account_number'
                ]));

                return response()->json([
                    'success' => true,
                    'data' => $driver,
                    'message' => 'Driver bank details updated successfully.'
                ]);
            } elseif (Auth::guard('assistant-api')->check()) {
                // Update assistant bank details
                $assistant = Assistant::find($user->id);

                if (!$assistant) {
                    return response()->json([
                        'success' => false,
                        'error' => true,
                        'message' => 'Assistant not found.'
                    ]);
                }

                $assistant->update($request->only([
                    'account_holder_name',
                    'bank_name',
                    'bank_location',
                    'bank_code',
                    'bank_account_number'
                ]));

                return response()->json([
                    'success' => true,
                    'data' => $assistant,
                    'message' => 'Assistant bank details updated successfully.'
                ]);
            }
        }
    }

    public function deleteaccount(Request $request)
    {

        $token = $request->bearerToken();

        $driver = Driver::where('token', $token)->first();

        $assistant = Assistant::where('token', $token)->first();

        if (!$driver && !$assistant) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $userModel = $driver ? Driver::findOrFail($driver->id) : Assistant::findOrFail($assistant->id);

        $userModel->delete();

        return response()->json(['status' => true, 'message' => 'Account deleted successfully']);
    }

    public function updatedriverjobstatus(Request $request)
    {
        // dd('called',$request->all());
        Log::info('Token being used: ' . $request->bearerToken());
        // dd($request->bearerToken());

        $user = Auth::guard('driver-api')->user();
        // dd($user);


        // dd($user->id);
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|numeric',
            'status' => 'required|numeric|in:1,2,3,4,5,6,7,8,9,10,11,12,13',
        ], [
            'job_id.required' => 'The Job Id is required.',
            'job_id.numeric' => 'The Job Id should be numeric.',
            'status.required' => 'The status is required.',
            'status.numeric' => 'The status should be numeric.',
            'status.in' => 'The status is invalid.',
        ]);

        // Handle validation errors
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }
        $job_data = Job::where('id', $request->job_id)
            ->first();
        // dd($job_data);

        // Ensure the user is authenticated
        if ($user) {
            // if (Auth::guard('driver-api')->check()) {
            //     // dd(Route::where('driver_id',133)->first());
            //     $route = Route::where('driver_id', $user->id)->where('id', $job_data->route_id)->first();
            //     // dd($user->id);
            //     $userRole = 'driver';
            // } elseif (Auth::guard('assistant-api')->check()) {
            //     $route = Route::where('assistant_id', $user->id)->first();
            //     // dd($route);
            //     $userRole = 'assistant';
            // }

            // $user = Auth::guard('driver-api')->user();

            if ($user->employee_type == 0) {
                // Driver logic
                $route = Route::where('driver_id', $user->id)->where('id', $job_data->route_id)->first();
                $userRole = 'driver';
            } elseif ($user->employee_type == 1) {
                // Assistant logic
                // dd('sd');
                $route = Route::where('driver_id', $user->id)->where('id', $job_data->route_id)->first();
                $userRole = 'assistant';
            }


            // dd($user->id,$job_data->route_id,$route);

            if (!$route) {
                return response()->json([
                    'success' => false,
                    'data' => null,
                    'message' => 'No route found for this driver or assistant.'
                ]);
            }
            // dd('dsfg');
            // dd($route->id);
            // dd($request->bearerToken(),$user->id,$route);
            // dd($route->id);
            $job = Job::where('id', $request->job_id)
                ->where('route_id', $route->id)
                ->first();

            if (!$job) {
                return response()->json([
                    'success' => false,
                    'data' => null,
                    'message' => 'Job not found or does not belong to the route.'
                ]);
            }
            // dd($job->status);

            // Update job status

            $userSetting = DB::table('profile_settings')->where('provider_id', $job_data->provider_ids)->first();
            $userTimezone = $userSetting->time_zone ?? 'UTC'; // fallback to UTC if null

            $job->status = $request->status;

            if ($request->status == 2) {  // Start Ride
                $job->ride_start_time = Carbon::now($userTimezone)->setTimezone('UTC');
                // } elseif ($request->status == 8 && !empty($job->ride_end_time)) {  // End Ride
                //     $job->ride_end_time = Carbon::now($userTimezone)->setTimezone('UTC');
            }
            // elseif ($request->status == 8 && empty($job->ride_end_time)) {  // End Ride
            //     $job->ride_end_time = Carbon::now($userTimezone)->setTimezone('UTC');
            //}
            elseif ($request->status == 6) {  // Ride Arrived
                $job->ride_arrived_time = Carbon::now($userTimezone)->setTimezone('UTC');
            }

            // if (!empty($job->ride_end_time) && !empty($job->ride_start_time)) {
            //     $startTime = Carbon::parse($job->ride_start_time);
            //     $endTime = Carbon::parse($job->ride_end_time);

            //     $totalRideTimeInSeconds = $endTime->diffInSeconds($startTime);

            //     // Format as HH:MM:SS
            //     $job->total_ride_time = gmdate('H:i:s', $totalRideTimeInSeconds);
            // }

            //  DHRUMIL

            // if ($request->status == 8) {
            //     $city = DB::table('city')
            //         ->select('id', 'latitude', 'longitude', 'name')
            //         ->orderByRaw("ST_Distance_Sphere(
            //                         point(longitude, latitude),
            //                         point(?, ?)
            //                     )", [$job_data->customer_lon, $job_data->customer_lat])
            //         ->first();

            //     $cityId = $city->id ?? null;

            //     // $provider_id_integer = (int) $job_data->provider_ids;
            //     // dd($provider_id_integer);

            //     // Fetch vendor pricing details
            //     $vendorPricing = DB::table('vendor_set_pricing')
            //         ->where('provider_id', $job_data->provider_ids)
            //         ->where('vendor_id', $job_data->vendor_id)
            //         ->where('city', $cityId)
            //         ->where('service_id', $job_data->service_id)
            //         ->where('status', 1) // active pricing
            //         ->get(); // Use get() to fetch multiple records

            //     // dd($vendorPricing);
            //     // Initialize base price
            //     $basePrice = 0;

            //     if ($vendorPricing->isNotEmpty()) {
            //         $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            //         foreach ($vendorPricing as $pricing) {
            //             if ($pricing->price_type == 'Fixed') {
            //                 $basePrice = $pricing->fixed_price ?? 0;
            //             } elseif ($pricing->price_type == 'Range Wise') {
            //                 if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
            //                     $basePrice = $pricing->price;
            //                 }
            //             } elseif ($pricing->price_type == 'Time & Distance') {
            //                 $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) * $totalDistance;
            //             }
            //         }
            //     } else {

            //         $fallbackPricing = DB::table('vendor_set_pricing')
            //             ->whereNull('provider_id')
            //             ->whereNull('vendor_id')
            //             ->whereNull('special_assistant_id')
            //             ->where('created_by', 1)
            //             ->where('service_id', $request->input('service_id.id'))
            //             ->get();

            //         if ($vendorPricing->isNotEmpty()) {
            //             $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            //             foreach ($vendorPricing as $pricing) {
            //                 if ($pricing->price_type == 'Fixed') {
            //                     $basePrice = $pricing->fixed_price ?? 0;
            //                 } elseif ($pricing->price_type == 'Range Wise') {
            //                     if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
            //                         $basePrice = $pricing->price;
            //                     }
            //                 } elseif ($pricing->price_type == 'Time & Distance') {
            //                     $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) * $totalDistance;
            //                 }
            //             }
            //         } else {
            //             $service = Service::find($request->input('service_id.id'));
            //             $basePrice = $service->admin_price ?? 0;
            //         }
            //     }
            // } else {
            //     $basePrice = 0;
            // }
            // dd($job->enter_price);
            // $invoice_check = Invoice::where('job_id', $job->id)->first();
            // if ($job->enter_price == 0) {

            //     // dd('s');
            //     $provider = Provider::where('id', $job->provider_ids)->first();
            //     $adminId = $provider->admin_id ?? 1; // default to 1 if null
            //     // dd($adminId);

            //     $city = DB::table('city')
            //         ->select('id', 'latitude', 'longitude', 'name')
            //         ->orderByRaw("ST_Distance_Sphere(
            //             point(longitude, latitude),
            //             point(?, ?)
            //          )", [$job->customer_lon, $job->customer_lat])
            //         ->where('created_by', $adminId)
            //         ->first();



            //     // dd($city);

            //     $cityId = $city->id ?? null;
            //     \Log::info('City id  => ' . $cityId); // correct
            //     // dd($request->customer_lat,$request->customer_lon,$cityId,$request->provider_ids);

            //     $vendorPricingQuery = DB::table('vendor_set_pricing')
            //         ->whereNotNull('provider_id')
            //         ->where('vendor_id', $job->vendor_id)
            //         ->where('city', $cityId)
            //         ->where('service_id', $job->service_id)
            //         ->where('status', 1);


            //     $vendorPricing = $vendorPricingQuery->get();
            //     \Log::info('vendorPricing => ' . $vendorPricing); // correct
            //     $basePrice = 0;
            //     if (empty($job->provider_ids)) {
            //         if ($vendorPricing->isNotEmpty()) {
            //             $totalDistance = $request->distance;

            //             foreach ($vendorPricing as $pricing) {
            //                 if ($pricing->price_type == 'Fixed') {
            //                     $basePrice = $pricing->fixed_price ?? 0;
            //                 } elseif ($pricing->price_type == 'Range Wise') {
            //                     if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
            //                         $basePrice = $pricing->price;
            //                     }
            //                 } elseif ($pricing->price_type == 'Time & Distance') {
            //                     $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) + ($totalDistance * floatval($pricing->price_per_mile));
            //                 }
            //             }

            //             // dd($pricing->price_type);
            //             $basePrice = $basePrice + $total_special_ass_price;
            //             $invoiceNumber = 'INV-' . strtoupper(uniqid());
            //             if (empty($invoice_check)) {
            //                 $invoice = Invoice::create([
            //                     'job_id' =>  $job->id,
            //                     'provider_id' =>  $job->provider_ids,
            //                     'vendor_id' =>  $job->vendor_id,
            //                     'total_amount' => round($basePrice, 2),
            //                     'invoice_number' => $invoiceNumber,
            //                     'price_type' => $pricing->price_type ?? '',
            //                     'from' => $pricing->from ?? null,
            //                     'to' => $pricing->to ?? null,
            //                     'price' => $pricing->price ?? null,
            //                     'base_price' => $pricing->base_price ?? null,
            //                     'visit_price' => $pricing->visit_price ?? null,
            //                     'price_per_mile' => $pricing->price_per_mile ?? null,
            //                     'fixed_price' => $pricing->fixed_price ?? null,
            //                     'special_assistant_charge' => $total_special_ass_price ?? null,
            //                     'invoice_date' => now(),
            //                 ]);
            //             }
            //         } else {

            //             $city = DB::table('city')
            //                 ->select('id', 'latitude', 'longitude', 'name')
            //                 ->orderByRaw("ST_Distance_Sphere(
            //                         point(longitude, latitude),
            //                         point(?, ?)
            //                     )", [$job->customer_lon, $job->customer_lat])
            //                 ->where('created_by', 1)
            //                 ->first();
            //             $cityId = $city->id ?? null;
            //             // dd("sdds");
            //             $fallbackPricing = DB::table('vendor_set_pricing')
            //                 ->whereNull('provider_id')
            //                 ->whereNull('vendor_id')
            //                 ->whereNull('special_assistant_id')
            //                 ->where('city', $cityId)
            //                 ->where('created_by', 1)
            //                 ->where('service_id', $request->input('service_id'))
            //                 ->get();
            //             // dd($fallbackPricing);
            //             \Log::info('fallbackPricing => ' . $fallbackPricing);
            //             \Log::info('$request->distance => ' . $request->distance); // correct
            //             if ($fallbackPricing->isNotEmpty()) {
            //                 $totalDistance = $request->distance;
            //                 foreach ($fallbackPricing as $pricing) {
            //                     if ($pricing->price_type == 'Fixed') {
            //                         $basePrice = $pricing->fixed_price ?? 0;
            //                     } elseif ($pricing->price_type == 'Range Wise') {
            //                         if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
            //                             $basePrice = $pricing->price;
            //                         }
            //                     } elseif ($pricing->price_type == 'Time & Distance') {
            //                         $distanceInMiles = $totalDistance * 0.621371;
            //                         $basePrice = $pricing->base_price + $pricing->visit_price + ($distanceInMiles * $pricing->price_per_mile);
            //                     }
            //                 }

            //                 $basePrice = $basePrice + $total_special_ass_price;

            //                 // dd($basePrice);

            //                 $invoiceNumber = 'INV-' . strtoupper(uniqid());
            //                 if (empty($invoice_check)) {
            //                     $invoice = Invoice::create([
            //                         'job_id' =>  $job->id,
            //                         'provider_id' =>  $job->provider_ids,
            //                         'vendor_id' =>  $job->vendor_id,
            //                         'total_amount' => round($basePrice, 2),
            //                         'invoice_number' => $invoiceNumber,
            //                         'price_type' => $pricing->price_type ?? '',
            //                         'from' => $pricing->from ?? null,
            //                         'to' => $pricing->to ?? null,
            //                         'price' => $pricing->price ?? null,
            //                         'base_price' => $pricing->base_price ?? null,
            //                         'visit_price' => $pricing->visit_price ?? null,
            //                         'price_per_mile' => $pricing->price_per_mile ?? null,
            //                         'fixed_price' => $pricing->fixed_price ?? null,
            //                         'special_assistant_charge' => $total_special_ass_price ?? null,
            //                         'invoice_date' => now(),
            //                     ]);
            //                 }
            //             } else {
            //                 $service = Service::find($request->input('service_id'));
            //                 $basePrice = $job->admin_price ?? 0;
            //             }
            //         }
            //     } else if (!empty($job->provider_ids)) {
            //         // dd("d");
            //         if ($vendorPricing->isNotEmpty()) {
            //             // dd("dk");
            //             $totalDistance = $request->distance;

            //             foreach ($vendorPricing as $pricing) {
            //                 if ($pricing->price_type == 'Fixed') {
            //                     $basePrice = $pricing->fixed_price ?? 0;
            //                 } elseif ($pricing->price_type == 'Range Wise') {
            //                     if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
            //                         $basePrice = $pricing->price;
            //                     }
            //                 } elseif ($pricing->price_type == 'Time & Distance') {
            //                     $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) + ($totalDistance * floatval($pricing->price_per_mile));
            //                 }
            //             }

            //             $basePrice = $basePrice; // + $total_special_ass_price;
            //             $invoiceNumber = 'INV-' . strtoupper(uniqid());
            //             if (empty($invoice_check)) {
            //                 $invoice = Invoice::create([
            //                     'job_id' =>  $job->id,
            //                     'provider_id' =>  $job->provider_ids,
            //                     'vendor_id' =>  $job->vendor_id,
            //                     'total_amount' => round($basePrice, 2),
            //                     'invoice_number' => $invoiceNumber,
            //                     'price_type' => $pricing->price_type ?? '',
            //                     'from' => $pricing->from ?? null,
            //                     'to' => $pricing->to ?? null,
            //                     'price' => $pricing->price ?? null,
            //                     'base_price' => $pricing->base_price ?? null,
            //                     'visit_price' => $pricing->visit_price ?? null,
            //                     'price_per_mile' => $pricing->price_per_mile ?? null,
            //                     'fixed_price' => $pricing->fixed_price ?? null,
            //                     'special_assistant_charge' => $total_special_ass_price ?? null,
            //                     'invoice_date' => now(),
            //                 ]);
            //             }
            //         } else {
            //             $basePrice = $job->price;

            //             $invoiceNumber = 'INV-' . strtoupper(uniqid());
            //             if (empty($invoice_check)) {
            //                 $invoice = Invoice::create([
            //                     'job_id' =>  $job->id,
            //                     'provider_id' =>  $job->provider_ids,
            //                     'vendor_id' =>  $job->vendor_id,
            //                     'total_amount' => round($basePrice, 2),
            //                     'invoice_number' => $invoiceNumber,
            //                     'price_type' => $pricing->price_type ?? null,
            //                     'from' => $pricing->from ?? null,
            //                     'to' => $pricing->to ?? null,
            //                     'price' => $pricing->price ?? null,
            //                     'base_price' => $pricing->base_price ?? null,
            //                     'visit_price' => $pricing->visit_price ?? null,
            //                     'price_per_mile' => $pricing->price_per_mile ?? null,
            //                     'fixed_price' => $pricing->fixed_price ?? null,
            //                     'special_assistant_charge' => $total_special_ass_price ?? null,
            //                     'invoice_date' => now(),
            //                 ]);
            //             }
            //         }
            //     }
            // } else {
            //     // dd('df');
            //     $basePrice = $job->price;
            //     $invoiceNumber = 'INV-' . strtoupper(uniqid());
            //     if (empty($invoice_check)) {
            //         $invoice = Invoice::create([
            //             'job_id' =>  $job->id,
            //             'provider_id' =>  $job->provider_ids,
            //             'vendor_id' =>  $job->vendor_id,
            //             'total_amount' => round($basePrice, 2),
            //             'invoice_number' => $invoiceNumber,
            //             'price_type' => $pricing->price_type ?? 'Custom Price',
            //             'from' => $pricing->from ?? null,
            //             'to' => $pricing->to ?? null,
            //             'price' => $pricing->price ?? null,
            //             'base_price' => $pricing->base_price ?? null,
            //             'visit_price' => $pricing->visit_price ?? null,
            //             'price_per_mile' => $pricing->price_per_mile ?? null,
            //             'fixed_price' => $pricing->fixed_price ?? null,
            //             'special_assistant_charge' => $total_special_ass_price ?? null,
            //             'invoice_date' => now(),
            //         ]);
            //     }
            // }

            // END

            // $job->price = $basePrice;
            $job->save();


            if (!$job) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'message' => 'Job not found or does not belong to the route.'
                ]);
            }

            // dd('szdxf');

            // Other data retrieval...
            $customer = Customer::findOrFail($job->customer_id);
            // dd('dfc');
            $driver = Driver::find($route->driver_id);
            $services = Service::find($job->service_id);
            $vendor = Vendor::find($job->vendor_id);
            $provider = Provider::find($job->provider_ids);
            // dd('asdf');
            $servicecategories = ServiceCategory::find($job->category_id);
            $specialassistance = SpecialAssistance::find($job->special_assistant_id);
            $joblocations = JobLocation::where('job_id', $job->id)->get();

            $locationDetails = [];
            foreach ($joblocations as $location) {
                $locationDetails[] = [
                    'pickup_address' => $location->pickup_address,
                    'pickup_latitude' => $location->pickup_lat,
                    'pickup_longitude' => $location->pickup_long,
                    'drop_address' => $location->drop_address,
                    'drop_latitude' => $location->drop_lat,
                    'drop_longitude' => $location->drop_long,
                ];
            }

            $verificationTypes = explode(',', $services->verification_type);
            $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
            $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
            $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
            $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

            // dd('asd');
            $jobDetails = [
                'job_id' => $job->id,
                'job_date' => $job->job_date,
                'customer_id' => $job->customer_id,
                'service_id' => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id' => $job->vendor_id,
                'route_id' => $job->route_id,
                'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}",
                'driver_phone_number' => $driver->phone_number,
                'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
                'service_name' => $services->service_name,
                'verification_type' => [
                    'document' => $documentVerification,
                    'signature' => $signatureVerification,
                    'none' => $noneVerification,
                    'otp' => $otpVerification
                ],
                'otp' => (string) $services->otp ?? '',
                'service_category_name' => $servicecategories->category_name ?? '',
                'route_name' => $route->name,
                'price' => $job->price,
                'locations' => $locationDetails,
                'vendor' => $vendor->name ?? '',
                'provider' => $provider->name ?? '',
                'special_assistance' => $specialassistance->name ?? '',
                'status' => (string) $job->status,
                'is_payment_recieved' => $job->is_payment_recieved ?? 0,
                'is_created_from' => $driver->is_created_from ?? ($provider ? 'provider' : 'freelancer'),
                'document_url' => $job->document_url ?? ""
            ];

            if (!empty($job->route_id)) {
                $fcmtokens = collect(); // Initialize an empty collection for FCM tokens
                $title = "";
                $body = "";

                // Determine the role and fetch tokens accordingly
                if ($userRole === 'driver') {
                    // Get FCM tokens for the assistant only
                    if ($route->assistant_id) {
                        $fcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');
                    }
                    $title = "Driver Changed Status";
                    $body = "You have updated the status of the job on route " . $route->name . ".";
                } elseif ($userRole === 'assistant') {
                    // Get FCM tokens for the driver only
                    if ($route->driver_id) {
                        $fcmtokens = DB::table('fcm_tokens')->where('driver_id', $route->driver_id)->pluck('fcm_token');
                    }
                    $title = "Assistant Changed Status";
                    $body = "The job status has been updated by the assistant on route " . $route->name . ".";
                }

                \Log::info('User role: ' . $userRole);
                \Log::info('FCM Tokens: ', $fcmtokens->toArray());

                // Only send notifications if there are tokens to notify
                if ($fcmtokens->isNotEmpty()) {
                    foreach ($fcmtokens as $fcmToken) {
                        $this->fcmService->sendNotification($fcmToken, $title, $body, [
                            'job' => $jobDetails
                        ]);
                    }
                } else {
                    Log::info('No FCM tokens found for notifications.');
                }
            }

            if ($request->status === 7) {
                $cancellationPolicies = CancellationPolicy::where('provider_id', $job->provider_ids)
                    ->where('vendor_id', $job->vendor_id)
                    ->where('service_id', $job->service_id)
                    ->get();

                if ($cancellationPolicies->isNotEmpty()) {
                    $timezone = ProfileSetting::where('provider_id', $job->provider_ids)->value('time_zone') ?? 'UTC';
                    $current_time = Carbon::now($timezone);
                    $scheduled_time = Carbon::parse($job->scheduled_time, 'UTC')->setTimezone($timezone);

                    $diffInMinutes = $scheduled_time->diffInMinutes($current_time, false);
                    $hours = floor(abs($diffInMinutes) / 60);
                    $minutes = abs($diffInMinutes) % 60;

                    $policyApplied = false;

                    // Step 1: Time-based first
                    if ($job->status !== 2 && $job->status !== 6) {
                        foreach ($cancellationPolicies->where('type', 'time_based') as $policy) {
                            $limit = ($policy->time_base_hour * 60) + ($policy->time_base_minutes ?? 0);
                            if (abs($diffInMinutes) <= $limit) {
                                $job->total_charged = $job->price * $policy->percentage_fee / 100;
                                $policyApplied = true;
                                break;
                            }
                        }

                        // Step 2: Fixed amount only if no time_based matched
                        if (!$policyApplied) {
                            foreach ($cancellationPolicies->where('type', 'fixed_amount') as $policy) {
                                $limit = ($policy->fixed_amount_hour * 60) + ($policy->fixed_amount_minute ?? 0);
                                if (abs($diffInMinutes) <= $limit) {
                                    $job->total_charged = $policy->fixed_fee;
                                    $policyApplied = true;
                                    break;
                                }
                            }
                        }
                    }

                    // Step 3: Job already started
                    if ($job->status === 2) {
                        $policy = $cancellationPolicies->firstWhere('type', 'job_start_fees');
                        if ($policy) {
                            $job->total_charged = $job->price * $policy->percentage_fee / 100;
                            $policyApplied = true;
                        }
                    }

                    // Step 4: No-show
                    if ($job->status === 6) {
                        $policy = $cancellationPolicies->firstWhere('type', 'no_show_fees');
                        if ($policy) {
                            $job->total_charged = $policy->fixed_fee;
                            $policyApplied = true;
                        }
                    }

                    // Metadata
                    $job->cancelled_by = $request->input('cancelled_by') ?? 'driver';
                    $job->cancelled_by_id = $request->input('cancelled_by_id') ?? null;

                    // Optional default if no match
                    if (!$policyApplied) {
                        $job->total_charged = 0;
                    }

                    $job->save();
                }
            }


            // Replace null values with empty strings
            foreach ($job->getAttributes() as $key => $value) {
                if (is_null($value)) {
                    $job->$key = '';
                }
            }

            $data = collect($job->getAttributes())->map(function ($value) {
                return (string) $value;
            })->toArray();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Job status updated successfully.',
            ]);
        }

        // Return an error if the user is not authenticated
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized user.'
        ]);
    }
    public function jobcompleted(Request $request)
    {
        // dd($request->all());

        // dd($request->total_ride_time);
        \Log::info('API call from rider to driver complete job'); // correct

        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();
        $job_data = Job::where('id', $request->job_id)->first();

        $validator = Validator::make($request->all(), [
            'job_id' => 'required|numeric',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'signature_image_drivers' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'documentapps' => 'nullable',
            'service_id' => 'nullable',
            'end_latitude' => 'nullable',
            'end_longitude' => 'nullable',
            'end_address' => 'nullable',
            'distance' => 'nullable',
            'ride_start_time' => 'nullable',
            'ride_end_time' => 'nullable',
            'ride_arrived_time' => 'nullable',
            'total_ride_time' => 'nullable',
        ], [
            'job_id.required' => 'The Job Id is required.',
            'job_id.numeric' => 'The Job Id should be numeric.'
        ]);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        $job = Job::where('id', $request->job_id)
            // ->where('route_id', $route->id)
            ->first();

        $job_route_id = $job->route_id;

        // dd($job_route_id);

        if (Auth::guard('driver-api')->check()) {
            $route = Route::where('driver_id', $user->id)
                ->where('id', $job_route_id)
                ->first();
            $userRole = 'driver';
        } elseif (Auth::guard('assistant-api')->check()) {
            $route = Route::where('assistant_id', $user->id)->where('id', $job_route_id)->first();
            $userRole = 'assistant';
        }

        // dd($job,$request->job_id,$route->id,$user->id);

        if (!$job) {
            $response = [
                'success' => false,
                'data' => [],
                'message' => 'Failed to update job status. Job not found or does not belong to the driver\'s route.'
            ];
            return response()->json($response);
        }

        // // Dhrumil
        $basePrice = 0;
        $total_special_ass_price = 0;

        \Log::info('Base Price 1 => ' . $basePrice); // correct

        // if ($request->status == 8) {
        if ($job->enter_price == 0) {
            $provider = Provider::where('id', $job->provider_ids)->first();
            $adminId = $provider->admin_id ?? 1;

            $city = DB::table('city')
                ->select('id', 'latitude', 'longitude', 'name')
                ->orderByRaw("ST_Distance_Sphere(
                point(longitude, latitude),
                point(?, ?)
             )", [$job->customer_lon, $job->customer_lat])
                ->where('created_by', $adminId)
                ->first();

            $cityId = $city->id ?? null;

            $vendorPricing = DB::table('vendor_set_pricing')
                ->whereNotNull('provider_id')
                ->where('vendor_id', $job->vendor_id)
                ->where('city', $cityId)
                ->where('service_id', $job->service_id)
                ->where('status', 1)
                ->get();

            $basePrice = 0;
            $specialAssistantPrice = 0;
            $totalDistance = (float) ($request->distance ?? $job->total_distance);

            if ($vendorPricing->isEmpty()) {
                $fallbackPricing = DB::table('vendor_set_pricing')
                    ->whereNull('provider_id')
                    ->whereNull('vendor_id')
                    ->whereNull('special_assistant_id')
                    ->where('city', $cityId)
                    ->where('created_by', 1)
                    ->where('service_id', $job->service_id)
                    ->get();

                foreach ($fallbackPricing as $pricing) {
                    if ($pricing->price_type === 'Fixed') {
                        $basePrice = floatval($pricing->fixed_price);
                        $appliedPricing = $pricing;
                        break;
                    } elseif ($pricing->price_type === 'Range Wise' && $totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                        $basePrice = floatval($pricing->price);
                        $appliedPricing = $pricing;
                        break;
                    } elseif ($pricing->price_type === 'Time & Distance') {
                        $miles = $totalDistance * 0.621371;
                        $basePrice = floatval($pricing->base_price) + floatval($pricing->visit_price) + ($miles * floatval($pricing->price_per_mile));
                        $appliedPricing = $pricing;
                        break;
                    }
                }


                if ($fallbackPricing->isEmpty()) {
                    $basePrice = $job->admin_price ?? 0;
                }
            } else {
                foreach ($vendorPricing as $pricing) {
                    if ($pricing->price_type === 'Fixed') {
                        $basePrice = floatval($pricing->fixed_price);
                        $appliedPricing = $pricing;
                        break;
                    } elseif ($pricing->price_type === 'Range Wise' && $totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                        $basePrice = floatval($pricing->price);
                        $appliedPricing = $pricing;
                        break;
                    } elseif ($pricing->price_type === 'Time & Distance') {
                        $basePrice = floatval($pricing->base_price) + floatval($pricing->visit_price) + ($totalDistance * floatval($pricing->price_per_mile));
                        $appliedPricing = $pricing;
                        break;
                    }
                }
            }

            // Special Assistant Price Addition
            if (!empty($job->special_assistant_id)) {
                $specialAssistantIds = is_array($job->special_assistant_id)
                    ? $job->special_assistant_id
                    : explode(',', $job->special_assistant_id);

                $specialAssistantIds = array_filter(array_map('intval', $specialAssistantIds));

                $specialPricing = DB::table('vendor_set_pricing')
                    ->whereNull('provider_id')
                    ->whereNull('vendor_id')
                    ->where('created_by', 1)
                    ->whereIn('special_assistant_id', $specialAssistantIds)
                    ->where('service_id', $job->service_id)
                    ->get();

                if ($specialPricing->isEmpty()) {
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['Special Assistant – Price Not Set.']
                        ]
                    ], 422);
                }

                foreach ($specialPricing as $sPricing) {
                    if ($sPricing->price_type === 'Fixed') {
                        $specialAssistantPrice += floatval($sPricing->fixed_price ?? 0);
                    } elseif ($sPricing->price_type === 'Range Wise' && $totalDistance >= $sPricing->from && $totalDistance <= $sPricing->to) {
                        $specialAssistantPrice += floatval($sPricing->price);
                    } elseif ($sPricing->price_type === 'Time & Distance') {
                        $specialAssistantPrice += floatval($sPricing->base_price) + floatval($sPricing->visit_price) + ($totalDistance * floatval($sPricing->price_per_mile));
                    }
                }

                $basePrice += $specialAssistantPrice;
            }

            $invoiceNumber = 'INV-' . strtoupper(uniqid());
            Invoice::create([
                'job_id' =>  $job->id,
                'provider_id' =>  $job->provider_ids,
                'vendor_id' =>  $job->vendor_id,
                'total_amount' => round($basePrice, 2),
                'invoice_number' => $invoiceNumber,
                'price_type' => $appliedPricing->price_type ?? 'Custom Price',
                'from' => $appliedPricing->from ?? null,
                'to' => $appliedPricing->to ?? null,
                'price' => $appliedPricing->price ?? null,
                'base_price' => $appliedPricing->base_price ?? null,
                'visit_price' => $appliedPricing->visit_price ?? null,
                'price_per_mile' => $appliedPricing->price_per_mile ?? null,
                'fixed_price' => $appliedPricing->fixed_price ?? null,
                'special_assistant_charge' => $specialAssistantPrice,
                'invoice_date' => now(),
            ]);
        } else {
            $basePrice = floatval($job->price);
            $specialAssistantPrice = 0;
            $invoiceNumber = 'INV-' . strtoupper(uniqid());
            Invoice::create([
                'job_id' =>  $job->id,
                'provider_id' =>  $job->provider_ids,
                'vendor_id' =>  $job->vendor_id,
                'total_amount' => round($basePrice, 2),
                'invoice_number' => $invoiceNumber,
                'price_type' => 'Custom Price',
                'special_assistant_charge' => null,
                'invoice_date' => now(),
            ]);
        }

        $basePrice = rtrim(rtrim(number_format($basePrice, 2, '.', ''), '0'), '.');

        //   dd($basePrice);
        // }
        \Log::info('Base Price 2 => ' . $basePrice); // correct
        // dd($basePrice);

        $userSetting = DB::table('profile_settings')->where('provider_id', $job_data->provider_ids)->first();
        $userTimezone = $userSetting->time_zone ?? 'UTC';

        // if (!empty($job->ride_end_time) && !empty($job->ride_start_time)) {
        //     $startTime = Carbon::parse($job->ride_start_time);
        //     $endTime = Carbon::parse($job->ride_end_time);

        //     $totalRideTimeInSeconds = $endTime->diffInSeconds($startTime);

        //     // Format as HH:MM:SS
        //     $job->total_ride_time = gmdate('H:i:s', $totalRideTimeInSeconds);
        // }


        $job->status = 8;
        $job->ride_end_time = Carbon::now($userTimezone)->setTimezone('UTC')->format('H:i:s');
        $job->drop_lat = $request->end_latitude ?: 0;
        $job->drop_lon = $request->end_longitude ?: 0;
        $job->drop_location = $request->end_address ?: '';
        // $job->total_distance = 4.5;
        $job->total_distance = $request->distance ?: 0;
        $job->price = $basePrice;
        // dd($job);
        $job->save();
        // dd($job);

        $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
        $timezone = $timezoneSetting->time_zone ?? 'UTC';

        $startUTC = Carbon::parse($job->job_date . ' ' . $job->ride_start_time, 'UTC')->setTimezone($timezone);
        $endUTC = Carbon::parse($job->job_date . ' ' . $job->ride_end_time, 'UTC')->setTimezone($timezone);
        $arrivedUTC = Carbon::parse($job->job_date . ' ' . $job->ride_arrived_time, 'UTC')->setTimezone($timezone);

        // Format as needed
        $job_date = $startUTC->format('Y-m-d');
        $ride_start_time = $startUTC->format('H:i:s');
        $ride_end_time = $endUTC->format('H:i:s');
        $ride_arrived_time  = $arrivedUTC->format('H:i:s');
        $durationInSeconds = $endUTC->diffInSeconds($startUTC);
        $total_time = gmdate('H:i:s', $durationInSeconds);

        // dd($ride_start_time, $ride_end_time, $total_time);


        $images = $request->file('signature_image');

        $driver_image = $request->file('signature_image_drivers');

        $documentapps = $request->file('documentapps');

        if ($request->hasFile('signature_image') || $images) {
            // Get existing media in 'signature' collection and delete them
            $existingSignature = $job->getMedia('signature');
            if ($existingSignature->isNotEmpty()) {
                foreach ($existingSignature as $media) {
                    $media->delete();
                }
            }

            // Clear media cache to avoid stale data
            $job->clearMediaCollection('signature');
            // Add the new image to the 'signature' collection
            $job->addMedia($request->file('signature_image'))->toMediaCollection('signature');
        }

        if ($request->hasFile('signature_image_drivers') || $driver_image) {
            // Get existing media in 'signature' collection and delete them
            $existingSignature = $job->getMedia('signature_image_driver');
            if ($existingSignature->isNotEmpty()) {
                foreach ($existingSignature as $media) {
                    $media->delete();
                }
            }

            // Clear media cache to avoid stale data
            $job->clearMediaCollection('signature_image_driver');
            // Add the new image to the 'signature' collection
            $job->addMedia($request->file('signature_image_drivers'))->toMediaCollection('signature_image_driver');
        }

        if ($request->hasFile('documentapps') || $driver_image) {
            // Get existing media in 'signature' collection and delete them
            $existingSignature = $job->getMedia('documentapp');
            if ($existingSignature->isNotEmpty()) {
                foreach ($existingSignature as $media) {
                    $media->delete();
                }
            }

            // Clear media cache to avoid stale data
            $job->clearMediaCollection('documentapp');
            // Add the new image to the 'signature' collection
            $job->addMedia($request->file('documentapps'))->toMediaCollection('documentapp');
        }

        foreach ($job->getAttributes() as $key => $value) {
            if (is_null($value)) {
                $job->$key = '';
            }
        }

        // Set fields to string format if needed
        $job->ride_start_time = (string) $ride_start_time;
        $job->ride_arrived_time = (string) $ride_arrived_time;
        $job->ride_end_time = (string) $ride_end_time;
        $job->total_ride_time = (string) $total_time;
        $job->job_date = (string) $job_date;
        $job->customer_id = (string) $job->customer_id;
        $job->service_id = (string) $job->service_id;
        $job->category_id = (string) $job->category_id;
        $job->current_status = (string) $job->current_status;
        $job->cancel_job_status = (string) $job->cancel_job_status;
        $job->status = (string) $job->status;
        $job->mark_paid = (string) $job->mark_paid;
        $job->is_it_subscription = (string) $job->is_it_subscription;
        $job->vendor_id = (string) $job->vendor_id;
        $job->created_by = (string) $job->created_by;
        $job->special_assistant_id = (string) $job->special_assistant_id;
        $job->route_id = (string) $job->route_id;
        $job->total_distance = (string) $job->total_distance;
        $job->price = (string) $job->price;
        // $job->total_amount = (string) $job->total_amount;
        $latestMedia = $job->getFirstMedia('signature');
        $job->signature_image_urls = $latestMedia ? $latestMedia->getUrl() : "";
        // $job->signature_image_urls = $job->getMedia('signature')->$media->getUrl();
        $latestMedia1 = $job->getFirstMedia('signature_image_driver');
        $job->signature_driver_image_urls = $latestMedia1 ? $latestMedia1->getUrl() : "";

        $latestMedia2 = $job->getFirstMedia('documentapp');
        $job->documentapp_url = $latestMedia2 ? $latestMedia2->getUrl() : "";

        // $job->signature_driver_image_urls = $job->getMedia('signature_image_driver')->$media->getUrl();
        // dd($job->price);
        // dd($job->ride_start_time,$job->ride_end_time,$job->total_time);
        $customer = Customer::where('id', $job->customer_id)->first();
        if ($customer) {
            foreach ($customer->getAttributes() as $key => $value) {
                if (is_null($value)) {
                    $customer->$key = '';
                }
            }

            $customer->phone_verified = (string) $customer->phone_verified;
            $customer->email_verified = (string) $customer->email_verified;
            $customer->state_id = (string) $customer->state_id;
            $customer->country_id = (string) $customer->country_id;
            $customer->language = (string) $customer->language;
            $customer->currency = (string) $customer->currency;
            $customer->login_status = (string) $customer->login_status;
            $customer->delete_status = (string) $customer->delete_status;
            $customer->special_assistant_id = (string) $customer->special_assistant_id;
            $customer->created_by = (string) $customer->created_by;
            $customer->is_archive = (string) $customer->is_archive;
            $job->customer = $customer;
        }

        $customerData = [];
        if ($customer) {
            foreach ($customer->getAttributes() as $key => $value) {
                if (is_null($value)) {
                    $customer->$key = '';
                }
            }
            $customerData = $customer->toArray();
        }

        $jobData = collect($job->getAttributes())->map(function ($value) {
            return is_null($value) ? '' : (string) $value;
        })->toArray();

        // Now merge customer data separately
        $jobData['customer'] = $customerData;
        // dd([
        //     $jobData['ride_start_time'] ?? null,
        //     $jobData['ride_end_time'] ?? null,
        //     $jobData['total_time'] ?? null
        // ], $ride_start_time, $ride_end_time, $total_time);
        // dd($jobData);
        $response = [
            'success' => true,
            'data' => $jobData,
            'message' => 'Job Completed successfully.'
        ];

        return response()->json($response);
    }


    public function updatestatususer(Request $request)
    {
        $user = Auth::guard('driver-api')->user() ?? Auth::guard('assistant-api')->user();

        $rules = [];

        if (Auth::guard('driver-api')->check() || Auth::guard('assistant-api')->check()) {
            if ($user->employee_type == 0) {  // Driver
                $rules = [
                    'is_driver_online'   => 'required|boolean',
                    'driver_latitude'    => 'required|numeric',
                    'driver_longitude'   => 'required|numeric',
                ];
            } elseif ($user->employee_type == 1) {  // Assistant
                $rules = [
                    'is_assistant_online'   => 'required|boolean',
                    'assistant_latitude'    => 'required|numeric',
                    'assistant_longitude'   => 'required|numeric',
                ];
            }
        }

        // Validate the incoming request
        $validator = Validator::make($request->all(), $rules, [
            'is_driver_online.required' => 'The online status is required.',
            'is_driver_online.boolean' => 'The online status should be boolean.',
            'driver_langitute.required' => 'The driver latitude is required.',
            'driver_longitute.required' => 'The driver longitude is required.',
            'driver_langitute.numeric' => 'The driver latitude must be a number.',
            'driver_longitute.numeric' => 'The driver longitude must be a number.',
            'is_assistant_online.required' => 'The assistant online status is required.',
            'is_assistant_online.boolean' => 'The assistant online status should be boolean.',
            'assistant_langitute.required' => 'The assistant latitude is required.',
            'assistant_longitute.required' => 'The assistant longitude is required.',
            'assistant_langitute.numeric' => 'The assistant latitude must be a number.',
            'assistant_longitute.numeric' => 'The assistant longitude must be a number.',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Update user based on the type
        if ($user) {
            // Update the driver's online status and location
            if (Auth::guard('driver-api')->check()) {
                $user->update([
                    'is_driver_online' => $request->is_driver_online,
                    'latitude' => $request->driver_langitute,
                    'longitude' => $request->driver_longitute,
                ]);

                $user->driver_langitute = $user->latitude;
                $user->driver_longitute = $user->longitude;
            }
            // Update the assistant's online status and location
            elseif (Auth::guard('assistant-api')->check()) {
                $user->update([
                    'is_assistant_online' => $request->is_assistant_online,
                    'latitude' => $request->assistant_langitute,
                    'longitude' => $request->assistant_longitute,
                ]);

                $user->assistant_langitute = $user->latitude;
                $user->assistant_longitute = $user->longitude;
            }

            // Prepare the common response data
            $user->image_urls = $user->image_url;

            // Convert necessary fields to strings
            $user->status = (string) $user->status;
            $user->wallet_balance = (string) $user->wallet_balance;
            $user->language = (string) $user->language;
            $user->state_id = (string) $user->state_id ?? "";
            $user->country_id = (string) $user->country_id ?? "";
            $user->earnings = (string) $user->earnings ?? "";
            $user->is_service_kids = (string) $user->is_service_kids ?? "";
            $user->provider_id = (string) $user->provider_id ?? "";
            $user->created_by = (string) $user->created_by;
            $user->role_id = (string) $user->role_id;
            $user->is_on_special_assistance = (string) $user->is_on_special_assistance;
            $user->phone_verified = (string) $user->phone_verified ?? "";
            $user->email_verified = (string) $user->email_verified ?? "";
            $user->age = (string) $user->age;
            $user->working_hours = (string) $user->working_hours;
            $user->business_name = (string) $user->business_name ?? "";
            $user->birth_date = (string) $user->birth_date ?? "";
            $user->gender = (string) $user->gender ?? "";
            $user->driver_certificate = (string) $user->driver_certificate ?? "";
            $user->service_ids = (string) $user->service_ids ?? "";
            $user->availble_slots = (string) $user->availble_slots ?? "";
            $user->address = (string) $user->address ?? "";
            $user->city = (string) $user->city ?? "";
            $user->postal_code = (string) $user->postal_code ?? "";
            $user->device_type = (string) $user->device_type ?? "";
            $user->device_token = (string) $user->device_token ?? "";
            $user->login_token = (string) $user->login_token ?? "";
            $user->reset_pass_token = (string) $user->reset_pass_token ?? "";
            $user->service_description = (string) $user->service_description ?? "";
            $user->currency = (string) $user->currency ?? "";
            $user->last_seen = (string) $user->last_seen ?? "";
            $user->login_status = (string) $user->login_status ?? "";
            $user->bank_location = (string) $user->bank_location ?? "";
            $user->profile_description = (string) $user->profile_description ?? "";




            // Unset latitude and longitude
            unset($user->latitude, $user->longitude);
        }

        // Send a response
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'User online status and location updated successfully.',
        ]);
    }

    public function riderhistory(Request $request)
    {
        // $user = Auth::guard('driver-api')->user();
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        if ($user) {
            if (Auth::guard('driver-api')->check()) {
                // $routes = Route::where('driver_id', $user->id)->get();
                $route = Route::where('driver_id', $user->id)->first();
            } else if (Auth::guard('assistant-api')->check()) {
                $route = Route::where('assistant_id', $user->id)->first();
            }
        }

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found on this user!',
            ], 200);
        }


        $jobs = Job::with('jobLocations')->where('route_id', $route->id)->get();


        foreach ($jobs as $job) {

            // dd($job);
            // Ensure null values are replaced with an empty string
            foreach ($job->getAttributes() as $key => $value) {
                if (is_null($value)) {
                    $job->$key = '';
                }
            }

            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
            $timezone = $timezoneSetting->time_zone ?? 'UTC';
            if (!empty($job->scheduled_time) && !empty($job->job_date)) {
                $combinedDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
                    ->setTimezone($timezone);

                $scheduledTime = $combinedDateTime->format('H:i:s');
                $job_date = $combinedDateTime->format('Y-m-d');
            } else if (!empty($job->job_date && empty($job->scheduled_time))) {
                $combinedDateTime = Carbon::parse($job->job_date);
                $job_date = $combinedDateTime->format('Y-m-d');
                $scheduledTime = '';
            } else {
                $scheduledTime = '';
                $job_date = '';
            }
            $customer = Customer::findorfail($job->customer_id);
            $job->job_date = $job_date;
            $job->scheduled_time = $scheduledTime;
            // Convert specific attributes to string
            $job->current_satus = (string) $job->current_satus;
            $job->cancel_job_satus = (string) $job->cancel_job_satus;
            $job->is_it_subscription = (string) $job->is_it_subscription;
            $job->mark_paid = (string) $job->mark_paid;
            $job->status = (string) $job->status;
            $job->vendor_id = (string) $job->vendor_id;
            $job->created_by = (string) $job->created_by;
            $job->special_assistant_id = (string) $job->special_assistant_id;
            $job->route_id = (string) $job->route_id;
            $job->customer_id = (string) $job->customer_id;
            $job->service_id = (string) $job->service_id;
            $job->category_id = (string) $job->category_id;
            $job->customer_name = "{$customer->first_name} {$customer->middle_name} {$customer->last_name}";
            $job->customer_phone_number = (string) $customer->phone_number;

            // $job->drop_location = $job->jobLocation->drop_address ?? '';
            // $job->drop_lat = $job->jobLocation->drop_lat ?? '';
            // $job->drop_lon = $job->jobLocation->drop_long ?? '';

            $jobLocations = $job->jobLocations;

            $locations = [];

            if ($jobLocations instanceof \Illuminate\Database\Eloquent\Collection) {
                foreach ($jobLocations as $jobLocation) {
                    if ($jobLocation) {
                        $pickupCoordinates = Cache::remember("pickup_{$jobLocation->pickup_address}", 60 * 60, function () use ($jobLocation) {
                            return $this->getCoordinates($jobLocation->pickup_address);
                        });

                        $dropCoordinates = Cache::remember("drop_{$jobLocation->drop_address}", 60 * 60, function () use ($jobLocation) {
                            return $this->getCoordinates($jobLocation->drop_address);
                        });

                        $locations[] = [
                            'pickup_address' => $jobLocation->pickup_address,
                            'pickup_latitude' => $jobLocation->pickup_lat ?? $pickupCoordinates['lat'],
                            'pickup_longitude' => $jobLocation->pickup_long ?? $pickupCoordinates['lng'],
                            'drop_address' => $jobLocation->drop_address,
                            'drop_latitude' => $jobLocation->drop_lat ?? $dropCoordinates['lat'],
                            'drop_longitude' => $jobLocation->drop_long ?? $dropCoordinates['lng']
                        ];
                    }
                }
            } elseif ($jobLocations instanceof \App\Models\JobLocation) {
                // Handle as a single instance
                $jobLocation = $jobLocations;

                $pickupCoordinates = Cache::remember("pickup_{$jobLocation->pickup_address}", 60 * 60, function () use ($jobLocation) {
                    return $this->getCoordinates($jobLocation->pickup_address);
                });

                $dropCoordinates = Cache::remember("drop_{$jobLocation->drop_address}", 60 * 60, function () use ($jobLocation) {
                    return $this->getCoordinates($jobLocation->drop_address);
                });

                $locations[] = [
                    'pickup_address' => $jobLocation->pickup_address,
                    'pickup_latitude' => $jobLocation->pickup_lat ?? $pickupCoordinates['lat'],
                    'pickup_longitude' => $jobLocation->pickup_long ?? $pickupCoordinates['lng'],
                    'drop_address' => $jobLocation->drop_address,
                    'drop_latitude' => $jobLocation->drop_lat ?? $dropCoordinates['lat'],
                    'drop_longitude' => $jobLocation->drop_long ?? $dropCoordinates['lng']
                ];
            }

            $job->locations = $locations;

            unset($job->jobLocations);
            unset($job->pickup_address);
            unset($job->drop_location);
            unset($job->drop_lat);
            unset($job->drop_long);
        }

        return response()->json([
            'success' => true,
            'data' => $jobs,
            'message' => 'Rider Jobs History.',
        ]);
    }

    public function riderearning(Request $request)
    {
        // $user = Auth::guard('driver-api')->user();

        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        $today = Carbon::today();
        $fromDate = $request->query('from') ? Carbon::createFromFormat('d-m-Y', $request->query('from'))->startOfDay() : null;
        $toDate = $request->query('to') ? Carbon::createFromFormat('d-m-Y', $request->query('to'))->endOfDay() : null;
        $type = $request->query('type');

        if ($user) {
            if (Auth::guard('driver-api')->check()) {
                $routes = Route::where('driver_id', $user->id)->get();
            } else if (Auth::guard('assistant-api')->check()) {
                $routes = Route::where('assistant_id', $user->id)->get();
            }
        }

        $totalCardRide = 0;
        $totalCashRide = 0;
        $totalWalletRide = 0;
        $totalEarnings = 0;
        $totalRideCount = 0;
        $todayEarnings = 0;
        $todayRideRequest = 0;
        $weekReport = [];

        foreach ($routes as $route) {
            $jobs = collect();

            if ($type === 'today') {
                $jobs = Job::where('route_id', $route->id)
                    ->whereDate('created_at', $today)
                    ->get();
            } elseif ($type === 'week') {
                $startOfWeek = $today->copy()->startOfWeek();
                $endOfWeek = $today->copy()->endOfWeek();

                $jobs = Job::where('route_id', $route->id)
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->get();
            } else {
                if ($fromDate && $toDate) {
                    $jobs = Job::where('route_id', $route->id)
                        ->whereBetween('created_at', [$fromDate, $toDate])
                        ->get();
                } else {
                    $jobs = Job::where('route_id', $route->id)->get();
                }
            }

            $todayEarnings += Job::where('route_id', $route->id)
                ->where('status', 8)
                ->whereDate('created_at', $today)
                ->sum('price');

            $todayRideRequest += Job::where('route_id', $route->id)
                ->where('status', 8)
                ->whereDate('created_at', $today)
                ->count();

            // $totalRideCount += Job::where('route_id', $route->id)
            //             ->count();

            if ($fromDate && $toDate) {
                $totalRideCount += Job::where('route_id', $route->id)
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->count();
            } else {
                $totalRideCount += Job::where('route_id', $route->id)->count();
            }

            foreach ($jobs as $job) {
                // $totalRideCount++;
                $totalEarnings += $job->price;

                if ($job->payment_type === 'card') {
                    $totalCardRide++;
                } elseif ($job->payment_type === 'cash') {
                    $totalCashRide++;
                } elseif ($job->payment_type === 'wallet') {
                    $totalWalletRide++;
                }

                $date = $job->created_at->format('Y-m-d');
                $day = $job->created_at->format('l');

                if (!isset($weekReport[$date])) {
                    $weekReport[$date] = [
                        'amount' => 0,
                        'date' => $date,
                        'day' => $day,
                        'type' => $type ?? ''
                    ];
                }

                $weekReport[$date]['amount'] += $job->price;
            }
        }

        $weekReport = array_values($weekReport);

        usort($weekReport, function ($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        return response()->json([
            'success' => true,
            'data' => [
                'from_date' => $fromDate ? $fromDate->format('Y-m-d') : '',
                'to_date' => $toDate ? $toDate->format('Y-m-d') : '',
                'total_card_ride' => $totalCardRide,
                'total_cash_ride' => $totalCashRide,
                'total_earnings' => $totalEarnings,
                'total_ride_count' => $totalRideCount,
                'total_wallet_ride' => $totalWalletRide,
                'today_earnings' => $todayEarnings,
                'today_ride_request' => $todayRideRequest,
                'week_report' => $weekReport
            ],
            'message' => 'Rider Earnings',
        ]);
    }

    public function NotificationHistory(Request $request)
    {
        // Determine the authenticated user (either driver or assistant)
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Determine if the user is a driver or an assistant
        $route = null;
        $role = '';
        if (Auth::guard('driver-api')->check()) {
            $route = Route::where('driver_id', $user->id)->first();
            $driver = Driver::find($user->id);
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }
            $role = 'driver';
        } else if (Auth::guard('assistant-api')->check()) {
            $route = Route::where('assistant_id', $user->id)->first();
            $assistant = Assistant::find($user->id);
            if (!$assistant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assistant not found'
                ], 404);
            }
            $role = 'assistant';
        }

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found'
            ], 404);
        }

        // Eager load related models
        $jobs = Job::with(['customer', 'service', 'vendor', 'provider', 'jobLocations', 'serviceCategory', 'specialAssistance'])
            ->where('route_id', $route->id)
            ->get();

        if ($jobs->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No jobs found'
            ], 404);
        }

        $jobDetailsList = [];

        foreach ($jobs as $job) {
            $customer = $job->customer;
            $service = $job->service;
            $vendor = $job->vendor;
            $provider = $job->provider;
            $jobLocations = $job->jobLocations;
            $serviceCategory = $job->serviceCategory;
            $specialAssistance = $job->specialAssistance;

            $locations = [];
            foreach ($jobLocations as $jobLocation) {
                if ($jobLocation) {
                    $pickupCoordinates = Cache::remember("pickup_{$jobLocation->pickup_address}", 3600, function () use ($jobLocation) {
                        return $this->getCoordinates($jobLocation->pickup_address);
                    });
                    $dropCoordinates = Cache::remember("drop_{$jobLocation->drop_address}", 3600, function () use ($jobLocation) {
                        return $this->getCoordinates($jobLocation->drop_address);
                    });

                    $locations[] = [
                        'pickup_address' => $jobLocation->pickup_address,
                        'pickup_latitude' => $jobLocation->pickup_lat ?? $pickupCoordinates['lat'],
                        'pickup_longitude' => $jobLocation->pickup_long ?? $pickupCoordinates['lng'],
                        'drop_address' => $jobLocation->drop_address,
                        'drop_latitude' => $jobLocation->drop_lat ?? $dropCoordinates['lat'],
                        'drop_longitude' => $jobLocation->drop_long ?? $dropCoordinates['lng']
                    ];
                }
            }

            // $verificationTypes = explode(',', $services->verification_type);

            // // Initialize the verification flags
            // $documentVerification = in_array('4', $verificationTypes) ? 1 : 0; // Document
            // $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0; // Signature
            // $noneVerification = in_array('3', $verificationTypes) ? 1 : 0; // None
            // $otpVerification = in_array('1', $verificationTypes) ? 1 : 0; // None


            $jobDetails = [
                'job_id' => $job->id,
                'job_date' => $job->job_date,
                'customer_id' => $job->customer_id,
                'service_id' => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id' => $job->vendor_id,
                'route_id' => $job->route_id,
                'customer_name' => $customer ? "{$customer->first_name} {$customer->middle_name} {$customer->last_name}" : '',
                'customer_phone_number' => $customer ? (string) $customer->phone_number : '',
                'service_name' => $service ? $service->service_name : '',
                'verification_type' => $service ? $service->verification_type ?? 0 : 0,
                // 'verification_type' => [
                //     'document' => $documentVerification,
                //     'signature' => $signatureVerification,
                //     'none' => $noneVerification,
                //     'otp'=>$otpVerification
                // ],
                'otp' => $service ? (string) $service->otp ?? '' : '',
                'service_category_name' => $serviceCategory ? $serviceCategory->category_name ?? '' : '',
                'route_name' => $route->name ?? '',
                'price' => $job->price ?? '',
                'locations' => $locations,
                'vendor' => $vendor ? $vendor->name ?? '' : '',
                'provider' => $provider ? $provider->name ?? '' : '',
                'special_assistance' => $specialAssistance ? $specialAssistance->name ?? '' : '',
                'status' => $job->status,
                'status_name' => $job->status_name,
                'is_payment_recieved' => $job->is_payment_recieved ?? 0,
                'is_created_from' => $provider ? 'Provider' : 'Driver',
                'scheduled_time' => $job->scheduled_time ?? ''
            ];

            // Add assistant or driver details based on role
            if ($role === 'assistant') {
                $jobDetails['assistant_name'] = "{$assistant->first_name} {$assistant->middle_name} {$assistant->last_name}";
                $jobDetails['assistant_phone_number'] = $assistant->phone_number;
            } else {
                $jobDetails['driver_name'] = "{$driver->first_name} {$driver->middle_name} {$driver->last_name}";
                $jobDetails['driver_phone_number'] = $driver->phone_number;
            }

            $jobDetailsList[] = $jobDetails;
        }

        return response()->json([
            'success' => true,
            'data' => $jobDetailsList,
            'message' => 'User job history retrieved successfully.'
        ], 200);
    }


    public function getCoordinates($address)
    {

        // $apiKey = 'AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4';
        $apiKey = 'AIzaSyBtc9rWeVXZWZ7H0Iaf30hGWM59D5otv2w';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key={$apiKey}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['lat' => null, 'lng' => null]; // Handle cURL error
        }

        curl_close($ch);

        $data = json_decode($response, true);

        if (isset($data['results'][0]['geometry']['location'])) {
            return [
                'lat' => $data['results'][0]['geometry']['location']['lat'],
                'lng' => $data['results'][0]['geometry']['location']['lng'],
            ];
        }

        return ['lat' => null, 'lng' => null]; // Handle error case
    }

    // public function scheduledtime() {

    //     $currentTime = Carbon::now()->format('h:i');

    //     \Log::info('Current time: ' . $currentTime);

    //     $currentTime24Hour = Carbon::now()->format('H:i');

    //     $jobs = Job::where('scheduled_time',$currentTime24Hour)->get();

    //     foreach ($jobs as $job) {
    //         $this->processJob($job);
    //     }
    // }

    public function scheduledtime()
    {
        $currentTime24Hour = Carbon::now()->format('H:i');
        $currentDate = Carbon::now()->format('Y-m-d'); // Get the current date in the same format as the job_date column

        \Log::info('Current time: ' . $currentTime24Hour);
        \Log::info('Current date: ' . $currentDate);

        // Fetch jobs that match both the current time and current date
        $jobs = Job::where('scheduled_time', $currentTime24Hour)
            ->whereDate('job_date', $currentDate)
            ->get();

        foreach ($jobs as $job) {
            $this->processJob($job);
        }
    }


    protected function processJob($job)
    {

        $route = Route::findOrFail($job->route_id);
        $customer = Customer::findOrFail($job->customer_id);
        // dd($customer);
        $driver = Driver::findOrFail($route->driver_id);
        $services = Service::findOrFail($job->service_id);
        $vendor = Vendor::findOrFail($job->vendor_id);
        $provider = Provider::findOrFail($job->provider_ids);
        // $joblocation = JobLocation::where('job_id', $job->id)->firstOrFail();
        $servicecategories = ServiceCategory::findOrFail($job->category_id);
        $specialassistance = SpecialAssistance::findOrFail($job->special_assistant_id);
        $joblocations = JobLocation::where('job_id', $job->id)->get();

        // dd($route,$customer,$driver,$services,$vendor,$provider);

        $locationDetails = [];

        foreach ($joblocations as $location) {
            // Append location details to the array
            $locationDetails[] = [
                'pickup_address' => $location->pickup_address,
                'pickup_latitude' => $location->pickup_lat,
                'pickup_longitude' => $location->pickup_long,
                'drop_address' => $location->drop_address,
                'drop_latitude' => $location->drop_lat,
                'drop_longitude' => $location->drop_long,
            ];
        }


        // dd($jobLocations);
        // $pickupCoordinates = $this->getCoordinates($joblocation->pickup_address);
        // $dropCoordinates = $this->getCoordinates($joblocation->drop_address);

        // $jobDetails = [
        //     'job_id' => $job->id,
        //     'job_date' => $job->job_date,
        //     'customer_id' => $sanitized['customer_id'],
        //     'service_id' => $sanitized['service_id'],
        //     'service_category_id' => $sanitized['category_id'],
        //     'vendor_id' => $sanitized['vendor_id'],
        //     'route_id' => $sanitized['route_id'],
        //     'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}",
        //     'driver_phone_number' => $driver->phone_number,
        //     'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
        //     'service_name' => $services->service_name,
        //     'verification_type' => $services->verification_type ?? '',
        //     'otp' => $services->otp ?? '',
        //     'service_category_name' => $servicecategories->category_name ?? '',
        //     'route_name' => $route->name,
        //     'price' => $job->price,
        //     'locations' => $locationDetails,
        //     'vendor' => $vendor->name ?? '',
        //     'provider' => $provider->name ?? '',
        //     'special_assistance' => $specialassistance->name ?? '',
        //     'status' => "10",
        //     'is_payment_recieved' => $job->is_payment_recieved ?? 0,
        //     'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer'
        // ];

        $verificationTypes = explode(',', $services->verification_type);

        // Initialize the verification flags
        $documentVerification = in_array('4', $verificationTypes) ? 1 : 0; // Document
        $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0; // Signature
        $noneVerification = in_array('3', $verificationTypes) ? 1 : 0; // None
        $otpVerification = in_array('1', $verificationTypes) ? 1 : 0; // None

        $jobDetails = [
            'job_id' => $job->id,
            'job_date' => $job->job_date,
            'customer_id' => $job->customer_id,
            'service_id' => $job->service_id,
            'service_category_id' => $job->category_id,
            'vendor_id' => $job->vendor_id,
            'route_id' => $job->route_id,
            'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}",
            'driver_phone_number' => $driver->phone_number,
            'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
            'service_name' => $services->service_name,
            // 'verification_type' => $services->verification_type ?? '',
            'verification_type' => [
                'document' => $documentVerification,
                'signature' => $signatureVerification,
                'none' => $noneVerification,
                'otp' => $otpVerification
            ],
            'otp' => $services->otp ?? '',
            'service_category_name' => $servicecategories->category_name ?? '',
            'route_name' => $route->name,
            'price' => $job->price,
            'locations' => $locationDetails,
            // 'pickup_latitude' => $pickupCoordinates['lat'],
            // 'pickup_longitude' => $pickupCoordinates['lng'],
            // 'pickup_address' => $joblocation->pickup_address,
            // 'drop_address' => $joblocation->drop_address,
            // 'drop_latitude' => $dropCoordinates['lat'],
            // 'drop_longitude' => $dropCoordinates['lng'],
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            'special_assistance' => $specialassistance->name ?? '',
            'status' => "10",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer'
        ];


        if ($jobDetails) {
            $title = "Scheduled Job";
            $body = "Scheduled Job with route " . $route->name;

            // Send notification to the driver if available
            if ($route->driver_id) {
                $fcmTokenDriver = $driver->fcm_token; // Assuming $driver is available in the context

                if ($fcmTokenDriver) {
                    $this->fcmService->sendNotification($fcmTokenDriver, $title, $body, [
                        'job' => $jobDetails
                    ]);
                } else {
                    // Handle missing driver FCM token (optional)
                    // e.g., log an error
                }
            }

            // Send notification to the assistant if available
            if ($route->assistant_id) {
                $assistant = Assistant::find($route->assistant_id);
                $fcmTokenAssistant = $assistant->fcm_token ?? null; // Use null coalescing operator

                if ($fcmTokenAssistant) {
                    $this->fcmService->sendNotification($fcmTokenAssistant, $title, $body, [
                        'job' => $jobDetails
                    ]);
                } else {
                    // Handle missing assistant FCM token (optional)
                    // e.g., log an error
                }
            }
        }


        // dd($job->route_id);

        // if (!empty($job->route_id)) {
        //     // $fcmToken = $driver->fcm_token;

        //     $fcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token');
        //     $title = "Scheduled Job";
        //     $body = "Scheduled Job with route " . $route->name . "";

        //     // $this->fcmService->sendNotification($fcmToken, $title, $body, [
        //     //     'job' => $jobDetails
        //     // ]);

        //     $driverFcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token');
        //     $assistantFcmtokens = [];

        //     // If there is an assistant for the route, get their FCM tokens
        //     if($route->assistant_id) {
        //         $assistantFcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');
        //     }

        //     // Combine the FCM tokens of both the driver and the assistant
        //     $fcmtokens = $driverFcmtokens->merge($assistantFcmtokens);


        //     foreach ($fcmtokens as $fcmToken) {
        //         $this->fcmService->sendNotification($fcmToken, $title, $body, [
        //             'job' => $jobDetails
        //         ]);
        //     }
        // }

        // if (!empty($route->driver->fcm_token)) {
        //     $fcmToken = $route->driver->fcm_token;
        //     $title = "New Ride Created";
        //     $body = "A new job with route " . $route->name . " has been created.";

        //     \Log::info('Dispatching SendNotificationJob for job ID: ' . $job->id);

        // SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds(10)); // Adjust delay if needed
        // }
    }

    public function getCoordinates1(Request $request)
    {
        $address = $request->query('address');
        $apiKey = 'AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key={$apiKey}";

        $response = file_get_contents($url);
        return response($response)->header('Content-Type', 'application/json');
    }

    // public function assistantproof(Request $request)
    // {
    //     $user = Auth::guard('assistant-api')->user();

    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             //    'document_name' => ['required','string',
    //             //         // Ensure the document name is unique for the current assistant
    //             //         Rule::unique('assistant_certificates', 'name')->where(function ($query) use ($user) {
    //             //             return $query->where('assistant_id', $user->id);
    //             //         })
    //             //     ],
    //             'document_id' => 'required|string|exists:assistant_certificates,id',
    //             'issue_date' => 'required|date',
    //             'expiry_date' => 'required|date',
    //             'documents' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         ],
    //         [
    //             'document_id.required' => 'The document Id is required.',
    //             // 'document_id.exists' => 'The document Name Already exist.',
    //             // 'document_id.exists' => 'The selected document ID already exist.',
    //             'document_id.exists' => 'This document name already exists for this assistant.',
    //             'expiry_date.required' => 'The expiry date is required.',
    //             'issue_date.required' => 'The Issue date is required.',
    //             'expiry_date.required' => 'The expiry date required..',
    //             'status.required' => 'The status is required.',
    //             'status.boolean' => 'The status must be true or false.',
    //             'documents.image' => 'The file must be an image.',
    //             'documents.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
    //             'documents.max' => 'The image may not be greater than 2048 kilobytes.',
    //         ]
    //     );

    //     if ($validator->fails()) {
    //         $response = [
    //             'success' => false,
    //             'error' => true,
    //             'message' => $validator->errors()->first()
    //         ];
    //         return response()->json($response);
    //     }

    //     $input = $request->all();
    //     $input['assistant_id']=$user->id;
    //     $input['certificate_id']=$request->document_id;

    //     // $input['created_by']=$user->id;
    //     $input['name']=$request->document_name;

    //     // dd($input);
    //     $user = AssistantCertificate::create($input);

    //     // dd($user);
    //     if ($request->hasFile('documents')) {
    //         $image = $request->file('documents');
    //         $aadharcard_image = $user->addMedia($image)->toMediaCollection('document');
    //     } else {
    //         $aadharcard_image = $user->getFirstMediaUrl('document') ?? 'No Assistant Document Image';
    //     }

    //     $success = [
    //         'id' => $user->id,
    //         'Assistant' => $user->assistant_id,
    //         'document' => $user->certificate_id,
    //         'issue_date' => $user->issue_date,
    //         'expiry_date' => $user->expiry_date,
    //         'image_url' => $user->image_urls
    //     ];

    //     return $this->sendResponse($success, 'Assistant Document uploaded Successfully.');
    // }

    public function assistantproof(Request $request)
    {
        $user = Auth::guard('assistant-api')->user();

        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'document_id' => [
                    'required',
                    'integer',
                    // Ensure the document ID is unique for the current assistant
                    // Ensure the document ID (request input) is unique for the current assistant
                    Rule::unique('assistant_certificates', 'certificate_id')->where(function ($query) use ($user) {
                        return $query->where('assistant_id', $user->id);
                    })
                ],
                'issue_date' => 'required|date',
                'expiry_date' => 'required|date',
                'documents' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ],
            [
                'document_id.required' => 'The document ID is required.',
                'document_id.unique' => 'This document ID already exists for this assistant.',
                'expiry_date.required' => 'The expiry date is required.',
                'issue_date.required' => 'The issue date is required.',
                'documents.image' => 'The file must be an image.',
                'documents.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
                'documents.max' => 'The image may not be greater than 2048 kilobytes.',
            ]
        );

        // Check for validation failures
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        // Only allow specific fields to prevent mass assignment vulnerabilities
        $input = $request->only([
            'document_id',
            'expiry_date',
            'status',
            'issue_date'
        ]);
        $input['assistant_id'] = $user->id;
        $input['certificate_id'] = $request->document_id;

        // Create a new AssistantCertificate
        $certificate = DriverProof::create($input);

        // Handle file upload if present
        if ($request->hasFile('documents')) {
            $image = $request->file('documents');
            $certificate->addMedia($image)->toMediaCollection('document');
        }

        // Prepare success response
        $success = [
            'id' => $certificate->id,
            'assistant' => $certificate->driver_id,
            'document' => $certificate->certificate_id,
            'issue_date' => $certificate->issue_date,
            'expiry_date' => $certificate->expiry_date,
            'image_url' => $certificate->getFirstMediaUrl('document') ?? 'No Assistant Document Image',
        ];

        return $this->sendResponse($success, 'Assistant document uploaded successfully.');
    }

    // public function assistantproof(Request $request)
    // {
    //     $user = Auth::guard('assistant-api')->user();

    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'document_name' => [
    //                 'required',
    //                 'string',
    //                 Rule::unique('assistant_certificates', 'name')->where(function ($query) use ($user) {
    //                     return $query->where('assistant_id', $user->id);
    //                 })
    //             ],
    //             'issue_date' => 'required|date',
    //             'expiry_date' => 'required|date',
    //             'documents.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Ensure each file is valid
    //         ],
    //         [
    //             'document_name.required' => 'The document name is required.',
    //             'document_name.unique' => 'This document name already exists for this assistant.',
    //             'expiry_date.required' => 'The expiry date is required.',
    //             'issue_date.required' => 'The issue date is required.',
    //             'documents.*.image' => 'Each file must be an image.',
    //             'documents.*.mimes' => 'Each image must be a file of type: jpeg, png, jpg, gif, svg.',
    //             'documents.*.max' => 'Each image may not be greater than 2048 kilobytes.',
    //         ]
    //     );

    //     if ($validator->fails()) {
    //         $response = [
    //             'success' => false,
    //             'error' => true,
    //             'message' => $validator->errors()->first()
    //         ];
    //         return response()->json($response);
    //     }

    //     $input = $request->all();
    //     $input['assistant_id'] = $user->id;
    //     $input['name'] = $request->document_name;

    //     // Create the assistant certificate record
    //     $assistantCertificate = AssistantCertificate::create($input);

    //     // Handle multiple document uploads
    //     // if ($request->hasFile('documents')) {
    //     //     foreach ($request->file('documents') as $document) {
    //     //         // Add each document to the media collection
    //     //         $assistantCertificate->addMedia($document)->toMediaCollection('document');
    //     //     }
    //     // }

    //     if ($request->hasFile('documents')) {
    //                 $image = $request->file('documents');
    //                 $aadharcard_image = $user->addMedia($image)->toMediaCollection('document');
    //             } else {
    //                 $aadharcard_image = $user->getFirstMediaUrl('document') ?? 'No Assistant Document Image';
    //             }

    //     $document_urls = $assistantCertificate->getMedia('document')->map(function ($media) {
    //         return $media->getUrl();
    //     });

    //     $success = [
    //         'id' => $assistantCertificate->id,
    //         'Assistant' => $assistantCertificate->assistant_id,
    //         'document' => $assistantCertificate->name,
    //         'issue_date' => $assistantCertificate->issue_date,
    //         'expiry_date' => $assistantCertificate->expiry_date,
    //         'image_urls' => $assistantCertificate->image_urls
    //     ];

    //     return $this->sendResponse($success, 'Assistant Documents uploaded successfully.');
    // }

    // public function logout(Request $request)
    // {
    //     dd($request->all());
    //     // Get the authenticated user
    //     $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

    //     // Check if the user is a driver or an assistant and delete the corresponding FCM token
    //     if ($user) {
    //         if (Auth::guard('driver-api')->check()) {
    //             DB::table('fcm_tokens')->where('driver_id', $user->id)->delete();
    //         } elseif (Auth::guard('assistant-api')->check()) {
    //             DB::table('fcm_tokens')->where('assistant_id', $user->id)->delete();
    //         }
    //     }

    //     return response()->json(['message' => 'Logged out successfully'], 200);
    // }

    public function logout(Request $request)
    {
        // Extract the bearer token from the Authorization header
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json(['message' => 'Token not provided'], 400);
        }

        // Get the authenticated user
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        // Check if the user is authenticated and delete the corresponding FCM token
        if ($user) {
            // Search the FCM tokens table using the bearer token and delete the matching entry
            DB::table('fcm_tokens')
                ->where('token', $bearerToken)
                ->when(Auth::guard('driver-api')->check(), function ($query) use ($user) {
                    $query->where('driver_id', $user->id);
                })
                ->when(Auth::guard('assistant-api')->check(), function ($query) use ($user) {
                    $query->where('assistant_id', $user->id);
                })
                ->delete();

            return response()->json(['message' => 'Logged out successfully'], 200);
        }

        return response()->json(['message' => 'User not authenticated'], 401);
    }


    // public function checkjobstatus(Request $request)
    // {
    //     // dd('called');
    //     $jobid = $request->query('job_id');
    //     $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

    //     if ($user) {
    //         if (Auth::guard('driver-api')->check()) {
    //             $route = Route::where('driver_id', $user->id)->first();
    //         } elseif (Auth::guard('assistant-api')->check()) {
    //             $route = Route::where('assistant_id', $user->id)->first();
    //         }
    //     }

    //     $job = Job::where('route_id', $route->id)->where('id', $jobid)->first();

    //     $cacheKey = "job_status_{$jobid}";
    //     $jobStatus = Cache::remember($cacheKey, 60, function () use ($jobid,$job) {

    //         if ($job) {
    //             $job = $this->replaceNullWithEmptyString($job);
    //             // event(new JobStatusChecked($job));

    //             $job['status'] = (string)$job['status'];
    //             $job['special_assistant_id'] = (string)$job['special_assistant_id'];
    //             $job['route_id'] = (string)$job['route_id'];
    //             $job['vendor_id'] = (string)$job['vendor_id'];
    //             $job['created_by'] = (string)$job['created_by'];
    //             $job['is_it_subscription'] = (string)$job['is_it_subscription'];
    //             $job['cancel_job_satus'] = (string)$job['cancel_job_satus'];
    //             $job['customer_id'] = (string)$job['customer_id'];
    //             $job['service_id'] = (string)$job['service_id'];
    //             $job['id'] = (string)$job['id'];
    //             $job['current_satus'] = (string)$job['current_satus'];
    //             $job['category_id'] = (string)$job['category_id'];
    //         }
    //     });



    //     return $this->sendResponse($job, 'Job Details!');
    // }

    public function checkjobstatus(Request $request)
    {
        // dd('called');
        $jobid = $request->query('job_id');
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        // dd($user);
        if ($user) {
            if (Auth::guard('driver-api')->check()) {
                $route = Route::where('driver_id', $user->id)->first();
            } elseif (Auth::guard('assistant-api')->check()) {
                $route = Route::where('assistant_id', $user->id)->first();
            }
        }

        $job = Job::where('route_id', $route->id)->where('id', $jobid)->first();

        if ($job) {
            // Replace all null values with empty strings
            $jobArray = $job->toArray(); // Convert the job model to array
            $jobArray = array_map(function ($value) {
                return $value === null ? "" : $value;
            }, $jobArray);

            // Fire the event
            event(new JobStatusChecked($job));

            // Add necessary transformations
            $jobArray['status'] = (string) $jobArray['status'];
            $jobArray['special_assistant_id'] = (string) $jobArray['special_assistant_id'];
            $jobArray['route_id'] = (string) $jobArray['route_id'];
            $jobArray['vendor_id'] = (string) $jobArray['vendor_id'];
            $jobArray['created_by'] = (string) $jobArray['created_by'];
            $jobArray['is_it_subscription'] = (string) $jobArray['is_it_subscription'];
            $jobArray['cancel_job_satus'] = (string) $jobArray['cancel_job_satus'];
            $jobArray['customer_id'] = (string) $jobArray['customer_id'];
            $jobArray['service_id'] = (string) $jobArray['service_id'];
            $jobArray['id'] = (string) $jobArray['id'];
            $jobArray['current_satus'] = (string) $jobArray['current_satus'];
            $jobArray['category_id'] = (string) $jobArray['category_id'];
            $jobArray['customer_id'] = (string) $jobArray['customer_id'];
            $jobArray['total_distance'] = (string) $jobArray['total_distance'];
            $jobArray['drop_lat'] = (string) $jobArray['drop_lat'];
            $jobArray['drop_lon'] = (string) $jobArray['drop_lon'];
            $jobArray['mark_paid'] = (string) $jobArray['mark_paid'];
            $jobArray['total_ride_time'] = (string) $jobArray['total_ride_time'];


            $cacheKey = "job_status_{$jobid}";
            $jobStatus = Cache::remember($cacheKey, 60, function () use ($jobArray) {
                return $jobArray;
            });

            return $this->sendResponse($jobStatus, 'Job Details!');
        }

        return $this->sendError('Job not found!', 404);
    }


    /**
     * Replace all null values with empty strings recursively.
     */
    protected function replaceNullWithEmptyString($data)
    {
        // Check if the input is an array or an object
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                // Recursively call the function for arrays or objects
                $data[$key] = $this->replaceNullWithEmptyString($value);
            }
        } elseif (is_object($data)) {
            foreach ($data as $key => $value) {
                // Recursively call the function for arrays or objects
                $data->$key = $this->replaceNullWithEmptyString($value);
            }
        } else {
            // Replace null with an empty string
            if (is_null($data)) {
                return "";
            }
        }

        return $data;
    }


    public function addassistantavailiblity(Request $request)
    {

        $days = [0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'];

        $user = Auth::guard('assistant-api')->user();

        $validator = Validator::make(
            $request->all(),
            [
                'from_day' => 'required|numeric|in:0,1,2,3,4,5,6',
                'to_day' => 'required|numeric|in:0,1,2,3,4,5,6',
                'start_time' => 'required',
                'end_time' => 'required|different:start_time',
                'days' => 'nullable|numeric|in:0,1,2,3,4,5,6',
            ],
            [
                'from_day.required' => 'The from_day field is required.',
                'from_day.numeric' => 'The from_day must be a numeric value.',
                'from_day.in' => 'Invalid from_day selected.',
                'to_day.required' => 'The to_day field is required.',
                'to_day.numeric' => 'The to_day must be a numeric value.',
                'to_day.in' => 'Invalid to_day selected.',
                'start_time.required' => 'The start time is required.',
                'end_time.required' => 'The end time is required.',
                'end_time.different' => 'The end time must be different from the start time.',
                'days.numeric' => 'Days must be a numeric value.',
                'days.in' => 'Invalid day selected.'
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        $fromDay = $request->from_day;
        $toDay = $request->to_day;

        if ($toDay < $fromDay) {
            $daysToInsert = array_merge(
                range($fromDay, 6),
                range(0, $toDay)
            );
        } else {
            $daysToInsert = range($fromDay, $toDay);
        }

        if ($request->has('days')) {
            $daysToInsert = array_filter($daysToInsert, function ($day) use ($request) {
                return $day == $request->days;
            });
        }

        // Check for existing availability
        $existingAvailabilities = AssistantAvailbility::where('assistant_id', $user->id)
            ->whereIn('days', $daysToInsert)
            ->get();

        $existingDays = $existingAvailabilities->pluck('days')->toArray();

        if (!empty($existingDays)) {
            $existingDaysNames = array_map(function ($day) use ($days) {
                return $days[$day];
            }, $existingDays);

            \Log::info('Existing availability check triggered.');


            $message = 'Availability already exists for the following days: ' . implode(', ', $existingDaysNames) . '.';
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $message
            ]);
        }

        // Insert availability for new days
        DB::transaction(function () use ($daysToInsert, $fromDay, $toDay, $request, $user, &$responses, $days) {
            foreach ($daysToInsert as $day) {
                $assistantAvailability = new AssistantAvailbility();
                $assistantAvailability->assistant_id = $user->id;
                $assistantAvailability->days = $day;
                $assistantAvailability->from_day = $fromDay;
                $assistantAvailability->to_day = $toDay;
                $assistantAvailability->start_time = $request->start_time;
                $assistantAvailability->end_time = $request->end_time;
                $assistantAvailability->save();

                $assistant = Assistant::find($user->id);

                $responses[] = [
                    'assistant_name' => trim("{$assistant->first_name} {$assistant->middle_name} {$assistant->last_name}") ?? '',
                    'day' => $days[$day],
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time
                ];
            }
        });

        return response()->json([
            'success' => true,
            'data' => $responses,
            'message' => 'Assistant availability added successfully.'
        ]);
    }

    public function getassistantavailiblitylist()
    {
        $user = Auth::guard('assistant-api')->user();

        $assistantavailiblities = AssistantAvailbility::where('assistant_id', $user->id)->get();

        foreach ($assistantavailiblities as $assistantavailiblity) {
            $assistant = Assistant::where('id', $assistantavailiblity->assistant_id)->first();

            if ($assistant) {
                // Concatenate first_name, middle_name, and last_name
                $assistantavailiblity->assistant_name = trim("{$assistant->first_name} {$assistant->middle_name} {$assistant->last_name}");
            } else {
                $assistantavailability->assistant_name = 'Unknown assistant'; // Set default or handle as needed
            }

            $assistantavailiblity->id = (string) $assistantavailiblity->id;
            $assistantavailiblity->from_day = (string) $assistantavailiblity->from_day;
            $assistantavailiblity->to_day = (string) $assistantavailiblity->to_day;
            $assistantavailiblity->assistant_id = (string) $assistantavailiblity->assistant_id;
            $assistantavailiblity->days = (string) $assistantavailiblity->days;
            $assistantavailiblity->created_by = (string) $assistantavailiblity->created_by;
        }

        $assistantavailiblitiesArray = $assistantavailiblities->toArray();
        array_walk_recursive($assistantavailiblitiesArray, function (&$item) {
            $item = $item === null ? '' : $item;
        });

        return $this->sendResponse($assistantavailiblitiesArray, 'Assistant Availiblity Successfully!');
    }

    public function updateassistantavailiblity(Request $request)
    {
        $user = Auth::guard('assistant-api')->user();

        $validator = Validator::make(
            $request->all(),
            [
                'days' => 'required|numeric|in:0,1,2,3,4,5,6',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|different:start_time', // Ensure end_time is different from start_time
            ],
            [
                'days.required' => 'Days field is required.',
                'days.numeric' => 'Days must be a numeric value.',
                'days.in' => 'Invalid day selected.',
                'start_time.required' => 'Start time is required.',
                'start_time.date_format' => 'Start time must be in the format HH:MM.',
                'end_time.required' => 'End time is required.',
                'end_time.date_format' => 'End time must be in the format HH:MM.',
                'end_time.different' => 'End time must be different from start time.'
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ]);
        }

        // Find the assistant availability record for the specified day
        $assistantAvailability = AssistantAvailbility::where('assistant_id', $user->id)
            ->where('days', $request->days)
            ->first();

        if (!$assistantAvailability) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'assistant availability not found for the specified day.'
            ]);
        }

        // Update only start_time and end_time for the specified day
        $assistantAvailability->start_time = $request->start_time;
        $assistantAvailability->end_time = $request->end_time;
        $assistantAvailability->save();

        // Get assistant information
        $assistant = Assistant::find($assistantAvailability->assistant_id);

        // Prepare the response data
        $assistantAvailability->assistant_name = trim("{$assistant->first_name} {$assistant->middle_name} {$assistant->last_name}") ?? '';
        $responseData = $assistantAvailability->toArray();

        $responseData['id'] = (string) $responseData['id'];
        $responseData['from_day'] = (string) $responseData['from_day'];
        $responseData['to_day'] = (string) $responseData['to_day'];
        $responseData['days'] = (string) $responseData['days'];
        $responseData['created_by'] = (string) $responseData['created_by'];

        foreach ($responseData as $key => $value) {
            if ($value == null) {
                $responseData[$key] = '';
            }
        }

        return response()->json([
            'success' => true,
            'data' => $responseData,
            'message' => 'Assistant availability updated successfully.'
        ]);
    }

    public function deleteassistantavailiblity(Request $request)
    {
        $id = $request->query('id');
        $user = Auth::guard('assistant-api')->user();

        $AssistantAvailability = AssistantAvailbility::find($id);

        if ($AssistantAvailability) {
            if ($AssistantAvailability->assistant_id == $user->id) {
                $AssistantAvailability->delete();
                $response = [
                    'success' => true,
                    'message' => 'Assistant availability deleted successfully.'
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Assistant Not Found!.'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Assistant availability not found.'
            ];
        }

        return response()->json($response);
    }


    // public function getassistantproof(Request $request)
    // {
    //     $user = Auth::guard('assistant-api')->user();

    //     $assistantproofs = AssistantCertificate::where('assistant_id', $user->id)->get();

    //     foreach ($assistantproofs as $assistantproof) {
    //         // Convert id and assistant_id to string
    //         $assistantproof->deleted_at = $assistantproof->deleted_at ? $assistantproof->deleted_at->toISOString() : "";
    //         // dd($assistantproof);
    //         unset($assistantproof->deleted_at);
    //         $assistantproof->id = strval($assistantproof->id);
    //         $assistantproof->assistant_id = strval($assistantproof->assistant_id);
    //         // $assistantproof->deleted_at = strval($assistantproof->deleted_at);


    //         $assistant = Assistant::find($assistantproof->assistant_id);
    //         $assistantdocument = AssistantCertificate::find($assistantproof->document_id);

    //         if ($assistant) {
    //             // Concatenate first_name, middle_name, and last_name
    //             $assistantproof->assistant_name = trim("{$assistant->first_name} {$assistant->middle_name} {$assistant->last_name}");
    //             $assistantproof->document_name = $assistantdocument->document_name ?? '';
    //         } else {
    //             $assistantproof->assistant_name = 'Unknown assistant'; // Set default or handle as needed
    //         }

    //         // Set created_by to an empty string if it's null
    //         $assistantproof->created_by = (string) $assistantproof->created_by ?? '';
    //         $assistantproof->certificate_id = (string) $assistantproof->certificate_id ?? '';

    //         $assistantproof->name = $assistantproof->name ?? '';
    //         $assistantproof->id = (string) $assistantproof->id;
    //         // $assistantproof->deleted_at = '';
    //     }

    //     return $this->sendResponse($assistantproofs, 'Assistant Proof List!');
    // }




    public function getassistantproof()
    {
        $user = Auth::guard('driver-api')->user();
        // dd($user);
        $driverproofs = DriverProof::where('driver_id', $user->id)->get();
        foreach ($driverproofs as $driverproof) {
            $driver = Driver::find($driverproof->driver_id);
            $driverdocument = DriverDocument::find($driverproof->document_id);
            if ($driver) {
                $driverproof->driver_name = trim("{$driver->first_name} {$driver->middle_name} {$driver->last_name}");
                $driverproof->document_name = $driverdocument->document_name ?? '';
            } else {
                $driverproof->driver_name = 'Unknown Driver';
            }
            $driverproof->remark = $driverproof->remark ?? '';
            if ($driverproof->created_by == null) {
                $driverproof->created_by = 0;
            }
        }

        // $driverproofArray = $driverproof->toArray();
        // array_walk_recursive($ $driverproofArray, function (&$item) {
        //     $item = $item === null ? '' : $item;
        // });

        return $this->sendResponse($driverproofs, 'Driver Proof List!');
    }

    public function uplaodjobdocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|numeric',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'signature_image_drivers' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'documentapps' => 'nullable|file', // Assuming documentapps could be any file type
        ], [
            'job_id.required' => 'The Job Id is required.',
            'job_id.numeric' => 'The Job Id should be numeric.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 400);
        }



        $jobid = $request->job_id;

        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        if ($user) {
            // echo 'ok2';
            if (Auth::guard('driver-api')->check()) {
                $route = Route::where('driver_id', $user->id)->first();
            } elseif (Auth::guard('assistant-api')->check()) {
                $route = Route::where('assistant_id', $user->id)->first();
            }
        }

        $job = Job::where('id', $jobid)->first();
        // dd( $jobid,$route->id,$user,$job);

        // Handle signature image
        if ($request->hasFile('signature_image')) {
            $job->clearMediaCollection('signature');
            $job->addMedia($request->file('signature_image'))->toMediaCollection('signature');
        }

        // Handle driver signature image
        if ($request->hasFile('signature_image_drivers')) {
            $job->clearMediaCollection('signature_image_driver');
            $job->addMedia($request->file('signature_image_drivers'))->toMediaCollection('signature_image_driver');
        }

        // Handle document apps
        if ($request->hasFile('documentapps')) {
            $job->clearMediaCollection('documentapp');
            $job->addMedia($request->file('documentapps'))->toMediaCollection('documentapp');
        }

        // Prepare response data, ensuring null values are handled
        $response = [
            'success' => true,
            'data' => [
                'id' => (string) $job->id ?? "",
                'signature_image_url' => $job->getFirstMediaUrl('signature') ?: "",
                'signature_image_driver_url' => $job->getFirstMediaUrl('signature_image_driver') ?: "",
                'documentapp_url' => $job->getFirstMediaUrl('documentapp') ?: "",
            ],
            'message' => 'Job Document Uploaded successfully!'
        ];

        return response()->json($response);
    }


    public function getsettings(Request $request)
    {
        $user = Auth::guard('driver-api')->user() ?: Auth::guard('assistant-api')->user();

        if (Auth::guard('driver-api')->user()) {
            $drivers = Driver::where('id', $user->id)->first();
        } elseif (Auth::guard('assistant-api')->user()) {
            $assistant = Assistant::where('id', $user->id)->first();
        }

        if (Auth::guard('driver-api')->user()) {
            $route = Route::where('driver_id', $user->id)->first();
        } elseif (Auth::guard('assistant-api')->user()) {
            $route = Route::where('assistant_id', $user->id)->first();
        }

        // Get jobs where status is not 7 or 8
        $jobs = Job::where('route_id', $route->id)
            ->whereNotIn('status', [7, 8])
            ->latest() // Sort by created_at in descending order
            ->take(10) // Limit to 10 results
            ->get();

        foreach ($jobs as $job) {
            $joblocations = JobLocation::where('job_id', $job->id)->get();

            $locationDetails = [];

            foreach ($joblocations as $location) {

                $locationDetails[] = [
                    'pickup_address' => $location->pickup_address,
                    'pickup_latitude' => $location->pickup_lat,
                    'pickup_longitude' => $location->pickup_long,
                    'drop_address' => $location->drop_address,
                    'drop_latitude' => $location->drop_lat,
                    'drop_longitude' => $location->drop_long,
                ];

                $job->drop_location = $location->drop_address;
                $job->drop_lat = $location->drop_lat;
                $job->drop_lon = $location->drop_long;
            }
        }

        // Replace null values with empty strings
        $jobs = $jobs->map(function ($job) {
            // Convert the job model to an array
            $jobArray = $job->toArray();

            // Iterate through the array and replace null values with empty strings
            foreach ($jobArray as $key => $value) {
                if ($value === null) {
                    $jobArray[$key] = "";
                }
            }

            return $jobArray; // Return the modified array
        });

        $response = [
            'success' => true,
            'data' => $jobs,
            'message' => 'get setting Data'
        ];

        return response()->json($response);
    }

    public function punchIn()
    {
        $user = Auth::guard('driver-api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized user.'
            ]);
        }

        $timezone = ProfileSetting::where('provider_id', $user->provider_id)->pluck('time_zone')->first() ?? 'UTC';
        $driver_id = $user->id;

        $localTime = Carbon::now($timezone);
        $utcTime = $localTime->copy()->setTimezone('UTC');
        // dd($utcTime,$localTime);
        $punch_in_report = DailyAttendance::create([
            'driver_id' => $driver_id,
            'punch_in' => $utcTime,
        ]);

        if ($punch_in_report) {
            return response()->json([
                'success' => true,
                'message' => 'Punch-In successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong.'
        ]);
    }

    public function punchOut()
    {
        $user = Auth::guard('driver-api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized user.'
            ]);
        }

        $timezone = ProfileSetting::where('provider_id', $user->provider_id)->pluck('time_zone')->first() ?? 'UTC';
        $driver_id = $user->id;

        // Convert current local time to UTC
        $localNow = Carbon::now($timezone);
        $utcNow = $localNow->copy()->setTimezone('UTC');
        // dd($localNow,$utcNow);

        // Use UTC version of "today" to match punch_in date
        $todayUtc = Carbon::today('UTC');

        $punch_out_report = DailyAttendance::where('driver_id', $driver_id)
            ->whereDate('punch_in', $todayUtc)
            ->whereNull('punch_out')
            ->first();

        if ($punch_out_report) {
            $punch_out_report->punch_out = $utcNow;
            $punch_out_report->save();

            return response()->json([
                'success' => true,
                'message' => 'Punch-Out successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong.'
        ]);
    }


    // Runnung Job

    // public function jobs(Request $request)
    // {
    //     $jobs = Job::with(['customer', 'service', 'serviceCategory', 'route', 'vendor', 'provider', 'specialAssistance', 'jobLocations'])->get();

    //     $data = $jobs->map(function ($job) {
    //         return [
    //             'job_id' => $job->id,
    //             'job_date' => $job->job_date,
    //             'customer_id' => $job->customer_id,
    //             'service_id' => $job->service_id,
    //             'service_category_id' => $job->service_category_id,
    //             'vendor_id' => $job->vendor_id,
    //             'route_id' => $job->route_id ?? "",
    //             'driver_name' => isset($job->driver) && is_object($job->driver)
    //                 ? "{$job->driver->first_name} {$job->driver->middle_name} {$job->driver->last_name}"
    //                 : "",
    //             'driver_phone_number' => $job->driver->phone_number ?? "",
    //             'customer_name' => isset($job->customer)
    //                 ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
    //                 : "",
    //             'customer_number' => $job->customer->phone_number ?? "",
    //             'service_name' => $job->service->service_name ?? '',
    //             'verification_type' => [
    //                 'document' => $job->service->document_verification ?? 0,
    //                 'signature' => $job->service->signature_verification ?? 0,
    //                 'none' => $job->service->none_verification ?? 0,
    //                 'otp' => $job->service->otp_verification ?? 0
    //             ],
    //             'description' => $job->description ?? '',
    //             'otp' => (string)($job->service->otp ?? ''),
    //             'service_category_name' => $job->serviceCategory->category_name ?? '',
    //             'route_name' => $job->route->name ?? '',
    //             'price' => $job->price,
    //             'locations' => $job->jobLocations->map(function ($location) {
    //                 return [
    //                     'pickup_address' => $location->pickup_address,
    //                     'pickup_latitude' => $location->pickup_lat,
    //                     'pickup_longitude' => $location->pickup_long,
    //                     'drop_address' => $location->drop_address,
    //                     'drop_latitude' => $location->drop_lat,
    //                     'drop_longitude' => $location->drop_long,
    //                 ];
    //             }),
    //             'vendor' => $job->vendor->name ?? '',
    //             'provider' => $job->provider->name ?? '',
    //             'special_assistance' => $job->specialAssistance->name ?? '',
    //             'status' => "10",
    //             'is_payment_received' => $job->is_payment_received ?? 0,
    //             'is_created_from' => isset($job->driver->is_created_from)
    //                 ? ($job->driver->is_created_from ? 'provider' : 'freelancer')
    //                 : '',
    //             'document_url' => $job->document_url ?? ""
    //         ];
    //     });

    //     $response = [
    //         'success' => true,
    //         'data' => $data,
    //         'message' => 'Jobs retrieved successfully'
    //     ];

    //     return response()->json($response);
    // }

    // public function jobs(Request $request)
    // {
    //     $user = Auth::guard('driver-api')->user();

    //     $perPage = $request->get('per_page', 10);

    //     $jobs = Job::with([
    //         'customer',
    //         'service',
    //         'serviceCategory',
    //         'vendor',
    //         'provider',
    //         'specialAssistance',
    //         'jobLocations',
    //         'driver',
    //     ])
    //         ->leftJoin('route', 'jobs.route_id', '=', 'route.id')
    //         ->where('route.driver_id', $user->id)
    //         ->whereNot('jobs.status', 10)
    //         ->select('jobs.*', 'route.name as route_name')
    //         ->paginate($perPage);

    //         foreach ($jobs as $job) {
    //             $route = Route::find($job->route_id);
    //             if ($route) {
    //                 $driver = Driver::find($route->driver_id);
    //             } else {
    //                 $driver = "";
    //             }
    //             // dd($route);
    //         }

    //         // dd($jobs->toArray());
    //         $verificationTypes = explode(',', $job->service->verification_type);
    //         $documentVerification = in_array('4', $verificationTypes) ? 1 : 0; // Document
    //         $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0; // Signature
    //         $noneVerification = in_array('3', $verificationTypes) ? 1 : 0; // None
    //         $otpVerification = in_array('1', $verificationTypes) ? 1 : 0; // None

    //     $data = $jobs->getCollection()->map(function ($job) {
    //         $preQuestions = DB::table('inspection_form')
    //             ->where('service_id', $job->service_id)
    //             ->where('questions_type', 'pre job')
    //             ->get()
    //             ->map(function ($question) {
    //                 return [
    //                     'question' => $question->questions ?? "",
    //                 ];
    //             });

    //         $postQuestions = DB::table('inspection_form')
    //             ->where('service_id', $job->service_id)
    //             ->where('questions_type', 'post job')
    //             ->get()
    //             ->map(function ($question) {
    //                 return [
    //                     'question' => $question->questions ?? "",
    //                 ];
    //             });

    //         if ($preQuestions->isEmpty()) {
    //             $preQuestions = collect([['question' => '']]);
    //         }

    //         if ($postQuestions->isEmpty()) {
    //             $postQuestions = collect([['question' => '']]);
    //         }
    //         return [
    //             'job_id' => $job->id,
    //             'job_date' => $job->job_date,
    //             'customer_id' => $job->customer_id,
    //             'service_id' => $job->service_id,
    //             'service_category_id' => $job->category_id,
    //             'vendor_id' => $job->vendor_id,
    //             'route_id' => $job->route_id ?? "",
    //             'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
    //             'driver_phone_number' => $driver->phone_number ?? "",
    //             'customer_name' => isset($job->customer)
    //                 ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
    //                 : "",
    //             'customer_number' => $job->customer->phone_number ?? "",
    //             'service_name' => $job->service->service_name ?? '',
    //             'verification_type' => [
    //             'document' => $documentVerification,
    //             'signature' => $signatureVerification,
    //             'none' => $noneVerification,
    //             'otp' => $otpVerification
    //         ],
    //             'description' => $job->description ?? '',
    //             'otp' => '1234',
    //             'service_category_name' => $job->serviceCategory->category_name ?? '',
    //             'route_name' => $job->route_name ?? '',
    //             'price' => $job->price,
    //             'locations' => $job->jobLocations->map(function ($location) {
    //                 return [
    //                     'pickup_address' => $location->pickup_address,
    //                     'pickup_latitude' => $location->pickup_lat,
    //                     'pickup_longitude' => $location->pickup_long,
    //                     'drop_address' => $location->drop_address,
    //                     'drop_latitude' => $location->drop_lat,
    //                     'drop_longitude' => $location->drop_long,
    //                 ];
    //             }),
    //             'vendor' => $job->vendor->name ?? '',
    //             'provider' => $job->provider->name ?? '',
    //             'special_assistance' => $job->specialAssistance->name ?? '',
    //             'status' => "10",
    //             'is_payment_received' => $job->is_payment_received ?? 0,
    //             'is_created_from' => isset($job->driver->is_created_from)
    //                 ? ($job->driver->is_created_from ? 'provider' : 'freelancer')
    //                 : '',
    //             'is_created_from' => $driver->is_created_from ?? $job->provider ? 'provider' : 'freelancer',
    //             'document_url' => $job->document_url ?? "",
    //             'pre_question' => $preQuestions,
    //             'post_question' => $postQuestions,
    //         ];
    //     });

    //     $response = [
    //         'success' => true,
    //         'data' => $data,
    //         'current_page' => $jobs->currentPage(),
    //         'last_page' => $jobs->lastPage(),
    //         'per_page' => $jobs->perPage(),
    //         'total' => $jobs->total(),
    //         'message' => 'Jobs retrieved successfully'
    //     ];

    //     return response()->json($response);
    // }

    public function jobs(Request $request)
    {
        $user = Auth::guard('driver-api')->user();
        $perPage = $request->get('per_page', 10);
        $jobs = Job::with([
            'customer',
            'service',
            'serviceCategory',
            'vendor',
            'provider',
            'specialAssistance',
            'jobLocations',
            'driver',
        ])
            ->leftJoin('route', 'jobs.route_id', '=', 'route.id')
            ->where('route.driver_id', $user->id)
            ->orWhere('route.assistant_id', $user->id)
            ->where('jobs.status', 10)
            ->select('jobs.*', 'route.name as route_name')
            // ->whereDate('jobs.job_date', '>=', now()->toDateString())
            // ->orderBy('jobs.job_date', 'desc')
            // ->orderBy('jobs.scheduled_time', 'desc')
            ->orderBy('jobs.id', 'desc')

            ->paginate($perPage);

        // dd($jobs);
        $data = $jobs->getCollection()->map(function ($job) {
            $route = Route::find($job->route_id);
            $driver = $route ? Driver::find($route->driver_id) : null;

            $verificationTypes = explode(',', $job->service->verification_type ?? '');
            $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
            $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
            $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
            $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

            // $timezone = $driver->time_zone ?? config('app.timezone'); // Fallback to app timezone

            // if ($job->job_date && $job->scheduled_time) {
            //     $utcDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
            //         ->setTimezone($timezone);
            //     $scheduledTime = $utcDateTime->format('H:i:s');
            //     $job_date = $utcDateTime->format('Y-m-d');
            // } elseif (isset($job->job_date)) {
            //     $utcDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
            //         ->setTimezone($timezone);
            //     $scheduledTime = '';
            //     $job_date = $utcDateTime->format('Y-m-d');
            // } else {
            //     $scheduledTime = '';
            //     $job_date = '';
            // }

            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
            $timezone = $timezoneSetting->time_zone ?? 'UTC';

            if (!empty($job->scheduled_time) && !empty($job->job_date)) {
                $combinedDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
                    ->setTimezone($timezone);

                $scheduledTime = $combinedDateTime->format('H:i:s');
                $job_date = $combinedDateTime->format('Y-m-d');
            } else if (!empty($job->job_date && empty($job->scheduled_time))) {
                $combinedDateTime = Carbon::parse($job->job_date);
                $job_date = $combinedDateTime->format('Y-m-d');
                $scheduledTime = '';
            } else {
                $scheduledTime = '';
                $job_date = '';
            }


            $preQuestions = DB::table('inspection_form')
                ->where('service_id', $job->service_id)
                ->where('questions_type', 'pre job')
                ->get()
                ->map(function ($question) {
                    $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

                    $inspectionAnswer = DB::table('inspection_answers')
                        ->where('inspection_form_id', $question->id)
                        ->first();

                    $driverId = $inspectionAnswer->driver_id ?? null;
                    $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

                    $isAnswer = $driverId !== null ? 1 : 0;

                    if ($questionType === '0') {
                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => new \stdClass(),
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
                        ];
                    } else {
                        $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

                        $optionsObject = new \stdClass();
                        $answersObject = new \stdClass();

                        foreach ($optionsArray as $index => $option) {
                            $optionsObject->$index = $option;
                            $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
                        }

                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => $optionsObject,
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
                        ];
                    }
                });

            $postQuestions = DB::table('inspection_form')
                ->where('service_id', $job->service_id)
                ->where('questions_type', 'post job')
                ->get()
                ->map(function ($question) {
                    $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

                    $inspectionAnswer = DB::table('inspection_answers')
                        ->where('inspection_form_id', $question->id)
                        ->first();

                    $driverId = $inspectionAnswer->driver_id ?? null;
                    $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

                    $isAnswer = $driverId !== null ? 1 : 0;

                    if ($questionType === '0') {
                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => new \stdClass(),
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
                        ];
                    } else {
                        $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

                        $optionsObject = new \stdClass();
                        $answersObject = new \stdClass();

                        foreach ($optionsArray as $index => $option) {
                            $optionsObject->$index = $option;
                            $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
                        }

                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => $optionsObject,
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
                        ];
                    }
                });

            $subscription = $job->is_it_subscription == 1
                ? DB::table('subscriptions')->where('job_id', $job->id)->first()
                : '';



            return [
                'job_id' => $job->id,
                'job_date' => $job_date,
                'customer_id' => $job->customer_id,
                'service_id' => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id' => $job->vendor_id,
                'route_id' => $job->route_id ?? "",
                'driver_name' => $driver ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
                'driver_phone_number' => $driver->phone_number ?? "",
                'customer_name' => isset($job->customer)
                    ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
                    : "",
                'customer_bith_date' => $job->customer->birth_date ?? "",
                'customer_weight' => $job->customer->weight ?? "",
                'customer_gender' => $job->customer->gender ?? "",
                'customer_number' => $job->customer->phone_number ?? "",
                'customer_special_assistants' => !empty($job->customer->special_assistant_ids)
                    ? SpecialAssistance::whereIn(
                        'id',
                        explode(',', $job->customer->special_assistant_ids)
                    )->pluck('name')->implode(', ')
                    : "",
                'notes' => $job->customer->notes ?? "",
                'job_notes' => $job->notes ?? "",
                'service_name' => $job->service->service_name ?? '',
                'verification_type' => [
                    'document' => $documentVerification,
                    'signature' => $signatureVerification,
                    'none' => $noneVerification,
                    'otp' => $otpVerification,
                ],
                'description' => $job->description ?? '',
                'otp' => $job->otp,
                'service_category_name' => $job->serviceCategory->category_name ?? '',
                'route_name' => $job->route_name ?? '',
                'price' => $job->price,
                'locations' => $job->jobLocations->map(function ($location) {
                    return [
                        'pickup_address' => $location->pickup_address,
                        'pickup_latitude' => $location->pickup_lat,
                        'pickup_longitude' => $location->pickup_long,
                        'drop_address' => $location->drop_address,
                        'drop_latitude' => $location->drop_lat,
                        'drop_longitude' => $location->drop_long,
                    ];
                }),
                'vendor' => $job->vendor->name ?? '',
                'provider' => $job->provider->name ?? '',
                'special_assistance' => $job->specialAssistance->name ?? '',
                'status' => strval($job->status ?? ''),
                'is_payment_received' => $job->is_payment_received ?? 0,
                'is_created_from' => $driver->is_created_from ?? ($job->provider ? 'provider' : 'freelancer'),
                'document_url' => $job->document_url ?? "",
                'pre_question' => $preQuestions,
                'post_question' => $postQuestions,
                'scheduled_time' => $scheduledTime ?? '',
                'is_subscription' => $job->is_it_subscription ?? 0,
                'subscription' => $subscription ? [
                    'job_id' => $subscription->job_id,
                    'start_date' => $subscription->start_date_time,
                    'end_date' => $subscription->end_date_time,
                    'sunday' => $subscription->sunday,
                    'monday' => $subscription->monday,
                    'tuesday' => $subscription->tuesday,
                    'wednesday' => $subscription->wednesday,
                    'thursday' => $subscription->thursday,
                    'friday' => $subscription->friday,
                    'saturday' => $subscription->saturday,
                    'status' => $subscription->status,
                ] : (object) [],
                // 'type'=>
            ];
        });
        // dd($data);

        $response = [
            'success' => true,
            'data' => $data,
            'current_page' => $jobs->currentPage(),
            'last_page' => $jobs->lastPage(),
            'per_page' => $jobs->perPage(),
            'total' => $jobs->total(),
            'message' => 'Jobs retrieved successfully'
        ];

        return response()->json($response);
    }
    public function notificationJobs(Request $request)
    {
        $user = Auth::guard('driver-api')->user();
        $perPage = $request->get('per_page', 10);
        $jobs = Job::with([
            'customer',
            'service',
            'serviceCategory',
            'vendor',
            'provider',
            'specialAssistance',
            'jobLocations',
            'driver',
        ])
            // 🔹 only jobs that were pushed to THIS driver
            ->join('job_customer_driver_notifications as n', function ($join) use ($user) {
                $join->on('jobs.id', '=', 'n.job_id')
                    ->where('n.driver_id', '=', $user->id);
            })
            // 🔹 route is optional → LEFT join
            ->leftJoin('route as r', 'jobs.route_id', '=', 'r.id')
            ->where('jobs.status', 10)
            ->select('jobs.*', 'r.name as route_name')
            ->orderByDesc('jobs.id')
            ->paginate($perPage);

        // dd($jobs);
        $data = $jobs->getCollection()->map(function ($job) {
            $route = Route::find($job->route_id);
            $driver = $route ? Driver::find($route->driver_id) : null;

            $verificationTypes = explode(',', $job->service->verification_type ?? '');
            $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
            $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
            $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
            $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

            // $timezone = $driver->time_zone ?? config('app.timezone'); // Fallback to app timezone

            // if ($job->job_date && $job->scheduled_time) {
            //     $utcDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
            //         ->setTimezone($timezone);
            //     $scheduledTime = $utcDateTime->format('H:i:s');
            //     $job_date = $utcDateTime->format('Y-m-d');
            // } elseif (isset($job->job_date)) {
            //     $utcDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
            //         ->setTimezone($timezone);
            //     $scheduledTime = '';
            //     $job_date = $utcDateTime->format('Y-m-d');
            // } else {
            //     $scheduledTime = '';
            //     $job_date = '';
            // }

            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
            $timezone = $timezoneSetting->time_zone ?? 'UTC';

            if (!empty($job->scheduled_time) && !empty($job->job_date)) {
                $combinedDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
                    ->setTimezone($timezone);

                $scheduledTime = $combinedDateTime->format('H:i:s');
                $job_date = $combinedDateTime->format('Y-m-d');
            } else if (!empty($job->job_date && empty($job->scheduled_time))) {
                $combinedDateTime = Carbon::parse($job->job_date);
                $job_date = $combinedDateTime->format('Y-m-d');
                $scheduledTime = '';
            } else {
                $scheduledTime = '';
                $job_date = '';
            }


            $preQuestions = DB::table('inspection_form')
                ->where('service_id', $job->service_id)
                ->where('questions_type', 'pre job')
                ->get()
                ->map(function ($question) {
                    $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

                    $inspectionAnswer = DB::table('inspection_answers')
                        ->where('inspection_form_id', $question->id)
                        ->first();

                    $driverId = $inspectionAnswer->driver_id ?? null;
                    $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

                    $isAnswer = $driverId !== null ? 1 : 0;

                    if ($questionType === '0') {
                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => new \stdClass(),
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
                        ];
                    } else {
                        $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

                        $optionsObject = new \stdClass();
                        $answersObject = new \stdClass();

                        foreach ($optionsArray as $index => $option) {
                            $optionsObject->$index = $option;
                            $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
                        }

                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => $optionsObject,
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
                        ];
                    }
                });

            $postQuestions = DB::table('inspection_form')
                ->where('service_id', $job->service_id)
                ->where('questions_type', 'post job')
                ->get()
                ->map(function ($question) {
                    $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

                    $inspectionAnswer = DB::table('inspection_answers')
                        ->where('inspection_form_id', $question->id)
                        ->first();

                    $driverId = $inspectionAnswer->driver_id ?? null;
                    $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

                    $isAnswer = $driverId !== null ? 1 : 0;

                    if ($questionType === '0') {
                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => new \stdClass(),
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
                        ];
                    } else {
                        $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

                        $optionsObject = new \stdClass();
                        $answersObject = new \stdClass();

                        foreach ($optionsArray as $index => $option) {
                            $optionsObject->$index = $option;
                            $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
                        }

                        return [
                            'id' => $question->id,
                            'question' => $question->questions ?? "",
                            'type' => $questionType,
                            'option' => $optionsObject,
                            'is_answer' => $isAnswer,
                            'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
                        ];
                    }
                });

            $subscription = $job->is_it_subscription == 1
                ? DB::table('subscriptions')->where('job_id', $job->id)->first()
                : '';



            return [
                'job_id' => $job->id,
                'job_date' => $job_date,
                'customer_id' => $job->customer_id,
                'service_id' => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id' => $job->vendor_id,
                'route_id' => $job->route_id,
                'driver_name' => $driver ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
                'driver_phone_number' => $driver->phone_number ?? "",
                'customer_name' => isset($job->customer)
                    ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
                    : "",
                'customer_bith_date' => $job->customer->birth_date ?? "",
                'customer_weight' => $job->customer->weight ?? "",
                'customer_gender' => $job->customer->gender ?? "",
                'customer_number' => $job->customer->phone_number ?? "",
                'customer_special_assistants' => !empty($job->customer->special_assistant_ids)
                    ? SpecialAssistance::whereIn(
                        'id',
                        explode(',', $job->customer->special_assistant_ids)
                    )->pluck('name')->implode(', ')
                    : "",
                'notes' => $job->customer->notes ?? "",
                'service_name' => $job->service->service_name ?? '',
                'verification_type' => [
                    'document' => $documentVerification,
                    'signature' => $signatureVerification,
                    'none' => $noneVerification,
                    'otp' => $otpVerification,
                ],
                'description' => $job->description ?? '',
                'otp' => $job->otp,
                'service_category_name' => $job->serviceCategory->category_name ?? '',
                'route_name' => $job->route_name ?? '',
                'price' => $job->price,
                'locations' => $job->jobLocations->map(function ($location) {
                    return [
                        'pickup_address' => $location->pickup_address,
                        'pickup_latitude' => $location->pickup_lat,
                        'pickup_longitude' => $location->pickup_long,
                        'drop_address' => $location->drop_address,
                        'drop_latitude' => $location->drop_lat,
                        'drop_longitude' => $location->drop_long,
                    ];
                }),
                'vendor' => $job->vendor->name ?? '',
                'provider' => $job->provider->name ?? '',
                'special_assistance' => $job->specialAssistance->name ?? '',
                'status' => strval($job->status ?? ''),
                'is_payment_received' => $job->is_payment_received ?? 0,
                'is_created_from' => $driver->is_created_from ?? ($job->provider ? 'provider' : 'freelancer'),
                'document_url' => $job->document_url ?? "",
                'pre_question' => $preQuestions,
                'post_question' => $postQuestions,
                'scheduled_time' => $scheduledTime ?? '',
                'is_subscription' => $job->is_it_subscription ?? 0,
                'subscription' => $subscription ? [
                    'job_id' => $subscription->job_id,
                    'start_date' => $subscription->start_date_time,
                    'end_date' => $subscription->end_date_time,
                    'sunday' => $subscription->sunday,
                    'monday' => $subscription->monday,
                    'tuesday' => $subscription->tuesday,
                    'wednesday' => $subscription->wednesday,
                    'thursday' => $subscription->thursday,
                    'friday' => $subscription->friday,
                    'saturday' => $subscription->saturday,
                    'status' => $subscription->status,
                ] : (object) [],
                // 'type'=>
            ];
        });
        // dd($data);

        $response = [
            'success' => true,
            'data' => $data,
            'current_page' => $jobs->currentPage(),
            'last_page' => $jobs->lastPage(),
            'per_page' => $jobs->perPage(),
            'total' => $jobs->total(),
            'message' => 'Jobs retrieved successfully'
        ];

        return response()->json($response);
    }
    public function assignOrReassignVehicle(Request $request)
    {
        $request->validate([
            'action' => 'required|string|in:assign,reassign',
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'driver_id' => 'required|integer|exists:drivers,id',
        ]);

        $action = $request->action;
        $vehicleId = $request->vehicle_id;
        $driverId = $request->driver_id;

        switch ($action) {
            case 'assign':
                $existingAssignment = Driver::where('vehicle_id', $vehicleId)->first();
                if ($existingAssignment) {
                    return response()->json(['error' => 'Vehicle is already assigned.'], 400);
                }
                driver_vehicle::create([
                    'vehicle_id' => $vehicleId,
                    'driver_id' => $driverId,
                    'assigned_at' => now(),
                ]);
                return response()->json(['message' => 'Vehicle assigned to driver successfully.']);

            case 'reassign':
                $existingAssignment = driver_vehicle::where('vehicle_id', $vehicleId)->first();
                if (!$existingAssignment) {
                    return response()->json(['error' => 'Vehicle is not currently assigned.'], 400);
                }
                $existingAssignment->update(['driver_id' => $driverId]);
                return response()->json(['message' => 'Vehicle reassigned to driver successfully.']);
        }
    }

    public function validateRoute(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
            'driver_id' => 'required|integer|exists:drivers,id',
        ]);

        $vehicleId = $request->vehicle_id;
        $driverId = $request->driver_id;

        $routeExists = driver_vehicle::where('vehicle_id', $vehicleId)
            ->where('driver_id', $driverId)
            ->exists();

        if ($routeExists) {
            return response()->json(['message' => 'Driver and vehicle are aligned on the same route.']);
        }

        return response()->json(['error' => 'Driver and vehicle are not on the same route.'], 400);
    }
    public function getDriverPunchInOut(Request $request)
    {
        $user = Auth::guard('driver-api')->user();
        $timezone = ProfileSetting::where('provider_id', $user->provider_id)->pluck('time_zone')->first() ?? 'UTC';
        $perPage = $request->get('per_page', 10);

        if ($user) {
            $driverId = $user->id;
            $punchReports = DB::table('punch_report')
                ->where('driver_id', $driverId)
                ->select('id', 'driver_id', 'punch_in', 'punch_out')
                ->paginate($perPage);

            $data = collect($punchReports->items())->map(function ($item) use ($timezone) {
                // Convert UTC to provider's timezone
                $punchIn = $item->punch_in ? Carbon::parse($item->punch_in, 'UTC')->setTimezone($timezone) : null;
                $punchOut = $item->punch_out ? Carbon::parse($item->punch_out, 'UTC')->setTimezone($timezone) : null;

                // Format output
                $item->punch_in = $punchIn ? $punchIn->format('Y-m-d H:i:s') : '';
                $item->punch_out = $punchOut ? $punchOut->format('Y-m-d H:i:s') : '';

                if ($punchIn && $punchOut) {
                    if ($punchOut->lessThan($punchIn)) {
                        $punchOut->addDay();
                    }

                    $totalMinutes = $punchIn->diffInMinutes($punchOut);
                    $hours = intdiv($totalMinutes, 60);
                    $minutes = $totalMinutes % 60;

                    $formattedTime = "{$hours}h {$minutes}m";
                } else {
                    $formattedTime = '0h 0m';
                }

                $item->total_hours = $formattedTime;

                // dd($item->punch_in , $item->punch_out, $item->total_hours);

                return (array) $item;
            })->toArray();

            return response()->json([
                'success' => true,
                'data' => $data,
                'current_page' => $punchReports->currentPage(),
                'last_page' => $punchReports->lastPage(),
                'per_page' => $punchReports->perPage(),
                'total' => $punchReports->total(),
                'message' => 'Punch In and Out Time fetched successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized user.'
        ]);
    }

    public function jobApplicantEditLink(Request $request)
    {
        $job_applicant = Driver::where('phone_number', $request->mobile)->where('employee_type', 2)->first();

        if (!empty($job_applicant)) {
            $editLink = route('editlink', ['jobapplicant' => $job_applicant->id]);
            $data = [
                'edit_link' => $editLink,
            ];
            return response()->json($data);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Job Applicant Not Found.'
            ]);
        }
    }

    // public function updateQrRoute(Request $request)
    // {
    //     $customMessages = [
    //         'vehicle_id.required' => 'Vehicle ID is required',
    //         'vehicle_id.integer' => 'Vehicle ID must be an integer',
    //         'vehicle_id.exists' => 'Vehicle ID must exist in the vehicle table',
    //     ];

    //     $validator = Validator::make($request->all(), [
    //         'vehicle_id' => 'required|integer|exists:vehicle,id',
    //     ], $customMessages);

    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->toArray();
    //         $firstError = reset($errors);
    //         return response()->json([
    //             'success' => false,
    //             'message' => $firstError[0],
    //         ], 422);
    //     }

    //     $driver = Auth::guard('driver-api')->user();
    //     if (!$driver) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized',
    //         ], 401);
    //     }

    //     $driver_id = $driver->id;

    //     $route = Route::where('vehicle_id',  $request->vehicle_id)->get();

    //     if (!$route) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Route not found for the given driver.',
    //         ], 404);
    //     }

    //     Route::where('vehicle_id', $request->vehicle_id)->update(['driver_id' => $driver_id]);

    //     // $route->vehicle_id = $request->vehicle_id;
    //     // $route->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Route updated successfully',
    //         'data' => [
    //             'id' => $route->id,
    //             'driver_id' => $driver_id,
    //             'vehicle_id' => (int) $route->vehicle_id,
    //             'name' => $route->name,
    //             'description' => $route->description,
    //         ],
    //     ]);
    // }

    //     public function update_qr_route(Request $request)
    // {
    //     $customMessages = [
    //         'vehicle_id.required' => 'Vehicle ID is required',
    //         'vehicle_id.integer' => 'Vehicle ID must be an integer',
    //         'vehicle_id.exists' => 'Vehicle ID must exist in the vehicle table',
    //     ];

    //     $validator = Validator::make($request->all(), [
    //         'vehicle_id' => 'required|integer|exists:vehicle,id',
    //     ], $customMessages);

    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->toArray();
    //         $firstError = reset($errors);
    //         return response()->json([
    //             'success' => false,
    //             'message' => $firstError[0],
    //         ], 422);
    //     }

    //     $driver = Auth::guard('driver-api')->user();
    //     if (!$driver) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized',
    //         ], 401);
    //     }

    //     $driver_id = $driver->id;

    //     // Retrieve all routes for the given vehicle_id
    //     $routes = Route::where('vehicle_id', $request->vehicle_id)->get();

    //     if ($routes->isEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No routes found for the given vehicle.',
    //         ], 404);
    //     }

    //     // Update driver_id for all retrieved routes
    //     foreach ($routes as $route) {
    //         $route->update(['driver_id' => $driver_id]);
    //     }

    //     // Prepare response data
    //     $routesData = $routes->map(function ($route) {
    //         return [
    //             'id' => $route->id,
    //             'driver_id' => $route->driver_id,
    //             'vehicle_id' => (int) $route->vehicle_id,
    //             'name' => $route->name,
    //             'description' => $route->description,
    //         ];
    //     });

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Routes updated successfully',
    //         'data' => $routesData,
    //     ]);
    // }

    public function updateQrRoute(Request $request)
    {
        $driver = Auth::guard('driver-api')->user();
        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $customMessages = [
            'vehicle_id.required' => 'Vehicle ID is required',
            'vehicle_id.integer' => 'Vehicle ID must be an integer',
            'vehicle_id.exists' => 'Vehicle ID Not Found',
            'route_id.required' => 'Route ID is required',
            'route_id.integer' => 'Route ID must be an integer',
            'route_id.exists' => 'Route ID Not Found',
        ];

        $validator = Validator::make($request->all(), [
            'vehicle_id' => 'required|integer|exists:vehicle,id',
            'route_id' => 'required|integer|exists:route,id',
        ], $customMessages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $route = Route::find($request->route_id);

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found',
            ], 404);
        }

        $route->vehicle_id = $request->vehicle_id;
        $route->save();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle ID updated successfully',
            'data' => $route,
        ]);
    }





    //     $validatedData = $request->validate([
    //         'route_id' => 'required',
    //         'vehicle_id' => 'required',
    //     ]);

    //     $route = Route::find($validatedData['route_id']);

    //     if (!$route) {
    //         return response()->json(['message' => 'Route not found'], 404);
    //     }

    //     $route->vehicle_id = $validatedData['vehicle_id'];

    //     $route->save();

    //     return response()->json([
    //         'message' => 'Route updated successfully!',
    //         'route' => $route
    //     ], 200);



    public function employeeUpdate(Request $request, $id)
    {
        $employee = DB::table('drivers')->where('id', $id)->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found'
            ], 404);
        }

        $dataToUpdate = $request->only([
            'employee_type',
            'first_name',
            'last_name',
            'middle_name',
            'password',
            'business_name',
            'business_address',
            'main_line_phone',
            'business_tdlr',
            'business_ein',
            'agent_contact_info',
            'hear_about_tug',
            'request_territory',
            'dispatch_system',
            'year_business',
            'electronic_signature',
            'social_id',
            'social_type',
            'email',
            'country_code',
            'phone_number',
            'birth_date',
            'gender',
            'driver_certificate',
            'phone_verified',
            'email_verified',
            'service_ids',
            'availble_slots',
            'address',
            'city',
            'state_id',
            'country_id',
            'postal_code',
            'device_type',
            'device_token',
            'login_token',
            'reset_pass_token',
            'language',
            'service_description',
            'currency',
            'wallet_balance',
            'last_seen',
            'login_status',
            'payment_email',
            'account_holder_name',
            'bank_name',
            'bank_location',
            'bank_code',
            'bank_account_number',
            'profile_description',
            'status',
            'check_all',
            'bank_state_id',
            'referral_code',
            'invite_code',
            'salt',
            'otp',
            'ssn',
            'age',
            'driver_pin',
            'license_number',
            'expiry_date',
            'payroll_number',
            'contract_start_date',
            'contract_end_date',
            'working_hours',
            'salary',
            'service_id',
            'service_ids',
            'is_service_kids',
            'salary_type',
            'special_assistant_id',
            'provider_id',
            'created_by',
            'role_id',
            'fcm_token',
            'token',
            'is_driver_online',
            'latitude',
            'longitude',
            'is_on_special_assistance',
            'is_created_from',
            'special_assistant_ids',
            'geo_location_id'
        ]);

        if ($request->has('password')) {
            $dataToUpdate['password'] = bcrypt($request->password);
        }

        DB::table('drivers')->where('id', $id)->update($dataToUpdate);

        $updatedEmployee = DB::table('drivers')->where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully',
            'data' => $updatedEmployee
        ], 200);
    }
    public function verifyVehicle(Request $request)
    {
        if ($request->secret_code && $request->licence_plate_number) {
            $vehicle = Vehicle::where('license_plate_number', $request->licence_plate_number)->first();
            if ($vehicle) {
                if (password_verify($request->secret_code, $vehicle->password)) {
                    $data = [
                        'id' => $vehicle->id,
                        'name' => $vehicle->name,
                        'provider_id' => $vehicle->provider_id
                    ];
                    $response = [
                        'success' => true,
                        'data' => $data,
                    ];

                    return response()->json($response);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid secret code'
                    ]);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Vehicle not found'
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Secret code or licence plate number is missing'
            ]);
        }
    }

    public function jobApplicantData(Request $request)
    {
        try {
            $driver = Driver::where('phone_number', $request->input('phone_number'))->first();
            $specialAssistance = SpecialAssistance::select('id', 'name')->get();
            // dd($specialAssistance);

            if ($driver) {
                if ($driver->employee_type != 2) {
                    return response()->json([
                        'error' => true,
                        'message' => 'It is not a job applicant.',
                        'special_assistance' => $specialAssistance,
                    ], 200);
                }

                // $provider = Provider::where('id', $driver->provider_id)->first();

                // $specialAssistance = [];
                // if ($provider) {
                //     $specialAssistance = SpecialAssistance::select('id', 'name')->get();
                // }
                if ($driver->provider_id) {
                    $provider = Provider::find($driver->provider_id);
                    if ($provider && $provider->provider_selected_special_assistants) {
                        $ids = array_filter(explode(',', $provider->provider_selected_special_assistants));
                        $specialAssistance = SpecialAssistance::select('id', 'name')
                            ->whereIn('id', $ids)
                            ->get();
                    } else {
                        $specialAssistance = [];
                    }
                }

                return response()->json([
                    'error' => false,
                    'driver' => [
                        'id' => $driver->id,
                        'name' => $driver->first_name,
                        'token' => $driver->token,
                    ],
                    'special_assistance' => $specialAssistance,
                ], 200);
            }
            return response()->json([
                'error' => true,
                'message' => 'Mobile number not found in drivers.',
                'special_assistance' => $specialAssistance,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Something went wrong. Please try again.',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    //     public function inspectionFormAnswer(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'inspection_form_id' => 'required|string',
    //         'job_id' => 'required|integer',
    //         'answers' => 'required|array',
    //         'answers.*' => 'string',
    //     ]);

    //     // dd(Job::find())

    //     if (!Job::find($request->job_id)) {
    //         return response()->json([
    //             'error' => true,
    //             'message' => 'The job ID does not exist.',
    //         ], 400);
    //     }



    //     if ($validator->fails()) {
    //         return response()->json([
    //             'error' => true,
    //             'message' => 'Validation errors',
    //             'errors' => $validator->errors(),
    //         ], 422);
    //     }

    //     $driver = Auth::guard('driver-api')->user();

    //     $inspectionFormIds = array_map('intval', explode(',', $request->inspection_form_id));
    //     $createdAnswers = [];

    //     foreach ($inspectionFormIds as $formId) {
    //         if (isset($request->answers[$formId])) {
    //             $answers = $request->answers[$formId];

    //             $answer = InspectionAnswer::create([
    //                 'driver_id' => $driver->id,
    //                 'inspection_form_id' => $formId,
    //                 'job_id' => $request->job_id,
    //                 'answers' => $answers,
    //             ]);

    //             $createdAnswers[] = $answer;
    //         }
    //     }

    //     return response()->json([
    //         'error' => false,
    //         'message' => 'Inspection Answers Created Successfully',
    //         'data' => $createdAnswers,
    //     ], 201);
    // }

    public function inspectionFormAnswer(Request $request)
    {
        $filePath = storage_path('app/reference.txt');
        File::append($filePath, json_encode($request->all()) . "\n");

        $validator = Validator::make($request->all(), [
            // 'inspection_form_id' => 'required|string',
            'job_id' => 'required|integer',
            'answers' => 'required|array',
            'answers.*' => 'string',
        ]);

        if (!Job::find($request->job_id)) {
            return response()->json([
                'error' => true,
                'message' => 'The job ID does not exist.',
            ], 400);
        }

        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Validation errors',
                'errors' => $validator->errors(),
            ], 422);
        }

        $driver = Auth::guard('driver-api')->user();

        // $inspectionFormIds = array_map('intval', explode(',', $request->inspection_form_id));
        $inspectionFormIds = $request->inspection_form_id;
        $createdAnswers = [];
        $criticalTriggered = "0";
        foreach ($inspectionFormIds as $formId) {
            if (isset($request->answers[$formId])) {
                $answers = $request->answers[$formId];
                $inspectionAnswer = InspectionAnswer::where('driver_id', $driver->id)
                    ->where('inspection_form_id', $formId)
                    ->first();
                $critical_inspectionForm = InspectionForm::where('id', $formId)->first();
                if ($critical_inspectionForm && $critical_inspectionForm->is_critical == 1) {
                    $driver_answers = explode(',', $answers);
                    $critical_answers = explode(',', $critical_inspectionForm->critical_checkbox_options);
                    $is_critical_triggered = false;
                    foreach ($driver_answers as $key => $value) {
                        if ($critical_answers[$key] == "1" && $value == "1") {
                            $is_critical_triggered = true;
                            $criticalTriggered = "1";
                            break;
                        }
                    }

                    $job = Job::where('id', $request->job_id)->first();
                    $routeId = $job->route_id;
                    $route = Route::where('id', $routeId)->first();
                    $driverId = $route->driver_id;

                    if ($is_critical_triggered) {
                        Route::where('id', $routeId)->update(['status' => 0]);
                        // Driver::where('id', $driverId)->update(['status' => 0]);
                        if ($job->status != 12) {
                            Job::where('id', $job->id)->update([
                                'previous_status' => $job->status,
                                'status' => 12
                            ]);
                        }
                    } else {
                        if ($job->status == 12) {
                            Job::where('id', $job->id)->update([
                                'status' => $job->previous_status,
                                'previous_status' => NULL
                            ]);
                            if ($route->status == 0) {
                                Route::where('id', $routeId)->update(['status' => 1]);
                            }
                            if ($driverId && Driver::where('id', $driverId)->value('status') == 0) {
                                // Driver::where('id', $driverId)->update(['status' => 1]);
                            }
                        }
                    }
                } else {
                    // echo "Inspection Form not found or critical!";
                }

                if ($inspectionAnswer) {
                    $inspectionAnswer->update([
                        'answers' => $answers,
                        'job_id' => $request->job_id,
                    ]);
                    // $createdAnswers[] = $inspectionAnswer;
                } else {
                    $inspectionAnswer = InspectionAnswer::create([
                        'driver_id' => $driver->id,
                        'inspection_form_id' => $formId,
                        'job_id' => $request->job_id,
                        'answers' => $answers,
                    ]);
                    // $createdAnswers[] = $answer;
                }
                $createdAnswers[] = array_merge($inspectionAnswer->toArray(), [
                    'critical_triggered' => $criticalTriggered
                ]);
            }
        }

        return response()->json([
            'error' => false,
            'message' => 'Inspection Answers Created/Updated Successfully',
            'data' => $createdAnswers,
        ], 200);
    }
    // Customers
    public function customerRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:15|unique:customers,phone_number',
            'user_email' => 'required|string|email|max:255|unique:customers,user_email',
            'user_name' => 'required|string|max:255|unique:customers,user_name',
            'address' => 'required|string|max:255',
            'user_profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gender' => 'required|string',
            'login_type' => 'required|string',
            'uid' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'weight' => ['nullable', 'numeric', 'min:0', 'regex:/^\d+(\.\d{1,2})?$/'],
        ]);

        // ✅ Handle validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();

            // Check if the email or username is already registered
            $emailError = $errors->first('user_email');
            $usernameError = $errors->first('user_name');
            $phone_numberError = $errors->first('contact_number');
            $weightError = $errors->first('weight');

            $errorMessage = '';

            if ($emailError) {
                $errorMessage = 'Email is already registered';
            } elseif ($usernameError) {
                $errorMessage = 'Username is already taken';
            } elseif ($phone_numberError) {
                $errorMessage = 'Contact Number is already taken';
            } elseif ($weightError) {
                $errorMessage = 'Weight must be a valid number (up to 2 decimal places) and cannot be negative';
            } else {
                $errorMessage = 'Validation failed';
            }

            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $errorMessage
            ], 200);
        }

        // ✅ Create new customer
        $customer = new Customer();
        $customer->first_name = $request->first_name;
        $customer->last_name = $request->last_name;
        $customer->phone_number = $request->contact_number;
        $customer->user_email = $request->user_email;
        $customer->user_name = $request->user_name;
        $customer->address = $request->address;
        $customer->gender = $request->gender;
        $customer->login_type = $request->login_type;
        $customer->social_id = $request->uid;
        $customer->fcm_token = $request->fcm_token;
        $customer->birth_date = $request->birth_date ?  $request->birth_date : null;
        $customer->weight = $request->weight ? $request->weight : null;
        // $customer->password = Hash::make($request->password);

        // ✅ Upload Profile Photo
        if ($request->hasFile('user_profile_photo')) {
            $customer->addMediaFromRequest('user_profile_photo')->toMediaCollection('image');
        }

        $customer->save();

        // ✅ Generate and save the token in the customer table
        $token = $customer->createToken('authToken')->plainTextToken;
        $customer->token = $token;
        $customer->save();

        $customerData = $customer->toArray();
        $customerData = array_map(function ($value) {
            return $value === null ? '' : $value;
        }, $customerData);

        // ✅ Success response
        return response()->json([
            'success' => "true",
            'error' => "false",
            'message' => 'Customer registered successfully',
            'token' => $token,
            'customer' => $this->convertToString($customerData)
        ], 200);
    }

    public function customerLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'error' => "true",
                'message' => 'Invalid phone number format',
                'errors' => $validator->errors()
            ], 200);
        }

        $phoneNumber = $request->phone_number;

        $customer = Customer::where('phone_number', $phoneNumber)->first();

        if (!$customer) {
            return response()->json([
                'success' => "false",
                'error' => "true",
                'message' => 'User not found'
            ], 200);
        }

        $token = $customer->createToken('authToken')->plainTextToken;

        $customer->token = $token;
        $customer->fcm_token = $request->fcm_token;

        $customer->save();

        $customerData = $customer->toArray();

        array_walk_recursive($customerData, function (&$value) {
            $value = $value === null ? '' : (string) $value;
        });

        return response()->json([
            'success' => "true",
            'error' => "false",
            'message' => 'Login successful',
            'token' => $token,
            'customer' => $customerData
        ], 200);
    }




    public function customerLogout(Request $request)
    {
        // Extract the bearer token from the Authorization header
        $bearerToken = $request->bearerToken();
        // dd($bearerToken);

        if (!$bearerToken) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Bearer Token Required'
            ], 200);
        }

        // Get the authenticated customer using the 'customer-api' guard
        $customer = Auth::guard('customer-api')->user();
        // dd($customer);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated'
            ], 200);
        }

        // Revoke the current token
        $customer->tokens()
            ->where('token', hash('sha256', $bearerToken))
            ->delete();

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Logged out successfully'
        ], 200);
    }

    public function customerDeleteAccount(Request $request)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Token is required'
            ], 200);
        }

        $customer = Auth::guard('customer-api')->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated'
            ], 200);
        }

        // Revoke tokens
        $customer->tokens()->delete();

        // 💣 Delete related child records
        DB::table('customer_locations')->where('customer_id', $customer->id)->delete();

        // Delete the customer
        $customer->delete();

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Account deleted successfully'
        ], 200);
    }


    public function getCustomerProfile(Request $request)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Bearer Token Required'
            ], 200);
        }

        $customer = Auth::guard('customer-api')->user();

        if (!$customer) {
            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Customer not authenticated'
            ], 200);
        }

        // Convert all data to string and null values to empty string
        $customerData = $customer->toArray();
        if (!empty($customerData['dob'])) {
            $customerData['birth_date'] = $customerData['dob'];
        }

        array_walk_recursive($customerData, function (&$value) {
            $value = $value === null ? '' : (string) $value;
        });

        $contact_details = SettingsConfiguration::whereIn('type', ['contact_number', 'email'])
            ->pluck('value', 'type')
            ->toArray();        // dd($contact_details);
        $about_us = Page::where('page_name', 'About us')
            ->value('description');

        $workingJobs = DB::table('jobs')
            ->where('customer_id', $customer->id)
            ->whereIn('status', [6, 5, 2, 3, 10]) // adjust if your status column is named differently
            ->get();


        $workingJobsFormatted = [];

        foreach ($workingJobs as $job) {
            $job = (array) $job;

            $job_location = DB::table('job_location')->where('job_id', $job['id'])->get();
            $job_location = $job_location->isEmpty() ? (object) [] : $job_location;

            $route = DB::table('route')->where('id', $job['route_id'] ?? '')->first();
            $route = $route ? (array) $route : [];

            $driver = DB::table('drivers')->where('id', $route['driver_id'] ?? '')->first();
            if ($driver) {
                $driver = (array) $driver;
                array_walk_recursive($driver, function (&$value) {
                    $value = $value === null ? '' : (string) $value;
                });

                $driverModel = \App\Models\Driver::find($driver['id']);
                $driver['image_url'] = $driverModel ? $driverModel->getFirstMediaUrl('image') : '';
            } else {
                $driver = [];
            }

            $vehicle = DB::table('vehicle')->where('id', $route['vehicle_id'] ?? '')->first();
            $vehicle = $vehicle ? (array) $vehicle : [];

            $driverLocation = DB::table('driver_location')->where('driver_id', $driver['id'] ?? '')->first();
            $driverLocation = $driverLocation ? (array) $driverLocation : [];

            $dataSets = [&$job, &$route, &$driver, &$driverLocation, &$vehicle];

            foreach ($dataSets as &$data) {
                array_walk_recursive($data, function (&$value) {
                    $value = is_null($value) ? '' : (string) $value;
                });

                if (empty($data)) {
                    $data = (object) [];
                }
            }

            $job['total_amount'] = $job['price'];

            $workingJobsFormatted[] = [
                'job' => $job,
                'route' => $route,
                'driver' => $driver,
                'current_location' => $driverLocation,
                'vehicle' => $vehicle,
                'job_location' => $job_location
            ];
        }


        return response()->json([
            'success' => 'true',
            'error' => 'false',
            'message' => 'Customer profile retrieved successfully',
            'customer' => $customerData,
            'working_jobs' => $workingJobsFormatted,
            'contact_number' => $contact_details['contact_number'] ?? '',
            'contact_us_email' => $contact_details['email'] ?? '',
            'about_us' => strip_tags($about_us ?? ''),
        ], 200);
    }


    public function updateCustomerProfile(Request $request)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Token not provided'
            ], 200);
        }

        $customer = Auth::guard('customer-api')->user();

        if (!$customer) {
            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Customer not authenticated'
            ], 200);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:15|unique:customers,phone_number,' . $customer->id,
            'user_email' => 'nullable|string|email|max:255|unique:customers,user_email,' . $customer->id,
            'user_name' => 'nullable|string|max:255|unique:customers,user_name,' . $customer->id,
            'address' => 'nullable|string|max:255',
            'user_profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gender' => 'nullable|string',
            'uid' => 'nullable|string|max:255',
            'login_type' => 'nullable|string',
            'specialAssistanceIds' => 'nullable|string',
            'notes' => 'nullable|string',
            'specialaistantName ' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'weight' => ['nullable', 'numeric', 'min:0', 'regex:/^\d+(\.\d{1,2})?$/'],
        ]);

        if ($validator->fails()) {
            // Convert validation errors to string values
            $errors = [];
            foreach ($validator->errors()->toArray() as $key => $error) {
                $errors[$key] = implode(', ', $error);
            }

            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Validation failed',
                'errors' => $errors
            ], 422);
        }

        // Update customer fields
        $customer->fill([
            'first_name' => (string) $request->get('first_name', $customer->first_name),
            'last_name' => (string) $request->get('last_name', $customer->last_name),
            'phone_number' => (string) $request->get('contact_number', $customer->phone_number),
            'user_email' => (string) $request->get('user_email', $customer->user_email),
            'user_name' => (string) $request->get('user_name', $customer->user_name),
            'address' => (string) $request->get('address', $customer->address),
            'gender' => (string) $request->get('gender', $customer->gender),
            'uid' => (string) $request->get('uid', $customer->uid),
            'notes' => (string) $request->get('notes', $customer->notes),
            'login_type' => (string) $request->get('login_type', $customer->login_type),
            'special_assistant_ids' => (string) $request->get('specialAssistanceIds', $customer->special_assistant_ids),
            'specialaistantName' => (string) $request->get('specialaistantName', $customer->specialaistantName),
            'birth_date' => $request->filled('birth_date') ? $request->get('birth_date') : $customer->birth_date,
            'weight' => (string) $request->get('weight', $customer->weight),
        ]);

        // Handle profile photo upload
        if ($request->hasFile('user_profile_photo')) {
            $customer->clearMediaCollection('image');
            $customer->addMediaFromRequest('user_profile_photo')->toMediaCollection('image');
        }

        $customer->save();

        // Convert all response data to string and null values to empty string
        $customerData = $customer->toArray();

        // Ensure all response values are strings, convert null values to empty string
        array_walk_recursive($customerData, function (&$value) {
            $value = $value === null ? '' : (string) $value;
        });

        // Convert the success message and status to string as well
        return response()->json([
            'success' => 'true',
            'error' => 'false',
            'message' => 'Profile updated successfully',
            'customer' => $customerData,
        ], 200);
    }


    public function customerForgetPassword(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
        ], [
            'email.required' => 'The Email ID field is required.',
            'email.email' => 'The Email ID should be a valid email format.',
            'email.max' => 'The Email ID should not exceed 256 characters.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ], status: 200);
        }

        // Find the customer by email
        $customer = Customer::where('user_email', $request->email)->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Invalid Email. Please provide a valid email address.'
            ], 200);
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save OTP to the customer record
        $customer->otp = $otp;
        $customer->save();

        // Send OTP via email
        try {
            Mail::to($customer->user_email)->send(new ForgetPasswordCustomerOtp($customer->user_email, $otp, $customer->id));
        } catch (\Exception $e) {
            \Log::error('Error sending email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Error sending OTP. Please try again later.'
            ], 200);
        }

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'OTP sent successfully.',
            'customer_id' => $customer->id
        ], 200);
    }

    public function customerChangePassword(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'otp' => 'required|string|size:6',
            'new_password' => 'required|string|min:8',
            'confirm_password' => 'required|string|min:8|same:new_password'
        ], [
            'customer_id.required' => 'The Customer ID is required.',
            'customer_id.exists' => 'The Customer ID is invalid.',
            'otp.required' => 'The OTP is required.',
            'otp.size' => 'The OTP must be 6 digits.',
            'new_password.required' => 'The New Password is required.',
            'new_password.min' => 'The New Password must be at least 8 characters.',
            'confirm_password.required' => 'The Confirm Password is required.',
            'confirm_password.min' => 'The Confirm Password must be at least 8 characters.',
            'confirm_password.same' => 'The Confirm Password must match the New Password.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ], 200);
        }

        // Find the customer by ID
        $customer = Customer::find($request->customer_id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not found.'
            ], 200);
        }

        // Verify OTP
        if ($customer->otp !== $request->otp) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Invalid OTP.'
            ], 200);
        }

        // Update the password
        $customer->password = Hash::make($request->new_password);
        $customer->otp = null; // Clear the OTP after successful password change
        $customer->save();

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Password changed successfully!'
        ], 200);
    }

    public function getcustomerservicelist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_category_id' => 'nullable|exists:service_categories,id',
            'per_page' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'Validation failed',
                'data' => $this->convertToString($validator->errors())
            ], 200);
        }

        $perPage = $request->input('per_page', 10);
        $categoryId = $request->input('service_category_id');

        $query = Service::query();

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $services = $query->paginate($perPage);

        // Convert all service data to string and handle null and empty arrays
        $servicesArray = $services->toArray();
        $servicesArray = $this->convertToString($servicesArray);

        return response()->json([
            'success' => 'true',
            'error' => 'false',
            'message' => 'Filtered Service list with Categories',
            'data' => $servicesArray
        ], 200);
    }


    public function customerFeedback(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:jobs,id',
            'rating' => 'required|integer|between:1,5',
            'feedback' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 200);
        }

        // Get the job details
        $job = Job::find($request->job_id);
        if (!$job) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Job not found'
            ], 200);
        }

        // Get the customer details
        $customer = Customer::find($job->customer_id);
        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not found'
            ], 200);
        }

        // dd($customer);

        // Get driver_id from route table
        $driverId = optional($job->route)->driver_id;
        // dd($driverId);
        // Get pickup and drop addresses from job_location table
        $jobLocation = JobLocation::where('job_id', $job->id)->first();
        $pickupAddress = $jobLocation->pickup_address ?? '';
        $dropAddress = $jobLocation->drop_address ?? '';

        // Save the feedback
        $feedback = CustomerFeedback::create([
            'customer_id' => $customer->id,
            'job_id' => $request->job_id,
            'driver_id' => $driverId,
            'complain' => $request->complain ?? '',
            'from_id' => $pickupAddress,
            'to_id' => $dropAddress,
            'rating' => $request->rating,
            'feedback' => $request->feedback,
            'status' => 1,
        ]);

        $feedbackData = array_map(fn($value) => $value === null ? '' : $value, $feedback->toArray());
        $customerData = array_map(fn($value) => $value === null ? '' : $value, $customer->toArray());

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Feedback submitted successfully',
            'data' => [
                'feedback' => $feedbackData,
                'customer' => $customerData
            ]
        ], 200);
    }



    public function customerComplain(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:jobs,id',
            'complain' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 200);
        }

        $job = Job::find($request->job_id);

        if (!$job) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Job not found'
            ], 200);
        }

        $route = Route::find($job->route_id);
        $driverId = $route ? $route->driver_id : null;

        if (!$driverId) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Driver not found for the route'
            ], 200);
        }

        $complain = CustomerComplain::create([
            'complain' => $request->complain,
            'customer_id' => (int) $job->customer_id,
            'driver_id' => (int) $driverId,
            'job_id' => (int) $request->job_id,
        ]);

        $customer = Customer::find($job->customer_id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not found'
            ], 200);
        }

        if ($request->is_exclude_driver == 1) {
            $routeId = $job->route_id;
            $route = Route::find($routeId);

            if ($route) {
                $driverId = $route->driver_id;

                $excludedDrivers = $customer->excluded_driver_id
                    ? explode(',', $customer->excluded_driver_id)
                    : [];

                if (!in_array($driverId, $excludedDrivers)) {
                    $excludedDrivers[] = $driverId;
                }

                $customer->excluded_driver_id = implode(',', array_unique($excludedDrivers));
                $customer->save();
            }
        }


        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Customer complain submitted successfully',
            'data' => $complain
        ], 200);
    }

    // public function customerRideHistory(Request $request)
    // {
    //     $customer = Auth::guard('customer-api')->user();

    //     if (!$customer) {
    //         return response()->json([
    //             'success' => false,
    //             'error' => true,
    //             'message' => 'Customer not authenticated'
    //         ], 200);
    //     }

    //     $perPage = $request->get('per_page', 10);

    //     // Fetch jobs with relationships
    //     $jobs = Job::where('jobs.customer_id', $customer->id) // Explicitly specify the table name
    //         ->join('job_location', 'jobs.id', '=', 'job_location.job_id')
    //         ->join('route', 'jobs.route_id', '=', 'route.id')
    //         ->join('vehicle', 'route.vehicle_id', '=', 'vehicle.id')
    //         ->join('drivers', 'route.driver_id', '=', 'drivers.id')
    //         ->join('customer_feedbacks', 'jobs.id', '=', 'customer_feedbacks.job_id')
    //         ->select(
    //             'jobs.id as job_id',
    //             'job_location.pickup_address',
    //             'job_location.drop_address',
    //             'job_location.pickup_lat',
    //             'job_location.pickup_long',
    //             'job_location.drop_lat', // Add drop_lat if missing
    //             'job_location.drop_long', // Add drop_long if missing
    //             'vehicle.license_plate_number',
    //             'jobs.total_amount',
    //             'drivers.first_name',
    //             'drivers.last_name',
    //             'jobs.job_date',
    //             'jobs.ride_start_time',
    //             'jobs.ride_end_time',
    //             'jobs.total_ride_time',
    //             'customer_feedbacks.rating',
    //             'drivers.id as driver_id'  // Select the driver ID
    //         )
    //         ->paginate($perPage);

    //     if ($jobs->isEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'error' => true,
    //             'message' => 'No ride history found for this customer'
    //         ], 200);
    //     }

    //     // Get driver images using Spatie Media Library
    //     $paginatedData = $jobs->map(function ($job) {
    //         $driver = \App\Models\Driver::find($job->driver_id);

    //         // Retrieve the first media URL or an empty string
    //         $driverImageUrl = $driver ? $driver->getFirstMediaUrl('image') : '';

    //         return [
    //             'driver_name' => $job->first_name . ' ' . $job->last_name,
    //             'pickup_address' => $job->pickup_address,
    //             'drop_address' => $job->drop_address,
    //             'pickup_latitude' => $job->pickup_lat,
    //             'pickup_longitude' => $job->pickup_long,
    //             'drop_latitude' => $job->drop_lat,
    //             'drop_longitude' => $job->drop_long,
    //             'car_number' => $job->license_plate_number,
    //             'total_price' => $job->total_amount,
    //             'job_date' => $job->job_date,
    //            'ride_start' => $job->ride_start_time . ' ' . date('Y-m-d', strtotime($job->job_date)),
    //             'ride_end' => $job->ride_end_time,
    //             'driver_image_url' => $driverImageUrl,
    //             'rating' => $job->rating,
    //         ];
    //     });

    //     return response()->json([
    //         'success' => true,
    //         'error' => false,
    //         'message' => 'Ride history fetched successfully',
    //         'data' => $paginatedData,
    //         'pagination' => [
    //             'current_page' => $jobs->currentPage(),
    //             'total_pages' => $jobs->lastPage(),
    //             'per_page' => $jobs->perPage(),
    //             'total_records' => $jobs->total(),
    //         ]
    //     ], 200);
    // }

    // uper code is done and its online 22-03-2025

    public function customerRideHistory(Request $request)
    {
        $customer = Auth::guard('customer-api')->user();
        // dd($customer);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated'
            ], 200);
        }

        $perPage = $request->get('per_page', 10);
        $status = $request->status;
        // dd($status);
        // If status is provided, validate it
        if (!is_null($status) && !in_array($status, [7, 8])) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Invalid status. Use 7 for canceled or 8 for completed.'
            ], 400);
        }

        // Build the query
        $query = Job::where('jobs.customer_id', $customer->id)
            ->leftJoin('job_location', 'jobs.id', '=', 'job_location.job_id')
            ->leftJoin('route', 'jobs.route_id', '=', 'route.id')
            ->leftJoin('vehicle', 'route.vehicle_id', '=', 'vehicle.id')
            ->leftJoin('drivers', 'route.driver_id', '=', 'drivers.id')
            ->leftJoin('customer_feedbacks', 'jobs.id', '=', 'customer_feedbacks.job_id');

        // Apply status filter only if provided
        if (!is_null($status)) {
            $query->where('jobs.status', $status);
            // dd('12');
        } else {
            // Default to both canceled (7) and completed (8)
            $query->whereIn('jobs.status', [7, 8]);
        }

        // dd($query->toSql(), $query->getBindings());

        // dd($query);

        $jobs = $query->select(
            'jobs.id as job_id',
            'jobs.status',
            'job_location.pickup_address',
            'job_location.drop_address',
            'job_location.pickup_lat',
            'job_location.pickup_long',
            'job_location.drop_lat',
            'job_location.drop_long',
            'vehicle.license_plate_number',
            'vehicle.name',
            'jobs.total_amount',
            'drivers.first_name',
            'drivers.last_name',
            'jobs.job_date',
            'jobs.ride_start_time',
            'jobs.ride_end_time',
            'jobs.total_ride_time',
            'drivers.id as driver_id',
            'customer_feedbacks.id as feedback_id',
            'customer_feedbacks.rating',
            'customer_feedbacks.feedback as description',
            'customer_feedbacks.created_at as feedback_date',
            'jobs.price'
        )
            ->orderBy('jobs.job_date', 'desc')
            ->paginate($perPage);

        if ($jobs->count() === 0) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'No ride history found for this customer with the specified status'
            ], 200);
        }


        $paginatedData = $jobs->map(function ($job) {
            $driver = \App\Models\Driver::find($job->driver_id);
            $driverImageUrl = $driver ? $driver->getFirstMediaUrl('image') : '';


            $feedback = [
                'id' => $job->feedback_id ?? '',
                'rating' => $job->rating ?? '',
                'description' => $job->description ?? '',
                'feedback_date' => $job->feedback_date ?? ''
            ];

            return [
                'job_id' => $job->job_id,
                'status' => $job->status == 7 ? 'Canceled' : 'Completed',
                'driver_name' => $job->first_name . ' ' . $job->last_name,
                'pickup_address' => $job->pickup_address,
                'drop_address' => $job->drop_address,
                'pickup_latitude' => $job->pickup_lat,
                'pickup_longitude' => $job->pickup_long,
                'drop_latitude' => $job->drop_lat,
                'drop_longitude' => $job->drop_long,
                'car_number' => $job->license_plate_number,
                'car_name' => $job->name,
                'total_price' => $job->price,
                'job_date' => $job->job_date,
                'ride_start' => $job->ride_start_time,
                'ride_end' => $job->ride_end_time,
                'driver_image_url' => $driverImageUrl,
                'customer_invoice' => '',
                'customer_feedbacks' => $feedback
            ];
        });

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Ride history fetched successfully',
            'data' => $paginatedData,
            'pagination' => [
                'current_page' => $jobs->currentPage(),
                'total_pages' => $jobs->lastPage(),
                'per_page' => $jobs->perPage(),
                'total_records' => $jobs->total(),
            ]
        ], 200);
    }




    public function customerComplaintList(Request $request)
    {
        $customer = Auth::guard('customer-api')->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated'
            ], 401);
        }

        $perPage = $request->get('per_page', 10);

        $complaints = CustomerComplain::where('customer_id', $customer->id)
            ->with('driver')
            ->paginate($perPage);

        if ($complaints->isEmpty()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'No complaints found for this customer'
            ], 200);
        }

        $paginatedData = $complaints->map(function ($complaint) {
            $complaintArray = $complaint->toArray();
            $driverArray = $complaint->driver ? $complaint->driver->toArray() : [];

            array_walk_recursive($complaintArray, function (&$value) {
                $value = $value === null ? '' : $value;
            });

            array_walk_recursive($driverArray, function (&$value) {
                $value = $value === null ? '' : $value;
            });

            return [
                'complaint' => $complaintArray,
                // 'driver' => $driverArray
            ];
        });

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Complaint list fetched successfully',
            'data' => $paginatedData,
            'pagination' => [
                'current_page' => $complaints->currentPage(),
                'total_pages' => $complaints->lastPage(),
                'per_page' => $complaints->perPage(),
                'total_records' => $complaints->total(),
            ]
        ], 200);
    }

    public function updateCustomerStatus(Request $request)
    {
        $customer = Auth::guard('customer-api')->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated'
            ], 200);
        }

        $rules = [
            'is_online' => 'required|boolean',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ];

        $messages = [
            'is_online.required' => 'The online status is required.',
            'is_online.boolean' => 'The online status should be boolean.',
            'latitude.required' => 'The latitude is required.',
            'longitude.required' => 'The longitude is required.',
            'latitude.numeric' => 'The latitude must be a number.',
            'longitude.numeric' => 'The longitude must be a number.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 200);
        }

        $customer->update([
            'login_status' => $request->is_online ? '1' : '0',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'last_seen' => now(),
        ]);

        $customer->image_urls = $customer->image_url;

        $fieldsToConvert = [
            'status',
            'wallet_balance',
            'language',
            'state_id',
            'country_id',
            'earnings',
            'is_service_kids',
            'provider_id',
            'created_by',
            'role_id',
            'is_on_special_assistance',
            'phone_verified',
            'email_verified',
            'age',
            'working_hours',
            'business_name',
            'birth_date',
            'gender',
            'driver_certificate',
            'service_ids',
            'availble_slots',
            'address',
            'city',
            'postal_code',
            'device_type',
            'device_token',
            'login_token',
            'reset_pass_token',
            'service_description',
            'currency',
            'last_seen',
            'login_status',
            'bank_location',
            'profile_description'
        ];

        foreach ($fieldsToConvert as $field) {
            $customer->$field = (string) ($customer->$field ?? '');
        }

        unset($customer->latitude, $customer->longitude);

        return response()->json([
            'success' => true,
            'data' => $customer,
            'message' => 'Customer online status and location updated successfully.'
        ]);
    }

    public function nearbyDrivers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'service_id' => 'required|integer',  // Added service_id validation
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Invalid input',
                'errors' => $validator->errors(),
            ], 200);
        }

        $customerLat = $request->latitude;
        $customerLon = $request->longitude;
        $serviceId = $request->service_id;  // Get service ID from request
        $radius = 5; // Radius in km

        // Get current day and time
        $currentDay = now()->dayOfWeek;
        $currentTime = now()->format('H:i:s');

        // Step 1: Filter drivers by location (within 5km radius) and service_id
        $drivers = Driver::select('drivers.*')
            ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance', [
                $customerLat,
                $customerLon,
                $customerLat,
            ])
            ->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceId])  // Filter by service ID
            ->having('distance', '<=', $radius)
            ->orderBy('distance', 'ASC')
            ->get();

        if ($drivers->isEmpty()) {
            return response()->json([
                'success' => true,
                'error' => false,
                'message' => 'No drivers found in this area with the requested service.',
            ], 200);
        }

        $matchingDrivers = [];

        // Step 2: Check driver availability
        foreach ($drivers as $driver) {
            $availability = DriverAvailiblity::where('driver_id', $driver->id)
                ->where('days', $currentDay)
                ->where(function ($query) use ($currentTime) {
                    $query->where(function ($q) use ($currentTime) {
                        // Same-day availability
                        $q->where('start_time', '<=', $currentTime)
                            ->where('end_time', '>=', $currentTime);
                    })
                        ->orWhere(function ($q) use ($currentTime) {
                            // Next-day availability (crossing midnight)
                            $q->where('start_time', '<=', $currentTime)
                                ->orWhere('end_time', '>=', $currentTime);
                        });
                })
                ->exists();

            // ✅ Include service check along with availability
            if ($availability) {
                $matchingDrivers[] = $driver;
            }
        }

        if (empty($matchingDrivers)) {
            return response()->json([
                'success' => true,
                'error' => false,
                'message' => 'No available drivers found with the requested service.',
            ], 200);
        }

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Nearby drivers with the requested service fetched successfully.',
            'data' => $matchingDrivers
        ], 200);
    }
    public function aboutUs()
    {
        $about = DB::table('pages')
            ->where('page_name', 'About us')
            ->where('status', 1)
            ->select('description')
            ->first();

        if ($about) {
            // Remove HTML tags
            $about->description = strip_tags($about->description);
        }

        return response()->json([
            'success' => true,
            'error' => false,
            'data' => $about ?? ""
        ], 200);
    }

    public function policy()
    {
        $policy = DB::table('pages')
            ->where('page_name', 'Terms and Privacy Policy')
            ->where('status', 1)
            ->select('description')
            ->first();

        if ($policy) {
            // Remove HTML tags
            $policy->description = strip_tags($policy->description);
        }

        return response()->json([
            'success' => true,
            'error' => false,
            'data' => $policy ?? ""
        ], 200);
    }

    public function customerCancelJob(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:jobs,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 200);
        }

        $jobId = $request->job_id;

        $job = Job::find($jobId);


        if (!$job) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Job not found'
            ], 200);
        }

        if ($job->status === !10) {
            // dd($job->status);
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Job is Already Canceled'
            ], 200);
        }
        // dd("as");
        $job->status = 7;

        $cancellationPolicies = CancellationPolicy::where('provider_id', $job->provider_ids)
            ->where('vendor_id', $job->vendor_id)
            ->where('service_id', $job->service_id)
            ->get();

        if ($cancellationPolicies->isNotEmpty()) {
            $timezone = ProfileSetting::where('provider_id', $job->provider_ids)->value('time_zone') ?? 'UTC';

            $current_time = Carbon::now($timezone);
            $scheduled_time = Carbon::parse($job->scheduled_time, 'UTC')->setTimezone($timezone);

            $diffInMinutes = $scheduled_time->diffInMinutes($current_time, false);
            $hours = floor(abs($diffInMinutes) / 60);
            $minutes = abs($diffInMinutes) % 60;

            $policyApplied = false;

            // Step 1: Try time_based if job not started or no-show
            if ($job->status !== 2 && $job->status !== 6) {
                foreach ($cancellationPolicies->where('type', 'time_based') as $policy) {
                    $limitMinutes = ($policy->time_base_hour * 60) + ($policy->time_base_minutes ?? 0);
                    if (abs($diffInMinutes) <= $limitMinutes) {
                        $job->total_charged = $job->price * $policy->percentage_fee / 100;
                        $policyApplied = true;
                        break;
                    }
                }

                // Step 2: Try fixed_amount if no time_based matched
                if (!$policyApplied) {
                    foreach ($cancellationPolicies->where('type', 'fixed_amount') as $policy) {
                        $limitMinutes = ($policy->fixed_amount_hour * 60) + ($policy->fixed_amount_minute ?? 0);
                        if (abs($diffInMinutes) <= $limitMinutes) {
                            $job->total_charged = $policy->fixed_fee;
                            $policyApplied = true;
                            break;
                        }
                    }
                }
            }

            // Step 3: Job already started
            if ($job->status === 2) {
                $policy = $cancellationPolicies->firstWhere('type', 'job_start_fees');
                if ($policy) {
                    $job->total_charged = $job->price * $policy->percentage_fee / 100;
                    $policyApplied = true;
                }
            }

            // Step 4: No-show
            if ($job->status === 6) {
                $policy = $cancellationPolicies->firstWhere('type', 'no_show_fees');
                if ($policy) {
                    $job->total_charged = $policy->fixed_fee;
                    $policyApplied = true;
                }
            }

            // Fallback if no policy applied
            if (!$policyApplied) {
                $job->total_charged = 0;
            }
        } else {
            $job->total_charged = 0;
        }


        // Optional: track who cancelled (if applicable)
        $job->cancelled_by = request('cancelled_by') ?? 'customer';
        $job->cancelled_by_id = request('cancelled_by_id') ?? null;

        $job->save();

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Job cancelled successfully',
            'job_id' => $jobId,
            'status' => (string)$job->status,
            'cancellation_charged' => (string) $job->total_charged
        ], 200);
    }

    public function getCustomerCurrentLocation(Request $request)
    {
        $user = Auth::guard('customer-api')->user();

        if (!$user) {
            return response()->json(['error' => 'Customer not authenticated'], 401);
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 200);
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $apiKey = 'AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$latitude},{$longitude}&key={$apiKey}";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            curl_close($curl);
            return response()->json(['error' => 'Unable to fetch location data'], 500);
        }

        curl_close($curl);

        $data = json_decode($response, true);

        if (isset($data['results'][0]['formatted_address'])) {
            $address = $data['results'][0]['formatted_address'];

            CustomerLocation::updateOrCreate(
                ['customer_id' => $user->id],
                ['current_latitude' => $latitude, 'current_longitude' => $longitude]
            );

            return $this->sendResponse($address, 'Customer location updated successfully!');
        } else {
            return response()->json(['error' => 'No address found for the provided coordinates'], 404);
        }
    }

    public function customerEstimatePrice(Request $request)
    {
        try {
            // Step 1: Validate Request
            $validator = Validator::make($request->all(), [
                'pickup_latitude' => 'required|numeric',
                'pickup_longitude' => 'required|numeric',
                'drop_latitude' => 'required|numeric',
                'drop_longitude' => 'required|numeric',
                'service_id' => 'required|numeric',
                'pickup_address' => 'required|string',
                'drop_address' => 'required|string',
                'total_time' => 'required|numeric',
                'total_distance' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => 'false',
                    'error' => 'true',
                    'message' => 'Validation failed',
                    'errors' => $this->convertToString($validator->errors())
                ], 422);
            }

            // Step 2: Get Authenticated Customer
            $customer = Auth::guard('customer-api')->user();
            if (!$customer) {
                return response()->json([
                    'success' => 'false',
                    'error' => 'true',
                    'message' => 'Unauthenticated customer',
                ], 401);
            }

            $service = Service::find($request->service_id);
            if (!$service) {
                return response()->json([
                    'success' => 'false',
                    'error' => 'true',
                    'message' => 'Service not found',
                    'data' => '{}'
                ], 404);
            }

            // Step 3: Find Nearest City
            $city = DB::table('city')
                ->select('id', 'latitude', 'longitude', 'name')
                ->orderByRaw("ST_Distance_Sphere(
                            point(longitude, latitude),
                            point(?, ?)
                        )", [$request->pickup_longitude, $request->pickup_latitude]) // Note: Longitude first
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->where('created_by', 1)
                ->first();
            // dd($city);
            $cityId = $city->id ?? null;
            // dd($cityId);

            // Step 4: Estimate Pricing from Fallback
            $fallbackPricing = DB::table('vendor_set_pricing')
                ->whereNull('provider_id')
                ->whereNull('vendor_id')
                ->whereNull('special_assistant_id')
                ->where('created_by', 1)
                ->where('service_id', $request->service_id)
                ->where('city', $cityId)
                ->get();

            $estimatedPrice = 0;
            $basePrice = 0;
            $totalDistance = floatval($request->total_distance);

            foreach ($fallbackPricing as $pricing) {
                if ($pricing->price_type === 'Fixed') {
                    $basePrice = floatval($pricing->fixed_price ?? 0);
                    break;
                }

                if ($pricing->price_type === 'Range Wise') {
                    if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                        $basePrice = floatval($pricing->price ?? 0);
                        break;
                    }
                }

                if ($pricing->price_type === 'Time & Distance') {
                    $base = floatval($pricing->base_price ?? 0);
                    $visit = floatval($pricing->visit_price ?? 0);
                    $basePrice = ($base + $visit) + ($totalDistance * $pricing->price_per_mile);
                    break;
                }
            }

            $estimatedPrice = $basePrice;
            // dd($estimatedPrice);

            if ($estimatedPrice === 0) {
                return response()->json([
                    'success' => 'false',
                    'error' => 'true',
                    'message' => 'Admin Pricing Not Found',
                ], 404);
            }

            // Step 5: Build Response
            $dateTime = Carbon::now();
            $responseData = [
                'pickup_address' => (string) $request->pickup_address,
                'pickup_latitude' => (string) $request->pickup_latitude,
                'pickup_longitude' => (string) $request->pickup_longitude,
                'drop_address' => (string) $request->drop_address,
                'drop_latitude' => (string) $request->drop_latitude,
                'drop_longitude' => (string) $request->drop_longitude,
                'service' => [
                    'id' => (string) ($service->id ?? ''),
                    'name' => (string) ($service->service_name ?? ''),
                    'description' => (string) ($service->description ?? ''),
                    'price' => (string) ($service->price ?? ''),
                    'image_url' => (string) ($service->getFirstMediaUrl('image') ?? ''),
                ],
                'estimated_time' => (string) $request->total_time . ' mins',
                'estimated_price' => (string) round($estimatedPrice, 2),
                'estimated_distance' => (string) $request->total_distance . ' km',
                'date_time' => $dateTime->format('Y-m-d H:i:s'),
            ];

            // Ensure all data is stringified correctly
            $responseData = $this->convertToString($responseData);

            return response()->json([
                'success' => 'true',
                'error' => 'false',
                'message' => 'Estimated price fetched successfully',
                'data' => $responseData
            ], 200);
        } catch (Exception $e) {
            Log::error('Estimate Price Error', ['exception' => $e]);

            return response()->json([
                'success' => 'false',
                'error' => 'true',
                'message' => 'An unexpected error occurred',
                'exception' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Convert all array values to string and handle null/empty values.
     */
    private function convertToString($data)
    {
        if (is_array($data)) {
            array_walk_recursive($data, function (&$value) {
                if (is_null($value)) {
                    $value = '';
                } elseif (is_array($value) && empty($value)) {
                    $value = (object) [];
                } else {
                    $value = (string) $value;
                }
            });
        } elseif (is_null($data)) {
            $data = '';
        } elseif (is_array($data) && empty($data)) {
            $data = (object) [];
        } else {
            $data = (string) $data;
        }

        return $data;
    }



    // public function customerJobCreate(Request $request)
    // {
    //     $user = Auth::guard('customer-api')->user();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'error' => true,
    //             'message' => 'Customer not authenticated.',
    //             'data' => null
    //         ], 401);
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'service_id' => 'required',
    //         'start_latitude' => 'required',  // customer_lat
    //         'start_longitude' => 'required', // customer_lon
    //         'pickup_address' => 'required',
    //         'drop_address' => 'required',
    //         'drop_lat' => 'required',
    //         'drop_lon' => 'required',
    //         'datetime' => 'required',        // Job date
    //         'status' => 'required',
    //         'total_time' => 'required',
    //         'is_it_subscription' => 'required|in:0,1',
    //         'total_distance' => 'required',
    //         'notes' => 'required',
    //         'days' => 'nullable|string',
    //         'start_date_time' => 'nullable',
    //         'end_date_time' => 'nullable'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'error' => true,
    //             'message' => 'Validation failed',
    //             'data' => $validator->errors()
    //         ], 200);
    //     }

    //     $fallbackPricing = DB::table('vendor_set_pricing')
    //         ->whereNull('provider_id')
    //         ->whereNull('vendor_id')
    //         ->whereNull('special_assistant_id')
    //         ->where('created_by', 1)
    //         ->where('service_id', $request->input('service_id.id'))
    //         ->get();

    //     if ($fallbackPricing->isNotEmpty()) {
    //         $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    //         foreach ($fallbackPricing as $pricing) {
    //             if ($pricing->price_type == 'Fixed') {
    //                 $basePrice = $pricing->fixed_price ?? 0;
    //                 break;
    //             } elseif ($pricing->price_type == 'Range Wise') {
    //                 if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
    //                     $basePrice = $pricing->price;
    //                     break;
    //                 }
    //             } elseif ($pricing->price_type == 'Time & Distance') {
    //                 $distanceInMiles = $totalDistance * 0.621371;

    //                 $basePrice = $pricing->base_price + $pricing->visit_price + ($distanceInMiles * $pricing->price_per_mile);
    //                 break;
    //             }
    //         }
    //     } else {
    //         $service = Service::find($request->input('service_id.id'));
    //         $basePrice = $service->admin_price ?? 5000;
    //     }

    //     // Create Job
    //     $job = new Job();
    //     $job->customer_id = $user->id;
    //     $job->service_id = $request->service_id;
    //     $job->customer_lat = $request->start_latitude;
    //     $job->customer_lon = $request->start_longitude;
    //     $job->pickup_address = $request->pickup_address;
    //     $job->drop_lat = $request->drop_lat;
    //     $job->drop_lon = $request->drop_lon;
    //     $job->job_date = $request->datetime;
    //     $job->price = $basePrice;
    //     $job->status = $request->status;
    //     $job->total_time = $request->total_time;
    //     $job->total_distance = $request->total_distance;
    //     $job->notes = $request->notes;
    //     $job->is_it_subscription = $request->is_it_subscription;
    //     $job->payment_type = "cash";
    //     $job->otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

    //     $job->save();

    //     // Store job location
    //     JobLocation::create([
    //         'job_id' => $job->id,
    //         'pickup_address' => $request->pickup_address,
    //         'drop_address' => $request->drop_address,
    //         'pickup_lat' => $request->start_latitude,
    //         'pickup_long' => $request->start_longitude,
    //         'drop_lat' => $request->drop_lat,
    //         'drop_long' => $request->drop_lon,
    //     ]);

    //     // Handle subscription if applicable
    //     if ($request->is_it_subscription == 1) {
    //         // Map days to subscription fields
    //         $daysMapping = [
    //             'sunday' => 0,
    //             'monday' => 0,
    //             'tuesday' => 0,
    //             'wednesday' => 0,
    //             'thursday' => 0,
    //             'friday' => 0,
    //             'saturday' => 0,
    //         ];

    //         if ($request->filled('days')) {
    //             $selectedDays = explode(',', $request->days);
    //             foreach ($selectedDays as $day) {
    //                 $day = strtolower(trim($day));
    //                 if (array_key_exists($day, $daysMapping)) {
    //                     $daysMapping[$day] = 1;
    //                 }
    //             }
    //         }

    //         // Insert into subscriptions table
    //         DB::table('subscriptions')->insert([
    //             'job_id' => $job->id,
    //             'start_date_time' => $request->start_date_time,
    //             'end_date_time' => $request->end_date_time,
    //             'sunday' => $daysMapping['sunday'],
    //             'monday' => $daysMapping['monday'],
    //             'tuesday' => $daysMapping['tuesday'],
    //             'wednesday' => $daysMapping['wednesday'],
    //             'thursday' => $daysMapping['thursday'],
    //             'friday' => $daysMapping['friday'],
    //             'saturday' => $daysMapping['saturday'],
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }

    //     $jobData = $job->toArray();

    //     array_walk_recursive($jobData, function (&$value) {
    //         $value = $value === null ? '' : (string) $value;
    //     });

    //     $jobData = $this->convertEmptyArrayToObject($jobData);

    //     return response()->json([
    //         'success' => true,
    //         'error' => false,
    //         'message' => 'Job created successfully.',
    //         'data' => $jobData
    //     ], 200);
    // }

    public function customerJobCreate(Request $request)
    {
        // dd("sd");
        $user = auth()->guard('customer-api')->user();
        $service_category = Service::where('id', $request->service_id)->select('category_id')->first();
        // dd($service_category);
        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Customer not authenticated.',
                'data' => null
            ], 401);
        }


        if (!$service_category) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Service Category Not Found',
                'data' => null
            ], 401);
        }

        // ✅ Validate Request
        $validator = Validator::make($request->all(), [
            'service_id' => 'required|integer',
            'start_latitude' => 'required|numeric',
            'start_longitude' => 'required|numeric',
            'pickup_address' => 'required|string',
            'drop_address' => 'required|string',
            'drop_lat' => 'required|numeric',
            'drop_lon' => 'required|numeric',
            'datetime' => 'required|date',
            'status' => 'required|integer',
            'total_time' => 'required|numeric',
            'is_it_subscription' => 'required|in:0,1',
            'total_distance' => 'required|numeric',
            'notes' => 'nullable|string',
            'days' => 'nullable|string',
            'start_date_time' => 'nullable|date',
            'end_date_time' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation failed',
                'data' => $validator->errors()
            ], 200);
        }

        Log::info('✅ Validation passed.');

        // Fallback Pricing Logic
        $fallbackPricing = DB::table('vendor_set_pricing')
            ->whereNull('provider_id')
            ->whereNull('vendor_id')
            ->whereNull('special_assistant_id')
            ->where('created_by', 1)
            ->where('service_id', $request->input('service_id'))
            ->get();

        $basePrice = 0;  // Default base price
        if ($fallbackPricing->isNotEmpty()) {
            $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            foreach ($fallbackPricing as $pricing) {
                if ($pricing->price_type == 'Fixed') {
                    $basePrice = $pricing->fixed_price ?? 0;
                } elseif ($pricing->price_type == 'Range Wise') {
                    if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                        $basePrice = $pricing->price;
                    }
                } elseif ($pricing->price_type == 'Time & Distance') {
                    $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) * $totalDistance;
                }
            }
        } else {
            $service = Service::find($request->service_id);
            $basePrice = $service->admin_price ?? 5000;
        }

        // ✅ Create Job
        $job = new Job();
        $job->customer_id = $user->id;
        $job->category_id = $service_category->category_id;
        $job->service_id = $request->service_id;
        $job->customer_lat = $request->start_latitude;
        $job->customer_lon = $request->start_longitude;
        $job->pickup_address = $request->pickup_address;
        $job->drop_lat = $request->drop_lat;
        $job->drop_lon = $request->drop_lon;
        $job->job_date = $request->datetime;
        $job->price = $basePrice;
        $job->status = $request->status;
        $job->total_time = $request->total_time;
        $job->total_distance = $request->total_distance;
        $job->notes = $request->notes;
        $job->is_it_subscription = $request->is_it_subscription;
        $job->special_assistant_id = $request->special_assistant_ids;
        $job->payment_type = "cash";
        $job->otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // dd($job);

        $job->save();

        Log::info("✅ Job created with ID: {$job->id}");

        if ($request->is_it_subscription == 1) {
            $daysOfWeek = [
                'sunday' => 0,
                'monday' => 0,
                'tuesday' => 0,
                'wednesday' => 0,
                'thursday' => 0,
                'friday' => 0,
                'saturday' => 0,
            ];

            $selectedDays = explode(',', strtolower($request->days));
            foreach ($selectedDays as $day) {
                $day = trim($day);
                if (array_key_exists($day, $daysOfWeek)) {
                    $daysOfWeek[$day] = 1;
                }
            }

            Subscription::create(array_merge([
                'job_id' => $job->id,
                'start_date_time' => date('Y-m-d', strtotime($request->start_date_time)),
                'end_date_time' => date('Y-m-d', strtotime($request->end_date_time)),
            ], $daysOfWeek));
        }


        JobLocation::create([
            'job_id' => $job->id,
            'pickup_address' => $request->pickup_address,
            'drop_address' => $request->drop_address,
            'pickup_lat' => $request->start_latitude,
            'pickup_long' => $request->start_longitude,
            'drop_lat' => $request->drop_lat,
            'drop_long' => $request->drop_lon,
        ]);

        Log::info("✅ Job location saved for job ID: {$job->id}");


        $this->notifyNearbyDrivers($job);


        $dataAsString = collect($job->toArray())
            ->map(function ($value) {
                return is_array($value) ? $value : (string) $value;
            })
            ->toArray();

        // ✅ Prepare the response
        $response = [
            'success' => true,
            'error' => false,
            'message' => 'Job created successfully.',
            'data' => $dataAsString
        ];

        return response()->json($response, 200);
    }



    // Helper function to convert empty arrays to empty objects
    private function convertEmptyArrayToObject($data)
    {
        foreach ($data as $key => &$value) {
            if (is_array($value) && empty($value)) {
                $value = (object) []; // Convert empty array to empty object
            } elseif (is_array($value)) {
                $value = $this->convertEmptyArrayToObject($value);
            }
        }
        return $data;
    }


    public function jobResponse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'job_id'    => 'required|exists:jobs,id',
            'action'    => 'required|in:0,1' // 1 = Accept, 0 = Cancel
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => 'false',
                'error'   => 'true',
                'message' => 'Validation failed',
                'data'    => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)
            ], 200);
        }

        $driverId = $request->driver_id;
        $jobId    = $request->job_id;
        $action   = $request->action;

        // ✅ Find route by driver ID
        $route = Route::where('driver_id', $driverId)->first();
        if (!$route) {
            $route = Route::where('assistant_id', $driverId)->first();
        }
        // dd($route);


        if (!$route) {
            return response()->json([
                'success' => 'false',
                'error'   => 'true',
                'message' => 'No route found for this driver.',
                'data'    => ''
            ], 200);
        }

        // ✅ Find job by ID
        $job = Job::find($jobId);

        if (!$job) {
            return response()->json([
                'success' => 'false',
                'error'   => 'true',
                'message' => 'Job not found.',
                'data'    => ''
            ], 200);
        }

        // 🚦 Handle Cancel Action (0)
        if ($action == 0) {
            return response()->json([
                'success' => 'true',
                'error'   => 'false',
                'message' => 'Successfully canceled.',
                'data'    => ''
            ], 200);
        }

        // 🚦 Handle Accept Action (1)
        if ($action == 1) {
            if ($job->status == 3) {
                return response()->json([
                    'success' => 'false',
                    'error'   => 'true',
                    'message' => 'Already accepted by another driver.',
                    'data'    => ''
                ], 200);
            }

            // ✅ Update job status and route_id
            $job->route_id = $route->id;
            $job->status   = 3;  // Status 3 = Accepted
            $job->save();

            // ✅ Fetch the latest FCM token from the customers table
            $customer = \App\Models\Customer::where('id', $job->customer_id)->first();

            if ($customer && $customer->fcm_token) {
                $title   = "Ride Accepted";
                $message = "Your ride request has been accepted by the driver.";

                $notificationData = [
                    'notification_type' => 'customer_job',
                    'job_id'            => (string) $job->id,
                    'driver_id'         => (string) $driverId,
                    'message'           => $message
                ];

                // ✅ Send FCM notification
                $fcmService = new \App\Services\FCMService();
                $response = $fcmService->sendNotification(
                    $customer->fcm_token,
                    $title,
                    $message,
                    $notificationData
                );

                // ✅ Log notification status
                if ($response) {
                    Log::info("✅ Notification sent to customer ID: {$customer->id}");
                    $notificationStatus = 1;  // Sent
                } else {
                    Log::error("❌ Failed to send notification to customer ID: {$customer->id}");
                    $notificationStatus = 0;  // Failed
                }

                // ✅ Store notification in history
                CustomerNotificationHistory::create([
                    'customer_id' => $customer->id,
                    'job_id'      => $job->id,
                    'title'       => $title,
                    'message'     => $message,
                    'status'      => $notificationStatus,
                    'notified_at' => now(),
                ]);
            } else {
                Log::error("❌ No FCM token found for customer ID: {$job->customer_id}");
            }

            // ✅ Prepare response data
            $jobData = $job->toArray();

            foreach ($jobData as $key => $value) {
                $jobData[$key] = is_array($value) ? json_encode($value) : ($value !== null ? (string)$value : '');
            }

            return response()->json([
                'success' => 'true',
                'error'   => 'false',
                'message' => 'Job accepted successfully.',
                'data'    => $jobData
            ], 200);
        }

        // 🚦 Fallback response
        return response()->json([
            'success' => 'false',
            'error'   => 'true',
            'message' => 'Invalid action.',
            'data'    => ''
        ], 200);
    }



    public function getJobDetails(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'job_id' => 'required|exists:jobs,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => true,
                    'message' => 'Validation failed',
                    'data' => $validator->errors()
                ], 200);
            }

            $customer = Auth::guard('customer-api')->user();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'error' => true,
                    'message' => 'Customer not authenticated',
                    'data' => ''
                ], 200);
            }

            $job = DB::table('jobs')->where('id', $request->job_id)->first();
            $job = $job ? (array) $job : [];

            $job_location = DB::table('job_location')->where('job_id', $request->job_id)->get();
            $job_location = $job_location->isEmpty() ? (object) [] : $job_location;

            $route = DB::table('route')->where('id', $job['route_id'] ?? '')->first();
            $route = $route ? (array) $route : [];
            $driver = DB::table('drivers')->where('id', $route['driver_id'] ?? '')->first();

            if ($driver) {
                $driver = (array) $driver;

                array_walk_recursive($driver, function (&$value) {
                    $value = $value === null ? '' : (string) $value;
                });

                $driverModel = \App\Models\Driver::find($driver['id']);

                $driver['image_url'] = $driverModel ? $driverModel->getFirstMediaUrl('image') : '';
            } else {
                $driver = [];
            }

            $vehicle = DB::table('vehicle')->where('id', $route['vehicle_id'] ?? '')->first();
            $vehicle = $vehicle ? (array) $vehicle : [];

            $driverLocation = DB::table('driver_location')->where('driver_id', $driver['id'] ?? '')->first();
            $driverLocation = $driverLocation ? (array) $driverLocation : [];

            $customer = $customer ? $customer->toArray() : [];

            $dataSets = [&$customer, &$job, &$route, &$driver, &$driverLocation, &$vehicle];

            foreach ($dataSets as &$data) {
                array_walk_recursive($data, function (&$value) {
                    $value = is_null($value) ? '' : (string) $value;
                });

                // Ensure empty datasets are returned as empty objects
                if (empty($data)) {
                    $data = (object) [];
                }
            }

            $job['total_amount'] = $job['price'];

            return response()->json([
                'success' => true,
                'error' => false,
                'message' => 'Data retrieved successfully',
                'data' => [
                    'customer' => $customer,
                    'job' => $job,
                    'route' => $route,
                    'driver' => $driver,
                    'current_location' => $driverLocation,
                    'vehicle' => $vehicle,
                    'job_location' => $job_location,

                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Something went wrong',
                'data' => $e->getMessage() ?: ''
            ], 500);
        }
    }

    public function customerCategories()
    {
        $categories = DB::table('service_categories')
            ->where('status', 1)
            ->get();

        $categories = $categories->map(function ($item) {
            $item = (array) $item;

            array_walk_recursive($item, function (&$value) {
                $value = $value === null ? '' : (string) $value;
            });

            $categoryModel = \App\Models\ServiceCategory::find($item['id']);
            $item['image_url'] = $categoryModel ? $categoryModel->image_url : '';

            return $item;
        });

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Active service categories retrieved successfully',
            'data' => $categories->isNotEmpty() ? $categories : (object) []
        ], 200);
    }


    public function customerSpecialAssistants()
    {
        $special_assitants = DB::table('special_assistance')
            ->where('status', 1)
            ->where('is_archive', 0)
            ->get();

        $special_assitants = $special_assitants->map(function ($item) {
            $item = (array) $item;

            array_walk_recursive($item, function (&$value) {
                $value = $value === null ? '' : (string) $value;
            });

            return $item;
        });

        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Active special assistance retrieved successfully',
            'data' => $special_assitants->isNotEmpty() ? $special_assitants : (object) []
        ], 200);
    }

    // public function CustomerNotificationHistory(Request $request)
    // {
    //     // Authenticate the customer
    //     $customer = Auth::guard('customer-api')->user();

    //     if (!$customer) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Customer not authenticated'
    //         ], 401);
    //     }

    //     // Retrieve customer jobs with related models
    //     $jobs = Job::with(['service', 'vendor', 'provider', 'jobLocations', 'serviceCategory', 'specialAssistance'])
    //         ->where('customer_id', $customer->id)
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     if ($jobs->isEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No jobs found'
    //         ], 404);
    //     }

    //     $jobDetailsList = [];

    //     foreach ($jobs as $job) {
    //         $service = $job->service;
    //         $vendor = $job->vendor;
    //         $provider = $job->provider;
    //         $jobLocations = $job->jobLocations;
    //         $serviceCategory = $job->serviceCategory;
    //         $specialAssistance = $job->specialAssistance;

    //         $locations = [];

    //         // Fetch pickup & drop locations with caching
    //         foreach ($jobLocations as $jobLocation) {
    //             if ($jobLocation) {
    //                 $pickupCoordinates = Cache::remember("pickup_{$jobLocation->pickup_address}", 3600, function () use ($jobLocation) {
    //                     return $this->getCoordinates($jobLocation->pickup_address);
    //                 });

    //                 $dropCoordinates = Cache::remember("drop_{$jobLocation->drop_address}", 3600, function () use ($jobLocation) {
    //                     return $this->getCoordinates($jobLocation->drop_address);
    //                 });

    //                 $locations[] = [
    //                     'pickup_address' => $jobLocation->pickup_address,
    //                     'pickup_latitude' => $jobLocation->pickup_lat ?? $pickupCoordinates['lat'],
    //                     'pickup_longitude' => $jobLocation->pickup_long ?? $pickupCoordinates['lng'],
    //                     'drop_address' => $jobLocation->drop_address,
    //                     'drop_latitude' => $jobLocation->drop_lat ?? $dropCoordinates['lat'],
    //                     'drop_longitude' => $jobLocation->drop_long ?? $dropCoordinates['lng']
    //                 ];
    //             }
    //         }

    //         $jobDetails = [
    //             'job_id' => $job->id,
    //             'job_date' => $job->job_date,
    //             'customer_id' => $customer->id,
    //             'service_id' => $job->service_id,
    //             'service_category_id' => $job->category_id,
    //             'vendor_id' => $job->vendor_id,
    //             'route_id' => $job->route_id,
    //             'service_name' => $service ? $service->service_name : '',
    //             'verification_type' => $service ? $service->verification_type ?? 0 : 0,
    //             'otp' => $service ? (string) $service->otp ?? '' : '',
    //             'service_category_name' => $serviceCategory ? $serviceCategory->category_name ?? '' : '',
    //             'price' => $job->price ?? '',
    //             'locations' => $locations,
    //             'vendor' => $vendor ? $vendor->name ?? '' : '',
    //             'provider' => $provider ? $provider->name ?? '' : '',
    //             'special_assistance' => $specialAssistance ? $specialAssistance->name ?? '' : '',
    //             'status' => $job->status,
    //             'status_name' => $job->status_name,
    //             'is_payment_received' => $job->is_payment_recieved ?? 0,
    //             'scheduled_time' => $job->scheduled_time ?? ''
    //         ];

    //         $jobDetailsList[] = $jobDetails;
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data' => $jobDetailsList,
    //         'message' => 'Customer job history retrieved successfully.'
    //     ], 200);
    // }

    public function customerNotificationHistory()
    {
        $customer = Auth::guard('customer-api')->user();
        // dd($customer);
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not authenticated'
            ], 200);
        }

        // Define the custom status order
        $statusOrder = [8, 2, 6, 5, 3];

        // Retrieve notifications in the specified status order
        $notifications = CustomerNotificationHistory::where('customer_id', $customer->id)
            ->whereIn('status', $statusOrder)
            ->orderByRaw("FIELD(status, " . implode(',', $statusOrder) . ")")
            ->limit(5)
            ->get();

        if ($notifications->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No notification history found'
            ], 200);
        }

        // Create the notification list
        $notificationList = [];

        foreach ($notifications as $notification) {
            $notificationList[] = [
                'title' => $notification->title,
                'body' => $notification->message,
                'status' => (string) $notification->status,
                'datetime' => $notification->notified_at,
            ];
        }

        // Return response in the desired format
        return response()->json([
            'success' => true,
            'data' => $notificationList,
            'message' => 'Customer notification history retrieved successfully.'
        ], 200);
    }




    public function addDummyCustomerNotifications()
    {
        $customerId = 41;   // Fixed customer_id
        $jobId = 148;        // Fixed job_id

        $statusMapping = [
            1 => 'Pending',
            2 => 'In Progress',
            3 => 'Accepted',
            4 => 'Active',
            5 => 'Arriving',
            6 => 'Arrived',
            7 => 'Canceled',
            8 => 'Completed',
            9 => 'Upcoming',
            10 => 'New Ride Requested',
            11 => 'Scheduled',
            12 => 'On Hold'
        ];

        $messages = [
            1 => 'The ride is pending confirmation.',
            2 => 'The ride is in progress.',
            3 => 'The driver accepted the request and is enroute.',
            4 => 'The ride is currently active.',
            5 => 'The driver will be arriving shortly.',
            6 => 'The driver has arrived at the start location.',
            7 => 'The ride was canceled.',
            8 => 'The ride is completed.',
            9 => 'The ride is scheduled for an upcoming time.',
            10 => 'A new ride has been requested.',
            11 => 'The ride is scheduled.',
            12 => 'The ride is on hold.'
        ];

        // Specific statuses to add
        $statuses = [3, 5, 6, 2, 8];

        $dummyData = [];

        foreach ($statuses as $status) {
            $dummyData[] = [
                'customer_id' => $customerId,      // Fixed customer_id
                'job_id' => $jobId,                // Fixed job_id
                'title' => $statusMapping[$status],
                'message' => $messages[$status],
                'status' => $status,
                'notified_at' => Carbon::now()->subMinutes(rand(1, 60)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert all dummy data at once
        CustomerNotificationHistory::insert($dummyData);

        return response()->json([
            'success' => true,
            'message' => count($dummyData) . ' dummy notifications added successfully for job_id 148 and customer_id 41!'
        ], 200);
    }


    protected function notifyNearbyDrivers($job)
    {

        $radius = 50;

        Log::info("🔎 Searching for nearby drivers for job ID: {$job->id}");

        $drivers = Driver::select('drivers.*')
            ->selectRaw('(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance', [
                $job->customer_lat,
                $job->customer_lon,
                $job->customer_lat,
            ])
            ->whereRaw("FIND_IN_SET(?, service_ids)", [$job->service_id])
            ->having('distance', '<=', $radius)
            ->orderBy('distance', 'ASC')
            ->get();

        // dd($drivers);

        if ($drivers->isEmpty()) {
            Log::warning("No nearby drivers found for job ID: {$job->id}");
            return;
        }

        Log::info("Found " . $drivers->count() . " nearby drivers.");

        $jobLocation = DB::table('job_location')
            ->where('job_id', $job->id)
            ->first();
        // dd($jobLocation);

        $service = DB::table('services')
            ->where('id', $job->service_id)
            ->first();

        $serviceName = $service->service_name ?? 'Unknown Service';
        // dd($serviceName);

        $notificationData = [
            'job_id'         => (string) $job->id,
            'customer_lat'   => $job->customer_lat,
            'customer_lon'   => $job->customer_lon,
            'service_name'   => $serviceName,
            'status'         => $job->status,
            'price'          => (string) $job->price,
            'job_date'       => $job->job_date,
            'pickup_address' => $jobLocation ? $jobLocation->pickup_address : 'N/A',
            'drop_address'   => $jobLocation ? $jobLocation->drop_address : 'N/A',
            'notification_type' => 'customer_job',
        ];


        // dd($notificationData);

        foreach ($drivers as $driver) {
            $fcmTokenDriver = $driver->fcm_token;

            if ($fcmTokenDriver) {
                $title = "New Job Available";
                $body = "You have a new job request for $serviceName in your area.";

                Log::info("📤 Sending notification to driver ID: {$driver->id}, Token: {$fcmTokenDriver}");
                file_put_contents(
                    storage_path('logs/job_nearby_notifications.txt'),
                    "[" . now() . "] 🔎 Searching for nearby drivers for job ID: {$job->id}" . PHP_EOL,
                    FILE_APPEND
                );

                $response = $this->fcmService->sendNotification($fcmTokenDriver, $title, $body, $notificationData);
                JobCustomerDriverNotification::updateOrCreate(
                    ['job_id' => $job->id, 'driver_id' => $driver->id],   // unique pair
                    [
                        'sent_at'      => now(),
                        'status'       => $response ? 'sent' : 'failed',
                        'fcm_response' => $response ? json_encode($response) : null,
                    ]
                );
                if ($response) {
                    Log::info("✅ Notification successfully sent to driver ID: {$driver->id}, Response: " . json_encode($response));
                    file_put_contents(
                        storage_path('logs/job_nearby_notifications.txt'),
                        "[" . now() . "] 🔎 Notification successfully sent to driver ID: {$driver->id}" . PHP_EOL,
                        FILE_APPEND
                    );
                } else {
                    Log::error("❌ Failed to send notification to driver ID: {$driver->id}");
                    file_put_contents(
                        storage_path('logs/job_nearby_notifications.txt'),
                        "[" . now() . "] 🔎 Failed to send notification to driver ID: {$driver->id}" . PHP_EOL,
                        FILE_APPEND
                    );
                }
            } else {
                Log::warning("⚠️ No FCM token found for driver ID: {$driver->id}");
            }
        }
    }

    public function loginNew(Request $request)
    {
        $rules = [
            'phone_number' => 'required|numeric|digits:10',
            'country_code' => 'required',
            'fcm_token' => 'nullable|string'
        ];

        $messages = [
            'phone_number.required' => 'The phone number fsield is required.',
            'phone_number.numeric' => 'The phone number must be a valid number.',
            'phone_number.digits' => 'The phone number must be exactly 10 digits.',
            'fcm_token.string' => 'The FCM token must be a string.',
            'country_code.required' => 'The country code is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'error' => true,
                'message' => $validator->errors()->first()
            ];
            return response()->json($response);
        }

        $credentials = $request->only('phone_number');
        $countryCode = ltrim($request->country_code, '+');

        $driverAttempt = $request->phone_number;
        $assistantAttempt = $request->phone_number;
        // dd($assistantAttempt);
        if ($driverAttempt) {
            $user = Driver::where('phone_number', $driverAttempt)->where('country_code', $countryCode)->first();
            if ($user) {

                // $role = $user->employee_type == 0 ? 'Driver' :  'Assistant';
                $role = $user->employee_type == "2"
                    ? 'Job Applicant'
                    : ($request->employee_type == "1"
                        ? 'Assistant'
                        : 'Driver');

                if ($request->has('fcm_token')) {
                    $user->fcm_token = $request->fcm_token;
                    $user->save();
                }
                $vehicle_verify = Vehicle::where('driver_id', $user->id)->get();
                $driver_proof = DriverProof::where('driver_id', $user->id)->get();
                $is_verify = ($driver_proof && $driver_proof->isNotEmpty() && $driver_proof->every(fn($proof) => $proof->status == 1)) ? 1 : 0;
                $vehicle_verified = ($vehicle_verify && $vehicle_verify->isNotEmpty()) ? 1 : 0;
                $userArray = $user->toArray();
                $userArray['is_verified'] = (string) $is_verify;
                $userArray['vehicle_verified'] = (string) $vehicle_verified;
                $userArray['isVerifiedDriver'] = $user->status;
                $userArray['is_service_kids'] = (string) $user->is_service_kids;

                $userArray['isOnline'] = 0;
                $userArray['isAvailble'] = 0;
                $userArray['login_status'] = (string) $userArray['login_status'];

                //changed
                $userArray['status'] = (string) $user->status;
                $userArray['wallet_balance'] = (string) $user->wallet_balance;
                $userArray['language'] = (string) $user->language;
                $userArray['state_id'] = (string) $user->state_id;
                $userArray['country_id'] = (string) $user->country_id;
                $userArray['earnings'] = (string) $user->earnings;
                $userArray['is_service_kids'] = (string) $user->is_service_kids;
                $userArray['provider_id'] = (string) $user->provider_id;
                $userArray['created_by'] = (string) $user->created_by;
                $userArray['role_id'] = (string) $user->role_id;
                $userArray['is_applicant'] = $user->is_applicant ? "1" : "0";
                $userArray['is_on_special_assistance'] = (string) $user->is_on_special_assistance;
                $userArray['phone_verified'] = (string) $user->phone_verified;
                $userArray['email_verified'] = (string) $user->email_verified;
                $userArray['age'] = (string) $user->age;
                $userArray['working_hours'] = (string) $user->aworking_hours;

                $userArray['is_driver_online'] = (string) $user->is_driver_online;
                $userArray['latitude'] = (string) $user->latitude;
                $userArray['longitude'] = (string) $user->longitude;
                $userArray['isVerifiedDriver'] = (string) $user->status;
                $userArray['isOnline'] = (string) $user->isOnline;
                $userArray['isAvailble'] = (string) $user->isAvailble;
                $userArray['special_assistant_id'] = (string) $user->special_assistant_id;

                array_walk_recursive($userArray, function (&$value) {
                    $value = $value ?? '';
                });

                $token = $user->createToken('driverToken')->accessToken;

                if ($token) {
                    DB::table('fcm_tokens')->insert([
                        'fcm_token' => $request->fcm_token,
                        'token' => $token,
                        'driver_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                if ($token) {
                    $user->token = $token;
                    $user->save();
                }

                return $this->sendResponse([
                    'user' => $userArray,
                    'role' => $role,
                    'token' => $token,
                ], 'Driver login successfully');
            } else {
                $response = [
                    'success' => false,
                    'error' => true,
                    'message' => "User Not Found"
                ];
                return response()->json($response);
            }
        } else if ($assistantAttempt) {
            $user = Driver::where('phone_number', $assistantAttempt)->where('country_code', $countryCode)->first();
            if ($user) {
                $role = $user->employee_type == 0 ? 'Assistant' :  '';
                if ($request->has('fcm_token')) {
                    $user->fcm_token = $request->fcm_token;
                    $user->save();
                }

                $driver_proof = DriverProof::where('driver_id', $user->id)->get();
                $is_verify = ($driver_proof && $driver_proof->isNotEmpty() && $driver_proof->every(fn($proof) => $proof->status == 1)) ? 1 : 0;


                $userArray = $user->toArray();
                array_walk_recursive($userArray, function (&$value) {
                    $value = $value ?? '';
                });
                $userArray['is_verified'] = $is_verify;
                $userArray['isVerifiedDriver'] = "";
                $userArray['is_service_kids'] = "";

                $userArray['isOnline'] = 0;
                $userArray['isAvailble'] = 0;
                $userArray['login_status'] = "";

                //changed
                $userArray['status'] = "";
                $userArray['business_name'] = "";
                $userArray['business_address'] = "";
                $userArray['main_line_phone'] = "";
                $userArray['business_tdlr'] = "";
                $userArray['business_ein'] = "";
                $userArray['agent_contact_info'] = "";
                $userArray['hear_about_tug'] = "";
                $userArray['request_territory'] = "";
                $userArray['dispatch_system'] = "";
                $userArray['year_business'] = "";
                $userArray['electronic_signature'] = "";
                $userArray['social_id'] = "";
                $userArray['social_type'] = "";
                $userArray['electronic_signature'] = "";
                $userArray['salt'] = "";
                $userArray['invite_code'] = "";
                $userArray['referral_code'] = "";
                $userArray['check_all'] = "";
                $userArray['gender'] = "";
                $userArray['profile_description'] = "";
                $userArray['driver_certificate'] = "";
                $userArray['phone_verified'] = "";
                $userArray['email_verified'] = "";
                $userArray['service_ids'] = "";
                $userArray['postal_code'] = "";
                $userArray['device_type'] = "";
                $userArray['device_token'] = "";
                $userArray['login_token'] = "";
                $userArray['reset_pass_token'] = "";
                $userArray['service_description'] = "";
                $userArray['currency'] = "";
                $userArray['last_seen'] = "";
                $userArray['account_holder_name'] = "";
                $userArray['bank_name'] = "";
                $userArray['bank_location'] = "";
                $userArray['bank_code'] = "";
                $userArray['bank_account_number'] = "";
                $userArray['bank_state_id'] = "";
                $userArray['invite_code'] = "";
                $userArray['availble_slots'] = "";
                $userArray['address'] = "";
                $userArray['city'] = "";
                $userArray['payment_email'] = "";
                $userArray['driver_pin'] = "";
                $userArray['license_number'] = "";
                $userArray['expiry_date'] = "";
                $userArray['service_id'] = "";
                $userArray['deleted_at'] = "";
                $userArray['salary_type'] = "";
                $userArray['is_created_from'] = "";
                $userArray['image_url'] = "";
                $userArray['manage_document'] = "";
                $userArray['manage_bankdetails'] = "";
                $userArray['driver_availiblity'] = "";

                $userArray['wallet_balance'] = "";
                $userArray['language'] = "";
                $userArray['state_id'] = "";
                $userArray['country_id'] = "";
                $userArray['earnings'] = "";
                $userArray['is_service_kids'] = "";
                $userArray['provider_id'] = "";
                $userArray['role_id'] = (string) $user->role_id;
                $userArray['is_on_special_assistance'] = "";
                $userArray['phone_verified'] = "";
                $userArray['email_verified'] = "";
                $userArray['age'] = (string) $user->age;
                $userArray['working_hours'] = "";

                $userArray['is_driver_online'] = "";
                $userArray['latitude'] = "";
                $userArray['longitude'] = "";
                $userArray['isVerifiedDriver'] = "";
                $userArray['isOnline'] = "";
                $userArray['isAvailble'] = "";
                $userArray['birth_date'] = $userArray['dob'];
                $userArray['special_assistant_id'] = (string) $userArray['special_assistant_id'];
                $userArray['created_by'] = (string) $userArray['created_by'];


                unset($userArray['dob']);
                unset($userArray['password']);

                $token = $user->createToken('assistantToken')->accessToken;


                if ($token) {
                    $user->token = $token;
                    $user->save();

                    DB::table('fcm_tokens')->insert([
                        'fcm_token' => $request->fcm_token,
                        'token' => $token,
                        'assistant_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return $this->sendResponse([
                    'user' => $userArray,
                    'role' => $role,
                    'token' => $token,
                ], 'Assistant login successfully');
            } else {
                $response = [
                    'success' => false,
                    'error' => true,
                    'message' => "User Not Found"
                ];
                return response()->json($response);
            }
        } else {
            return $this->sendError('Invalid credentials. Please check your phone number.', [], 200);
        }
    }

    public function vehicleLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'license_plate_number' => 'required|string',
        ], [
            'latitude.required' => 'Latitude is required.',
            'latitude.numeric' => 'Latitude must be a number.',
            'longitude.required' => 'Longitude is required.',
            'longitude.numeric' => 'Longitude must be a number.',
            'license_plate_number.required' => 'License plate number is required.',
            'license_plate_number.string' => 'License plate number must be a valid string.',
        ]);

        $vehicle = Vehicle::where('license_plate_number', $request->license_plate_number)->first();

        if (!$vehicle) {
            return response()->json(['success' => 'false', 'message' => 'Vehicle not found'], 404);
        }


        $location = VehicleLocation::updateOrCreate(
            ['vehicle_id' => $vehicle->id],
            ['latitude' => $request->latitude, 'longitude' => $request->longitude]
        );


        $vehicle->latitude = $request->latitude;
        $vehicle->longitude = $request->longitude;
        $vehicle->save();

        return response()->json([
            'message' => 'Vehicle location saved successfully',
            'data' => [
                'vehicle' => $vehicle,
                'location' => $location,
            ],
        ]);
    }

    public function customerScheduledJob(Request $request)
    {
        $user = Auth::guard('customer-api')->user();
        $perPage = $request->get('per_page', 10);
        $jobs = Job::with([
            'customer',
            'service',
            'serviceCategory',
            'vendor',
            'provider',
            'specialAssistance',
            'jobLocations',
            'driver',
        ])
            ->leftJoin('route', 'jobs.route_id', '=', 'route.id')
            ->where(function ($query) {
                $query->orWhere('jobs.status', 10)
                    ->orWhere('jobs.status', 11);
            })
            ->where('customer_id', $user->id)
            ->select('jobs.*', 'route.name as route_name')
            // ->whereDate('jobs.job_date', '>=', now()->toDateString())
            // ->orderBy('jobs.job_date', 'desc')
            // ->orderBy('jobs.scheduled_time', 'desc')
            ->orderBy('jobs.id', 'desc')

            ->paginate($perPage);

        // dd($jobs);
        $data = $jobs->getCollection()->map(function ($job) {
            $route = Route::find($job->route_id);
            $driver = $route ? Driver::find($route->driver_id) : null;

            $verificationTypes = explode(',', $job->service->verification_type ?? '');
            $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
            $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
            $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
            $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
            $timezone = $timezoneSetting->time_zone ?? 'UTC';

            if (!empty($job->scheduled_time) && !empty($job->job_date)) {
                $combinedDateTime = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
                    ->setTimezone($timezone);

                $scheduledTime = $combinedDateTime->format('H:i:s');
                $job_date = $combinedDateTime->format('Y-m-d');
            } else if (!empty($job->job_date && empty($job->scheduled_time))) {
                $combinedDateTime = Carbon::parse($job->job_date);
                $job_date = $combinedDateTime->format('Y-m-d');
                $scheduledTime = '';
            } else {
                $scheduledTime = '';
                $job_date = '';
            }


            // $preQuestions = DB::table('inspection_form')
            //     ->where('service_id', $job->service_id)
            //     ->where('questions_type', 'pre job')
            //     ->get()
            //     ->map(function ($question) {
            //         $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

            //         $inspectionAnswer = DB::table('inspection_answers')
            //             ->where('inspection_form_id', $question->id)
            //             ->first();

            //         $driverId = $inspectionAnswer->driver_id ?? null;
            //         $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

            //         $isAnswer = $driverId !== null ? 1 : 0;

            //         if ($questionType === '0') {
            //             return [
            //                 'id' => $question->id,
            //                 'question' => $question->questions ?? "",
            //                 'type' => $questionType,
            //                 'option' => new \stdClass(),
            //                 'is_answer' => $isAnswer,
            //                 'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
            //             ];
            //         } else {
            //             $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

            //             $optionsObject = new \stdClass();
            //             $answersObject = new \stdClass();

            //             foreach ($optionsArray as $index => $option) {
            //                 $optionsObject->$index = $option;
            //                 $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
            //             }

            //             return [
            //                 'id' => $question->id,
            //                 'question' => $question->questions ?? "",
            //                 'type' => $questionType,
            //                 'option' => $optionsObject,
            //                 'is_answer' => $isAnswer,
            //                 'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
            //             ];
            //         }
            //     });

            // $postQuestions = DB::table('inspection_form')
            //     ->where('service_id', $job->service_id)
            //     ->where('questions_type', 'post job')
            //     ->get()
            //     ->map(function ($question) {
            //         $questionType = isset($question->status_type) ? (string) $question->status_type : '0';

            //         $inspectionAnswer = DB::table('inspection_answers')
            //             ->where('inspection_form_id', $question->id)
            //             ->first();

            //         $driverId = $inspectionAnswer->driver_id ?? null;
            //         $answers = isset($inspectionAnswer->answers) ? explode(',', $inspectionAnswer->answers) : [];

            //         $isAnswer = $driverId !== null ? 1 : 0;

            //         if ($questionType === '0') {
            //             return [
            //                 'id' => $question->id,
            //                 'question' => $question->questions ?? "",
            //                 'type' => $questionType,
            //                 'option' => new \stdClass(),
            //                 'is_answer' => $isAnswer,
            //                 'answers' => $isAnswer ? ['driver_id' => $driverId, 'answer' => $inspectionAnswer->answers ?? ""] : new \stdClass()
            //             ];
            //         } else {
            //             $optionsArray = !empty($question->checkbox_question) ? explode(',', $question->checkbox_question) : [];

            //             $optionsObject = new \stdClass();
            //             $answersObject = new \stdClass();

            //             foreach ($optionsArray as $index => $option) {
            //                 $optionsObject->$index = $option;
            //                 $answersObject->$index = isset($answers[$index]) && $answers[$index] == '1' ? true : false;
            //             }

            //             return [
            //                 'id' => $question->id,
            //                 'question' => $question->questions ?? "",
            //                 'type' => $questionType,
            //                 'option' => $optionsObject,
            //                 'is_answer' => $isAnswer,
            //                 'answers' => $isAnswer ? array_merge(['driver_id' => $driverId], (array) $answersObject) : new \stdClass()
            //             ];
            //         }
            //     });

            $subscription = $job->is_it_subscription == 1
                ? DB::table('subscriptions')->where('job_id', $job->id)->first()
                : '';



            return [
                'job_id' => $job->id,
                'job_date' => $job_date,
                'customer_id' => $job->customer_id,
                'service_id' => $job->service_id,
                'service_category_id' => $job->category_id,
                'vendor_id' => $job->vendor_id,
                'route_id' => $job->route_id ?? "",
                'driver_name' => $driver ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
                'driver_phone_number' => $driver->phone_number ?? "",
                'customer_name' => isset($job->customer)
                    ? "{$job->customer->first_name} {$job->customer->middle_name} {$job->customer->last_name}"
                    : "",
                'customer_bith_date' => $job->customer->birth_date ?? "",
                'customer_weight' => $job->customer->weight ?? "",
                'customer_gender' => $job->customer->gender ?? "",
                'customer_number' => $job->customer->phone_number ?? "",
                'customer_special_assistants' => !empty($job->customer->special_assistant_ids)
                    ? SpecialAssistance::whereIn(
                        'id',
                        explode(',', $job->customer->special_assistant_ids)
                    )->pluck('name')->implode(', ')
                    : "",
                'notes' => $job->customer->notes ?? "",
                'job_notes' => $job->notes ?? "",
                'service_name' => $job->service->service_name ?? '',
                'verification_type' => [
                    'document' => $documentVerification,
                    'signature' => $signatureVerification,
                    'none' => $noneVerification,
                    'otp' => $otpVerification,
                ],
                'description' => $job->description ?? '',
                'otp' => $job->otp,
                'service_category_name' => $job->serviceCategory->category_name ?? '',
                'route_name' => $job->route_name ?? '',
                'price' => $job->price,
                'locations' => $job->jobLocations->map(function ($location) {
                    return [
                        'pickup_address' => $location->pickup_address,
                        'pickup_latitude' => $location->pickup_lat,
                        'pickup_longitude' => $location->pickup_long,
                        'drop_address' => $location->drop_address,
                        'drop_latitude' => $location->drop_lat,
                        'drop_longitude' => $location->drop_long,
                    ];
                }),
                'vendor' => $job->vendor->name ?? '',
                'provider' => $job->provider->name ?? '',
                'special_assistance' => $job->specialAssistance->name ?? '',
                'status' => strval($job->status ?? ''),
                'is_payment_received' => $job->is_payment_received ?? 0,
                'is_created_from' => $driver->is_created_from ?? ($job->provider ? 'provider' : 'freelancer'),
                'document_url' => $job->document_url ?? "",
                // 'pre_question' => $preQuestions,
                // 'post_question' => $postQuestions,
                'scheduled_time' => $scheduledTime ?? '',
                'is_subscription' => $job->is_it_subscription ?? 0,
                'subscription' => $subscription ? [
                    'job_id' => $subscription->job_id,
                    'start_date' => $subscription->start_date_time,
                    'end_date' => $subscription->end_date_time,
                    'sunday' => $subscription->sunday,
                    'monday' => $subscription->monday,
                    'tuesday' => $subscription->tuesday,
                    'wednesday' => $subscription->wednesday,
                    'thursday' => $subscription->thursday,
                    'friday' => $subscription->friday,
                    'saturday' => $subscription->saturday,
                    'status' => $subscription->status,
                ] : (object) [],
                // 'type'=>
            ];
        });
        // dd($data);

        $response = [
            'success' => true,
            'data' => $data,
            'current_page' => $jobs->currentPage(),
            'last_page' => $jobs->lastPage(),
            'per_page' => $jobs->perPage(),
            'total' => $jobs->total(),
            'message' => 'Jobs retrieved successfully'
        ];

        return response()->json($response);
    }

    public function assignedPlugableJob(Request $request)
    {
        $driver = Auth::guard('driver-api')->user();
        // dd('asd');

        $request->validate([
            'job_id' => 'required',
        ]);

        $job = PluggableJob::find($request->job_id);
        // dd($job);
        if (!$job) {
            return response()->json([
                'success' => false,
                'message' => 'Job not Found.'
            ], 404);
        }

        if ($job->driver_id && $job->driver_id != $driver->id) {
            return response()->json([
                'success' => false,
                'message' => 'Job already assigned to another driver.'
            ], 409);
        }



        $job->driver_id = $driver->id;
        $job->status = 1;
        $job->scan_date = now()->toDateString();
        $job->scan_time = now()->toTimeString();
        $job->save();

        ScanPluggableJob::updateOrCreate(
            ['driver_id' => $driver->id, 'job_id' => $job->id],
            [
                'scan_date' => now()->toDateString(),
                'scan_time' => now()->toTimeString(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Job assigned successfully.',
            'job' => [
                'id' => $job->id,
                'pickup_address' => $job->pickup_address,
                'drop_address' => $job->drop_address,
                'notes' => $job->notes,
                'pickup_lat' => $job->pickup_lat,
                'pickup_lon' => $job->pickup_lon,
                'drop_lat' => $job->drop_lat,
                'drop_lon' => $job->drop_lon,
                'driver_id' => $job->driver_id,
            ]
        ]);
    }

    public function getOptimizedRoute()
    {
        $driver = Auth::guard('driver-api')->user();

        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $driverId = $driver->id;

        $jobs = PluggableJob::with('customer')
            ->where('driver_id', $driverId)
            ->whereNotNull('pickup_lat')
            ->whereNotNull('pickup_lon')
            ->whereNotNull('drop_lat')
            ->whereNotNull('drop_lon')
            ->whereNot('status', 3)
            ->get();

        // dd($jobs);

        if ($jobs->isEmpty()) {
            return response()->json(['error' => true, 'success' => false, 'message' => 'No jobs found for this driver.'], 404);
        }

        $start = $jobs->first();
        $startLat = $start->pickup_lat;
        $startLon = $start->pickup_lon;
        $sorted = collect();

        while ($jobs->isNotEmpty()) {
            $nearest = $jobs->sortBy(function ($job) use ($startLat, $startLon) {
                return $this->haversine($startLat, $startLon, $job->drop_lat, $job->drop_lon);
            })->first();

            $sorted->push($nearest);
            $startLat = $nearest->drop_lat;
            $startLon = $nearest->drop_lon;
            $jobs = $jobs->reject(fn($j) => $j->id === $nearest->id);
        }

        foreach ($sorted as $job) {
            $job->status = 2;
            $job->save();

            $scanGroup = \App\Models\ScanGroup::create([
                'driver_id' => $driver->id,
                'scanned_at' => now(),
            ]);

            foreach ($sorted as $job) {
                $job->status = 2;
                $job->save();

                ScanPluggableJob::updateOrCreate(
                    ['driver_id' => $driver->id, 'job_id' => $job->id],
                    [
                        'scan_date' => now()->toDateString(),
                        'scan_time' => now()->toTimeString(),
                        'scan_group_id' => $scanGroup->id,
                    ]
                );
            }
        }


        return response()->json([
            'error' => false,
            'success' => true,
            'start_point' => ['lat' => $start->pickup_lat, 'lon' => $start->pickup_lon],
            'optimized_routes' => $sorted->map(function ($job) {
                return [
                    'id' => $job->id,
                    'drop_address' => $job->drop_address,
                    'drop_lat' => $job->drop_lat,
                    'drop_lon' => $job->drop_lon,
                    'notes' => $job->notes,
                    'is_signature' => $job->is_signature,
                    'status' => $job->status,
                    'current_status' => $job->status == 1 ? 'assign' : ($job->status == 2 ? 'running' : 'unknown'),
                    'customer' => $job->customer
                        ? collect($job->customer->toArray())->map(fn($val) => $val ?? '')->toArray()
                        : [],

                ];
            })->values()
        ]);
    }



    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 3958.8;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function getScannedJobs(Request $request)
    {
        $driver = Auth::guard('driver-api')->user();

        if (!$driver) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $jobs = PluggableJob::where('driver_id', $driver->id)
            ->orderByDesc('created_at')
            ->whereNot('status', 3)
            ->get();

        if ($jobs->isEmpty()) {
            return response()->json([
                'success' => true,
                'error' => false,
                'message' => 'No jobs scanned yet.',
                'jobs' => []
            ]);
        }


        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Scanned jobs retrieved successfully.',
            'jobs' => $jobs->map(function ($job) {
                return [
                    'id' => $job->id,
                    'pickup_address' => $job->pickup_address,
                    'drop_address' => $job->drop_address,
                    'notes' => $job->notes,
                    'pickup_lat' => $job->pickup_lat,
                    'pickup_lon' => $job->pickup_lon,
                    'drop_lat' => $job->drop_lat,
                    'drop_lon' => $job->drop_lon,
                    'status' => $job->status,
                    'current_status' => match ($job->status) {
                        "1" => 'assigned',
                        "2" => 'job_started',
                        "3" => 'completed',
                        "4" => 'arrived',
                        default => 'unknown',
                    },
                    'created_at' => $job->created_at->toDateTimeString(),
                ];
            })
        ]);
    }

    public function pluggablejobsupdatestatus(Request $request)
    {
        $driver = Auth::guard('driver-api')->user();

        $messages = [
            'job_id.required' => 'Job ID is required.',
            'job_id.exists' => 'The selected job does not exist.',
            'status.required' => 'Status is required.',
            'status.integer' => 'Status must be an integer.',
            'pluggable_signature_image_driver' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'total_distance' => 'required',
            'total_distance.required' => 'total distance is required.',
        ];

        $validator = Validator::make($request->all(), [
            'job_id' => 'required|exists:pluggable_jobs,id',
            'status' => 'required|integer',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => true,
                'message' => 'Validation error.',
                'errors' => $validator->errors()
            ], 422);
        }
        $driver_image = $request->file('pluggable_signature_image_driver');

        $job = PluggableJob::find($request->job_id);
        $job->status = $request->status;
        $job->total_distance = $request->total_distance ?? null;
        $job->save();
        $job->refresh();

        if ($request->hasFile('pluggable_signature_image_driver') || $driver_image) {
            $existingSignature = $job->getMedia('pluggable_signature_image_driver');
            if ($existingSignature->isNotEmpty()) {
                foreach ($existingSignature as $media) {
                    $media->delete();
                }
            }

            $job->clearMediaCollection('pluggable_signature_image_driver');
            $job->addMedia($request->file('pluggable_signature_image_driver'))->toMediaCollection('pluggable_signature_image_driver');
        }


        return response()->json([
            'success' => true,
            'error' => false,
            'message' => 'Job status updated successfully.',
            'data' => [
                'job_id' => $job->id,
                'pickup_address' => $job->pickup_address,
                'drop_address' => $job->drop_address,
                'notes' => $job->notes,
                'pickup_lat' => $job->pickup_lat,
                'pickup_lon' => $job->pickup_lon,
                'drop_lat' => $job->drop_lat,
                'drop_lon' => $job->drop_lon,
                'status' => $job->status,
                'total_distance' => $job->total_distance,
                'is_signature' => $job->is_signature,
                'current_status' => match ((int) $job->status) {
                    1 => 'assigned',
                    2 => 'running',
                    3 => 'completed',
                    4 => 'arrived',
                    5 => 'canceled',
                    default => 'unknown',
                },
                'created_at' => $job->created_at->toDateTimeString(),
            ]
        ]);
    }
}
