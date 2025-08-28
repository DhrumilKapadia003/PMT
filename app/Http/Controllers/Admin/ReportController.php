<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Vendor;
use App\Models\Driver;
use Carbon\Carbon; // Import Carbon for date manipulation

class ReportController extends Controller
{
    //     public function index(Request $request)
    // {
    //     // Get all available vendors and drivers
    //     $vendors = Vendor::all();
    //     $drivers = Driver::all();
    //     $job = Job::all();

    //     // Build the query with filters
    //     $query = Job::query();

    //     // Filter by date range
    //     if ($request->filled('date_start')) {
    //         $dateStart = Carbon::parse($request->input('date_start'))->startOfDay(); // Ensure correct date format
    //         $query->where('job_date', '>=', $dateStart);
    //     }

    //     if ($request->filled('date_end')) {
    //         $dateEnd = Carbon::parse($request->input('date_end'))->endOfDay(); // Ensure correct date format
    //         $query->where('job_date', '<=', $dateEnd);
    //     }

    //     // Filter by customer_id
    //     if ($request->filled('customer_id')) {
    //         $query->where('customer_id', $request->input('customer_id'));
    //     }

    //     if ($request->filled('vendor_id')) {
    //         $query->where('vendor_id', $request->input('vendor_id'));
    //     }

    //     if ($request->filled('driver_id')) {
    //         $query->where('driver_id', $request->input('driver_id'));
    //     }

    //     // Filter by service_id
    //     if ($request->filled('service_id')) {
    //         $query->where('service_id', $request->input('service_id'));
    //     }

    //     // Filter by category_id
    //     if ($request->filled('category_id')) {
    //         $query->where('category_id', $request->input('category_id'));
    //     }

    //     // Filter by start_time
    //     if ($request->filled('start_time')) {
    //         $query->where('start_time', $request->input('start_time'));
    //     }

    //     // Filter by reach_time
    //     if ($request->filled('reach_time')) {
    //         $query->where('reach_time', $request->input('reach_time'));
    //     }

    //     // Filter by driver_id
    //     if ($request->filled('driver_id')) {
    //         $query->where('driver_id', $request->input('driver_id'));
    //     }

    //     // Filter by total_amount
    //     if ($request->filled('total_amount')) {
    //         $query->where('total_amount', $request->input('total_amount'));
    //     }

    //     // Filter by status
    //     if ($request->filled('status')) {
    //         $query->where('status', $request->input('status'));
    //     }

    //     // Filter by created_at date range
    //     if ($request->filled('created_at_start')) {
    //         $createdAtStart = Carbon::parse($request->input('created_at_start'))->startOfDay();
    //         $query->where('created_at', '>=', $createdAtStart);
    //     }

    //     if ($request->filled('created_at_end')) {
    //         $createdAtEnd = Carbon::parse($request->input('created_at_end'))->endOfDay();
    //         $query->where('created_at', '<=', $createdAtEnd);
    //     }

    //     // Filter by updated_at date range
    //     if ($request->filled('updated_at_start')) {
    //         $updatedAtStart = Carbon::parse($request->input('updated_at_start'))->startOfDay();
    //         $query->where('updated_at', '>=', $updatedAtStart);
    //     }

    //     if ($request->filled('updated_at_end')) {
    //         $updatedAtEnd = Carbon::parse($request->input('updated_at_end'))->endOfDay();
    //         $query->where('updated_at', '<=', $updatedAtEnd);
    //     }

    //     // Filter by price
    //     if ($request->filled('price')) {
    //         $query->where('price', $request->input('price'));
    //     }

    //     // Fetch filtered jobs with relations (route, driver, vendor)
    //     $jobs = $query->with(['route', 'driver', 'vendor'])->get();

    //     // Return view with jobs data and filters
    //     return view('admin.reports.index', compact('jobs', 'vendors', 'drivers','job'));
    // }

