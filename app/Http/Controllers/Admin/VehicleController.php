<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Http\Requests\Admin\Vehicle\BulkDestroyVehicle;
use App\Http\Requests\Admin\Vehicle\DestroyVehicle;
use App\Http\Requests\Admin\Vehicle\IndexVehicle;
use App\Http\Requests\Admin\Vehicle\StoreVehicle;
use App\Http\Requests\Admin\Vehicle\UpdateVehicle;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\VehicleProof;
use App\Models\GeoLocation;
use App\Models\Vendor;
use App\Models\Provider;
use App\Models\ServiceCategory;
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
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexVehicle $request
     * @return array|Factory|View
     */
    public function index(IndexVehicle $request)
    {
        $id = auth()->guard('admin')->user()->id;
        $is_archive = $request->query('is_archive');

        $provider = Provider::where('admin_id', $id)->first();

        $data = AdminListing::create(Vehicle::class)
            ->processRequestAndGet(
                $request,
                ['id', 'category_id', 'name', 'service_id', 'transport_capacity', 'service_capacity', 'status', 'vendors_id', 'active_time', 'license_plate_number', 'license_expiry_date', 'garaging_site', 'service_category_id', 'provider_id', 'driver_id', 'service_category_ids','service_id'],
                ['id', 'name', 'transport_capacity'],
                function ($query) use ($provider, $id, $is_archive) {
                    $query->with('service');

                    // Only apply provider filter if user is not admin (id != 1) AND provider exists
                    if ($id != 1 && $provider) {
                        $query->where('provider_id', $provider->id);
                    }
                    // If user is not admin and no provider exists, return no results
                    elseif ($id != 1) {
                        $query->where('id', 0); // This will return no results
                    }

                    if ($is_archive == 'archive') {
                        $query->where('is_archive', 1);
                    } else {
                        $query->where('is_archive', 0);
                    }
                }
            );

        $data->each(function ($vehicle) {
            $serviceCategoryIds = explode(',', $vehicle->service_id);

            $vehicle->service_categories = Service::whereIn('id', $serviceCategoryIds)
                ->pluck('service_name')
                ->toArray();

            $vehicle->service_categories_string = implode(', ', $vehicle->service_categories);
        });

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.vehicle.index', ['data' => $data]);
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
        // $userId = Auth::id();
        // dd($id);
        if ($id == 1) {
            $provider = Provider::all();
            $providers = Provider::all();
        } else {
            $provider = Provider::where('admin_id', $id)->first();
            $providers = Provider::where('admin_id', $id)->get();
        }

        // dd($providers);


        // $servicecategories=ServiceCategory::all();
        // if ($id == 1) {
        $servicecategories = ServiceCategory::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        // }
        $vendors = Vendor::all();
        $this->authorize('admin.vehicle.create');
        $categories = DB::table('vehicle_category')->where('status', 1)->get();
        // $services = DB::table('services')->where('status', 1)->get();
        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $services = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        }else {
            $services = Service::where('status', 1)->get();
        }
        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }

        return view('admin.vehicle.create', [
            'categories' => $categories,
            'services' => $services,
            'vendors' => $vendors,
            'providers' => $providers,
            'providerid' => $id == 1 ? null : optional($provider)->id,
            'geo_locations' => $geo_locations
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreVehicle $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreVehicle $request)
    {
        $id = auth()->guard('admin')->user()->id;
        // dd($request->all());
        $serviceIds = [];
        $serviceCapacities = [];


        foreach ($request->vehicles as $vehicleData) {
            $service = Service::find($vehicleData['service_id']);
            if (!$service) {
                return redirect()->back()->withErrors('Invalid service ID');
            }
            $serviceIds[] = $vehicleData['service_id'];
            $serviceCapacities[] = $vehicleData['service_capacity'];
        }

        // Sanitize request data
        $sanitized = $request->validated();


        // Store all service IDs as comma-separated string in service_id
        $sanitized['service_id'] = implode(',', $serviceIds);
        $sanitized['service_capacity'] = implode(',', $serviceCapacities);
        // dd($sanitized['service_capacity']);

        // Encrypt password if it's provided
        if (!empty($request->password)) {
            $sanitized['password'] = bcrypt($request->password);
        }

        $sanitized['garaging_site'] = $request->garaging_site;

        // $sanitized['license_expiry_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $sanitized['license_expiry_date'])->format('Y-m-d');
        $license_expiry_date = $sanitized['license_expiry_date'] ?? null;

        if ($license_expiry_date) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $license_expiry_date)) {
                $parts = explode('/', $license_expiry_date);
                if ((int)$parts[0] > 12) {
                    $sanitized['license_expiry_date'] = Carbon::createFromFormat('d/m/Y', $license_expiry_date)->format('Y-m-d');
                } else {
                    $sanitized['license_expiry_date'] = Carbon::createFromFormat('m/d/Y', $license_expiry_date)->format('Y-m-d');
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $license_expiry_date)) {
                // Already in correct format
                $sanitized['license_expiry_date'] = $license_expiry_date;
            } else {
                $sanitized['license_expiry_date'] = null;
            }
        }

        $sanitized['created_by'] = $id;
        // dd($sanitized);
        // Create vehicle record
        $vehicle = Vehicle::create($sanitized);

        // dd("sdf");

        if ($request->ajax()) {
            return ['redirect' => url('admin/vehicles'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/vehicles');
    }



    /**
     * Display the specified resource.
     *
     * @param Vehicle $vehicle
     * @throws AuthorizationException
     * @return void
     */
    public function show(Vehicle $vehicle)
    {
        // dd($vehicle);

        $this->authorize('admin.vehicle.show', $vehicle);

        $id = $vehicle->id;
        $data = $vehicle;

        $serviceIds = explode(',', $vehicle->service_id); // Keeps duplicates

        $allServices = Service::whereIn('id', $serviceIds)->get()->keyBy('id');

        // Map IDs to names, preserving duplicates
        $serviceNames = array_map(function ($id) use ($allServices) {
            return $allServices[$id]->service_name ?? '-';
        }, $serviceIds);

        $serviceString = implode(',', $serviceNames);


        // dd($serviceIds,$services);
        // dd($services);

        // Fetch uploaded media from the 'avatar' collection (adjust if needed)
        $vehicleMedia = $vehicle->getMedia('image')->map(function (Media $media) {
            return [
                'url' => $media->getFullUrl(),
                'mime_type' => $media->mime_type,
                'name' => $media->file_name,
            ];
        });

        // Fetch media from related VehicleProofs
        $vehicleProofs = VehicleProof::where('vehicle_id', $vehicle->id)->get();

        $vehicleProofMedia = $vehicleProofs->flatMap(function ($proof) {
            return $proof->getMedia('image')->map(function ($media) {
                return [
                    'url' => $media->getFullUrl(),
                    'mime_type' => $media->mime_type,
                    'name' => $media->file_name,
                ];
            });
        });

        // Merge both collections
        $mediaFiles = $vehicleMedia->merge($vehicleProofMedia)->values();

        return view('admin.vehicle.show', compact(
            'vehicle',
            'id',
            'data',
            'mediaFiles',
            'serviceString'
        ));
    }

    public function approve(Vehicle $vehicle)
    {

        // dd($vehicle);
        $userId = auth()->user()->id;

        // Remove user ID from reject_vendor_id if it exists
        if (in_array($userId, explode(',', $vehicle->reject_vendor_id))) {
            $rejects = explode(',', $vehicle->reject_vendor_id);
            $rejects = array_diff($rejects, [$userId]); // Remove user ID
            $vehicle->reject_vendor_id = implode(',', $rejects);
        }

        // Update the approve_vendor_id column
        $existingApprovals = $vehicle->approve_vendor_id;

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
        $vehicle->approve_vendor_id = $updatedApprovals;
        $vehicle->save();

        return redirect()->back()->with('success', 'Provider approved successfully.');
    }

    public function reject(Vehicle $vehicle)
    {
        $userId = auth()->user()->id;

        // Remove user ID from approve_vendor_id if it exists
        if (in_array($userId, explode(',', $vehicle->approve_vendor_id))) {
            $approvals = explode(',', $vehicle->approve_vendor_id);
            $approvals = array_diff($approvals, [$userId]); // Remove user ID
            $vehicle->approve_vendor_id = implode(',', $approvals);
        }

        // Update the reject_vendor_id column
        $existingRejections = $vehicle->reject_vendor_id;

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
        $vehicle->reject_vendor_id = $updatedRejections;
        $vehicle->save();

        return redirect()->back()->with('success', 'Provider rejected successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Vehicle $vehicle
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Vehicle $vehicle)
    {
        // dd($vehicle);
        $id = auth()->guard('admin')->user()->id;

        // Get provider and providers based on admin id
        if ($id == 1) {
            $provider = Provider::all();
            $providers = Provider::all();
        } else {
            $provider = Provider::where('admin_id', $id)->first();
            $providers = Provider::where('admin_id', $id)->get();
        }

        // Get service categories based on admin id
        // if ($id == 1) {
        $servicecategories = ServiceCategory::where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        // }
        // $services = DB::table('services')->where('status', 1)->get();
         $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $service_ids = $provider ? explode(',', $provider->provider_selected_services) : [];
            $services = Service::whereIn('id', $service_ids)->where('status', 1)->get();
        }else {
            $services = Service::where('status', 1)->get();
        }


        // Get vendors
        $vendors = Vendor::all();

        // Get categories
        $categories = DB::table('vehicle_category')->where('status', 1)->get();
        if ($id == 1) {
            $geo_locations = GeoLocation::where('status', 1)->get();
        } else {
            $geo_locations = GeoLocation::where('created_by', $id)->where('status', 1)->get();
        }

        // dd($vehicle);

        // Authorization check
        // $this->authorize('admin.vehicle.edit', $vehicle);

        // Pass the data to the view
        return view('admin.vehicle.edit', [
            'vehicle' => $vehicle,
            'categories' => $categories,
            'vendors' => $vendors,
            'servicecategories' => $servicecategories,
            'services' => $services,
            'providers' => $providers,
            'providerid' => $id == 1 ? $provider : $provider->id,
            'geo_locations' => $geo_locations,
            'garaging_site' => $vehicle->garaging_site ?? null,
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param UpdateVehicle $request
     * @param Vehicle $vehicle
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateVehicle $request, Vehicle $vehicle)
    {
        // dd($request->all());
        $categoryIds = [];
        $serviceCapacities = [];
        $serviceIds = [];

        // $vehiclesData = $request->input('vehicles');
        $vehiclesData = $request->input('vehicles', []);
        // dd($vehiclesData);


        foreach ($vehiclesData as $vehicleData) {
            $service = Service::find($vehicleData['service_id']);
            if (!$service) {
                return redirect()->back()->withErrors('Invalid service ID');
            }
            $serviceIds[] = $vehicleData['service_id'];
            $serviceCapacities[] = $vehicleData['service_capacity'];
        }


        // $categoryIdsString = implode(',', $categoryIds);
        // $serviceCapacitiesString = implode(',', $serviceCapacities);

        // Sanitize input
        $sanitized = $request->validated();
        $sanitized['service_id'] = implode(',', $serviceIds);
        // $sanitized['service_capacity'] = $request->service_capacity;
        $sanitized['service_capacity'] = implode(',', $serviceCapacities);


        // Update password only if provided
        if (isset($request->password)) {
            if ($request->filled('password')) {
                $sanitized['password'] = bcrypt($request->password);
            }
        }

        foreach (['license_expiry_date'] as $field) {
            if (!empty($sanitized[$field])) {
                try {
                    $newDate = \Carbon\Carbon::parse($sanitized[$field])->startOfDay();
                    $oldDate = optional($vehicle->{$field})->startOfDay();

                    if ($oldDate && $newDate->equalTo($oldDate)) {
                        $newDate->addDay(); // Only add if unchanged
                    }

                    $sanitized[$field] = $newDate->toDateString();
                } catch (\Exception $e) {
                    $sanitized[$field] = null;
                }
            }
        }

        // $sanitized['status'] = $request->has('status') ? 1 : 0;
        // dd($sanitized);

        // Update the vehicle record
        $vehicle->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/vehicles'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/vehicles');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyVehicle $request
     * @param Vehicle $vehicle
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyVehicle $request, Vehicle $vehicle)
    {
        $originalData = $vehicle->getOriginal();
        // $vehicle->delete();
        DB::table('vehicle')
            ->where('id', $vehicle->id)
            ->update(['is_archive' => 1, 'status' => 0]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'deleted',
            'auditable_type' => Vehicle::class,
            'auditable_id'   => $vehicle->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 1, 'status' => 0],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-vehicle-delete',
        ]);
        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyVehicle $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyVehicle $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // Vehicle::whereIn('id', $bulkChunk)->delete();
                    $ids = $bulkChunk->toArray();
                    $vehicles = \App\Models\Vehicle::whereIn('id', $ids)->get();
                    foreach ($vehicles as $vehicle) {
                        \OwenIt\Auditing\Models\Audit::create([
                            'user_id'        => auth('admin')->id(),
                            'event'          => 'deleted',
                            'auditable_type' => Vehicle::class,
                            'auditable_id'   => $vehicle->id,
                            'old_values'     => $vehicle->getOriginal(),
                            'new_values'     => ['is_archive' => 1, 'status' => 0],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-vehicle-bulk-delete',
                        ]);
                    }
                    DB::table('vehicle')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);
                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function unarchive(Vehicle $vehicle)
    {
        $originalData = $vehicle->getOriginal();
        DB::table('vehicle')
            ->where('id', $vehicle->id)
            ->update(['is_archive' => 0, 'status' => 1]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'restored',
            'auditable_type' => Vehicle::class,
            'auditable_id'   => $vehicle->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 0, 'status' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-vehicle-unarchive',
        ]);
        return redirect()->back();
    }
}
