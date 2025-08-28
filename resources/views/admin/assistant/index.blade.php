@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.assistant.actions.index'))

@section('body')

    <assistant-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/assistants') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.assistant.actions.index') }}
                        <a class="btn btn-primary  btn-sm pull-right m-b-0" href="{{ url('admin/assistants/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.assistant.actions.create') }}</a>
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

                            <table class="table table-hover table-listing">
                                <thead>
                                    <tr>
                                        <th class="bulk-checkbox">
                                            <input class="form-check-input" id="enabled" type="checkbox" v-model="isClickedAll" v-validate="''" data-vv-name="enabled"  name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                                            <label class="form-check-label" for="enabled">
                                                #
                                            </label>
                                        </th>

                                        <th is='sortable' :column="'id'">{{ trans('admin.assistant.columns.id') }}</th>
                                        <th is='sortable' :column="'first_name'">{{ trans('admin.assistant.columns.first_name') }}</th>
                                        {{-- <th is='sortable' :column="'middle_name'">{{ trans('admin.assistant.columns.middle_name') }}</th> --}}
                                        <th is='sortable' :column="'last_name'">{{ trans('admin.assistant.columns.last_name') }}</th>
                                        {{-- <th is='sortable' :column="'ssn'">{{ trans('admin.assistant.columns.ssn') }}</th> --}}
                                        {{-- <th is='sortable' :column="'dob'">{{ trans('admin.assistant.columns.dob') }}</th> --}}
                                        {{-- <th is='sortable' :column="'age'">{{ trans('admin.assistant.columns.age') }}</th> --}}
                                        {{-- <th is='sortable' :column="'assistant_pin'">{{ trans('admin.assistant.columns.assistant_pin') }}</th> --}}
                                        {{-- <th is='sortable' :column="'driver_license_number'">{{ trans('admin.assistant.columns.driver_license_number') }}</th> --}}
                                        {{-- <th is='sortable' :column="'home_address'">{{ trans('admin.assistant.columns.home_address') }}</th> --}}
                                        <th is='sortable' :column="'payroll_number'">{{ trans('admin.assistant.columns.payroll_number') }}</th>
                                        <th is='sortable' :column="'phone_number'">{{ trans('admin.assistant.columns.phone_number') }}</th>
                                        <th is='sortable' :column="'email'">{{ trans('admin.assistant.columns.email') }}</th>
                                        <th is='sortable' :column="'contract_start_date'">{{ trans('admin.assistant.columns.contract_start_date') }}</th>
                                        <th is='sortable' :column="'contract_end_date'">{{ trans('admin.assistant.columns.contract_end_date') }}</th>
                                        {{-- <th is='sortable' :column="'salary_type'">{{ trans('admin.assistant.columns.salary_type') }}</th> --}}
                                        {{-- <th is='sortable' :column="'salary'">{{ trans('admin.assistant.columns.salary') }}</th> --}}
                                        {{-- <th is='sortable' :column="'services_provided'">{{ trans('admin.assistant.columns.services_provided') }}</th> --}}
                                        {{-- <th is='sortable' :column="'schedule'">{{ trans('admin.assistant.columns.schedule') }}</th> --}}

                                        <th></th>
                                    </tr>
                                    <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                        <td class="bg-bulk-info d-table-cell text-center" colspan="21">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/assistants')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                            <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/assistants/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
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
                                        <td>@{{ item.first_name }}</td>
                                        {{-- <td>@{{ item.middle_name }}</td> --}}
                                        <td>@{{ item.last_name }}</td>
                                        {{-- <td>@{{ item.ssn }}</td> --}}
                                        {{-- <td>@{{ item.dob | date }}</td>
                                        <td>@{{ item.age }}</td>
                                        <td>@{{ item.assistant_pin }}</td> --}}
                                        {{-- <td>@{{ item.driver_license_number }}</td> --}}
                                        {{-- <td>@{{ item.home_address }}</td> --}}
                                        <td>@{{ item.payroll_number }}</td>
                                        <td>@{{ item.phone_number }}</td>
                                        <td>@{{ item.email }}</td>
                                        <td>@{{ item.contract_start_date | date }}</td>
                                        <td>@{{ item.contract_end_date | date }}</td>
                                        {{-- <td>@{{ item.salary_type }}</td>
                                        <td>@{{ item.salary }}</td>
                                        <td>@{{ item.services_provided }}</td>
                                        <td>@{{ item.schedule }}</td> --}}

                                        <td>
                                            <div class="row no-gutters">
                                                <div class="col-auto">
                                                    <a class="btn btn-sm  btn-info" :href="item.assistant_availiblity" title="Assistant Availbility" role="button"><i class=" fa fa-calendar"></i></a>
                                                </div>
                                                <div class="col-auto">
                                                    <a class="btn btn-sm  btn-info" :href="item.assistancecertification_url " title="{{ trans('Assistant certificate') }}" role="button"><i class="fa fa-file"></i></a>
                                                </div>
                                                <div class="col-auto">
                                                    <a class="btn btn-sm  btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                </div>
                                                <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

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
                                <a class="btn btn-primary " href="{{ url('admin/assistants/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.assistant.actions.create') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </assistant-listing>

@endsection
