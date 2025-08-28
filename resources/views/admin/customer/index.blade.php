@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.customer.actions.index'))

@section('body')

    <customer-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/customers') }}'"
        :specialassistants="{{ $specialassistants->toJson() }}" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.customer.actions.index') }}
                        @can('admin.customer.create')
                            <a class="btn btn-primary  btn-sm pull-right m-b-0" href="{{ url('admin/customers/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.customer.actions.create') }}</a>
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
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <multiselect v-model="selectedSpecialAssistant" :options="specialassistants"
                                            :multiple="true" :close-on-select="false" :clear-on-select="false"
                                            :preserve-search="true" label="name" track-by="id"
                                            placeholder="Select Special Assistance" class="custom-multiselect"
                                            @input="filterSpecialAssistance"></multiselect>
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
                                                    href="{{ route('admin/customers/index', ['is_archive' => 'archive']) }}">Archive</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/customers/index', ['is_archive' => 'not_archive']) }}">Not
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
                                                {{ trans('admin.customer.columns.id') }}</th>
                                            <th is='sortable' :column="'first_name'">
                                                {{ trans('admin.customer.columns.first_name') }}</th>
                                            <th is='sortable' :column="'last_name'">
                                                {{ trans('admin.customer.columns.last_name') }}</th>
                                            {{-- <th is='sortable' :column="'social_id'">{{ trans('admin.customer.columns.social_id') }}</th> --}}
                                            {{-- <th is='sortable' :column="'social_type'">{{ trans('admin.customer.columns.social_type') }}</th>
                                        <th is='sortable' :column="'avatar'">{{ trans('admin.customer.columns.avatar') }}</th> --}}
                                            {{-- <th is='sortable' :column="'email'">{{ trans('admin.customer.columns.email') }}</th> --}}
                                            {{-- <th is='sortable' :column="'country_code'">{{ trans('admin.customer.columns.country_code') }}</th> --}}
                                            <th is='sortable' :column="'phone_number'">
                                                {{ trans('admin.customer.columns.phone_number') }}</th>
                                            {{-- <th is='sortable' :column="'birth_date'">{{ trans('admin.customer.columns.birth_date') }}</th> --}}
                                            {{-- <th is='sortable' :column="'gender'">{{ trans('admin.customer.columns.gender') }}</th>
                                        <th is='sortable' :column="'phone_verified'">{{ trans('admin.customer.columns.phone_verified') }}</th>
                                        <th is='sortable' :column="'email_verified'">{{ trans('admin.customer.columns.email_verified') }}</th>
                                        <th is='sortable' :column="'address'">{{ trans('admin.customer.columns.address') }}</th>
                                        <th is='sortable' :column="'city'">{{ trans('admin.customer.columns.city') }}</th>
                                        <th is='sortable' :column="'state_id'">{{ trans('admin.customer.columns.state_id') }}</th>
                                        <th is='sortable' :column="'country_id'">{{ trans('admin.customer.columns.country_id') }}</th>
                                        <th is='sortable' :column="'postal_code'">{{ trans('admin.customer.columns.postal_code') }}</th>
                                        <th is='sortable' :column="'device_type'">{{ trans('admin.customer.columns.device_type') }}</th>
                                        <th is='sortable' :column="'device_token'">{{ trans('admin.customer.columns.device_token') }}</th> --}}
                                            {{-- <th is='sortable' :column="'login_token'">{{ trans('admin.customer.columns.login_token') }}</th>
                                        <th is='sortable' :column="'reset_pass_token'">{{ trans('admin.customer.columns.reset_pass_token') }}</th>
                                        <th is='sortable' :column="'language'">{{ trans('admin.customer.columns.language') }}</th>
                                        <th is='sortable' :column="'currency'">{{ trans('admin.customer.columns.currency') }}</th>
                                        <th is='sortable' :column="'wallet_balance'">{{ trans('admin.customer.columns.wallet_balance') }}</th> --}}
                                            {{-- <th is='sortable' :column="'last_seen'">{{ trans('admin.customer.columns.last_seen') }}</th>
                                        <th is='sortable' :column="'login_status'">{{ trans('admin.customer.columns.login_status') }}</th> --}}
                                            <th is='sortable' :column="'status'">
                                                {{ trans('admin.customer.columns.status') }}</th>

                                            <th is='sortable' :column="'action'">Action</th>
                                            <th></th>
                                        </tr>
                                        <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                            <td class="bg-bulk-info d-table-cell text-center" colspan="36">
                                                <span
                                                    class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                    @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAll('/admin/customers')"
                                                        v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                            class="fa"
                                                            :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                        {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                        @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary"
                                                        @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                                </span>

                                                <span class="pull-right pr-2">
                                                    @can('admin.customer.bulk-delete')
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                            @click="bulkDelete('/admin/customers/update/bulk-destroy')">{{ trans('Archive') }}</button>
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
                                            <td>@{{ item.first_name }}</td>
                                            <td>@{{ item.last_name }}</td>
                                            {{-- <td>@{{ item.social_id }}</td>
                                        <td>@{{ item.social_type }}</td>
                                        <td>@{{ item.avatar }}</td> --}}
                                            {{-- <td>@{{ item.email }}</td> --}}
                                            {{-- <td>@{{ item.country_code }}</td> --}}
                                            <td>@{{ item.phone_number }}</td>
                                            {{-- <td>@{{ item.birth_date | date }}</td>
                                        <td>@{{ item.gender }}</td>
                                        <td>@{{ item.phone_verified }}</td>
                                        <td>@{{ item.email_verified }}</td>
                                        <td>@{{ item.address }}</td>
                                        <td>@{{ item.city }}</td>
                                        <td>@{{ item.state_id }}</td>
                                        <td>@{{ item.country_id }}</td>
                                        <td>@{{ item.postal_code }}</td>
                                        <td>@{{ item.device_type }}</td>
                                        <td>@{{ item.device_token }}</td> --}}
                                            {{-- <td>@{{ item.login_token }}</td>
                                        <td>@{{ item.reset_pass_token }}</td>
                                        <td>@{{ item.language }}</td>
                                        <td>@{{ item.currency }}</td>
                                        <td>@{{ item.wallet_balance }}</td>
                                        <td>@{{ item.last_seen | datetime }}</td>
                                        <td>@{{ item.login_status }}</td> --}}
                                            {{-- <td>@{{ item.status }}</td> --}}
                                            <td>
                                                <label class="switch switch-3d switch-success">
                                                    <input type="checkbox" class="switch-input"
                                                        v-model="collection[index].status"
                                                        @change="toggleSwitch(item.resource_url, 'status', collection[index])">

                                                    <span class="switch-slider"></span>
                                                </label>
                                            </td>

                                            {{-- <td>@{{ item.referral_code }}</td>
                                        <td>@{{ item.invite_code }}</td>
                                        <td>@{{ item.salt }}</td>
                                        <td>@{{ item.otp }}</td>
                                        <td>@{{ item.strip_id }}</td>
                                        <td>@{{ item.delete_status }}</td> --}}
                                            <td>
                                                {{-- <div class="row no-gutters"> --}}
                                                <template v-if="!isArchived">
                                                    {{-- <div class="col-auto"> --}}

                                                    <a class="btn btn-sm  btn-info" :href="item.resource_url + '/edit'"
                                                        title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                        role="button"><i class="fa fa-edit"></i></a>
                                                    {{-- </div> --}}
                                                    @can('admin.customer.delete')
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                title="{{ trans('Archive') }}"><i
                                                                    class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    @endcan
                                                    {{-- </div> --}}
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
                                @can('admin.customer.create')
                                    <a class="btn btn-primary d-none" href="{{ url('admin/customers/create') }}"
                                        role="button"><i class="fa fa-plus"></i>&nbsp;
                                        {{ trans('admin.customer.actions.create') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </customer-listing>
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
