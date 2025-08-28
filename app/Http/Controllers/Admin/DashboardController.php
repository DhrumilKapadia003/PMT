<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Dashboard\BulkDestroyDashboard;
use App\Http\Requests\Admin\Dashboard\DestroyDashboard;
use App\Http\Requests\Admin\Dashboard\IndexDashboard;
use App\Http\Requests\Admin\Dashboard\StoreDashboard;
use App\Http\Requests\Admin\Dashboard\UpdateDashboard;
use App\Models\Dashboard;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\SettingsConfiguration;
use App\Models\Vendor;
use App\Models\Job;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param IndexDashboard $request
     * @return array|Factory|View
     */
    public function index(IndexDashboard $request)
    {
        $provider = auth()->user()->hasRole('Provider');
        $vendor = auth()->user()->hasRole('Vendor');
        //    dd($vendor);
        $id = auth()->guard('admin')->user()->id;

         $provider_id = \App\Models\Provider::where('admin_id', $id)->first();
        //  $provi $provide_admin_id->id);


        // dd($id);
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Dashboard::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'name'],

            // set columns to searchIn
            ['id', 'name']
        );

        $totalcustomers = Customer::all()->count();
        $providerCommission = null;


        if ($vendor) {
            $providerCommission = SettingsConfiguration::where('type', 'vendor_commission')->pluck('value')->first();
            $totalcustomers = Customer::where('created_by', $id)->where('is_archive',0)->count();
            $pendingjob = Job::where('created_by', $id)->where('status',1)->where('is_archive',0)->count();
            $processingjob = Job::where('status', 2)->where('created_by', $id)->where('is_archive',0)->count();
            $totaljobs = Job::where('created_by', $id)->where('is_archive',0)->count();
            $completedjob = Job::where('status', 8)->where('created_by', $id)->where('is_archive',0)->count();
            $recentrequestjob = Job::where('created_by', $id)->where('is_archive',0)->with('route.driver')->latest()->take(5)->get();
            $totalvendors = Vendor::all()->where('is_archive',0)->count();
            $activedrivers = Driver::where('status', 1)->where('provider_id',$provider_id->id)->where('is_archive',0)->count();
            $pendingdrivers = Driver::where('status', 0)->count();
            // dd($recentrequestjob);
        }
        elseif ($provider) {
            $providerCommission = SettingsConfiguration::where('type', 'provider_commission')->pluck('value')->first();
            $totalcustomers = Customer::where('created_by', $id)->where('is_archive',0)->count();
            $activedrivers = Driver::where('status', 1)->where('provider_id',$provider_id->id)->where('is_archive',0)->count();
            $pendingdrivers = Driver::where('status', 0)->where('created_by', $id)->count();
            $totalvendors = Vendor::where('created_by', $id)->where('is_archive',0)->count();
            $pendingjob = Job::where('created_by', $id)->where('status',1)->where('is_archive',0)->count();
            // dd($pendingjob);
            $processingjob = Job::where('status', 2)->where('created_by', $id)->count();
            $totaljobs = Job::where('created_by', $id)->where('is_archive',0)->count();
            $completedjob = Job::where('status', 8)->where('created_by', $id)->where('is_archive',0)->count();
            $recentrequestjob = Job::where('created_by', $id)->where('is_archive',0)->with('route.driver')->latest()->take(5)->get();
            // dd($recentrequestjob);

        } else {
            $providerCommission = SettingsConfiguration::where('type', 'admin_earnings')->pluck('value')->first();
            $activedrivers = Driver::where('status', 1)->where('is_archive',0)->count();

            $pendingdrivers = Driver::where('status', 0)->count();

            $pendingjob = Job::where('status',1)->where('is_archive',0)->count();

            $processingjob = Job::where('status', 2)->where('is_archive',0)->count();

            $completedjob = Job::where('status', 8)->where('is_archive',0)->count();

            $totalvendors = Vendor::all()->count();

            $totaljobs = Job::all()->count();

            $recentrequestjob = Job::with('route.driver')->latest()->take(5)->get();
        }

        // dd($recentrequestjob);s
        foreach ($recentrequestjob as $job) {
            $punchIn = $job->created_at ? Carbon::parse($job->created_at) : null;
            $job->formatted_created_at = $punchIn ? $punchIn->format('n/j/Y, g:i:s A') : '';
        }

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        // echo "<PRE>";print_r($recentrequestjob);exit;

        return view('admin.dashboard.index', ['data' => $data, 'totalcustomers' => $totalcustomers, 'totalvendors' => $totalvendors, 'totaljobs' => $totaljobs, 'activedrivers' => $activedrivers, 'pendingjob' => $pendingjob, 'processingjob' => $processingjob, 'completedjob' => $completedjob, 'pendingdrivers' => $pendingdrivers, 'recentrequestjob' => $recentrequestjob, 'statuss' => Job::getstatus(), 'providerCommission' => $providerCommission]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.dashboard.create');

        return view('admin.dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDashboard $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDashboard $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the Dashboard
        $dashboard = Dashboard::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/dashboards'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/dashboards');
    }

    /**
     * Display the specified resource.
     *
     * @param Dashboard $dashboard
     * @throws AuthorizationException
     * @return void
     */
    public function show(Dashboard $dashboard)
    {
        $this->authorize('admin.dashboard.show', $dashboard);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Dashboard $dashboard
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Dashboard $dashboard)
    {
        $this->authorize('admin.dashboard.edit', $dashboard);


        return view('admin.dashboard.edit', [
            'dashboard' => $dashboard,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDashboard $request
     * @param Dashboard $dashboard
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateDashboard $request, Dashboard $dashboard)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values Dashboard
        $dashboard->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/dashboards'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/dashboards');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDashboard $request
     * @param Dashboard $dashboard
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyDashboard $request, Dashboard $dashboard)
    {
        $dashboard->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDashboard $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDashboard $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Dashboard::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
