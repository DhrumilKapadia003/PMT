<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecialAssistance\BulkDestroySpecialAssistance;
use App\Http\Requests\Admin\SpecialAssistance\DestroySpecialAssistance;
use App\Http\Requests\Admin\SpecialAssistance\IndexSpecialAssistance;
use App\Http\Requests\Admin\SpecialAssistance\StoreSpecialAssistance;
use App\Http\Requests\Admin\SpecialAssistance\UpdateSpecialAssistance;
use App\Models\Provider;
use App\Models\SpecialAssistance;
use App\Models\ServiceDocuments;
use App\Models\special_assistant_document;
use App\Models\Service;
use App\Models\Vendor;
use App\Models\VendorSetPricing;
use App\Models\DriverDocument;
use App\Models\SpecialAssistantDocument;
use Brackets\AdminListing\Facades\AdminListing;
use Carbon\Carbon;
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
use OwenIt\Auditing\Models\Audit;

class SpecialAssistanceController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexSpecialAssistance $request
     * @return array|Factory|View
     */
    public function index(IndexSpecialAssistance $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $admin = auth()->guard('admin')->user();
        $role = $admin->roles->first();

        $is_archive = $request->query('is_archive');
        $dateRange = $request->query('date_range');
        $status = $request->query('status');
        $service_ids = $request->query('service_ids');
        $search = $request->query('search');
        $perPage = $request->input('per_page', 10);

        $selectedSpecialAssistantIds = [];

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = \App\Models\Provider::where('admin_id', $id)->first();
            if ($provider && $provider->provider_selected_special_assistants) {
                $selectedSpecialAssistantIds = explode(',', $provider->provider_selected_special_assistants);
            }
        }

        if ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = \App\Models\Vendor::where('admin_id', $id)->first();
            if ($vendor && $vendor->vendor_selected_special_assistants) {
                $selectedSpecialAssistantIds = explode(',', $vendor->vendor_selected_special_assistants);
            }
        }

        $query = SpecialAssistance::query();

        // Soft delete protection
        $query->whereNull('deleted_at');

        // Role filtering
        if (!empty($selectedSpecialAssistantIds)) {
            $query->whereIn('id', $selectedSpecialAssistantIds);
        } elseif (($role->name === 'Provider' && $role->id == 2) || ($role->name === 'Vendor' && $role->id == 3)) {
            $query->whereRaw('1=0'); // Force empty result
        }

        // Archive
        $query->where('is_archive', $is_archive === 'archive' ? 1 : 0);

        // Date Range
        if ($dateRange) {
            [$startDate, $endDate] = explode(' to ', $dateRange);
            $startDate = \Carbon\Carbon::parse($startDate)->startOfDay();
            $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // Status
        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        // Service ID Filter
        if ($service_ids) {
            $serviceIdsArray = explode(',', $service_ids);

            $query->where(function ($q) use ($serviceIdsArray) {
                foreach ($serviceIdsArray as $index => $serviceId) {
                    if ($index === 0) {
                        $q->whereRaw("FIND_IN_SET(?, service_id)", [$serviceId]);
                    } else {
                        $q->orWhereRaw("FIND_IN_SET(?, service_id)", [$serviceId]);
                    }
                }
            });
        }


        // 🔍 Search by name or service name
        if (!empty($search)) {
            $matchingServiceIds = \App\Models\Service::where('service_name', 'LIKE', "%$search%")
                ->pluck('id')
                ->toArray();

            $query->where(function ($q) use ($search, $matchingServiceIds) {
                $q->where('name', 'like', "%$search%");

                foreach ($matchingServiceIds as $sid) {
                    $q->orWhereRaw("FIND_IN_SET(?, service_id)", [$sid]);
                }
            });
        }
        $orderBy = $request->input('orderBy', 'id'); // default to 'id'
        $orderDirection = $request->input('orderDirection', 'asc'); // default to 'desc'
        if (in_array($orderBy, ['id', 'name', 'status']) && in_array($orderDirection, ['asc', 'desc'])) {
            $query->orderBy($orderBy, $orderDirection);
        }
        $data = $query->paginate($perPage);
        // 👇 Append service names
        $data->transform(function ($item) {
            $serviceIds = $item->service_id ? explode(',', $item->service_id) : [];
            $services = \App\Models\Service::whereIn('id', $serviceIds)->pluck('service_name')->toArray();
            $item->service_names = implode(', ', $services);
            return $item;
        });
        // Services dropdown
        $services = \App\Models\Service::where('status', 1)->get();

        if ($request->ajax()) {
            return ['data' => $data];
        }

        return view('admin.special-assistance.index', ['data' => $data, 'services' => $services]);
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

        // if($id==1){
        $services = Service::where('status', 1)->get();
        // }else{
        //     $services=Service::where('created_by',$id)->where('status',1)->get();
        // }

        $documents = DriverDocument::where('status', 1)->get();


        $this->authorize('admin.special-assistance.create');

        return view('admin.special-assistance.create', ['services' => $services, 'documents' => $documents, 'pricetypes' => SpecialAssistance::getpricetypes(), 'specialAssistance' => 0]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreSpecialAssistance $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreSpecialAssistance $request)
    // {
    //     dd($request->all());
    //     $id=auth()->guard('admin')->user()->id;
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     $sanitized['created_by']=$id;
    //     // Store the SpecialAssistance
    //     $specialAssistance = SpecialAssistance::create($sanitized);

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/special-assistances'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/special-assistances');
    // }

    public function store(StoreSpecialAssistance $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $id;
        $sanitized['document_need_for_id'] = $request->document_need_for ?? 0;
        $sanitized['document_id'] = $request->document_id ?? 0;

        // Collect all unique service IDs from various sources
        $serviceIds = [];

        // Handle service_ids from city_prices
        if (isset($request->city_prices)) {
            foreach ($request->city_prices as $cityData) {
                if (!empty($cityData['service_id'])) {
                    if (is_array($cityData['service_id'])) {
                        // Handle case where multiple services are selected for a city
                        foreach ($cityData['service_id'] as $service) {
                            $serviceIds[] = $service['id'];
                        }
                    } else {
                        // Handle single service selection
                        $serviceIds[] = $cityData['service_id'];
                    }
                }
            }
        }

        // Make unique and implode for special_assistance table
        $serviceIds = array_unique($serviceIds);
        $sanitized['service_id'] = !empty($serviceIds) ? implode(',', $serviceIds) : null;

        // Store the SpecialAssistance
        $specialAssistance = SpecialAssistance::create($sanitized);

        $adminid = auth()->guard('admin')->user()->id;
        $created_by = auth()->user()->id;
        $provider = Provider::where('admin_id', $adminid)->first();

        // Handle VendorSetPricing with individual service_ids
        if (isset($request->city_prices)) {
            foreach ($request->city_prices as $data) {
                // Get service IDs for this city - could be single or multiple
                $cityServiceIds = [];
                if (!empty($data['service_id'])) {
                    if (is_array($data['service_id'])) {
                        foreach ($data['service_id'] as $service) {
                            $cityServiceIds[] = $service['id'];
                        }
                    } else {
                        $cityServiceIds[] = $data['service_id'];
                    }
                }

                // Create an entry for each service in this city
                foreach ($cityServiceIds as $serviceId) {
                    if ($data['price_type'] === 'Range Wise' && isset($data['ranges'])) {
                        foreach ($data['ranges'] as $range) {
                            VendorSetPricing::create([
                                'provider_id' => $provider ? $provider->id : null,
                                'created_by' => $created_by,
                                'special_assistant_id' => $specialAssistance['id'],
                                'city' => $data['city'] ?? '',
                                'service_id' => $serviceId,
                                'price_type' => 'Range Wise',
                                'from' => $range['from'] ?? '',
                                'to' => $range['to'] ?? '',
                                'price' => $range['price'] ?? '',
                                'base_price' => null,
                                'visit_price' => null,
                                'price_per_mile' => null,
                                'fixed_price' => null,
                            ]);
                        }
                    } else {
                        VendorSetPricing::create([
                            'provider_id' => $provider ? $provider->id : null,
                            'created_by' => $created_by,
                            'special_assistant_id' => $specialAssistance->id,
                            'city' => $data['city'] ?? '',
                            'service_id' => $serviceId,
                            'price_type' => $data['price_type'] ?? '',
                            'fixed_price' => $data['fixed_price'] ?? null,
                            'base_price' => $data['base_price'] ?? null,
                            'visit_price' => $data['visit_price'] ?? null,
                            'price_per_mile' => $data['price_per_mile'] ?? null,
                            'from' => null,
                            'to' => null,
                            'price' => null,
                        ]);
                    }
                }
            }
        }

        // Handle documents
        if ($request->has('documents') && is_array($request->documents)) {
            foreach ($request->documents as $doc) {
                if (isset($doc['document_id']) && isset($doc['document_need_for'])) {
                    SpecialAssistantDocument::create([
                        'special_assistant_id' => $specialAssistance->id,
                        'document_id' => $doc['document_id'],
                        'document_need_for' => $doc['document_need_for'],
                    ]);
                }
            }
        }

        // dd("sdf");

        if ($request->ajax()) {
            return ['redirect' => url('admin/special-assistances'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/special-assistances');
    }



    /**
     * Display the specified resource.
     *
     * @param SpecialAssistance $specialAssistance
     * @throws AuthorizationException
     * @return void
     */
    public function show(SpecialAssistance $specialAssistance)
    {
        $this->authorize('admin.special-assistance.show', $specialAssistance);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param SpecialAssistance $specialAssistance
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(SpecialAssistance $specialAssistance)
    {
        // dd($specialAssistance->service_id);

        $id = auth()->guard('admin')->user()->id;
        $oldDocuments = SpecialAssistantDocument::where('special_assistant_id', $specialAssistance->id)->get();

        // if($id==1){
        $services = Service::where('status', 1)->get();
        // }else{
        //     $services=Service::where('created_by',$id)->where('status',1)->get();
        // }
        $documents = DriverDocument::where('status', 1)->get();

        $vendorrange = DB::table('vendor_range_pricing')->where('special_assistant_id', $specialAssistance->id)->get();
        // dd($vendorrange);
        $vendor_price_set = VendorSetPricing::where('special_assistant_id', $specialAssistance->id)->get();
        // echo "<PRE>";print_r($vendor_price_set);exit;
        // $this->authorize('admin.special-assistance.edit', $specialAssistance);

        // dd($specialAssistance->service_id);
        // $specialAssistance->service_id = '';

        return view('admin.special-assistance.edit', [
            'specialAssistance' => $specialAssistance,
            'services' => $services,
            'pricetypes' => SpecialAssistance::getPriceTypes(),
            'service_id' => $specialAssistance->service_id,
            'price_type' => $specialAssistance->price_type,
            'vendorrange' => $vendorrange,
            'price' => $specialAssistance->price ?? 0,
            'vendor_price_set' => $vendor_price_set,
            'documents' => $documents,
            'oldDocuments' => $oldDocuments,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateSpecialAssistance $request
     * @param SpecialAssistance $specialAssistance
     * @return array|RedirectResponse|Redirector
     */
    // public function update(UpdateSpecialAssistance $request, SpecialAssistance $specialAssistance)
    // {
    //     $id=auth()->guard('admin')->user()->id;
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     // $sanitized['created_by']=$id;
    //     // Update changed values SpecialAssistance
    //     $specialAssistance->update($sanitized);

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/special-assistances'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/special-assistances');
    // }

    // public function update(UpdateSpecialAssistance $request, SpecialAssistance $specialAssistance)
    // {
    //     dd($request->all());
    //     $id = auth()->guard('admin')->user()->id;
    //     $sanitized = $request->getSanitized();
    //     // $sanitized['updated_by'] = $id;

    //     // Update SpecialAssistance
    //     $specialAssistance->update($sanitized);

    //     // Update or insert into vendor_range_pricing for price_type == 3
    //     if (isset($request['range_prices']) && is_array($request['range_prices'])) {
    //         // Retrieve existing range pricing records
    //         $existingRanges = DB::table('vendor_range_pricing')
    //             ->where('special_assistant_id', $specialAssistance->id)
    //             ->get(['id', 'from', 'to'])
    //             ->keyBy(function ($item) {
    //                 return $item->from . '-' . $item->to;
    //             });

    //         $rangePricings = [];
    //         foreach ($request['range_prices'] as $range) {

    //             foreach ($request['range_prices'] as $range) {
    //                 if ($range['price_type'] == 1) {
    //                     $specialAssistance->update(['price' => $sanitized['price']]);
    //                     break;
    //                 }
    //             }

    //             if ($range['price_type'] == 3) {
    //                 $from = $range['from'][1] ?? null;
    //                 $to = $range['to'][1] ?? null;
    //                 $key = $from . '-' . $to;

    //                 $data = [
    //                     'special_assistant_id' => $specialAssistance->id,
    //                     'from' => $from,
    //                     'to' => $to,
    //                     'updated_at' => now(),
    //                     'price' => $range['price'][1] ?? null, // Assuming you want to update price as well
    //                 ];

    //                 if (isset($existingRanges[$key])) {
    //                     // Update existing range
    //                     DB::table('vendor_range_pricing')
    //                         ->where('id', $existingRanges[$key]->id)
    //                         ->update($data);
    //                 } else {
    //                     // Insert new range
    //                     $data['created_at'] = now();
    //                     $rangePricings[] = $data;
    //                 }
    //             }
    //         }

    //         // Insert new range pricings using DB facade
    //         if (!empty($rangePricings)) {
    //             DB::table('vendor_range_pricing')->insert($rangePricings);
    //         }
    //     }

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/special-assistances'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/special-assistances');
    // }

    public function update(UpdateSpecialAssistance $request, SpecialAssistance $specialAssistance)
    {
        $id = auth()->guard('admin')->user()->id;
        $adminid = auth()->guard('admin')->user()->id;
        $created_by = auth()->user()->id;
        $provider = Provider::where('admin_id', $adminid)->first();

        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $id;
        $sanitized['document_need_for_id'] = $request->document_need_for ?? 0;
        $sanitized['document_id'] = $request->document_id ?? 0;

        // Collect all unique service IDs from various sources
        $serviceIds = [];

        // Handle service_ids from city_prices
        if (isset($request->city_prices)) {
            foreach ($request->city_prices as $cityData) {
                if (!empty($cityData['service_id'])) {
                    if (is_array($cityData['service_id'])) {
                        // Handle case where multiple services are selected for a city
                        foreach ($cityData['service_id'] as $service) {
                            $serviceIds[] = $service['id'];
                        }
                    } else {
                        // Handle single service selection
                        $serviceIds[] = $cityData['service_id'];
                    }
                }
            }
        }

        // Make unique and implode for special_assistance table
        $serviceIds = array_unique($serviceIds);
        $sanitized['service_id'] = !empty($serviceIds) ? implode(',', $serviceIds) : null;

        // Update the SpecialAssistance
        $specialAssistance->update($sanitized);

        // Delete existing pricing records (more efficient than checking each one)
        VendorSetPricing::where('special_assistant_id', $specialAssistance->id)->delete();
        SpecialAssistantDocument::where('special_assistant_id', $specialAssistance->id)->delete();

        // Handle VendorSetPricing with individual service_ids
        if (isset($request->city_prices)) {
            foreach ($request->city_prices as $data) {
                // Get service IDs for this city - could be single or multiple
                $cityServiceIds = [];
                if (!empty($data['service_id'])) {
                    if (is_array($data['service_id'])) {
                        foreach ($data['service_id'] as $service) {
                            $cityServiceIds[] = $service['id'];
                        }
                    } else {
                        $cityServiceIds[] = $data['service_id'];
                    }
                }

                // Create an entry for each service in this city
                foreach ($cityServiceIds as $serviceId) {
                    if ($data['price_type'] === 'Range Wise' && isset($data['ranges'])) {
                        foreach ($data['ranges'] as $range) {
                            VendorSetPricing::create([
                                'provider_id' => $provider ? $provider->id : null,
                                'created_by' => $created_by,
                                'special_assistant_id' => $specialAssistance->id,
                                'city' => $data['city'] ?? '',
                                'service_id' => $serviceId,
                                'price_type' => 'Range Wise',
                                'from' => $range['from'] ?? '',
                                'to' => $range['to'] ?? '',
                                'price' => $range['price'] ?? '',
                                'base_price' => null,
                                'visit_price' => null,
                                'price_per_mile' => null,
                                'fixed_price' => null,
                            ]);
                        }
                    } else {
                        VendorSetPricing::create([
                            'provider_id' => $provider ? $provider->id : null,
                            'created_by' => $created_by,
                            'special_assistant_id' => $specialAssistance->id,
                            'city' => $data['city'] ?? '',
                            'service_id' => $serviceId,
                            'price_type' => $data['price_type'] ?? '',
                            'fixed_price' => $data['fixed_price'] ?? null,
                            'base_price' => $data['base_price'] ?? null,
                            'visit_price' => $data['visit_price'] ?? null,
                            'price_per_mile' => $data['price_per_mile'] ?? null,
                            'from' => null,
                            'to' => null,
                            'price' => null,
                        ]);
                    }
                }
            }
        }

        // Handle documents
        if ($request->has('documents') && is_array($request->documents)) {
            foreach ($request->documents as $doc) {
                if (isset($doc['document_id']) && isset($doc['document_need_for'])) {
                    SpecialAssistantDocument::create([
                        'special_assistant_id' => $specialAssistance->id,
                        'document_id' => $doc['document_id'],
                        'document_need_for' => $doc['document_need_for'],
                    ]);
                }
            }
        }

        // dd("sdfg");

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/special-assistances'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/special-assistances');
    }





    /**
     * Remove the specified resource from storage.
     *
     * @param DestroySpecialAssistance $request
     * @param SpecialAssistance $specialAssistance
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroySpecialAssistance $request, SpecialAssistance $specialAssistance)
    {
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'deleted',
            'auditable_type' => get_class($specialAssistance),
            'auditable_id'   => $specialAssistance->id,
            'old_values'     => $specialAssistance->getOriginal(),
            'new_values'     => [],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-hard-delete',
        ]);
        // $specialAssistance->delete();
        DB::table('special_assistance')
            ->where('id', $specialAssistance->id)
            ->update(['is_archive' => 1, 'status' => 0]);

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroySpecialAssistance $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroySpecialAssistance $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // DB::table('special_assistance')->whereIn('id', $bulkChunk)
                    //     ->update([
                    //         'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    // ]);
                    $ids = $bulkChunk->toArray();
                    $items = DB::table('special_assistance')->whereIn('id', $bulkChunk)->get();
                    foreach ($items as $item) {
                        Audit::create([
                            'user_id'        => auth()->id(),
                            'event'          => 'deleted',
                            'auditable_type' => SpecialAssistance::class,
                            'auditable_id'   => $item->id,
                            'old_values'     => (array) $item,
                            'new_values'     => [],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-hard-delete',
                        ]);
                    }

                    DB::table('special_assistance')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function specialAssistantAll()
    {
        $data = SpecialAssistance::where('is_archive', 0)->get();
        return response(['data' => $data]);
    }
    public function getSelectedSpecialAssistantIds()
    {
        $user = auth()->user();
        $role = $user->roles->first();

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = Provider::where('admin_id', $user->id)->first();
            $ids = $provider ? explode(',', $provider->provider_selected_special_assistants) : [];
        } elseif ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            $ids = $vendor ? explode(',', $vendor->vendor_selected_special_assistants) : [];
        } else {
            $ids = [];
        }

        return response()->json(['ids' => $ids]);
    }

    public function bulkSpecialAssistant(Request $request): Response
    {
        $ids = array_filter($request->input('data.ids', []));
        $commaSeparatedIds = implode(',', $ids);

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();

        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider_id = Provider::where('admin_id', $login_user->id)->value('id');
            Provider::where('id', $provider_id)->update(['provider_selected_special_assistants' => $commaSeparatedIds]);
        }
        if ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor_id = Vendor::where('admin_id', $login_user->id)->value('id');
            Vendor::where('id', $vendor_id)->update(['vendor_selected_special_assistants' => $commaSeparatedIds]);
        }

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function transferSpecialAssistanceData()
    {
        try {
            $specialAssistances = \DB::table('special_assistance')
                ->whereNotNull('service_id')
                ->get();

            foreach ($specialAssistances as $record) {
                \DB::table('special_assistance')
                    ->where('id', $record->id)
                    ->update(['service_ids' => $record->service_id]);
            }

            return "Data transferred successfully!";
        } catch (\Exception $e) {
            return "Error occurred: " . $e->getMessage();
        }
    }
    public function unarchive(SpecialAssistance $specialAssistance)
    {
        Audit::create([
            'user_id'        => auth()->id(),
            'event'          => 'restored',
            'auditable_type' => get_class($specialAssistance),
            'auditable_id'   => $specialAssistance->id,
            'old_values'     => $specialAssistance->getOriginal(),
            'new_values'     => ['is_archive' => 0, 'status' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-restore',
        ]);
        DB::table('special_assistance')
            ->where('id', $specialAssistance->id)
            ->update(['is_archive' => 0, 'status' => 1]);

        return redirect()->back();
    }
}
