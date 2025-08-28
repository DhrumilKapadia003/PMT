@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.service-category.actions.index'))

@section('body')

    <service-category-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/service-categories') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.service-category.actions.index') }}
                        @can('admin.service-category.create')
                        <a class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/service-categories/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.service-category.actions.create') }}</a>
                        @endcan
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <form @submit.prevent="">
                                <div class="row justify-content-md-between">
                                    <div class="col col-lg-7 col-xl-4 form-group">
                                        <div class="input-group">
                                            <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Creation FIlter -->
                                    <!-- <div class="col col-lg-5 col-xl-4 form-group">
                                        <div class="input-group">
                                            <date-range-picker v-model="dateRange"></date-range-picker>
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter2('date_range', dateRange)">
                                                    <i class="fa fa-calendar"></i>&nbsp; Filter
                                                </button>
                                            </span>
                                        </div>
                                    </div> -->
                                    <div class="col-sm-auto form-group">
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" id="statusDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                @{{ selectedStatusLabel }}
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="statusDropdown">
                                                <a class="dropdown-item" @click="filterStatus(1)">Active</a>
                                                <a class="dropdown-item" @click="filterStatus(0)">Inactive</a>
                                                <a class="dropdown-item" @click="filterStatus(null)">All</a>
                                            </div>
                                        </div>
                                    </div>
                                    @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                    <div class="col-sm-auto form-group">
                                        <button class="btn btn-primary pr-3 pl-3" @click="openServiceCategoryModal">{{ trans('Select Service Category') }}</button>
                                    </div>
                                    @endif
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
                                <div v-if="collection.length === 0" class="text-center my-5 py-4">
                                    <img 
                                        src="/images/file.png" 
                                        alt="No Service Categories" 
                                        style="width: 140px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);" 
                                        class="mb-3"
                                    >
                                    <p class="fs-5 mb-4">
                                        No service categories available.<br>
                                        Please select a service category.
                                    </p>

                                    @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                    <div class="d-flex justify-content-center">
                                    <button 
                                        class="btn btn-primary px-4 py-2 fw-semibold shadow-sm"
                                        @click="openServiceCategoryModal"
                                        style="transition: background-color 0.3s ease;"
                                        @mouseover="event => event.target.style.backgroundColor='#004aaf'"
                                        @mouseout="event => event.target.style.backgroundColor=''"
                                    >
                                        {{ trans('Select Service Category') }}
                                    </button>
                                    </div>
                                    @endif
                                </div>

                                <div v-else>
                                    <table class="table table-hover table-listing">
                                        <thead>
                                            <tr>
                                                <th class="bulk-checkbox">
                                                    <input class="form-check-input" id="enabled" type="checkbox" v-model="isClickedAll" v-validate="''" data-vv-name="enabled"  name="enabled_fake_element" @click="onBulkItemsClickedAllWithPagination()">
                                                    <label class="form-check-label" for="enabled">
                                                        #
                                                    </label>
                                                </th>
                                                <th is='sortable' :column="'id'">{{ trans('admin.service-category.columns.id') }}</th>
                                                {{-- <th is='sortable' :column="'service_category_id'">{{ trans('admin.service-category.columns.service_category_id') }}</th> --}}
                                                <th is='sortable' :column="'category_name'">{{ trans('admin.service-category.columns.category_name') }}</th>
                                                <th is='sortable' :column="'category_image'">{{ trans('admin.service-category.columns.category_image') }}</th>
                                                {{-- <th is='sortable' :column="'category_type'">{{ trans('admin.service-category.columns.category_type') }}</th> --}}
                                                {{-- <th is='sortable' :column="'level_type'">{{ trans('admin.service-category.columns.level_type') }}</th>
                                                <th is='sortable' :column="'level_amount'">{{ trans('admin.service-category.columns.level_amount') }}</th>
                                                <th is='sortable' :column="'priority'">{{ trans('admin.service-category.columns.priority') }}</th> --}}
                                                {{-- <th is='sortable' :column="'status'">{{ trans('admin.service-category.columns.status') }}</th> --}}

                                                <th></th>
                                            </tr>
                                            @if(auth()->user()->hasRole('Administrator'))
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="14">
                                                    <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/service-categories')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                                href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                                    <span class="pull-right pr-2">
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/service-categories/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                                    </span>

                                                </td>
                                            </tr>
                                            @endif
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                                <td class="bulk-checkbox">
                                                    <input class="form-check-input" :id="'enabled' + item.id" type="checkbox" v-model="bulkItems[item.id]" v-validate="''" :data-vv-name="'enabled' + item.id"  :name="'enabled' + item.id + '_fake_element'" @click="onBulkItemClicked(item.id)" :disabled="bulkCheckingAllLoader">
                                                    <label class="form-check-label" :for="'enabled' + item.id">
                                                    </label>
                                                </td>
                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.category_name }}</td>

                                                {{-- {{ dd(@{{item.image_url}}) }} --}}
                                                <td><img width="100px" :src=item.image_url></td>
                                                {{-- <td>
                                                    <label class="switch switch-3d switch-success">
                                                        <input type="checkbox" class="switch-input" v-model="collection[index].status" @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                        <span class="switch-slider"></span>
                                                    </label>
                                                </td> --}}
                                                <td>
                                                    <div class="row no-gutters">
                                                        @can('admin.service-category.edit')
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm  btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        @endcan
                                                        @can('admin.service-category.delete')
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                        @endcan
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
                                        {{-- <a class="btn btn-primary" href="{{ url('admin/service-categories/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.service-category.actions.create') }}</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="serviceCategoryModal" tabindex="-1" role="dialog" aria-labelledby="serviceCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="serviceCategoryModalLabel">Select Service Categories</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeServiceCategoryModal">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div v-for="(category, index) in modalCategories" :key="category.id"
                                class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-2 border rounded shadow-sm h-100">
                                <input type="checkbox"
                                    :id="'category_' + category.id"
                                    v-model="selectedCategories"
                                    :value="category.id"
                                    class="form-check-input mr-3 mt-0" />
                                
                                <label :for="'category_' + category.id" class="d-flex align-items-center cursor-pointer w-100">
                                <div class="mr-2">
                                    <img v-if="category.image_url"
                                        :src="category.image_url"
                                        alt="Category Image"
                                        class="img-thumbnail"
                                        style="width: 40px; height: 40px; object-fit: cover;" />
                                    <div v-else
                                        class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                        style="width: 40px; height: 40px;">
                                    <i class="fas fa-tag"></i>
                                    </div>
                                </div>
                                <span class="ml-2">@{{ category.category_name }}</span>
                                </label>
                            </div>
                            </div>
                        </div>
                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeServiceCategoryModal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="submitSelectedCategories">Submit</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </service-category-listing>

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
.daterangepicker {
    z-index: 1050 !important; /* Ensures it appears above everything */
    position: absolute !important;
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
