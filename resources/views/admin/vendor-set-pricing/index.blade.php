@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.vendor-set-pricing.actions.index'))

@section('body')

    <vendor-set-pricing-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/vendor-set-pricings') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.vendor-set-pricing.actions.index') }}
                        <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/vendor-set-pricings/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.vendor-set-pricing.actions.create') }}</a>
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <form @submit.prevent="">
                                <div class="row justify-content-md-between">
                                    <div class="col col-lg-7 col-xl-5 form-group">
                                        <div class="input-group">
                                            <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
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
                                            <input class="form-check-input" id="enabled" type="checkbox" v-model="isClickedAll" v-validate="''" data-vv-name="enabled"  name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                                            <label class="form-check-label" for="enabled">
                                                #
                                            </label>
                                        </th>

                                        <th is='sortable' :column="'id'">{{ trans('admin.vendor-set-pricing.columns.id') }}</th>
                                        <th is='sortable' :column="'provider_id'">{{ trans('admin.vendor-set-pricing.columns.provider_id') }}</th>
                                        <th is='sortable' :column="'created_by'">{{ trans('admin.vendor-set-pricing.columns.created_by') }}</th>
                                        <th is='sortable' :column="'city'">{{ trans('admin.vendor-set-pricing.columns.city') }}</th>
                                        <th is='sortable' :column="'service_id'">{{ trans('admin.vendor-set-pricing.columns.service_id') }}</th>
                                        <th is='sortable' :column="'price_type'">{{ trans('admin.vendor-set-pricing.columns.price_type') }}</th>
                                        <th is='sortable' :column="'from'">{{ trans('admin.vendor-set-pricing.columns.from') }}</th>
                                        <th is='sortable' :column="'to'">{{ trans('admin.vendor-set-pricing.columns.to') }}</th>
                                        <th is='sortable' :column="'price'">{{ trans('admin.vendor-set-pricing.columns.price') }}</th>
                                        <th is='sortable' :column="'base_price'">{{ trans('admin.vendor-set-pricing.columns.base_price') }}</th>
                                        <th is='sortable' :column="'visit_price'">{{ trans('admin.vendor-set-pricing.columns.visit_price') }}</th>
                                        <th is='sortable' :column="'price_per_mile'">{{ trans('admin.vendor-set-pricing.columns.price_per_mile') }}</th>
                                        <th is='sortable' :column="'fixed_price'">{{ trans('admin.vendor-set-pricing.columns.fixed_price') }}</th>
                                        <th is='sortable' :column="'status'">{{ trans('admin.vendor-set-pricing.columns.status') }}</th>

                                        <th></th>
                                    </tr>
                                    <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                        <td class="bg-bulk-info d-table-cell text-center" colspan="16">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/vendor-set-pricings')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                            <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/vendor-set-pricings/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                            </span>

                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                        <td class="bulk-checkbox">
                                            <input class="form-check-input" :id="'enabled' + item.id" type="checkbox" v-model="bulkItems[item.id]" v-validate="''" :data-vv-name="'enabled' + item.id"  :name="'enabled' + item.id + '_fake_element'" @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                            <label class="form-check-label" :for="'enabled' + item.id">
                                            </label>
                                        </td>

                                    <td>@{{ item.id }}</td>
                                        <td>@{{ item.provider_id }}</td>
                                        <td>@{{ item.created_by }}</td>
                                        <td>@{{ item.city }}</td>
                                        <td>@{{ item.service_id }}</td>
                                        <td>@{{ item.price_type }}</td>
                                        <td>@{{ item.from }}</td>
                                        <td>@{{ item.to }}</td>
                                        <td>@{{ item.price }}</td>
                                        <td>@{{ item.base_price }}</td>
                                        <td>@{{ item.visit_price }}</td>
                                        <td>@{{ item.price_per_mile }}</td>
                                        <td>@{{ item.fixed_price }}</td>
                                        <td>@{{ item.status }}</td>
                                        
                                        <td>
                                            <div class="row no-gutters">
                                                <div class="col-auto">
                                                    <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                </div>
                                                <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                            <div class="row" v-if="pagination.state.total > 0">
                                <div class="col-sm">
                                    <span class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                </div>
                                <div class="col-sm-auto">
                                    <pagination></pagination>
                                </div>
                            </div>

                            <div class="no-items-found" v-if="!collection.length > 0">
                                <i class="icon-magnifier"></i>
                                <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                <a class="btn btn-primary btn-spinner" href="{{ url('admin/vendor-set-pricings/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.vendor-set-pricing.actions.create') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </vendor-set-pricing-listing>

@endsection
<style scoped>
.table-responsive {
    overflow-x: auto;
    white-space: nowrap; 
}

.table-listing th, .table-listing td {
    display: table-cell !important;
    white-space: nowrap;
}
.table-listing {
    min-width: 100%;
}
</style>