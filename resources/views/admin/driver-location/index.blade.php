@extends('brackets/admin-ui::admin.layout.default')

<style>
    .map_driver_detail {
        font-family: Arial, sans-serif;
        font-size: 14px;
        color: #333;
        max-width: 250px;
        line-height: 1;
    }

    .map_driver_detail ul {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .map_driver_detail li {
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    .map_driver_detail i {
        margin-right: 10px;
        width: 20px;
        /* Adjust icon width */
        text-align: center;
    }

    .map_driver_detail span {
        flex: 1;
        /* Take remaining space */
    }

    .list-unstyled {
        list-style: none;
        padding-left: 0;
    }

    .mb-0 {
        margin-bottom: 0 !important;
    }
</style>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@section('title', trans('Drivers Locations'))

@section('body')
    <driver-location-listing :data="{{ $data->toJson() }}" :url="'{{ url('admin/driver-locations') }}'"
        :map_drivers="{{ $map_drivers->toJson() }}" inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('Driver Location') }}
                    </div>
                    <div class="card-body" v-cloak id="card-body">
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
                                <div class=" col-xl-5">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle" type="button"
                                            id="jobStatusDropdown" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            @{{ selectedJobStatusLabel }}
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="jobStatusDropdown">
                                            <a class="dropdown-item" @click="filterJobStatus(1)">Pending</a>
                                            <a class="dropdown-item" @click="filterJobStatus(2)">In Progress</a>
                                            <a class="dropdown-item" @click="filterJobStatus(3)">Accepted</a>
                                            <a class="dropdown-item" @click="filterJobStatus(4)">Active</a>
                                            <a class="dropdown-item" @click="filterJobStatus(5)">Arriving</a>
                                            <a class="dropdown-item" @click="filterJobStatus(6)">Arrived</a>
                                            <a class="dropdown-item" @click="filterJobStatus(7)">Canceled</a>
                                            <a class="dropdown-item" @click="filterJobStatus(8)">Completed</a>
                                            <a class="dropdown-item" @click="filterJobStatus(9)">Upcoming</a>
                                            <a class="dropdown-item" @click="filterJobStatus(10)">New Ride Requested</a>
                                            <a class="dropdown-item" @click="filterJobStatus(11)">Scheduled</a>
                                            <a class="dropdown-item" @click="filterJobStatus(12)">On Hold</a>
                                            <a class="dropdown-item" @click="filterJobStatus(13)">Rejected</a>
                                            <a class="dropdown-item" @click="filterJobStatus(null)">All</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="d-flex mb-2 justify-content-end align-items-center" style="gap: 15px;">
                            <div class="d-flex align-items-center">
                                <div style="height: 20px; width: 20px; background-color: rgb(57, 221, 57);"></div>
                                <span class="ml-2">Online</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div style="height: 20px; width: 20px; background-color: rgb(0, 0, 0);"></div>
                                <span class="ml-2">Offline</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div style="height: 20px; width: 20px; background-color: rgb(249, 21, 21);"></div>
                                <span class="ml-2">In Job</span>
                            </div>
                        </div>

                        <div id="map" style="height: 500px;"></div>

                    </div>
                </div>
            </div>
        </div>

    </driver-location-listing>
@endsection

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places">
</script>
