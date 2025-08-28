<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\SendNotificationJob;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Job\BulkDestroyJob;
use App\Http\Requests\Admin\Job\DestroyJob;
use App\Http\Requests\Admin\Job\IndexJob;
use App\Http\Requests\Admin\Job\StoreJob;
use App\Http\Requests\Admin\Job\UpdateJob;
use App\Models\Job;
use App\Models\VendorSetPricing;
use Illuminate\Support\Arr;
use App\Models\ProfileSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Models\City;
use App\Models\Subscription;
use Brackets\AdminAuth\Models\AdminUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminNotification;
use App\Models\JobLocation;
use App\Models\Customer;
use Carbon\Carbon;
use App\Services\FCMService;
use App\Models\DriverAvailiblity;
use App\Models\Provider;
use App\Models\Driver;
use App\Models\ServiceCategory;
use App\Models\SpecialAssistance;
use App\Models\Service;
use App\Models\Route;
use App\Models\CancellationPolicy;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class JobsController extends Controller
{

    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }
    /**
     * Display a listing of the resource.
     *
     * @param IndexJob $request
     * @return array|Factory|View
     */
    public function index(IndexJob $request)
    {
        $status = $request->query('status');
        $pendingstatus = $request->query('pending');
        $processingstatus = $request->query('process');
        $completedstatus = $request->query('completed');
        $latest = $request->query('latest');
        $routeid = $request->query('route_id');
        $is_archive = $request->query('is_archive');
        $job_date = $request->query('job_date');
        $scheduledSort = $request->query('scheduled_sort');

        $id = auth()->guard('admin')->user()->id;

        $profileSetting = ProfileSetting::where('admin_id', $id)->first();
        $time_format = $profileSetting->time_format ?? 'HH:mm';
        $timezone = $profileSetting->time_zone ?? 'UTC';
        // DB::enableQueryLog();
        $data = AdminListing::create(Job::class)->processRequestAndGet(
            $request,
            [
                // Include jobs.* first, then add aliases from joined tables
                'jobs.*',
                'category.category_name as category_name'
            ],
            [
                // columns to search in
                'job_number',
                'pickup_address',
                'drop_location',
                'status',
                'customer.first_name',
                'customer.last_name',
                'driver.first_name',
                'driver.last_name',
                'category.category_name'
            ],
            function ($query) use (
                $id,
                $routeid,
                $pendingstatus,
                $processingstatus,
                $completedstatus,
                $latest,
                $status,
                $is_archive,
                $job_date,
                $scheduledSort,
                $timezone
            ) {
                $query->leftJoin('customers as customer', 'jobs.customer_id', '=', 'customer.id');
                $query->leftJoin('route as rout', 'jobs.route_id', '=', 'rout.id');
                $query->leftJoin('drivers as driver', 'rout.driver_id', '=', 'driver.id');
                $query->leftJoin('service_categories as category', 'jobs.category_id', '=', 'category.id');
                $query->with(['customer', 'category', 'feedbacks']);

                if ($pendingstatus) {
                    $query->whereNull('jobs.route_id');
                }

                if ($processingstatus) {
                    $query->where('jobs.status', $processingstatus);
                }

                if ($completedstatus) {
                    $query->where('jobs.status', $completedstatus);
                }

                $query->where('jobs.is_archive', $is_archive === 'archive' ? 1 : 0);

                if ($status) {
                    $statusMap = [
                        "Pending" => 1,
                        "Canceled" => 7,
                        "Scheduled" => 11,
                        "New_Ride_Requested" => 10,
                        "Completed" => 8,
                    ];
                    if (isset($statusMap[$status])) {
                        $query->where('jobs.status', $statusMap[$status]);
                    }
                }

                if ($id == 1) {
                    $query->when($routeid === 'assigned', fn($q) => $q->whereNotNull('jobs.route_id'))
                        ->when($routeid === 'not_assigned', fn($q) => $q->whereNull('jobs.route_id'));
                } elseif (auth()->user()->hasRole('Provider')) {
                    $providerIds = \App\Models\Provider::where('admin_id', $id)->pluck('id');
                    $query->whereIn('jobs.provider_ids', $providerIds);
                    $query->when($routeid === 'assigned', fn($q) => $q->whereNotNull('jobs.route_id'))
                        ->when($routeid === 'not_assigned', fn($q) => $q->whereNull('jobs.route_id'));
                } else {
                    $query->where('jobs.created_by', $id);
                    $query->when($routeid === 'assigned', fn($q) => $q->whereNotNull('jobs.route_id'))
                        ->when($routeid === 'not_assigned', fn($q) => $q->whereNull('jobs.route_id'));
                }

                if ($job_date) {
                    $query->whereDate('jobs.job_date', $job_date);
                }
                // dd($scheduledSort);
                if ($scheduledSort) {
                    $direction = strtolower($scheduledSort) === 'desc' ? 'DESC' : 'ASC';

                    $query->orderByRaw("
        CAST(CONCAT(jobs.job_date, ' ', IFNULL(jobs.scheduled_time, '00:00:00')) AS DATETIME) {$direction}
        ");
                }

                // dd(DB::getQueryLog());
            }
        );

        $data->load(['customer', 'servicecategory', 'service', 'subscriptions', 'jobLocations']);

        $data->each(function ($job) {
            $job->special_assistant_names = $job->special_assistant_names;
        });
        $subscriptions = Subscription::pluck('job_id')->toArray();

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return ['bulkItems' => $data->pluck('id')];
            }
            return ['data' => $data];
        }

        return view('admin.job.index', [
            'data' => $data,
            'subscriptions' => $subscriptions,
            'statuss' => Job::getstatus(),
            'timeFormat' => $time_format,
            'profileSetting' => $profileSetting ?? [],
        ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View\
     *



     */
    public function create()
    {
        $id = auth()->guard('admin')->user()->id;
        $time_format = ProfileSetting::where('admin_id', $id)->value('time_format');

        // dd($time_format);
        // $foramt =
        $provider = Provider::where('admin_id', $id)->first();
        $vendor_id = null;
        $today_date = Carbon::today()->toDateString();
        // dd($today_date);

        if (!$provider) {
            $vendorId = $id;

            $driverRouteIds = Route::whereHas('driver', function ($query) use ($vendorId) {
                $query->whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$vendorId]);
            })->pluck('id')->toArray();

            $vehicleRouteIds = Route::whereHas('vehicle', function ($query) use ($vendorId) {
                $query->whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$vendorId]);
            })->pluck('id')->toArray();

            $allRouteIds = array_unique(array_merge($driverRouteIds, $vehicleRouteIds));

            $routes = Route::with(['driver', 'assistant', 'vehicle'])
                ->whereIn('id', $allRouteIds)
                ->get();
            // dd($routes);
        } else {
            $routes = Route::with(['driver', 'assistant', 'vehicle'])
                ->where('provider_id', $provider->id)
                ->get();
        }


        $modelroles = DB::table('model_has_roles')->where('model_id', $id)->first();
        $providerpermission = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Provider')->first();
        $vendor = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Vendor')->first();

        // Fetch providers based on the user's role
        if ($vendor) {
            // If the user is a Vendor, filter providers where the authenticated user's ID is in the `approve_vendor_id` column
            $providers = Provider::whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$id])->get();
        } else {
            // If the user is not a Vendor, fetch all providers (or based on other conditions)
            $providers = Provider::all();
        }

        // Fetch customers and vendors based on the user's role
        if (auth()->user()->hasRole('Vendor')) {
            $vendors = Vendor::where('admin_id', $id)->where('status', 1)->get();
            // dd($vendors);
            $vendor_Id = Vendor::where('admin_id', $id)->select('id')->first();
            $vendor_id = $vendor_Id->id;
            // dd( $vendor_id);
            $customers = Customer::where('created_by', $id)->where('status', 1)->get();
        } else {
            if ($id == 1) {
                $customers = Customer::where('status', 1)->get();
                $vendors = Vendor::all();
            } else {
                $customers = Customer::where('created_by', $id)
                    ->where('status', 1)
                    ->select('id', DB::raw("CONCAT(first_name ,' ', last_name) AS name"))
                    ->get();
                $vendors = Vendor::where('status', 1)->where('created_by', $id)->get();
            }
        }

        // $customer_special_assistants = $customers->special_assistant_ids;


        $job = "";

        $services = Service::where('status', 1)->get();

        // if ($id == 1) {
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // $servicecategories = ServiceCategory::where('status', 1)->get();

        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        // $servicecategories = ServiceCategory::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $vendor ? explode(',', $vendor->vendor_selected_service_categories) : [];
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            // $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
            // dd( $specialassistants);
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
        } else {
            $servicecategories = ServiceCategory::where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
            //  dd( $specialassistants);
        }

        // dd($specialassistants);

        $this->authorize('admin.job.create');
        // dd($time_format);
        return view('admin.job.create', [
            'job' => $job,
            'providerid' => $provider->id ?? 0,
            'today_date' => $today_date,
            // 'customer_special_assistants' => $customer_special_assistants,
            'customers' => $customers,
            'time_format' => $time_format ?? 'HH:mm',
            'vendor_id' => $vendor_id,
            'servicecategories' => $servicecategories ?? collect([]),
            'services' => $services,
            'providers' => $providers,
            'vendors' => $vendors,
            'providerpermission' => $providerpermission,
            'vendorpermission' => $vendor,
            'specialassistants' => $specialassistants,
            'selectedproviderids' => $job->provider_ids ?? '',
            'statuss' => Job::getstatus(),
            'vendor_login_id' => $id ?? '',
            // 'time_format' => $appSettings->time_format ?? 'HH:mm',
            'routes' => $routes->map(function ($route) {
                return [
                    'id' => $route->id,
                    'name' => $route->name,
                    'driver' => $route->driver ? [
                        'id' => $route->driver->id,
                        'name' => $route->driver->first_name . ' ' . $route->driver->last_name,
                        'employee_type' => $route->driver->employee_type
                    ] : null,
                    'assistant' => $route->assistant ? [
                        'id' => $route->assistant->id,
                        'name' => $route->assistant->first_name . ' ' . $route->assistant->last_name,
                        'employee_type' => $route->assistant->employee_type
                    ] : null,
                    'vehicle' => $route->vehicle ? [
                        'id' => $route->vehicle->id,
                        'name' => $route->vehicle->name,
                        'vehicle_number' => $route->vehicle->vehicle_number
                    ] : null
                ];
            }),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreJob $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreJob $request)
    // {
    //    dd($request->all());

    //     // dd($request->days);

    //     $areamanager = auth()->user()->hasRole('Provider');

    //     $admin = auth()->user()->hasRole('Administrator');
    //     $city = City::whereNotnull('latitude')->get();

    //     $id = auth()->guard('admin')->user()->id;

    //     $provider = Provider::where('admin_id', $id)->first();
    //     // dd($provider);

    //     $sanitized = $request->getSanitized();

    //     // dd($request->subscription_scheduled_time);

    //     // if($sanitized['scheduled_time'] && $sanitized['scheduled_time']){
    //     //     dd($sanitized['scheduled_time']);
    //     // }

    //     // Extract only the ID fields from the request and sanitize them
    //     $sanitized['subscription_scheduled_time'] = $request->subscription_scheduled_time ?? null;
    //     $sanitized['customer_id'] = $request->customer_id['id'] ?? null;
    //     $sanitized['service_id'] = $request->service_id['id'] ?? null;
    //     $sanitized['category_id'] = $request->category_id['id'] ?? null;
    //     $sanitized['vendor_id'] = $request->vendor_id['id'] ?? null;
    //     $sanitized['special_assistant_id'] = $request->special_assistant_id['id'] ?? null;
    //     $sanitized['route_id'] = $request->route_id['id'] ?? null;
    //     $sanitized['total_distance'] = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    //     $sanitized['total_amount'] = (int) filter_var($request->total_amount, FILTER_SANITIZE_NUMBER_INT);

    //     // dd($sanitized['provider_ids']);
    //     // dd($sanitized['total_distance']);
    //     $sanitized['provider_ids'] = $admin
    //         ? (is_array($request->provider_ids) && isset($request->provider_ids['id'])
    //             ? $request->provider_ids['id']
    //             : null)
    //         : $provider->id ?? null;
    //     $sanitized['created_by'] = auth()->guard('admin')->user()->id;


    //     if ($sanitized['scheduled_time']) {
    //         $sanitized['status'] = 11;
    //     } else {
    //         $sanitized['status'] = $request->status ?? 10;
    //     }
    //     $job = Job::create($sanitized);
    //     // dd($job->status);
    //     $jobId = $job->id;

    //     if ($sanitized['is_it_subscription'] == true) {
    //         $days = [
    //             'job_id' => $jobId,
    //             'start_date_time' => $sanitized['start_date_time'],
    //             'end_date_time' => $sanitized['end_date_time'],
    //             'sunday' => 0,
    //             'monday' => 0,
    //             'tuesday' => 0,
    //             'wednesday' => 0,
    //             'thursday' => 0,
    //             'friday' => 0,
    //             'saturday' => 0,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ];

    //         if (isset($request->days)) {
    //             foreach ($request->days as $day => $value) {

    //                 // print_r($value);
    //                 $days[$day] = $value ? 1 : 0;
    //             }
    //         }
    //         DB::table('subscriptions')->insert($days);
    //     }

    //     //DK Added.

    //     // if ($sanitized['is_it_subscription'] == true) {
    //     //     $startDate = Carbon::parse($sanitized['start_date_time']);
    //     //     $endDate = Carbon::parse($sanitized['end_date_time']);

    //     //     $selectedDays = [
    //     //         'sunday' => isset($request->days['sunday']) && $request->days['sunday'] ? 0 : null,
    //     //         'monday' => isset($request->days['monday']) && $request->days['monday'] ? 1 : null,
    //     //         'tuesday' => isset($request->days['tuesday']) && $request->days['tuesday'] ? 2 : null,
    //     //         'wednesday' => isset($request->days['wednesday']) && $request->days['wednesday'] ? 3 : null,
    //     //         'thursday' => isset($request->days['thursday']) && $request->days['thursday'] ? 4 : null,
    //     //         'friday' => isset($request->days['friday']) && $request->days['friday'] ? 5 : null,
    //     //         'saturday' => isset($request->days['saturday']) && $request->days['saturday'] ? 6 : null,
    //     //     ];

    //     //     // Remove null values (unselected days)
    //     //     $selectedDays = array_filter($selectedDays, function ($value) {
    //     //         return $value !== null;
    //     //     });

    //     //     while ($startDate->lte($endDate)) {
    //     //         if (in_array($startDate->dayOfWeek, $selectedDays)) {
    //     //             Job::create([
    //     //                 'customer_id' => $sanitized['customer_id'],
    //     //                 'service_id' => $sanitized['service_id'],
    //     //                 'category_id' => $sanitized['category_id'],
    //     //                 'vendor_id' => $sanitized['vendor_id'],
    //     //                 'special_assistant_id' => $sanitized['special_assistant_id'],
    //     //                 'route_id' => $sanitized['route_id'],
    //     //                 'total_distance' => $sanitized['total_distance'],
    //     //                 'total_amount' => $sanitized['total_amount'],
    //     //                 'provider_ids' => $sanitized['provider_ids'],
    //     //                 'created_by' => $sanitized['created_by'],
    //     //                 'status' => 10,                        'job_date' => $startDate->toDateString(),
    //     //                 'description' => $job->description ?? '',
    //     //                 'is_payment_recieved' => $job->is_payment_recieved ?? 0,
    //     //                 // 'document_url' => $job->document_url ?? "",
    //     //             ]);
    //     //         }

    //     //         // Move to the next day
    //     //         $startDate->addDay();
    //     //     }
    //     // }



    //     if (isset($request['drop_locations']) && is_array($request['drop_locations'])) {
    //         $pickupAddress = $request['pickup_address'];

    //         foreach ($request['drop_locations'] as $location) {
    //             $pickupCoordinates = $this->getCoordinates($pickupAddress);
    //             $dropCoordinates = $this->getCoordinates($location['drop_location']);

    //             JobLocation::create([
    //                 'job_id' => $jobId,
    //                 'pickup_address' => $pickupAddress,
    //                 'drop_address' => $location['drop_location'],
    //                 'pickup_lat' => $pickupCoordinates['lat'],
    //                 'pickup_long' => $pickupCoordinates['lng'],
    //                 'drop_lat' => $dropCoordinates['lat'],
    //                 'drop_long' => $dropCoordinates['lng'],
    //             ]);

    //             $pickupAddress = $location['drop_location'];
    //         }
    //     }

    //     $route = Route::find($sanitized['route_id']);
    //     $customer = Customer::find($sanitized['customer_id']);
    //     // $driver = Driver::find($route->driver_id);

    //     if ($route) {
    //         $driver = Driver::find($route->driver_id);
    //     } else {
    //         $driver = "";
    //     }

    //     $services = Service::find($sanitized['service_id']);
    //     $vendor = Vendor::find($sanitized['vendor_id']);
    //     $provider = Provider::find($sanitized['provider_ids']);
    //     $joblocations = JobLocation::where('job_id', $jobId)->get();

    //     $locationDetails = [];

    //     foreach ($joblocations as $location) {

    //         $locationDetails[] = [
    //             'pickup_address' => $location->pickup_address,
    //             'pickup_latitude' => $location->pickup_lat,
    //             'pickup_longitude' => $location->pickup_long,
    //             'drop_address' => $location->drop_address,
    //             'drop_latitude' => $location->drop_lat,
    //             'drop_longitude' => $location->drop_long,
    //         ];
    //     }

    //     $servicecategories = ServiceCategory::find($sanitized['category_id']);
    //     $specialassistance = SpecialAssistance::find($sanitized['special_assistant_id']);

    //     // dd($services->verification_type);

    //     $verificationTypes = explode(',', $services->verification_type);

    //     // Initialize the verification flags
    //     $documentVerification = in_array('4', $verificationTypes) ? 1 : 0; // Document
    //     $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0; // Signature
    //     $noneVerification = in_array('3', $verificationTypes) ? 1 : 0; // None
    //     $otpVerification = in_array('1', $verificationTypes) ? 1 : 0; // None


    //     $jobDetails = [
    //         'job_id' => $job->id,
    //         'job_date' => $job->job_date,
    //         'customer_id' => $sanitized['customer_id'],
    //         'service_id' => $sanitized['service_id'],
    //         'service_category_id' => $sanitized['category_id'],
    //         'vendor_id' => $sanitized['vendor_id'],
    //         'route_id' => $sanitized['route_id'] ?? "",
    //         // 'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" ?? "",
    //         'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
    //         'driver_phone_number' => $driver->phone_number ?? "",
    //         'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
    //         'customer_number' => $customer->phone_number ?? "",
    //         'service_name' => $services->service_name,
    //         // 'verification_type' => $services->verification_type ?? '',
    //         'verification_type' => [
    //             'document' => $documentVerification,
    //             'signature' => $signatureVerification,
    //             'none' => $noneVerification,
    //             'otp' => $otpVerification
    //         ],
    //         'description' => $job->description ?? '',
    //         'otp' => (string) $services->otp ?? '',
    //         'service_category_name' => $servicecategories->category_name ?? '',
    //         'route_name' => $route->name ?? '',
    //         'price' => $job->price,

    //         'locations' => $locationDetails,
    //         'vendor' => $vendor->name ?? '',
    //         'provider' => $provider->name ?? '',
    //         'special_assistance' => $specialassistance->name ?? '',
    //         'status' => "10",
    //         'is_payment_recieved' => $job->is_payment_recieved ?? 0,
    //         'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer',
    //         'document_url' => $job->document_url ?? ""
    //     ];
    //     // dd($jobDetails);
    //     // if (!empty($sanitized['route_id'])) {

    //     //     $fcmtokens=DB::table('fcm_tokens')->where('driver_id',$driver->id)->get();

    //     //     $fcmToken = $driver->fcm_token;
    //     //     $title = "New Ride Created";
    //     //     $body = "A new job with route " . $route->name . " has been created.";

    //     //     if($job->scheduled_time){
    //     //         $shortDelay = 10;

    //     //         \Log::info('job ID: ' . $job);

    //     //         \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

    //     //         SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));

    //     //     }else{
    //     //          $this->fcmService->sendNotification($fcmToken, $title, $body, [
    //     //              'job' => $jobDetails
    //     //          ]);
    //     //     }
    //     // }

    //     // if (!empty($sanitized['route_id'])) {

    //     //     $fcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token'); // Get all FCM tokens for the driver

    //     //     // if($route->assistant_id){
    //     //     //     // dd($route->assistant_id);
    //     //     //     $fcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');

    //     //     //     $title = "New Ride Created";
    //     //     //     $body = "A new job with route " . $route->name . " has been created.";

    //     //     //     if ($job->scheduled_time) {
    //     //     //         $shortDelay = 10;

    //     //     //         \Log::info('job ID: ' . $job->id);
    //     //     //         \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

    //     //     //         SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));

    //     //     //     } else {
    //     //     //         // Loop through all FCM tokens and send the notification to each token
    //     //     //         foreach ($fcmtokens as $fcmToken) {
    //     //     //             $this->fcmService->sendNotification($fcmToken, $title, $body, [
    //     //     //                 'job' => $jobDetails
    //     //     //             ]);
    //     //     //         }
    //     //     //     }
    //     //     // }

    //     //     $title = "New Ride Created";
    //     //     $body = "A new job with route " . $route->name . " has been created.";

    //     //     if ($job->scheduled_time) {
    //     //         $shortDelay = 10;

    //     //         \Log::info('job ID: ' . $job->id);
    //     //         \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

    //     //         SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));

    //     //     } else {
    //     //         // Loop through all FCM tokens and send the notification to each token
    //     //         foreach ($fcmtokens as $fcmToken) {
    //     //             $this->fcmService->sendNotification($fcmToken, $title, $body, [
    //     //                 'job' => $jobDetails
    //     //             ]);
    //     //         }
    //     //     }
    //     // }

    //     if (!empty($sanitized['route_id'])) {


    //         $driverFcmtokens = DB::table('drivers')->where('id', $driver->id)->pluck('fcm_token');
    //         $assistantFcmtokens = [];

    //         // If there is an assistant for the route, get their FCM tokens
    //         if ($route->assistant_id) {
    //             $assistantFcmtokens = DB::table('assistant')->where('id', $route->assistant_id)->pluck('fcm_token');
    //         }

    //         // Combine the FCM tokens of both the driver and the assistant
    //         $fcmtokens = $driverFcmtokens->merge($assistantFcmtokens);

    //         $title = "New Ride Created";
    //         $body = "A new job with route " . $route->name . " has been created.";

    //         if ($job->scheduled_time) {
    //             $shortDelay = 10;

    //             \Log::info('job ID: ' . $job->id);
    //             \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

    //             foreach ($fcmtokens as $fcmToken) {
    //                 \Log::info('job ID: ' . $fcmToken);
    //                 SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));
    //             }
    //         } else {
    //             // Loop through all FCM tokens and send the notification to each token
    //             foreach ($fcmtokens as $fcmToken) {
    //                 $this->fcmService->sendNotification($fcmToken, $title, $body, [
    //                     'job' => $jobDetails
    //                 ]);
    //             }
    //         }
    //     }
    //     // dd($jobDetails);

    //     // dd('ok');
    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/jobs');
    // }

    public function store(StoreJob $request)
    {
        // dd($request->total_distance);

        $areamanager = auth()->user()->hasRole('Provider');
        $admin = auth()->user()->hasRole('Administrator');
        $id = auth()->guard('admin')->user()->id;
        // dd( $provider_time_zone);
        // $vendor_Id = Vendor::where('admin_id',$id)->select('id')->first();
        // dd($vendor_Id);

        $provider = Provider::where('admin_id', $id)->first();
        // dd($provider,$id);

        $sanitized = $request->getSanitized();

        // Extract only the ID fields from the request and sanitize them
        $sanitized['subscription_scheduled_time'] = $request->subscription_scheduled_time ?? null;
        $sanitized['customer_id'] = $request->customer_id['id'] ?? null;
        $sanitized['service_id'] = $request->service_id['id'] ?? null;
        $sanitized['category_id'] = $request->category_id['id'] ?? null;
        $sanitized['notes'] = $request->notes ?? null;
        // dd( $sanitized['driver_assistant_note']);
        $sanitized['vendor_id'] = $request->vendor_id['id'] ?? $request->vendor_id;

        // dd($sanitized['vendor_id']);
        // $sanitized['special_assistant_id'] = $request->special_assistant_id['id'] ?? null;
        if (isset($sanitized['special_assistant_id']) && is_array($sanitized['special_assistant_id'])) {
            $ids = array_column($sanitized['special_assistant_id'], 'id');
            $sanitized['special_assistant_id'] = implode(',', $ids);
        } else {
            $sanitized['special_assistant_id'] = '';
        }
        $sanitized['route_id'] = $request->route_id['id'] ?? null;
        $sanitized['total_distance'] = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $sanitized['total_amount'] = (int) filter_var($request->total_amount, FILTER_SANITIZE_NUMBER_INT);
        // dd($sanitized['vendor_id']);
        // dd($request->price === null);

        //DK

        if ($request->price === null) {
            // dd($request->provider_ids);
            // $providerAdmin = Provider::find((int) $request->provider_ids);
            $providerAdmin = Provider::where('id',$request->provider_ids)->first();

            if (!$providerAdmin) {
                abort(404, 'Provider not found.');
            }

            $customerLat = $request->customer_lat;
            $customerLon = $request->customer_lon;

            if (auth()->user()->hasRole('Vendor')) {
                $city = DB::table('city')
                    ->selectRaw(
                        'id, latitude, longitude, name, ST_Distance_Sphere(point(longitude, latitude), point(?, ?)) as distance',
                        [$customerLon, $customerLat]
                    )
                    ->where('created_by', 1)
                    ->whereBetween('latitude', [$customerLat - 0.3, $customerLat + 0.3])
                    ->whereBetween('longitude', [$customerLon - 0.3, $customerLon + 0.3])
                    ->orderBy('distance')
                    ->first();
            } else {
                $city = DB::table('city')
                    ->selectRaw(
                        'id, latitude, longitude, name, ST_Distance_Sphere(point(longitude, latitude), point(?, ?)) as distance',
                        [$customerLon, $customerLat]
                    )
                    ->where('created_by', $providerAdmin->admin_id)
                    ->whereBetween('latitude', [$customerLat - 0.3, $customerLat + 0.3])
                    ->whereBetween('longitude', [$customerLon - 0.3, $customerLon + 0.3])
                    ->orderBy('distance')
                    ->first();
            }

            // dd($customerLon, $customerLat,$providerAdmin,$city, $request->provider_ids);


            $cityId = $city->id ?? null;
            if (auth()->user()->hasRole('Vendor')) {
                $vendorPricing = DB::table('vendor_set_pricing')
                    ->whereNull('provider_id')
                    ->whereNull('vendor_id')
                    ->where('city', $cityId)
                    ->where('service_id', $request->service_id)
                    ->where('status', 1)
                    ->get();
            } else {
                // dd($cityId);
                $vendorPricing = DB::table('vendor_set_pricing')
                    ->where('provider_id', $request->provider_ids)
                    ->where('vendor_id', $request->vendor_id)
                    ->where('city', $cityId)
                    ->where('service_id', $request->service_id)
                    ->where('status', 1)
                    ->get();

                    // dd($request->provider_ids,$request->vendor_id,$cityId,$request->service_id,$vendorPricing);
            }
            // dd($vendorPricing);

            // dd($request->provider_ids,$request->vendor_id, $cityId,$request->service_id);

            if ($vendorPricing->isEmpty()) {
                return response()->json([
                    'errors' => [
                        'vendor_contract' => ['Vendor Contract Not Found.']
                    ]
                ], 422);
            }

            $basePrice = 0;
            $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            // dd($totalDistance);

            $matched = false;

            foreach ($vendorPricing as $pricing) {
                switch ($pricing->price_type) {
                    case 'Fixed':
                        $basePrice = $pricing->fixed_price ?? 0;
                        $matched = true;
                        break 2;

                    case 'Range Wise':
                        if (
                            (float)$totalDistance >= (float)$pricing->from &&
                            (float)$totalDistance <= (float)$pricing->to
                        ) {
                            $basePrice = $pricing->price;
                            $matched = true;
                            break 2;
                        }
                        break;

                    case 'Time & Distance':
                        $basePrice = floatval($pricing->base_price) + floatval($pricing->visit_price) +
                            ($totalDistance * floatval($pricing->price_per_mile));
                        $matched = true;
                        break 2;
                }
            }

            if (!$matched) {
                return response()->json([
                    'errors' => [
                        'vendor_contract' => ['Range Missing in Vendor Contract.']
                    ]
                ], 422);
            }


            if (is_null($basePrice)) {
                return response()->json([
                    'errors' => [
                        'vendor_contract' => ['Range Not Found.']
                    ]
                ], 422);
            }
            // dd($totalDistance, $basePrice);

            if (!empty($request->special_assistant_id)) {
                $specialAssistantIds = collect($request->special_assistant_id)->pluck('id')->toArray();

                $specialPricing = DB::table('vendor_set_pricing')
                    ->whereNull('provider_id')
                    ->whereNull('vendor_id')
                    ->where('created_by', 1)
                    ->whereIn('special_assistant_id', $specialAssistantIds)
                    ->where('service_id', $request->service_id)
                    ->get();

                if ($specialPricing->isEmpty()) {
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['Special Assistant – Price Not Set.']
                        ]
                    ], 422);
                }

                $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $matched = false;
                $specialAssistantPrice = 0;

                foreach ($specialPricing as $pricing) {
                    switch ($pricing->price_type) {
                        case 'Fixed':
                            $specialAssistantPrice = $pricing->fixed_price ?? 0;
                            $matched = true;
                            break 2;

                        case 'Range Wise':
                            if (
                                (float)$totalDistance >= (float)$pricing->from &&
                                (float)$totalDistance <= (float)$pricing->to
                            ) {
                                $specialAssistantPrice = $pricing->price;
                                $matched = true;
                                break 2;
                            }
                            break;

                        case 'Time & Distance':
                            $specialAssistantPrice = floatval($pricing->base_price) + floatval($pricing->visit_price) +
                                ($totalDistance * floatval($pricing->price_per_mile));
                            $matched = true;
                            break 2;
                    }
                }

                if (!$matched) {
                    return response()->json([
                        'errors' => [
                            'vendor_contract' => ['Range Missing in Special Assistant Contract.']
                        ]
                    ], 422);
                }

                $basePrice += $specialAssistantPrice;
            }


            $sanitized['enter_price'] = 0;
        } else {
            $basePrice = $request->price;
            $sanitized['enter_price'] = 1;
        }

        // dd($city, $basePrice, $vendorPricing);

        // Assistant pricing (applies in both scenarios)

        // dd($basePrice);
        $sanitized['price'] = round($basePrice, 2);

        // dd($request->provider_ids);
        // dd($sanitized['price']);

        // DK CHANGE PROVIDER ID

        // $sanitized['provider_ids'] = is_array($request->provider_ids) && isset($request->provider_ids['id'])
        //     ? $request->provider_ids['id']
        //     : ($admin ? ($provider->id ?? null) : null);

        if (is_array($request->provider_ids) && isset($request->provider_ids['id'])) {
            $sanitized['provider_ids'] = $request->provider_ids['id'];
        } elseif ($admin || $areamanager) {
            $sanitized['provider_ids'] = $provider->id ?? null;
        } else {
            $sanitized['provider_ids'] = null;
        }


        // DK CHANGE OVER

        // dd($basePrice);


        // dd($request->provider_ids, $sanitized['provider_ids']);
        $sanitized['created_by'] = auth()->guard('admin')->user()->id;

        // if ($sanitized['scheduled_time']) {
        //     $sanitized['status'] = 11;
        // } else {
        //     $sanitized['status'] = $request->status ?? 10;
        // }

        $adminId = auth()->guard('admin')->user()->id;
        if (auth()->user()->hasRole('Administrator')) {
            $timezoneSetting = 'UTC';
        } else {
            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $request->provider_ids)->first();
        }
        $userTimezone = $timezoneSetting->time_zone ?? 'UTC';

        if (!empty($request->scheduled_time) && !empty($request->job_date)) {
            $combinedDateTime = Carbon::parse($request->job_date . ' ' . $request->scheduled_time, $userTimezone)
                ->setTimezone('UTC');

            $scheduledTime = $combinedDateTime->format('H:i:s');
            $job_date = $combinedDateTime->format('Y-m-d');

            $sanitized['status'] = 11;
        } else if (!empty($request->job_date) && empty($request->scheduled_time)) {
            $job_date = $request->job_date;
            $scheduledTime = null;
            $sanitized['status'] = 10;
        } else {
            $scheduledTime = '';
            $job_date = '';
        }

        function convertToUtc($dateTimeString, $userTimezone)
        {
            if (!empty($dateTimeString)) {
                try {
                    return Carbon::parse($dateTimeString, $userTimezone)->setTimezone('UTC')->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    // Optionally log the error: Log::error($e);
                    return null;
                }
            }
            return null;
        }

        // Apply to start_date_time and end_date_time


        // $profileSetting = \App\Models\ProfileSetting::where('admin_id', $adminId)->first();
        // $userTimezone = $profileSetting->time_zone ?? 'UTC';

        // if (!empty($sanitized['scheduled_time'])) {
        //     $inputDatetime = $sanitized['scheduled_time'];

        //     if (!in_array($userTimezone, \DateTimeZone::listIdentifiers())) {
        //         $userTimezone = 'UTC';
        //     }

        //     // Parse the input time in user's timezone and convert to UTC
        //     $carbonInput = \Carbon\Carbon::parse($inputDatetime, $userTimezone);
        //     $sanitized['scheduled_time'] = $carbonInput->setTimezone('UTC')->format('H:i:s');
        //     $sanitized['status'] = 11;
        // } else {
        //     $sanitized['status'] = $request->status ?? 10;
        // }

        // dd($sanitized['scheduled_time']);


        // if (!empty($sanitized['scheduled_time'])) {
        //     // dd("dfgh");
        //     // Convert to UTC before saving
        //     $sanitized['scheduled_time'] = Carbon::parse($sanitized['scheduled_time'])->timezone('UTC');
        //     // dd($request->scheduled_time,$sanitized['scheduled_time']);
        //     $sanitized['status'] = 11;
        // } else {
        //     $sanitized['status'] = $request->status ?? 10;
        // }
        // dd($sanitized['scheduled_time']);

        $sanitized['otp'] = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        // dd($request->scheduled_time);


        // Handle date fields
        $sanitized['job_date'] = $job_date;
        $sanitized['scheduled_time'] = $scheduledTime;
        $sanitized['start_date_time'] = convertToUtc($request->start_date_time, $userTimezone);
        $sanitized['end_date_time']   = convertToUtc($request->end_date_time, $userTimezone);

        //         dd($sanitized['job_date'],
        // $sanitized['scheduled_time'],
        // $sanitized['start_date_time'],
        // $sanitized['end_date_time']);
        // dd($request->vendor_id)
        // $sanitized['vendor_id'] = $request->vendor_id;
        // dd($sanitized['vendor_id']);

        // dd($sanitized['scheduled_time'], $sanitized['job_date']);
        // dd($sanitized['scheduled_time']);

        // dd("OK");
        // dd($sanitized['price']);
        $job = Job::create($sanitized);

        // dd($id,$job);

        $provider = Provider::find($job->provider_ids);
        $vendor = Vendor::where('admin_id', $job->created_by)->first();
        if (auth()->user()->hasRole('Vendor')) {
            if ($provider && $provider->admin_id) {
                $adminRecipient = auth()->guard('admin')->user()::find($provider->admin_id);

                if ($adminRecipient) {
                    $vendorName = $vendor->name ?? '';
                    $notificationLink = route('admin/jobs/index');

                    $adminRecipient->notify(new AdminNotification(
                        'New Job Assigned',
                        "A new job has been created by vendor: <b>{$vendorName}</b> Please visit the Job Index page.",
                        $adminRecipient->id,
                        'job',
                        $notificationLink
                    ));
                }
            }
        } else if (auth()->user()->hasRole('Provider')) {
            if ($provider && $provider->admin_id) {
                $adminRecipient = auth()->guard('admin')->user()::find($provider->admin_id);

                if ($adminRecipient) {
                    $vendorName = $vendor->name ?? '';
                    $notificationLink = route('admin/jobs/index');

                    $adminRecipient->notify(new AdminNotification(
                        'New Job Assigned',
                        "A new job has been created by provider: <b>{$provider->name}</b> Please visit the Job Index page.",
                        $adminRecipient->id,
                        'job',
                        $notificationLink
                    ));
                }
            }
        } else {
            if ($provider && $provider->admin_id) {
                $adminRecipient = auth()->guard('admin')->user()::find($provider->admin_id);

                if ($adminRecipient) {
                    $vendorName = $vendor->name ?? '';
                    $notificationLink = route('admin/jobs/index');

                    $adminRecipient->notify(new AdminNotification(
                        'New Job Assigned',
                        "A new job has been created by admin. Please visit the Job Index page.",
                        $adminRecipient->id,
                        'job',
                        $notificationLink
                    ));
                }
            }
        }


        $jobId = $job->id;
        // dd($sanitized);
        if ($sanitized['is_it_subscription'] == true) {
            $days = [
                'job_id' => $jobId,
                'start_date_time' => $sanitized['start_date_time'],
                'end_date_time' => $sanitized['end_date_time'],
                'sunday' => 0,
                'monday' => 0,
                'tuesday' => 0,
                'wednesday' => 0,
                'thursday' => 0,
                'friday' => 0,
                'saturday' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            // dd($days);
            if (isset($request->days)) {
                foreach ($request->days as $day => $value) {
                    $days[$day] = $value ? 1 : 0;
                }
            }
            DB::table('subscriptions')->insert($days);
        }



        if (isset($request['drop_locations']) && is_array($request['drop_locations'])) {
            $pickupAddress = $request['pickup_address'];

            foreach ($request['drop_locations'] as $location) {
                $pickupCoordinates = $this->getCoordinates($pickupAddress);
                $dropCoordinates = [
                    'lat' => isset($location['drop_lat']) ? $location['drop_lat'] : null,
                    'lng' => isset($location['drop_lon']) ? $location['drop_lon'] : null,
                ];

                // dd($pickupCoordinates, $dropCoordinates, $request['drop_locations'], $request['pickup_address']);

                JobLocation::create([
                    'job_id' => $jobId,
                    'pickup_address' => $pickupAddress,
                    'drop_address' => $location['drop_location'],
                    'pickup_lat' => $pickupCoordinates['lat'],
                    'pickup_long' => $pickupCoordinates['lng'],
                    'drop_lat' => $dropCoordinates['lat'],
                    'drop_long' => $dropCoordinates['lng'],
                ]);

                $pickupAddress = $location['drop_location'];
            }
        }

        $route = Route::find($sanitized['route_id']);
        $customer = Customer::find($sanitized['customer_id']);

        if ($route) {
            $driver = Driver::find($route->driver_id);
        } else {
            $driver = "";
        }

        $services = Service::find($sanitized['service_id']);
        $vendor = Vendor::find($sanitized['vendor_id']);
        $provider = Provider::find($sanitized['provider_ids']);
        $joblocations = JobLocation::where('job_id', $jobId)->get();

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

        $servicecategories = ServiceCategory::find($sanitized['category_id']);
        // $specialassistance = SpecialAssistance::find($sanitized['special_assistant_id']);
        if (isset($sanitized['special_assistant_id'])) {
            $ids = explode(',', $sanitized['special_assistant_id']);
            $specialassistance = SpecialAssistance::findMany($ids);
        }


        $verificationTypes = explode(',', $services->verification_type);

        $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
        $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
        $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
        $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

        $jobDetails = [
            'job_id' => $job->id,
            'job_date' => $job->job_date,
            'customer_id' => $sanitized['customer_id'],
            'service_id' => $sanitized['service_id'],
            'service_category_id' => $sanitized['category_id'],
            'vendor_id' => $sanitized['vendor_id'],
            'route_id' => $sanitized['route_id'] ?? "",
            'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
            'driver_phone_number' => $driver->phone_number ?? "",
            'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
            'customer_number' => $customer->phone_number ?? "",
            'service_name' => $services->service_name,
            'verification_type' => [
                'document' => $documentVerification,
                'signature' => $signatureVerification,
                'none' => $noneVerification,
                'otp' => $otpVerification
            ],
            'description' => $job->description ?? '',
            'otp' => (string) $services->otp ?? '',
            'service_category_name' => $servicecategories->category_name ?? '',
            'route_name' => $route->name ?? '',
            'price' => $job->price,
            'locations' => $locationDetails,
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            // 'special_assistance' => $specialassistance->name ?? '',
            'special_assistance' => $specialassistance->pluck('name')->implode(', ') ?? '',
            'status' => "10",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer',
            'document_url' => $job->document_url ?? ""
        ];

        // DKKKK

        // if (!empty($sanitized['route_id'])) {
        //     // Get driver with provider relationship
        //     $driver = Driver::with(['provider.profileSettings'])->find($driver->id);
        //     $driverFcmtokens = [$driver->fcm_token];

        //     $customer = Customer::with(['provider.profileSettings'])->find($customer->id);
        //     $customerFcmtokens = [$customer->fcm_token];
        //     // dd($driver);

        //     $assistantFcmtokens = [];
        //     if ($route && $route->assistant_id) {
        //         $assistant = Driver::with(['provider.profileSettings'])->find($route->assistant_id);
        //         $assistantFcmtokens = [$assistant->fcm_token];
        //     }

        //     $fcmtokens = collect($driverFcmtokens)->merge($assistantFcmtokens);
        //     $customerfcmtokens = collect($customerFcmtokens);

        //     $title = "New Ride Created";
        //     $body = "A new job with route " . ($route->name ?? '') . " has been created.";

        //     foreach ($fcmtokens as $fcmToken) {
        //         $tokenDriver = Driver::with(['provider.profileSettings'])
        //             ->where('fcm_token', $fcmToken)
        //             ->first();

        //         if ($tokenDriver && $tokenDriver->provider && $tokenDriver->provider->profileSettings) {
        //             $timezone = $tokenDriver->provider->profileSettings->time_zone ?? 'UTC';
        //         } else {
        //             $timezone = 'UTC';
        //         }

        //         if ($job->scheduled_time) {
        //             // Convert scheduled time to recipient's timezone
        //             $scheduledTime = Carbon::parse($job->scheduled_time, 'UTC')
        //                 ->setTimezone($timezone);

        //             // Calculate delay based on recipient's local time
        //             $nowInRecipientTz = Carbon::now($timezone);
        //             $delaySeconds = $nowInRecipientTz->diffInSeconds($scheduledTime, false);

        //             if ($delaySeconds > 0) {
        //                 SendNotificationJob::dispatch($job->id, $fcmToken)
        //                     ->delay(now()->addSeconds($delaySeconds));
        //             } else {
        //                 // If time has passed, send immediately
        //                 $this->fcmService->sendNotification($fcmToken, $title, $body, [
        //                     'job' => $jobDetails
        //                 ]);
        //             }
        //         } else {
        //             // Immediate notification
        //             $this->fcmService->sendNotification($fcmToken, $title, $body, [
        //                 'job' => $jobDetails
        //             ]);
        //         }
        //     }
        // }

        if (empty($sanitized['route_id'])) {

            // ✅ Always notify customer
            if (!empty($customer) && !empty($customer->fcm_token)) {
                $title = 'New Job Created';
                $body  = 'Please Visit App';

                $this->fcmService->sendNotification($customer->fcm_token, $title, $body, [
                    'job' => $job->toArray(),
                ]);
            }

            if (!empty($job->service_id)) {

                $user = auth()->user();

                // 🧑 Vendor logged in
                if ($user && $user->hasRole('Vendor')) {

                    // 2a: ✅ If provider_ids IS present → send to drivers by vendor_approve_id
                    if (!empty($request->provider_ids)) {

                        $vendorId = $user->id;

                        $drivers = Driver::with(['provider.profileSettings'])
                            ->whereRaw("FIND_IN_SET(?, vendor_approve_id)", [$vendorId])
                            ->whereRaw("FIND_IN_SET(?, service_ids)", [$job->service_id])
                            ->get();

                        foreach ($drivers as $driver) {
                            $timezone = $driver->provider->profileSettings->time_zone ?? 'UTC';

                            if ($job->scheduled_time) {
                                $scheduledTime = Carbon::parse($job->scheduled_time, 'UTC')->setTimezone($timezone);
                                $delaySeconds = Carbon::now($timezone)->diffInSeconds($scheduledTime, false);

                                if ($delaySeconds > 0) {
                                    SendNotificationJob::dispatch($job->id, $driver->fcm_token)->delay(now()->addSeconds($delaySeconds));
                                } else {
                                    $this->sendJobNotificationToDrivers([$driver], $job);
                                }
                            } else {
                                $this->sendJobNotificationToDrivers([$driver], $job);
                            }
                        }
                    } else {
                        // 2b: ✅ Vendor login but no provider_id → notify nearby drivers
                        $this->notifyNearbyDrivers($job);
                    }
                } else {
                    // 3: ✅ Customer-created job (created_by = null)
                    if (is_null($job->created_by)) {
                        $this->notifyNearbyDrivers($job);
                    } else {
                        // Optional fallback for other admin-created jobs
                        $this->notifyDriversByCity($job); // if you want
                    }
                }
            } else {
                \Log::warning("❌ Cannot notify drivers — missing service_id for job ID: {$job->id}");
            }
        } else {
            // ✅ route_id is present → notify driver & assistant in the route
            $route = Route::with(['driver', 'assistant'])->find($sanitized['route_id']);

            if ($route) {
                $targets = collect();

                if (!empty($route->driver) && !empty($route->driver->fcm_token)) {
                    $targets->push($route->driver);
                }

                if (!empty($route->assistant) && !empty($route->assistant->fcm_token)) {
                    $targets->push($route->assistant);
                }

                foreach ($targets as $user) {
                    if ($job->scheduled_time) {
                        $timezone = $user->provider->profileSettings->time_zone ?? 'UTC';
                        $scheduledTime = Carbon::parse($job->scheduled_time, 'UTC')->setTimezone($timezone);
                        $delaySeconds = Carbon::now($timezone)->diffInSeconds($scheduledTime, false);

                        if ($delaySeconds > 0) {
                            SendNotificationJob::dispatch($job->id, []);
                        } else {
                            $this->sendJobNotificationToDrivers([$user], $job);
                        }
                    } else {
                        $this->sendJobNotificationToDrivers([$user], $job);
                    }
                }
            } else {
                \Log::warning("❌ Route not found for route_id: {$sanitized['route_id']}");
            }
        }


        // $this->notifyNearbyDrivers($job);

        // Over Notification Code

        // dd("sd");

        if ($request->ajax()) {
            return ['redirect' => url('admin/jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }
        return redirect('admin/jobs');
    }
    private function getDistanceFromGoogleMaps($lat1, $lon1, $lat2, $lon2)
    //
    {
        // Use AJAX to call the JavaScript function
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json?units=metric&origins=$lat1,$lon1&destinations=$lat2,$lon2&key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4";
        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] == 'OK') {
            return $data['rows'][0]['elements'][0]['distance']['value'] / 1609.34; // Convert meters to kilometers
        } else {
            return 0;
        }
    }

    //     public function canceljob(Request $request, $id)
    // {
    //     $job = Job::find($id);

    //     if (!$job) {
    //         if ($request->ajax()) {
    //             return response()->json(['message' => trans('Job not found.')], 404);
    //         }
    //         return redirect()->back()->withErrors(trans('Job not found.'));
    //     }

    //     if ($job->status == 8) {
    //         if ($request->ajax()) {
    //             return response()->json(['message' => trans('Job is Completed so it can not be canceled!')], 404);
    //         }
    //     } else {
    //         $job->status = 7;
    //         $job->save();

    //         // $cancellationPolicy = CancellationPolicy::where('job_id', $job->id)->first();
    //         // $difference = $job->created_at->diff($cancellationPolicy->job_cancle_time);
    //         // $days = $difference->d;
    //         // $hours = $difference->h;
    //         // $minutes = $difference->i;

    //         // $provider_id = Provider::where('admin_id', auth()->user()->id)->first()->id;

    //         // if ($cancellationPolicy) {
    //         //     $cancellationPolicy->cancelled_by = auth('admin')->user()->type;
    //         //     $cancellationPolicy->cancelled_by_id = $provider_id;
    //         //     $cancellationPolicy->job_cancel_time = now();
    //         //     $cancellationPolicy->save();
    //         // }
    //     }

    public function canceljob(Request $request, $id)
    {
        $job = Job::find($id);
        // dd($job);

        if (!$job) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job not found.')], 404);
            }
            return redirect()->back()->withErrors(trans('Job not found.'));
        }

        if ($job->status == 8) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job is Completed so it cannot be canceled!')], 404);
            }
            return redirect()->back()->withErrors(trans('Job is Completed so it cannot be canceled!'));
        }

        // Check if the job is already canceled
        if ($job->status == 7) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job is already canceled.')], 404);
            }
            return redirect()->back()->withErrors(trans('Job is already canceled.'));
        }


        // Fetch matching cancellation policies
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

            // 1. Pre-job cancellation (not started or no-show)
            if ($job->status !== 2 && $job->status !== 6) {
                // First priority: time_based
                foreach ($cancellationPolicies->where('type', 'time_based') as $policy) {
                    $limitMinutes = ($policy->time_base_hour * 60) + ($policy->time_base_minutes ?? 0);
                    if (abs($diffInMinutes) <= $limitMinutes) {
                        $job->total_charged = $job->price * $policy->percentage_fee / 100;

                        \Log::info('Applied time_based cancellation policy', [
                            'job_id' => $job->id,
                            'diff_minutes' => $diffInMinutes,
                            'hours' => $hours,
                            'minutes' => $minutes,
                            'charged' => $job->total_charged,
                        ]);

                        $policyApplied = true;
                        break;
                    }
                }

                // Second priority: fixed_amount
                if (!$policyApplied) {
                    foreach ($cancellationPolicies->where('type', 'fixed_amount') as $policy) {
                        $limitMinutes = ($policy->fixed_amount_hour * 60) + ($policy->fixed_amount_minute ?? 0);
                        if (abs($diffInMinutes) <= $limitMinutes) {
                            $job->total_charged = $policy->fixed_fee;

                            \Log::info('Applied fixed_amount cancellation policy', [
                                'job_id' => $job->id,
                                'diff_minutes' => $diffInMinutes,
                                'charged' => $job->total_charged,
                            ]);

                            $policyApplied = true;
                            break;
                        }
                    }
                }
            }

            // 2. Job started
            if ($job->status === 2) {
                $policy = $cancellationPolicies->firstWhere('type', 'job_start_fees');
                if ($policy) {
                    $job->total_charged = $job->price * $policy->percentage_fee / 100;

                    \Log::info('Applied job_start_fees policy', [
                        'job_id' => $job->id,
                        'charged' => $job->total_charged,
                    ]);

                    $policyApplied = true;
                }
            }

            // 3. No-show
            if ($job->status === 6) {
                $policy = $cancellationPolicies->firstWhere('type', 'no_show_fees');
                if ($policy) {
                    $job->total_charged = $policy->fixed_fee;

                    \Log::info('Applied no_show_fees policy', [
                        'job_id' => $job->id,
                        'charged' => $job->total_charged,
                    ]);

                    $policyApplied = true;
                }
            }

            // Set cancellation metadata
            $job->cancelled_by = request('cancelled_by') ?? 'system';
            $job->cancelled_by_id = request('cancelled_by_id') ?? null;

            if (!$policyApplied) {
                $job->total_charged = 0;
                \Log::info('No cancellation policy matched', [
                    'job_id' => $job->id,
                    'charged' => 0,
                ]);
            }
        } else {
            $job->total_charged = 0;

            \Log::info('No cancellation policies found', [
                'job_id' => $job->id,
                'charged' => 0,
            ]);
        }


        // Save final charge and cancellation info
        $job->save();



        // dd($job->total_charged);
        // dd($policy);






        // dd($cancellationPolicy->time_base_hour, $hours);
        // dd($cancellationPolicy);
        // Set job status to canceled
        $job->status = 7; // Canceled status
        $job->canceled_by = auth('admin')->user()->id; // Store the ID of the user who canceled the job
        $job->save();

        // Find the cancellation policy
        // $cancellationPolicy = CancellationPolicy::where('provider_id', $job->provider_ids)->first();

        // if ($cancellationPolicy) {
        //     // Check for fixed amount type
        //     if ($cancellationPolicy->type == 'fixed_amount') {
        //         if ($job->type == 2) {
        //             $job->total_charged = $cancellationPolicy->fixed_fee; // Update total_charged to fixed_fee
        //             $job->save();
        //         }
        //     } else {
        //         $current_time = now();
        //         $cancellation_time = $job->updated_at; // Assuming this is the time the job was canceled

        //         // Calculate the difference in hours
        //         $hoursDifference = $cancellation_time->diffInHours($current_time);

        //         // Check if it's time-based
        //         if ($cancellationPolicy->type == 'time_based' && $hoursDifference <= $cancellationPolicy->time_base_hour) {
        //             // Calculate the charge based on percentage fee
        //             $charge = ($cancellationPolicy->percentage_fee / 100) * $job->price;
        //             $job->total_charged = $charge; // Update the total charge in the job
        //             $job->save();
        //         } else {
        //             // Handle other types of cancellation or charge calculations if necessary
        //             $job->total_charged = 0; // Or some other logic for non-time based cancellation
        //             $job->save();
        //         }
        //     }
        // } else {
        //     // Handle the case where there is no cancellation policy
        //     if ($request->ajax()) {
        //         return response()->json(['message' => trans('Cancellation policy not found for this job.')], 404);
        //     }
        //     return redirect()->back()->withErrors(trans('Cancellation policy not found for this job.'));
        // }
        $jobId = $job->id;

        if (isset($request['drop_locations']) && is_array($request['drop_locations'])) {
            $pickupAddress = $request['pickup_address'];

            foreach ($request['drop_locations'] as $location) {
                $pickupCoordinates = $this->getCoordinates($pickupAddress);
                $dropCoordinates = $this->getCoordinates($location['drop_location']);

                JobLocation::create([
                    'job_id' => $jobId,
                    'pickup_address' => $pickupAddress,
                    'drop_address' => $location['drop_location'],
                    'pickup_lat' => $pickupCoordinates['lat'],
                    'pickup_long' => $pickupCoordinates['lng'],
                    'drop_lat' => $dropCoordinates['lat'],
                    'drop_long' => $dropCoordinates['lng'],
                ]);

                $pickupAddress = $location['drop_location'];
            }
        }

        $route = Route::find($job->route_id);
        $customer = Customer::find($job->customer_id);

        $driver = $route ? Driver::find($route->driver_id) : null;

        $services = Service::find($job->service_id);
        $vendor = Vendor::find($job->vendor_id);
        $provider = Provider::find($job->provider_ids);
        $joblocations = JobLocation::where('job_id', $jobId)->get();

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

        $servicecategories = ServiceCategory::find($job->category_id);
        $specialassistance = SpecialAssistance::find($job->special_assistant_id);

        $verificationTypes = explode(',', $services->verification_type);

        $documentVerification = in_array('4', $verificationTypes) ? 1 : 0;
        $signatureVerification = in_array('2', $verificationTypes) ? 1 : 0;
        $noneVerification = in_array('3', $verificationTypes) ? 1 : 0;
        $otpVerification = in_array('1', $verificationTypes) ? 1 : 0;

        $jobDetails = [
            'job_id' => $job->id,
            'job_date' => $job->job_date,
            'customer_id' => $job->customer_id,
            'service_id' => $job->service_id,
            'service_category_id' => $job->category_id,
            'vendor_id' => $job->vendor_id,
            'route_id' => $job->route_id ?? "",
            'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
            'driver_phone_number' => $driver->phone_number ?? "",
            'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
            'customer_number' => $customer->phone_number ?? "",
            'service_name' => $services->service_name,
            'verification_type' => [
                'document' => $documentVerification,
                'signature' => $signatureVerification,
                'none' => $noneVerification,
                'otp' => $otpVerification
            ],
            'description' => $job->description ?? '',
            'otp' => (string) $services->otp ?? '',
            'service_category_name' => $servicecategories->category_name ?? '',
            'route_name' => $route->name ?? '',
            'price' => $job->price,
            'locations' => $locationDetails,
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            'special_assistance' => $specialassistance->name ?? '',
            'status' => "7",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? ($provider ? 'provider' : 'freelancer'),
            'document_url' => $job->document_url ?? ""
        ];

        if (!empty($job->route_id)) {
            // Check if $driver and $route are not null before accessing their properties
            if ($driver && $route) {
                $driverFcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token');
                $assistantFcmtokens = [];

                if ($route->assistant_id) {
                    $assistantFcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');
                }

                $fcmtokens = $driverFcmtokens->merge($assistantFcmtokens);

                $title = "Job Canceled Successfully By Provider!";
                $body = "Job with route " . $route->name . " has been canceled.";

                if ($job->scheduled_time) {
                    $shortDelay = 10;
                    \Log::info('Job ID: ' . $job->id);
                    \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

                    foreach ($fcmtokens as $fcmToken) {
                        $this->fcmService->sendNotification($fcmToken, $title, $body, ['job' => $jobDetails]);
                    }
                } else {
                    foreach ($fcmtokens as $fcmToken) {
                        $this->fcmService->sendNotification($fcmToken, $title, $body, ['job' => $jobDetails]);
                    }
                }
            } else {
                \Log::error("Driver or Route is null for job ID: " . $job->id);
            }
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/jobs')->with('success', trans('Job Canceled successfully!'));
    }



    public function completejob(Request $request, $id)
    {
        $user = auth()->guard('admin')->user();
        // dd("helo");

        $job = Job::find($id);

        $basePrice = 0;

        // if ($job->enter_price === 0) {
        //     if ($job->special_assistant_id !== null) {
        //         $special_assistant_price = 0;

        //         // Flatten the array in case it's nested
        //         $specialAssistantIds = explode(',', $job->special_assistant_id);

        //         $specialPricing = DB::table('vendor_set_pricing')
        //             ->whereNull('provider_id')
        //             ->whereNull('vendor_id')
        //             ->where('created_by', 1)
        //             ->whereIn('special_assistant_id', $specialAssistantIds)
        //             ->where('service_id', $job->service_id)
        //             ->get();

        //         $totalDistance = $job->total_distance;

        //         if ($specialPricing->isNotEmpty()) {
        //             foreach ($specialPricing as $pricing) {
        //                 if ($pricing->price_type == 'Fixed') {
        //                     $special_assistant_price += floatval($pricing->fixed_price ?? 0);
        //                 } elseif ($pricing->price_type == 'Range Wise') {
        //                     if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
        //                         $special_assistant_price += floatval($pricing->price);
        //                     }
        //                 } elseif ($pricing->price_type == 'Time & Distance') {
        //                     $special_assistant_price += floatval($pricing->base_price)
        //                         + floatval($pricing->visit_price)
        //                         + ($totalDistance * floatval($pricing->price_per_mile));
        //                 }
        //             }
        //         } else {
        //             // fallback if no assistant-specific pricing found
        //             $city = DB::table('city')
        //                 ->select('id', 'latitude', 'longitude', 'name')
        //                 ->orderByRaw("ST_Distance_Sphere(
        //             point(longitude, latitude),
        //             point(?, ?)
        //         )", [$job->customer_lon, $job->customer_lat])
        //                 ->where('created_by', 1)
        //                 ->first();

        //             $cityId = $city->id ?? null;

        //             $admin_pricing = DB::table('vendor_set_pricing')
        //                 ->whereNull('provider_id')
        //                 ->whereNull('vendor_id')
        //                 ->whereNull('special_assistant_id')
        //                 ->where('city', $cityId)
        //                 ->where('created_by', 1)
        //                 ->where('status', 1)
        //                 ->where('service_id', $request->input('service_id'))
        //                 ->get();

        //             if ($admin_pricing->isNotEmpty()) {
        //                 foreach ($admin_pricing as $pricing) {
        //                     if ($pricing->price_type == 'Fixed') {
        //                         $special_assistant_price += floatval($pricing->fixed_price ?? 0);
        //                     } elseif ($pricing->price_type == 'Range Wise') {
        //                         if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
        //                             $special_assistant_price += floatval($pricing->price);
        //                         }
        //                     } elseif ($pricing->price_type == 'Time & Distance') {
        //                         $special_assistant_price += floatval($pricing->base_price)
        //                             + floatval($pricing->visit_price)
        //                             + ($totalDistance * floatval($pricing->price_per_mile));
        //                     }
        //                 }
        //             }
        //         }

        //         // Add special assistant pricing to base
        //         $total_special_ass_price = $special_assistant_price;
        //     } else {
        //         $total_special_ass_price = 0;
        //     }
        // } else {
        //     $total_special_ass_price = 0;
        // }

        $basePrice = 0;
        $total_special_ass_price = 0;

        \Log::info('Base Price 1 => ' . $basePrice); // correct

        // if ($request->status == 8) {
        if ($job->enter_price == 0) {
            $provider = Provider::where('id', $job->provider_ids)->first();
            $adminId = $provider->admin_id ?? 1;
            // dd($adminId);

            $city = DB::table('city')
                ->select('id', 'latitude', 'longitude', 'name')
                ->orderByRaw("ST_Distance_Sphere(
                point(longitude, latitude),
                point(?, ?)
             )", [$job->customer_lon, $job->customer_lat])
                ->where('created_by', $adminId)
                ->first();
            // dd($city);

            $cityId = $city->id ?? null;

            $vendorPricing = DB::table('vendor_set_pricing')
                ->whereNotNull('provider_id')
                ->where('vendor_id', $job->vendor_id)
                ->where('city', $cityId)
                ->where('service_id', $job->service_id)
                ->where('status', 1)
                ->get();
            // dd($vendorPricing);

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
                $matched = false;

                foreach ($vendorPricing as $pricing) {
                    switch ($pricing->price_type) {
                        case 'Fixed':
                            $basePrice = $pricing->fixed_price ?? 0;
                            $matched = true;
                            break 2;

                        case 'Range Wise':
                            if (
                                (float)$totalDistance >= (float)$pricing->from &&
                                (float)$totalDistance <= (float)$pricing->to
                            ) {
                                $basePrice = $pricing->price;
                                $matched = true;
                                break 2;
                            }
                            break;

                        case 'Time & Distance':
                            $basePrice = floatval($pricing->base_price) + floatval($pricing->visit_price) +
                                ($totalDistance * floatval($pricing->price_per_mile));
                            $matched = true;
                            break 2;
                    }
                }

                if (!$matched) {
                    return response()->json([
                        'errors' => [
                            'vendor_contract' => ['Range Missing in Vendor Contract.']
                        ]
                    ], 422);
                }
            }

            // dd($pricing);

            // Special Assistant Price Addition
            // dd($job->special_assistant_id);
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
                // dd($specialPricing);
                if ($specialPricing->isEmpty()) {
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['Special Assistant – Price Not Set.']
                        ]
                    ], 422);
                }

                $specialAssistantPrice = 0;
                $matched = false;

                $specialAssistantPrice = 0;
                $matched = false;

                foreach ($specialPricing as $sPricing) {
                    if ($sPricing->price_type === 'Fixed') {
                        $specialAssistantPrice += floatval($sPricing->fixed_price ?? 0);
                        $matched = true;
                    } elseif ($sPricing->price_type === 'Range Wise') {
                        if ($totalDistance >= $sPricing->from && $totalDistance <= $sPricing->to) {
                            $specialAssistantPrice += floatval($sPricing->price);
                            $matched = true;
                        }
                    } elseif ($sPricing->price_type === 'Time & Distance') {
                        $specialAssistantPrice += floatval($sPricing->base_price) + floatval($sPricing->visit_price) + ($totalDistance * floatval($sPricing->price_per_mile));
                        $matched = true;
                    }
                }

                if (!$matched) {
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['No applicable Special Assistant price range found.']
                        ]
                    ], 422);
                }


                if (!$matched) {
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['No applicable Special Assistant price range found.']
                        ]
                    ], 422);
                }

                $basePrice += $specialAssistantPrice;
                // dd($basePrice);
            }

            $invoiceNumber = 'INV-' . strtoupper(uniqid());
            Invoice::create([
                'job_id' =>  $job->id,
                'provider_id' =>  $job->provider_ids,
                'vendor_id' =>  $job->vendor_id,
                'total_amount' => round($basePrice, 2),
                'invoice_number' => $invoiceNumber,
                'price_type' => $pricing->price_type ?? 'Custom Price',
                'from' => $pricing->from ?? null,
                'to' => $pricing->to ?? null,
                'price' => $pricing->price ?? null,
                'base_price' => $pricing->base_price ?? null,
                'visit_price' => $pricing->visit_price ?? null,
                'price_per_mile' => $pricing->price_per_mile ?? null,
                'fixed_price' => $pricing->fixed_price ?? null,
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


        // dd( $total_special_ass_price);

        // dd($total_special_ass_price);

        \Log::info('Base Price 1 => ' . $basePrice); // correct

        // if ($request->status == 8) {

        // $provider = Provider::where('id', $job->provider_ids)->first();
        // $adminId = $provider->admin_id ?? 1; // default to 1 if null
        // // dd($adminId);
        // if ($job->enter_price === 0) {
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

        //     if ($vendorPricing->isNotEmpty()) {
        //         $totalDistance = $job->total_distance;

        //         foreach ($vendorPricing as $pricing) {
        //             if ($pricing->price_type == 'Fixed') {
        //                 $basePrice = $pricing->fixed_price ?? 0;
        //             } elseif ($pricing->price_type == 'Range Wise') {
        //                 if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
        //                     $basePrice = $pricing->price;
        //                 }
        //             } elseif ($pricing->price_type == 'Time & Distance') {
        //                 $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) + ($totalDistance * floatval($pricing->price_per_mile));
        //             }
        //         }

        //         // dd($basePrice);

        //         $basePrice = $basePrice + $total_special_ass_price;
        //         $invoiceNumber = 'INV-' . strtoupper(uniqid());
        //         $invoice = Invoice::create([
        //             'job_id' =>  $job->id,
        //             'provider_id' =>  $job->provider_ids,
        //             'vendor_id' =>  $job->vendor_id,
        //             'total_amount' => round($basePrice, 2),
        //             'invoice_number' => $invoiceNumber,
        //             'price_type' => $pricing->price_type ?? '',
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
        //     } else {

        //         $city = DB::table('city')
        //             ->select('id', 'latitude', 'longitude', 'name')
        //             ->orderByRaw("ST_Distance_Sphere(
        //                         point(longitude, latitude),
        //                         point(?, ?)
        //                     )", [$job->customer_lon, $job->customer_lat])
        //             ->where('created_by', 1)
        //             ->first();
        //         $cityId = $city->id ?? null;
        //         // dd("sdds");
        //         $fallbackPricing = DB::table('vendor_set_pricing')
        //             ->whereNull('provider_id')
        //             ->whereNull('vendor_id')
        //             ->whereNull('special_assistant_id')
        //             ->where('city', $cityId)
        //             ->where('created_by', 1)
        //             ->where('service_id', $request->input('service_id'))
        //             ->get();
        //         // dd($fallbackPricing);
        //         \Log::info('fallbackPricing => ' . $fallbackPricing);
        //         \Log::info('$request->total_distance => ' . $request->total_distance); // correct
        //         if ($fallbackPricing->isNotEmpty()) {
        //             $totalDistance = $job->total_distance;
        //             foreach ($fallbackPricing as $pricing) {
        //                 if ($pricing->price_type == 'Fixed') {
        //                     $basePrice = $pricing->fixed_price ?? 0;
        //                 } elseif ($pricing->price_type == 'Range Wise') {
        //                     if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
        //                         $basePrice = $pricing->price;
        //                     }
        //                 } elseif ($pricing->price_type == 'Time & Distance') {
        //                     $distanceInMiles = $totalDistance * 0.621371;
        //                     $basePrice = $pricing->base_price + $pricing->visit_price + ($distanceInMiles * $pricing->price_per_mile);
        //                 }
        //             }

        //             $basePrice = $basePrice + $total_special_ass_price;

        //             // dd($basePrice);

        //             $invoiceNumber = 'INV-' . strtoupper(uniqid());
        //             $invoice = Invoice::create([
        //                 'job_id' =>  $job->id,
        //                 'provider_id' =>  $job->provider_ids,
        //                 'vendor_id' =>  $job->vendor_id,
        //                 'total_amount' => round($basePrice, 2),
        //                 'invoice_number' => $invoiceNumber,
        //                 'price_type' => $pricing->price_type ?? '',
        //                 'from' => $pricing->from ?? null,
        //                 'to' => $pricing->to ?? null,
        //                 'price' => $pricing->price ?? null,
        //                 'base_price' => $pricing->base_price ?? null,
        //                 'visit_price' => $pricing->visit_price ?? null,
        //                 'price_per_mile' => $pricing->price_per_mile ?? null,
        //                 'fixed_price' => $pricing->fixed_price ?? null,
        //                 'special_assistant_charge' => $total_special_ass_price ?? null,
        //                 'invoice_date' => now(),
        //             ]);
        //         } else {
        //             // dd("s");
        //             $service = Service::find($request->input('service_id'));
        //             $basePrice = $service->admin_price ?? 0;
        //             $invoiceNumber = 'INV-' . strtoupper(uniqid());
        //             $invoice = Invoice::create([
        //                 'job_id' =>  $job->id,
        //                 'provider_id' =>  $job->provider_ids,
        //                 'vendor_id' =>  $job->vendor_id,
        //                 'total_amount' => $job->price,
        //                 'invoice_number' => $invoiceNumber,
        //                 'price_type' => 'Custom Price Type' ?? '',
        //                 'from' =>  null,
        //                 'to' =>  null,
        //                 'price' =>  null,
        //                 'base_price' =>  null,
        //                 'visit_price' =>  null,
        //                 'price_per_mile' =>  null,
        //                 'fixed_price' =>  null,
        //                 'special_assistant_charge' => null,
        //                 'invoice_date' => now(),
        //             ]);
        //         }
        //     }
        // } else {
        //     $basePrice = floatval($job->price);
        //     $specialAssistantPrice = 0;
        //     $invoiceNumber = 'INV-' . strtoupper(uniqid());
        //     Invoice::create([
        //         'job_id' =>  $job->id,
        //         'provider_id' =>  $job->provider_ids,
        //         'vendor_id' =>  $job->vendor_id,
        //         'total_amount' => round($basePrice, 2),
        //         'invoice_number' => $invoiceNumber,
        //         'price_type' => 'Custom Price',
        //         'special_assistant_charge' => null,
        //         'invoice_date' => now(),
        //     ]);
        // }


        // dd($invoice,$basePrice);
        // dd("123");
        if (!$job) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job not found.')], 404);
            }
            return redirect()->back()->withErrors(trans('Job not found.'));
        }

        if ($job->status == 8) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job is Completed so it can not Cancled!.')], 404);
            }
        } elseif ($job->status == 7) {
            if ($request->ajax()) {
                return response()->json(['message' => trans('Job cannot be completed it is canceled!')], 404);
            }
            return redirect()->back()->withErrors(trans('Job is in a state that cannot be completed.'));
        } else {
            $job->status = 8;
            $job->save();

            $jobId = $job->id;

            if (isset($request['drop_locations']) && is_array($request['drop_locations'])) {
                $pickupAddress = $request['pickup_address'];

                foreach ($request['drop_locations'] as $location) {
                    $pickupCoordinates = $this->getCoordinates($pickupAddress);
                    $dropCoordinates = $this->getCoordinates($location['drop_location']);

                    JobLocation::create([
                        'job_id' => $jobId,
                        'pickup_address' => $pickupAddress,
                        'drop_address' => $location['drop_location'],
                        'pickup_lat' => $pickupCoordinates['lat'],
                        'pickup_long' => $pickupCoordinates['lng'],
                        'drop_lat' => $dropCoordinates['lat'],
                        'drop_long' => $dropCoordinates['lng'],
                    ]);

                    $pickupAddress = $location['drop_location'];
                }
            }

            $route = Route::find($job->route_id);
            $customer = Customer::find($job->customer_id);
            // $driver = Driver::find($route->driver_id);

            if ($route) {
                $driver = Driver::find($route->driver_id);
            } else {
                $driver = "";
            }

            $services = Service::find($job->service_id);
            $vendor = Vendor::find($job->vendor_id);
            $provider = Provider::find($job->provider_ids);
            $joblocations = JobLocation::where('job_id', $jobId)->get();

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

            $servicecategories = ServiceCategory::find($job->category_id);
            $specialassistance = SpecialAssistance::find($job->special_assistant_id);

            // dd($services->verification_type);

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
                'route_id' => $job->route_id ?? "",
                // 'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" ?? "",
                'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
                'driver_phone_number' => $driver->phone_number ?? "",
                'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
                'customer_number' => $customer->phone_number ?? "",
                'service_name' => $services->service_name,
                // 'verification_type' => $services->verification_type ?? '',
                'verification_type' => [
                    'document' => $documentVerification,
                    'signature' => $signatureVerification,
                    'none' => $noneVerification,
                    'otp' => $otpVerification
                ],
                'description' => $job->description ?? '',
                'otp' => (string) $services->otp ?? '',
                'service_category_name' => $servicecategories->category_name ?? '',
                'route_name' => $route->name ?? '',
                'price' => $job->price,
                'locations' => $locationDetails,
                'vendor' => $vendor->name ?? '',
                'provider' => $provider->name ?? '',
                'special_assistance' => $specialassistance->name ?? '',
                'status' => "8",
                'is_payment_recieved' => $job->is_payment_recieved ?? 0,
                'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer',
                'document_url' => $job->document_url ?? ""
            ];
            if (!empty($job->route_id)) {

                $driverFcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token');
                $assistantFcmtokens = [];

                // If there is an assistant for the route, get their FCM tokens
                if ($route->assistant_id) {
                    $assistantFcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');
                }

                // Combine the FCM tokens of both the driver and the assistant
                $fcmtokens = $driverFcmtokens->merge($assistantFcmtokens);

                $title = "Job Completed Succesfully By Provider!";
                $body = "Job #" . $job->id . " with route " . $route->name . " has been completed By "  . $user->first_name . $user->last_name;

                if ($job->scheduled_time) {
                    $shortDelay = 10;

                    \Log::info('job ID: ' . $job->id);
                    \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

                    foreach ($fcmtokens as $fcmToken) {
                        // \Log::info('job ID: ' . $fcmToken);
                        // SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));
                        $this->fcmService->sendNotification($fcmToken, $title, $body, [
                            'job' => $jobDetails
                        ]);
                    }
                } else {
                    // Loop through all FCM tokens and send the notification to each token
                    foreach ($fcmtokens as $fcmToken) {
                        $this->fcmService->sendNotification($fcmToken, $title, $body, [
                            'job' => $jobDetails
                        ]);
                    }
                }
             } //else {
            //     // dd("s");
            //     $driverFcmTokens = DB::table('fcm_tokens')
            //         ->where('driver_id', $driver->id)
            //         ->pluck('fcm_token');

            //     $title = "Job Completed Successfully By Provider!";
            //     $body = "Job #" . $job->id . " with route " . $route->name . " has been completed By "  . $user->first_name . $user->last_name;

            //     // Log job ID for traceability
            //     \Log::info('Sending Job Completion Notification for Job ID: ' . $job->id);

            //     // Delay for scheduled jobs
            //     if ($job->scheduled_time) {
            //         $delayInSeconds = 10;
            //         \Log::info("Scheduled job - delaying notification by {$delayInSeconds} seconds");

            //         foreach ($driverFcmTokens as $fcmToken) {
            //             SendNotificationJob::dispatch($fcmToken, $title, $body, ['job' => $jobDetails])
            //                 ->delay(now()->addSeconds($delayInSeconds));
            //         }
            //     } else {
            //         foreach ($driverFcmTokens as $fcmToken) {
            //             $this->fcmService->sendNotification($fcmToken, $title, $body, [
            //                 'job' => $jobDetails
            //             ]);
            //         }
            //     }
            // }
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/jobs'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/jobs')->with('success', trans('Job completed successfully!'));
    }

    public function getCoordinates($address)
    {
        $apiKey = 'AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key={$apiKey}";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if (isset($data['results'][0]['geometry']['location'])) {
            return [
                'lat' => $data['results'][0]['geometry']['location']['lat'],
                'lng' => $data['results'][0]['geometry']['location']['lng'],
            ];
        }

        return ['lat' => null, 'lng' => null]; // Handle error case
    }

    /**
     * Display the specified resource.
     *
     * @param Job $job
     * @throws AuthorizationException
     * @return void
     */
    public function show(Job $job)
    {
        $this->authorize('admin.job.show', $job);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Job $job
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Job $job)
    {
        // dd($job->job_date);
        $routes = Route::all();
        $id = auth()->guard('admin')->user()->id;
        $time_format = ProfileSetting::where('admin_id', $id)->value('time_format');
        // dd($time_format);
        $id = auth()->guard('admin')->user()->id;

        $joblocations = JobLocation::where('job_id', $job->id)->get();

        $subscriptions = DB::table('subscriptions')->where('job_id', $job->id)->first();

        $job->subscriptions = $subscriptions;

        $modelroles = DB::table('model_has_roles')->where('model_id', $id)->first();

        $providerpermission = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Provider')->first();

        $vendor = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Vendor')->first();

        // Fetch customers based on the user's role
        if ($id == 1) {
            $customers = Customer::all();
        } else {
            $customers = Customer::where('created_by', $id)->get();
        }

        // Fetch providers based on the user's role
        if ($vendor) {
            // If the user is a Vendor, filter providers where the authenticated user's ID is in the `approve_vendor_id` column
            $providers = Provider::whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$id])->get();
        } else {
            // If the user is not a Vendor, fetch all providers (or based on other conditions)
            $providers = Provider::all();
        }

        // Fetch vendors based on the user's role
        if ($id == 1) {
            $vendors = Vendor::all();
        } else {
            $vendors = Vendor::where('status', 1)->where('created_by', $id)->get();
        }

        // Fetch special assistants based on the user's role
        // if ($id == 1) {
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }

        // Fetch services based on the user's role
        // if ($id == 1) {
        $services = Service::where('status', 1)->get();
        // } else {
        //     $services = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        // Fetch service categories based on the user's role
        // if ($id == 1) {
        // $servicecategories = ServiceCategory::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        // }

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $vendor ? explode(',', $vendor->vendor_selected_service_categories) : [];
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            // $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
        } else {
            $servicecategories = ServiceCategory::where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        }
        $selectedRouteId = $job->route_id;

        $job->load('customer_id', 'special_assistant_id', 'provider_ids', 'service_id', 'category_id', 'route_id', 'vendor_id');

        // $this->authorize('admin.job.edit', $job);

        // Check if the job is editable based on its status
        if ($job->status == '7' || $job->status == '8') {
            $is_editable = false;
        } else {
            $is_editable = true;
        }

        $adminId = auth()->guard('admin')->user()->id;
        $profileSetting = \App\Models\ProfileSetting::where('admin_id', $adminId)->first();
        $userTimezone = $profileSetting->time_zone ?? 'UTC';

        // Convert scheduled_time from UTC to user timezone
        if (!empty($job->scheduled_time)) {
            $utcTime = $job->scheduled_time;
            $job->scheduled_time = Carbon::createFromFormat('H:i:s', $utcTime, 'UTC')
                ->setTimezone($userTimezone)
                ->format('H:i');
        }

        // Combine job_date and scheduled_time before timezone conversion
        if (!empty($job->job_date) && !empty($job->scheduled_time)) {
            // Use raw UTC datetime from DB
            $utcDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $job->getOriginal('job_date') . ' ' . $job->getOriginal('scheduled_time'), 'UTC');

            // Convert to user timezone
            $convertedDateTime = $utcDateTime->setTimezone($userTimezone);

            // Set job_date and scheduled_time separately
            $job->job_date = $convertedDateTime->format('Y-m-d');
            $job->scheduled_time = $convertedDateTime->format('H:i');
        }

        //comment by nisha
        // $vendor_role = '';
        // $job->special_assistant_id = explode(',', $job->special_assistant_id);
        // if(isset($job->vendor_id)){
        //     $vendor_data = Vendor::where('id',$job->vendor_id)->first();
        //     $adminUser = AdminUser::find($vendor_data->admin_id);

        //     if ($adminUser) {
        //         $vendor_role = $adminUser->roles()->first();
        //     }
        // }

        $job->special_assistant_id = $job->special_assistant_id
            ? array_map('intval', explode(',', $job->special_assistant_id))
            : [];

        return view('admin.job.edit', [
            'job' => $job,
            'customers' => $customers,
            'time_format' => $time_format ?? 'HH:mm',
            'services' => $services,
            'servicecategories' => $servicecategories ?? collect([]),
            'providers' => $providers,
            'vendors' => $vendors,
            'providerpermission' => $providerpermission,
            'vendorpermission' => $vendor,
            'specialassistants' => $specialassistants,
            'routes' => $routes,
            'joblocations' => $joblocations,
            'selectedRouteId' => $selectedRouteId,
            'selectedproviderids' => $job->provider_ids,
            'statuss' => Job::getstatus(),
            'is_editable' => $is_editable,
            // 'vendor_role' => $vendor_role->name ?? ''
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateJob $request
     * @param Job $job
     * @return array|RedirectResponse|Redirector
     */
    /*laetst */
    // public function update(UpdateJob $request, Job $job)
    // {
    //     // dd($request->all());
    //     // Sanitize input (if necessary)
    //     $sanitized = $request->validated();

    //     // Update main Job details
    //     $job->update($sanitized);

    //     // Handle Job Locations
    //     $pickupAddress = $request['pickup_address'];

    //     foreach ($request['drop_locations'] as $locationData) {
    //         // dd($locationData);
    //         $dropLocation = $locationData['drop_location'];

    //         // Find existing JobLocations by job_id and drop_address
    //         $existingLocations = JobLocation::where('job_id', $job->id)
    //                         ->where(function($query) use ($dropLocation) {
    //                             $query->where('pickup_address', $dropLocation)
    //                                   ->orWhere('drop_address', $dropLocation);
    //                         })->get();

    //         // dd( $existingLocations );

    //         foreach ($existingLocations as $existingLocation) {
    //             // Update existing JobLocation if pickup_address or drop_address has changed
    //             if ($existingLocation->pickup_address !== $pickupAddress ||
    //                 $existingLocation->drop_address !== $dropLocation) {

    //                 $existingLocation->update([
    //                     'pickup_address' => $pickupAddress,
    //                     'drop_address' => $dropLocation,
    //                 ]);

    //                 // Optional: dd($existingLocation); // Uncomment for debugging purposes
    //             }
    //         }

    //         // If no existing JobLocation found, create a new one
    //         // if ($existingLocations->isEmpty()) {
    //         //     JobLocation::create([
    //         //         'job_id' => $job->id,
    //         //         'pickup_address' => $pickupAddress,
    //         //         'drop_address' => $dropLocation,
    //         //     ]);
    //         // }

    //         // Update $pickupAddress for the next iteration
    //         $pickupAddress = $dropLocation; // Set the current drop_location as the next pickup_address
    //     }

    //     // Respond to the request
    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/jobs'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/jobs');
    // }


    //latest
    // public function update(UpdateJob $request, Job $job)
    // {
    //     // Sanitize input (if necessary)
    //     $sanitized = $request->validated();

    //     // Update main Job details
    //     $job->update($sanitized);

    //     // Handle Job Locations
    //     $pickupAddress = $request['pickup_address'];

    //     foreach ($request['drop_locations'] as $locationData) {
    //         $dropLocation = $locationData['drop_location'];

    //         // Find existing JobLocations by job_id and matching either pickup_address or drop_address
    //         $existingLocations = JobLocation::where('job_id', $job->id)
    //                             ->where(function($query) use ($dropLocation, $pickupAddress) {
    //                                 $query->where('pickup_address', $pickupAddress)
    //                                     ->orWhere('drop_address', $dropLocation);
    //                             })->get();

    //         foreach ($existingLocations as $existingLocation) {
    //             // Update existing JobLocation if pickup_address or drop_address has changed
    //             if ($existingLocation->pickup_address !== $pickupAddress ||
    //                 $existingLocation->drop_address !== $dropLocation) {

    //                 $existingLocation->update([
    //                     'pickup_address' => $pickupAddress,
    //                     'drop_address' => $dropLocation,
    //                 ]);
    //             }
    //         }

    //         // If no existing JobLocation found, create a new one
    //         if ($existingLocations->isEmpty()) {
    //             JobLocation::create([
    //                 'job_id' => $job->id,
    //                 'pickup_address' => $pickupAddress,
    //                 'drop_address' => $dropLocation,
    //             ]);
    //         }

    //         // Update $pickupAddress for the next iteration
    //         $pickupAddress = $dropLocation; // Set the current drop_location as the next pickup_address
    //     }

    //     // Respond to the request
    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/jobs'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/jobs');
    // }

    // public function update(UpdateJob $request, Job $job)
    // {
    //     // Extract and sanitize input IDs
    //     $sanitized = [
    //         'customer_id' => $request->input('customer_id.id'),
    //         'provider_ids' => $request->input('provider_ids.id'),
    //         'service_id' => $request->input('service_id.id'),
    //         'category_id' => $request->input('category_id.id'),
    //         'vendor_id' => $request->input('vendor_id.id'),
    //         'special_assistant_id' => $request->input('special_assistant_id.id'),
    //         'route_id' => $request->input('route_id.id'),
    //     ];

    //     // Update main Job details
    //     $job->update($sanitized);

    //     // Handle Job Locations
    //     $pickupAddress = $request->input('pickup_address');

    //     foreach ($request->input('drop_locations') as $locationData) {
    //         $dropLocation = $locationData['drop_location'];

    //         // Find existing JobLocations by job_id and matching either pickup_address or drop_address
    //         $existingLocations = JobLocation::where('job_id', $job->id)
    //             ->where(function ($query) use ($dropLocation, $pickupAddress) {
    //                 $query->where('pickup_address', $pickupAddress)
    //                     ->orWhere('drop_address', $dropLocation);
    //             })->get();

    //         foreach ($existingLocations as $existingLocation) {
    //             // Update existing JobLocation if pickup_address or drop_address has changed
    //             if ($existingLocation->pickup_address !== $pickupAddress ||
    //                 $existingLocation->drop_address !== $dropLocation) {

    //                 $existingLocation->update([
    //                     'pickup_address' => $pickupAddress,
    //                     'drop_address' => $dropLocation,
    //                     'd'
    //                 ]);
    //             }
    //         }

    //         // If no existing JobLocation found, create a new one
    //         if ($existingLocations->isEmpty()) {
    //             JobLocation::create([
    //                 'job_id' => $job->id,
    //                 'pickup_address' => $pickupAddress,
    //                 'drop_address' => $dropLocation,
    //             ]);
    //         }

    //         // Update $pickupAddress for the next iteration
    //         $pickupAddress = $dropLocation; // Set the current drop_location as the next pickup_address
    //     }

    //     // Respond to the request
    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/jobs'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/jobs');
    // }

    public function update(UpdateJob $request, Job $job)
    {

        // dd($request->all());
        if (isset($request['special_assistant_id']) && is_array($request['special_assistant_id'])) {
            $ids = array_column($request['special_assistant_id'], 'id');
            $special_assistant_id = implode(',', $ids);
        } else {
            $special_assistant_id = '';
        }

        $sanitized = [
            'customer_id' => $request->input('customer_id.id'),
            'provider_ids' => $request->input('provider_ids.id'),
            'job_date' => $request->input('job_date'),
            'price' => $request->input('price'),
            'service_id' => $request->input('service_id.id'),
            'category_id' => $request->input('category_id.id'),
            'notes' => $request->input('notes'),
            'vendor_id' => $request->input('vendor_id.id'),
            // 'special_assistant_id' => $request->input('special_assistant_id.id'),
            'route_id' => $request->input('route_id.id'),
            // 'scheduled_time' => $request->scheduled_time,
            'subscription_scheduled_time' => $request->subscription_scheduled_time ?? null,
            'pickup_address' => $request->pickup_address ?? null,
            'is_it_subscription' => $request->is_it_subscription,
            'total_distance' => (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
            'total_amount' => (int) filter_var($request->total_amount, FILTER_SANITIZE_NUMBER_INT),
            'customer_address_checked' => $request->input('customer_address_checked', false),
        ];
        $sanitized['special_assistant_id'] = $special_assistant_id;
        // if (!empty($sanitized['job_date'])) {
        //     $sanitized['job_date'] = Carbon::createFromFormat('d/m/Y', $sanitized['job_date'])->format('Y-m-d H:i:s');
        // }

        // // Convert start_date_time if set
        // if (!empty($request->input('start_date_time'))) {
        //     $sanitized['start_date_time'] = Carbon::createFromFormat('d/m/Y H:i', $request->input('start_date_time'))->format('Y-m-d H:i:s');
        // }

        // // Convert end_date_time if set
        // if (!empty($request->input('end_date_time'))) {
        //     $sanitized['end_date_time'] = Carbon::createFromFormat('d/m/Y H:i', $request->input('end_date_time'))->format('Y-m-d H:i:s');
        // }

        $adminId = auth()->guard('admin')->user()->id;
        if (auth()->user()->hasRole('Administrator')) {
            $timezoneSetting = 'UTC';
        } else {
            $timezoneSetting = DB::table('profile_settings')->where('provider_id', $request->provider_ids)->first();
        }
        $userTimezone = $timezoneSetting->time_zone ?? 'UTC';

        if (!empty($request->scheduled_time) && !empty($request->job_date)) {
            $combinedDateTime = Carbon::parse($request->job_date . ' ' . $request->scheduled_time, $userTimezone)
                ->setTimezone('UTC');

            $scheduledTime = $combinedDateTime->format('H:i:s');
            $job_date = $combinedDateTime->format('Y-m-d');

            $sanitized['status'] = 11;
        } else if (!empty($request->job_date) && empty($request->scheduled_time)) {
            $job_date = $request->job_date;
            $scheduledTime = null;
            $sanitized['status'] = 10;
        } else {
            $scheduledTime = '';
            $job_date = '';
        }

        $sanitized['scheduled_time'] = $scheduledTime;
        $sanitized['job_date'] = $job_date;


        if ($request->price === null) {
            // dd("test");
            $provider_admin_id = Provider::where('id', $request->provider_ids)->first();
            $city = DB::table('city')
                ->select('id', 'latitude', 'longitude', 'name')
                // ->orderByRaw("ST_Distance_Sphere(
                //                 point(longitude, latitude),
                //                 point(?, ?)
                //             )", [$request->customer_lon, $request->customer_lat])
                // ->where('created_by', $provider_admin_id->admin_id)
                // ->first();
                ->where('created_by', $provider_admin_id->admin_id)
                ->whereBetween('latitude', [$request->customer_lat - 1, $request->customer_lat + 1])
                ->whereBetween('longitude', [$request->customer_lon - 1, $request->customer_lon + 1])
                ->orderByRaw("ST_Distance_Sphere(
                point(longitude, latitude),
                point(?, ?)
            )", [$request->customer_lon, $request->customer_lat])
                ->first();

            // dd($city, $request->customer_lon, $request->customer_lat,);

            $cityId = $city->id ?? null;

            // dd($request->customer_lat, $request->customer_lon, $cityId, $request->provider_ids);

            $vendorPricingQuery = DB::table('vendor_set_pricing')
                ->where('provider_id', $request->input('provider_ids'))
                ->where('vendor_id', $request->input('vendor_id'))
                ->where('city', $cityId)
                ->where('service_id', $request->input('service_id'))
                ->where('status', 1);

            // dd($request->input('provider_ids'),$request->input('vendor_id'), $cityId,$request->input('service_id'));
            // Include special assistant pricing if provided
            // if ($request->filled('special_assistant_id')) {
            //     $vendorPricingQuery->orWhere(function ($query) use ($request) {
            //         $query->whereNull('provider_id')
            //             ->whereNull('vendor_id')
            //             ->whereNull('created_by')
            //             ->where('special_assistant_id', $request->input('special_assistant_id'))
            //             ->where('service_id', $request->input('service_id.id'));
            //     });
            // }

            $vendorPricing = $vendorPricingQuery->get();
            // dd($request->vendor_id);
            // dd($request->provider_ids , $request->vendor_id ,  $cityId , $request->service_id,$request->status);
            // dd($vendorPricingQuery,$vendorPricing);
            // dd([
            //     'city' => $cityId,
            //     'vendor pricing' => $vendorPricing,
            //     'provider_id'=> $request->provider_ids,
            //     'vendor_id'=> $request->vendor_id,
            //     'service_id'=> $request->service_id,
            //     'service_id_1'=> $request->service_id

            // ]);


            $basePrice = 0;

            if ($vendorPricing->isNotEmpty()) {
                $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $matched = false;

                foreach ($vendorPricing as $pricing) {
                    if ($pricing->price_type == 'Fixed') {
                        $basePrice = $pricing->fixed_price ?? 0;
                        $matched = true;
                        break;
                    } elseif ($pricing->price_type == 'Range Wise') {
                        if (
                            (float)$totalDistance >= (float)$pricing->from &&
                            (float)$totalDistance <= (float)$pricing->to
                        ) {
                            $basePrice = $pricing->price;
                            $matched = true;
                            break;
                        }
                    } elseif ($pricing->price_type == 'Time & Distance') {
                        $basePrice = (floatval($pricing->base_price) + floatval($pricing->visit_price)) +
                            ($totalDistance * floatval($pricing->price_per_mile));
                        $matched = true;
                        break;
                    }
                }

                if (!$matched) {
                    return response()->json([
                        'errors' => [
                            'vendor_contract' => ['Range Missing in Vendor Contract.']
                        ]
                    ], 422);
                }
            } else {

                // $city = DB::table('city')
                //     ->select('id', 'latitude', 'longitude', 'name')
                //     ->orderByRaw("ST_Distance_Sphere(
                //                 point(longitude, latitude),
                //                 point(?, ?)
                //             )", [$request->customer_lon, $request->customer_lat])
                //     ->where('created_by', 1)
                //     ->first();
                // // dd($city,$request->customer_lon, $request->customer_lat);                // dd("sdds");
                // $cityId = $city->id ?? null;
                // $fallbackPricing = DB::table('vendor_set_pricing')
                //     ->whereNull('provider_id')
                //     ->whereNull('vendor_id')
                //     ->whereNull('special_assistant_id')
                //     ->where('city', $cityId)
                //     ->where('created_by', 1)
                //     ->where('status', 1)
                //     ->where('service_id', $request->input('service_id'))
                //     ->get();
                // // dd($cityId, $request->service_id, $fallbackPricing);
                // if ($fallbackPricing->isNotEmpty()) {
                //     $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

                //     foreach ($fallbackPricing as $pricing) {
                //         if ($pricing->price_type == 'Fixed') {
                //             $basePrice = $pricing->fixed_price ?? 0;
                //         } elseif ($pricing->price_type == 'Range Wise') {
                //             if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                //                 $basePrice = $pricing->price;
                //             }
                //         } elseif ($pricing->price_type == 'Time & Distance') {
                //             $distanceInMiles = $totalDistance;
                //             $basePrice = $pricing->base_price + $pricing->visit_price + ($distanceInMiles * $pricing->price_per_mile);
                //         }
                //     }
                // } else {
                //     $service = Service::find($request->input('service_id.id'));
                //     $basePrice = $service->admin_price ?? 0;
                // }

                if ($vendorPricing->isEmpty()) {
                    return response()->json([
                        'errors' => [
                            'vendor_contract' => ['Vendor Contract Not Found.']
                        ]
                    ], 422);
                }

                $sanitized['enter_price'] = 0;
            }
            // dd($basePrice);

            if (!empty($request->special_assistant_id)) {
                // dd("test");
                $special_assistant_price = 0;

                // Get the array of selected assistant objects
                $specialAssistantInput = $request->input('special_assistant_id');

                // Extract just the IDs into an array
                $specialAssistantIds = collect($specialAssistantInput)->pluck('id')->toArray(); // ✅ this stays as array

                // Query using array (NOT comma string)
                $specialPricing = DB::table('vendor_set_pricing')
                    ->whereNull('provider_id')
                    ->whereNull('vendor_id')
                    ->where('created_by', 1)
                    ->whereIn('special_assistant_id', $specialAssistantIds) // ✅ array used here
                    ->where('service_id', $request->input('service_id'))
                    ->get();

                // dd($specialPricing);



                $totalDistance = (float) filter_var($request->total_distance, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $special_assistant_price = 0;
                $matched = false;

                if ($specialPricing->isNotEmpty()) {
                    foreach ($specialPricing as $pricing) {
                        if ($pricing->price_type == 'Fixed') {
                            $special_assistant_price += floatval($pricing->fixed_price ?? 0);
                            $matched = true;
                        } elseif ($pricing->price_type == 'Range Wise') {
                            if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                                $special_assistant_price += floatval($pricing->price);
                                $matched = true;
                            }
                        } elseif ($pricing->price_type == 'Time & Distance') {
                            $special_assistant_price += floatval($pricing->base_price)
                                + floatval($pricing->visit_price)
                                + ($totalDistance * floatval($pricing->price_per_mile));
                            $matched = true;
                        }
                    }

                    if (!$matched) {
                        return response()->json([
                            'errors' => [
                                'vendor_contract' => ['Range Missing in Special Assistant Contract.']
                            ]
                        ], 422);
                    }
                }

                //else {
                //     // fallback if no assistant-specific pricing found
                //     $city = DB::table('city')
                //         ->select('id', 'latitude', 'longitude', 'name')
                //         ->orderByRaw("ST_Distance_Sphere(
                //     point(longitude, latitude),
                //     point(?, ?)
                //     )", [$request->customer_lon, $request->customer_lat])
                //         ->where('created_by', 1)
                //         ->first();

                //     $cityId = $city->id ?? null;

                //     $admin_pricing = DB::table('vendor_set_pricing')
                //         ->whereNull('provider_id')
                //         ->whereNull('vendor_id')
                //         ->whereNull('special_assistant_id')
                //         ->where('city', $cityId)
                //         ->where('created_by', 1)
                //         ->where('status', 1)
                //         ->where('service_id', $request->input('service_id'))
                //         ->get();

                //     if ($admin_pricing->isNotEmpty()) {
                //         foreach ($admin_pricing as $pricing) {
                //             if ($pricing->price_type == 'Fixed') {
                //                 $special_assistant_price += floatval($pricing->fixed_price ?? 0);
                //             } elseif ($pricing->price_type == 'Range Wise') {
                //                 if ($totalDistance >= $pricing->from && $totalDistance <= $pricing->to) {
                //                     $special_assistant_price += floatval($pricing->price);
                //                 }
                //             } elseif ($pricing->price_type == 'Time & Distance') {
                //                 $special_assistant_price += floatval($pricing->base_price)
                //                     + floatval($pricing->visit_price)
                //                     + ($totalDistance * floatval($pricing->price_per_mile));
                //             }
                //         }
                //     }
                // }
                // dd($specialPricing->isEmpty());
                if ($specialPricing->isEmpty()) {
                    // dd('yes');
                    return response()->json([
                        'errors' => [
                            'special_assistant_contract' => ['Special Assistant – Price Not Set.']
                        ]
                    ], 422);
                }

                // Add special assistant pricing to base
                $basePrice += $special_assistant_price;
            }

            $sanitized['price'] = round($basePrice, 2);
            // $sanitized['enter_price'] = 0;
            // dd($sanitized['price']);
        } // else {
        //     $sanitized['enter_price'] = 1;
        // }

        // $sanitized['city'] = $city->name ?? null;
        $job_date = $sanitized['job_date'] ?? null;

        if ($job_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $job_date)) {
                    $parts = explode('/', $job_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int) $parts[0] > 12) {
                        $sanitized['job_date'] = Carbon::createFromFormat('d/m/Y', $job_date)->format('Y-m-d');
                    } else {
                        $sanitized['job_date'] = Carbon::createFromFormat('m/d/Y', $job_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['job_date'] = Carbon::parse($job_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid job_date: " . $job_date . " - " . $e->getMessage());
                $sanitized['job_date'] = null;
            }
        }

        $start_date_time = $sanitized['start_date_time'] ?? null;

        if ($start_date_time) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $start_date_time)) {
                    $parts = explode('/', $start_date_time);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int) $parts[0] > 12) {
                        $sanitized['start_date_time'] = Carbon::createFromFormat('d/m/Y', $start_date_time)->format('Y-m-d');
                    } else {
                        $sanitized['start_date_time'] = Carbon::createFromFormat('m/d/Y', $start_date_time)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['start_date_time'] = Carbon::parse($start_date_time)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid start_date_time: " . $start_date_time . " - " . $e->getMessage());
                $sanitized['start_date_time'] = null;
            }
        }


        $end_date_time = $sanitized['end_date_time'] ?? null;

        if ($end_date_time) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $end_date_time)) {
                    $parts = explode('/', $end_date_time);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int) $parts[0] > 12) {
                        $sanitized['end_date_time'] = Carbon::createFromFormat('d/m/Y', $end_date_time)->format('Y-m-d');
                    } else {
                        $sanitized['end_date_time'] = Carbon::createFromFormat('m/d/Y', $end_date_time)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['end_date_time'] = Carbon::parse($end_date_time)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid end_date_time: " . $end_date_time . " - " . $e->getMessage());
                $sanitized['end_date_time'] = null;
            }
        }

        // $adminId = auth()->guard('admin')->user()->id;
        // // dd($adminId);

        // $profileSetting = \App\Models\ProfileSetting::where('admin_id', $adminId)->first();
        // // dd($profileSetting);
        // $userTimezone = $profileSetting->time_zone ?? 'UTC';
        // // dd($userTimezone);
        // if (!empty($sanitized['scheduled_time'])) {
        //     $adminId = auth()->guard('admin')->user()->id;
        //     $profileSetting = \App\Models\ProfileSetting::where('admin_id', $adminId)->first();
        //     $userTimezone = $profileSetting->time_zone ?? 'UTC';
        //     // dd($userTimezone );

        //     $sanitized['scheduled_time'] = \Carbon\Carbon::parse($sanitized['scheduled_time'], $userTimezone)->timezone('UTC');

        //     $sanitized['status'] = 11;
        // } else {
        //     $sanitized['status'] = $request->status ?? 10;
        // }

        $sanitized['enter_price'] = 1;
        // dd( $sanitized['scheduled_time']);

        $originalJob = $job->replicate();

        $job->update($sanitized);

        if ($request['is_it_subscription'] == true) {
            $days = [
                'job_id' => $job->id,
                'start_date_time' => $request->start_date_time ?? null,
                'end_date_time' => $request->end_date_time ?? null,
                'sunday' => 0,
                'monday' => 0,
                'tuesday' => 0,
                'wednesday' => 0,
                'thursday' => 0,
                'friday' => 0,
                'saturday' => 0,

                'updated_at' => now(),
            ];

            if (isset($request->days)) {
                foreach ($request->days as $day => $value) {

                    // print_r($value);
                    $days[$day] = $value ? 1 : 0;
                }
            }
            // DB::table('subscriptions')->where('job_id', $job->id)->update($days);
            // DB::table('subscriptions')->insert($days);
            DB::table('subscriptions')->updateOrInsert(
                ['job_id' => $job->id],
                $days
            );
        }

        $changedFields = [];

        foreach ($sanitized as $key => $newValue) {
            $oldValue = $originalJob->{$key};

            if ($oldValue instanceof \Carbon\Carbon) {
                $oldValue = $oldValue->toDateTimeString();
            }
            if ($newValue instanceof \Carbon\Carbon) {
                $newValue = $newValue->toDateTimeString();
            }

            if ($oldValue != $newValue) {
                $changedFields[$key] = $newValue;  // ✅ Only new value kept
            }
        }


        if ($job->id) {
            SendNotificationJob::dispatch($job->id, $changedFields)->delay(10);
        }

        $loopNo = 0;                                   // counter for readability
        $logFile = storage_path('logs/job_location_debug.log');
        file_put_contents(
            $logFile,
            PHP_EOL . str_repeat('-', 80) . PHP_EOL .
                now()->format('Y-m-d H:i:s') . '  START JOB #' . $job->id . PHP_EOL,
            FILE_APPEND
        );

        $pickupAddress = $request->input('pickup_address');
        $dropLocations = $request->input('drop_locations', []);

        if (!empty($pickupAddress) && is_array($dropLocations) && count($dropLocations) > 0) {

            DB::transaction(function () use ($job, $pickupAddress, $dropLocations, $logFile) {

                // 1️⃣ Delete all old legs for this job
                JobLocation::where('job_id', $job->id)->delete();

                $legs = [];
                $currentPickup = $pickupAddress;

                foreach ($dropLocations as $index => $locationData) {
                    $drop = $locationData['drop_location'];

                    $pickupCoords = $this->getCoordinates($currentPickup);
                    $dropCoords = $this->getCoordinates($drop);

                    $legs[] = [
                        'job_id' => $job->id,
                        'pickup_address' => $currentPickup,
                        'drop_address' => $drop,
                        'pickup_lat' => $pickupCoords['lat'],
                        'pickup_long' => $pickupCoords['lng'],
                        'drop_lat' => $dropCoords['lat'],
                        'drop_long' => $dropCoords['lng'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    file_put_contents(
                        $logFile,
                        "Leg " . ($index + 1) . " │ {$currentPickup} → {$drop}" . PHP_EOL,
                        FILE_APPEND
                    );

                    $currentPickup = $drop;
                }

                // 2️⃣ Bulk insert all new legs
                JobLocation::insert($legs);
            });
        }


        // Respond to the request
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/jobs'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/jobs');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyJob $request
     * @param Job $job
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyJob $request, Job $job)
    {
        $originalData = $job->getOriginal();
        // $job->delete();
        //instead of delete setting is_archive = 1 for deleted record
        DB::table('jobs')
            ->where('id', $job->id)
            ->update(['is_archive' => 1]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'deleted',
            'auditable_type' => Job::class,
            'auditable_id'   => $job->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-job-delete',
        ]);
        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyJob $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyJob $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // Job::whereIn('id', $bulkChunk)->delete();
                    //instead of delete update is_archive = 1 maintain record in database.
                    $ids = $bulkChunk->toArray();
                    $jobs = Job::whereIn('id', $ids)->get();
                    foreach ($jobs as $job) {
                        \OwenIt\Auditing\Models\Audit::create([
                            'user_id'        => auth('admin')->id(),
                            'event'          => 'deleted',
                            'auditable_type' => Job::class,
                            'auditable_id'   => $job->id,
                            'old_values'     => $job->getOriginal(),
                            'new_values'     => ['is_archive' => 1],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-job-bulk-delete',
                        ]);
                    }
                    DB::table('jobs')->whereIn('id', $ids)->update(['is_archive' => 1]);
                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function getRouteId(Request $request)
    {
        $providerIds = $request->input('provider_ids');

        // Logic to get route ID based on provider IDs
        // Assuming you have a function or a service to get the route ID
        $routeId = $this->findRouteIdByProviderIds($providerIds);

        return response()->json(['route_id' => $routeId]);
    }

    private function findRouteIdByProviderIds($providerIds)
    {
        $route = Route::where('provider_id', $providerIds)->get();

        return $route;
    }

    public function getRoute($id)
    {

        $job = job::where('id', $id)->first();
        $id = auth()->guard('admin')->user()->id;

        $routes = Route::where('created_by', $id)->where('status', 1)->get();

        // dd($job->route_id);
        return view('admin.job.view', ['id' => $id, 'routes' => $routes, 'selectedRouteId' => $job->route_id, 'job' => $job]);
    }

    public function updateroute($id, Request $request)
    {

        $job = Job::findOrFail($request['id']);

        if ($job->route_id) {
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'This job already has a route assigned.',
                ], 400); // Returning 400 status for the error
            }

            return redirect('admin/jobs')->with('error', 'This job already has a route assigned.');
        }


        $job->route_id = $request['route_id'];
        $job->save();

        $route = Route::find($job->route_id);
        $customer = Customer::find($job->customer_id);
        $driver = Driver::find($route->driver_id);


        $services = Service::find($job->service_id);
        $vendor = Vendor::find($job->vendor_id);
        $provider = Provider::find($job->provider_ids);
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

        $servicecategories = ServiceCategory::find($job->category_id);
        $specialassistance = SpecialAssistance::find($job->special_assistant_id);

        // dd($services->verification_type);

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
            'route_id' => (int) $job->route_id ?? 0,
            // 'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" ?? "",
            'driver_name' => isset($driver) && is_object($driver) ? "{$driver->first_name} {$driver->middle_name} {$driver->last_name}" : "",
            'driver_phone_number' => $driver->phone_number ?? "",
            'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
            'customer_number' => $customer->phone_number ?? "",
            'service_name' => $services->service_name,
            // 'verification_type' => $services->verification_type ?? '',
            'verification_type' => [
                'document' => $documentVerification,
                'signature' => $signatureVerification,
                'none' => $noneVerification,
                'otp' => $otpVerification
            ],
            'description' => $job->description ?? '',
            'otp' => (string) $services->otp ?? '',
            'service_category_name' => $servicecategories->category_name ?? '',
            'route_name' => $route->name ?? '',
            'price' => $job->price,
            'locations' => $locationDetails,
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            'special_assistance' => $specialassistance->name ?? '',
            'status' => "10",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer',
            'document_url' => $job->document_url ?? ""
        ];


        if (!empty($job->route_id)) {

            $driverFcmtokens = DB::table('fcm_tokens')->where('driver_id', $driver->id)->pluck('fcm_token');
            $assistantFcmtokens = [];

            // If there is an assistant for the route, get their FCM tokens
            if ($route->assistant_id) {
                $assistantFcmtokens = DB::table('fcm_tokens')->where('assistant_id', $route->assistant_id)->pluck('fcm_token');
            }

            // Combine the FCM tokens of both the driver and the assistant
            $fcmtokens = $driverFcmtokens->merge($assistantFcmtokens);

            // $title = "Job Canceled Succesfully By Provider!";
            // $body = "job with route " . $route->name . " has been Canceled";

            $title = "New Ride Created";
            $body = "A new job with route " . $route->name . " has been created.";

            if ($job->scheduled_time) {
                $shortDelay = 10;

                \Log::info('job ID: ' . $job->id);
                \Log::info('Handling SendNotificationJob for job ID: ' . $shortDelay);

                foreach ($fcmtokens as $fcmToken) {
                    \Log::info('job ID: ' . $fcmToken);
                    SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds($shortDelay));
                }
            } else {
                // Loop through all FCM tokens and send the notification to each token
                foreach ($fcmtokens as $fcmToken) {
                    $this->fcmService->sendNotification($fcmToken, $title, $body, [
                        'job' => $jobDetails
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/jobs'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/jobs');
    }

    // public function updatescheduledjobtime(Request $request, $jobId)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'scheduled_time' => 'required|date_format:H:i',
    //     ]);
    //     $job = Job::findOrFail($jobId);
    //     $route = Route::findOrFail($job->route_id);
    //     $driverAvailability = DriverAvailiblity::where('driver_id', $route->driver_id)
    //         ->where(function ($query) use ($request) {
    //             $query
    //             // ->where('start_time', '<=', $request->input('scheduled_time'))
    //                 ->where('end_time', '>=', $request->input('scheduled_time'));
    //         })
    //         ->exists();
    //     if (!$driverAvailability) {
    //         return response()->json(['message' => 'Driver is not available for this time.'], 400);
    //     }
    //     $job->scheduled_time = $request->input('scheduled_time');
    //     $job->save();
    //     return response()->json(['message' => 'Scheduled time updated successfully!']);
    // }

    // public function updatescheduledjobtime(Request $request, $jobId)
    // {
    //     $validatedData = $request->validate([
    //         'scheduled_time' => 'nullable|date_format:H:i',
    //     ], [
    //         'scheduled_time.date_format' => 'The scheduled time must be in the format HH:MM.',
    //     ]);

    //     $job = Job::findOrFail($jobId);

    //     $route = Route::findOrFail($job->route_id);
    //     $customer = Customer::findOrFail($job->customer_id);
    //     $driver = Driver::findOrFail($route->driver_id);
    //     $services = Service::findOrFail($job->service_id);
    //     $vendor = Vendor::findOrFail($job->vendor_id);
    //     $provider = Provider::findOrFail($job->provider_ids);
    //     $joblocation = JobLocation::where('job_id', $jobId)->firstOrFail();
    //     $servicecategories = ServiceCategory::findOrFail($job->category_id);
    //     $specialassistance = SpecialAssistance::findOrFail($job->special_assistant_id);

    //     $pickupCoordinates = $this->getCoordinates($joblocation->pickup_address);
    //     $dropCoordinates = $this->getCoordinates($joblocation->drop_address);

    //     $jobDetails = [
    //         'job_id' => $job->id,
    //         'job_date' => $job->job_date,
    //         'customer_id' => $job->customer_id,
    //         'service_id' => $job->service_id,
    //         'service_category_id' => $job->category_id,
    //         'vendor_id' => $job->vendor_id,
    //         'route_id' => $job->route_id,
    //         'driver_name' => "{$driver->first_name} {$driver->middle_name} {$driver->last_name}",
    //         'driver_phone_number' => $driver->phone_number,
    //         'customer_name' => "{$customer->first_name} {$customer->middle_name} {$customer->last_name}",
    //         'service_name' => $services->service_name,
    //         'verification_type' => $services->verification_type ?? '',
    //         'otp' => $services->otp ?? '',
    //         'service_category_name' => $servicecategories->category_name ?? '',
    //         'route_name' => $route->name,
    //         'price' => $job->price,
    //         'pickup_latitude' => $pickupCoordinates['lat'],
    //         'pickup_longitude' => $pickupCoordinates['lng'],
    //         'pickup_address' => $joblocation->pickup_address,
    //         'drop_address' => $joblocation->drop_address,
    //         'drop_latitude' => $dropCoordinates['lat'],
    //         'drop_longitude' => $dropCoordinates['lng'],
    //         'vendor' => $vendor->name ?? '',
    //         'provider' => $provider->name ?? '',
    //         'special_assistance' => $specialassistance->name ?? '',
    //         'status' => "10",
    //         'is_payment_recieved' => $job->is_payment_recieved ?? 0,
    //         'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer'
    //     ];

    //     $driverAvailability = DriverAvailiblity::where('driver_id', $route->driver_id)
    //         ->where(function ($query) use ($request) {
    //             $query
    //             ->where('start_time', '<=', $request->input('scheduled_time'))
    //                 ->where('end_time', '>=', $request->input('scheduled_time'));
    //         })
    //         ->exists();


    //     if (!$driverAvailability) {
    //         return response()->json(['message' => 'Driver is not available for this time.'], 400);
    //     }

    //     $job->scheduled_time = $request->input('scheduled_time');
    //     $job->save();

    //     $scheduledTime = Carbon::parse($request->input('scheduled_time'));
    //     $now = Carbon::now();
    //     $delay = $scheduledTime->diffInSeconds($now);

    //     if ($delay < 0) {
    //         return response()->json(['message' => 'Scheduled time must be in the future.'], 400);
    //     }

    //     // SendNotificationJob::dispatch($job->id)->delay($delay);

    //     if (!empty($route->driver->fcm_token)) {
    //         $fcmToken = $route->driver->fcm_token;
    //         $title = "New Ride Created";
    //         $body = "A new job with route " . $route->name . " has been created.";

    //         $this->fcmService->sendNotification($fcmToken, $title, $body, [
    //             'job' => $jobDetails
    //         ]);

    //         $scheduledTime = Carbon::parse($request->input('scheduled_time'));

    //         $now = Carbon::now();
    //         $delay = $scheduledTime->diffInSeconds($now);

    //         if ($delay < 0) {
    //             return response()->json(['message' => 'Scheduled time must be in the future.'], 400);
    //         }

    //         $job->scheduled_time = $request->input('scheduled_time');
    //         $job->save();

    //         if (!empty($route->driver->fcm_token)) {
    //             $fcmToken = $route->driver->fcm_token;
    //             $title = "New Ride Created";
    //             $body = "A new job with route " . $route->name . " has been created.";

    //             $delay = 120;
    //             SendNotificationJob::dispatch($job->id)->delay($delay);
    //         }
    //     }
    //     return response(['message' => trans('Scheduled time updated successfully!')]);
    // }

    public function updatescheduledjobtime(Request $request, $jobId)
    {
        $validatedData = $request->validate([
            'scheduled_time' => 'nullable|date_format:H:i',
        ], [
            'scheduled_time.date_format' => 'The scheduled time must be in the format HH:MM.',
        ]);

        $job = Job::findOrFail($jobId);

        $route = Route::findOrFail($job->route_id);
        $customer = Customer::findOrFail($job->customer_id);
        $driver = Driver::findOrFail($route->driver_id);
        $services = Service::findOrFail($job->service_id);
        $vendor = Vendor::findOrFail($job->vendor_id);
        $provider = Provider::findOrFail($job->provider_ids);
        $joblocation = JobLocation::where('job_id', $jobId)->firstOrFail();
        $servicecategories = ServiceCategory::findOrFail($job->category_id);
        $specialassistance = SpecialAssistance::findOrFail($job->special_assistant_id);

        $pickupCoordinates = $this->getCoordinates($joblocation->pickup_address);
        $dropCoordinates = $this->getCoordinates($joblocation->drop_address);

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
            'verification_type' => $services->verification_type ?? '',
            'otp' => $services->otp ?? '',
            'service_category_name' => $servicecategories->category_name ?? '',
            'route_name' => $route->name,
            'price' => $job->price,
            'pickup_latitude' => $pickupCoordinates['lat'],
            'pickup_longitude' => $pickupCoordinates['lng'],
            'pickup_address' => $joblocation->pickup_address,
            'drop_address' => $joblocation->drop_address,
            'drop_latitude' => $dropCoordinates['lat'],
            'drop_longitude' => $dropCoordinates['lng'],
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            'special_assistance' => $specialassistance->name ?? '',
            'status' => "10",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer'
        ];

        $driverAvailability = DriverAvailiblity::where('driver_id', $route->driver_id)
            ->where(function ($query) use ($request) {
                $query
                    ->where('start_time', '<=', $request->input('scheduled_time'))
                    ->where('end_time', '>=', $request->input('scheduled_time'));
            })
            ->exists();

        if (!$driverAvailability) {
            return response()->json(['message' => 'Driver is not available for this time.'], 400);
        }

        $job->scheduled_time = $request->input('scheduled_time');
        $job->save();

        $scheduledTime = Carbon::parse($request->input('scheduled_time'));
        $now = Carbon::now();
        $delay = $scheduledTime->diffInSeconds($now);

        \Log::info('Scheduled time: ' . $scheduledTime);
        \Log::info('Current time: ' . $now);
        \Log::info('Delay in seconds: ' . $delay);


        if ($delay < 0) {
            return response()->json(['message' => 'Scheduled time must be in the future.'], 400);
        }

        if (!empty($route->driver->fcm_token)) {
            $fcmToken = $route->driver->fcm_token;
            $title = "New Ride Created";
            $body = "A new job with route " . $route->name . " has been created.";

            // Dispatch notification job
            \Log::info('Dispatching SendNotificationJob for job ID: ' . $job->id);
            // SendNotificationJob::dispatch($job->id)->delay($delay);

            $shortDelay = 60; // 1 minute for testing
            SendNotificationJob::dispatch($job->id)->delay($shortDelay);
        }

        return response(['message' => 'Scheduled time updated successfully!']);
    }

    public function scheduledtime()
    {
        $currentTime = Carbon::now()->format('h:i');
        \Log::info('Current time: ' . $currentTime);

        $currentTime24Hour = Carbon::now()->format('H:i');

        $jobs = Job::where('scheduled_time', $currentTime24Hour)->get();

        // dd($jobs);
        // dd($jobs);
        \Log::info('Dispatching SendNotificationJob for job IDs: ' . $jobs);

        foreach ($jobs as $job) {
            $this->processJob($job);
        }
    }

    protected function processJob($job)
    {
        $route = Route::findOrFail($job->route_id);
        $customer = Customer::findOrFail($job->customer_id);
        $driver = Driver::findOrFail($route->driver_id);
        $services = Service::findOrFail($job->service_id);
        $vendor = Vendor::findOrFail($job->vendor_id);
        $provider = Provider::findOrFail($job->provider_ids);
        // $joblocation = JobLocation::where('job_id', $job->id)->firstOrFail();
        $servicecategories = ServiceCategory::findOrFail($job->category_id);
        $specialassistance = SpecialAssistance::findOrFail($job->special_assistant_id);
        $joblocations = JobLocation::where('job_id', $job->id)->get();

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
            'customer_number' => $customer->phone_number ?? "",
            'service_name' => $services->service_name,
            'verification_type' => $services->verification_type ?? '',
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
            'description' => $job->description,
            'vendor' => $vendor->name ?? '',
            'provider' => $provider->name ?? '',
            'special_assistance' => $specialassistance->name ?? '',
            'status' => "10",
            'is_payment_recieved' => $job->is_payment_recieved ?? 0,
            'is_created_from' => $driver->is_created_from ?? $provider ? 'provider' : 'freelancer'
        ];


        // if($jobDetails){
        //     $this->fcmService->sendNotification($route->driver->fcm_token, $title, $body, [
        //         'job' => $jobDetails
        //     ]);
        // }

        if (!empty($job->route_id)) {
            $fcmToken = $driver->fcm_token;
            $title = "New Ride Created";
            $body = "A new job with route " . $route->name . " has been created.";

            $this->fcmService->sendNotification($fcmToken, $title, $body, [
                'job' => $jobDetails
            ]);
        }

        // if (!empty($route->driver->fcm_token)) {
        //     $fcmToken = $route->driver->fcm_token;
        //     $title = "New Ride Created";
        //     $body = "A new job with route " . $route->name . " has been created.";

        //     \Log::info('Dispatching SendNotificationJob for job ID: ' . $job->id);

        //     SendNotificationJob::dispatch($job->id)->delay(now()->addSeconds(10)); // Adjust delay if needed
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


    public function data($providerid)
    {
        // dd("sdf");
        $id = auth()->guard('admin')->user()->id;
        $provider = Provider::findOrFail($providerid);
        $routeIdInput = request()->input('route_id');
        // dd($routeIdInput);
        $scheduledTimeInput = request()->input('scheduled_time');
        // dd($scheduledTimeInput);
        $jobDateInput = request()->input('job_date');
        $serviceIds = request()->input('service');
        $specialAssistantIds = request()->input('special_assistant');
        // echo "<PRE>";print_r($specialAssistantIds);exit;
        $scheduledTime = Carbon::parse($scheduledTimeInput)->format('H:i:s');
        $jobDate = $jobDateInput;
        $dayOfWeek = Carbon::parse($jobDate)->dayOfWeek;

        // Check if the user has the "Vendor" role
        $modelroles = DB::table('model_has_roles')->where('model_id', $id)->first();
        $vendor = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Vendor')->first();

        if ($vendor) {
            // If the user is a Vendor, filter vendors and customers based on the authenticated user's ID
            $vendors = Vendor::where('admin_id', $id)->where('status', 1)->get();
            $customers = Customer::where('created_by', $id)->where('status', 1)->get();
        } else {
            // If the user is not a Vendor, fetch all vendors and customers (or based on other conditions)
            $vendors = Vendor::where('created_by', $provider->admin_id)->where('status', 1)->get();
            $customers = Customer::where('created_by', $provider->admin_id)
                ->where('status', 1)
                ->get();
        }
        // dd($scheduledTimeInput);
        $routes = [];
        // dd($routes);
        $vendor_role = auth()->user()->hasRole('Vendor');

        // Common filters
        $filterDrivers = function ($query) use ($serviceIds, $specialAssistantIds) {
            if (!empty($serviceIds)) {
                $query->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
            }

            if (!empty($specialAssistantIds)) {
                $idsArray = explode(',', $specialAssistantIds);
                $query->where(function ($q) use ($idsArray) {
                    foreach ($idsArray as $id) {
                        $q->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                    }
                });
            }
        };
        // dd($filterDrivers);

        if ($id == 1) {
            // Super Admin Logic
            // dd("123");
            if (!$scheduledTimeInput && empty($routeIdInput)) {
                // No time, no route selected — show all eligible drivers
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                $filterDrivers($driversQuery);

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider->id)
                    ->where('status', 1)
                    ->with(['driver', 'vehicle'])
                    ->get();
            } else {
                // Time selected — filter drivers by availability
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                $filterDrivers($driversQuery);

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider->id)
                    ->where('status', 1)
                    ->with(['driver', 'vehicle'])
                    ->get();
            }
        } else {
            // Other Admins or Vendors
            $provider_save_id = Provider::where('admin_id', auth()->user()->id)->value('id');
            // dd($provider_save_id);
            if ($vendor_role === true) {
                // dd("0");
                // Vendor OR no scheduled time — return all eligible drivers for vendor
                $driversQuery = Driver::where('status', 1);
                $filterDrivers($driversQuery);

                $filteredDriverIds = $driversQuery->pluck('id')->toArray();

                $routes = Route::where('provider_id', $provider->id)
                    ->where('status', 1)
                    ->whereIn('driver_id', $filteredDriverIds)
                    ->get();
            } else if (!$scheduledTimeInput || $vendor_role === false) {
                // dd("1");
                // Vendor OR no scheduled time — return all eligible drivers for vendor
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');
                // dd(DB::getQueryLog());
                // dd($availableDriverIds);

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                // dd($driversQuery->tosql());
                $filterDrivers($driversQuery);
                // DB::enableQueryLog();
                $filteredDriverIds = $driversQuery->pluck('id');
                // dd($filteredDriverIds);
                // dd(DB::getQueryLog());
                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider_save_id)
                    ->where('status', 1)
                    ->get();
                // dd($availableDriverIds,$driversQuery,$filteredDriverIds,$routes);
            } else if ($scheduledTimeInput) {
                // dd("3");
                // DB::enableQueryLog();
                // Time provided but no route — filter by availability only
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');
                // dd(DB::getQueryLog());
                // dd($availableDriverIds);

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                $filterDrivers($driversQuery);
                // DB::enableQueryLog();
                $filteredDriverIds = $driversQuery->pluck('id');
                // dd(DB::getQueryLog());
                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider_save_id)
                    ->where('status', 1)
                    ->get();
            } else {
                // dd("4");
                // Scheduled time and route both provided — do strict availability check
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                $filterDrivers($driversQuery);

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider_save_id)
                    ->where('status', 1)
                    ->get();
            }
        }


        $customerIds = request()->input('customer');
        if (!empty($customerIds)) {
            foreach ($customerIds as $customerId) {
                $excludedDriverIds = Customer::find($customerId)->excluded_driver_id;
                if ($excludedDriverIds) {
                    $excludedDriverIds = explode(',', $excludedDriverIds);
                    $routes = $routes->filter(function ($route) use ($excludedDriverIds) {
                        return !in_array($route->driver_id, $excludedDriverIds);
                    });
                }
            }
        }

        // $specialassistance = SpecialAssistance::where('status', 1)->get();
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            // $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistance = SpecialAssistance::where('status', 1)->get();
        } else {
            $specialassistance = SpecialAssistance::where('status', 1)->get();
        }

        $routes = $routes->map(function ($route) {
            return [
                'id' => $route->id,
                'name' => $route->name,
                'route_name' => $route->name,
                'driver_name' => collect([optional($route->driver)->first_name, optional($route->driver)->last_name])->filter()->join(' ') ?: 'No Driver Found',
                'assistant_name' => collect([optional($route->assistant)->first_name, optional($route->assistant)->last_name])->filter()->join(' ') ?: 'No Assistant Found',
                'vehicle_name' => optional($route->vehicle)->name ?? 'No Vehicle Found', // Prevents null error
            ];
        });


        // dd($routes);
        // dd($routes);

        return response()->json([
            'vendors' => $vendors,
            'customers' => $customers,
            'routes' => $routes,
            'specialassistants' => $specialassistance
        ]);
    }
    public function servicedata($serviceid)
    {

        // $servies = Service::where('category_id', $serviceid)->where('status', 1)->get();
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $servies =  Service::where('category_id', $serviceid)->whereIn('id', $service_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $service_ids = $vendor ? explode(',', $vendor->vendor_selected_services) : [];
            $servies =  Service::where('category_id', $serviceid)->whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $servies =  Service::where('category_id', $serviceid)->where('status', 1)->get();
        }

        return response()->json([
            'services' => $servies
        ]);
    }

    public function servicedata1($jobid)
    {

        $job = Job::where('id', $jobid)->first();

        // $servies = Service::where('category_id', $job->service_id)->get();
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $servies =  Service::where('category_id', $job->service_id)->whereIn('id', $service_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $service_ids = $vendor ? explode(',', $vendor->vendor_selected_services) : [];
            $servies =  Service::where('category_id', $job->service_id)->whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $servies =  Service::where('category_id', $job->service_id)->where('status', 1)->get();
        }

        return response()->json([
            'services' => $servies,
            'job' => $job
        ]);
    }

    public function data1($jobid, $category_id = null)
    {
        // dd("sdf");
        $id = auth()->guard('admin')->user()->id;
        $job = Job::where('id', $jobid)->first();

        $provider = Provider::findOrFail($job->provider_ids);
        $serviceIds = request()->input('service');
        $specialAssistantIds = request()->input('special_assistant');

        $providerId = $provider->id;

        // Fetch services based on category_id
        // $services = $category_id
        //     ? Service::where('category_id', $category_id)->where('status', 1)->get()
        //     : Service::where('status', 1)->get();

        // Check if the user has the "Vendor" role
        $modelroles = DB::table('model_has_roles')->where('model_id', $id)->first();
        $vendor = DB::table('roles')->where('id', $modelroles->role_id)->where('name', 'Vendor')->first();

        if ($vendor) {
            // If the user is a Vendor, filter vendors and customers based on the authenticated user's ID
            $vendors = Vendor::where('admin_id', $id)->where('status', 1)->get();
            $customers = Customer::where('created_by', $id)->where('status', 1)->get();
        } else {
            // If the user is not a Vendor, fetch all vendors and customers (or based on other conditions)
            $vendors = Vendor::where('created_by', $provider->admin_id)->where('status', 1)->get();
            $customers = Customer::where('created_by', $provider->admin_id)
                ->where('status', 1)
                ->get();
        }

        $jobDateInput = request()->input('job_date');
        $scheduledTimeInput = request()->input('scheduled_time');
        $scheduledTime = $scheduledTimeInput ? Carbon::parse($scheduledTimeInput)->format('H:i:s') : null;
        $jobDate = $jobDateInput;
        $dayOfWeek = Carbon::parse($jobDate)->dayOfWeek;
        // dd($dayOfWeek);

        $routes = [];
        if ($id == 1) {

            // dd($id);
            if (!$scheduledTimeInput || empty($routeIdInput)) {
                $driversQuery = Driver::where('status', 1);
                if (!empty($serviceIds)) {
                    $driversQuery->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
                }
                if (!empty($specialAssistantIds)) {
                    $idsArray = explode(',', $specialAssistantIds);

                    $driversQuery->where(function ($query) use ($idsArray) {
                        foreach ($idsArray as $id) {
                            $query->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                        }
                    });
                }

                $filteredDriverIds = $driversQuery->pluck('id')->toArray();

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider->id)->where('status', 1)->with(['driver', 'vehicle'])->get();
            } else {
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');
                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                if (!empty($serviceIds)) {
                    $driversQuery->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
                }
                if (!empty($specialAssistantIds)) {
                    $idsArray = explode(',', $specialAssistantIds);

                    $driversQuery->where(function ($query) use ($idsArray) {
                        foreach ($idsArray as $id) {
                            $query->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                        }
                    });
                }

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $providerId)
                    ->where('status', 1)
                    ->with(['driver', 'vehicle'])
                    ->get();
            }
        } else {
            if (!$scheduledTimeInput) {
                // dd("1");
                $driversQuery = Driver::where('status', 1);

                if (!empty($serviceIds)) {
                    $driversQuery->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
                }

                if (!empty($specialAssistantIds)) {
                    $idsArray = explode(',', $specialAssistantIds);

                    $driversQuery->where(function ($query) use ($idsArray) {
                        foreach ($idsArray as $id) {
                            $query->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                        }
                    });
                }

                $filteredDriverIds = $driversQuery->pluck('id')->toArray();

                // Get routes where approve_vendor_id is in driver or vehicle table
                $routes = Route::where('provider_id', $provider->id)
                    ->where('status', 1)
                    // ->where(function ($query) use ($id) {
                    //     $query->whereHas('driver', function ($q) use ($id) {
                    //         $q->whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$id]);
                    //     })
                    //         ->orWhereHas('vehicle', function ($q) use ($id) {
                    //             $q->whereRaw("FIND_IN_SET(?, approve_vendor_id)", [$id]);
                    //         });
                    // })
                    ->whereIn('driver_id', $filteredDriverIds)

                    ->get();
            } else if (empty($routeIdInput) && $scheduledTimeInput) {
                // dd("2");
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');
                // dd($dayOfWeek,$scheduledTime,$availableDriverIds);
                $provider_save_id = Provider::where('admin_id', auth()->user()->id)->pluck('id');

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                if (!empty($serviceIds)) {
                    $driversQuery->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
                }
                if (!empty($specialAssistantIds)) {
                    $idsArray = explode(',', $specialAssistantIds);

                    $driversQuery->where(function ($query) use ($idsArray) {
                        foreach ($idsArray as $id) {
                            $query->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                        }
                    });
                }

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider_save_id)
                    ->where('status', 1)
                    ->get();
            } else {
                // dd("12");
                $availableDriverIds = DriverAvailiblity::where('days', $dayOfWeek)
                    ->whereTime('start_time', '<=', $scheduledTime)
                    ->whereTime('end_time', '>=', $scheduledTime)
                    ->pluck('driver_id');

                $provider_save_id = Provider::where('admin_id', auth()->user()->id)->pluck('id');

                $driversQuery = Driver::whereIn('id', $availableDriverIds);
                if (!empty($serviceIds)) {
                    $driversQuery->whereRaw("FIND_IN_SET(?, service_ids)", [$serviceIds]);
                }
                if (!empty($specialAssistantIds)) {
                    $idsArray = explode(',', $specialAssistantIds);

                    $driversQuery->where(function ($query) use ($idsArray) {
                        foreach ($idsArray as $id) {
                            $query->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$id]);
                        }
                    });
                }

                $filteredDriverIds = $driversQuery->pluck('id');

                $routes = Route::whereIn('driver_id', $filteredDriverIds)
                    ->where('provider_id', $provider_save_id)
                    ->where('status', 1)
                    ->get();
            }
        }

        $customerIds = request()->input('customer');
        if (!empty($customerIds)) {
            foreach ($customerIds as $customerId) {
                $excludedDriverIds = Customer::find($customerId)->excluded_driver_id;
                if ($excludedDriverIds) {
                    $excludedDriverIds = explode(',', $excludedDriverIds);
                    $routes = $routes->filter(function ($route) use ($excludedDriverIds) {
                        return !in_array($route->driver_id, $excludedDriverIds);
                    });
                }
            }
        }

        // $specialassistance = SpecialAssistance::where('status', 1)->get();
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $services = $category_id
                ? Service::whereIn('id', $service_ids)->where('category_id', $category_id)->where('status', 1)->get()
                : Service::where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            $service_ids = $vendor ? explode(',', $vendor->vendor_selected_services) : [];
            // $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistance = SpecialAssistance::where('status', 1)->get();
            $services = $category_id
                ? Service::whereIn('id', $service_ids)->where('category_id', $category_id)->where('status', 1)->get()
                : Service::where('status', 1)->get();
        } else {
            $specialassistance = SpecialAssistance::where('status', 1)->get();
            $services = $category_id
                ? Service::where('category_id', $category_id)->where('status', 1)->get()
                : Service::where('status', 1)->get();
        }


        $routes = $routes->map(function ($route) {
            return [
                'id' => $route->id,
                'name' => $route->name,
                'route_name' => $route->name,
                'driver_name' => collect([optional($route->driver)->first_name, optional($route->driver)->last_name])->filter()->join(' ') ?: 'No Driver Found',
                'assistant_name' => collect([optional($route->assistant)->first_name, optional($route->assistant)->last_name])->filter()->join(' ') ?: 'No Assistant Found',
                'vehicle_name' => optional($route->vehicle)->name ?? 'No Vehicle Found', // Prevents null error
            ];
        });


        // dd($routes);

        // return response()->json([
        //     'vendors' => $vendors,
        //     'customers' => $customers,
        //     'routes' => $routes,
        //     'specialassistants' => $specialassistance
        // ]);
        // dd("asdf");
        return response()->json([
            'job' => $job,
            'vendors' => $vendors,
            'customers' => $customers,
            'routes' => $routes,
            'specialassistants' => $specialassistance,
            'services' => $services,
        ]);
    }

    public function generateJobs()
    {
        // dd("dfgb");
        Artisan::call('subscriptions:generate-jobs');

        return response()->json([
            'success' => true,
            'message' => 'Job generation command executed successfully.',
            // 'created_jobs' => $createdJobs,
        ]);
    }
    public function unarchive(Job $job)
    {
        $originalData = $job->getOriginal();
        DB::table('jobs')
            ->where('id', $job->id)
            ->update(['is_archive' => 0]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'restored',
            'auditable_type' => Job::class,
            'auditable_id'   => $job->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 0],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-job-unarchive',
        ]);

        return redirect()->back();
    }

    public function toggleSubscription($id)
    {
        $job = Job::findOrFail($id);

        // Ensure it's the original job
        $isSubscribed = \DB::table('subscriptions')->where('job_id', $job->id)->exists();

        if (!$isSubscribed) {
            return redirect()->back()->with('error', 'First, activate your subscription.');
        }

        $newStatus = $job->is_it_subscription == 1 ? 0 : 1;

        // Update original job
        $job->is_it_subscription = $newStatus;
        $job->save();

        // Update all generated child jobs
        Job::where('parent_job_id', $job->id)->update([
            'is_it_subscription' => $newStatus,
        ]);

        return redirect()->back()->with('success', 'Subscription status updated successfully.');
    }




    // public function viewInvoice(Job $job)
    // {
    //     $job->load('service', 'provider', 'vendor', 'customer');
    //     $invoice = $job->generateInvoice();

    //     $vendorSetPrice = DB::table('vendor_set_pricing')
    //         ->where('created_by', $job->vendor->created_by ?? 1)
    //         ->where('service_id', $job->service_id)
    //         ->first();

    //     $fallbackPricing = null;
    //     if (!$vendorSetPrice) {
    //         $fallbackPricing = DB::table('vendor_set_pricing')
    //             ->where('created_by', 1)
    //             ->where('service_id', $job->service_id)
    //             ->first();
    //     }

    //     return view('admin.job.invoice', compact('invoice', 'job', 'vendorSetPrice', 'fallbackPricing'));
    // }

    public function viewInvoice(Job $job)
    {
        // dd('dfsx');
        // $job->load('service', 'provider', 'vendor', 'customer');

        // $invoice = $job->generateInvoice();
        // // dd($invoice);
        // // $view_invoices =

        // $fallbackPricing = null;
        // // if (!$invoice->vendor_set_price && !$invoice->price_type) {
        // // dd("s");
        // $fallbackPricing = VendorSetPricing::whereNull('provider_id')
        //     ->whereNull('vendor_id')
        //     ->whereNull('special_assistant_id')
        //     ->where('created_by', 1)
        //     ->where('service_id', $job->service_id)
        //     ->first();
        // }

        $invoice = Invoice::where('job_id', $job->id)->first();
        $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
        $timezone = $timezoneSetting->time_zone ?? 'UTC';

        $dateUTC = Carbon::parse($job->job_date, 'UTC')->setTimezone($timezone);
        $job_date = $dateUTC->format('M d, Y');

        // dd($job_date);


        return view('admin.job.invoice', compact('invoice', 'job_date'));
    }




    public function downloadInvoice(Invoice $invoice)
    {
        // dd($invoice);


        $invoice->load('job.service', 'provider', 'vendor');
        // dd($invoice);
        $data = [
            'invoice' => $invoice,
            'job' => $invoice->job,
        ];
        // dd($data);

        $pdf = Pdf::loadView('admin.job.invoice-pdf', $data);
        // dd($pdf);
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    // protected function sendJobNotificationToDrivers($drivers, $job)
    // {
    //     $jobLocation = DB::table('job_location')->where('job_id', $job->id)->first();
    //     $service = DB::table('services')->find($job->service_id);
    //     $serviceName = $service->service_name ?? 'Unknown Service';

    //     $notificationData = [
    //         'job_id'           => (string) $job->id,
    //         'customer_lat'     => $job->customer_lat,
    //         'customer_lon'     => $job->customer_lon,
    //         'service_name'     => $serviceName,
    //         'status'           => $job->status,
    //         'price'            => (string) $job->price,
    //         'job_date'         => $job->job_date,
    //         'pickup_address'   => $jobLocation->pickup_address ?? 'N/A',
    //         'drop_address'     => $jobLocation->drop_address ?? 'N/A',
    //         'notification_type' => 'customer_job',
    //     ];

    //     // dd($notificationData);

    //     foreach ($drivers as $driver) {
    //         if ($driver->fcm_token) {
    //             $title = "New Job Available";
    //             $body  = "You have a new job request for $serviceName in your area.";

    //             Log::info("📤 Sending notification to driver ID: {$driver->id}");

    //             $response = $this->fcmService->sendNotification($driver->fcm_token, $title, $body, $notificationData);

    //             if ($response) {
    //                 Log::info("✅ Notification sent to driver ID: {$driver->id}, Response: " . json_encode($response));
    //             } else {
    //                 Log::error("❌ Failed to send notification to driver ID: {$driver->id}");
    //             }
    //         } else {
    //             Log::warning("⚠️ No FCM token found for driver ID: {$driver->id}");
    //         }
    //     }
    // }

    protected function notifyNearbyDrivers($job)
    {
        if (empty($job->customer_lat) || empty($job->customer_lon) || empty($job->service_id)) {
            \Log::error("🚫 Skipping driver notification — missing lat/lon/service_id for job ID: {$job->id}");
            return;
        }

        $radius = 50;

        Log::info("🔎 Searching for nearby drivers for customer-created job ID: {$job->id}");

        $drivers = DB::table('drivers')
            ->join('driver_location', 'drivers.id', '=', 'driver_location.driver_id')
            ->select('drivers.*')
            ->selectRaw('
            (6371 * acos(
                cos(radians(?)) * cos(radians(driver_location.current_latitude)) *
                cos(radians(driver_location.current_longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(driver_location.current_latitude))
            )) AS distance', [
                $job->customer_lat,
                $job->customer_lon,
                $job->customer_lat,
            ])
            ->whereRaw("FIND_IN_SET(?, drivers.service_ids)", [$job->service_id])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        if ($drivers->isEmpty()) {
            Log::warning("❌ No nearby drivers found (within 50km) for job ID: {$job->id}");
            return;
        }

        $this->sendJobNotificationToDrivers($drivers, $job);
    }

    protected function notifyDriversByCity($job)
    {
        if (empty($job->customer_lat) || empty($job->customer_lon) || empty($job->service_id)) {
            \Log::error("🚫 Cannot notify drivers — missing customer_lat, customer_lon, or service_id for job ID: {$job->id}");
            return;
        }

        $radius = 10; // 10 km

        Log::info("📍 Searching drivers within {$radius}km for job ID: {$job->id}");

        $drivers = DB::table('drivers')
            ->join('driver_location', 'drivers.id', '=', 'driver_location.driver_id')
            ->select('drivers.*')
            ->selectRaw('
            (6371 * acos(
                cos(radians(?)) * cos(radians(driver_location.current_latitude)) *
                cos(radians(driver_location.current_longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(driver_location.current_latitude))
            )) AS distance', [
                $job->customer_lat,
                $job->customer_lon,
                $job->customer_lat,
            ])
            ->whereRaw("FIND_IN_SET(?, drivers.service_ids)", [$job->service_id])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        if ($drivers->isEmpty()) {
            \Log::warning("❌ No drivers found within {$radius}km for job ID: {$job->id}");
            return;
        }

        $this->sendJobNotificationToDrivers($drivers, $job);
    }


    protected function sendJobNotificationToDrivers($drivers, $job)
    {
        // dd($job);
        $jobLocation = DB::table('job_location')->where('job_id', $job->id)->first();
        $time_zone = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
        // dd($time_zone);
        $service = DB::table('services')->find($job->service_id);
        $serviceName = $service->service_name ?? 'Unknown Service';

        $notificationData = [
            'job_id' => (string) $job->id,
            'customer_lat' => $job->customer_lat,
            'customer_lon' => $job->customer_lon,
            'service_name' => $serviceName,
            'status' => $job->status,
            'price' => (string) $job->price,
            'job_date' => $job->job_date,
            'pickup_address' => $jobLocation->pickup_address ?? 'N/A',
            'drop_address' => $jobLocation->drop_address ?? 'N/A',
            'notification_type' => 'customer_job',
        ];

        // dd($notificationData);

        foreach ($drivers as $driver) {
            if ($driver->fcm_token) {
                $title = "New Job Available";
                $body = "You have a new job request for $serviceName in your area.";

                Log::info("📤 Sending notification to driver ID: {$driver->id}");
                Log::info("📤 Body Data: {$body}");


                $response = $this->fcmService->sendNotification($driver->fcm_token, $title, $body, $notificationData);

                if ($response) {
                    Log::info("✅ Notification sent to driver ID: {$driver->id}, Response: " . json_encode($response));
                } else {
                    Log::error("❌ Failed to send notification to driver ID: {$driver->id}");
                }
            } else {
                Log::warning("⚠️ No FCM token found for driver ID: {$driver->id}");
            }
        }
    }
}
