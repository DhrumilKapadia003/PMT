@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Special Assistance'))

@section('body')

    <special-assistance-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/special-assistances') }}'"
        :services="{{ $services->toJson() }}" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('Special Assistance') }}
                        @can('admin.special-assistance.create')
                            <a class="btn btn-primary btn-sm pull-right m-b-0"
                                href="{{ url('admin/special-assistances/create') }}" role="button"><i
                                    class="fa fa-plus"></i>&nbsp; {{ trans('New Special Assistance') }}</a>
                        @endcan
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <form @submit.prevent="">
                                <div class="row">
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="input-group">
                                            <input class="form-control"
                                                placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}"
                                                v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary"
                                                    @click="filter('search', search)">
                                                    <i class="fa fa-search"></i>&nbsp;
                                                    {{ trans('brackets/admin-ui::admin.btn.search') }}
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Creation Filter -->
                                    <!-- <div class="col-md-4 col-sm-6 mb-2">
                                                <div class="input-group">
                                                    <date-range-picker v-model="dateRange"></date-range-picker>
                                                    <span class="input-group-append">
                                                        <button type="button" class="btn btn-primary" @click="filter2('date_range', dateRange)">
                                                            <i class="fa fa-calendar"></i>&nbsp; Filter
                                                        </button>
                                                    </span>
                                                </div>
                                            </div> -->
                                    <div class="col-sm-auto form-group ">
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
                                    <div class="col-sm-auto form-group ">
                                        <multiselect v-model="selectedServices" :options="services"
                                            :multiple="true" :close-on-select="false" :clear-on-select="false"
                                            :preserve-search="true" label="service_name" track-by="id"
                                            placeholder="Select services" class="custom-multiselect" @input="filterService">
                                        </multiselect>
                                    </div>
                                    <div class="col-sm-auto form-group ">
                                         @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                        <div class="col-sm-auto form-group">
                                            <button class="btn btn-primary pr-3 pl-3" @click="openSpecialAssistantModal">{{ trans('Select Special Assistance') }}</button>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-sm-auto form-group ">
                                        <select class="form-control" v-model="pagination.state.per_page">

                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                    <!-- Ensure Next Row -->
                                    <div class="w-100"></div>

                                    <div class="col-md-4 col-sm-6 mb-2">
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
                                                    href="{{ route('admin/special-assistances/index', ['is_archive' => 'archive']) }}">Archive</a>
                                                <a class="dropdown-item"
                                                    href="{{ route('admin/special-assistances/index', ['is_archive' => 'not_archive']) }}">Not
                                                    Archive</a>
                                            </div>
                                        </div>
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
                                        No Special Assistance available.<br>
                                        Please select a special Assistance.
                                    </p>

                                    @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                    <div class="d-flex justify-content-center">
                                    <button 
                                        class="btn btn-primary px-4 py-2 fw-semibold shadow-sm"
                                        @click="openSpecialAssistantModal"
                                        style="transition: background-color 0.3s ease;"
                                        @mouseover="event => event.target.style.backgroundColor='#004aaf'"
                                        @mouseout="event => event.target.style.backgroundColor=''"
                                    >
                                        {{ trans('Select Special Assistance') }}
                                    </button>
                                    </div>
                                    @endif
                                </div>

                                <div v-else>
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

                                                <th is='sortable' :column="'id'">{{ trans('Id') }}</th>
                                                <th is='sortable' :column="'name'">{{ trans('Name') }}</th>
                                                <th is='sortable' :column="'name'">{{ trans('Service') }}</th>
                                                {{-- <th is='sortable' :column="'status'">{{ trans('Status') }}</th> --}}

                                                <th></th>
                                            </tr>
                                            <tr v-if="!isArchived" v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="5">
                                                    <span
                                                        class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }}
                                                        @{{ clickedBulkItemsCount }}. <a href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAll('/admin/special-assistances')"
                                                            v-if="(clickedBulkItemsCount < pagination.state.total)"> <i
                                                                class="fa"
                                                                :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i>
                                                            {{ trans('brackets/admin-ui::admin.listing.check_all_items') }}
                                                            @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                            href="#" class="text-primary"
                                                            @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>
                                                    </span>

                                                    <span class="pull-right pr-2">
                                                        @can('admin.special-assistance.bulk-delete')
                                                            <button class="btn btn-sm btn-danger pr-3 pl-3"
                                                                @click="bulkDelete('/admin/special-assistances/bulk-destroy')">{{ trans('Archive') }}</button>
                                                        </span>
                                                    @endcan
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
                                                <td>@{{ item.service_names || (item.service && item.service.service_name) || '' }}</td>
                                                {{-- <td>@{{ item.status }}</td> --}}
                                                {{-- <td>
                                                <label class="switch switch-3d switch-success">
                                                    <input type="checkbox" class="switch-input" v-model="collection[index].status" @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                    <span class="switch-slider"></span>
                                                </label>
                                            </td> --}}
                                                <td>
                                                    <div class="row no-gutters">
                                                        <template v-if="!isArchived">

                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info"
                                                                    :href="item.resource_url + '/edit'"
                                                                    title="{{ trans('brackets/admin-ui::admin.btn.edit') }}"
                                                                    role="button"><i class="fa fa-edit"></i></a>
                                                            </div>

                                                            @can('admin.special-assistance.delete')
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
                                        {{-- <a class="btn btn-primary" href="{{ url('admin/special-assistances/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('New Special Assistance') }}</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="specialAssistantModal" tabindex="-1" role="dialog" aria-labelledby="specialAssistantModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="specialAssistantModalLabel">Select Service Categories</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeSpecialAssistantModal">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div v-for="(special_assistant, index) in modalSpecialAssistant" :key="special_assistant.id"
                                class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-2 border rounded shadow-sm h-100">
                                <input type="checkbox"
                                    :id="'special_assistant_' + special_assistant.id"
                                    v-model="selectedSpecialAssistant"
                                    :value="special_assistant.id"
                                    class="form-check-input mr-3 mt-0" />
                                
                                <label :for="'special_assistant_' + special_assistant.id" class="d-flex align-items-center cursor-pointer w-100">
                                <div class="mr-2">
                                    <img v-if="special_assistant.image_url"
                                        :src="special_assistant.image_url"
                                        alt="special_assistant Image"
                                        class="img-thumbnail"
                                        style="width: 40px; height: 40px; object-fit: cover;" />
                                    <div v-else
                                        class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                        style="width: 40px; height: 40px;">
                                    <i class="fas fa-tag"></i>
                                    </div>
                                </div>
                                <span class="ml-2">@{{ special_assistant.name }}</span>
                                </label>
                            </div>
                            </div>
                        </div>
                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closeSpecialAssistantModal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="submitSelectedSpecialAssistant">Submit</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </special-assistance-listing>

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
