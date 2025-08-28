<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Route\BulkDestroyRoute;
use App\Http\Requests\Admin\Route\DestroyRoute;
use App\Http\Requests\Admin\Route\IndexRoute;
use App\Http\Requests\Admin\Route\StoreRoute;
use App\Http\Requests\Admin\Route\UpdateRoute;
use App\Models\Route;
use App\Models\Driver;
// use App\Services\RoleService;
use App\Models\Assistant;
use App\Models\Vehicle;
use App\Models\Provider;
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

class RouteController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexRoute $request
     * @return array|Factory|View
     */
    public function index(IndexRoute $request)
    {
        $admin = auth()->guard('admin')->user();
        $userId = $admin->id;
        $is_archive = $request->query('is_archive');
        $provider = Provider::where('admin_id', $userId)->first();

        $data = AdminListing::create(Route::class)->processRequestAndGet(
            $request,
            ['id', 'name', 'driver_id', 'vehicle_id', 'provider_id', 'pincode', 'description', 'assistant_id', 'status', 'created_by', 'is_archive'],
            ['id', 'name', 'driver_id', 'vehicle_id', 'provider_id', 'pincode'],
            function ($query) use ($admin, $provider, $is_archive) {
                if (!$admin->hasRole('Administrator')) {
                    if ($provider) {
                        $query->where('provider_id', $provider->id);
                    } else {
                        $query->whereNull('provider_id');
                    }
                }

                if ($is_archive === 'archive') {
                    $query->where('is_archive', 1);
                } else {
                    $query->where('is_archive', 0);
                }
            }
        );

        $data->load(['driver', 'vehicle', 'provider']);

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return ['bulkItems' => $data->pluck('id')];
            }
            return ['data' => $data];
        }

        return view('admin.route.index', [
            'data' => $data,
            'user' => $admin,
        ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    // public function create()
    // {
    //     $id=auth()->guard('admin')->user()->id;

    //     if($id==1){
    //         // $providerid=Provider::get();
    //     }
    //     else{
    //         $providerid=Provider::where('admin_id',$id)->first();
    //     }

    //     if($id ==1){
    //         $vehicles=Vehicle::all();
    //     }
    //     else{

    //         $vehicles=Vehicle::where('provider_id',$providerid->id)->get();
    //     }

    //     if($id==1){
    //         $providers=Provider::all();
    //     }else{
    //         $providers=Provider::all();
    //     }

    //     if($id==1){
    //         $drivers=Driver::all();
    //     }else{

    //         $drivers=Driver::where('created_by',$id)->get();
    //     }

    //     if($id==1){
    //         $assstants=Assistant::all();
    //     }else{
    //         $assstants=Assistant::where('created_by',$id)->get();
    //     }

    //     $this->authorize('admin.route.create');

    //     return view('admin.route.create',['drivers'=>$drivers,'vehicles'=>$vehicles,'providers'=>$providers,'assistants'=>$assstants,'providerid'=>$providerid->id ?? $id]);
    // }

    public function create()
    {
        $id = auth()->guard('admin')->user()->id;
        $providerid = null;

        if ($id == 1) {
            // Super admin
            $vehicles = Vehicle::where('status', 1)->get();
            $providers = Provider::all();
            $drivers = Driver::where('employee_type', '0')->where('status', 1)->get();
            $assistants = Driver::whereIn('employee_type', ['0', '1'])->where('status', 1)->get();
        } else {
            $providerid = Provider::where('admin_id', $id)->first();

            if ($providerid) {
                $vehicles = Vehicle::where('provider_id', $providerid->id)->where('status', 1)->get();
            } else {
                $vehicles = collect();
            }

            $providers = Provider::all();
            $drivers = Driver::where('employee_type', '0')
                ->where('status', 1)
                ->where('created_by', $id)
                ->get();
            $assistants = Driver::whereIn('employee_type', ['0', '1'])
                ->where('status', 1)
                ->where('created_by', $id)
                ->get();
        }

        return view('admin.route.create', [
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'providers' => $providers,
            'assistants' => $assistants,
            'providerid' => $providerid->id ?? $id,
            'login_user' => $id,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreRoute $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreRoute $request)
    {
        $id = auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();

        $sanitized['created_by'] = $id;

        if ($id == 1) {
            $sanitized['provider_id'] = $id;
        }

        $sanitized['provider_id'] = $request->provider_id;

        // dd($sanitized,$request->all());
        // dd($sanitized);
        $route = Route::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/routes'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/routes');
    }

    /**
     * Display the specified resource.
     *
     * @param Route $route
     * @throws AuthorizationException
     * @return void
     */
    public function show(Route $route)
    {
        $this->authorize('admin.route.show', $route);
        // dd($route);
        return view('admin.route.show', compact('route'));


        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Route $route
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Route $route)
    {
        $id = auth()->guard('admin')->user()->id;
        if ($id == 1) {
            $provider = Provider::all();
        }
        $providerid = Provider::where('admin_id', $id)->first();
        // $this->authorize('admin.route.edit', $route);

        $vehicles = Vehicle::where('status', 1)->get();
        $providers = Provider::all();

        if ($id == 1) {
            $drivers = Driver::where('employee_type', '0')->where('status', 1)->get();
            $assistants = Driver::whereIn('employee_type', ['0', '1'])->where('status', 1)->get();
        } else {
            $drivers = Driver::where('employee_type', '0')->where('status', 1)->where('created_by', $id)->get();
            $assistants = Driver::whereIn('employee_type', ['0', '1'])
                ->where('status', 1)
                ->where('created_by', $id)
                ->get();
        }

        // $assstants = Driver::whereIn('employee_type', ['0', '1'])->where('status', 1)->get();

        return view('admin.route.edit', [
            'route' => $route,
            'drivers' => $drivers,
            'vehicles' => $vehicles,
            'providers' => $providers,
            'assistants' => $assistants,
            'providerid' => $id == 1 ? $provider : $providerid->id,
            'login_user' => $id
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateRoute $request
     * @param Route $route
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateRoute $request, Route $route)
    {
        $id = auth()->guard('admin')->user()->id;
        // Sanitize input
        $sanitized = $request->getSanitized();
        // $sanitized['created_by']=$id;
        // Update changed values Route
        if (!isset($request->assistant_id)) {
            $sanitized['assistant_id'] = null;
        }
        $route->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/routes'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/routes');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyRoute $request
     * @param Route $route
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyRoute $request, Route $route)
    {
        $originalData = $route->getOriginal();

        // $route->delete();
        DB::table('route')
            ->where('id', $route->id)
            ->update(['is_archive' => 1, 'status' => 0]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'deleted',
            'auditable_type' => Route::class,
            'auditable_id'   => $route->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 1, 'status' => 0],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-route-delete',
        ]);
        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyRoute $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyRoute $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    // DB::table('route')->whereIn('id', $bulkChunk)
                    //     ->update([
                    //         'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    //     ]);
                    $ids = $bulkChunk->toArray();
                    $routes = Route::whereIn('id', $ids)->get();
                    foreach ($routes as $route) {
                        \OwenIt\Auditing\Models\Audit::create([
                            'user_id'        => auth('admin')->id(),
                            'event'          => 'deleted',
                            'auditable_type' => Route::class,
                            'auditable_id'   => $route->id,
                            'old_values'     => $route->getOriginal(),
                            'new_values'     => ['is_archive' => 1, 'status' => 0],
                            'url'            => request()->fullUrl(),
                            'ip_address'     => request()->ip(),
                            'user_agent'     => request()->userAgent(),
                            'tags'           => 'manual-route-bulk-delete',
                        ]);
                    }
                    DB::table('route')->whereIn('id', $ids)->update(['is_archive' => 1, 'status' => 0]);
                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    public function provideriwisedata($providerid)
    {

        $id = auth()->guard('admin')->user()->id;

        $provider = Provider::where('id', $providerid)->first();

        if ($id == 1) {
            $driver = Driver::where('employee_type', '0')->where('status', 1)->where('provider_id', $provider->id)->get();


            $assistant = Driver::whereIn('employee_type', ['0', '1'])->where('provider_id', $provider->id) //->where('created_by',$id)
                ->where('status', 1)->get();
        } else {

            $driver = Driver::where('employee_type', '0')->where('provider_id', $provider->id)->where('status', 1)->get();

            $assistant = Driver::whereIn('employee_type', ['0', '1'])->where('provider_id', $provider->id)->where('status', 1)->get();
        }

        $vehicle = Vehicle::where('provider_id', $providerid)->where('status', 1)->get();


        //dd($provider,$driver,);

        return response()->json([
            'drivers' => $driver ?? [],
            'assistants' => $assistant ?? [],
            'vehicles' => $vehicle ?? []
        ]);
    }

    public function providerieditwisedata1($routeid, $providerid)
    {
        $provider = Provider::where('id', $providerid)->first();
        $route = Route::where('id', $routeid)->first();

        // dd($route);

        // $driver = Driver::where('employee_type', '0')->where('created_by', $provider->admin_id)->where('status', 1)->get();

        // $assistant = Driver::whereIn('employee_type', ['0', '1'])->where('created_by', $provider->admin_id)->where('status', 1)->get();
        $driver = Driver::where('employee_type', '0')->where('provider_id', $provider->id)->where('status', 1)->get();

        $assistant = Driver::whereIn('employee_type', ['0', '1'])->where('provider_id', $provider->id)->where('status', 1)->get();

        $vehicle = Vehicle::where('provider_id', $providerid)->where('status', 1)->get();

        return response()->json([
            'route' => $route ?? [],
            'drivers' => $driver ?? [],
            'assistants' => $assistant ?? [],
            'vehicles' => $vehicle ?? []
        ]);
    }

    public function approve(Route $route)
    {

        // dd($route);
        $userId = auth()->user()->id;

        // Remove user ID from reject_vendor_id if it exists
        if (in_array($userId, explode(',', $route->reject_vendor_id))) {
            $rejects = explode(',', $route->reject_vendor_id);
            $rejects = array_diff($rejects, [$userId]); // Remove user ID
            $route->reject_vendor_id = implode(',', $rejects);
        }

        // Update the approve_vendor_id column
        $existingApprovals = $route->approve_vendor_id;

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
        $route->approve_vendor_id = $updatedApprovals;
        $route->save();

        return redirect()->back()->with('success', 'Provider approved successfully.');
    }

    public function reject(Route $route)
    {
        $userId = auth()->user()->id;

        // Remove user ID from approve_vendor_id if it exists
        if (in_array($userId, explode(',', $route->approve_vendor_id))) {
            $approvals = explode(',', $route->approve_vendor_id);
            $approvals = array_diff($approvals, [$userId]); // Remove user ID
            $route->approve_vendor_id = implode(',', $approvals);
        }

        // Update the reject_vendor_id column
        $existingRejections = $route->reject_vendor_id;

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
        $route->reject_vendor_id = $updatedRejections;
        $route->save();

        return redirect()->back()->with('success', 'Provider rejected successfully.');
    }
    public function unarchive(Route $route)
    {
        $originalData = $route->getOriginal();

        DB::table('route')
            ->where('id', $route->id)
            ->update(['is_archive' => 0, 'status' => 1]);
        \OwenIt\Auditing\Models\Audit::create([
            'user_id'        => auth('admin')->id(),
            'event'          => 'restored',
            'auditable_type' => Route::class,
            'auditable_id'   => $route->id,
            'old_values'     => $originalData,
            'new_values'     => ['is_archive' => 0, 'status' => 1],
            'url'            => request()->fullUrl(),
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'tags'           => 'manual-route-unarchive',
        ]);

        return redirect()->back();
    }

    public function checkActiveJobs($id)
    {
        $activeJob = \App\Models\Job::where('route_id', $id)
            ->where('status', '!=', 8)
            ->exists();

            // dd($activeJob);

        return response()->json(['active' => $activeJob]);
    }
}
