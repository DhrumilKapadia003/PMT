<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DailyAttendance\BulkDestroyDailyAttendance;
use App\Http\Requests\Admin\DailyAttendance\DestroyDailyAttendance;
use App\Http\Requests\Admin\DailyAttendance\IndexDailyAttendance;
use App\Http\Requests\Admin\DailyAttendance\StoreDailyAttendance;
use App\Http\Requests\Admin\DailyAttendance\UpdateDailyAttendance;
use App\Http\Requests\Admin\Driver\IndexDriver;
use App\Models\DailyAttendance;
use App\Models\Driver;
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
use Request;

class DailyAttendanceController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexDailyAttendance $request
     * @return array|Factory|View
     */
    public function index(IndexDailyAttendance $request)
    {
        // dd('df');
        // create and AdminListing instance for a specific model and
        // $data = AdminListing::create(DailyAttendance::class)->processRequestAndGet(
        //     // pass the request with params
        //     $request,

        //     // set columns to query
        //     [''],

        //     // set columns to searchIn
        //     ['']
        // );
        $data = PunchReport::all()->map(function ($punch) {
            return [
                'title' => "Punch In: " . $punch->punch_in . " - Punch Out: " . $punch->punch_out,
                'start' => $punch->punch_in,
                'end' => $punch->punch_out,
            ];
        });
        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.daily-attendance.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.daily-attendance.create');

        return view('admin.daily-attendance.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDailyAttendance $request
     * @return array|RedirectResponse|Redirector
     */
    // public function store(StoreDailyAttendance $request)
    // {
    //     $sanitized = $request->getSanitized();

    //     // $date = $sanitized['date'];
    //     // $attendance = DailyAttendance::where('driver_id', $sanitized['driver_id'])
    //     //             ->where(function ($query) use ($date) {
    //     //                 $query->whereDate('punch_in', $date)
    //     //                     ->orWhereDate('punch_out', $date);
    //     //             })
    //     //             ->first();
    //     if (!empty($sanitized['punch_in']) && $sanitized['punch_in'] !== 'NaN:NaN') {
    //         $sanitized['punch_in'] = Carbon::createFromFormat('Y-m-d H:i', $sanitized['date'] . ' ' . $sanitized['punch_in'])->format('Y-m-d H:i:s');
    //     }
    //     if (!empty($sanitized['punch_out']) && $sanitized['punch_out'] !== 'NaN:NaN') {
    //         $sanitized['punch_out'] = Carbon::createFromFormat('Y-m-d H:i', $sanitized['date'] . ' ' . $sanitized['punch_out'])->format('Y-m-d H:i:s');
    //     }
    //     $hasIncomplete = DailyAttendance::where('driver_id', $sanitized['driver_id'])
    //         ->whereDate('punch_in', $sanitized['date'])
    //         ->whereNotNull('punch_in')
    //         ->whereNull('punch_out')
    //         ->exists();

    //     if ($hasIncomplete) {
    //         $message = 'Cannot add new punch-in. Previous punch-out is missing.';
    //         if ($request->ajax()) {
    //             return response()->json(['error' => true, 'message' => $message], 422);
    //         }
    //         return redirect()->back()->withErrors(['error' => $message]);
    //     }
    //     // if ($attendance) {
    //     //     // If record exists, update it
    //     //     $attendance->update($sanitized);
    //     // } else {
    //         // If no record found, create a new one
    //         $attendance = DailyAttendance::create($sanitized);
    //     // }
    //     // Store the DailyAttendance
    //     // $dailyAttendance = DailyAttendance::create($sanitized);

    //     if ($request->ajax()) {
    //         return ['redirect' => url('admin/daily-attendances/drivers'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
    //     }

    //     return redirect('admin/daily-attendances/drivers');
    // }

    public function store(StoreDailyAttendance $request)
    {
        $sanitized = $request->getSanitized();
        $admin = auth()->guard('admin')->user();
        $id = $admin->id;

        // Fetch provider settings once
        $profileSetting = ProfileSetting::where('admin_id', $id)->first();
        $provider_time_zone = $profileSetting->time_zone ?? 'UTC';
        $timeFormat = $profileSetting->time_format ?? 'HH:mm';

        $originalLocalDate = $sanitized['date'];

        // Handle Punch In
        if (!empty($sanitized['punch_in']) && $sanitized['punch_in'] !== 'NaN:NaN') {
            $combined = trim($originalLocalDate . ' ' . trim($sanitized['punch_in']));
            $is12Hour = preg_match('/\s?(AM|PM)$/i', $sanitized['punch_in']);
            $format = $is12Hour ? 'Y-m-d h:i A' : 'Y-m-d H:i';

            try {
                $punchIn = Carbon::createFromFormat($format, $combined, $provider_time_zone);
            } catch (\Carbon\Exceptions\InvalidFormatException $e) {
                dd("Invalid Punch In format", [
                    'expected_format' => $format,
                    'given_value' => $combined,
                    'message' => $e->getMessage()
                ]);
            }

            $punchInUTC = $punchIn->copy()->setTimezone('UTC');
            $sanitized['punch_in'] = $punchInUTC->format('Y-m-d H:i:s');
            $sanitized['date'] = $punchInUTC->toDateString();
        }

        // Handle Punch Out
        if (!empty($sanitized['punch_out']) && $sanitized['punch_out'] !== 'NaN:NaN') {
            $combined = trim($originalLocalDate . ' ' . trim($sanitized['punch_out']));
            $is12Hour = preg_match('/\s?(AM|PM)$/i', $sanitized['punch_out']);
            $format = $is12Hour ? 'Y-m-d h:i A' : 'Y-m-d H:i';

            try {
                $punchOut = Carbon::createFromFormat($format, $combined, $provider_time_zone);
            } catch (\Carbon\Exceptions\InvalidFormatException $e) {
                dd("Invalid Punch Out format", [
                    'expected_format' => $format,
                    'given_value' => $combined,
                    'message' => $e->getMessage()
                ]);
            }

            $punchOutUTC = $punchOut->copy()->setTimezone('UTC');
            $sanitized['punch_out'] = $punchOutUTC->format('Y-m-d H:i:s');
        }

        // Check for incomplete previous punch-in
        $hasIncomplete = DailyAttendance::where('driver_id', $sanitized['driver_id'])
            ->whereDate('punch_in', $sanitized['date'])
            ->whereNotNull('punch_in')
            ->whereNull('punch_out')
            ->exists();

        if ($hasIncomplete) {
            $message = 'Cannot add new punch-in. Previous punch-out is missing.';
            if ($request->ajax()) {
                return response()->json(['error' => true, 'message' => $message], 422);
            }
            return redirect()->back()->withErrors(['error' => $message]);
        }

        // Store attendance
        // dd($sanitized,$request->all(),$provider_time_zone);
        $attendance = DailyAttendance::create($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/daily-attendances/drivers'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded')
            ];
        }

        return redirect('admin/daily-attendances/drivers');
    }



    /**
     * Display the specified resource.
     *
     * @param DailyAttendance $dailyAttendance
     * @throws AuthorizationException
     * @return void
     */
    public function show(DailyAttendance $dailyAttendance)
    {
        $this->authorize('admin.daily-attendance.show', $dailyAttendance);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param DailyAttendance $dailyAttendance
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(DailyAttendance $dailyAttendance)
    {
        $this->authorize('admin.daily-attendance.edit', $dailyAttendance);


        return view('admin.daily-attendance.edit', [
            'dailyAttendance' => $dailyAttendance,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDailyAttendance $request
     * @param DailyAttendance $dailyAttendance
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateDailyAttendance $request, DailyAttendance $dailyAttendance)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values DailyAttendance
        $dailyAttendance->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/daily-attendances'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/daily-attendances');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDailyAttendance $request
     * @param DailyAttendance $dailyAttendance
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyDailyAttendance $request, DailyAttendance $dailyAttendance)
    {
        $dailyAttendance->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDailyAttendance $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDailyAttendance $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DailyAttendance::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function getEvents(Request $request)
    {
        // Fetch the punch report data
        $data = PunchReport::all()->map(function ($punch) {
            return [
                'title' => "In: " . $punch->punch_in->format('H:i') . " - Out: " . ($punch->punch_out ? $punch->punch_out->format('H:i') : 'N/A'),
                'start' => $punch->punch_in->toIso8601String(), // Convert punch_in to ISO8601 format
                'end' => $punch->punch_out ? $punch->punch_out->toIso8601String() : null, // Only set end if punch_out exists
            ];
        });

        // Return as JSON response for Vue.js component
        return response()->json($data);
    }
    public function getAttendance($date, IndexDailyAttendance $request)
    {
        $formattedDate = Carbon::parse($date)->format('Y-m-d');

        $data = AdminListing::create(DailyAttendance::class)->processRequestAndGet(
            $request,
            ['id', 'driver_id', 'punch_in', 'punch_out'],
            ['id', 'punch_in', 'punch_out'],
            function ($query) use ($formattedDate, $request) {
                $adminid = auth()->guard('admin')->user()->id;
                $provider_time_zone = ProfileSetting::where('admin_id', $adminid)->pluck('time_zone')->first() ?? 'UTC';

                $startOfDayUtc = Carbon::parse($formattedDate, $provider_time_zone)->startOfDay()->setTimezone('UTC');
                $endOfDayUtc = Carbon::parse($formattedDate, $provider_time_zone)->endOfDay()->setTimezone('UTC');

                $query->where(function ($q) use ($startOfDayUtc, $endOfDayUtc) {
                    $q->whereBetween('punch_in', [$startOfDayUtc, $endOfDayUtc])
                        ->orWhereBetween('punch_out', [$startOfDayUtc, $endOfDayUtc]);
                });
            }

        );
        $data->load('driver');
        if ($request->ajax()) {
            $paginationData = $data->toArray();
            $paginationData['first_page_url'] = str_replace('{date}', $formattedDate, $paginationData['first_page_url']);
            $paginationData['last_page_url'] = str_replace('{date}', $formattedDate, $paginationData['last_page_url']);
            $paginationData['next_page_url'] = str_replace('{date}', $formattedDate, $paginationData['next_page_url']);
            $paginationData['prev_page_url'] = str_replace('{date}', $formattedDate, $paginationData['prev_page_url']);
            $paginationData['path'] = str_replace('{date}', $formattedDate, $paginationData['path']);

            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $paginationData];
        }

        return view('admin.daily-attendance.details', ['data' => $data, 'date' => $formattedDate]);
    }
    public function drivers(IndexDriver $request)
    {
        // dd('d');
        config(['app.timezone' => 'UTC']);
        // dd(config('app.timezone'));
        $selectedDate = $request->query('date');
        $status1 = 1;
        $adminid = auth()->guard('admin')->user()->id;
        $provider_time_zone = ProfileSetting::where('admin_id', $adminid)->pluck('time_zone')->first();
        $provider_date_format = ProfileSetting::where('admin_id', $adminid)->pluck('date_format')->first() ?? 'DD/MM/YYYY';
        $provider_time_format = ProfileSetting::where('admin_id', $adminid)->pluck('time_format')->first() ?? 'hh:mm';

        // dd($provider_time_zone);
        $data = AdminListing::create(Driver::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            [
                'id',
                'employee_type',
                'first_name',
                'middle_name',
                'last_name',
            ],

            // set columns to searchIn
            [
                'id',
                'employee_type',
                'first_name',
                'middle_name',
                'last_name',
            ],
            function ($query) use ($status1, $adminid) {
                if (!is_null($status1)) {
                    $query->where('status', $status1);
                }

                $admin = auth()->guard('admin')->user();

                if (!$admin->hasRole('Administrator')) {
                    $provider = \App\Models\Provider::where('admin_id', $adminid)->first();
                    if ($provider) {
                        $query->where('provider_id', $provider->id);
                    } else {
                        $query->whereNull('provider_id'); // Or ->whereRaw('1 = 0') to return none
                    }
                }
            }

        );
        // dd($data);

        // $carbonDateFormat = str_replace(['DD', 'MM', 'YYYY'], ['d', 'm', 'Y'], $provider_date_format);
        // $carbonTimeFormat = str_replace(['hh', 'mm', 'A'], ['h', 'i', 'A'], $provider_time_format);
        // $combinedFormat = "$carbonDateFormat $carbonTimeFormat";

        if ($selectedDate) {
            $selectedDate = Carbon::parse($selectedDate)->toDateString();
            // dd($data);
            $user_role = auth()->user()->hasRole('Administrator');
            if ($user_role) {
                $data->each(function ($driver) use ($selectedDate) {
                    // $driver->load([
                    //     'attendances' => function ($query) use ($selectedDate) {
                    //         $query->whereDate('punch_in', $selectedDate)
                    //             ->orWhereDate('punch_out', $selectedDate);
                    //     }
                    // ]);
                    $adminid = auth()->guard('admin')->user()->id;
                    $provider_time_zone = ProfileSetting::where('admin_id', $adminid)->pluck('time_zone')->first();
                    $provider_date_format = ProfileSetting::where('admin_id', $adminid)->pluck('date_format')->first() ?? 'DD/MM/YYYY';
                    $provider_time_format = ProfileSetting::where('admin_id', $adminid)->pluck('time_format')->first() ?? 'hh:mm A';
                    $driver->load([
                        'attendances' => function ($query) use ($selectedDate, $provider_time_zone) {
                            $startOfDayUtc = Carbon::parse($selectedDate, $provider_time_zone)->startOfDay()->setTimezone('UTC');
                            $endOfDayUtc = Carbon::parse($selectedDate, $provider_time_zone)->endOfDay()->setTimezone('UTC');

                            $query->where(function ($q) use ($startOfDayUtc, $endOfDayUtc) {
                                $q->whereBetween('punch_in', [$startOfDayUtc, $endOfDayUtc])
                                    ->orWhereBetween('punch_out', [$startOfDayUtc, $endOfDayUtc]);
                            });
                        }
                    ]);
                    // dd($driver->attendances);


                    $totalMinutes = 0;

                    foreach ($driver->attendances as $attendance) {
                        if ($attendance->punch_in) {
                            $original = $attendance->getRawOriginal('punch_in');
                            // dd($original);
                            $attendance->punch_in = Carbon::parse($original, 'UTC')->addMinutes(330); // +5h30m
                        }

                        if ($attendance->punch_out) {
                            $original = $attendance->getRawOriginal('punch_out');
                            $attendance->punch_out = Carbon::parse($original, 'UTC')->addMinutes(330); // +5h30m
                        }

                        if ($attendance->punch_in && $attendance->punch_out) {
                            $duration = $attendance->punch_out->diffInMinutes($attendance->punch_in);
                            $totalMinutes += $duration;
                        }
                    }


                    $hours = intdiv($totalMinutes, 60);
                    $minutes = $totalMinutes % 60;
                    $driver->total_hours = "{$hours}h {$minutes}m";

                    // dd($driver->attendances, $attendance->punch_in, $attendance->punch_out, $driver->total_hours);
                });
            } else {
                $data->each(function ($driver) use ($selectedDate, $provider_time_zone) {
                    // dd($selectedDate);
                    // $driver->load([
                    //     'attendances' => function ($query) use ($selectedDate) {
                    //         $query->whereDate('punch_in', $selectedDate)
                    //             ->orWhereDate('punch_out', $selectedDate);
                    //     }
                    // ]);

                    $driver->load([
                        'attendances' => function ($query) use ($selectedDate, $provider_time_zone) {
                            $startOfDayUtc = Carbon::parse($selectedDate, $provider_time_zone)->startOfDay()->setTimezone('UTC');
                            $endOfDayUtc = Carbon::parse($selectedDate, $provider_time_zone)->endOfDay()->setTimezone('UTC');

                            $query->where(function ($q) use ($startOfDayUtc, $endOfDayUtc) {
                                $q->whereBetween('punch_in', [$startOfDayUtc, $endOfDayUtc])
                                    ->orWhereBetween('punch_out', [$startOfDayUtc, $endOfDayUtc]);
                            });
                        }
                    ]);


                    $totalMinutes = 0;

                    foreach ($driver->attendances as $attendance) {
                        if ($attendance->punch_in) {
                            $original = $attendance->getRawOriginal('punch_in');
                            $attendance->punch_in = Carbon::parse($original, 'UTC')->setTimezone($provider_time_zone);
                        }

                        if ($attendance->punch_out) {
                            $original = $attendance->getRawOriginal('punch_out');
                            $attendance->punch_out = Carbon::parse($original, 'UTC')->setTimezone($provider_time_zone);
                        }

                        // ✅ Add this part to calculate total duration
                        if ($attendance->punch_in && $attendance->punch_out) {
                            $duration = $attendance->punch_out->diffInMinutes($attendance->punch_in);
                            $totalMinutes += $duration;
                        }
                    }



                    $hours = intdiv($totalMinutes, 60);
                    $minutes = $totalMinutes % 60;
                    $driver->total_hours = "{$hours}h {$minutes}m";

                    // dd($hours,$minutes);
                });
            }
        }

        // dd($data);
        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }
        // echo "<PRE>";print_r($data);exit;
        return view('admin.daily-attendance.drivers', [
            'data' => $data,
            'date' => $selectedDate,
            'provider_time_zone' => $provider_time_zone,
            'provider_date_format' => $provider_date_format,
            'provider_time_format' => $provider_time_format
        ]);
    }
    public function getDriverAttendace($driverId, $date, Request $request)
    {
        // dd($request->all());
        $attendance = DailyAttendance::where('driver_id', $driverId)
            ->where(function ($query) use ($date) {
                $query->whereDate('punch_in', $date)
                    ->orWhereDate('punch_out', $date);
            })
            ->first();

        $timezone = $_GET['timezone'] ?? 'UTC'; // Use default UTC if timezone not provided

        if ($attendance->punch_in) {
            $attendance->punch_in = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->punch_in, 'UTC')
                ->setTimezone($timezone);
        }
        if ($attendance->punch_out) {
            $attendance->punch_out = Carbon::createFromFormat('Y-m-d H:i:s', $attendance->punch_out, 'UTC')
                ->setTimezone($timezone);
        }
        return response()->json($attendance);
    }
}
