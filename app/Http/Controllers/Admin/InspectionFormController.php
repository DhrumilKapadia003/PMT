<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InspectionForm\BulkDestroyInspectionForm;
use App\Http\Requests\Admin\InspectionForm\DestroyInspectionForm;
use App\Http\Requests\Admin\InspectionForm\IndexInspectionForm;
use App\Http\Requests\Admin\InspectionForm\StoreInspectionForm;
use App\Http\Requests\Admin\InspectionForm\UpdateInspectionForm;
use App\Models\InspectionForm;
use App\Models\Service;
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

class InspectionFormController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexInspectionForm $request
     * @return array|Factory|View
     */
    public function index(IndexInspectionForm $request)
    {
        $services = Service::where('status',1)->get();
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(InspectionForm::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'service_id', 'questions', 'questions_type', 'status', 'checkbox_question'],

            // set columns to searchIn
            ['id', 'questions', 'questions_type'],
            function ($query) {
                $query->with('service');
            }
        );

        // dd($data);

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.inspection-form.index', [
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $inspectionForm = null;
        $this->authorize('admin.inspection-form.create');
        $services = Service::where('status',1)->get();

        return view('admin.inspection-form.create', compact('services','inspectionForm'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreInspectionForm $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreInspectionForm $request)
    // {
    //     $sanitized = $request->getSanitized();
    //     $serviceIds = $sanitized['service_id'];

    //     // Ensure service IDs are an array
    //     if (!is_array($serviceIds)) {
    //         $serviceIds = [$serviceIds];
    //     }

    //     // Create Inspection Forms for each selected service
    //     foreach ($serviceIds as $serviceId) {
    //         InspectionForm::create(array_merge($sanitized, ['service_id' => $serviceId]));
    //     }

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/inspection-forms'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/inspection-forms');
    // }

    public function store(StoreInspectionForm $request)
    {
        $sanitized = $request->getSanitized();
        $serviceIds = $sanitized['service_id'];

        // Handle checkbox questions
        if ($request->status_type == 1 || $request->status_type == 2 || $request->status_type == 3 && isset($sanitized['checkbox_question'])) {
            $sanitized['checkbox_question'] = implode(',', $sanitized['checkbox_question']);
        } else {
            $sanitized['checkbox_question'] = null;
        }
        if ($request->status_type == 1 || $request->status_type == 2 || $request->status_type == 3 && isset($sanitized['checkbox_critical'])) {
            $sanitized['critical_checkbox_options'] = implode(',', $sanitized['checkbox_critical']);
        } else {
            $sanitized['critical_checkbox_options'] = null;
        }
        // Handle the option_question if the status_type is "Question"
        if ($request->status_type == 0 && isset($sanitized['option_question'])) {
            $sanitized['option_question'] = $sanitized['option_question'];
        } else {
            $sanitized['option_question'] = null;
        }
        unset($sanitized['checkbox_critical']);
        foreach ((array) $serviceIds as $serviceId) {
            InspectionForm::create(array_merge($sanitized, ['service_id' => $serviceId]));
        }

        return $request->ajax()
            ? ['redirect' => url('admin/inspection-forms'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/inspection-forms');
    }

    /**
     * Display the specified resource.
     *
     * @param InspectionForm $inspectionForm
     * @throws AuthorizationException
     * @return void
     */
    public function show(InspectionForm $inspectionForm)
    {
        $this->authorize('admin.inspection-form.show', $inspectionForm);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param InspectionForm $inspectionForm
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(InspectionForm $inspectionForm)
    {
        // Ensure the user is authorized to edit the inspection form
        // $this->authorize('admin.inspection-form.edit', $inspectionForm);

        // Retrieve all services to populate the multiselect options
        $services = Service::where('status',1)->get();

        // Check if the service_id is a single value or already an array of IDs
        if (is_array($inspectionForm->service_id) || $inspectionForm->service_id instanceof Collection) {
            // If it's already an array of IDs, fetch the services
            $selectedServices = Service::whereIn('id', $inspectionForm->service_id)->get();
        } else {
            // If it's a single service_id, fetch the corresponding service
            $selectedServices = Service::where('id', $inspectionForm->service_id)->get();
        }

        // Format the selected services to be an array of objects with id and service_name
        $formattedServices = $selectedServices->map(function ($service) {
            return [
                'id' => $service->id,
                'service_name' => $service->service_name, // Adjust this based on the actual service name column
            ];
        });

        // Pass the formatted service_id to the view
        $inspectionForm->service_id = $formattedServices;
        $inspectionForm->checkbox_critical = $inspectionForm->critical_checkbox_options;
        // Pass the existing questions to the view
        $existingQuestions = $inspectionForm->checkbox_question ?? [];
        $existingCriticalQuestions = $inspectionForm->critical_checkbox_options ?? [];
        // Pass the inspection form, services, and existing questions to the view
        return view('admin.inspection-form.edit', compact('inspectionForm', 'services', 'existingQuestions','existingCriticalQuestions'));
    }


    public function update(UpdateInspectionForm $request, InspectionForm $inspectionForm)
    {
        $sanitized = $request->getSanitized();
        // dd($sanitized);

        $serviceId= is_array($sanitized['service_id'])
            ? reset($sanitized['service_id'])
            : $sanitized['service_id'];

        if ($request->status_type == 1 || $request->status_type == 2) {
            $sanitized['checkbox_question'] = is_array($sanitized['checkbox_question'])
                ? implode(',', $sanitized['checkbox_question'])
                : $sanitized['checkbox_question'];
        }
        if($request->is_critical == 1){
            if ($request->status_type == 1 || $request->status_type == 2 || $request->status_type == 3 && isset($sanitized['checkbox_critical'])) {
                $sanitized['critical_checkbox_options'] = implode(',', $sanitized['checkbox_critical']);
            } else {
                $sanitized['critical_checkbox_options'] = null;
            }
            unset($sanitized['checkbox_critical']);
        }else{
            $sanitized['critical_checkbox_options'] = null;
        }

        $sanitized['service_id']=$serviceId;
        // dd($sanitized);
        $inspectionForm->update($sanitized);

        return $request->ajax()
            ? ['redirect' => url('admin/inspection-forms'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')]
            : redirect('admin/inspection-forms');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyInspectionForm $request
     * @param InspectionForm $inspectionForm
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyInspectionForm $request, InspectionForm $inspectionForm)
    {
        $inspectionForm->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyInspectionForm $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyInspectionForm $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    InspectionForm::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
