@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vehicle.actions.index'))

@section('body')

    <vehicle-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/vehicles') }}'" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.vehicle.actions.index') }}
                        @can('admin.vehicle.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/vehicles/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.vehicle.actions.create') }}</a>
                        @endcan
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
                                                <button type="button" class="btn btn-primary"
                                                    @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp;
                                                    {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-sm-auto">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="franchiseDropdown" data-toggle="dropdown" aria-haspopup="false"
                                                aria-expanded="false">
                                                @if (request()->is_archive == 'archive')
                                                    {{ trans('Archive') }}
                                                @else
                                                    {{ trans('Not Archive') }}
                                                @endif
                                            </button>
                                            <div class="dropdown-menu scrollable-menu" aria-labelledby="franchiseDropdown"
                                                style="max-height: 200px; overflow-y: auto;">
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/vehicles/index', ['is_archive' => 'archive']) }}">Archive</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/vehicles/index', ['is_archive' => 'not_archive']) }}">Not
                                                    Archive</a>
                                            </div>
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
                                                {{ trans('admin.vehicle.columns.id') }}</th>
                                            <th is='sortable' :column="'service_category_id'">
                                                {{ trans('Service') }}</th>
                                            <th is='sortable' :column="'name'">
                                                {{ trans('admin.vehicle.columns.name') }}</th>
                                            <th is='sortable' :column="'transport_capacity'">
                                                {{ trans('admin.vehicle.columns.transport_capacity') }}</th>
                                            <th is='sortable' :column="'service_capacity'">{{ trans('Service Capacity') }}
                                            </th>
                                            <th is='sortable' :column="'status'">
                                                {{ trans('admin.vehicle.columns.status') }}</th>

                                            <th></th>
                                        </tr>
                                        <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                            <td class="bg-bulk-info d-table-cell text-center" colspan="8">
                                                <span
                                                    class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                    @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAll('/admin/vehicles')"
                                                        v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                            class="fa"
                                                            :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                        {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                        @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                                </span>

                                                <span class="pull-right pr-2">
                                                    @can('admin.vehicle.bilk-delete')
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                            @click="bulkDelete('/admin/vehicles/bulk-destroy')">{{ trans('Archive') }}</button>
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
                                            <td>@{{ item.service_categories_string && item.service_categories_string ? item.service_categories_string : '-' }}</td>
                                            <td>@{{ item.name }}</td>
                                            <td>@{{ item.transport_capacity }}</td>
                                            <td>@{{ item.service_capacity }}</td>
                                            {{-- <td>@{{ item.status }}</td> --}}
                                            {{-- <td><img width="200px" :src=item.image_url></td> --}}
                                            <td>
                                                <label class="switch switch-3d switch-success">
                                                    <input type="checkbox" class="switch-input"
                                                        v-model="collection[index].status"
                                                        @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                    <span class="switch-slider"></span>
                                                </label>
                                            </td>

                                            <td>
                                                <div class="row no-gutters">
                                                    <template v-if="!isArchived">
                                                        @can('admin.vehicle-proof')
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" :href="item.manage_document"
                                                                    title="Manage Document" role="button"><i
                                                                        class="nav-icon fa fa-file"></i></a>
                                                            </div>
                                                        @endcan
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-info"
                                                                :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        @can('admin.vehicle.delete')
                                                            <form class="col"
                                                                @submit.prevent="deleteItem(item.resource_url)">
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="{{ trans('Archive') }}"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form>
                                                        @endcan
                                                    </template>

                                                    <!-- Always show Unarchive button when 'is_archive' is 'archive' -->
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
                                @can('admin.vehicle.create')
                                    <a class="btn btn-primary" href="{{ url('admin/vehicles/create') }}" role="button"><i
                                            class="fa fa-plus"></i>&nbsp; {{ trans('admin.vehicle.actions.create') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </vehicle-listing>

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
