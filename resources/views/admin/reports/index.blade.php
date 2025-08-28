@extends('brackets/admin-ui::admin.layout.default')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

@section('title', 'Reports')

@section('body')
    <div class="container-fluid">
        <div class="card-header">
            <i class="fa fa-align-justify"></i> {{ trans('Reports') }}
        </div>

        <div class="card mt-3">
            <div class="card-block">

                <!-- Filters -->
                <form method="GET" action="{{ route('admin_reports') }}" class="row g-3 mb-4">
                    <!-- Existing filters... -->

                    <!-- New filters -->
                    <div class="col-md-3">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-control">
                            <option value="">Select Customer</option>
                            @foreach ($jobs as $j)
                                @if ($j->customer)
                                    <option value="{{ $j->customer->id }}"
                                        {{ request('customer_id') == $j->customer->id ? 'selected' : '' }}>
                                        {{ $j->customer->first_name }} {{ $j->customer->middle_name }}
                                        {{ $j->customer->last_name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>



                    <div class="col-md-3">
                        <label for="service_id" class="form-label">Service</label>
                        <select name="service_id" id="service_id" class="form-control">
                            <option value="">Select Service</option>
                            @foreach ($jobs as $j)
                                @if ($j->service)
                                    <option value="{{ $j->service->id }}"
                                        {{ request('service_id') == $j->service->id ? 'selected' : '' }}>
                                        {{ $j->service->service_name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="employee_type" class="form-label">Employee Type</label>
                        <select name="employee_type" id="employee_type" class="form-control">
                            <option value="">Select Employee Type</option>
                            <option value="0" {{ request('employee_type') == '0' ? 'selected' : '' }}>Driver</option>
                            <option value="1" {{ request('employee_type') == '1' ? 'selected' : '' }}>Assistant
                            </option>
                            <option value="2" {{ request('employee_type') == '2' ? 'selected' : '' }}>Job Applicant
                            </option>
                        </select>
                    </div>


                    <div class="col-md-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach ($jobs as $j)
                                @if ($j->category)
                                    <option value="{{ $j->category->id }}"
                                        {{ request('category_id') == $j->category->id ? 'selected' : '' }}>
                                        {{ $j->category->category_name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mt-3 mb-3">
                        <label for="vendor_id" class="form-label">Vendors</label>
                        <select name="vendor_id" id="vendor_id" class="form-control">
                            <option value="">Select Vendors</option>
                            @foreach ($jobs as $j)
                                @if ($j->vendor)
                                    <option value="{{ $j->vendor->id }}"
                                        {{ request('vendor_id') == $j->vendor->id ? 'selected' : '' }}>
                                        {{ $j->vendor->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-3 mt-3 mb-3">
                        <label for="job_date" class="form-label">Job Date</label>
                        <input type="datetime-local" name="job_date" id="job_date" class="form-control"
                            value="{{ request('job_date') ? \Carbon\Carbon::parse(request('job_date'))->format('Y-m-d\H:i') : '' }}">

                    </div>

                    <div class="col-md-3 mt-3 mb-3">
                        <label for="status" class="form-label">Job Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">Select Status</option>
                            @foreach ($status as $key => $value)
                                <option value="{{ $key }}" {{ old('status') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mt-3 mb-3">
                        <label for="vehicle_id" class="form-label">Vehicle</label>
                        <select name="vehicle_id" id="vehicle_id" class="form-control">
                            <option value="">Select Vehicle</option>
                            @foreach ($jobs as $j)
                                @if ($j->vehicle)
                                    <option value="{{ $j->vehicle->id }}"
                                        {{ request('vehicle_id') == $j->vehicle->id ? 'selected' : '' }}>
                                        {{ $j->vehicle->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>


                    <!-- Submit and Export buttons -->
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-outline-primary">Apply</button>
                        <button type="reset" class="btn btn-outline-success"
                            onclick="window.location.href='{{ route('admin_reports') }}'" title="Refresh">
                            Reset Filter <i class="fa-solid fa-arrows-rotate text-outline-success"></i>
                        </button>
                    </div>

                </form>


                <!-- Table -->

                <div class="d-flex justify-content-end mb-4">
                    <a href="{{ route('reports_export', request()->query()) }}" title="Export in Excel">
                        <i class="fa-solid fa-file-excel fa-2xl" style="color: #00ff1e;"></i>
                    </a>
                </div>



                <div class="table-responsive">
                    <table id="jobTable" class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Route Name</th>
                                <th>Request Date</th>
                                <th>Driver</th>
                                <th>Price </th>
                                {{-- <th>Totale Charge </th> --}}
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jobs as $job)
                                <tr>
                                    <td>{{ $job->id }}</td>
                                    <td>{{ $job->route->name ?? 'N/A' }}</td>
                                    <td>{{ $job->created_at->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
                                    <td>{{ $job->driver->first_name ?? 'N/A' }} {{ $job->driver->last_name ?? '' }}</td>
                                    <td>{{ $job->price ?? 'N/A' }}</td>
                                    {{-- <td>{{ $job->total_charged ?? 'N/A' }}</td> --}}
                                    <td>
                                        @php
                                            $statuses = [
                                                1 => 'Pending',
                                                2 => 'In Progress',
                                                3 => 'Accepted',
                                                4 => 'Active',
                                                5 => 'Arriving',
                                                6 => 'Arrived',
                                                7 => 'Canceled',
                                                8 => 'Completed',
                                                9 => 'Upcoming',
                                                10 => 'New Ride Requested',
                                                11 => 'Scheduled',
                                            ];

                                            $statusColors = [
                                                1 => 'warning',
                                                2 => 'warning',
                                                3 => 'success',
                                                4 => 'secondary',
                                                5 => 'info',
                                                6 => 'info',
                                                7 => 'danger',
                                                8 => 'success',
                                                9 => 'info',
                                                10 => 'primary',
                                                11 => 'primary',
                                            ];

                                            $jobStatus = $job->status;
                                            $statusText = $statuses[$jobStatus] ?? 'Unknown';
                                            $badgeColor = $statusColors[$jobStatus] ?? 'secondary';
                                        @endphp

                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4 container-fluid">
        <div class="pagination-text">
            Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} entries
        </div>

        <div class="pagination-numbers">
            {{ $jobs->onEachSide(1)->links('vendor.pagination.custom') }}
        </div>
    </div>


    <script>
        $(document).ready(function() {
            $('#jobTable').DataTable();
        });
    </script>

@endsection
