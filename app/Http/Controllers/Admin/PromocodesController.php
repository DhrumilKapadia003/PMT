<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Promocode\BulkDestroyPromocode;
use App\Http\Requests\Admin\Promocode\DestroyPromocode;
use App\Http\Requests\Admin\Promocode\IndexPromocode;
use App\Http\Requests\Admin\Promocode\StorePromocode;
use App\Http\Requests\Admin\Promocode\UpdatePromocode;
use App\Models\Promocode;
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

class PromocodesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexPromocode $request
     * @return array|Factory|View
     */
    public function index(IndexPromocode $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Promocode::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'coupon_code', 'discount', 'discount_type', 'validity', 'activation_date', 'expiry_date', 'usage_limit', 'status'],

            // set columns to searchIn
            ['id', 'coupon_code', 'description']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.promocode.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.promocode.create');

        return view('admin.promocode.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StorePromocode $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StorePromocode $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['discount_type'] = 1;
        $sanitized['validity'] = 1;
        // Store the Promocode
        $promocode = Promocode::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/promocodes'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/promocodes');
    }

    /**
     * Display the specified resource.
     *
     * @param Promocode $promocode
     * @throws AuthorizationException
     * @return void
     */
    public function show(Promocode $promocode)
    {
        $this->authorize('admin.promocode.show', $promocode);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Promocode $promocode
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Promocode $promocode)
    {
        $this->authorize('admin.promocode.edit', $promocode);


        return view('admin.promocode.edit', [
            'promocode' => $promocode,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePromocode $request
     * @param Promocode $promocode
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdatePromocode $request, Promocode $promocode)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values Promocode
        $promocode->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/promocodes'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/promocodes');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyPromocode $request
     * @param Promocode $promocode
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyPromocode $request, Promocode $promocode)
    {
        $promocode->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyPromocode $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyPromocode $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Promocode::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
