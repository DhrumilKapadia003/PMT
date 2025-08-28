@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Driver and Assistance')

@section('body')
    <div class="container-xxl">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('Driver and Assistance Details') }}
            </div>
            <div class="card-body">
                <div class="card">
                    <!-- Tabs Header -->
                    <div class="card-header bg-primary">
                        <ul class="nav nav-tabs card-header-tabs" id="employeeTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="driver-tab" data-toggle="tab" href="#driver" role="tab"
                                    aria-controls="driver" aria-selected="true"><span class="text-dark">Drivers</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="assistance-tab" data-toggle="tab" href="#assistance" role="tab"
                                    aria-controls="assistance" aria-selected="false"><span
                                        class="text-dark">Assistance</span></a>
                            </li>
                        </ul>
                    </div>

                    <!-- Tabs Content -->
                    <div class="tab-content" id="employeeTabsContent">
                        <!-- Drivers Tab -->
                        <div class="tab-pane fade show active" id="driver" role="tabpanel" aria-labelledby="driver-tab">
                            <div class="mt-3">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($drivers as $driver)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
                                                <td>{{ $driver->email }}</td>
                                                <td>{{ $driver->phone_number }}</td>
                                                <td>

                                                </a>
                                                    <div class="col-auto">
                                                        <a class="btn btn-sm btn-info" title="View Details" href="{{ route('admin/drivers/show', $driver->id) }}"
                                                            role="button"><i class="nav-icon fa fa-eye"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No Drivers Found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Assistance Tab -->
                        <div class="tab-pane fade" id="assistance" role="tabpanel" aria-labelledby="assistance-tab">
                            <div class="mt-3">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($assistances as $assistance)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $assistance->first_name }} {{ $assistance->last_name }}</td>
                                                <td>{{ $assistance->email }}</td>
                                                <td>{{ $assistance->phone_number }}</td>
                                                <td>

                                                </a>

                                                    <div class="col-auto">
                                                        <a class="btn btn-sm btn-info" title="View Details" href="{{ route('admin/drivers/show', $assistance->id) }}"
                                                            role="button"><i class="nav-icon fa fa-eye"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No Assistance Found</td>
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
    </div>
@endsection
