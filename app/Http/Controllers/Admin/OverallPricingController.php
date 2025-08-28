<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OverallPricing\BulkDestroyOverallPricing;
use App\Http\Requests\Admin\OverallPricing\DestroyOverallPricing;
use App\Http\Requests\Admin\OverallPricing\IndexOverallPricing;
use App\Http\Requests\Admin\OverallPricing\StoreOverallPricing;
use App\Http\Requests\Admin\OverallPricing\UpdateOverallPricing;
use App\Models\City;
use App\Models\OverallPricing;
use App\Models\Service;
use App\Models\VendorSetPricing;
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

class OverallPricingController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexOverallPricing $request
     * @return array|Factory|View
     */
    public function index(IndexOverallPricing $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(VendorSetPricing::class)->processRequestAndGet(
            // pass the request with params
            $request,

            ['id', 'provider_id', 'created_by', 'city', 'service_id', 'price_type', 'from', 'to', 'price', 'base_price', 'visit_price', 'price_per_mile', 'fixed_price'],

            // set columns to searchIn
            ['id', 'city', 'price_type', 'from', 'to', 'price', 'base_price', 'visit_price', 'price_per_mile', 'fixed_price'],

            function ($query) {
                $query->where('vendor_id', NULL);
                $query->where('special_assistant_id', NULL);
                $query->where('provider_id', NULL);
                $query->with(['city', 'service_new']);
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

        return view('admin.overall-pricing.index', ['data' => $data]);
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
        $cities = City::where('created_by',1)->get();
        $services = Service::where('status', 1)->get();
        $this->authorize('admin.overall-pricing.create');

        return view('admin.overall-pricing.create',['id' => $id, 'cities' => $cities, 'services' => $services]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreOverallPricing $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreOverallPricing $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $adminId = auth()->guard('admin')->user()->id;
        $createdBy = $adminId;

        if ($request->has('city_prices') && is_array($request->city_prices)) {
            $data = $request->city_prices;
            $exists = VendorSetPricing::where([
                'service_id' => $data['service_id'] ?? null,
                'provider_id' => null,
                'vendor_id' => null,
                'special_assistant_id' => null,
                'created_by' => $createdBy,
                'city' => $data['city'] ?? null
            ])->exists();

            if ($exists) {
                if ($request->ajax()) {
                    return response()->json([
                        'message' => 'This service is already assigned to this city.',
                        'errors' => ['city_prices.service_id' => 'This service is already assigned to this city.']
                    ], 422);
                }
                return redirect()->back()->withErrors(['city_prices.service_id' => 'This service is already assigned to this city.'])->withInput();
            }
            if ($data['price_type'] === 'Range Wise' && isset($data['ranges']) && is_array($data['ranges']) && !empty($data['ranges'])) {
                foreach ($data['ranges'] as $range) {
                    VendorSetPricing::create([
                        'provider_id' => null,
                        'created_by' => $createdBy,
                        'vendor_id' =>null,
                        'city' => $data['city'] ?? '',
                        'service_id' => $data['service_id'] ?? null,
                        'price_type' => 'Range Wise',
                        'from' => $range['from'] ?? null,
                        'to' => $range['to'] ?? null,
                        'price' => $range['price'] ?? null,
                        'fixed_price' => null,
                        'base_price' => null,
                        'visit_price' => null,
                        'price_per_mile' => null,
                    ]);
                }
            } else {
                VendorSetPricing::create([
                    'provider_id' => null,
                    'created_by' => $createdBy,
                    'vendor_id' => null,
                    'city' => $data['city'] ?? '',
                    'service_id' => $data['service_id'] ?? null,
                    'price_type' => $data['price_type'] ?? null,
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


        if ($request->ajax()) {
            return ['redirect' => url('admin/overall-pricings'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/overall-pricings');
    }

    /**
     * Display the specified resource.
     *
     * @param OverallPricing $overallPricing
     * @throws AuthorizationException
     * @return void
     */
    public function show(OverallPricing $overallPricing)
    {
        $this->authorize('admin.overall-pricing.show', $overallPricing);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param OverallPricing $overallPricing
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(OverallPricing $overallPricing)
    {
        $id = auth()->guard('admin')->user()->id;
        $cities = City::all();
        $services = Service::where('status', 1)->get();
        $vendor_price_set = VendorSetPricing::where('id', $overallPricing->id)->get()->toArray();
        // $this->authorize('admin.overall-pricing.edit', $overallPricing);
        return view('admin.overall-pricing.edit',
        ['
            id' => $id,
            'cities' => $cities,
            'services' => $services,
            'overallPricing' => $overallPricing,
            'vendor_price_set' => $vendor_price_set
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateOverallPricing $request
     * @param OverallPricing $overallPricing
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateOverallPricing $request, OverallPricing $overallPricing)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $adminId = auth()->guard('admin')->user()->id;
        $createdBy = $adminId;
        // Update the main OverallPricing record
        $overallPricing->update($sanitized);

        if ($request->has('city_prices') && is_array($request->city_prices)) {
            $data = $request->city_prices;
            // Check if the service is already assigned to this city (excluding the current record)
            $exists = VendorSetPricing::where([
                'service_id' => $data['service_id'] ?? null,
                'provider_id' => null,
                'vendor_id' => null,
                'special_assistant_id' => null,
                'created_by' => $createdBy,
                'city' => $data['city'] ?? null
            ])
            ->where('id', '!=', $overallPricing->id)
            ->exists();

            if ($exists) {
                if ($request->ajax()) {
                    return response()->json([
                        'message' => 'This service is already assigned to this city.',
                        'errors' => ['city_prices.service_id' => 'This service is already assigned to this city.']
                    ], 422);
                }
                return redirect()->back()->withErrors(['city_prices.service_id' => 'This service is already assigned to this city.'])->withInput();
            }

            $existingEntry = VendorSetPricing::where([
                                'service_id' => $data['service_id'] ?? null,
                                'city' => $data['city'] ?? null,
                                'created_by' => $createdBy,
                                'id' => $overallPricing->id
                            ])->first();
            // Check if the price type is "Range Wise"
            if ($data['price_type'] === 'Range Wise' && isset($data['ranges']) && is_array($data['ranges']) && !empty($data['ranges'])) {
                foreach ($data['ranges'] as $range) {
                    if ($existingEntry && $existingEntry->price_type === 'Range Wise') {
                        // Update existing range entry
                        $existingEntry->update([
                            'from' => $range['from'] ?? null,
                            'to' => $range['to'] ?? null,
                            'price' => $range['price'] ?? null,
                        ]);
                    } else {
                        // Change Fixed Price entry to Range Wise (update instead of creating new)
                        if ($existingEntry) {
                            $existingEntry->update([
                                'price_type' => 'Range Wise',
                                'from' => $range['from'] ?? null,
                                'to' => $range['to'] ?? null,
                                'price' => $range['price'] ?? null,
                                'fixed_price' => null,
                                'base_price' => null,
                                'visit_price' => null,
                                'price_per_mile' => null,
                            ]);
                        } else {
                            // Create a new entry only if no existing entry found
                            VendorSetPricing::create([
                                'provider_id' => null,
                                'created_by' => $createdBy,
                                'vendor_id' => null,
                                'city' => $data['city'] ?? '',
                                'service_id' => $data['service_id'] ?? null,
                                'price_type' => 'Range Wise',
                                'from' => $range['from'] ?? null,
                                'to' => $range['to'] ?? null,
                                'price' => $range['price'] ?? null,
                            ]);
                        }
                    }
                }
            } else {
                // Update or Create a fixed price record
                $existingFixedPrice = VendorSetPricing::where([
                    'service_id' => $data['service_id'] ?? null,
                    'city' => $data['city'] ?? null,
                    'created_by' => $createdBy,
                    'id' => $overallPricing->id
                ])->first();

                if ($existingFixedPrice) {
                    // Update existing record
                    $updated  = $existingFixedPrice->update([
                        'price_type' => $data['price_type'] ,
                        'fixed_price' => $data['fixed_price'],
                        'base_price' => $data['base_price'] ,
                        'visit_price' => $data['visit_price'],
                        'price_per_mile' => $data['price_per_mile'],
                    ]);
                } else {
                    // Create a new record if not found
                    VendorSetPricing::create([
                        'provider_id' => null,
                        'created_by' => $createdBy,
                        'vendor_id' => null,
                        'city' => $data['city'] ?? '',
                        'service_id' => $data['service_id'] ?? null,
                        'price_type' => $data['price_type'] ?? null,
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

        // Return response
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/overall-pricings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/overall-pricings');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyOverallPricing $request
     * @param OverallPricing $overallPricing
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyOverallPricing $request, OverallPricing $overallPricing)
    {
        $overallPricing->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyOverallPricing $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyOverallPricing $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                OverallPricing::whereIn('id', $bulkChunk)
                    ->get()
                    ->each(function ($item) {
                        $item->delete(); // ✅ triggers audit logging
                });
            });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
