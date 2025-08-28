<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobLocation\BulkDestroyJobLocation;
use App\Http\Requests\Admin\JobLocation\DestroyJobLocation;
use App\Http\Requests\Admin\JobLocation\IndexJobLocation;
use App\Http\Requests\Admin\JobLocation\StoreJobLocation;
use App\Http\Requests\Admin\JobLocation\UpdateJobLocation;
use App\Models\JobLocation;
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

class JobLocationController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexJobLocation $request
     * @return array|Factory|View
     */
    public function index(IndexJobLocation $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(JobLocation::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'job_id', 'pickup_address', 'drop_address','pickup_lat','pickup_long','drop_lat','drop_long'],

            // set columns to searchIn
            ['id', 'pickup_address', 'drop_address']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.job-location.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.job-location.create');

        return view('admin.job-location.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreJobLocation $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreJobLocation $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the JobLocation
        $jobLocation = JobLocation::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/job-locations'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/job-locations');
    }

    /**
     * Display the specified resource.
     *
     * @param JobLocation $jobLocation
     * @throws AuthorizationException
     * @return void
     */
    public function show(JobLocation $jobLocation)
    {
        $this->authorize('admin.job-location.show', $jobLocation);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param JobLocation $jobLocation
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(JobLocation $jobLocation)
    {
        $this->authorize('admin.job-location.edit', $jobLocation);


        return view('admin.job-location.edit', [
            'jobLocation' => $jobLocation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateJobLocation $request
     * @param JobLocation $jobLocation
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateJobLocation $request, JobLocation $jobLocation)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values JobLocation
        $jobLocation->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/job-locations'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/job-locations');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyJobLocation $request
     * @param JobLocation $jobLocation
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyJobLocation $request, JobLocation $jobLocation)
    {
        $jobLocation->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyJobLocation $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyJobLocation $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('jobLocations')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
