<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NewReportsExport;
use Illuminate\Support\Facades\Schema;
use App\Models\Provider;
use App\Models\Vendor;


class NewReportsController extends Controller
{
    // Method to display the reports page
    public function newReports()
    {
        // Fetch all tables from the database
        $tables = DB::select('SHOW TABLES');

        // Specify the list of tables you want to display
        $requiredTables = [
            'customers',
            'services',
            'city',
            'drivers',
            'jobs',
            'provider',
            'route',
            'service_categories',
            'vehicle',
            'vendors',
            'punch_report',
        ];

        // Format table names for display
        $formattedTables = collect($tables)->map(function ($table) {
            $originalName = array_values((array) $table)[0]; // Dynamically fetch table name
            $formattedName = ucwords(str_replace(['_', '-'], ' ', $originalName)); // Format table name

            return [
                'original' => $originalName,
                'formatted' => $formattedName
            ];
        })->filter(function ($table) use ($requiredTables) {
            // Only keep the tables that match the list
            return in_array($table['original'], $requiredTables);
        });

        // Pass the filtered tables data to the view
        return view('admin.new_reports.index', compact('formattedTables'));
    }

    // Fetch columns for the selected table
    public function getColumns($table)
    {
        $columns = DB::getSchemaBuilder()->getColumnListing($table);

        // Define the columns to display for each table
        $displayColumns = [
            'city' => ['name', 'created_by'],
            'customers' => ['first_name', 'last_name', 'phone_number', 'dob', 'gender', 'address', 'created_at', 'insurance_plan', 'notes', 'ssn', 'created_by', 'special_assistant_ids'],
            'drivers' => ['first_name', 'last_name', 'middle_name', 'email', 'phone_number', 'birth_date', 'address', 'created_at', 'age'],
            'jobs' => ['job_date', 'customer_id', 'service_id', 'category_id', 'provider_id', 'created_at', 'price', 'vendor_id', 'pickup_address', 'route_id', 'total_ride_time', 'schedule_time', 'status'],
            'provider' => ['name', 'email', 'phone', 'vendor_id'],
            'route' => ['driver_id', 'vehicle_id', 'provider_id', 'pincode', 'name', 'assistant_id'],
            'services' => ['service_name'],
            'service_categories' => ['category_name', 'created_at'],
            'vehicle' => ['name', 'transport_capacity', 'service_capacity', 'created_at', 'make', 'model', 'license_plate_number', 'vendors_id', 'garaging_site', 'service_category_id', 'provider_id', 'driver_id', 'number', 'year_of_make', 'vehicle_type', 'vin_number'],
            'vendors' => ['name', 'email', 'number', 'address', 'created_at', 'code', 'agency'],
            'punch_report' => ['driver_id', 'punch_in', 'punch_out'],
        ];

        // Filter columns based on the table
        $filteredColumns = isset($displayColumns[$table]) ? $displayColumns[$table] : [];

        return response()->json($filteredColumns);
    }

