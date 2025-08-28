@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.daily-attendance.actions.index'))

@section('body')



    <daily-attendance-driver-listing :data="{{ $data->toJson() }}" :time-zone="'{{ $provider_time_zone }}'"
        :date-format="'{{ $provider_date_format }}'" :time-format="'{{ $provider_time_format }}'"
        :url="'{{ url('admin/daily-attendances/drivers') }}?date={{ $date }}'" inline-template>

        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> {{ trans('admin.daily-attendance.actions.details') }}
                <!-- <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/daily-attendances/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp;
                                {{ trans('admin.daily-attendance.actions.create') }}</a> -->
            </div>
            <div class="card-body" v-cloak>
                <div class="card-block">
                    <form @submit.prevent="">
                        <div class="row justify-content-md-between">
                            <div class="col col-lg-7 col-xl-5 form-group">
                                <div class="input-group">
                                    <input class="form-control"
                                        placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}"
                                        v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                    <span class="input-group-append">
                                        <button type="button" class="btn btn-primary" @click="filter('search', search)"><i
                                                class="fa fa-search"></i>&nbsp;
                                            {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-auto form-group ">
                                <select class="form-control" v-model="pagination.state.per_page">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover table-listing">
                            <thead>
                                <tr>
                                    <th class="bulk-checkbox">
                                        <!-- <input class="form-check-input" id="enabled" type="checkbox"
                                                    v-model="isClickedAll" v-validate="''" data-vv-name="enabled"
                                                    name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                                                <label class="form-check-label" for="enabled">
                                                    #
                                                </label> -->
                                    </th>
                                    <th is='sortable' :column="'id'">{{ trans('admin.driver.columns.id') }}
                                    </th>
                                    <th is='sortable' :column="'first_name'">
                                        {{ trans('admin.driver.columns.first_name') }}</th>
                                    <th is='sortable' :column="'last_name'">
                                        {{ trans('admin.driver.columns.last_name') }}</th>
                                    <th is='sortable' :column="'punch_in'">
                                        {{ trans('admin.daily-attendance.columns.punch_in') }}</th>
                                    <th is='sortable' :column="'punch_out'">
                                        {{ trans('admin.daily-attendance.columns.punch_out') }}</th>
                                    <th>{{ trans('admin.daily-attendance.columns.total') }}</th>
                                    <th>{{ trans('admin.daily-attendance.columns.status') }}</th>
                                    <th></th>
                                </tr>
                                <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                    <td class="bg-bulk-info d-table-cell text-center" colspan="54">
                                        <!-- <span
                                                    class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                    @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAll('/admin/drivers')"
                                                        v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                            class="fa"
                                                            :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                        {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                        @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                                </span>

                                                <span class="pull-right pr-2">
                                                    <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                        @click="bulkDelete('/admin/drivers/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                                </span> -->

                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in collection" :key="item.id"
                                    :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                    <td class="bulk-checkbox">
                                        <!-- <input class="form-check-input" :id="'enabled' + item.id" type="checkbox"
                                                    v-model="bulkItems[item.id]" v-validate="''"
                                                    :data-vv-name="'enabled' + item.id"
                                                    :name="'enabled' + item.id + '_fake_element'"
                                                    @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                                <label class="form-check-label" :for="'enabled' + item.id">
                                                </label> -->
                                    </td>

                                    <td>@{{ item.id }}</td>
                                    <td>@{{ item.first_name }}</td>
                                    <td>@{{ item.last_name }}</td>
                                    <td v-if="!item.attendances || !item.attendances.length">N/A</td>
                                    <td v-else>
                                        <div v-for="(attendance, attIndex) in item.attendances"
                                            :key="'attendance-in-' + attIndex">
                                            <div v-if="attendance.punch_in && attendance.punch_in !== ''">
                                                @{{ formatPunchTime(attendance.punch_in) }}
                                            </div>
                                            <div v-else>N/A</div>
                                        </div>
                                    </td>

                                    {{-- {{ dd($data) }} --}}

                                    <td v-if="!item.attendances || !item.attendances.length">N/A</td>
                                    <td v-else>
                                        <div v-for="(attendance, attIndex) in item.attendances"
                                            :key="'attendance-out-' + attIndex">
                                            <div v-if="attendance.punch_out && attendance.punch_out !== ''">
                                                @{{ formatPunchTime(attendance.punch_out) }}
                                            </div>
                                            <div v-else>N/A</div>
                                        </div>
                                    </td>

                                    <td v-if="!item.attendances || item.attendances.length === 0">0</td>
                                    <td v-else>
                                        @{{ item.total_hours }}
                                    </td>
                                    <td v-if="!Array.isArray(item.attendances) || item.attendances.length === 0">Absent</td>
                                    <td v-else>
                                        @{{ item.attendances.length > 0 && item.attendances[0].punch_in || item.attendances[0].punch_out ?
    'Present' :
    'Absent' }}
                                    </td>

                                    <td>
                                        <div class="row no-gutters">
                                            <!-- @can('admin.driver.edit')
        <div class="col-auto">
                                                                        <a class="btn btn-sm btn-info"
                                                                            :href="item.resource_url + '/edit?edit=1'"
                                                                            title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                            role="button"><i class="fa fa-edit"></i></a>
                                                                    </div>
    @endcan -->
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                                                data-target="#attendanceModal" @click="setDriverId(item.id)">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <div class="col-auto">
                                                <a class="btn btn-sm  btn-success" :href="item.driverattendanceon_url"
                                                    title="{{ trans('Driver Attendance') }}" role="button"><i
                                                        class="fa fa-eye"></i></a>
                                            </div>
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
                        <a class="btn btn-primary" href="{{ url('admin/daily-attendances/create') }}" role="button"><i
                                class="fa fa-plus"></i>&nbsp; {{ trans('admin.daily-attendance.actions.create') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </daily-attendance-driver-listing>
    @include('admin.daily-attendance.components.form-elements')
@endsection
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
</style>
