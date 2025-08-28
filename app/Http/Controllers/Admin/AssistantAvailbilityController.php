<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssistantAvailbility\BulkDestroyAssistantAvailbility;
use App\Http\Requests\Admin\AssistantAvailbility\DestroyAssistantAvailbility;
use App\Http\Requests\Admin\AssistantAvailbility\IndexAssistantAvailbility;
use App\Http\Requests\Admin\AssistantAvailbility\StoreAssistantAvailbility;
use App\Http\Requests\Admin\AssistantAvailbility\UpdateAssistantAvailbility;
use App\Models\AssistantAvailbility;
use App\Models\Assistant;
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

class AssistantAvailbilityController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexAssistantAvailbility $request
     * @return array|Factory|View
     */
    public function index(IndexAssistantAvailbility $request, $id)
    {
        // dd($id);
        $adminid = auth()->guard('admin')->user()->id;

        // Create an AdminListing instance for a specific model
        $data = AdminListing::create(AssistantAvailbility::class)->processRequestAndGet(
            // Pass the request with params
            $request,

            // Set columns to query
            ['assistant_availbility.id', 'assistant_availbility.assistant_id', 'assistant_availbility.days', 'assistant_availbility.start_time', 'assistant_availbility.end_time', 'assistant_availbility.created_by','assistant_availbility.from_day','assistant_availbility.to_day'],

            // Set columns to search in
            ['assistant.first_name', 'assistant.middle_name', 'assistant.last_name'],

            function ($query) use ($adminid,$id) {
                // Join the assistants table
                $query->join('assistant', 'assistant.id', '=', 'assistant_availbility.assistant_id');

                if ($adminid != 1) {
                    $query->where('assistant_availbility.created_by', $adminid);
                }

                $query->where('assistant_id',$id);
            }
        );

        $data->load('assistant');

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.assistant-availbility.index', ['data' => $data, 'id' => $id]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create($id)
    {
        // $id=auth()->guard('admin')->user()->id;
        $assistants=Assistant::all();

        $assistant_name = Assistant::findOrFail($id);

        // dd($assistants);s
        $this->authorize('admin.assistant-availbility.create');

        return view('admin.assistant-availbility.create',['assistants'=>$assistants,'days'=>AssistantAvailbility::getdays(),'id'=>$id,'assistant_name' => $assistant_name,]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreAssistantAvailbility $request
     * @return array|RedirectResponse|Redirector
     */
    public function store($id,StoreAssistantAvailbility $request)
    {

        foreach ($request->all() as $availability) {
            if (AssistantAvailbility::where('assistant_id', $availability['assistant_id'])
                                    ->where('days', $availability['days'])
                                    ->exists()) {
                return response()->json([
                    'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
                    'status' => 'error',
                    'message' => trans('This Assistant availability is already added for this day for this assistant.
                       and An assistant cannot have more than 7 days of availability.')
                ], 400);
            }
        }

        $adminid=auth()->guard('admin')->user()->id;

        $data = $request->all();
        // You can sanitize data further if needed

        // Loop through each availability entry and create DriverAvailability objects
        foreach ($data as $availabilityData) {
            // Create a new DriverAvailability instance
            $driverAvailability = new AssistantAvailbility();

            // Assign values from the input data
            $driverAvailability->assistant_id = $id;
            $driverAvailability->days = $availabilityData['days'];
            $driverAvailability->start_time = $availabilityData['start_time'];
            $driverAvailability->end_time = $availabilityData['end_time'];
            $driverAvailability->created_by=$adminid;
            // Save the DriverAvailability object
            $driverAvailability->save();
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/assistant/'.$id.'/assistant-availbilities');
    }

    /**
     * Display the specified resource.
     *
     * @param AssistantAvailbility $assistantAvailbility
     * @throws AuthorizationException
     * @return void
     */
    public function show(AssistantAvailbility $assistantAvailbility)
    {
        $this->authorize('admin.assistant-availbility.show', $assistantAvailbility);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param AssistantAvailbility $assistantAvailbility
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit($id,AssistantAvailbility $assistantAvailbility)
    {
        $assistants=Assistant::all();
        $assistant_name = Assistant::findOrFail($id);
        $this->authorize('admin.assistant-availbility.edit', $assistantAvailbility);

        return view('admin.assistant-availbility.edit', [
            'assistantAvailbility' => $assistantAvailbility,
            'id'=>$id,
            'assistants'=>$assistants,
            'assistant_name' => $assistant_name,
            'days'=>AssistantAvailbility::getdays()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAssistantAvailbility $request
     * @param AssistantAvailbility $assistantAvailbility
     * @return array|RedirectResponse|Redirector
     */
    // public function update($id,UpdateAssistantAvailbility $request, AssistantAvailbility $assistantAvailbility)
    // {
    //     dd($request->all());

    //     foreach ($request->all() as $availability) {
    //         if (AssistantAvailbility::where('assistant_id', $availability['assistant_id'])
    //                                 ->where('days', $availability['days'])
    //                                 ->exists()) {
    //             return response()->json([
    //                 'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
    //                 'status' => 'error',
    //                 'message' => trans('This Assistant availability is already added for this day for this assistant.
    //                    and An assistant cannot have more than 7 days of availability.')
    //             ], 400);
    //         }
    //     }

    //     $adminid=auth()->guard('admin')->user()->id;
    //     // Sanitize input
    //     $sanitized = $request->getSanitized();
    //     // $sanitized['created_by']=$adminid;
    //     // Update changed values AssistantAvailbility
    //     $assistantAvailbility->update($sanitized);

    //     if ($request->ajax()) {
    //         return [
    //             'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
    //             'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
    //         ];
    //     }

    //     return redirect('admin/assistant/'.$id.'assistant-availbilities');
    // }
    public function update($id, UpdateAssistantAvailbility $request, AssistantAvailbility $assistantAvailbility)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Get the assistant_id and days from sanitized data
        $assistantId = $sanitized['assistant_id'];
        $days = $sanitized['days'];

        // Check if the availability already exists (excluding the current record)
        $existingAvailability = AssistantAvailbility::where('assistant_id', $assistantId)
            ->where('days', $days)
            ->where('id', '!=', $assistantAvailbility->id)
            ->whereNull('deleted_at')
            ->exists();

        // If the availability already exists and it's not the current record
        if ($existingAvailability) {
            return response()->json([
                'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
                'status' => 'error',
                'message' => trans('This Assistant availability is already added for this day for this assistant.'),
            ], 400);
        }

        // Check if the total number of days exceeds 7
        // Exclude the current record from the count
        $totalDays = AssistantAvailbility::where('assistant_id', $assistantId)
            ->where('id', '!=', $assistantAvailbility->id) // Exclude current record
            ->count();

        if ($totalDays >= 7) {
            return response()->json([
                'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
                'status' => 'error',
                'message' => trans('An assistant cannot have more than 7 days of availability.'),
            ], 400);
        }

        // Update the assistant availability record
        $assistantAvailbility->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/assistant/'.$id.'/assistant-availbilities'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/assistant/'.$id.'/assistant-availbilities');
    }




    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyAssistantAvailbility $request
     * @param AssistantAvailbility $assistantAvailbility
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id,DestroyAssistantAvailbility $request, AssistantAvailbility $assistantAvailbility)
    {
        $assistantAvailbility->delete();
        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }


        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyAssistantAvailbility $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyAssistantAvailbility $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DB::table('assistant_availbility')->whereIn('id', $bulkChunk)
                        ->update([
                            'deleted_at' => Carbon::now()->format('Y-m-d H:i:s')
                    ]);

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
