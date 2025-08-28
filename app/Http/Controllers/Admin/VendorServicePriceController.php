<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VendorServicePrice\BulkDestroyVendorServicePrice;
use App\Http\Requests\Admin\VendorServicePrice\DestroyVendorServicePrice;
use App\Http\Requests\Admin\VendorServicePrice\IndexVendorServicePrice;
use App\Http\Requests\Admin\VendorServicePrice\StoreVendorServicePrice;
use App\Http\Requests\Admin\VendorServicePrice\UpdateVendorServicePrice;
use App\Models\VendorServicePrice;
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

class VendorServicePriceController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVendorServicePrice $request
     * @return array|Factory|View
     */
    public function index(IndexVendorServicePrice $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(VendorServicePrice::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'vendor_id', 'special_assistant_id', 'city_id', 'service_id', 'price_type', 'price', 'from', 'to'],

            // set columns to searchIn
            ['id', 'price_type']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.vendor-service-price.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.vendor-service-price.create');

        return view('admin.vendor-service-price.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVendorServicePrice $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreVendorServicePrice $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the VendorServicePrice
        $vendorServicePrice = VendorServicePrice::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/vendor-service-prices'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vendor-service-prices');
    }

    /**
     * Display the specified resource.
     *
     * @param VendorServicePrice $vendorServicePrice
     * @throws AuthorizationException
     * @return void
     */
    public function show(VendorServicePrice $vendorServicePrice)
    {
        $this->authorize('admin.vendor-service-price.show', $vendorServicePrice);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param VendorServicePrice $vendorServicePrice
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(VendorServicePrice $vendorServicePrice)
    {
        $this->authorize('admin.vendor-service-price.edit', $vendorServicePrice);


        return view('admin.vendor-service-price.edit', [
            'vendorServicePrice' => $vendorServicePrice,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVendorServicePrice $request
     * @param VendorServicePrice $vendorServicePrice
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateVendorServicePrice $request, VendorServicePrice $vendorServicePrice)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values VendorServicePrice
        $vendorServicePrice->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vendor-service-prices'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vendor-service-prices');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVendorServicePrice $request
     * @param VendorServicePrice $vendorServicePrice
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyVendorServicePrice $request, VendorServicePrice $vendorServicePrice)
    {
        $vendorServicePrice->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVendorServicePrice $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVendorServicePrice $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('vendorServicePrices')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
