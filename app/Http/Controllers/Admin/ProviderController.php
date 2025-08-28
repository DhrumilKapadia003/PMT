<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Provider\BulkDestroyProvider;
use App\Http\Requests\Admin\Provider\DestroyProvider;
use App\Http\Requests\Admin\Provider\IndexProvider;
use App\Http\Requests\Admin\Provider\StoreProvider;
use App\Http\Requests\Admin\Provider\UpdateProvider;
use App\Models\Provider;
use App\Models\UserDocumentUpload;
use App\Models\Route;
use App\Models\ProfileSetting;
use App\Models\VendorSetPricing;
use Brackets\AdminAuth\Models\AdminUser;
use App\Models\Driver;
use App\Models\Assistant;
use App\Models\City;
use App\Models\Company;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\Vehicle;
use App\Models\SpecialAssistance;
use Illuminate\Http\Request;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProviderController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexProvider $request
     * @return array|Factory|View
     */
    // public function index(IndexProvider $request)
    // {

    //     // Get the current authenticated user
    //     $user = auth()->user();
    //     // dd($user);
    //     $data = AdminListing::create(Provider::class)
    //         ->processRequestAndGet(
    //             $request,
    //             ['id', 'name', 'email', 'phone', 'vendor_id', 'admin_id'],
    //             ['id', 'name', 'email', 'phone']
    //         );

    //     $data->load(['driver', 'vendor', 'vehicle', 'assistant']);

    //     if ($request->ajax()) {
    //         if ($request->has('bulk')) {
    //             return [
    //                 'bulkItems' => $data->pluck('id')
    //             ];
    //         }
    //         return ['data' => $data];
    //     }

    //     return view('admin.provider.index', [
    //         'data' => $data,
    //         'user' => $user
    //     ]);
    // }

    public function index(IndexProvider $request)
    {
        // Get the current authenticated user
        $user = auth()->user();
        $provider_setting = ProfileSetting::all();

        // Get the provider data
        $data = AdminListing::create(Provider::class)
            ->processRequestAndGet(
                $request,
                ['id', 'name', 'email', 'phone', 'vendor_id', 'admin_id', 'approve_vendor_id', 'reject_vendor_id'],
                ['id', 'name', 'email', 'phone']
            );

        // Load related models
        $data->load(['driver', 'vendor', 'vehicle', 'assistant']);

        foreach ($data as $item) {
            $approvedVendors = explode(',', $item->approve_vendor_id);
            $rejectedVendors = explode(',', $item->reject_vendor_id);

            if (in_array($user->id, $approvedVendors)) {
                $item->status = 'Accepted';
                $item->status_color = 'success';
            } elseif (in_array($user->id, $rejectedVendors)) {
                $item->status = 'Rejected';
                $item->status_color = 'danger';
            } else {
                $item->status = 'Pending';
                $item->status_color = 'secondary';
            }
        }

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.provider.index', [
            'data' => $data,
            'user' => $user
        ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $vendors = Vendor::where('status', 1)->where('created_by',1)->get();
        $this->authorize('admin.provider.create');

        return view('admin.provider.create', ['vendors' => $vendors]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreProvider $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreProvider $request)
    {
        // dd($request->all());
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['vendor_id'] = $request->vendor_id['id'];

        // Store the Provider
        $provider = Provider::create($sanitized);

        // Prepare data for AdminUser creation
        $data['first_name'] = $request->name;
        $data['email'] = $request->email;
        $data['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        $data['activated'] = 1;
        $data['type'] = 'provider';
        $data['country_code'] = '+' . ltrim($request->country_code, '+');

        // Create the AdminUser
        $adminUser = AdminUser::create($data);

        // Link the AdminUser to the Provider
        // Assuming that `admin_id` is a column in the Provider model to store the AdminUser ID
        $provider->admin_id = $adminUser->id; // This line links the AdminUser to the Provider
        $provider->vendor_id = $request->vendor_id['id']; // This is already set above, but kept for clarity
        $provider->type = $data['type']; // Corrected: Use $data['type'] instead of $data->type
        $provider->save(); // Save the provider after linking the admin user

        $admin_user_type = db::table('admin_users')
            ->where('id', $adminUser->id)
            ->update([
                'type' => 'provider',
                'phone_number' => $request->phone,

            ]);
        // dd($admin_user_type);



        // Assign the specific role to the AdminUser
        $providerRoleId = 2; // Replace with the actual role ID for a provider
        $adminUser->roles()->sync([$providerRoleId]);

        // Return response for AJAX or redirect for non-AJAX requests
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/providers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect('admin/providers');
    }


    /**
     * Display the specified resource.
     *
     * @param Provider $provider
     * @throws AuthorizationException
     * @return void
     */
    public function show(Provider $provider)
    {
        $ven_id = Vendor::where('admin_id', auth()->guard('admin')->user()->id)->first();
        $user = auth()->user();
        $this->authorize('admin.provider.show', $provider);
        $vendor_price_set = VendorSetPricing::with('service')
            ->where('provider_id', $provider->id)
            ->where('vendor_id', $ven_id->id)
            ->whereNull('special_assistant_id')
            ->get();
        $provider_details = ProfileSetting::where('provider_id', $provider->id)->first();
        // dd($provider_details);
        // dd($vendor_price_set);

        $company = Company::where('provider_id', $provider->id)->get();
        $vehicle = Vehicle::where('provider_id', $provider->id)->where('status', 1)->where('is_archive', 0)->get();
        $admin_id = $provider->admin_id;

        $drivers = Driver::where('employee_type', 0)->where('provider_id', $provider->id)->where('status', 1)->where('is_archive', 0)->get();
        $assistances = Driver::where('employee_type', 1)->where('provider_id', $provider->id)->where('status', 1)->where('is_archive', 0)->get();
        $routes = Route::where('provider_id', $provider->id)->get();
        $service = $vendor_price_set->pluck('service')->filter()->unique('id')->values();
        $provider_services = collect();
        $provider_services_new = collect();
        if (isset($provider)) {
            $provider = Provider::where('admin_id', $provider->admin_id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $provider_services = Service::whereIn('id', $service_ids)->where('status', 1)->get();
            $provider_services_new = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        }
        $id = auth()->guard('admin')->user()->id;
        $documents = UserDocumentUpload::with('media')
            ->where('admin_id', $provider->admin_id)
            ->get();

        // if ($id == 1) {
        // $cities = City::all();
        // } else {
        //     $cities = City::where('created_by', $id)->get();
        // }
        if (isset($provider)) {
            $cities = City::where('created_by', $provider->admin_id)->get();
        } else {
            $cities = City::all();
        }

        return view('admin.provider.show', compact('vehicle', 'documents', 'provider_details', 'provider', 'company', 'service', 'drivers', 'assistances', 'routes', 'user', 'vendor_price_set', 'cities', 'provider_services', 'provider_services_new'));
    }

    public function details(Provider $provider)
    {
        // dd($provider->id);
        $provider_details = ProfileSetting::where('provider_id', $provider->id)->first();
        // dd($provider_details);
        $company = Company::where('provider_id', $provider->id)->first();

        return view('admin.provider.details', compact('provider_details', 'company'));
    }

    //// run code
    public function saveVendorPricing(Request $request, Provider $provider)
    {
        $created_by = auth()->user()->id;
        $vendor_id = Vendor::where('admin_id', $created_by)->pluck('id')->first();
        // dd($vendor_id);
        if (!$provider->exists) {
            return redirect()->back()->with('error', 'Provider not found.');
        }

        // Delete existing pricing for the provider
        VendorSetPricing::where('provider_id', $provider->id)->delete();

        // Decode JSON city_prices from the request
        $cityPrices = json_decode($request->city_prices, true);

        if (empty($cityPrices)) {
            return redirect()->back()->with('error', 'Invalid pricing data.');
        }

        foreach ($cityPrices as $data) {
            if ($data['price_type'] === 'Range Wise' && isset($data['ranges']) && is_array($data['ranges'])) {
                foreach ($data['ranges'] as $range) {
                    VendorSetPricing::create([
                        'provider_id' => $provider->id,
                        'created_by' => $created_by,
                        'city' => $data['city'] ?? '',
                        'service_id' => $data['service_id'] ?? '',
                        'price_type' => 'Range Wise',
                        'from' => $range['from'] ?? '',
                        'to' => $range['to'] ?? '',
                        'price' => $range['price'] ?? '',
                        'base_price' => null,
                        'visit_price' => null,
                        'price_per_mile' => null,
                        'fixed_price' => null,
                        'vendor_id' => $vendor_id,
                    ]);
                }
            } else {
                VendorSetPricing::create([
                    'provider_id' => $provider->id,
                    'created_by' => $created_by,
                    'city' => $data['city'] ?? '',
                    'service_id' => $data['service_id'] ?? '',
                    'price_type' => $data['price_type'] ?? '',
                    'fixed_price' => $data['fixed_price'] ?? null,
                    'base_price' => $data['base_price'] ?? null,
                    'visit_price' => $data['visit_price'] ?? null,
                    'price_per_mile' => $data['price_per_mile'] ?? null,
                    'from' => null,
                    'to' => null,
                    'price' => null,
                    'vendor_id' => $vendor_id,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pricing updated successfully.');
    }








    // public function vendorsetpricing(Request $request, Provider $provider)
    // {
    //     dd($provider);
    //     $pricing = VendorSetPricing::where('provider_id', $provider->id)->first();


    //     return view('admin.provider.show', compact(''));
    // }

    public function approve(Provider $provider)
    {
        $userId = auth()->user()->id;

        // Remove user ID from reject_vendor_id if it exists
        if (in_array($userId, explode(',', $provider->reject_vendor_id))) {
            $rejects = explode(',', $provider->reject_vendor_id);
            $rejects = array_diff($rejects, [$userId]); // Remove user ID
            $provider->reject_vendor_id = implode(',', $rejects);
        }

        // Update the approve_vendor_id column
        $existingApprovals = $provider->approve_vendor_id;

        // Check if approve_vendor_id is empty or null
        if (empty($existingApprovals)) {
            $updatedApprovals = $userId;
        } else {
            // Convert the existing string to an array
            $approvalsArray = explode(',', $existingApprovals);

            // Check if the user ID is already in the list
            if (!in_array($userId, $approvalsArray)) {
                // Add the new user ID to the array
                $approvalsArray[] = $userId;
            }

            // Convert the array back to a comma-separated string
            $updatedApprovals = implode(',', $approvalsArray);
        }

        // Update the approve_vendor_id column
        $provider->approve_vendor_id = $updatedApprovals;
        $provider->save();

        return redirect()->back()->with('success', 'Provider approved successfully.');
    }

    public function reject(Provider $provider)
    {
        $userId = auth()->user()->id;

        // Remove user ID from approve_vendor_id if it exists
        if (in_array($userId, explode(',', $provider->approve_vendor_id))) {
            $approvals = explode(',', $provider->approve_vendor_id);
            $approvals = array_diff($approvals, [$userId]); // Remove user ID
            $provider->approve_vendor_id = implode(',', $approvals);
        }

        // Update the reject_vendor_id column
        $existingRejections = $provider->reject_vendor_id;

        // Check if reject_vendor_id is empty or null
        if (empty($existingRejections)) {
            $updatedRejections = $userId;
        } else {
            // Convert the existing string to an array
            $rejectionsArray = explode(',', $existingRejections);

            // Check if the user ID is already in the list
            if (!in_array($userId, $rejectionsArray)) {
                // Add the new user ID to the array
                $rejectionsArray[] = $userId;
            }

            // Convert the array back to a comma-separated string
            $updatedRejections = implode(',', $rejectionsArray);
        }

        // Update the reject_vendor_id column
        $provider->reject_vendor_id = $updatedRejections;
        $provider->save();

        return redirect()->back()->with('success', 'Provider rejected successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Provider $provider
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Provider $provider)
    {
        // $specialassistants=SpecialAssistance::all();
        // $drivers=Driver::all();
        // $vehicles=Vehicle::all();
        $vendors = Vendor::where('status', 1)->get();
        // $assistants=Assistant::all();
        // $this->authorize('admin.provider.edit', $provider);
        $countryCode = ltrim($provider->country_code, '+'); // e.g. "93"
        $fullPhone = '+' . $countryCode . $provider->phone;

        // Pass full phone number to the view (for Vue)
        $provider->full_phone_number = $fullPhone;
        $provider->load('vendor_id');

        return view('admin.provider.edit', [
            'provider' => $provider,
            'vendors' => $vendors
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateProvider $request
     * @param Provider $provider
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateProvider $request, Provider $provider)
    {
        $provider = Provider::findOrFail($request->id);
        // dd($provider);
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['country_code'] = '+' . ltrim($request->country_code, '+');
        $sanitized['vendor_id'] = $request->vendor_id['id'];
        $adminId = $provider->admin_id;

        // Find the AdminUser using the admin_id
        $adminUser = AdminUser::findOrFail($adminId);
        // $adminUser->where('id',$)
        // Update changed values Provider
        $provider->update($sanitized);

        $data['first_name'] = $request->name;
        $data['email'] = $request->email;
        $data['phone_number'] = $request->phone;
        $data['vendor_id'] = $request->vendor_id['id'];
        $data['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        $data['activated'] = 1;
        $data['type'] = 'provider';

        $adminUser->update($data);

        // $adminUser->roles()->sync(collect($request->input('roles', []))->map->id->toArray());
        $providerRoleId = 2;

        // Sync the specific vendor role to the AdminUser
        $adminUser->roles()->sync([$providerRoleId]);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/providers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/providers');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyProvider $request
     * @param Provider $provider
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyProvider $request, Provider $provider)
    {
        $provider->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyProvider $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyProvider $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Provider::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
