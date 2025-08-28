@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Personal Details')

@section('body')
<div class="card">
    <div class="card-header">
        <i class="fa fa-align-justify"></i> Personal Information
    </div>

    <div class="card-body" v-cloak>
      <div class="row">
        <!-- Left Sidebar -->
        <div class="col-md-4 p-4 text-center">
          @php
            $employeeTypes = [
                0 => 'Driver',
                1 => 'Assistant',
                2 => 'Job Applicant'
            ];
          @endphp
          <div class="card shadow-sm">
              <div class="card-body bg-primary text-white rounded-top">
              <h4>{{ trim(($driver->first_name ?? '') . ' ' . ($driver->last_name ?? '')) ?: 'N/A' }}</h4>
              <p class="text-white"><strong>{{ $employeeTypes[$driver->employee_type] ?? 'Unknown' }}</strong></p>
              </div>
          </div>

          <!-- Cards Section -->
          <div class="mt-4 w-full space-y-3">
            <!-- Location -->
            <div class="card shadow-sm position-relative">
                <div class="card-body d-flex align-items-center justify-content-between position-relative">
                    <div class="text-end w-100">
                        <p class="text-primary mb-0"><strong>LOCATION</strong></p>
                        <p class="{{ empty($driver->address) ? 'text-danger' : 'text-muted' }}">
                            {{ $driver->address ?? 'N/A' }}
                        </p>
                    </div>
                    <i class="bi bi-geo-alt text-secondary fs-4"></i>
                    <div class="vertical-line"></div> <!-- Vertical Line -->
                </div>
            </div>

            <!-- Email -->
            <div class="card shadow-sm position-relative">
                <div class="card-body d-flex align-items-center justify-content-between position-relative">
                    <div class="text-end w-100">
                        <p class="text-primary mb-0"><strong>EMAIL</strong></p>
                        <p class="{{ empty($driver->email) ? 'text-danger' : 'text-muted' }}">
                            {{ $driver->email ?? 'N/A' }}
                        </p>
                    </div>
                    <i class="bi bi-envelope text-secondary fs-4"></i>
                    <div class="vertical-line"></div> <!-- Vertical Line -->
                </div>
            </div>

            <!-- Phone -->
            <div class="card shadow-sm position-relative">
                <div class="card-body d-flex align-items-center justify-content-between position-relative">
                    <div class="text-end w-100">
                        <p class="text-primary mb-0"><strong>Country Code</strong></p>
                        <p class="{{ empty($driver->country_code) ? 'text-danger' : 'text-muted' }}">
                            {{ $driver->country_code ?? 'N/A' }}
                        </p>
                        <p class="text-primary mb-0"><strong>PHONE</strong></p>
                        <p class="{{ empty($driver->phone_number) ? 'text-danger' : 'text-muted' }}">
                            {{ $driver->phone_number ?? 'N/A' }}
                        </p>
                    </div>
                    <i class="bi bi-telephone text-secondary fs-4"></i>
                    <div class="vertical-line"></div> <!-- Vertical Line -->
                </div>
            </div>
          </div>
        </div>
        <!-- Right Section -->
        <div class="col-md-8 p-4">
            <!-- Section Header -->
            <h3 class="text-lg font-semibold bg-primary-600 text-white py-2 px-4 rounded-t-lg" style="background-color : #4273FA !important">
                Personal Information
            </h3>

            <!-- Table for Personal Information -->
            <div class="border border-gray-200 p-4 rounded-b-lg">
                <div class="row">
                    @php
                        $fields = [
                            'Employee Id' => $driver->id ?? 'N/A',
                            'First Name' => $driver->first_name ?? 'N/A',
                            'Middle Name' => $driver->middle_name ?? 'N/A',
                            'Last Name' => $driver->last_name ?? 'N/A',
                            'Geo Location' => $geolocation  ?? 'N/A',
                            'Birthday' => $driver->birth_date ?? 'N/A',
                            'Age' => $driver->age ?? 'N/A',
                            'Driver PIN' => $driver->driver_pin ?? 'N/A',
                            'License Number' => $driver->license_number ?? 'N/A',
                            'License Expiry Date' => $driver->expiry_date ?? 'N/A',
                            'Payroll Number' => $driver->payroll_number ?? 'N/A',
                            'Contract Start Date' => $driver->contract_start_date ?? 'N/A',
                            'Contract End Date' => $driver->contract_end_date ?? 'N/A',
                            'Salary Type' => $driver->salary_type == '0' ? 'Hourly' : ($driver->salary_type == '1' ? 'Fixed' : 'N/A'),
                            'Salary' => $driver->salary ?? 'N/A',
                            'Working Hours' => $driver->working_hours ?? 'N/A',
                            'Services' => !empty($services) ? implode(', ', $services) : 'N/A',
                            'Special Assistance' =>  !empty($specialAssistants) ? implode(', ', $specialAssistants) :'N/A',
                            'Provider'=> $providers ?? 'N/A',
                        ];
                    @endphp

                    @foreach($fields as $label => $value)
                    <div class="col-md-3"><strong>{{ $label }}</strong></div>
                    <div class="col-md-3"><p>{{ $value }}</p></div>
                    @endforeach
                </div>
            </div>
        </div>
      </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

@endsection
<style>
    .vertical-line {
        position: absolute;
        left: 0;
        top: 0%;
        bottom: 0%;
        width: 4px; /* Thickness of the line */
        background-color: #0d6efd; /* Change to preferred color */
        border-radius: 2px;
    }
</style>
