@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.job.actions.index'))

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

@section('body')


    <job-listing :statuss="{{ json_encode($statuss) }}" :data="{{ $data->toJson() }}"
        :subscriptions="{{ json_encode($subscriptions) }}" :url="'{{ url('admin/jobs') }}'"
        :user-settings="{{ json_encode([
            'date_format' => optional($profileSetting)->date_format ?? 'MM/DD/YYYY',
            'time_format' => optional($profileSetting)->time_format ?? 'HH:mm',
            'time_zone' => optional($profileSetting)->time_zone ?? 'UTC',
        ]) }}"
        inline-template>




        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.job.actions.index') }}
                        @can('admin.job.create')
                            <a class="btn btn-primary  btn-sm pull-right m-b-0" href="{{ url('admin/jobs/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.job.actions.create') }}</a>
                        @endcan
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <div class="row align-items-end mb-3">

                                <!-- Search Input -->
                                <div class="col-md-6 col-lg-4 mb-2">
                                    <div class="input-group">
                                        <input type="text" class="form-control"
                                            placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}"
                                            v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-primary"
                                                @click="filter('search', search)">
                                                <i class="fa fa-search"></i>&nbsp;
                                                {{ trans('brackets/admin-ui::admin.btn.search') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Job Date Picker -->
                                <div class="col-md-6 col-lg-4 mb-2">
                                    <div class="input-group">
                                        <date-picker v-model="jobDate" placeholder="Select Job Date" class="form-control"
                                            style="background: none"></date-picker>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-primary btn-sm"
                                                @click="filter3('job_date', jobDate)">
                                                <i class="fa fa-calendar"></i> Filter
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort By Schedule Time -->
                                <div class="col-md-6 col-lg-4 mb-2">
                                    <select v-model="filters.scheduled_sort" @change="getResults()" class="form-control">
                                        <option value="">-- Sort by Scheduled Time --</option>
                                        <option value="asc">Earliest First</option>
                                        <option value="desc">Latest First</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row align-items-end mb-3">

                                <!-- Route Assignment Filter -->
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="dropdown w-100">
                                        <button class="btn btn-secondary dropdown-toggle w-100 text-left" type="button"
                                            id="routeFilter" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            @if (request()->route_id == 'assigned')
                                                {{ trans('Assigned') }}
                                            @elseif(request()->route_id == 'not_assigned')
                                                {{ trans('Not Assigned') }}
                                            @elseif(request()->status == 'Pending')
                                                {{ trans('Pending') }}
                                            @elseif(request()->status == 'Canceled')
                                                {{ trans('Canceled') }}
                                            @else
                                                {{ trans('All') }}
                                            @endif
                                        </button>
                                        <div class="dropdown-menu scrollable-menu" aria-labelledby="routeFilter"
                                            style="max-height: 200px; overflow-y: auto;">
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['route_id' => 'assigned']) }}">Assigned</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['route_id' => 'not_assigned']) }}">Not
                                                Assigned</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['status' => 'Pending']) }}">Pending</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['status' => 'Canceled']) }}">Canceled</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['status' => 'Scheduled']) }}">Scheduled</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['status' => 'New_Ride_Requested']) }}">New
                                                Ride Requested</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['status' => 'Completed']) }}">Completed</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['route_id' => 'all']) }}">All</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Archive Filter -->
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="dropdown w-100">
                                        <button class="btn btn-secondary dropdown-toggle w-100 text-left" type="button"
                                            id="archiveFilter" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            @if (request()->is_archive == 'archive')
                                                {{ trans('Archive') }}
                                            @else
                                                {{ trans('Not Archive') }}
                                            @endif
                                        </button>
                                        <div class="dropdown-menu scrollable-menu" aria-labelledby="archiveFilter"
                                            style="max-height: 200px; overflow-y: auto;">
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['is_archive' => 'archive']) }}">Archive</a>
                                            <a class="dropdown-item"
                                                href="{{ route('admin/jobs/index', ['is_archive' => 'not_archive']) }}">Not
                                                Archive</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Per Page Limit -->
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <select class="form-control" v-model="pagination.state.per_page">
                                        <option value="10">10 / page</option>
                                        <option value="25">25 / page</option>
                                        <option value="100">100 / page</option>
                                    </select>
                                </div>

                            </div>


                            <table class="table table-hover table-responsive table-listing">
                                <thead>
                                    <tr>
                                        <th v-if="!isArchived" class="bulk-checkbox">
                                            <input class="form-check-input" id="enabled" type="checkbox"
                                                v-model="isClickedAll" v-validate="''" data-vv-name="enabled"
                                                name="enabled_fake_element"
                                                @click="onBulkItemsClickedAllWithPagination()">
                                            <label class="form-check-label" for="enabled">
                                                #
                                            </label>
                                        </th>

                                        <th is='sortable' :column="'id'">{{ trans('admin.job.columns.id') }}
                                        </th>
                                        <th is='sortable' :column="''">
                                            {{ trans('admin.job.columns.customer_id') }}</th>
                                        <th is='sortable' :column="''">
                                            {{ trans('admin.job.columns.category_id') }}</th>
                                        <th is='sortable' :column="''">
                                            {{ trans('admin.job.columns.service_id') }}</th>
                                        <th style="width: 93px;" is='sortable' :column="''">
                                            {{ trans('admin.job.columns.job_date') }}
                                        </th>
                                        <th is='sortable' :column="''">
                                            {{ trans('Schedule Time') }}</th>
                                        <th is='sortable' :column="''">{{ trans('Price') }}</th>
                                        <th>{{ trans('Cancel Charge') }}</th>
                                        <th is='sortable' :column="''">{{ trans('status') }}</th>
                                        <th is='sortable' :column="''">{{ trans('Subscription') }}</th>
                                        {{-- <th is='sortable' :column="''">{{ trans('Scheduled Job') }}</th> --}}
                                    </tr>
                                    <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                        <td class="bg-bulk-info d-table-cell text-center" colspan="79">
                                            <span
                                                class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                    @click="onBulkItemsClickedAll('/admin/jobs')"
                                                    v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                        class="fa"
                                                        :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                    {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                    @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary"
                                                    @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                            </span>
                                            <span class="pull-right pr-2">
                                                @can('admin.job.bulk-delete')
                                                    <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                        @click="bulkDelete('/admin/jobs/bulk-destroy')">{{ 'Archive' }}</button>
                                                @endcan
                                            </span>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in collection" :key="item.id"
                                        :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                        <td v-if="!isArchived" class="bulk-checkbox">
                                            <input class="form-check-input" :id="'enabled' + item.id" type="checkbox"
                                                v-model="bulkItems[item.id]" v-validate="''"
                                                :data-vv-name="'enabled' + item.id"
                                                :name="'enabled' + item.id + '_fake_element'"
                                                @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                            <label class="form-check-label" :for="'enabled' + item.id">
                                            </label>
                                        </td>
                                        <td>@{{ item.id }}</td>
                                        <td>@{{ item.customer.first_name }} @{{ item.customer.last_name }}</td>
                                        <!-- <td>@{{ item.servicecategory.category_name }}</td> -->
                                        <td>@{{ item.servicecategory ? item.servicecategory.category_name : 'N/A' }}</td>
                                        <!-- <td>@{{ item.service.service_name }}</td> -->
                                        <td>@{{ item.service ? item.service.service_name : 'N/A' }}</td>
                                        <!-- <td>@{{ item.job_date }}</td> -->
                                        <td style="font-size:13px;font-weight:600">
                                            @{{ formatDate(item.job_date, item.scheduled_time) }}
                                        </td>
                                        <td>@{{ formatTime(item.scheduled_time, item.job_date) }}</td>






                                        <td>@{{ item.price }}</td>
                                        <td>@{{ item.total_charged ?? '-' }}</td>
                                        <td>@{{ getstatusName(item.status) }}</td>
                                        {{-- <td>
                                            <input type="time" v-model="item.scheduled_time" class="form-control" />
                                            <button class="btn btn-sm btn-primary mt-2" @click="scheduleJob(item.id)">Set Time</button>
                                            <div v-if="errorMessage" class="alert alert-danger mt-2">
                                                @{{ errorMessage }}
                                            </div>
                                        </td>
                                        --}}


                                        <td>
                                            <template v-if="item.is_it_subscription == 1">
                                                <a
                                                    :href="'{{ route('admin.jobs.toggle-subscription', '') }}/' + item
                                                        .original_job_id">
                                                    <span class="btn btn-outline-success">On</span>
                                                </a>
                                            </template>
                                            <template v-else-if="item.is_it_subscription == 0">
                                                <a
                                                    :href="'{{ route('admin.jobs.toggle-subscription', '') }}/' + item
                                                        .original_job_id">
                                                    <span class="btn btn-outline-danger">Off</span>
                                                </a>
                                            </template>
                                            <template v-else>
                                                <span class="h6 text-danger">Not Subscribed</span>
                                            </template>
                                        </td>




                                        @if (session('error'))
                                            <div class="alert alert-danger">
                                                {{ session('error') }}
                                            </div>
                                        @endif

                                        @if (session('success'))
                                            <div class="alert alert-success">
                                                {{ session('success') }}
                                            </div>
                                        @endif



                                        <td style="min-width: 218px">
                                            <div class="row no-gutters">
                                                <template v-if="!isArchived">
                                                    <!-- <div class="col-auto">
                                                                                                                                                                                                                                                                                    @if (auth()->user()->hasRole('Provider'))
    <a class="btn btn-sm btn-warning" :href="item.cancel_policy"
                                                                                                                                                                                                                                                                                            title="{{ trans('Add Cancellation Policy') }}"
                                                                                                                                                                                                                                                                                            role="button">
                                                                                                                                                                                                                                                                                            <i class="fa fa-plus"></i>
                                                                                                                                                                                                                                                                                        </a>
    @endif
                                                                                                                                                                                                                                                                                </div> -->
                                                    <div class="col-auto">
                                                        @if (auth()->user()->hasRole('Provider'))
                                                            <a class="btn btn-sm  btn-info" :href="item.route_url"
                                                                title="{{ trans('route') }}" role="button"><i
                                                                    class="fa fa-map"></i></a>
                                                        @endif
                                                    </div>
                                                    <div class="col-auto" v-if="item.status != 7 && item.status != 8">
                                                        @if (auth()->user()->hasRole('Provider'))
                                                            <a class="btn btn-sm  btn-info" :href="item.canceljob_url"
                                                                title="{{ trans('Cancel The Job') }}" role="button"
                                                                data-toggle="modal" data-target="#createcancelModal"
                                                                :data-item-id="item.id"><i class="fa fa-times"></i></a>
                                                        @endif
                                                    </div>
                                                    <div class="col-auto" v-if="item.status != 7 && item.status != 8">
                                                        @if (auth()->user()->hasRole('Provider'))
                                                            <a class="btn btn-sm  btn-info" :href="item.completejob_url"
                                                                title="{{ trans('Complete The Job') }}" role="button"
                                                                data-toggle="modal" data-target="#createcompleteModal"
                                                                :data-item-id1="item.id"><i class="fa fa-check"></i></a>
                                                        @endif
                                                    </div>
                                                    <div class="col-auto">
                                                        <a class="btn btn-sm  btn-info"
                                                            :href="item.resource_url + '/edit'"
                                                            title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                            role="button"><i class="fa fa-edit"></i></a>
                                                    </div>

                                                    {{-- <p>@{{ item.id }}</p> --}}

                                                    <div class="col-auto">
                                                        <a class="btn btn-sm btn-warning" title="Live Rider Details"
                                                            role="button" @click="openJobDetails(item)">
                                                            <i class="nav-icon fa fa-info"></i>
                                                        </a>
                                                    </div>


                                                    <!-- Job Details Modal -->
                                                    <div class="modal fade" id="jobDetailsModal" tabindex="-1"
                                                        role="dialog" aria-labelledby="jobDetailsModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="jobDetailsModalLabel">
                                                                        Live Ride Detail</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close"
                                                                        title="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p><strong>Job Number:</strong> <span
                                                                            id="modalJobNumber"></span></p>
                                                                    <p><strong>Job Date:</strong> <span
                                                                            id="modalJobDate"></span></p>
                                                                    <p><strong>PickUp Location:</strong> <span
                                                                            id="modalPickup"></span></p>
                                                                    <p><strong>Drop Location:</strong> <span
                                                                            id="modalDrop"></span></p>
                                                                    <p><strong>Service:</strong> <span
                                                                            id="modalservice"></span></p>
                                                                    <p><strong>Total Distance:</strong> <span
                                                                            id="modalTotalDistance"></span></p>
                                                                    <p><strong>Customer Name:</strong> <span
                                                                            id="modalCustomerName"></span></p>
                                                                    <p><strong>Special Assistance :</strong> <span
                                                                            id="specialassistant"></span></p>
                                                                    <p><strong>End Address:</strong> <span
                                                                            id="modalEndAddress"></span></p>
                                                                    <p><strong>Ride Arrived Time:</strong> <span
                                                                            id="modalRideArrivedTime"></span></p>
                                                                    <p><strong>Ride Start Time:</strong> <span
                                                                            id="modalRideStartTime"></span></p>
                                                                    <p><strong>Ride End Time:</strong> <span
                                                                            id="modalRideEndTime"></span></p>
                                                                    <p><strong>Total Time:</strong> <span
                                                                            id="modalTotalTime"></span></p>
                                                                    <p><strong>Total Amount:</strong> <span
                                                                            id="modalTotalAmount"></span></p>
                                                                    <p><strong>Customer Rating:</strong> <span
                                                                            id="modalCustomerRating"></span></p>
                                                                    <p><strong>Feedback:</strong> <span
                                                                            id="modalCustomerFeedback"></span></p>

                                                                    <div id="driverSignatureSection"
                                                                        style="display: none;">
                                                                        <p><strong>Driver Signature:</strong></p>
                                                                        <a id="driverSignatureLink" href="#"
                                                                            target="_blank">
                                                                            <img id="modalDriverSignature" src=""
                                                                                alt="Driver Signature" class="img-fluid"
                                                                                style="height:150px;width:200px;border:1px solid #ddd;object-fit:contain;text-align:center">
                                                                        </a>
                                                                    </div>

                                                                    <div id="customerSignatureSection"
                                                                        style="display: none;">
                                                                        <p><strong>Customer Signature:</strong></p>
                                                                        <a id="customerSignatureLink" href="#"
                                                                            target="_blank">
                                                                            <img id="modalCustomerSignature"
                                                                                src="" alt="Customer Signature"
                                                                                class="img-fluid"
                                                                                style="height:150px;width:200px;border:1px solid #ddd;object-fit:contain;text-align:center">
                                                                        </a>
                                                                    </div>


                                                                    <div id="documentAppSection" style="display:none;">
                                                                        <p><strong>Document:</strong></p>
                                                                        <a id="modalDocumentApp" href="#"
                                                                            target="_blank"
                                                                            class="btn btn-sm btn-primary">View
                                                                            Document</a>
                                                                    </div>


                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-outline-danger"
                                                                        data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>




                                                    <div class="col-auto" v-if="item.status === 8">
                                                        <a class="btn btn-sm btn-success"
                                                            :href="item.resource_url + '/invoice'" title="View Invoice"
                                                            role="button">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </div>

                                                    {{-- {{dd($new_ride_request)}} --}}

                                                    {{-- <div class="col-auto" v-if="item.status === 10"> --}}


                                                    {{-- <div class="col-auto" v-if="item.status === 7">
                                                    @if (auth()->user()->hasRole('Provider'))
                                                        <a class="btn btn-sm btn-success"
                                                            title="{{ trans('View Cancellation Policy') }}"
                                                            role="button">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    @endif
                                                </div> --}}

                                                    @can('admin.job.delete')
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="Archive"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    @endcan
                                                </template>
                                                <template v-if="isArchived">
                                                    <div class="col-auto">
                                                        <a class="btn btn-sm btn-success"
                                                            :href="item.resource_url + '/unarchive'"
                                                            title="{{ trans('Un Archive') }}" role="button"><i
                                                                class="fa fa-undo"></i>
                                                        </a>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
                            @can('admin.job.create')
                                <a class="btn btn-primary " href="{{ url('admin/jobs/create') }}" role="button"><i
                                        class="fa fa-plus"></i>&nbsp; {{ trans('admin.job.actions.create') }}</a>
                            @endcan
                        </div>

                        <div class="modal fade" id="createcancelModal" tabindex="-1" role="dialog"
                            aria-labelledby="createcancelModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="createAssignmentModalLabel">
                                            {{ trans('Are you want to Cancel the Job?') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form method="get" action="{{ url('admin/jobs/165/cancel/job') }}">
                                        @csrf
                                        <input type="hidden" id="itemIdInput" class="form-control" name="job_id">
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-dismiss="modal">{{ trans('No') }}</button>
                                            <button type="submit"
                                                class="btn btn-primary text-white">{{ trans('Yes') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="createcompleteModal" tabindex="-1" role="dialog"
                            aria-labelledby="createcompleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="createAssignmentModalLabel">
                                            {{ trans('Are you want to complete the Job?') }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form method="get" action="{{ url('admin/jobs/165/complete/job') }}">
                                        @csrf
                                        <input type="hidden" id="itemIdcompleteInput" class="form-control"
                                            name="job_id">
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-dismiss="modal">{{ trans('No') }}</button>
                                            <button type="submit"
                                                class="btn btn-primary text-white">{{ trans('Yes') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        </div>
    </job-listing>

@endsection

<script>
    $(document).ready(function() {
        // When the modal is shown, set the job ID
        $('#createcancelModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var itemId = button.data('item-id');
            console.log(itemId); // Check the value in console
            $('#itemIdInput').val(itemId);
        });

        $('#createcompleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var itemId = button.data('item-id1');
            console.log(itemId); // Check the value in console
            $('#itemIdcompleteInput').val(itemId);
        });

        // Check if 'showmodel' parameter is in the URL
        var showModelParam = getUrlParameter('showmodel');
        if (showModelParam === 'true') {
            var idParam = getUrlParameter('id');
            $('#createAssignmentModal').modal('show');
            $('#itemIdInput').val(idParam);
            console.log(object);
            console.log($('#itemIdInput').val(idParam));
        }

        // Before form submission, dynamically set the action URL with the job_id
        $('form').on('submit', function(e) {
            e.preventDefault();
            var jobId = $('#itemIdInput').val();
            var jobId1 = $('#itemIdcompleteInput').val();

            if (jobId) {
                var formAction = `{{ url('admin/jobs') }}/${jobId}/cancel/job`;
                $(this).attr('action', formAction);
                console.log($(this).attr('action'));

                this.submit();
            }

            if (jobId1) {
                var formAction = `{{ url('admin/jobs') }}/${jobId1}/complete/job`; // Build dynamic URL
                $(this).attr('action', formAction); // Set the form action attribute
                console.log($(this).attr('action')); // Log the action URL for debugging

                this.submit(); // Now submit the form
            }

        });
    });

    // Helper function to get URL parameters
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    }
</script>
<style scoped>
    .table-responsive {
        overflow-x: auto;
        white-space: nowrap;
    }

    .table-listing th,
    .table-listing td {
        display: table-cell !important;
        white-space: nowrap;
    }

    .table-listing {
        min-width: 100%;
    }

    /* Fix word wrapping inside modal */
    .modal-body {
        word-wrap: break-word;
        white-space: normal;
    }

    /* Set a max-width for large addresses and ensure it scrolls well */
    .modal-dialog {
        max-width: 800px;
        width: 100%;
    }

    .modal-content {
        overflow-x: auto;
        padding: 10px;
    }
</style>
