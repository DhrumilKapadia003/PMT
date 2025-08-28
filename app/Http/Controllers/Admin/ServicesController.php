<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Service\BulkDestroyService;
use App\Http\Requests\Admin\Service\DestroyService;
use App\Http\Requests\Admin\Service\IndexService;
use App\Http\Requests\Admin\Service\StoreService;
use App\Http\Requests\Admin\Service\UpdateService;
use App\Models\DriverDocument;
use App\Models\Provider;
use App\Models\Service;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Models\ServiceCategory;
use App\Models\ServiceDocuments;

class ServicesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexService $request
     * @return array|Factory|View
     */
    public function index(IndexService $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $admin = auth()->guard('admin')->user();
        $id = $admin->id;
        $role = $admin->roles->first();
        $dateRange = $request->query('date_range');
        $status = $request->query('status');
        $verification_type = $request->query('verificationType');
        $selectedServiceIds = [];
        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = \App\Models\Provider::where('admin_id', $id)->first();
            if ($provider && $provider->provider_selected_services) {
                $selectedServiceIds = explode(',', $provider->provider_selected_services);
            }
        }

        if ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = \App\Models\Vendor::where('admin_id', $id)->first();
            if ($vendor && $vendor->vendor_selected_services) {
                $selectedServiceIds = explode(',', $vendor->vendor_selected_services);
            }
        }
        $data = AdminListing::create(Service::class)
            ->processRequestAndGet(
                $request,
                // Columns to select
                ['id', 'category_id', 'service_name', 'service_name_french', 'service_name_spanish', 'service_name_swati', 'fixed_fare', 'base_fare', 'visit_fare', 'price_per_hour', 'price_per_km', 'price_per_min', 'user_cancellation_charge', 'user_cancellation_time', 'admin_commission', 'surge_price', 'start_time', 'end_time', 'surge_type', 'surge_value', 'amount_type', 'night_surcharge', 'night_surcharge_start', 'night_surcharge_stop', 'night_surchare_rate', 'peektime_surcharge', 'monday_start_time', 'monday_stop_time', 'monday_surcharge', 'tuesday_start_time', 'tuesday_stop_time', 'tuesday_surcharge', 'wednesday_start_time', 'wednesday_stop_time', 'wednesday_surcharge', 'thursday_start_time', 'thursday_stop_time', 'thursday_surcharge', 'friday_start_time', 'friday_stop_time', 'friday_surcharge', 'saturday_start_time', 'saturday_stop_time', 'saturday_surcharge', 'sunday_start_time', 'sunday_stop_time', 'sunday_surcharge', 'status', 'has_level', 'Level_entry', 'created_by', 'verification_type', 'otp', 'driver_signature'],
                // Columns to search in
                ['id', 'service_name', 'service_name_french', 'service_name_spanish', 'service_name_swati', 'start_time', 'end_time', 'surge_type', 'category.category_name',],
                // Join the service_categories table to get the category name
                function ($query) use ($id, $dateRange, $status, $verification_type,$selectedServiceIds,$role) {
                    $query->join('service_categories as category', 'services.category_id', '=', 'category.id');
                    // if ($id != 1) {
                    //     $query->where('services.created_by', $id);
                    // }
                    if (($role->name === 'Provider' && $role->id == 2) || ($role->name === 'Vendor' && $role->id == 3)) {
                        if ($selectedServiceIds !== null) {
                            if (count($selectedServiceIds) > 0) {
                                $query->whereIn('services.id', $selectedServiceIds);
                            } else {
                                $query->whereRaw('1=0'); // No categories to show
                            }
                        }
                    }
                    if ($dateRange) {
                        [$startDate, $endDate] = explode(' to ', $dateRange);
                        $startDate = \Carbon\Carbon::parse($startDate)->startOfDay();
                        $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();
                        $query->whereBetween('services.created_at', [$startDate, $endDate]);
                    }
                    if ($status != '') {
                        $query->where('services.status', $status);
                    }
                    if ($verification_type != '') {
                        $query->whereRaw("FIND_IN_SET(?, services.verification_type)", [$verification_type]);
                    }
                }
            );

        $data->load('category');

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }
        // dd($data );

        return view('admin.service.index', ['data' => $data]);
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

        $this->authorize('admin.service.create');

        // if ($id == 1) {
        $Category = ServiceCategory::where('status', 1)->get();
        // } else {
        //     $Category = ServiceCategory::where('status', 1)->where('created_by', $id)->get();
        // }

        // $documents = DriverDocument::where('status', 1)->get();

        // if ($id == 1) {
        $documents = DriverDocument::where('status', 1)->get();
        // } else {
        //     $documents = DriverDocument::where('status', 1)->where('created_by', $id)->get();
        // }
        // dd($documents);

        return view('admin.service.create', [
            'Category' => $Category,
            'documents' => $documents
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreService $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreService $request)
    {
        $id = auth()->guard('admin')->user()->id;

        // Sanitize and prepare main service data
        $sanitized = $request->getSanitized();
        $sanitized['price_per_hour'] = $request->price_per_hour ?? 0;
        $sanitized['document_need_for_id'] = $request->document_need_for ?? 0;
        $sanitized['document_id'] = $request->document_id ?? 0;
        $sanitized['price_per_km'] = $request->price_per_km ?? 0;
        $sanitized['fixed_fare'] = $request->fixed_fare ?? 0;
        $sanitized['admin_commission'] = $request->admin_commission ?? 0;
        $sanitized['base_fare'] = $request->base_fare ?? 0;
        $sanitized['visit_fare'] = $request->visit_fare ?? 0;
        $sanitized['surge_price'] = $request->surge_price ?? 0;
        $sanitized['price_per_min'] = $request->price_per_min ?? 0;
        $sanitized['user_cancellation_charge'] = $request->user_cancellation_charge ?? 0;
        $sanitized['night_surcharge'] = $request->night_surcharge ?? 0;
        $sanitized['night_surchare_rate'] = $request->night_surchare_rate ?? 0;
        $sanitized['has_level'] = $request->has_level ?? 0;
        $sanitized['Level_entry'] = $request->Level_entry ?? 0;
        $sanitized['created_by'] = $id;

        if ($sanitized['verification_type'] == 1) {
            $sanitized['otp'] = rand(1000, 9999);
        }

        // Collect selected verification types
        $verificationTypes = [];
        if ($request->verification_typeotp) {
            $verificationTypes[] = 1;
        }
        if ($request->verification_typesignature) {
            $verificationTypes[] = 2;
        }
        if ($request->verification_typedocument) {
            $verificationTypes[] = 4;
        }
        if (empty($verificationTypes)) {
            $sanitized['verification_type'] = 3; // Default to 'none' if no types are selected
        } else {
            $sanitized['verification_type'] = implode(',', $verificationTypes); // Join types as a comma-separated string
        }

        // Create Service first
        $service = Service::create($sanitized);

        // Handle service documents if provided
        if ($request->has('documents') && is_array($request->documents)) {
            foreach ($request->documents as $doc) {
                if (isset($doc['document_id']) && isset($doc['document_need_for'])) {
                    ServiceDocuments::create([
                        'service_id' => $service->id,
                        'document_id' => $doc['document_id'],
                        'document_need_for' => $doc['document_need_for'],
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/services'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect('admin/services');
    }


    // public function store(StoreService $request)
    // {
    //     $id = auth()->guard('admin')->user()->id;

    //     $sanitized = $request->getSanitized();

    //     $sanitized['price_per_hour'] = $request->price_per_hour ?? 0;
    //     $sanitized['price_per_km'] = $request->price_per_km ?? 0;
    //     $sanitized['fixed_fare'] = $request->fixed_fare ?? 0;
    //     $sanitized['admin_commission'] = $request->admin_commission ?? 0;
    //     $sanitized['base_fare'] = $request->base_fare ?? 0;
    //     $sanitized['visit_fare'] = $request->visit_fare ?? 0;
    //     $sanitized['surge_price'] = $request->surge_price ?? 0;
    //     $sanitized['price_per_min'] = $request->price_per_min ?? 0;
    //     $sanitized['user_cancellation_charge'] = $request->user_cancellation_charge ?? 0;
    //     $sanitized['night_surcharge'] = $request->night_surcharge ?? 0;
    //     $sanitized['night_surchare_rate'] = $request->night_surchare_rate ?? 0;
    //     $sanitized['has_level'] = $request->has_level ?? 0;
    //     $sanitized['Level_entry'] = $request->Level_entry ?? 0;
    //     $sanitized['created_by'] = $id;
    //     $sanitized['document_need_for'] = $request->document_need_for;
    //     $sanitized['document_name'] = $request->document_name;

    //     $verificationTypes = [];
    //     if ($request->verification_typeotp) {
    //         $verificationTypes[] = 1;
    //     }
    //     if ($request->verification_typesignature) {
    //         $verificationTypes[] = 2;
    //     }
    //     if ($request->verification_typedocument) {
    //         $verificationTypes[] = 4;
    //     }

    //     if (empty($verificationTypes)) {
    //         $sanitized['verification_type'] = 3;
    //     } else {
    //         $sanitized['verification_type'] = implode(',', $verificationTypes);
    //     }

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/services'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     $service = Service::create($sanitized);

    //     return redirect('admin/services');
    // }



    /**
     * Display the specified resource.
     *
     * @param Service $service
     * @throws AuthorizationException
     * @return void
     */
    public function show(Service $service)
    {
        $this->authorize('admin.service.show', $service);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Service $service
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Service $service)
    {
        // dd($service);
        $id = auth()->guard('admin')->user()->id;
        // $this->authorize('admin.service.edit', $service);

        // Fetch categories based on the user's role
        $Category = ($id == 1)
            ? ServiceCategory::where('status', 1)->get()
            : ServiceCategory::where('status', 1)->get();

        // Fetch all available documents
        // if ($id == 1) {
        $documents = DriverDocument::where('status', 1)->get();
        // } else {
        //     $documents = DriverDocument::where('status', 1)->where('created_by', $id)->get();
        // }

        // Load associated documents (old values)
        $service->load('documents');

        return view('admin.service.edit', [
            'service' => $service,
            'Category' => $Category,
            'documents' => $documents,
        ]);
    }



    /**
     * Update the specified resource in storage.
     *
     * @param UpdateService $request
     * @param Service $service
     * @return array|RedirectResponse|Redirector
     */
    // public function update(UpdateService $request, Service $service)
    // {
    //     // dd($request->verification_typesignature);
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     $sanitized['price_per_hour'] = $request->price_per_hour ?? 0;
    //     $sanitized['document_need_for_id'] = $request->document_need_for ?? 0;
    //     $sanitized['document_id'] = $request->document_id ?? 0;
    //     $sanitized['price_per_km'] = $request->price_per_km ?? 0;
    //     $sanitized['fixed_fare'] = $request->fixed_fare ?? 0;
    //     $sanitized['admin_commission'] = $request->admin_commission ?? 0;
    //     $sanitized['base_fare'] = $request->base_fare ?? 0;
    //     $sanitized['visit_fare'] = $request->visit_fare ?? 0;
    //     $sanitized['surge_price'] = $request->surge_price ?? 0;
    //     $sanitized['price_per_min'] = $request->price_per_min ?? 0;
    //     $sanitized['user_cancellation_charge'] = $request->user_cancellation_charge ?? 0;
    //     $sanitized['night_surcharge'] = $request->night_surcharge ?? 0;
    //     $sanitized['night_surchare_rate'] = $request->night_surchare_rate ?? 0;
    //     $sanitized['has_level'] = $request->has_level ?? 0;
    //     $sanitized['Level_entry'] = $request->Level_entry ?? 0;

    //     if ($sanitized['verification_type'] == 1) {
    //         $sanitized['otp'] = rand(1000, 9999);
    //     }

    //     // Collect selected verification types
    //     $verificationTypes = [];
    //     if ($request->verification_typeotp) {
    //         $verificationTypes[] = 1;
    //     }
    //     if ($request->verification_typesignature) {
    //         $verificationTypes[] = 2;
    //     }
    //     // if ($request->verification_typenone) {
    //     //     $verificationTypes[] = 3;
    //     // }
    //     if ($request->verification_typedocument) {
    //         $verificationTypes[] = 4;
    //     }
    //     //status switch chnages
    //     if ($request->verification_typeotp === null && $request->verification_typesignature === null & $request->verification_typenone === null & $request->verification_typedocument === null) {
    //         $verificationTypes[] = $request->verification_type;
    //     }

    //     if (empty($verificationTypes)) {
    //         $sanitized['verification_type'] = 3;
    //     } else {
    //         // Join selected types into a string, filtering out empty values
    //         $sanitized['verification_type'] = implode(',', $verificationTypes);
    //     }

    //     $service->update($sanitized);

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/services'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/services');
    // }

    public function update(UpdateService $request, Service $service)
    {
        // Get the current authenticated admin ID
        $id = auth()->guard('admin')->user()->id;

        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['price_per_hour'] = $request->price_per_hour ?? 0;
        $sanitized['document_need_for_id'] = $request->document_need_for ?? 0;
        $sanitized['document_id'] = $request->document_id ?? 0;
        $sanitized['price_per_km'] = $request->price_per_km ?? 0;
        $sanitized['fixed_fare'] = $request->fixed_fare ?? 0;
        $sanitized['admin_commission'] = $request->admin_commission ?? 0;
        $sanitized['base_fare'] = $request->base_fare ?? 0;
        $sanitized['visit_fare'] = $request->visit_fare ?? 0;
        $sanitized['surge_price'] = $request->surge_price ?? 0;
        $sanitized['price_per_min'] = $request->price_per_min ?? 0;
        $sanitized['user_cancellation_charge'] = $request->user_cancellation_charge ?? 0;
        $sanitized['night_surcharge'] = $request->night_surcharge ?? 0;
        $sanitized['night_surchare_rate'] = $request->night_surchare_rate ?? 0;
        $sanitized['has_level'] = $request->has_level ?? 0;
        $sanitized['Level_entry'] = $request->Level_entry ?? 0;
        $sanitized['updated_by'] = $id; // Store the ID of the admin who updated the record

        // Check if verification type is 1 and generate OTP
        if ($sanitized['verification_type'] == 1) {
            $sanitized['otp'] = rand(1000, 9999);
        }

        // Collect selected verification types
        $verificationTypes = [];
        if ($request->verification_typeotp) {
            $verificationTypes[] = 1;
        }
        if ($request->verification_typesignature) {
            $verificationTypes[] = 2;
        }
        if ($request->verification_typedocument) {
            $verificationTypes[] = 4;
        }
        if (empty($verificationTypes)) {
            $sanitized['verification_type'] = 3; // Default to 'none' if no types are selected
        } else {
            $sanitized['verification_type'] = implode(',', $verificationTypes); // Join types as a comma-separated string
        }

        $service->update($sanitized);

        if ($request->has('documents')) {
            ServiceDocuments::where('service_id', $service->id)->delete();

            foreach ($request->documents as $document) {
                ServiceDocuments::create([
                    'service_id' => $service->id,
                    'document_id' => $document['document_id'],
                    'document_need_for' => $document['document_need_for'],
                ]);
            }
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/services'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/services');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyService $request
     * @param Service $service
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyService $request, Service $service)
    {
        // Check if the service is associated with any data in the city_pricing table
        $isCityPricingAssociated = \DB::table('city_pricing')->where('service_id', $service->id)->exists();

        // Check if the service is associated with any data in the special_assistance table
        $isSpecialAssistanceAssociated = \DB::table('special_assistance')->where('service_id', $service->id)->exists();

        // Check if the service is associated with any data in the jobs table
        $isJobsAssociated = \DB::table('jobs')->where('service_id', $service->id)->exists();

        if ($isCityPricingAssociated || $isSpecialAssistanceAssociated || $isJobsAssociated) {
            $errorMessage = 'Cannot delete this service because it is associated with other data.';

            if ($request->ajax()) {
                return response(['message' => $errorMessage], 400);
            }

            return redirect()->back()->with('error', $errorMessage);
        }

        try {
            $service->delete();

            if ($request->ajax()) {
                return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
            }

            return redirect()->back()->with('success', trans('brackets/admin-ui::admin.operation.succeeded'));
        } catch (QueryException $e) {
            // Handle other potential query exceptions
            $errorMessage = 'An error occurred while trying to delete the service.';

            if ($request->ajax()) {
                return response(['message' => $errorMessage], 400);
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }




    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyService $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyService $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Service::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function serviceAll()
    {
        $user = auth()->user();
        $role = $user->roles->first();

        $categoryIds = [];

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = Provider::where('admin_id', $user->id)->first();
            $categoryIds = $provider && $provider->provider_selected_service_categories 
                ? explode(',', $provider->provider_selected_service_categories) 
                : [];
        } elseif ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            $categoryIds = $vendor && $vendor->vendor_selected_service_categories 
                ? explode(',', $vendor->vendor_selected_service_categories) 
                : [];
        }

        if (!empty($categoryIds)) {
            $services = Service::whereIn('category_id', $categoryIds)->get();
        } else {
            $services = collect(); // return empty if no categories
        }

        return response(['data' => $services]);
    }

    public function getSelectedServiceIds()
    {
        $user = auth()->user();
        $role = $user->roles->first();

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = Provider::where('admin_id', $user->id)->first();
            $ids = $provider ? explode(',', $provider->provider_selected_services) : [];
        } elseif ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            $ids = $vendor ? explode(',', $vendor->vendor_selected_services) : [];
        } else {
            $ids = [];
        }

        return response()->json(['ids' => $ids]);
    }

    public function bulkService(Request $request) : Response
    {
        $ids = array_filter($request->input('data.ids', []));
        $commaSeparatedIds = implode(',', $ids);

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider_id = Provider::where('admin_id', $login_user->id)->value('id');
            Provider::where('id',$provider_id)->update(['provider_selected_services' => $commaSeparatedIds]);
        }
        if($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3){
            $vendor_id = Vendor::where('admin_id', $login_user->id)->value('id');
            Vendor::where('id',$vendor_id)->update(['vendor_selected_services' => $commaSeparatedIds]);
        }
            
        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
