<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorkingHour\BulkDestroyWorkingHour;
use App\Http\Requests\Admin\WorkingHour\DestroyWorkingHour;
use App\Http\Requests\Admin\WorkingHour\IndexWorkingHour;
use App\Http\Requests\Admin\WorkingHour\StoreWorkingHour;
use App\Http\Requests\Admin\WorkingHour\UpdateWorkingHour;
use App\Models\WorkingHour;
use App\Models\Provider;
use App\Models\Vendor;
use Carbon\Carbon;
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

class WorkingHoursController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexWorkingHour $request
     * @return array|Factory|View
     */
    public function index(IndexWorkingHour $request)
    {
        $data = AdminListing::create(WorkingHour::class)->processRequestAndGet(
            $request,

            ['id', 'provider_id', 'vendor_id', 'day', 'start_time', 'end_time'],

            ['id', 'day', 'start_time', 'end_time']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.working-hour.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    // public function create()
    // {
    //     $this->authorize('admin.working-hour.create');

    //     return view('admin.working-hour.create');
    // }
    public function create()
    {
        $this->authorize('admin.working-hour.create');

        $user = auth()->user();
        $workingHours = [];

        if ($user->type === 'provider') {
            $provider = Provider::where('admin_id', $user->id)->first();
            if ($provider) {
                $workingHours = WorkingHour::where('provider_id', $provider->id)->get();
            }
        } elseif ($user->type === 'vendor') {
            $vendor = Vendor::where('admin_id', $user->id)->first();
            if ($vendor) {
                $workingHours = WorkingHour::where('vendor_id', $vendor->id)->get();
            }
        }

        return view('admin.working-hour.create', compact('workingHours'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param StoreWorkingHour $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreWorkingHour $request)
    {
        // dd($request->start_time);
        $user = auth()->user();
        // dd($user);
        $sanitized = $request->getSanitized();
        $adminId = $user->id;
        $user_role = auth()->user()->roles->first()->name;

        // dd($user_role);

        $day = $sanitized['day'];

        if ($user_role === 'Provider') {
            // dd("sdfg");
            $provider = Provider::where('admin_id', $adminId)->first();

            if (!$provider) {
                return response()->json(['message' => 'Provider not found'], 404);
            }

            $sanitized['provider_id'] = $provider->id;

            $workingHour = WorkingHour::where('provider_id', $provider->id)
                ->where('day', $day)
                ->first();
            // Get user timezone from profile settings
            $timezoneSetting = DB::table('profile_settings')->where('admin_id', $adminId)->first();
            $userTimezone = $timezoneSetting->time_zone ?? 'UTC';

            // Convert times individually to UTC using Carbon::parse() (handles 12h/24h formats)
            $start_time_utc = Carbon::parse($request->start_time, $userTimezone)
                ->setTimezone('UTC')
                ->format('H:i:s');

            $end_time_utc = Carbon::parse($request->end_time, $userTimezone)
                ->setTimezone('UTC')
                ->format('H:i:s');

            // Save converted times
            $sanitized['start_time'] = $start_time_utc;
            $sanitized['end_time'] = $end_time_utc;


            // dd( $sanitized['start_time'], $sanitized['end_time']);
        } elseif ($user_role === 'Vendor') {
            $vendor = Vendor::where('admin_id', $adminId)->first();

            if (!$vendor) {
                return response()->json(['message' => 'Vendor not found'], 404);
            }

            $sanitized['vendor_id'] = $vendor->id;

            $workingHour = WorkingHour::where('vendor_id', $vendor->id)
                ->where('day', $day)
                ->first();

            // Get user timezone from profile settings
            $timezoneSetting = DB::table('profile_settings')->where('admin_id', $adminId)->first();
            $userTimezone = $timezoneSetting->time_zone ?? 'UTC';

            // Convert times individually to UTC
            $start_time_utc = Carbon::createFromFormat('H:i', $request->start_time, $userTimezone)
                ->setTimezone('UTC')
                ->format('H:i:s');

            $end_time_utc = Carbon::createFromFormat('H:i', $request->end_time, $userTimezone)
                ->setTimezone('UTC')
                ->format('H:i:s');

            // Save converted times
            $sanitized['start_time'] = $start_time_utc;
            $sanitized['end_time'] = $end_time_utc;
        } else {
            return response()->json(['message' => 'Invalid user type'], 400);
        }

        if ($workingHour) {
            $workingHour->update($sanitized);
            $message = trans('brackets/admin-ui::admin.operation.updated');
        } else {
            $workingHour = WorkingHour::create($sanitized);
            $message = trans('brackets/admin-ui::admin.operation.succeeded');
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/profile-settings/create'), 'message' => $message];
        }

        return redirect('admin/profile-settings/create')->with('message', $message);
    }



    /**
     * Display the specified resource.
     *
     * @param WorkingHour $workingHour
     * @throws AuthorizationException
     * @return void
     */
    public function show(WorkingHour $workingHour)
    {
        $this->authorize('admin.working-hour.show', $workingHour);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param WorkingHour $workingHour
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(WorkingHour $workingHour)
    {
        $this->authorize('admin.working-hour.edit', $workingHour);


        return view('admin.working-hour.edit', [
            'workingHour' => $workingHour,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateWorkingHour $request
     * @param WorkingHour $workingHour
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateWorkingHour $request, WorkingHour $workingHour)
    {
        // dd("d");
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values WorkingHour
        $workingHour->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/working-hours'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/working-hours');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyWorkingHour $request
     * @param WorkingHour $workingHour
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyWorkingHour $request, WorkingHour $workingHour)
    {
        $workingHour->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyWorkingHour $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyWorkingHour $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    WorkingHour::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
