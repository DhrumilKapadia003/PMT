<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VendorPricing\BulkDestroyVendorPricing;
use App\Http\Requests\Admin\VendorPricing\DestroyVendorPricing;
use App\Http\Requests\Admin\VendorPricing\IndexVendorPricing;
use App\Http\Requests\Admin\VendorPricing\StoreVendorPricing;
use App\Http\Requests\Admin\VendorPricing\UpdateVendorPricing;
use App\Models\VendorPricing;
use App\Models\Service;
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

class VendorPricingController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVendorPricing $request
     * @return array|Factory|View
     */
    public function index(IndexVendorPricing $request,$id)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(VendorPricing::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'vendor_id','service_id', 'price'],

            // set columns to searchIn
            ['id', 'price'],

            function ($query) use ($id) {
                $query->where('vendor_id',$id)->get();
            }
        );

        $data->load('service');

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.vendor-pricing.index', ['data' => $data,'id'=>$id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        $services=Service::all();

        $this->authorize('admin.vendor-pricing.create');

        return view('admin.vendor-pricing.create',['id'=>$id,'services'=>$services]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVendorPricing $request
     * @return array|RedirectResponse|Redirector
     */
    public function store($id,StoreVendorPricing $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['vendor_id']=$id;
        // Store the VendorPricing
        $vendorPricing = VendorPricing::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/vendors/'.$id.'/vendor-pricings'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vendors/'.$id.'/vendor-pricings');
    }

    /**
     * Display the specified resource.
     *
     * @param VendorPricing $vendorPricing
     * @throws AuthorizationException
     * @return void
     */
    public function show(VendorPricing $vendorPricing)
    {
        $this->authorize('admin.vendor-pricing.show', $vendorPricing);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param VendorPricing $vendorPricing
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id,VendorPricing $vendorPricing)
    {
        $services=Service::all();
        $this->authorize('admin.vendor-pricing.edit', $vendorPricing);


        return view('admin.vendor-pricing.edit', [
            'vendorPricing' => $vendorPricing,
            'id'=>$id,
            'services'=>$services
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVendorPricing $request
     * @param VendorPricing $vendorPricing
     * @return array|RedirectResponse|Redirector
     */
    public function update($id,UpdateVendorPricing $request, VendorPricing $vendorPricing)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['vendor_id']=$id;

        // Update changed values VendorPricing
        $vendorPricing->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vendors/'.$id.'/vendor-pricings'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vendors/'.$id.'/vendor-pricings');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVendorPricing $request
     * @param VendorPricing $vendorPricing
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id,DestroyVendorPricing $request, VendorPricing $vendorPricing)
    {
        $vendorPricing->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVendorPricing $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy($id,BulkDestroyVendorPricing $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('vendorPricings')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
