<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GeoLocation\BulkDestroyGeoLocation;
use App\Http\Requests\Admin\GeoLocation\DestroyGeoLocation;
use App\Http\Requests\Admin\GeoLocation\IndexGeoLocation;
use App\Http\Requests\Admin\GeoLocation\StoreGeoLocation;
use App\Http\Requests\Admin\GeoLocation\UpdateGeoLocation;
use App\Models\GeoLocation;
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

class GeoLocationsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexGeoLocation $request
     * @return array|Factory|View
     */
    public function index(IndexGeoLocation $request)
    {
        $id=auth()->guard('admin')->user()->id;
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(GeoLocation::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'location_name', 'address', 'geo_fence', 'latitude', 'longitude', 'status'],

            // set columns to searchIn
            ['id', 'location_name', 'address', 'status'],
            function($query)use ($id){
                if($id==1){
                    $query->get();
                }else{
                    $query->where('created_by',$id);
                }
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

        return view('admin.geo-location.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.geo-location.create');

        return view('admin.geo-location.create',[]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreGeoLocation $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreGeoLocation $request)
    {
        $sanitized = $request->getSanitized();
        $id = auth()->guard('admin')->user()->id;
        $sanitized['geo_fence'] = (isset($sanitized['geo_fence']) && $sanitized['geo_fence'] !== '') ? $sanitized['geo_fence'] : "0";
        $sanitized['created_by'] = $id;
        $geoLocation = GeoLocation::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/geo-locations/'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/geo-locations/');
    }

    /**
     * Display the specified resource.
     *
     * @param GeoLocation $geoLocation
     * @throws AuthorizationException
     * @return void
     */
    public function show(GeoLocation $geoLocation)
    {
        $this->authorize('admin.geo-location.show', $geoLocation);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param GeoLocation $geoLocation
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(GeoLocation $geoLocation)
    {
        // $this->authorize('admin.geo-location.edit', $geoLocation);


        return view('admin.geo-location.edit', [
            'geoLocation' => $geoLocation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateGeoLocation $request
     * @param GeoLocation $geoLocation
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateGeoLocation $request, GeoLocation $geoLocation)
    {
        $id = auth()->guard('admin')->user()->id;
        $sanitized = $request->getSanitized();
        $sanitized['created_by'] = $id;
        $geoLocation->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/geo-locations'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/geo-locations');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyGeoLocation $request
     * @param GeoLocation $geoLocation
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyGeoLocation $request, GeoLocation $geoLocation)
    {
        $geoLocation->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyGeoLocation $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyGeoLocation $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    GeoLocation::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
