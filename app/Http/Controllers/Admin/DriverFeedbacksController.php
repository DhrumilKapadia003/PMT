<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DriverFeedback\BulkDestroyDriverFeedback;
use App\Http\Requests\Admin\DriverFeedback\DestroyDriverFeedback;
use App\Http\Requests\Admin\DriverFeedback\IndexDriverFeedback;
use App\Http\Requests\Admin\DriverFeedback\StoreDriverFeedback;
use App\Http\Requests\Admin\DriverFeedback\UpdateDriverFeedback;
use App\Models\DriverFeedback;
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

class DriverFeedbacksController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexDriverFeedback $request
     * @return array|Factory|View
     */
    public function index(IndexDriverFeedback $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(DriverFeedback::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'from_id', 'to_id', 'job_id', 'rating', 'feedback', 'status'],

            // set columns to searchIn
            ['id', 'feedback']
        );

        $data->load('job');

        // dd($datas    );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.driver-feedback.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.driver-feedback.create');

        return view('admin.driver-feedback.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDriverFeedback $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDriverFeedback $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the DriverFeedback
        $driverFeedback = DriverFeedback::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/driver-feedbacks'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/driver-feedbacks');
    }

    /**
     * Display the specified resource.
     *
     * @param DriverFeedback $driverFeedback
     * @throws AuthorizationException
     * @return void
     */
    public function show(DriverFeedback $driverFeedback)
    {
        $this->authorize('admin.driver-feedback.show', $driverFeedback);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param DriverFeedback $driverFeedback
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(DriverFeedback $driverFeedback)
    {
        $this->authorize('admin.driver-feedback.edit', $driverFeedback);


        return view('admin.driver-feedback.edit', [
            'driverFeedback' => $driverFeedback,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDriverFeedback $request
     * @param DriverFeedback $driverFeedback
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateDriverFeedback $request, DriverFeedback $driverFeedback)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values DriverFeedback
        $driverFeedback->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/driver-feedbacks'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/driver-feedbacks');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDriverFeedback $request
     * @param DriverFeedback $driverFeedback
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyDriverFeedback $request, DriverFeedback $driverFeedback)
    {
        $driverFeedback->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDriverFeedback $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDriverFeedback $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DriverFeedback::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
