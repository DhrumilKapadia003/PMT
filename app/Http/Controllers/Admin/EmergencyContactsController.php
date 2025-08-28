<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EmergencyContact\BulkDestroyEmergencyContact;
use App\Http\Requests\Admin\EmergencyContact\DestroyEmergencyContact;
use App\Http\Requests\Admin\EmergencyContact\IndexEmergencyContact;
use App\Http\Requests\Admin\EmergencyContact\StoreEmergencyContact;
use App\Http\Requests\Admin\EmergencyContact\UpdateEmergencyContact;
use App\Models\EmergencyContact;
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

class EmergencyContactsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexEmergencyContact $request
     * @return array|Factory|View
     */
    public function index(IndexEmergencyContact $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(EmergencyContact::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'customer_id', 'driver_id', 'contact_name', 'phone_number', 'status'],

            // set columns to searchIn
            ['id', 'contact_name', 'phone_number']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.emergency-contact.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.emergency-contact.create');

        return view('admin.emergency-contact.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreEmergencyContact $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreEmergencyContact $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the EmergencyContact
        $emergencyContact = EmergencyContact::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/emergency-contacts'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/emergency-contacts');
    }

    /**
     * Display the specified resource.
     *
     * @param EmergencyContact $emergencyContact
     * @throws AuthorizationException
     * @return void
     */
    public function show(EmergencyContact $emergencyContact)
    {
        $this->authorize('admin.emergency-contact.show', $emergencyContact);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param EmergencyContact $emergencyContact
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(EmergencyContact $emergencyContact)
    {
        $this->authorize('admin.emergency-contact.edit', $emergencyContact);


        return view('admin.emergency-contact.edit', [
            'emergencyContact' => $emergencyContact,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateEmergencyContact $request
     * @param EmergencyContact $emergencyContact
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateEmergencyContact $request, EmergencyContact $emergencyContact)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values EmergencyContact
        $emergencyContact->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/emergency-contacts'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/emergency-contacts');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyEmergencyContact $request
     * @param EmergencyContact $emergencyContact
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyEmergencyContact $request, EmergencyContact $emergencyContact)
    {
        $emergencyContact->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyEmergencyContact $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyEmergencyContact $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    EmergencyContact::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
