@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.cancellation-policy.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">



            <cancellation-policy-form :cancellation_policy="{{ $cancelation_policy->toJson() }}"
                :provider="{{ $provider->id }}" :services="{{ $services->toJson() }}" :cancelation_policys="{}"
                :action="'{{ url('admin/cancellation-policies/') }}'" v-cloak inline-template>

                <div class="card-header">
                    <i class="fa fa-align-justify"></i> {{ trans('admin.cancellation-policy.actions.create') }}
                    {{-- @can('admin.cancellation-policy.create')
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0"
                                        href="{{ url('admin/cancellation-policies/create') }}" role="button"><i
                                            class="fa fa-plus"></i>&nbsp;
                                        {{ trans('admin.cancellation-policy.actions.create') }}</a>
                                @endcan --}}

                    <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action"
                        novalidate>

                        <div class="card-body">
                            @include('admin.cancellation-policy.components.form-elements')

                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        </div>

                    </form>

                </div>


            </cancellation-policy-form>
        </div>

        <cancellation-policy-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/cancellation-policies') }}'"
            inline-template>

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <i class="fa fa-align-justify"></i> {{ trans('admin.cancellation-policy.actions.index') }}
                            {{-- @can('admin.cancellation-policy.create')
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0"
                                        href="{{ url('admin/cancellation-policies/create') }}" role="button"><i
                                            class="fa fa-plus"></i>&nbsp;
                                        {{ trans('admin.cancellation-policy.actions.create') }}</a>
                                @endcan --}}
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
                                <div class="table-responsive">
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
                                                    {{ trans('admin.cancellation-policy.columns.id') }}</th>
                                                <th is='sortable' :column="'provider_id'">
                                                    {{ trans('admin.cancellation-policy.columns.provider_id') }}</th>
                                                {{-- <th is='sortable' :column="'job_id'">{{ trans('admin.cancellation-policy.columns.job_id') }}</th> --}}
                                                <th is='sortable' :column="'Service'">
                                                    {{ trans('Services') }}</th>
                                                <th is='sortable' :column="'type'">
                                                    {{ trans('admin.cancellation-policy.columns.type') }}</th>
                                                <th is='sortable' :column="'hours'">
                                                    {{ trans('admin.cancellation-policy.columns.time_base_hour') }}
                                                </th>
                                                <th is='sortable' :column="'minutes'">
                                                    {{ trans('admin.cancellation-policy.columns.time_base_minutes') }}
                                                </th>
                                                <th is='sortable' :column="'cancelled_by'">
                                                    {{ trans('admin.cancellation-policy.columns.fixed_amount_hour') }}
                                                </th>
                                                <th is='sortable' :column="'cancelled_by_id'">
                                                    {{ trans('admin.cancellation-policy.columns.fixed_amount_minutes') }}
                                                </th>
                                                <th is='sortable' :column="'percentage_fee'">
                                                    {{ trans('admin.cancellation-policy.columns.percentage_fee') }}
                                                </th>
                                                <th is='sortable' :column="'fixed_fee'">
                                                    {{ trans('admin.cancellation-policy.columns.fixed_fee') }}</th>
                                                {{-- <th is='sortable' :column="'notes'">{{ trans('admin.cancellation-policy.columns.notes') }}</th> --}}

                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="13">
                                                    <span
                                                        class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                        @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAll('/admin/cancellation-policies')"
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
                                                            @click="bulkDelete('/admin/cancellation-policies/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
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
                                                {{-- <td>@{{ item.provider_id }}</td> --}}
                                                <td>@{{ item.provider ? item.provider.name : '-' }}</td>
                                                <td>@{{ item.service_names }}</td>
                                                <td>@{{ item.type ? item.type.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()) : '-' }}</td>
                                                <td>@{{ item.time_base_hour ?? '-' }}</td>
                                                <td>@{{ item.time_base_minutes ?? '-' }}</td>
                                                <td>@{{ item.fixed_amount_hour ?? '-' }}</td>
                                                <td>@{{ item.fixed_amount_minutes ?? '-' }}</td>
                                                <td>@{{ item.percentage_fee ?? '-' }}</td>
                                                <td>@{{ item.fixed_fee ?? '-' }}</td>

                                                {{-- <td>@{{ item.notes }}</td> --}}

                                                <td>
                                                    <div class="row no-gutters">

                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-spinner btn-info"
                                                                :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>
                                                        </div>

                                                        @can('admin.cancellation-policy.delete')
                                                            <form class="col"
                                                                @submit.prevent="deleteItem(item.resource_url)">
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i
                                                                        class="fa fa-trash-o"></i></button>
                                                            </form>
                                                        @endcan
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
                                    {{-- @can('admin.cancellation-policy.create')
                                            <a class="btn btn-primary btn-spinner"
                                                href="{{ url('admin/cancellation-policies/create') }}" role="button"><i
                                                    class="fa fa-plus"></i>&nbsp;
                                                {{ trans('admin.cancellation-policy.actions.create') }}</a>
                                        @endcan --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </cancellation-policy-listing>

    </div>


@endsection
