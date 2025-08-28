@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.driver-proof.actions.index'))

@section('body')

    <driver-proof-listing :id="{{ $id }}" :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/drivers/' . $id . '/driver-proofs') }}'" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.driver-proof.actions.index') }}
                        @can('admin.driver-proof.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0"
                                href="{{ url('admin/drivers/' . $id . '/driver-proofs/create') }}" role="button"><i
                                    class="fa fa-plus"></i>&nbsp; {{ trans('admin.driver-proof.actions.create') }}</a>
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
                                    <div class="col-sm-auto form-group ">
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
                                                name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                                            <label class="form-check-label" for="enabled">
                                                #
                                            </label>
                                        </th>

                                        <th is='sortable' :column="'id'">
                                            {{ trans('admin.driver-proof.columns.id') }}</th>
                                        <th is='sortable' :column="'driver_id'">
                                            {{ trans('admin.driver-proof.columns.driver_id') }}</th>
                                        <th is='sortable' :column="'document_id'">
                                            {{ trans('admin.driver-proof.columns.document_id') }}</th>
                                        <th is='sortable' :column="'expiry_date'">
                                            {{ trans('admin.driver-proof.columns.expiry_date') }}</th>
                                        <th is='sortable' :column="'status'">
                                            {{ trans('admin.driver-proof.columns.status') }}</th>
                                        <th>image</th>
                                        <th></th>
                                    </tr>
                                    <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                        <td class="bg-bulk-info d-table-cell text-center" colspan="7">
                                            <span
                                                class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                    @click="onBulkItemsClickedAll('/admin/driver-proofs')"
                                                    v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                        class="fa"
                                                        :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                    {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                    @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary"
                                                    @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                            </span>

                                            <span class="pull-right pr-2">
                                                @can('admin.driver-proof.bulk-delete')
                                                    <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                        @click="bulkDelete('/admin/drivers/{{ $id }}/driver-proofs/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                                @endcan
                                            </span>

                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in collection" :key="item.id"
                                        :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                        <td class="bulk-checkbox">
                                            <input class="form-check-input" :id="'enabled' + item.id" type="checkbox"
                                                v-model="bulkItems[item.id]" v-validate="''"
                                                :data-vv-name="'enabled' + item.id"
                                                :name="'enabled' + item.id + '_fake_element'"
                                                @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                            <label class="form-check-label" :for="'enabled' + item.id">
                                            </label>
                                        </td>

                                        <td>@{{ item.id }}</td>
                                        <td>@{{ item.driver.first_name }} @{{ item.driver.middle_name }} @{{ item.driver.last_name }}</td>
                                        {{-- <td>@{{ item.document.document_name }}  <span v-if="item.notify_expiry" class="text-warning" style="cursor: grabx;">
                                            <i class="fa fa-exclamation-triangle" :title="'Your document expires in ' + item.days_until_expiry + ' days.'"></i>
                                        </span></td> --}}

                                        <td>
                                            @{{ item.document.document_name }}
                                            <span v-if="item.notify_expiry"
                                                :class="item.days_until_expiry <= 0 ? 'text-danger' : 'text-warning'"
                                                style="cursor: pointer;">
                                                <i class="fa fa-exclamation-triangle    "
                                                    :title="item.days_until_expiry <= 0 ?
                                                        'Your document has expired!' :
                                                        'Your document expires in ' + item.days_until_expiry + ' days.'">
                                                </i>
                                            </span>
                                        </td>


                                        {{-- <td>@{{ item.expiry_date | datetime }}</td> --}}
                                        {{-- {{ dd(auth()->user()->hasRole('Provider')) }} --}}
                                        @if (auth()->user()->hasAnyRole(['Provider', 'Vendor']))
                                            <td>@{{ formatPunchTime(item.formatted_expiry_date) }}</td>
                                        @else
                                            <td>@{{ formatDate(item.expiry_date) }}</td>
                                        @endif


                                        {{-- <td>@{{ item.status }}</td> --}}
                                        <td>
                                            <!-- <label class="switch switch-3d switch-success">
                                                                        <input type="checkbox" class="switch-input" v-model="collection[index].status" @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                                        <span class="switch-slider"></span>
                                                                    </label> -->
                                            <span :class="'badge badge-' + getBadgeVariant(item.status)"
                                                class="px-3 py-2 mx-2 text-white text-lg">
                                                @{{ getStatusLabel(item.status) }}
                                            </span>
                                        </td>
                                        {{-- <td><img width="100px" :src=item.image_url></td> --}}
                                        <td>
                                            <div class="d-flex flex-row">
                                                <div v-for="(file, index) in item.image_urls" :key="index">
                                                    <template v-if="file.mime_type?.startsWith('image/')">
                                                        <img width="100px" :src="file.url" alt="Image File"
                                                            style="margin-right: 10px;">
                                                    </template>

                                                    <template v-else-if="file.mime_type === 'application/pdf'">
                                                        <a :href="file.url" target="_blank"
                                                            style="margin-right: 10px;">
                                                            <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template
                                                        v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'">
                                                        <a :href="file.url" target="_blank"
                                                            style="margin-right: 10px;">
                                                            <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template
                                                        v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || file.mime_type === 'application/vnd.ms-excel'">
                                                        <a :href="file.url" target="_blank"
                                                            style="margin-right: 10px;">
                                                            <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template v-else>
                                                        <span>Unsupported file type / File or Image Not Found</span>
                                                    </template>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="row no-gutters">
                                                <div class="col-auto">
                                                    <a class="btn btn-sm btn-info" :href="item.resource_url + '/edit'"
                                                        title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                        role="button"><i class="fa fa-edit"></i></a>
                                                </div>
                                                <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                    @can('admin.driver-proof.delete')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i
                                                                class="fa fa-trash-o"></i></button>
                                                    @endcan
                                                </form>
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
                                @can('admin.driver-proof.create')
                                    <a class="btn btn-primary"
                                        href="{{ url('admin/drivers/' . $id . '/driver-proofs/create') }}" role="button"><i
                                            class="fa fa-plus"></i>&nbsp;
                                        {{ trans('admin.driver-proof.actions.create') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </driver-proof-listing>
@endsection