    public function index(Request $request)
    {
        $vendors = Vendor::all();

        $driversQuery = Driver::query();
        if ($request->filled('employee_type')) {
            $driversQuery->where('employee_type', $request->input('employee_type'));
        }
        $drivers = $driversQuery->get();

        $query = Job::query();

        if ($request->filled('employee_type')) {
            $query->whereHas('driver', function ($query) use ($request) {
                $query->where('employee_type', $request->input('employee_type'));
            });
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->input('vendor_id'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->input('service_id'));
        }

        if ($request->filled('vehicle')) {
            $query->where('vehicle', $request->input('vehicle'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $status = [
            1 => "Pending", 2 => "In Progress", 3 => "Accepted", 4 => "Active",
            5 => "Arriving", 6 => "Arrived", 7 => "Canceled", 8 => "Completed",
            9 => "Upcoming", 10 => "New Ride Requested", 11 => "Scheduled"
        ];

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('job_date')) {
            $jobDate = \Carbon\Carbon::parse($request->input('job_date'))->format('Y-m-d H:i:s');
            $query->where('job_date', $jobDate);
        }

        // Apply pagination
        $jobs = $query->with(['route', 'driver', 'vendor'])->paginate(10);

        return view('admin.reports.index', compact('jobs', 'vendors', 'drivers', 'status'));
    }


    // public function export(Request $request)
    // {
    //     $query = Job::query();

    //     // Filter by date range
    //     if ($request->filled('date_start')) {
    //         $dateStart = Carbon::parse($request->input('date_start'))->startOfDay();
    //         $query->where('created_at', '>=', $dateStart);
    //     }

    //     if ($request->filled('date_end')) {
    //         $dateEnd = Carbon::parse($request->input('date_end'))->endOfDay();
    //         $query->where('created_at', '<=', $dateEnd);
    //     }

    //     // Filter by vendor
    //     if ($request->filled('vendor')) {
    //         $query->where('vendor_id', $request->input('vendor'));
    //     }

    //     // Filter by driver
    //     if ($request->filled('driver')) {
    //         $query->where('driver_id', $request->input('driver'));
    //     }

    //     // Filter by status
    //     if ($request->filled('status')) {
    //         $query->where('status', $request->input('status'));
    //     }

    //     // Fetch filtered jobs with relations
    //     $jobs = $query->with(['route', 'driver', 'vendor'])->get();

    //     // Prepare CSV content
    //     $csvContent = "No,Route Name,Request Date,Driver,Status\n";

    //     $jobs->each(function ($job, $index) use (&$csvContent) {
    //         $routeName = $job->route ? $job->route->name : 'N/A';
    //         $driverName = $job->driver ? $job->driver->name : 'N/A';

    //         $csvContent .= ($index + 1) . ',' .
    //             $routeName . ',' .
    //             $job->created_at->format('Y-m-d H:i:s') . ',' .
    //             $driverName . ',' .
    //             $job->status . "\n";
    //     });


    //     // Return CSV as download
    //     return response()->stream(function () use ($csvContent) {
    //         echo $csvContent;
    //     }, 200, [
    //         "Content-Type" => "text/csv",
    //         "Content-Disposition" => "attachment; filename=report.csv",
    //     ]);
    // }

    public function export(Request $request)
{
    $query = Job::query();

    // Apply the same filters from index
    if ($request->filled('employee_type')) {
        $query->whereHas('driver', function ($query) use ($request) {
            $query->where('employee_type', $request->input('employee_type'));
        });
    }

    if ($request->filled('vendor_id')) {
        $query->where('vendor_id', $request->input('vendor_id'));
    }

    if ($request->filled('customer_id')) {
        $query->where('customer_id', $request->input('customer_id'));
    }

    if ($request->filled('service_id')) {
        $query->where('service_id', $request->input('service_id'));
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->input('category_id'));
    }

    if ($request->filled('status')) {
        $query->where('status', $request->input('status'));
    }

    if ($request->filled('job_date')) {
        $jobDate = Carbon::parse($request->input('job_date'))->format('Y-m-d H:i:s');
        $query->where('job_date', $jobDate);
    }

    // Fetch only filtered jobs with necessary relations
    $jobs = $query->with(['route', 'driver', 'vendor'])->get();

    // Prepare CSV content matching the table
    $csvContent = "No,Route Name,Request Date,Driver,Price,Total Charge,Status\n";

    $jobs->each(function ($job, $index) use (&$csvContent) {
        $routeName = $job->route ? $job->route->name : 'N/A';
        $driverName = $job->driver ? $job->driver->first_name . ' ' . $job->driver->last_name : 'N/A';
        $statusText = [
            1 => "Pending", 2 => "In Progress", 3 => "Accepted", 4 => "Active",
            5 => "Arriving", 6 => "Arrived", 7 => "Canceled", 8 => "Completed",
            9 => "Upcoming", 10 => "New Ride Requested", 11 => "Scheduled"
        ][$job->status] ?? 'Unknown';

        $csvContent .= ($index + 1) . ',' .
            $routeName . ',' .
            $job->created_at->format('Y-m-d H:i:s') . ',' .
            $driverName . ',' .
            ($job->price ?? 'N/A') . ',' .
            ($job->total_charged ?? 'N/A') . ',' .
            $statusText . "\n";
    });

    // Return CSV as download
    return response()->stream(function () use ($csvContent) {
        echo $csvContent;
    }, 200, [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=filtered_report.csv",
    ]);
}

}
