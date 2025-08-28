@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.new-driver.actions.index'))

@section('body')

    <new-driver-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/new-drivers') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.new-driver.actions.index') }}
                        <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/new-drivers/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.new-driver.actions.create') }}</a>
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

                                        <th is='sortable' :column="'id'">{{ trans('admin.new-driver.columns.id') }}</th>
                                        <th is='sortable' :column="'employee_type'">{{ trans('admin.new-driver.columns.employee_type') }}</th>
                                        <th is='sortable' :column="'first_name'">{{ trans('admin.new-driver.columns.first_name') }}</th>
                                        <th is='sortable' :column="'last_name'">{{ trans('admin.new-driver.columns.last_name') }}</th>
                                        <th is='sortable' :column="'middle_name'">{{ trans('admin.new-driver.columns.middle_name') }}</th>
                                        <th is='sortable' :column="'business_name'">{{ trans('admin.new-driver.columns.business_name') }}</th>
                                        <th is='sortable' :column="'main_line_phone'">{{ trans('admin.new-driver.columns.main_line_phone') }}</th>
                                        <th is='sortable' :column="'business_tdlr'">{{ trans('admin.new-driver.columns.business_tdlr') }}</th>
                                        <th is='sortable' :column="'business_ein'">{{ trans('admin.new-driver.columns.business_ein') }}</th>
                                        <th is='sortable' :column="'hear_about_tug'">{{ trans('admin.new-driver.columns.hear_about_tug') }}</th>
                                        <th is='sortable' :column="'request_territory'">{{ trans('admin.new-driver.columns.request_territory') }}</th>
                                        <th is='sortable' :column="'dispatch_system'">{{ trans('admin.new-driver.columns.dispatch_system') }}</th>
                                        <th is='sortable' :column="'year_business'">{{ trans('admin.new-driver.columns.year_business') }}</th>
                                        <th is='sortable' :column="'social_id'">{{ trans('admin.new-driver.columns.social_id') }}</th>
                                        <th is='sortable' :column="'social_type'">{{ trans('admin.new-driver.columns.social_type') }}</th>
                                        <th is='sortable' :column="'email'">{{ trans('admin.new-driver.columns.email') }}</th>
                                        <th is='sortable' :column="'country_code'">{{ trans('admin.new-driver.columns.country_code') }}</th>
                                        <th is='sortable' :column="'phone_number'">{{ trans('admin.new-driver.columns.phone_number') }}</th>
                                        <th is='sortable' :column="'birth_date'">{{ trans('admin.new-driver.columns.birth_date') }}</th>
                                        <th is='sortable' :column="'gender'">{{ trans('admin.new-driver.columns.gender') }}</th>
                                        <th is='sortable' :column="'driver_certificate'">{{ trans('admin.new-driver.columns.driver_certificate') }}</th>
                                        <th is='sortable' :column="'phone_verified'">{{ trans('admin.new-driver.columns.phone_verified') }}</th>
                                        <th is='sortable' :column="'email_verified'">{{ trans('admin.new-driver.columns.email_verified') }}</th>
                                        <th is='sortable' :column="'service_ids'">{{ trans('admin.new-driver.columns.service_ids') }}</th>
                                        <th is='sortable' :column="'availble_slots'">{{ trans('admin.new-driver.columns.availble_slots') }}</th>
                                        <th is='sortable' :column="'city'">{{ trans('admin.new-driver.columns.city') }}</th>
                                        <th is='sortable' :column="'state_id'">{{ trans('admin.new-driver.columns.state_id') }}</th>
                                        <th is='sortable' :column="'country_id'">{{ trans('admin.new-driver.columns.country_id') }}</th>
                                        <th is='sortable' :column="'postal_code'">{{ trans('admin.new-driver.columns.postal_code') }}</th>
                                        <th is='sortable' :column="'device_type'">{{ trans('admin.new-driver.columns.device_type') }}</th>
                                        <th is='sortable' :column="'language'">{{ trans('admin.new-driver.columns.language') }}</th>
                                        <th is='sortable' :column="'currency'">{{ trans('admin.new-driver.columns.currency') }}</th>
                                        <th is='sortable' :column="'wallet_balance'">{{ trans('admin.new-driver.columns.wallet_balance') }}</th>
                                        <th is='sortable' :column="'last_seen'">{{ trans('admin.new-driver.columns.last_seen') }}</th>
                                        <th is='sortable' :column="'login_status'">{{ trans('admin.new-driver.columns.login_status') }}</th>
                                        <th is='sortable' :column="'payment_email'">{{ trans('admin.new-driver.columns.payment_email') }}</th>
                                        <th is='sortable' :column="'account_holder_name'">{{ trans('admin.new-driver.columns.account_holder_name') }}</th>
                                        <th is='sortable' :column="'bank_name'">{{ trans('admin.new-driver.columns.bank_name') }}</th>
                                        <th is='sortable' :column="'bank_location'">{{ trans('admin.new-driver.columns.bank_location') }}</th>
                                        <th is='sortable' :column="'bank_code'">{{ trans('admin.new-driver.columns.bank_code') }}</th>
                                        <th is='sortable' :column="'bank_account_number'">{{ trans('admin.new-driver.columns.bank_account_number') }}</th>
                                        <th is='sortable' :column="'status'">{{ trans('admin.new-driver.columns.status') }}</th>
                                        <th is='sortable' :column="'check_all'">{{ trans('admin.new-driver.columns.check_all') }}</th>
                                        <th is='sortable' :column="'bank_state_id'">{{ trans('admin.new-driver.columns.bank_state_id') }}</th>
                                        <th is='sortable' :column="'referral_code'">{{ trans('admin.new-driver.columns.referral_code') }}</th>
                                        <th is='sortable' :column="'invite_code'">{{ trans('admin.new-driver.columns.invite_code') }}</th>
                                        <th is='sortable' :column="'salt'">{{ trans('admin.new-driver.columns.salt') }}</th>
                                        <th is='sortable' :column="'otp'">{{ trans('admin.new-driver.columns.otp') }}</th>
                                        <th is='sortable' :column="'ssn'">{{ trans('admin.new-driver.columns.ssn') }}</th>
                                        <th is='sortable' :column="'age'">{{ trans('admin.new-driver.columns.age') }}</th>
                                        <th is='sortable' :column="'driver_pin'">{{ trans('admin.new-driver.columns.driver_pin') }}</th>
                                        <th is='sortable' :column="'license_number'">{{ trans('admin.new-driver.columns.license_number') }}</th>
                                        <th is='sortable' :column="'expiry_date'">{{ trans('admin.new-driver.columns.expiry_date') }}</th>
                                        <th is='sortable' :column="'payroll_number'">{{ trans('admin.new-driver.columns.payroll_number') }}</th>
                                        <th is='sortable' :column="'contract_start_date'">{{ trans('admin.new-driver.columns.contract_start_date') }}</th>
                                        <th is='sortable' :column="'contract_end_date'">{{ trans('admin.new-driver.columns.contract_end_date') }}</th>
                                        <th is='sortable' :column="'working_hours'">{{ trans('admin.new-driver.columns.working_hours') }}</th>
                                        <th is='sortable' :column="'salary'">{{ trans('admin.new-driver.columns.salary') }}</th>
                                        <th is='sortable' :column="'service_id'">{{ trans('admin.new-driver.columns.service_id') }}</th>
                                        <th is='sortable' :column="'is_service_kids'">{{ trans('admin.new-driver.columns.is_service_kids') }}</th>
                                        <th is='sortable' :column="'salary_type'">{{ trans('admin.new-driver.columns.salary_type') }}</th>
                                        <th is='sortable' :column="'special_assistant_id'">{{ trans('admin.new-driver.columns.special_assistant_id') }}</th>
                                        <th is='sortable' :column="'provider_id'">{{ trans('admin.new-driver.columns.provider_id') }}</th>
                                        <th is='sortable' :column="'created_by'">{{ trans('admin.new-driver.columns.created_by') }}</th>
                                        <th is='sortable' :column="'role_id'">{{ trans('admin.new-driver.columns.role_id') }}</th>
                                        <th is='sortable' :column="'is_driver_online'">{{ trans('admin.new-driver.columns.is_driver_online') }}</th>
                                        <th is='sortable' :column="'latitude'">{{ trans('admin.new-driver.columns.latitude') }}</th>
                                        <th is='sortable' :column="'longitude'">{{ trans('admin.new-driver.columns.longitude') }}</th>
                                        <th is='sortable' :column="'is_on_special_assistance'">{{ trans('admin.new-driver.columns.is_on_special_assistance') }}</th>
                                        <th is='sortable' :column="'is_created_from'">{{ trans('admin.new-driver.columns.is_created_from') }}</th>
                                        <th is='sortable' :column="'special_assistant_ids'">{{ trans('admin.new-driver.columns.special_assistant_ids') }}</th>
                                        <th is='sortable' :column="'geo_location_id'">{{ trans('admin.new-driver.columns.geo_location_id') }}</th>
                                        <th is='sortable' :column="'assistant_pin'">{{ trans('admin.new-driver.columns.assistant_pin') }}</th>
                                        <th is='sortable' :column="'is_job_applicant'">{{ trans('admin.new-driver.columns.is_job_applicant') }}</th>

                                        <th></th>
                                    </tr>
                                    <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                        <td class="bg-bulk-info d-table-cell text-center" colspan="76">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/new-drivers')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                        href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                            <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/new-drivers/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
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
                                        <td>@{{ item.employee_type }}</td>
                                        <td>@{{ item.first_name }}</td>
                                        <td>@{{ item.last_name }}</td>
                                        <td>@{{ item.middle_name }}</td>
                                        <td>@{{ item.business_name }}</td>
                                        <td>@{{ item.main_line_phone }}</td>
                                        <td>@{{ item.business_tdlr }}</td>
                                        <td>@{{ item.business_ein }}</td>
                                        <td>@{{ item.hear_about_tug }}</td>
                                        <td>@{{ item.request_territory }}</td>
                                        <td>@{{ item.dispatch_system }}</td>
                                        <td>@{{ item.year_business | date }}</td>
                                        <td>@{{ item.social_id }}</td>
                                        <td>@{{ item.social_type }}</td>
                                        <td>@{{ item.email }}</td>
                                        <td>@{{ item.country_code }}</td>
                                        <td>@{{ item.phone_number }}</td>
                                        <td>@{{ item.birth_date | date }}</td>
                                        <td>@{{ item.gender }}</td>
                                        <td>@{{ item.driver_certificate }}</td>
                                        <td>@{{ item.phone_verified }}</td>
                                        <td>@{{ item.email_verified }}</td>
                                        <td>@{{ item.service_ids }}</td>
                                        <td>@{{ item.availble_slots }}</td>
                                        <td>@{{ item.city }}</td>
                                        <td>@{{ item.state_id }}</td>
                                        <td>@{{ item.country_id }}</td>
                                        <td>@{{ item.postal_code }}</td>
                                        <td>@{{ item.device_type }}</td>
                                        <td>@{{ item.language }}</td>
                                        <td>@{{ item.currency }}</td>
                                        <td>@{{ item.wallet_balance }}</td>
                                        <td>@{{ item.last_seen | datetime }}</td>
                                        <td>@{{ item.login_status }}</td>
                                        <td>@{{ item.payment_email }}</td>
                                        <td>@{{ item.account_holder_name }}</td>
                                        <td>@{{ item.bank_name }}</td>
                                        <td>@{{ item.bank_location }}</td>
                                        <td>@{{ item.bank_code }}</td>
                                        <td>@{{ item.bank_account_number }}</td>
                                        <td>@{{ item.status }}</td>
                                        <td>@{{ item.check_all }}</td>
                                        <td>@{{ item.bank_state_id }}</td>
                                        <td>@{{ item.referral_code }}</td>
                                        <td>@{{ item.invite_code }}</td>
                                        <td>@{{ item.salt }}</td>
                                        <td>@{{ item.otp }}</td>
                                        <td>@{{ item.ssn }}</td>
                                        <td>@{{ item.age }}</td>
                                        <td>@{{ item.driver_pin }}</td>
                                        <td>@{{ item.license_number }}</td>
                                        <td>@{{ item.expiry_date | date }}</td>
                                        <td>@{{ item.payroll_number }}</td>
                                        <td>@{{ item.contract_start_date | date }}</td>
                                        <td>@{{ item.contract_end_date | date }}</td>
                                        <td>@{{ item.working_hours }}</td>
                                        <td>@{{ item.salary }}</td>
                                        <td>@{{ item.service_id }}</td>
                                        <td>@{{ item.is_service_kids }}</td>
                                        <td>@{{ item.salary_type }}</td>
                                        <td>@{{ item.special_assistant_id }}</td>
                                        <td>@{{ item.provider_id }}</td>
                                        <td>@{{ item.created_by }}</td>
                                        <td>@{{ item.role_id }}</td>
                                        <td>@{{ item.is_driver_online }}</td>
                                        <td>@{{ item.latitude }}</td>
                                        <td>@{{ item.longitude }}</td>
                                        <td>@{{ item.is_on_special_assistance }}</td>
                                        <td>@{{ item.is_created_from }}</td>
                                        <td>@{{ item.special_assistant_ids }}</td>
                                        <td>@{{ item.geo_location_id }}</td>
                                        <td>@{{ item.assistant_pin }}</td>
                                        <td>@{{ item.is_job_applicant }}</td>
                                        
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
                                <a class="btn btn-primary btn-spinner" href="{{ url('admin/new-drivers/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.new-driver.actions.create') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </new-driver-listing>

@endsection