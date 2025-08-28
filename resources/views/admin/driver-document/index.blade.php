@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('Certificates'))

@section('body')

    <driver-document-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/driver-documents') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('Certificates') }}
                        @can('admin.driver-document.create')
                        @if(auth()->user()->hasRole('Administrator'))
                            <a class="btn btn-primary  btn-sm pull-right m-b-0" href="{{ url('admin/driver-documents/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('New Certificate') }}</a>
                        @endif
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
                                    <div class="col-sm-auto">
                                        @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                        <div class="col-sm-auto form-group">
                                            <button class="btn btn-primary pr-3 pl-3" @click="opendriverDocumentModal">{{ trans('Select Driver Document') }}</button>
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
                                        No Driver Document available.<br>
                                        Please select a driver document.
                                    </p>

                                    @if(auth()->user()->hasRole('Provider') || auth()->user()->hasRole('Vendor'))
                                    <div class="d-flex justify-content-center">
                                    <button 
                                        class="btn btn-primary px-4 py-2 fw-semibold shadow-sm"
                                        @click="opendriverDocumentModal"
                                        style="transition: background-color 0.3s ease;"
                                        @mouseover="event => event.target.style.backgroundColor='#004aaf'"
                                        @mouseout="event => event.target.style.backgroundColor=''"
                                    >
                                        {{ trans('Select Driver Document') }}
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

                                                <th is='sortable' :column="'id'">{{ trans('admin.driver-document.columns.id') }}</th>
                                                <th is='sortable' :column="'document_name'">{{ trans('admin.driver-document.columns.document_name') }}</th>
                                                <th>{{ trans('Image/Document') }}</th>
                                                <!-- <th is='sortable' :column="'status'">{{ trans('admin.driver-document.columns.status') }}</th> -->
                                                <th></th>

                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="5">
                                                    <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/driver-documents')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                                href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                                    <span class="pull-right pr-2">
                                                        <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/driver-documents/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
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
                                                <td>@{{ item.document_name }}</td>
                                                {{-- <td>@{{ item.status }}</td> --}}
                                                <td  class="d-flex flex-row">
                                                    <div v-for="(file, index) in item.image_urls" :key="index">
                                                    <!-- Display image if the mime type starts with 'image/' -->
                                                    <template v-if="file.mime_type?.startsWith('image/')">
                                                        <img width="100px" :src="file.url" alt="Image File" style="margin-right: 10px;">
                                                    </template>

                                                    <!-- Display PDF file if the mime type is 'application/pdf' -->
                                                    <template v-else-if="file.mime_type === 'application/pdf'">
                                                        <a :href="file.url" target="_blank" style="margin-right: 10px;">
                                                        <i class="fa fa-file-pdf-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <!-- Display Word document if the mime type matches Word formats -->
                                                    <template v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'">
                                                        <a :href="file.url" target="_blank" style="margin-right: 10px;">
                                                        <i class="fa fa-file-word-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <!-- Display Excel document if the mime type matches Excel formats -->
                                                    <template v-else-if="file.mime_type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || file.mime_type === 'application/vnd.ms-excel'">
                                                        <a :href="file.url" target="_blank" style="margin-right: 10px;">
                                                        <i class="fa fa-file-excel-o" style="font-size:40px;"></i>
                                                        </a>
                                                    </template>

                                                    <!-- Fallback for unsupported file types -->
                                                    <template v-else>
                                                        <span>Unsupported file type / File or Image Not Found</span>
                                                    </template>
                                                    </div>
                                                </td>

                                                <!-- <td>
                                                    <label class="switch switch-3d switch-success">
                                                        <input type="checkbox" class="switch-input" v-model="collection[index].status" @change="toggleSwitch(item.resource_url, 'status', collection[index])">
                                                        <span class="switch-slider"></span>
                                                    </label>
                                                </td> -->

                                                <td>
                                                    <div class="row no-gutters">

                                                        <div class="col-auto">
                                                            <a class="btn btn-sm  btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                    
                                                    @can('admin.driver-document.delete')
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
                                        {{-- <a class="btn btn-primary " href="{{ url('admin/driver-documents/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('New Certificate') }}</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="driverDocumentModal" tabindex="-1" role="dialog" aria-labelledby="driverDocumentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="driverDocumentModalLabel">Select Driver Document</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closedriverDocumentModal">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div v-for="(document, index) in modalDriverDocument" :key="document.id"
                                class="col-md-6 mb-3">
                            <div class="d-flex align-items-center p-2 border rounded shadow-sm h-100">
                                <input type="checkbox"
                                    :id="'document_' + document.id"
                                    v-model="selectedDriverDocument"
                                    :value="document.id"
                                    class="form-check-input mr-3 mt-0" />
                                
                                <label :for="'document_' + document.id" class="d-flex align-items-center cursor-pointer w-100">
                                <div class="mr-2">
                                    <img v-if="document.image_url"
                                        :src="document.image_url"
                                        alt="document Image"
                                        class="img-thumbnail"
                                        style="width: 40px; height: 40px; object-fit: cover;" />
                                    <div v-else
                                        class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                        style="width: 40px; height: 40px;">
                                    <i class="fas fa-tag"></i>
                                    </div>
                                </div>
                                <span class="ml-2">@{{ document.document_name }}</span>
                                </label>
                            </div>
                            </div>
                        </div>
                        </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" @click="closedriverDocumentModal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="submitSelectedDriverDocument">Submit</button>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </driver-document-listing>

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
