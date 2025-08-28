@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver.actions.index'))

@section('body')

    <driver-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/drivers') }}'"
        :servicecategories="{{ $servicecategories->toJson() }}" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.driver.actions.index') }}
                        @can('admin.driver.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/drivers/create') }}"
                                @click="toggleDriverForm" role="button"><i class="fa fa-plus"></i>&nbsp;
                                {{ trans('admin.driver.actions.create') }}</a>
                        @endcan
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <form @submit.prevent="">
                                <div class="row d-flex flex-wrap align-items-center justify-content-between">
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="input-group">
                                            <input class="form-control"
                                                placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}"
                                                v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary"
                                                    @click="filter('search', search)">
                                                    <i
                                                        class="fa fa-search"></i>&nbsp;{{ trans('brackets/admin-ui::admin.btn.search') }}
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <div class="dropdown w-100">
                                            <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                                                id="employeeDropdown" data-toggle="dropdown" aria-haspopup="false"
                                                aria-expanded="false">
                                                @{{ selectedEmployeeTypeLabel }}
                                            </button>

                                            <div class="dropdown-menu scrollable-menu w-100"
                                                aria-labelledby="employeeDropdown"
                                                style="max-height: 200px; overflow-y: auto;">
                                                <a class="dropdown-item" @click="filterEmployeeType(null)">Employee Type</a>
                                                <a class="dropdown-item" @click="filterEmployeeType(0)">Driver</a>
                                                <a class="dropdown-item" @click="filterEmployeeType(1)">Assistant</a>
                                                <a class="dropdown-item" @click="filterEmployeeType(2)">Job Applicant</a>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <div class="dropdown w-100">
                                            <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                                                id="statusDropdown" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                @{{ selectedStatusLabel }}
                                            </button>
                                            <div class="dropdown-menu w-100" aria-labelledby="statusDropdown">
                                                <a class="dropdown-item" @click="filterStatus(0)">Pending</a>
                                                <a class="dropdown-item" @click="filterStatus(1)">Completed</a>
                                                <a class="dropdown-item" @click="filterStatus(null)">All</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <div class="dropdown w-100">
                                            <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                                                id="franchiseDropdown" data-toggle="dropdown" aria-haspopup="false"
                                                aria-expanded="false">
                                                @if (request()->is_archive == 'archive')
                                                    {{ trans('Archive') }}
                                                @else
                                                    {{ trans('Not Archive') }}
                                                @endif
                                            </button>
                                            <div class="dropdown-menu scrollable-menu w-100"
                                                aria-labelledby="franchiseDropdown"
                                                style="max-height: 200px; overflow-y: auto;">
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/drivers/index', ['is_archive' => 'archive']) }}">Archive</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/drivers/index', ['is_archive' => 'not_archive']) }}">Not
                                                    Archive</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2 col-sm-6 mb-2">
                                        <select class="form-control">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                    <div class="w-100"></div>

                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <multiselect v-model="selectedServiceCategories" :options="servicecategories"
                                            :multiple="true" :close-on-select="false" :clear-on-select="false"
                                            :preserve-search="true" label="category_name" track-by="id"
                                            placeholder="Select service Categories" class="custom-multiselect"
                                            @input="filterServiceCategory"></multiselect>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="input-group">
                                            <date-range-picker v-model="dateRange"
                                                placeholder="Contract Date"></date-range-picker>
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary"
                                                    @click="filter2('date_range', dateRange)">
                                                    <i class="fa fa-calendar"></i>&nbsp; Filter
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="input-group">
                                            <date-picker v-model="birthDate" placeholder="Select Birth Date"></date-picker>
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary"
                                                    @click="filter3('birth_date', birthDate)">
                                                    <i class="fa fa-calendar"></i>&nbsp; Filter
                                                </button>
                                            </span>
                                        </div>
                                    </div>

                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-hover table-listing">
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
                                            <th is='sortable' :column="'id'">
                                                {{ trans('admin.driver.columns.id') }}
                                            </th>
                                            <th is='sortable' :column="'first_name'" class="text-nowrap">
                                                {{ trans('admin.driver.columns.first_name') }}</th>
                                            <th is='sortable' :column="'last_name'">
                                                {{ trans('admin.driver.columns.last_name') }}</th>
                                            <th is='sortable' :column="'email'">
                                                {{ trans('admin.driver.columns.email') }}
                                            </th>
                                            <th is='sortable' :column="'phone_number'">
                                                {{ trans('admin.driver.columns.phone_number') }}</th>
                                            <th is='sortable' :column="'status'">
                                                {{ trans('admin.driver.columns.status') }}</th>
                                            <th></th>
                                        </tr>
                                        <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                            <td class="bg-bulk-info d-table-cell text-center" colspan="54">
                                                <span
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

                                                @can('admin.driver.bulk-delete')
                                                    <span class="pull-right pr-2">
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                            @click="bulkDelete('/admin/drivers/bulk-destroy')">{{ 'Archive' }}</button>
                                                    @endcan
                                                </span>

                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in collection" :key="item.id"
                                            :class="bulkItems[item.id] ? 'bg-bulk' : ''"
                                            @click="goToDetails(item.resource_url)" style="cursor:pointer">
                                            <td v-if="!isArchived" class="bulk-checkbox" @click.stop>
                                                <input class="form-check-input" :id="'enabled' + item.id" type="checkbox"
                                                    v-model="bulkItems[item.id]" v-validate="''"
                                                    :data-vv-name="'enabled' + item.id"
                                                    :name="'enabled' + item.id + '_fake_element'"
                                                    @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                                <label class="form-check-label" :for="'enabled' + item.id">
                                                </label>
                                            </td>

                                            <td>@{{ item.id }}</td>
                                            <td>@{{ item.first_name }}</td>
                                            <td>@{{ item.last_name }}</td>
                                            <td>@{{ item.email }}</td>
                                            <td>@{{ item.phone_number }}</td>
                                            {{-- <td>

                                            <!-- <label class="switch switch-3d switch-success">
                                                <input type="checkbox" class="switch-input"
                                                    v-model="collection[index].status"
                                                    @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                <span class="switch-slider"></span>
                                            </label> -->
                                            <span v-if="item.proofCount === 0">-</span>
                                            <span v-else :class="'badge badge-' + getBadgeVariant(item.proof_status)" class="px-3 py-2 mx-2 text-white text-lg">
                                                @{{ getStatusLabel(item.proof_status) }}
                                            </span>

                                        </td> --}}
                                            <td>
                                                <span :class="'badge badge-' + getBadgeVariant(item.proof_status)"
                                                    class="px-3 py-2 mx-2 text-white text-lg">
                                                    @{{ getStatusLabel(item.proof_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="row no-gutters">
                                                    <template v-if="!isArchived">
                                                        @can('admin.driver-proof')
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" :href="item.manage_document"
                                                                    title="Manage Document" role="button"><i
                                                                        class="nav-icon fa fa-file"></i></a>
                                                            </div>
                                                        @endcan

                                                        @can('admin.bank-detail')
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" :href="item.manage_bankdetails"
                                                                    title="Bank Details" role="button"><i
                                                                        class="nav-icon fa fa-bank"></i></a>
                                                            </div>
                                                        @endcan

                                                        @can('admin.driver-availiblity')
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" :href="item.driver_availiblity"
                                                                    title="Driver Availbility" role="button"><i
                                                                        class=" fa fa-calendar"></i></a>
                                                            </div>
                                                        @endcan


                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-info"
                                                                :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>
                                                        </div>


                                                        @can('admin.driver.delete')
                                                            <form class="col"
                                                                @submit.prevent="deleteItem(item.resource_url)" @click.stop>
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i
                                                                        class="fa fa-trash-o"></i></button>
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
                                @can('admin.driver.create')
                                    <a class="btn btn-primary" href="{{ url('admin/drivers/create') }}" role="button"><i
                                            class="fa fa-plus"></i>&nbsp; {{ trans('admin.driver.actions.create') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </driver-listing>

@endsection