    // Search data based on filters
    public function searchData(Request $request)
    {
        $table = $request->input('table');
        $searchTerm = $request->input('search', '');
        $dateRange = $request->input('date_range');
        $selectedColumns = $request->input('column'); // Array of selected columns

        if (!$table) {
            return response()->json(['error' => 'Invalid input'], 400);
        }

        // Start query with the defined columns
        $query = DB::table($table);

        $punchDate = $request->input('punch_date');

        if ($punchDate && (in_array('punch_in', $selectedColumns) || in_array('punch_out', $selectedColumns))) {
            $dateField = in_array('punch_in', $selectedColumns) ? 'punch_in' : 'punch_out';
            $query->whereDate($dateField, '=', $punchDate);
        }

        // Perform JOIN operations to fetch names instead of IDs
        if ($table === 'jobs') {
            $query->select([
                'jobs.id as ID',
                'jobs.job_date as Job Date',
                'customers.first_name as Customer Name',
                'services.service_name as Service Name',
                'provider.name as Provider Name',
                'vendors.name as Vendor Name',
                'route.name as Route Name',
                'jobs.pickup_address as Picup Address',
                'jobs.drop_location As Drop Address',
                'jobs.ride_start_time as Start Time',
                'jobs.ride_arrived_time as Arrived Time',
                'jobs.total_ride_time as Ride Time',
                'jobs.scheduled_time as Schedule Time',
                'jobs.price as Price',
                'jobs.status as Status',
                'jobs.created_at as Created Time',
            ])
                ->leftJoin('customers', 'jobs.customer_id', '=', 'customers.id')
                ->leftJoin('services', 'jobs.service_id', '=', 'services.id')
                ->leftJoin('provider', 'jobs.provider_ids', '=', 'provider.id')
                ->leftJoin('vendors', 'jobs.vendor_id', '=', 'vendors.id')
                ->leftJoin('route', 'jobs.route_id', '=', 'route.id');
        } elseif ($table === 'city') {
            $query->select([
                'city.id as ID',
                'city.name as Name',
                'city.created_at as Created Time',
                'admin_users.first_name as Create By',
            ])
                ->leftJoin('admin_users', 'city.created_by', '=', 'admin_users.id');
        } elseif ($table === 'customers') {
            $query->select([
                'customers.id as ID',
                'customers.first_name as First Name',
                'customers.last_name as Last Name',
                'customers.phone_number as Contact Number',
                'special_assistance.name as Special Assistant',
                'customers.gender as Gender',
                'customers.address as Address',
                'customers.dob as Date Of Birth',
                'customers.ssn as SSN',
                'customers.notes as Notes',
                'customers.insurance_plan as Insurance Plan',
                'customers.created_at as Created Time',
                'admin_users.first_name as Created By',
            ])
                ->leftJoin('admin_users', 'customers.created_by', '=', 'admin_users.id')
                ->leftJoin('special_assistance', 'customers.special_assistant_ids', '=', 'special_assistance.id');
        } elseif ($table === 'drivers') {
            $query->select([
                'drivers.id as ID',
                'drivers.first_name as First Name',
                'drivers.middle_name as Middle Name',
                'drivers.last_name as Last Name',
                'drivers.email as Email',
                'drivers.country_code as Country Code',
                'drivers.phone_number as Contact Number',
                'drivers.birth_date as Date Of Birth',
                'drivers.address as Address',
                'drivers.ssn as SSN',
                'drivers.age as Age',
                'drivers.license_number as License Number',
                'drivers.payroll_number as Payroll Number',
                'drivers.contract_start_date as Contract Start',
                'drivers.contract_end_date as Contract End',
                'drivers.working_hours as Working Hours',
                'drivers.salary as Salary',
                'admin_users.first_name as Created By',
                'provider.name as Provider Name',
                'drivers.created_at as Created Time',
            ])
                ->leftJoin('admin_users', 'drivers.created_by', '=', 'admin_users.id')
                ->leftJoin('provider', 'drivers.provider_id', '=', 'provider.id')
                ->where('drivers.employee_type', 0);
        } elseif ($table === 'provider') {
            $query->select([
                'provider.id as ID',
                'provider.name as Name',
                'provider.email as Email',
                'provider.phone as Contact Number',
                'vendors.name as Vendor Name',
                'admin_users.first_name as Created By',
            ])
                ->leftJoin('vendors', 'provider.vendor_id', '=', 'vendors.id')
                ->leftJoin('admin_users', 'provider.admin_id', '=', 'admin_users.id');
        } elseif ($table === 'route') {
            $query->select([
                'route.id as ID',
                'route.name as Name',
                'route.pincode as Pincode',
                'driver.first_name as Driver ',
                'vehicle.name as Vehicle',
                'assistant.first_name as Assistant',
                'provider.name as Provider',
                'admin_users.first_name as Created By',
                'route.description as Description',
                'route.created_at as Created Time'
            ])
                ->leftJoin('drivers as driver', 'route.driver_id', '=', 'driver.id')
                ->leftJoin('provider', 'route.provider_id', '=', 'provider.id')
                ->leftJoin('vehicle', 'route.vehicle_id', '=', 'vehicle.id')
                ->leftJoin('drivers as assistant', 'route.assistant_id', '=', 'assistant.id')
                ->leftJoin('admin_users', 'route.created_by', '=', 'admin_users.id');
        } elseif ($table === 'services') {
            $query->select([
                'services.id as ID',
                'services.service_name as Services',
                'service_categories.category_name as Service Categories',
                'admin_users.first_name as Created By',
                'services.created_at as Created Time'
            ])
                ->leftJoin('service_categories', 'services.category_id', '=', 'service_categories.id')
                ->leftJoin('admin_users', 'services.created_by', '=', 'admin_users.id');
        } elseif ($table === 'service_categories') {
            $query->select([
                'service_categories.id as ID',
                'service_categories.category_name as Category',
                'admin_users.first_name as Created By',
                'service_categories.created_at as Created Time'
            ])
                ->leftJoin('admin_users', 'service_categories.created_by', '=', 'admin_users.id');
        } elseif ($table === 'vehicle') {
            $query->select([
                'vehicle.id as ID',
                'vehicle.name as Name',
                'vehicle.transport_capacity as Transport Capacity',
                'vehicle.service_capacity as Service Capacity',
                'vehicle.make as Make',
                'vehicle.model as Model',
                'vehicle.license_plate_number as Number Plate',
                'vehicle.license_expiry_date as Expire On',
                'vehicle.garaging_site as Garaging Site',
                'vehicle.active_time as Active Time',
                'vehicle.number as Number',
                'vehicle.year_of_make as Year Of Make',
                'vehicle.vehicle_type as Vehicle Type',
                'vehicle.vin_number as VIN',
                'provider.name as Provider Name',
                \DB::raw('GROUP_CONCAT(service_categories.category_name) as category_names'),
                'vehicle.created_at as Created Time'
            ])
                ->leftJoin('provider', 'vehicle.provider_id', '=', 'provider.id')
                ->leftJoin('service_categories', function ($join) {
                    $join->whereRaw("FIND_IN_SET(service_categories.id, vehicle.service_category_ids)");
                })
                ->groupBy([
                    'vehicle.id',
                    'vehicle.name',
                    'vehicle.transport_capacity',
                    'vehicle.service_capacity',
                    'vehicle.make',
                    'vehicle.model',
                    'vehicle.license_plate_number',
                    'vehicle.license_expiry_date',
                    'vehicle.garaging_site',
                    'vehicle.active_time',
                    'vehicle.number',
                    'vehicle.year_of_make',
                    'vehicle.vehicle_type',
                    'vehicle.vin_number',
                    'provider.name',
                    'vehicle.created_at'
                ]);
        } elseif ($table === 'vendors') {
            $query->select([
                'vendors.id as ID',
                'vendors.name as Name',
                'vendors.email as Email',
                'vendors.number as Contact Number',
                'vendors.address as Address',
                'vendors.code as Code',
                'vendors.agency as Agency',
                'vendors.contract_start_date as Contract Start',
                'vendors.contract_end_date as Contract End',
                'vendors.price as Price',
                'city.name as City',
                'creator.first_name as Created By',
                'admin.first_name as Admin',
                'vendors.created_at as Created Time'
            ])
                ->leftJoin('admin_users as creator', 'vendors.created_by', '=', 'creator.id')
                ->leftJoin('admin_users as admin', 'vendors.admin_id', '=', 'admin.id')
                ->leftJoin('city', 'vendors.city_id', '=', 'city.id');
        } elseif ($table === 'punch_report') {
            $query->select([
                'punch_report.id as ID',
                'punch_report.punch_in as PunchIn',
                'punch_report.punch_out as PunchOut',
                'drivers.first_name as Name',
            ])
                ->leftJoin('drivers', 'punch_report.driver_id', '=', 'drivers.id');
        }

        // Apply search filter
        if ($searchTerm && $selectedColumns) {
            if (!is_array($selectedColumns)) {
                $selectedColumns = [$selectedColumns]; // Ensure it's an array
            }

            $searchTerms = array_map('trim', explode(',', $searchTerm)); // Split search terms

            // Mapping of status names to their respective numeric values
            $statusMap = [
                1 => "Pending",
                2 => "In Progress",
                3 => "Accepted",
                4 => "Active",
                5 => "Arriving",
                6 => "Arrived",
                7 => "Canceled",
                8 => "Completed",
                9 => "Upcoming",
                10 => "New Ride Requested",
                11 => "Scheduled"
            ];

            // Reverse map for quick lookup of status name to value
            $statusNameToValue = array_flip($statusMap);

            // Ensure search terms are applied across all selected columns
            $query->where(function ($q) use ($selectedColumns, $searchTerms, $table, $statusNameToValue) {
                foreach ($searchTerms as $term) {
                    $q->where(function ($subQuery) use ($selectedColumns, $term, $table, $statusNameToValue) {
                        foreach ($selectedColumns as $column) {
                            // Handle status search in jobs table
                            if ($column === 'status' && $table === 'jobs') {
                                $statusValue = isset($statusNameToValue[$term]) ? $statusNameToValue[$term] : null;

                                // Only add a condition if the status value exists
                                if ($statusValue !== null) {
                                    $subQuery->orWhere('jobs.status', '=', $statusValue);
                                }
                            } elseif ($column === 'customer_id' && $table === 'jobs') {
                                $subQuery->orWhere('customers.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'provider_id' && ($table === 'jobs' || $table === 'drivers' || $table === 'route' || $table === 'vehicle')) {
                                $subQuery->orWhere('provider.name', 'LIKE', "%$term%");
                            } elseif ($column === 'service_id' && $table === 'jobs') {
                                $subQuery->orWhere('services.service_name', 'LIKE', "%$term%");
                            } elseif ($column === 'vendor_id' && ($table === 'jobs' || $table === 'provider')) {
                                $subQuery->orWhere('vendors.name', 'LIKE', "%$term%");
                            } elseif ($column === 'route_id' && $table === 'jobs') {
                                $subQuery->orWhere('route.name', 'LIKE', "%$term%");
                            } elseif ($column === 'created_by' && ($table === 'city' || $table === 'customers' || $table === 'drivers' || $table === 'route' || $table === 'services' || $table === 'service_categories' || $table === 'vendors')) {
                                $subQuery->orWhere('admin_users.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'admin_id' && ($table === 'provider' || $table === 'vendors')) {
                                $subQuery->orWhere('admin_users.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'vehicle_id' && $table === 'route') {
                                $subQuery->orWhere('vehicle.name', 'LIKE', "%$term%")
                                    ->orWhere('vehicle.model', 'LIKE', "%$term%");
                            } elseif ($column === 'driver_id' && $table === 'route' || $table === 'punch_report') {
                                $subQuery->orWhere('drivers.first_name', 'LIKE', "%$term%")
                                    ->orWhere('drivers.last_name', 'LIKE', "%$term%");
                            } elseif ($column === 'assistant_id' && $table === 'route') {
                                $subQuery->orWhere('drivers.first_name', 'LIKE', "%$term%")
                                    ->orWhere('drivers.last_name', 'LIKE', "%$term%");
                            } elseif ($column === 'category_id' && $table === 'services') {
                                $subQuery->orWhere('service_categories.category_name', 'LIKE', "%$term%");
                            } elseif ($column === 'service_category_ids' && $table === 'vehicle') {
                                $subQuery->orWhere('service_categories.category_name', 'LIKE', "%$term%");
                            } elseif ($column === 'city_id' && $table === 'vendors') {
                                $subQuery->orWhere('city.name', 'LIKE', "%$term%");
                            } elseif ($column === 'special_assistant_ids' && $table === 'customers') {
                                $subQuery->orWhere('special_assistance.name', 'LIKE', "%$term%");
                            } else {
                                $subQuery->orWhere("{$table}.{$column}", 'LIKE', "%$term%");
                            }
                        }
                    });
                }
            });
        }


        // Apply date range filter
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) === 2) {
                $query->whereBetween("{$table}.created_at", [$dates[0] . ' 00:00:00', $dates[1] . ' 23:59:59']);
            }
        }

        $user_id = auth()->guard('admin')->user()->id;
        $provider = Provider::where('admin_id', $user_id)->first();
        // dd($provider);
        $vendor = Vendor::where('created_by', $user_id)->first();
        // dd($vendor);
        $role = auth()->user();
        // dd($role->hasRole('Provider'));

        if ($user_id === 1) {
            $data = $query->get();
        } else {
            if ($table === 'provider') {
                $query->where("{$table}.admin_id", $user_id);
            } elseif ($table === 'services') {
                if ($role->hasRole('Provider')) {
                    $serviceCategoryIds = explode(',', optional($provider)->provider_selected_service_categories ?? '');
                    $query->whereIn("services.category_id", $serviceCategoryIds);
                } elseif ($role->hasRole('Vendor')) {
                    $serviceCategoryIds = explode(',', optional($vendor)->vendor_selected_service_categories ?? '');
                    $query->whereIn("services.category_id", $serviceCategoryIds);
                } else {
                    $query->where("services.created_by", $user_id);
                }
            } elseif ($table === 'service_categories') {
                if ($role->hasRole('Provider')) {
                    $serviceCategoryIds = explode(',', optional($provider)->provider_selected_service_categories ?? '');
                    $query->whereIn("service_categories.id", $serviceCategoryIds);
                } elseif ($role->hasRole('Vendor')) {
                    $serviceCategoryIds = explode(',', optional($vendor)->vendor_selected_service_categories ?? '');
                    $query->whereIn("service_categories.id", $serviceCategoryIds);
                } else {
                    $query->where("service_categories.created_by", $user_id);
                }
            } elseif ($table === 'vehicle') {
                if ($role->hasRole('Provider')) {
                    $query->where("{$table}.provider_id", $provider->id);
                } elseif ($role->hasRole('Vendor')) {
                    $query->where("{$table}.vendor_id", $vendor->id);
                }
            } elseif ($table === 'punch_report') {
                $query->whereIn("{$table}.driver_id", function ($subquery) use ($user_id) {
                    $subquery->select('id')
                        ->from('drivers')
                        ->where('created_by', $user_id);
                });
            } elseif (in_array($table, ['route', 'jobs', 'drivers', 'vendors', 'customers', 'vehicle'])) {
                $query->where("{$table}.created_by", $user_id)->where("{$table}.is_archive", 0);
            } else {
                $query->where("{$table}.created_by", $user_id);
            }

            $data = $query->get();
        }


        return response()->json($data);

        // return response()->json($data);
        // Debugging: Log the SQL query
        // \Log::info($query->toSql());


    }


