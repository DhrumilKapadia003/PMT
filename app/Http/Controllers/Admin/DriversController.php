<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use OwenIt\Auditing\Models\Audit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Http\Requests\Admin\Driver\BulkDestroyDriver;
use App\Http\Requests\Admin\Driver\DestroyDriver;
use App\Http\Requests\Admin\Driver\IndexDriver;
use App\Http\Requests\Admin\Driver\StoreDriver;
use App\Http\Requests\Admin\Driver\UpdateDriver;
// use Laravel\Passport\HasApiTokens;
use App\Models\Driver;
use Carbon\Carbon;
use App\Models\DriverProof;
use App\Models\DriverAvailiblity;
use App\Models\GeoLocation;
use App\Models\Vendor;
use App\Models\Vehicle;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\SpecialAssistance;
use App\Models\Provider;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use App\Services\FCMService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
// use Request;

class DriversController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param IndexDriver $request
     * @return array|Factory|View
     */
    protected $fcmService;
    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }
    public function index(IndexDriver $request)
    {
        // dd($request->toArray());
        $status = $request->query('pending');

        $status1 = $request->query('active');
        $is_archive = $request->query('is_archive');
        $employee_type = $request->query('employee_type');
        $isVendor = auth()->guard('admin')->user()->hasRole('Vendor');
        $check_status = $request->query('status');
        $serviceCategoryIds = $request->query('service_category_ids');
        $serviceCategoryIdsArray = $serviceCategoryIds ? explode(',', $serviceCategoryIds) : [];
        $dateRange = $request->query('date_range');
        $birth_date = $request->query('birth_date');
        // dd($status);
        // dd($status);
        $adminid = auth()->guard('admin')->user()->id;
        // dd($adminid);

        // $provider=Provider::where('admin_id',$id)->first();
        // dd($id);
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Driver::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            [
                'id',
                'employee_type',
                'first_name',
                'middle_name',
                'last_name',
                'address',
                'business_name',
                'business_address',
                'main_line_phone',
                'business_tdlr',
                'business_ein',
                'agent_contact_info',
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
                'address',
                'city',
                'state_id',
                'country_id',
                'postal_code',
                'device_type',
                'login_token',
                'reset_pass_token',
                'language',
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
                'status',
                'bank_state_id',
                'referral_code',
                'invite_code',
                'salt',
                'otp',
                'ssn',
                'age',
                'salary_type',
                'driver_pin',
                'license_number',
                'expiry_date',
                'payroll_number',
                'contract_start_date',
                'contract_end_date',
                'working_hours',
                'salary',
                'ssn',
                'service_id',
                'is_service_kids',
                'special_assistant_id',
                'provider_id',
                'created_by',
                'role_id',
                'fcm_token',
                'is_on_special_assistance',
                'is_created_from',
                'special_assistant_ids',
                'expired_services',
                'is_job_applicant'
            ],

            // set columns to searchIn
            [
                'id',
                'employee_type',
                'first_name',
                'middle_name',
                'last_name',
                'address',
                'business_name',
                'business_address',
                'main_line_phone',
                'business_tdlr',
                'birth_date',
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
                'payment_email',
                'account_holder_name',
                'bank_name',
                'bank_location',
                'bank_code',
                'bank_account_number',
                'profile_description',
                'check_all',
                'referral_code',
                'invite_code',
                'salt',
                'otp',
                'age',
                'driver_pin',
                'salary_type',
                'license_number',
                'expiry_date',
                'payroll_number',
                'contract_start_date',
                'contract_end_date',
                'working_hours',
                'salary',
                'ssn',
                'service_id',
                'is_service_kids',
                'is_driver_online',
                'latitude',
                'longitude',
                'is_job_applicant'
            ],
            function ($query) use ($adminid, $status, $status1, $is_archive, $employee_type, $check_status, $serviceCategoryIdsArray, $dateRange, $birth_date) {
                if (!auth()->user()->hasRole('Administrator') && $adminid != 1) {
                    $provider = \App\Models\Provider::where('admin_id', $adminid)->first();
                    if ($provider) {
                        $query->where('provider_id', $provider->id);
                    } else {
                        $query->whereNull('provider_id');
                    }
                }

                if (!is_null($status)) {
                    $query->where('status', $status);
                }

                if (!is_null($status1)) {
                    $query->where('status', $status1);
                }

                if ($employee_type !== null && $employee_type !== '') {
                    $query->where('employee_type', $employee_type);
                }

                if ($is_archive) {
                    if ($is_archive == 'archive') {
                        $query->where('is_archive', 1);
                    } else {
                        $query->where('is_archive', 0);
                    }
                } else {
                    $query->where('is_archive', 0);
                }

                if ($check_status != '') {
                    $query->where('status', $check_status);
                }

                if (!empty($serviceCategoryIdsArray)) {
                    $serviceIds = Service::whereIn('category_id', $serviceCategoryIdsArray)->pluck('id')->toArray();
                    if (!empty($serviceIds)) {
                        $query->where(function ($q) use ($serviceIds) {
                            foreach ($serviceIds as $serviceId) {
                                $q->orWhereRaw("FIND_IN_SET(?, service_ids)", [$serviceId]);
                            }
                        });
                    }
                }

                if ($dateRange) {
                    [$startDate, $endDate] = explode(' to ', $dateRange);
                    $startDate = \Carbon\Carbon::parse($startDate)->startOfDay();
                    $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();
                    $query->where(function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('contract_start_date', [$startDate, $endDate])
                            ->orWhereBetween('contract_end_date', [$startDate, $endDate]);
                    });
                }

                if ($birth_date) {
                    $query->whereDate('birth_date', $birth_date);
                }
            }

        );

        foreach ($data as $driver) {

            $proofCount = DB::table('driver_proofs')
                ->where('driver_id', $driver->id)
                ->count();

            $pendingProofs = DB::table('driver_proofs')
                ->where('driver_id', $driver->id)
                ->where('status', '!=', 1)
                ->count();
            // if ($driver->is_job_applicant == 0) {
            if ($proofCount == 0) {
                $driver->proofCount = $driver->status;
                $driver->proof_status = $driver->status; // No proofs available
            } elseif ($pendingProofs == 0) {
                $driver->proof_status = 1; // All proofs approved
            } else {
                $driver->proof_status = 0; // Some proofs pending
            }
            // } else {
            //     if ($proofCount == 0) {
            //         $driver->proofCount = $proofCount;
            //         $driver->proof_status = 0; // No proofs available
            //     } elseif ($pendingProofs == 0) {
            //         $driver->proof_status = 1; // All proofs approved
            //     } else {
            //         $driver->proof_status = 0; // Some proofs pending
            //     }
            // }
        }
        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            // dd('2');
            return ['data' => $data];
        }

        $id = auth()->guard('admin')->user()->id;

        $providers = Provider::all();

        $provider = Provider::where('admin_id', $id)->first();

        // if ($id == 1) {
        $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }
        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }
        // if ($id == 1) {

        $servicecategories = ServiceCategory::where('status', 1)->get();
        $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        $this->authorize('admin.driver.create');

        $Vendors = DB::table('vendors')->where('status', 1)->get();
        // dd($data);
        return view('admin.driver.index', ['data' => $data, 'providers' => $providers, 'Vendor' => $Vendors, 'servicecategories' => $servicecategories, 'specialassistants' => $specialassistants, 'providerid' => $provider->id ?? '0', 'isVendor' => $isVendor, 'service' => $service, 'geo_locations' => $geo_locations, 'expired_services' => collect()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $id = auth()->guard('admin')->user()->id;

        $providers = Provider::all();

        $provider = Provider::where('admin_id', $id)->first();



        // if ($id == 1) {
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }

        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }

        // if ($id == 1) {

        // $servicecategories = ServiceCategory::where('status', 1)->get();
        // $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->get();
        //     $service = service::where('created_by', $id)->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
            $service = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $servicecategories = ServiceCategory::where('status', 1)->get();
            $service = Service::where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        }

        $this->authorize('admin.driver.create');

        $Vendors = DB::table('vendors')->where('status', 1)->get();

        return view('admin.driver.create', ['providers' => $providers, 'Vendor' => $Vendors, 'servicecategories' => $servicecategories, 'service' => $service, 'specialassistants' => $specialassistants, 'providerid' => $provider->id ?? '0', 'geo_locations' => $geo_locations]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDriver $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDriver $request)
    {
        $provider = auth()->user()->hasRole('Provider');

        $adminid = auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();
        if ((int) $sanitized['employee_type'] === 2) {
            $sanitized['is_job_applicant'] = 1;
            $sanitized['status'] = false;
        } else {
            $sanitized['is_job_applicant'] = 0;
            $sanitized['status'] = true;
        }
        $sanitized['created_by'] = $adminid;

        // Check if service_ids is null and handle accordingly
        if ($request->service_ids !== null) {
            $servicesIds = array_map(function ($service) {
                return $service['id'];
            }, $request->service_ids);
            $servicesIdsString = implode(',', $servicesIds);
        } else {
            $servicesIdsString = null; // or set to an empty string if needed
        }

        $specialassistant = [];

        $specialAssistantInput = $request->input('special_assistant_ids', []);
        if (is_array($specialAssistantInput)) {
            foreach ($specialAssistantInput as $specialAssistantItem) {
                if (is_array($specialAssistantItem) && isset($specialAssistantItem['id'])) {
                    $specialassistant[] = $specialAssistantItem['id'];
                }
            }
        } else {
            $specialassistant = null;
        }


        if (empty($specialassistant)) {
            $sanitized['special_assistant_ids'] = null;
        } else {
            $specialassistantids = implode(',', $specialassistant);
            $sanitized['special_assistant_ids'] = $specialassistantids;
        }
        $sanitized['services_provided'] = $servicesIdsString;
        $sanitized['service_ids'] = $servicesIdsString;
        $sanitized['is_created_from'] = $provider ? 'provider' : 'admin';
        // Fetch role_id from the roles table
        $role = DB::table('roles')->where('name', 'Driver')->first();
        $sanitized['role_id'] = $role ? $role->id : null;

        // Store the Driver
        if (auth()->user()->hasRole('Provider')) {
            $sanitized['password'] = bcrypt($request->password); // Using bcrypt for hashing
        }


        // $dob = $sanitized['birth_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['birth_date'])->format('Y-m-d');
        // $contract_start_date_format = $sanitized['contract_start_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['contract_start_date'])->format('Y-m-d');
        // $contract_end_date_format = $sanitized['contract_end_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['contract_end_date'])->format('Y-m-d');


        $birth_date = $sanitized['birth_date'] ?? null;

        if ($birth_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $birth_date)) {
                    $parts = explode('/', $birth_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['birth_date'] = Carbon::createFromFormat('d/m/Y', $birth_date)->format('Y-m-d');
                    } else {
                        $sanitized['birth_date'] = Carbon::createFromFormat('m/d/Y', $birth_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['birth_date'] = Carbon::parse($birth_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid birth_date: " . $birth_date . " - " . $e->getMessage());
                $sanitized['birth_date'] = null;
            }
        }


        $contract_start_date = $sanitized['contract_start_date'] ?? null;

        if ($contract_start_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_start_date)) {
                    $parts = explode('/', $contract_start_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['contract_start_date'] = Carbon::createFromFormat('d/m/Y', $contract_start_date)->format('Y-m-d');
                    } else {
                        $sanitized['contract_start_date'] = Carbon::createFromFormat('m/d/Y', $contract_start_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['contract_start_date'] = Carbon::parse($contract_start_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid contract_start_date: " . $contract_start_date . " - " . $e->getMessage());
                $sanitized['contract_start_date'] = null;
            }
        }


        $contract_end_date = $sanitized['contract_end_date'] ?? null;

        if ($contract_end_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_end_date)) {
                    $parts = explode('/', $contract_end_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['contract_end_date'] = Carbon::createFromFormat('d/m/Y', $contract_end_date)->format('Y-m-d');
                    } else {
                        $sanitized['contract_end_date'] = Carbon::createFromFormat('m/d/Y', $contract_end_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['contract_end_date'] = Carbon::parse($contract_end_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid contract_end_date: " . $contract_end_date . " - " . $e->getMessage());
                $sanitized['contract_end_date'] = null;
            }
        }

        // $sanitized['birth_date'] = $dob;
        // $sanitized['contract_start_date'] = $contract_start_date_format;
        $sanitized['gender'] = $request->gender;

        // dd( $birth_date , $sanitized['birth_date'], $contract_start_date , $sanitized['contract_start_date'], $contract_end_date , $sanitized['contract_end_date']);
        $driver = Driver::create($sanitized);
        // dd($driver);

        // $tokenResult = $driver->createToken('Driver Access');
        // $token = $tokenResult->accessToken;
        // $driver->token = $token;
        // $driver->save();
        // dd("success");


        if ($request->ajax()) {
            return ['redirect' => url('admin/drivers'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/drivers');
    }



    /**
     * Display the specified resource.
     *
     * @param Driver $driver
     * @throws AuthorizationException
     * @return void
     */
    public function show(Driver $driver)
    {
        $this->authorize('admin.driver.show', $driver);

        $id = $driver->id;
        $data = $driver;

        // Fetch media from all related driverProofs
        $mediaFiles = $driver->driverProofs->flatMap(function ($proof) {
            return $proof->getMedia('image')->map(function ($media) use ($proof) {
                return [
                    'url' => $media->getFullUrl(),
                    'mime_type' => $media->mime_type,
                    'name' => $media->file_name,
                    'document_name' => $proof->document->document_name ?? 'N/A',
                    'issue_date' => $proof->issue_date,
                    'expiry_date' => $proof->expiry_date,
                ];
            });
        });


        // Pass driverProofs to the view
        $driverProofs = $driver->driverProofs()->with('document')->get();
        // dd($driverProofs);

        return view('admin.driver.show', compact('driver', 'id', 'data', 'mediaFiles', 'driverProofs'));
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param Driver $driver
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Driver $driver, IndexDriver $request)
    {
        $id = auth()->guard('admin')->user()->id;
        // if($id==1){
        $providers = Provider::all();
        // }
        // else{
        // $providers=Provider::where('admin_id',$id)->first();
        // }

        // if ($id == 1) {
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }
        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }
        $driver->load(['service_ids', 'special_assistant_id']);
        if ($driver && !empty($driver->expired_services)) {
            $expiredServiceIdsArray = explode(',', $driver->expired_services); // Convert string to array

            // Fetch service names from the `services` table
            $expiredServices = Service::whereIn('id', $expiredServiceIdsArray)->get(['id', 'service_name']);
        } else {
            $expiredServices = collect(); // Empty collection if no expired services found
        }
        // if ($id == 1) {

        // $servicecategories = ServiceCategory::where('status', 1)->get();
        // $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
            $service = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $servicecategories = ServiceCategory::where('status', 1)->get();
            $service = Service::where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        }
        $this->authorize('admin.driver.edit', $driver);

        $status = $request->query('pending');

        $status1 = $request->query('active');

        // dd($status);
        // dd($status);
        $adminid = auth()->guard('admin')->user()->id;

        // $provider=Provider::where('admin_id',$id)->first();
        // dd($id);
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Driver::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            [
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'address',
                'business_name',
                'business_address',
                'main_line_phone',
                'business_tdlr',
                'business_ein',
                'agent_contact_info',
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
                'address',
                'city',
                'state_id',
                'country_id',
                'postal_code',
                'device_type',
                'login_token',
                'reset_pass_token',
                'language',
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
                'status',
                'bank_state_id',
                'referral_code',
                'invite_code',
                'salt',
                'otp',
                'ssn',
                'age',
                'employee_type',
                'salary_type',
                'driver_pin',
                'license_number',
                'expiry_date',
                'payroll_number',
                'contract_start_date',
                'contract_end_date',
                'working_hours',
                'salary',
                'ssn',
                'service_id',
                'is_service_kids',
                'special_assistant_id',
                'provider_id',
                'created_by',
                'role_id',
                'fcm_token',
                'is_on_special_assistance',
                'is_created_from',
                'special_assistant_ids'
            ],

            // set columns to searchIn
            [
                'id',
                'first_name',
                'middle_name',
                'last_name',
                'address',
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
                'payment_email',
                'account_holder_name',
                'bank_name',
                'bank_location',
                'bank_code',
                'bank_account_number',
                'profile_description',
                'check_all',
                'referral_code',
                'invite_code',
                'salt',
                'otp',
                'age',
                'driver_pin',
                'salary_type',
                'license_number',
                'expiry_date',
                'payroll_number',
                'contract_start_date',
                'contract_end_date',
                'working_hours',
                'salary',
                'ssn',
                'service_id',
                'is_service_kids',
                'is_driver_online',
                'latitude',
                'longitude'
            ],
            function ($query) use ($adminid, $status, $status1) {
                if ($adminid == 1 || $status) {
                    $query->get();
                } else {
                    $query->where('created_by', $adminid);
                }

                if (!is_null($status)) {
                    $query->where('status', $status);
                }

                if (!is_null($status1)) {
                    $query->where('status', $status1);
                }
            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        $id = auth()->guard('admin')->user()->id;

        $providers = Provider::all();

        $provider = Provider::where('admin_id', $id)->first();

        // if ($id == 1) {
        // $specialassistants = SpecialAssistance::where('status', 1)->get();;
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }
        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }
        // if ($id == 1) {

        // $servicecategories = ServiceCategory::where('status', 1)->get();
        // $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }
        if ($driver && !empty($driver->expired_services)) {
            $expiredServiceIdsArray = explode(',', $driver->expired_services); // Convert string to array

            // Fetch service names from the `services` table
            $expiredServices = Service::whereIn('id', $expiredServiceIdsArray)->get(['id', 'service_name']);
        } else {
            $expiredServices = collect(); // Empty collection if no expired services found
        }
        // echo "<PRE>";print_r($expiredServices);exit;
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_cat_ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $servicecategories = ServiceCategory::whereIn('id', $service_cat_ids)->where('status', 1)->get();
            $service = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        } else {
            $servicecategories = ServiceCategory::where('status', 1)->get();
            $service = Service::where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        }
        // $this->authorize('admin.driver.create');

        $Vendors = DB::table('vendors')->where('status', 1)->get();
        // echo "<PRE>";print_r($driver);exit;
        return view('admin.driver.edit', [
            'driver' => $driver,
            'servicecategories' => $servicecategories,
            'specialassistants' => $specialassistants,
            'service' => $service,
            'providers' => $providers,
            'data' => $data,
            '
            roviders' => $providers,
            'Vendor' => $Vendors,
            // 'servicecategories'=>$servicecategories,
            // 'specialassistants'=>$specialassistants,
            'providerid' => $provider->id ?? '0',
            'geo_locations' => $geo_locations,
            'geo_location_id' => $driver->geo_location_id ?? null,
            'expired_services' => $expiredServices
        ]);
    }

    /**
     * Update the specified resource in storage.a
     *
     * @param UpdateDriver $request
     * @param Driver $drivers
     * @return array|RedirectResponse|Redirector
     */

    public function update(UpdateDriver $request, Driver $driver)
    {
        $sanitized = $request->getSanitized();
        $hasPreferType = isset($sanitized['prefer_type']) && $sanitized['prefer_type'] !== null && $sanitized['prefer_type'] !== '';

        // If status is true (1)
        if ($sanitized['status']) {
            if ($hasPreferType) {
                if ((int)$sanitized['employee_type'] === 2) {
                    $sanitized['employee_type'] = $sanitized['prefer_type']; // override with prefer_type
                }
                $sanitized['is_job_applicant'] = 1;
                if (!empty($driver->id)) {
                    $fcmToken = $driver->fcm_token;
                    $title = "Employee Role Request Accepted";
                    $employee_name = '';
                    if ($sanitized['employee_type'] == 0) {
                        $employee_name = 'Driver';
                    } else if ($sanitized['employee_type'] == 1) {
                        $employee_name = 'Assistant';
                    } else {
                        $employee_name = 'Job Applicant';
                    }
                    $body = "Your request for the role of " . $employee_name . " has been accepted.";
                    try {
                        $result = $this->fcmService->sendNotification($fcmToken, $title, $body, []);
                        \Log::info("FCM notification sent successfully to driver ID: {$driver->id}", [
                            'fcm_token' => $fcmToken,
                            'title' => $title,
                            'body' => $body,
                            'result' => $result
                        ]);
                    } catch (\Exception $e) {
                        \Log::error("Failed to send FCM notification to driver ID: {$driver->id}", [
                            'fcm_token' => $fcmToken,
                            'title' => $title,
                            'body' => $body,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
        }
        if (!$sanitized['employee_type'] !== 2) {
            $sanitized['is_job_applicant'] = 0;
            $sanitized['status'] = true;
        } else {
            $sanitized['is_job_applicant'] = 1;
            $sanitized['status'] = false;
        }

        // dd($sanitized);
        $serviceIdsString = null;
        // Initialize special assistant array
        $specialassistant = [];

        $specialAssistantInput = $request->input('special_assistant_ids', []);
        if (is_array($specialAssistantInput)) {
            foreach ($specialAssistantInput as $specialAssistantItem) {
                if (is_array($specialAssistantItem) && isset($specialAssistantItem['id'])) {
                    $specialassistant[] = $specialAssistantItem['id'];
                }
            }
        } else {
            $specialassistant = null;
        }

        // Extracting service_provided ids
        $serviceProvidedIds = [];
        $servicesProvidedInput = $request->input('service_ids', []);
        if (is_array($servicesProvidedInput)) {
            foreach ($servicesProvidedInput as $service) {
                if (is_array($service) && isset($service['id'])) {
                    $serviceProvidedIds[] = $service['id'];
                }
            }
        }



        // If you want to store them as a comma-separated string
        $serviceIdsString = implode(',', $serviceProvidedIds);

        $sanitized['service_ids'] = $serviceIdsString ?? '';

        // dd($sanitized['service_ids'],$serviceIdsString);
        // $sanitized['service_ids'] = $servicesIdsString ?? '';

        if (empty($specialassistant)) {
            $sanitized['special_assistant_ids'] = null;
        } else {
            $specialassistantids = implode(',', $specialassistant);
            $sanitized['special_assistant_ids'] = $specialassistantids;
        }

        if (auth()->user()->hasRole('Provider')) {
            $sanitized['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        }

        $birth_date = $sanitized['birth_date'] ?? null;

        if ($birth_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $birth_date)) {
                    $parts = explode('/', $birth_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['birth_date'] = Carbon::createFromFormat('d/m/Y', $birth_date)->format('Y-m-d');
                    } else {
                        $sanitized['birth_date'] = Carbon::createFromFormat('m/d/Y', $birth_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['birth_date'] = Carbon::parse($birth_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid birth_date: " . $birth_date . " - " . $e->getMessage());
                $sanitized['birth_date'] = null;
            }
        }


        $contract_start_date = $sanitized['contract_start_date'] ?? null;

        if ($contract_start_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_start_date)) {
                    $parts = explode('/', $contract_start_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['contract_start_date'] = Carbon::createFromFormat('d/m/Y', $contract_start_date)->format('Y-m-d');
                    } else {
                        $sanitized['contract_start_date'] = Carbon::createFromFormat('m/d/Y', $contract_start_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['contract_start_date'] = Carbon::parse($contract_start_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid contract_start_date: " . $contract_start_date . " - " . $e->getMessage());
                $sanitized['contract_start_date'] = null;
            }
        }


        $contract_end_date = $sanitized['contract_end_date'] ?? null;

        if ($contract_end_date) {
            try {
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $contract_end_date)) {
                    $parts = explode('/', $contract_end_date);

                    // Check if it's likely DD/MM/YYYY (i.e., day > 12)
                    if ((int)$parts[0] > 12) {
                        $sanitized['contract_end_date'] = Carbon::createFromFormat('d/m/Y', $contract_end_date)->format('Y-m-d');
                    } else {
                        $sanitized['contract_end_date'] = Carbon::createFromFormat('m/d/Y', $contract_end_date)->format('Y-m-d');
                    }
                } else {
                    // Assume it's already in ISO or another Carbon-compatible format
                    $sanitized['contract_end_date'] = Carbon::parse($contract_end_date)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error("Invalid contract_end_date: " . $contract_end_date . " - " . $e->getMessage());
                $sanitized['contract_end_date'] = null;
            }
        }
        // dd($sanitized);
        unset($sanitized['special_assistant_id']);
        // dd($sanitized);
        $sanitized['status'] = $request->status;
        $sanitized['gender'] = $request->gender;

        $driver->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/drivers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/drivers');
    }

    public function editLink($jobappliant)
    {
        $jobappliant = Driver::where('id', $jobappliant)->first();
        if (!$jobappliant || $jobappliant->employee_type != 2) {
            return response()->json(['message' => 'Job appication not found'], 404);
        }
        $jobappliant->updatelink_url = route('updatelink', ['jobapplicant' => $jobappliant->id]);

        // $id = auth()->guard('admin')->user()->id;
        // if($id==1){
        $providers = Provider::all();
        // }
        // else{
        // $providers=Provider::where('admin_id',$id)->first();
        // }

        // if ($id == 1) {
        $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }

        // $jobappliant->load(['service_ids', 'special_assistant_id']);

        // if ($id == 1) {

        $servicecategories = ServiceCategory::where('status', 1)->get();
        $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        // $this->authorize('admin.driver.edit', $driver);

        // $status = $request->query('pending');

        // $status1 = $request->query('active');

        // dd($status);
        // dd($status);
        // $adminid = auth()->guard('admin')->user()->id;

        // $provider=Provider::where('admin_id',$id)->first();
        // dd($id);
        // create and AdminListing instance for a specific model and
        // $data = AdminListing::create(Driver::class)->processRequestAndGet(
        //     // pass the request with params
        //     $request,

        //     // set columns to query
        //     [
        //         'id',
        //         'first_name',
        //         'middle_name',
        //         'last_name',
        //         'address',
        //         'business_name',
        //         'business_address',
        //         'main_line_phone',
        //         'business_tdlr',
        //         'business_ein',
        //         'agent_contact_info',
        //         'year_business',
        //         'electronic_signature
        //         'social_id',
        //         'social_type',
        //         'email',
        //         'country_code',
        //         'phone_number',
        //         'birth_date',
        //         'gender',
        //         'driver_certificate',
        //         'phone_verified',
        //         'email_verified',
        //         'address',
        //         'city',
        //         'state_id',
        //         'country_id',
        //         'postal_code',
        //         'device_type',
        //         'login_token',
        //         'reset_pass_token',
        //         'language',
        //         'currency',
        //         'wallet_balance',
        //         'last_seen',
        //         'login_status',
        //         'payment_email',
        //         'account_holder_name',
        //         'bank_name',
        //         'bank_location',
        //         'bank_code',
        //         'bank_account_number',
        //         'status',
        //         'bank_state_id',
        //         'referral_code',
        //         'invite_code',
        //         'salt',
        //         'otp',
        //         'ssn',
        //         'age',
        //         'employee_type',
        //         'salary_type',
        //         'driver_pin',
        //         'license_number',
        //         'expiry_date',
        //         'payroll_number',
        //         'contract_start_date',
        //         'contract_end_date',
        //         'working_hours',
        //         'salary',
        //         'ssn',
        //         'service_id',
        //         'is_service_kids',
        //         'special_assistant_id',
        //         'provider_id',
        //         'created_by',
        //         'role_id',
        //         'fcm_token',
        //         'is_on_special_assistance',
        //         'is_created_from',
        //         'special_assistant_ids'
        //     ],

        //     // set columns to searchIn
        //     [
        //         'id',
        //         'first_name',
        //         'middle_name',
        //         'last_name',
        //         'address',
        //         'business_name',
        //         'business_address',
        //         'main_line_phone',
        //         'business_tdlr',
        //         'business_ein',
        //         'agent_contact_info',
        //         'hear_about_tug',
        //         'request_territory',
        //         'dispatch_system',
        //         'year_business',
        //         'electronic_signature',
        //         'social_id',
        //         'social_type',
        //         'email',
        //         'country_code',
        //         'phone_number',
        //         'gender',
        //         'driver_certificate',
        //         'service_ids',
        //         'availble_slots',
        //         'address',
        //         'city',
        //         'postal_code',
        //         'device_type',
        //         'device_token',
        //         'login_token',
        //         'reset_pass_token',
        //         'service_description',
        //         'payment_email',
        //         'account_holder_name',
        //         'bank_name',
        //         'bank_location',
        //         'bank_code',
        //         'bank_account_number',
        //         'profile_description',
        //         'check_all',
        //         'referral_code',
        //         'invite_code',
        //         'salt',
        //         'otp',
        //         'age',
        //         'driver_pin',
        //         'salary_type',
        //         'license_number',
        //         'expiry_date',
        //         'payroll_number',
        //         'contract_start_date',
        //         'contract_end_date',
        //         'working_hours',
        //         'salary',
        //         'ssn',
        //         'service_id',
        //         'is_service_kids',
        //         'is_driver_online',
        //         'latitude',
        //         'longitude'
        //     ],
        //     function ($query) use ($adminid, $status, $status1) {
        //         if ($adminid == 1 || $status) {
        //             $query->get();
        //         } else {
        //             $query->where('created_by', $adminid);
        //         }

        //         if (!is_null($status)) {
        //             $query->where('status', $status);
        //         }

        //         if (!is_null($status1)) {
        //             $query->where('status', $status1);
        //         }
        //     }
        // );

        // if ($request->ajax()) {
        //     if ($request->has('bulk')) {
        //         return [
        //             'bulkItems' => $data->pluck('id')
        //         ];
        //     }
        //     return ['data' => $data];
        // }

        // $id = auth()->guard('admin')->user()->id;

        $providers = Provider::all();

        // $provider = Provider::where('admin_id', $id)->first();

        // if ($id == 1) {
        $specialassistants = SpecialAssistance::where('status', 1)->get();;
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)->where('status', 1)->get();
        // }

        // if ($id == 1) {

        $servicecategories = ServiceCategory::where('status', 1)->get();
        $service = Service::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        // $this->authorize('admin.driver.create');

        $Vendors = DB::table('vendors')->where('status', 1)->get();

        return view('admin.driver.edit_link', [
            'driver' => $jobappliant,
            'servicecategories' => $servicecategories,
            'specialassistants' => $specialassistants,
            'service' => $service,
            'providers' => $providers,
            'data' => $jobappliant,
            'roviders' => $providers,
            'Vendor' => $Vendors,
            // 'servicecategories'=>$servicecategories,
            // 'specialassistants'=>$specialassistants,
            'providerid' => $provider->id ?? '0'
        ]);
    }

    /**
     * Update the specified resource in storage.a
     *
     * @param UpdateDriver $request
     * @param Driver $drivers
     * @return array|RedirectResponse|Redirector
     */

    public function updateLink($driver, \Illuminate\Http\Request $request)
    {
        $driver = Driver::where('id', $driver)->first();
        // Only allow specific fields to prevent mass assignment vulnerabilities
        $sanitized = $request->only([
            'employee_type',
            'first_name',
            'last_name',
            'middle_name',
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
            'language',
            'currency',
            'last_seen',
            'payment_email',
            'account_holder_name',
            'bank_name',
            'bank_location',
            'bank_code',
            'bank_account_number',
            'status',
            'salary',
            'contract_start_date',
            'contract_end_date',
            'is_service_kids'
        ]);
        // if (isset($sanitized['employee_type_link'])) {
        //     $sanitized['employee_type'] = $sanitized['employee_type_link'];
        // }

        $validator = Validator::make($request->all(), [
            'employee_type' => ['required', 'string'],
            'first_name' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'last_name' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'middle_name' => ['nullable', 'regex:/^[a-zA-Z\s]+$/'],
            'business_name' => ['nullable', 'string'],
            'business_address' => ['nullable', 'string'],
            'main_line_phone' => ['nullable', 'string'],
            'business_tdlr' => ['nullable', 'string'],
            'business_ein' => ['nullable', 'string'],
            'agent_contact_info' => ['nullable', 'string'],
            'hear_about_tug' => ['nullable', 'string'],
            'request_territory' => ['nullable', 'string'],
            'dispatch_system' => ['nullable', 'string'],
            'year_business' => ['nullable', 'string'],
            'electronic_signature' => ['nullable', 'string'],
            'social_id' => ['nullable', 'string'],
            'social_type' => ['nullable', 'string'],
            'email' => ['nullable', 'string', 'unique:drivers,email,' . $driver->id],
            'country_code' => ['required', 'string'],
            'phone_number' => ['required', 'numeric', 'unique:drivers,phone_number,' . $driver->id],
            'birth_date' => [
                'nullable',
                'date',
                'before:today',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $birthDate = new \DateTime($value);
                        $today = new \DateTime();
                        $age = $today->diff($birthDate)->y;

                        if ($age < 18) {
                            $fail('The driver must be at least 18 years old.');
                        }
                    }
                }
            ],
            'gender' => ['nullable', 'string'],
            'driver_certificate' => ['nullable', 'string'],
            'phone_verified' => ['nullable', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
            'service_ids' => ['nullable', 'array'],
            'availble_slots' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state_id' => ['nullable', 'integer'],
            'country_id' => ['nullable', 'integer'],
            'postal_code' => ['nullable', 'string'],
            'device_type' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
            'login_token' => ['nullable', 'string'],
            'reset_pass_token' => ['nullable', 'string'],
            'language' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'integer'],
            'wallet_balance' => ['nullable', 'numeric'],
            'last_seen' => ['nullable', 'date'],
            'payment_email' => ['nullable', 'string'],
            'account_holder_name' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'bank_location' => ['nullable', 'string'],
            'bank_code' => ['nullable', 'string'],
            'bank_account_number' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
            'salary' => ['required', 'numeric', 'gt:0'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date', 'after:contract_start_date'],
            'is_service_kids' => ['nullable', 'boolean'],
        ], [
            'email.unique' => 'The email has already been taken.',
            'phone_number.unique' => 'The phone number has already been taken.',
            'contract_end_date.after' => 'The contract end date must be after the contract start date.',
            'salary.gt' => 'Salary must be greater than 0.',
            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a valid number.',
            'first_name.regex' => 'The first name may only contain letters and spaces.',
            'last_name.regex' => 'The last name may only contain letters and spaces.',
            'country_code.required' => 'The country code field is required.',
            'phone_number.numeric' => 'The phone number must be a valid numeric value.',
            'birth_date.before' => 'The birth date must be a valid date before today.',
            'birth_date.custom' => 'The driver must be at least 18 years old.',
            'middle_name.regex' => 'The middle name may only contain letters and spaces.',
            'employee_type.required' => 'The employee type required'
        ]);

        // If validation fails, redirect back with error messages
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }


        $serviceIdsString = null;
        // Initialize special assistant array
        $specialassistant = [];

        $specialAssistantInput = $request->input('special_assistant_ids', []);
        if (is_array($specialAssistantInput)) {
            foreach ($specialAssistantInput as $specialAssistantItem) {
                if (is_array($specialAssistantItem) && isset($specialAssistantItem['id'])) {
                    $specialassistant[] = $specialAssistantItem['id'];
                }
            }
        } else {
            $specialassistant = null;
        }

        // Extracting service_provided ids
        $serviceProvidedIds = [];
        $servicesProvidedInput = $request->input('service_ids', []);
        if (is_array($servicesProvidedInput)) {
            foreach ($servicesProvidedInput as $service) {
                if (is_array($service) && isset($service['id'])) {
                    $serviceProvidedIds[] = $service['id'];
                }
            }
        }



        // If you want to store them as a comma-separated string
        $serviceIdsString = implode(',', $serviceProvidedIds);

        $sanitized['service_ids'] = $serviceIdsString ?? '';

        // dd($sanitized['service_ids'],$serviceIdsString);
        // $sanitized['service_ids'] = $servicesIdsString ?? '';

        if (empty($specialassistant)) {
            $sanitized['special_assistant_ids'] = null;
        } else {
            $specialassistantids = implode(',', $specialassistant);
            $sanitized['special_assistant_ids'] = $specialassistantids;
        }

        // if (auth()->user()->hasRole('Provider')) {
        $sanitized['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        // }
        // dd($sanitized);
        // Update changed values Driver
        $driver->update($sanitized);

        // if ($request->ajax()) {
        //     return [
        //         'redirect' => url('admin/drivers'),
        //         'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
        //     ];
        // }

        // return redirect('admin/drivers');
        return redirect()->back()->with('success', 'Job applicant data saved successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDriver $request
     * @param Driver $driver
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    // public function destroy(DestroyDriver $request, Driver $driver)
    // {
    //     DriverProof::where('driver_id', $driver->id)->get();

    //     DriverAvailiblity::where('driver_id',  $driver->id)->get();

    //     Vehicle::where('driver_id', $driver->id)->get();

    //     $driver->delete();

    //     if ($request->ajax()) {
    //         return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    //     }

    //     return redirect()->back();
    // }
    public function destroy(DestroyDriver $request, Driver $driver)
    {
        // Check if driver has associated data in DriverProof
        $driverProof = DriverProof::where('driver_id', $driver->id)->exists();

        // Check if driver has associated data in DriverAvailability
        $driverAvailability = DriverAvailiblity::where('driver_id', $driver->id)->exists();

        // Check if driver has associated data in Vehicle
        $vehicle = Vehicle::where('driver_id', $driver->id)->exists();

        // If any of the associations exist, return a message and do not delete
        // if ($driverProof || $driverAvailability || $vehicle) {
        //     if ($request->ajax()) {
        //         return response(['message' => trans('Driver has Already Associcated Data!')], 422);
        //     }

        //     return redirect()->back()->with('error', trans('messages.driver_has_associated_data'));
        // }

        // If no associated data found, proceed with deletion
        // $driver->delete();
        //instead of delete setting is_archive = 1 for deleted record
        $original = $driver->getOriginal();

        DB::table('drivers')
            ->where('id', $driver->id)
            ->update(['is_archive' => 1, 'status' => 0]);
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'deleted',
            'auditable_type' => Driver::class,
            'auditable_id'   => $driver->id,
            'old_values'     => ['is_archive' => $original['is_archive'], 'status' => $original['status']],
            'new_values'     => ['is_archive' => 1, 'status' => 0],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-hard-delete',
        ]);
        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    public function EmployeeApprove()
    {
        $drivers = Driver::where('employee_type', 0)->where('provider_id',)->get();
        $assistances = Driver::where('employee_type', 1)->get();
        return view('admin.driver.driver_vendor_index', compact('drivers', 'assistances'));
    }

    public function approve(Driver $driver)
    {
        // dd($driver);
        $userId = auth()->user()->id;


        // Remove user ID from reject_vendor_id if it exists
        $rejects = array_filter(explode(',', $driver->vendor_reject_id));
        $rejects = array_diff($rejects, [$userId]);
        $driver->vendor_reject_id = implode(',', $rejects);

        // Update the approve_vendor_id column
        $approvals = array_filter(explode(',', $driver->vendor_approve_id));
        if (!in_array($userId, $approvals)) {
            $approvals[] = $userId;
        }
        $driver->vendor_approve_id = implode(',', $approvals);

        $driver->save();

        return redirect()->back()->with('success', 'Driver approved successfully.');
    }


    public function reject(Driver $driver)
    {
        $userId = auth()->user()->id;

        // Remove user ID from approve_vendor_id if it exists
        $approvals = array_filter(explode(',', $driver->vendor_approve_id));
        $approvals = array_diff($approvals, [$userId]);
        $driver->vendor_approve_id = implode(',', $approvals);

        // Update the reject_vendor_id column
        $rejections = array_filter(explode(',', $driver->vendor_reject_id));
        if (!in_array($userId, $rejections)) {
            $rejections[] = $userId;
        }
        $driver->vendor_reject_id = implode(',', $rejections);

        $driver->save();

        return redirect()->back()->with('success', 'Driver rejected successfully.');
    }




    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDriver $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDriver $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // Driver::whereIn('id', $bulkChunk)->delete();
                    //instead of delete update is_archive = 1 maintain record in database.
                    $drivers = Driver::whereIn('id', $bulkChunk)->get();

                    $ids = $bulkChunk->toArray();
                    foreach ($drivers as $driver) {
                        Audit::create([
                            'user_id'        => auth()->id(),
                            'event'          => 'deleted',
                            'auditable_type' => Driver::class,
                            'auditable_id'   => $driver->id,
                            'old_values'     => ['is_archive' => $driver->is_archive, 'status' => $driver->status],
                            'new_values'     => ['is_archive' => 1, 'status' => 0],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-bulk-delete',
                        ]);
                    }
                    DB::table('drivers')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function Vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
    public function unarchive(Driver $driver)
    {
        $original = $driver->getOriginal();
        DB::table('drivers')
            ->where('id', $driver->id)
            ->update(['is_archive' => 0]);

        $totalProofs = DB::table('driver_proofs')->where('driver_id', $driver->id)->count();
        $approvedProofs = DB::table('driver_proofs')->where('driver_id', $driver->id)->where('status', 1)->count();
        $newStatus = 0;
        // If all proofs are approved, update the driver status
        if ($totalProofs > 0 && $totalProofs == $approvedProofs) {
            $newStatus = 1;
            DB::table('drivers')->where('id', $driver->id)->update(['status' => 1]);
        } else {
            DB::table('drivers')->where('id', $driver->id)->update(['status' => 0]);
        }
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'restored',
            'auditable_type' => Driver::class,
            'auditable_id'   => $driver->id,
            'old_values'     => ['is_archive' => $original['is_archive'], 'status' => $original['status']],
            'new_values'     => ['is_archive' => 0, 'status' => $newStatus],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-unarchive',
        ]);
        return redirect()->back();
    }

    public function viewDetails(Driver $driver)
    {
        $geolocation = DB::table('geo_locations')
            ->where('id', $driver->geo_location_id)
            ->value('location_name') ?? 'N/A';

        $serviceIds = explode(',', $driver->service_ids);
        $services = DB::table('services')
            ->whereIn('id', $serviceIds)
            ->pluck('service_name')
            ->toArray();

        $assistantIds = explode(',', $driver->special_assistant_ids);
        $specialAssistants = DB::table('special_assistance')
            ->whereIn('id', $assistantIds)
            ->pluck('name')
            ->toArray();

        $providers = DB::table('provider')
            ->where('id', $driver->provider_id)
            ->value('name') ?? 'N/A';

        return view('admin.driver.view_details', compact('driver', 'geolocation', 'services', 'specialAssistants', 'providers'));
    }
    public function InActiveService()
    {
        $logFile = storage_path('logs/cron_job.log');

        // Clear old log data (overwrite file)
        file_put_contents($logFile, "==== Cron Job Running at " . now() . " ====\n");

        $expiredProofs = DriverProof::where('expiry_date', '<', now())->get();
        $driverNotifications = []; // Store notifications per driver

        foreach ($expiredProofs as $proof) {
            $driver = Driver::find($proof->driver_id);
            if (!$driver) continue;

            $services = array_filter(explode(',', $driver->service_ids));
            $expiredServices = array_filter(explode(',', $driver->expired_services));

            // Fetch document name
            $documentName = \DB::table('driver_documents')->where('id', $proof->document_id)->value('document_name');

            // Check for expired general documents
            $expiredGeneralDocs = DriverProof::where('driver_id', $driver->id)
                ->where('expiry_date', '<', now())
                ->join('driver_documents', 'driver_proofs.document_id', '=', 'driver_documents.id')
                ->where('driver_documents.is_general', 1)
                ->pluck('driver_documents.document_name')
                ->toArray();

            // If general documents expired, mark driver inactive
            if (!empty($expiredGeneralDocs)) {
                $driver->general_status = 1;
                $driver->save();
            }

            // Find services linked to the expired document
            $linkedServices = \DB::table('service_documents')
                ->where('document_id', $proof->document_id)
                ->pluck('service_id')
                ->toArray();

            // **Filter only services actually used by the driver**
            $servicesToExpire = array_intersect($linkedServices, $services);

            // Get service names
            $serviceNames = \DB::table('services')
                ->whereIn('id', $servicesToExpire)
                ->pluck('service_name')
                ->toArray();

            // Remove expired services from active service_ids
            $updatedServices = array_diff($services, $servicesToExpire);
            $newExpiredServices = array_unique(array_merge($expiredServices, $servicesToExpire));

            $driver->service_ids = implode(',', $updatedServices);
            $driver->expired_services = implode(',', $newExpiredServices);
            $driver->save();

            // **Store notification info for the driver**
            if (!isset($driverNotifications[$driver->id])) {
                $driverNotifications[$driver->id] = [
                    'documents' => [],
                    'services' => []
                ];
            }

            // Store general expired documents
            if (!empty($expiredGeneralDocs)) {
                $driverNotifications[$driver->id]['documents'] = array_merge(
                    $driverNotifications[$driver->id]['documents'],
                    $expiredGeneralDocs
                );
            }

            // Store services and attach document name responsible for inactivation
            if (!empty($serviceNames)) {
                foreach ($serviceNames as $serviceName) {
                    $driverNotifications[$driver->id]['services'][] = "{$serviceName} (due to {$documentName})";
                }
            }
        }

        // **Send combined notification for each driver**
        foreach ($driverNotifications as $driverId => $notificationData) {
            $driver = Driver::find($driverId);
            if (!$driver || empty($driver->fcm_token)) continue;

            $documentNamesStr = implode(', ', array_unique($notificationData['documents']));
            $serviceNamesStr = implode(', ', array_unique($notificationData['services']));

            $title = "⚠️ Important: Action Required!";
            $bodyParts = [];

            if (!empty($documentNamesStr)) {
                $bodyParts[] = "Your document(s) ({$documentNamesStr}) have expired.";
            }

            if (!empty($serviceNamesStr)) {
                $bodyParts[] = "Your service(s) ({$serviceNamesStr}) have been inactivated.";
            }

            $body = implode(' ', $bodyParts) . " Please update them to stay active.";

            Log::info("📤 Sending combined notification to driver ID: {$driver->id}");

            $response = $this->fcmService->sendNotification($driver->fcm_token, $title, $body, [
                'notification_type' => 'inactivation_alert',
                'expired_documents' => $documentNamesStr,
                'expired_services' => $serviceNamesStr,
            ]);

            if ($response) {
                Log::info("✅ Notification sent to driver ID: {$driver->id}, Response: " . json_encode($response));
            } else {
                Log::error("❌ Failed to send notification to driver ID: {$driver->id}");
            }
        }

        file_put_contents($logFile, "==== Cron Job Finished ====\n", FILE_APPEND);
    }
}
