@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor.actions.index'))

@section('body')

    <vendor-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/vendors') }}'" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.vendor.actions.index') }}
                        @can('admin.vendor.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/vendors/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.vendor.actions.create') }}</a>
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
                                                    href="{{ route('admin/vendors/index', ['is_archive' => 'archive']) }}">Archive</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/vendors/index', ['is_archive' => 'not_archive']) }}">Not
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
                                                {{ trans('admin.vendor.columns.id') }}
                                            </th>
                                            <th is='sortable' :column="'name'">
                                                {{ trans('admin.vendor.columns.name') }}
                                            </th>
                                            @if (auth()->user()->hasRole('Administrator'))
                                                <th is='sortable' :column="'email'">
                                                    {{ trans('admin.vendor.columns.email') }}</th>
                                                <th is='sortable' :column="'number'">
                                                    {{ trans('admin.vendor.columns.number') }}</th>
                                                <th is='sortable' :column="'image'">Image</th>
                                                <th is='sortable' :column="'status'">
                                                    {{ trans('admin.vendor.columns.status') }}</th>
                                            @endif
                                            @if (auth()->user()->hasRole('Provider'))
                                                <th is='sortable' :column="'email'">{{ trans('City') }}</th>
                                                <th is='sortable' :column="'number'">{{ trans('Service') }}</th>
                                                <th is='sortable' :column="'image'">Image</th>
                                                <!-- <th is='sortable' :column="'status'">{{ trans('Price') }}</th> -->
                                                <th is='sortable' :column="'status'">
                                                    {{ trans('admin.vendor.columns.status') }}</th>
                                            @endif
                                            <th></th>
                                        </tr>
                                        <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                            <td class="bg-bulk-info d-table-cell text-center" colspan="7">
                                                <span
                                                    class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                    @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAll('/admin/vendors')"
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
                                                        @click="bulkDelete('/admin/vendors/bulk-destroy')">{{ trans('Archive') }}</button>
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
                                            <td>@{{ item.name }}</td>
                                            @if (auth()->user()->hasRole('Administrator'))
                                                <td>@{{ item.email }}</td>
                                                <td>@{{ item.number }}</td>
                                                {{-- <td><img width="100px" :src=item.image_url></td> --}}
                                                <td class="d-flex flex-row ">
                                                    <div v-for="(file, index) in item.image_urls" :key="index">
                                                        <!-- Display image if the mime type starts with 'image/' -->
                                                        <template v-if="file.mime_type?.startsWith('image/')">
                                                            <img width="100px" :src="file.url" alt="Image File"
                                                                style="margin-right: 10px;">
                                                        </template>

                                                        <!-- Display PDF file if the mime type is 'application/pdf' -->
                                                        <template v-else-if="file.mime_type === 'application/pdf'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Display Word document if the mime type matches Word formats -->
                                                        <template
                                                            v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Display Excel document if the mime type matches Excel formats -->
                                                        <template
                                                            v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || file.mime_type === 'application/vnd.ms-excel'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Fallback for unsupported file types -->
                                                        <template v-else>
                                                            <span>Unsupported file type / File or Image Not Found</span>
                                                        </template>
                                                    </div>
                                                </td>
                                                <td>
                                                    <label class="switch switch-3d switch-success">
                                                        <input type="checkbox" class="switch-input"
                                                            v-model="collection[index].status"
                                                            @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                        <span class="switch-slider"></span>
                                                    </label>
                                                </td>
                                            @endif
                                            {{-- @if (auth()->user()->hasRole('Provider'))
                                        <td>@{{ item.city.name }}</td>
                                        <td>@{{ item.service.service_name }}</td>
                                        <td><img width="100px" :src="item.image_url"></td>
                                        <td>@{{ item.price }}</td>
                                     @endif --}}
                                            @if (auth()->user()->hasRole('Provider'))
                                                <td v-if="item.city_names">@{{ item.city_names }}</td>
                                                <td v-else>-</td>

                                                <td v-if="item.city_names">@{{ item.service_names }}</td>
                                                <td v-else>-</td>

                                                {{-- <td><img width="100px" :src="item.image_url"></td> --}}

                                                <td class="d-flex flex-row ">
                                                    <div v-for="(file, index) in item.image_urls" :key="index">
                                                        <!-- Display image if the mime type starts with 'image/' -->
                                                        <template v-if="file.mime_type?.startsWith('image/')">
                                                            <img width="100px" :src="file.url" alt="Image File"
                                                                style="margin-right: 10px;">
                                                        </template>

                                                        <!-- Display PDF file if the mime type is 'application/pdf' -->
                                                        <template v-else-if="file.mime_type === 'application/pdf'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Display Word document if the mime type matches Word formats -->
                                                        <template
                                                            v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Display Excel document if the mime type matches Excel formats -->
                                                        <template
                                                            v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || file.mime_type === 'application/vnd.ms-excel'">
                                                            <a :href="file.url" target="_blank"
                                                                style="margin-right: 10px;">
                                                                <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                            </a>
                                                        </template>

                                                        <!-- Fallback for unsupported file types -->
                                                        <template v-else>
                                                            <span>Unsupported file type / File or Image Not Found</span>
                                                        </template>
                                                    </div>
                                                </td>

                                                <!-- <td>@{{ item.price }}</td> -->
                                                <td>
                                                    <label class="switch switch-3d switch-success">
                                                        <input type="checkbox" class="switch-input"
                                                            v-model="collection[index].status"
                                                            @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                        <span class="switch-slider"></span>
                                                    </label>
                                                </td>
                                            @endif

                                            <td>
                                                <div class="row no-gutters">
                                                    <template v-if="!isArchived">
                                                        {{-- <div class="col-auto">
                                                    <a class="btn btn-sm btn-spinner btn-info" :href="item.vendorpricing_url" title="{{ trans('Vendor Pricing') }}" role="button"><i class="fa fa-money"></i></a>
                                                </div> --}}
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-info"
                                                                :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        @if (auth()->user()->hasRole('Administrator'))
                                                            <div class="col-auto d-none">

                                                                <a class="btn btn-sm btn-warning"
                                                                    :href="item.cancellation_policy"
                                                                    title="{{ trans('Add Cancellation Policy') }}"
                                                                    role="button">
                                                                    <i class="fa fa-plus"></i>
                                                                </a>
                                                            </div>
                                                        @else
                                                            <div class="col-auto">

                                                                <a class="btn btn-sm btn-warning"
                                                                    :href="item.cancellation_policy"
                                                                    title="{{ trans('Add Cancellation Policy') }}"
                                                                    role="button">
                                                                    <i class="fa fa-plus"></i>
                                                                </a>
                                                            </div>
                                                        @endif

                                                        @can('admin.vendor.delete')
                                                            <form class="col"
                                                                @submit.prevent="deleteItem(item.resource_url)">
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="{{ trans('Archive') }}"><i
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
                                @can('admin.vendor.create')
                                    <a class="btn btn-primary btn-spinner" href="{{ url('admin/vendors/create') }}"
                                        role="button"><i class="fa fa-plus"></i>&nbsp;
                                        {{ trans('admin.vendor.actions.create') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </vendor-listing>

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
