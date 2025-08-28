<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PunchReport\BulkDestroyPunchReport;
use App\Http\Requests\Admin\PunchReport\DestroyPunchReport;
use App\Http\Requests\Admin\PunchReport\IndexPunchReport;
use App\Http\Requests\Admin\PunchReport\StorePunchReport;
use App\Http\Requests\Admin\PunchReport\UpdatePunchReport;
use App\Models\ProfileSetting;
use App\Models\PunchReport;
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

class PunchReportController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexPunchReport $request
     * @return array|Factory|View
     */
    public function index(IndexPunchReport $request, $id)
    {
        // dd("S");
        $auth_id = auth()->guard('admin')->user()->id;
        $timezone = ProfileSetting::where('admin_id', $auth_id)->pluck('time_zone')->first() ?? 'UTC';
        // dd("asdfc");
        $date = $request->query('date');
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(PunchReport::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'driver_id', 'punch_in', 'punch_out', 'drivers.first_name as first_name', 'drivers.last_name as last_name'],

            // set columns to searchIn
            ['id', 'punch_in', 'punch_out'],

            function ($query) use ($id, $date, $timezone) {
                $query->join('drivers', 'drivers.id', '=', 'punch_report.driver_id');
                $query->where('punch_report.driver_id', $id);

                if ($date) {
                    $startOfDayUtc = Carbon::parse($date, $timezone)->startOfDay()->setTimezone('UTC');
                    $endOfDayUtc = Carbon::parse($date, $timezone)->endOfDay()->setTimezone('UTC');

                    $query->where(function ($q) use ($startOfDayUtc, $endOfDayUtc) {
                        $q->whereBetween('punch_report.punch_in', [$startOfDayUtc, $endOfDayUtc])
                            ->orWhereBetween('punch_report.punch_out', [$startOfDayUtc, $endOfDayUtc]);
                    });
                }
            }

        );
        // echo "<PRE>";print_r($data);exit;
        $data->each(function ($item) {
            // echo "Punch In: " . $item->punch_in . " | Punch Out: " . $item->punch_out . "\n"; // Debugging output
            if ($item->punch_in != '' && $item->punch_in != NULL && !empty($item->punch_in)) {
                $punchIn = Carbon::parse($item->punch_in);
                $item->setAttribute('punch_in', $punchIn->format('n/j/Y, g:i:s A'));
            } else {
                $punchIn = null;
                $item->setAttribute('punch_in', '');
            }

            // Handle punch_out
            if ($item->punch_out != '' && $item->punch_out != NULL && !empty($item->punch_out)) {
                $punchOut = Carbon::parse($item->punch_out);
                $item->setAttribute('punch_out', $punchOut->format('n/j/Y, g:i:s A'));
            } else {
                // Don't parse empty/null punch_out values
                $punchOut = null;
                $item->setAttribute('punch_out', ''); // or leave it empty as you prefer
            }

            // Calculate total hours only if both punch_in and punch_out are available
            if ($punchIn && $punchOut) {
                if ($punchOut->lessThan($punchIn)) {
                    $punchOut->addDay();
                }

                // Calculate total minutes
                $totalMinutes = $punchIn->diffInMinutes($punchOut);

                // Extract hours and remaining minutes
                $hours = intdiv($totalMinutes, 60); // Full hours
                $minutes = $totalMinutes % 60; // Remaining minutes

                // Format as "Xh Ym"
                $formattedTime = "{$hours}h {$minutes}m";

                $item->setAttribute('total_hours', $formattedTime);
            } else {
                $item->setAttribute('total_hours', '0h 0m');
            }
        });


        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }
        // echo "<PRE>";print_r($data);exit;
        return view('admin.punch-report.index', ['data' => $data, 'id' => $id, 'driver_id' => $id, 'date' => $date, 'timezone' => $timezone,]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        // dd("s");
        $this->authorize('admin.punch-report.create');

        return view('admin.punch-report.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StorePunchReport $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StorePunchReport $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the PunchReport
        $punchReport = PunchReport::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/punch-reports'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/punch-reports');
    }

    /**
     * Display the specified resource.
     *
     * @param PunchReport $punchReport
     * @throws AuthorizationException
     * @return void
     */
    public function show(PunchReport $punchReport)
    {
        $this->authorize('admin.punch-report.show', $punchReport);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param PunchReport $punchReport
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(PunchReport $punchReport)
    {
        // dd("sd");
        $this->authorize('admin.punch-report.edit', $punchReport);


        return view('admin.punch-report.edit', [
            'punchReport' => $punchReport,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePunchReport $request
     * @param PunchReport $punchReport
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdatePunchReport $request, PunchReport $punchReport)
    {
        // dd("szdxf");
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values PunchReport
        $punchReport->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/punch-reports'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/punch-reports');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyPunchReport $request
     * @param PunchReport $punchReport
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy($id, DestroyPunchReport $request, PunchReport $punchReport)
    {
        $punchReport->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyPunchReport $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyPunchReport $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    PunchReport::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }


    public function editReport($punchReport, Request $request)
    {
        // dd("s");
        $adminId = auth()->guard('admin')->user()->id;
        $providerTimeZone = ProfileSetting::where('admin_id', $adminId)->pluck('time_zone')->first() ?? 'UTC';
        $user_date_format = ProfileSetting::where('admin_id', $adminId)->pluck('date_format')->first() ?? 'DD/MM/YYYY';
        $user_time_format = ProfileSetting::where('admin_id', $adminId)->pluck('time_format')->first() ?? 'HH:mm A';

        //         dd($user_date_format,
        // $user_time_format);
        $id = $request->id;
        $attendance = PunchReport::where('id', $id)->first();


        if ($attendance) {
            // Convert punch_in and punch_out from UTC to provider's time zone
            if ($attendance->punch_in) {
                $attendance->punch_in = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->getRawOriginal('punch_in'), 'UTC')
                    ->setTimezone($providerTimeZone)
                    ->format('Y-m-d H:i:s');
            }

            if ($attendance->punch_out) {
                $attendance->punch_out = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->getRawOriginal('punch_out'), 'UTC')
                    ->setTimezone($providerTimeZone)
                    ->format('Y-m-d H:i:s');
            }
        }

        // dd($attendance->punch_out);

        return response()->json([
            'attendance' => $attendance,
            'user_date_format' => $user_date_format,
            'user_time_format' => $user_time_format,
        ]);
    }

    public function updateReport($punchReport, UpdatePunchReport $request)
    {
        $attendance = PunchReport::find($request->report_id);
        $sanitized = $request->getSanitized();

        $adminId = auth()->guard('admin')->user()->id;
        $providerTimeZone = ProfileSetting::where('admin_id', $adminId)->pluck('time_zone')->first() ?? 'UTC';
        $userTimeFormat = ProfileSetting::where('admin_id', $adminId)->pluck('time_format')->first() ?? 'HH:mm';

        // Detect Carbon time format from user setting
        $carbonTimeFormat = ($userTimeFormat === 'hh:mm A') ? 'h:i A' : 'H:i';

        if (!empty($sanitized['punch_in']) && $sanitized['punch_in'] !== 'NaN:NaN') {
            $punchIn = Carbon::createFromFormat("Y-m-d {$carbonTimeFormat}", $sanitized['date'] . ' ' . $sanitized['punch_in'], $providerTimeZone);
            $sanitized['punch_in'] = $punchIn->copy()->timezone('UTC')->format('Y-m-d H:i:s');
        }

        if (!empty($sanitized['punch_out']) && $sanitized['punch_out'] !== 'NaN:NaN') {
            $punchOut = Carbon::createFromFormat("Y-m-d {$carbonTimeFormat}", $sanitized['date'] . ' ' . $sanitized['punch_out'], $providerTimeZone);
            $sanitized['punch_out'] = $punchOut->copy()->timezone('UTC')->format('Y-m-d H:i:s');
        }

        if ($attendance) {
            $attendance->update($sanitized);
        }

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/punch-reports'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/punch-reports');
    }
}