    // Export data to Excel
    public function export(Request $request)
    {
        $table = $request->input('table');
        $searchTerm = $request->input('search');
        $dateRange = $request->input('date_range');
        $selectedColumns = $request->input('columns');

        if (!$table) {
            return back()->with('error', 'Please select a table.');
        }

        // Start query with the defined columns
        $query = DB::table($table);

        // Apply JOIN operations based on the table
        if ($table === 'jobs') {
            $query->select([
                'jobs.id as ID',
                'jobs.job_date as Job Date',
                'customers.first_name as Customer Name',
                'services.service_name as Service Name',
                'provider.name as Provider Name',
                'vendors.name as Vendor Name',
                'route.name as Route Name',
                'jobs.pickup_address as Picup Address',
                'jobs.drop_location As Drop Address',
                'jobs.ride_start_time as Start Time',
                'jobs.ride_arrived_time as Arrived Time',
                'jobs.total_ride_time as Ride Time',
                'jobs.scheduled_time as Schedule Time',
                'jobs.status as Status',
                'jobs.created_at as Created Time',
            ])
                ->leftJoin('customers', 'jobs.customer_id', '=', 'customers.id')
                ->leftJoin('services', 'jobs.service_id', '=', 'services.id')
                ->leftJoin('provider', 'jobs.provider_ids', '=', 'provider.id')
                ->leftJoin('vendors', 'jobs.vendor_id', '=', 'vendors.id')
                ->leftJoin('route', 'jobs.route_id', '=', 'route.id');
        } elseif ($table === 'city') {
            $query->select([
                'city.id as ID',
                'city.name as Name',
                'city.created_at as Created Time',
                'admin_users.first_name as Create By',
            ])
                ->leftJoin('admin_users', 'city.created_by', '=', 'admin_users.id');
        } elseif ($table === 'customers') {
            $query->select([
                'customers.id as ID',
                'customers.first_name as First Name',
                'customers.last_name as Last Name',
                'customers.phone_number as Contact Number',
                'customers.gender as Gender',
                'customers.address as Address',
                'customers.dob as Date Of Birth',
                'customers.ssn as SSN',
                'customers.notes as Notes',
                'customers.insurance_plan as Insurance Plan',
                'customers.created_at as Created Time',
                'admin_users.first_name as Created By',
                'special_assistance.name as Special Assistant',
            ])
                ->leftJoin('admin_users', 'customers.created_by', '=', 'admin_users.id')
                ->leftJoin('special_assistance', 'customers.special_assistant_ids', '=', 'special_assistance.id');
        } elseif ($table === 'drivers') {
            $query->select([
                'drivers.id as ID',
                'drivers.first_name as First Name',
                'drivers.middle_name as Middle Name',
                'drivers.last_name as Last Name',
                'drivers.email as Email',
                'drivers.country_code as Country Code',
                'drivers.phone_number as Contact Number',
                'drivers.birth_date as Date Of Birth',
                'drivers.address as Address',
                'drivers.ssn as SSN',
                'drivers.age as Age',
                'drivers.license_number as License Number',
                'drivers.payroll_number as Payroll Number',
                'drivers.contract_start_date as Contract Start',
                'drivers.contract_end_date as Contract End',
                'drivers.working_hours as Working Hours',
                'drivers.salary as Salary',
                'drivers.payroll_number as Payroll Number',
                'admin_users.first_name as Created By',
                'provider.name as Provider Name',
                'drivers.created_at as Created Time',
            ])
                ->leftJoin('admin_users', 'drivers.created_by', '=', 'admin_users.id')
                ->leftJoin('provider', 'drivers.provider_id', '=', 'provider.id')
                ->where('drivers.employee_type', 0);
        } elseif ($table === 'provider') {
            $query->select([
                'provider.id as ID',
                'provider.name as Name',
                'provider.email as Email',
                'provider.phone as Contact Number',
                'vendors.name as Vendor Name',
                'admin_users.first_name as Created By',
            ])
                ->leftJoin('vendors', 'provider.vendor_id', '=', 'vendors.id')
                ->leftJoin('admin_users', 'provider.admin_id', '=', 'admin_users.id');
        } elseif ($table === 'route') {
            $query->select([
                'route.id as ID',
                'route.name as Name',
                'route.pincode as Pincode',
                'driver.first_name as Driver ',
                'vehicle.name as Vehicle',
                'assistant.first_name as Assistant',
                'provider.name as Provider',
                'admin_users.first_name as Created By',
                'route.description as Description',
                'route.created_at as Created Time'
            ])
                ->leftJoin('drivers as driver', 'route.driver_id', '=', 'driver.id')
                ->leftJoin('provider', 'route.provider_id', '=', 'provider.id')
                ->leftJoin('vehicle', 'route.vehicle_id', '=', 'vehicle.id')
                ->leftJoin('drivers as assistant', 'route.assistant_id', '=', 'assistant.id')
                ->leftJoin('admin_users', 'route.created_by', '=', 'admin_users.id');
        } elseif ($table === 'services') {
            $query->select([
                'services.id as ID',
                'services.service_name as Services',
                'service_categories.category_name as Service Categories',
                'admin_users.first_name as Created By',
                'services.created_at as Created Time'
            ])
                ->leftJoin('service_categories', 'services.category_id', '=', 'service_categories.id')
                ->leftJoin('admin_users', 'services.created_by', '=', 'admin_users.id');
        } elseif ($table === 'service_categories') {
            $query->select([
                'service_categories.id as ID',
                'service_categories.category_name as Category',
                'admin_users.first_name as Created By',
                'service_categories.created_at as Created Time'
            ])
                ->leftJoin('admin_users', 'service_categories.created_by', '=', 'admin_users.id');
        } elseif ($table === 'vehicle') {
            $query->select([
                'vehicle.id as ID',
                'vehicle.name as Name',
                'vehicle.transport_capacity as Transport Capacity',
                'vehicle.service_capacity as Service Capacity',
                'vehicle.make as Make',
                'vehicle.model as Model',
                'vehicle.license_plate_number as Number Plate',
                'vehicle.license_expiry_date as Expire On',
                'vehicle.garaging_site as Garaging Site',
                'vehicle.active_time as Active Time',
                'vehicle.number as Number',
                'vehicle.year_of_make as Year Of Make',
                'vehicle.vehicle_type as Vehicle Type',
                'vehicle.vin_number as VIN',
                'provider.name as Provider Name',
                \DB::raw('GROUP_CONCAT(service_categories.category_name) as category_names'),
                'vehicle.created_at as Created Time'
            ])
                ->leftJoin('provider', 'vehicle.provider_id', '=', 'provider.id')
                ->leftJoin('service_categories', function ($join) {
                    $join->whereRaw("FIND_IN_SET(service_categories.id, vehicle.service_category_ids)");
                })
                ->groupBy([
                    'vehicle.id',
                    'vehicle.name',
                    'vehicle.transport_capacity',
                    'vehicle.service_capacity',
                    'vehicle.make',
                    'vehicle.model',
                    'vehicle.license_plate_number',
                    'vehicle.license_expiry_date',
                    'vehicle.garaging_site',
                    'vehicle.active_time',
                    'vehicle.number',
                    'vehicle.year_of_make',
                    'vehicle.vehicle_type',
                    'vehicle.vin_number',
                    'provider.name',
                    'vehicle.created_at'
                ]);
        } elseif ($table === 'vendors') {
            $query->select([
                'vendors.id as ID',
                'vendors.name as Name',
                'vendors.email as Email',
                'vendors.number as Contact Number',
                'vendors.address as Address',
                'vendors.code as Code',
                'vendors.agency as Agency',
                'vendors.contract_start_date as Contract Start',
                'vendors.contract_end_date as Contract End',
                'vendors.price as Price',
                'city.name as City',
                'creator.first_name as Created By',
                'admin.first_name as Admin',
                'vendors.created_at as Created Time'
            ])
                ->leftJoin('admin_users as creator', 'vendors.created_by', '=', 'creator.id')
                ->leftJoin('admin_users as admin', 'vendors.admin_id', '=', 'admin.id')
                ->leftJoin('city', 'vendors.city_id', '=', 'city.id');
        } elseif ($table === 'punch_report') {
            $query->select([
                'punch_report.id as ID',
                'punch_report.punch_in as PunchIn',
                'punch_report.punch_out as PunchOut',
                'drivers.first_name as Driver',
            ])
                ->leftJoin('drivers', 'punch_report.driver_id', '=', 'drivers.id');
        }

        // Apply search filter
        if ($searchTerm && $selectedColumns) {
            if (!is_array($selectedColumns)) {
                $selectedColumns = [$selectedColumns]; // Ensure it's an array
            }

            $searchTerms = array_map('trim', explode(',', $searchTerm)); // Split search terms

            // Mapping of status names to their respective numeric values
            $statusMap = [
                1 => "Pending",
                2 => "In Progress",
                3 => "Accepted",
                4 => "Active",
                5 => "Arriving",
                6 => "Arrived",
                7 => "Canceled",
                8 => "Completed",
                9 => "Upcoming",
                10 => "New Ride Requested",
                11 => "Scheduled"
            ];

            // Reverse map for quick lookup of status name to value
            $statusNameToValue = array_flip($statusMap);

            // Ensure search terms are applied across all selected columns
            $query->where(function ($q) use ($selectedColumns, $searchTerms, $table, $statusNameToValue) {
                foreach ($searchTerms as $term) {
                    $q->where(function ($subQuery) use ($selectedColumns, $term, $table, $statusNameToValue) {
                        foreach ($selectedColumns as $column) {
                            // Handle status search in jobs table
                            if ($column === 'status' && $table === 'jobs') {
                                $statusValue = isset($statusNameToValue[$term]) ? $statusNameToValue[$term] : null;

                                // Only add a condition if the status value exists
                                if ($statusValue !== null) {
                                    $subQuery->orWhere('jobs.status', '=', $statusValue);
                                }
                            } elseif ($column === 'customer_id' && $table === 'jobs') {
                                $subQuery->orWhere('customers.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'provider_id' && ($table === 'jobs' || $table === 'drivers' || $table === 'route' || $table === 'vehicle')) {
                                $subQuery->orWhere('provider.name', 'LIKE', "%$term%");
                            } elseif ($column === 'service_id' && $table === 'jobs') {
                                $subQuery->orWhere('services.service_name', 'LIKE', "%$term%");
                            } elseif ($column === 'vendor_id' && ($table === 'jobs' || $table === 'provider')) {
                                $subQuery->orWhere('vendors.name', 'LIKE', "%$term%");
                            } elseif ($column === 'route_id' && $table === 'jobs') {
                                $subQuery->orWhere('route.name', 'LIKE', "%$term%");
                            } elseif ($column === 'created_by' && ($table === 'city' || $table === 'customers' || $table === 'drivers' || $table === 'route' || $table === 'services' || $table === 'service_categories' || $table === 'vendors')) {
                                $subQuery->orWhere('admin_users.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'admin_id' && ($table === 'provider' || $table === 'vendors')) {
                                $subQuery->orWhere('admin_users.first_name', 'LIKE', "%$term%");
                            } elseif ($column === 'vehicle_id' && $table === 'route') {
                                $subQuery->orWhere('vehicle.name', 'LIKE', "%$term%")
                                    ->orWhere('vehicle.model', 'LIKE', "%$term%");
                            } elseif ($column === 'driver_id' && $table === 'route' || $table === 'punch_report') {
                                $subQuery->orWhere('drivers.first_name', 'LIKE', "%$term%")
                                    ->orWhere('drivers.last_name', 'LIKE', "%$term%");
                            } elseif ($column === 'assistant_id' && $table === 'route') {
                                $subQuery->orWhere('drivers.first_name', 'LIKE', "%$term%")
                                    ->orWhere('drivers.last_name', 'LIKE', "%$term%");
                            } elseif ($column === 'category_id' && $table === 'services') {
                                $subQuery->orWhere('service_categories.category_name', 'LIKE', "%$term%");
                            } elseif ($column === 'service_category_ids' && $table === 'vehicle') {
                                $subQuery->orWhere('service_categories.category_name', 'LIKE', "%$term%");
                            } elseif ($column === 'city_id' && $table === 'vendors') {
                                $subQuery->orWhere('city.name', 'LIKE', "%$term%");
                            } elseif ($column === 'special_assistant_ids' && $table === 'customers') {
                                $subQuery->orWhere('special_assistance.name', 'LIKE', "%$term%");
                            } else {
                                $subQuery->orWhere("{$table}.{$column}", 'LIKE', "%$term%");
                            }
                        }
                    });
                }
            });
        }

        // Apply date range filter
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) === 2) {
                $query->whereBetween("{$table}.created_at", [$dates[0] . ' 00:00:00', $dates[1] . ' 23:59:59']);
            }
        }

