<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancellationPolicy\BulkDestroyCancellationPolicy;
use App\Http\Requests\Admin\CancellationPolicy\DestroyCancellationPolicy;
use App\Http\Requests\Admin\CancellationPolicy\IndexCancellationPolicy;
use App\Http\Requests\Admin\CancellationPolicy\StoreCancellationPolicy;
use App\Http\Requests\Admin\CancellationPolicy\UpdateCancellationPolicy;
use App\Models\CancellationPolicy;
use App\Models\Job;
use App\Models\Vendor;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Provider;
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

class CancellationPoliciesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexCancellationPolicy $request
     * @return array|Factory|View
     */
    public function index(IndexCancellationPolicy $request)
    {
        $user = auth()->user();
        $provider = Provider::where('admin_id', $user->id)->first();

        $data = AdminListing::create(CancellationPolicy::class)->processRequestAndGet(
            $request,
            ['id', 'provider_id', 'job_id', 'type', 'time_base_hour', 'time_base_minutes', 'fixed_amount_hour', 'fixed_amount_minutes', 'percentage_fee', 'fixed_fee', 'cancelled_by', 'cancelled_by_id', 'notes', 'totle_charge', 'status', 'job_cancel_time'],
            ['id', 'type', 'percentage_fee', 'fixed_fee', 'notes', 'totle_charge'],
            function ($query) use ($provider) {
                $query->with('provider')->where('provider_id', $provider->id);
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

        return redirect()->route('admin/cancellation-policies/create');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        $provider = Provider::where('admin_id', $user->id)->first();

        $data = AdminListing::create(CancellationPolicy::class)->processRequestAndGet(
            $request,
            ['id', 'provider_id', 'job_id', 'type', 'time_base_hour', 'time_base_minutes', 'fixed_amount_hour', 'fixed_amount_minutes', 'percentage_fee', 'fixed_fee', 'cancelled_by', 'cancelled_by_id', 'notes', 'totle_charge', 'status', 'job_cancel_time', 'service_id'],
            ['id', 'type', 'percentage_fee', 'fixed_fee', 'notes', 'totle_charge'],
            function ($query) use ($provider) {
                $query->with('provider')->where('provider_id', $provider->id);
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

        $login_user = auth()->user();
        $login_user_detail = $login_user->roles->first();
        $services = collect(); // Default empty collection

        if ($login_user_detail->name == 'Provider' && $login_user_detail->id == 2) {
            $provider = Provider::where('admin_id', $login_user->id)->first();
            $selected_service_ids = $provider ? explode(',', $provider->provider_selected_services ?? '') : [];

            $services = Service::where('status', 1)
                ->whereIn('id', $selected_service_ids)
                ->get();
        } elseif ($login_user_detail->name == 'Vendor' && $login_user_detail->id == 3) {
            $vendor = Vendor::where('admin_id', $login_user->id)->first();
            $selected_service_ids = $vendor ? explode(',', $vendor->vendor_selected_services ?? '') : [];

            $services = Service::where('status', 1)
                ->whereIn('id', $selected_service_ids)
                ->get();
        } else {
            // For Super Admin or others, show all
            $services = Service::where('status', 1)->get();
        }

        // Map service ID to name
        $services_name = $services->keyBy('id');

        // Transform service_id string into readable names
        $data->getCollection()->transform(function ($item) use ($services_name) {
            $ids = explode(',', $item->service_id);
            $item->service_names = collect($ids)
                ->filter()
                ->map(function ($id) use ($services_name) {
                    return optional($services_name->get((int) $id))->service_name;
                })
                ->filter()
                ->implode(', ');

            return $item;
        });

        $cancelation_policy = CancellationPolicy::where('provider_id', $provider->id)->get();
        $this->authorize('admin.cancellation-policy.create');

        return view('admin.cancellation-policy.create', [
            'provider' => $provider,
            'cancelation_policy' => $cancelation_policy,
            'services' => $services,
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreCancellationPolicy $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreCancellationPolicy $request)
    {
        if ($request->has('service_id') && is_array($request->service_id)) {
            $user = auth()->user();
            $sanitized = $request->getSanitized();

            $vendor = Vendor::where('created_by', $user->id)->where('status', 1)->first();
            $provider = Provider::where('admin_id', $user->id)->first();

            $vendor_id = $vendor->id ?? null;
            $provider_id = $provider->id ?? null;

            $percentage_fee = isset($sanitized['percentage_fee'])
                ? str_replace('%', '', $sanitized['percentage_fee'])
                : null;

            $fixed_fee = isset($sanitized['fixed_fee'])
                ? preg_replace('/[^0-9.]/', '', $sanitized['fixed_fee'])
                : null;

            $commonData = array_merge($sanitized, [
                'provider_id' => $provider_id,
                'vendor_id' => $vendor_id,
                'percentage_fee' => $percentage_fee,
                'fixed_fee' => $fixed_fee
            ]);

            foreach ($request->service_id as $service) {
                $service_id = is_array($service) ? ($service['id'] ?? null) : $service;

                if (!$service_id) {
                    continue;
                }

                $existing = CancellationPolicy::where('provider_id', $provider_id)
                    ->where('vendor_id', $vendor_id)
                    ->where('service_id', $service_id)
                    ->where('type', $request->type)
                    ->where('time_base_hour', $request->time_base_hour)
                    ->where('time_base_minutes', $request->time_base_minutes)
                    ->where('fixed_amount_hour', $request->fixed_amount_hour)
                    ->where('fixed_amount_minutes', $request->fixed_amount_minutes)
                    ->first();

                $data = array_merge($commonData, ['service_id' => $service_id]);

                if ($existing) {
                    $existing->update($data);
                } else {
                    CancellationPolicy::create($data);
                }
            }

            session()->flash('success', trans('brackets/admin-ui::admin.operation.succeeded'));

            if ($request->ajax()) {
                return [
                    'redirect' => url()->previous(),
                    'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
                ];
            }

            return redirect('admin/cancellation-policies');
        }

        return redirect()->back()->withErrors(['service_id' => 'Service ID is required.']);
    }





    /**
     * Display the specified resource.
     *
     * @param CancellationPolicy $cancellationPolicy
     * @throws AuthorizationException
     * @return void
     */
    public function show(CancellationPolicy $cancellationPolicy)
    {
        $this->authorize('admin.cancellation-policy.show', $cancellationPolicy);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param CancellationPolicy $cancellationPolicy
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(CancellationPolicy $cancellationPolicy)
    {
        $this->authorize('admin.cancellation-policy.edit', $cancellationPolicy);

        // $services = $cancellationPolicy->service->service_name;
        $services = Service::where('status', 1)->get();
        $cancellation_services = $cancellationPolicy->service_id;
        // dd($cancellation_services);
        return view('admin.cancellation-policy.edit', [
            'cancellationPolicy' => $cancellationPolicy,
            'services' => $services,
            'cancellation_services' => $cancellation_services,
            // dd($cancellationPolicy);
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateCancellationPolicy $request
     * @param CancellationPolicy $cancellationPolicy
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateCancellationPolicy $request, CancellationPolicy $cancellationPolicy)
    {
        $user = auth()->user();

        // Get the full list of fillable attributes from the model
        $fillableFields = (new CancellationPolicy())->getFillable();

        // Get sanitized request data
        $sanitized = $request->getSanitized();

        // Add provider/vendor IDs
        $provider = Provider::where('admin_id', $user->id)->first();
        $vendor = Vendor::where('created_by', $user->id)->first();

        $sanitized['provider_id'] = $provider ? $provider->id : null;
        $sanitized['vendor_id'] = $vendor ? $vendor->id : null;

        // Normalize service_id if it's an array
        if (isset($sanitized['service_id']) && is_array($sanitized['service_id'])) {
            $serviceIds = collect($sanitized['service_id'])->pluck('id')->toArray();
            $sanitized['service_id'] = implode(',', $serviceIds);
        }

        // Build the final data to update, setting missing fields to null
        $updateData = [];
        foreach ($fillableFields as $field) {
            $updateData[$field] = array_key_exists($field, $sanitized) ? $sanitized[$field] : null;
        }

        // Perform the update
        $cancellationPolicy->update($updateData);

        session()->flash('success', trans('brackets/admin-ui::admin.operation.succeeded'));

        if ($request->ajax()) {
            return [
                'redirect' => route('admin/cancellation-policies/create'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }


        return redirect('admin/cancellation-policies');
    }





    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyCancellationPolicy $request
     * @param CancellationPolicy $cancellationPolicy
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyCancellationPolicy $request, CancellationPolicy $cancellationPolicy)
    {
        $cancellationPolicy->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyCancellationPolicy $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyCancellationPolicy $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    CancellationPolicy::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
