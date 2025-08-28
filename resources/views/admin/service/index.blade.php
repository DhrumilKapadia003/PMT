@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.service.actions.index'))

@section('body')

    <service-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/services') }}'" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.service.actions.index') }}
                        @can('admin.service.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/services/create') }}"
                                role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.service.actions.create') }}</a>
                        @endcan
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <form @submit.prevent="">
                                <div class="row justify-content-md-between">
                                    <div class="col-sm-auto">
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
                                    <!-- Creation FIlter -->
                                    <!-- <div class="col-sm-auto">
                                                <div class="input-group">
                                                    <date-range-picker v-model="dateRange"></date-range-picker>
                                                    <span class="input-group-append">
                                                        <button type="button" class="btn btn-primary" @click="filter2('date_range', dateRange)">
                                                            <i class="fa fa-calendar"></i>&nbsp; Filter
                                                        </button>
                                                    </span>
                                                </div>
                                            </div> -->
                                    <div class="col-sm-auto">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="statusDropdown" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                @{{ selectedStatusLabel }}
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="statusDropdown">
                                                <a class="dropdown-item" @click="filterStatus(1)">Active</a>
                                                <a class="dropdown-item" @click="filterStatus(0)">Inactive</a>
                                                <a class="dropdown-item" @click="filterStatus(null)">All</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-auto">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="verificationTypeDropdown" data-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                                @{{ selectedVerificationTypeLabel }}
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="verificationTypeDropdown">
                                                <a class="dropdown-item" @click="filterVerificationType(1)">OTP</a>
                                                <a class="dropdown-item" @click="filterVerificationType(2)">Signature</a>
                                                <a class="dropdown-item" @click="filterVerificationType(4)">Document</a>
                                                <a class="dropdown-item" @click="filterVerificationType(null)">All</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-auto">
                                        @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                        <div class="col-sm-auto form-group">
                                            <button class="btn btn-primary pr-3 pl-3" @click="openServiceModal">{{ trans('Select Service') }}</button>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2 form-group ">
                                        <select class="form-control" v-model="pagination.state.per_page">

                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <div v-if="collection.length === 0" class="text-center my-5 py-4">
                                    <img 
                                        src="/images/file.png" 
                                        alt="No Service Categories" 
                                        style="width: 140px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);" 
                                        class="mb-3"
                                    >
                                    <p class="fs-5 mb-4">
                                        No services available.<br>
                                        Please select a service.
                                    </p>

                                    @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                    <div class="d-flex justify-content-center">
                                    <button 
                                        class="btn btn-primary px-4 py-2 fw-semibold shadow-sm"
                                        @click="openServiceModal"
                                        style="transition: background-color 0.3s ease;"
                                        @mouseover="event => event.target.style.backgroundColor='#004aaf'"
                                        @mouseout="event => event.target.style.backgroundColor=''"
                                    >
                                        {{ trans('Select Services') }}
                                    </button>
                                    </div>
                                    @endif
                                </div>

                                <div v-else>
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
                                                    {{ trans('admin.service.columns.id') }}</th>
                                                <th is='sortable' :column="'category_id'">
                                                    {{ trans('admin.service.columns.category_id') }}</th>
                                                <th is='sortable' :column="'service_name'">
                                                    {{ trans('admin.service.columns.service_name') }}</th>
                                                {{-- <th is='sortable' :column="'service_name_french'">{{ trans('admin.service.columns.service_name_french') }}</th>
                                            <th is='sortable' :column="'service_name_spanish'">{{ trans('admin.service.columns.service_name_spanish') }}</th>
                                            <th is='sortable' :column="'service_name_swati'">{{ trans('admin.service.columns.service_name_swati') }}</th> --}}
                                                <th is='sortable' :column="'service_image'">
                                                    {{ trans('admin.service.columns.service_image') }}</th>
                                                {{-- <th is='sortable' :column="'fixed_fare'">{{ trans('admin.service.columns.fixed_fare') }}</th> --}}
                                                {{-- <th is='sortable' :column="'base_fare'">{{ trans('Base Price') }}</th> --}}
                                                {{-- <th is='sortable' :column="'visit_fare'">{{ trans('admin.service.columns.visit_fare') }}</th>
                                            <th is='sortable' :column="'price_per_hour'">{{ trans('admin.service.columns.price_per_hour') }}</th>
                                            <th is='sortable' :column="'price_per_km'">{{ trans('admin.service.columns.price_per_km') }}</th>
                                            <th is='sortable' :column="'price_per_min'">{{ trans('admin.service.columns.price_per_min') }}</th>
                                            <th is='sortable' :column="'user_cancellation_charge'">{{ trans('admin.service.columns.user_cancellation_charge') }}</th>
                                            <th is='sortable' :column="'user_cancellation_time'">{{ trans('admin.service.columns.user_cancellation_time') }}</th> --}}
                                                {{-- <th is='sortable' :column="'admin_commission'">{{ trans('Site Commission') }}</th> --}}
                                                {{-- <th is='sortable' :column="'surge_price'">{{ trans('admin.service.columns.surge_price') }}</th>
                                            <th is='sortable' :column="'start_time'">{{ trans('admin.service.columns.start_time') }}</th>
                                            <th is='sortable' :column="'end_time'">{{ trans('admin.service.columns.end_time') }}</th>
                                            <th is='sortable' :column="'surge_type'">{{ trans('admin.service.columns.surge_type') }}</th>
                                            <th is='sortable' :column="'surge_value'">{{ trans('admin.service.columns.surge_value') }}</th>
                                            <th is='sortable' :column="'amount_type'">{{ trans('admin.service.columns.amount_type') }}</th>
                                            <th is='sortable' :column="'night_surcharge'">{{ trans('admin.service.columns.night_surcharge') }}</th>
                                            <th is='sortable' :column="'night_surcharge_start'">{{ trans('admin.service.columns.night_surcharge_start') }}</th>
                                            <th is='sortable' :column="'night_surcharge_stop'">{{ trans('admin.service.columns.night_surcharge_stop') }}</th>
                                            <th is='sortable' :column="'night_surchare_rate'">{{ trans('admin.service.columns.night_surchare_rate') }}</th>
                                            <th is='sortable' :column="'peektime_surcharge'">{{ trans('admin.service.columns.peektime_surcharge') }}</th>
                                            <th is='sortable' :column="'monday_start_time'">{{ trans('admin.service.columns.monday_start_time') }}</th>
                                            <th is='sortable' :column="'monday_stop_time'">{{ trans('admin.service.columns.monday_stop_time') }}</th>
                                            <th is='sortable' :column="'monday_surcharge'">{{ trans('admin.service.columns.monday_surcharge') }}</th>
                                            <th is='sortable' :column="'tuesday_start_time'">{{ trans('admin.service.columns.tuesday_start_time') }}</th>
                                            <th is='sortable' :column="'tuesday_stop_time'">{{ trans('admin.service.columns.tuesday_stop_time') }}</th>
                                            <th is='sortable' :column="'tuesday_surcharge'">{{ trans('admin.service.columns.tuesday_surcharge') }}</th>
                                            <th is='sortable' :column="'wednesday_start_time'">{{ trans('admin.service.columns.wednesday_start_time') }}</th>
                                            <th is='sortable' :column="'wednesday_stop_time'">{{ trans('admin.service.columns.wednesday_stop_time') }}</th>
                                            <th is='sortable' :column="'wednesday_surcharge'">{{ trans('admin.service.columns.wednesday_surcharge') }}</th>
                                            <th is='sortable' :column="'thursday_start_time'">{{ trans('admin.service.columns.thursday_start_time') }}</th>
                                            <th is='sortable' :column="'thursday_stop_time'">{{ trans('admin.service.columns.thursday_stop_time') }}</th>
                                            <th is='sortable' :column="'thursday_surcharge'">{{ trans('admin.service.columns.thursday_surcharge') }}</th>
                                            <th is='sortable' :column="'friday_start_time'">{{ trans('admin.service.columns.friday_start_time') }}</th>
                                            <th is='sortable' :column="'friday_stop_time'">{{ trans('admin.service.columns.friday_stop_time') }}</th>
                                            <th is='sortable' :column="'friday_surcharge'">{{ trans('admin.service.columns.friday_surcharge') }}</th>
                                            <th is='sortable' :column="'saturday_start_time'">{{ trans('admin.service.columns.saturday_start_time') }}</th>
                                            <th is='sortable' :column="'saturday_stop_time'">{{ trans('admin.service.columns.saturday_stop_time') }}</th>
                                            <th is='sortable' :column="'saturday_surcharge'">{{ trans('admin.service.columns.saturday_surcharge') }}</th>
                                            <th is='sortable' :column="'sunday_start_time'">{{ trans('admin.service.columns.sunday_start_time') }}</th>
                                            <th is='sortable' :column="'sunday_stop_time'">{{ trans('admin.service.columns.sunday_stop_time') }}</th>
                                            <th is='sortable' :column="'sunday_surcharge'">{{ trans('admin.service.columns.sunday_surcharge') }}</th> --}}
                                                {{-- <th is='sortable' :column="'status'">{{ trans('admin.service.columns.status') }}</th> --}}
                                                {{-- <th is='sortable' :column="'has_level'">{{ trans('admin.service.columns.has_level') }}</th>
                                            <th is='sortable' :column="'Level_entry'">{{ trans('admin.service.columns.Level_entry') }}</th> --}}

                                                <th></th>
                                            </tr>
                                            @if(auth()->user()->hasRole('Administrator'))
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="53">
                                                    <span
                                                        class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                        @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAll('/admin/services')"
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
                                                            @click="bulkDelete('/admin/services/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                                    </span>

                                                </td>
                                            </tr>
                                            @endif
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
                                                <td>@{{ item.category.category_name ?? '' }}</td>
                                                <td>@{{ item.service_name ?? '' }}</td>
                                                {{-- <td><img width="100px" :src=item.image_url></td>  --}}

                                                <td>
                                                    <template v-if="item.image_url?.mime_type?.startsWith('image/')">
                                                        <img width="100px" :src="item.image_url.url" alt="Image File">
                                                    </template>

                                                    <template v-else-if="item.image_url?.mime_type === 'application/pdf'">
                                                        <a :href="item.image_url.url" target="_blank">
                                                            <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template
                                                        v-else-if="item.image_url?.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'">
                                                        <a :href="item.image_url.url" target="_blank">
                                                            <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template
                                                        v-else-if="item.image_url?.mime_type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || item.image_url?.mime_type === 'application/vnd.ms-excel'">
                                                        <a :href="item.image_url.url" target="_blank">
                                                            <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <template v-else>
                                                        <span>Unsupported file type /File or Image Not Found</span>
                                                    </template>
                                                </td>


                                                {{-- <td>
                                                <label class="switch switch-3d switch-success">
                                                    <input type="checkbox" class="switch-input" v-model="collection[index].status" @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                    <span class="switch-slider"></span>
                                                </label>
                                            </td> --}}
                                                <td>
                                                    <div class="row no-gutters">
                                                        <div class="col-auto">

                                                            <a class="btn btn-sm btn-info" :href="item.resource_url + '/edit'"
                                                                title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                role="button"><i class="fa fa-edit"></i></a>

                                                        </div>
                                                        @can('admin.service.delete')
                                                            <form class="col" @submit.prevent="deleteItem(item.resource_url)">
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
                                        {{-- <a class="btn btn-primary" href="{{ url('admin/services/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.service.actions.create') }}</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-labelledby="serviceModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="serviceModalLabel">Select Services</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeServiceModal">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div v-for="(service, index) in modalServices" :key="service.id"
                                class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-2 border rounded shadow-sm h-100">
                                <input type="checkbox"
                                    :id="'service_' + service.id"
                                    v-model="selectedServices"
                                    :value="service.id"
                                    class="form-check-input mr-3 mt-0" />
                                
                                <label :for="'service_' + service.id" class="d-flex align-items-center cursor-pointer w-100">
                                <div class="mr-2">
                                    <img v-if="service.image_url"
                                        :src="service.image_url"
                                        alt="service Image"
                                        class="img-thumbnail"
                                        style="width: 40px; height: 40px; object-fit: cover;" />
                                    <div v-else
                                        class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                        style="width: 40px; height: 40px;">
                                    <i class="fas fa-tag"></i>
                                    </div>
                                </div>
                                <span class="ml-2">@{{ service.service_name }}</span>
                                </label>
                            </div>
                            </div>
                        </div>
                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeServiceModal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="submitSelectedServices">Submit</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </service-listing>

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
    .modal {
    z-index: 1100;
}
.modal-backdrop {
    z-index: 1090;
}
img.img-thumbnail {
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

.form-check {
    display: flex;
    align-items: center;
}
</style>
