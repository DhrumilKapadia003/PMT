@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Audit Data'))

@section('body')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <i class="fa fa-align-justify"></i> {{ trans('Audit Logs') }}
                </div>
                <div class="card-body" v-cloak>
                    <div class="card-block">

                        <div class="row">
                            <div class="col-11">
                                <form method="GET" action="{{ route('audit.logs') }}" class="mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" name="user_name" class="form-control"
                                                placeholder="Search by User Name" value="{{ request('user_name') }}">
                                        </div>

                                        <div class="col-md-3">
                                            <select name="event" class="form-control">
                                                <option value="">Filter by Action</option>
                                                <option value="created"
                                                    {{ request('event') == 'created' ? 'selected' : '' }}>Created</option>
                                                <option value="updated"
                                                    {{ request('event') == 'updated' ? 'selected' : '' }}>Updated</option>
                                                <option value="deleted"
                                                    {{ request('event') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <select name="role" class="form-control">
                                                <option value="">Filter by Role</option>
                                                <option value="Administrator"
                                                    {{ request('role') == 'Administrator' ? 'selected' : '' }}>Administrator
                                                </option>
                                                <option value="Provider"
                                                    {{ request('role') == 'Provider' ? 'selected' : '' }}>Provider</option>
                                                <option value="Vendor" {{ request('role') == 'Vendor' ? 'selected' : '' }}>
                                                    Vendor</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <input type="date" name="date" class="form-control"
                                                placeholder="Filter by Date" value="{{ request('date') }}">
                                        </div>

                                        {{-- <div class="col-md-3">
                                            <input type="date" name="date_from" class="form-control"
                                                placeholder="From Date" value="{{ request('date_from') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="date" name="date_to" class="form-control" placeholder="To Date"
                                                value="{{ request('date_to') }}">
                                        </div> --}}



                                        <div class="col-md-12 mt-3 text-center">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i>
                                                Search</button>
                                            <a href="{{ route('audit.logs') }}" class="btn btn-warning">Reset</a>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="col-1 mt-3">
                                <div class="d-flex justify-content-end mb-3">
                                    <div>
                                        <a href="{{ route('export.audit.csv', request()->query()) }}" title="Export">
                                            <i class="fa-solid fa-file-excel fa-2xl" style="color: #66ff00;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto; border: 1px solid #ddd;">
                            <table class="table table-hover table-striped text-center">
                                <thead class="table-dark" style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th>#</th>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                        <th>Field</th>
                                        <th>Old Values</th>
                                        <th>New Values</th>
                                        <th>IP Address</th>
                                        <th>Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($audits as $audit)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $audit->user->first_name ?? '-' }}</td>
                                            <td>
                                                @if ($audit->user && $audit->user->roles->isNotEmpty())
                                                    {{ $audit->user->roles->pluck('name')->map(function ($role) {
                                                            return $role === 'Driver' ? 'Employee' : $role;
                                                        })->implode(', ') ?:
                                                        '-' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ ucfirst($audit->event ?? '-') }}</td>
                                            @php
                                                $typeMap = ['Driver' => 'Employee', 'DriverProof' => 'Employee Proof'];
                                                $auditableType = class_basename($audit->auditable_type ?? '');
                                                $displayType = $typeMap[$auditableType] ?? $auditableType;
                                            @endphp
                                            <td>{{ $displayType ? $displayType . ' (ID: ' . ($audit->auditable_id ?? '-') . ')' : '-' }}
                                            </td>

                                            {{-- Old Values --}}
                                            <td>
                                                @php
                                                    $excludedFields = [];
                                                    if ($audit->auditable_type === \App\Models\Vendor::class) {
                                                        $excludedFields = [
                                                            'vendor_selected_services',
                                                            'vendor_selected_certificates',
                                                            'vendor_selected_special_assistants',
                                                            'vendor_selected_service_categories',
                                                            'image_urls',
                                                            'vendorpricing_url',
                                                            'resource_url',
                                                            'image_url',
                                                            'updated_at',
                                                            'created_at',
                                                            'vendor_type',
                                                            'admin_vendor_id',
                                                        ];
                                                    }
                                                @endphp
                                                @if (!empty($audit->old_values) && count($audit->old_values) > 0)
                                                    @foreach ($audit->old_values as $key => $value)
                                                        @if (!in_array($key, $excludedFields) && !is_null($value))
                                                            @php
                                                                $label = ucwords(
                                                                    str_replace(
                                                                        '_',
                                                                        ' ',
                                                                        str_replace('driver', 'employee', $key),
                                                                    ),
                                                                );
                                                            @endphp
                                                            <strong>{{ $label }}:</strong>
                                                            @if (is_null($value) || $value === '')
                                                                -
                                                            @elseif(is_string($value) && strlen($value) > 30)
                                                                {{ substr($value, 0, 30) . '...' }}
                                                            @elseif(is_numeric($value) && ($value === 0 || $value === 1))
                                                                {{ $value === 1 ? 'true' : 'false' }}
                                                            @elseif(is_string($value))
                                                                {{ $value }}
                                                            @else
                                                                {{ json_encode($value) }}
                                                            @endif
                                                            <br>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            {{-- New Values --}}
                                            <td>
                                                @if (!empty($audit->new_values) && count($audit->new_values) > 0)
                                                    @foreach ($audit->new_values as $key => $value)
                                                        @php
                                                            $label = ucwords(
                                                                str_replace(
                                                                    '_',
                                                                    ' ',
                                                                    str_replace('driver', 'employee', $key),
                                                                ),
                                                            );
                                                        @endphp
                                                        <strong>{{ $label }}:</strong>
                                                        @if (is_null($value) || $value === '')
                                                            -
                                                        @elseif(is_string($value) && strlen($value) > 30)
                                                            {{ substr($value, 0, 30) . '...' }}
                                                        @elseif(is_string($value))
                                                            {{ $value }}
                                                        @else
                                                            {{ json_encode($value) }}
                                                        @endif
                                                        <br>
                                                    @endforeach
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>{{ $audit->ip_address ?? '-' }}</td>
                                            <td>{{ $audit->created_at ? $audit->created_at->format('d-m-Y H:i:s') : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9">No Records Found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            Showing
            <strong>{{ $audits->firstItem() }}</strong>
            to
            <strong>{{ $audits->lastItem() }}</strong>
            of
            <strong>{{ $audits->total() }}</strong>
            records
        </div>
        <div>
            {{ $audits->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>

@endsection