        // Fetch the filtered data
        $user_id = auth()->guard('admin')->user()->id;
        $provider = Provider::where('admin_id', $user_id)->first();
        // dd($provider);
        $vendor = Vendor::where('created_by', $user_id)->first();
        // dd($vendor);
        $role = auth()->user();
        // dd($role->hasRole('Provider'));

        if ($user_id == 1) {
            $data = $query->get();
        } else {
            if ($table === 'provider') {
                $query->where("{$table}.admin_id", $user_id);
            } elseif ($table === 'services') {
                if ($role->hasRole('Provider')) {
                    $serviceCategoryIds = explode(',', optional($provider)->provider_selected_service_categories ?? '');
                    $query->whereIn("services.category_id", $serviceCategoryIds);
                } elseif ($role->hasRole('Vendor')) {
                    $serviceCategoryIds = explode(',', optional($vendor)->vendor_selected_service_categories ?? '');
                    $query->whereIn("services.category_id", $serviceCategoryIds);
                } else {
                    $query->where("services.created_by", $user_id);
                }
            } elseif ($table === 'service_categories') {
                if ($role->hasRole('Provider')) {
                    $serviceCategoryIds = explode(',', optional($provider)->provider_selected_service_categories ?? '');
                    $query->whereIn("service_categories.id", $serviceCategoryIds);
                } elseif ($role->hasRole('Vendor')) {
                    $serviceCategoryIds = explode(',', optional($vendor)->vendor_selected_service_categories ?? '');
                    $query->whereIn("service_categories.id", $serviceCategoryIds);
                } else {
                    $query->where("service_categories.created_by", $user_id);
                }
            } elseif ($table === 'vehicle') {
                if ($role->hasRole('Provider')) {
                    $query->where("{$table}.provider_id", $provider->id);
                } elseif ($role->hasRole('Vendor')) {
                    $query->where("{$table}.vendor_id", $vendor->id);
                }
            } elseif ($table === 'punch_report') {
                $query->whereIn("{$table}.driver_id", function ($subquery) use ($user_id) {
                    $subquery->select('id')
                        ->from('drivers')
                        ->where('created_by', $user_id);
                });
            } else {
                $query->where("{$table}.created_by", $user_id);
            }

            $data = $query->get();
        }

