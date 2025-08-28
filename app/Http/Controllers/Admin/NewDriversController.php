<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewDriver\BulkDestroyNewDriver;
use App\Http\Requests\Admin\NewDriver\DestroyNewDriver;
use App\Http\Requests\Admin\NewDriver\IndexNewDriver;
use App\Http\Requests\Admin\NewDriver\StoreNewDriver;
use App\Http\Requests\Admin\Driver\StoreDriver;
use App\Http\Requests\Admin\NewDriver\UpdateNewDriver;
use App\Models\NewDriver;
use App\Models\Provider;
use App\Models\GeoLocation;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Driver;
use Illuminate\Support\Facades\Log;
use App\Models\SpecialAssistance;
use Brackets\AdminListing\Facades\AdminListing;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NewDriversController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexNewDriver $request
     * @return array|Factory|View
     */
    public function index(IndexNewDriver $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(NewDriver::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'employee_type', 'first_name', 'last_name', 'middle_name', 'business_name', 'main_line_phone', 'business_tdlr', 'business_ein', 'hear_about_tug', 'request_territory', 'dispatch_system', 'year_business', 'social_id', 'social_type', 'email', 'country_code', 'phone_number', 'birth_date', 'gender', 'driver_certificate', 'phone_verified', 'email_verified', 'service_ids', 'availble_slots', 'city', 'state_id', 'country_id', 'postal_code', 'device_type', 'language', 'currency', 'wallet_balance', 'last_seen', 'login_status', 'payment_email', 'account_holder_name', 'bank_name', 'bank_location', 'bank_code', 'bank_account_number', 'status', 'check_all', 'bank_state_id', 'referral_code', 'invite_code', 'salt', 'otp', 'ssn', 'age', 'driver_pin', 'license_number', 'expiry_date', 'payroll_number', 'contract_start_date', 'contract_end_date', 'working_hours', 'salary', 'service_id', 'is_service_kids', 'salary_type', 'special_assistant_id', 'provider_id', 'created_by', 'role_id', 'is_driver_online', 'latitude', 'longitude', 'is_on_special_assistance', 'is_created_from', 'special_assistant_ids', 'geo_location_id', 'assistant_pin', 'is_job_applicant'],

            // set columns to searchIn
            ['id', 'employee_type', 'first_name', 'last_name', 'middle_name', 'business_name', 'business_address', 'main_line_phone', 'business_tdlr', 'business_ein', 'agent_contact_info', 'hear_about_tug', 'request_territory', 'dispatch_system', 'electronic_signature', 'social_id', 'social_type', 'email', 'country_code', 'phone_number', 'gender', 'driver_certificate', 'service_ids', 'availble_slots', 'address', 'city', 'postal_code', 'device_type', 'device_token', 'login_token', 'reset_pass_token', 'language', 'service_description', 'currency', 'payment_email', 'account_holder_name', 'bank_name', 'bank_location', 'bank_code', 'bank_account_number', 'profile_description', 'status', 'referral_code', 'invite_code', 'salt', 'otp', 'ssn', 'driver_pin', 'license_number', 'payroll_number', 'working_hours', 'salary_type', 'fcm_token', 'token', 'is_created_from', 'special_assistant_ids', 'assistant_pin']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.new-driver.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.new-driver.create');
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
        //     $servicecategories = ServiceCategory::where('created_by', $id)->get();
        //     $service = service::where('created_by', $id)->get();
        // }

        $Vendors = DB::table('vendors')->where('status', 1)->get();
        return view('admin.new-driver.create', ['providers' => $providers, 'Vendor' => $Vendors, 'servicecategories' => $servicecategories, 'service' => $service, 'specialassistants' => $specialassistants, 'providerid' => $provider->id ?? '0', 'geo_locations' => $geo_locations]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreNewDriver $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDriver $request)
    {
        // Sanitize input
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
                Log::error("Invalid contract_start_date: " . $contract_start_date . " - " . $e->getMessage());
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
                Log::error("Invalid contract_end_date: " . $contract_end_date . " - " . $e->getMessage());
                $sanitized['contract_end_date'] = null;
            }
        }

        // $sanitized['birth_date'] = $dob;
        // $sanitized['contract_start_date'] = $contract_start_date_format;
        // $sanitized['contract_end_date'] = $contract_end_date_format;

        // dd( $birth_date , $sanitized['birth_date'], $contract_start_date , $sanitized['contract_start_date'], $contract_end_date , $sanitized['contract_end_date']);
        // Create the Driver
        $driver = Driver::create($sanitized);
        // dd($driver);

        // Generate a token and store it in the `token` column
        $tokenResult = $driver->createToken('Driver Access');
        $token = $tokenResult->accessToken;  // Correct property to access the token

        // Assign the generated token to the driver's token field
        $driver->token = $token;
        $driver->save();
        // dd("success");


        if ($request->ajax()) {
            return ['redirect' => url('admin/drivers'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/drivers');
    }

    /**
     * Display the specified resource.
     *
     * @param NewDriver $newDriver
     * @throws AuthorizationException
     * @return void
     */
    public function show(NewDriver $newDriver)
    {
        $this->authorize('admin.new-driver.show', $newDriver);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param NewDriver $newDriver
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(NewDriver $newDriver)
    {
        $this->authorize('admin.new-driver.edit', $newDriver);


        return view('admin.new-driver.edit', [
            'newDriver' => $newDriver,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateNewDriver $request
     * @param NewDriver $newDriver
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateNewDriver $request, NewDriver $newDriver)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values NewDriver
        $newDriver->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/new-drivers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/new-drivers');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyNewDriver $request
     * @param NewDriver $newDriver
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyNewDriver $request, NewDriver $newDriver)
    {
        $newDriver->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyNewDriver $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyNewDriver $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('newDrivers')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                        ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
