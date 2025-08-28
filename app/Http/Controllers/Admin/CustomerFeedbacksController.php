<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerFeedback\BulkDestroyCustomerFeedback;
use App\Http\Requests\Admin\CustomerFeedback\DestroyCustomerFeedback;
use App\Http\Requests\Admin\CustomerFeedback\IndexCustomerFeedback;
use App\Http\Requests\Admin\CustomerFeedback\StoreCustomerFeedback;
use App\Http\Requests\Admin\CustomerFeedback\UpdateCustomerFeedback;
use App\Models\CustomerFeedback;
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

class CustomerFeedbacksController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexCustomerFeedback $request
     * @return array|Factory|View
     */
    public function index(IndexCustomerFeedback $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(CustomerFeedback::class)
        ->processRequestAndGet(
            $request,
            ['id', 'from_id', 'to_id', 'job_id', 'rating', 'feedback', 'status', 'driver_id', 'customer_id', 'complain'],
            ['id', 'feedback'],
            function ($query) {
                $query->with(['driver', 'customer']); // <--- ✅ Correct way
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

        return view('admin.customer-feedback.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.customer-feedback.create');

        return view('admin.customer-feedback.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCustomerFeedback $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreCustomerFeedback $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the CustomerFeedback
        $customerFeedback = CustomerFeedback::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/customer-feedbacks'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/customer-feedbacks');
    }

    /**
     * Display the specified resource.
     *
     * @param CustomerFeedback $customerFeedback
     * @throws AuthorizationException
     * @return void
     */
    public function show(CustomerFeedback $customerFeedback)
    {
        $this->authorize('admin.customer-feedback.show', $customerFeedback);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param CustomerFeedback $customerFeedback
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(CustomerFeedback $customerFeedback)
    {
        $this->authorize('admin.customer-feedback.edit', $customerFeedback);


        return view('admin.customer-feedback.edit', [
            'customerFeedback' => $customerFeedback,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCustomerFeedback $request
     * @param CustomerFeedback $customerFeedback
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateCustomerFeedback $request, CustomerFeedback $customerFeedback)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values CustomerFeedback
        $customerFeedback->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/customer-feedbacks'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/customer-feedbacks');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCustomerFeedback $request
     * @param CustomerFeedback $customerFeedback
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyCustomerFeedback $request, CustomerFeedback $customerFeedback)
    {
        $customerFeedback->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyCustomerFeedback $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyCustomerFeedback $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    CustomerFeedback::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
