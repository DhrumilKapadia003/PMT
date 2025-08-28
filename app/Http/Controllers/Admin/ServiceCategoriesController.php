<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceCategory\BulkDestroyServiceCategory;
use App\Http\Requests\Admin\ServiceCategory\DestroyServiceCategory;
use App\Http\Requests\Admin\ServiceCategory\IndexServiceCategory;
use App\Http\Requests\Admin\ServiceCategory\StoreServiceCategory;
use App\Http\Requests\Admin\ServiceCategory\UpdateServiceCategory;
use App\Models\Provider;
use App\Models\ServiceCategory;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceCategoriesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexServiceCategory $request
     * @return array|Factory|View
     */
    public function index(IndexServiceCategory $request)
    {
        $id= auth()->guard('admin')->user()->id;
        $admin = auth()->guard('admin')->user();
        $id = $admin->id;
        $role = $admin->roles->first();
        $dateRange = $request->query('date_range');
        $status = $request->query('status');
        $selectedCategoryIds = [];
        // create and AdminListing instance for a specific model and
        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = \App\Models\Provider::where('admin_id', $id)->first();
            if ($provider && $provider->provider_selected_service_categories) {
                $selectedCategoryIds = explode(',', $provider->provider_selected_service_categories);
            }
        }

        if ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = \App\Models\Vendor::where('admin_id', $id)->first();
            if ($vendor && $vendor->vendor_selected_service_categories) {
                $selectedCategoryIds = explode(',', $vendor->vendor_selected_service_categories);
            }
        }
        $data = AdminListing::create(ServiceCategory::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'service_category_id', 'category_name', 'category_name_french', 'category_name_spanish', 'category_name_swati', 'category_type', 'level_type', 'level_amount', 'priority', 'status','created_by'],

            // set columns to searchIn
            ['id', 'category_name', 'category_name_french', 'category_name_spanish', 'category_name_swati'],

            function($query) use($id,$dateRange,$status,$selectedCategoryIds,$role){
                // if($id==1){
                    $query->get();
                // }
                // else{
                //     $query->where('created_by',$id);
                // }
                if (($role->name === 'Provider' && $role->id == 2) || ($role->name === 'Vendor' && $role->id == 3)) {
                    if ($selectedCategoryIds !== null) {
                        if (count($selectedCategoryIds) > 0) {
                            $query->whereIn('id', $selectedCategoryIds);
                        } else {
                            $query->whereRaw('1=0'); // No categories to show
                        }
                    }
                }
                
                if ($dateRange) {
                    [$startDate, $endDate] = explode(' to ', $dateRange);
                    $startDate = \Carbon\Carbon::parse($startDate)->startOfDay();
                    $endDate = \Carbon\Carbon::parse($endDate)->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
                if($status != ''){
                    $query->where('status',$status);
                }

            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return [
                'data' => $data,
                'noData' => $data->isEmpty(),
                'role' => $role->name,
            ];
        }

        return view('admin.service-category.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.service-category.create');

        return view('admin.service-category.create',['categorytypes'=>ServiceCategory::getcategorytype()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreServiceCategory $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreServiceCategory $request)
    {
        $id= auth()->guard('admin')->user()->id;
        // dd($request->all());
        // Sanitize input
        $sanitized = $request->getSanitized();
        $sanitized['created_by']=$id;
        // dd($sanitized);
        // Store the ServiceCategory
        $serviceCategory = ServiceCategory::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/service-categories'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/service-categories');
    }

    /**
     * Display the specified resource.
     *
     * @param ServiceCategory $serviceCategory
     * @throws AuthorizationException
     * @return void
     */
    public function show(ServiceCategory $serviceCategory)
    {
        $this->authorize('admin.service-category.show', $serviceCategory);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param ServiceCategory $serviceCategory
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(ServiceCategory $serviceCategory)
    {

        // $this->authorize('admin.service-category.edit', $serviceCategory);

        return view('admin.service-category.edit', [
            'serviceCategory' => $serviceCategory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateServiceCategory $request
     * @param ServiceCategory $serviceCategory
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateServiceCategory $request, ServiceCategory $serviceCategory)
    {
        // dd($request->all());
        // Sanitize input
        $sanitized = $request->getSanitized();

        // dd('called',$sanitized);
        // Update changed values ServiceCategory
        $serviceCategory->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/service-categories'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/service-categories');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyServiceCategory $request
     * @param ServiceCategory $serviceCategory
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyServiceCategory $request, ServiceCategory $serviceCategory)
    {
        // Initialize an empty array to store the names of associated tables
        $associatedTables = [];

        // Check if the service category is associated with any vehicles
        if (\Schema::hasTable('vehicle')) {
            $associatedVehicles = \DB::table('vehicle')->where('service_category_id', $serviceCategory->id)->exists();
            if ($associatedVehicles) {
                $associatedTables[] = 'vehicles';
            }
        }

        // Check if the service category is associated with any jobs
        if (\Schema::hasTable('jobs')) {
            $associatedJobs = \DB::table('jobs')->where('category_id', $serviceCategory->id)->exists();
            if ($associatedJobs) {
                $associatedTables[] = 'jobs';
            }
        }

        // If there are any associated tables, construct the message
        if (!empty($associatedTables)) {
            $message = 'The service category cannot be deleted because it is associated with the following data: ' . implode(' and ', $associatedTables);

            if ($request->ajax()) {
                return response(['message' => $message], 400);
            }

            return redirect()->back()->with('error', $message);
        }

        // Delete dependent rows in `jobs` table if it exists
        if (\Schema::hasTable('jobs')) {
            \DB::table('jobs')->where('category_id', $serviceCategory->id)->delete();
        }

        // Proceed to delete the service category
        $serviceCategory->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }




    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyServiceCategory $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyServiceCategory $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    ServiceCategory::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function serviceCategoryAll(){
        $data = ServiceCategory::all();
        return response(['data' => $data]);
    }
    public function getSelectedServiceCategoryIds()
    {
        $user = auth()->user();
        $role = $user->roles->first();

        if ($role->name === 'Provider' && $role->id == 2) {
            $provider = Provider::where('admin_id', $user->id)->first();
            $ids = $provider ? explode(',', $provider->provider_selected_service_categories) : [];
        } elseif ($role->name === 'Vendor' && $role->id == 3) {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            $ids = $vendor ? explode(',', $vendor->vendor_selected_service_categories) : [];
        } else {
            $ids = [];
        }

        return response()->json(['ids' => $ids]);
    }

    public function bulkServiceCategory(Request $request) : Response
    {
        $ids = array_filter($request->input('data.ids', []));
        $commaSeparatedIds = implode(',', $ids);

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        
        if($login_user_detail->name == 'Provider' && $login_user_detail->id == 2){
            $provider_id = Provider::where('admin_id', $login_user->id)->value('id');
            Provider::where('id',$provider_id)->update(['provider_selected_service_categories' => $commaSeparatedIds]);
        }
        if($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3){
            $vendor_id = Vendor::where('admin_id', $login_user->id)->value('id');
            Vendor::where('id',$vendor_id)->update(['vendor_selected_service_categories' => $commaSeparatedIds]);
        }
            
        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
