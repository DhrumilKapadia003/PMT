<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VendorSetPricing\BulkDestroyVendorSetPricing;
use App\Http\Requests\Admin\VendorSetPricing\DestroyVendorSetPricing;
use App\Http\Requests\Admin\VendorSetPricing\IndexVendorSetPricing;
use App\Http\Requests\Admin\VendorSetPricing\StoreVendorSetPricing;
use App\Http\Requests\Admin\VendorSetPricing\UpdateVendorSetPricing;
use App\Models\VendorSetPricing;
use App\Models\Provider;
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

class VendorSetPricingController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVendorSetPricing $request
     * @return array|Factory|View
     */
    public function index(IndexVendorSetPricing $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(VendorSetPricing::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'provider_id', 'created_by', 'city', 'service_id', 'price_type', 'from', 'to', 'price', 'base_price', 'visit_price', 'price_per_mile', 'fixed_price', 'status'],

            // set columns to searchIn
            ['id', 'city', 'price_type', 'from', 'to', 'price', 'base_price', 'visit_price', 'price_per_mile', 'fixed_price'],

            function ($query) {
                $query->where('vendor_id', NULL);
                $query->where('special_assistant_id', NULL);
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

        return view('admin.vendor-set-pricing.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.vendor-set-pricing.create');

        return view('admin.vendor-set-pricing.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVendorSetPricing $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreVendorSetPricing $request)
    {
        $sanitized = $request->getSanitized();
        // dd($sanitized);
        $providerId = $sanitized['provider_id'];

        $vendorSetPricing = VendorSetPricing::where('provider_id', $providerId)->first();

        if ($vendorSetPricing) {
            $vendorSetPricing->update($sanitized);
        } else {
            $vendorSetPricing = VendorSetPricing::create($sanitized);
        }

        if ($request->ajax()) {
            return [
                'redirect' => url()->previous(),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect()->back();
    }


    /**
     * Display the specified resource.
     *
     * @param VendorSetPricing $vendorSetPricing
     * @throws AuthorizationException
     * @return void
     */
    public function show(VendorSetPricing $vendorSetPricing)
    {
        $this->authorize('admin.vendor-set-pricing.show', $vendorSetPricing);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param VendorSetPricing $vendorSetPricing
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(VendorSetPricing $vendorSetPricing)
    {
        $this->authorize('admin.vendor-set-pricing.edit', $vendorSetPricing);


        return view('admin.vendor-set-pricing.edit', [
            'vendorSetPricing' => $vendorSetPricing,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVendorSetPricing $request
     * @param VendorSetPricing $vendorSetPricing
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateVendorSetPricing $request, VendorSetPricing $vendorSetPricing)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values VendorSetPricing
        $vendorSetPricing->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vendor-set-pricings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vendor-set-pricings');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVendorSetPricing $request
     * @param VendorSetPricing $vendorSetPricing
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyVendorSetPricing $request, VendorSetPricing $vendorSetPricing)
    {
        $vendorSetPricing->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVendorSetPricing $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVendorSetPricing $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    VendorSetPricing::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
