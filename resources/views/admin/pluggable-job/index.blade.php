@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.pluggable-job.actions.index'))

@section('body')

    <pluggable-job-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/pluggable-jobs') }}'" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header mb-3">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.pluggable-job.actions.index') }}
                        <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0"
                            href="{{ url('admin/pluggable-jobs/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp;
                            {{ trans('admin.pluggable-job.actions.create') }}</a>
                    </div>
                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab1-tab" data-bs-toggle="tab" data-bs-target="#tab1"
                                type="button" role="tab" aria-controls="tab1" aria-selected="true">
                                Jobs Index
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#tab2"
                                type="button" role="tab" aria-controls="tab2" aria-selected="false">
                                Scaned Job By Driver
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab3-tab" data-bs-toggle="tab" data-bs-target="#tab3"
                                type="button" role="tab" aria-controls="tab3" aria-selected="false">
                                Jobs By Group
                            </button>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content p-3 border border-top-0" id="myTabContent">
                        <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
                            <div class="card-body" v-cloak>
                                <div class="card-block">
                                    <form @submit.prevent="">
                                        <div class="row justify-content-md-between align-items-center">

                                            <div class="col-md-6 col-xl-5 form-group">
                                                <div class="input-group">
                                                    <input class="form-control"
                                                        placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}"
                                                        v-model="search"
                                                        @keyup.enter="filter('search', $event.target.value)" />
                                                    <span class="input-group-append">
                                                        <button type="button" class="btn btn-primary"
                                                            @click="filter('search', search)">
                                                            <i class="fa fa-search"></i>&nbsp;
                                                            {{ trans('brackets/admin-ui::admin.btn.search') }}
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-md-3 form-group">
                                                <select class="form-control" v-model="filters.status"
                                                    @change="filter('status', filters.status)">
                                                    <option value="">All</option>
                                                    <option v-for="(label, code) in statusOptions" :key="code"
                                                        :value="code">
                                                        @{{ label }}
                                                    </option>
                                                </select>

                                            </div>

                                            <div class="col-md-2 form-group">
                                                <select class="form-control" v-model="pagination.state.per_page">
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="100">100</option>
                                                </select>
                                            </div>

                                        </div>
                                    </form>


                                    <table class="table table-hover table-listing">
                                        <thead>
                                            <tr>
                                                <th class="bulk-checkbox">
                                                    <input class="form-check-input" id="enabled" type="checkbox"
                                                        v-model="isClickedAll" v-validate="''" data-vv-name="enabled"
                                                        name="enabled_fake_element"
                                                        @click="onBulkItemsClickedAllWithPagination()">
                                                    <label class="form-check-label" for="enabled">
                                                        #
                                                    </label>
                                                </th>

                                                <th is='sortable' :column="'id'">
                                                    {{ trans('admin.pluggable-job.columns.id') }}</th>
                                                <th is='sortable' :column="'customer_id'">
                                                    {{ trans('admin.pluggable-job.columns.customer_id') }}</th>
                                                <th is='sortable' :column="'pick_up_address'">
                                                    {{ trans('admin.pluggable-job.columns.pick_up_address') }}</th>
                                                <th is='sortable' :column="'drop_address'">
                                                    {{ trans('admin.pluggable-job.columns.drop_address') }}</th>
                                                <th is='sortable' :column="'notes'">
                                                    {{ trans('admin.pluggable-job.columns.notes') }}</th>

                                                <th>Status</th>
                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="7">
                                                    <span
                                                        class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                        @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAll('/admin/pluggable-jobs')"
                                                            v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                                class="fa"
                                                                :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                            {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                            @{{ pagination.state.total }}</a> <span class="text-primary">|</span>
                                                        <a href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                                    </span>

                                                    <span class="pull-right pr-2">
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                            @click="bulkDelete('/admin/pluggable-jobs/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                                    </span>

                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id"
                                                :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                                <td class="bulk-checkbox">
                                                    <input class="form-check-input" :id="'enabled' + item.id"
                                                        type="checkbox" v-model="bulkItems[item.id]" v-validate="''"
                                                        :data-vv-name="'enabled' + item.id"
                                                        :name="'enabled' + item.id + '_fake_element'"
                                                        @click="onBulkItemClicked(item.id)"
                                                        :disabled="bulkCheckingAllLoader">
                                                    <label class="form-check-label" :for="'enabled' + item.id">
                                                    </label>
                                                </td>

                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.customer ? item.customer.first_name + ' ' + item.customer.last_name : 'N/A' }}</td>
                                                <td>@{{ item.pickup_address }}</td>
                                                <td>@{{ item.drop_address }}</td>
                                                <td class="text-center">@{{ item.notes ?? '---' }}</td>
                                                <td>@{{ statusMap[item.status] || 'Unknown' }}</td>

                                                <td>
                                                    <div class="row no-gutters" style="flex-wrap: nowrap;margin-top:15%">
                                                        <div class="col-auto mb-3">
                                                            <a class="btn btn-sm btn-spinner btn-info"
                                                                :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        <form class="col"
                                                            @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i
                                                                    class="fa fa-trash-o"></i></button>
                                                        </form>
                                                        <!-- MODAL PER JOB -->
                                                        <div class="col-auto">
                                                            <button type="button"
                                                                class="btn btn-sm btn-spinnerx btn-dark"
                                                                title="View QrCode" data-toggle="modal"
                                                                :data-target="'#qrModal' + item.id">
                                                                <i class="fa fa-qrcode"></i>
                                                            </button>

                                                            <div class="modal fade" :id="'qrModal' + item.id"
                                                                tabindex="-1" role="dialog"
                                                                :aria-labelledby="'qrModalLabel' + item.id"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">

                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                style="margin: 0 0 0 32%"
                                                                                :id="'qrModalLabel' + item.id">
                                                                                QR Code Of Job <span>#
                                                                                    @{{ item.id }}</span>
                                                                            </h5>

                                                                            <button type="button" class="close"
                                                                                data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>

                                                                        <div class="modal-body text-center">
                                                                            <img :src="'/storage/' + item.qr_svg_path"
                                                                                width="300" alt="QR Code"
                                                                                v-if="item.qr_svg_path">
                                                                            <p v-else class="text-danger">QR Code not
                                                                                available</p>
                                                                        </div>

                                                                        <div class="modal-footer"
                                                                            style="margin-left:auto;margin-right:auto">
                                                                            <a v-if="item.qr_svg_path"
                                                                                :href="'/admin/pluggable-jobs/' + item.id +
                                                                                    '/qr-pdf'"
                                                                                class="btn btn-lg btn-primary ml-2"
                                                                                target="_blank" title="Download QR PDF">
                                                                                <i class="fa fa-download"></i>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- <div class="col-auto mb-3">
                                                    <a class="btn btn-sm btn-spinnerx btn-warning"
                                                        title="{{ trans('View Job Details') }}" role="button"><i
                                                            class="fa fa-eye"></i></a>
                                                </div> --}}
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="row" v-if="pagination.state.total > 0">
                                        <div class="col-sm">
                                            <span
                                                class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                        </div>
                                        <div class="col-sm-auto">
                                            <pagination></pagination>
                                        </div>
                                    </div>

                                    <div class="no-items-found" v-if="!collection.length > 0">
                                        <i class="icon-magnifier"></i>
                                        <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                        <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                        <a class="btn btn-primary btn-spinner"
                                            href="{{ url('admin/pluggable-jobs/create') }}" role="button"><i
                                                class="fa fa-plus"></i>&nbsp;
                                            {{ trans('admin.pluggable-job.actions.create') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                            {{-- resources/views/admin/pluggable-job/index.blade.php --}}
                            <div class="card-body" v-cloak>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Driver</th>
                                            <th>Phone</th>
                                            <th>Scaned Job Count</th>
                                            <th>Scanned At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <!-- Inside the table -->
                                    <tbody>
                                        @forelse ($scannedJobsGrouped as $driverId => $scans)
                                            @php
                                                $scan = $scans->first(); // latest or first scan for the driver
                                                $driver = $scan->driver;
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $driver->first_name ?? '—' }} {{ $driver->last_name ?? '' }}</td>
                                                <td>{{ $driver->phone_number ?? '—' }}</td>
                                                <td>{{ $scans->count() }}</td>
                                                <td>{{ $scan->created_at->format('d-m-Y H:i') }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                        data-bs-target="#driverJobs{{ $driverId }}">
                                                        <span class="text-white">View Jobs</span>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No scans found.</td>
                                            </tr>
                                        @endforelse

                                    </tbody>

                                </table>
                                @foreach ($scannedJobsGrouped as $driverId => $scans)
                                    @php
                                        $scan = $scans->first();
                                        $driver = $scan->driver;
                                    @endphp

                                    @if ($driver)
                                        <div class="modal fade" id="driverJobs{{ $driver->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Jobs for {{ $driver->first_name }} {{ $driver->last_name }}
                                                        </h5>
                                                        <i class="fa fa-close" data-bs-dismiss="modal"
                                                            style="cursor:pointer" title="Close"></i>
                                                    </div>

                                                    <div class="modal-body">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Pickup</th>
                                                                    <th>Drop</th>
                                                                    <th>Status</th>
                                                                    <th>Created At</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($driver->pluggableJobs as $job)
                                                                    <tr>
                                                                        <td>{{ $job->id }}</td>
                                                                        <td>{{ Str::limit($job->pickup_address, 100) }}
                                                                        </td>
                                                                        <td>{{ Str::limit($job->drop_address, 100) }}</td>
                                                                        <td>
                                                                            @php
                                                                                $statusMap = [
                                                                                    0 => 'New Ride Requested',
                                                                                    1 => 'Assigned',
                                                                                    2 => 'Running',
                                                                                    3 => 'Completed',
                                                                                    4 => 'Arrived',
                                                                                ];
                                                                            @endphp
                                                                            {{ $statusMap[$job->status] ?? '—' }}
                                                                        </td>
                                                                        <td>{{ $job->created_at->format('d-m-Y H:i') }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                            <div class="card-body">
                                @foreach ($jobGroups as $groupId => $scans)
                                    <div class="mb-4">
                                        <h5 class="mb-3 text-primary">Scan Group ID: {{ $groupId }}</h5>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Job ID</th>
                                                    <th>Driver</th>
                                                    <th>Pickup</th>
                                                    <th>Drop</th>
                                                    <th>Scanned At</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($scans as $scan)
                                                    @php
                                                        $job = $scan->pluggableJob;
                                                        $driver = $scan->driver;
                                                    @endphp

                                                    @if ($job)
                                                        <tr>
                                                            <td>{{ $job->id }}</td>
                                                            <td>{{ $driver->first_name ?? '' }}
                                                                {{ $driver->last_name ?? '' }}</td>
                                                            <td>{{ Str::limit($job->pickup_address ?? '', 80) }}</td>
                                                            <td>{{ Str::limit($job->drop_address ?? '', 80) }}</td>
                                                            <td>{{ $scan->updated_at->format('d-m-Y H:i') }}</td>
                                                            <td>
                                                                @php
                                                                    $statusMap = [
                                                                        0 => 'New Ride Requested',
                                                                        1 => 'Assigned',
                                                                        2 => 'Running',
                                                                        3 => 'Completed',
                                                                        4 => 'Arrived',
                                                                    ];
                                                                @endphp
                                                                {{ $statusMap[$job->status] ?? '—' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endforeach

                                @if (count($jobGroups) === 0)
                                    <h5 class="text-center text-secondary">No Data Found</h5>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </pluggable-job-listing>

@endsection
