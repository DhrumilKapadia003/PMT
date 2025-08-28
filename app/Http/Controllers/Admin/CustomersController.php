<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Customer\BulkDestroyCustomer;
use App\Http\Requests\Admin\Customer\DestroyCustomer;
use App\Http\Requests\Admin\Customer\IndexCustomer;
use App\Http\Requests\Admin\Customer\StoreCustomer;
use App\Http\Requests\Admin\Customer\UpdateCustomer;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Job;
use App\Models\Provider;
use App\Models\SpecialAssistance;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Models\Audit;

class CustomersController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexCustomer $request
     * @return array|Factory|View
     */
    public function index(IndexCustomer $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $is_archive = $request->query('is_archive');
        $sepcial_assistant_ids = $request->query('sepcial_assitant_ids');
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Customer::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query 'postal_code',
            ['id', 'first_name', 'last_name', 'social_id', 'social_type', 'avatar', 'country_code', 'phone_number', 'birth_date', 'gender', 'phone_verified', 'email_verified', 'address', 'city', 'state_id', 'country_id', 'device_type', 'device_token', 'login_token', 'reset_pass_token', 'language', 'currency', 'wallet_balance', 'last_seen', 'login_status', 'status', 'referral_code', 'invite_code', 'salt', 'otp', 'strip_id', 'delete_status', 'special_assistant_id', 'created_by', 'special_assistant_ids'],

            // set columns to searchIn
            ['id', 'first_name', 'last_name', 'social_id', 'social_type', 'avatar', 'country_code', 'phone_number', 'gender', 'address', 'city', 'device_type', 'device_token', 'login_token', 'reset_pass_token', 'referral_code', 'invite_code', 'salt', 'otp', 'strip_id', 'address'],

            function ($query) use ($id, $is_archive, $sepcial_assistant_ids) {
                if ($id == 1) {
                    $query->get();
                } else {
                    $query->where('created_by', $id);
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
                if ($sepcial_assistant_ids) {
                    $specialAssistantIdsArray = explode(',', $sepcial_assistant_ids); // Convert "90,91,92" into [90, 91, 92]

                    $query->where(function ($q) use ($specialAssistantIdsArray) {
                        foreach ($specialAssistantIdsArray as $specialAssistantId) {
                            $q->orWhereRaw("FIND_IN_SET(?, special_assistant_ids)", [$specialAssistantId]);
                        }
                    });
                }
            }
        );

        // if($id==1){
        $specialassistants = SpecialAssistance::where('status', 1)->get();
        // }
        // else{
        //     $specialassistants=SpecialAssistance::where('created_by',$id)->where('status',1)->get();
        // }

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.customer.index', ['data' => $data, 'specialassistants' => $specialassistants]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($provider = '')
    {
        $id = auth()->guard('admin')->user()->id;

        // if($id==1){
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // }
        // else{
        //     $specialassistants=SpecialAssistance::where('created_by',$id)->where('status',1)->get();
        // }
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            // $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        } else {
            $specialassistants = SpecialAssistance::where('status', 1)->get();
        }

        $this->authorize('admin.customer.create');

        return view('admin.customer.create', [
            'specialassistants' => $specialassistants,
            'customer' => null,
            'provider' => !empty($provider) ? $provider : 'null'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCustomer $request
     * @return array|RedirectResponse|Redirector
     */


    public function store(StoreCustomer $request, $provider = null)
    {
        $id = auth()->guard('admin')->user()->id;
        $user = Auth::user();
        $model = DB::table('model_has_roles')->where('model_id', $user->id)->first();
        $role = DB::table('roles')->where('id', $model->role_id)->where('guard_name', 'provider')->first();

        // Ensure $request->special_assistant_ids is an array
        // $assistant_idArray = [];
        // if (is_array($request->special_assistant_ids)) {
        //     // Map to extract only the 'id' values
        //     $assistant_idArray = array_map(function($assistant) {
        //         return $assistant['id'];
        //     }, $request->special_assistant_ids);
        // }

        // Sanitize request data
        $sanitized = $request->getSanitized();
        $countryCode = $sanitized['country_code'] ?? '';
        $rawPhone = $sanitized['phone_number'] ?? '';
        $sanitized['phone_number'] = trim('+' . $countryCode . ' ' . $rawPhone);
        if (isset($sanitized['special_assistant_ids']) && is_array($sanitized['special_assistant_ids'])) {
            $ids = array_column($sanitized['special_assistant_ids'], 'id');
            $sanitized['special_assistant_ids'] = implode(',', $ids);
        } else {
            $sanitized['special_assistant_ids'] = '';
        }

        // Convert the array of special_assistant_ids to a JSON string or comma-separated string
        // $sanitized['special_assistant_ids'] = !empty($assistant_idArray) ? json_encode($assistant_idArray) : null;

        // Add the 'address' and 'created_by' fields
        $sanitized['address'] = $request->address;
        $sanitized['created_by'] = $id;
        if ($request->has('provider') && $request->provider === '2') {
            $redirectUrl = url('admin/jobs/create'); // Redirect to job page
        } else {
            $redirectUrl = url('admin/customers'); // Default redirection
        }

        // $dob = $sanitized['dob'] ?? null;

        // if ($dob) {
        //     if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dob)) {
        //         $parts = explode('/', $dob);

        //         // Check if it's likely DD/MM/YYYY (i.e., day > 12)
        //         if ((int)$parts[0] > 12) {
        //             $sanitized['dob'] = Carbon::createFromFormat('d/m/Y', $dob)->format('Y-m-d');
        //         } else {
        //             // If day ≤ 12, could be MM/DD/YYYY, so assume that
        //             $sanitized['dob'] = Carbon::createFromFormat('m/d/Y', $dob)->format('Y-m-d');
        //         }
        //     } else {
        //         $sanitized['dob'] = null;
        //     }
        // }

        $dob = $sanitized['dob'] ?? null;

        if ($dob) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dob)) {
                $parts = explode('/', $dob);
                if ((int)$parts[0] > 12) {
                    $sanitized['dob'] = Carbon::createFromFormat('d/m/Y', $dob)->format('Y-m-d');
                } else {
                    $sanitized['dob'] = Carbon::createFromFormat('m/d/Y', $dob)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
                // Already in correct format
                $sanitized['dob'] = $dob;
            } else {
                $sanitized['dob'] = null;
            }
        }

        // dd($sanitized);
        // Store the Customer



        $customer = Customer::create($sanitized);

        // dd("sdfgh");
        if ($request->ajax()) {
            return ['redirect' => $redirectUrl, 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }


        // return redirect('admin/customers');

        return redirect($redirectUrl);
    }



    /**
     * Display the specified resource.
     *
     * @param Customer $customer
     * @throws AuthorizationException
     * @return void
     */
    public function show(Customer $customer)
    {
        $this->authorize('admin.customer.show', $customer);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Customer $customer
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Customer $customer)
    {
        // dd($customer);
        $id = auth()->guard('admin')->user()->id;
        // if($id==1){
        // $specialassistants = SpecialAssistance::where('status', 1)->get();
        // }
        // else{
        //     $specialassistants=SpecialAssistance::where('created_by',$id)->where('status',1)->get();
        //     $exclude_drivers = Driver::where('created_by',$id)->where('employee_type',0)->where('status',1)->get();
        // }

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
            $specialassistants = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $exclude_drivers = Driver::where('employee_type', 0)->where('created_by', $id)->where('status', 1)->get();
        } else if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $special_ass_ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
            // $specialassistance = SpecialAssistance::whereIn('id', $special_ass_ids)->where('status', 1)->get();
            $specialassistants = SpecialAssistance::where('status', 1)->get();
            $exclude_drivers = Driver::where('employee_type', 0)->where('status', 1)->get();
        } else {
            $specialassistants = SpecialAssistance::where('status', 1)->get();
            $exclude_drivers = Driver::where('employee_type', 0)->where('status', 1)->get();
        }
        $customer->load('special_assistant_ids');

        $specialassistances = Customer::findorfail($customer->id);

        // dd($specialassistances);

        // $specialassistances=SpecialAssistance::all();

        // $this->authorize('admin.customer.edit', $customer);
        // dd($customer);
        return view('admin.customer.edit', [
            'customer' => $customer,
            // 'customers' =>  $customer,
            'specialassistants' => $specialassistants,
            'specialassistances' => $specialassistances,
            'exclude_drivers' => $exclude_drivers
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCustomer $request
     * @param Customer $customer
     * @return array|RedirectResponse|Redirector
     */


    public function update(UpdateCustomer $request, Customer $customer)
    {
        // Get sanitized data from the request
        $sanitized = $request->getSanitized();

        $countryCode = $sanitized['country_code'] ?? '';
        $rawPhone = $sanitized['phone_number'] ?? '';
        $sanitized['phone_number'] = trim('+' . $countryCode . ' ' . $rawPhone);

        // Extract the special assistant IDs and convert them into a comma-separated string
        if (isset($sanitized['special_assistant_ids']) && is_array($sanitized['special_assistant_ids'])) {
            $ids = array_column($sanitized['special_assistant_ids'], 'id');
            $sanitized['special_assistant_ids'] = implode(',', $ids);
        } else {
            $sanitized['special_assistant_ids'] = '';
        }

        $ExcludeDriversIds = [];
        $ExcludeDriverInput = $request->input('excluded_driver_id', []);
        if (is_array($ExcludeDriverInput)) {
            foreach ($ExcludeDriverInput as $excludeDriver) {
                if (is_array($excludeDriver) && isset($excludeDriver['id'])) {
                    $ExcludeDriversIds[] = $excludeDriver['id'];
                }
            }
        }

        $excludeDriverIdsString = implode(',', $ExcludeDriversIds);

        $sanitized['excluded_driver_id'] = $excludeDriverIdsString ?? '';

        foreach (['dob'] as $field) {
            if (!empty($sanitized[$field])) {
                try {
                    $newDate = \Carbon\Carbon::parse($sanitized[$field])->startOfDay();
                    $oldDate = optional($customer->{$field})->startOfDay();

                    if ($oldDate && $newDate->equalTo($oldDate)) {
                        $newDate->addDay(); // Only add if unchanged
                    }

                    $sanitized[$field] = $newDate->toDateString();
                } catch (\Exception $e) {
                    $sanitized[$field] = null;
                }
            }
        }
        // $sanitized['email'] = $request->email ?? '';

        // Update the customer with sanitized data
        $customer->update($sanitized);

        // Return appropriate response
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/customers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/customers');
    }

    public function togglestatusupdate(Request $request,$customer)
    {
        $customer = Customer::findOrFail($request->id);
        $customer->status = $request->status;
        $customer->save();

        return response()->json(['message' => 'Status updated']);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCustomer $request
     * @param Customer $customer
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */

    public function destroy(DestroyCustomer $request, Customer $customer)
    {
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'deleted',
            'auditable_type' => get_class($customer),
            'auditable_id'   => $customer->id,
            'old_values'     => $customer->getOriginal(),
            'new_values'     => ['is_archive' => 1, 'status' => 0],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-archive',
        ]);
        // $customer->delete();
        DB::table('customers')
            ->where('id', $customer->id)
            ->update(['is_archive' => 1, 'status' => 0]);

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyCustomer $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyCustomer $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // Customer::whereIn('id', $bulkChunk)->delete();
                    $ids = $bulkChunk->toArray();
                    $customers = Customer::whereIn('id', $bulkChunk)->get();

                    foreach ($customers as $customer) {
                        Audit::create([
                            'user_id'        => auth()->id(),
                            'event'          => 'deleted',
                            'auditable_type' => get_class($customer),
                            'auditable_id'   => $customer->id,
                            'old_values'     => $customer->getOriginal(),
                            'new_values'     => ['is_archive' => 1, 'status' => 0],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-bulk-archive',
                        ]);
                    }
                    DB::table('customers')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);
                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function unarchive(Customer $customer)
    {
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'restored',
            'auditable_type' => get_class($customer),
            'auditable_id'   => $customer->id,
            'old_values'     => $customer->getOriginal(),
            'new_values'     => ['is_archive' => 0, 'status' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-unarchive',
        ]);
        DB::table('customers')
            ->where('id', $customer->id)
            ->update(['is_archive' => 0, 'status' => 1]);

        return redirect()->back();
    }
    public function CancelJobCreatedByCustomerApp()
    {
        try {
            $now = Carbon::now();

            $jobs = Job::whereNull('created_by')
                ->whereNull('route_id')
                ->where('status', '!=', 7)
                ->whereRaw("TIMESTAMPDIFF(MINUTE, created_at, ?) >= 5", [$now])
                ->get();
            if ($jobs->isNotEmpty()) {
                $logEntries = [];

                // Add a partition/separator with current date
                $logEntries[] = "\n==================== " . $now->format('Y-m-d H:i:s') . " ====================";

                foreach ($jobs as $job) {
                    $job->status = 7;
                    $job->save();

                    $logEntries[] = "[" . now() . "] Job ID {$job->id} auto-cancelled";
                }

                $logText = implode("\n", $logEntries) . "\n";
                file_put_contents(storage_path('job_cancel_for_customer_app.txt'), $logText, FILE_APPEND);
            }
        } catch (\Exception $e) {
            file_put_contents(storage_path('job_cancel_for_customer_app.txt'), $logText, FILE_APPEND);
        }
    }
}