        $statusMapping = [
            1 => "Pending",
            2 => "In Progress",
            3 => "Accepted",
            4 => "Active",
            5 => "Arriving",
            6 => "Arrived",
            7 => "Canceled",
            8 => "Completed",
            9 => "Upcoming",
            10 => "New Ride Requested",
            11 => "Scheduled",
        ];
        // dd($data);
        $data = $data->map(function ($item) use ($statusMapping) {
            if (isset($item->Status) && isset($statusMapping[$item->Status])) {
                $item->Status = $statusMapping[$item->Status];
            }
            return $item;
        });


        // Get the column names for the Excel header
        $columns = array_keys((array) $data->first());

        // Pass the filtered data and columns to the export class
        return Excel::download(new NewReportsExport($data, $columns), "{$table}_report.xlsx");
    }


    public function getAllColumns($table)
    {
        switch ($table) {
            case 'city':
                $columns = ['id', 'name', 'created_at'];
                break;

            case 'customers':
                $columns = ['id', 'first_name', 'last_name', 'phone_number', 'gender', 'address', 'created_at', 'dob'];
                break;

            case 'drivers':
                $columns = ['id', 'first_name', 'last_name', 'middle_name', 'age', 'email', 'phone_number', 'birth_date', 'address', 'created_at', 'license_number', 'expiry_date', 'contract_start_date', 'contract_end_date', 'working_hours', 'salary'];
                break;

            case 'jobs':
                $columns = [
                    'id',
                    'job_date',
                    'customer_id',
                    'service_id',
                    'drop_location',
                    'provider_ids',
                    'status',
                    'price',
                    'created_at',
                    'pickup_address',
                    'vendor_id',
                    'route_id',
                    'ride_start_time',
                    'ride_arrived_time',
                    'total_ride_time',
                    'scheduled_time'
                ];
                break;

            case 'provider':
                $columns = ['id', 'name', 'email', 'phone'];
                break;

            case 'route':
                $columns = [
                    'id',
                    'driver_id',
                    'vehicle_id',
                    'provider_id',
                    'pincode',
                    'created_at'
                ];
                break;

            case 'service_categories':
                $columns = ['id', 'category_name', 'created_at'];
                break;

            case 'services':
                $columns = [
                    'id',
                    'category_id',
                    'service_name',
                    'created_at',
                    'fixed_fare',
                    'base_fare',
                    'visit_fare',
                    'price_per_hour',
                    'price_per_km',
                    'price_per_min'
                ];
                break;

            case 'vendors':
                $columns = ['id', 'name', 'email', 'number', 'address', 'code', 'agency', 'contract_start_date', 'contract_end_date', 'created_at'];
                break;

            case 'vehicle':
                $columns = [
                    'id',
                    'name',
                    'transport_capacity',
                    'service_capacity',
                    'created_at',
                    'make',
                    'model',
                    'license_plate_number',
                    'license_expiry_date',
                    'garaging_site',
                    'number',
                    'year_of_make',
                    'vehicle_type',
                    'vin_number'
                ];
                break;

            default:
                return response()->json(['error' => 'Invalid table selected'], 400);
        }

        // dd($columns);

        return response()->json($columns);
    }

    // private function applyJoins(&$query, $table)
    // {
    //     switch ($table) {
    //         case 'city':
    //         case 'customers':
    //         case 'drivers':
    //         case 'jobs':
    //         case 'route':
    //         case 'service_categories':
    //         case 'services':
    //             $query->leftJoin('admin_users', "{$table}.created_by", '=', 'admin_users.id')
    //                 ->addSelect("admin_users.first_name as created_by_name");
    //             break;

    //         case 'drivers':
    //         case 'route':
    //         case 'vehicle':
    //             $query->leftJoin('provider', "{$table}.provider_id", '=', 'provider.id')
    //                 ->addSelect("provider.name as Provider Name");
    //             break;

    //         case 'jobs':
    //             $query->leftJoin('customers', "jobs.customer_id", '=', 'customers.id')
    //                 ->addSelect("customers.first_name as customer_name")
    //                 ->leftJoin('service_categories', "jobs.category_id", '=', 'service_categories.id')
    //                 ->addSelect("service_categories.category_name as category_name")
    //                 ->leftJoin('services', "jobs.service_id", '=', 'services.id')
    //                 ->addSelect("services.service_name as service_name")
    //                 ->leftJoin('vehicle', "jobs.vehicle_id", '=', 'vehicle.id')
    //                 ->addSelect("vehicle.name as vehicle_name")
    //                 ->leftJoin('drivers', "jobs.driver_id", '=', 'drivers.id')
    //                 ->addSelect("drivers.first_name as driver_name")
    //                 ->leftJoin('vendors', "jobs.vendor_id", '=', 'vendors.id')
    //                 ->addSelect("vendors.name as Vendor Name")
    //                 ->leftJoin('route', "jobs.route_id", '=', 'route.id')
    //                 ->addSelect("route.name as Route Name");
    //             break;

    //         case 'provider':
    //             $query->leftJoin('vendors', "provider.vendor_id", '=', 'vendors.id')
    //                 ->addSelect("vendors.name as Vendor Name")
    //                 ->leftJoin('admin_users', "provider.admin_id", '=', 'admin_users.id')
    //                 ->addSelect("admin_users.first_name as admin_name");
    //             break;

    //         case 'route':
    //             $query->leftJoin('provider', "route.provider_id", '=', 'provider.id')
    //                 ->addSelect("provider.name as Provider Name")
    //                 ->leftJoin('drivers', "route.assistant_id", '=', 'drivers.id')
    //                 ->addSelect("drivers.first_name as assistant_name");
    //             break;

    //         case 'vendors':
    //             $query->leftJoin('admin_users', "vendors.admin_id", '=', 'admin_users.id')
    //                 ->addSelect("admin_users.first_name as admin_name");
    //             break;

    //         case 'special_assistance':
    //             $query->leftJoin('special_assistance', "special_assistance.special_assistance_id", '=', 'special_assistance.id')
    //                 ->addSelect("special_assistance.name as special_assistance_name");
    //             break;
    //     }
    // }

    // public function getJobData()
    // {
    //     $jobs = DB::table('jobs')
    //         ->join('customers', 'jobs.customer_id', '=', 'customers.id')
    //         ->join('services', 'jobs.service_id', '=', 'services.id')
    //         ->join('providers', 'jobs.provider_id', '=', 'providers.id')
    //         ->join('vendors', 'jobs.vendor_id', '=', 'vendors.id')
    //         ->join('routes', 'jobs.route_id', '=', 'routes.id')
    //         ->select([
    //             'jobs.id',
    //             'jobs.job_date',
    //             'customers.first_name as customer_name',
    //             'services.service_name as service_name',
    //             'jobs.drop_location',
    //             'providers.name as Provider Name',
    //             'jobs.status',
    //             'jobs.created_at',
    //             'jobs.pickup_address',
    //             'vendors.name as Vendor Name',
    //             'routes.name as Route Name',
    //             'jobs.ride_start_time',
    //             'jobs.ride_arrived_time',
    //             'jobs.total_ride_time',
    //             'jobs.scheduled_time'
    //         ])
    //         ->get();

    //     return response()->json($jobs);
    // }
}
