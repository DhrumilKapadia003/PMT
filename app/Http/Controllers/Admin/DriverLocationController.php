<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DriverLocation\BulkDestroyDriverLocation;
use App\Http\Requests\Admin\DriverLocation\DestroyDriverLocation;
use App\Http\Requests\Admin\DriverLocation\IndexDriverLocation;
use App\Http\Requests\Admin\DriverLocation\StoreDriverLocation;
use App\Http\Requests\Admin\DriverLocation\UpdateDriverLocation;
use App\Models\DriverLocation;
use App\Models\Driver;
use App\Models\Job;
use App\Models\Route;
use App\Models\Vendor;
use Brackets\AdminListing\Facades\AdminListing;
use Carbon\Carbon;
use DateTimeZone;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class DriverLocationController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexDriverLocation $request
     * @return array|Factory|View
     */
    public function index(IndexDriverLocation $request)
    {
        $admin = auth()->user()->hasRole('Administrator');
        $provider = auth()->user()->hasRole('Provider');
        $vendor = auth()->user()->hasRole('Vendor');

        $adminId = auth()->user()->id;
        Log::info('User ID: ' . $adminId);
        Log::info('Role - Admin: ' . ($admin ? 'Yes' : 'No') . ', Provider: ' . ($provider ? 'Yes' : 'No') . ', Vendor: ' . ($vendor ? 'Yes' : 'No'));

        if ($admin) {
            $drivers = Driver::all();
        } elseif ($provider) {
            $providerId = \App\Models\Provider::where('admin_id', $adminId)->value('id');
            $drivers = Driver::where('provider_id', $providerId)->get();
            Log::info("Mapped admin_id {$adminId} to provider_id {$providerId}");
        } elseif ($vendor) {
            $approveProviderId = Vendor::where('admin_id', $adminId)->value('approve_vendor_id');
            $drivers = Driver::where('provider_id', $approveProviderId)->get();
            Log::info("Vendor linked to approve_provider_id: {$approveProviderId}");
        } else {
            $drivers = collect();
            Log::info('No valid role, drivers set to empty.');
        }

        $driverIds = $drivers->pluck('id');
        Log::info('Driver IDs visible to this user: ', $driverIds->toArray());

        $viewer = auth()->guard('admin')->user();
        $ps = DB::table('profile_settings')->where('admin_id', $viewer->id)->first();

        $dateFmt = $this->jsToPhpFormat($ps->date_format ?? 'Y-m-d');
        $timeFmt = $this->jsToPhpFormat($ps->time_format ?? 'H:i');
        $viewerTz = $ps->time_zone ?? 'UTC';
        if (!in_array($viewerTz, DateTimeZone::listIdentifiers())) {
            $viewerTz = 'UTC';
        }

        $search = $request->input('search');
        $jobStatus = $request->input('job_status');
        $searchClause = '';

        if (!empty($search) || ($jobStatus !== null && $jobStatus !== '')) {
            $safeSearch = str_replace("'", "''", $search);
            $statusCondition = ($jobStatus !== null && $jobStatus !== '') ? "AND j.status = {$jobStatus}" : "";

            $searchClause = "AND (
            d.first_name LIKE '%{$safeSearch}%' OR
d.middle_name LIKE '%{$safeSearch}%' OR
d.last_name LIKE '%{$safeSearch}%' OR
CONCAT(d.first_name, ' ', d.middle_name) LIKE '%{$safeSearch}%' OR
CONCAT(d.first_name, ' ', d.last_name) LIKE '%{$safeSearch}%' OR
CONCAT(d.first_name, ' ', d.middle_name, ' ', d.last_name) LIKE '%{$safeSearch}%' OR

            d.phone_number LIKE '%{$safeSearch}%' OR
            d.id IN (

                SELECT DISTINCT r.driver_id
                FROM route r
                INNER JOIN jobs j ON j.route_id = r.id
                LEFT JOIN customers c ON c.id = j.customer_id
                LEFT JOIN vendors v ON v.id = j.vendor_id
                LEFT JOIN services s ON s.id = j.service_id
                WHERE 1=1
                {$statusCondition}
                AND (
                    CONCAT(c.first_name, ' ', c.last_name) LIKE '%{$safeSearch}%' OR
                    v.name LIKE '%{$safeSearch}%' OR
                    s.service_name LIKE '%{$safeSearch}%' OR
                    r.name LIKE '%{$safeSearch}%'
                )
            )
        )";
        }

        // --- Admin Listing Fix ---
        $data = AdminListing::create(DriverLocation::class)->processRequestAndGet(
            $request,
            ['id', 'current_latitude', 'current_longitude', 'driver_id', 'created_at', 'updated_at', 'assistant_id'],
            ['driver.first_name', 'driver.last_name', 'driver.phone_number'],
            function ($query) use ($admin, $provider, $vendor, $driverIds) {
                $query->leftJoin('drivers as driver', 'driver_location.driver_id', '=', 'driver.id');

                if (!$admin && ($provider || $vendor)) {
                    $query->whereIn('driver_location.driver_id', $driverIds);
                }
            }
        );
        Log::info('Total drivers found in AdminListing: ' . $data->count());

        $dayIndex = now()->dayOfWeek;
        $driverIdArray = $driverIds->toArray();
        $driverIdString = count($driverIdArray) ? implode(',', $driverIdArray) : '0';

        $providerFilterClause = '';
        if ($provider) {
            $providerId = \App\Models\Provider::where('admin_id', $adminId)->value('id');
            $providerFilterClause = "AND d.provider_id = {$providerId}";
            Log::info("Provider filter applied in raw query: d.provider_id = {$providerId}");
        }

        $rawQuery = "
        SELECT
            d.id AS driver_id,
            d.first_name,
            d.last_name,
            d.middle_name,
            d.updated_at,
            d.service_ids,
            d.phone_number,
            dl.current_latitude AS latitude,
            dl.current_longitude AS longitude,
            job_data.job_count,
            CASE
                WHEN job_data.job_count > 0 THEN 'red'
                WHEN pr.punch_in IS NOT NULL AND pr.punch_out IS NULL
                     AND da.start_time IS NOT NULL
                     AND TIME(NOW()) BETWEEN da.start_time AND da.end_time THEN 'green'
                ELSE 'black'
            END AS driver_status
        FROM drivers d
        LEFT JOIN (
            SELECT driver_id, MAX(id) AS latest_punch_id
            FROM punch_report
            GROUP BY driver_id
        ) latest_punch ON d.id = latest_punch.driver_id
        LEFT JOIN punch_report pr ON pr.id = latest_punch.latest_punch_id
        LEFT JOIN (
            SELECT r.driver_id, COUNT(j.id) AS job_count
            FROM route r
            INNER JOIN jobs j ON j.route_id = r.id
            WHERE j.status IN (2, 3, 5, 6)
            GROUP BY r.driver_id
        ) job_data ON job_data.driver_id = d.id
        LEFT JOIN driver_availiblity da ON da.driver_id = d.id AND da.days = {$dayIndex}
        LEFT JOIN driver_location dl ON dl.driver_id = d.id
        WHERE d.id IN ({$driverIdString})
        AND dl.current_latitude IS NOT NULL AND dl.current_longitude IS NOT NULL
        {$providerFilterClause}
        {$searchClause}
        ";

        Log::info("Executing raw driver location query: " . $rawQuery);

        $map_drivers = [];
        if (!empty($driverIdArray)) {
            $map_drivers = DB::select($rawQuery);
            Log::info('Drivers fetched from raw query: ' . count($map_drivers));
            foreach ($map_drivers as $drv) {
                Log::info("Driver in map: ID {$drv->driver_id} - {$drv->first_name} {$drv->last_name}");
            }
        }

        $data->load('driver');
        $data->transform(function ($row) use ($viewerTz, $dateFmt, $timeFmt) {
            if ($row->relationLoaded('driver') && $row->driver) {
                $drvUtc = $row->driver->updated_at instanceof Carbon
                    ? $row->driver->updated_at
                    : Carbon::createFromFormat('Y-m-d H:i:s', $row->driver->updated_at, 'UTC');
                $row->driver->updated_at_local = $drvUtc->copy()
                    ->setTimezone($viewerTz)
                    ->format("$dateFmt $timeFmt");
            }
            return $row;
        });

        $map_drivers = collect($map_drivers)->map(function ($item) use ($viewerTz, $dateFmt, $timeFmt) {
            $utc = Carbon::createFromFormat('Y-m-d H:i:s', $item->updated_at, 'UTC');
            $item->updated_at_local = $utc->copy()
                ->setTimezone($viewerTz)
                ->format("$dateFmt $timeFmt");
            return $item;
        });

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return ['bulkItems' => $data->pluck('id')];
            }
            return ['data' => $data, 'map_drivers' => $map_drivers];
        }

        return view('admin.driver-location.index', ['data' => $data, 'map_drivers' => $map_drivers]);
    }






    // public function index(IndexDriverLocation $request)
    // {
    //     $admin = auth()->user()->hasRole('Administrator');
    //     $provider = auth()->user()->hasRole('Provider');

    //     // Fetch driver IDs based on role
    //     if ($provider) {
    //         $id = auth()->guard('admin')->user()->id;
    //         $drivers = Driver::where('created_by', $id)->pluck('id');
    //     } else {
    //         $id = auth()->guard('admin')->user()->id;
    //         $drivers = Driver::where('created_by', $id)->pluck('id');
    //     }

    //     // dd($drivers);

    //     // create and AdminListing instance for a specific model and
    //     $data = AdminListing::create(DriverLocation::class)->processRequestAndGet(
    //         // pass the request with params
    //         $request,

    //         // set columns to query
    //         ['id', 'current_latitude', 'current_longitude', 'driver_id', 'created_at', 'updated_at'],

    //         // set columns to searchIn
    //         ['id', 'current_latitude', 'current_longitude', 'driver_id', 'created_at', 'updated_at']
    //     );

    //     // Filter the data to include only the DriverLocation records for the drivers we fetched
    //     $filteredData = $data->filter(function ($item) use ($drivers) {
    //         return $drivers->contains($item->driver_id);
    //     });

    //     $filteredData->load('driver');

    //     if ($request->ajax()) {
    //         if ($request->has('bulk')) {
    //             return [
    //                 'bulkItems' => $filteredData->pluck('id')
    //             ];
    //         }
    //         return ['data' => $filteredData];
    //     }

    //     return view('admin.driver-location.index', ['data' => $filteredData]);
    // }


    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.driver-location.create');

        return view('admin.driver-location.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreDriverLocation $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreDriverLocation $request)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Store the DriverLocation
        $driverLocation = DriverLocation::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/driver-locations'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/driver-locations');
    }

    /**
     * Display the specified resource.
     *
     * @param DriverLocation $driverLocation
     * @throws AuthorizationException
     * @return void
     */
    public function show(DriverLocation $driverLocation)
    {
        $this->authorize('admin.driver-location.show', $driverLocation);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param DriverLocation $driverLocation
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(DriverLocation $driverLocation)
    {
        $this->authorize('admin.driver-location.edit', $driverLocation);


        return view('admin.driver-location.edit', [
            'driverLocation' => $driverLocation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDriverLocation $request
     * @param DriverLocation $driverLocation
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateDriverLocation $request, DriverLocation $driverLocation)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values DriverLocation
        $driverLocation->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/driver-locations'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/driver-locations');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyDriverLocation $request
     * @param DriverLocation $driverLocation
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyDriverLocation $request, DriverLocation $driverLocation)
    {
        $driverLocation->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyDriverLocation $request
     * @throws Exception
     * @return Response|bool
     */
    public function bulkDestroy(BulkDestroyDriverLocation $request): Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    DriverLocation::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
    public function jsToPhpFormat(string $format): string
    {
        return strtr($format, [
            // date
            'YYYY' => 'Y',
            'YY' => 'y',
            'MM'   => 'm',
            'M'  => 'n',
            'DD'   => 'd',
            'D'  => 'j',

            // time
            'HH'   => 'H',
            'H'  => 'G',
            'hh'   => 'h',
            'h'  => 'g',
            'mm'   => 'i',
            'ss'   => 's',
            'A'    => 'A',  // AM/PM
            'a'    => 'a',
        ]);
    }
}
