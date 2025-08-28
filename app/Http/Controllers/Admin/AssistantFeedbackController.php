<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssistantFeedback\BulkDestroyAssistantFeedback;
use App\Http\Requests\Admin\AssistantFeedback\DestroyAssistantFeedback;
use App\Http\Requests\Admin\AssistantFeedback\IndexAssistantFeedback;
use App\Http\Requests\Admin\AssistantFeedback\StoreAssistantFeedback;
use App\Http\Requests\Admin\AssistantFeedback\UpdateAssistantFeedback;
use App\Models\AssistantFeedback;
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

class AssistantFeedbackController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexAssistantFeedback $request
     * @return array|Factory|View
     */
    public function index(IndexAssistantFeedback $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(AssistantFeedback::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'from_id', 'to_id', 'job_id', 'rating', 'feedback', 'status'],

            // set columns to searchIn
            ['id', 'feedback']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.assistant-feedback.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.assistant-feedback.create');

        return view('admin.assistant-feedback.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAssistantFeedback $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreAssistantFeedback $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the AssistantFeedback
        $assistantFeedback = AssistantFeedback::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/assistant-feedbacks'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/assistant-feedbacks');
    }

    /**
     * Display the specified resource.
     *
     * @param AssistantFeedback $assistantFeedback
     * @throws AuthorizationException
     * @return void
     */
    public function show(AssistantFeedback $assistantFeedback)
    {
        $this->authorize('admin.assistant-feedback.show', $assistantFeedback);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param AssistantFeedback $assistantFeedback
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(AssistantFeedback $assistantFeedback)
    {
        $this->authorize('admin.assistant-feedback.edit', $assistantFeedback);


        return view('admin.assistant-feedback.edit', [
            'assistantFeedback' => $assistantFeedback,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAssistantFeedback $request
     * @param AssistantFeedback $assistantFeedback
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateAssistantFeedback $request, AssistantFeedback $assistantFeedback)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values AssistantFeedback
        $assistantFeedback->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/assistant-feedbacks'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/assistant-feedbacks');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAssistantFeedback $request
     * @param AssistantFeedback $assistantFeedback
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyAssistantFeedback $request, AssistantFeedback $assistantFeedback)
    {
        $assistantFeedback->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyAssistantFeedback $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyAssistantFeedback $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('assistantFeedbacks')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
