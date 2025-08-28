<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Assistant\BulkDestroyAssistant;
use App\Http\Requests\Admin\Assistant\DestroyAssistant;
use App\Http\Requests\Admin\Assistant\IndexAssistant;
use App\Http\Requests\Admin\Assistant\StoreAssistant;
use App\Http\Requests\Admin\Assistant\UpdateAssistant;
use App\Models\Assistant;
use App\Models\AssistantAvailbility;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SpecialAssistance;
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

class AssistantController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexAssistant $request
     * @return array|Factory|View
     */
    public function index(IndexAssistant $request)
    {
        $id = auth()->guard('admin')->user()->id;

        // dd($id);
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Assistant::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'first_name', 'middle_name', 'last_name', 'ssn', 'dob', 'age', 'assistant_pin', 'driver_license_number', 'home_address', 'payroll_number', 'phone_number', 'email', 'contract_start_date', 'contract_end_date', 'salary_type', 'salary', 'services_provided', 'schedule', 'special_assistant_id', 'created_by', 'password', 'role_id', 'country_code', 'fcm_token', 'is_on_special_assistance', 'account_holder_name', 'bank_name', 'bank_code', 'bank_account_number', 'longitude', 'latitude', 'is_assistant_online', 'bank_location', 'special_assistant_ids'],

            // set columns to searchIn
            ['id', 'first_name', 'middle_name', 'last_name', 'ssn', 'assistant_pin', 'driver_license_number', 'home_address', 'payroll_number', 'phone_number', 'email', 'services_provided', 'schedule'],

            function ($query) use ($id) {

                if ($id == 1) {
                    $query->get();
                } else {
                    $query->where('created_by', $id);
                }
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

        return view('admin.assistant.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */

    public function create()
    {
        $id = auth()->guard('admin')->user()->id;

        // Default empty collections to avoid undefined variable errors
        $specialassistants = collect();
        $servicecategories = collect();

        $providerid = auth()->user()->hasRole('Provider');

        // if ($id == 1) {
        $specialassistants = SpecialAssistance::where('status', 1)->get();
        $servicecategories = ServiceCategory::where('status', 1)->get();
        $service = Service::where('status', 1)->get();
        // }

        // if ($providerid) {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)
        //     ->where('status',1)
        //     ->get();
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status', 1)->get();
        //     $service = Service::where('created_by', $id)->where('status', 1)->get();
        // }

        $this->authorize('admin.assistant.create');

        return view('admin.assistant.create', [
            'servicecategories' => $servicecategories,
            'specialassistants' => $specialassistants,
            'service' => $service
        ]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAssistant $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreAssistant $request)
    {
        $id = auth()->guard('admin')->user()->id;
        // Sanitize input


        //logic for store multiple special_assistant_id
        $assistant_idArray = [];
        if (is_array($request->special_assistant_ids)) {
            // Map to extract only the 'id' values
            $assistant_idArray = array_map(function ($assistant) {
                return $assistant['id'];
            }, $request->special_assistant_ids);
        }

        $services_idArray = [];
        if (is_array($request->services_provided)) {
            // Map to extract only the 'id' values
            $services_idArray = array_map(function ($service) {
                return $service['id'];
            }, $request->services_provided);
        }

        $sanitized = $request->getSanitized();

        // Convert the array of special_assistant_ids to a JSON string or comma-separated string
        // $sanitized['special_assistant_ids'] = !empty($assistant_idArray) ? json_encode($assistant_idArray) : null;
        // $sanitized['special_assistant_ids'] = !empty($assistant_idArray) ? json_encode($assistant_idArray) : null;
        $sanitized['special_assistant_ids'] = !empty($assistant_idArray) ? implode(',', $assistant_idArray) : null;
        $sanitized['services_provided'] = !empty($services_idArray) ? implode(',', $services_idArray) : null;

        $sanitized['special_assistant_id'] =  $request->special_assistant_id['id'] ?? null;
        $sanitized['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        //Combining ids into comma-separated string
        // $servicesIdsString = implode(',', $servicesIds);
        $sanitized['created_by'] = $id;
        // $sanitized['services_provided'] = $request->services_provided['id'] ?? null ;

        $role = DB::table('roles')->where('name', 'Assistant')->first();
        $sanitized['role_id'] = $role ? $role->id : null;
        // Store the Assistant
        $assistant = Assistant::create($sanitized);

        //dd($assistant);


        if ($request->ajax()) {
            return ['redirect' => url('admin/assistants'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/assistants');
    }

    /**
     * Display the specified resource.
     *
     * @param Assistant $assistant
     * @throws AuthorizationException
     * @return void
     */
    public function show(Assistant $assistant)
    {
        $this->authorize('admin.assistant.show', $assistant);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Assistant $assistant
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function editBackup(Assistant $assistant)
    {

        //  dd($assistant->special_assistant_id);
        $id = auth()->guard('admin')->user()->id;

        // if($id==1){
        //     $specialassistants=SpecialAssistance::all();
        // }else{
        $specialassistants = SpecialAssistance::where('created_by', $id)->get();
        // }

        // if($id==1){
        $servicecategories = ServiceCategory::select('id', 'category_name')->get();
        // }else{
        //     $servicecategories=ServiceCategory::where('created_by',$id)->select('id','category_name')->get();
        // }

        // $servicecategories=ServiceCategory::select('id','category_name')->get();

        $assistant->load(['special_assistant_id', 'services_provided']);

        // dd($assistant);


        $this->authorize('admin.assistant.edit', $assistant);

        // $selectedServices = explode(',', $assistant->services_provided);

        return view('admin.assistant.edit', [
            'assistant' => $assistant,
            'servicecategories' => $servicecategories,
            // 'selectedServices' => $selectedServices,
            'specialassistants' => $specialassistants
        ]);
    }

    public function edit_01(Assistant $assistant)
    {
        $id = auth()->guard('admin')->user()->id;

        // Retrieve special assistants based on user permissions
        // if ($id == 1) {
        //     $specialassistants = SpecialAssistance::all();
        // } else {
        $specialassistants = SpecialAssistance::where('created_by', $id)->get();
        // }

        // Retrieve service categories based on user permissions
        // if ($id == 1) {
        $servicecategories = ServiceCategory::select('id', 'category_name')->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->select('id', 'category_name')->get();
        // }

        // Load the related models
        $assistant->load(['special_assistant_id', 'services_provided']);

        // Ensure the current user has permission to edit this assistant
        $this->authorize('admin.assistant.edit', $assistant);

        // Convert the comma-separated special_assistant_id to an array
        $selectedIds = explode(',', $assistant->special_assistant_id);

        // Fetch the related special assistants based on the selected IDs
        $selectedSpecialAssistants = SpecialAssistance::whereIn('id', $selectedIds)->get();

        // dd($specialassistants);

        // Return the view with necessary data
        return view('admin.assistant.edit', [
            'assistant' => $assistant,
            'servicecategories' => $servicecategories,
            'specialassistants' => $specialassistants,
            'selectedSpecialAssistants' => $selectedSpecialAssistants, // Pass selected special assistants to the view
            'selectedIds' => $selectedIds // Pass the selected IDs for the form
        ]);
    }
    public function edit(Assistant $assistant)
    {
        $id = auth()->guard('admin')->user()->id;

        // Retrieve special assistants based on user permissions
        // if ($id == 1) {
        $specialassistants = SpecialAssistance::where('status', 1)->get();
        // } else {
        //     $specialassistants = SpecialAssistance::where('created_by', $id)
        //     ->where('status',1)
        //     ->get();
        // }

        // Retrieve service categories based on user permissions
        // if ($id == 1) {
        $servicecategories = ServiceCategory::select('id', 'category_name')->where('status', 1)->get();
        $service = Service::select('id', 'service_name')->where('status', 1)->get();
        // } else {
        //     $servicecategories = ServiceCategory::where('created_by', $id)->where('status',1)->select('id', 'category_name')->get();
        //     $service = Service::where('created_by', $id)->where('status',1)->select('id', 'service_name')->get();
        // }

        // Load the related models
        $assistant->load(['special_assistant_id', 'services_provided', 'special_assistant_ids']);

        // Ensure the current user has permission to edit this assistant
        $this->authorize('admin.assistant.edit', $assistant);

        // Convert the comma-separated special_assistant_id to an array of IDs
        $selectedIds = explode(',', $assistant->special_assistant_id);
        $specialassistances = Assistant::findorfail($assistant->id);
        // dd($specialassistances);

        // Return the view with necessary data
        return view('admin.assistant.edit', [
            'assistant' => $assistant,
            'servicecategories' => $servicecategories,
            'specialassistants' => $specialassistants,
            'selectedIds' => $selectedIds, // Pass the selected IDs
            'specialassistances' => $specialassistances,
            'service' => $service
        ]);
    }




    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAssistant $request
     * @param Assistant $assistant
     * @return array|RedirectResponse|Redirector
     */

    public function update(UpdateAssistant $request, Assistant $assistant)
    {
        // dd($request->all());

        $sanitized = $request->getSanitized();


        // Extract the special assistant IDs and convert them into a comma-separated string
        if (isset($sanitized['special_assistant_ids']) && is_array($sanitized['special_assistant_ids'])) {
            $ids = array_column($sanitized['special_assistant_ids'], 'id');
            $sanitized['special_assistant_ids'] = implode(',', $ids);
        } else {
            $sanitized['special_assistant_ids'] = '';
        }

        if (isset($sanitized['services_provided']) && is_array($sanitized['services_provided'])) {
            $ids = array_column($sanitized['services_provided'], 'id');
            $sanitized['services_provided'] = implode(',', $ids);
        } else {
            $sanitized['services_provided'] = '';
        }



        $sanitized['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        // $specialassistant = [];
        // $specialAssistantIds = $request->input('special_assistant_id', []);

        // foreach ($specialAssistantIds as $item) {
        //     if (is_array($item) && isset($item['id'])) {
        //         $specialassistant[] = $item['id'];
        //     } elseif (is_numeric($item)) {
        //         $specialassistant[] = $item;
        //     }
        // }

        // $sanitized['special_assistant_id'] = implode(',', array_filter($specialassistant, 'is_numeric'));

        // $serviceProvidedIds = $request->input('services_provided', []);

        // foreach ($serviceProvidedIds as $item) {
        //     if (is_array($item) && isset($item['id'])) {
        //         $serviceProvidedIds[] = $item['id'];
        //     } elseif (is_numeric($item)) {
        //         $serviceProvidedIds[] = $item;
        //     }
        // }

        // $sanitized['services_provided'] = implode(',', array_filter($serviceProvidedIds, 'is_numeric'));


        // dd($sanitized);
        // Update the assistant record with sanitized data

        // dd($request->services_provided['id']);

        $sanitized['special_assistant_id'] = $request->special_assistant_id['id'] ?? null;
        // $sanitized['services_provided']=$request->services_provided['id']?? null ;

        $assistant->update($sanitized);

        // Return response based on the request type
        if ($request->ajax()) {
            return [
                'redirect' => url('admin/assistants'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/assistants');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAssistant $request
     * @param Assistant $assistant
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    // public function destroy(DestroyAssistant $request, Assistant $assistant)
    // {
    //     // Check if there are related records in assistant_availbility
    //     $hasRelatedAvailability = \DB::table('assistant_availbility')
    //         ->where('assistant_id', $assistant->id)
    //         ->exists();

    //     if ($hasRelatedAvailability) {
    //         $errorMessage = 'Cannot delete this assistant as it is associated with availability data.';

    //         if ($request->ajax()) {
    //             return response(['message' => $errorMessage], 400);
    //         }

    //         return redirect()->back()->withErrors([$errorMessage]);
    //     }

    //     // Check if there are related records in the route table
    //     $hasRelatedRoutes = \DB::table('route')
    //         ->where('assistant_id', $assistant->id)
    //         ->exists();

    //     if ($hasRelatedRoutes) {
    //         $errorMessage = 'Cannot delete this assistant as it is associated with routes.';

    //         if ($request->ajax()) {
    //             return response(['message' => $errorMessage], 400);
    //         }

    //         return redirect()->back()->withErrors([$errorMessage]);
    //     }

    //     try {
    //         // If no related records, proceed with deletion
    //         $assistant->delete();

    //         if ($request->ajax()) {
    //             return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    //         }

    //         return redirect()->back();
    //     } catch (QueryException $e) {
    //         $errorMessage = 'An error occurred while trying to delete the assistant.';

    //         if ($request->ajax()) {
    //             return response(['message' => $errorMessage], 400);
    //         }

    //         return redirect()->back()->withErrors([$errorMessage]);
    //     }
    // }
    public function destroy(DestroyAssistant $request, Assistant $assistant)
    {
        // Check if there are related records in the route table
        $hasRelatedRoutes = \DB::table('route')
            ->where('assistant_id', $assistant->id)
            ->exists();

        if ($hasRelatedRoutes) {
            $errorMessage = 'Cannot delete this assistant as it is associated with routes.';

            if ($request->ajax()) {
                return response(['message' => $errorMessage], 400);
            }

            return redirect()->back()->withErrors([$errorMessage]);
        }

        // Check if there are related records in assistant_availbility
        $hasRelatedAvailability = \DB::table('assistant_availbility')
            ->where('assistant_id', $assistant->id)
            ->exists();

        try {
            \DB::transaction(function () use ($assistant, $hasRelatedAvailability) {
                if ($hasRelatedAvailability) {
                    // Delete related availability
                    \DB::table('assistant_availbility')
                        ->where('assistant_id', $assistant->id)
                        ->delete();
                }

                // Proceed with deleting the assistant
                $assistant->delete();
            });

            if ($request->ajax()) {
                return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
            }

            return redirect()->back();
        } catch (QueryException $e) {
            $errorMessage = 'An error occurred while trying to delete the assistant.';

            if ($request->ajax()) {
                return response(['message' => $errorMessage], 400);
            }

            return redirect()->back()->withErrors([$errorMessage]);
        }
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyAssistant $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyAssistant $request): Response
    {
        // Skip the deletion process and only return a message
        try {
            // Comment out the deletion code to prevent deletion
            DB::transaction(static function () use ($request) {
                collect($request->data['ids'])
                    ->chunk(1000)
                    ->each(static function ($bulkChunk) {
                        $ids = $bulkChunk->toArray();

                        // Skipping deletion code
                        // DB::table('assistant_availbility')->whereIn('assistant_id', $ids)->delete();
                        // DB::table('assistant_certificates')->whereIn('assistant_id', $ids)->delete();
                        // DB::table('route')->whereIn('assistant_id', $ids)->delete();
                        // Assistant::whereIn('id', $ids)->delete();
                    });
            });

            // Return a message indicating records were not deleted
            return response(['message' => 'Data are Associated with other data'], 400); // or 200 depending on your needs
        } catch (QueryException $e) {
            // Handle the integrity constraint violation if needed
            if ($e->getCode() === '23000') {
                return response(['message' => 'Cannot delete some assistants due to associated records in other tables.'], 400);
            }

            // Re-throw the exception if it's not the integrity constraint violation
            throw $e;
        }
    }
}
