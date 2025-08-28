<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VehicleLocation\BulkDestroyVehicleLocation;
use App\Http\Requests\Admin\VehicleLocation\DestroyVehicleLocation;
use App\Http\Requests\Admin\VehicleLocation\IndexVehicleLocation;
use App\Http\Requests\Admin\VehicleLocation\StoreVehicleLocation;
use App\Http\Requests\Admin\VehicleLocation\UpdateVehicleLocation;
use Illuminate\Http\Request;
use App\Models\VehicleLocation;
use App\Models\Vehicle;
use App\Models\Job;
use App\Models\Route;
use App\Models\Vendor;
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

class VehicleLocationsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVehicleLocation $request
     * @return array|Factory|View
     */
    // public function index(IndexVehicleLocation $request)
    // {
    //     // create and AdminListing instance for a specific model and
    //     $data = AdminListing::create(VehicleLocation::class)->processRequestAndGet(
    //         // pass the request with params
    //         $request,

    //         // set columns to query
    //         ['id', 'vehicle_id', 'latitude', 'longitude'],

    //         // set columns to searchIn
    //         ['id', 'latitude', 'longitude']
    //     );

    //     if ($request->ajax()) {
    //         if ($request->has('bulk')) {
    //             return [
    //                 'bulkItems' => $data->pluck('id')
    //             ];
    //         }
    //         return ['data' => $data];
    //     }

    //     return view('admin.vehicle-location.index', ['data' => $data]);
    // }

    public function index(Request $request)
    {
        $admin = auth()->user()->hasRole('Administrator');
        $provider = auth()->user()->hasRole('Provider');
        $vendor = auth()->user()->hasRole('Vendor');

        // Fetch accessible vehicle IDs
        if ($provider) {
            $id = auth()->guard('admin')->user()->id;
            $vehicles = Vehicle::where('created_by', $id)->get();
            $vehicleIds = $vehicles->pluck('id');
        } elseif ($vendor) {
            $user_id = auth()->guard('admin')->user()->id;
            $vendorRecord = Vendor::where('admin_id', $user_id)->first();
            $vendor_id = $vendorRecord ? $vendorRecord->id : $user_id;

            $route_ids = Job::where('vendor_id', $vendor_id)
                ->whereIn('status', [2, 3, 5, 6, 10])
                ->pluck('route_id');

            $vehicleIds = Route::whereIn('id', $route_ids)->pluck('vehicle_id');
            $vehicles = Vehicle::whereIn('id', $vehicleIds)->get();
        } else {
            $id = auth()->guard('admin')->user()->id;
            $vehicles = Vehicle::where('created_by', $id)->get();
            $vehicleIds = $vehicles->pluck('id');
        }
        
        $map_vehicles = DB::table('vehicle')
            ->select(
                'id as vehicle_id',
                'license_plate_number',
                'model',
                'latitude',
                'longitude',
                DB::raw("
                    CASE
                        WHEN EXISTS (
                            SELECT 1
                            FROM route r
                            JOIN jobs  j ON j.route_id = r.id
                            WHERE r.vehicle_id = vehicle.id
                            AND j.status = 3
                        )
                        THEN 'green'
                        ELSE 'black'
                    END as vehicle_status
                ")
            )
            ->whereIn('id', $vehicleIds)
            ->get();
        
        if ($request->ajax()) {
            return ['data' => $vehicles, 'map_vehicles' => $map_vehicles];
        }

        return view('admin.vehicle-location.index', [
            'data' => $vehicles,
            'map_vehicles' => $map_vehicles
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
        $this->authorize('admin.vehicle-location.create');

        return view('admin.vehicle-location.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVehicleLocation $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreVehicleLocation $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the VehicleLocation
        $vehicleLocation = VehicleLocation::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/vehicle-locations'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vehicle-locations');
    }

    /**
     * Display the specified resource.
     *
     * @param VehicleLocation $vehicleLocation
     * @throws AuthorizationException
     * @return void
     */
    public function show(VehicleLocation $vehicleLocation)
    {
        $this->authorize('admin.vehicle-location.show', $vehicleLocation);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param VehicleLocation $vehicleLocation
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(VehicleLocation $vehicleLocation)
    {
        $this->authorize('admin.vehicle-location.edit', $vehicleLocation);


        return view('admin.vehicle-location.edit', [
            'vehicleLocation' => $vehicleLocation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVehicleLocation $request
     * @param VehicleLocation $vehicleLocation
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateVehicleLocation $request, VehicleLocation $vehicleLocation)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values VehicleLocation
        $vehicleLocation->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vehicle-locations'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vehicle-locations');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVehicleLocation $request
     * @param VehicleLocation $vehicleLocation
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyVehicleLocation $request, VehicleLocation $vehicleLocation)
    {
        $vehicleLocation->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVehicleLocation $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVehicleLocation $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    VehicleLocation::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
